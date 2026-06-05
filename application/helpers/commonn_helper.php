<?php
defined('BASEPATH') or exit('No direct script access allowed');
function getUserDetailsById($getU_id){
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('reg_table');     
        $CI->db->where('id',$getU_id);      
        $query=$CI->db->get();      
        return  $query->row();    
    }
    function getUserDetailsByspon_Id($spo_id){
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('reg_table');     
    $CI->db->where('user_id',$spo_id);      
    $query=$CI->db->get();      
    return  $query->row();    
}
    function getsposerd($spoid)
{
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('reg_table');     
    $CI->db->where('user_id',$spoid);      
    $query=$CI->db->get();      
    return  $query->row();  
}

if (!function_exists('sssum_ttl_coupon')) {
    function sssum_ttl_coupon($user_id)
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
    //withdrawal Request Cancel
    function  rejects_credit_non_working($userid)
    {
        
         $CI =& get_instance();
    
    // Select the sum of 'credit' from 'direct_wallet'
    $CI->db->select_sum('credit');
    $CI->db->from('ax_tbl_nonworking');
    
    // Apply conditions
    $CI->db->where('registeruser_id', $userid);
    $CI->db->where('wstatus !=', 'withdrawal Request Cancel');
    
    // Execute the query
    $query = $CI->db->get();
    
    // Fetch the result
    $result = $query->row();
    
    // Return the sum or 0 if no data found
    return ($result && isset($result->credit)) ? $result->credit : 0;

    }
    function is_nominee($userid)
    {
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('ax_nominee');        
        $CI->db->where('user_id', $userid);     
        $query=$CI->db->get();      
        return  $query->row();
    }
    function  gettopopsum($userid)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(topup_amt) AS total_topup');  
        $CI->db->from('ax_tbl_topup');     
        $CI->db->where('registeruser_id',$userid);      
        $query=$CI->db->get();      
        //return  
        $total_total_topop=$query->row()->total_topup;
        if(!empty($total_total_topop))
        {
            $ttl_topup=$total_total_topop;
        }else
        {
             $ttl_topup=0.00;
        }
       
        return $ttl_topup;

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
    function withdrawal_sum_all($iduser)
{
        $CI =& get_instance();      
        $CI->load->database(); 
        $CI->db->select('SUM(request_amt) AS Mywithdral');    
        $CI->db->from('ax_tbl_request');       
        $CI->db->where('registeruser_id',$iduser);
        $CI->db->where('request_status','1');                
        $query=$CI->db->get();      
        //return  
        $mywidth=$query->row()->Mywithdral;
       
        if($mywidth !="")
        {
            return $mywidth;
        }   
        else{
            return "0.00";   
        }   
        
}
    function top_Date_get($user_id)
    { 
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('ax_tbl_topup');
        $CI->db->where('registeruser_id', $user_id);
        $CI->db->order_by('id', 'ASC');
        $CI->db->limit(1);    
        $query=$CI->db->get();      
        return  $query->row();
    }
    function get_topup_row_count($iddd, $poll)
    {
        // Get CodeIgniter instance
        $CI =& get_instance();
        $CI->load->database(); // Load DB if not already loaded

        // Run DB query
        $CI->db->where('id >', $iddd);
        $CI->db->where('pool_no', $poll);
        $query = $CI->db->get('ax_tbl_topup');
        
        return $query->num_rows(); // Return row count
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
function my_last_topup($userid)
{
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('ax_tbl_topup');
        $CI->db->where('registeruser_id', $userid);
        $CI->db->order_by('id', 'DESC');
        $CI->db->limit(1);    
        $query=$CI->db->get();      
        return  $query->row();
}
function Last_top_Details_po_up($top_upId)
    { 
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('ax_tbl_topup');
        $CI->db->where('id', $top_upId);
        $CI->db->order_by('id', 'DESC');
        $CI->db->limit(1);    
        $query=$CI->db->get();      
        return  $query->row();
    }
      function  getfunds_non_working($userid)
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
        function  getfunds_debit_non_working($userid)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(debit) AS total_debit');  
        $CI->db->from('ax_tbl_nonworking');        
        $CI->db->where('registeruser_id',$userid);      
        $query=$CI->db->get();      
        //return  
        $debit_nwk=$query->row()->total_debit;
        if($debit_nwk !="")
        {
            return $debit_nwk;
        }   
        else{
            return "0.00";   
        }

    }
    function  getfunds_credit_non_working($userid)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(credit) AS total_credit');  
        $CI->db->from('ax_tbl_nonworking');        
        $CI->db->where('registeruser_id',$userid);      
        $query=$CI->db->get();   
        $credi_nwk=$query->row()->total_credit;

          if($credi_nwk !="")
        {
            return $credi_nwk;
        }   
        else{
            return "0.00";   
        }

    }
    function get_my_last_widthrawl_d($user_id)
    {
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('ax_tbl_request');
        $CI->db->where('registeruser_id', $user_id);
        $CI->db->order_by('id', 'DESC');
        $CI->db->limit(1);    
        $query=$CI->db->get();      
        return  $query->row(); 
    }
    function get_royalty_percent_by_rank($rank_id) {
    // Get the CI instance to access the database
    $CI =& get_instance();
    
    // Load the database if not already loaded
    $CI->load->database();
    
    // Query the ax_tbl_royalti_percent table to get the percentage value for the given rank
    $CI->db->select('perce_nt'); // Selecting the percentage value
    $CI->db->from('ax_tbl_royalti_percent'); // From the ax_tbl_royalti_percent table
    $CI->db->where('id', $rank_id); // Matching the rank with the parameter
    
    // Execute the query
    $query = $CI->db->get();
    
    // Check if a row is found
    if ($query->num_rows() > 0) {
        // Return the percentage value
        return $query->row()->perce_nt;
    } else {
        // If no match found, return null
        return null;
    }

}
function Lastest_nesw()
    { 
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('latset_news');
        $CI->db->order_by('id', 'DESC');
        $CI->db->limit(1);    
        $query=$CI->db->get();      
        return  $query->row();
    }

    function check_user_video_exists($user_id) {
    // Get the CI instance to use the database
    $CI =& get_instance();
    date_default_timezone_set('Asia/Kolkata');
     $today = date('Y-m-d');
    // Check if the pair exists in the video table
    $CI->db->where('user_id', $user_id);
    //$CI->db->where('video_id', $video_id);
    $CI->db->where('DATE(created_at)', $today);
    $query = $CI->db->get('video_watch_times');  // Assuming the table is named 'video'

    // Return true if the row exists, else false
    return $query->num_rows() > 0;
}

function fetch_rank_by_id($id)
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
function count_rows_by_wallet_status($registeruser_id)
{
    $wstatus='ads';
    // Get the instance of the CI class
    $CI =& get_instance();

    // Load the database library
    $CI->load->database();

    // Query to count rows based on wstatus and registeruser_id
    $CI->db->where('wstatus', $wstatus);
    $CI->db->where('registeruser_id', $registeruser_id);
    $query = $CI->db->get('ax_tbl_nonworking');

    // Return the number of rows found, or 0 if no rows are found
    return $query->num_rows() > 0 ? $query->num_rows() : 0;
}
function count_rows_by_status($registeruser_id)
{
    // Get the instance of the CI class
    $CI =& get_instance();

    // Load the database library
    $CI->load->database();

    // Query to count rows based on wstatus and registeruser_id
    $CI->db->where('user_id', $registeruser_id);
    $query = $CI->db->get('video_watch_times');

    // Return the number of rows found, or 0 if no rows are found
    return $query->num_rows() > 0 ? $query->num_rows() : 0;
}
function get_user_balance($userid)
{
    // Get the CodeIgniter instance
    $CI =& get_instance();

    // Perform the query to sum the debit and credit amounts
    $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');
    $CI->db->from('ax_tbl_nonworking');
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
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
function get_amount_wid($table, $Userr_id)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');  
        $CI->db->from($table);        
        $CI->db->where('registeruser_id',$Userr_id);      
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
function get_user_balance_w($userid)
{
    // Get the CodeIgniter instance
    $CI =& get_instance();

    // Perform the query to sum the debit and credit amounts
    $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');
    $CI->db->from('direct_wallet');
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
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

function get_topup_date($userid)
{
    // Get the CI instance
    $CI =& get_instance();

    // Perform the query to get the topupdate for the given user ID
    $CI->db->select('topupdate');
    $CI->db->from('ax_tbl_topup');
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
    if ($query->num_rows() > 0) {
        // Return the topupdate value
        return $query->row();
    } else {
        // If no rows are found, return NULL
        return NULL;
    }
    
}
function get_topup_date_last($userid)
{
    $CI =& get_instance();

    // Perform the query to get the topupdate for the given user ID, ordered by 'id' DESC and limit to 1 row
    $CI->db->select('topupdate');
    $CI->db->from('ax_tbl_topup');
    $CI->db->where('registeruser_id', $userid);
    $CI->db->order_by('id', 'DESC');  // Order by id in descending order
    $CI->db->limit(1);  // Limit to 1 result (the last row)

    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
    if ($query->num_rows() > 0) {
        // Return the topupdate value from the last row
        return $query->row();
    } else {
        // If no rows are found, return NULL
        return NULL;
    }
}
function get_topup_dateet($userid)
{
    // Get the CI instance
    $CI =& get_instance();

    // Perform the query to get the topupdate for the given user ID
    $CI->db->select('topupdate');
    $CI->db->from('ax_tbl_topup');
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
    if ($query->num_rows() > 0) {
        // Return the topupdate value directly as a string
        return $query->row()->topupdate; // Fetch the topupdate field as a string
    } else {
        // If no rows are found, return NULL
        return NULL;
    }
}

function getpackdetalss($packval)
    {
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('ax_tbl_pack');       
        $CI->db->where('id',$packval);     
        $query=$CI->db->get();      
        return  $query->row();   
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
    function get_topup_dateby_type($userid, $type_pack)
{
    // Get the CI instance
    $CI =& get_instance();

    // Perform the query to get the topupdate for the given user ID
    $CI->db->select('topupdate');
    $CI->db->from('ax_tbl_topup');
    $CI->db->where('registeruser_id', $userid);
    $CI->db->where('pack_type', $type_pack);
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
    if ($query->num_rows() > 0) {
        // Return the topupdate value
        return $query->row()->topupdate;
    } else {
        // If no rows are found, return NULL
        return NULL;
    }
    
}
function get_Type_of_pack($userid, $type_pack)
{
   $CI =& get_instance();

    // Perform the query to count the number of rows for the given user ID and pack type
    $CI->db->from('ax_tbl_topup');
    $CI->db->where('registeruser_id', $userid);
    $CI->db->where('pack_type', $type_pack);
    
    // Execute the query and get the number of rows
    $query = $CI->db->get();

    // Return the number of rows
    return $query->num_rows();
}
    function qualified_get($user_id)
    { 
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('fastest_incomee_wallet');
        $CI->db->where('registeruser_id', $user_id); 
        $query=$CI->db->get();      
        return  $query->row();
    }
    function my3xgetincome($user_id)
    {
          $CI =& get_instance($user_id);
    
    // Sum for 'ax_tbl_nonworking' table
    $CI->db->select_sum('credit');
    $CI->db->from('ax_tbl_nonworking');
    $CI->db->where('registeruser_id', $user_id);
    $CI->db->where('wstatus!=', 'Reward Income');
    $CI->db->where('wstatus!=', 'FASTEST REWARDS');
    $CI->db->where('wstatus!=', 'withdrawal Request Cancel');
    $query_nonworking = $CI->db->get();
    
    // Fetch the result for nonworking
    $result_nonworking = $query_nonworking->row();
    $amt_sum_nonworking = ($result_nonworking && isset($result_nonworking->credit)) ? $result_nonworking->credit : 0;

    // Sum for 'direct_wallet' table
    $CI->db->select_sum('credit');
    $CI->db->from('direct_wallet');
    $CI->db->where('registeruser_id', $user_id);
    $CI->db->where('wstatus!=', 'Reward Income');
    $CI->db->where('wstatus!=', 'FASTEST REWARDS');
    $CI->db->where('wstatus!=', 'withdrawal Request Cancel');
    $query_working = $CI->db->get();
    
    // Fetch the result for working
    $result_working = $query_working->row();
    $amt_sum_working = ($result_working && isset($result_working->credit)) ? $result_working->credit : 0;

    // Return the total sum from both tables
    return $amt_sum_nonworking + $amt_sum_working;
    }
    function myttlgetincome($user_id)
    {
          $CI =& get_instance($user_id);
    
    // Sum for 'ax_tbl_nonworking' table
    $CI->db->select_sum('credit');
    $CI->db->from('ax_tbl_nonworking');
    $CI->db->where('registeruser_id', $user_id);

    $CI->db->where('wstatus!=', 'withdrawal Request Cancel');
    $query_nonworking = $CI->db->get();
    
    // Fetch the result for nonworking
    $result_nonworking = $query_nonworking->row();
    $amt_sum_nonworking = ($result_nonworking && isset($result_nonworking->credit)) ? $result_nonworking->credit : 0;

    // Sum for 'direct_wallet' table
    $CI->db->select_sum('credit');
    $CI->db->from('direct_wallet');
    $CI->db->where('registeruser_id', $user_id);
    $CI->db->where('wstatus!=', 'withdrawal Request Cancel');
    $query_working = $CI->db->get();
    
    // Fetch the result for working
    $result_working = $query_working->row();
    $amt_sum_working = ($result_working && isset($result_working->credit)) ? $result_working->credit : 0;

    // Return the total sum from both tables
    return $amt_sum_nonworking + $amt_sum_working;
    }
   function get_all_income_valactivation($user_id)
{
    $CI =& get_instance();
    
    // Select the sum of 'credit' from 'direct_wallet'
    $CI->db->select_sum('credit');
    $CI->db->from('direct_wallet');
    
    // Apply conditions
    $CI->db->where('registeruser_id', $user_id);
    $CI->db->where('wstatus !=', 'withdrawal Request Cancel');
    
    // Execute the query
    $query = $CI->db->get();
    
    // Fetch the result
    $result = $query->row();
    
    // Return the sum or 0 if no data found
    return ($result && isset($result->credit)) ? $result->credit : 0;
}
function get_width_income_success($user_id)
{
    // Get the CI instance to access database methods
    $CI =& get_instance();
    
    // Select the sum of 'request_amt' from 'ax_tbl_request'
    $CI->db->select_sum('request_amt');
    $CI->db->from('ax_tbl_request');
    
    // Apply conditions: user ID, request status = 1, wallet name = 'Working'
    $CI->db->where('registeruser_id', $user_id);
    $CI->db->where('request_status !=', 0);
    $CI->db->where('wallet_namew', 'Working Wallet');
    
    // Execute the query
    $query = $CI->db->get();
    
    // Fetch the result as a single row
    $result = $query->row();
    
    // Return the sum of 'request_amt' or 0 if no data found
    return ($result && isset($result->request_amt)) ? $result->request_amt : 0;
}
function old_adsimcomesm($node_id, $tradein, $table) 
    {
        // Get the CI instance
        $CI =& get_instance();

        // Select the sum of the 'credit' column
        $CI->db->select_sum('credit');
        $CI->db->from($table);
        $CI->db->where('registeruser_id', $node_id);
        $CI->db->where('wstatus', $tradein);

        // Execute the query
        $query = $CI->db->get();

        // Fetch the result as a single row
        $result = $query->row();

        // Return the sum of the 'credit' column, or 0 if no result is found
        return ($result && isset($result->credit)) ? (float)$result->credit : 0;
    }
    function get_mywamt_inactiva($user_id)
    {
           $CI =& get_instance();
    
    // Select the sum of 'credit' from 'direct_wallet'
    $CI->db->select_sum('debit');
    $CI->db->from('direct_wallet');
    
    // Apply conditions
    $CI->db->where('registeruser_id', $user_id);
    $CI->db->where('wstatus', 'Self Transfer With');
    
    // Execute the query
    $query = $CI->db->get();
    
    // Fetch the result
    $result = $query->row();
    
    // Return the sum or 0 if no data found
    return ($result && isset($result->debit)) ? $result->debit : 0;
    }
    function get_max_credit($node_id) {
        $CI =& get_instance(); // Get CI instance
        $CI->db->select_max('credit');
        $CI->db->where('registeruser_id', $node_id);
        $query = $CI->db->get('roi_wallet');

        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->credit ?? 0.00; // Just in case 'credit' is NULL
        } else {
            return 0.00;
        }
    }
    function get_mycoupon_bycode($user_id, $code)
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
function get_royalty_name_by_rank($rank_id) {
    // Get the CI instance to access the database
    $CI =& get_instance();
    
    // Load the database if not already loaded
    $CI->load->database();
    
    // Query the ax_tbl_royalti_percent table to get the percentage value for the given rank
    $CI->db->select('rank'); // Selecting the percentage value
    $CI->db->from('ax_tbl_royalti_percent'); // From the ax_tbl_royalti_percent table
    $CI->db->where('id', $rank_id); // Matching the rank with the parameter
    
    // Execute the query
    $query = $CI->db->get();
    
    // Check if a row is found
    if ($query->num_rows() > 0) {
        // Return the percentage value
        return $query->row()->rank;
    } else {
        // If no match found, return null
        return null;
    }

}
 function  purchase_ttl($userid)
    {
        
         $CI =& get_instance();
    
    // Select the sum of 'credit' from 'direct_wallet'
    $CI->db->select_sum('amt');
    $CI->db->from('ax_tbl_prchage');
    
    // Apply conditions
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query
    $query = $CI->db->get();
    
    // Fetch the result
    $result = $query->row();
    
    // Return the sum or 0 if no data found
    return ($result && isset($result->amt)) ? $result->amt : 0;

    }
    function ggget_mycoupon_bycode($user_id, $code)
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




    function advertisement_income($user_id)
    {
        $CI =& get_instance();
        $CI->load->database();

        $CI->db->select_sum('credit');
        //$CI->db->select_sum('debit');
        $CI->db->from('ax_tbl_apv_wallet');
        $CI->db->where('registeruser_id', $user_id);
        $query = $CI->db->get();

        $result = $query->row();

        $credit = isset($result->credit) ? $result->credit : 0;
        return $credit;
        //$debit = isset($result->debit) ? $result->debit : 0;

        //return $credit - $debit;
    }
    function binary_incomem($user_id)
    {
        $CI =& get_instance();
        $CI->load->database();

        $CI->db->select_sum('credit');
        //$CI->db->select_sum('debit');
        $CI->db->from('pv_wallet');
        $CI->db->where('registeruser_id', $user_id);
        $query = $CI->db->get();

        $result = $query->row();

        $credit = isset($result->credit) ? $result->credit : 0;
        return $credit;
        //$debit = isset($result->debit) ? $result->debit : 0;

        //return $credit - $debit;
    }
    function advertisement_re_income($user_id)
    {
        $CI =& get_instance();
        $CI->load->database();

        $CI->db->select_sum('credit');
        //$CI->db->select_sum('debit');
        $CI->db->from('direct_wallet');
        $CI->db->where('registeruser_id', $user_id);
        $CI->db->where('wstatus', 'Advertisement Re-Purchase Income');
        $query = $CI->db->get();

        $result = $query->row();

        $credit = isset($result->credit) ? $result->credit : 0;
        return $credit;
        //$debit = isset($result->debit) ? $result->debit : 0;

        //return $credit - $debit;
    }
    function advertisement_bn_income($user_id)
    {
        $CI =& get_instance();
        $CI->load->database();

        $CI->db->select_sum('credit');
        //$CI->db->select_sum('debit');
        $CI->db->from('rpv_wallet');
        $CI->db->where('registeruser_id', $user_id);
        // $CI->db->where('wstatus','Advertisement Re-Purchase Income');
        $query = $CI->db->get();

        $result = $query->row();

        $credit = isset($result->credit) ? $result->credit : 0;
        return $credit;
        //$debit = isset($result->debit) ? $result->debit : 0;

        //return $credit - $debit;
    }

function nonincome_income($user_id, $status)
    {
        $CI =& get_instance();
        $CI->load->database();

        $CI->db->select_sum('credit');
        //$CI->db->select_sum('debit');
        $CI->db->from('ax_tbl_nonworking');
        $CI->db->where('registeruser_id', $user_id);
        $CI->db->where('wstatus', $status);
        $query = $CI->db->get();

        $result = $query->row();

        $credit = isset($result->credit) ? $result->credit : 0;
        return $credit;
        //$debit = isset($result->debit) ? $result->debit : 0;

        //return $credit - $debit;
    }
    function get_user_balance_activation($userid)
{
    // Get the CodeIgniter instance
    $CI =& get_instance();

    // Perform the query to sum the debit and credit amounts
    $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');
    $CI->db->from('ax_tbl_wallet_fund');
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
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
function get_user_balance_ad_puchase($userid)
{
    // Get the CodeIgniter instance
    $CI =& get_instance();

    // Perform the query to sum the debit and credit amounts
    $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');
    $CI->db->from('ax_tbl_apv_wallet');
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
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
function get_user_creditt_puchase($userid)
{
    // Get the CodeIgniter instance
    $CI =& get_instance();

    // Perform the query to sum the debit and credit amounts
    $CI->db->select('SUM(credit) AS total_credit');
    $CI->db->from('ax_tbl_apv_wallet');
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
    if ($query->num_rows() > 0) {
        // Fetch the result
        $result = $query->row();

        // Calculate the balance: total_credit - total_debit
        $creditt = (float)$result->total_credit;

        // Return the balance, formatted to 2 decimal places
        return number_format($creditt, 2, '.', '');
    } else {
        // If no rows found, return 0 balance formatted to 2 decimal places
        return number_format(0, 2, '.', '');
    }
}
function get_user_debit_puchase($userid)
{
    // Get the CodeIgniter instance
    $CI =& get_instance();

    // Perform the query to sum the debit and credit amounts
    $CI->db->select('SUM(debit) AS total_debit');
    $CI->db->from('ax_tbl_apv_wallet');
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
    if ($query->num_rows() > 0) {
        // Fetch the result
        $result = $query->row();

        // Calculate the balance: total_credit - total_debit
        $debitt = (float)$result->total_debit;

        // Return the balance, formatted to 2 decimal places
        return number_format($debitt, 2, '.', '');
    } else {
        // If no rows found, return 0 balance formatted to 2 decimal places
        return number_format(0, 2, '.', '');
    }
}
//

function get_user_balance_ad_repurchase($userid)
{
    // Get the CodeIgniter instance
    $CI =& get_instance();

    // Perform the query to sum the debit and credit amounts
    $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');
    $CI->db->from('direct_wallet');
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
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
function get_credid_ad_repurchase($userid)
{
    // Get the CodeIgniter instance
    $CI =& get_instance();

    // Perform the query to sum the debit and credit amounts
    $CI->db->select('SUM(credit) AS total_credit');
    $CI->db->from('direct_wallet');
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
    if ($query->num_rows() > 0) {
        // Fetch the result
        $result = $query->row();

        // Calculate the balance: total_credit - total_debit
        $creditt = (float)$result->total_credit;;

        // Return the balance, formatted to 2 decimal places
        return number_format($creditt, 2, '.', '');
    } else {
        // If no rows found, return 0 balance formatted to 2 decimal places
        return number_format(0, 2, '.', '');
    }
}
function get_user_debit_ad_repurchase($userid)
{
    // Get the CodeIgniter instance
    $CI =& get_instance();

    // Perform the query to sum the debit and credit amounts
    $CI->db->select('SUM(debit) AS total_debit');
    $CI->db->from('direct_wallet');
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
    if ($query->num_rows() > 0) {
        // Fetch the result
        $result = $query->row();

        // Calculate the balance: total_credit - total_debit
        $debitt = (float)$result->total_debit;

        // Return the balance, formatted to 2 decimal places
        return number_format($debitt, 2, '.', '');
    } else {
        // If no rows found, return 0 balance formatted to 2 decimal places
        return number_format(0, 2, '.', '');
    }
}
function get_user_with_type_puchase($userid, $type)
{
    // Get the CodeIgniter instance
    $CI =& get_instance();

    // Perform the query to sum the debit and credit amounts
    $CI->db->select('SUM(debit) AS total_debit');
    $CI->db->from('ax_tbl_apv_wallet');
    $CI->db->where('registeruser_id', $userid);
    $CI->db->where('type_income', $type);
    
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
    if ($query->num_rows() > 0) {
        // Fetch the result
        $result = $query->row();

        // Calculate the balance: total_credit - total_debit
        $debitt = (float)$result->total_debit;

        // Return the balance, formatted to 2 decimal places
        return number_format($debitt, 2, '.', '');
    } else {
        // If no rows found, return 0 balance formatted to 2 decimal places
        return number_format(0, 2, '.', '');
    }
}

function get_user_with_type_ad_repurchase($userid, $type)
{
    // Get the CodeIgniter instance
    $CI =& get_instance();

    // Perform the query to sum the debit and credit amounts
    $CI->db->select('SUM(debit) AS total_debit');
    $CI->db->from('direct_wallet');
    $CI->db->where('registeruser_id', $userid);
    $CI->db->where('type_income', $type);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
    if ($query->num_rows() > 0) {
        // Fetch the result
        $result = $query->row();

        // Calculate the balance: total_credit - total_debit
        $debitt = (float)$result->total_debit;

        // Return the balance, formatted to 2 decimal places
        return number_format($debitt, 2, '.', '');
    } else {
        // If no rows found, return 0 balance formatted to 2 decimal places
        return number_format(0, 2, '.', '');
    }
}

function get_my_last_purchage_d($user_id)
    {
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('ax_tbl_purchage_request');
        $CI->db->where('registeruser_id', $user_id);
        $CI->db->order_by('id', 'DESC');
        $CI->db->limit(1);    
        $query=$CI->db->get();      
        return  $query->row(); 
    }
    function  ttlmyreward($userid)
    {
         $CI =& get_instance();
        $CI->load->database(); // Load DB if not already loaded

        // Run DB query
        $CI->db->where('registeruser_id', $userid);
        $query = $CI->db->get('reward_wallet');
        
        return $query->num_rows(); // Return row count
    }

function get_all_purchase($user_id)
{
    $CI =& get_instance();
    
    $CI->db->select_sum('amt');
    $CI->db->from('ax_tbl_prchage');
  
    $CI->db->where('registeruser_id', $user_id);

    $query = $CI->db->get();
  
    $result = $query->row();
    
    return ($result && isset($result->amt)) ? $result->amt : 0;
}

function get_all_discount($user_id)
{
    $CI =& get_instance();

    $CI->db->select_sum('off_value');
    $CI->db->from('ax_tbl_prchage');
    
    $CI->db->where('registeruser_id', $user_id);
   
    $query = $CI->db->get();

    $result = $query->row();

    return ($result && isset($result->off_value)) ? $result->off_value : 0;
}
function get_last_rpv_details($node_id)
{
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('rpv_wallet');     
        $CI->db->where('registeruser_id',$node_id);      
        $query=$CI->db->get();      
        return  $query->row();    
}
function get_last_pv_details($node_id)
{
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('pv_wallet');     
        $CI->db->where('registeruser_id',$node_id);      
        $query=$CI->db->get();      
        return  $query->row();    
}

function get_my_left_node_user_id($user_id)
{
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('reg_table');     
    $CI->db->where('parent_idd', $user_id);    
    $CI->db->where('position', 'left');  
    $query=$CI->db->get();      
    return  $query->row();
}
 function get_my_right_node_user_id($user_id)
{
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('reg_table');     
    $CI->db->where('parent_idd',$user_id);  
    $CI->db->where('position','right');
    $query=$CI->db->get();      
    return  $query->row(); 
}
function gget_my_left_node_user_id($user_id)
{
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('reg_table');     
    $CI->db->where('parent_idd', $user_id);    
    $CI->db->where('actual_position', 'left');  
    $query=$CI->db->get();      
    return  $query->row();
}
 function gget_my_right_node_user_id($user_id)
{
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('reg_table');     
    $CI->db->where('parent_idd',$user_id);  
    $CI->db->where('actual_position','right');
    $query=$CI->db->get();      
    return  $query->row(); 
}
    
function income5x($user_id)
{
    $ttl_earn = 
    advertisement_income($user_id) +
    nonincome_income($user_id, 'Binary Income') +
    advertisement_re_income($user_id) +
    advertisement_bn_income($user_id) +
    nonincome_income($user_id, 'Autopool Income') +
    nonincome_income($user_id, 'Royalty Income');
    return $ttl_earn;
}
function get_peopleafterme($iddd, $poll)
{
    $CI =& get_instance();
    $CI->load->database(); // Just in case DB is not already loaded

    $CI->db->where('id >', $iddd);
    $CI->db->where('pool_no', $poll);
    $query = $CI->db->get('auto_poolpv');
    
    return $query->num_rows(); // Returns the number of users after given ID in same pool
}

function get_stustsvalue_intab($id, $pool)
{
   $CI =& get_instance();
        $CI->load->database(); // Load DB if not already loaded

        // Run DB query
        $CI->db->where('pool_id', $iddd);
        $CI->db->where('pool', $poll);
        $query = $CI->db->get('pool_statuss');
        return $query->num_rows(); // Return row count   
}
function get_value_pooldetialsss($id, $pool)
{
    // Call the upper function
    $nummber = get_peopleafterme($id, $pool);

    // Determine $result based on $number
    if ($nummber < 2) {
        $result = 0;
    } elseif ($nummber < 6) {
        $result = 1;
    } elseif ($nummber < 14) {
        $result = 2;
    } elseif ($nummber < 30) {
        $result = 3;
    } elseif ($nummber < 62) {
        $result = 4;
    } else {
        $result = 5;
    }

    // Output values
    $outputs = [2, 4, 8, 16, 32];

    $a1 = $a2 = $a3 = $a4 = $a5 = 0;

    // Assign values from output array based on result
    if ($result >= 1) $a1 = $outputs[0];
    if ($result >= 2) $a2 = $outputs[1];
    if ($result >= 3) $a3 = $outputs[2];
    if ($result >= 4) $a4 = $outputs[3];
    if ($result >= 5) $a5 = $outputs[4];

    // Fill remaining levels with the difference if not already assigned
    $total_assigned = $a1 + $a2 + $a3 + $a4 + $a5;
    $remaining = $nummber - $total_assigned;

    if ($a1 == 0) $a1 = $remaining;
    elseif ($a2 == 0) $a2 = $remaining;
    elseif ($a3 == 0) $a3 = $remaining;
    elseif ($a4 == 0) $a4 = $remaining;
    elseif ($a5 == 0) $a5 = $remaining;

    return array($a1, $a2, $a3, $a4, $a5);
}
 function get_myv($mydepth)
{
    $remaingvalue = 2;
    $outputs = [2, 4, 8, 16, 32];
    $a1 = $a2 = $a3 = $a4 = $a5 = 0;

    // Assign values based on $mydepth
    for ($i = 0; $i < $mydepth; $i++) {
        ${"a" . ($i + 1)} = $outputs[$i];
    }

    // Replace first 0 with remaining value
    for ($i = 1; $i <= 5; $i++) {
        if (${"a$i"} === 0) {
            ${"a$i"} = $remaingvalue;
            break;
        }
    }

    return array($a1, $a2, $a3, $a4, $a5);
}

// function outopool_velufix($root_id, $target_pool_no)
// {
//    $result = refull_filled_subtree_depth($root_id, $target_pool_no);

//     // // Extract the returned values
//     $depth = $result['depth'];
//     $remaining_node_ids = $result['remaining_nodes'];
//     $remaingvalue=count($remaining_node_ids);
//     if($depth >0)
//     {
//          if($depth >5)
//         {
//             $mydepth=5;
//         }else{
//             $mydepth=$depth;
//         }
//         $outputs = [2, 4, 8, 16, 32];
//             $a1 = $a2 = $a3 = $a4 = $a5 = 0;

//             // Assign values based on $mydepth
//             for ($i = 0; $i < $mydepth; $i++) {
//                 ${"a" . ($i + 1)} = $outputs[$i];
//             }

//             // Replace first 0 with remaining value
//             for ($i = 1; $i <= 5; $i++) {
//                 if (${"a$i"} === 0) {
//                     ${"a$i"} = $remaingvalue;
//                     break;
//                 }
//             }

//          return array($a1, $a2, $a3, $a4, $a5);

//     }else{
//         $a1 = $a2 = $a3 = $a4 = $a5 = 0;
//     }
//     // You now have $depth and $remaining_node_ids as two separate variables
   
// }
function get_value_pooldetials($root_id, $target_pool_no)
{
    $result = tyrefull_filled_subtree_depth($root_id, $target_pool_no);

    // Extract values
    $depth = $result['depth'];
    $remaining_node_ids = $result['remaining_nodes'];
    $remaingvalue = count($remaining_node_ids);

    // Initialize
    $a1 = $a2 = $a3 = $a4 = $a5 = 0;
    $outputs = [2, 4, 8, 16, 32];

    if ($depth > 0) {
        $mydepth = ($depth > 5) ? 5 : $depth;

        // Set outputs for completed levels
        for ($i = 0; $i < $mydepth; $i++) {
            ${"a" . ($i + 1)} = $outputs[$i];
        }

        // Replace first 0 with remaining value
        for ($i = 1; $i <= 5; $i++) {
            if (${"a$i"} === 0) {
                ${"a$i"} = $remaingvalue;
                break;
            }
        }
    }

    return array($a1, $a2, $a3, $a4, $a5);
}

    function tyrefull_filled_subtree_depth($root_id, $target_pool_no)
    {
        $CI =& get_instance();
        $CI->load->database();

        $depth = 0;
        $current_level = [$root_id];
        $remaining_node_ids = [];

        while (!empty($current_level)) {
            $expected_nodes = pow(2, $depth);
            $next_level = [];

            foreach ($current_level as $node_id) {
                $CI->db->where('parent_id', $node_id);
                $children = $CI->db->get('auto_poolpv')->result_array();

                foreach ($children as $child) {
                    $next_level[] = $child;
                }
            }

            if (count($next_level) != pow(2, $depth + 1)) {
                foreach ($next_level as $child) {
                    if ($child['pool_no'] == $target_pool_no) {
                        $remaining_node_ids[] = $child['id'];
                    }
                }
                break;
            }

            foreach ($next_level as $child) {
                if ($child['pool_no'] != $target_pool_no) {
                    foreach ($next_level as $c) {
                        if ($c['pool_no'] == $target_pool_no) {
                            $remaining_node_ids[] = $c['id'];
                        }
                    }
                    return [
                        'depth' => $depth,
                        'remaining_nodes' => $remaining_node_ids
                    ];
                }
            }

            $depth++;
            $current_level = array_column($next_level, 'id');
        }

        return [
            'depth' => $depth,
            'remaining_nodes' => $remaining_node_ids
        ];
    }







