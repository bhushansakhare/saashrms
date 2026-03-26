-- Add shift_id column to employees table (required for attendance check-in shift detection)
-- Run this on the server: mysql -u root -p saashrms < migration_shift_id.sql

ALTER TABLE employees ADD COLUMN shift_id INT NULL AFTER designation_id;
ALTER TABLE employees ADD INDEX idx_emp_shift (shift_id);
