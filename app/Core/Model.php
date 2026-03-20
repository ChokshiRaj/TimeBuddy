<?php
class Model
{
    /** @var PDO|null */
    protected $db;

    public function __construct()
    {
        // Database is automatically loaded by the index.php autoloader
        $database = new Database();
        $this->db = $database->getConnection();
    }
}
