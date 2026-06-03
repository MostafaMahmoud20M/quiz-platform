CREATE DATABASE IF NOT EXISTS quiz_platform;
USE quiz_platform;

-- =========================
-- USERS TABLE
-- =========================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- CATEGORIES TABLE
-- =========================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100)
);

-- =========================
-- QUESTIONS TABLE
-- =========================
CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,

    question_text TEXT NOT NULL,

    question_type ENUM(
        'mcq',
        'true_false',
        'fill_blank'
    ) NOT NULL,

    option_a VARCHAR(255),
    option_b VARCHAR(255),
    option_c VARCHAR(255),
    option_d VARCHAR(255),

    correct_answer VARCHAR(255) NOT NULL,

    difficulty ENUM(
        'easy',
        'medium',
        'hard'
    ) DEFAULT 'easy',

    category_id INT,

    FOREIGN KEY (category_id)
    REFERENCES categories(id)
    ON DELETE CASCADE
);

-- =========================
-- QUIZ ATTEMPTS TABLE
-- =========================
CREATE TABLE quiz_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT,
    category_id INT,

    score INT DEFAULT 0,
    total_questions INT DEFAULT 0,

    attempt_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE,

    FOREIGN KEY (category_id)
    REFERENCES categories(id)
    ON DELETE CASCADE
);

-- =========================
-- ANSWERS TABLE
-- =========================
CREATE TABLE answers (
    id INT AUTO_INCREMENT PRIMARY KEY,

    attempt_id INT,
    question_id INT,

    user_answer VARCHAR(255),

    is_correct BOOLEAN DEFAULT FALSE,

    FOREIGN KEY (attempt_id)
    REFERENCES quiz_attempts(id)
    ON DELETE CASCADE,

    FOREIGN KEY (question_id)
    REFERENCES questions(id)
    ON DELETE CASCADE
);