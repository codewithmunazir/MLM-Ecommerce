<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Admin extends CI_Controller {
    public function __construct()
      {
        parent::__construct();
          $this->load->helper('admi_commonn_helper');
          $this->load->library('form_validation');
          $this->load->model('Admin_model');
            $this->load->helper('file');
          $this->load->library('session');

          if( ! $this->session->userdata('adminid') )
          {
            return redirect(base_url());
          }
         date_default_timezone_set('Asia/Kolkata');   
      
      }
    

    public function index()
    {
      //0echo "admin home";
      $data=array();
      $data['tittle']="Admin -Dashboard ";
      $data['total_withdrawal']=$this->Admin_model->total_Count_withdrawl();
      $data['ttwitdh_apprved']=$this->Admin_model->tt_approved_widrra();


      $data['total_advertise']=$this->Admin_model->ttladvertiesment_income();
      $data['binary_level_incom']=$this->Admin_model->Tt_binary_income();
      $data['repurache_advertise_income']=$this->Admin_model->reprchase_advertise();
      $data['re_puchage_bp']=$this->Admin_model->Tt_re_binary_income();
      $data['auto_pool']=$this->Admin_model->Tt_autopool_income();
      $data['royalty_income']=$this->Admin_model->Tt_royalti_income();
      $data['reward_award']=$this->Admin_model->Tt_rewardaward();  
      
      $data['royal_ammount']=$this->Admin_model->get_today_topup_sum();
            
      
      $data['total_salary_incom']=$this->Admin_model->Tt_salary_income();
      $data['adds_fund_bonus']=$this->Admin_model->funds_bonus();
      $data['total_total_active']=$this->Admin_model->Tt_active();
      $data['total_inactive']=$this->Admin_model->Tt_inactive();
      $data['total_bussiness']=$this->Admin_model->tt_Bussiness();
      $data['retopupp']=$this->Admin_model->retop_up_incomesume();
      $data['total_request_amt_success']=admin_get_requestsucess_fund();
      ;
      $data['monthtopup']=$this->Admin_model->gget_this_month_topup_sum();
      $this->load->view('Admin/dashboard',$data);
      
    }
    public function add_vedio_links()
{
  $data=array();
      $data['tittle']="Vedeo links update";
      date_default_timezone_set('Asia/Kolkata');
      
       $last_video = $this->Admin_model->get_last_video();
       $data['video_id'] = $last_video['video_id'];
        $data['link'] = $last_video['link'];
         $data['create_at'] = $last_video['create_at'];
       
      If($_POST)
      {
         $video_link = $this->input->post('video_link');
        $video_id =$this->input->post('video_id');
        if(!empty($video_link) && !empty($video_id))
          {
       
        $data =array(
          'video_id'=>$video_id,
          'link' => $video_link,
          'create_at'=>date('Y-m-d H:i:s')
        );
       $cretn =$this->Admin_model->add_video($data);
        
      
        if($cretn)
        {
           $this->session->set_flashdata('msg_success','Insert Vedeo  successfully');
             $this->session->set_flashdata('msg_class','alert-success'); 
             redirect('add-video-link'); 
        }
        else{
          $this->session->set_flashdata('msg_invalid','Sorry Vedeo does Not inserted');
             $this->session->set_flashdata('msg_class','alert-danger'); 
             redirect('add-video-link'); 
          
        }
      }
      else{
        // validation
        $this->session->set_flashdata('msg_invalid','Sorry Vedeo does Not inserted Link is not valid');
             $this->session->set_flashdata('msg_class','alert-danger'); 
             redirect('add-video-link'); 
      }
      
      }
      else{
        $this->load->view('Admin/add_vedeo', $data);
      }
}
    public function know_ip()
    {
      echo 'Server IP Address: ' . $_SERVER['SERVER_ADDR'];
    }
    public function action_Selected()
    {            
       $ids = $this->input->post('ids');
        // Check if any IDs are selected
        if (!empty($ids)) {
         foreach ($ids as $value_id) {
              $id=$value_id;
              $id_req=$value_id;
              $Wital_details_d=withdrawal_requestdetails($value_id);
              $spo_id=$Wital_details_d->registeruser_id;
              $detail_user=getUserDetailsByspon_Id($spo_id); 
              $email_req=$detail_user->email;
              $mobile_req=$detail_user->mobile;
              $bank_detils=is_bankAccount($spo_id);
              $name_req=$bank_detils->acc_holder_name;
              $ifsc_req=$bank_detils->ifsc;
              $account_req=$bank_detils->acc_no;
              $amt_inr=$Wital_details_d->inr_amtt;
              $deduct_inr=$Wital_details_d->inr_deduct_amout;
              $amount_req=($amt_inr-$deduct_inr);
    // Replace with your actual values
              $api_url = 'https://grappay.com/api/payout/v2/transfer-now';
                $data = [
                   // 'api_token' => '',
                    'mobile_number' =>$mobile_req,
                    'email' => $email_req,
                    'beneficiary_name' =>$name_req,
                    'ifsc_code' => $ifsc_req,
                    'account_number' =>$account_req,
                    'amount' => $amount_req,  // Specify the amount
                    'channel_id' => '2',
                    'client_id' => $id_req
                ];

                $ch = curl_init($api_url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));  // Use http_build_query for form data

                $response = curl_exec($ch);
                
                if (curl_errno($ch)) {
                    echo 'Error: ' . curl_error($ch);
                }
                else {
        $response_data = json_decode($response, true); // Decode the JSON response

        // Check the status
        /*
              if ($response_data['status'] === 'success') {
                  $utr = $response_data['utr'];
                  $payid = $response_data['payid'];

      //

                $id=$response_data['payid'];
                $update_withdra = array(
                'request_status' =>1,
                'action_update'=>date('Y-m-d H:i:s'),
                'comment' =>$utr
                );
                $this->Admin_model->update_withdraw_admi($update_withdra ,$id);
                 $withdrawl_detals=withdrawal_requestdetails($id);
                      $tble_name=$withdrawl_detals->hash_id;
                      $req_userid=$withdrawl_detals->registeruser_id;
                      $req_date=$withdrawl_detals->request_date;
                      $update_wallete= array('wstatus' =>"withdrawal Request success" );
                      $reupdate=$this->Admin_model->update_wallete_add($update_wallete, $req_userid, $req_date, $tble_name);
                  
                //echo "Transaction successful! UTR: $utr, PayID: $payid";
              } else {
                    $msgg=$response_data['message'];
                     $update_withdra = array(
                    'request_status' =>0,
                    'action_update'=>date('Y-m-d H:i:s'),
                    'comment' =>$msgg
                    );
                    $this->Admin_model->update_withdraw_admi($update_withdra ,$id);
                      $withdrawl_detals=withdrawal_requestdetails($id);
                     $tblename=$withdrawl_detals->hash_id;
                          $tedd=$withdrawl_detals->eth_add;
                            $returcredititfrommain = array(
                                                'registeruser_id'=>$withdrawl_detals->registeruser_id, 
                                                'credit'=>$withdrawl_detals->request_amt, 
                                                'wdate'=>date('Y-m-d H:i:s'), 
                                                'wstatus'=>"withdrawal Request Cancel",  
                                                'withdra_method'=>$tedd
                                              );     
                             $this->Admin_model->creditdiffwalleyte($returcredititfrommain ,$tblename);
                         // if($restt)
                         // {
                         //  echo "Transaction failed: " . $response_data['message'];
                         // }
                         // else{
                         //  echo "Transaction failed: note update  " . $response_data['message'];
                         // }
                 //   echo "Transaction failed: " . $response_data['message'];
                  }
                  */
    }

    curl_close($ch);
//last foreach loop 
         }//end forech

redirect('withdrawal-request_admin');
        }else{

    $this->session->set_flashdata('msg_success','<strong>Please select  </strong> any row.');
                     $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');
redirect('withdrawal-request_admin');
        }


    }// end function
    public function transfer_now() {
      /*
           $api_token = 'Q8X1q75Pmk3DpLW45dXa174LGHb0mmQ2eSWwPUwrwovdyyYKt0zV8VKOEKD0';
        $mobile_number = '9675524853';
        $email = 'codewithmunazir@gmail.com';
        $beneficiary_name = 'MUNAZIR KHAN';
        $ifsc_code = 'PUNB0601000';
        $account_number = '6010001500230352';
        $amount = '10';
        $channel_id = '2';
        $client_id = '12';
      */
      $api_url = 'https://grappay.com/api/payout/v2/transfer-now';
      
      // Replace with your actual values
      $data = [
      //    'api_token' => '',
          'mobile_number' => '9675524853',
          'email' => 'codewithmunazir@gmail.com ',
          'beneficiary_name' => 'MUNAZIR KHAN',
          'ifsc_code' => 'PUNB0601000',
          'account_number' => '6010001500230352',
          'amount' => '100',  // Specify the amount
          'channel_id' => '2',
          'client_id' => '111'
      ];
  
      $ch = curl_init($api_url);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));  // Use http_build_query for form data
  
      $response = curl_exec($ch);
      if (curl_errno($ch)) {
          echo 'Error: ' . curl_error($ch);
      } else {
          $response_data = json_decode($response, true); // Decode the JSON response
  
          // Check the status
          if ($response_data['status'] === 'success') {
              $utr = $response_data['utr'];
              $payid = $response_data['payid'];
              echo "Transaction successful! UTR: $utr, PayID: $payid";
          } else {
              echo "Transaction failed: " . $response_data['message'];
          }
      }
  
      curl_close($ch);
  }
 public function developp() {
    

    redirect('admin/help_history'); // Redirect as appropriate
}
public function check_manager_exists() {
    $manager_id = $this->input->post('manager_id');
    $exists = $this->Admin_model->manager_exists($manager_id);

    echo json_encode(['exists' => $exists]);
}
  public function our_alluser(){

     $data=array();
      $data['tittle']="Our All Users";
      $data['manager_user_id']=$this->Admin_model->get_all_Users();
      if($_POST)
      {
        $manager_id = $this->input->post('manager_id');
        $selected_ids = $this->input->post('selected_ids'); // e.g., "VMK567118,VMK211144,VMK643333"
        $ids_array = explode(',', $selected_ids); // Convert to array

        if (!empty($manager_id) && !empty($ids_array)) {
            $update_data = array(
                'manager_id' => $manager_id
            );

            // Call model to update users
            $updated = $this->Admin_model->update_user_manage($update_data, $ids_array);

            if ($updated) {
                $this->session->set_flashdata('msg_success', 'Manager ID updated for selected users.');
                $this->session->set_flashdata('msg_class', 'alert-success');
            } else {
                $this->session->set_flashdata('msg_success', 'Update failed.');
                $this->session->set_flashdata('msg_class', 'alert-danger');
            }
        } else {
            $this->session->set_flashdata('msg_success', 'Manager ID or selected users missing.');
            $this->session->set_flashdata('msg_class', 'alert-warning');
        }
        redirect('assign-users'); //
      }else{
         $this->load->view('Admin/create_tag_manager',$data);
      }
     
  }
    public function our_users()
    {
      $data=array();
      $data['tittle']="Our All Users";
      $data['allUsers']=$this->Admin_model->get_all_Users();
      $this->load->view('Admin/our_all_users',$data);
    }
      public function our_usersd()
  {
      $data=array();
      $data['tittle']="Our All Users";
      //$data['allUsers']=$this->Admin_model->get_all_Users();
      $this->load->view('Admin/our_all_userss',$data);
  }
public function fetch_data_register_data()
{
    $user_id = $this->input->post('user_id');
    $limit = 20; // Records per page
    $page = $this->input->post('page') ? $this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // Apply search filter if the user_id filter is set
    if (!empty($user_id)) {
        $this->db->group_start(); // Start a group of conditions
        $this->db->like('user_id', $user_id);
        $this->db->or_like('sponserd_id', $user_id);
        $this->db->or_like('fullname', $user_id);
        $this->db->or_like('mobile', $user_id);
        $this->db->or_like('email', $user_id);
        $this->db->or_like('password', $user_id);
        $this->db->or_like('txn_password', $user_id);
        $this->db->or_like('manager_id', $user_id);
        $this->db->group_end(); // End the group of conditions
    }

    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);

    $query = $this->db->get('reg_table');
    $data['records'] = $query->result_array();

    // Fetch custom fields using helper functions
    foreach ($data['records'] as &$record) {
        //$user_id = $record['user_id'];
        // $record['send_provider_amount'] = Sum_all_top_user($record['user_id']);
        // $record['my_commit_requestt'] = my_commite_request($record['user_id']);
        // $record['take_amount_committty'] = get_take_amout_comiit($record['user_id']);
        // $record['all_getrequest_withdraw'] = all_get_requsstt_widh($record['user_id']);
      $record['sumtopup'] = Sum_all_top_user($record['user_id']);
        $record['tiopopdate'] = isuserTopupdate($record['user_id']);
        $record['take_amount_committty'] =user_main_funds($record['user_id']);
        $record['all_getrequest_withdraw'] = myttlgetincome($record['user_id']);
    }

    // Get the total number of records for pagination
    $this->db->from('reg_table');
    if (!empty($user_id)) {
        $this->db->group_start(); // Start a group of conditions for total count
        $this->db->like('user_id', $user_id);
        $this->db->or_like('sponserd_id', $user_id);
        $this->db->or_like('fullname', $user_id);
        $this->db->or_like('mobile', $user_id);
        $this->db->or_like('email', $user_id);
        $this->db->or_like('password', $user_id);
        $this->db->or_like('txn_password', $user_id);
        $this->db->or_like('manager_id', $user_id);
        $this->db->group_end(); // End the group of conditions
    }
    $data['total_records'] = $this->db->count_all_results();

    echo json_encode($data);
}
public function fetch_mylinkdata_register_data()
{
    $this->load->helper('security');

    $user_id = xss_clean($this->input->post('user_id'));
    $page = (int) $this->input->post('page') ?: 1;
    $limit = 100;
    $offset = ($page - 1) * $limit;

    // Main query
    if (!empty($user_id)) {
        $this->db->group_start()
            ->like('user_id', $user_id)
            ->or_like('sponserd_id', $user_id)
            ->or_like('fullname', $user_id)
            ->or_like('mobile', $user_id)
            ->or_like('email', $user_id)
            ->group_end();
    }

    // Only where manager_id is NULL or empty
     $this->db->where('manager_id', '');
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get('reg_table');

    $data['records'] = $query->result_array();

    // Count total records
    $this->db->from('reg_table');
    if (!empty($user_id)) {
        $this->db->group_start()
            ->like('user_id', $user_id)
            ->or_like('sponserd_id', $user_id)
            ->or_like('fullname', $user_id)
            ->or_like('mobile', $user_id)
            ->or_like('email', $user_id)
            ->group_end();
    }

    // Apply the same filter to count query
    
     $this->db->where('manager_id', '');
    $data['total_records'] = $this->db->count_all_results();

    echo json_encode($data);
}




    public function all_list_rank()
    {
      $data=array();
      $data['tittle']="All Silver User";
        $data['silveru_ljisst']=$this->Admin_model->get_all_rank_userr(); 
      
    $this->load->view('Admin/rank_listt',$data);
     
    }
    public function silver_list()
    {
      $data=array();
      $data['tittle']="All Silver User";
        $data['silveru_lisst']=$this->Admin_model->get_siver_userr(); 
      $this->load->view('Admin/silver_lisst',$data);
     
    }
    public function gold_list()
    {
      $data=array();
      $data['tittle']="All Gold User ";
      $data['goldu_lisst']=$this->Admin_model->get_gold_userr(); 
      $this->load->view('Admin/gold_lisst',$data);
      
    }
    public function diamond_list()
    {
      $data=array();
      $data['tittle']="All diamond user";
      $data['diamon_lisst']=$this->Admin_model->get_diamond_userr(); 
      $this->load->view('Admin/diamond_lisst',$data);
     
    }
    public function crown_list()
    {
      $data=array();
      $data['tittle']="Crown User";
       $data['crowne_lisst']=$this->Admin_model->get_crown_userr(); 
      $this->load->view('Admin/crow_lisst',$data);
     
    }
    public function paradise_list()
    {
      $data=array();
      $data['tittle']="Paradise User";
      $data['paradise_lisst']=$this->Admin_model->get_paradise_userr(); 
      $this->load->view('Admin/paradise_lisst',$data);
     
    }

    public function get_all_funds_wllete_statment()
    {
      $data=array();
      $data['tittle']="All Statement";
      $this->load->view('Admin/all_funds_history',$data);
     
    }
    public function get_all_adds_list()
    {
      $data=array();
      $data['tittle']="All Adss links details";
      $this->load->view('Admin/all_adds_links_history',$data);
     
    }
    public function royalty_percent_list()
    {
      $data=array();
      $data['tittle']="Royalty Percent list";
       $data['royal_percent_all']=$this->Admin_model->show_percent_list();
         if ($_POST) {
          $id=$this->input->post('id');
      $percent_d=$this->input->post('perce_nt');

      $update_percentroyal = array(
          'perce_nt' =>$percent_d
          );
          $resslt=$this->Admin_model->update_roaylt_admi($update_percentroyal, $id);
          if($resslt)
          {
            $this->session->set_flashdata('msg_success',' Updated successfully');
                         $this->session->set_flashdata('msg_class','alert-success'); 
             redirect('royalty-list'); 
          }

         }else{
          $this->load->view('Admin/all_percent_list',$data);
         }
      
    }
    public function update_royalty()
    {
      
    }
public function fetch_all_adds_list()
    {
      //
       $video_id = $this->input->post('video_id');
        $limit = 20; // Records per page
        $page = $this->input->post('page') ? $this->input->post('page') : 1;
        $offset = ($page - 1) * $limit;

        if (!empty($video_id)) {
            $this->db->like('video_id', $video_id); // Use like for partial matching
        }
        //$query=$this->db->where('registeruser_id!=','A12B13');
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit, $offset);

        $query = $this->db->get('videos');
        $data['records'] = $query->result_array();

        // Get the total number of records for pagination
        $this->db->from('videos');
        if (!empty($video_id)) {
            $this->db->like('video_id', $video_id);
        }
        $data['total_records'] = $this->db->count_all_results();

        echo json_encode($data);
      //
      
    }
    public function get_all_non_working_wllete_statment()
    {
      $data=array();
      $data['tittle']="All Statement Non working";
      $this->load->view('Admin/all_non_working_funds_history',$data);
    }
    public function get_all_working_wllete_statment()
    {
      $data=array();
      $data['tittle']="All Statement Advertisement Re-Purchase";
      $this->load->view('Admin/all_working_funds_history',$data);
    }
    public function fetch_data_working()
    {
      //
       $user_id = $this->input->post('user_id');
        $limit = 20; // Records per page
        $page = $this->input->post('page') ? $this->input->post('page') : 1;
        $offset = ($page - 1) * $limit;

        if (!empty($user_id)) {
            $this->db->like('registeruser_id', $user_id); // Use like for partial matching
        }
        //$query=$this->db->where('registeruser_id!=','A12B13');
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit, $offset);

        $query = $this->db->get('direct_wallet');
        $data['records'] = $query->result_array();

        // Get the total number of records for pagination
        $this->db->from('direct_wallet');
        if (!empty($user_id)) {
            $this->db->like('registeruser_id', $user_id);
        }
        $data['total_records'] = $this->db->count_all_results();

        echo json_encode($data);
      //
      
    }
    public function get_reprcahge_binaryy()
    {
       $data=array();
      $data['tittle']="All Statement Binary Re-Purchase";
      $this->load->view('Admin/binary_repuchaging',$data); 
    }
    
    public function fetch_data_get_repucahasebinary()
    {
      //
       $user_id = $this->input->post('user_id');
        $limit = 20; // Records per page
        $page = $this->input->post('page') ? $this->input->post('page') : 1;
        $offset = ($page - 1) * $limit;

        if (!empty($user_id)) {
            $this->db->like('registeruser_id', $user_id); // Use like for partial matching
        }
        //$query=$this->db->where('registeruser_id!=','A12B13');
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit, $offset);

        $query = $this->db->get('rpv_wallet');
        $data['records'] = $query->result_array();

        // Get the total number of records for pagination
        $this->db->from('rpv_wallet');
        if (!empty($user_id)) {
            $this->db->like('registeruser_id', $user_id);
        }
        $data['total_records'] = $this->db->count_all_results();

        echo json_encode($data);
      //
      
    }
    public function fetch_data_non_working()
    {
      //
       $user_id = $this->input->post('user_id');
        $limit = 20; // Records per page
        $page = $this->input->post('page') ? $this->input->post('page') : 1;
        $offset = ($page - 1) * $limit;

        if (!empty($user_id)) {
            $this->db->like('registeruser_id', $user_id); // Use like for partial matching
        }
        //$query=$this->db->where('registeruser_id!=','A12B13');
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit, $offset);

        $query = $this->db->get('ax_tbl_nonworking');
        $data['records'] = $query->result_array();

        // Get the total number of records for pagination
        $this->db->from('ax_tbl_nonworking');
        if (!empty($user_id)) {
            $this->db->like('registeruser_id', $user_id);
        }
        $data['total_records'] = $this->db->count_all_results();

        echo json_encode($data);
      //
      
    }
    public function fetch_data()
    {
      //
       $user_id = $this->input->post('user_id');
        $limit = 20; // Records per page
        $page = $this->input->post('page') ? $this->input->post('page') : 1;
        $offset = ($page - 1) * $limit;

        if (!empty($user_id)) {
            $this->db->like('registeruser_id', $user_id); // Use like for partial matching
        }
        $query=$this->db->where('registeruser_id!=','A12B13');
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit, $offset);

        $query = $this->db->get('ax_tbl_wallet_fund');
        $data['records'] = $query->result_array();

        // Get the total number of records for pagination
        $this->db->from('ax_tbl_wallet_fund');
        if (!empty($user_id)) {
            $this->db->like('registeruser_id', $user_id);
        }
        $data['total_records'] = $this->db->count_all_results();

        echo json_encode($data);
      //
      
    }
    public function update_profile($row)
    {
      $data=array();
      $data['tittle']="update User Details";
      $data['for_this_user_id']=$row;
      //if($_POST) {    }
      $this->load->view('Admin/update_profile', $data);
    }
    public function update_inr_qr()
    {
      $data=array();
      $data['tittle']="update User Details";
   
        $this->load->view('Admin/inr_account',$data);

    }
    public function inrQr()
    {
      $config['upload_path']="./upload/";
        $config['allowed_types']='gif|jpg|png|jpeg|pdf';
        $this->load->library('upload',$config);
		    $this->load->library('upload',$config);
        if($this->upload->do_upload("file")){
        		$filenamee = $this->upload->data();
       			 $dataqr = array(
                    'InrQR' => $filenamee['file_name'],
                    'Upi_id'=> $this->input->post('Upi_id')
        			); 
              $adm_id= $this->session->userdata('adminid');
		          $rdata=$this->Admin_model->insert_qr_inr($dataqr, $adm_id);

              if($rdata)
              {
                //$res=$rdata;			
                $res = array(
                    'success' => 'true',
                    'success_fully'=>'<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Password Change  successfully</strong> !<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button></div>',
                      );
              }
			}
			else{
				$res = array(
					'imag_error'=>'true',
					'imgg_error' => $this->upload->display_errors(),
				);
			//$fileerr=$this->upload->display_errors();
		}
    echo json_encode($res);
	}
  
  public function update_usdt_qr()
  {
    $data=array();
    $data['tittle']="Qr Update USDT";
 
      $this->load->view('Admin/usdt_account',$data); 
  }
  public function usdt_Qr()
  {
    
    $config['upload_path']="./upload/";
    $config['allowed_types']='gif|jpg|png|jpeg|pdf';
    $this->load->library('upload',$config);
    $this->load->library('upload',$config);
    if($this->upload->do_upload("file")){
        $filenamee = $this->upload->data();
          $dataqr = array(
                'Usdt_Qr' => $filenamee['file_name'],
                'Usdt_Address'=> $this->input->post('Usdt_Address')
          ); 
          $adm_id= $this->session->userdata('adminid');
          $rdata=$this->Admin_model->insert_qr_inr($dataqr, $adm_id);

          if($rdata)
          {
            //$res=$rdata;			
            $res = array(
                'success' => 'true',
                'success_fully'=>'<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Password Change  successfully</strong> !<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button></div>',
                  );
          }
  }
  else{
    $res = array(
      'imag_error'=>'true',
      'img_error' => $this->upload->display_errors(),
    );
  //$fileerr=$this->upload->display_errors();
}
echo json_encode($res);

  }
    function update_profi_bank()
    {
        $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('bank_name', 'Bank Name', 'trim|required');
        $this->form_validation->set_rules('acc_holder_name', 'Account Holder', 'trim|required');
        $this->form_validation->set_rules('acc_no', 'Account No', 'trim|required');
        $this->form_validation->set_rules('confirm_acc_no', 'Confirm Account', 'trim|required|matches[acc_no]');
        $this->form_validation->set_rules('ifsc', 'IFSC', 'trim|required');
         if($this->form_validation->run())
          {
            $user_id=$this->input->post('user_id');
            $isbankAcc=is_bankAccount($user_id);
            if(!empty($isbankAcc))
            {
               $banck_data_update= array(
                'usdt_add'=>$this->input->post('usdt'),
                 'bank_name' =>$this->input->post('bank_name'), 
                 'acc_holder_name' =>$this->input->post('acc_holder_name'),
                 'acc_no' =>$this->input->post('acc_no'),
                 'ifsc' =>$this->input->post('ifsc')
               );
             $result=$this->Admin_model->update_bank_profi($user_id, $banck_data_update);
              $re = "Updated";
            }
            else{

             $banck_data_insrt = array(
                 'registeruser_id' =>$user_id, 
                 'p_date' =>date('Y-m-d H:i:s'),  
                 'bank_name' =>$this->input->post('bank_name'), 
                 'acc_holder_name' =>$this->input->post('acc_holder_name'),
                 'acc_no' =>$this->input->post('acc_no'),
                 'ifsc' =>$this->input->post('ifsc')
                 );
             $result=$this->Admin_model->add_bank_profi($banck_data_insrt);
            $re = "Inserted";
             
            }

                if($result)
                {
                  $resu = array(
                    'success' => 'true',
                    'success_fully'=>'<div class="alert alert-success alert-dismissible fade show" role="alert"><strong> Bank Account '.$re.' </strong>successfully !<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button></div>',
                    
                  );
                }
            
               

          }
          else{
             //  $res="error in validation";
         
            $resu = array(
              'error'   => 'true',
              
              'bank_name_error' => form_error('bank_name'),
              'acc_holder_name_error' => form_error('acc_holder_name'),
              'acc_no_error' => form_error('acc_no'),
              'confirm_acc_no_error' => form_error('confirm_acc_no'),
              'ifsc_error' => form_error('ifsc'),
              'msg_error'=>'<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>validation Wrong try again! </strong> <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button></div>',
            );   

          }

      //$datai=$this->input->post();
      echo json_encode($resu);
  //    ":"State Bank Of India","acc_holder_name":"Testing user","":"123456987987","confirm_acc_no":"","ifsc":"741852"}

    }
    function update_profilrform()
    {
        $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('fullname', 'Full Name', 'trim|required');
        $this->form_validation->set_rules('mobile', 'Mobile', 'trim|required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');
       // $this->form_validation->set_rules('manager_id', 'manager_id', 'trim|required|callback_check_mangerid');
        if($this->form_validation->run())
          {
            $user_id=$this->input->post('user_id');
            $updat_proofile = array(
            'email'=>$this->input->post('email'),
            'fullname'=>$this->input->post('fullname'),
            'mobile'=>$this->input->post('mobile'),
            'password'=>$this->input->post('password')
         //   'manager_id'=>$this->input->post('manager_id')
            );
          $resultt=$this->Admin_model->update_profile_user($user_id, $updat_proofile);
              if($resultt==1)
              {
              //  $res="successfully Updated";     
                $res = array(
                    'success' => 'true',
                    'success_fully'=>'<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Profile Change  successfully</strong> !<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button></div>',
                  );
              }
          }
          else{
            //  $res="error in validation";
         
            $res = array(
              'error'   => 'true',
              
              'email_error' => form_error('email'),
              'fullname_error' => form_error('fullname'),
              'mobile_error' => form_error('mobile'),
              'password_error' => form_error('password'),
              'manager_error' => form_error('manager_id'),
              'msg_error'=>'<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>please Try again ! </strong> <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button></div>',
            );   

          }
      
      
      
      //print_r($datai);
      echo json_encode($res);
    }
    public function check_mangerid($mangerid)
    {
        $havemager=get_manager_data($mangerid);
            if(!empty($havemager))
            {

            return true;
            } else {
                $this->form_validation->set_message('check_mangerid', 'Please enter a valid manager id.');
                return false;
            }
    }
    public function change_passwords()
    {
      $data=array();
      $data['tittle']="change-password";
      if ($_POST) {
        
        $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('old_password', 'Old  Password', 'trim|required|callback_check_password');
        $this->form_validation->set_rules('password', 'New Password', 'trim|required');
        $this->form_validation->set_rules('repassword', 'Re-New password', 'trim|required|matches[password]');
  
        if($this->form_validation->run())
          {
             $sget_admin=get_admin($this->session->userdata('adminid'));
             $id=$sget_admin->id;
              $update_passwordd = array('password' =>$this->input->post('password')); 
              $result=$this->Admin_model->update_admn_passwrd($update_passwordd, $id);
              if ($result==TRUE) {
                 $this->session->set_flashdata('msg_success','Password Updated successfully');
                         $this->session->set_flashdata('msg_class','alert-success'); 
                         redirect('change_password'); 
              }
              else
              {
                $this->session->set_flashdata('msg_invalid','Sorry Password Does not Updated successfully successfully');
                         $this->session->set_flashdata('msg_class','alert-danger'); 
                         redirect('change_password'); 
              }
  
          }
          else
          {
            $this->load->view('Admin/change_password', $data);
          }

      }
      else{
          $this->load->view('Admin/change_password', $data);
      }
    

    }
//    $route['my-mail/(:any)']="Admin/show_page/$1";
    
    public function inbox()
    {
      $data=array();
      $data['tittle']="inbox";
      date_default_timezone_set('Asia/Kolkata');
     $data['inbox_request_all']=$this->Admin_model->inbox(); 
     $this->load->view('Admin/inbox', $data);
    
    }
    public function show_page($row)
    {
      $chat_id=$row;
      $data=array();
      $data['tittle']="reply email";
      $data['get_user_masg']=$this->Admin_model->get_messg($chat_id); 
      $this->load->view('Admin/email_singl_page',$data);
    }
    public function get_singlmsg()
    {
      date_default_timezone_set('Asia/Kolkata');
      $cht_key=bin2hex((random_bytes(5)));
      $reply_data=array(
        'registeruser_id'=>"Admin", 
        'subject'=>$this->input->post('subject'), 
        'description'=>$this->input->post('msg'), 
        'mail_to'=>$this->input->post('msg_id'),  
        'create_date'=>date('Y-m-d H:i:s'), 
        'chat_key'=>$cht_key, 
        'reply_des'=>$this->input->post('message'), 
        'reply_id'=>$this->input->post('user_id')
      );
     $datarely=$this->Admin_model->reply_email_masg($reply_data);
    if($datarely)
     {
      $msg_id=$this->input->post('user_id');
     $udate_dat=array(
      'is_read'=>1
     );
     $hideemail=$this->Admin_model->Isread_email($udate_dat, $msg_id);
     $resultmsg=$hideemail['msg'];
     if($resultmsg)
     {
       redirect('outbox');
     }
     else{
      echo "not hide";
     }
     }
     else{
      echo "worng entry";
     }
     

    }
   public function outbox()
   {
    $data=array();
      $data['tittle']="inbox";
      date_default_timezone_set('Asia/Kolkata');
     $data['out_request_all']=$this->Admin_model->outnbox(); 
     $this->load->view('Admin/outbox', $data);
   }

    public function compose_email()
    {
      $data=array();
      $data['tittle']="compose email";
      date_default_timezone_set('Asia/Kolkata');
      $chtt_key=bin2hex((random_bytes(5)));
      if($_POST)
      {
        $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('username','UserId','trim|required');
        $this->form_validation->set_rules('userid', 'UserId', 'trim|required');
        $this->form_validation->set_rules('subject', 'Message', 'trim|required');
        $this->form_validation->set_rules('message', 'Message', 'trim|required');
        if($this->form_validation->run())
          {
            $compose_ema=array(
          'registeruser_id'=>"Admin",
          'subject'=>$this->input->post('subject'),
           'description'=>$this->input->post('message'), 
           'mail_to'=>$this->input->post('userid'),
            'create_date'=>date('Y-m-d H:i:s'),
             'chat_key'=>$chtt_key
            );
          $result=$this->Admin_model->Compose_email_fre($compose_ema);
          if($result)
          {
          $this->session->set_flashdata('msg_success','Mail Sent successfully ');
          $this->session->set_flashdata('msg_class','alert-success  text-white');
           redirect('compose');                                
          }
          else{
          // not top up 
          $this->session->set_flashdata('msg_invalid','Sorry Mail Not sent  ');
          $this->session->set_flashdata('msg_class','alert-danger');
          redirect('compose');   
          }
      }
      else{
        // validation
        $this->load->view('Admin/compose', $data);
      }
      }
      else{
        $this->load->view('Admin/compose', $data);
      }

    }
    public function updteadds_img()
    {
    //  $rtyr=$this->input->post();
      /////////////////////////////////////////////$updatee
     $img_id=$this->input->post('id');
     $visiblity=$this->input->post('visiblity');
     $img_visi=array( 'visiblity'=>$visiblity );
     $result=$this->Admin_model->iamge_visblitychng($img_visi, $img_id);
    redirect('update_adds');
    // echo json_encode($result);
    }
    public function update_adds_f()
    {      
      $data=array();
      $data['tittle']="Update Latest Adds page";
      date_default_timezone_set('Asia/Kolkata');    
        $this->load->view('Admin/update_addimage', $data);
    }
    public function uplode_adds_file()
    {

      $config['upload_path'] = './upload_image/'; // Directory to store uploaded images
      $config['allowed_types'] = 'gif|jpg|png|jpeg';
      $config['max_size'] = 2048; // Max size in KB
      
      $this->load->library('upload', $config);

      if ($this->upload->do_upload('userfile')) {
          $upload_data = $this->upload->data();
         // $image_path = $upload_data['file_name'];
          $datadds = array(
            'my_adds_images' => $upload_data['file_name'],
            'create_at'=>date('Y-m-d H:i:s')
      );        
      $rdata=$this->Admin_model->insert_ads_data($datadds);
          if($rdata){
          $this->session->set_flashdata('msg_success','Password Updated successfully');
          $this->session->set_flashdata('msg_class','alert-success'); 
          redirect('update_adds'); 
            }
            else
            {
            $this->session->set_flashdata('msg_invalid','Sorry Password Does not Updated successfully successfully');
                      $this->session->set_flashdata('msg_class','alert-danger'); 
                      redirect('update_adds'); 
            }

      } else {
        $data=array();
        $data['tittle']="Update Latest Adds page";
          $data['error'] = $this->upload->display_errors();
          $this->load->view('Admin/update_addimage', $data);
      }
    }
    public function create_news()
    {
      $data=array();
      $data['tittle']="Create Latest News page";
      date_default_timezone_set('Asia/Kolkata');
      If($_POST)
      {
        $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('news_crete', 'Message', 'trim|required');
        if($this->form_validation->run())
          {
        $insert_news=array(
          'news_crete'=>$this->input->post('news_crete'),
          'create_at'=>date('Y-m-d H:i:s')
        );
        $cretn=$this->Admin_model->insert_news($insert_news);
        if($cretn)
        {
           $this->session->set_flashdata('msg_success','Insert Latest news successfully');
             $this->session->set_flashdata('msg_class','alert-success'); 
             redirect('create_news'); 
        }
        else{
          $this->session->set_flashdata('msg_invalid','Sorry Latest news does Not inserted');
             $this->session->set_flashdata('msg_class','alert-danger'); 
             redirect('create_news'); 
          
        }
      }
      else{
        // validation
        $this->load->view('Admin/create_news', $data);
      }
      }
      else{
        $this->load->view('Admin/create_news', $data);
      }
    }
    public function fundTransfer()
    {
      $data=array();
      $data['tittle']="Admin -Fund Transfer";
      If($_POST)
      {
        $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('username','UserId','trim|required');
        $this->form_validation->set_rules('userid', 'UserId', 'trim|required');
        $this->form_validation->set_rules('amount', 'Amount', 'trim|required|callback_check_amount');
        if($this->form_validation->run())
          {
            
            date_default_timezone_set('Asia/Kolkata');
            $cuurntdate=date('Y-m-d H:i:s');
            $spo_id=$this->input->post('userid');
            $AdminDebit=array(
              'registeruser_id'=>$this->session->userdata('adminid'),
              'debit'=>$this->input->post('amount'),
              'wdate'=>$cuurntdate, 
              'wstatus'=>$spo_id,
              'show_for'=>$this->session->userdata('adminid')
            );
              $debitfund=$this->Admin_model->funtTransDebit($AdminDebit);    
                if($debitfund==TRUE)
                {
                  
                  $UserCredit=array(
                    'registeruser_id'=>$spo_id,
                    'credit'=>$this->input->post('amount'),
                    'wdate'=>$cuurntdate, 
                    'wstatus'=>$this->session->userdata('adminid'),
                    'show_for'=>$spo_id
                    
                  );
                  $creditfund=$this->Admin_model->funtTransCredit($UserCredit);
                    if($creditfund)
                    {
                       $this->session->set_flashdata('msg_success','funds transfer successfully');
                         $this->session->set_flashdata('msg_class','alert-success'); 
                         redirect('fund-transfer'); 
                    }
                    else{
                      $this->session->set_flashdata('msg_invalid','Sorry funds is not transfer transfer successfully');
                         $this->session->set_flashdata('msg_class','alert-danger'); 
                         redirect('fund-transfer'); 
                      
                    }
                      
                      //redirect('Admin');
                }
                else{
                 echo "sorry cant firstly  debit operation error and after that credit reamin";
                }
          
          }
          else{
               $this->load->view('Admin/fundTransfer',$data);
          } 
      }
      else{
        $this->load->view('Admin/fundTransfer',$data);
      }
    }

   public function logout()
   {
    $this->session->unset_userdata('adminid',$Adminlogin_id);
    
    redirect('login-admin');
   }
    public function getspornserd()
    {
        $spo_id=$this->input->post('id');
        $userdata=getUserDetailsByspon_Id($spo_id);
        if($userdata){
          $data=$userdata->fullname;
          echo $data;
        }
        else{
          echo 0;
        }
       
    }
    public function Services_block_unblock()
     {

        $staus_s=$this->input->post('status');
         $servic_name=$this->input->post('service_name');
         if($staus_s==1)
         {
          $now_update=0;
        }
        elseif ($staus_s==0) {
          $now_update=1;
        }
        $update_stt=array('status'=>$now_update);
         $result=$this->Admin_model->change_services($servic_name, $update_stt);
       if($result)
       {
        redirect('Admin');
       }
         
    }
    public function block_unblock()
    {
        $usr_id=$this->input->post('id');
        $userdata=getUserDetailsByspon_Id($this->input->post('id'));
        //$val_is_active=$userdata->isactive;
     // echo $val_is_active;
        //echo $userdata;
        if($userdata->isactive==1)
        {
          $nowupdate=0;
        }
        elseif ($userdata->isactive==0) {
          $nowupdate=1;
        }
         
         $result=$this->Admin_model->change_isactive($usr_id, $nowupdate);
         echo $result;
         exit();
    }
    public function with_block_unblock()
    {
        $usr_id=$this->input->post('id');
        $userdata=getUserDetailsByspon_Id($this->input->post('id'));
        //$val_is_active=$userdata->isactive;
     // echo $val_is_active;
        //echo $userdata;
        if($userdata->withdrawal==1)
        {
          $nowupdate=0;
        }
        elseif ($userdata->withdrawal==0) {
          $nowupdate=1;
        }
         
         $result=$this->Admin_model->change_withdrawl($usr_id, $nowupdate);
         echo $result;
         exit();
    }
    public function isretopupblock_unblock()
    {
        $usr_id=$this->input->post('id');
        $userdata=getUserDetailsByspon_Id($this->input->post('id'));
        //$val_is_active=$userdata->isactive;
     // echo $val_is_active;
        //echo $userdata;
        if($userdata->isretop_top==1)
        {
          $nowupdate=0;
        }
        elseif ($userdata->isretop_top==0) {
          $nowupdate=1;
        }
         
         $result=$this->Admin_model->change_retoup($usr_id, $nowupdate);
         echo $result;
         exit();
    }
    public  function purchage_request_history()
    {

      $data=array();
      $data['tittle']="purchage Request History";
      $data['getfund_request_exicute']=$this->Admin_model->getfunds_requestafterr();
      $this->load->view('Admin/purchage_requrest_history',$data);

    }
    public function purchage_request()
    {
        $data=array();
        $data['tittle']="Purchage Request";
        $data['fund_request_all']=$this->Admin_model->getpurchagefund_req();
      
      if($_POST)
      { 
                 $funddetailsfsdfss_detals=rrfund_requestdetails($id);
         $sdhave_coupon=$funddetailsfsdfss_detals->is_coupon;
                $sdrequest_discount=$funddetailsfsdfss_detals->is_discount;
               if($sdhave_coupon==1)
               {
                
                 $coon_amt=$this->input->post('coupon_amt');
               }else{
                $coon_amt=0;


               }

        $reqtype=$this->input->post('coupon_discount');
        $ff=$reqtype.' '.$this->input->post('coupon_amt');

        $request_status=$this->input->post('action');
            $user_coupon=$this->input->post('coupon_amt');
            $remark=$this->input->post('refrence');
            $action_update=date('Y-m-d H:i:s');
            $id=$this->input->post('id');
            $update_fundrequestt = array(
              'request_status' =>$this->input->post('action'),
              'action_update'=>date('Y-m-d H:i:s'),
              'remark' =>$this->input->post('refrence'),
              'coupon_amt'=>$coon_amt,
              'discount_type_details'=>$ff

              );
            
                $ressult=$this->Admin_model->update_fundreqst_admi_p($update_fundrequestt ,$id);
                $getaction=$ressult['last_action'];
           
                $funddetails_detals=rrfund_requestdetails($id);
                    if($getaction==0)
                    {
                  
                        $this->session->set_flashdata('msg_success','<strong> Fund Reject Request ! </strong>');
                        $this->session->set_flashdata('msg_class','alert alert-warning');
                        redirect('purchage-request_admin');
                    }
                    elseif ($getaction==1) {

                        date_default_timezone_set('Asia/Kolkata');
                $req_userid=$funddetails_detals->registeruser_id;
                $req_date=$funddetails_detals->request_date;
                $request_amt=$funddetails_detals->request_amt;
                $product=$funddetails_detals->utr; 
                $table=$funddetails_detals->hash_id;
                $wallet=$funddetails_detals->reciept;
                $have_coupon=$funddetails_detals->is_coupon;
                $request_discount=$funddetails_detals->is_discount; // is_coupon":"0","

                if ($have_coupon == 1) {
                        // Fixed amount coupon
                        $c_amt = $user_coupon;
                        $rpv = 0;
                        $arpv = 0;  
                        $rbpv = 0;

                        $get_am_ount = $request_amt - $c_amt; 

                    } else {
                        

                        if ($request_discount == 1) {
                            // Fixed discount
                            $c_amt = $user_coupon;
                            $dicount_am = $user_coupon;
                            $netamt     = $request_amt - $dicount_am;

                            $rbpv       = $netamt * 0.02; 
                            $rpv        = 0;
                            $arpv       = 0;

                            $get_am_ount = $netamt;

                        } else {
                            $c_amt = 0;
                            // Percentage discount
                            $dicount_am_percent = $user_coupon;
                            $arpv      = ($request_amt * $dicount_am_percent) / 100; // discount amount
                            $rpv       = 0;
                            $netamt    = $request_amt - $arpv;

                            $rbpv      = $netamt * 0.02;
                            $get_am_ount = $request_amt;
                        }
                    }
                    $reult_val=$reqtype." : ".$user_coupon;

              

                   
                  $insert_funds_extra = array(
                                  'purchage_id'=>$id,
                                  'registeruser_id' =>$req_userid, 
                                  'amt' =>$request_amt, 
                                  'wdate' =>date('Y-m-d H:i:s'), 
                                  'wstatus' =>"Purchage " . $product,
                                  'remark'=>$remark,
                                  'off_value'=>$c_amt,
                                  'final_paid'=>$get_am_ount,
                                  'rpv'=>$rpv,
                                  'Arpv'=>$arpv,
                                  'rbpv'=>$rbpv,
                                  'type_off_value'=>$reult_val
                                   );
                                   $this->Admin_model->funt_prchage_funds_credit($insert_funds_extra);
                                   $debit_amount = array(
                                                    'registeruser_id' => $req_userid, 
                                                    'debit'           =>$request_amt - $c_amt, // $request_amt - $user_coupon, 
                                                    'wdate'           => date('Y-m-d H:i:s'), 
                                                    'wstatus'         => "Re-purchase " . $product,
                                                    'remark'          => "From : " . $wallet . ' Wallet',
                                                    'type_income'     => $product
                                                );

                                                //$this->Admin_model->creditdiffwallet($debit_amount, $table);
                                   $this->Admin_model->creditdiffwalleyte($debit_amount ,$table);

                                   $dataa=array('isrepurchase'=>1);
                                $this->Admin_model->update_user_purc($dataa, $req_userid);  
                        $this->session->set_flashdata('msg_success','<strong> Request Accept !</strong>');
                      $this->session->set_flashdata('msg_class','alert alert-success ');
                        
                    redirect('purchage-request_admin');
                    }else{
                      redirect('purchage-request_admin');  
                    }
             
        //
      }else{
        $this->load->view('Admin/purchage_fund',$data);
      }   
    }
    
  function customTenPercent($amt) {
    return (int) ($amt * 0.10); // Multiply and cast to int to remove decimals
}
    public function coupons($row)
    {
        $data=array();
        $data['tittle']="Shoping Request";
        $data['userid']=$row;
        //$data['fund_request_all']=$this->Admin_model->getpurchagefund_req();
      
      if($_POST)
      { 
            

//
      }else{
        $this->load->view('Admin/shopping_coupon',$data);
      } 
    }
    public function shopping_coupon()
    {
        $data=array();
        $data['tittle']="Shoping Request";
        //$data['fund_request_all']=$this->Admin_model->getpurchagefund_req();
      
      if($_POST)
      { 

        $user_id = $this->input->post('user_idd');
        $coupon_code = $this->input->post('couponcode');
        $coupon_amount = $this->input->post('coupon');

        $insert_coupon = array(
            'registeruser_id' => $user_id,
            'Coupon_code'     => $coupon_code,
            'debit'           => $coupon_amount,
            'details'         => 'USED',
            'create_at'       => date('Y-m-d H:i:s')
        );

        // Insert the used coupon data into the database
        $this->Admin_model->used_coin($insert_coupon);

        // Set flash message with proper variable parsing
        $this->session->set_flashdata('msg_success', "<strong>{$coupon_amount} Coupon Used code: {$coupon_code}</strong>");
        $this->session->set_flashdata('msg_class', 'alert alert-success');

        // Redirect properly using variable interpolation
        redirect("mycoupon/{$user_id}");
//
      }else{
        $this->load->view('Admin/all_user_shopping_coupon',$data);
      } 
    }
    function  fetch_shopping_coupon()
    {
         $user_id = $this->input->post('user_id');
    $limit = 100;
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // ------------------
    // COUNT TOTAL RECORDS
    // ------------------
    $this->db->from('coupons');
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $total_records = $this->db->count_all_results();

    // ------------------
    // FETCH PAGINATED RECORDS
    // ------------------
    $this->db->from('coupons');
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get();

    echo json_encode([
        'total_records' => $total_records,
        'records' => $query->result_array()
    ]);
    }
    public function fund_request()
    {
      
    $data=array();
    $data['tittle']="Fund Request";
    $data['fund_request_all']=$this->Admin_model->getfund_req();
      
      if($_POST)
      {
          $request_status=$this->input->post('action');
          $remark=$this->input->post('refrence');
          $action_update=date('Y-m-d H:i:s');
          $id=$this->input->post('id');
          $update_fundrequest = array(
          'request_status' =>$this->input->post('action'),
          'action_update'=>date('Y-m-d H:i:s'),
          'remark' =>$this->input->post('refrence')
          );
          $ressult=$this->Admin_model->update_fundreqst_admi($update_fundrequest ,$id);
            $getaction=$ressult['last_action'];
            $funddetails_detals=fund_requestdetails($id);
              if($getaction==0)
              {
                  
                    $this->session->set_flashdata('msg_success','<strong> Fund Reject Request </strong> .
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>');
                  $this->session->set_flashdata('msg_class','alert alert-warning alert-dismissible fade show');
                redirect('fund-request_admin');
              }
              elseif ($getaction==1) {
                date_default_timezone_set('Asia/Kolkata');
                $req_userid=$funddetails_detals->registeruser_id;
                $req_date=$funddetails_detals->request_date;
                $request_amt=$funddetails_detals->request_amt;
              
                
            $cuurntdate=date('Y-m-d H:i:s');
            $spo_id=$this->input->post('userid');
            $AdminDebit=array(
              'registeruser_id'=>$this->session->userdata('adminid'),
              'debit'=>$request_amt,
              'wdate'=>$cuurntdate, 
              'wstatus'=>$req_userid,
              'show_for'=>$this->session->userdata('adminid')
            );
              $debitfund=$this->Admin_model->funtTransDebit($AdminDebit);    
                if($debitfund==TRUE)
                {
                  
                  $UserCredit=array(
                    'registeruser_id'=>$req_userid,
                    'credit'=>$request_amt,
                    'wdate'=>$cuurntdate, 
                    'wstatus'=>$this->session->userdata('adminid'),
                    'show_for'=>$req_userid
                    
                  );
                  $creditfund=$this->Admin_model->funtTransCredit($UserCredit);
                    if($creditfund)
                        {
                          $this->session->set_flashdata('msg_success','<strong>Accept Request </strong>Amount debit in your bank shortly.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>');
                      $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');
                        }
                  
              }
             redirect('fund-request_admin');
          
      }
    }
      else{ 
        $this->load->view('Admin/fund_request_ad',$data);
      }
    }
    // public function fund_request()
    // {
      
    // $data=array();
    // $data['tittle']="Fund Request";
    // $data['fund_request_all']=$this->Admin_model->getfund_req();
      
    //   if($_POST)
    //   {
    //       $request_status=$this->input->post('action');
    //       $remark=$this->input->post('refrence');
    //       $action_update=date('Y-m-d H:i:s');
    //       $id=$this->input->post('id');
    //       $update_fundrequest = array(
    //       'request_status' =>$this->input->post('action'),
    //       'action_update'=>date('Y-m-d H:i:s'),
    //       'remark' =>$this->input->post('refrence')
    //       );
    //       $ressult=$this->Admin_model->update_fundreqst_admi($update_fundrequest ,$id);
    //         $getaction=$ressult['last_action'];
    //         $funddetails_detals=fund_requestdetails($id);
    //           if($getaction==0)
    //           {
                  
    //                 $this->session->set_flashdata('msg_success','<strong> Fund Reject Request </strong> .
    //           <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    //             <span aria-hidden="true">&times;</span>
    //           </button>');
    //               $this->session->set_flashdata('msg_class','alert alert-warning alert-dismissible fade show');
    //             redirect('fund-request_admin');
    //           }
    //           elseif ($getaction==1) {
    //             date_default_timezone_set('Asia/Kolkata');
    //             $req_userid=$funddetails_detals->registeruser_id;
    //             $req_date=$funddetails_detals->request_date;
    //             $request_amt=$funddetails_detals->request_amt;
    //             // if($request_amt>=100)
    //             // {
    //             //   $get_am_ount= 10 / 100 * $request_amt;
    //             //   $insert_funds_extra = array(
    //             //     'registeruser_id' =>$req_userid, 
    //             //                   'credit' =>$get_am_ount, 
    //             //                   'wdate' =>date('Y-m-d H:i:s'), 
    //             //                   'wstatus' =>"Funds Bonus",
    //             //                   'remark'=>"Admin"
    //             //                    );
    //             //                    $this->Admin_model->funt_extra_funds_credit($insert_funds_extra);    
    //             // }
    //               //$get_am_ount= 10 / 100 * $request_amt;
    //              // $getamount=$request_amt+$get_am_ount;
                
    //         $cuurntdate=date('Y-m-d H:i:s');
    //         $spo_id=$this->input->post('userid');
    //         $AdminDebit=array(
    //           'registeruser_id'=>$this->session->userdata('adminid'),
    //           'debit'=>$request_amt,
    //           'wdate'=>$cuurntdate, 
    //           'wstatus'=>$req_userid,
    //           'show_for'=>$this->session->userdata('adminid')
    //         );
    //           $debitfund=$this->Admin_model->funtTransDebit($AdminDebit);    
    //             if($debitfund==TRUE)
    //             {
                  
    //               $UserCredit=array(
    //                 'registeruser_id'=>$req_userid,
    //                 'credit'=>$request_amt,
    //                 'wdate'=>$cuurntdate, 
    //                 'wstatus'=>$this->session->userdata('adminid'),
    //                 'show_for'=>$req_userid
                    
    //               );
    //               $creditfund=$this->Admin_model->funtTransCredit($UserCredit);
    //                 if($creditfund)
    //                     {
    //                       $this->session->set_flashdata('msg_success','<strong>Accept Request </strong>Amount debit in your bank shortly.
    //                 <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    //                   <span aria-hidden="true">&times;</span>
    //                 </button>');
    //                   $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');
    //                     }
                  
    //           }
    //          redirect('fund-request_admin');
          
    //   }
    // }
    //   else{ 
    //     $this->load->view('Admin/fund_request_ad',$data);
    //   }
    // }
    public function fund_request_history()
    {
      $data=array();
    $data['tittle']="Fund Request History";
 
 $data['getfund_request_exicute']=$this->Admin_model->getfunds_requestafter();
      $this->load->view('Admin/fund_request_history_ad',$data); 
    }
    public function fundstransHistory()
    {

     $data=array();
     $data['tittle']="Admin -History-Fund-Transfer";
      $data['fundHistory']= $this->Admin_model->get_historybyadmin();               
     $this->load->view('Admin/funds_tranfer_history',$data);
      //echo "show hare admin transaction history";
    }
    public function topup_admin()
    {
      $data=array();
      $data['tittle']="Admin -Top-Up";
      if($_POST)
      {
        $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('username','UserId','trim|required');
        $this->form_validation->set_rules('userid', 'UserId', 'trim|required');
        $this->form_validation->set_rules('amount', 'Amount', 'trim|required|callback_check_amount');
        if($this->form_validation->run())
        {
               $price=$this->input->post('amount');
               $userId=$this->input->post('userid');
               $topup_admin= array(
                          'registeruser_id'=>$userId, 
                          'topup_amt'=> $price, 
                          'topupdate'=>date('Y-m-d H:i:s'), 
                          'topup_by'=>"admin"
                          );
                        $result=$this->Admin_model->top_up($topup_admin);
                         $top_upId=$result['last_id'];
                          $resultmsg=$result['msg'];
                      //$resultmsg='1';
                          //array('last_id'=> $last_id,'msg'=>'1');
                            if($resultmsg)
                            {                               
                                        $category_id=$this->input->post('userid');
                                        $parents_fetch = $this->Admin_model->get_parents_with_depth($category_id);  
                                          if (!empty($parents_fetch)){
                                               $level_per=array(30,20,20,20,20,20,20,20,20); 
                                               $level_node=array(1,3,9,27,81,343,729,2187,6561);
                                               $count=0;
                                              foreach ($parents_fetch as $parent) 
                                              {
                                                $depthh=$parent['depth'];
                                                //print_r($parent);
                                                $node_id=$parent['user_id'];   
                                                 $target_level=$parent['depth'];
                                                  $nodes = $this->Admin_model->find_nodes_at_level($node_id, $target_level);

                                                    if (!empty($nodes)) {
                                                      $counter=0;
                                                       foreach ($nodes as $nodety) {
                                                        $counter++;
                                                      //print_r($nodety);       
                                                            //echo "Node ID: {$node->id}, Name: {$node->name}<br>";
                                                       }
                                                       $team_member=$counter;
                                                   } 
                                               // $team_member=$this->Admin_model->count_team_members($node_id); 
                                                if($level_node[$depthh]<=$team_member)
                                                {
                                                  $perc=$level_per[$depthh];
                                                  $getamt= getpercent($price , $perc);                                                    
                                                     $level_income_insert_mwallete=array(
                                                                            'registeruser_id'=>$parent['user_id'], 
                                                                            'credit'=>$getamt,  
                                                                            'wdate'=>date('Y-m-d H:i:s'),
                                                                            'wstatus'=>"Level-> ".$depthh." Top-Up -> ".$price, 
                                                                            'user_topup_forleve'=>"admin"
                                                                            );

                                                                            $this->Admin_model->insert_income_wallet($level_income_insert_mwallete);
                                                                            $insertInitialLevel=array(
                                                                                      'user_id'=>$parent['user_id'],
                                                                                      'top_id'=>$top_upId,
                                                                                      'level_id'=>$parent['depth'],
                                                                                      'level_nm'=>$category_id,
                                                                                      'level_income'=>$getamt,
                                                                                      'incomedate'=>date('Y-m-d H:i:s '),
                                                                                      'business'=>$price
                                                                                     
                                                                                    ); 
                                                                           
                                                                $this->Admin_model->generate_level_income($insertInitialLevel); 
                                                                                    
                                                  }
                                                  else{
                                                         break;
                                                      }                                                                                              
                                              }
                                             $this->session->set_flashdata('msg_success','Insert Level Income successfully ');
                                             $this->session->set_flashdata('msg_class','alert-success  text-white');
                                              redirect('top-up-byadmin');                                
                                           }
                                                                       
                          }
                  else{
                    // not top up 
                    $this->session->set_flashdata('msg_invalid','Sorry ! not top up  ');
                    $this->session->set_flashdata('msg_class','alert-danger');
                    $this->load->view('User/top_up',$data);
                  }                
          
        } 
        else{
          //valdation+
          $this->load->view('Admin/top_up',$data);
        }
          
    }
      else
      {
        $this->load->view('Admin/top_up', $data);
      }
    }
    public function topup_history_admin()
    {
      $data=array();
      $data['tittle']="Top-Up History";
      $data['gettopup']=$this->Admin_model->gettopup();
      $this->load->view('Admin/topuphistory',$data);
    }
    public function level_income_alluser()
    {
      $data=array();
      $data['tittle']="Level - Income ";
      $data['levelincome']=$this->Admin_model->getlevelincome();
      $this->load->view('Admin/level_income',$data);
    }
// start
public function trade_income_fund_request_history()
{
  $data=array();
  $data['tittle']="Advertisement - Income ";
  //$data['roi_history']=$this->Admin_model->get_roi_history();
  $this->load->view('Admin/trade_income',$data);
}
function fetch_data_advertisementincome()
{
      //
       $user_id = $this->input->post('user_id');
        $limit = 20; // Records per page
        $page = $this->input->post('page') ? $this->input->post('page') : 1;
        $offset = ($page - 1) * $limit;

        if (!empty($user_id)) {
            $this->db->like('registeruser_id', $user_id); // Use like for partial matching
        }
        //$query=$this->db->where('registeruser_id!=','A12B13');
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit, $offset);

        $query = $this->db->get('ax_tbl_apv_wallet');
        $data['records'] = $query->result_array();

        // Get the total number of records for pagination
        $this->db->from('ax_tbl_apv_wallet');
        if (!empty($user_id)) {
            $this->db->like('registeruser_id', $user_id);
        }
        $data['total_records'] = $this->db->count_all_results();

        echo json_encode($data);
      //
      
    
}

 
public function retopup_income_fund_request_history()
{
    $data = array();
    $data['tittle'] = "Re-topup Income";
    $this->load->view('Admin/retop_income', $data);
}

public function fetch_data_retopupincome()
{
    $user_id = $this->input->post('user_id');
    $limit = 100; // Records per page
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // ---- Fetch filtered records ----
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->where('wstatus', 'Re-top Income');
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get('ax_tbl_nonworking');
    $data['records'] = $query->result_array();

    // ---- Count total records with same filters ----
    $this->db->from('ax_tbl_nonworking'); // reset from table
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->where('wstatus', 'Re-top Income');
    $data['total_records'] = $this->db->count_all_results();

    echo json_encode($data);
}

public function oldtrade_income_fund_request_history()
{
  $data=array();
  $data['tittle']="Coupon-History";
 
  $this->load->view('Admin/oldtrade_income',$data);
}
 
public function fetch_data_coupon()
{
    // $tradein = array(
    //     "ads", 
    //     "FASTEST REWARDS", 
    //     "Reward Income", 
    //     "Royalty Income", 
    //     "DAILY ADD VIEW LEVEL INCOME"
    // ); 

    $user_id = $this->input->post('user_id');
    $limit = 100; // Records per page
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // Fetch filtered records
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
  
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get('coupons');
    $data['records'] = $query->result_array();

    // Count total records with same filters
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $data['total_records'] = $this->db->count_all_results('coupons');

    echo json_encode($data);
}
 public function booster_income_fund_request_history()
{
  $data=array();
  $data['tittle']="booster - Income ";
  $data['booster_history']=$this->Admin_model->get_mybost_history();
  $this->load->view('Admin/booster_income',$data);
}
public function  direct_income_fund_request_history()
{
  $data=array();
  $data['tittle']="Direct - Income ";
  $data['direct_history']=$this->Admin_model->get_myrdirect_history();
  $this->load->view('Admin/direct_income',$data);
}
public function  level_income_fund_request_history()
{
  $data=array();
  $data['tittle']="Binary - Income ";
  //$data['level_history']=$this->Admin_model->get_mylevel_history();
  $this->load->view('Admin/level_income_w',$data);
}
function get_binary_income_history()
{

    $user_id = $this->input->post('user_id');
    $limit = 20; // Records per page
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // Fetch filtered records
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->where('wstatus', 'Binary Income');
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get('ax_tbl_nonworking');
    $data['records'] = $query->result_array();

    // Count total records with same filters
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->where('wstatus', 'Binary Income');
    $data['total_records'] = $this->db->count_all_results('ax_tbl_nonworking');

    echo json_encode($data);
}
public function repurchage_income_fund_request_history()
{
  $data=array();
  $data['tittle']="Advirtiesment Re-purchasing- Income ";
  $this->load->view('Admin/Advertisement_repuchaging',$data);  
}
function get_repuchaging_income()
{

    $user_id = $this->input->post('user_id');
    $limit = 20; // Records per page
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // Fetch filtered records
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->where('wstatus', 'Advertisement Re-Purchase Income');
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get('direct_wallet');
    $data['records'] = $query->result_array();

    // Count total records with same filters
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->where('wstatus', 'Advertisement Re-Purchase Income');
    $data['total_records'] = $this->db->count_all_results('direct_wallet');

    echo json_encode($data);
}
public function binary_repuchase_income_fund_request_history()
{
  $data=array();
  $data['tittle']="Advirtiesment Re-purchasing- Income ";
  $this->load->view('Admin/binary_repuchaging',$data);    
}
function get_show_binary_repuchage()
{
    
    $user_id = $this->input->post('user_id');
    $limit = 20; // Records per page
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // Fetch filtered records
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->where_in('credit>', 1);
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get('rpv_wallet');
    $data['records'] = $query->result_array();

    // Count total records with same filters
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->where('credit>', 1);
    $data['total_records'] = $this->db->count_all_results('rpv_wallet');

    echo json_encode($data);
}
public function fastest_income_fund_request_history() // addd
{
  $data=array();
  $data['tittle']="Auto Pool - Incomes";
 // $data['fastesta_funds_bonus']=$this->Admin_model->get_myfastest_incomfunsd_history();
  $this->load->view('Admin/fastest_income',$data);
}
function get_autopoolincome()
{
        $user_id = $this->input->post('user_id');
    $limit = 20; // Records per page
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // Fetch filtered records
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->where('wstatus', 'Autopool Income');
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get('ax_tbl_nonworking');
    $data['records'] = $query->result_array();

    // Count total records with same filters
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->where('wstatus', 'Autopool Income');
    $data['total_records'] = $this->db->count_all_results('ax_tbl_nonworking');

    echo json_encode($data);
}
public function salary_income_fund_request_history()
{
  $data=array();
  $data['tittle']="Royalty-Income ";
  $this->load->view('Admin/salary_income',$data);
}
function get_royaltyincome()
{
    $user_id = $this->input->post('user_id');
    $limit = 20; // Records per page
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // Fetch filtered records
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->where('wstatus', 'Royalty Income');
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get('ax_tbl_nonworking');
    $data['records'] = $query->result_array();

    // Count total records with same filters
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->where('wstatus', 'Royalty Income');
    $data['total_records'] = $this->db->count_all_results('ax_tbl_nonworking');

    echo json_encode($data);
}
public function funds_income_fund_request_history()
{
  $data=array();
  $data['tittle']="Award & Rewards";
   $data['reward_user']=$this->Admin_model->get_reaward_user_history_succ();
  $this->load->view('Admin/success_reward',$data);
  //$this->load->view('Admin/funds_income',$data);
}
// function get_rewardaward()
// {
//  $user_id = $this->input->post('user_id');
//     $limit = 20; // Records per page
//     $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
//     $offset = ($page - 1) * $limit;

//     // Fetch filtered records
//     if (!empty($user_id)) {
//         $this->db->like('registeruser_id', $user_id);
//     }
//     $this->db->where('wstatus', 'Award & Rewards');
//     $this->db->order_by('id', 'DESC');
//     $this->db->limit($limit, $offset);
//     $query = $this->db->get('ax_tbl_nonworking');
//     $data['records'] = $query->result_array();

//     // Count total records with same filters
//     if (!empty($user_id)) {
//         $this->db->like('registeruser_id', $user_id);
//     }
//     $this->db->where('wstatus', 'Award & Rewards');
//     $data['total_records'] = $this->db->count_all_results('ax_tbl_nonworking');

//     echo json_encode($data);   
// }
public function fastest_user_list()// add
{
  $data=array();
  $data['tittle']="Fastest User List Details";
  $data['fastesta_user']=$this->Admin_model->get_fatsest_user_history();
  $this->load->view('Admin/fastest_user_details_list',$data);
}
public function reward_user_list()// add
{
  $data=array();
  $data['tittle']=" Reward & Award User Details";
  $data['reward_user']=$this->Admin_model->get_reaward_user_history();
  if($_POST)
  {
     $id=$this->input->post('id');
          $update_withdra = array(
          'isactive' =>$this->input->post('action'),
          'action_date'=>date('Y-m-d H:i:s')
          );
          $ressult=$this->Admin_model->update_reward_award_admi($update_withdra ,$id);
    if($ressult)
    {
                  $this->session->set_flashdata('msg_success','<strong> </strong>');
                $this->session->set_flashdata('msg_class','alert alert-warning ');
                redirect('reward-user-list');  
                  
    }
  }else{
  $this->load->view('Admin/rewars_user_details_get',$data);  
  }
  
}

//add 
//add
public function nominee_history()
{
  $data=array();
  $data['tittle']="Nominee - Users ";
  $data['nominiii']=$this->Admin_model->get_nominee_history();
  $this->load->view('Admin/nomineee',$data);
}
//stop
    public function withdrawal_history()
    {
      $data=array();
      $data['tittle']="Withdrawal Request History";
      $data['withdrawal_exicute']=$this->Admin_model->getwithdrawal_afteraction();
      $this->load->view('Admin/withdrawal_action_list',$data);
    }
    public function getwidthrequet_detilsd()
    {
      $result_request=withdrawal_requestdetails($this->input->post('id'));
      echo json_encode($result_request);
    }
    public function get_user_detailss()
    {
       $user_detaiss=getUserDetailsbysrId($this->input->post('id'));
      echo json_encode($user_detaiss);
      
    }
    public function get_royalti_details()
    {
      $resultt_royalt=get_royalty_perc($this->input->post('id'));
      echo json_encode($resultt_royalt);
    }
    public function getbank_details_requesrt_user()
    {
      
      $result_request=withdrawal_requestdetails($this->input->post('id'));
      $isbankAcc=is_bankAccount($result_request->registeruser_id);
       
            echo json_encode($isbankAcc);
    }
    public function increase_user()
    {
      $data=array();
      $data['tittle']="Auto Global Team - Request List";
      if($_POST)
      {
          $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('username','UserId','trim|required');
        $this->form_validation->set_rules('userid', 'UserId', 'trim|required');
        $this->form_validation->set_rules('user_increase', 'Amount', 'trim|required|callback_check_amount');
        if($this->form_validation->run())
          {
            $user_id=$this->input->post('userid');
            $get_data_global=getglobal_user_fun($user_id);
            if(!empty($get_data_global))
            {
              $update_user = array(
                'no_of_user' =>$this->input->post('user_increase') 
               );
              $this->Admin_model->update_global_d($update_user, $user_id);
              

            }
            else{
              $insert_global=array(
                'registeruser_id'=>$user_id,
                'no_of_user'=>$this->input->post('user_increase')
              );
              $this->Admin_model->insert_global_d($insert_global);
              
            }
             $this->session->set_flashdata('msg_success','Change successfully');
                         $this->session->set_flashdata('msg_class','alert-success'); 
                         redirect('fund-transfer'); 
            
          }
          else{
            $this->load->view('Admin/auto_global_team',$data); 
          }
       
      }
      else{
        $this->load->view('Admin/auto_global_team',$data);
      }
    }
    public function accept_kycc()
    {
      $urrid=$this->input->post('id');
      $result_ist=$this->Admin_model->update_bank_reg($urrid);
        if($result_ist)
          {
            echo "1";
          }else{
            echo "0";
          }
    } 
    public function rejects_kycc()
    {
      $urrid=$this->input->post('id');
       $result_istt=$this->Admin_model->delete_bank($urrid);
       if($result_istt)
          {
            echo "1";
          }
          else{
            echo "0";
          }
    }
    Public function kyc_reject_list()
    {
      $data=array();
      $data['tittle']="KYC - Request List";
       $data['kyc_all']=$this->Admin_model->reject_getkyc_req();
      if($_POST)
      {
        echo "good";
      }else{
        $this->load->view('Admin/kyc_history_acc', $data);
      }
    }
    public function get_verify()
    {
      $data=array();
      $data['tittle']="KYC - Request List";
       $data['kyc_all']=$this->Admin_model->getkyc_req();
      if($_POST)
      {
        echo "good";
      }else{
        $this->load->view('Admin/bank_list', $data);
      }
    }
    public function withdrawal_request()
    {
      $data=array();
      $data['tittle']="Withdrawal - Request List";
      //$data['withdrawal_all']=$this->Admin_model->getwithdrawl_req();
      if($_POST)
      {
          $request_status=$this->input->post('action');
          $eth_add=$this->input->post('refrence');
          $action_update=date('Y-m-d H:i:s');
          $id=$this->input->post('id');
          $update_withdra = array(
          'request_status' =>$this->input->post('action'),
          'action_update'=>date('Y-m-d H:i:s'),
          'comment' =>$this->input->post('refrence')
          );
          $ressult=$this->Admin_model->update_withdraw_admi($update_withdra ,$id);
          $getaction=$ressult['last_action'];
           $withdrawl_detals=withdrawal_requestdetails($id);
              if($getaction==0)
              {
                  
                $tblename=$withdrawl_detals->hash_id;
                $tedd=$withdrawl_detals->eth_add;
                  $returcredititfrommain = array(
                                      'registeruser_id'=>$withdrawl_detals->registeruser_id, 
                                      'credit'=>$withdrawl_detals->request_amt, 
                                      'wdate'=>date('Y-m-d H:i:s'), 
                                      'wstatus'=>"withdrawal Request Cancel",  
                                      'withdra_method'=>$tedd
                                    );     
                   $restt=$this->Admin_model->creditdiffwalleyte($returcredititfrommain ,$tblename);
                  if($retu_rn)
                  {
                  $this->session->set_flashdata('msg_success','<strong>Reject Request </strong>Amont  retun successfully in Wallete.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>');
                $this->session->set_flashdata('msg_class','alert alert-warning alert-dismissible fade show');  
                  }
              }
              elseif ($getaction==1) {
                $tble_name=$withdrawl_detals->hash_id;
                $req_userid=$withdrawl_detals->registeruser_id;
                  $req_date=$withdrawl_detals->request_date;
                 $update_wallete= array('wstatus' =>"withdrawal Request success" );
                 $reupdate=$this->Admin_model->update_wallete_add($update_wallete, $req_userid, $req_date, $tble_name);
                if($reupdate)
                   {
                     $this->session->set_flashdata('msg_success','<strong>Accept Request </strong>Amount debit in your bank shortly.');
                     $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');
                   }
                  
              }
             redirect('withdrawal-request_admin');
           
      }
      else{ 
        // $this->load->view('Admin/request_withdrawal', $data);
        $this->load->view('Admin/withdrwal_req', $data);

      }
      
    }
      public function fetch_data_withdrwaldata()
{
    // Input
    $user_id = $this->input->post('user_id');
    $limit = 100;
    $page = $this->input->post('page') ? $this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // Build main query
    $this->db->select('
        ax_tbl_request.*, 
        ax_tbl_profile.usdt_add,
        ax_tbl_profile.bank_name,
        ax_tbl_profile.acc_holder_name,
        ax_tbl_profile.acc_no,
        ax_tbl_profile.ifsc,
        ax_tbl_profile.pan_no,
        ax_tbl_profile.upi, 
        reg_table.email, 
        reg_table.mobile, 
        reg_table.fullname,
        reg_table.manager_id
    ');
    $this->db->from('ax_tbl_request');
    $this->db->join('ax_tbl_profile', 'ax_tbl_profile.registeruser_id = ax_tbl_request.registeruser_id');
    $this->db->join('reg_table', 'reg_table.user_id = ax_tbl_request.registeruser_id');

    // Apply OR-like filters grouped together
    if (!empty($user_id)) {
        $this->db->group_start();
        $this->db->like('reg_table.manager_id', $user_id);
        $this->db->or_like('ax_tbl_request.registeruser_id', $user_id);
        $this->db->group_end();
    }

    $this->db->where('ax_tbl_request.request_status', 2);

    // Ordering and pagination
    $this->db->order_by('ax_tbl_request.id', 'DESC');
    $this->db->limit($limit, $offset);

    // Execute query
    $query = $this->db->get();
    $data['results'] = $query->result_array();

    // Total records count
    $this->db->select('COUNT(*) as total');
    $this->db->from('ax_tbl_request');
    $this->db->join('ax_tbl_profile', 'ax_tbl_profile.registeruser_id = ax_tbl_request.registeruser_id');
    $this->db->join('reg_table', 'reg_table.user_id = ax_tbl_request.registeruser_id');

    // Reapply the same filter for count
    if (!empty($user_id)) {
        $this->db->group_start();
        $this->db->like('reg_table.manager_id', $user_id);
        $this->db->or_like('ax_tbl_request.registeruser_id', $user_id);
        $this->db->group_end();
    }

    $this->db->where('ax_tbl_request.request_status', 2);

    // Execute count query
    $total_query = $this->db->get();
    $total_result = $total_query->row_array();
    $data['total_records'] = $total_result['total'];
    $data['total_pages'] = ceil($data['total_records'] / $limit);
    $data['current_page'] = $page;

    // Return JSON
    echo json_encode($data);
}

    public function getspecial_t()
      {
           $node_id="LWI124578";
           $target_level=0;
            $nodes = $this->Admin_model->find_nodes_at_level($node_id, $target_level);

              if (!empty($nodes)) {
                $counter=0;
                 foreach ($nodes as $nodety) {
                  $counter++;
                    
                      //echo "Node ID: {$node->id}, Name: {$node->name}<br>";
                 }
                 echo $counter;
             } 
      }
   // check amount is greter than 0 
    public function check_amount($number) {
  
    if ($number > 0) {
        return TRUE;
    } else {
        $this->form_validation->set_message('check_amount', 'The Amount Should be amount greater than 0.');
        return FALSE;
    }

  }public function check_admin($pass)
{
  $getU_id=$this->session->userdata('id');
  $getuser=getUserDetailsById($getU_id);
  $mytxn=$getuser->txn_password;
  if($txnp === $mytxn)
  {
    return TRUE;
  }
  else{
    $this->form_validation->set_message('check_txnpassword','The Transaction Password Not Match');
    return FALSE;
  }
}
  public function check_password($txpnp)
{

  $sget_admin=get_admin($this->session->userdata('adminid'));
  $mpass=$sget_admin->password;
  $txnp=$txpnp;
  if($txnp === $mpass)
  {
    return TRUE;
  }
  else{
    $this->form_validation->set_message('check_password','The Wrong  Old Password ');
    return FALSE;
  }
}

//
public function add_user_manager()
    {
      $data=array();
     $data['tittle']='Register Sells Manager';
       if($_POST)
        {

           date_default_timezone_set('Asia/Kolkata');
           $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
          $this->form_validation->set_rules('sponserd_id', 'User-id', 'trim|required|is_unique[manager_sales.manager_id]'); 
          $this->form_validation->set_rules('name', 'Name', 'trim|required|is_unique[manager_sales.Name]');
          $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|is_unique[manager_sales.email]');
          $this->form_validation->set_rules('mobile', 'Mobile', 'trim|required|exact_length[10]|is_unique[manager_sales.Mobile]');
          if($this->form_validation->run()){
            $idmid=$this->input->post('sponserd_id');
   $cleaned = str_replace(' ', '', $idmid);

// If the cleaned string contains any letters
if (preg_match('/[a-zA-Z]/', $cleaned)) {
    // Convert the whole thing to uppercase
    $cleaned = strtoupper($cleaned);
}

// Output up to 15 characters
$Idmanage=substr($cleaned, 0, 15);

               
              $insert_data = array(
                'manager_id'=>$Idmanage,
                 'Name'=>$this->input->post('name'),
                  'Mobile'=>$this->input->post('mobile'),
                   'email'=>$this->input->post('email'),
                   'create_at' => date('Y-m-d H:i:s') // Current timestamp
            );

            // Insert the data into the task_roi_percent_set table
            $this->db->insert('manager_sales', $insert_data);

            // Check if the data was inserted successfully
            if ($this->db->affected_rows() > 0) {
                // Redirect to a success page or load a success message
                $this->session->set_flashdata('success', 'User register  successfully.');
                  $this->session->set_flashdata('msg_class','alert-success');
                redirect('salles-manager'); // Replace with your desired redirect path
            } else {
                // If insertion failed
                $this->session->set_flashdata('success', 'Sorry Try again.');
                  $this->session->set_flashdata('msg_class','alert-danger');
                redirect('salles-manager'); // Replace with your desired redirect path
            }
          }else{
           
             $this->load->view('Admin/manager_register',$data); 
          }

         }else{
            $this->load->view('Admin/manager_register',$data);    
         }
      
    }
    public function fetch_data_managerlist()
{
    $user_id = $this->input->post('user_id');
    $limit = 20; // Records per page
    $page = $this->input->post('page') ? $this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // Start query for records
    $this->db->select('*');
    $this->db->from('manager_sales');

    if (!empty($user_id)) {
        $this->db->group_start(); // Start a group of conditions for filtering
        $this->db->like('manager_id', $user_id);
        $this->db->or_like('Name', $user_id);
         $this->db->or_like('Mobile', $user_id);
          $this->db->or_like('email', $user_id);
           $this->db->or_like('create_at', $user_id);
        $this->db->group_end(); // End the group of conditions
    }

    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset); // Limit results based on pagination
    $query = $this->db->get();
    $data['records'] = $query->result_array(); // Store the fetched records

    // Count the total records for pagination
    $this->db->from('manager_sales');
    if (!empty($user_id)) {
        $this->db->group_start(); // Start a group of conditions for filtering
        $this->db->like('manager_id', $user_id);
        $this->db->or_like('Name', $user_id);
         $this->db->or_like('Mobile', $user_id);
          $this->db->or_like('email', $user_id);
           $this->db->or_like('create_at', $user_id);
        $this->db->group_end(); // End the group of conditions
    }

    $data['total_records'] = $this->db->count_all_results(); // Count the total records matching the criteria

    echo json_encode($data); // Return the data as a JSON response
}
//
public function file_check($str){
  $allowed_mime_type_arr = array('application/pdf','image/gif','image/jpeg','image/pjpeg','image/png','image/x-png');
  $mime = get_mime_by_extension($_FILES['file']['name']);
  if(isset($_FILES['file']['name']) && $_FILES['file']['name']!=""){
      if(in_array($mime, $allowed_mime_type_arr)){
          return true;
      }else{
          $this->form_validation->set_message('file_check', 'Please select only pdf/gif/jpg/png file.');
          return false;
      }
  }else{
      $this->form_validation->set_message('file_check', 'Please choose a file to upload.');
      return false;
  }
}
public function get_user_details_update_blockuncblock()
{
  
   $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('ads_inc', 'ads',  'trim|required|in_list[0,1]');
        $this->form_validation->set_rules('level_inc', 'Level', 'trim|required|in_list[0,1]');
        $this->form_validation->set_rules('royalty_inc', 'Royalty Type',  'trim|required|in_list[0,1]');
        $this->form_validation->set_rules('reward_inc', 'Reward', 'trim|required|in_list[0,1]');
        $this->form_validation->set_rules('fastest_inc', 'Fastest', 'trim|required|in_list[0,1]');
        $this->form_validation->set_rules('id', 'Id', 'trim|required');
         if ($this->form_validation->run()) {
            // Get the current date
          $id=$this->input->post('id');
              $update_blockUn=array(
              'ads_inc' =>$this->input->post('ads_inc'),
              'level_inc' =>$this->input->post('level_inc'), 
              'royalty_inc' =>$this->input->post('royalty_inc'), 
              'reward_inc' =>$this->input->post('reward_inc'),
              'fastest_inc'=>$this->input->post('fastest_inc')
             );
           
            $updted_blocc=$this->Admin_model->update_myblock_income($update_blockUn, $id);
            if($updted_blocc)
            {
               $this->session->set_flashdata('msg_success','Action Block | Unblock successfully');
                         $this->session->set_flashdata('msg_class','alert-success'); 
                         redirect('my_our-all-users'); 
            }else{
               $this->session->set_flashdata('msg_success','sorry Action Block | Unblock not done !');
                         $this->session->set_flashdata('msg_class','alert-danger'); 
                         redirect('my_our-all-users'); 
            }
            //print_r($update_blockUn);
          }else{
echo "validation error";
          }

}
public function export_wthdra()
{
    $ttlistInfo = $this->Admin_model->getwithdrawl_req();  
    $fileName = 'withdrawal-' . date("Y-m-d-H-i-s") . '.xlsx';  

    // Load PHPExcel library
    $this->load->library('excel');
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

    // Set header row
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'SI.No');
    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'User Id');
    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Manager Id');
    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Name');
    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Mobile');
    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Email');
    $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Withdrawal Amt');
    $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Deduction');
    $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Type');
    $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Net INR');
    $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Net USDT');
    $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Wallet');
    $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Request Date');
    $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Status');
    $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'USDT');
    $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'Bank');
    $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Acc Holder');
    $objPHPExcel->getActiveSheet()->SetCellValue('R1', 'Account');
    $objPHPExcel->getActiveSheet()->SetCellValue('S1', 'IFSC');
    $objPHPExcel->getActiveSheet()->SetCellValue('T1', 'PAN No');
    $objPHPExcel->getActiveSheet()->SetCellValue('U1', 'UPI Id');

    // Set data rows
    $rowCount = 2;
    foreach ($ttlistInfo as $data) {
        // Fetch user details
        $detail_user = getUserDetailsByspon_Id($data['registeruser_id']); 
        $fullname = $detail_user->fullname;
        $email=$detail_user->email;
        $mobile=$detail_user->mobile;
        $mange_id=$detail_user->manager_id;



        // Ensure the amounts are numeric
        $rqamt = is_numeric($data['request_amt']) ? $data['request_amt'] : 0;
        $dduc = is_numeric($data['decuct_amt']) ? $data['decuct_amt'] : 0;
        $netamt = $rqamt - $dduc;
        if($data['eth_add']=='INR')
        {
          $inr_net=$netamt;
          $dollr_net='-----';
        }
        else{
          $inr_net='-----';
         $dollr_net = round($netamt / 90, 2);
        }
        // Set the status
        $stt = "Pending";  // Consider dynamic assignment here based on status

        // Populate Excel sheet with data
        $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, (string)$data['id']);
        $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, (string)$data['registeruser_id']);
        $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, (string)$mange_id);
        $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, (string)$fullname);
        $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, (string)$mobile);
        $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, (string)$email);
        $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, (string)$rqamt);
        $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, (string)$dduc);
        $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, (string)$data['eth_add']);
        $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, (string)$inr_net);
        $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, (string)$dollr_net);
        $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, (string)$data['wallet_namew']);
        $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, (string)$data['request_date']);
        $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, (string)$stt);
        $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, (string)$data['usdt_add']);
        $objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, (string)$data['bank_name']);
        $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, (string)$data['acc_holder_name']);

        // To prevent scientific notation, force account number to be treated as text
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('R' . $rowCount, (string)$data['acc_no'], PHPExcel_Cell_DataType::TYPE_STRING);
        
        $objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, (string)$data['ifsc']);
        $objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, (string)$data['pan_no']);
        $objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, (string)$data['upi']);
       
      //  $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, (string)$data['upi']);

        $rowCount++;
    }

    // Set headers for Excel file download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $fileName . '"');
    header('Cache-Control: max-age=0'); 

    // Write to Excel file (XLSX)
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save('php://output');
}

public function get_rewardListexport()
{
  $ttlistInfo = $this->Admin_model->get_all_rank_userr(); 
    $fileName = 'reward_user-' . date("Y-m-d-H-i-s") . '.xlsx';  

    // Load PHPExcel library
    $this->load->library('excel');
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

    // Set header row
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'SI.No');
    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'User Id');
    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Name');
    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Rank');
    

    // Set data rows
    $rowCount = 2;
    $counnt=1;
    foreach ($ttlistInfo as $data) {
        // Fetch user details
        
      $rank=ffetch_rank_by_id($data['royalty']);
 
        // Populate Excel sheet with data
        $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, (string)$counnt++);
        $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, (string)$data['user_id']);
        $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, (string)$data['fullname']);
        $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, (string)ffetch_rank_by_id($data['royalty']));
       
       
      //  $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, (string)$data['upi']);

        $rowCount++;
    }

    // Set headers for Excel file download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $fileName . '"');
    header('Cache-Control: max-age=0'); 

    // Write to Excel file (XLSX)
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save('php://output');
}
public function TESTget_userss_report()
{
  $start_date=$this->input->post('start_date');
  $end_date=$this->input->post('end_date');
 $users = $this->Admin_model->get_all_Users_between($start_date, $end_date);
 if(!empty($users))
 {
     //HE
 }else{
  echo "No data Found";
 }
     
  
}
public function get_userss_report_TT()
{
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');

    $users = $this->Admin_model->get_all_Users_between($start_date, $end_date);

    if (empty($users)) {
        echo "<script>alert('No data Found'); window.location.href = '" . base_url('my_our-all-users') . "';</script>";
        return;
    }

    $fileName = 'filtered-user-report-' . date("Y-m-d-H-i-s") . '.xlsx';

    // Load PHPExcel library
    $this->load->library('excel');
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

    // Set header row
    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'SI.No');
    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'User Id');
    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Sponser');
    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Name');
    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Mobile');
    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Password');
    $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Tnx Password');
    $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Join Date');
    $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Status');
    $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Top-Up');
    $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Top-Up Date');
    $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Email');
    $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Activation Balance');
    $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Income Balance');

    $rowCount = 2;

    foreach ($users as $data) {
        $istopup = isuserTopup($data['user_id']);

        if (empty($istopup)) {
            $kyc = "Inactive";
            $topupdate = "0000-00-00";
            $topam_t = "0.00";
        } else {
            $kyc = "Active";
            $topupdate = $istopup->topupdate;
            $topam_t = Sum_all_top_user($data['user_id']);
        }

        $main_fund = user_main_funds($data['user_id']);
        $usergrt = myttlgetincome($data['user_id']);

        $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, (string)$data['id']);
        $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, (string)$data['user_id']);
        $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, (string)$data['sponserd_id']);
        $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, (string)$data['fullname']);
        $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, (string)$data['mobile']);
        $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, (string)$data['password']);
        $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, (string)$data['txn_password']);
        $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, (string)$data['register_date']);
        $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, (string)$kyc);
        $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, (string)$topam_t);
        $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, (string)$topupdate);
        $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, (string)$data['email']);
        $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, (string)$main_fund);
        $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, (string)$usergrt);

        $rowCount++;
    }

    // Set headers for download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $fileName . '"');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save('php://output');
}
// public function get_userss_report()
// {
//     // Increase execution limits
//     ini_set('memory_limit', '512M');
//     ini_set('max_execution_time', 300);

//     // $start_date = $this->input->post('start_date');
//     // $end_date = $this->input->post('end_date');

//     $start_date = '2025-04-15';
//  $end_date ='2025-04-20';
//     // Fetch filtered users
//     $users = $this->Admin_model->get_all_Users_between($start_date, $end_date);

//     if (empty($users)) {
//         echo "<script>alert('No data Found'); window.location.href = '" . base_url('my_our-all-users') . "';</script>";
//         return;
//     }

//     $fileName = 'filtered-user-report-' . date("Y-m-d-H-i-s") . '.xlsx';

//     // Load PHPExcel
//     $this->load->library('excel');
//     $objPHPExcel = new PHPExcel();
//     $sheet = $objPHPExcel->setActiveSheetIndex(0);

//     // Header row
//     $headers = [
//         'A1' => 'SI.No', 'B1' => 'User Id', 'C1' => 'Sponser', 'D1' => 'Name',
//         'E1' => 'Mobile', 'F1' => 'Password', 'G1' => 'Tnx Password', 'H1' => 'Join Date',
//         'I1' => 'Status', 'J1' => 'Top-Up', 'K1' => 'Top-Up Date', 'L1' => 'Email',
//         'M1' => 'Activation Balance', 'N1' => 'Income Balance'
//     ];

//     foreach ($headers as $cell => $title) {
//         $sheet->setCellValue($cell, $title);
//     }

//     $rowCount = 2;

//     foreach ($users as $data) {
//         $istopup = isuserTopup($data['user_id']);

//         if (empty($istopup)) {
//             $kyc = "Inactive";
//             $topupdate = "0000-00-00";
//             $topam_t = "0.00";
//         } else {
//             $kyc = "Active";
//             $topupdate = $istopup->topupdate;
//             $topam_t = (string)Sum_all_top_user($data['user_id']);
//         }

//         $main_fund = (string)user_main_funds($data['user_id']);
//         $usergrt = (string)myttlgetincome($data['user_id']);

//         // Set values (cast all to string to avoid float error)
//         $sheet->setCellValue('A' . $rowCount, (string)$data['id']);
//         $sheet->setCellValue('B' . $rowCount, (string)$data['user_id']);
//         $sheet->setCellValue('C' . $rowCount, (string)$data['sponserd_id']);
//         $sheet->setCellValue('D' . $rowCount, (string)$data['fullname']);
//         $sheet->setCellValue('E' . $rowCount, (string)$data['mobile']);
//         $sheet->setCellValue('F' . $rowCount, (string)$data['password']);
//         $sheet->setCellValue('G' . $rowCount, (string)$data['txn_password']);
//         $sheet->setCellValue('H' . $rowCount, (string)$data['register_date']);
//         $sheet->setCellValue('I' . $rowCount, (string)$kyc);
//         $sheet->setCellValue('J' . $rowCount, (string)$topam_t);
//         $sheet->setCellValue('K' . $rowCount, (string)$topupdate);
//         $sheet->setCellValue('L' . $rowCount, (string)$data['email']);
//         $sheet->setCellValue('M' . $rowCount, (string)$main_fund);
//         $sheet->setCellValue('N' . $rowCount, (string)$usergrt);

//         $rowCount++;
//     }

//     // Clear output buffer to avoid any issues with PHPExcel download
//     if (ob_get_length()) ob_end_clean();

//     // Send an alert and then redirect to the page
//     echo "<script>alert('Download Successful'); window.location.href = '" . base_url('my_our-all-users') . "';</script>";

//     // Output headers to force the download
//     header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
//     header('Content-Disposition: attachment;filename="' . $fileName . '"');
//     header('Cache-Control: max-age=0');

//     // Write the Excel file and download it
//     $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
//     $objWriter->save('php://output');
//     exit;
// }
public function get_userss_report()
{
    // Increase execution limits
    ini_set('memory_limit', '512M');
    ini_set('max_execution_time', 300);
 $start_date = $this->input->post('start_date');
 $end_date = $this->input->post('end_date');
    // $start_date = '2025-04-15';
    // $end_date   = '2025-04-20';

    $users = $this->Admin_model->get_all_Users_between($start_date, $end_date);

    if (empty($users)) {
        echo "<script>alert('No data Found'); window.location.href = '" . base_url('my_our-all-users') . "';</script>";
        return;
    }

    // Set the file name
    $fileName = 'filtered-user-report-' . date("Y-m-d-H-i-s") . '.csv';

    // Set headers to force download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="' . $fileName . '"');
    header('Cache-Control: max-age=0');

    // Open PHP output stream as file handle
    $fp = fopen('php://output', 'w');

    // CSV Header
    $header = [
        'SI.No', 'User Id', 'Sponser', 'Name', 'Mobile', 'Password', 'Tnx Password',
        'Join Date', 'Status', 'Top-Up', 'Top-Up Date', 'Email', 'Activation Balance', 'Income Balance'
    ];
    fputcsv($fp, $header);

    $si = 1;

    foreach ($users as $data) {
        $istopup = isuserTopup($data['user_id']);

        if (empty($istopup)) {
            $kyc = "Inactive";
            $topupdate = "0000-00-00";
            $topam_t = "0.00";
        } else {
            $kyc = "Active";
            $topupdate = $istopup->topupdate;
            $topam_t = (string)Sum_all_top_user($data['user_id']);
        }

        $main_fund = (string)user_main_funds($data['user_id']);
        $usergrt = (string)myttlgetincome($data['user_id']);

        // Row data
        $row = [
            $si++,
            $data['user_id'],
            $data['sponserd_id'],
            $data['fullname'],
            $data['mobile'],
            $data['password'],
            $data['txn_password'],
            $data['register_date'],
            $kyc,
            $topam_t,
            $topupdate,
            $data['email'],
            $main_fund,
            $usergrt
        ];

        fputcsv($fp, $row);
    }

    fclose($fp);
    exit;
}




public function common_fundTransfer()
{
    $data = array();
    $data['tittle'] = "Admin - Fund Transfer";
    
    // Check if the form is submitted
    if ($_POST) {
        // Define validation rules
        $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('username', 'Username', 'trim|required');
        $this->form_validation->set_rules('select_wallete_val', 'Wallet', 'trim|required');
        $this->form_validation->set_rules('widthrawal_type', 'Transaction Type', 'trim|required');
        $this->form_validation->set_rules('userid', 'UserId', 'trim|required');
        $this->form_validation->set_rules('amount', 'Amount', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('wstatus', 'Status', 'trim|required');
        
        // Check if the form validation passes
        if ($this->form_validation->run()) {
            // Get the current date
            date_default_timezone_set('Asia/Kolkata');
            $currentDate = date('Y-m-d H:i:s');
            
            // Fetch POST data
            $userId = $this->input->post('userid');
            $transactionType = $this->input->post('widthrawal_type');
            $walletTable = $this->input->post('select_wallete_val');
            
            // Prepare the data to be inserted
            $arrayInsert = array(
                'registeruser_id' => $userId,
                $transactionType => $this->input->post('amount'),
                'wdate' => $currentDate,
                'wstatus' => $this->input->post('wstatus'),
                'user_topup_forleve' => 'Admin'
            );
            
            // Call the model method to insert the data
            $creditFund = $this->Admin_model->funtTransCredit_any_table($arrayInsert, $walletTable);
            
            // Check if the insertion was successful
            if ($creditFund) {
                $this->session->set_flashdata('msg_success', 'Funds transferred successfully');
                $this->session->set_flashdata('msg_class', 'alert-success');
                redirect('fund-transer-wallet');
            } else {
                $this->session->set_flashdata('msg_invalid', 'Sorry, funds were not transferred successfully');
                $this->session->set_flashdata('msg_class', 'alert-danger');
                redirect('fund-transer-wallet');
            }
        } else {
            // If validation fails, load the form again with error messages
            $this->load->view('Admin/funds_page', $data);
        }
    } else {
        // If the form is not submitted, load the form
        $this->load->view('Admin/funds_page', $data);
    }
}
 public function manuallycrone()
    {
        $data=array();
      $data['tittle']="Withdrawal - Request List";
        $this->load->view('Admin/manually_crone', $data);
    }
    public function purcahging_statement()
    {
        $data=array();
      $data['tittle']="All purchage details";
        $this->load->view('Admin/purchase_statement', $data);
    }
    public function  get_prchase()
    {
    $user_id = $this->input->post('user_id');
    $limit = 100;
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // ------------------
    // COUNT TOTAL RECORDS
    // ------------------
    $this->db->from('ax_tbl_prchage');
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $total_records = $this->db->count_all_results();

    // ------------------
    // FETCH PAGINATED RECORDS
    // ------------------
    $this->db->from('ax_tbl_prchage');
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get();

    echo json_encode([
        'total_records' => $total_records,
        'records' => $query->result_array()
    ]);
}
public function pv_binarymatch_statement()
{
        $data=array();
        $data['tittle']="PV Matching";
        $this->load->view('Admin/pv_binarymatch', $data);
}
public function pbmatching()
{
    $user_id = $this->input->post('user_id');
    $limit = 100;
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // ------------------
    // COUNT TOTAL RECORDS
    // ------------------
    $this->db->from('pv_wallet');
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $total_records = $this->db->count_all_results();

    // ------------------
    // FETCH PAGINATED RECORDS
    // ------------------
    $this->db->from('pv_wallet');
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get();

    echo json_encode([
        'total_records' => $total_records,
        'records' => $query->result_array()
    ]);
}
public function auto_statement()
{
    $data=array();
      $data['tittle']="All purchage details";
        $this->load->view('Admin/autopoll_statement', $data);
}
public function stustuspool()
{
    $user_id = $this->input->post('user_id');
    $limit = 100;
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // ------------------
    // COUNT TOTAL RECORDS
    // ------------------
    $this->db->from('pool_statuss');
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $total_records = $this->db->count_all_results();

    // ------------------
    // FETCH PAGINATED RECORDS
    // ------------------
    $this->db->from('pool_statuss');
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get();

    echo json_encode([
        'total_records' => $total_records,
        'records' => $query->result_array()
    ]);
}
public function upgrade_auto_statement()
{
    $data=array();
      $data['tittle']="Upgrade Pool user";
        $this->load->view('Admin/autopoll_users_statement', $data);
}

public function users_pool()
{
    $user_id = $this->input->post('user_id');
    $limit = 100;
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // ------------------
    // COUNT TOTAL RECORDS
    // ------------------
    $this->db->from('success_pool_statuss');
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $total_records = $this->db->count_all_results();

    // ------------------
    // FETCH PAGINATED RECORDS
    // ------------------
    $this->db->from('success_pool_statuss');
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get();

    echo json_encode([
        'total_records' => $total_records,
        'records' => $query->result_array()
    ]);
}
public function re_prchasepv_binarymatch_statement()
{
        $data=array();
        $data['tittle']="RBPV Matching";
        $this->load->view('Admin/rbpv_binarymatch', $data);
}
public function re_prpbmatching()
{
    $user_id = $this->input->post('user_id');
    $limit = 100;
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // ------------------
    // COUNT TOTAL RECORDS
    // ------------------
    $this->db->from('rpv_wallet');
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $total_records = $this->db->count_all_results();

    // ------------------
    // FETCH PAGINATED RECORDS
    // ------------------
    $this->db->from('rpv_wallet');
    if (!empty($user_id)) {
        $this->db->like('registeruser_id', $user_id);
    }
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get();

    echo json_encode([
        'total_records' => $total_records,
        'records' => $query->result_array()
    ]);
}
// public function get_data_result( $id)
// {
//     //$id=$this->input->post('id');
//     $details=rrfund_requestdetails($id);
//     if(!empty($details))
//     {
// //$details->id
//         echo json_encode([
//         'status'=>'suucess'
//         'total_records' => $details,
//         'records' => 'asyhas'
//     ]);

//     }else{
//         echo json_encode([
//         'status'=>'error',
//          'total_records' => $details,
//         'records' => 'asyhas'
//     ]);
//     }

// }
public function get_data_result()
{
    $id = $this->input->post('id'); // get POST value

    // Fetch details (object expected)
    $details = rrrfund_requestdetails($id);

    if (!empty($details)) {
        echo json_encode($details);
    } else {
    }
}

}