<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Tree_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
    }

    // ✅ Check if desired position (left/right) is available directly under the sponsor
    // public function find_position_by_choice($sponsor_id, $desired_position)
    // {
    //     $this->db->where('parent_idd', $sponsor_id);
    //     $this->db->where('actual_position', $desired_position);
    //     $query = $this->db->get('reg_table');

    //     if ($query->num_rows() == 0) {
    //         return $sponsor_id; // Position is available
    //     } else {
    //         return false; // Position already filled
    //     }
    // }
    public function find_position_by_choice($sponsor_id, $desired_position)
{
    $current_id = $sponsor_id;

    while (true) {
        // Check if current node has a child in the desired position
        $this->db->where('parent_idd', $current_id);
        $this->db->where('actual_position', $desired_position);
        $query = $this->db->get('reg_table');

        if ($query->num_rows() == 0) {
            // Desired position under current_id is available
            return $current_id;
        } else {
            // Move deeper along the same position
            $child = $query->row();
            $current_id = $child->user_id;
        }
    }

    // Fallback
    return false;
}

    // ✅ Insert new user into binary tree
    public function binary_register_usertree($data)
    {
        if ($this->db->insert('reg_table', $data)) {
            return [
                'status' => true,
                'last_id' => $this->db->insert_id()
            ];
        }
        return [
            'status' => false,
            'last_id' => null
        ];
    }


    public function count_team_memberstree($user_id)
{
    $left_count = $this->_count_side($user_id, 'left');
    $right_count = $this->_count_side($user_id, 'right');

    return [
        'left'  => $left_count,
        'right' => $right_count
    ];
}

private function _count_side($parent_idd, $side)
{
    $count = 0;

    // Get direct child on the specified side
    $this->db->where('parent_idd', $parent_idd);
    $this->db->where('actual_position', $side);
    $query = $this->db->get('reg_table');

    if ($query->num_rows() > 0) {
        $child = $query->row();
        $count += 1; // count this child

        // Recursively count this child’s subtree
        $count += $this->_count_side($child->user_id, 'left');
        $count += $this->_count_side($child->user_id, 'right');
    }

    return $count;
}


//-----------------------------------------------------------------------------------



// Get only left side user IDs recursively (straight down left branch)
public function get_left_side_user_ids($user_id)
{
    $result = [];
    $this->_collect_only_left_side($user_id, $result);
    return $result;
}

private function _collect_only_left_side($parent_idd, &$result)
{
    $this->db->where('parent_idd', $parent_idd);
    $this->db->where('actual_position', 'left');
    $query = $this->db->get('reg_table');

    if ($query->num_rows() > 0) {
        $child = $query->row();
        $result[] = $child->user_id;

        // Recursively continue on left side
        $this->_collect_only_left_side($child->user_id, $result);
    }
}

// Get only right side user IDs recursively (straight down right branch)
public function get_right_side_user_ids($user_id)
{
    $result = [];
    $this->_collect_only_right_side($user_id, $result);
    return $result;
}

private function _collect_only_right_side($parent_idd, &$result)
{
    $this->db->where('parent_idd', $parent_idd);
    $this->db->where('actual_position', 'right');
    $query = $this->db->get('reg_table');

    if ($query->num_rows() > 0) {
        $child = $query->row();
        $result[] = $child->user_id;

        // Recursively continue on right side
        $this->_collect_only_right_side($child->user_id, $result);
    }
}

// Get total PV of all users on the left side
public function get_left_pv($user_id)
{
    $lefttotal_pv = 0;
    $left_users = $this->get_left_side_user_ids($user_id);

    if (!empty($left_users)) {
        foreach ($left_users as $uid) {
            $lefttotal_pv += $this->ttl_count_pvv($uid);
        }
    }

    return $lefttotal_pv;
}

// Get total PV of all users on the right side
public function get_right_pv($user_id)
{
    $righttotal_pv = 0;
    $right_users = $this->get_right_side_user_ids($user_id);

    if (!empty($right_users)) {
        foreach ($right_users as $uid) {
            $righttotal_pv += $this->ttl_count_pvv($uid);
        }
    }

    return $righttotal_pv;
}

// Helper: get total PV of a single user
public function ttl_count_pvv($user_id)
{
    $this->db->select_sum('pv');
    $this->db->from('ax_tbl_topup');
    $this->db->where('registeruser_id', $user_id);
    $query = $this->db->get();

    $result = $query->row();
    return isset($result->pv) ? $result->pv : 0;
}

//-------------------------------------------------------------------------------------

public function gget_left_user_total_rbpv($user_id)
    {
       
        $lefttotal_rpv = 0;
    $left_users = $this->get_left_side_user_ids($user_id);

    if (!empty($left_users)) {
        foreach ($left_users as $uid) {
            $lefttotal_rpv += $this->ttosumofrpvv($uid);
        }
    }

    return $lefttotal_rpv;
    }
    public function ttosumofrpvv($user_id)
    {
        $this->db->select_sum('rbpv');
        $this->db->from('ax_tbl_prchage');
        $this->db->where('registeruser_id', $user_id);
        $query = $this->db->get();
        $result = $query->row();
        return isset($result->rbpv) ? $result->rbpv : 0;
        
    }
    public function gget_right_user_total_rbpv($user_id)
    {
        // Step 1: Get all user IDs under the parent on the 'left' side
        $righttotal_rpv = 0;
        $right_users = $this->get_right_side_user_ids($user_id);

        if (!empty($right_users)) {
            foreach ($right_users as $uid) {
                $righttotal_rpv += $this->ttosumofrpvv($uid);
            }
        }
        return $righttotal_rpv;
    }



}

