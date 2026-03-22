<?php

class User extends Model
{
    // Register logic updated for Two-Table structure
    public function register($data)
    {
        try {
            $this->db->beginTransaction();

            $status = ($data['role'] == 'provider') ? 'pending' : 'active';
            $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);

            // 1. Insert into users table (Login Info)
            $query = "INSERT INTO users (full_name, email, password, role, status) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                $data['full_name'],
                $data['email'],
                $hashed_password,
                $data['role'],
                $status
            ]);

            $userId = $this->db->lastInsertId();

            if ($data['role'] === 'provider') {
                $queryProfile = "INSERT INTO provider_profiles (user_id, business_name, slug, category_id, phone_number, address, service_description) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmtProfile = $this->db->prepare($queryProfile);
                $stmtProfile->execute([
                    $userId,
                    $data['business_name'] ?? 'New Business',
                    $this->generateUniqueProviderSlug($data['business_name'] ?? 'New Business'),
                    $data['category_id'] ?? null,
                    $data['phone_number'] ?? null,
                    $data['address'] ?? null,
                    $data['service_description'] ?? null
                ]);
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    // Updated to pull data from both tables
    public function getProvidersByStatus($status)
    {
        $query = "SELECT u.*, p.business_name, p.phone_number, p.address, p.service_description, 
                         p.years_experience, p.instagram_link, p.facebook_link, p.twitter_link, p.website_link,
                         c.name as category_name 
                  FROM users u 
                  JOIN provider_profiles p ON u.id = p.user_id 
                  LEFT JOIN categories c ON p.category_id = c.id
                  WHERE u.role = 'provider'";

        if ($status !== 'all') {
            $query .= " AND u.status = ?";
        }

        $query .= " ORDER BY u.created_at DESC";

        $stmt = $this->db->prepare($query);

        if ($status !== 'all') {
            $stmt->execute([$status]);
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPendingProviders()
    {
        $query = "SELECT u.id, u.full_name, u.email, u.status, u.created_at,
                         p.business_name, p.phone_number, p.address, p.service_description,
                         p.years_experience, p.instagram_link, p.facebook_link, p.twitter_link, p.website_link,
                         c.name as category_name
                  FROM users u 
                  LEFT JOIN provider_profiles p ON u.id = p.user_id 
                  LEFT JOIN categories c ON p.category_id = c.id
                  WHERE u.role = 'provider' AND u.status = 'pending'";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStats()
    {
        $stats = [];
        // Count Customers
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM users WHERE role = 'customer'");
        $stmt->execute();
        $stats['total_customers'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Count Active Providers
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM users WHERE role = 'provider' AND status = 'active'");
        $stmt->execute();
        $stats['active_providers'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Count Pending Providers
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM users WHERE role = 'provider' AND status = 'pending'");
        $stmt->execute();
        $stats['pending_providers'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Total Platform Refunds
        $stmt = $this->db->prepare("SELECT SUM(amount) as total FROM payments WHERE status = 'refunded'");
        $stmt->execute();
        $stats['total_refunds'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?: 0;

        // Total Gross Revenue
        $stmt = $this->db->prepare("SELECT SUM(amount) as total FROM payments WHERE status = 'completed'");
        $stmt->execute();
        $stats['total_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?: 0;

        return $stats;
    }

    public function findByEmail($email)
    {
        $query = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateGoogleId($userId, $googleId)
    {
        $query = "UPDATE users SET google_id = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$googleId, $userId]);
    }

    public function registerGoogle($data)
    {
        $status = 'active';
        $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);

        $query = "INSERT INTO users (full_name, email, password, role, status, google_id, avatar) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['full_name'],
            $data['email'],
            $hashed_password,
            $data['role'],
            $status,
            $data['google_id'],
            $data['avatar']
        ]);
    }

    public function updateStatus($id, $status)
    {
        $query = "UPDATE users SET status = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$status, $id]);
    }

    public function rejectProvider($id, $reason)
    {
        try {
            $this->db->beginTransaction();

            $stmtUser = $this->db->prepare("UPDATE users SET status = 'rejected' WHERE id = ?");
            $stmtUser->execute([$id]);

            $stmtProfile = $this->db->prepare("UPDATE provider_profiles SET status = 'rejected', rejection_reason = ? WHERE user_id = ?");
            $stmtProfile->execute([$reason, $id]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            return false;
        }
    }

    public function resubmitApplication($userId, $data)
    {
        try {
            $this->db->beginTransaction();

            // Reset status in users table
            $stmtUser = $this->db->prepare("UPDATE users SET status = 'pending' WHERE id = ?");
            $stmtUser->execute([$userId]);

            // Update profile and reset rejection reason
            $stmtProfile = $this->db->prepare("UPDATE provider_profiles SET 
                business_name = ?, 
                category_id = ?,
                phone_number = ?, 
                address = ?, 
                service_description = ?,
                status = 'pending',
                rejection_reason = NULL
                WHERE user_id = ?");
                
            $stmtProfile->execute([
                $data['business_name'],
                $data['category_id'],
                $data['phone_number'],
                $data['address'],
                $data['service_description'],
                $userId
            ]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            return false;
        }
    }

    public function delete($id)
    {
        $query = "DELETE FROM users WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }

    public function getBookingAnalytics()
    {
        $analytics = [];
        // Total Successful Bookings
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM appointments WHERE status IN ('confirmed', 'completed')");
        $stmt->execute();
        $analytics['total_bookings'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Bookings per Category
        $query = "SELECT c.name, COUNT(a.id) as count 
                  FROM appointments a
                  JOIN services s ON a.service_id = s.id
                  JOIN categories c ON s.category_id = c.id
                  GROUP BY c.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $analytics['category_stats'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Most Booked Services
        $query = "SELECT s.service_name, COUNT(a.id) as booking_count 
                  FROM appointments a 
                  JOIN services s ON a.service_id = s.id 
                  GROUP BY s.id ORDER BY booking_count DESC LIMIT 5";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $analytics['top_services'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $analytics;
    }

    public function getAllUsers()
    {
        $query = "SELECT u.id, u.full_name, u.email, u.role, u.status, u.created_at, p.business_name 
                  FROM users u 
                  LEFT JOIN provider_profiles p ON u.id = p.user_id 
                  ORDER BY u.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getUserById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getProfile($userId)
    {
        $query = "SELECT u.*, p.business_name, p.slug, p.phone_number, p.address, p.service_description, p.category_id, p.years_experience,
                         p.latitude, p.longitude, p.rejection_reason, p.is_onboarded,
                         c.name as category_name,
                         p.instagram_link, p.facebook_link, p.twitter_link, p.website_link
                  FROM users u 
                  JOIN provider_profiles p ON u.id = p.user_id 
                  LEFT JOIN categories c ON p.category_id = c.id
                  WHERE u.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getProviderBySlug($slug)
    {
        $query = "SELECT u.id, u.status FROM users u 
                  JOIN provider_profiles p ON u.id = p.user_id 
                  WHERE p.slug = ? AND u.role = 'provider' AND u.status = 'active'";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function generateUniqueProviderSlug($name, $currentUserId = null)
    {
        $slug = slugify($name);
        $originalSlug = $slug;
        $count = 1;

        while (true) {
            $sql = "SELECT user_id FROM provider_profiles WHERE slug = :slug";
            if ($currentUserId) {
                $sql .= " AND user_id != :id";
            }
            $stmt = $this->db->prepare($sql);
            $params = ['slug' => $slug];
            if ($currentUserId) {
                $params['id'] = $currentUserId;
            }
            $stmt->execute($params);

            if (!$stmt->fetch()) {
                break;
            }
            $slug = $originalSlug . '-' . $count;
            $count++;
        }
        return $slug;
    }
    public function updateResetToken($userId, $token, $expires)
    {
        $stmt = $this->db->prepare("UPDATE users SET reset_token = :token, reset_expires_at = :expires WHERE id = :id");
        return $stmt->execute(['token' => $token, 'expires' => $expires, 'id' => $userId]);
    }

    public function resetPasswordByToken($token, $newPassword, $currentTime)
    {
        // Check if token exists and is not expired
        $stmt = $this->db->prepare("UPDATE users SET password = :pass, reset_token = NULL, reset_expires_at = NULL 
                                WHERE reset_token = :token AND reset_expires_at > :now");
        $stmt->execute(['pass' => $newPassword, 'token' => $token, 'now' => $currentTime]);
        return $stmt->rowCount() > 0;
    }
    public function getUserByToken($token)
    {
        $stmt = $this->db->prepare("SELECT full_name, email FROM users WHERE reset_token = :token");
        $stmt->execute(['token' => $token]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getUserByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function updateProfile($userId, $data)
    {
        try {
            $this->db->beginTransaction();

            $stmtUser = $this->db->prepare("UPDATE users SET full_name = ?, avatar = ? WHERE id = ?");
            $stmtUser->execute([$data['full_name'], $data['avatar'] ?? null, $userId]);

            $stmtProfile = $this->db->prepare("UPDATE provider_profiles SET 
                business_name = ?, slug = ?, phone_number = ?, address = ?, service_description = ?,
                years_experience = ?,
                instagram_link = ?, facebook_link = ?, twitter_link = ?, website_link = ?,
                latitude = ?, longitude = ?
                WHERE user_id = ?");
            $stmtProfile->execute([
                $data['business_name'],
                $this->generateUniqueProviderSlug($data['business_name'], $userId),
                $data['phone_number'],
                $data['address'],
                $data['service_description'],
                $data['years_experience'] ?? 0,
                $data['instagram_link'] ?? null,
                $data['facebook_link'] ?? null,
                $data['twitter_link'] ?? null,
                $data['website_link'] ?? null,
                $data['latitude'] ?? null,
                $data['longitude'] ?? null,
                $userId
            ]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction())
                $this->db->rollBack();
            return false;
        }
    }
    public function getAllAdmins()
    {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE role = 'admin'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCustomerProfile($userId)
    {
        $query = "SELECT u.*, cp.first_name, cp.last_name, cp.mobile_number, cp.age, cp.gender, cp.address, cp.city, cp.pincode 
                  FROM users u 
                  LEFT JOIN customer_profiles cp ON u.id = cp.user_id 
                  WHERE u.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);

        // Auto-create profile if missing
        if ($profile && is_null($profile['mobile_number']) && $profile['role'] === 'customer') {
            $check = $this->db->prepare("SELECT id FROM customer_profiles WHERE user_id = ?");
            $check->execute([$userId]);
            if (!$check->fetch()) {
                $this->db->prepare("INSERT INTO customer_profiles (user_id) VALUES (?)")->execute([$userId]);
                // Re-fetch now that profile is created
                $stmt->execute([$userId]);
                $profile = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        }

        return $profile;
    }

    public function updateCustomerProfile($userId, $data)
    {
        try {
            $this->db->beginTransaction();

            // Update users table
            $stmtUser = $this->db->prepare("UPDATE users SET full_name = ?, avatar = ? WHERE id = ?");
            $stmtUser->execute([$data['full_name'], $data['avatar'] ?? null, $userId]);

            // Update customer_profiles table
            $stmtProfile = $this->db->prepare("UPDATE customer_profiles SET 
                first_name = ?, last_name = ?, mobile_number = ?, age = ?, 
                gender = ?, address = ?, city = ?, pincode = ?
                WHERE user_id = ?");

            $stmtProfile->execute([
                $data['first_name'] ?? null,
                $data['last_name'] ?? null,
                $data['mobile_number'] ?? null,
                $data['age'] ?? null,
                $data['gender'] ?? 'prefer_not_to_say',
                $data['address'] ?? null,
                $data['city'] ?? null,
                $data['pincode'] ?? null,
                $userId
            ]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction())
                $this->db->rollBack();
            return false;
        }
    }
}