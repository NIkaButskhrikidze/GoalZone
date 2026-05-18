-- ============================================================
--  GoalZone Football Blog — Database Schema & Setup
--  MySQL / MariaDB
-- ============================================================

DROP DATABASE IF EXISTS football_blog;
CREATE DATABASE football_blog
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE football_blog;

-- -------------------------------------------------------
-- TABLE: users
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    username    VARCHAR(80)     NOT NULL,
    email       VARCHAR(180)    NOT NULL UNIQUE,
    password    VARCHAR(255)    NOT NULL,          -- bcrypt hash
    role        ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_users_email (email),
    INDEX idx_users_role  (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- TABLE: posts
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS posts (
    id          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    title       VARCHAR(255)    NOT NULL,
    description LONGTEXT        NOT NULL,
    image       VARCHAR(255)    NOT NULL DEFAULT 'default.jpg',
    category    ENUM(
                    'Premier League',
                    'La Liga',
                    'Champions League',
                    'Serie A',
                    'Bundesliga'
                )               NOT NULL,
    views       INT UNSIGNED    NOT NULL DEFAULT 0,
    author_id   INT UNSIGNED    NULL,             -- FK to users (nullable for legacy)
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP
                                ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_posts_category   (category),
    INDEX idx_posts_created_at (created_at DESC),
    INDEX idx_posts_views      (views DESC),
    CONSTRAINT fk_posts_author
        FOREIGN KEY (author_id) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- TABLE: comments  (ახალი — კომენტარების სექცია)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS comments (
    id          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    post_id     INT UNSIGNED    NOT NULL,
    user_id     INT UNSIGNED    NULL,
    author_name VARCHAR(80)     NOT NULL DEFAULT 'სტუმარი',
    content     TEXT            NOT NULL,
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_comments_post (post_id),
    CONSTRAINT fk_comments_post
        FOREIGN KEY (post_id) REFERENCES posts(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_comments_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- TABLE: post_likes  (ახალი — like სისტემა)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS post_likes (
    id          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    post_id     INT UNSIGNED    NOT NULL,
    user_id     INT UNSIGNED    NULL,
    ip_address  VARCHAR(45)     NULL,              -- anonymous users
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_likes_post
        FOREIGN KEY (post_id) REFERENCES posts(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_likes_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- TABLE: categories  (მომავალი გაფართოებისთვის)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id    INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name  VARCHAR(80)   NOT NULL UNIQUE,
    slug  VARCHAR(80)   NOT NULL UNIQUE,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO categories (name, slug) VALUES
    ('Premier League',    'premier-league'),
    ('La Liga',           'la-liga'),
    ('Champions League',  'champions-league'),
    ('Serie A',           'serie-a'),
    ('Bundesliga',        'bundesliga');

-- -------------------------------------------------------
-- SAMPLE DATA: admin user
-- NOTE: Authentication is now handled via hardcoded credentials in login.php
-- Email:    admin@goalzone.com
-- Password: GoalZone2025!
-- -------------------------------------------------------
INSERT IGNORE INTO users (username, email, password, role) VALUES
(
    'Admin',
    'admin@goalzone.com',
    '$2y$12$PLACEHOLDER_NOT_USED_login.php.uses.hardcoded.credentials',
    'admin'
);

-- -------------------------------------------------------
-- USEFUL VIEWS (სწრაფი query-ებისთვის)
-- -------------------------------------------------------
CREATE OR REPLACE VIEW v_posts_with_stats AS
SELECT
    p.*,
    u.username      AS author_name,
    COUNT(DISTINCT c.id) AS comment_count,
    COUNT(DISTINCT l.id) AS like_count
FROM posts p
LEFT JOIN users   u ON u.id = p.author_id
LEFT JOIN comments c ON c.post_id = p.id
LEFT JOIN post_likes l ON l.post_id = p.id
GROUP BY p.id;

-- -------------------------------------------------------
-- STORED PROCEDURE: increment_views (race-condition safe)
-- -------------------------------------------------------
DROP PROCEDURE IF EXISTS increment_views;
DELIMITER $$
CREATE PROCEDURE increment_views(IN p_id INT UNSIGNED)
BEGIN
    UPDATE posts SET views = views + 1 WHERE id = p_id;
END $$
DELIMITER ;