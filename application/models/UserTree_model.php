<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class UserTree_model extends CI_Model {

    private $result = [];

    public function get_downline($user_id) {
        $this->result = []; // reset
        $this->fetch_children($user_id, 1);
        return $this->result;
    }

    private function fetch_children($sponsor_id, $level) {
        $this->db->where('sponserd_id', $sponsor_id);
        $query = $this->db->get('reg_table');
        $children = $query->result();

        foreach ($children as $child) {
            $this->result[] = [
                'user_id'     => $child->user_id,
                'sponserd_id' => $child->sponserd_id,
                'fullname' => $child->fullname,
                'register_date'=> $child->register_date,
                'level'       => $level
            ];
            // Recursive call
            $this->fetch_children($child->user_id, $level + 1);
        }
    }
}
