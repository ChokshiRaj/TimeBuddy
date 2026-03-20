<?php

class Support extends Model {
    protected $table = 'support_tickets';

    public function createTicket($userId, $subject, $message) {
        $sql = "INSERT INTO {$this->table} (user_id, subject, message) VALUES (:user_id, :subject, :message)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id' => $userId,
            ':subject' => trim($subject),
            ':message' => trim($message)
        ]);
    }

    public function getTicketsByUser($userId) {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllTickets() {
        $sql = "SELECT s.*, u.full_name, u.email, u.role 
                FROM {$this->table} s 
                JOIN users u ON s.user_id = u.id 
                ORDER BY s.status ASC, s.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($ticketId, $status) {
        $sql = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':status' => $status,
            ':id' => $ticketId
        ]);
    }
}
