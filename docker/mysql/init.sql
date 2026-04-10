-- Schema config for high performance
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description VARCHAR(500),
    articles_count INT DEFAULT 0
) ENGINE=InnoDB ROW_FORMAT=COMPRESSED KEY_BLOCK_SIZE=8;

-- Articles table
CREATE TABLE articles (
    id INT NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    description VARCHAR(500),
    body MEDIUMTEXT,
    image VARCHAR(255),
    views INT DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id, created_at),
    KEY (slug),
    KEY (created_at)
) ENGINE=InnoDB 
  ROW_FORMAT=COMPRESSED 
  KEY_BLOCK_SIZE=8
  PARTITION BY RANGE (YEAR(created_at)) (
    PARTITION p_past    VALUES LESS THAN (2024),
    PARTITION p_2024    VALUES LESS THAN (2025),
    PARTITION p_2025    VALUES LESS THAN (2026),
    PARTITION p_future  VALUES LESS THAN MAXVALUE
  );

-- Pivot table
CREATE TABLE article_category (
    article_id INT NOT NULL,
    category_id INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    views INT DEFAULT 0,
    PRIMARY KEY (article_id, category_id, created_at),
    KEY idx_cat_date (category_id, created_at DESC),
    KEY idx_cat_views (category_id, views DESC)
) ENGINE=InnoDB
  ROW_FORMAT=COMPRESSED
  KEY_BLOCK_SIZE=8
  PARTITION BY RANGE (YEAR(created_at)) (
    PARTITION p_past    VALUES LESS THAN (2024),
    PARTITION p_2024    VALUES LESS THAN (2025),
    PARTITION p_2025    VALUES LESS THAN (2026),
    PARTITION p_future  VALUES LESS THAN MAXVALUE
  );

SET FOREIGN_KEY_CHECKS = 1;