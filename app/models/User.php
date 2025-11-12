<?php
class User {
    private $db;
    public function __construct() { $this->db = Config::get('db'); }

    public function findByEmail($email) {
        return $this->db->select('users', ['email' => $email]);
    }

    public function create($data) {
        return $this->db->insert('users', $data);
    }
}