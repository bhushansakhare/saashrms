-- Migration: Align database schema with application code
-- Run this AFTER schema.sql has been imported

-- 1. Tasks: add created_by, rename completed_date to completed_at, change priority enum
ALTER TABLE `tasks` ADD COLUMN `created_by` INT NULL AFTER `assigned_by`;
ALTER TABLE `tasks` CHANGE COLUMN `completed_date` `completed_at` DATETIME NULL;
ALTER TABLE `tasks` MODIFY COLUMN `priority` ENUM('low','medium','high','urgent') DEFAULT 'medium';

-- 2. Attendance: add marked_by and updated_at
ALTER TABLE `attendance` ADD COLUMN `marked_by` INT NULL;
ALTER TABLE `attendance` ADD COLUMN `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- 3. Shifts: rename grace_period_minutes to grace_minutes
ALTER TABLE `shifts` CHANGE COLUMN `grace_period_minutes` `grace_minutes` INT DEFAULT 15;

-- 4. Departments: rename manager_id to department_head_id
ALTER TABLE `departments` CHANGE COLUMN `manager_id` `department_head_id` INT NULL;

-- 5. Leave types: rename columns, make code optional
ALTER TABLE `leave_types` CHANGE COLUMN `days_allowed` `days_per_year` INT NOT NULL DEFAULT 12;
ALTER TABLE `leave_types` CHANGE COLUMN `carry_forward_max` `max_carry_days` INT DEFAULT 0;
ALTER TABLE `leave_types` MODIFY COLUMN `code` VARCHAR(10) NULL;

-- 6. Leave balances: rename remaining_days to balance_days, add carried_forward
ALTER TABLE `leave_balances` CHANGE COLUMN `remaining_days` `balance_days` DECIMAL(5,1) DEFAULT 0.0;
ALTER TABLE `leave_balances` ADD COLUMN `carried_forward` DECIMAL(5,1) DEFAULT 0.0;

-- 7. Leave requests: rename approval_remarks to admin_remarks
ALTER TABLE `leave_requests` CHANGE COLUMN `approval_remarks` `admin_remarks` TEXT;

-- 8. KPI master: rename measurement_unit to unit
ALTER TABLE `kpi_master` CHANGE COLUMN `measurement_unit` `unit` VARCHAR(50);

-- 9. Employee KPIs: rename achieved_value to actual_value
ALTER TABLE `employee_kpis` CHANGE COLUMN `achieved_value` `actual_value` DECIMAL(10,2) DEFAULT 0.00;

-- 10. Performance goals: add columns, modify status enum
ALTER TABLE `performance_goals` ADD COLUMN `review_period_id` INT NULL AFTER `employee_id`;
ALTER TABLE `performance_goals` CHANGE COLUMN `end_date` `due_date` DATE NULL;
ALTER TABLE `performance_goals` MODIFY COLUMN `status` ENUM('pending','draft','active','in_progress','completed','cancelled') DEFAULT 'pending';
ALTER TABLE `performance_goals` ADD COLUMN `achievement_value` VARCHAR(255) NULL;
ALTER TABLE `performance_goals` ADD COLUMN `self_score` DECIMAL(5,2) DEFAULT 0.00;
ALTER TABLE `performance_goals` MODIFY COLUMN `target_value` VARCHAR(255) DEFAULT '0';

-- 11. Performance reviews: rename comments to reviewer_comments, update status enum
ALTER TABLE `performance_reviews` CHANGE COLUMN `comments` `reviewer_comments` TEXT;
ALTER TABLE `performance_reviews` MODIFY COLUMN `status` ENUM('draft','submitted','acknowledged','completed') DEFAULT 'draft';

-- 12. Onboarding templates: add department_id
ALTER TABLE `onboarding_templates` ADD COLUMN `department_id` INT NULL AFTER `company_id`;

-- 13. Onboarding tasks: add template_id, rename task_name to title, add missing columns
ALTER TABLE `onboarding_tasks` ADD COLUMN `template_id` INT NULL AFTER `company_id`;
ALTER TABLE `onboarding_tasks` CHANGE COLUMN `task_name` `title` VARCHAR(255) NOT NULL;
ALTER TABLE `onboarding_tasks` ADD COLUMN `description` TEXT AFTER `title`;
ALTER TABLE `onboarding_tasks` ADD COLUMN `due_days` INT DEFAULT 7;
ALTER TABLE `onboarding_tasks` ADD COLUMN `sort_order` INT DEFAULT 0;
ALTER TABLE `onboarding_tasks` MODIFY COLUMN `category` ENUM('documentation','training','it_setup','policy','introduction','other','general','hr','it','admin') DEFAULT 'other';
ALTER TABLE `onboarding_tasks` MODIFY COLUMN `employee_id` INT NULL;

-- 14. Review periods: add type column
ALTER TABLE `review_periods` ADD COLUMN `type` ENUM('annual','semi_annual','quarterly','monthly') DEFAULT 'annual' AFTER `name`;

-- 15. Salary components: rename percentage_of to percentage_of_basic
ALTER TABLE `salary_components` CHANGE COLUMN `percentage_of` `percentage_of_basic` VARCHAR(50) NULL;

-- 16. Exit interviews: rename columns to match code
ALTER TABLE `exit_interviews` CHANGE COLUMN `reason_for_leaving` `exit_reason` TEXT;
ALTER TABLE `exit_interviews` CHANGE COLUMN `rating` `overall_experience` DECIMAL(3,1) DEFAULT 0.0;

-- 17. Tax declarations: rename approved_amount to verified_amount
ALTER TABLE `tax_declarations` CHANGE COLUMN `approved_amount` `verified_amount` DECIMAL(12,2) DEFAULT 0.00;

-- 18. Payroll runs: add total_basic, extend status enum
ALTER TABLE `payroll_runs` ADD COLUMN `total_basic` DECIMAL(14,2) DEFAULT 0.00 AFTER `total_employees`;
ALTER TABLE `payroll_runs` MODIFY COLUMN `status` ENUM('draft','processing','completed','cancelled','finalized') DEFAULT 'draft';

-- 19. Payslips: add payroll_run_id, rename payslip_number to slip_number
ALTER TABLE `payslips` ADD COLUMN `payroll_run_id` INT NULL AFTER `payroll_detail_id`;
ALTER TABLE `payslips` CHANGE COLUMN `payslip_number` `slip_number` VARCHAR(50) NOT NULL;
