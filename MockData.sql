-- TimeBuddy Mock Customer Data
-- All customer passwords are: password

-- 1. Insert Customer Users
-- We use IGNORE to avoid errors if you run this multiple times
INSERT IGNORE INTO `users` (`full_name`, `email`, `password`, `role`, `status`, `created_at`) VALUES
('Alice Wonderland', 'alice@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active', NOW()),
('Bob Builder', 'bob@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active', NOW()),
('Charlie Brown', 'charlie@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active', NOW()),
('David Miller', 'david@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active', NOW()),
('Eva Green', 'eva@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active', NOW());

-- 2. Insert Customer Profiles
-- Link the users we just created to their profile details
INSERT IGNORE INTO `customer_profiles` (`user_id`, `first_name`, `last_name`, `mobile_number`, `created_at`)
SELECT id, SUBSTRING_INDEX(full_name, ' ', 1), SUBSTRING_INDEX(full_name, ' ', -1), '9876543210', NOW()
FROM users WHERE role = 'customer' 
AND id NOT IN (SELECT user_id FROM customer_profiles);

-- 3. Link Customers to your existing Provider
-- This automatically finds your first provider and creates 5 appointments
-- This is what populates your "Client Directory"
SET @provider_id = (SELECT id FROM users WHERE role = 'provider' LIMIT 1);
SET @service_id = (SELECT id FROM services WHERE provider_id = @provider_id LIMIT 1);

INSERT IGNORE INTO `appointments` (`customer_id`, `provider_id`, `service_id`, `appointment_date`, `start_time`, `end_time`, `status`, `created_at`)
SELECT id, @provider_id, @service_id, CURDATE(), '10:00:00', '10:30:00', 'confirmed', NOW()
FROM users WHERE role = 'customer'
AND id NOT IN (SELECT customer_id FROM appointments WHERE provider_id = @provider_id);

-- 4. Add Professional Client Notes
INSERT IGNORE INTO `provider_client_notes` (`provider_id`, `customer_id`, `note`, `created_at`)
SELECT @provider_id, id, 'Regular customer, prefers morning appointments. Always on time.', NOW()
FROM users WHERE role = 'customer'
AND id NOT IN (SELECT customer_id FROM provider_client_notes WHERE provider_id = @provider_id);
