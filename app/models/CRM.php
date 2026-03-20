<?php

class CRM extends Model
{
    public function getProviderClients($providerId)
    {
        $sql = "SELECT DISTINCT 
                    u.id, 
                    u.full_name, 
                    u.email, 
                    u.avatar,
                    cp.mobile_number as phone_number,
                    COUNT(a.id) as total_bookings,
                    MAX(a.appointment_date) as last_booking,
                    SUM(CASE WHEN a.status = 'cancelled' THEN 1 ELSE 0 END) as cancellations,
                    (SELECT note FROM provider_client_notes WHERE customer_id = u.id AND provider_id = :provider_id2 ORDER BY created_at DESC LIMIT 1) as latest_note
                FROM users u
                JOIN appointments a ON u.id = a.customer_id
                LEFT JOIN customer_profiles cp ON u.id = cp.user_id
                WHERE a.provider_id = :provider_id3
                GROUP BY u.id
                ORDER BY last_booking DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'provider_id2' => $providerId,
            'provider_id3' => $providerId
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getClientProfile($providerId, $clientId)
    {
        // 1. Get Client Info
        $sql = "SELECT u.id, u.full_name, u.email, u.avatar, u.created_at, 
                       cp.mobile_number as phone_number, cp.age, cp.gender, cp.address, cp.city, cp.pincode
                FROM users u 
                LEFT JOIN customer_profiles cp ON u.id = cp.user_id 
                WHERE u.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $clientId]);
        $clientInfo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$clientInfo)
            return null;

        // 2. Get Upcoming Appointments (Future/Today)
        $sqlUpcoming = "SELECT a.*, s.service_name 
                        FROM appointments a 
                        JOIN services s ON a.service_id = s.id 
                        WHERE a.customer_id = :client_id AND a.provider_id = :provider_id 
                        AND a.appointment_date >= CURDATE()
                        AND a.status NOT IN ('cancelled', 'completed')
                        ORDER BY a.appointment_date ASC, a.start_time ASC";
        $stmtUpcoming = $this->db->prepare($sqlUpcoming);
        $stmtUpcoming->execute(['client_id' => $clientId, 'provider_id' => $providerId]);
        $clientInfo['upcoming'] = $stmtUpcoming->fetchAll(PDO::FETCH_ASSOC);

        // 3. Get Booking History (Past or Cancelled/Completed)
        $sqlHistory = "SELECT a.*, s.service_name 
                       FROM appointments a 
                       JOIN services s ON a.service_id = s.id 
                       WHERE a.customer_id = :client_id AND a.provider_id = :provider_id 
                       AND (a.appointment_date < CURDATE() OR a.status IN ('cancelled', 'completed'))
                       ORDER BY a.appointment_date DESC, a.start_time DESC";
        $stmtHistory = $this->db->prepare($sqlHistory);
        $stmtHistory->execute(['client_id' => $clientId, 'provider_id' => $providerId]);
        $clientInfo['history'] = $stmtHistory->fetchAll(PDO::FETCH_ASSOC);

        // 4. Get Internal Notes
        $sqlNotes = "SELECT * FROM provider_client_notes 
                     WHERE customer_id = :client_id AND provider_id = :provider_id 
                     ORDER BY created_at DESC";
        $stmtNotes = $this->db->prepare($sqlNotes);
        $stmtNotes->execute(['client_id' => $clientId, 'provider_id' => $providerId]);
        $clientInfo['notes'] = $stmtNotes->fetchAll(PDO::FETCH_ASSOC);

        return $clientInfo;
    }

    public function addNote($providerId, $clientId, $note)
    {
        $sql = "INSERT INTO provider_client_notes (provider_id, customer_id, note) VALUES (:p_id, :c_id, :note)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'p_id' => $providerId,
            'c_id' => $clientId,
            'note' => $note
        ]);
    }

    public function deleteNote($noteId, $providerId)
    {
        $sql = "DELETE FROM provider_client_notes WHERE id = :id AND provider_id = :p_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $noteId, 'p_id' => $providerId]);
    }
}
