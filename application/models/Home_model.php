<?php

defined('BASEPATH') OR exit('No direct script access allowed');
class Home_model extends CI_Model
{
    public function __construct()
    {
      parent::__construct();
      date_default_timezone_set('Asia/Kolkata');
    }
        public function is_position_available($parent_id, $position) {
        $this->db->where('parent_idd', $parent_id);
        $this->db->where('position', $position);
        return $this->db->count_all_results('reg_table') === 0;
    }


    // Find the next available parent node in the binary tree
//     public function find_next_parent($sponsor_id, $position) {
//         $queue = [$sponsor_id];  // Start with the sponsor's ID

//         while (!empty($queue)) {
//             $current_parent_id = array_shift($queue);

//             // Check if the position under this parent is available
//             if ($this->is_position_available($current_parent_id, $position)) {
//                 return $current_parent_id;
//             }

//             // Get children of the current parent for the next level
//             $children = $this->db->select('user_id')
//                                  ->where('parent_idd', $current_parent_id)
//                                  ->get('reg_table')
//                                  ->result();

//             foreach ($children as $child) {
//                 $queue[] = $child->user_id;  // Queue the child nodes
//             }
//         }

//         return null;  // No position found
//     }

//     // Register user and auto-fill the parent_id
//      public function register_user($data) {
//          if (!isset($data['sponserd_id']) || !isset($data['position'])) {
//             return false;
//         }
// // echo $data['position'];
//         // Find the next available parent for the given sponsor_id and position
//         $parent_id = $this->find_next_parent($data['sponserd_id'], $data['position']);

//         if ($parent_id !== null) {
//             $data['parent_idd'] = $parent_id;
//         } else {
//             return false;  // No available position
//         }

        
//         $this->db->insert('reg_table', $data);
//         $last_id=$this->db->insert_id();
//         return array('last_id'=> $last_id,'msg'=>'1');
  
//     }
        ///
                    public function binary_check_position_available($parent_id, $position) {
        return $this->db
            ->where('parent_idd', $parent_id)
            ->where('position', $position)
            ->count_all_results('reg_table') > 0;
    }

    // ✅ Insert user record
    public function binary_register_user($data) {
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

    // ✅ Get children of a parent node
    public function binary_get_children($parent_id) {
        return $this->db
            ->where('parent_idd', $parent_id)
            ->get('reg_table')
            ->result_array();
    }

    // ✅ Find available slot for new user under sponsor
    public function binary_find_available_slot($sponsor_id, $preferred_position = 'left') {
        $queue = [$sponsor_id];
        $positions = $preferred_position === 'right' ? ['right', 'left'] : ['left', 'right'];

        while (!empty($queue)) {
            $current_id = array_shift($queue);

            foreach ($positions as $position) {
                if (!$this->binary_check_position_available($current_id, $position)) {
                    return ['parent_idd' => $current_id, 'position' => $position];
                }
            }

            $children = $this->binary_get_children($current_id);
            foreach ($children as $child) {
                $queue[] = $child['user_id'];
            }
        }

        return false;
    }
    //





     function isLogin($user_id,$pass)
            {
                $query=$this->db->where(['user_id'=>$user_id, 'password'=>$pass]);
                $query = $this->db->get('reg_table');
                $datat=$query->row();
                if(!empty($datat))
                {
                 return   $datat->user_id;
                }
                else{
                    return 0;
                }
            }
             
    // public function register_user($insertDataw) 
    // {
    //     if($insertDataw)
    //     {

    //     $this->db->insert('reg_table',$insertDataw);

    //     $last_id=$this->db->insert_id();

    //     return array('last_id'=> $last_id,'msg'=>'1');

    //     }
    //     else{

    //         return  array('last_id'=>'0','msg'=>'0');                    
    //     }      
    // }
public function check_Roi_stop()
    {
        $service_name="ROI";
        $this->db->select('status');        
        $this->db->from('ax_tbl_servicess');        
        $this->db->where('services_name',$service_name);        
        $query=$this->db->get();        
        return  $query->row(); 
    }  


             public function get_genra_dumyroi()
        {
              $query=$this->db->get('video_adds_gen_user');
                return $query->result_array(); 
        }
         public function count_dirct_also_inroyal($spe_user, $royaltyoop)
        {
             $istopup=1;
        $this->db->where('sponserd_id', $spe_user);
         $this->db->where('istopup', $istopup);
         $this->db->where('royalty', $royaltyoop);
        $query = $this->db->get('reg_table');
        return $query->num_rows();
        }
        public function getdist_royal($royal_val)
        {
            $istopup=1;
        
         $this->db->where('istopup', $istopup);
         $this->db->where('royalty', $royal_val);
        $query = $this->db->get('reg_table');
        return $query->result_array();
        }
          public function getdist()
        {               
            
                 $this->db->distinct();
    $this->db->select('registeruser_id');
    $query = $this->db->get('ax_tbl_topup');

    // Return the result as an array of register_ids
    return $query->result_array();
        } 

         public function count_direct_user($user_id)
    {
        $istopup=1;
        $this->db->where('sponserd_id', $user_id);
         $this->db->where('istopup', $istopup);
        $query = $this->db->get('reg_table');
        return $query->num_rows();
    }
    public function count_ddirect_user($user_id)
    {
        $this->db->where('sponserd_id', $user_id);
        $query = $this->db->get('reg_table');
        return $query->num_rows();
    }
    public function count_dirctt_usr()
    {
        $isone=1;
        $this->db->where('sponserd_id', $user_id);
        $this->db->where('isactive', $isone);
        $this->db->where('istopup', $isone);
        $query = $this->db->get('reg_table');
        return $query->num_rows();
    }
    // public function get_all_active_topup_user()
    // {
    //     $isone=1;
    //      $this->db->select('user_id');
    //     $this->db->from('reg_table');
    //    // $this->db->where('sponserd_id', $user_id);
    //     $this->db->where('isactive', $isone);
    //     $this->db->where('istopup', $isone);
        
    //     $query = $this->db->get();

    //     // Check if there are any results
    //     if ($query->num_rows() > 0) {
    //         // Return the result as an array
    //         return $query->result_array();
    //     } else {
    //         // No results, return empty array
    //         return [];
    //     }
    // }
    public function get_all_active_topup_user()
{
    $isone = 1;

    $this->db->select('user_id');
    $this->db->from('reg_table');
    $this->db->where('teambusiness >', 50000); // ✅ Correct CI3 syntax
    $this->db->where('isactive', $isone);
    $this->db->where('istopup', $isone);

    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        return $query->result_array(); // ✅ Returns array of results
    } else {
        return []; // ✅ Returns empty array if no match
    }
}

      public function get_topup_dates_by_user_id($user_id) {
        
       
                $query=$this->db->where('registeruser_id', $user_id);
                $query=$this->db->order_by('id', 'ASC');  // Optional: to get rows in ascending order of date
                $query=$this->db->limit(1);
                $query = $this->db->get('ax_tbl_topup');
                 $dateregis=  $query->row();
                  if(!empty($dateregis))
                    {
                   return  $dateregis->topupdate;
                    }else{
                        return false;
                    }
        }
//         public function get_today_topup_sum() 
// {
//     // Get today's date in 'Y-m-d' format (e.g., 2024-12-11)
//     $today_date = date('Y-m-d');
    
//     // Perform the sum query for today's date
//     $this->db->select_sum('topup_amt');  // Sum the 'topup_amt' column
//     $this->db->from('ax_tbl_topup');
    
//     // Match only the date part of 'topupdate' with today's date
//     $this->db->where('DATE(topupdate)', $today_date);

//     // Execute the query
//     $query = $this->db->get();

//     // Check if there are any results
//     if ($query->num_rows() > 0) {
//         // Return the sum value
//         return $query->row()->topup_amt;
//     } else {
//         // If no records found, return 0
//         return 0;
//     }
// }

        public function get_sum_of_topup_amt_today($today_date) {
            $this->db->select_sum('topup_amt');  // Select the sum of topup_amt
            $this->db->from('ax_tbl_topup');  // From ax_tbl_topup table
            $this->db->where('DATE(topupdate)', $today_date);  // Condition where topup_date matches the provided date
            $query = $this->db->get();
            
            // Fetch the sum
            $sum_topup_amt = $query->row()->topup_amt;

            // Return the sum of topup_amt or 0 if null
            return $sum_topup_amt ? $sum_topup_amt : 0;
        }
        //
         public function find_silver_associates($user_id) {
        // Initialize the result array to store silver associates data
        $result = array();

        // Recursive function to find silver associates in the tree
        $this->find_silver_associates_recursive($user_id, $result);

        // Return the result array containing all users with their silver_associate values
        return $result;
    }

    // Recursive function to traverse the tree and find all silver associates
    private function find_silver_associates_recursive($user_id, &$result) {
        // Get the users who are children of the current user_id
        $this->db->select('user_id, sponserd_id, silver_associate');
        $this->db->from('reg_table');
        $this->db->where('sponserd_id', $user_id);  // Find children of the current user
        $query = $this->db->get();

        // Loop through each child user and check if silver_associate = 1
        foreach ($query->result() as $row) {
            // Add the user to the result with their silver_associate value
            $result[] = array(
                'user_id' => $row->user_id,
                'sponserd_id' => $row->sponserd_id,
                'silver_associate' => $row->silver_associate
            );

            // Recursively check for further children
            $this->find_silver_associates_recursive($row->user_id, $result);
        }
    }
    //
//
public function count_dirct_userr_inroyal($spe_user, $royaltyoop)
        {
             
                $this->db->where('user_id', $spe_user);
                $this->db->where('royalty', $royaltyoop);

                // Execute the query
                $query = $this->db->get('reg_table');
                
                // Check if any rows are returned, return 1 if found, else return 0
                if ($query->num_rows() > 0) {
                    return 1;  // Record found
                } else {
                    return 0;  // No record found
                }
        }
    public function count_royalty_children($user_id, $royalty_value) {
        // Initialize the count of royalty children
        $royalty_count = 0;

        // Call the recursive function to start counting from the given user_id
        $this->count_children_with_royalty($user_id,$royalty_value, $royalty_count);

        return $royalty_count;
    }

    // Recursive function to count children with royalty = 1
    private function count_children_with_royalty($sponsor_id, $royalty_value, &$royalty_count) {
        // Query to get all children where the sponsor is the current user
        $this->db->select('user_id, royalty');
        $this->db->from('reg_table');
        $this->db->where('sponserd_id', $sponsor_id); // Get direct children of the sponsor
        $query = $this->db->get();

        // If there are any children
        if ($query->num_rows() > 0) {
            // Loop through all children
            foreach ($query->result() as $child) {
                // If the child's royalty is 1, increment the count
                if ($child->royalty == $royalty_value) {
                    $royalty_count++;
                }
                // Recursively count the children of this child
                $this->count_children_with_royalty($child->user_id, $royalty_value,$royalty_count);
            }
        }
    }
//
    public function iam_royal($user_id, $royalty_value)
    {
          
        $this->db->where('user_id', $user_id); 
         $this->db->where('royalty', $royalty_value);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }
    // Method to get the user and their direct children as well as count the silver_associates
    public function get_user_and_silver_associates_count($user_id) {
        // Find all silver associates in the user's tree
        $silver_associates = $this->find_silver_associates($user_id);

        // Count the number of silver associates
        $silver_associates_count = 0;
        foreach ($silver_associates as $associate) {
            if ($associate['silver_associate'] == 1) {
                $silver_associates_count++;
            }
        }

        // Fetch the user's details
        $this->db->select('user_id, sponserd_id, silver_associate');
        $this->db->from('reg_table');
        $this->db->where('user_id', $user_id);
        $query = $this->db->get();
        $user_details = $query->row();

        // Return the user's details, silver associates count, and all silver associates data
        return array(
            'user_details' => $user_details,
            'silver_associates_count' => $silver_associates_count,
            'silver_associates' => $silver_associates
        );
    }
        //
    public function update_royaltyrank($data, $id)
    {
        $appointment_id = $id;
        $appointment = array('royalty' => $data, 'rank_update_date' =>date('Y-m-d H:i:s') );    
        $this->db->where('user_id', $appointment_id);
        $query=$this->db->update('reg_table', $appointment);
        if($query){
            return 1;
        }
        else{
            return 0;
        }
    }
    public function fetch_active_direct_user($useriid)
    {
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('sponserd_id', $useriid);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }

    }
    //
    public function insert_rewards_incm($insert_innonwok)
    {
          if($insert_innonwok)
             {
                 $this->db->insert('direct_wallet',$insert_innonwok);
              
                 return true;
                 
             }else{
                 return false;
             }
        //hs;insert_rewardd($insert_rewartbl);
    }
    public function insert_rewardd($insert_rewartbl)
    {
        if($insert_rewartbl)
             {
                 $this->db->insert('reward_wallet',$insert_rewartbl);
              
                 return true;
                 
             }else{
                 return false;
             }
    }
    //
    public function getIs_getreward_pack($node_id)
    {
         $this->db->where('registeruser_id', $node_id);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reward_wallet');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }

public function getIs_fastest_reward($node_id)
{
    $this->db->where('registeruser_id', $node_id);       
    // Count the rows that match the above conditions in the video_watch_times table
    $query = $this->db->get('fastest_incomee_wallet');
    
    // Return the number of rows that match the conditions
    return $query->num_rows();
}

     public function count_silver_ends()
    {
          $royalty_value=1;
        //$this->db->where('user_id', $user_id); 
         $this->db->where('royalty', $royalty_value);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }

    public function count_gold_ends()
    {
          $royalty_value=2;
        //$this->db->where('user_id', $user_id); 
         $this->db->where('royalty', $royalty_value);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }
    public function count_diamond_ends()
    {
          $royalty_value=3;
        //$this->db->where('user_id', $user_id); 
         $this->db->where('royalty', $royalty_value);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }
    public function count_crown_ends()
    {
          $royalty_value=4;
        //$this->db->where('user_id', $user_id); 
         $this->db->where('royalty', $royalty_value);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }
    public function count_paradise_ends()
    {
          $royalty_value=5;
        //$this->db->where('user_id', $user_id); 
         $this->db->where('royalty', $royalty_value);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }
     public function fetch_royal_sil_user()
    {
        $royalty_value=1;
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('royalty', $royalty_value);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }

    }
    public function fetch_royal_gold_user()
    {
        $royalty_value=1;
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('royalty', $royalty_value);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }

    }public function fetch_royal_diamon_user()
    {
        $royalty_value=3;
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('royalty', $royalty_value);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }

    }public function fetch_royal_crown_user()
    {
        $royalty_value=4;
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('royalty', $royalty_value);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }

    }public function fetch_royal_paradise_user()
    {
        $royalty_value=5;
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('royalty', $royalty_value);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }

    }
    public function get_active_user()
    {
        $istopup=1;
        //$isactive=1;
        $this->db->select('user_id');
        $this->db->from('reg_table');
      //  $this->db->where('royalty', $royalty_value);
        //$this->db->where('royalty', $royalty_value);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }
    }
    public function fetch_all_user() 
{
    // Select user_id and royalty columns
    $this->db->select('user_id, royalty'); 
    
    // From the reg_table
    $this->db->from('reg_table');
    
    // Fetch rows where royalty is between 1 and 5
    $this->db->where('royalty >=', 1);
    $this->db->where('royalty <=', 7);

    // Run the query
    $query = $this->db->get();

    // Check if there are any results
    if ($query->num_rows() > 0) {
        // Return the result as an array
        return $query->result_array();
    } else {
        // No results, return empty array
        return [];
    }
}
     public function insert_divide_r($insert_my_royaldetaills)
    {
                  if($insert_my_royaldetaills)
             {
                 $this->db->insert('daily_royal',$insert_my_royaldetaills);
              
                 return true;
                 
             }else{
                 return false;
             }
    }
 // public function insert_divide_r($insert_my_royaldetaills)
 // {
 //     return($this->db->insert('daily_royal',$insert_my_royaldetaills));

 // }
 public function insert_royalty($data_ryaltis)
    {
        
           return ($this->db->insert('direct_wallet', $data_ryaltis));
           
         
    }

 public function geuser()
            {
                // $stts=1;
                // $this->db->where('isactive', $stts);
                // $this->db->where('istopup', $stts);  
                // $query=$this->db->get('reg_table');
                // return $query->result_array(); 
                 $stts = 1;

        // Query the database
        $this->db->select('user_id');  // Select only the user_id column
        $this->db->from('reg_table');  // From the reg_table
        $this->db->where('isactive', $stts);  // Where isactive = 1
        $this->db->where('istopup', $stts);  // Where istopup = 1

        // Execute the query
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            return $query->result_array();  // Return the result as an array
        } else {
            return [];  // Return empty array if no results found
        }
            }
public function get_team_members_count($user_id)
    {
        // Select the user_id, their direct sponsor's team size (count)
        $this->db->select('r1.user_id, r1.sponserd_id, COUNT(r2.user_id) as team_size');
        $this->db->from('reg_table r1');
        
        // Join the reg_table with itself to get team members (r2 is the team member)
        $this->db->join('reg_table r2', 'r1.user_id = r2.sponserd_id', 'left');
        
        // Conditions to fetch direct users of the given user
        $this->db->where('r1.sponserd_id', $user_id); // Get direct users of the given user
        $this->db->where('r1.istopup', 1); // Ensure direct user has istopup = 1
        $this->db->where('r1.isactive', 1); // Ensure direct user has isactive = 1
        $this->db->where('r2.istopup', 1); // Ensure team members have istopup = 1
        $this->db->where('r2.isactive', 1); // Ensure team members have isactive = 1
        
        // Group by each direct user's user_id
        $this->db->group_by('r1.user_id');
        
        // Order the result by team size in descending order
        $this->db->order_by('team_size', 'DESC');
        
        // Execute the query
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // If no results, return an empty array
            return [];
        }
    }
    public function get_mytop_sum($user_id){
       
        $this->db->select_sum('topup_amt');  // Select the sum of 'amt' column
        $this->db->from('ax_tbl_topup');
        $query=$this->db->where('registeruser_id', $user_id);
        $query = $this->db->get();

        $result = $query->row();  // Fetch the result as a single row

        // Check if the result exists, and return the sum or 0
        $amt_sum = ($result && isset($result->topup_amt)) ? $result->topup_amt : 0;

        return $amt_sum;  // Output the sum or 0

    }
    public function my5xtopup($user_id)
    {
        $this->db->select_sum('topup_amt');  // Select the sum of 'amt' column
        $this->db->from('ax_tbl_topup');
        $query=$this->db->where('registeruser_id', $user_id);
        $query = $this->db->get();

        $result = $query->row();  // Fetch the result as a single row

        // Check if the result exists, and return the sum or 0
        $amt_sum = ($result && isset($result->topup_amt)) ? $result->topup_amt : 0;

        return $amt_sum*5;
    }


     public function get_mytop_sum45($user_id, $topupdate) {
    // Calculate the end date (topupdate + 45 days)
    $end_date = date('Y-m-d H:i:s', strtotime($topupdate . ' +45 days'));

    // Get the sum of topup_amt within the 45-day range from the given topupdate
    $this->db->select_sum('topup_amt');
    $this->db->from('ax_tbl_topup');
    $this->db->where('registeruser_id', $user_id);
    $this->db->where('topupdate >=', $topupdate);
    $this->db->where('topupdate <=', $end_date);
    $query = $this->db->get();

    $result = $query->row();
    return $result->topup_amt ?? 0; // Return sum or 0 if no records found
}

public function get_myall_income_sum($user_id)
{
    $this->db->select_sum('credit');
    $this->db->from('ax_tbl_nonworking');
    $this->db->where('registeruser_id', $user_id);
    $this->db->where('wstatus!=', 'Reward Income');
    $this->db->where('wstatus!=', 'FASTEST REWARDS');
    $this->db->where('wstatus!=', 'withdrawal Request Cancel');
    $query_nonworking = $this->db->get();
    
    // Fetch the result for nonworking
    $result_nonworking = $query_nonworking->row();
    $amt_sum_nonworking = ($result_nonworking && isset($result_nonworking->credit)) ? $result_nonworking->credit : 0;

    // Sum for 'direct_wallet' table
    $this->db->select_sum('credit');
    $this->db->from('direct_wallet');
    $this->db->where('registeruser_id', $user_id);
    $this->db->where('wstatus!=', 'Reward Income');
    $this->db->where('wstatus!=', 'FASTEST REWARDS');
    $this->db->where('wstatus!=', 'withdrawal Request Cancel');
    $query_working = $this->db->get();
    
    // Fetch the result for working
    $result_working = $query_working->row();
    $amt_sum_working = ($result_working && isset($result_working->credit)) ? $result_working->credit : 0;

    // Return the total sum from both tables
    return $amt_sum_nonworking + $amt_sum_working;
}
    public function get_myall_income_sumnon($user_id)
    {
        // Select the sum of 'credit' column from 'ax_tbl_nonworking' table
        $this->db->select_sum('credit');  
        $this->db->from('ax_tbl_nonworking');
        
        // Add condition to filter by 'registeruser_id' and exclude 'Reward Income' in 'wstatus'
        $this->db->where('registeruser_id', $user_id);
        $this->db->where('wstatus!=', 'Reward Income');  
         $this->db->where('wstatus!=', 'FASTEST REWARDS'); 
          $this->db->where('wstatus!=', 'withdrawal Request Cancel'); 
    
        // Execute the query
        $query = $this->db->get();
    
        // Fetch the result as a single row
        $result = $query->row();  
    
        // Check if the result exists, and return the sum or 0 if no result
        $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;
    
        // Return the sum or 0
        return $amt_sum;
    }
     public function get_myall_income_sum_working($user_id)
    {
        // Select the sum of 'credit' column from 'ax_tbl_nonworking' table
        $this->db->select_sum('credit');  
        $this->db->from('direct_wallet');
        // Add condition to filter by 'registeruser_id' and exclude 'Reward Income' in 'wstatus'
        $this->db->where('registeruser_id', $user_id);
       // $this->db->where('wstatus', 'Royalty Income');
        $this->db->where('wstatus!=', 'Reward Income');
         $this->db->where('wstatus!=', 'FASTEST REWARDS'); 
          $this->db->where('wstatus!=', 'withdrawal Request Cancel'); 
        // Execute the query
        $query = $this->db->get();
    
        // Fetch the result as a single row
        $result = $query->row();  
    
        // Check if the result exists, and return the sum or 0 if no result
        $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;
    
        // Return the sum or 0
        return $amt_sum;
    }
         public function get_direct_children($node_id) {
            $this->db->select('user_id, teambusiness');
            $this->db->from('reg_table');
            $this->db->where('sponserd_id', $node_id);
            $this->db->order_by('teambusiness', 'DESC'); // Order by money in descending order
            $query = $this->db->get();
            return $query->result(); // Return the result as an array of objects
        }
        public function get_users_first_topupdate_within_45_days() {
            // Get the current date and time
            $today = date('Y-m-d H:i:s');
            
            // Query to fetch users with first topupdate under 45 days of the current datetime
            $this->db->select('registeruser_id, topup_amt, topupdate');
            $this->db->from('ax_tbl_topup');
            
            // Ensure the topupdate is the first topupdate by using the MIN function or sorting and limiting
            $this->db->group_by('registeruser_id');
            $this->db->having('MIN(topupdate) >=', date('Y-m-d H:i:s', strtotime('-45 days', strtotime($today))));
    
            // Execute the query
            $query = $this->db->get();
            
            // Check if we have results and return them
            if ($query->num_rows() > 0) {
                return $query->result(); // Return the result if data is found
            } else {
                return null; // Return null if no results found
            }
        }//

        public function getdata_level()
        {
            $query= $this->db->select('*');
          $query= $this->db->from('reg_table');
           //$query  = $this->db->where('id',$id);
          $query = $this->db->get();
           return $query->result_array(); 
        }
      //
        public function showUserTree($userId, $lleve)
    {
      
        
        // Fetch data from the model
        $data = $this->getdata_level();
    
        // Process data into a tree structure
        $items = [];
        foreach ($data as $row) {
            $items[$row['user_id']] = $row;
            $items[$row['user_id']]['children'] = [];
        }
    
        // Build the tree starting from the given userId
        $tree = $this->buildSubTree($items, $userId);
    
        // Initialize arrays to store the levels
        $level1 = [];
        $level2 = [];
        $level3 = [];
        $level_other = [];
    
        // Process the tree and store the results in arrays
        $this->processTree($tree, 1, $level1, $level2, $level3, $level_other);
    
        // Print the arrays for each level
        if($lleve==1)
        {
            return $level1;
        }elseif($lleve==2)
        {
            return $level2;
        }elseif ($lleve==3) {
                return $level3;
        }
        else{
            return array();
        }
        // echo "Level 1 Users: ";
        // print_r();
        
        // echo "<br> Level 2 Users: ";
        // print_r($level2);
        
        // echo "<br>  Level 3 Users: ";
        // print_r($level3);
        
        // echo "<br>  Other Users: ";
        // print_r($level_other);
    }
    
    // Function to recursively build the tree structure starting from a given user_id
    private function buildSubTree(&$items, $parentId)
    {
        $branch = [];
        foreach ($items as &$item) {
            // Check if this item is a child of the parentId (sponserd_id = parentId)
            if ($item['sponserd_id'] == $parentId) {
                // Add children recursively
                $children = $this->buildSubTree($items, $item['user_id']);
                if ($children) {
                    $item['children'] = $children;
                }
                // Add this item to the branch (tree)
                $branch[] = $item;
            }
        }
        return $branch;
    }
    
    // Function to process the tree and store results in arrays
    private function processTree($tree, $level, &$level1, &$level2, &$level3, &$level_other)
    {
        foreach ($tree as $node) {
            // Check the level and store the node accordingly
            if ($level == 1) {
                $level1[] = $node['user_id'];
            } elseif ($level == 2) {
                $level2[] = $node['user_id'];
            } elseif ($level == 3) {
                $level3[] = $node['user_id'];
            } else {
                $level_other[] = $node['user_id'];
            }
    
            // Recursively process the children if they exist
            if (!empty($node['children'])) {
                $this->processTree($node['children'], $level + 1, $level1, $level2, $level3, $level_other);
            }
        }
    }
    public function inser_fastest_reward($insert_fastest_record)
    {
        if($insert_fastest_record)
        {
            $this->db->insert('fastest_incomee_wallet',$insert_fastest_record);
         
            return true;
            
        }else{
            return false;
        }
    }
    public function get_fastest_user()
    {
      
            $query= $this->db->select('*');
          $query= $this->db->from('fastest_incomee_wallet');
           //$query  = $this->db->where('id',$id);
          $query = $this->db->get();
           return $query->result_array(); 
        
    }
    // public function get_recive_fastest_income($user_id)
    // {

    //   $this->db->where('registeruser_id', $user_id); 
    //   $this->db->where('wstatus', 'FASTEST REWARDS');   // Filter rows by user_id
    // // Count the rows that match the above conditions in the video_watch_times table
    // $query = $this->db->get('direct_wallet');
        
    //     // Return the number of rows that match the conditions
    //     return $query->num_rows();
    // }
    public function get_recive_fastest_income($user_id)
{
    // Count rows in ax_tbl_nonworking
    $this->db->where('registeruser_id', $user_id);
    $this->db->where('wstatus', 'FASTEST REWARDS');
    $query1 = $this->db->get('ax_tbl_nonworking');
    $count1 = $query1->num_rows();

    // Count rows in direct_wallet
    $this->db->where('registeruser_id', $user_id);
    $this->db->where('wstatus', 'FASTEST REWARDS');
    $query2 = $this->db->get('direct_wallet');
    $count2 = $query2->num_rows();

    // Return the total count from both tables
    return $count1 + $count2;
}




    //     public function count_video_watch_times($user_id, $video_id)
    // {
    //     // Add conditions for status, user_id, and video_id
    //            // Filter rows where status is 'adds'
    //     $this->db->where('registeruser_id', $user_id); 
    //      $this->db->where('wstatus', 'adds');   // Filter rows by user_id
    //     $this->db->where('video_id', $video_id);  // Filter rows by video_id

    //     // Count the rows that match the above conditions in the video_watch_times table
    //     $query = $this->db->get('ax_tbl_nonworking');
        
    //     // Return the number of rows that match the conditions
    //     return $query->num_rows();
    // }

    
    // public function insert_refferal_wallet($reff_level_income)
    // {
    //         if(!empty($reff_level_income))
    //     {

    //     $this->db->insert('ax_tbl_refrl_wallete',$reff_level_income);
    //   //  $this->db->insert('ax_reffral_table',$reffarl_bonus);

      
    //     return True;
    //     }
    //     else{
    //         echo "bad";
    //     }   
    // }
    // public function get_parents_with_depth($category_id) {
    //     $parents = [];
    //     $depth = 0;

    //     while ($category_id) {
    //         $query = $this->db->select('*')
    //                           ->where('user_id', $category_id)
    //                           ->get('reg_table');

    //         if ($query->num_rows() == 0) {
    //             break; // Break if category not found
    //         }

    //         $category = $query->row();
    //         $parents[] = [
    //             'id' => $category->id,
    //             'user_id'=>$category->user_id,
    //             'name' => $category->fullname,
    //             'depth' => $depth,
    //         ];

    //         $category_id = $category->sponserd_id;
    //         $depth++;
           
    //     }

    //     return $parents;
    // }
   
    //         public function update_isvalid($update_isvalid ,$id)
    //         {
    //             $this->db->where('id', $id);
    //             return ($this->db->update('reg_table',$update_isvalid));
    //         }
    //         public function get_last_otp($user)
    //         {
    //             $this->db->select('*');       
    //             $this->db->from('tbl_ax_email_varification');     
    //             $this->db->where('registeruser_id',$user);   
    //             $this->db->order_by('id', 'DESC');
    //             $this->db->limit(1);     
    //             $query=$this->db->get();      
    //             return  $query->row();  
    //         }
    //         public  function isAdminLogin($adm_Id,$pass)
    //         {
            
    //          $query=$this->db->where(['admin_name'=>$adm_Id, 'password'=>$pass]);
    //          $query = $this->db->get('ax_tbl_admin_log');
    //          $datadmin=$query->row();
    //             if(!empty($datadmin))
    //             {
    //              return   $datadmin->adminid;
    //             }
    //             else{
    //                 return 0;
    //             }
    //              //return $query->row()->adminid;
    //         }
    //         public function gettopUp()
    //         {
    //             $query=$this->db->get('ax_tbl_topup');
    //             return $query->result_array(); 

    //         }
    //         public function geuser()
    //         {
    //             $query=$this->db->get('reg_table');
    //             return $query->result_array(); 
    //         }
    //         public function getdisttop($user)
    //         {
    //             $this->db->select('*');       
    //             $this->db->from('ax_tbl_topup');     
    //             $this->db->where('registeruser_id',$user);   
    //             $this->db->order_by('id', 'ASC');
    //             $this->db->limit(1);     
    //             $query=$this->db->get();      
    //             return  $query->row();  
             
    //         }
    //         public function getdetis_last_top($myspon)
    //         {
    //             $this->db->select('*');       
    //             $this->db->from('ax_tbl_topup');     
    //             $this->db->where('registeruser_id',$myspon);   
    //             $this->db->order_by('id', 'DESC');
    //             $this->db->limit(1);     
    //             $query=$this->db->get();      
    //             return  $query->row(); 
    //         }
    //         public function  getdirectusertop($sponserd_id)
    //         {
               
    //           $this->db->where('registeruser_id', $sponserd_id);
    //           $this->db->order_by('id', 'ASC');
    //           $query=$this->db->get('ax_tbl_topup'); 
    //           return $query->result_array();
                
    //         }
    //         public function getreffUser($user)
    //          {
    //             $query  = $this->db->where('sponserd_id',$user); 
    //             $query = $this->db->get('reg_table');
    //             return $query->result_array(); 
    //          }
    //          public function gettopUps($myspon, $topid)
    //          {   
    //             $this->db->select('*');       
    //             $this->db->from('ax_tbl_topup');
    //             $this->db->where('id >', $topid);  // Condition: id should be greater than top id       
    //             $this->db->where('registeruser_id',$myspon);     
    //             $this->db->order_by('id', 'DESC');
    //             $this->db->limit(1); 
    //             $query=$this->db->get();      
    //             return  $query->row();
    
    //          }
    //         public function getdist()
    //     {               
    //             $this->db->distinct(); // Add DISTINCT to the query
    //             $this->db->select('registeruser_id'); // Specify the columns which have commo value 
    //             $this->db->from('ax_tbl_topup'); // Specify the table
    //             $query = $this->db->order_by('id', 'ASC');
    //             //$this->db->where('top_id', $top_id); // Add any conditions if needed

    //             $query = $this->db->get(); // Execute the query

    //             $result = $query->result_array();
    //             return $result;
    //     }
    //        
            
    //         function istbooster($top_upby)
    //         {
                
    //             $this->db->where('booster_amt !=', '0.00');
    //             $this->db->where('registeruser_id', $top_upby);
    //             $this->db->from('booster_wallet'); 
    //             $isrowhave = $this->db->count_all_results();
    //             return $isrowhave;
    //         }
    //         public function insert_delete($inserttaskamount)
    //         {
    //             $update_action=$inserttaskamount['registeruser_id'];
    //           // echo $update_action;
    //             	$this->db->where('registeruser_id',$update_action);
    //                 $this->db->where('task_amt !=', '0.00');
		  //          $dele=$this->db->delete('task_wallet');
    //                 if($dele)
    //                 {
    //                     if($inserttaskamount)
    //                     {
    //                         $this->db->insert('task_wallet',$inserttaskamount);
    //                         $last_id=$this->db->insert_id();
    //                         return array('last_id'=> $last_id,'msg'=>'1');
                            
    //                     }else{
    //                         return array('last_id'=>0,'msg'=>'0');
    //                     }

    //                 }
                
    //         }
    //         public function delete_les_five($takuser_r)
    //         {
    //                 $this->db->where('registeruser_id',$takuser_r);
    //                 $this->db->where('task_amt !=', '0.00');
    //                  $dele=$this->db->delete('task_wallet');
    //                 return $dele;
    //         }
    //         public function inserttask($inserttaskincome)
    //         {
    //               if($inserttaskincome)
    //          {
    //              $this->db->insert('task_wallet',$inserttaskincome);
    //              $last_id=$this->db->insert_id();
    //              return array('last_id'=> $last_id,'msg'=>'1');
                 
    //          }else{
    //              return array('last_id'=>0,'msg'=>'0');
    //          }
    //         }
    //         public function insertedactivation($insert_in_activation)
    //         {
    //             if($insert_in_activation)
    //          {
    //              $this->db->insert('ax_tbl_wallet_fund',$insert_in_activation);
    //              $last_id=$this->db->insert_id();
    //              return array('last_id'=> $last_id,'msg'=>'1');
                 
    //          }else{
    //              return array('last_id'=>0,'msg'=>'0');
    //          } 
    //         }
    //         function istaskinmm($top_upby)
    //         {
                
    //             $this->db->where('task_amt !=', '0.00');
    //             $this->db->where('user_topup_task', $top_upby);
    //             $this->db->from('task_wallet'); 
    //             $isrowhave = $this->db->count_all_results();
    //             return $isrowhave;
    //         }
    //         public function getdisttaskincome($curretdae)
    //         {               
    //                 $this->db->distinct(); // Add DISTINCT to the query
    //                 $this->db->select('registeruser_id'); // Specify the columns which have commo value 
    //                 $this->db->from('task_wallet'); // Specify the table
    //                 $this->db->where('task_amt !=', '0.00');
    //               //  $this->db->where('wdate', $curretdae); // Add any conditions if needed
    //                 $this->db->order_by('id', 'ASC');
    //                 $query = $this->db->get(); // Execute the query
    
    //                 $result = $query->result_array();
    //                 return $result;
    //         }
    //         //
    //           public function getdisttaskincome_me()
    //         {
    //             $this->db->distinct(); // Add DISTINCT to the query
    //             $this->db->select('registeruser_id'); // Specify the columns which have commo value 
    //             $this->db->from('task_wallet'); // Specify the table
    //             $this->db->where('task_amt !=', '0.00');
    //             $this->db->where('DATE(wdate)', 'CURDATE()', FALSE); // Prevent escaping CURDATE() function
    //             $this->db->order_by('id', 'ASC');
    //             $query = $this->db->get(); // Execute the query

    //             $result = $query->result_array();
    //             return $result;
    //         }
    //           public function cout_today($takuser_r)
    //         {
                
    //             $this->db->where('registeruser_id',$takuser_r);
    //             $this->db->where('task_amt !=', '0.00');
    //             $this->db->where('DATE(wdate)', 'CURDATE()', FALSE);
    //             $this->db->from('task_wallet'); 
    //             $isrowhave = $this->db->count_all_results();
    //             return $isrowhave;
    //         }
    //          public function get_today_data_by_user($takuser_r) {
    //           // echo $takuser_r;
    //              $this->db->select_sum('task_amt');       
    //              $this->db->from('task_wallet');        
    //              $this->db->where('registeruser_id',$takuser_r);
    //              $this->db->where('task_amt !=', '0.00');
    //              $this->db->where('DATE(wdate)', 'CURDATE()', FALSE); // Prevent escaping CURDATE() function
    //           $query = $this->db->get();
    //             return $query->row();

    //         }
    //         //
    //         public function get_d_irect_toady($takuser_r, $curretdae)
    //         {
    //             $this->db->where('registeruser_id',$takuser_r);
    //             $this->db->where('task_amt !=', '0.00');
    //             $query = $this->db->get('task_wallet');
    //             return $query->result_array(); 
    //         }
    //         public function toatl_direct_toady($takuser_r, $curretdae)
    //         {
    //             $this->db->where('registeruser_id',$takuser_r);
    //             $this->db->where('task_amt !=', '0.00');
    //           //  $this->db->where('wdate', $curretdae);
    //             $this->db->from('task_wallet'); 
    //             $isrowhave = $this->db->count_all_results();
    //             return $isrowhave;
    //         }
    //         public function sumtodaytask($takuser_r)
    //         {  
    //     $this->db->select_sum('task_amt');       
    //     $this->db->from('task_wallet');        
    //     $this->db->where('registeruser_id',$takuser_r);
    //     $this->db->where('task_amt !=', '0.00');
    //     $this->db->order_by('id', 'ASC');
    //     $this->db->limit(5);           
    //     $query=$this->db->get();      
    //      $getdb=  $query->row()->task_amt; 
    //   return  $getdb;
    //         }
    //         public function getbooster_details()
    //         {
    //             $query  = $this->db->where('booster_amt !=', '0.00'); 
    //             $query = $this->db->get('booster_wallet');
    //             return $query->result_array(); 
    //         }
    //         public function getdetails_booter($user_boostis)
    //         {
                
    //             $this->db->select('*');       
    //             $this->db->from('booster_wallet');     
    //             $this->db->where('registeruser_id',$user_boostis);   
    //             $this->db->order_by('id', 'DESC');
    //             $this->db->limit(1);     
    //             $query=$this->db->get();      
    //             return  $query->row();  
    //         }
    //         public function insermyroitbooster($isertbooster_icomeroi)
    //         {
    //           // print_r($isertbooster_icomeroi);
    //             if($isertbooster_icomeroi)
    //          {
    //              $this->db->insert('booster_wallet',$isertbooster_icomeroi);
    //              $last_id=$this->db->insert_id();
    //              return array('last_id'=> $last_id,'msg'=>'1');
                 
    //          }else{
    //              return array('last_id'=>0,'msg'=>'0');
    //          }
    //         }
    //         public function insertbooster($insertboosterincome)
    //         {
    //             if($insertboosterincome)
    //          {
    //              $this->db->insert('booster_wallet',$insertboosterincome);
    //              $last_id=$this->db->insert_id();
    //              return array('last_id'=> $last_id,'msg'=>'1');
                 
    //          }else{
    //              return array('last_id'=>0,'msg'=>'0');
    //          }
    //         }
            
    //         
    //     public function creat_level_icome($per_day_isert)
    //     {
    //         if($per_day_isert)
    //         {

    //         $this->db->insert('ax_tbl_level_income',$per_day_isert);

    //         $last_id=$this->db->insert_id();

    //         return array('last_id'=> $last_id,'msg'=>'1');

    //         }
    //     else{

    //         return array('last_id'=>0,'msg'=>'0');
    //         }
    //     }
    //     public function getsigle_levelval($top_id)
    //     {               
    //             $this->db->distinct(); // Add DISTINCT to the query
    //             $this->db->select('top_id, level_id'); // Specify the columns which have commo value 
    //             $this->db->from('ax_tbl_level_income'); // Specify the table
    //             $query = $this->db->order_by('id', 'DESC');
    //             $this->db->where('top_id', $top_id); // Add any conditions if needed

    //             $query = $this->db->get(); // Execute the query

    //             $result = $query->result_array();
    //             return $result;
    //     }
    //     public function get_direct_children($node_id) {
    //         $this->db->select('user_id, teambusiness');
    //         $this->db->from('reg_table');
    //         $this->db->where('sponserd_id', $node_id);
    //         $this->db->order_by('teambusiness', 'DESC'); // Order by money in descending order
    //         $query = $this->db->get();
    
    //         return $query->result(); // Return the result as an array of objects
    //     }
    //     public function count_dirct_user($node_id)
    //     {
           
    //             $this->db->where('sponserd_id', $node_id);
    //             $this->db->from('reg_table');
    //             $isrowhave = $this->db->count_all_results();
    //             return $isrowhave;
    //     }
    //     public function getIs_salary_pack($node_id)
    //     {
    //         // $this->db->select('*');
    //         // $this->db->from('salary_wallet');
    //         // $this->db->where('registeruser_id', $node_id);
    //         // $this->db->order_by('id', 'DESC'); // Order by money in descending order
    //         // $query = $this->db->get();
    
    //         // return $query->result(); 
    //         $this->db->where('registeruser_id', $node_id);
    //             $this->db->from('salary_wallet');
    //             $isrowhave = $this->db->count_all_results();
    //             return $isrowhave;
    //     }
    //     public function insert_emails($Insert_msg)
    //     {
    //         if($Insert_msg)
    //         {
    //             $this->db->insert('tbl_ax_email_varification',$Insert_msg);
    //             $last_id=$this->db->insert_id();
    //             return true;
                
    //         }else{
    //             return false;
    //         } 
    //     }
    //     public function insertmysalary($insert_sallry)
    //     {
    //         if($insert_sallry)
    //         {
    //             $this->db->insert('salary_wallet',$insert_sallry);
    //             $last_id=$this->db->insert_id();
    //             return array('last_id'=> $last_id,'msg'=>'1');
                
    //         }else{
    //             return array('last_id'=>0,'msg'=>'0');
    //         } 
    //     }
    //     public function insert_testcr($insert_data)
    //     {

    //         if($insert_data)
    //         {
    //             $this->db->insert('cron_test', $insert_data);
    //             $last_id=$this->db->insert_id();
    //             return array('last_id'=> $last_id,'msg'=>'1');
                
    //         }else{
    //             return array('last_id'=>0,'msg'=>'0');
    //         } 
    //     }

   
    
    // public function insert_booster_working($insert_bosster)
    // {
    //      if($insert_bosster)
    //     {
    //         $this->db->insert('ax_tbl_nonworking',$insert_bosster);
    //         $last_id=$this->db->insert_id();
    //         return array('last_id'=> $last_id,'msg'=>'1');
            
    //     }else{
    //         return array('last_id'=>0,'msg'=>'0');
    //     } 
    // }
    //  public function get_first_details($myspon, $date) {
    //           // echo $takuser_r;
    //              $this->db->select('*');       
    //              $this->db->from('ax_tbl_topup');     
    //              $this->db->where('registeruser_id',$myspon);
    //              $this->db->where('DATE(topupdate)', $date);
    //              //$this->db->where('DATE(wdate)', 'CURDATE()', FALSE);   
    //              $this->db->order_by('id', 'ASC');
    //              $this->db->limit(1);        
    //              // Prevent escaping CURDATE() function
    //              $query = $this->db->get();
    //              return $query->row();

    //         }
          
    //          public function all_count_tadya_top($user_id, $date) {
    //                     $this->db->where('registeruser_id',$user_id);
    //                      $this->db->where('DATE(topupdate)', $date);
    //                     //$this->db->where('DATE(wdate)', 'CURDATE()', FALSE);// FALSE to avoid escaping CURDATE()
    //                     $this->db->from('ax_tbl_topup'); // Replace 'your_table_name' with your actual table name
    //                     return $this->db->count_all_results(); // Returns the count of rows

    //                 }
    //         public function insert_sallary_working($insert_wsallr)
    //         {
    //              if($insert_wsallr)
    //     {
    //         $this->db->insert('ax_tbl_nonworking',$insert_wsallr);
    //         $last_id=$this->db->insert_id();
    //         return array('last_id'=> $last_id,'msg'=>'1');
            
    //     }else{
    //         return array('last_id'=>0,'msg'=>'0');
    //     } 
    //         }
     public function get_all_advertuer()
    {
        $this->db->select('id, registeruser_id, apv');
        $this->db->where('roi_apv_active', 1);
        $this->db->where('rpv', 0);
        $query = $this->db->get('ax_tbl_topup');
        return $query->result_array();
    }
     public function get_all_advertiser_rpv()
    {
        $this->db->select('id, registeruser_id, topup_amt, rpv');
        $this->db->where('is_active_rpv', 1);
        $this->db->where('rpv >', 0);
        $query = $this->db->get('ax_tbl_topup');
        return $query->result_array();
    }
    public function getrpvincomee($user_id, $t_id)
    {
          $this->db->where('registeruser_id', $user_id);
        $this->db->where('t_id', $t_id);
        $this->db->where('wstatus', 'Re-topup');
        $query = $this->db->get('ax_tbl_nonworking');
        return $query->num_rows();
    }
public function retopupincomesume($user_id, $t_id)
{
    $this->db->select_sum('credit');
    $this->db->from('ax_tbl_nonworking');
    $this->db->where('wstatus', 'Re-top Income');
    $this->db->where('registeruser_id', $user_id);
    $this->db->where('t_id', $t_id);

    $query = $this->db->get();
    $result = $query->row();

    // Correct property name usage
    $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;

    return $amt_sum;
}
public function insertretopincome($data)
{
    return ($this->db->insert('ax_tbl_nonworking', $data));  
}

    public function update_rpvretop($id)
    {
     
        $this->db->where('id', $id)
                 ->update('ax_tbl_topup', ['is_active_rpv' => 0]);
    
    }


    // Count how many APV credits given for this user & topup
    public function count_get_apv($user_id, $t_id)
    {
        $this->db->where('registeruser_id', $user_id);
        $this->db->where('t_id', $t_id);
        $query = $this->db->get('ax_tbl_apv_wallet');
        return $query->num_rows();
    }

    // Batch insert to apv_wallet
    public function insert_batch_apv_wallet($data)
    {
        return $this->db->insert_batch('ax_tbl_apv_wallet', $data);
    }

    // Batch update to topup (roi_apv_active = 0)
    public function update_batch_topup($data)
    {
        return $this->db->update_batch('ax_tbl_topup', $data, 'id');
    }
  
   //  public function get_all_user_which_have_left_right()
   //   {
   //    //  $isone=1;
   //        $this->db->select('parent_idd'); // Select the parent_idd (the user)
   //  $this->db->from('reg_table'); // From the reg_table
   // //  $this->db->where('isactive', $isone);
   //  //$this->db->where('isbot', $isone);
   //   $this->db->where('istopup ', 1); 
   //  $this->db->group_by('parent_idd'); // Group by parent_idd
   //  $this->db->having('COUNT(DISTINCT position) = 2'); // Ensure there are both left and right positions

   //  // Execute the query
   //  $query = $this->db->get();

   //  // Check if the query returned any results
   //  if ($query->num_rows() > 0) {
   //      // Return the result as an array of parent_idd
   //      return $query->result_array();
   //      } else {
   //          // No results, return empty array
   //          return [];
   //      }

       
   //   }
    //old

    // public function get_left_user_count($user_id)
    //     {
    //         //$this->db->where('parent_idd', $user_id);
            
    //         $this->db->where('sponserd_id', $user_id);
    //         $this->db->where('actual_position', 'left');
    //         $this->db->where('istopup', 1);
    //         //$this->db->where('position', 'left');
    //         $query = $this->db->get('reg_table');
    //         return $query->num_rows();
    //     }

    // public function get_right_user_count($user_id)
    //     {
    //         //$this->db->where('parent_idd', $user_id);
    //         $this->db->where('sponserd_id', $user_id);
    //         $this->db->where('istopup', 1);
    //         $this->db->where('actual_position', 'right');
    //         //$this->db->where('position', 'right');
    //         $query = $this->db->get('reg_table');
    //         return $query->num_rows();
    //     }




    //  public function get_left_user($user_id)
    // {
    //     $this->db->select('user_id');
    //     $this->db->from('reg_table');
    //     $this->db->where('parent_idd', $user_id);
    //     $this->db->where('position', 'left');
    //      $query = $this->db->get();
    //     // Check if a result is found
    //     if ($query->num_rows() > 0) {
    //         // Return the user_id
    //         return $query->row()->user_id;
    //     } else {
    //         // Return null if no result found
    //         return null;
    //     }
    // }
          // public function get_right_user($user_id)
    // {
    //     $this->db->select('user_id');
    //     $this->db->from('reg_table');
    //     $this->db->where('parent_idd', $user_id);
    //     $this->db->where('position', 'right');
    //      $query = $this->db->get();
    //     // Check if a result is found
    //     if ($query->num_rows() > 0) {
    //         // Return the user_id
    //         return $query->row()->user_id;
    //     } else {
    //         // Return null if no result found
    //         return null;
    //     }
    // }

    public function get_all_user_which_have_left_right()
{
    $istopu=1;
    $this->db->select('parent_idd');
    $this->db->from('reg_table');
    $this->db->where('istopup', $istopu);
    $this->db->where_in('actual_position', ['Left', 'Right']);
    $this->db->group_by('parent_idd');
    $this->db->having('COUNT(DISTINCT actual_position) = 2'); // Must have both Left and Right

    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        return $query->result_array();
    } else {
        return [];
    }
}

     public function get_left_user_total_pv($user_id)
    {
        // Step 1: Get all user IDs under the parent on the 'left' side
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('istopup', 1);
        $this->db->where('sponserd_id', $user_id);
        $this->db->where('actual_position', 'left');
        $query = $this->db->get();

        if ($query->num_rows() == 0) {
            // No users on the left side
            return 0;
        }

        $left_users = $query->result();
        $total_pv = 0;

        // Step 2: Loop through each left user and sum their pv
        foreach ($left_users as $user) {
            $this->db->select_sum('pv');
            $this->db->from('ax_tbl_topup');
            $this->db->where('registeruser_id', $user->user_id);
            $query_pv = $this->db->get();
            $result_pv = $query_pv->row();
            $pv = ($result_pv && isset($result_pv->pv)) ? $result_pv->pv : 0;

            $total_pv += $pv;
        }

        return $total_pv;
    }
    public function get_right_user_total_pv($user_id)
    {
        // Step 1: Get all user IDs under the parent on the 'left' side
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('istopup', 1);
        $this->db->where('sponserd_id', $user_id);
        $this->db->where('actual_position', 'right');
        $query = $this->db->get();

        if ($query->num_rows() == 0) {
            // No users on the left side
            return 0;
        }

        $left_users = $query->result();
        $total_pv = 0;

        // Step 2: Loop through each left user and sum their pv
        foreach ($left_users as $user) {
            $this->db->select_sum('pv');
            $this->db->from('ax_tbl_topup');
            $this->db->where('registeruser_id', $user->user_id);
            $query_pv = $this->db->get();
            $result_pv = $query_pv->row();
            $pv = ($result_pv && isset($result_pv->pv)) ? $result_pv->pv : 0;

            $total_pv += $pv;
        }

        return $total_pv;
    }

public function user_pv($user_id, $side)
{
    // Validate $side to prevent SQL injection or misuse
    if (!in_array($side, ['left', 'right'])) {
        return 0; // or throw an error
    }

    $this->db->select_sum($side);
    $this->db->from('pv_wallet');
    $this->db->where('registeruser_id', $user_id);

    $query = $this->db->get();
    $result = $query->row();

    // Return the total PV on the given side, default to 0 if not set
    $amt_sum = ($result && isset($result->$side)) ? $result->$side : 0;

    return $amt_sum;
}
public function insert_pv_matching($insert_val)
{
    if($insert_val)
        {

        $this->db->insert('pv_wallet',$insert_val);

        $last_id=$this->db->insert_id();

        return $last_id;

        }
        else{

            return  False;                    
        }
}

public function get_first_direct_topup($user_id, $side)
{
    // Validate side value
    if (!in_array($side, ['left', 'right'])) {
        return 0; // or throw new Exception("Invalid side.");
    }

    // Build the query
    $this->db->select('istopup');
    $this->db->from('reg_table');
    $this->db->where('parent_idd', $user_id);
    $this->db->where('actual_position', $side);
    $this->db->order_by('id', 'ASC'); // Ensures it's the first created one
    $this->db->limit(1);

    // Execute and fetch the result
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        $row = $query->row();
        return $row->istopup;
    }

    return 0; // No matching row found
}

public function get_usertopup_direct_topup($user_id, $side)
{
    // Validate side value
    if (!in_array($side, ['left', 'right'])) {
        return 0; // or throw new Exception("Invalid side.");
    } 
    $this->db->where('sponserd_id', $user_id);
    $this->db->where('actual_position', $side);
    $this->db->where('istopup', 1);

    $query = $this->db->get('reg_table');

    return $query->num_rows();
}


public function our_count_active_team_members($parent_id, &$active_count) {
    // Get all direct children of the given parent
    $this->db->where('sponserd_id', $parent_id);
    $query = $this->db->get('reg_table');
    $subordinates = $query->result();

    // Loop through each subordinate
    foreach ($subordinates as $subordinate) {
        // Count only active members
        if ($subordinate->istopup == 1) {
            $active_count++;
        }

        // Recursively check their subordinates
        $this->our_count_active_team_members($subordinate->user_id, $active_count);
    }
}
public function get_last_month_topup_sum() 
{
    // Get the first and last day of the previous month
    $first_day_last_month = date('Y-m-01', strtotime('first day of last month'));
    $last_day_last_month = date('Y-m-t', strtotime('last day of last month'));

    // Perform the sum query for the last month's date range
    $this->db->select_sum('topup_amt');  // Sum the 'topup_amt' column
    $this->db->from('ax_tbl_topup');

    // Filter records where 'topupdate' is between the start and end of last month
    $this->db->where('topupdate >=', $first_day_last_month);
    $this->db->where('topupdate <=', $last_day_last_month);

    // Execute the query
    $query = $this->db->get();

    // Check if there are any results
    if ($query->num_rows() > 0) {
        // Return the sum value
        return $query->row()->topup_amt ?? 0;
    } else {
        // If no records found, return 0
        return 0;
    }
}
 public function count_starruser_ends($on_stt)
    {
          $royalty_value=$on_stt;
        //$this->db->where('user_id', $user_id); 
         $this->db->where('royalty', $royalty_value);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }

public function count_days_userpass($user_id)
{
    // Get current date (start of the day)
    $current_date = date("Y-m-d");

    // Get earliest topupdate for user
    $this->db->where('registeruser_id', $user_id);
    $this->db->order_by('id', 'ASC');
    $this->db->limit(1);
    $query = $this->db->get('ax_tbl_topup');
    $dateregis = $query->row();

    if (!empty($dateregis)) {
        // Get topupdate date (remove time part)
        $topupdate_date = date("Y-m-d", strtotime($dateregis->topupdate));

        // Convert both to DateTime objects
        $date1 = new DateTime($topupdate_date);
        $date2 = new DateTime($current_date);

        // Calculate the difference
        $interval = $date1->diff($date2);
        $days = (int) $interval->days;

        // Optional: Ensure result is non-negative
        return $days >= 0 ? $days + 1 : 0; // add 1 to include the start day
    } else {
        return false;
    }
}
// public function get_alltopuuser()
// {
//     return $this->db
//                 ->select('id, registeruser_id, pool_no')
//                 ->where('pool_no <= 11')  // pass full condition as a string
//                 ->get('ax_tbl_topup')
//                 ->result_array(); 
// }
// public function get_informationthis($iddd, $poll)
// {
//     $this->db->where('id >', $iddd);
//     $this->db->where('pool_no', $poll);
//     $query = $this->db->get('ax_tbl_topup');
//     return $query->num_rows(); // returns count of matching rows
// }
// public function get_pool_details_last($user_id)
// {
//     return $this->db
//                 ->where('registeruser_id', $user_id)
//                 ->order_by('id', 'DESC')  // assumes 'id' is auto-increment
//                 ->limit(1)
//                 ->get('pool_status')
//                 ->row_array();  // returns single row as array
// }
//   public function crete_pool_userincome($insert_rewartbl)
//                     {
//                         if($insert_rewartbl)
//                              {
//                                  $this->db->insert('pool_status',$insert_rewartbl);
                              
//                                  return true;
                                 
//                              }else{
//                                  return false;
//                              }
//                     }
//                     public function insert_pool_userincome($insert_rewartbl)
//                     {
//                         if($insert_rewartbl)
//                              {
//                                  $this->db->insert('success_pool_status',$insert_rewartbl);
                              
//                                  return true;
                                 
//                              }else{
//                                  return false;
//                              }
//                     }
// public function createRoi($insert_rewartbl)
// {
//       if($insert_rewartbl)
//                              {
//                                  $this->db->insert('ax_tbl_nonworking',$insert_rewartbl);
                              
//                                  return true;
                                 
//                              }else{
//                                  return false;
//                              }
// }

 public function get_alltopuuser()
{
    return $this->db
        ->select('id, registeruser_id, pool_no')
        ->where('pool_no <=', 11)
        ->get('auto_poolpv')
        ->result_array();
}

// public function get_alltopuuser()
// {
//     $sql = "
//         SELECT t.id, t.registeruser_id, t.pool_no
//         FROM ax_tbl_topup t
//         INNER JOIN (
//             SELECT registeruser_id, MIN(id) AS min_id
//             FROM ax_tbl_topup
//             WHERE pool_no <= 11
//             GROUP BY registeruser_id
//         ) AS first_rows
//         ON t.registeruser_id = first_rows.registeruser_id
//         AND t.id = first_rows.min_id
//         WHERE t.pool_no <= 11
//     ";

//     $query = $this->db->query($sql);
//     return $query->result_array();
// }


    public function get_informationthis($id, $pool_no)
    {
        return $this->db
            ->where('id >', $id)
            ->where('pool_no', $pool_no)
            ->get('ax_tbl_topup')
            ->num_rows();
    }

    public function get_all_last_pool_statuses()
    {
        $result = $this->db
            ->select('registeruser_id, pool, level')
            ->from('pool_status')
            ->group_by('registeruser_id')
            ->order_by('id', 'DESC')
            ->get()
            ->result_array();

        $data = [];
        foreach ($result as $row) {
            $data[$row['registeruser_id']] = $row;
        }
        return $data;
    }

    public function insert_pool_status_batch($data)
    {
        if (!empty($data)) {
            $this->db->insert_batch('pool_status', $data);
        }
    }

    public function insert_success_pool_status_batch($data)
    {
        if (!empty($data)) {
            $this->db->insert_batch('success_pool_status', $data);
        }
    }

    public function insert_nonworking_batch($data)
    {
        if (!empty($data)) {
            $this->db->insert_batch('ax_tbl_nonworking', $data);
        }
    }

    public function update_user_pool($id, $new_pool)
    {
        $this->db->where('id', $id)
                 ->update('ax_tbl_topup', ['pool_no' => $new_pool]);
    }

      public function get_purchase_history()
    {
        $this->db->select('id, purchage_id, registeruser_id, rpv, Arpv');
        $this->db->from('ax_tbl_prchage');
        $this->db->where('Arpv >', 0);
        $this->db->where('active', 1);
        $query = $this->db->get();
        return $query->result_array();
    }
    // public function get_retopup_history
    // {
    //    $this->db->select('id, registeruser_id, rpv');
    //     $this->db->from('ax_tbl_topup');
    //     $this->db->where('rpv >', 0);
    //    // $this->db->where('active', 1);
    //     $query = $this->db->get();
    //     return $query->result_array(); 
    // }

    // Get number of Advertisement Re-Purchase Income entries for a user + purchase
    public function get_advrtise_amtthis($p_user_id, $t_id)
    {
        $this->db->where('registeruser_id', $p_user_id);
        $this->db->where('t_id', $t_id);
        $this->db->where('wstatus', 'Advertisement Re-Purchase Income');
        $query = $this->db->get('direct_wallet');
        return $query->num_rows(); 
    }

    // Mark an advertisement purchase as complete
    public function update_advertize_id($update_advertize, $id)
    {
        $this->db->where('id', $id);
        $query = $this->db->update('ax_tbl_prchage', $update_advertize);
        return $query ? 1 : 0;
    }

    //
    public function get_first_direct_ispurchage($user_id, $side)
    {
        // Validate side value
        if (!in_array($side, ['left', 'right'])) {
            return 0; // or throw new Exception("Invalid side.");
        }

        // Build the query
        $this->db->select('isrepurchase');
        $this->db->from('reg_table');
        $this->db->where('sponserd_id', $user_id);
        $this->db->where('actual_position', $side);
        $this->db->order_by('id', 'ASC'); // Ensures it's the first created one
        $this->db->limit(1);

        // Execute and fetch the result
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->isrepurchase;
        }

        return 0; // No matching row found
    }


     public function get_left_user_total_rbpv($user_id)
    {
        // Step 1: Get all user IDs under the parent on the 'left' side
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('isrepurchase', 1);
        $this->db->where('sponserd_id', $user_id);
        $this->db->where('actual_position', 'left');
        $query = $this->db->get();

        if ($query->num_rows() == 0) {
            // No users on the left side
            return 0;
        }

        $left_users = $query->result();
        $total_pv = 0;

        // Step 2: Loop through each left user and sum their pv
        foreach ($left_users as $user) {
            $this->db->select_sum('rbpv');
            $this->db->from('ax_tbl_prchage');
            $this->db->where('registeruser_id', $user->user_id);
            $query_pv = $this->db->get();
            $result_rbpv = $query_pv->row();
            $rbpv = ($result_rbpv && isset($result_rbpv->rbpv)) ? $result_rbpv->rbpv : 0;

            $total_pv += $rbpv;
        }

        return $total_pv;
    }
    public function get_right_user_total_rbpv($user_id)
    {
        // Step 1: Get all user IDs under the parent on the 'left' side
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('isrepurchase', 1);
        $this->db->where('sponserd_id', $user_id);
        $this->db->where('actual_position', 'right');
        $query = $this->db->get();

        if ($query->num_rows() == 0) {
            // No users on the left side
            return 0;
        }

        $left_users = $query->result();
        $total_pv = 0;

        // Step 2: Loop through each left user and sum their pv
        foreach ($left_users as $user) {
            $this->db->select_sum('rbpv');
            $this->db->from('ax_tbl_prchage');
            $this->db->where('registeruser_id', $user->user_id);
            $query_pv = $this->db->get();
            $result_pv = $query_pv->row();
            $rbpv = ($result_pv && isset($result_pv->rbpv)) ? $result_pv->rbpv : 0;

            $total_pv += $rbpv;
        }

        return $total_pv;
    }
    public function user_rbpv($user_id, $side)
{
    // Validate $side to prevent SQL injection or misuse
    if (!in_array($side, ['left', 'right'])) {
        return 0; // or throw an error
    }

    $this->db->select_sum($side);
    $this->db->from('rpv_wallet');
    $this->db->where('registeruser_id', $user_id);

    $query = $this->db->get();
    $result = $query->row();

    // Return the total PV on the given side, default to 0 if not set
    $amt_sum = ($result && isset($result->$side)) ? $result->$side : 0;

    return $amt_sum;
}
public function insert_rbpv_matching($insert_val)
{
    return $this->db->insert('rpv_wallet', $insert_val);
}
    public function get_all_user_which_have_left_rightrpbv()
{
    $this->db->select('sponserd_id');
    $this->db->from('reg_table');
    $this->db->where('isrepurchase', 1);
    $this->db->where_in('actual_position', ['Left', 'Right']);
    $this->db->group_by('sponserd_id');
    $this->db->having('COUNT(DISTINCT actual_position) = 2'); // Must have both Left and Right

    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        return $query->result_array();
    } else {
        return [];
    }
}
 public function insert_binary_nonworking($insert_bosster)
{
    return $this->db->insert('ax_tbl_nonworking', $insert_bosster);
}

}  