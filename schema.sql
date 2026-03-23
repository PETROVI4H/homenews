-- ============================================================
--  БД для сайта объявлений ЖК «Уютный»
--  Выполнить: mysql -u root -p < schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS uytny
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE uytny;

-- ---- Таблица пользователей ----
CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    name          VARCHAR(100)    NOT NULL,
    email         VARCHAR(150)    NOT NULL UNIQUE,
    password_hash VARCHAR(255)    NOT NULL,
    apartment     VARCHAR(20)     DEFAULT NULL,
    created_at    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB;

-- ---- Таблица объявлений ----
CREATE TABLE IF NOT EXISTS announcements (
    id          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    user_id     INT UNSIGNED    NOT NULL,
    title       VARCHAR(200)    NOT NULL,
    body        TEXT            NOT NULL,
    category    ENUM('sale','services','free') NOT NULL DEFAULT 'sale',
    created_at  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FULLTEXT KEY ft_title (title)
) ENGINE=InnoDB;

-- ---- Демо-данные ----
INSERT INTO users (name, email, password_hash, apartment) VALUES
  ('Иван Петров',    'ivan@example.com',  '$2y$12$xOGoZtNQs4g7I1..placeholder', '45'),
  ('Мария Сидорова', 'maria@example.com', '$2y$12$xOGoZtNQs4g7I1..placeholder', '12');

INSERT INTO announcements (user_id, title, body, category, created_at) VALUES
  (1, 'Срочно сдаётся квартира №45',     '2-комнатная, 5 этаж, после ремонта. Без посредников. Звоните!', 'sale',     '2026-03-15 10:00:00'),
  (2, 'Продам детскую коляску',           'Почти новая, б/у 3 месяца. Цена договорная. Самовывоз.',         'sale',     '2026-03-10 14:30:00'),
  (2, 'Отдам книги даром',                'Несколько коробок художественной литературы. Забрать у подъезда.','free',     '2026-03-08 09:15:00'),
  (1, 'Ремонт сантехники — недорого',     'Профессиональный сантехник. Жилец нашего дома. Опыт 15 лет.',    'services', '2026-03-05 18:00:00');
