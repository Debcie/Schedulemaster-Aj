-- Run this in phpMyAdmin or via mysql CLI to create DB and table for AjTodoList
CREATE DATABASE IF NOT EXISTS `ajtodolist` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ajtodolist`;

CREATE TABLE IF NOT EXISTS `tasks` (
  `id` VARCHAR(100) NOT NULL,
  `title` TEXT,
  `status` VARCHAR(50) DEFAULT 'todo',
  `date` DATE DEFAULT NULL,
  `time` VARCHAR(16) DEFAULT NULL,
  `tags` TEXT DEFAULT NULL,
  `assignee` VARCHAR(64) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
