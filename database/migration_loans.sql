-- Migration: Add Employee Loans module tables
-- Also adds missing columns for departments and shifts

-- 1. Department code column
ALTER TABLE `departments` ADD COLUMN `code` VARCHAR(20) NULL AFTER `name`;

-- 2. Shift break_duration column
ALTER TABLE `shifts` ADD COLUMN `break_duration` INT DEFAULT 60 AFTER `grace_minutes`;

-- 3. Employee Loans table
CREATE TABLE IF NOT EXISTS `employee_loans` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `loan_type` ENUM('personal','salary_advance','emergency','housing','education','vehicle','other') NOT NULL DEFAULT 'personal',
    `loan_amount` DECIMAL(12,2) NOT NULL,
    `interest_rate` DECIMAL(5,2) DEFAULT 0.00,
    `tenure_months` INT NOT NULL DEFAULT 12,
    `monthly_emi` DECIMAL(12,2) DEFAULT 0.00,
    `total_repayable` DECIMAL(12,2) DEFAULT 0.00,
    `amount_paid` DECIMAL(12,2) DEFAULT 0.00,
    `balance_amount` DECIMAL(12,2) DEFAULT 0.00,
    `start_date` DATE NOT NULL,
    `end_date` DATE NULL,
    `status` ENUM('pending','approved','active','completed','rejected','cancelled') DEFAULT 'pending',
    `approved_by` INT NULL,
    `approved_at` DATETIME NULL,
    `remarks` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Loan Repayments table
CREATE TABLE IF NOT EXISTS `loan_repayments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `loan_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `payment_date` DATE NOT NULL,
    `payment_method` ENUM('salary_deduction','manual','bank_transfer') DEFAULT 'salary_deduction',
    `remarks` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_loan` (`loan_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`loan_id`) REFERENCES `employee_loans`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
