<?php

class Review extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Get all reviews for a provider
    public function getProviderReviews($providerId, $limit = null, $status = 'approved', $serviceId = null, $featuredOnly = false)
    {
        $sql = "SELECT r.*, 
                       u.full_name as customer_name,
                       u.email as customer_email,
                       s.service_name,
                       a.appointment_date
                FROM reviews r
                JOIN users u ON r.customer_id = u.id
                JOIN services s ON r.service_id = s.id
                JOIN appointments a ON r.appointment_id = a.id
                WHERE r.provider_id = :provider_id";

        if ($status !== 'all') {
            $sql .= " AND r.status = :status";
        }

        if ($serviceId !== null && $serviceId !== 'all') {
            $sql .= " AND r.service_id = :service_id";
        }

        if ($featuredOnly) {
            $sql .= " AND r.is_featured = 1";
        }

        $sql .= " ORDER BY r.created_at DESC";

        if ($limit) {
            $sql .= " LIMIT :limit";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':provider_id', $providerId, PDO::PARAM_INT);

        if ($status !== 'all') {
            $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        }

        if ($serviceId !== null && $serviceId !== 'all') {
            $stmt->bindValue(':service_id', $serviceId, PDO::PARAM_INT);
        }

        if ($limit) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get provider rating statistics
    public function getProviderStats($providerId) // Removed $featuredOnly parameter
    {
        $sql = "SELECT 
                    COUNT(*) as total_reviews,
                    AVG(rating) as avg_rating,
                    AVG(rating) as average_rating,
                    SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_star,
                    SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as four_star,
                    SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as three_star,
                    SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as two_star,
                    SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as one_star
                FROM reviews 
                WHERE provider_id = :provider_id AND status = 'approved'";

        // Removed featuredOnly condition as per instruction
        // if ($featuredOnly) {
        //     $sql .= " AND is_featured = 1";
        // }

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['provider_id' => $providerId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get featured/testimonial reviews
    public function getFeaturedReviews($providerId, $limit = 5)
    {
        $sql = "SELECT r.*, 
                       u.full_name as customer_name,
                       s.service_name
                FROM reviews r
                JOIN users u ON r.customer_id = u.id
                JOIN services s ON r.service_id = s.id
                WHERE r.provider_id = :provider_id 
                AND r.status = 'approved'
                AND r.is_featured = 1
                ORDER BY r.created_at DESC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':provider_id', $providerId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    // Toggle featured status
    public function toggleFeatured($reviewId, $providerId)
    {
        $sql = "UPDATE reviews 
                SET is_featured = IF(is_featured = 1, 0, 1)
                WHERE id = :review_id 
                AND provider_id = :provider_id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'review_id' => $reviewId,
            'provider_id' => $providerId
        ]);
    }

    // Get a single review by ID
    public function getById($reviewId, $providerId)
    {
        $sql = "SELECT r.*, 
                       u.full_name as customer_name,
                       u.email as customer_email,
                       s.service_name
                FROM reviews r
                JOIN users u ON r.customer_id = u.id
                JOIN services s ON r.service_id = s.id
                WHERE r.id = :review_id 
                AND r.provider_id = :provider_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'review_id' => $reviewId,
            'provider_id' => $providerId
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create a new review (for customers)
    public function create($data)
    {
        $sql = "INSERT INTO reviews (appointment_id, provider_id, customer_id, service_id, rating, review_text, status)
                VALUES (:appointment_id, :provider_id, :customer_id, :service_id, :rating, :review_text, :status)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'appointment_id' => $data['appointment_id'],
            'provider_id' => $data['provider_id'],
            'customer_id' => $data['customer_id'],
            'service_id' => $data['service_id'],
            'rating' => $data['rating'],
            'review_text' => $data['review_text'],
            'status' => $data['status'] ?? 'approved'
        ]);
    }

    // Check if appointment already has a review
    public function hasReview($appointmentId)
    {
        $sql = "SELECT COUNT(*) FROM reviews WHERE appointment_id = :appointment_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['appointment_id' => $appointmentId]);
        return $stmt->fetchColumn() > 0;
    }

    // Get the review for a specific appointment
    public function getByAppointmentId($appointmentId, $customerId)
    {
        $sql = "SELECT r.*, s.service_name
                FROM reviews r
                JOIN services s ON r.service_id = s.id
                WHERE r.appointment_id = :appointment_id
                AND r.customer_id = :customer_id
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['appointment_id' => $appointmentId, 'customer_id' => $customerId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get recent reviews (for dashboard)
    public function getRecentReviews($providerId, $limit = 5)
    {
        return $this->getProviderReviews($providerId, $limit);
    }
}
