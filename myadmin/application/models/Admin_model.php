<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Admin_model extends CI_Model
{
       public function insert_qr_inr($dataqr, $adm_id)
       {
             $this->db->where('adminid', $adm_id);
              $query=$this->db->update('ax_tbl_admin_log', $dataqr);
              if($query){
                  return 1;
              }
              else{
                  return 0;
              }
       }
       public function add_video($data) {
        
            return($this->db->insert('videos', $data));
    }

    // Function to get all videos
    public function get_videos() {
        return $this->db->get('videos')->result();
    }
    public function get_last_video() {
        $this->db->order_by('id', 'DESC'); // Assuming there's a `created_at` column for sorting
        $this->db->limit(1); // Get the last row
        $query = $this->db->get('videos'); // Assuming your table is called 'videos'
        
        return $query->row_array(); // Return the video data
    }
       public function inbox()
       {
        $redd=0;
        $query=$this->db->where('mail_to', 'Admin');
        $query=$this->db->where('is_read',$redd);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_email');
//        echo $this->db->last_query();
        return $query->result_array();
       }
       public function outnbox()
       {
        $query=$this->db->where('registeruser_id', 'Admin');
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_email');
//        echo $this->db->last_query();
        return $query->result_array();
       }
     public function get_all_rank_userr()
{
     $royty=0;
     $roytyy=6;
    // Apply the condition to check for royalty greater than 0 and less than 6
    $this->db->where('royalty >', $royty);
    //$this->db->where('royalty <', 6);
    
    // Order the results by id in descending order
    $this->db->order_by('id', 'DESC');
    
    // Get the results from the 'reg_table'
    $query = $this->db->get('reg_table');
    
    // Uncomment below to view the last query for debugging
    // echo $this->db->last_query();
    
    // Return the results as an array
    return $query->result_array();
}


       public function get_siver_userr()
       {
        $royty=1;
        $query=$this->db->where('royalty', $royty);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('reg_table');
//        echo $this->db->last_query();
        return $query->result_array();
       }
       public function get_gold_userr()
       {
        $royty=2;
        $query=$this->db->where('royalty', $royty);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('reg_table');
//        echo $this->db->last_query();
        return $query->result_array();
       }
       public function get_diamond_userr()
       {
        $royty=3;
        $query=$this->db->where('royalty', $royty);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('reg_table');
//        echo $this->db->last_query();
        return $query->result_array();
       }
       public function get_crown_userr()
       {
        $royty=4;
        $query=$this->db->where('royalty', $royty);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('reg_table');
//        echo $this->db->last_query();
        return $query->result_array();
       }
       public function get_paradise_userr()
       {
        $royty=5;
        $query=$this->db->where('royalty', $royty);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('reg_table');
//        echo $this->db->last_query();
        return $query->result_array();
       }
        public function ttladvertiesment_income()
      {
       
        
         $this->db->select_sum('credit');
         
        $query = $this->db->get('ax_tbl_apv_wallet');
        
        if ($query->num_rows() > 0) {
            return $query->row()->credit;
        } else {
            return 0; // Return 0 if no matching records found
        }
    }
    public function Tt_binary_income() {
        $tradein="Binary Income"; 
        $conddition = array('wstatus' =>$tradein);
        
         $this->db->select_sum('credit');
         $query=$this->db->where($conddition);
        $query = $this->db->get('ax_tbl_nonworking');
        
        if ($query->num_rows() > 0) {
            return $query->row()->credit;
        } else {
            return 0; // Return 0 if no matching records found
        }
    }
    public function reprchase_advertise()
     {
        $lev_in="Advertisement Re-Purchase Income";   
      //
        $this->db->select_sum('credit');  
        $this->db->from('direct_wallet');
        // Add condition to filter by 'registeruser_id' and exclude 'Reward Income' in 'wstatus'
        $this->db->where('wstatus', $lev_in);  
        // Execute the query
        $query = $this->db->get();
        // Fetch the result as a single row
        $result = $query->row();  
        // Check if the result exists, and return the sum or 0 if no result
        $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;
        // Return the sum or 0
        return $amt_sum;
        //
     }

     public function Tt_re_binary_income()
     {

        $lev_in="Advertisement Re-Purchase Income";   
      //
        $this->db->select_sum('credit');  
        $this->db->from('rpv_wallet');
        $query = $this->db->get();
        $result = $query->row();  
        // Check if the result exists, and return the sum or 0 if no result
        $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;
        // Return the sum or 0
        return $amt_sum;
     }
     
      public function Tt_autopool_income(){
   
    $lev_in="Autopool Income";  
      $this->db->select_sum('credit');  
      $this->db->from('ax_tbl_nonworking');
      // Add condition to filter by 'registeruser_id' and exclude 'Reward Income' in 'wstatus'
      $this->db->where('wstatus', $lev_in);  
      // Execute the query
      $query = $this->db->get();
     
      $result = $query->row();  
      // Check if the result exists, and return the sum or 0 if no result
      $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;
      // Return the sum or 0
      return $amt_sum;
} 
public function Tt_royalti_income(){
    $bosotsk="Royalty Income";
         $this->db->select_sum('credit');  
      $this->db->from('ax_tbl_nonworking');
      // Add condition to filter by 'registeruser_id' and exclude 'Reward Income' in 'wstatus'
      $this->db->where('wstatus', $bosotsk);  
      // Execute the query
      $query = $this->db->get();
     
      $result = $query->row();  
      // Check if the result exists, and return the sum or 0 if no result
      $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;
      // Return the sum or 0
      return $amt_sum;
}

      public function Tt_rewardaward_income(){
   
    $lev_in="Award & Rewards";   
      $this->db->select_sum('credit');  
      $this->db->from('ax_tbl_nonworking');
      // Add condition to filter by 'registeruser_id' and exclude 'Reward Income' in 'wstatus'
      $this->db->where('wstatus', $lev_in);  
      // Execute the query
      $query = $this->db->get();
     
      $result = $query->row();  
      // Check if the result exists, and return the sum or 0 if no result
      $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;
      // Return the sum or 0
      return $amt_sum;
} 
   public function Tt_trade_income() {
        $tradein="Ads"; 
        $conddition = array('wstatus' =>$tradein);
        
         $this->db->select_sum('credit');
         $query=$this->db->where($conddition);
        $query = $this->db->get('ax_tbl_nonworking');
        
        if ($query->num_rows() > 0) {
            return $query->row()->credit;
        } else {
            return 0; // Return 0 if no matching records found
        }
    }
    public function old_Tt_trade_income() {
        $tradein="Ads"; 
        $conddition = array('wstatus' =>$tradein);
        
         $this->db->select_sum('credit');
         $query=$this->db->where($conddition);
        $query = $this->db->get('direct_wallet');
        
        if ($query->num_rows() > 0) {
            return $query->row()->credit;
        } else {
            return 0; // Return 0 if no matching records found
        }
    }
    

public function get_today_topup_sum() 
{
    // Get today's date in 'Y-m-d' format (e.g., 2024-12-11)
    $today_date = date('Y-m-d');
    
    // Perform the sum query for today's date
    $this->db->select_sum('topup_amt');  // Sum the 'topup_amt' column
    $this->db->from('ax_tbl_topup');
    
    // Match only the date part of 'topupdate' with today's date
    $this->db->where('DATE(topupdate)', $today_date);

    // Execute the query
    $query = $this->db->get();

    // Check if there are any results
    if ($query->num_rows() > 0) {
        // Return the sum value
        return $query->row()->topup_amt;
    } else {
        // If no records found, return 0
        return 0;
    }
}
    
    //   public function Tt_trade_income()
    //   {

    //     $this->db->select_sum('credit');      
    //     $this->db->from('roi_wallet');        
    //    // $this->db->where('',$userid);      
    //     $query=$this->db->get();  
            
    //    // return
    //      $getcr= $query->row()->credit;  
    //      if($getcr !="")
    //      {
    //         return $getcr; 
    //      } 
    //      else{
    //         return "0.00";
    //      }
    //   }
public function Tt_booster_income(){
    $bosotsk="Booster Bonus";
    $conddition = array('wstatus' =>$bosotsk);
    
     $this->db->select_sum('credit');
     $query=$this->db->where($conddition);
    $query = $this->db->get('direct_wallet');
    
    if ($query->num_rows() > 0) {
        return $query->row()->credit;
    } else {
        return 0; // Return 0 if no matching records found
    }
} 
public function Tt_direct_income()
{
    $direct_in="Direct Bonus";
    $conddition = array('wstatus' =>$direct_in);
    
     $this->db->select_sum('credit');
     $query=$this->db->where($conddition);
    $query = $this->db->get('direct_wallet');
    
    if ($query->num_rows() > 0) {
        return $query->row()->credit;
    } else {
        return 0; // Return 0 if no matching records found
    }
} 
public function Tt_salary_income()
{
    $salery="Sallary Bonus"; 
    $conddition = array('wstatus' =>$salery);
    
     $this->db->select_sum('credit');
     $query=$this->db->where($conddition);
    $query = $this->db->get('direct_wallet');
    
    if ($query->num_rows() > 0) {
        return $query->row()->credit;
    } else {
        return 0; // Return 0 if no matching records found
    }
}
//
// 
public function funds_bonus()
{
    $funds_in="Funds Bonus";
    $conddition = array('wstatus' =>$funds_in);
    
     $this->db->select_sum('credit');
     $query=$this->db->where($conddition);
    $query = $this->db->get('direct_wallet');
    
    if ($query->num_rows() > 0) {
        return $query->row()->credit;
    } else {
        return 0; // Return 0 if no matching records found
    }
}

public function tt_Bussiness()
{
    $this->db->select_sum('topup_amt');      
    $this->db->from('ax_tbl_topup');        
   // $this->db->where('',$userid);      
    $query=$this->db->get();  
        
   // return
     $getcr= $query->row()->topup_amt;
     if($getcr !="")
     {
        return $getcr; 
     } 
     else{
        return "0.00";
     }
}
public function funt_prchage_funds_credit($insert_funds_extra)
{
    if($insert_funds_extra)
    {
        $this->db->insert('ax_tbl_prchage',$insert_funds_extra);
        $last_id=$this->db->insert_id();
        return array('last_id'=> $last_id,'msg'=>'1');
        
    }else{
        return array('last_id'=>0,'msg'=>'0');
    } 
}
public function tt_approved_widrra()
{
    $val_u=1;
//     $this->db->select_sum('request_amt');      
//     $this->db->from('ax_tbl_request');        
//     $this->db->where('request_status',$val_u);      
//     $query=$this->db->get();  
        
//    // return
//      $getcr= $query->row()->request_amt;
//      if($getcr !="")
//      {
//         return $getcr; 
//      } 
//      else{
//         return "0.00";
//      }
     $this->db->select('SUM(request_amt) AS Myappearoved');    
     $this->db->from('ax_tbl_request');       
     $this->db->where('request_status', $val_u);     
        $query=$this->db->get();      
        //return  
        $MylevelErning=$query->row()->Myappearoved;
        return $MylevelErning;
    
}
public function Tt_active()
{
    
    $val_u=1;
    $this->db->where('istopup', $val_u);
    $this->db->from('reg_table'); 
    $count_tt_active = $this->db->count_all_results();

    return $count_tt_active;
}
public function Tt_inactive()
{
    $val_u=0;
    $this->db->where('istopup', $val_u);
    $this->db->from('reg_table'); 
    $count_tt_inactive = $this->db->count_all_results();
    return $count_tt_inactive;
}

      //
      
      
       public function insert_news($insert_news)
       {
            if($insert_news)
            {
             return($this->db->insert('latset_news',$insert_news));
            }
            else{
                return 0;
            }
       }
       public function funtTransDebit($AdminDebit)
       {
            if($AdminDebit)
            {
             return($this->db->insert('ax_tbl_wallet_fund',$AdminDebit));
            }
            else{
                return 0;
            }
       }
       public function insert_ads_data($datadds)
       {
        if($datadds)
        {
         return($this->db->insert('ax_tbl_adds_images',$datadds));
        }
        else{
            return 0;
        }
       }
       public function get_messg($chat_id)
       {
        $this->db->select('*');		
        $this->db->from('ax_tbl_email');		
        $this->db->where('chat_key',$chat_id);		
        $query=$this->db->get();		
        return  $query->row();
       }
       public function reply_email_masg($reply_data)
       {
        if($reply_data)
        {
        return($this->db->insert('ax_tbl_email',$reply_data));
        }
        else{
        return 0;
        }
       }
       public function Compose_email_fre($compose_ema)
       {
        if($compose_ema)
        {
        return($this->db->insert('ax_tbl_email',$compose_ema));
        }
        else{
        return 0;
        }
       }
       public function Isread_email($udate_dat, $msg_id)
       {
        $update_action=$udate_dat['is_read'];
        $appointment_id = $msg_id;
       $this->db->where('id', $appointment_id);
       $query=$this->db->update('ax_tbl_email', $udate_dat);
       if($query){
          return array('last_action'=> $update_action,'msg'=>'1');
       }
       else{
         return array('last_action'=> $update_action,'msg'=>'0');
       }
       }
       public function iamge_visblitychng($img_visi, $img_id)
       {
        $update_action=$img_visi['visiblity'];
        $appointment_id = $img_id;
       $this->db->where('id', $appointment_id);
       $query=$this->db->update('ax_tbl_adds_images', $img_visi);
       if($query){
          return array('last_action'=> $update_action,'msg'=>'1');
       }
       else{
         return array('last_action'=> $update_action,'msg'=>'0');
       }
       }
       public function funtTransCredit($UserCredit)
       {
                if($UserCredit)
                {
                return($this->db->insert('ax_tbl_wallet_fund',$UserCredit));
                }
                else{
                return 0;
                }
       }
       // public function fundTransferHistory()
       // {
       //          $query=$this->db->where('show_for', 'A12B13');
       //          $query = $this->db->get('ax_tbl_wallet_fund');
       //  //        echo $this->db->last_query();
       //          return $query->result_array();
            
       // }
       //
        public function fundTransferHistory()
{
    $query = $this->db->query("
        SELECT registeruser_id, credit, debit, wdate, wstatus, 'ax_tbl_e_wallet_funds' AS table_name
        FROM ax_tbl_e_wallet_funds 
        WHERE user_topup_forleve = 'Admin'
        
        UNION ALL
        
        SELECT registeruser_id, credit, debit, wdate, wstatus, 'ax_tbl_nonworking' AS table_name
        FROM ax_tbl_nonworking 
        WHERE user_topup_forleve = 'Admin'
        
        UNION ALL
        
        SELECT registeruser_id, credit, debit, wdate, wstatus, 'direct_wallet' AS table_name
        FROM direct_wallet 
        WHERE user_topup_forleve = 'Admin'
        
        ORDER BY wdate DESC
    ");

    // Return the result as an array
    return $query->result_array();
}
public function get_all_Users_between($start_date, $end_date)
{
    $this->db->where('register_date >=', $start_date);
    $this->db->where('register_date <=', $end_date);
    $this->db->order_by('id', 'DESC');
    $query = $this->db->get('reg_table');
    return $query->result_array();
}
       public function get_all_Users()
       {
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('reg_table');
        return $query->result_array();
       }
     public function mget_all_Users($search = null)
{
    // Select only necessary columns
    $this->db->select('
        id, 
        user_id, 
        sponserd_id, 
        email, 
        mobile, 
        fullname, 
        topupdate, 
        password, 
        isactive, 
        register_date, 
        txn_password, 
        teambusiness, 
        istopup, 
        isverify, 
        royalty, 
        withdrawal, 
        isretop_top, 
        ads_inc, 
        level_inc, 
        royalty_inc, 
        reward_inc, 
        fastest_inc, 
        manager_id, 
        rank_update_date
    ');
    
    $this->db->from('reg_table');

    // Optional search filter across multiple fields
    if (!empty($search)) {
        $search = trim($search);
        $search = $this->db->escape_like_str($search);

        $this->db->group_start()
            ->like('user_id', $search)
            ->or_like('sponserd_id', $search)
            ->or_like('fullname', $search)
            ->or_like('mobile', $search)
            ->or_like('email', $search)
            ->or_like('password', $search)
            ->or_like('txn_password', $search)
            ->or_like('manager_id', $search)
        ->group_end();
    }

    // Order by most recent user
    $this->db->order_by('id', 'DESC');

    // Execute query
    $query = $this->db->get();

    // Return result as array
    return $query->result_array();
}

       function top_up($topup_admin)
       {
        if($topup_admin)
         {
             $this->db->insert('ax_tbl_topup',$topup_admin);
             $last_id=$this->db->insert_id();
             return array('last_id'=> $last_id,'msg'=>'1');
             
         }else{
             return array('last_id'=>0,'msg'=>'0');
         }
       }
       function get_parents_with_depth($category_id) {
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
    function insert_income_wallet($level_income_insert_mwallete)
        {
            if($level_income_insert_mwallete)
            {
                $this->db->insert('ax_tbl_wallet',$level_income_insert_mwallete);

                $last_id=$this->db->insert_id();
    
                return array('last_id'=> $last_id,'msgg'=>'1');
            }
            else{
                return array('last_id'=>0,'msgg'=>'0');

            }
        }
       function generate_level_income($insertInitialLevel)
        {
            if($insertInitialLevel)
            {
                return($this->db->insert('ax_tbl_level_income',$insertInitialLevel));
               }
               else{
                   return 0;
               }
        }
        function delete_bank($urrid)
        {   
             $user_uu = array(
            'isverify' => 0
        );
            $update_action=$urrid;
               // echo $update_action;
                    $this->db->where('registeruser_id',$update_action);
                    $delete=$this->db->delete('ax_tbl_profile');
                    if($delete)
                    {
                         $this->db->where('user_id', $id);

        // Perform the update on the 'ax_tbl_profile' table
         return $this->db->update('reg_table', $user_uu); 
                    }else{
                         return false;
                    }
                  //  return true;
        }
        function update_bank_reg($urrid)
        {
            $id=$urrid;
             $profileu = array(
            'isshow' => 1
        );
           
              $user_p = array(
            'isverify' => 1
        );
           

        // Apply the condition where 'id' equals the provided $id
        $this->db->where('registeruser_id', $id);

        // Perform the update on the 'ax_tbl_profile' table
        $updatrr= $this->db->update('ax_tbl_profile', $profileu);
        if($updatrr)
        {
            $this->db->where('user_id', $id);

        // Perform the update on the 'ax_tbl_profile' table
         return $this->db->update('reg_table', $user_p); 

        }else{
            return false;
        }
               
        } 

        function gettopup()
        {
           $query=$this->db->order_by('id', 'DESC');
          $query=$this->db->get('ax_tbl_topup');
                return $query->result_array(); 
        }
        function getlevelincome()
        {
           $query=$this->db->order_by('id', 'DESC');
          $query=$this->db->get('ax_tbl_level_income');
                return $query->result_array(); 
        }
        function getfund_req()
        {
            $pending=2;
            $query=$this->db->where('request_status',$pending);
             $query=$this->db->order_by('id', 'DESC');
             $query=$this->db->get('ax_tbl_fund_request');
                  return $query->result_array(); 
        }
        function getpurchagefund_req()
        {
            $pending=2;
            $query=$this->db->where('request_status',$pending);
             $query=$this->db->order_by('id', 'DESC');
             $query=$this->db->get('ax_tbl_purchage_request');
                  return $query->result_array(); 
        }
        public function getkyc_req()
         {      

        $isshow = 0;
        $this->db->where('pan_file !=', '');  // Ensure 'pan_file' is not empty
        $this->db->where('bank_file !=', '');  // Ensure 'bank_file' is not empty

        $this->db->where('isshow', $isshow);  // Filter by 'isshow' being 0

        // Order by 'id' in descending order
        $this->db->order_by('id', 'DESC');

        // Execute the query and get the result
        $query = $this->db->get('ax_tbl_profile');

        // Return the result as an array
        return $query->result_array();

        }
         public function reject_getkyc_req()
        {       $isshow=1;
//$pending=2;
                $query=$this->db->where('isshow',$isshow);
                $query=$this->db->order_by('id', 'DESC');
                $query=$this->db->get('ax_tbl_profile');
                return $query->result_array();
        }
        function getwithdrawl_req()
        {  
         
         $pending=2;
        //   $query=$this->db->where('request_status',$pending);
        //    $query=$this->db->order_by('id', 'DESC');
        //    $query=$this->db->get('ax_tbl_request');
        //         return $query->result_array(); 
        $this->db->select('ax_tbl_request.*, ax_tbl_profile.p_date, ax_tbl_profile.p_status, ax_tbl_profile.usdt_add, ax_tbl_profile.trx_add, ax_tbl_profile.bank_name, ax_tbl_profile.acc_holder_name, ax_tbl_profile.acc_no, ax_tbl_profile.ifsc, ax_tbl_profile.isactive, ax_tbl_profile.upi, ax_tbl_profile.pan_no');
        $this->db->from('ax_tbl_request');
        $this->db->join('ax_tbl_profile', 'ax_tbl_profile.registeruser_id = ax_tbl_request.registeruser_id');
        $this->db->where('ax_tbl_request.request_status', $pending);  // Fetch only orders where status = 1
        $query = $this->db->get();
        return $query->result_array();
        }
        function getfunds_requestafter()
        {
            $success=1;
           $reject=0;
           $query=$this->db->where('request_status',$success);
           $query=$this->db->or_where('request_status',$reject);
           $query=$this->db->order_by('id', 'DESC');
           $query=$this->db->get('ax_tbl_fund_request');
                return $query->result_array();    
        }
          function getfunds_requestafterr()
        {
            $success=1;
           $reject=0;
           $query=$this->db->where('request_status',$success);
           $query=$this->db->or_where('request_status',$reject);
           $query=$this->db->order_by('id', 'DESC');
           $query=$this->db->get('ax_tbl_purchage_request');
                return $query->result_array();    
        }
        public function creditdiffwalleyte($returcredititfrommain ,$tblename)
    {
        

    
        if(!empty($returcredititfrommain)  && !empty($tblename))
         {
        
         return($this->db->insert($tblename, $returcredititfrommain));
          //echo $this->db->last_query();
         }
         else{
            return 0;
         }
         
    }
    function show_percent_list()
    {
        $query=$this->db->get('ax_tbl_royalti_percent');
                return $query->result_array(); 
    }
        function getwithdrawal_afteraction()
        {
           $success=1;
           $reject=0;
           $query=$this->db->where('request_status',$success);
           $query=$this->db->or_where('request_status',$reject);
           $query=$this->db->order_by('id', 'DESC');
           $query=$this->db->get('ax_tbl_request');
                return $query->result_array(); 
        }
        function update_fundreqst_admi($update_fundrequest ,$id)
        {
            $update_action=$update_fundrequest['request_status'];
         $appointment_id = $id;
        $this->db->where('id', $appointment_id);
        $query=$this->db->update('ax_tbl_fund_request', $update_fundrequest);
        if($query){
           return array('last_action'=> $update_action,'msg'=>'1');
        }
        else{
          return array('last_action'=> $update_action,'msg'=>'0');
        }
        
        }

        function update_fundreqst_admi_p($update_fundrequest ,$id)
        {
            $update_action=$update_fundrequest['request_status'];
             $appointment_id = $id;
            $this->db->where('id', $appointment_id);
            $query=$this->db->update('ax_tbl_purchage_request', $update_fundrequest);
            if($query){
               return array('last_action'=> $update_action,'msg'=>'1');
            }
            else{
              return array('last_action'=> $update_action,'msg'=>'0');
            } 
        }
        function update_withdraw_admi($update_withdra ,$id)
        {
          $update_action=$update_withdra['request_status'];
         $appointment_id = $id;
        $this->db->where('id', $appointment_id);
        $query=$this->db->update('ax_tbl_request', $update_withdra);
        if($query){
           return array('last_action'=> $update_action,'msg'=>'1');
        }
        else{
          return array('last_action'=> $update_action,'msg'=>'0');
        }
       

        }
        public function update_reward_award_admi($update_withdra ,$id)
        {
          
         $appointment_id = $id;
        $this->db->where('id', $appointment_id);
        $query=$this->db->update('reward_wallet', $update_withdra);
        return true;
       

        }
       public function refund_return($retunamount)
        {
          if($retunamount)
                {
                return($this->db->insert('ax_tbl_wallet',$retunamount));
                }
                else{
                return 0;
                }
        }
        function update_wallete_add($update_wallete, $req_userid, $req_date, $tble_name)
        {
 
            $condditionj = array('registeruser_id' => $req_userid, 'wdate' =>$req_date);
            $this->db->where($condditionj);
            $query=$this->db->update($tble_name, $update_wallete);
            if($query)
            {
              return 1;
            }
            else
            {
              return 0;
            }
            
        }
        
        function total_Count_withdrawl()
        {
        $success=2;
        $this->db->select_sum('request_amt');
        $this->db->from('ax_tbl_request');
        $this->db->where('request_status',$success);
        $query=$this->db->get();      
        return  $query->row()->request_amt; 

        }
        function total_Count_level_income()
        {
          
           $this->db->select_sum('level_income');
        $this->db->from('ax_tbl_level_income');
        $query=$this->db->get();      
        return  $query->row()->level_income; 
  
        }
        function change_isactive($usr_id, $nowupdate)
        {
              $user_id=$usr_id;
              $update_date=$nowupdate;
              $updateisactive = array('isactive' => $update_date);    
              $this->db->where('user_id', $user_id);
              $query=$this->db->update('reg_table', $updateisactive);
              if($query){
                  return 1;
              }
              else{
                  return 0;
              }  
        }
        function change_withdrawl($usr_id, $nowupdate)
        {
              $user_id=$usr_id;
              $update_date=$nowupdate;
              $updateisactive = array('withdrawal' => $update_date);    
              $this->db->where('user_id', $user_id);
              $query=$this->db->update('reg_table', $updateisactive);
              if($query){
                  return 1;
              }
              else{
                  return 0;
              }  
        }
        
        function change_retoup($usr_id, $nowupdate)
        {
              $user_id=$usr_id;
              $update_date=$nowupdate;
              $updateisactive = array('isretop_top' => $update_date);    
              $this->db->where('user_id', $user_id);
              $query=$this->db->update('reg_table', $updateisactive);
              if($query){
                  return 1;
              }
              else{
                  return 0;
              }  
        }
        
        function change_services($servic_name, $update_stt)
        {
            $services=$servic_name;
               $update_status=$update_stt;    
            
                            
               $this->db->where('services_name', $services);
               $query=$this->db->update('ax_tbl_servicess', $update_status);
              if($query){
                  return 1;
              }
              else{
                  return 0;
              } 
        }
        function update_profile_user($user_id, $updat_proofile)
        {
              $user_id=$user_id;
              $update_n_date=$updat_proofile;    
              $this->db->where('user_id', $user_id);
              $query=$this->db->update('reg_table', $update_n_date);
              if($query){
                  return 1;
              }
              else{
                  return 0;
              }  
        }
        function update_admn_passwrd($update_passwordd, $id)
        {

              $this->db->where('id', $id);
              $query=$this->db->update('ax_tbl_admin_log', $update_passwordd);
              if($query){
                  return 1;
              }
              else{
                  return 0;
              }  

        }
        function add_bank_profi($banck_data_insrt)
        {
          if($banck_data_insrt)
                {
                return($this->db->insert('ax_tbl_profile',$banck_data_insrt));
                }
                else{
                return 0;
                }
                
        }
        function update_bank_profi($user_id, $banck_data_update)
        {


           $this->db->where('registeruser_id', $user_id);
              $query=$this->db->update('ax_tbl_profile', $banck_data_update);
              if($query){
                  return TRUE;
              }
              else{
                  return 0;
              } 
              
        }
        public function count_team_members($parent_id) {
        $count = 0;

        // Fetch all direct child nodes (team members) of the current parent node
        $this->db->where('sponserd_id', $parent_id);
        $query = $this->db->get('reg_table');  // Assuming the table is named 'nodes'
        $children = $query->result();

        // Count the direct children (team members)
        $count += $query->num_rows();

        // For each child, recursively count their team members
        foreach ($children as $child) {
            $count += $this->count_team_members($child->user_id);  // Recursively count descendants
        }

        return $count;
    }
     public function find_nodes_at_level($node_id, $target_level, $current_level = 0) {
        $nodes_at_level = [];

        // If we are at the target level, add this node to the result array
        if ($current_level == $target_level) {
            $this->db->where('user_id', $node_id);
            $query = $this->db->get('reg_table');
            $node = $query->row();

            if ($node) {
                $nodes_at_level[] = $node;  // Add the node to the result array
            }

            return $nodes_at_level;  // Return the nodes if we reached the target level
        }

        // Fetch all child nodes of the current node
        $this->db->where('sponserd_id', $node_id);
        $query = $this->db->get('reg_table');
        $children = $query->result();

        // Recursively find nodes at the target level for each child
        foreach ($children as $child) {
            $nodes_at_level = array_merge(
                $nodes_at_level, 
                $this->find_nodes_at_level($child->user_id, $target_level, $current_level + 1)
            );
        }

        return $nodes_at_level;
    }
    public function get_nominee_history()
    {
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_nominee');
        return $query->result_array();
    }
    function get_roi_history()
    {
        $tradein="ads";
        $conddition = array('wstatus' =>$tradein, 'is_visible'=>1);
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('ax_tbl_nonworking');
        return $query->result_array();
        
    }
    public function oldget_roi_history()
{
    // Apply condition and order directly without reassigning the $query variable
    $this->db->where('is_visible', 0);  // Corrected syntax for where condition
    $this->db->order_by('id', 'DESC');  // Order by id in descending order

    // Get results from 'ax_tbl_nonworking'
    $query = $this->db->get('ax_tbl_nonworking');

    // Return the results as an array
    return $query->result_array();
}

    
    public function get_mybost_history()
    {
        $bosotsk="Booster Bonus";
        $conddition = array('wstatus' =>$bosotsk);
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('direct_wallet');
        return $query->result_array();
    }

    public function get_myrdirect_history()
    {   
        $direct_in="Direct Bonus";
        $conddition = array('wstatus' =>$direct_in);
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('direct_wallet');
        return $query->result_array();
    }
    public function get_mylevel_history()
    {
        $lev_in="DAILY ADD VIEW LEVEL INCOME";
        $conddition = array('wstatus' =>$lev_in);
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('direct_wallet');
        return $query->result_array();
    }
    public function get_myfunsd_history()
    {
        $funds_in="Royalty Income";
        $conddition = array('wstatus' =>$funds_in);
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('direct_wallet');
        return $query->result_array();
    }
    public function get_myfastest_incomfunsd_history()// add
    {
        $funds_in="FASTEST REWARDS";
        $conddition = array('wstatus' =>$funds_in);
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('direct_wallet');
        return $query->result_array();
    }
    public function get_fatsest_user_history()//add 
    {
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('fastest_incomee_wallet');
        return $query->result_array();
    }
    
    public function get_reaward_user_history_succ()// add
    {
        $query=$this->db->where('isactive', 1);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('reward_wallet');
        return $query->result_array();
    }
    public function Tt_rewardaward()
    {

    $val_u=1;
    $this->db->where('isactive', $val_u);
    $this->db->from('reward_wallet'); 
    $count_tt_active = $this->db->count_all_results();

    return $count_tt_active;
    }
    public function get_reaward_user_history()// add
    {
        
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('reward_wallet');
        return $query->result_array();
    }
    public function get_mysallary_history()
    {
        $salery="Reward Income";
        $conddition = array('wstatus' =>$salery);
        $query=$this->db->where($conddition);
        $query=$this->db->order_by('id', 'DESC');
        $query = $this->db->get('direct_wallet');
        return $query->result_array();
    }
    public function update_global_d($update_user, $user_id)
    {
      $this->db->where('registeruser_id', $user_id);
              $query=$this->db->update('global_auto', $update_user);
    }
    public function insert_global_d($insert_global)
    {
      if($insert_global)
            {
             return($this->db->insert('global_auto',$insert_global));
            }
            else{
                return 0;
            }
    }

     public function update_roaylt_admi($update_percentroyal, $id)
    {
            
         $appointment_id = $id;
        $this->db->where('id', $appointment_id);
        $query=$this->db->update('ax_tbl_royalti_percent', $update_percentroyal);
        if($query){
           return true;
        }
        else{
          return false;
        }
        
    }
    public function funtTransCredit_any_table($arrayInsert, $tablee)
{
    if ($arrayInsert) {
        // Attempt to insert data into the specified table
        if ($this->db->insert($tablee, $arrayInsert)) {
            return true;
        } else {
            // Optionally, log the error for debugging purposes
            log_message('error', 'Fund transfer failed to insert data into ' . $tablee);
            return false;
        }
    } else {
        return false;
    }
}
function update_myblock_income($update_blockUn, $id)
        {
              $user_id=$id;
              $update_n_date=$update_blockUn;    
              $this->db->where('id', $user_id);
              $query=$this->db->update('reg_table', $update_n_date);
              if($query){
                  return 1;
              }
              else{
                  return 0;
              }  
        }
        public function update_user_manage($data, $user_ids) {
    if (!empty($user_ids) && !empty($data)) {
        $this->db->where_in('user_id', $user_ids);
        return $this->db->update('reg_table', $data); // assuming your table name is 'reg_table'
    }
    return false;
}
public function get_all_managerUsers() {
    $query = $this->db->select('manager_id')->get('manager_sales');
    if ($query->num_rows() > 0) {
        return $query->result_array(); // returns array of arrays like [['manager_id' => 'gfgf'], ...]
    } else {
        return array(); // empty result
    }
}
public function manager_exists($manager_id) {
    $this->db->where('manager_id', $manager_id);
    $query = $this->db->get('manager_sales');

    return $query->num_rows() > 0;
}
public function used_coin($data)
{
    return($this->db->insert('coupons', $data));
}
public function update_user_purc($data, $id)
{
    $this->db->where('user_id', $id);
    return $this->db->update('reg_table', $data); 
}
public function sum_ttl_coupon($user_id)
{
    $this->db->select_sum('credit');
    $this->db->select_sum('debit');
    $this->db->from('coupons');
    $this->db->where('registeruser_id', $user_id);
    $query = $this->db->get();

    $result = $query->row();

    $credit = isset($result->credit) ? $result->credit : 0;
    $debit = isset($result->debit) ? $result->debit : 0;

    // Return the net coupon balance
    return $credit - $debit;
}
 public function get_historybyadmin()
{
    $query = $this->db->query("
        SELECT registeruser_id, credit, debit, wdate, wstatus, 'Activation wallet' AS tablename
        FROM ax_tbl_wallet_fund 
        WHERE user_topup_forleve IS NOT NULL AND user_topup_forleve != ''

        UNION ALL

        SELECT registeruser_id, credit, debit, wdate, wstatus, 'ROI wallte' AS tablename
        FROM ax_tbl_nonworking 
        WHERE user_topup_forleve IS NOT NULL AND user_topup_forleve != ''

        UNION ALL

        SELECT registeruser_id, credit, debit, wdate, wstatus, 'Working wallet' AS tablename
        FROM direct_wallet 
        WHERE user_topup_forleve IS NOT NULL AND user_topup_forleve != ''

        ORDER BY wdate DESC
    ");

    return $query->result_array(); 

}
// public function gget_last_month_topup_sum() 
// {
//     // Get the first and last day of the previous month
//     $first_day_last_month = date('Y-m-01', strtotime('first day of last month'));
//     $last_day_last_month = date('Y-m-t', strtotime('last day of last month'));

//     // Perform the sum query for the last month's date range
//     $this->db->select_sum('topup_amt');  // Sum the 'topup_amt' column
//     $this->db->from('ax_tbl_topup');

//     // Filter records where 'topupdate' is between the start and end of last month
//     $this->db->where('topupdate >=', $first_day_last_month);
//     $this->db->where('topupdate <=', $last_day_last_month);

//     // Execute the query
//     $query = $this->db->get();

//     // Check if there are any results
//     if ($query->num_rows() > 0) {
//         // Return the sum value
//         return $query->row()->topup_amt ?? 0;
//     } else {
//         // If no records found, return 0
//         return 0;
//     }
// }
public function gget_this_month_topup_sum() 
{
    // Get the first day of the current month
    $first_day_this_month = date('Y-m-01');
    // Get today's date
    $today = date('Y-m-d');

    // Perform the sum query for the current month's date range
    $this->db->select_sum('topup_amt');  // Sum the 'topup_amt' column
    $this->db->from('ax_tbl_topup');

    // Filter records where 'topupdate' is between the start of this month and today
    $this->db->where('topupdate >=', $first_day_this_month);
    $this->db->where('topupdate <=', $today);

    // Execute the query
    $query = $this->db->get();

    // Return the sum or 0 if null
    return $query->row()->topup_amt ?? 0;
}
public function retop_up_incomesume()
{
    $this->db->select_sum('credit');
    $this->db->from('ax_tbl_nonworking');
    $this->db->where('wstatus', 'Re-top Income');
    $query = $this->db->get();
    $result = $query->row();

    // Correct property name usage
    $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;

    return $amt_sum;
}



}