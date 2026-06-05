<?php

defined('BASEPATH') or exit('No direct script access allowed');

function getUserDetailsByspon_Id($spo_id){
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('reg_table');     
    $CI->db->where('user_id',$spo_id);      
    $query=$CI->db->get();      
    return  $query->row();    
}
 function get_manager_data($manager_id) {
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('reg_table');
        $CI->db->where('manager_id', $manager_id);
        $query = $CI->db->get();
        return $query->row(); // returns null if not found
    }
function getUserDetailsbysrId($id){
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('reg_table');     
    $CI->db->where('id',$id);      
    $query=$CI->db->get();      
    return  $query->row();    
}
function getglobal_user_fun($user_id)
{
     $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('global_auto');     
    $CI->db->where('registeruser_id',$user_id);      
    $query=$CI->db->get();      
    return  $query->row(); 
}

    function User_entity_countEmail($email)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('count(email) as Email');
        $CI->db->from('reg_table');
        $CI->db->where('email', $email);
        $query=$CI->db->get();      
        return  $query->row(); 

    }
    function  admin_get_requestsucess_fund()
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(request_amt) AS total_request_amount');  
        $CI->db->from('ax_tbl_fund_request');     
        $CI->db->where('request_status','1');      
        $query=$CI->db->get();      
        //return  
       
        $recive_funds=$query->row()->total_request_amount;
        if(!empty($recive_funds))
        {
         $get_fund_amount= $recive_funds;
        }
        else{
            $get_fund_amount=0;
        }
        
        return $get_fund_amount;

    }
     function  admin_get_twenty_percent_fund()
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(request_amt) AS total_request_amount');  
        $CI->db->from('ax_tbl_fund_request');     
        $CI->db->where('request_status','1');      
        $query=$CI->db->get();      
        //return  
       
        $recive_funds=$query->row()->total_request_amount;
        if(!empty($recive_funds))
        {
         $get_fund_amount= 10 / 100 * $recive_funds;
        }
        else{
            $get_fund_amount=0;
        }
        
        return $get_fund_amount;

    }
    function admi_get_level_bonus()
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(credit) AS total_credit');  
        $CI->db->from('ax_tbl_nonworking');     
         $CI->db->where('wstatus', 'Daily Level Bonus');       
        $query=$CI->db->get();      
        //return  
        $cred_leve_bonus=$query->row()->total_credit;
        if(empty($creditm))
        {
         $level_bonus=0.00;
        }else
        {
        $level_bonus=$cred_leve_bonus;
        }
        return $level_bonus;
    }
     function admin_get_trade_bonus()
    {
         $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(credit) AS total_credit');  
        $CI->db->from('ax_tbl_nonworking');     
         $CI->db->where('wstatus', 'Trade Bonus');       
        $query=$CI->db->get();      
        //return  
     
        $creditm=$query->row()->total_credit;
        if(empty($creditm))
        {
         $trade_bonus=0.00;
        }else
        {
$trade_bonus=$creditm;
        }
        return $trade_bonus;
    }
    function admi_get_direct_bonus()
    {
         $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(credit) AS total_credit');  
        $CI->db->from('direct_wallet');     
        
         $CI->db->where('wstatus', 'Direct Income');       
        $query=$CI->db->get();      
        //return  
     
        $direc_t_income=$query->row()->total_credit;
        if(empty($direc_t_income))
        {
            $direct_inn=0.00;
        }
        else{
             $direct_inn=$direc_t_income;
        }
        return $direct_inn;
    }
    function admin_get_booter_tsk_bonus()
    {
         $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(credit) AS total_credit');  
        $CI->db->from('direct_wallet');     
       
         $CI->db->where('wstatus', 'Booster Income');       
        $query=$CI->db->get();      
        //return  
     
        $booster_t_income=$query->row()->total_credit;
        if(empty($direc_t_income))
        {
            $boostdirect_inn=0.00;
        }
        else{
             $boostdirect_inn=$booster_t_income;
        }
        return $boostdirect_inn;
    }

    function admin_get_sallary_tsk_bonus()
    {
         $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(credit) AS total_credit');  
        $CI->db->from('direct_wallet');
         $CI->db->where('wstatus', 'Sallary Income');       
        $query=$CI->db->get();      
        //return  
     
        $direc_t_sallry_income=$query->row()->total_credit;
        if(empty($direc_t_income))
        {
            $salldirect_inn=0.00;
        }
        else{
             $salldirect_inn=$direc_t_sallry_income;
        }
        return $salldirect_inn;
    }
    function services_SRTART_STOP($services)
    {
         $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('status');       
        $CI->db->from('ax_tbl_servicess');        
        $CI->db->where('services_name',$services);     
        $query=$CI->db->get();      
        return  $query->row();
    }
    function User_entityCountMob($mobile)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('count(mobile) as Mob');
        $CI->db->from('reg_table');
        $CI->db->where('mobile', $mobile);
        $query=$CI->db->get();      
        return  $query->row(); 
    }
    function isuserTopup($userId)
    {
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('ax_tbl_topup');        
        $CI->db->where('registeruser_id',$userId);     
        $query=$CI->db->get();      
        return  $query->row();
    }
    function Sum_all_top_user($userid)
    {
        // $CI =& get_instance();      
        // $CI->load->database();
        // $CI->db->select('SUM(topup_amt) AS total_topup');  
        // $CI->db->from('ax_tbl_topup');     
        // $CI->db->where('registeruser_id',$userid);      
        // $query=$CI->db->get();      
        // //return  
        // $totaltopop=$query->row()->total_topup;
       
        // return $totaltopop;
        $CI =& get_instance();

        // Load the database if it's not already loaded
        $CI->load->database();
          $CI->db->select_sum('topup_amt');  // Sum of credit
       
        $CI->db->from('ax_tbl_topup');
        $CI->db->where('registeruser_id', $userid);
 
        $query = $CI->db->get();
        $result = $query->row();

        // Calculate the balance (credit - debit)
        $request_fund_su = ($result && isset($result->topup_amt)) ? $result->topup_amt : 0;
        // Return the total balance (credit - debit)
        return $request_fund_su;

    }
    function getUserDetailsById($getU_id){
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('reg_table');     
        $CI->db->where('id',$getU_id);      
        $query=$CI->db->get();      
        return  $query->row();    
    }
    
    function getDebit($userid){
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select_sum('debit');       
        $CI->db->from('ax_tbl_wallet_fund');        
        $CI->db->where('registeruser_id',$userid);      
        $query=$CI->db->get();      
         $getdb=  $query->row()->debit; 
        if($getdb !="")
        {
            return $getdb;
        }   
        else{
            return "0.00";   
        }
    }
    function getCredit($userid){
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select_sum('credit');      
        $CI->db->from('ax_tbl_wallet_fund');        
        $CI->db->where('registeruser_id',$userid);      
        $query=$CI->db->get();  
            
       // return
         $getcr= $query->row()->credit;  
         if($getcr !="")
         {
            return $getcr; 
         } 
         else{
            return "0.00";
         }
        
    }
    function  getfunds($userid)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');  
        $CI->db->from('ax_tbl_wallet_fund');        
        $CI->db->where('registeruser_id',$userid);      
        $query=$CI->db->get();      
        //return  
        $debitt=$query->row()->total_debit;
        $creditt=$query->row()->total_credit;
        $fund=$creditt-$debitt;
        return $fund;

    }
    function  getmainfund($userid)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');  
        $CI->db->from('ax_tbl_wallet');     
        $CI->db->where('registeruser_id',$userid);      
        $query=$CI->db->get();      
        //return  
        $debitm=$query->row()->total_debit;
        $creditm=$query->row()->total_credit;
        $mainfund=$creditm-$debitm;
        return $mainfund;

    }
    function getpackdetals($packval)
    {
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('ax_tbl_pack');       
        $CI->db->where('packamount1',$packval);     
        $query=$CI->db->get();      
        return  $query->row();   
    }
    function getpercent($price , $percent)
    {
            $getpervalue = $percent / 100 * $price;
            return  $getpervalue;
    }
    function getLastRoiDetails($id) {
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('ax_tbl_wallet');
        $CI->db->where('remark', $id);
        $CI->db->order_by('id', 'DESC');
        $CI->db->limit(1);    
        $query=$CI->db->get();      
        return  $query->row();  
    }
    function getlastAddsImag()
    {
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('ax_tbl_adds_images');
        $CI->db->order_by('id', 'DESC');
        $CI->db->limit(1);    
        $query=$CI->db->get();      
        return  $query->row();  
    }
    function countroiget($id)
    {
        $CI =& get_instance(); 
        $CI->load->database();
        $CI->db->where('remark', $id);
        $CI->db->from('ax_tbl_wallet'); 
        $count = $CI->db->count_all_results();
        $reciveRoirow= $count-1;
        return $reciveRoirow;   
    }
    function countlevelrow($top_up_id, $level_id)
    {
        $CI =& get_instance(); 
        $CI->load->database();
        $CI->db->where('top_id', $top_up_id);
        $CI->db->where('level_id', $level_id);
        $CI->db->from('ax_tbl_level_income'); 
        $levercount = $CI->db->count_all_results();
        $leverowcount= $levercount-1;
        return $leverowcount;
    }
    
    function LastleveDetails_get($top_up_id, $level_id) {
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('ax_tbl_level_income');
        $CI->db->where('top_id', $top_up_id);
        $CI->db->where('level_id', $level_id);
        $CI->db->order_by('id', 'DESC');
        //$CI->db->limit(1);    
        $query=$CI->db->get();      
        return  $query->row();  
       
    }
    function mylevelearning($uid)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(level_income) AS Mylevel_earning');    
        $CI->db->from('ax_tbl_level_income');       
        $CI->db->where('user_id',$uid);     
        $query=$CI->db->get();      
        //return  
        $MylevelErning=$query->row()->Mylevel_earning;
        return $MylevelErning;
    }
    //user_id`, `top_id`, `level_id`, `level_nm`, `level_income`, `incomedate`, `direct`, `business
    function myTeamEarning($uid)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(level_income) AS Myteamlevel_earning');    
        $CI->db->from('ax_tbl_level_income');       
        $CI->db->where('level_nm',$uid);        
        $query=$CI->db->get();      
        //return  
        $mylevel_Earning=$query->row()->Myteamlevel_earning;
        
        return $mylevel_Earning;
    }
    function is_bankAccount($user_id)
    {
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('ax_tbl_profile');        
        $CI->db->where('registeruser_id',$user_id);     
        $query=$CI->db->get();      
        return  $query->row();
       
    }
    function countrowrgx()
    {
        $CI =& get_instance(); 
        $CI->load->database();
        $CI->db->from('ax_tbl_wallet'); 
        $countrgx = $CI->db->count_all_results();
        return $countrgx; 
    }
    function having_three($sponserd_id)
    {
        $CI =& get_instance(); 
        $CI->load->database();
        $CI->db->where('sponserd_id', $sponserd_id);
        $CI->db->from('reg_table'); 
        $having_three = $CI->db->count_all_results();
        return $having_three; 
    }

function cc_count_diffrent_level()
{
    $CI =& get_instance();      
    $CI->load->database(); 
    $CI->db->distinct();     
    $CI->db->select('sponserd_id');       
    $CI->db->from('reg_table');
    $havingLevel = $CI->db->count_all_results();
    return $havingLevel;    
   // $query=$CI->db->get();      
    //return  $query->row(); 
}
function withdrawal_requestdetails($id)
{
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('ax_tbl_request');        
        $CI->db->where('id',$id);     
        $query=$CI->db->get();      
        return  $query->row();
}
function get_royalty_perc($id)
{
     $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('ax_tbl_royalti_percent');        
        $CI->db->where('id',$id);     
        $query=$CI->db->get();      
        return  $query->row();
}
function kyc_r_equestdetails($userid)
{
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('ax_tbl_request');        
        $CI->db->where('registeruser_id',$userid);     
        $query=$CI->db->get();      
        return  $query->row();
}

function fund_requestdetails($id)
{
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('ax_tbl_fund_request');        
    $CI->db->where('id',$id);     
    $query=$CI->db->get();      
    return  $query->row();
}
function rrfund_requestdetails($id)
{
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('ax_tbl_purchage_request');        
    $CI->db->where('id',$id);     
    $query=$CI->db->get();      
    return  $query->row();
}
function rrrfund_requestdetails($id)
{
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('ax_tbl_purchage_request');        
    $CI->db->where('id', $id);     
    $query = $CI->db->get();      

    return $query->row_array();  // return as associative array
}

function last_reqest_wallet_entry($req_userid, $req_date)
{

        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('ax_tbl_wallet');        
        $CI->db->where('registeruser_id',$req_userid);
        $CI->db->where('wdate',$req_date);
        $query=$CI->db->get();      
        return  $query->row();   
}
function alluser()
{
        $CI =& get_instance(); 
        $CI->load->database();
        $CI->db->from('reg_table'); 
        $allusr = $CI->db->count_all_results();
        return $allusr;
       
}
function get_admin($adminid)
{
      $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('ax_tbl_admin_log');     
    $CI->db->where('adminid',$adminid);      
    $query=$CI->db->get();      
    return  $query->row(); 
}
function get_admi()
{
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('ax_tbl_admin_log');         
    $query=$CI->db->get();      
    return  $query->row(); 
}
function check_user_inon_exists($userid) 
{
    // Get the instance of the CI class
    $CI =& get_instance();

    // Load the database library
    $CI->load->database();

    // Query to check if user exists
    $CI->db->where('registeruser_id', $userid);
    $query = $CI->db->get('ax_tbl_nonworking');

    // Return 1 if user exists, else return 0
    if ($query->num_rows() > 0) {
        return 1; // User exists
    } else {
        return 0; // User does not exist
    }
}
function check_user_infundn_exists($userid)
{
    // Get the instance of the CI class
    $CI =& get_instance();

    // Load the database library
    $CI->load->database();

    // Query to check if user exists
    $CI->db->where('registeruser_id', $userid);
    $query = $CI->db->get('ax_tbl_wallet_fund');

    // Return 1 if user exists, else return 0
    if ($query->num_rows() > 0) {
        return 1; // User exists
    } else {
        return 0; // User does not exist
    }
}
function myttlgetincome($user_id)
{
    $CI =& get_instance();

    // ---------- Non-working Table ----------
    $CI->db->select('SUM(credit) as credit_sum, SUM(debit) as debit_sum');
    $CI->db->from('ax_tbl_nonworking');
    $CI->db->where('registeruser_id', $user_id);
    $CI->db->where('wstatus !=', 'withdrawal Request Cancel');
    $query_nonworking = $CI->db->get();
    $result_nonworking = $query_nonworking->row();

    $credit_nonworking = $result_nonworking->credit_sum ?? 0;
    $debit_nonworking  = $result_nonworking->debit_sum ?? 0;
    $net_nonworking    = $credit_nonworking - $debit_nonworking;

    // ---------- Direct Wallet Table ----------
    $CI->db->select('SUM(credit) as credit_sum, SUM(debit) as debit_sum');
    $CI->db->from('direct_wallet');
    $CI->db->where('registeruser_id', $user_id);
    $CI->db->where('wstatus !=', 'withdrawal Request Cancel');
    $query_working = $CI->db->get();
    $result_working = $query_working->row();

    $credit_working = $result_working->credit_sum ?? 0;
    $debit_working  = $result_working->debit_sum ?? 0;
    $net_working    = $credit_working - $debit_working;

    //---------------------- other wallet income
    $CI->db->select('SUM(credit) as credit_sum, SUM(debit) as debit_sum');
    $CI->db->from('rpv_wallet');
    $CI->db->where('registeruser_id', $user_id);
    $CI->db->where('wstatus !=', 'withdrawal Request Cancel');
    $query_working = $CI->db->get();
    $result_working = $query_working->row();

    $credit_working = $result_working->credit_sum ?? 0;
    $debit_working  = $result_working->debit_sum ?? 0;
    $net_working    = $credit_working - $debit_working;

    // ---------- Total Net Balance ----------
    return $net_nonworking + $net_working;
}

   function  yuusergetfunds_non_working($userid)
    {
        
            $CI =& get_instance();      
            $CI->load->database();
            $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');  
            $CI->db->from('ax_tbl_nonworking');        
            $CI->db->where('registeruser_id',$userid);      
            $query=$CI->db->get();      
            //return  
            $debit_nwk=$query->row()->total_debit;
            $credi_nwk=$query->row()->total_credit;
            $non_wfund=$credi_nwk-$debit_nwk;
            $non_wfundh = number_format($non_wfund, 2);
            return $non_wfundh;    
       
        

    }
    function  user_main_funds($userid){
        
            $CI =& get_instance();      
            $CI->load->database();
            $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');  
            $CI->db->from('ax_tbl_wallet_fund');        
            $CI->db->where('registeruser_id',$userid);      
            $query=$CI->db->get();      
            //return  
            $debit_nwk=$query->row()->total_debit;
            $credi_nwk=$query->row()->total_credit;
            $non_wfund=$credi_nwk-$debit_nwk;
            $non_wfundh = number_format($non_wfund, 2);
            return $non_wfundh;    
        }
       
    function ffetch_rank_by_id($id)
{
    // Get the instance of the CI class
    $CI =& get_instance();

    // Load the database library
    $CI->load->database();

    // Query to get the rank value based on the id
    $CI->db->select('Rank');  // Assuming 'rank' is the column name you want to fetch
    $CI->db->where('id', $id);
    $query = $CI->db->get('rank_tbllll');

    // Check if a row is found
    if ($query->num_rows() > 0) {
        // Return the rank value
        $row = $query->row();
        return $row->Rank;
    } else {
        // Return null or a default value if no record is found
        return null;  // You can replace this with any default value (e.g., 'No rank found')
    }
}
function isuserTopupdate($userId)
{
    $CI =& get_instance();
    $CI->load->database();
    
    // Select only the 'topupdate' field from the table
    $CI->db->select('topupdate');
    $CI->db->from('ax_tbl_topup');
    $CI->db->where('registeruser_id', $userId);
    $query = $CI->db->get();

    // Check if any row exists
    if ($query->num_rows() > 0) {
        $row = $query->row();
        return $row->topupdate;  // Return the topupdate value if record exists
    } else {
        return '0000:00:00';  // Return default value if no record found
    }
}
function get_amount_wid($table)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');  
        $CI->db->from($table);      
        $query=$CI->db->get();
        if ($query->num_rows() > 0) {
        // Fetch the result
        $result = $query->row();

        // Calculate the balance: total_credit - total_debit
        $balance = (float)$result->total_credit - (float)$result->total_debit;

        // Return the balance, formatted to 2 decimal places
        return number_format($balance, 2, '.', '');
          } else {
            // If no rows found, return 0 balance formatted to 2 decimal places
            return number_format(0, 2, '.', '');
         }      
     
    }
    function old_adsimcomesm_admin($tradein, $table) 
    {
        // Get the CI instance
        $CI =& get_instance();

        // Select the sum of the 'credit' column
        $CI->db->select_sum('credit');
        $CI->db->from($table);
        //$CI->db->where('registeruser_id', $node_id);
        $CI->db->where('wstatus', $tradein);

        // Execute the query
        $query = $CI->db->get();

        // Fetch the result as a single row
        $result = $query->row();

        // Return the sum of the 'credit' column, or 0 if no result is found
        return ($result && isset($result->credit)) ? (float)$result->credit : 0;
    }
    function get_mobile_number($userId)
    {
        $CI =& get_instance();
        $CI->load->database();

        // Select only the 'mobile' field from the table
        $CI->db->select('mobile');
        $CI->db->from('reg_table');
        $CI->db->where('user_id', $userId);
        $query = $CI->db->get();

        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->mobile;
        } else {
            return null;  // Add missing semicolon
        }
    }

    function gget_mycoupon_bycode($user_id, $code)
{
    $CI =& get_instance();  // ✅ remove the argument from get_instance()

    // Sum of 'credit'
    $CI->db->select_sum('credit');
    $CI->db->from('coupons');
    $CI->db->where('registeruser_id', $user_id);
    $CI->db->where('Coupon_code', $code);
    $query_credit = $CI->db->get();
    $result_credit = $query_credit->row();
    $total_credit = isset($result_credit->credit) ? $result_credit->credit : 0;

    // Sum of 'debit'
    $CI->db->select_sum('debit');
    $CI->db->from('coupons');
    $CI->db->where('registeruser_id', $user_id);
    $CI->db->where('Coupon_code', $code);
    $query_debit = $CI->db->get();
    $result_debit = $query_debit->row();
    $total_debit = isset($result_debit->debit) ? $result_debit->debit : 0;

    // Return balance
    return $total_credit - $total_debit;
}

if (!function_exists('ssum_ttl_coupon')) {
    function ssum_ttl_coupon($user_id)
    {
        $CI =& get_instance();  // Get the CodeIgniter super-object
        $CI->load->database();  // Ensure database is loaded

        $CI->db->select_sum('credit');
        $CI->db->select_sum('debit');
        $CI->db->from('coupons');
        $CI->db->where('registeruser_id', $user_id);
        $query = $CI->db->get();

        $result = $query->row();

        $credit = isset($result->credit) ? $result->credit : 0;
        $debit = isset($result->debit) ? $result->debit : 0;

        return $credit - $debit;
    }
}
function ggget_mycoupon_bycode($code)
{
    $CI =& get_instance();  // ✅ remove the argument from get_instance()

    // Sum of 'credit'
    $CI->db->select_sum('credit');
    $CI->db->from('coupons');
    $CI->db->where('Coupon_code', $code);
    $query_credit = $CI->db->get();
    $result_credit = $query_credit->row();
    $total_credit = isset($result_credit->credit) ? $result_credit->credit : 0;

    // Sum of 'debit'
    $CI->db->select_sum('debit');
    $CI->db->from('coupons');
    $CI->db->where('Coupon_code', $code);
    $query_debit = $CI->db->get();
    $result_debit = $query_debit->row();
    $total_debit = isset($result_debit->debit) ? $result_debit->debit : 0;

    // Return balance
    return $total_credit - $total_debit;
}
