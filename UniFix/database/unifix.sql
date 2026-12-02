-- UniFix Campus Complaint & Service Management System
-- XAMPP / phpMyAdmin compatible import file
-- IMPORTANT: Select the database `unifix_db` in phpMyAdmin before importing.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS feedback;
DROP TABLE IF EXISTS complaint_logs;
DROP TABLE IF EXISTS complaints;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(25) DEFAULT NULL,
    user_code VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','staff','admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    UNIQUE KEY uq_users_code (user_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE complaints (
    id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    category VARCHAR(80) NOT NULL,
    location VARCHAR(255) NOT NULL,
    priority ENUM('Low','Medium','High','Urgent') NOT NULL DEFAULT 'Medium',
    description TEXT NOT NULL,
    status ENUM('Pending','Assigned','In Progress','Resolved') NOT NULL DEFAULT 'Pending',
    assigned_staff_id INT DEFAULT NULL,
    resolution_remarks TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_complaints_user (user_id),
    KEY idx_complaints_staff (assigned_staff_id),
    KEY idx_complaints_status (status),
    CONSTRAINT fk_complaints_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_complaints_staff
        FOREIGN KEY (assigned_staff_id) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE complaint_logs (
    id INT NOT NULL AUTO_INCREMENT,
    complaint_id INT NOT NULL,
    user_id INT NOT NULL,
    action_note TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_logs_complaint (complaint_id),
    CONSTRAINT fk_logs_complaint
        FOREIGN KEY (complaint_id) REFERENCES complaints(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_logs_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE feedback (
    id INT NOT NULL AUTO_INCREMENT,
    complaint_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_feedback_complaint (complaint_id),
    KEY idx_feedback_user (user_id),
    CONSTRAINT fk_feedback_complaint
        FOREIGN KEY (complaint_id) REFERENCES complaints(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_feedback_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Local demonstration accounts
-- Password for both accounts: password
INSERT INTO users
    (name, email, phone, user_code, password, role)
VALUES
    (
        'UniFix Administrator',
        'admin@unifix.local',
        NULL,
        'ADMIN-001',
        '$2y$12$vmHXaCiI3C1vJydKLmgmnu8hXl.7FCn2wEt90jbR5YFIsGokXn/ka',
        'admin'
    ),
    (
        'UniFix Staff',
        'staff@unifix.local',
        NULL,
        'STAFF-001',
        '$2y$12$vmHXaCiI3C1vJydKLmgmnu8hXl.7FCn2wEt90jbR5YFIsGokXn/ka',
        'staff'
    );

-- End of UniFix database setup.
