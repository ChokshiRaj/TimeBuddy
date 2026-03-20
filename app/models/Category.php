<?php
class Category extends Model
{
    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM categories ORDER BY is_featured DESC, name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($name)
    {
        $stmt = $this->db->prepare("INSERT INTO categories (name) VALUES (?)");
        return $stmt->execute([$name]);
    }

    public function addFull($name, $is_featured)
    {
        $stmt = $this->db->prepare("INSERT INTO categories (name, is_featured) VALUES (?, ?)");
        return $stmt->execute([$name, $is_featured]);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $name)
    {
        $stmt = $this->db->prepare("UPDATE categories SET name = ? WHERE id = ?");
        return $stmt->execute([$name, $id]);
    }

    public function updateFull($id, $name, $is_featured)
    {
        $stmt = $this->db->prepare("UPDATE categories SET name = ?, is_featured = ? WHERE id = ?");
        return $stmt->execute([$name, $is_featured, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function toggleFeatured($id)
    {
        $stmt = $this->db->prepare("UPDATE categories SET is_featured = 1 - is_featured WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getFeatured()
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE is_featured = 1 ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMainCategories()
    {
        // Get ONLY featured categories
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE is_featured = 1 ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategoriesByProvider($providerId)
    {
        $sql = "SELECT DISTINCT c.* 
                FROM categories c
                JOIN services s ON c.id = s.category_id
                WHERE s.provider_id = :pid
                ORDER BY c.name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $providerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}