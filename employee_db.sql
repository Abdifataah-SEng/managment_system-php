CREATE DATABASE IF NOT EXISTS employee_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE employee_db;

CREATE TABLE IF NOT EXISTS main_table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    position VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL DEFAULT 'General',
    salary DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    hired_on DATE DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_employee_status (status),
    INDEX idx_employee_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO main_table (id, name, email, phone, position, department, salary, status, hired_on) VALUES
(1, 'Ahmed Ali', 'ahmed@gmail.com', '0612345678', 'Manager', 'Operations', 800.00, 'Active', '2025-01-15'),
(2, 'Mohamed Hassan', 'mohamed@gmail.com', '0612345679', 'Accountant', 'Finance', 600.00, 'Active', '2025-02-01'),
(3, 'Ali Yusuf', 'ali@gmail.com', '0612345680', 'Developer', 'Technology', 700.00, 'Inactive', '2025-03-10'),
(4, 'Omar Ahmed', 'omar@gmail.com', '0612345681', 'HR Officer', 'Human Resources', 500.00, 'Active', '2025-04-01'),
(5, 'Hassan Abdi', 'hassan@gmail.com', '0612345682', 'Designer', 'Design', 550.00, 'Inactive', '2025-05-20'),
(7, 'Saki', 'saki@gmail.com', '06344567', 'Manager', 'Operations', 500.00, 'Active', '2025-06-01');

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','manager','employee') NOT NULL DEFAULT 'admin',
    employee_id INT DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_user_employee FOREIGN KEY (employee_id) REFERENCES main_table(id) ON DELETE SET NULL,
    INDEX idx_user_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO admin (id, username, password, role, employee_id, is_active) VALUES
(1, 'admin', '$2y$12$mR59WAMv8AtMZYv/OSNDz.XLsBPhiMVvj7kUS4tuNd7ppcWoOS83e', 'admin', NULL, 1),
(2, 'manager', '$2y$12$u4YXLxZEUwbWOkt3Ca/U8.tPTBF.AKu2.IaD2IOZ4.Ii0loKiAOFO', 'manager', NULL, 1),
(3, 'employee', '$2y$12$LAryYeH445YbSnDIvKOTGugiF9PR2b4hyiNjvhTS7oNFLtRJz8t42', 'employee', 1, 1);

CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    work_date DATE NOT NULL,
    regular_hours DECIMAL(4,2) NOT NULL DEFAULT 0.00,
    overtime_hours DECIMAL(4,2) NOT NULL DEFAULT 0.00,
    notes VARCHAR(255) DEFAULT NULL,
    recorded_by INT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_attendance_employee_day (employee_id, work_date),
    INDEX idx_attendance_date (work_date),
    CONSTRAINT fk_attendance_employee FOREIGN KEY (employee_id) REFERENCES main_table(id) ON DELETE CASCADE,
    CONSTRAINT fk_attendance_user FOREIGN KEY (recorded_by) REFERENCES admin(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payroll (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    period_start DATE NOT NULL,
    period_end DATE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Paid') NOT NULL DEFAULT 'Pending',
    paid_at DATE DEFAULT NULL,
    notes VARCHAR(255) DEFAULT NULL,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_payroll_period (period_start, period_end),
    INDEX idx_payroll_status (status),
    CONSTRAINT fk_payroll_employee FOREIGN KEY (employee_id) REFERENCES main_table(id) ON DELETE CASCADE,
    CONSTRAINT fk_payroll_user FOREIGN KEY (created_by) REFERENCES admin(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS finance_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('Income','Expense') NOT NULL,
    category VARCHAR(80) NOT NULL,
    description VARCHAR(255) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    transaction_date DATE NOT NULL,
    employee_id INT DEFAULT NULL,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_finance_type_date (type, transaction_date),
    CONSTRAINT fk_finance_employee FOREIGN KEY (employee_id) REFERENCES main_table(id) ON DELETE SET NULL,
    CONSTRAINT fk_finance_user FOREIGN KEY (created_by) REFERENCES admin(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO attendance (id, employee_id, work_date, regular_hours, overtime_hours, notes, recorded_by) VALUES
(1, 1, '2026-12-22', 8.00, 1.00, 'Quarter close support', 1),
(2, 2, '2026-12-22', 8.00, 0.00, 'Regular shift', 1),
(3, 4, '2026-12-22', 7.50, 0.00, 'Regular shift', 1),
(4, 7, '2026-12-22', 8.00, 0.50, 'Team handover', 1);

INSERT IGNORE INTO payroll (id, employee_id, period_start, period_end, amount, status, paid_at, notes, created_by) VALUES
(1, 1, '2026-12-01', '2026-12-31', 800.00, 'Paid', '2026-12-25', 'Demo payroll record', 1),
(2, 2, '2026-12-01', '2026-12-31', 600.00, 'Paid', '2026-12-25', 'Demo payroll record', 1),
(3, 4, '2026-12-01', '2026-12-31', 500.00, 'Pending', NULL, 'Demo payroll record', 1);

INSERT IGNORE INTO finance_transactions (id, type, category, description, amount, transaction_date, created_by) VALUES
(1, 'Income', 'Client revenue', 'December service revenue (demo)', 9000.00, '2026-12-20', 1),
(2, 'Expense', 'Office', 'Office rent (demo)', 1200.00, '2026-12-05', 1),
(3, 'Expense', 'Supplies', 'Office supplies (demo)', 300.00, '2026-12-12', 1);
