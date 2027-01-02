-- Webplay website tables. Import this first, then seed.sql.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS plans (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug          VARCHAR(40)  NOT NULL UNIQUE,
  name          VARCHAR(60)  NOT NULL,
  tagline       VARCHAR(160) NOT NULL DEFAULT '',
  price_naira   INT UNSIGNED NOT NULL,            -- per year; the site also shows it per month
  disk_mb       INT UNSIGNED NULL,                -- NULL hides the disk space line
  bandwidth_gb  INT UNSIGNED NOT NULL,            -- per month
  db_count      INT UNSIGNED NOT NULL,
  email_count   INT UNSIGNED NOT NULL,
  is_recommended TINYINT(1)  NOT NULL DEFAULT 0,
  whmcs_pid     INT UNSIGNED NULL,                -- product number in WHMCS, used once it is connected
  sort_order    INT          NOT NULL DEFAULT 0,
  is_active     TINYINT(1)   NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS domain_extensions (
  ext          VARCHAR(30)  NOT NULL PRIMARY KEY,  -- without the first dot: com, com.ng
  tagline      VARCHAR(160) NOT NULL DEFAULT '',   -- who it suits, for the Domain Registration page
  rdap_url     VARCHAR(200) NOT NULL,              -- the registry's public lookup address
  price_naira  INT UNSIGNED NULL,                  -- per year; NULL hides the price
  sort_order   INT          NOT NULL DEFAULT 0,
  is_active    TINYINT(1)   NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS faqs (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  question   VARCHAR(200) NOT NULL UNIQUE,
  answer     TEXT         NOT NULL,
  page       VARCHAR(20)  NOT NULL DEFAULT 'home',  -- home, domains, transfer or whois
  sort_order INT          NOT NULL DEFAULT 0,
  is_active  TINYINT(1)   NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS enquiries (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(190) NOT NULL,
  phone      VARCHAR(40)  NOT NULL DEFAULT '',
  interest   VARCHAR(60)  NOT NULL,
  domain     VARCHAR(253) NOT NULL DEFAULT '',
  message    TEXT         NOT NULL,
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Domain answers are kept for a few minutes so repeat searches are instant.
CREATE TABLE IF NOT EXISTS domain_cache (
  domain     VARCHAR(253) NOT NULL PRIMARY KEY,
  status     ENUM('available','taken') NOT NULL,
  record     TEXT NULL,                        -- owner, dates and so on, as JSON
  checked_at DATETIME NOT NULL,
  KEY (checked_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Where to look up extensions we don't sell, such as .africa. Filled in by the site once a week from IANA.
CREATE TABLE IF NOT EXISTS whois_servers (
  tld        VARCHAR(63)  NOT NULL PRIMARY KEY,
  rdap_url   VARCHAR(200) NOT NULL,
  checked_at DATETIME     NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Limits how often one visitor can search or send the form.
CREATE TABLE IF NOT EXISTS rate_hits (
  id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  visitor    CHAR(64)    NOT NULL,
  kind       VARCHAR(20) NOT NULL,
  created_at DATETIME    NOT NULL,
  KEY (visitor, kind, created_at),
  KEY (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS clients (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(120) NOT NULL UNIQUE,
  logo       VARCHAR(120) NULL,               -- file in assets/img/clients; the name is shown until there is one
  sort_order INT          NOT NULL DEFAULT 0,
  is_active  TINYINT(1)   NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS subscribers (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email      VARCHAR(190) NOT NULL UNIQUE,
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- One row: how many naira buy one dollar. The site refreshes it once a day.
CREATE TABLE IF NOT EXISTS exchange_rate (
  id         TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  rate       DECIMAL(12,4) NOT NULL,
  checked_at DATETIME      NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
