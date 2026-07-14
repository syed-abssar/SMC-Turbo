-- SMC Turbo Sample Seed Data
-- For development and testing purposes only.
-- WARNING: Passwords are in plaintext for development only.
-- In production, use password_hash() and never commit real credentials.

USE `smc_turbo`;

-- -----------------------------------------------------------
-- Admin account
-- -----------------------------------------------------------
INSERT INTO `admin_login` (`username`, `email`, `password`) VALUES
('admin', 'admin@smcturbo.com', 'admin123');

-- -----------------------------------------------------------
-- Sample user
-- -----------------------------------------------------------
INSERT INTO `sgin_up` (`username`, `email`, `password`, `refer_id`, `verfy_isset`, `total_amount`) VALUES
('johndoe', 'john@example.com', 'password123', 'REF001', '11', 1000.00);

-- -----------------------------------------------------------
-- Investment plans
-- -----------------------------------------------------------
INSERT INTO `plans` (`package_name`, `package_price`, `pkg_weekly`, `pkg_total`) VALUES
('Starter Plan',   '50',   '5',  '60'),
('Silver Plan',    '100',  '12', '140'),
('Gold Plan',      '250',  '30', '350'),
('Diamond Plan',   '500',  '65', '750');
