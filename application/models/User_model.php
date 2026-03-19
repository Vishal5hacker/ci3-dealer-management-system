<?php

class User_model extends CI_Model
{
    //Insert new user-----

    public function insertUser($data)
    {
        return $this->db->insert('users', $data);
    }

    /**
     * Check if email already exists
     */
    public function checkEmail($email)
    {
        $this->db->where('email', $email);
        return $this->db->get('users')->row();
    }

    /**
     * Get user by email and verify password
     */
    public function loginUser($email, $password)
    {
        $this->db->where('email', $email);
        $user = $this->db->get('users')->row();

        if ($user && password_verify($password, $user->password)) {
            return $user;
        }

        return null;
    }

    /**
     * Get user by ID
     */
    public function getUserById($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('users')->row();
    }

    /**
     * Get dealers with optional zip filter and pagination
     */
    public function getDealers($limit, $start, $zip = "")
    {
        $this->db->where('user_type', 'dealer');

        if ($zip != "" && !empty($zip)) {
            $this->db->where('zip', $zip);
        }

        return $this->db->get('users', $limit, $start)->result();
    }

    /**
     * Count total dealers
     */
    public function countDealers($zip = "")
    {
        $this->db->where('user_type', 'dealer');

        if ($zip != "" && !empty($zip)) {
            $this->db->where('zip', $zip);
        }

        return $this->db->count_all_results('users');
    }

    /**
     * Update dealer profile
     */
    public function updateDealer($id, $data)
    {
        log_message('debug', 'updateDealer called with id: ' . $id . ' and data: ' . print_r($data, true));
        $this->db->where('id', $id);
        $result = $this->db->update('users', $data);
        log_message('debug', 'updateDealer result: ' . ($result ? 'true' : 'false') . ', affected rows: ' . $this->db->affected_rows());
        if (!$result) {
            log_message('debug', 'DB Error: ' . $this->db->error()['message']);
        }
        return $result;
    }

    /**
     * Get dealer by ID
     */
    public function getDealerById($id)
    {
        $this->db->where('id', $id);
        $this->db->where('user_type', 'dealer');
        return $this->db->get('users')->row();
    }
}
