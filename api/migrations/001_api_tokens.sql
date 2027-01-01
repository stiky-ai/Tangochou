CREATE TABLE IF NOT EXISTS `TangochouApiTokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `purpose` varchar(16) NOT NULL,
  `created_at` datetime NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  `revoked_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tangochou_api_tokens_hash` (`token_hash`),
  KEY `idx_tangochou_api_tokens_user_purpose` (`user_id`, `purpose`, `revoked_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `TangochouLoginAttempts` (
  `ip_hash` char(64) NOT NULL,
  `window_started_at` datetime NOT NULL,
  `attempts` smallint unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`ip_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
