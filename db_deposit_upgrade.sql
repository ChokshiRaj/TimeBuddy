-- ============================================================
-- TimeBuddy: Deposit Payment System Upgrade
-- Run this script once to upgrade your database schema
-- ============================================================

-- 1. Add refund tracking columns to payments table
ALTER TABLE `payments`
    ADD COLUMN IF NOT EXISTS `refund_id` VARCHAR(100) NULL COMMENT 'Razorpay refund ID (e.g. rfnd_xxx)',
    ADD COLUMN IF NOT EXISTS `refund_amount` DECIMAL(10,2) DEFAULT 0.00 COMMENT 'Amount actually refunded',
    ADD COLUMN IF NOT EXISTS `refund_policy_applied` ENUM('full','partial','none') NULL COMMENT 'Which refund tier was applied';

-- 2. Add 'pending_payment' to appointments.status enum if not already present
-- (Safe to run even if already done)
ALTER TABLE `appointments`
    MODIFY COLUMN `status` ENUM('pending','confirmed','completed','cancelled','rescheduled','pending_payment') DEFAULT 'pending';

-- 3. Add 'refunded' to appointments.payment_status enum if not already present
ALTER TABLE `appointments`
    MODIFY COLUMN `payment_status` ENUM('unpaid','partially_paid','paid','refunded') DEFAULT 'unpaid';

-- 4. Add a refund_policy column to provider_settings so providers can configure
--    their own time-based refund tiers (48h=full, 24h=half, <24h=none)
ALTER TABLE `provider_settings`
    ADD COLUMN IF NOT EXISTS `refund_policy` ENUM('standard','strict','flexible') DEFAULT 'standard'
    COMMENT 'standard=48h full/24h half/less=none, strict=always none, flexible=always full';

-- 5. Ensure advance_payment_options has a "None" option
INSERT IGNORE INTO `advance_payment_options` (`id`, `type`, `value`, `label`) VALUES
(1, 'fixed', 0.00, 'No Advance — Pay Full at Service'),
(2, 'fixed', 20.00, '₹20 Fixed Deposit'),
(3, 'fixed', 50.00, '₹50 Fixed Deposit'),
(4, 'fixed', 100.00, '₹100 Fixed Deposit'),
(5, 'fixed', 200.00, '₹200 Fixed Deposit'),
(6, 'percentage', 10.00, '10% of Service Price'),
(7, 'percentage', 20.00, '20% of Service Price'),
(8, 'percentage', 25.00, '25% of Service Price'),
(9, 'percentage', 50.00, '50% of Service Price');

-- 6. Add webhook secret to settings if not present
INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`) VALUES
('razorpay_webhook_secret', ''),
('razorpay_key_id', ''),
('razorpay_key_secret', ''),
('razorpay_sandbox', 'on');
