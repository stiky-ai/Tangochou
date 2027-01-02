<?php

declare(strict_types=1);

function api_response(int $status, array $payload): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function api_error(int $status, string $code, string $message): void
{
    api_response($status, ['error' => $code, 'message' => $message]);
}

function api_body(): array
{
    $raw = file_get_contents('php://input');
    $body = json_decode($raw === false ? '' : $raw, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($body)) {
        api_error(400, 'invalid_json', 'Le corps de la requête doit être un objet JSON valide.');
    }

    return $body;
}

function api_string(array $body, string $field, int $maxLength = 2000): string
{
    $value = $body[$field] ?? null;
    if (!is_string($value)) {
        api_error(400, 'invalid_field', sprintf('Le champ "%s" est obligatoire.', $field));
    }

    $value = trim($value);
    if ($value === '' || mb_strlen($value, 'UTF-8') > $maxLength) {
        api_error(400, 'invalid_field', sprintf('Le champ "%s" est vide ou trop long.', $field));
    }

    return $value;
}

function api_text(array $body, string $field, int $maxLength = 20000, bool $allowEmpty = true): string
{
    $value = $body[$field] ?? null;
    if (!is_string($value) || (!$allowEmpty && trim($value) === '')
        || mb_strlen($value, 'UTF-8') > $maxLength) {
        api_error(400, 'invalid_field', sprintf('Le champ "%s" est manquant ou trop long.', $field));
    }

    return $value;
}

function api_optional_text(array $body, string $field, int $maxLength = 2000): string
{
    $value = $body[$field] ?? '';
    if (!is_string($value) || mb_strlen($value, 'UTF-8') > $maxLength) {
        api_error(400, 'invalid_field', sprintf('Le champ "%s" est invalide ou trop long.', $field));
    }

    return trim($value);
}

function api_password(array $body): string
{
    $password = $body['password'] ?? null;
    if (!is_string($password) || $password === '' || strlen($password) > 1024) {
        api_error(400, 'invalid_password', 'Le mot de passe est vide ou dépasse 1024 octets.');
    }

    return $password;
}

function api_password_material(string $password): string
{
    return 'tc1:' . hash('sha256', $password);
}

function api_login_ip_hash(): string
{
    $config = api_config();
    $key = (string) ($config['rate_limit_key'] ?? '');
    $address = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    if (strlen($key) < 32 || $address === '') {
        throw new RuntimeException('Login rate limiting is not configured.');
    }

    return hash_hmac('sha256', $address, $key);
}

function api_check_login_limit(string $ipHash, int $limit = 10): void
{
    $stmt = api_database()->prepare(
        'SELECT attempts, window_started_at FROM TangochouLoginAttempts WHERE ip_hash = ? LIMIT 1'
    );
    $stmt->bind_param('s', $ipHash);
    $stmt->execute();
    $attempts = $stmt->get_result()->fetch_assoc();
    if (!$attempts || (int) $attempts['attempts'] < $limit) {
        return;
    }

    $utc = new DateTimeZone('UTC');
    $windowStart = new DateTimeImmutable($attempts['window_started_at'], $utc);
    if ($windowStart->modify('+15 minutes') <= new DateTimeImmutable('now', $utc)) {
        return;
    }

    api_error(429, 'too_many_attempts', 'Trop de requêtes d’authentification. Réessayez dans 15 minutes.');
}

function api_record_auth_attempt(string $ipHash): void
{
    $db = api_database();
    $stmt = $db->prepare(
        'INSERT INTO TangochouLoginAttempts (ip_hash, window_started_at, attempts)
         VALUES (?, UTC_TIMESTAMP(), 1)
         ON DUPLICATE KEY UPDATE
             attempts = IF(window_started_at <= UTC_TIMESTAMP() - INTERVAL 15 MINUTE, 1, attempts + 1),
             window_started_at = IF(window_started_at <= UTC_TIMESTAMP() - INTERVAL 15 MINUTE, UTC_TIMESTAMP(), window_started_at)'
    );
    $stmt->bind_param('s', $ipHash);
    $stmt->execute();
}

function api_clear_auth_attempts(string $ipHash): void
{
    $stmt = api_database()->prepare('DELETE FROM TangochouLoginAttempts WHERE ip_hash = ?');
    $stmt->bind_param('s', $ipHash);
    $stmt->execute();
}

function api_database(): mysqli
{
    static $database = null;
    if ($database instanceof mysqli) {
        return $database;
    }

    $configPath = __DIR__ . '/config.local.php';
    if (!is_file($configPath)) {
        throw new RuntimeException('Missing api/config.local.php deployment configuration.');
    }

    $config = require $configPath;
    if (!is_array($config) || !isset($config['database'])) {
        throw new RuntimeException('Invalid API configuration.');
    }

    $db = $config['database'];
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $database = new mysqli(
        (string) ($db['host'] ?? ''),
        (string) ($db['user'] ?? ''),
        (string) ($db['password'] ?? ''),
        (string) ($db['name'] ?? ''),
        (int) ($db['port'] ?? 3306)
    );
    $database->set_charset('utf8mb4');

    return $database;
}

function api_config(): array
{
    static $config = null;
    if ($config !== null) {
        return $config;
    }

    $configPath = __DIR__ . '/config.local.php';
    if (!is_file($configPath)) {
        throw new RuntimeException('Missing api/config.local.php deployment configuration.');
    }

    $config = require $configPath;
    if (!is_array($config)) {
        throw new RuntimeException('Invalid API configuration.');
    }

    return $config;
}

function api_token(): string
{
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if ($header === '' && function_exists('getallheaders')) {
        foreach (getallheaders() as $name => $value) {
            if (strcasecmp($name, 'Authorization') === 0) {
                $header = $value;
                break;
            }
        }
    }
    if (!preg_match('/^Bearer ([A-Za-z0-9_-]{40,128})$/', $header, $matches)) {
        api_error(401, 'authentication_required', 'Une session ou un jeton valide est requis.');
    }

    return $matches[1];
}

function api_authenticated_user(array $purposes = ['session']): array
{
    $token = api_token();
    $hash = hash('sha256', $token);
    $stmt = api_database()->prepare(
        'SELECT t.user_id, t.purpose, u.username
         FROM TangochouApiTokens AS t
         INNER JOIN Users AS u ON u.id = t.user_id
         WHERE t.token_hash = ?
           AND t.revoked_at IS NULL
           AND (t.expires_at IS NULL OR t.expires_at > UTC_TIMESTAMP())
         LIMIT 1'
    );
    $stmt->bind_param('s', $hash);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!$user || !in_array($user['purpose'], $purposes, true)) {
        api_error(401, 'invalid_token', 'Le jeton est invalide, expiré ou révoqué.');
    }

    return $user;
}

function api_issue_token(int $userId, string $purpose, ?string $expiresAt): string
{
    $token = rtrim(strtr(base64_encode(random_bytes(36)), '+/', '-_'), '=');
    $hash = hash('sha256', $token);
    if ($expiresAt === null) {
        $stmt = api_database()->prepare(
            'INSERT INTO TangochouApiTokens (user_id, token_hash, purpose, created_at, expires_at)
             VALUES (?, ?, ?, UTC_TIMESTAMP(), NULL)'
        );
        $stmt->bind_param('iss', $userId, $hash, $purpose);
    } else {
        $stmt = api_database()->prepare(
            'INSERT INTO TangochouApiTokens (user_id, token_hash, purpose, created_at, expires_at)
             VALUES (?, ?, ?, UTC_TIMESTAMP(), ?)'
        );
        $stmt->bind_param('isss', $userId, $hash, $purpose, $expiresAt);
    }
    $stmt->execute();

    return $token;
}

function api_card_definition(string $kind): array
{
    $definitions = [
        'vocabulary' => [
            'table' => 'Vocabulary',
            'link' => 'UserToVocabulary',
            'foreign' => 'word_id',
            'fields' => 'c.word, c.reading, c.jlpt, c.meaning, c.kanjis,
                         c.phrase_simple_jp, c.phrase_simple_furigana, c.phrase_simple_fr,
                         c.phrase_complexe_jp, c.phrase_complexe_furigana, c.phrase_complexe_fr',
        ],
        'kanji' => [
            'table' => 'Kanji',
            'link' => 'UserToKanji',
            'foreign' => 'kanji_id',
            'fields' => 'c.kanji, c.meaning, c.kunyomi, c.onyomi',
        ],
        'hiragana' => [
            'table' => 'Hiragana',
            'link' => 'UserToHiragana',
            'foreign' => 'hiragana_id',
            'fields' => 'c.romaji, c.hiragana',
        ],
    ];

    if (!isset($definitions[$kind])) {
        api_error(404, 'unknown_card_kind', 'Ce type de carte n’existe pas.');
    }

    return $definitions[$kind];
}

function api_user_cards(string $kind, int $userId): array
{
    $definition = api_card_definition($kind);
    $sql = sprintf(
        'SELECT c.id, %s, l.lastTime, l.state
         FROM `%s` AS c
         INNER JOIN `%s` AS l ON l.`%s` = c.id
         WHERE l.user_id = ?
         ORDER BY c.id',
        $definition['fields'],
        $definition['table'],
        $definition['link'],
        $definition['foreign']
    );
    $stmt = api_database()->prepare($sql);
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $cards = [];
    while ($card = $result->fetch_assoc()) {
        $card['id'] = (int) $card['id'];
        $card['state'] = (int) $card['state'];
        $card['lastTime'] = (string) ($card['lastTime'] ?? 'no');
        $cards[] = $card;
    }

    return $cards;
}

function api_random_vocabulary_card(int $userId): ?array
{
    $stmt = api_database()->prepare(
        'SELECT c.word, c.reading, c.meaning, c.kanjis, c.jlpt
         FROM Vocabulary AS c
         INNER JOIN UserToVocabulary AS l ON l.word_id = c.id
         WHERE l.user_id = ?
         ORDER BY RAND()
         LIMIT 1'
    );
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $card = $stmt->get_result()->fetch_assoc();

    return $card ?: null;
}

function api_webpaper_vocabulary_cards(int $userId): array
{
    $stmt = api_database()->prepare(
        'SELECT c.word, c.reading, c.meaning, c.kanjis, c.jlpt
         FROM Vocabulary AS c
         INNER JOIN UserToVocabulary AS l ON l.word_id = c.id
         WHERE l.user_id = ?
         ORDER BY c.id'
    );
    $stmt->bind_param('i', $userId);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function api_is_due(array $card): bool
{
    $state = (int) $card['state'];
    if ($state >= 5) {
        return false;
    }

    $lastTime = (string) $card['lastTime'];
    if ($lastTime === '' || $lastTime === 'no') {
        return true;
    }

    $dueDate = DateTimeImmutable::createFromFormat('!Y-m-d', $lastTime);
    if ($dueDate === false) {
        return true;
    }

    return $dueDate->modify(sprintf('+%d days', $state)) <= new DateTimeImmutable('today');
}
