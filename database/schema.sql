-- SMC Turbo Database Schema
-- MySQL 5.7+ / MariaDB 10.3+
--
-- Tables:
--   sgin_up             - User accounts (registration, profiles, wallets)
--   plans               - Investment plans/packages
--   trasaction_details  - Deposit transaction records
--   withdrwa_details    - Withdrawal transaction records
--   admin_login         - Admin panel credentials

CREATE DATABASE IF NOT EXISTS `smc_turbo`
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE `smc_turbo`;

-- -----------------------------------------------------------
-- Users / Members
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sgin_up` (
  `id`              INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`        VARCHAR(255)     NOT NULL,
  `email`           VARCHAR(255)     NOT NULL,
  `password`        VARCHAR(255)     NOT NULL COMMENT 'PLAINTEXT – upgrade to password_hash() in next release',
  `refer_id`        VARCHAR(255)              DEFAULT NULL,
  `which_referyou`  VARCHAR(255)              DEFAULT NULL COMMENT 'refer_id of the person who referred this user',
  `images`          VARCHAR(255)              DEFAULT NULL,
  `verification_code` VARCHAR(255)            DEFAULT NULL,
  `verfy_isset`     VARCHAR(255)              DEFAULT NULL COMMENT '11 = email verified',
  `total_amount`    DECIMAL(15,2)    NOT NULL DEFAULT 0.00,
  `deposit_amount`  DECIMAL(15,2)    NOT NULL DEFAULT 0.00,
  `withdraw_amount` DECIMAL(15,2)    NOT NULL DEFAULT 0.00,
  `daily_reward`    DECIMAL(15,2)    NOT NULL DEFAULT 0.00,
  `refer_reward`    DECIMAL(15,2)    NOT NULL DEFAULT 0.00,
  `buy_package_name` VARCHAR(255)             DEFAULT NULL,
  `buy_package_price` DECIMAL(15,2)           DEFAULT NULL,
  `last_login`      DATETIME                  DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`),
  UNIQUE KEY `uk_email` (`email`),
  KEY `idx_refer_id` (`refer_id`),
  KEY `idx_which_referyou` (`which_referyou`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Investment Plans
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `plans` (
  `id`             INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `package_img`    VARCHAR(255)              DEFAULT NULL,
  `package_name`   VARCHAR(255)     NOT NULL,
  `package_price`  VARCHAR(255)              DEFAULT NULL,
  `pkg_weekly`     VARCHAR(255)              DEFAULT NULL,
  `pkg_total`      VARCHAR(255)              DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Deposit Transactions
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `trasaction_details` (
  `id`                  INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `unique_id`           VARCHAR(255)              DEFAULT NULL,
  `username`            VARCHAR(255)              DEFAULT NULL,
  `email`               VARCHAR(255)              DEFAULT NULL,
  `deposit_price`       DECIMAL(15,2)             DEFAULT NULL,
  `transaction_image`   VARCHAR(255)              DEFAULT NULL,
  `check_verification`  VARCHAR(255)              DEFAULT NULL,
  `verfy_isset`         VARCHAR(255)              DEFAULT NULL,
  `proceed`             VARCHAR(255)              DEFAULT '0',
  `date_and_time`       DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_username` (`username`),
  KEY `idx_proceed` (`proceed`),
  KEY `idx_unique_id` (`unique_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Withdrawal Transactions
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `withdrwa_details` (
  `id`                  INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `unique_id`           VARCHAR(255)              DEFAULT NULL,
  `username`            VARCHAR(255)              DEFAULT NULL,
  `email`               VARCHAR(255)              DEFAULT NULL,
  `withdraw_price`      DECIMAL(15,2)             DEFAULT NULL,
  `account_adress`      VARCHAR(255)              DEFAULT NULL COMMENT 'USDT TRC20 wallet address',
  `check_verification`  VARCHAR(255)              DEFAULT NULL,
  `verfy_isset`         VARCHAR(255)              DEFAULT NULL,
  `proceed`             VARCHAR(255)              DEFAULT '0',
  `dateandtime`         DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_wd_username` (`username`),
  KEY `idx_wd_proceed` (`proceed`),
  KEY `idx_wd_unique_id` (`unique_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- Admin Users
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin_login` (
  `id`                  INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`            VARCHAR(255)              DEFAULT NULL,
  `email`               VARCHAR(255)              DEFAULT NULL,
  `password`            VARCHAR(255)     NOT NULL,
  `check_verification`  VARCHAR(255)              DEFAULT NULL,
  `verfy_isset`         VARCHAR(255)              DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
