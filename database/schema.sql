-- HRMS SaaS Platform - Complete Database Schema
-- Database: saashrms

CREATE DATABASE IF NOT EXISTS `saashrms` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `saashrms`;

-- ============================================
-- PLATFORM TABLES
-- ============================================

CREATE TABLE `companies` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) UNIQUE,
    `email` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20),
    `address` TEXT,
    `city` VARCHAR(100),
    `state` VARCHAR(100),
    `country` VARCHAR(100) DEFAULT 'India',
    `zip_code` VARCHAR(20),
    `logo` VARCHAR(255),
    `website` VARCHAR(255),
    `industry` VARCHAR(100),
    `company_size` VARCHAR(50),
    `subscription_plan` ENUM('free','basic','professional','enterprise') DEFAULT 'free',
    `subscription_status` ENUM('active','expired','cancelled') DEFAULT 'active',
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_is_active` (`is_active`),
    INDEX `idx_subscription` (`subscription_plan`, `subscription_status`)
) ENGINE=InnoDB;

CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NULL,
    `employee_id` INT NULL,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20),
    `role` ENUM('super_admin','company_admin','hr_manager','department_manager','finance_admin','employee') NOT NULL DEFAULT 'employee',
    `avatar` VARCHAR(255),
    `api_token` VARCHAR(255) NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `last_login` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company` (`company_id`),
    INDEX `idx_role` (`role`),
    INDEX `idx_active` (`is_active`),
    INDEX `idx_api_token` (`api_token`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- HR CORE TABLES
-- ============================================

CREATE TABLE `departments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `parent_department_id` INT NULL,
    `manager_id` INT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company` (`company_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`parent_department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `designations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `department_id` INT NULL,
    `description` TEXT,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company` (`company_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `employees` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `user_id` INT NULL,
    `employee_code` VARCHAR(20) NOT NULL,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20),
    `gender` ENUM('male','female','other') NULL,
    `date_of_birth` DATE NULL,
    `marital_status` VARCHAR(20),
    `blood_group` VARCHAR(10),
    `nationality` VARCHAR(50) DEFAULT 'Indian',
    `address` TEXT,
    `city` VARCHAR(100),
    `state` VARCHAR(100),
    `country` VARCHAR(100) DEFAULT 'India',
    `zip_code` VARCHAR(20),
    `department_id` INT NULL,
    `designation_id` INT NULL,
    `reporting_manager_id` INT NULL,
    `date_of_joining` DATE NOT NULL,
    `employment_type` ENUM('full_time','part_time','contract','intern') DEFAULT 'full_time',
    `employment_status` ENUM('active','on_notice','terminated','absconding','retired') DEFAULT 'active',
    `probation_end_date` DATE NULL,
    `confirmation_date` DATE NULL,
    `pan_number` VARCHAR(20),
    `aadhar_number` VARCHAR(20),
    `bank_name` VARCHAR(100),
    `bank_account_number` VARCHAR(50),
    `ifsc_code` VARCHAR(20),
    `emergency_contact_name` VARCHAR(100),
    `emergency_contact_phone` VARCHAR(20),
    `emergency_contact_relation` VARCHAR(50),
    `profile_image` VARCHAR(255),
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company` (`company_id`),
    INDEX `idx_department` (`department_id`),
    INDEX `idx_status` (`employment_status`),
    INDEX `idx_active` (`is_active`),
    INDEX `idx_code` (`employee_code`),
    UNIQUE KEY `uk_company_email` (`company_id`, `email`),
    UNIQUE KEY `uk_company_code` (`company_id`, `employee_code`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`designation_id`) REFERENCES `designations`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`reporting_manager_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `employee_documents` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `document_type` VARCHAR(50) NOT NULL,
    `document_name` VARCHAR(255) NOT NULL,
    `file_path` VARCHAR(500) NOT NULL,
    `file_size` INT DEFAULT 0,
    `uploaded_by` INT NULL,
    `verified_by` INT NULL,
    `verification_status` ENUM('pending','verified','rejected') DEFAULT 'pending',
    `remarks` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- ATTENDANCE & SHIFTS
-- ============================================

CREATE TABLE `shifts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `grace_period_minutes` INT DEFAULT 15,
    `is_night_shift` TINYINT(1) DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company` (`company_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `employee_shifts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `shift_id` INT NOT NULL,
    `effective_from` DATE NOT NULL,
    `effective_to` DATE NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`shift_id`) REFERENCES `shifts`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `attendance` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `attendance_date` DATE NOT NULL,
    `check_in` TIME NULL,
    `check_out` TIME NULL,
    `status` ENUM('present','absent','half_day','late','on_leave','holiday','weekend') NOT NULL DEFAULT 'present',
    `working_hours` DECIMAL(5,2) DEFAULT 0.00,
    `overtime_hours` DECIMAL(5,2) DEFAULT 0.00,
    `remarks` TEXT,
    `ip_address` VARCHAR(45),
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_company_employee_date` (`company_id`, `employee_id`, `attendance_date`),
    INDEX `idx_date` (`attendance_date`),
    INDEX `idx_status` (`status`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `holidays` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `holiday_date` DATE NOT NULL,
    `type` ENUM('public','company','optional') DEFAULT 'public',
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_company_date` (`company_id`, `holiday_date`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- LEAVE MANAGEMENT
-- ============================================

CREATE TABLE `leave_types` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `code` VARCHAR(10) NOT NULL,
    `days_allowed` INT NOT NULL DEFAULT 12,
    `carry_forward` TINYINT(1) DEFAULT 0,
    `carry_forward_max` INT DEFAULT 0,
    `is_paid` TINYINT(1) DEFAULT 1,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company` (`company_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `leave_balances` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `leave_type_id` INT NOT NULL,
    `year` YEAR NOT NULL,
    `total_days` DECIMAL(5,1) DEFAULT 0.0,
    `used_days` DECIMAL(5,1) DEFAULT 0.0,
    `remaining_days` DECIMAL(5,1) DEFAULT 0.0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_employee_type_year` (`company_id`, `employee_id`, `leave_type_id`, `year`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `leave_requests` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `leave_type_id` INT NOT NULL,
    `from_date` DATE NOT NULL,
    `to_date` DATE NOT NULL,
    `total_days` DECIMAL(4,1) NOT NULL,
    `reason` TEXT,
    `status` ENUM('pending','approved','rejected','cancelled') DEFAULT 'pending',
    `approved_by` INT NULL,
    `approval_remarks` TEXT,
    `applied_on` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `approved_on` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_dates` (`from_date`, `to_date`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- PAYROLL & COMPENSATION
-- ============================================

CREATE TABLE `salary_components` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `type` ENUM('earning','deduction') NOT NULL,
    `is_taxable` TINYINT(1) DEFAULT 0,
    `is_fixed` TINYINT(1) DEFAULT 1,
    `calculation_type` ENUM('fixed','percentage') DEFAULT 'fixed',
    `percentage_of` VARCHAR(50) NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company` (`company_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `employee_salary` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `basic_salary` DECIMAL(12,2) NOT NULL,
    `gross_salary` DECIMAL(12,2) NOT NULL,
    `net_salary` DECIMAL(12,2) NOT NULL,
    `ctc` DECIMAL(12,2) DEFAULT 0.00,
    `effective_from` DATE NOT NULL,
    `is_current` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    INDEX `idx_current` (`is_current`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `employee_salary_components` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_salary_id` INT NOT NULL,
    `component_id` INT NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_salary_id`) REFERENCES `employee_salary`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`component_id`) REFERENCES `salary_components`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `payroll_runs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `payroll_month` TINYINT NOT NULL,
    `payroll_year` SMALLINT NOT NULL,
    `status` ENUM('draft','processing','completed','cancelled') DEFAULT 'draft',
    `total_employees` INT DEFAULT 0,
    `total_gross` DECIMAL(14,2) DEFAULT 0.00,
    `total_deductions` DECIMAL(14,2) DEFAULT 0.00,
    `total_net` DECIMAL(14,2) DEFAULT 0.00,
    `processed_by` INT NULL,
    `processed_at` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company_period` (`company_id`, `payroll_month`, `payroll_year`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `payroll_details` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `payroll_run_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `basic_salary` DECIMAL(12,2) DEFAULT 0.00,
    `gross_salary` DECIMAL(12,2) DEFAULT 0.00,
    `total_deductions` DECIMAL(12,2) DEFAULT 0.00,
    `net_salary` DECIMAL(12,2) DEFAULT 0.00,
    `working_days` INT DEFAULT 0,
    `present_days` DECIMAL(5,1) DEFAULT 0.0,
    `leave_days` DECIMAL(5,1) DEFAULT 0.0,
    `overtime_hours` DECIMAL(6,2) DEFAULT 0.00,
    `overtime_amount` DECIMAL(12,2) DEFAULT 0.00,
    `pf_employee` DECIMAL(12,2) DEFAULT 0.00,
    `pf_employer` DECIMAL(12,2) DEFAULT 0.00,
    `esi_employee` DECIMAL(12,2) DEFAULT 0.00,
    `esi_employer` DECIMAL(12,2) DEFAULT 0.00,
    `professional_tax` DECIMAL(12,2) DEFAULT 0.00,
    `tds` DECIMAL(12,2) DEFAULT 0.00,
    `other_deductions` DECIMAL(12,2) DEFAULT 0.00,
    `other_earnings` DECIMAL(12,2) DEFAULT 0.00,
    `status` ENUM('processed','on_hold','cancelled') DEFAULT 'processed',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_payroll_run` (`payroll_run_id`),
    INDEX `idx_employee` (`employee_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`payroll_run_id`) REFERENCES `payroll_runs`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `payroll_component_details` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `payroll_detail_id` INT NOT NULL,
    `component_id` INT NULL,
    `component_name` VARCHAR(100) NOT NULL,
    `component_type` ENUM('earning','deduction') NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (`payroll_detail_id`) REFERENCES `payroll_details`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `payslips` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `payroll_detail_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `payslip_number` VARCHAR(50) NOT NULL,
    `month` TINYINT NOT NULL,
    `year` SMALLINT NOT NULL,
    `generated_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `downloaded_at` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    UNIQUE KEY `uk_payslip_number` (`payslip_number`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`payroll_detail_id`) REFERENCES `payroll_details`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `reimbursement_claims` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `claim_date` DATE NOT NULL,
    `category` ENUM('travel','food','medical','equipment','other') NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `description` TEXT,
    `receipt_path` VARCHAR(255),
    `status` ENUM('pending','approved','rejected','paid') DEFAULT 'pending',
    `approved_by` INT NULL,
    `approved_at` DATETIME NULL,
    `paid_at` DATETIME NULL,
    `remarks` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    INDEX `idx_status` (`status`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `tax_declarations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `financial_year` VARCHAR(10) NOT NULL,
    `section` VARCHAR(20) NOT NULL,
    `description` VARCHAR(255),
    `declared_amount` DECIMAL(12,2) DEFAULT 0.00,
    `approved_amount` DECIMAL(12,2) DEFAULT 0.00,
    `proof_path` VARCHAR(255),
    `status` ENUM('draft','submitted','approved','rejected') DEFAULT 'draft',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- PERFORMANCE MANAGEMENT
-- ============================================

CREATE TABLE `review_periods` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `status` ENUM('upcoming','active','completed') DEFAULT 'upcoming',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company` (`company_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `performance_goals` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `category` ENUM('individual','team','department','company') DEFAULT 'individual',
    `start_date` DATE NULL,
    `end_date` DATE NULL,
    `weightage` DECIMAL(5,2) DEFAULT 0.00,
    `target_value` DECIMAL(10,2) DEFAULT 0.00,
    `achieved_value` DECIMAL(10,2) DEFAULT 0.00,
    `status` ENUM('draft','active','completed','cancelled') DEFAULT 'draft',
    `progress` INT DEFAULT 0,
    `created_by` INT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    INDEX `idx_status` (`status`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `kpi_master` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `department_id` INT NULL,
    `measurement_unit` VARCHAR(50),
    `target_value` DECIMAL(10,2) DEFAULT 0.00,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company` (`company_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `employee_kpis` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `kpi_id` INT NOT NULL,
    `review_period_id` INT NULL,
    `target_value` DECIMAL(10,2) DEFAULT 0.00,
    `achieved_value` DECIMAL(10,2) DEFAULT 0.00,
    `score` DECIMAL(5,2) DEFAULT 0.00,
    `remarks` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`kpi_id`) REFERENCES `kpi_master`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`review_period_id`) REFERENCES `review_periods`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `performance_reviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `review_period_id` INT NULL,
    `reviewer_id` INT NULL,
    `review_type` ENUM('self','manager','peer','360') DEFAULT 'manager',
    `overall_rating` DECIMAL(3,1) DEFAULT 0.0,
    `strengths` TEXT,
    `improvements` TEXT,
    `comments` TEXT,
    `promotion_recommended` TINYINT(1) DEFAULT 0,
    `increment_recommended` TINYINT(1) DEFAULT 0,
    `increment_percentage` DECIMAL(5,2) DEFAULT 0.00,
    `status` ENUM('draft','submitted','acknowledged') DEFAULT 'draft',
    `submitted_at` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    INDEX `idx_period` (`review_period_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`review_period_id`) REFERENCES `review_periods`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`reviewer_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- TASK MANAGEMENT
-- ============================================

CREATE TABLE `tasks` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `assigned_to` INT NULL,
    `assigned_by` INT NULL,
    `department_id` INT NULL,
    `priority` ENUM('low','medium','high','critical') DEFAULT 'medium',
    `status` ENUM('pending','in_progress','completed','on_hold','cancelled') DEFAULT 'pending',
    `parent_task_id` INT NULL,
    `start_date` DATE NULL,
    `due_date` DATE NULL,
    `completed_date` DATE NULL,
    `estimated_hours` DECIMAL(6,2) DEFAULT 0.00,
    `actual_hours` DECIMAL(6,2) DEFAULT 0.00,
    `is_recurring` TINYINT(1) DEFAULT 0,
    `recurrence_pattern` VARCHAR(50) NULL,
    `progress` INT DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company` (`company_id`),
    INDEX `idx_assigned` (`assigned_to`),
    INDEX `idx_status` (`status`),
    INDEX `idx_priority` (`priority`),
    INDEX `idx_due_date` (`due_date`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`assigned_to`) REFERENCES `employees`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`parent_task_id`) REFERENCES `tasks`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `task_comments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `task_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `comment` TEXT NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`task_id`) REFERENCES `tasks`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `task_time_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `task_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `log_date` DATE NOT NULL,
    `hours` DECIMAL(5,2) NOT NULL,
    `description` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`task_id`) REFERENCES `tasks`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- ONBOARDING & EXIT
-- ============================================

CREATE TABLE `onboarding_templates` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `items` TEXT,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company` (`company_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `onboarding_tasks` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `task_name` VARCHAR(255) NOT NULL,
    `category` ENUM('documentation','training','it_setup','policy','introduction','other') DEFAULT 'other',
    `assigned_to` INT NULL,
    `due_date` DATE NULL,
    `status` ENUM('pending','in_progress','completed') DEFAULT 'pending',
    `completed_at` DATETIME NULL,
    `remarks` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `exit_requests` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `resignation_date` DATE NOT NULL,
    `last_working_date` DATE NULL,
    `reason` TEXT,
    `notice_period_days` INT DEFAULT 30,
    `status` ENUM('pending','approved','in_progress','completed','withdrawn') DEFAULT 'pending',
    `approved_by` INT NULL,
    `approved_at` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    INDEX `idx_status` (`status`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `exit_clearances` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `exit_request_id` INT NOT NULL,
    `department` VARCHAR(100) NOT NULL,
    `cleared_by` INT NULL,
    `status` ENUM('pending','cleared','issues_found') DEFAULT 'pending',
    `remarks` TEXT,
    `cleared_at` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`exit_request_id`) REFERENCES `exit_requests`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `exit_interviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `exit_request_id` INT NOT NULL,
    `conducted_by` INT NULL,
    `interview_date` DATE NULL,
    `reason_for_leaving` TEXT,
    `feedback` TEXT,
    `would_rejoin` TINYINT(1) DEFAULT 0,
    `rating` DECIMAL(3,1) DEFAULT 0.0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`exit_request_id`) REFERENCES `exit_requests`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `asset_assignments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `asset_name` VARCHAR(255) NOT NULL,
    `asset_tag` VARCHAR(50),
    `assigned_date` DATE NOT NULL,
    `return_date` DATE NULL,
    `status` ENUM('assigned','returned','damaged','lost') DEFAULT 'assigned',
    `remarks` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_company_employee` (`company_id`, `employee_id`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- NOTIFICATIONS & LOGS
-- ============================================

CREATE TABLE `notifications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NULL,
    `user_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `message` TEXT,
    `type` ENUM('info','success','warning','danger') DEFAULT 'info',
    `module` VARCHAR(50),
    `reference_id` INT NULL,
    `is_read` TINYINT(1) DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_user_read` (`user_id`, `is_read`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `audit_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NULL,
    `user_id` INT NULL,
    `action_type` VARCHAR(50) NOT NULL,
    `module` VARCHAR(50) NOT NULL,
    `description` TEXT,
    `ip_address` VARCHAR(45),
    `old_values` TEXT,
    `new_values` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_company` (`company_id`),
    INDEX `idx_user` (`user_id`),
    INDEX `idx_module` (`module`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB;

CREATE TABLE `company_settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_company_key` (`company_id`, `setting_key`),
    FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `system_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `level` ENUM('info','warning','error','critical') DEFAULT 'info',
    `message` TEXT,
    `file` VARCHAR(255),
    `line` INT DEFAULT 0,
    `context` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_level` (`level`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB;

-- ============================================
-- DEFAULT DATA
-- ============================================

-- Super Admin user (password: Admin@123)
INSERT INTO `users` (`first_name`, `last_name`, `email`, `password`, `role`, `is_active`, `created_at`)
VALUES ('Super', 'Admin', 'admin@hrms.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 1, NOW());
