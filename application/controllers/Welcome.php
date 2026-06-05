<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		$this->load->view('ddd');
	}
public function update_bankDetails()
{
    $data = array();
    $data['title'] = "Update bank details ";
    $data['tag'] = "Bank";
    if ($_POST) {          
        $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('bank_name', 'Bank-Name', 'trim|required');
        $this->form_validation->set_rules('acc_holder_name', 'Account-Holder', 'trim|required');
        $this->form_validation->set_rules('acc_no', 'Account-No', 'trim|required');
        $this->form_validation->set_rules('confirm_acc_no', 'Confirm-Account', 'trim|required|matches[acc_no]');
        $this->form_validation->set_rules('ifsc', 'IFSC', 'trim|required');
        //$this->form_validation->set_rules('pan_file', 'First Image', 'callback_file_check_1');
        //$this->form_validation->set_rules('bank_file', 'Second Image', 'callback_file_check_2');
        $this->form_validation->set_rules('upi', 'UPI', 'trim|required');
        $this->form_validation->set_rules('pan_no', 'Pan Card No', 'trim|required|is_unique[ax_tbl_profile.pan_no]');
        if ($this->form_validation->run()) {
            $upload_data = [];
            // Configure file upload for Pan Card
            $config['upload_path'] = './uploads_kyc/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size'] = 2048; // Max file size in KB
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pan_file')) {
                $upload_data['pan_file'] = $this->upload->data('file_name');
            } else {
                $upload_data['pan_file'] = ''; // Handle error if file is not uploaded
            }

            // Configure file upload for Bank Passbook
            $config['upload_path'] = './uploads_bank/';
            $this->upload->initialize($config);

            if ($this->upload->do_upload('bank_file')) {
                $upload_data['bank_file'] = $this->upload->data('file_name');
            } else {
                $upload_data['bank_file'] = ''; // Handle error if file is not uploaded
            }
            // Process form data and save to the database (example, you need to customize this)
             $user_id = $this->session->userdata('user_id');
             $is_Bank_account = is_bankAccount($user_id);
               if (empty($is_Bank_account)) {
            	$insertbankdata = [
                		'registeruser_id' => $user_id,
                        'p_date' => date('Y-m-d H:i:s'),
                        'bank_name' => $this->input->post('bank_name'),
                        'acc_holder_name' => $this->input->post('acc_holder_name'), 
                        'acc_no' => $this->input->post('acc_no'), 
                        'ifsc' => $this->input->post('ifsc'),
                        'upi' => $this->input->post('upi'),
                        'pan_no' => $this->input->post('pan_no'), 
               			 'pan_file' => $upload_data['pan_file'],
                		'bank_file' => $upload_data['bank_file']
            	];
            		print_r($insertbankdata);
       		 }else{
        	echo "update";
       		 }
        } else {
          // valda
            $this->load->view('users/bank_profile', $data); 
        }
    } else {
        // not POST request
        $this->load->view('users/bank_profile', $data);
    }
}
}
