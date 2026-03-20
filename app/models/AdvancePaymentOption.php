<?php

class AdvancePaymentOption extends Model
{
    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM advance_payment_options ORDER BY type ASC, value ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM advance_payment_options WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function add($type, $value, $label)
    {
        $stmt = $this->db->prepare("INSERT INTO advance_payment_options (type, value, label) VALUES (?, ?, ?)");
        return $stmt->execute([$type, $value, $label]);
    }

    public function update($id, $type, $value, $label)
    {
        $stmt = $this->db->prepare("UPDATE advance_payment_options SET type = ?, value = ?, label = ? WHERE id = ?");
        return $stmt->execute([$type, $value, $label, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM advance_payment_options WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
