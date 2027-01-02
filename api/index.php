<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

set_exception_handler(static function (Throwable $error): void {
    error_log(sprintf('Tangochou API error: %s', $error->getMessage()));
    api_error(500, 'internal_error', 'Une erreur interne est survenue.');
});

header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

$config = api_config();
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$allowedOrigins = $config['allowed_origins'] ?? [];
if ($origin !== '' && !in_array($origin, $allowedOrigins, true)) {
    api_error(403, 'origin_not_allowed', 'Cette origine n’est pas autorisée.');
}
if ($origin !== '') {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Vary: Origin');
}
header('Access-Control-Allow-Headers: Authorization, Content-Type');
header('Access-Control-Allow-Methods: GET, POST, PATCH, DELETE, OPTIONS');

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = rtrim((string) ($config['base_path'] ?? '/api'), '/');
if ($basePath !== '' && substr($requestPath, 0, strlen($basePath)) === $basePath) {
    $requestPath = substr($requestPath, strlen($basePath));
}
$path = '/' . trim($requestPath, '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($path === '/health' && $method === 'GET') {
    api_response(200, ['ok' => true]);
}

if ($path === '/auth/public-session' && $method === 'POST') {
    if (($config['enable_public_stiky_access'] ?? false) !== true) {
        api_error(404, 'route_not_found', 'Cette route n’existe pas.');
    }

    $publicUsername = (string) ($config['public_username'] ?? '');
    if ($publicUsername === '') {
        throw new RuntimeException('Public session username is not configured.');
    }

    $ipHash = api_login_ip_hash();
    api_check_login_limit($ipHash, 60);
    $stmt = api_database()->prepare('SELECT id, username FROM Users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $publicUsername);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!$user) {
        api_error(503, 'public_account_missing', 'Le compte public configuré est introuvable.');
    }

    api_record_auth_attempt($ipHash);
    $userId = (int) $user['id'];
    $token = api_issue_token($userId, 'session', gmdate('Y-m-d H:i:s', time() + 12 * 60 * 60));
    $admins = $config['admin_usernames'] ?? [];
    api_response(200, [
        'token' => $token,
        'user' => [
            'id' => $userId,
            'username' => $user['username'],
            'isAdmin' => in_array($user['username'], $admins, true),
        ],
    ]);
}

if ($path === '/auth/register' && $method === 'POST') {
    $body = api_body();
    $username = api_string($body, 'username', 80);
    $email = api_string($body, 'email', 254);
    $password = api_password($body);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($password, 'UTF-8') < 10) {
        api_error(400, 'invalid_credentials', 'Adresse e-mail invalide ou mot de passe trop court (10 caractères minimum).');
    }

    $db = api_database();
    $check = $db->prepare('SELECT id FROM Users WHERE username = ? OR email = ? LIMIT 1');
    $check->bind_param('ss', $username, $email);
    $check->execute();
    if ($check->get_result()->fetch_assoc()) {
        api_error(409, 'account_exists', 'Ce nom d’utilisateur ou cette adresse e-mail est déjà utilisé.');
    }

    $passwordHash = password_hash(api_password_material($password), PASSWORD_DEFAULT);
    $insert = $db->prepare('INSERT INTO Users (username, password, email) VALUES (?, ?, ?)');
    $insert->bind_param('sss', $username, $passwordHash, $email);
    $insert->execute();
    $userId = (int) $db->insert_id;
    $token = api_issue_token($userId, 'session', gmdate('Y-m-d H:i:s', time() + 12 * 60 * 60));
    $admins = $config['admin_usernames'] ?? [];
    api_response(201, [
        'token' => $token,
        'user' => [
            'id' => $userId,
            'username' => $username,
            'isAdmin' => in_array($username, $admins, true),
        ],
    ]);
}

if ($path === '/auth/login' && $method === 'POST') {
    $body = api_body();
    $username = api_string($body, 'username', 80);
    $password = api_password($body);
    $ipHash = api_login_ip_hash();
    api_check_login_limit($ipHash);
    $stmt = api_database()->prepare('SELECT id, username, password FROM Users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $validPassword = false;
    if ($user) {
        $storedHash = (string) $user['password'];
        if (preg_match('/^[a-f0-9]{32}$/i', $storedHash)) {
            $validPassword = hash_equals(strtolower($storedHash), md5($password));
            if ($validPassword) {
                $upgradedHash = password_hash(api_password_material($password), PASSWORD_DEFAULT);
                $upgrade = api_database()->prepare('UPDATE Users SET password = ? WHERE id = ?');
                $userId = (int) $user['id'];
                $upgrade->bind_param('si', $upgradedHash, $userId);
                $upgrade->execute();
            }
        } else {
            $validPassword = password_verify(api_password_material($password), $storedHash);
        }
    }
    if (!$user || !$validPassword) {
        api_record_auth_attempt($ipHash);
        api_error(401, 'invalid_credentials', 'Nom d’utilisateur ou mot de passe incorrect.');
    }

    api_clear_auth_attempts($ipHash);
    $userId = (int) $user['id'];
    $token = api_issue_token($userId, 'session', gmdate('Y-m-d H:i:s', time() + 12 * 60 * 60));
    $admins = $config['admin_usernames'] ?? [];
    api_response(200, [
        'token' => $token,
        'user' => [
            'id' => $userId,
            'username' => $user['username'],
            'isAdmin' => in_array($user['username'], $admins, true),
        ],
    ]);
}

if ($path === '/auth/logout' && $method === 'POST') {
    $user = api_authenticated_user(['session']);
    $tokenHash = hash('sha256', api_token());
    $stmt = api_database()->prepare('UPDATE TangochouApiTokens SET revoked_at = UTC_TIMESTAMP() WHERE token_hash = ? AND user_id = ?');
    $userId = (int) $user['user_id'];
    $stmt->bind_param('si', $tokenHash, $userId);
    $stmt->execute();
    api_response(200, ['ok' => true]);
}

if ($path === '/auth/me' && $method === 'GET') {
    $user = api_authenticated_user(['session']);
    $admins = $config['admin_usernames'] ?? [];
    api_response(200, [
        'user' => [
            'id' => (int) $user['user_id'],
            'username' => $user['username'],
            'isAdmin' => in_array($user['username'], $admins, true),
        ],
    ]);
}

if ($path === '/tokens/webpaper') {
    $user = api_authenticated_user(['session']);
    $userId = (int) $user['user_id'];
    if ($method === 'GET') {
        $stmt = api_database()->prepare(
            "SELECT id, created_at FROM TangochouApiTokens
             WHERE user_id = ? AND purpose = 'webpaper' AND revoked_at IS NULL
             ORDER BY id DESC"
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        api_response(200, ['tokens' => $stmt->get_result()->fetch_all(MYSQLI_ASSOC)]);
    }
    if ($method === 'POST') {
        $revoke = api_database()->prepare(
            "UPDATE TangochouApiTokens SET revoked_at = UTC_TIMESTAMP()
             WHERE user_id = ? AND purpose = 'webpaper' AND revoked_at IS NULL"
        );
        $revoke->bind_param('i', $userId);
        $revoke->execute();
        $token = api_issue_token($userId, 'webpaper', null);
        api_response(201, ['token' => $token]);
    }
    if ($method === 'DELETE') {
        $stmt = api_database()->prepare(
            "UPDATE TangochouApiTokens SET revoked_at = UTC_TIMESTAMP()
             WHERE user_id = ? AND purpose = 'webpaper' AND revoked_at IS NULL"
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        api_response(200, ['ok' => true]);
    }
    api_error(405, 'method_not_allowed', 'Méthode non autorisée.');
}

if (preg_match('#^/webpaper/cards$#', $path) && $method === 'GET') {
    $user = api_authenticated_user(['webpaper']);
    $cards = api_webpaper_vocabulary_cards((int) $user['user_id']);
    api_response(200, ['cards' => $cards]);
}

if (preg_match('#^/webpaper/card$#', $path) && $method === 'GET') {
    $user = api_authenticated_user(['webpaper']);
    $card = api_random_vocabulary_card((int) $user['user_id']);
    if (!$card) {
        api_error(404, 'no_cards', 'Aucune carte de vocabulaire n’est associée à ce compte.');
    }
    api_response(200, [
        'card' => [
            'word' => $card['word'],
            'reading' => $card['reading'],
            'meaning' => $card['meaning'],
            'kanjis' => $card['kanjis'],
            'jlpt' => $card['jlpt'],
        ],
    ]);
}

if (preg_match('#^/cards/(vocabulary|kanji|hiragana)$#', $path, $matches) && $method === 'GET') {
    $user = api_authenticated_user(['session']);
    $kind = $matches[1];
    $requestedMode = $_GET['mode'] ?? 'all';
    if (!in_array($requestedMode, ['all', 'due'], true)) {
        api_error(400, 'invalid_mode', 'Le mode doit être "all" ou "due".');
    }
    $cards = api_user_cards($kind, (int) $user['user_id']);
    if ($requestedMode === 'due') {
        $cards = array_values(array_filter($cards, 'api_is_due'));
    }
    api_response(200, ['cards' => $cards]);
}

if (preg_match('#^/cards/(vocabulary|kanji)$#', $path, $matches) && $method === 'POST') {
    $user = api_authenticated_user(['session']);
    $kind = $matches[1];
    $body = api_body();
    $db = api_database();
    if ($kind === 'vocabulary') {
        $word = api_string($body, 'word');
        $reading = api_string($body, 'reading');
        $jlpt = api_string($body, 'jlpt', 32);
        $meaning = api_string($body, 'meaning');
        $kanjis = api_optional_text($body, 'kanjis', 4000);
        $simpleJp = api_optional_text($body, 'phrase_simple_jp');
        $simpleFurigana = api_optional_text($body, 'phrase_simple_furigana');
        $simpleFr = api_optional_text($body, 'phrase_simple_fr');
        $complexJp = api_optional_text($body, 'phrase_complexe_jp');
        $complexFurigana = api_optional_text($body, 'phrase_complexe_furigana');
        $complexFr = api_optional_text($body, 'phrase_complexe_fr');
        $find = $db->prepare('SELECT id FROM Vocabulary WHERE word = ? AND reading = ? LIMIT 1');
        $find->bind_param('ss', $word, $reading);
        $find->execute();
        $existing = $find->get_result()->fetch_assoc();
        if ($existing) {
            $cardId = (int) $existing['id'];
        } else {
            $insert = $db->prepare(
                'INSERT INTO Vocabulary (
                    word, reading, jlpt, meaning, kanjis,
                    phrase_simple_jp, phrase_simple_furigana, phrase_simple_fr,
                    phrase_complexe_jp, phrase_complexe_furigana, phrase_complexe_fr
                 ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $insert->bind_param(
                'sssssssssss',
                $word,
                $reading,
                $jlpt,
                $meaning,
                $kanjis,
                $simpleJp,
                $simpleFurigana,
                $simpleFr,
                $complexJp,
                $complexFurigana,
                $complexFr
            );
            $insert->execute();
            $cardId = (int) $db->insert_id;
        }
        $link = $db->prepare('SELECT 1 FROM UserToVocabulary WHERE user_id = ? AND word_id = ? LIMIT 1');
        $userId = (int) $user['user_id'];
        $link->bind_param('ii', $userId, $cardId);
        $link->execute();
        if (!$link->get_result()->fetch_row()) {
            $addLink = $db->prepare("INSERT INTO UserToVocabulary (user_id, word_id, lastTime, state) VALUES (?, ?, 'no', 0)");
            $addLink->bind_param('ii', $userId, $cardId);
            $addLink->execute();
        }
    } else {
        $character = api_string($body, 'kanji', 16);
        $meaning = api_string($body, 'meaning');
        $kunyomi = api_optional_text($body, 'kunyomi');
        $onyomi = api_optional_text($body, 'onyomi');
        $find = $db->prepare('SELECT id FROM Kanji WHERE kanji = ? LIMIT 1');
        $find->bind_param('s', $character);
        $find->execute();
        $existing = $find->get_result()->fetch_assoc();
        if ($existing) {
            $cardId = (int) $existing['id'];
        } else {
            $insert = $db->prepare('INSERT INTO Kanji (kanji, meaning, kunyomi, onyomi) VALUES (?, ?, ?, ?)');
            $insert->bind_param('ssss', $character, $meaning, $kunyomi, $onyomi);
            $insert->execute();
            $cardId = (int) $db->insert_id;
        }
        $link = $db->prepare('SELECT 1 FROM UserToKanji WHERE user_id = ? AND kanji_id = ? LIMIT 1');
        $userId = (int) $user['user_id'];
        $link->bind_param('ii', $userId, $cardId);
        $link->execute();
        if (!$link->get_result()->fetch_row()) {
            $addLink = $db->prepare("INSERT INTO UserToKanji (user_id, kanji_id, lastTime, state) VALUES (?, ?, 'no', 0)");
            $addLink->bind_param('ii', $userId, $cardId);
            $addLink->execute();
        }
    }
    api_response(201, ['id' => $cardId]);
}

if (preg_match('#^/cards/(vocabulary|kanji|hiragana)/([0-9]+)/progress$#', $path, $matches) && $method === 'PATCH') {
    $user = api_authenticated_user(['session']);
    $kind = $matches[1];
    $cardId = (int) $matches[2];
    $body = api_body();
    if (!isset($body['correct']) || !is_bool($body['correct'])) {
        api_error(400, 'invalid_answer', 'Le champ "correct" doit être un booléen.');
    }
    $definition = api_card_definition($kind);
    $userId = (int) $user['user_id'];
    $lookup = api_database()->prepare(sprintf(
        'SELECT state FROM `%s` WHERE user_id = ? AND `%s` = ? LIMIT 1',
        $definition['link'],
        $definition['foreign']
    ));
    $lookup->bind_param('ii', $userId, $cardId);
    $lookup->execute();
    $record = $lookup->get_result()->fetch_assoc();
    if (!$record) {
        api_error(404, 'card_not_found', 'Cette carte ne fait pas partie du compte.');
    }
    $state = $body['correct'] ? min(5, (int) $record['state'] + 1) : 0;
    $update = api_database()->prepare(sprintf(
        'UPDATE `%s` SET lastTime = CURDATE(), state = ? WHERE user_id = ? AND `%s` = ?',
        $definition['link'],
        $definition['foreign']
    ));
    $update->bind_param('iii', $state, $userId, $cardId);
    $update->execute();
    api_response(200, ['state' => $state]);
}

if ($path === '/lyrics' && $method === 'GET') {
    api_authenticated_user(['session']);
    $result = api_database()->query(
        'SELECT id, title, original, original_print, romaji, romaji_print, tags
         FROM Lyrics ORDER BY title'
    );
    api_response(200, ['lyrics' => $result->fetch_all(MYSQLI_ASSOC)]);
}

if (($path === '/lyrics' && $method === 'POST')
    || (preg_match('#^/lyrics/([0-9]+)$#', $path, $matches) && $method === 'PATCH')) {
    $user = api_authenticated_user(['session']);
    if (!in_array($user['username'], $config['admin_usernames'] ?? [], true)) {
        api_error(403, 'admin_required', 'Seul un compte administrateur peut modifier les paroles.');
    }
    $body = api_body();
    $title = api_string($body, 'title', 500);
    $original = api_text($body, 'original', 20000, false);
    $originalPrint = api_text($body, 'original_print');
    $romaji = api_text($body, 'romaji', 20000, false);
    $romajiPrint = api_text($body, 'romaji_print');
    $tags = api_optional_text($body, 'tags', 2000);
    if ($path === '/lyrics') {
        $stmt = api_database()->prepare(
            'INSERT INTO Lyrics (title, original, original_print, romaji, romaji_print, tags)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('ssssss', $title, $original, $originalPrint, $romaji, $romajiPrint, $tags);
        $stmt->execute();
        api_response(201, ['id' => (int) api_database()->insert_id]);
    }
    $lyricsId = (int) $matches[1];
    $stmt = api_database()->prepare(
        'UPDATE Lyrics SET title = ?, original = ?, original_print = ?, romaji = ?, romaji_print = ?, tags = ?
         WHERE id = ?'
    );
    $stmt->bind_param('ssssssi', $title, $original, $originalPrint, $romaji, $romajiPrint, $tags, $lyricsId);
    $stmt->execute();
    if ($stmt->affected_rows === 0) {
        $check = api_database()->prepare('SELECT id FROM Lyrics WHERE id = ? LIMIT 1');
        $check->bind_param('i', $lyricsId);
        $check->execute();
        if (!$check->get_result()->fetch_assoc()) {
            api_error(404, 'lyrics_not_found', 'Cette chanson est introuvable.');
        }
    }
    api_response(200, ['ok' => true]);
}

api_error(404, 'not_found', 'Cette route API n’existe pas.');
