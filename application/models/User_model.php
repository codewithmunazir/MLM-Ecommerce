<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class User_model extends CI_Model
{
     public function __construct()
    {
      parent::__construct();
       $this->load->helper('commonn_helper');
      date_default_timezone_set('Asia/Kolkata');
    }
     public function get_team_member($member_id) {
        $this->db->where('user_id', $member_id);
        $query = $this->db->get('reg_table');
        return $query->row(); // Return the team member
    }

    public function count_myteam_member($user_id)
    {
        
        $this->db->where('sponserd_id', $user_id); 
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }
    public function getpack()
    {
        $this->db->distinct();
        $this->db->select('packnm');
        $this->db->order_by('id', 'ASC'); // optional, to sort the result
        $query = $this->db->get('ax_tbl_pack');
        return $query->result_array();
    }
    public function get_pack_by_pv($pv)
    {
        $this->db->select('id, packamount1, pv');
        $this->db->where('packnm', $pv);
        $query = $this->db->get('ax_tbl_pack');
        return $query->result_array();
    }

    // public function getpack()
    // {
    //     dinstinc pv  i want get if there are like pv rows 1,1,2,3,4,5,5,6,1,2
    //     reutl 123456
    //     $query=$this->db->get('ax_tbl_pack');
    //  return $query->result_array(); 

    // }
    public function count_team_members($parent_id, &$active_count = 0, &$inactive_count = 0) {
        // Query to get all subordinates (children) of the given parent_id
        $this->db->where('sponserd_id', $parent_id);
        $query = $this->db->get('reg_table');
        $subordinates = $query->result();

        // Iterate through subordinates
        foreach ($subordinates as $subordinate) {
            // Check if the current subordinate is active or inactive
            if ($subordinate->istopup ==1) {
                $active_count++;
            } else {
                $inactive_count++;
            }

            // Recursively count their subordinates (children)
            $this->count_team_members($subordinate->user_id, $active_count, $inactive_count);
        }
    }//

    //
     public function count_team_member_s($parent_id) {
        $count = 0;

        // Fetch all direct child nodes (team members) of the current parent node
        $this->db->where('sponserd_id', $parent_id);
        $query = $this->db->get('reg_table');  // Assuming the table is named 'nodes'
        $children = $query->result();

        // Count the direct children (team members)
        $count += $query->num_rows();

        // For each child, recursively count their team members
        foreach ($children as $child) {
            $count += $this->count_team_member_s($child->user_id);  // Recursively count descendants
        }

        return $count;
    }
    //
    public function update_paawaorduser($data, $id)
    { 
        $appointment_id = $id;
        $appointment = array('password' => $data,);    
        $this->db->where('user_id', $appointment_id);
        $query=$this->db->update('reg_table', $appointment);
        if($query){
            return 1;
        }
        else{
            return 0;
        }
    }
     public function update_txnpaawaorduser($data, $id)
    {
        $appointment_id = $id;
        $appointment = array('txn_password' => $data,);    
        $this->db->where('user_id', $appointment_id);
        $query=$this->db->update('reg_table', $appointment);
        if($query){
            return 1;
        }
        else{
            return 0;
        }
    }
    public function insert_usddt($insert_usddt)
    {
            if($insert_usddt)
         {
          return($this->db->insert('ax_tbl_profile',$insert_usddt));
         }
         else{
             return 0;
         }
    }
    public function insert_bank_account($insertbankdata)
    {
        if($insertbankdata)
         {
          return($this->db->insert('ax_tbl_profile',$insertbankdata));
         }
         else{
             return 0;
         }
    }
    public function update_bank_account($bankdata, $id)
    {
        $this->db->where('id', $id);
        return ($this->db->update('ax_tbl_profile',$bankdata));
    }
     public function getreffUser($myreff)
    {
        $query  = $this->db->where('sponserd_id',$myreff);
        
      $query = $this->db->get('reg_table');
       return $query->result_array(); 
    }
        public function getdata_level()
    {
        $query= $this->db->select('*');
      $query= $this->db->from('reg_table');
       //$query  = $this->db->where('id',$id);
      $query = $this->db->get();
       return $query->result_array(); 
    }
     public function request_inr_funds($request_fnd_inr)
    {
        if($request_fnd_inr)
         {
          return($this->db->insert('ax_tbl_fund_request',$request_fnd_inr));
         }
         else{
             return 0;
         }
    }

    public function purchese_request($request_fnd_inr)
    {
        if($request_fnd_inr)
         {
          return($this->db->insert('ax_tbl_purchage_request',$request_fnd_inr));
         }
         else{
             return 0;
         }
    }

    public function purchese_request_history($userid)
    {
        
        $query=$this->db->where('registeruser_id',$userid);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_purchage_request');
        // echo $this->db->last_query();
        return $query->result_array();
    }
     public function purchese_request_history_state($userid)
    {
        
        $query=$this->db->where('registeruser_id',$userid);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_prchage');
        // echo $this->db->last_query();
        return $query->result_array();
    }

    
     public function transferfund_activewallf1($tranferactive)
    {
         if($tranferactive)
         {
          return($this->db->insert('ax_tbl_wallet_fund',$tranferactive));
         }
         else{
             return 0;
         }
    }

    public function transferfund_activewallf_s2($recieve_ctive)
    {
             if($recieve_ctive)
             {
             return($this->db->insert('ax_tbl_wallet_fund',$recieve_ctive));
             }
             else{
             return 0;
             }
    }
       public function getfundrequest_history($userid)
    {
        
        $query=$this->db->where('registeruser_id',$userid);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_fund_request');
//       echo $this->db->last_query();
        return $query->result_array();
    }
    public function getTransferHistory($myuserId)
    {
        $query=$this->db->where('show_for',$myuserId);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_wallet_fund');
//       echo $this->db->last_query();
        return $query->result_array();
     
    }
    //
public function p2pgetTransferHistory($myuserId)
{
    $this->db->where('registeruser_id', $myuserId);
    $this->db->group_start(); 
    $this->db->like('wstatus', 'Transfer to', 'after');   // starts with "Transfer To"
    $this->db->or_like('wstatus', 'Recieve From', 'after'); // starts with "Receive From"
    $this->db->group_end(); 
    $this->db->order_by('id', 'DESC');
    $query = $this->db->get('ax_tbl_wallet_fund');
    return $query->result_array();
}


    public function topup($topup)
    {   
        $istopup=1;
        $appointment_id =$topup['registeruser_id'];
        $appointment = array('istopup' => $istopup,);    
        $this->db->where('user_id', $appointment_id);
        $query=$this->db->update('reg_table', $appointment);
        if($query){
            if($topup)
            {
             $this->db->insert('ax_tbl_topup',$topup);
             $last_id=$this->db->insert_id();
             return array('last_id'=> $last_id,'msg'=>'1'); 
             }else{
             return array('last_id'=>0,'msg'=>'0');
            }   
        }
        else{
            return 0;
        }      
    }
     public function get_parents_with_depth($category_id) {
        $parents = [];
        $depth = 0;

        while ($category_id) {
            $query = $this->db->select('*')
                              ->where('user_id', $category_id)
                              ->get('reg_table');

            if ($query->num_rows() == 0) {
                break; // Break if category not found
            }

            $category = $query->row();
            $parents[] = [
                'id' => $category->id,
                'user_id'=>$category->user_id,
                'name' => $category->fullname,
                'depth' => $depth,
            ];

            $category_id = $category->sponserd_id;
            $depth++;
           
        }

        return $parents;
    }
    public function update_teambusiness($updteambuns, $forusrsid)
    {
        $appointment_id = $forusrsid;
        $appointment = array('teambusiness' => $updteambuns,);    
        $this->db->where('user_id', $appointment_id);
        $query=$this->db->update('reg_table', $appointment);
        if($query){
            return 1;
        }
        else{
            return 0;
        }
    }
    public function gettophistory($myuserid)
    {
        
        $query=$this->db->where('topup_by',$myuserid);
        $query=$this->db->or_where('registeruser_id',$myuserid);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_topup');
        return $query->result_array();
        
    } 
     public function get_wallet_data($user_id) {
    // SQL query to fetch data from all three tables with wallet name
    $query = $this->db->query("
        SELECT credit, debit, wdate, wstatus, to_id AS remark, 'Activation Wallet' AS wallet_name
        FROM ax_tbl_wallet_fund 
        WHERE registeruser_id = ?
        UNION ALL
        SELECT credit, debit, wdate, wstatus, remark, 'Non-working' AS wallet_name
        FROM ax_tbl_nonworking 
        WHERE registeruser_id = ?
        UNION ALL
        SELECT credit, debit, wdate, wstatus, remark, 'Working Wallet' AS wallet_name
        FROM direct_wallet 
        WHERE registeruser_id = ?
        ORDER BY wdate DESC
    ", array($user_id, $user_id, $user_id));

    // Return the result as an array
    return $query->result_array(); 
}
    public function getwithdrawal_history($user_id)
    {
        $query=$this->db->where('registeruser_id',$user_id);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_request');
//       echo $this->db->last_query();
        return $query->result_array(); 
    }
    public function check_widdrawl_stop()
    {
        $service_name="Withdraw";
        $this->db->select('status');        
        $this->db->from('ax_tbl_servicess');        
        $this->db->where('services_name',$service_name);        
        $query=$this->db->get();        
        return  $query->row(); 
    }
    public function request_withdraw($withdra_request)
    {
        if($withdra_request)
         {
             $this->db->insert('ax_tbl_request',$withdra_request);
             $last_id=$this->db->insert_id();
             return array('last_id'=> $last_id,'msg'=>'1');
             
         }else{
             return array('last_id'=>0,'msg'=>'0');
         }  
        
    }

     public function debitidiffwalleyte($debitfrommain ,$tablename)
    {
        
        if(!empty($debitfrommain)  && !empty($tablename))
         {
        
         return($this->db->insert($tablename, $debitfrommain));
          //echo $this->db->last_query();
         }
         else{
            return 0;
         }
         
    }
      public function creditinactive($creaditinactiv)
    {
        if($creaditinactiv)
         {
          return($this->db->insert('ax_tbl_wallet_fund',$creaditinactiv));
         }
         else{
             return 0;
         }
    }
    public function  checkbankaccount($uid)
   {
    $conddition = array('registeruser_id'=>$uid, 'isactive' =>True);    
    $query=$this->db->select('*');      
    $query=$this->db->from('ax_tbl_profile');       
    $query=$this->db->where($conddition);       
    $query=$this->db->get();        
    //return  $query->row(); 
    if($query->num_rows() >= 1){
       // return  $query->row();
       return 1;
    }
    else{
        return 0;
        
     }

        
    }
    public function compose_email($emailcompose)
    {
        if($emailcompose)
        {
         return($this->db->insert('ax_tbl_email',$emailcompose));
        }
        else{
            return 0;
        }
    }
    public function get_inboxmail($usri_id)
    {
        $query=$this->db->where('mail_to',$usri_id);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_email');
        return $query->result_array(); 
    }
    public function mymail($mycht_id)
    {
      
    $this->db->select('*');     
    $this->db->from('ax_tbl_email');        
    $this->db->where('chat_key',$mycht_id);     
    $query=$this->db->get();        
    return  $query->row(); 
    }
    public function hide_mymail($mycht_id)
    {
        $visul=0;
        $appointment_id = $mycht_id;
        $appointment = array('visiblity' => $visul);    
        $this->db->where('chat_key', $appointment_id);
        $query=$this->db->update('ax_tbl_email', $appointment);
        if($query){
            return 1;
        }
        else{
            return 0;
        }   
    }
    public function get_inboxboxmail($my_userid)
    {
        $visul=1;
        $query=$this->db->where('mail_to',$my_userid);
        $query=$this->db->where('visiblity',$visul);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_email');
        return $query->result_array(); 
    }
    public function get_outboxmail($usri_id)
    {
        $visul=1;
        $query=$this->db->where('registeruser_id',$usri_id);
        $query=$this->db->where('visiblity',$visul);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_email');
        return $query->result_array(); 
    }
      public function get_last_video() {
        $this->db->order_by('id', 'DESC'); // Assuming there's a `created_at` column for sorting
        $this->db->limit(1); // Get the last row
        $query = $this->db->get('videos'); // Assuming your table is called 'videos'
        
        return $query->row_array(); // Return the video data
    }
    //
  
public function save_watch_time($data, $user_id, $video_id,$watch_idd) {
        // Log the data being inserted
        log_message('debug', 'Inserting watch time data: ' . json_encode($data));

        // Attempt to insert the data into the database
        $insert = $this->db->insert('video_watch_times', $data);

        // Check if the insert was successful
        if ($insert) {
           date_default_timezone_set('Asia/Kolkata'); 
        // //     $vedeo_roi= array( 
        // //     'registeruser_id'=>$user_id, 
        // //     'credit'=>10, 
        // //     'wdate'=>date('Y-m-d H:i:s'), 
        // //     'wstatus'=>'success', 
        // //     'video_id'=>$video_id,
        // //     'watch_id'=>$watch_idd
        // // ); 
        // //     $this->db->insert('video_adds_gen_user', $vedeo_roi);
        //     $mone_reward= array(
        //     'registeruser_id' =>$user_id, 
        //     'credit' =>10, 
        //     'wdate' =>date('Y-m-d H:i:s'), 
        //     'wstatus' =>'ads',
        //     'remark' =>$watch_idd,
        //     'type_income'=>'video-watch',
        //     //'t_id'
        //     'video_id'=>$video_id
        // );
        //     $this->db->insert('ax_tbl_nonworking', $mone_reward);
        $this->insert_amoun_watch_adds($user_id, $watch_idd, $video_id);

            return true;
        } else {
            log_message('error', 'Failed to insert data: ' . json_encode($this->db->error()));
            return false;
        }
    }
    // public function  insert_amoun_watch_adds($user_id, $watch_idd, $video_id)
    // {
    //     $mytop_up=$this->get_top_sum($user_id);
    //     $x3=$mytop_up*3;
    //     $total_inccm=$this->get_all_income_sum($user_id);
    //     if($x3>$total_inccm)
    //     {
    //         $get_user_insert_image=$this->get_my_dumy_details($user_id);
    //         if(!empty($get_user_insert_image))
    //         {
    //             foreach($get_user_insert_image as $user_dettails)
    //             {
    //                 $pack_user_id=$user_dettails['registeruser_id'];
    //                 $top_up_id=$user_dettails['top_id'];
    //                 $amt=$user_dettails['credit'];
    //                 $count_get_income=$this->Count_get_value_img($pack_user_id, $top_up_id);
    //                 if ($count_get_income < 90 && $x3>$total_inccm) {
    //                     $mone_reward= array(
    //                         'registeruser_id' =>$user_id, 
    //                         'credit' =>$amt, 
    //                         'wdate' =>date('Y-m-d H:i:s'), 
    //                         'wstatus' =>'ads',
    //                         'remark' =>$watch_idd,
    //                         'type_income'=>'video-watch',
    //                         't_id'=>$top_up_id,
    //                         'video_id'=>$video_id
    //                     );
    //                         $this->db->insert('ax_tbl_nonworking', $mone_reward);
    //                         $this->level_income_on_video_add($user_id, $video_id, $watch_idd,$amt);
    //                     // Code for when the condition is true
    //                 } else {
    //                     continue;
    //                     // Code for when the condition is false
    //                 }
    //             }
    //           return  true;
    //         }else{
    //             return  true;
    //         }
    //     }else{
    //         return  true;
    //     }
       
    // }
    //////////////////////////
        public function insert_amoun_watch_adds($user_id, $watch_idd, $video_id)
{
    $mytop_up = $this->get_top_sum($user_id);
    $x3 = $mytop_up * 3;
    $total_inccm = $this->get_all_income_sum($user_id);
    
    if ($x3 > $total_inccm) {
        $get_user_insert_image = $this->get_my_dumy_details($user_id);
        
        if (!empty($get_user_insert_image)) {
            $numr = 1;  // Initial value for $num
            foreach ($get_user_insert_image as $user_dettails) {
                $user_id = $user_dettails['registeruser_id']; 
                $pack_user_id = $user_dettails['registeruser_id'];
                $top_up_id = $user_dettails['top_id'];
                $amt = $user_dettails['credit'];
                $mypack_amt = $user_dettails['pack_amt']; 
                $vali_d=$user_dettails['days']; 
                $roi_create_date=$user_dettails['wdate'];


                // Get the cumulative sum for the first $numr rows
                $amtsum = $this->get_topup_sum($user_id, $numr);
                $mypack3x = $amtsum * 3;

                // Count the income for the user
                $count_get_income = $this->Count_get_value_img($pack_user_id, $top_up_id);
                 $Is_active_myact=getUserDetailsByspon_Id($user_id);
                                                    $is_leve_rct_activeUser=$Is_active_myact->isactive;
                                                    $id_ads=$Is_active_myact->ads_inc;
                // Check conditions for inserting the reward
                if ($id_ads==1 && $is_leve_rct_activeUser==1 && $count_get_income < $vali_d && $x3 > $total_inccm && $mypack3x > $total_inccm) {
                    $mone_reward = array(
                        'registeruser_id' => $user_id, 
                        'credit' => $amt, 
                        'wdate' => date('Y-m-d H:i:s'), 
                        'wstatus' => 'ads',
                        'remark' => $watch_idd,
                        'type_income' => 'video-watch',
                        't_id' => $top_up_id,
                        'video_id' => $video_id
                    );

                    // Insert the reward record into the database
                    $this->db->insert('ax_tbl_nonworking', $mone_reward);
                    $roi_create_date_obj = new DateTime($roi_create_date);

                    // Define the comparison date as a DateTime object
                    $compare_date = new DateTime('2025-04-16 13:00:00');

                    // Compare the two DateTime objects
                    if ($roi_create_date_obj > $compare_date) {
                        //echo "Date is greater than 2025-04-08 10:55:43";
                         $this->level_income_on_video_add($user_id, $video_id, $watch_idd, $amt);
                    } else {
                        $this->level_income_on_video_add_old($user_id, $video_id, $watch_idd, $amt);
                        //echo "Date is not greater than 2025-04-08 10:55:43";
                    }
                   
                }

                // Increment $numr to get the next $numr rows in the next iteration
                $numr++;
            }

            return true;  // Return true after processing all users
        } else {
            // Return true when there are no user details (optional logging or message can be added here)
            return true; 
        }
    } else {
        // If income exceeds 3x, return true (optional logging can be added here)
        return true;
    }
}

    public function get_last_roi_pack_details($user_id)
    {
        $query  = $this->db->where('registeruser_id',$user_id);
        $this->db->order_by('id', 'DESC'); // Assuming there's a `created_at` column for sorting
        $this->db->limit(1); // Get the last row
       
        $query = $this->db->get('roi_wallet');
         return $query->row_array();  
           
    }
    public function get_topup_sum($user_id, $num)
{
    // Query to fetch the sum of topup_amt for the first $num rows
    $this->db->select('topup_amt');  // Get the 'topup_amt' values
    $this->db->from('ax_tbl_topup');
    $this->db->where('registeruser_id', $user_id);
    $this->db->limit($num);  // Limit the results to the first $num rows

    // Execute the query
    $query = $this->db->get();

    // Calculate the cumulative sum
    $sum = 0;
    foreach ($query->result() as $row) {
        $sum += $row->topup_amt;  // Add each 'topup_amt' to the sum
    }

    return $sum;  // Return the cumulative sum
}
/// old 
 public  function level_income_on_video_add_old($user_id, $video_id, $watch_idd,$amt)
    {
      $category_id=$user_id; 
       $watch_atcion_id=$watch_idd; 
                                    $parents_fetch = $this->get_parents_with_depth($category_id);    
                                        if (!empty($parents_fetch)) {
                                            $level_per=array(0,40,20,15,10,10,5,5,2.50,2.50,2.50,2,2,2,2,2,1,1,1,1,1,0.50,0.50,0.50,0.50,0.50,0.50,0.50,0.50,0.50,0.50);
                                            $direct_team=array(0,1,1,2,2,3,3,4,4,5,5,6,6,7,7,8,8,9,9,10,10,11,11,12,12,13,13,14,14,15,15);
                                             $count=1;
                                             foreach ($parents_fetch as $parent) {
                                              $depthh=$parent['depth'];
                                                if($count<=$depthh && $count <= 30 )
                                                {
                                                    $perc=$level_per[$depthh];
                                                    $should_direct=$direct_team[$depthh];
                                                    echo $count++;
                                                    $get_teambus=getUserDetailsByspon_Id($parent['user_id']);
                                                    $roi_inme=$amt;
                                                    //level income creat
                                                    $getamt = $perc / 100 * $roi_inme;
                                                    $dum_income = $getamt;
                                                    //is top  humtu                                                  
                                                    $actin_userid_d=$parent['user_id'];
                                                    $Is_active_myact=getUserDetailsByspon_Id($actin_userid_d);
                                                    $is_leve_rct_activeUser=$Is_active_myact->isactive;
                                                    $is_level=$Is_active_myact->level_inc;
                                                    $isTopUp_level_userrr=$this->check_user_topup($actin_userid_d);
                                                    $dierct_usr=$this->count_direct_user($actin_userid_d);
                                                    $mytytop_up=$this->get_top_sum($parent['user_id']);
                                                    $xxl3=$mytytop_up*3;
                                                    $total_inccmr=$this->get_all_income_sum($parent['user_id']);
                                                    if($isTopUp_level_userrr>=1 && $is_leve_rct_activeUser==1  && $dierct_usr>=$should_direct && $xxl3>$total_inccmr && $is_level==1)
                                                    {
                                                        $myroimaxValold = get_max_credit($parent['user_id']);
                                                        $get_max_after_perceold = ($perc / 100) * $myroimaxValold;

                                                        // Pick the lesser of the two values
                                                        $dum_income_leold = min($dum_income, $get_max_after_perceold);
                                                      $per_day_isert=array(
                                                                              'user_id'=>$parent['user_id'],
                                                                              'watch_atcion_id'=>$watch_atcion_id,
                                                                              'level_id'=>$parent['depth'],
                                                                              'video_id'=>$video_id,
                                                                              'incomedate'=>date('Y-m-d H:i:s '),
                                                                              'dumy_income'=>$dum_income_leold,
                                                                              'watch_atcion_user_id'=>$category_id,                                                   
                                                          );
                                                          //print_r($per_day_isert);
                                                              $this->generate_level_income($per_day_isert);
                                                                $level_income_insert_mwallete=array(
                                                                'registeruser_id'=>$parent['user_id'], 
                                                                'credit'=>$dum_income_leold,  
                                                                'wdate'=>date('Y-m-d H:i:s'), 
                                                                'wstatus'=>"DAILY ADD VIEW LEVEL INCOME", 
                                                                'remark'=>"Level-> ".$parent['depth']." /".$category_id,
                                                                'type_income'=>"Level-Income",
                                                                't_id'=>$watch_atcion_id                                                          
                                                                );
                                                               // print_r($level_income_insert_mwallete);
                                                                $this->insert_income_wallet_levv($level_income_insert_mwallete);     
                                                    }else{
                                                      continue;
                                                    }
                                                }else{
                                                  continue;
                                                }
                                        }
                                        echo "<br";
                                        //return TRUE;
                                   }
    }
    /////////////////////
     public  function level_income_on_video_add($user_id, $video_id, $watch_idd,$amt)
    {
      $category_id=$user_id; 
       $watch_atcion_id=$watch_idd; 
                                    $parents_fetch = $this->get_parents_with_depth($category_id);    
                                        if (!empty($parents_fetch)) {
                                           $level_per = array(0, 25, 20, 15, 10, 5, 3, 3, 2, 2, 2, 1, 1, 1, 1, 1, 0.75, 0.75, 0.75, 0.75, 0.75, 0.50, 0.50, 0.50, 0.50, 0.50, 0.50, 0.50, 0.50, 0.50, 0.50 );
                                            $direct_team = array(0, 1, 1, 2, 2, 3, 3, 4, 4, 5, 5, 6, 6, 7, 7, 8, 8, 9, 9, 10, 10, 11, 11, 12, 12, 13, 13, 14, 14, 15, 15);

                                             $count=1;
                                             foreach ($parents_fetch as $parent) {
                                              $depthh=$parent['depth'];
                                                if($count<=$depthh && $count <= 30 )
                                                {
                                                    $perc=$level_per[$depthh];
                                                    $should_direct=$direct_team[$depthh];
                                                    echo $count++;
                                                    $get_teambus=getUserDetailsByspon_Id($parent['user_id']);
                                                    $roi_inme=$amt;
                                                    //level income creat
                                                    $getamt = $perc / 100 * $roi_inme;
                                                    $dum_income = $getamt;
                                                    //is top  humtu                                                  
                                                    $actin_userid_d=$parent['user_id'];
                                                    $Is_active_myact=getUserDetailsByspon_Id($actin_userid_d);
                                                    $is_leve_rct_activeUser=$Is_active_myact->isactive;
                                                    $newis_level=$Is_active_myact->isactive;
                                                    $isTopUp_level_userrr=$this->check_user_topup($actin_userid_d);
                                                    $dierct_usr=$this->count_direct_user($actin_userid_d);
                                                    $mytytop_up=$this->get_top_sum($parent['user_id']);
                                                    $xxl3=$mytytop_up*3;
                                                    $total_inccmr=$this->get_all_income_sum($parent['user_id']);
                                                    if($isTopUp_level_userrr>=1 && $is_leve_rct_activeUser==1  && $dierct_usr>=$should_direct && $xxl3>$total_inccmr  && $newis_level==1)
                                                    {
                                                        
                                                        $myroimaxVal = get_max_credit($parent['user_id']);
                                                        $get_max_after_perce = ($perc / 100) * $myroimaxVal;

                                                        // Pick the lesser of the two values
                                                        $dum_income_le = min($dum_income, $get_max_after_perce);


                                                      $per_day_isert=array(
                                                                              'user_id'=>$parent['user_id'],
                                                                              'watch_atcion_id'=>$watch_atcion_id,
                                                                              'level_id'=>$parent['depth'],
                                                                              'video_id'=>$video_id,
                                                                              'incomedate'=>date('Y-m-d H:i:s '),
                                                                              'dumy_income'=>$dum_income_le,
                                                                              'watch_atcion_user_id'=>$category_id,                                                   
                                                          );
                                                          //print_r($per_day_isert);
                                                              $this->generate_level_income($per_day_isert);
                                                                $level_income_insert_mwallete=array(
                                                                'registeruser_id'=>$parent['user_id'], 
                                                                'credit'=>$dum_income_le,  
                                                                'wdate'=>date('Y-m-d H:i:s'), 
                                                                'wstatus'=>"DAILY ADD VIEW LEVEL INCOME", 
                                                                'remark'=>"Level-> ".$parent['depth']." /".$category_id,
                                                                'type_income'=>"Level-Income",
                                                                't_id'=>$watch_atcion_id                                                          
                                                                );
                                                               // print_r($level_income_insert_mwallete);
                                                                $this->insert_income_wallet_levv($level_income_insert_mwallete);     
                                                    }else{
                                                      continue;
                                                    }
                                                }else{
                                                  continue;
                                                }
                                        }
                                        echo "<br";
                                        //return TRUE;
                                   }
    }
    //
    public function get_my_dumy_details($user_id)
    {
        $query  = $this->db->where('registeruser_id',$user_id);
        
        $query = $this->db->get('roi_wallet');
         return $query->result_array(); 
        //`, `credit`, `debit`, `wdate`, `wstatus`, `top_id`, `days`, `pack_amt`, `roi_percent
    }
    public function  Count_get_value_img($pack_user_id, $top_up_id)
    {
        //ax_tbl_nonworking jiukhdsafjh  
        $wstatusin="ads"; 
        // Add conditions for status, user_id, and video_id
               // Filter rows where status is 'adds'
        $this->db->where('registeruser_id', $pack_user_id); 
         $this->db->where('wstatus', $wstatusin);
        // $this->db->where('wstatus', $wstatusin);
         $this->db->where('t_id', $top_up_id);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('ax_tbl_nonworking');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }
    public function check_user_video_exists($user_id, $today) {
        // Check if the record exists in the video_watch_times table for the given user and today's date
        $this->db->where('user_id', $user_id);
        $this->db->where('DATE(created_at)', $today);
        $query = $this->db->get('video_watch_times');

        // Return true if the row exists, else false
        return $query->num_rows();
    }
    public function check_topup_id_notexists($targe_ttopupid)
    {
        $this->db->where('registeruser_id', $targe_ttopupid);
        $query = $this->db->get('ax_tbl_topup');

        // Check if there is at least one row matching the conditions
        if ($query->num_rows() > 0) {
            return false; // Row exists
        } else {
            return true; // Row does not exist
        }
    }
    public function check_video_watch_time_exists($user_id, $video_id)
    {
        // Query the 'video_watch_times' table to check if the row exists
        $this->db->where('user_id', $user_id);
        $this->db->where('video_id', $video_id);
        $query = $this->db->get('video_watch_times');

        // Check if there is at least one row matching the conditions
        if ($query->num_rows() > 0) {
            return true; // Row exists
        } else {
            return false; // Row does not exist
        }
    }

     public function count_adds_get($user_id)
    {
        $wstatusin="ads"; 
        // Add conditions for status, user_id, and video_id
               // Filter rows where status is 'adds'
        $this->db->where('registeruser_id', $user_id); 
         $this->db->where('wstatus', $wstatusin);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('ax_tbl_nonworking');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }
  
    public function initialroi($initialroi)
    {
        if($initialroi)
         {
          return($this->db->insert('roi_wallet',$initialroi));
         }
         else{
             return 0;
         }
    }
    public function check_user_topup($user_id)
    {
        // Query the 'video_watch_times' table to check if the row exists
       $this->db->where('registeruser_id', $user_id);
    $query = $this->db->get('ax_tbl_topup');
    return $query->num_rows(); // returns an integer (0 or more)
    }
     public function count_direct_user($user_id)
    {
        $istopup=1;
        $this->db->where('sponserd_id', $user_id);
         $this->db->where('istopup', $istopup);
        $query = $this->db->get('reg_table');
        return $query->num_rows();
    }
     public function insert_income_wallet($level_income_insert_mwallete)
        {
            if($level_income_insert_mwallete)
            {
                $this->db->insert('ax_tbl_nonworking',$level_income_insert_mwallete);

                
    
                return true;
            }
            else{
                return false;
            }
        }
        public function insert_income_wallet_levv($level_income_insert_mwallete)
        {
            if($level_income_insert_mwallete)
            {
                $this->db->insert('direct_wallet',$level_income_insert_mwallete);
    
                return true;
            }
            else{
                return false;
            }
        }




         public function generate_level_income($per_day_isert)
    {
        if($per_day_isert)
        {
            return($this->db->insert('ax_tbl_level_income',$per_day_isert));
           }
           else{
               return false;
           }
    }
    public function get_non_working_income($user_id)
    {
          
        $query=$this->db->where('registeruser_id', $user_id);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_nonworking');
        return $query->result_array();

    }
    public function get_reejct_widthrw()
    {
        $sttDt='withdrawal Request Cancel';
        $query=$this->db->where('registeruser_id', $user_id);
        $query=$this->db->where('wstatus', $sttDt);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_nonworking');
        return $query->result_array();
       
    }
    

     public function get_add_income($user_id)
    {   
        $tradein="ads"; 
        $conddition = array('registeruser_id' => $user_id, 'wstatus' =>$tradein, 'is_visible'=>1);
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_nonworking');
        return $query->result_array();
    }
   public function get_add_income_old($user_id)
{   
    $tradein = array(
        "ads", 
        "FASTEST REWARDS", 
        "Reward Income", 
        "Royalty Income", 
        "DAILY ADD VIEW LEVEL INCOME"
    ); 
    // Build the condition array for the where clause
    $condition = array('registeruser_id' => $user_id, 'is_visible'=>0);
    // Apply the conditions
    $this->db->where($condition);
    // Match the wstatus field against multiple values
    $this->db->where_in('wstatus', $tradein);
    // Order by the 'id' column in descending order
    $this->db->order_by('id', 'DESC');
    // Execute the query and get the results
    $query = $this->db->get('ax_tbl_nonworking');
    // Return the results as an array
    return $query->result_array();
}

    
    public function get_reward_income($user_id)
    {
        $lev_in="Reward Income";   
        $conddition = array('registeruser_id' => $user_id, 'wstatus' =>$lev_in  );
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('direct_wallet');
        return $query->result_array();
    }
    
    
    public function get_add_level_income($user_id)
    {
        $lev_in="DAILY ADD VIEW LEVEL INCOME";   
        $conddition = array('registeruser_id' => $user_id, 'wstatus' =>$lev_in  );
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('direct_wallet');
        return $query->result_array();
    }

    // public function get_mybost_history($myuserid)
    // { 
    //     $bosotsk="Booster Bonus";     
    //     $conddition = array('registeruser_id' => $myuserid, 'wstatus' =>$bosotsk  );
    //     $query=$this->db->where($conddition);
    //     $query=$this->db->order_by('id', 'DESC');
    //     $query = $this->db->get('ax_tbl_nonworking');
    //     return $query->result_array();
    // }
    // public function get_myrdirect_history($myuserid)
    // {
    //     $direct_in="Direct Bonus";
    //     $conddition = array( 'wstatus' =>$direct_in);
    //     $query=$this->db->where($conddition);
    //     $query=$this->db->order_by('id', 'DESC');
    //     $query = $this->db->get('ax_tbl_nonworking');
    //     return $query->result_array();
    // }
    public function get_fastestncom($node_id)
    {
        $tradein="FASTEST REWARDS";
         $this->db->select_sum('credit');  // Select the sum of 'amt' column
        $this->db->from('direct_wallet');
        $query=$this->db->where('registeruser_id', $node_id);
        $query=$this->db->where('wstatus', $tradein);
        $query = $this->db->get();

        $result = $query->row();  // Fetch the result as a single row

        // Check if the result exists, and return the sum or 0
        $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;

        return $amt_sum;  // Output the sum or 0
    }

    public function get_adsncom($node_id)
    {
       
        $tradein="Ads";
         $this->db->select_sum('credit');  // Select the sum of 'amt' column
        $this->db->from('ax_tbl_nonworking');
        $query=$this->db->where('registeruser_id', $node_id);
        $query=$this->db->where('wstatus', $tradein);
        $query = $this->db->get();

        $result = $query->row();  // Fetch the result as a single row

        // Check if the result exists, and return the sum or 0
        $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;

        return $amt_sum;  // Output the sum or 0
    }
    public function get_leveincom($node_id)
    {
        $tradein="DAILY ADD VIEW LEVEL INCOME"; 
       $this->db->select_sum('credit');  // Select the sum of 'amt' column
        $this->db->from('direct_wallet');
        $query=$this->db->where('registeruser_id', $node_id);
        $query=$this->db->where('wstatus', $tradein);
        $query = $this->db->get();

        $result = $query->row();  // Fetch the result as a single row

        // Check if the result exists, and return the sum or 0
        $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;

        return $amt_sum;  // Output the sum or 0
    }
    public function get_royalincom($node_id)
    {
        $tradein="Royalty Income"; 
        $this->db->select_sum('credit');  // Select the sum of 'amt' column
        $this->db->from('direct_wallet');
        $query=$this->db->where('registeruser_id', $node_id);
        $query=$this->db->where('wstatus', $tradein);
        $query = $this->db->get();

        $result = $query->row();  // Fetch the result as a single row

        // Check if the result exists, and return the sum or 0
        $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;

        return $amt_sum;  // Output the sum or 0
    }
    
    public function get_rewardss($node_id)
    {
       $tradein="Reward Income"; 
       $this->db->select_sum('credit');  // Select the sum of 'amt' column
        $this->db->from('direct_wallet');
        $query=$this->db->where('registeruser_id', $node_id);
        $query=$this->db->where('wstatus', $tradein);
        $query = $this->db->get();

        $result = $query->row();  // Fetch the result as a single row

        // Check if the result exists, and return the sum or 0
        $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;

        return $amt_sum;  // Output the sum or 0
    }
    
    public function get_nomminee($node_id)
    {
        // Query to get the user by user_id
        $this->db->select('*');  // Select all columns
        $this->db->from('ax_nominee');  // The table name
        $this->db->where('user_id', $node_id);  // Where user_id is equal to 1
        $query = $this->db->get();  // Execute the query

        // Check if the query returns a row
        if ($query->num_rows() > 0) {
            return $query->row();  // Return the first result (as an object)
        } else {
            return null;  // Return null if no row is found
        }
    }
    public function insert_nomineed($insert_nominn)
    {
        if($insert_nominn)
         {
          return($this->db->insert('ax_nominee',$insert_nominn));
         }
         else{
             return 0;
         }
    }
          public function get_all_topup_user_details($node_id) {
              
            $this->db->select('id, registeruser_id, topup_amt, `topupdate, roi_income');
            $this->db->from('ax_tbl_topup');
            $this->db->where('registeruser_id', $node_id);
            $query = $this->db->get();
            return $query->result(); // Return the result as an array of objects
        }
    public function get_top_sum($user_id){
       
        $this->db->select_sum('topup_amt');  // Select the sum of 'amt' column
        $this->db->from('ax_tbl_topup');
        $query=$this->db->where('registeruser_id', $user_id);
        $query = $this->db->get();

        $result = $query->row();  // Fetch the result as a single row

        // Check if the result exists, and return the sum or 0
        $amt_sum = ($result && isset($result->topup_amt)) ? $result->topup_amt : 0;

        return $amt_sum;  // Output the sum or 0

    }
    public function get_roi_amt_level($user_id)
    {
         $this->db->select_sum('roi_income');  // Select the sum of 'amt' column
        $this->db->from('ax_tbl_topup');
        $query=$this->db->where('registeruser_id', $user_id);
        $query = $this->db->get();

        $result = $query->row();  // Fetch the result as a single row

        // Check if the result exists, and return the sum or 0
        $amt_sum = ($result && isset($result->roi_income)) ? $result->roi_income : 0;

        return $amt_sum;  // Output the sum or 0
    }
    public function get_all_income_sum($user_id)
{
    // Sum for 'ax_tbl_nonworking' table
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
public function is_in_downline($user_id, $target_user_id) {
        // First, get all users directly sponsored by $user_id
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('sponserd_id', $user_id);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                // Direct match
                if ($row->user_id == $target_user_id) {
                    return 1;
                }

                // Recursive check: check this user's downline
                if ($this->is_in_downline($row->user_id, $target_user_id)) {
                    return 1;
                }
            }
        }

        return 0; // Not found in full downline
    }

    // public function get_all_income_sum($user_id)
    // {
       
    //     $this->db->select_sum('credit');  
    //     $this->db->from('ax_tbl_nonworking');
        
    //     // Add condition to filter by 'registeruser_id' and exclude 'Reward Income' in 'wstatus'
    //     $this->db->where('registeruser_id', $user_id);
    //     $this->db->where('wstatus!=', 'Reward Income'); 
    //      $this->db->where('wstatus!=', 'FASTEST REWARDS'); 
    //       $this->db->where('wstatus!=', 'withdrawal Request Cancel'); 
    
    //     // Execute the query
    //     $query = $this->db->get();
    
    //     // Fetch the result as a single row
    //     $result = $query->row();  
    
    //     // Check if the result exists, and return the sum or 0 if no result
    //     $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;
    
    //     // Return the sum or 0
    //     return $amt_sum;
    // }
    // public function get_myall_income_sum_working($user_id)
    // {
    //     // Select the sum of 'credit' column from 'ax_tbl_nonworking' table
    //     $this->db->select_sum('credit');  
    //     $this->db->from('direct_wallet');
    //     // Add condition to filter by 'registeruser_id' and exclude 'Reward Income' in 'wstatus'
    //     $this->db->where('registeruser_id', $user_id);
    //    // $this->db->where('wstatus', 'Royalty Income');
    //     $this->db->where('wstatus!=', 'Reward Income');
    //      $this->db->where('wstatus!=', 'FASTEST REWARDS'); 
    //       $this->db->where('wstatus!=', 'withdrawal Request Cancel'); 
    //     // Execute the query
    //     $query = $this->db->get();
    
    //     // Fetch the result as a single row
    //     $result = $query->row();  
    
    //     // Check if the result exists, and return the sum or 0 if no result
    //     $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;
    
    //     // Return the sum or 0
    //     return $amt_sum;
    // }
//     public function get_latest_wdate_by_user($user_id)
// {
//     $query = $this->db->query("
//         SELECT MAX(wdate) as latest_wdate
//         FROM (
//             SELECT wdate
//             FROM ax_tbl_nonworking
//             WHERE registeruser_id = ?
//               AND wstatus != 'withdrawal Request Cancel'
//               AND (wstatus = 'Self Transfer' OR wstatus = 'Self Transfer With' OR wstatus = 'withdrawal Request' )

//             UNION ALL

//             SELECT wdate
//             FROM direct_wallet
//             WHERE registeruser_id = ?
//               AND wstatus != 'withdrawal Request Cancel'
//               AND (wstatus = 'Self Transfer' OR wstatus = 'Self Transfer With' OR wstatus = 'withdrawal Request')
//         ) AS combined
//     ", array($user_id, $user_id));

//     return $query->row(); // returns stdClass with latest_wdate
// }
public function get_latest_wdate_by_user($user_id)
{
    $query = $this->db->query("
        SELECT MAX(wdate) as latest_wdate
        FROM (
            SELECT wdate
            FROM ax_tbl_nonworking
            WHERE registeruser_id = ?
              AND debit > 0
              AND (wstatus = 'Self Transfer' OR wstatus = 'Self Transfer With' OR wstatus = 'withdrawal Request')

            UNION ALL

            SELECT wdate
            FROM direct_wallet
            WHERE registeruser_id = ?
              AND debit > 0
              AND (wstatus = 'Self Transfer' OR wstatus = 'Self Transfer With' OR wstatus = 'withdrawal Request')
        ) AS combined
    ", array($user_id, $user_id));

    return $query->row(); // returns stdClass with latest_wdate
}

public function get_my_couponn($node)
{
    // // $tradein="FASTEST REWARDS"; 
    //     $conddition = array('registeruser_id' => $user_id, 'wstatus' =>$tradein);
        $query=$this->db->where('registeruser_id', $node);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('coupons');
        return $query->result_array();
}
public function get_adverties_income($user_id)
{
    // Fetch records from ax_tbl_apv_wallet where registeruser_id matches and credit is greater than 0
    $this->db->where('registeruser_id', $user_id);
    $this->db->where('credit >', 0);
    $this->db->order_by('id', 'DESC');
    
    $query = $this->db->get('ax_tbl_apv_wallet');
    return $query->result_array();
}
// public function get_bnincime_income($user_id)
// {
//     // Fetch records from ax_tbl_apv_wallet where registeruser_id matches and credit is greater than 0
//     $this->db->where('registeruser_id', $user_id);
//     $this->db->where('credit >', 0);
//     $this->db->order_by('id', 'DESC');
    
//     $query = $this->db->get('pv_wallet');
//     return $query->result_array();
// }
public function get_bnincime_income($user_id)
{
   $tradein="Binary Income"; 
        $conddition = array('registeruser_id' => $user_id, 'wstatus' =>$tradein);
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_nonworking');
        return $query->result_array();
}

public function get_combined_wallet_data($registeruser_id)
{
    // Get from rpv_wallet
    $this->db->select('registeruser_id, credit, debit, wdate, wstatus, remark');
    $this->db->where('registeruser_id', $registeruser_id);
    $this->db->order_by('wdate', 'DESC');
    $rpv_wallet_data = $this->db->get('rpv_wallet')->result_array();

    // Get from ax_tbl_nonworking with wstatus filter
    $this->db->select('registeruser_id, credit, debit, wdate, wstatus, remark');
    $this->db->where('registeruser_id', $registeruser_id);
    $this->db->where('wstatus', 'Advertisement Re-Purchase Income');
    $this->db->order_by('wdate', 'DESC');
    $ax_tbl_nonworking_data = $this->db->get('ax_tbl_nonworking')->result_array();

    // Return both results in an array
    return [
        'rpv_wallet'        => $rpv_wallet_data,
        'ax_tbl_nonworking' => $ax_tbl_nonworking_data
    ];
}



    public function get_retopoint_income($user_id)
    {
         $lev_in="Re-top Income";   
        $conddition = array('registeruser_id' => $user_id, 'wstatus' =>$lev_in  );
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_nonworking');
        return $query->result_array();
    }
public function get_poolincome($node)
{
    $tradein="Autopool Income"; 
        $conddition = array('registeruser_id' => $node, 'wstatus' =>$tradein);
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_nonworking');
        return $query->result_array();
}
public function get_royal_income($user_id)
    {
         $lev_in="Royalty Income";   
        $conddition = array('registeruser_id' => $user_id, 'wstatus' =>$lev_in  );
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_nonworking');
        return $query->result_array();
    }

public function get_awardreward_income($user_id)
    {
        //  $tradein="Award & Rewards"; 
        // $conddition = array('registeruser_id' => $user_id, 'wstatus' =>$tradein);
        // $query=$this->db->where($conddition);
        $query=$this->db->where('registeruser_id', $user_id);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('reward_wallet');
        return $query->result_array();

}
public function get_repuchase_addv_data($user_id)
    {
         $tradein="Advertisement Re-Purchase Income"; 
        $conddition = array('registeruser_id' => $user_id, 'wstatus' =>$tradein);
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('direct_wallet');
        return $query->result_array();

}
public function get_repuchase_bn_data($user_id)
{
    $condition = array(
        'registeruser_id' => $user_id,
        'credit >' => 1
    );

    $this->db->where($condition);
    $this->db->order_by('id', 'DESC');
    $query = $this->db->get('rpv_wallet');

    return $query->result_array();
}

public function get_historybyadmin($user_id)
{
    $sql = "
        (
            SELECT 
                id,
                registeruser_id,
                credit,
                debit,
                wdate,
                wstatus,
                remark,
                'Activation wallet' AS tablename
            FROM rpv_wallet
            WHERE registeruser_id = ?
        )
        
        UNION ALL
        
        (
            SELECT 
                id,
                registeruser_id,
                credit,
                debit,
                wdate,
                wstatus,
                remark,
                'Advertisement Re-Purchase Income' AS tablename
            FROM ax_tbl_nonworking
            WHERE registeruser_id = ?
              AND wstatus = 'Advertisement Re-Purchase Income'
        )
        
        ORDER BY wdate DESC
    ";

    $query = $this->db->query($sql, [$user_id, $user_id]);
    return $query->result_array();
}

public function ttl_count_pv_apv($user_id)
    {
        $this->db->select_sum('pv');
        $this->db->select_sum('apv');
        $this->db->from('ax_tbl_topup');
        $this->db->where('registeruser_id', $user_id);
        $query = $this->db->get();

        $result = $query->row();

        $pv = isset($result->pv) ? $result->pv : 0;
        $apv = isset($result->apv) ? $result->apv : 0;

        return array('pv' => $pv, 'apv' => $apv);
    }
    public function getmyrpb_arpvn_rbpv($user_id)
    {
        $this->db->select_sum('rpv');
        $this->db->select_sum('Arpv');
        $this->db->select_sum('rbpv');
        $this->db->from('ax_tbl_prchage');
        $this->db->where('registeruser_id', $user_id);
        $query = $this->db->get();

        $result = $query->row();

        $rpv = isset($result->rpv) ? $result->rpv : 0;
        $Arpv = isset($result->Arpv) ? $result->Arpv : 0;
        $rbpv = isset($result->rbpv) ? $result->rbpv : 0;

        return array('rpv' => $rpv, 'Arpv' => $Arpv, 'rbpv'=>$rbpv);
       
    }
    public function get_product()
    {
        $query=$this->db->get('ax_tbl_product');
     return $query->result_array(); 
    }
     public function poolnumbber($node_id)
    {
        $query = $this->db->select('pool_no')
                          ->from('ax_tbl_topup')
                          ->where('registeruser_id', $node_id)
                          ->order_by('id', 'ASC')   // earliest top‑up first
                          ->limit(1)
                          ->get();

        if ($query->num_rows() > 0) {
            return $query->row()->pool_no;          // or $query->row('pool_no');
        }

        return 0;                                   // fallback when no record exists
    }
    public function get_numbers_pool($node_id)
{
    $tradein = "Autopool Income"; 
    $this->db->where('registeruser_id', $node_id);
    $this->db->where('wstatus', $tradein);
    $this->db->where('credit >', 0);
    $query = $this->db->get('ax_tbl_nonworking');
    return $query->num_rows();
}
public function get_pp_pool()
{
    
        $query=$this->db->get('pooltable');
     return $query->result_array(); 
}
public function get_sum_rpvmatch($node_id)
{
 
         $this->db->select_sum('rpv_match');  // Select the sum of 'amt' column
        $this->db->from('rpv_wallet');
        $query=$this->db->where('registeruser_id', $node_id);
        $query = $this->db->get();
        $result = $query->row(); 
        $amt_sum = ($result && isset($result->rpv_match)) ? $result->rpv_match : 0;
        return $amt_sum;  // Output the sum or 0
}
public function get_sum_pvmatch($node_id)
{
     $this->db->select_sum('pv_match');  // Select the sum of 'amt' column
        $this->db->from('pv_wallet');
        $query=$this->db->where('registeruser_id', $node_id);
        $query = $this->db->get();
        $result = $query->row(); 
        $amt_sum = ($result && isset($result->pv_match)) ? $result->pv_match : 0;
        return $amt_sum;  // Output the sum or 0
}
//
public function userget_left_user_total_rbpv($user_id)
    {
        // Step 1: Get all user IDs under the parent on the 'left' side
        $this->db->select('user_id');
        $this->db->from('reg_table');
        //$this->db->where('isrepurchase', 1);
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
    ///
    public function userget_right_user_total_rbpv($user_id)
    {
        // Step 1: Get all user IDs under the parent on the 'left' side
        $this->db->select('user_id');
        $this->db->from('reg_table');
       // $this->db->where('isrepurchase', 1);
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
      

    public function userget_left_user_total_pv($user_id)
    {
        // Step 1: Get all user IDs under the parent on the 'left' side
        $this->db->select('user_id');
        $this->db->from('reg_table');
       // $this->db->where('istopup', 1);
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
    public function get_my_pvsum($user_id)
    {
         $this->db->select_sum('pv');
            $this->db->from('ax_tbl_topup');
            $this->db->where('registeruser_id', $user_id);
            $query_pv = $this->db->get();
            $result_pv = $query_pv->row();
            $pv = ($result_pv && isset($result_pv->pv)) ? $result_pv->pv : 0;

        
        

        return $pv;
    }
    public function countpvmy($user_id_all)
    {
     $total_pv = 0;  
        foreach ($user_id_all as $user_id) {
            $this->db->select_sum('pv');
            $this->db->from('ax_tbl_topup');
            $this->db->where('registeruser_id', $user_id);
            $query_pv = $this->db->get();
            $result_pv = $query_pv->row();
            $pv = ($result_pv && isset($result_pv->pv)) ? $result_pv->pv : 0;

            $total_pv += $pv;
        }

        return $total_pv;
    }

    public function countmyrvpv($user_id_all)
{
    $total_rbpv = 0;  
    foreach ($user_id_all as $user_id) {
        $this->db->select_sum('rbpv');
        $this->db->from('ax_tbl_prchage');
        $this->db->where('registeruser_id', $user_id);
        $query_pv = $this->db->get();
        $result_pv = $query_pv->row();
        
        // Fixed variable name from $result to $result_pv
        $rbpv = ($result_pv && isset($result_pv->rbpv)) ? $result_pv->rbpv : 0;

        $total_rbpv += $rbpv;
    }

    return $total_rbpv; // <-- You were missing this
}

    public function userget_right_user_total_pv($user_id)
    {
        // Step 1: Get all user IDs under the parent on the 'left' side
        $this->db->select('user_id');
        $this->db->from('reg_table');
        //$this->db->where('istopup', 1);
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

    public function get_subtreerr($user_id, $depth = null, $current_level = 1) {
    $this->db->select('*');
    $this->db->from('reg_table');
    $this->db->where('parent_idd', $user_id);
    $children = $this->db->get()->result_array();

    // If depth is NULL → no cap, fetch full subtree
    // If depth is set → only recurse while current_level < depth
    if ($depth === null || $current_level < $depth) {
        foreach ($children as &$child) {
            $child['children'] = $this->get_subtree(
                $child['user_id'], 
                $depth, 
                $current_level + 1
            );
        }
    }

    return $children;
}


    public function get_subtree($user_id, $depth = 3) {
        $this->db->select('*');
        $this->db->from('reg_table');
        $this->db->where('parent_idd', $user_id);
        $children = $this->db->get()->result_array();
        
        if ($depth > 1) {
            foreach ($children as &$child) {
                $child['children'] = $this->get_subtree($child['user_id'], $depth - 1);
            }
        }
        
        return $children;
    }


    public function get_subtreef($user_id, $depth = 3) {
        if ($depth < 1) return [];

        $this->db->select('*');
        $this->db->from('reg_table');
        $this->db->where('parent_idd', $user_id);
        $this->db->where_in('actual_position', ['left', 'right']);
        $children = $this->db->get()->result_array();

        $left = null;
        $right = null;

        foreach ($children as $child) {
            if ($child['actual_position'] == 'left') {
                $left = $child;
            } elseif ($child['actual_position'] == 'right') {
                $right = $child;
            }
        }

        $tree = [];

        if ($left) {
            $left['children'] = $this->get_subtree($left['user_id'], $depth - 1);
            $tree[] = $left;
        }

        if ($right) {
            $right['children'] = $this->get_subtree($right['user_id'], $depth - 1);
            $tree[] = $right;
        }

        return $tree;
    }

    public function get_user_by_idf($user_id) {
        $this->db->where('user_id', $user_id);
        return $this->db->get('reg_table')->row_array();
    }

    public function count_team_member_sf($user_id) {
        $this->db->where('parent_idd', $user_id);
        return $this->db->count_all_results('reg_table');
    }


    //
    public function get_user_by_id($user_id) {
    $this->db->where('user_id', $user_id);
    $query = $this->db->get('reg_table'); // Assuming 'users' is your table name

    // Return result as an associative array
    return $query->row_array();
}

  public function insert_pool_val($top_upId)
    {
        $datat = $this->get_rowtopid($top_upId);

        if (empty($datat)) {
            return false; // No top-up found
        }

        $user_id = $datat['registeruser_id'];
        $amount = $datat['topup_amt'];

        $getpackvalue = $this->getpackdetals($amount);
        if (!$getpackvalue) {
            return false; // No pack found
        }

        $pack_pv = $getpackvalue->pv;
        $pool_id = "PV" . mt_rand(100000, 999999);

        for ($i = 0; $i < $pack_pv; $i++) {
            $insertt_data = array(
                'poolidd' => $pool_id,
                'top_id' => $top_upId,
                'registeruser_id' => $user_id,
                'create_at' => date('Y-m-d H:i:s')
            );

            $this->db->insert('auto_poolpv', $insertt_data);
        }

        return true; // Always return true after successful loop
    }

    // Get a single top-up row by ID
    public function get_rowtopid($id)
    {
        $query = $this->db->where('id', $id)->get('ax_tbl_topup');
        return $query->row_array(); // Return a single row as array
    }
    public function get_my_pooldetailssvalue($myreff)
    {
          $query  = $this->db->where('registeruser_id',$myreff);
        
      $query = $this->db->get('auto_poolpv');
       return $query->result_array(); 

    }
    // Get pack details by pack amount
    public function getpackdetals($packval)
    {
        $this->db->select('*');
        $this->db->from('ax_tbl_pack');
        $this->db->where('packamount1', $packval);
        $query = $this->db->get();
        return $query->row(); // Return object
    }
public function get_team_pv($user_id) {
    $total_pv = 0;

    // Get PV of this user
    $total_pv += $this->ttl_count_pvv($user_id);

    // Get direct children (downline)
    $children = $this->db->select('user_id')
                         ->from('reg_table')
                         ->where('parent_idd', $user_id)
                         ->get()
                         ->result_array();

    // Loop through children and recursively add their PV
    foreach ($children as $child) {
        $total_pv += $this->get_team_pv($child['user_id']);
    }

    return $total_pv;
}
public function ttl_count_pvv($user_id)
{
    $this->db->select_sum('pv');
    $this->db->from('ax_tbl_topup');
    $this->db->where('registeruser_id', $user_id);
    $query = $this->db->get();

    $result = $query->row();

    $pv = isset($result->pv) ? $result->pv : 0;

    return  $pv;
}
public function ttl_count_rpvv($user_id)
{
    $this->db->select_sum('rpv');
    $this->db->from('ax_tbl_topup');
    $this->db->where('registeruser_id', $user_id);
    $query = $this->db->get();

    $result = $query->row();

    $pv = isset($result->rpv) ? $result->rpv : 0;

    return  $pv;
}

public function get_ppp_pool($pool_id, $pool_no)
{
    $this->db->where('pool_id', $pool_id);
    $this->db->where('pool', $pool_no);
    $query = $this->db->get('pool_statuss');
    return $query->result_array();
}

public function get_sucess_pool_status($node_id)
{
    $this->db->where('registeruser_id', $node_id);
    $this->db->select('pool_id, registeruser_id, pool');
    $this->db->from('success_pool_statuss');
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        $result = $query->result_array();
        $pp_pool = [];

        foreach ($result as $row) {
            $pool_data = $this->get_ppp_pool($row['pool_id'], $row['pool']);

            $pp_pool[] = [
                'pool_id'           => $row['pool_id'],
                'pool_no'           => $row['pool'],
                'registeruser_id'   => $row['registeruser_id'],
                'pool_data'         => $pool_data
            ];
        }

        return $pp_pool;
    } else {
        return [];
    }
}


}
