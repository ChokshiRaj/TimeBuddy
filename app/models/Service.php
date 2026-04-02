<?php
class Service extends Model
{
    public function add($data)
    {
        $sql = "INSERT INTO services (
provider_id, category_id, service_mode_id, service_name, slug, description,
duration, price, contact_phone,
location_address, buffer_time, max_attendees,
status, image_path, image_path_2, image_path_3
) VALUES (
:provider_id, :category_id, :service_mode_id, :service_name, :slug, :description,
:duration, :price, :contact_phone,
:location_address, :buffer_time, :max_attendees,
:status, :image_path, :image_path_2, :image_path_3
)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':provider_id' => $data['provider_id'],
            ':category_id' => $data['category_id'],
            ':service_mode_id' => $data['service_mode_id'] ?? 1,
            ':service_name' => $data['service_name'],
            ':slug' => $this->generateUniqueSlug($data['service_name']),
            ':description' => $data['description'],
            ':duration' => $data['duration'],
            ':price' => $data['price'],
            ':contact_phone' => $data['contact_phone'],
            ':location_address' => $data['location_address'],
            ':buffer_time' => $data['buffer_time'],
            ':max_attendees' => $data['max_attendees'],
            ':status' => $data['status'],
            ':image_path' => $data['image_path'],
            ':image_path_2' => $data['image_path_2'] ?? null,
            ':image_path_3' => $data['image_path_3'] ?? null
        ]);
    }

    /**
     * Count services for a specific provider (used for dashboard stats)
     */
    public function countByProvider($providerId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM services WHERE provider_id = :pid");
        $stmt->execute(['pid' => $providerId]);
        return $stmt->fetchColumn();
    }
    public function getAllByProvider($providerId)
    {
        $sql = "SELECT s.*, c.name as category_name, sm.name as mode_name, sm.icon as mode_icon
FROM services s
JOIN categories c ON s.category_id = c.id
LEFT JOIN service_modes sm ON s.service_mode_id = sm.id
WHERE s.provider_id = :pid
ORDER BY s.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getAllModes()
    {
        $stmt = $this->db->prepare("SELECT * FROM service_modes ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id, $providerId)
    {
        $stmt = $this->db->prepare("SELECT * FROM services WHERE id = :id AND provider_id = :pid");
        $stmt->execute(['id' => $id, 'pid' => $providerId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($data)
    {
        $sql = "UPDATE services SET 
            service_name = :name, 
            slug = :slug,
            category_id = :cat, 
            service_mode_id = :mode, 
            duration = :dur, 
            price = :p, 
            contact_phone = :phone, 
            location_address = :addr,
            description = :desc,
            buffer_time = :buffer,
            max_attendees = :max_at,
            status = :status";

        // Update images if provided
        if (isset($data['image_path']) && $data['image_path'] !== null) {
            $sql .= ", image_path = :image";
        }
        if (isset($data['image_path_2']) && $data['image_path_2'] !== null) {
            $sql .= ", image_path_2 = :image2";
        }
        if (isset($data['image_path_3']) && $data['image_path_3'] !== null) {
            $sql .= ", image_path_3 = :image3";
        }

        $sql .= " WHERE id = :id AND provider_id = :pid";

        $params = [
            'name' => $data['service_name'],
            'slug' => $this->generateUniqueSlug($data['service_name'], $data['id']),
            'cat' => $data['category_id'],
            'mode' => $data['service_mode_id'] ?? 1,
            'dur' => $data['duration'],
            'p' => $data['price'],
            'phone' => $data['contact_phone'],
            'addr' => $data['location_address'],
            'desc' => $data['description'],
            'buffer' => $data['buffer_time'],
            'max_at' => $data['max_attendees'],
            'status' => $data['status'],
            'id' => $data['id'],
            'pid' => $data['provider_id']
        ];

        if (isset($data['image_path']) && $data['image_path'] !== null) {
            $params['image'] = $data['image_path'];
        }
        if (isset($data['image_path_2']) && $data['image_path_2'] !== null) {
            $params['image2'] = $data['image_path_2'];
        }
        if (isset($data['image_path_3']) && $data['image_path_3'] !== null) {
            $params['image3'] = $data['image_path_3'];
        }

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    public function delete($id, $providerId)
    {
        $stmt = $this->db->prepare("DELETE FROM services WHERE id = :id AND provider_id = :pid");
        return $stmt->execute(['id' => $id, 'pid' => $providerId]);
    }

    public function getBySlug($slug)
    {
        $stmt = $this->db->prepare("SELECT * FROM services WHERE slug = :slug AND status = 'active'");
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function generateUniqueSlug($name, $currentId = null)
    {
        $slug = slugify($name);
        $originalSlug = $slug;
        $count = 1;

        while (true) {
            $sql = "SELECT id FROM services WHERE slug = :slug";
            if ($currentId) {
                $sql .= " AND id != :id";
            }
            $stmt = $this->db->prepare($sql);
            $params = ['slug' => $slug];
            if ($currentId) {
                $params['id'] = $currentId;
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

    public function getFeaturedServices($limit = 6)
    {
        $sql = "SELECT s.*, c.name as category_name, p.business_name, u.full_name as provider_name,
                       COALESCE((SELECT AVG(rating) FROM reviews r WHERE r.service_id = s.id), 0) as avg_rating,
                       COALESCE((SELECT COUNT(*) FROM reviews r WHERE r.service_id = s.id), 0) as total_reviews
                FROM services s
                JOIN categories c ON s.category_id = c.id
                JOIN provider_profiles p ON s.provider_id = p.user_id
                JOIN users u ON s.provider_id = u.id
                WHERE s.is_featured = 1 AND s.status = 'active' AND u.status = 'active'
                ORDER BY avg_rating DESC, total_reviews DESC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==================== ADMIN METHODS ====================

    public function searchServices($filters = [], $limit = null, $offset = null)
    {
        $lat = !empty($filters['lat']) ? $filters['lat'] : null;
        $lng = !empty($filters['lng']) ? $filters['lng'] : null;
        $radius = !empty($filters['radius']) ? $filters['radius'] : 50; // default 50km

        $sql = "SELECT s.*, c.name as category_name, p.business_name, p.latitude, p.longitude, 
                       u.avatar as provider_avatar, sm.name as mode_name,
                       COALESCE((SELECT AVG(rating) FROM reviews r WHERE r.service_id = s.id AND r.status = 'approved'), 0) as avg_rating,
                       COALESCE((SELECT COUNT(*) FROM reviews r WHERE r.service_id = s.id AND r.status = 'approved'), 0) as total_reviews,
                       COALESCE((SELECT 
                            CASE 
                                WHEN EXISTS (SELECT 1 FROM provider_special_dates psd WHERE psd.provider_id = s.provider_id AND psd.date = CURDATE()) THEN
                                    (SELECT psd.is_available FROM provider_special_dates psd WHERE psd.provider_id = s.provider_id AND psd.date = CURDATE() AND psd.end_time > CURTIME() LIMIT 1)
                                ELSE
                                    (SELECT sch.is_available FROM provider_schedules sch WHERE sch.provider_id = s.provider_id AND sch.day_of_week = LOWER(DAYNAME(CURDATE())) AND sch.end_time > CURTIME() LIMIT 1)
                            END
                       ), 0) as is_available_today";

        // Distance Calculation (Haversine Formula)
        if ($lat && $lng) {
            $sql .= ", (6371 * acos(cos(radians(:lat)) * cos(radians(p.latitude)) * cos(radians(p.longitude) - radians(:lng)) + sin(radians(:lat)) * sin(radians(p.latitude)))) AS distance";
        } else {
            $sql .= ", NULL as distance";
        }

        $sql .= " FROM services s
                 JOIN categories c ON s.category_id = c.id
                 JOIN provider_profiles p ON s.provider_id = p.user_id
                 JOIN users u ON s.provider_id = u.id
                 LEFT JOIN service_modes sm ON s.service_mode_id = sm.id
                 WHERE s.status = 'active' AND u.status = 'active'";

        $params = [];
        if ($lat && $lng) {
            $params['lat'] = $lat;
            $params['lng'] = $lng;
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND s.category_id = :category_id";
            $params['category_id'] = $filters['category_id'];
        }

        if (!empty($filters['service_mode_id'])) {
            $sql .= " AND s.service_mode_id = :service_mode_id";
            $params['service_mode_id'] = $filters['service_mode_id'];
        }

        if (!empty($filters['min_price'])) {
            $sql .= " AND s.price >= :min_price";
            $params['min_price'] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $sql .= " AND s.price <= :max_price";
            $params['max_price'] = $filters['max_price'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (s.service_name LIKE :search OR p.business_name LIKE :search OR c.name LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        // Ratings filter
        if (!empty($filters['min_rating'])) {
            $sql .= " AND (SELECT AVG(rating) FROM reviews r WHERE r.service_id = s.id AND r.status = 'approved') >= :min_rating";
            $params['min_rating'] = $filters['min_rating'];
        }

        if (!empty($filters['available_now'])) {
            $sql .= " HAVING is_available_today = 1";
            if ($lat && $lng && !empty($filters['radius'])) {
                $sql .= " AND distance <= :radius";
            }
        } elseif ($lat && $lng && !empty($filters['radius'])) {
            $sql .= " HAVING distance <= :radius";
            $params['radius'] = $filters['radius'];
        }

        // Sorting
        $sort = $filters['sort'] ?? 'popularity';
        switch ($sort) {
            case 'price_low':
                $sql .= " ORDER BY s.price ASC";
                break;
            case 'price_high':
                $sql .= " ORDER BY s.price DESC";
                break;
            case 'distance':
                if ($lat && $lng)
                    $sql .= " ORDER BY distance ASC";
                else
                    $sql .= " ORDER BY s.created_at DESC";
                break;
            case 'rating':
                $sql .= " ORDER BY avg_rating DESC, total_reviews DESC";
                break;
            case 'popularity':
            default:
                // Primary sort: Highest rated first, then most reviewed
                $sql .= " ORDER BY avg_rating DESC, total_reviews DESC, s.created_at DESC";
        }

        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
            $params['limit'] = (int) $limit;
            $params['offset'] = (int) $offset;
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => &$val) {
            if ($key === 'limit' || $key === 'offset') {
                $stmt->bindValue($key, $val, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $val);
            }
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countMatchingServices($filters = [])
    {
        $lat = !empty($filters['lat']) ? $filters['lat'] : null;
        $lng = !empty($filters['lng']) ? $filters['lng'] : null;
        $radius = !empty($filters['radius']) ? $filters['radius'] : 50;

        $sql = "SELECT COUNT(*) FROM (
                SELECT s.id, 
                       COALESCE((SELECT 
                            CASE 
                                WHEN EXISTS (SELECT 1 FROM provider_special_dates psd WHERE psd.provider_id = s.provider_id AND psd.date = CURDATE()) THEN
                                    (SELECT psd.is_available FROM provider_special_dates psd WHERE psd.provider_id = s.provider_id AND psd.date = CURDATE() AND psd.end_time > CURTIME() LIMIT 1)
                                ELSE
                                    (SELECT sch.is_available FROM provider_schedules sch WHERE sch.provider_id = s.provider_id AND sch.day_of_week = LOWER(DAYNAME(CURDATE())) AND sch.end_time > CURTIME() LIMIT 1)
                            END
                       ), 0) as is_available_today";

        if ($lat && $lng) {
            $sql .= ", (6371 * acos(cos(radians(:lat)) * cos(radians(p.latitude)) * cos(radians(p.longitude) - radians(:lng)) + sin(radians(:lat)) * sin(radians(p.latitude)))) AS distance";
        }

        $sql .= " FROM services s
                 JOIN categories c ON s.category_id = c.id
                 JOIN provider_profiles p ON s.provider_id = p.user_id
                 JOIN users u ON s.provider_id = u.id
                 WHERE s.status = 'active' AND u.status = 'active'";

        $params = [];
        if ($lat && $lng) {
            $params['lat'] = $lat;
            $params['lng'] = $lng;
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND s.category_id = :category_id";
            $params['category_id'] = $filters['category_id'];
        }

        if (!empty($filters['service_mode_id'])) {
            $sql .= " AND s.service_mode_id = :service_mode_id";
            $params['service_mode_id'] = $filters['service_mode_id'];
        }

        if (!empty($filters['min_price'])) {
            $sql .= " AND s.price >= :min_price";
            $params['min_price'] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $sql .= " AND s.price <= :max_price";
            $params['max_price'] = $filters['max_price'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (s.service_name LIKE :search OR p.business_name LIKE :search OR c.name LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['min_rating'])) {
            $sql .= " AND (SELECT AVG(rating) FROM reviews r WHERE r.service_id = s.id AND r.status = 'approved') >= :min_rating";
            $params['min_rating'] = $filters['min_rating'];
        }

        $sql .= ") as matching_services WHERE 1=1";

        if (!empty($filters['available_now'])) {
            $sql .= " AND is_available_today = 1";
        }
        if ($lat && $lng && !empty($filters['radius'])) {
            $sql .= " AND distance <= :radius";
            $params['radius'] = $filters['radius'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get all services with comprehensive filters and details for admin
     */
    public function getAllServicesAdmin($filters = [])
    {
        $sql = "SELECT s.*, 
                       c.name as category_name, 
                       u.full_name as provider_name,
                       (SELECT COUNT(*) FROM appointments a WHERE a.service_id = s.id) as total_bookings,
                       (SELECT AVG(rating) FROM reviews r WHERE r.service_id = s.id) as avg_rating
                FROM services s
                JOIN categories c ON s.category_id = c.id
                JOIN users u ON s.provider_id = u.id
                WHERE 1=1";

        $params = [];

        if (!empty($filters['category_id'])) {
            $sql .= " AND s.category_id = :category_id";
            $params['category_id'] = $filters['category_id'];
        }

        if (!empty($filters['provider_id'])) {
            $sql .= " AND s.provider_id = :provider_id";
            $params['provider_id'] = $filters['provider_id'];
        }

        if (!empty($filters['status'])) {
            $sql .= " AND s.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (s.service_name LIKE :search OR u.full_name LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY s.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get global service analytics
     */
    public function getServiceAnalytics()
    {
        $analytics = [];

        // Most booked services
        $sqlMax = "SELECT s.service_name, s.id, COUNT(a.id) as booking_count 
                   FROM services s 
                   LEFT JOIN appointments a ON s.id = a.service_id 
                   GROUP BY s.id 
                   ORDER BY booking_count DESC LIMIT 5";
        $analytics['most_booked'] = $this->db->query($sqlMax)->fetchAll(PDO::FETCH_ASSOC);

        // Least booked services
        $sqlMin = "SELECT s.service_name, s.id, COUNT(a.id) as booking_count 
                   FROM services s 
                   LEFT JOIN appointments a ON s.id = a.service_id 
                   GROUP BY s.id 
                   ORDER BY booking_count ASC LIMIT 5";
        $analytics['least_booked'] = $this->db->query($sqlMin)->fetchAll(PDO::FETCH_ASSOC);

        // Pricing trends (average price per category)
        $sqlPricing = "SELECT c.name as category_name, AVG(s.price) as avg_price 
                       FROM services s 
                       JOIN categories c ON s.category_id = c.id 
                       GROUP BY c.id";
        $analytics['pricing_trends'] = $this->db->query($sqlPricing)->fetchAll(PDO::FETCH_ASSOC);

        // Featured vs Non-featured performance
        $sqlPerformance = "SELECT is_featured, COUNT(*) as count, AVG((SELECT COUNT(*) FROM appointments a WHERE a.service_id = services.id)) as avg_bookings
                          FROM services GROUP BY is_featured";
        $analytics['performance'] = $this->db->query($sqlPerformance)->fetchAll(PDO::FETCH_ASSOC);

        return $analytics;
    }

    public function toggleFeaturedAdmin($id)
    {
        $stmt = $this->db->prepare("UPDATE services SET is_featured = NOT is_featured WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function updateStatusAdmin($id, $status)
    {
        $stmt = $this->db->prepare("UPDATE services SET status = :status WHERE id = :id");
        return $stmt->execute(['id' => $id, 'status' => $status]);
    }
}