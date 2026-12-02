-- Gym Workout Tracker Database Schema
-- Compatible with MySQL 8.0+ and MariaDB 10.4+ (XAMPP)
-- Normalized to Third Normal Form (3NF) with strictly 4 core tables.

CREATE DATABASE IF NOT EXISTS `gym_workout_tracker`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `gym_workout_tracker`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `workout_sets`;
DROP TABLE IF EXISTS `workouts`;
DROP TABLE IF EXISTS `exercises`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------
-- 1. Users Table
-- --------------------------------------------------------
CREATE TABLE `users` (
    `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `email` VARCHAR(120) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('member', 'admin') NOT NULL DEFAULT 'member',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`user_id`),
    UNIQUE KEY `uq_users_username` (`username`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_role` (`role`),
    KEY `idx_users_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 2. Exercises Table
-- --------------------------------------------------------
CREATE TABLE `exercises` (
    `exercise_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `muscle_group` VARCHAR(60) NOT NULL,
    `description` TEXT NOT NULL,
    PRIMARY KEY (`exercise_id`),
    UNIQUE KEY `uq_exercises_name` (`name`),
    KEY `idx_exercises_muscle_group` (`muscle_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 3. Workouts Table
-- --------------------------------------------------------
CREATE TABLE `workouts` (
    `workout_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `workout_date` DATE NOT NULL,
    `notes` TEXT NULL,
    `duration_minutes` SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (`workout_id`),
    KEY `idx_workouts_user_date` (`user_id`, `workout_date`),
    KEY `idx_workouts_date` (`workout_date`),
    CONSTRAINT `fk_workouts_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT `chk_workouts_duration` CHECK (`duration_minutes` >= 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 4. Workout Sets Table
-- --------------------------------------------------------
CREATE TABLE `workout_sets` (
    `set_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `workout_id` INT UNSIGNED NOT NULL,
    `exercise_id` INT UNSIGNED NOT NULL,
    `reps` SMALLINT UNSIGNED NOT NULL,
    `weight_kg` DECIMAL(6,2) NOT NULL DEFAULT 0.00,
    `sets` SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (`set_id`),
    KEY `idx_workout_sets_workout` (`workout_id`),
    KEY `idx_workout_sets_exercise` (`exercise_id`),
    CONSTRAINT `fk_workout_sets_workout`
        FOREIGN KEY (`workout_id`) REFERENCES `workouts` (`workout_id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT `fk_workout_sets_exercise`
        FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`exercise_id`)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT `chk_workout_sets_reps` CHECK (`reps` >= 1),
    CONSTRAINT `chk_workout_sets_sets` CHECK (`sets` >= 1),
    CONSTRAINT `chk_workout_sets_weight` CHECK (`weight_kg` >= 0.00)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
