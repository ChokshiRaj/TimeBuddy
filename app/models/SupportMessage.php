<?php

class SupportMessage extends Model {
    protected $table = 'support_messages';

    public function createMessage($userId, $name, $email, $message) {
        $sql = "INSERT INTO {$this->table} (user_id, name, email, message) VALUES (:user_id, :name, :email, :message)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id' => $userId,
            ':name' => trim($name),
            ':email' => trim($email),
            ':message' => trim($message)
        ]);
    }

    public function getAllMessages() {
        $sql = "SELECT m.*, u.role as user_role, u.avatar 
                FROM {$this->table} m 
                LEFT JOIN users u ON m.user_id = u.id 
                ORDER BY m.status ASC, m.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMessageById($id) {
        $sql = "SELECT m.*, u.role as user_role, u.avatar 
                FROM {$this->table} m 
                LEFT JOIN users u ON m.user_id = u.id 
                WHERE m.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function markAsRead($id) {
        $sql = "UPDATE {$this->table} SET status = 'read' WHERE id = :id AND status = 'new'";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function markAsReplied($id) {
        $sql = "UPDATE {$this->table} SET status = 'replied' WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function getUnreadCount() {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE status = 'new'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
}
