<?php

defined('BASEPATH') OR exit('No direct script access allowed');
class Auto_poolpv_model extends CI_Model
{
    public function get_free_position($parent_id)
    {
        $this->db->where('parent_id', $parent_id);
        $query = $this->db->get('auto_poolpv');
        $children = $query->result();

        $positions = array_column($children, 'position');

        if (!in_array('left', $positions)) {
            return 'left';
        } elseif (!in_array('right', $positions)) {
            return 'right';
        }

        return false; // both left and right are filled
    }

    public function find_available_parent()
    {
        $this->db->order_by('id', 'ASC');
        $all = $this->db->get('auto_poolpv')->result();

        foreach ($all as $user) {
            $free_pos = $this->get_free_position($user->id);
            if ($free_pos !== false) {
                return ['parent_id' => $user->id, 'position' => $free_pos];
            }
        }

        return ['parent_id' => null, 'position' => null]; // root node
    }

    public function insert_user($user_id, $my_t_id)
    {
        $node = $this->find_available_parent();
        $pool_id = "PV" . mt_rand(100000, 999999);
        $data = [
            'poolidd'=>$pool_id,
            'top_id'=>$my_t_id,
            'registeruser_id'   => $user_id,
            'pool_no'=>1, 
            'create_at'=>date('Y-m-d H:i:s'),
            'parent_id' => $node['parent_id'],
            'position'  => $node['position']
   
        ];

        $this->db->insert('auto_poolpv', $data);
        return $this->db->insert_id();
    }
    public function insert_pool_val($top_upId)
    {
        $datat = $this->get_rowtopidD($top_upId);

        if (empty($datat)) {
            return false; // No top-up found
        }

        $user_id = $datat['registeruser_id'];
        $amount = $datat['topup_amt'];
        $my_t_id= $datat['id'];

        $getpackvalue = $this->getpackdetalsSS($amount);
        if (!$getpackvalue) {
            return false; // No pack found
        }

        $pack_pv = $getpackvalue->pv;
        for ($i = 0; $i < $pack_pv; $i++) {

           $this->insert_user($user_id, $my_t_id);
        }

        return true; // Always return true after successful loop
    }
    public function get_rowtopidD($id)
    {
        $query = $this->db->where('id', $id)->get('ax_tbl_topup');
        return $query->row_array(); // Return a single row as array
    }
    public function getpackdetalsSS($packval)
    {
        $this->db->select('*');
        $this->db->from('ax_tbl_pack');
        $this->db->where('packamount1', $packval);
        $query = $this->db->get();
        return $query->row(); // Return object
    }
}

// class Auto_poolpv_model extends CI_Model
// {
//   ///
//      public function __construct()
//     {
//       parent::__construct();
//        $this->load->helper('commonn_helper');
//       date_default_timezone_set('Asia/Kolkata');
//     }
//      public function get_free_position($parent_id)
//     {
//         $this->db->where('parent_id', $parent_id);
//         $children = $this->db->get('auto_poolpv')->result();

//         $positions = array_column($children, 'position');

//         if (!in_array('left', $positions)) return 'left';
//         if (!in_array('right', $positions)) return 'right';

//         return false; // both filled
//     }

//     // Find available parent in binary tree (FIFO order)
//     public function find_available_parent($pool_no = 1)
//     {
//         $this->db->where('pool_no', $pool_no);
//         $this->db->order_by('id', 'ASC');
//         $all = $this->db->get('auto_poolpv')->result();

//         foreach ($all as $user) {
//             $free_pos = $this->get_free_position($user->id);
//             if ($free_pos !== false) {
//                 return ['parent_id' => $user->id, 'position' => $free_pos, 'top_id' => $user->top_id ?: $user->id];
//             }
//         }

//         return ['parent_id' => null, 'position' => null, 'top_id' => null]; // root node
//     }

//     // Insert user in binary structure
//     public function insert_user($registeruser_id, $poolidd, $pool_no = 1)
//     {
//         $node = $this->find_available_parent($pool_no);

//         $data = [
//             'parent_id'        => $node['parent_id'],
//             'position'         => $node['position'],
//             'poolidd'          => $poolidd,
//             'top_id'           => $node['top_id'],
//             'registeruser_id'  => $registeruser_id,
//             'pool_no'          => $pool_no,
//             'create_at'        => date('Y-m-d H:i:s')
//         ];

//         $this->db->insert('auto_poolpv', $data);
//         return $this->db->insert_id();
//     }
//     //////////////////////////////////////////////////////////////////

// }
