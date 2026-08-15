-- MySQL Database Setup Script for mcc_alumni
-- Creates all necessary tables for the McCAlumni project

-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `mcc_alumni`;
USE `mcc_alumni`;

-- Alumni Table
CREATE TABLE IF NOT EXISTS `alumni` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) UNIQUE,
  `phone` VARCHAR(20),
  `gender` VARCHAR(50),
  `batch` VARCHAR(50),
  `department` VARCHAR(100),
  `course` VARCHAR(100),
  `graduation_year` INT,
  `employment_status` VARCHAR(50),
  `position` VARCHAR(255),
  `company` VARCHAR(255),
  `field_of_work` VARCHAR(255),
  `address` TEXT,
  `city` VARCHAR(100),
  `state` VARCHAR(100),
  `country` VARCHAR(100),
  `linkedin_profile` VARCHAR(255),
  `profile_picture` LONGBLOB,
  `reset_token_hash` VARCHAR(255),
  `reset_token_expires_at` DATETIME,
  `otp_code` VARCHAR(10),
  `otp_expires_at` DATETIME,
  `email_verified` BOOLEAN DEFAULT FALSE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Deleted Alumni Table (Archive)
CREATE TABLE IF NOT EXISTS `deleted_alumni` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255),
  `phone` VARCHAR(20),
  `gender` VARCHAR(50),
  `batch` VARCHAR(50),
  `department` VARCHAR(100),
  `deleted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `archived_data` JSON
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Batch/Year Table
CREATE TABLE IF NOT EXISTS `batch_yr` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `batch_year` INT UNIQUE,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Course Table
CREATE TABLE IF NOT EXISTS `course` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `course_name` VARCHAR(255) NOT NULL,
  `course_code` VARCHAR(50) UNIQUE,
  `department` VARCHAR(100),
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Department Table
CREATE TABLE IF NOT EXISTS `departments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `department_name` VARCHAR(255) NOT NULL,
  `department_code` VARCHAR(50) UNIQUE,
  `description` TEXT,
  `head` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Event Table
CREATE TABLE IF NOT EXISTS `event` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `event_name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `event_date` DATE,
  `event_time` TIME,
  `location` VARCHAR(255),
  `organizer` VARCHAR(255),
  `capacity` INT,
  `status` VARCHAR(50),
  `image_path` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Deleted Event Table (Archive)
CREATE TABLE IF NOT EXISTS `deleted_event` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `event_name` VARCHAR(255) NOT NULL,
  `deleted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `archived_data` JSON
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Event Participation Table
CREATE TABLE IF NOT EXISTS `event_participation` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `event_id` INT NOT NULL,
  `alumni_id` INT NOT NULL,
  `participation_date` DATE,
  `status` VARCHAR(50),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`event_id`) REFERENCES `event`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`alumni_id`) REFERENCES `alumni`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Job Table
CREATE TABLE IF NOT EXISTS `job` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `job_title` VARCHAR(255) NOT NULL,
  `company` VARCHAR(255),
  `description` TEXT,
  `location` VARCHAR(255),
  `job_type` VARCHAR(50),
  `salary_range` VARCHAR(100),
  `requirements` TEXT,
  `posted_by` INT,
  `posted_date` DATE,
  `deadline` DATE,
  `status` VARCHAR(50),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Deleted Job Table (Archive)
CREATE TABLE IF NOT EXISTS `deleted_job` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `job_title` VARCHAR(255) NOT NULL,
  `company` VARCHAR(255),
  `deleted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `archived_data` JSON
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- News Table
CREATE TABLE IF NOT EXISTS `news` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `content` LONGTEXT,
  `author` VARCHAR(255),
  `image_path` VARCHAR(255),
  `category` VARCHAR(100),
  `published_date` DATE,
  `status` VARCHAR(50),
  `views` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Deleted News Table (Archive)
CREATE TABLE IF NOT EXISTS `deleted_news` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `deleted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `archived_data` JSON
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Survey Set Table
CREATE TABLE IF NOT EXISTS `survey_set` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `survey_title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `created_by` INT,
  `created_date` DATE,
  `deadline` DATE,
  `status` VARCHAR(50),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Deleted Survey Set Table (Archive)
CREATE TABLE IF NOT EXISTS `deleted_survey_set` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `survey_title` VARCHAR(255) NOT NULL,
  `deleted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `archived_data` JSON
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Survey Questions/Answers Table
CREATE TABLE IF NOT EXISTS `survey_answers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `survey_id` INT NOT NULL,
  `alumni_id` INT NOT NULL,
  `question_number` INT,
  `answer_text` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`survey_id`) REFERENCES `survey_set`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Category Table
CREATE TABLE IF NOT EXISTS `category` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Gallery Table
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `gallery_name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `event_id` INT,
  `created_date` DATE,
  `status` VARCHAR(50),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Deleted Gallery Table (Archive)
CREATE TABLE IF NOT EXISTS `deleted_gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `gallery_name` VARCHAR(255) NOT NULL,
  `deleted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `archived_data` JSON
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Gallery View/Images Table
CREATE TABLE IF NOT EXISTS `gallery_view` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `gallery_id` INT NOT NULL,
  `image_path` VARCHAR(255),
  `image_title` VARCHAR(255),
  `image_description` TEXT,
  `uploaded_date` DATE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`gallery_id`) REFERENCES `gallery`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Application/APK Version Table
CREATE TABLE IF NOT EXISTS `application` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `app_name` VARCHAR(255) NOT NULL,
  `version` VARCHAR(50),
  `build_number` INT,
  `release_date` DATE,
  `download_link` VARCHAR(255),
  `description` TEXT,
  `file_path` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact Query Table
CREATE TABLE IF NOT EXISTS `contact_query` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255),
  `phone` VARCHAR(20),
  `subject` VARCHAR(255),
  `message` LONGTEXT,
  `status` VARCHAR(50),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Logs Table
CREATE TABLE IF NOT EXISTS `logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT,
  `action` VARCHAR(255),
  `details` LONGTEXT,
  `ip_address` VARCHAR(45),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- IP Blocking Table (for security)
CREATE TABLE IF NOT EXISTS `blocked_ips` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `ip_address` VARCHAR(45) UNIQUE,
  `reason` VARCHAR(255),
  `blocked_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Users/Accounts Table (for authentication)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) UNIQUE,
  `email` VARCHAR(255) UNIQUE,
  `password_hash` VARCHAR(255),
  `full_name` VARCHAR(255),
  `user_type` VARCHAR(50),
  `is_active` BOOLEAN DEFAULT TRUE,
  `last_login` DATETIME,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create indices for better query performance
CREATE INDEX idx_alumni_email ON alumni(email);
CREATE INDEX idx_alumni_batch ON alumni(batch);
CREATE INDEX idx_alumni_department ON alumni(department);
CREATE INDEX idx_event_date ON event(event_date);
CREATE INDEX idx_job_company ON job(company);
CREATE INDEX idx_news_published ON news(published_date);
CREATE INDEX idx_contact_email ON contact_query(email);
CREATE INDEX idx_logs_user ON logs(user_id);
CREATE INDEX idx_logs_timestamp ON logs(created_at);
