-- HR Policies module tables
-- Run on server: mysql -u root -p saashrms < migration_hr_policies.sql

CREATE TABLE IF NOT EXISTS hr_policies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    category ENUM('general','attendance','leave','payroll','conduct','safety','benefits','other') DEFAULT 'general',
    description TEXT,
    content LONGTEXT NOT NULL,
    version VARCHAR(20) DEFAULT '1.0',
    effective_date DATE NOT NULL,
    is_mandatory TINYINT(1) DEFAULT 1,
    is_active TINYINT(1) DEFAULT 1,
    created_by INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_policy_company (company_id),
    INDEX idx_policy_active (company_id, is_active)
);

CREATE TABLE IF NOT EXISTS hr_policy_acknowledgements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    policy_id INT NOT NULL,
    employee_id INT NOT NULL,
    company_id INT NOT NULL,
    acknowledged_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    UNIQUE KEY uk_policy_employee (policy_id, employee_id),
    INDEX idx_ack_employee (employee_id, company_id)
);
