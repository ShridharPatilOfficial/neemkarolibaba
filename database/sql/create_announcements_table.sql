-- Announcements ticker table.
-- Run this manually in phpMyAdmin on the live database BEFORE deploying the code.
-- (Intentionally not a Laravel migration: the table is created by hand.)

CREATE TABLE IF NOT EXISTS `announcements` (
  `id`          BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `tag`         VARCHAR(30)      NOT NULL DEFAULT 'NEW',   -- NEW, UPCOMING, UPDATE, EVENT, NOTICE, IMPORTANT
  `short_name`  VARCHAR(120)     NOT NULL,                 -- text that scrolls in the ticker
  `photo`       VARCHAR(255)     NULL DEFAULT NULL,        -- path on the public disk, e.g. announcements/abc.jpg
  `description` TEXT             NULL,                     -- rich text (bold, italic, lists)
  `expiry_date` DATE             NOT NULL,                 -- shown in the ticker up to and including this date
  `is_active`   TINYINT(1)       NOT NULL DEFAULT 1,
  `created_at`  TIMESTAMP        NULL DEFAULT NULL,
  `updated_at`  TIMESTAMP        NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `announcements_live_index` (`is_active`, `expiry_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
