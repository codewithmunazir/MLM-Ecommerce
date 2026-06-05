<?php
defined("BASEPATH") or exit("No direct script access allowed");

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library("form_validation");
        $this->load->model("Home_model");
        $this->load->model("User_model");
        $this->load->model("Tree_model");
        $this->load->helper("commonn_helper");
        $this->load->library("email");

        date_default_timezone_set("Asia/Kolkata");
    }

    public function index()
    {
        $data["title"] = "Home";
        $this->load->view("home/index", $data);
    }
    public function about()
    {
        $data["title"] = "About-us";
        $this->load->view("home/about", $data);
    }
    public function service_detials()
    {
        $data["title"] = "service_detials";
        $this->load->view("home/service-details", $data);
    }
    public function contact()
    {
        $data["title"] = "contact-us";
        $this->load->view("home/contact", $data);
    }
    public function services()
    {
        $data["title"] = "services";
        $this->load->view("home/services", $data);
    }
    public function gallery()
    {
        $data["title"] = "Home";
        $this->load->view("home/gallery", $data);
    }
    public function blog_details()
    {
        $data["title"] = "blog-details";
        $this->load->view("home/blog-details", $data);
    }
    public function faq_details()
    {
        $data["title"] = "faq-details";
        $this->load->view("home/faqs_details", $data);
    }
    public function features()
    {
        $data["title"] = "features";
        $this->load->view("home/feature_details", $data);
    }

    public function product()
    {
        $data["title"] = "product";
        $this->load->view("home/product_details", $data);
    }

    public function terms_conditions()
    {
        $data["title"] = "Terms & Conditions";
        $this->load->view("home/terms_conditions", $data);
    }


    public function sign_in()
    {
        $data = [];
        $data["title"] = "sign-in ";
        if ($_POST) {
            $this->form_validation->set_error_delimiters(
                '<div class="text-danger">',
                "</div>"
            );
            $this->form_validation->set_rules(
                "user_id",
                "User Id",
                "trim|required"
            );
            $this->form_validation->set_rules(
                "password",
                "Password",
                "required"
            );

            if ($this->form_validation->run()) {
                $user_id = $this->input->post("user_id");
                $pass = $this->input->post("password");
                $login_id = $this->Home_model->isLogin($user_id, $pass);
                //print_r($login_id);
                if ($login_id) {
                    $userdetails = getUserDetailsByspon_Id($login_id);
                    $is_activeUser = $userdetails->isactive;
                    $my_userid = $userdetails->user_id;
                    //     	$is_activeUser=1;
                    $is_validv = 1;
                    if ($is_activeUser == 1 && $is_validv == 1) {
                        //	echo "dashboard";
                        $this->session->set_userdata("user_id", $my_userid);
                        return redirect("dashboard");
                    } else {
                        $this->session->set_flashdata(
                            "msg",
                            "Your Id is block / unverified"
                        );
                        $this->session->set_flashdata(
                            "msg_class",
                            "text-danger"
                        );
                        return redirect("signin");
                    }
                } else {
                    $this->session->set_flashdata(
                        "msg",
                        "User Id password not valid"
                    );
                    $this->session->set_flashdata("msg_class", "text-danger");
                    return redirect("signin");
                }
            } else {
                $this->load->view("users/login", $data);
            }
        } else {
            $this->load->view("users/login", $data);
        }
    }
    public function directLogin($param1, $param2)
    {
        $decoded_string = urldecode($param2);
        $login_id = $this->Home_model->isLogin($param1, $decoded_string);
        if ($login_id) {
            $this->session->set_userdata("user_id", $login_id);
            return redirect("dashboard");
        }
    }
//
    //  public function sign_up($row = "fresh") {
    //     $data = [];
    //     $data["title"] = "Sign-Up";

    //     if ($row === "fresh") {
    //         $refrral = "";
    //         $name = "";
    //         $msgclass = "";
    //         $chk = "";
    //     } else {
    //         $refrral = $row;
    //         $dteailsUser = getsposerd($refrral);
    //         if (!empty($dteailsUser)) {
    //             $name = $dteailsUser->fullname;
    //             $msgclass = "text-success";
    //             $chk = 'style="display:none;"';
    //         } else {
    //             $name = "User Not Exist";
    //             $msgclass = "text-danger";
    //             $chk = 'style="display:none;"';
    //         }
    //     }

    //     $data["refral"] = $refrral;
    //     $data["name"] = $name;
    //     $data["msclass"] = $msgclass;
    //     $data["chkk"] = $chk;

    //     if ($_POST) {
    //         $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');

    //         $this->form_validation->set_rules('sponsed_id', 'Sponsor ID', 'trim|required|callback_check_valid_sponserd');
    //         $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
    //         $this->form_validation->set_rules('fullname', 'Full Name', 'trim|required');
    //         $this->form_validation->set_rules('mobile', 'Mobile', 'trim|required|exact_length[10]|is_unique[reg_table.mobile]');
    //         $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]|max_length[15]|regex_match[/^[a-zA-Z0-9@!#$%&]+$/]');
    //         $this->form_validation->set_message('regex_match', 'The {field} can only contain letters, numbers, and @!#$%& characters.');
    //         $this->form_validation->set_rules('txn_password', 'Transaction Password', 'trim|required|differs[password]');
    //         $this->form_validation->set_rules('position', 'Preferred Position', 'required|in_list[left,right]');

    //         if ($this->form_validation->run()) {
    //             $sponserd_id = $this->input->post('sponsed_id');
    //             $actual_position = strtolower($this->input->post('position'));

    //             $slot = $this->Home_model->binary_find_available_slot($sponserd_id, $actual_position);

    //             if (!$slot) {
    //                 $this->session->set_flashdata('msg_invalid', "No available position under sponsor.");
    //                 $this->session->set_flashdata('msg_class', 'alert alert-danger');
    //                 $this->load->view('users/register', $data);
    //                 return;
    //             }

    //             $parent_id = $slot['parent_idd'];
    //             $position  = $slot['position'];
    //             $user_id_n = "FSL" . mt_rand(100000, 999999);

    //             $insertDataw = [
    //                 "user_id"         => $user_id_n,
    //                 "sponserd_id"     => $sponserd_id,
    //                 "parent_idd"       => $parent_id,
    //                 "position"        => $position,
    //                 "actual_position" => $actual_position,
    //                 "email"           => $this->input->post("email"),
    //                 "mobile"          => $this->input->post("mobile"),
    //                 "fullname"        => $this->input->post("fullname"),
    //                 "password"        => password_hash($this->input->post("password"), PASSWORD_BCRYPT),
    //                 "txn_password"    => password_hash($this->input->post("txn_password"), PASSWORD_BCRYPT),
    //                 "register_date"   => date("Y-m-d H:i:s"),
    //             ];

    //             $result = $this->Home_model->binary_register_user($insertDataw);

    //             if ($result['status']) {
    //                 $data["id"] = $result['last_id'];
    //                 $user = getUserDetailsById($result['last_id']); // You must define this helper

    //                 if ($user) {
    //                     $this->load->config("email");
    //                     $to_email = $user->email;
    //                     $subject = "Welcome to Free Shopping Life!";
    //                     $message = $this->get_congratulatory_message($result['last_id']); // Define this

    //                     $this->email->from("support@freeshopping.life", "Free Shopping");
    //                     $this->email->to($to_email);
    //                     $this->email->subject($subject);
    //                     $this->email->message($message);

    //                     if ($this->email->send()) {
    //                         $data["mail_succ"] = $to_email;
    //                     } else {
    //                         $data["mail_err"] = $this->email->print_debugger();
    //                     }

    //                     $this->load->view("users/notification", $data);
    //                 } else {
    //                     echo "Registration succeeded, but user details not found.";
    //                 }
    //             } else {
    //                 $this->session->set_flashdata('msg_invalid', 'Registration failed. Try again.');
    //                 $this->session->set_flashdata('msg_class', 'alert alert-danger');
    //                 $this->load->view('users/register', $data);
    //             }
    //         } else {
    //             $this->load->view('users/register', $data);
    //         }
    //     } else {
    //         $this->load->view('users/register', $data);
    //     }
    // }
    // public function sign_up($row = "fresh") {
    // $data = [];
    // $data["title"] = "Sign-Up";

    // // ✅ Handle referral check
    // if ($row === "fresh") {
    //     $referral = "";
    //     $name = "";
    //     $msgclass = "";
    //     $chk = "";
    // } else {
    //     $referral = $row;
    //     $detailsUser = getsponsored($referral); // Make sure this function exists
    //     if (!empty($detailsUser)) {
    //         $name = $detailsUser->fullname;
    //         $msgclass = "text-success";
    //         $chk = 'style="display:none;"';
    //     } else {
    //         $name = "User Not Exist";
    //         $msgclass = "text-danger";
    //         $chk = 'style="display:none;"';
    //     }
    // }

    // $data["referral"] = $referral;
    // $data["name"] = $name;
    // $data["msclass"] = $msgclass;
    // $data["chkk"] = $chk;
    public function sign_up($row)
    {
        $data = [];
        $data["title"] = "sign-up ";
        if ($row === "fresh") {
            $refrral = "";
            $name = "";
            $msgclass = "";
            $chk = "";
        } else {
            $refrral = $row;
            $dteailsUser = getsposerd($refrral);
            if (!empty($dteailsUser)) {
                $name = $dteailsUser->fullname;
                $msgclass = "text-success";
                $chk = 'style="display:none;"';
            } else {
                $name = "User Not Exist";
                $msgclass = "text-danger";
                $chk = 'style="display:none;"';
            }
        }
        $data["refral"] = $refrral;
        $data["name"] = $name;
        $data["msclass"] = $msgclass;
        $data["chkk"] = $chk;
    if ($_POST) {
        // print_r($this->input->post());
        // echo "<br>";
        $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
          $this->form_validation->set_error_delimiters(
                '<div class="text-danger">',
                "</div>"
            );

            $this->form_validation->set_rules(
                "sponsed_id",
                "sponsed Id",
                "trim|required|callback_check_valid_sponserd"
            );
            //$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
            $this->form_validation->set_rules(
                "email",
                "Email",
                "trim|required|valid_email"
            );
            $this->form_validation->set_rules(
                "fullname",
                "Full",
                "trim|required"
            );
            //$this->form_validation->set_rules('mobile', 'Mobile', 'trim|required|min_length[10]|max_length[15]');
            //$this->form_validation->set_rules('mobile', 'Mobile', 'trim|required|min_length[10]|max_length[15]|is_unique[reg_table.mobile]');
            $this->form_validation->set_rules(
                "mobile",
                "Mobile",
                "trim|required|exact_length[10]|is_unique[reg_table.mobile]"
            );
            //$this->form_validation->set_rules('password', 'Password', 'trim|required');
            $this->form_validation->set_rules(
                "password",
                "Password",
                'required|min_length[8]|max_length[15]|regex_match[/^[a-zA-Z0-9@!#$%&]+$/]'
            );
            $this->form_validation->set_message(
                "regex_match",
                'The {field} can only contain letters, numbers, and the following special characters: @,!, #, $, %, &.'
            );

            $this->form_validation->set_rules(
                "txn_password",
                "Transaction",
                "trim|required|differs[password]"
            );
            $this->form_validation->set_rules('position', 'Position', 'required|in_list[left,right]');
        // $this->form_validation->set_rules('sponsored_id', 'Sponsor ID', 'trim|required|callback_check_valid_sponsored');
        // $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        // $this->form_validation->set_rules('fullname', 'Full Name', 'trim|required');
        // $this->form_validation->set_rules('mobile', 'Mobile', 'trim|required|exact_length[10]|is_unique[reg_table.mobile]');
        // $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]|max_length[15]|regex_match[/^[a-zA-Z0-9@!#$%&]+$/]');
        // $this->form_validation->set_message('regex_match', 'The {field} can only contain letters, numbers, and @!#$%& characters.');
        // $this->form_validation->set_rules('txn_password', 'Transaction Password', 'trim|required|differs[password]');
        // $this->form_validation->set_rules('position', 'Preferred Position', 'required|in_list[left,right]');

        if ($this->form_validation->run()) {
        	  $sponsored_id = $this->input->post('sponsed_id');
            
            $user_id = "FSL" . mt_rand(100000, 999999);
            $preferred_position = $this->input->post('position');

            $parent_idd = $this->Tree_model->find_position_by_choice($sponsored_id, $preferred_position);

		if (!$parent_idd) {
			
            
                
    			$this->session->set_flashdata('msg_invalid', 'The position (' . $preferred_position . ') is already occupied under sponsor ID: ' . $sponsored_id);
    			$this->session->set_flashdata('msg_class', 'alert alert-danger');
    				redirect('signup/' . $sponsored_id);

   				 return;
			}

            $insertData = [
                "user_id"          => $user_id,
                "sponserd_id"      => $sponsored_id,
                "parent_idd"       => $parent_idd,
                "actual_position"  => $preferred_position,
                "email"            => $this->input->post("email"),
                "mobile"           => $this->input->post("mobile"),
                "fullname"         => $this->input->post("fullname"),
                "password"         => $this->input->post("password"),
                "txn_password"     => $this->input->post("txn_password"),
                "register_date"    => date("Y-m-d H:i:s"),
            ];

           

            $result = $this->Tree_model->binary_register_usertree($insertData);

            // $sponsored_id = $this->input->post('sponsed_id');
            // $preferred_position = strtolower($this->input->post('position'));

            // $slot = $this->Home_model->binary_find_available_slot($sponsored_id, $preferred_position);

            // if (!$slot) {
            //     $this->session->set_flashdata('msg_invalid', "No available position under sponsor.");
            //     $this->session->set_flashdata('msg_class', 'alert alert-danger');
            //     $this->load->view('users/register', $data);
            //     return;
            // }

            // $user_id = "FSL" . mt_rand(100000, 999999);

            // $insertData = [
            //     "user_id"          => $user_id,
            //     "sponserd_id"     => $sponsored_id,
            //     "parent_idd"       => $slot['parent_idd'], // 👈 Use parent_idd
            //     "position"         => $slot['position'],
            //     "actual_position"  => $preferred_position,
            //     "email"            => $this->input->post("email"),
            //     "mobile"           => $this->input->post("mobile"),
            //     "fullname"         => $this->input->post("fullname"),
            //     "password"         => $this->input->post("password"),
            //     "txn_password"     => $this->input->post("txn_password"),
            //     "register_date"    => date("Y-m-d H:i:s"),
            // ];

            // $result = $this->Home_model->binary_register_user($insertData);

            if ($result['status']) {
                $data["id"] = $result['last_id'];
                $user = getUserDetailsById($result['last_id']); // Make sure this helper exists

                if ($user) {
                    $this->load->config("email");
                    $to_email = $user->email;
                    $subject = "Welcome to Free Shopping Life!";
                    $message = $this->get_congratulatory_message($result['last_id']); // Define this method

                    $this->email->from("support@freeshopping.life", "Free Shopping");
                    $this->email->to($to_email);
                    $this->email->subject($subject);
                    $this->email->message($message);

                    if ($this->email->send()) {
                        $data["mail_succ"] = $to_email;
                    } else {
                        $data["mail_err"] = $this->email->print_debugger();
                    }

                    $this->load->view("users/notification", $data);
                } else {
                    ?>
                                    <script> alert("Registration succeeded, but user details not found.");
                                    window.location="https://freeshopping.life/";
                                    // location.reload();
                                </script>
                            <?php

                    
                }
            } else {
                $data["refral"] = $this->input->post("sponsed_id");
                $this->session->set_flashdata('msg_invalid', 'Registration failed. Try again.');
                $this->session->set_flashdata('msg_class', 'alert alert-danger');
                $this->load->view('users/register', $data);
            }
        } else {
            $data["refral"] = $this->input->post("sponsed_id");
            $this->load->view('users/register', $data);
        }
    } else {
        $this->load->view('users/register', $data);
    }
}

    public function show_notification($id)
	{
		$data['id']=$id;
		$this->load->view('users/notification',$data);

	}


    public function pasword_details()
    {
        $spoid = $this->input->post("id");
        $data = getsposerd($spoid);
        if (!empty($data)) {
            echo json_encode($data);
        } else {
            echo 0;
        }
    }
    //
    public function forget_password()
    {
        $data = [];
        $data["title"] = " Forget-Password ";
        if ($_POST) {
            $this->form_validation->set_error_delimiters(
                '<div class="text-danger">',
                "</div>"
            );
            $this->form_validation->set_rules(
                "sponsed_id",
                "User Id",
                "trim|required|callback_check_valid_userid"
            );
            if ($this->form_validation->run()) {
                $user_id = $this->input->post("sponsed_id");
                $validuser = getUserDetailsByspon_Id($user_id);
                if (!empty($validuser)) {
                    $p_email = $validuser->email;
                    $passwor_details = $validuser->password;
                    $tnx_pass = $validuser->txn_password;
                    // Load your email configuration
                    $this->load->config("email");

                    // Set email details
                    $to_email = $p_email; //'devbackend333@gmail.com';  // Recipient's email address
                    $subject = "Password Reset Request for Your Account";
                    $message = $this->get_password_message(
                        $passwor_details,
                        $tnx_pass
                    ); // Your message
                    // Set the email parameters
                    $this->email->from("support@freeshopping.life ", "Free Shopping  Team"); // Sender's email address
                    $this->email->to($to_email); // Recipient's email
                    $this->email->subject($subject); // Email subject
                    $this->email->message($message); // Email message body

                    // Send the email
                    if ($this->email->send()) { ?>
			        	 			<script> alert("Your password Password has been sent your email.");
        					 		window.location="https://freeshopping.life/";
        							// location.reload();
      					 		</script>
      					 	<?php
                        //   echo 'Email sent successfully to ' . $to_email;
                        //$data['mail_succ']=$to_email;
                        //   echo 'Email sent successfully to ' . $to_email;
                        //$data['mail_succ']=$to_email;
                        } else { ?>
			        	 <script> alert("Please Enter valid Details.|| mail id is not fatch right now . ");
       							window.location="https://freeshopping.life/";
              					//location.reload();
          					</script>
			        		<?php
                        //echo 'Failed to send email.';
                        // You can also debug the email sending error by printing the error:
                        //$data['mail_err']=$this->email->print_debugger();
                        //echo 'Failed to send email.';
                        // You can also debug the email sending error by printing the error:
                        //$data['mail_err']=$this->email->print_debugger();
                        }
                    //

                    //
                }
            } else {
                // valdation
                $this->load->view("users/forgetpassword", $data);
            }
        } else {
            $this->load->view("users/forgetpassword", $data);
        }
    }
    //estrt
    private function get_password_message($passwor_details, $tnx_pass)
    {
        $messagess = "
			<html>
			<body>
				<p>Dear <b>User</b>,</p>
				<p>We received a request for your account's password details. Below is your old password:</p>
				<p><strong>Password: </strong> {$passwor_details}</p>
				<p><strong>Transaction Password: </strong> {$passwor_details}</p>
				<p>If you did not request this or believe this email was sent by mistake, please contact our support team immediately.</p>
				<p>Thank you for choosing us!</p>
				<p>Best regards,</p>
				<p>https://freeshopping.life/ Team</p>
				<p>Email: support@freeshopping.life</p>
			</body>
			</html>
		";
        return $messagess;
    }
    private function get_congratulatory_message($result_last_id)
    {
        $user = getUserDetailsById($result_last_id);
        if ($user) {
            $user1 = $user->user_id;
            $email = $user->email;
            $password = $user->password;
            $tx_password = $user->txn_password;
            $name = $user->fullname;
            $mobile = $user->mobile;
            $Doj = $user->register_date;
        }
        $message = "
            <html>
            <body>
                <p>Dear <b>User</b>,</p>
                <p>Congratulations! Your account has been successfully created.</p>
                <p>Below are your login credentials:</p>
                <p><strong>User ID: </strong> {$user1}</p>
                 <p><strong>User Name: </strong> {$name}</p>
                <p><strong>Password: </strong> {$password}</p>
                <p><strong>Transaction Password: </strong> {$tx_password}</p>
                 <p><strong>Mobile: </strong> {$mobile}</p>
                  <p><strong>DOJ: </strong> {$Doj}</p>
                <p>Please keep these details safe and do not share your password with anyone.</p>
                <p>If you have any questions or need assistance, feel free to contact our support team.</p>
                <p>Thank you for choosing us!</p>
                <p>Free Shoping Team</p>
                <p>Email: support@freeshopping.life</p>
            </body>
            </html>
        ";
        return $message;
    }

    // email end

    public function user_logout()
    {
        $this->session->unset_userdata("user_id");
        return redirect("signin");
    }
    public function getspornserd()
    {
        $spoid = $this->input->post("id");
        $data = getsposerd($spoid);
        if (!empty($data)) {
            $sponserdname = $data->fullname;
            echo $sponserdname;
        } else {
            echo 0;
        }
    }

public function seprate_valuerpv()
{
      $this->load->model('Home_model');
    $abpuser = $this->Home_model->get_all_advertiser_rpv();

    if (!empty($abpuser)) 
    {
         foreach ($abpuser as $packuser) 
        {
            $user_id = $packuser['registeruser_id'];
            $id = $packuser['id'];
            $rpv =$packuser['rpv'];
            $amt = $rpv*0.01;
            $topup=$packuser['topup_amt'];
            $retop3X=$topup*3;
            $getreciveamt=$this->Home_model->retopupincomesume($user_id, $id);
            if($retop3X> $getreciveamt)
            {
                $datarvp=array(
                        'registeruser_id' => $user_id,
                        'credit'          => $amt,
                        'wdate'           => date('Y-m-d H:i:s'),
                        'wstatus'         => 'Re-top Income',
                        'remark'          => 'RPV: ' . $rpv,
                        't_id'            => $id
                    );
                $this->Home_model->insertretopincome($datarvp);
            }else{
                $this->Home_model->update_rpvretop($id);
            }
        } 
    }
}

public function create_advertisement_income()
{
    $this->load->model('Home_model');
    $abpuser = $this->Home_model->get_all_advertuer();

    if (!empty($abpuser)) 
    {
        $insert_data = array();
        $update_data = array();
        $now = date("Y-m-d H:i:s");

        foreach ($abpuser as $packuser) 
        {
            $user_id = $packuser['registeruser_id'];
            $id = $packuser['id'];
            $apv = $packuser['apv'];

            $ttl_topup   = $this->Home_model->my5xtopup($user_id);
            $my5xincome  = income5x($user_id);

            if ($ttl_topup > $my5xincome) 
            {
                $get_numberApvrecive = $this->Home_model->count_get_apv($user_id, $id);

                if ($get_numberApvrecive < 100) 
                {
                    $amt = $apv * 0.02;
                    $final_amt = $my5xincome + $amt;

                    if ($ttl_topup >= $final_amt) {
                        $d_amt = $amt;
                    } else {
                        $d_amt = $ttl_topup - $my5xincome;
                    }

                    $insert_data[] = array(
                        'registeruser_id' => $user_id,
                        'credit'          => $d_amt,
                        'wdate'           => $now,
                        'wstatus'         => 'Advertisement Income',
                        'remark'          => 'Pack APV :' . $apv,
                        't_id'            => $id
                    );
                } 
                else 
                {
                    $update_data[] = array(
                        'id'             => $id,
                        'roi_apv_active' => 0,
                        'updtae_apv'     => $now
                    );
                }
            }
        }

        if (!empty($insert_data)) {
            $this->Home_model->insert_batch_apv_wallet($insert_data);
        }

        if (!empty($update_data)) {
            $this->Home_model->update_batch_topup($update_data);
        }
    }

    echo "Advertisement income creation completed.";
}

public function get_allDetailsr_pvv($parent_idd)
{
    $this->load->model('Treee_model');
    $team_counts = $this->Treee_model->get_side_users_array($parent_idd);

    // Check if left side exists
    if (!empty($team_counts['left_users_array'])) {
        $count_leftpv=$this->User_model->countpvmy($team_counts['left_users_array']);
     
    } else {
        $count_leftpv=0;
       }

    

    // Check if right side exists
    if (!empty($team_counts['right_users_array'])) {
         
        $count_rightpv=$this->User_model->countpvmy($team_counts['right_users_array']);
       
    } else {
        $count_rightpv=0;
        }
         return array('leftpv'=>$count_leftpv, 'right_pv'=>$count_rightpv);
  
}
public function pv_matching()
{
    $all__left_right_user=$this->Home_model->get_all_user_which_have_left_right();
                    if(!empty($all__left_right_user)){
                        foreach ($all__left_right_user as  $rt_value) {
                            $user_id=$rt_value['parent_idd'];
                            $ttl_topup   = $this->Home_model->my5xtopup($user_id);
                            $my5xincome  = income5x($user_id);

                            if ($ttl_topup > $my5xincome) 
                            {
                              
                                            $left='left';
                                            $right='right';
                                            $my_first_direct_topupleft=$this->Home_model->get_usertopup_direct_topup($user_id, $left);
                                            $my_first_direct_topupright=$this->Home_model->get_usertopup_direct_topup($user_id, $right);
                                            if($my_first_direct_topupleft==0 ||  $my_first_direct_topupright==0)
                                            {
                                                continue;
                                            }
                                            $detaisl_pvv=$this->get_allDetailsr_pvv($user_id);


                                            $all_left_pv=$detaisl_pvv['leftpv'];  //$this->Tree_model->get_left_pv($user_id);
                                            $all_right_pv=$detaisl_pvv['right_pv'];  //$this->Tree_model->get_right_pv($user_id);
                                            


                                            $used_left=$this->Home_model->user_pv($user_id, $left);
                                            $used_right=$this->Home_model->user_pv($user_id, $right);
                                            $left_pv=$all_left_pv-$used_left;
                                            $right_pv=$all_right_pv-$used_right;
                                            if($left_pv==0 || $right_pv==0)
                                            {
                                                continue;
                                            }
                                            $result_val=$this->gget_matching_point($left_pv, $right_pv, $used_left);
                                            $side_name = $result_val['name'];
                                            $matching_pv = $result_val['matching'];
                                            //

                                            if($matching_pv>0)
                                            {
                                               
                                                    if ($used_left == 0 )
                                                    {
                                                            if($side_name=='left')
                                                            {
                                                                $First_matchl=1;
                                                                $First_matchr=0;

                                                        //equal left right
                                                            }elseif ($side_name=='right') {
                                                                // code...
                                                                $First_matchl=0;
                                                                    $First_matchr=1;
                                                            }else{ // equal
                                                                $First_matchl=1;
                                                                    $First_matchr=0;

                                                            }    
                                                    }else{
                                                                   $First_matchl=0;
                                                                    $First_matchr=0;
                                                    }
                                                    
                                                        $leftt=$matching_pv+$First_matchl;
                                                        $rightt=$matching_pv+$First_matchr;
                                                        $lefttcarry=$left_pv-$leftt;
                                                        $rightcarry=$right_pv-$rightt;

                                                    $amtt=120*$matching_pv;
                                                    $final_amt = $my5xincome + $amtt;

                                                        if ($ttl_topup >= $final_amt) {
                                                            $d_amt = $amtt;
                                                        } else {
                                                            $d_amt = $ttl_topup - $my5xincome;
                                                        }
                                                    $insert_val=array('registeruser_id'=>$user_id, 
                                                        'credit'=>$d_amt,
                                                        'wdate'=>date("Y-m-d H:i:s"), 
                                                        'wstatus'=>'Binary Income', 
                                                        'remark'=>'PV Match', 
                                                        'left'=>$leftt, 
                                                        'right'=>$rightt, 
                                                        'left_carry'=>$lefttcarry,
                                                        'right_carry'=>$rightcarry,
                                                        'pv_match'=>$matching_pv,
                                                        'side'=>$side_name
                                                    );
                                                    $deduction=$d_amt*0.10;
                                                    $final=$d_amt-$deduction;
                                                    $this->Home_model->insert_pv_matching($insert_val);
                                                     $insert_valy=array(
                                                        'registeruser_id'=>$user_id, 
                                                        'credit'=>$final,
                                                        'wdate'=>date("Y-m-d H:i:s"), 
                                                        'wstatus'=>'Binary Income', 
                                                        'remark'=>"PV Match".$matching_pv,
                                                        'withdra_method'  =>"Total ₹ $d_amt , Decution ₹ $deduction   (5% Admin & 5% TDS Charge)"
                                                        
                                                        );
                                                    $this->Home_model->insert_binary_nonworking($insert_valy);
                                            }
                                           

                                            //


                            }                
                        }
                    }else{
                        echo "npthing";
                    }
}
public function gget_matching_point($left_pv, $right_pv, $used_left)
{
    // Adjust points if not used yet
    if ($used_left == 0 && $left_pv == $right_pv) {
        $left_pv -= 1;
        $right_pv -= 1;
    }

    // Matching logic
    if ($left_pv > 0 && $right_pv > 0) {
        if ($left_pv > $right_pv) {
            $name = 'left';
            $matching = $right_pv; 
        } elseif ($right_pv > $left_pv) {
            $name = 'right';
            $matching = $left_pv;
        } else {
            $name = 'equal';
            $matching = $left_pv; // or $right_pv, both are equal
        }
    } else {
        $name = 'none';
        $matching = 0;
    }

    return [
        'name' => $name,
        'matching' => $matching
    ];
}


// public function pv_matchingoldd()
// {
//                     $all__left_right_user=$this->Home_model->get_all_user_which_have_left_right();
//                     if(!empty($all__left_right_user)){
//                         foreach ($all__left_right_user as  $rt_value) {
//                             $user_id=$rt_value['parent_idd'];
//                             $ttl_topup   = $this->Home_model->my5xtopup($user_id);
//                             $my5xincome  = income5x($user_id);

//                             if ($ttl_topup > $my5xincome) 
//                             {
                              



//                                             $left='left';
//                                             $right='right';
//                                             $my_first_direct_topupleft=$this->Home_model->get_first_direct_topup($user_id, $left);
//                                             $my_first_direct_topupright=$this->Home_model->get_first_direct_topup($user_id, $right);
//                                             if($my_first_direct_topupleft==0 ||  $my_first_direct_topupright==0)
//                                             {
//                                                 continue;
//                                             }

//                                             $all_left_pv=$this->Tree_model->get_left_pv($user_id);
//                                             $all_right_pv=$this->Tree_model->get_right_pv($user_id);
//                                             // $all_left_pv=$this->Home_model->get_left_user_total_pv($user_id);
//                                             // $all_right_pv=$this->Home_model->get_right_user_total_pv($user_id);
                                            
//                                             $used_left=$this->Home_model->user_pv($user_id, $left);
//                                             $used_right=$this->Home_model->user_pv($user_id, $right);
//                                             $left_pv=$all_left_pv-$used_left;
//                                             $right_pv=$all_right_pv-$used_right;
//                                             $result_val=$this->get_matching_point($left_pv, $right_pv, $used_left);
//                                             $side_name = $result_val['name'];
//                                             $matching_pv = $result_val['matching'];
//                                             if($matching_pv>0)
//                                             {
//                                                     if($used_left==0)
//                                                     {
//                                                         if($side_name=='left')
//                                                         {
//                                                             $First_matchl=1;
//                                                             $First_matchr=0;
//                                                         }
//                                                         else{
//                                                             $First_matchl=0;
//                                                             $First_matchr=1;
                                                            
//                                                         }
//                                                     }
//                                                     else{
//                                                         $First_matchl=0;
//                                                         $First_matchr=0; 
//                                                     }



//                                                         $leftt=$matching_pv+$First_matchl;
//                                                         $rightt=$matching_pv+$First_matchr;
//                                                         $lefttcarry=$left_pv-$leftt;
//                                                         $rightcarry=$right_pv-$rightt;

//                                                     $amtt=120*$matching_pv;
//                                                     $final_amt = $my5xincome + $amtt;

//                                                         if ($ttl_topup >= $final_amt) {
//                                                             $d_amt = $amtt;
//                                                         } else {
//                                                             $d_amt = $ttl_topup - $my5xincome;
//                                                         }
//                                                     $insert_val=array('registeruser_id'=>$user_id, 
//                                                         'credit'=>$d_amt,
//                                                         'wdate'=>date("Y-m-d H:i:s"), 
//                                                         'wstatus'=>'Binary Income', 
//                                                         'remark'=>'PV Match', 
//                                                         'left'=>$leftt, 
//                                                         'right'=>$rightt, 
//                                                         'left_carry'=>$lefttcarry,
//                                                         'right_carry'=>$rightcarry,
//                                                         'pv_match'=>$matching_pv);
//                                                     $this->Home_model->insert_pv_matching($insert_val);
//                                                      $insert_valy=array(
//                                                         'registeruser_id'=>$user_id, 
//                                                         'credit'=>$amtt,
//                                                         'wdate'=>date("Y-m-d H:i:s"), 
//                                                         'wstatus'=>'Binary Income', 
//                                                         'remark'=>"PV Match".$matching_pv 
                                                        
//                                                         );
//                                                     $this->Home_model->insert_binary_nonworking($insert_valy);
//                                             }
//                             }
//                         }

//                     }else{
//                         echo "both side have no user ";
//                     }
// }
// public function get_matching_point($left_pv, $right_pv, $used_left)
// {

//     if($used_left==0)
//     {
//        $left_pv=$left_pv-1;
//        $right_pv=$right_pv-1;

//     }else{
//         $left_pv=$left_pv;
//        $right_pv=$right_pv;
//     }


//     if ($left_pv > 0 && $right_pv > 0) {
//             if ($left_pv > $right_pv) {
//                 $name = 'left';
//                 $matching = $right_pv;
//             } elseif ($right_pv > $left_pv) {
//                 $name = 'right';
//                 $matching = $left_pv;
//             } else {
//                 $name = 'equal';
//                 $matching = $left_pv; // or $right_pv (they're the same)
//             }

//     // Example output
//     return [
//         'name' => $name,
//         'matching' => $matching
//     ];
// } else {
//     return [
//         'name' => 'none',
//         'matching' => 0
//     ];
// }
// }
// public function advertisement_re_retopup_Income()
// {
//    $get_prchauser = $this->Home_model->get_retopup_history();

//     if (!empty($get_prchauser)) {
//         $insert_data = [];
//          foreach ($get_prchauser as $purchase) {
//             $id         = $purchase['id'];
//             $p_user_id  = $purchase['registeruser_id'];
//             $p_rpv      = $purchase['rpv']; 
//         } 
// }
public function advertisement_re_Purchase_Income()
{
    // Load the required model if not autoloaded
    // Fetch users with active advertisement purchases
    $get_prchauser = $this->Home_model->get_purchase_history();

    if (!empty($get_prchauser)) {
        $insert_data = [];

        foreach ($get_prchauser as $purchase) {
            $id         = $purchase['id'];
            $p_user_id  = $purchase['registeruser_id'];
            $p_rpv      = $purchase['rpv']; 
            $p_arpv     = $purchase['Arpv'];
            $ttl_topup   = $this->Home_model->my5xtopup($user_id);
            $my5xincome  = income5x($user_id);

            if ($ttl_topup > $my5xincome) 
            {
                $get_recive = $this->Home_model->get_advrtise_amtthis($p_user_id, $id);

                $ammt       = $p_arpv * 0.01;
                $tirty30x   = $p_arpv * 30;

                if ($tirty30x > $get_recive) {
                     $final_amt = $my5xincome + $ammt;

                        if ($ttl_topup >= $final_amt) {
                            $d_amt = $ammt;
                        } else {
                            $d_amt = $ttl_topup - $my5xincome;
                        }
                    $insert_data[] = array(
                        'registeruser_id' => $p_user_id,
                        'credit'          => $d_amt,
                        'wdate'           => date('Y-m-d H:i:s'),
                        'wstatus'         => 'Advertisement Re-Purchase Income',
                        'remark'          => 'RPV: ' . $p_rpv . ', ARPV: ' . $p_arpv,
                        't_id'            => $id
                    );
                } else {
                    $update_advertize = array(
                        'active'        => 0,
                        'complete_date' => date('Y-m-d H:i:s')
                    );
                    $this->Home_model->update_advertize_id($update_advertize, $id);
                }
            }
        }

        // Insert all new income records in a single batch
        if (!empty($insert_data)) {
            $this->db->insert_batch('direct_wallet', $insert_data);
        }
    }
}

public function get_allDetails_only_rpvbh($parent_idd)
{
      $this->load->model('Treee_model');
    $team_counts = $this->Treee_model->get_side_users_array($parent_idd);

    // Check if left side exists
    if (!empty($team_counts['left_users_array'])) {
        
        $count_leftrbpv=$this->User_model->countmyrvpv($team_counts['left_users_array']);
     
    } else {
        
         $count_leftrbpv=0;
    }

    

    // Check if right side exists
    if (!empty($team_counts['right_users_array'])) {
        
        
        $count_rightrbpv=$this->User_model->countmyrvpv($team_counts['right_users_array']);
        
    } else {
       
        $count_rightrbpv=0;
    }
    return array('leftrbpv'=>$count_leftrbpv, 'right_rbpv'=>$count_rightrbpv);
   
}
public function rpv_matching()
{
    $all_users = $this->Home_model->get_all_user_which_have_left_rightrpbv();

    if (!empty($all_users)) {
        foreach ($all_users as $rt_value) {
            $user_id = $rt_value['sponserd_id'];

            $ttl_topup   = $this->Home_model->my5xtopup($user_id);
            $my5xincome  = income5x($user_id);

            if ($ttl_topup > $my5xincome) 
            {
                $left = 'left';
                $right = 'right';

                $left_purchase = $this->Home_model->get_first_direct_ispurchage($user_id, $left);
                $right_purchase = $this->Home_model->get_first_direct_ispurchage($user_id, $right);

                if ($left_purchase == 0 || $right_purchase == 0) {
                    continue;
                }

                $raroal_rbpv=$this->get_allDetails_only_rpvbh($user_id);

                $total_left_rbpv =$raroal_rbpv['leftrbpv']; //$this->Tree_model->gget_left_user_total_rbpv($user_id);
                $total_right_rbpv =$raroal_rbpv['right_rbpv']; //$this->Tree_model->gget_right_user_total_rbpv($user_id);
                // $total_left_rbpv = $this->Home_model->get_left_user_total_rbpv($user_id);
                // $total_right_rbpv = $this->Home_model->get_right_user_total_rbpv($user_id);

                $used_left = $this->Home_model->user_rbpv($user_id, $left);
                $used_right = $this->Home_model->user_rbpv($user_id, $right);

                $left_rbpv = $total_left_rbpv - $used_left;
                $right_rbpv = $total_right_rbpv - $used_right;
                echo "user_id ".$user_id." left rbpv ".$left_rbpv."right rbpv".$right_rbpv."<br>";
                if ($left_rbpv < 200 || $right_rbpv < 200) {
                    continue;
                }

                $matching_pv = $this->get_matching_value($left_rbpv, $right_rbpv);

                if ($matching_pv > 0) {
                    // Optional: Save original left/right values
                    $leftt = $left_rbpv;
                    $rightt = $right_rbpv;

                    $left_carry = $left_rbpv - $matching_pv;
                    $right_carry = $right_rbpv - $matching_pv;

                    $pprbpv = $matching_pv * 60;
                    $amt = $pprbpv * 50;

                    $final_amt = $my5xincome + $amt;
                        if ($ttl_topup >= $final_amt) {
                            $d_amt = $amt;
                        } else {
                            $d_amt = $ttl_topup - $my5xincome;
                        }
                    $insert_val = [
                        'registeruser_id' => $user_id,
                        'credit' => $d_amt,
                        'wdate' => date("Y-m-d H:i:s"),
                        'wstatus' => 'Re-Purchase Binary P.V. Income',
                        'remark' => 'RBPV Match',
                        'left' => $leftt,
                        'right' => $rightt,
                        'left_carry' => $left_carry,
                        'right_carry' => $right_carry,
                        'pv_match' => $matching_pv
                    ];

                    $this->Home_model->insert_rbpv_matching($insert_val);
                }
            }
        }
    }
}

public function get_matching_value($left_rbpv, $right_rbpv, $match_point = 200) {
    if ($match_point <= 0) {
        return 0;
    }

    // Calculate how many full matches can happen on both sides
    $left_matches = floor($left_rbpv / $match_point);
    $right_matches = floor($right_rbpv / $match_point);

    // Get the number of valid full matches
    $matches = min($left_matches, $right_matches);

    // Return the total matching value
    return $matches * $match_point;
}
//
// start pool
public function process_pooll()
{
   $this->load->model("Pool_model"); 
    $users = $this->Home_model->get_alltopuuser();
    foreach ($users as $user) {
                 $id = $user['id'];
                 $user_id = $user['registeruser_id'];
                 $pool = $user['pool_no'];
                  //$team = get_peopleafterme($id, $pool);
                              log_message('info', "Processing topup ID: $id, User: $user_id, Pool: $pool");

          $this->Pool_model->process_user_pool($id, $user_id, $pool);
    }
}
public function getreeet()
{
	$id=33;
	$pool=1;
	$team = get_peopleafterme($id, $pool);
        echo $team;
}
public function process_pool()
{
    $this->load->model("Pool_model"); 
    $this->load->model("Home_model"); // Make sure this model is loaded
    $this->load->model("Autopool_model");
    $users = $this->Home_model->get_alltopuuser();
      
        

    foreach ($users as $user) {
        $id = $user['id'];
        $user_id = $user['registeruser_id'];
        $pool = $user['pool_no'];
        $depth= $this->Autopool_model->full_filled_subtree_depth($id, $pool);
        //$team = get_peopleafterme($id, $pool);
        echo "id: {$id} | user_id: {$user_id} | pool: {$pool} | team count: {$depth}<br>";
    }
}


// public function process_pool()
//     {
//          $this->load->model("Pool_model");
//         $users = $this->Home_model->get_alltopuuser();

//         foreach ($users as $user) {
//             $id = $user['id'];
//             $user_id = $user['registeruser_id'];
//             $pool = $user['pool_no'];

//             $team = get_topup_row_count($id, $pool);

//             log_message('info', "Processing topup ID: $id, User: $user_id, Pool: $pool");

//             $this->Pool_model->process_user_pool($id, $user_id, $pool, $team);
//         }

//     }

//
public function create_one_star()
    {
         $royaltyoop=0;
        $all_distit_top=$this->Home_model->getdist_royal($royaltyoop);
        //$all_distit_top=$this->Home_model->getdist();
        foreach($all_distit_top as $userrtopup) 
        {
            $spe_user=$userrtopup['user_id'];
            $user_ddtails=getUserDetailsByspon_Id($spe_user);
                $get_royall=$user_ddtails->royalty; 
               // $myBusiinesst=$user_ddtails->teambusiness;
                if ($get_royall == 0)
                {
                  
                        $count_dirctt=$this->Home_model->count_direct_user($spe_user);
                        
                        if ($count_dirctt >=10 ) {
                            $uodate=1;
                            $usriifd=$spe_user;
                            $this->Home_model->update_royaltyrank($uodate, $usriifd);

                        }
             
                }
        }
    }
    public function create_two_star()
    {
        $royaltyoop=1;
        $all_distit_top=$this->Home_model->getdist_royal($royaltyoop);
        foreach($all_distit_top as $userrtopup) 
        {
            $spe_user=$userrtopup['user_id'];
            $royalty_value=$userrtopup['royalty'];
                 $directuu=$this->Home_model->fetch_active_direct_user($spe_user);
                if(!empty($directuu))
                 {
                                    $one_star = 0;  // Initialize the count

                                // Loop through each direct child
                                foreach ($directuu as $direct_user) {
                                    // Get the user_id of each direct user
                                    $mydirect_child = $direct_user['user_id'];
                                        // Call the function to check if any children of $mydirect_child match the given royalty value
                                    //$result = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
                                    $myleg_val = $this->Home_model->count_dirct_userr_inroyal($mydirect_child, $royalty_value);
    
                                            if ($myleg_val == 1) {
                                                // If the direct user has the royalty value, count it as 1
                                                $result = 1;
                                            } else {
                                                // If not, check their children with royalty (using count_royalty_children)
                                                $total_user_count_have = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
                                                
                                                if ($total_user_count_have > 0) {
                                                    // If there are children with the royalty value, count it as 1
                                                    $result = 1;
                                                } else {
                                                    // If no children with the royalty value, count it as 0
                                                    $result = 0;
                                                }
                                            }
                                    // Add the result (1 or 0) to $cccount
                                    $one_star += $result;
                                }
                         

                                    $active_count = 0;
                                    $this->Home_model->our_count_active_team_members($spe_user, $active_count); // don't assign the result
                                  if($one_star>=10 && $active_count >= 150){
                                    $uodate=2;
                                    $usriifd=$spe_user;
                                    //echo 'user_id= '.$usriifd;
                                $this->Home_model->update_royaltyrank($uodate, $usriifd);
                                  }
                    }else{
                        continue;
                    }               
            }
    }
//
    public function create_three_star()
    {

         $royaltyoop=2;
        $all_distit_top=$this->Home_model->getdist_royal($royaltyoop);
        foreach($all_distit_top as $userrtopup) 
        {
            $spe_user=$userrtopup['user_id'];
            $royalty_value=$userrtopup['royalty'];
           // if($get_royall==2) 
             
                        $directuu=$this->Home_model->fetch_active_direct_user($spe_user);
                        //print_r($trt);
                        if(!empty($directuu))
                        {
                                    $two_star = 0;  // Initialize the count

                                // Loop through each direct child
                                foreach ($directuu as $direct_user) {
                                    // Get the user_id of each direct user
                                    $mydirect_child = $direct_user['user_id'];

                                    
                                    $myleg_val = $this->Home_model->count_dirct_userr_inroyal($mydirect_child, $royalty_value);
    
                                            if ($myleg_val == 1) {
                                                // If the direct user has the royalty value, count it as 1
                                                $result = 1;
                                            } else {
                                                // If not, check their children with royalty (using count_royalty_children)
                                                $total_user_count_have = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
                                                
                                                if ($total_user_count_have > 0) {
                                                    // If there are children with the royalty value, count it as 1
                                                    $result = 1;
                                                } else {
                                                    // If no children with the royalty value, count it as 0
                                                    $result = 0;
                                                }
                                            }

                                    // Add the result (1 or 0) to $cccount
                                    $two_star += $result;
                                }
                                
                                $active_count = 0;
                                    $this->Home_model->our_count_active_team_members($spe_user, $active_count); // don't assign the result
                                
                                 if($two_star>=10 && $active_count >= 2010){
                                    $uodate=3;
                                    $usriifd=$spe_user;
                                
                                    $this->Home_model->update_royaltyrank($uodate, $usriifd);
                                 }
                        }else{
                            continue;
                        }
                    
            }
    }
    //
    public function create_four_star()
    {

         $royaltyoop=3;
        $all_distit_top=$this->Home_model->getdist_royal($royaltyoop);
        foreach($all_distit_top as $userrtopup) 
        {
            $spe_user=$userrtopup['user_id'];
            $royalty_value=$userrtopup['royalty'];
           // if($get_royall==2) 
             
                        $directuu=$this->Home_model->fetch_active_direct_user($spe_user);
                        //print_r($trt);
                        if(!empty($directuu))
                        {
                                    $three_star = 0;  // Initialize the count

                                // Loop through each direct child
                                foreach ($directuu as $direct_user) {
                                    // Get the user_id of each direct user
                                    $mydirect_child = $direct_user['user_id'];

                                    
                                    $myleg_val = $this->Home_model->count_dirct_userr_inroyal($mydirect_child, $royalty_value);
    
                                            if ($myleg_val == 1) {
                                                // If the direct user has the royalty value, count it as 1
                                                $result = 1;
                                            } else {
                                                // If not, check their children with royalty (using count_royalty_children)
                                                $total_user_count_have = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
                                                
                                                if ($total_user_count_have > 0) {
                                                    // If there are children with the royalty value, count it as 1
                                                    $result = 1;
                                                } else {
                                                    // If no children with the royalty value, count it as 0
                                                    $result = 0;
                                                }
                                            }

                                    // Add the result (1 or 0) to $cccount
                                    $three_star += $result;
                                }
                                
                                
                                
                                 if($three_star>=10){
                                    $uodate=4;
                                    $usriifd=$spe_user;
                                
                                    $this->Home_model->update_royaltyrank($uodate, $usriifd);
                                 }
                        }else{
                            continue;
                        }
                    
            }
    }
    //
    public function create_five_star()
    {

         $royaltyoop=4;
        $all_distit_top=$this->Home_model->getdist_royal($royaltyoop);
        foreach($all_distit_top as $userrtopup) 
        {
            $spe_user=$userrtopup['user_id'];
            $royalty_value=$userrtopup['royalty'];
           // if($get_royall==2) 
             
                        $directuu=$this->Home_model->fetch_active_direct_user($spe_user);
                        //print_r($trt);
                        if(!empty($directuu))
                        {
                                    $four_star = 0;  // Initialize the count

                                // Loop through each direct child
                                foreach ($directuu as $direct_user) {
                                    // Get the user_id of each direct user
                                    $mydirect_child = $direct_user['user_id'];

                                    
                                    $myleg_val = $this->Home_model->count_dirct_userr_inroyal($mydirect_child, $royalty_value);
    
                                            if ($myleg_val == 1) {
                                                // If the direct user has the royalty value, count it as 1
                                                $result = 1;
                                            } else {
                                                // If not, check their children with royalty (using count_royalty_children)
                                                $total_user_count_have = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
                                                
                                                if ($total_user_count_have > 0) {
                                                    // If there are children with the royalty value, count it as 1
                                                    $result = 1;
                                                } else {
                                                    // If no children with the royalty value, count it as 0
                                                    $result = 0;
                                                }
                                            }

                                    // Add the result (1 or 0) to $cccount
                                    $four_star += $result;
                                }
                                
                                
                                
                                 if($four_star>=10){
                                    $uodate=5;
                                    $usriifd=$spe_user;
                                
                                    $this->Home_model->update_royaltyrank($uodate, $usriifd);
                                 }
                        }else{
                            continue;
                        }
                    
            }
    }
    public function create_six_star()
    {

         $royaltyoop=5;
        $all_distit_top=$this->Home_model->getdist_royal($royaltyoop);
        foreach($all_distit_top as $userrtopup) 
        {
            $spe_user=$userrtopup['user_id'];
            $royalty_value=$userrtopup['royalty'];
           // if($get_royall==2) 
             
                        $directuu=$this->Home_model->fetch_active_direct_user($spe_user);
                        //print_r($trt);
                        if(!empty($directuu))
                        {
                                    $five_star = 0;  // Initialize the count

                                // Loop through each direct child
                                foreach ($directuu as $direct_user) {
                                    // Get the user_id of each direct user
                                    $mydirect_child = $direct_user['user_id'];

                                    
                                    $myleg_val = $this->Home_model->count_dirct_userr_inroyal($mydirect_child, $royalty_value);
    
                                            if ($myleg_val == 1) {
                                                // If the direct user has the royalty value, count it as 1
                                                $result = 1;
                                            } else {
                                                // If not, check their children with royalty (using count_royalty_children)
                                                $total_user_count_have = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
                                                
                                                if ($total_user_count_have > 0) {
                                                    // If there are children with the royalty value, count it as 1
                                                    $result = 1;
                                                } else {
                                                    // If no children with the royalty value, count it as 0
                                                    $result = 0;
                                                }
                                            }

                                    // Add the result (1 or 0) to $cccount
                                    $five_star += $result;
                                }
                                
                                
                                
                                 if($five_star>=10){
                                    $uodate=6;
                                    $usriifd=$spe_user;
                                
                                    $this->Home_model->update_royaltyrank($uodate, $usriifd);
                                 }
                        }else{
                            continue;
                        }
                    
            }
    }
    public function create_seven_star()
    {

         $royaltyoop=6;
        $all_distit_top=$this->Home_model->getdist_royal($royaltyoop);
        foreach($all_distit_top as $userrtopup) 
        {
            $spe_user=$userrtopup['user_id'];
            $royalty_value=$userrtopup['royalty'];
           // if($get_royall==2) 
             
                        $directuu=$this->Home_model->fetch_active_direct_user($spe_user);
                        //print_r($trt);
                        if(!empty($directuu))
                        {
                                    $six_star = 0;  // Initialize the count

                                // Loop through each direct child
                                foreach ($directuu as $direct_user) {
                                    // Get the user_id of each direct user
                                    $mydirect_child = $direct_user['user_id'];

                                    
                                    $myleg_val = $this->Home_model->count_dirct_userr_inroyal($mydirect_child, $royalty_value);
    
                                            if ($myleg_val == 1) {
                                                // If the direct user has the royalty value, count it as 1
                                                $result = 1;
                                            } else {
                                                // If not, check their children with royalty (using count_royalty_children)
                                                $total_user_count_have = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
                                                
                                                if ($total_user_count_have > 0) {
                                                    // If there are children with the royalty value, count it as 1
                                                    $result = 1;
                                                } else {
                                                    // If no children with the royalty value, count it as 0
                                                    $result = 0;
                                                }
                                            }

                                    // Add the result (1 or 0) to $cccount
                                    $six_star += $result;
                                }
                                
                                
                                
                                 if($six_star>=10){
                                    $uodate=7;
                                    $usriifd=$spe_user;
                                
                                    $this->Home_model->update_royaltyrank($uodate, $usriifd);
                                 }
                        }else{
                            continue;
                        }
                    
            }
    }

    
    public function generate_royal_income()
    {
        $stauus_roi = $this->Home_model->check_Roi_stop();
        if ($stauus_roi->status == 1) {
            $today_date = date("Y-m-d H:i:s");

            // $sumoftoup=$this->Home_model->get_sum_of_topup_amt_today($today_date);
            $sumoftoup = $this->Home_model->get_last_month_topup_sum();

            if ($sumoftoup > 0) {
                // $ranknames='Silver Associate';
                // $silver=get_royalty_percent_by_rank($ranknames);
                // $get_ten_perc = 10;
                // $get_tenamt = ($get_ten_perc / 100) * $sumoftoup;
                $insert_my_royaldetaills = [
                    "today_top" => $sumoftoup,
                    "divided_amt" => $sumoftoup,
                    "create_at" => date("Y-m-d H:i:s"),
                ];
                $isst = $this->Home_model->insert_divide_r(
                    $insert_my_royaldetaills
                );
                //print_r($isst);
                if ($isst) {
                    $this->drop_royal_rval($sumoftoup);
                }
            }
        }
    }
    
    private function drop_royal_rval($sumoftoup)
{
    $starRoyalties = [];

    // Calculate royalty amount per star rank
    for ($rank = 1; $rank <= 7; $rank++) {
        $starUserCount = $this->Home_model->count_starruser_ends($rank);

        if ($starUserCount >= 1) {
            $royaltyPercent = get_royalty_percent_by_rank($rank);
            $totalAmount = ($royaltyPercent / 100) * $sumoftoup;
            $perUserAmount = $totalAmount / $starUserCount;
            $starRoyalties[$rank] = $perUserAmount;
        }
    }

    // Process each user
    $users = $this->Home_model->fetch_all_user();
    foreach ($users as $user) {
                $userId = $user["user_id"];
                $rank = $user["royalty"];
                $ttl_topup   = $this->Home_model->my5xtopup($userId);
                $my5xincome  = income5x($userId);
                if ($ttl_topup > $my5xincome) 
                {

                    $myTopSum = $this->Home_model->get_mytop_sum($userId);
                    $totalIncome = $this->Home_model->get_myall_income_sum($userId);
                    $userDetails = getUserDetailsByspon_Id($userId);

                    $qualifies = ($myTopSum * 5 > $totalIncome) && $userDetails->isactive == 1 && $userDetails->royalty_inc;

                    if ($qualifies && isset($starRoyalties[$rank])) {
                        $creditAmount = $starRoyalties[$rank];

                        $final_amt = $my5xincome + $creditAmount;

                        if ($ttl_topup >= $final_amt) {
                            $d_amt = $creditAmount;
                        } else {
                            $d_amt = $ttl_topup - $my5xincome;
                        }
                            $this->Home_model->insert_royalty([
                                "registeruser_id" => $userId,
                                "credit" => $d_amt,
                                "wdate" => date("Y-m-d H:i:s"),
                                "wstatus" => "Royalty Income",
                                "remark" => "{$rank} Star"
                            ]);
                    }
                }
    }
}

public function get_retopupincome()
{
    // $get_user_id=$this->Home_model->get_distinctrpv_topup()
    // foreach ($get_user_id as $usevalue) {
        

    // }
}
public function craete_award_rewards()
{
    $all_left_right_users = $this->Home_model->get_all_user_which_have_left_right();

    if (!empty($all_left_right_users)) {
        foreach ($all_left_right_users as $rt_value) {
            $user_id = $rt_value['sponserd_id'];
            $for_reward = $this->Home_model->getIs_getreward_pack($user_id);

            if ($for_reward < 25) {
                $left = 'left';
                $right = 'right';

                $first_topup_left = $this->Home_model->get_first_direct_topup($user_id, $left);
                $first_topup_right = $this->Home_model->get_first_direct_topup($user_id, $right);

                if ($first_topup_left == 0 || $first_topup_right == 0) {
                    continue;
                }

                $left_pv = $this->Home_model->get_left_user_total_pv($user_id);
                $right_pv = $this->Home_model->get_right_user_total_pv($user_id);
                $result_match = $this->get_matching_pointtt($left_pv, $right_pv);

                $pv_matchpv = [2, 12, 62, 162, 362, 862, 1862, 4862, 9862, 19862, 49862, 99862, 199862, 499862, 1499862, 6499862, 16499862, 46499862, 96499862, 196499862, 696499862, 1696499862, 4699499862, 9696499862, 19696499862];
                $pv_dayss = [2, 12, 42, 102, 192, 312, 462, 642, 852, 1092, 1362, 1672, 2012, 2382, 2782, 5000, 5000, 5000, 5000, 5000, 5000, 5000, 5000, 5000, 5000];
                $sallery_tag = [
                    "1 Pen With Company Name",
                    "1 Company Diary For Plan Presentation",
                    "6 Month Recharge Free With 1 GB Internet",
                    "12 Month Recharge Free With 1 GB Internet",
                    "24 Month Recharge Free With 1 GB Internet",
                    "Life Time Recharge Free With 1.5 GB Internet",
                    "You + 1 Family Member Recharge Free Life Time",
                    "Residential Light Bill for 6 Months upto 2500 Free",
                    "Residential Light Bill for 12 Months upto 5000 Free",
                    "Residential Light Bill for 24 Months upto 5000 Free",
                    "Residential Light Bill for Life Time upto 5000 Free",
                    "Fridge + Washing Machine + TV + Sofa Bed + All Kitchen Items",
                    "Foreign Trip For Husband, Wife + 2 Children Every 6 Months",
                    "1 Bike + Laptop + ₹10,000 Monthly Lifetime for Petrol",
                    "1 Car + ₹30,000 Monthly Lifetime for Petrol",
                    "1 Luxury Car + ₹50,000 Monthly Petrol for 24 Months",
                    "₹1 Lakh Monthly Team Development Hotel Expenses for 24 Months",
                    "₹2 Lakh Monthly Team Development Hotel Expenses for 24 Months",
                    "₹5 Lakh Monthly Team Development Hotel Expenses for 24 Months",
                    "₹10 Lakh Monthly Team Development Hotel Expenses for 24 Months",
                    "₹30 Lakh Monthly Team Development on Monthly Basis for 24 Months",
                    "1 Luxury Bungalow",
                    "1 Luxury Bungalow in Dubai",
                    "Every Corner Tour Free Every 3 Months (for Achievers)",
                    "₹50 Lakh Monthly to Help Indian Poor People for 24 Months"
                ];

                $pass_days = $this->Home_model->count_days_userpass($user_id);

                $req_pv = $pv_matchpv[$for_reward];
                $req_time = $pv_dayss[$for_reward];
                $tag = $sallery_tag[$for_reward];

                if ($result_match >= $req_pv && $pass_days <= $req_time) {
                    $reward_level = $for_reward + 1;

                    $insert_reward = [
                        "registeruser_id" => $user_id,
                        "wdate" => date("Y-m-d H:i:s"),
                        "wstatus" => "Award & Rewards",
                        "remark" => $tag,
                        "first_leg" => $result_match,
                        "sec_leg" => $pass_days,
                        //"all_leg" => $count_userdir,
                        "reuire_first_leg" => $req_pv,
                        "require_sec_leg" => $req_time,
                        "require_user" => $reward_level
                    ];

                    $this->Home_model->insert_rewardd($insert_reward);
                    
                }
            }
        }
    }
}


public function get_matching_pointtt($left_pv, $right_pv)
{
    if ($left_pv > 0 && $right_pv > 0) {
        if ($left_pv > $right_pv) {
            $matching = $right_pv;
        } elseif ($right_pv > $left_pv) {
            $matching = $left_pv;
        } else {
            $matching = $left_pv; // or $right_pv (they're the same)
        }
    }else{
        $matching=0;

    }
return $matching;
    
}

//
    

    

    public function check_valid_sponserd($id)
    {
        $is_avialabel = getUserDetailsByspon_Id($id);
        if (!empty($is_avialabel)) {
            return true;
        } else {
            $this->form_validation->set_message(
                "check_valid_sponserd",
                "Invalid Refferral Id"
            );
            return false;
        }
    }
    public function check_valid_userid($id)
    {
        $is_validuser = getUserDetailsByspon_Id($id);
        if (!empty($is_validuser)) {
            return true;
        } else {
            $this->form_validation->set_message(
                "check_valid_userid",
                "Invalid User Id"
            );
            return false;
        }
    }


    //strta
    public function create_atuser_topup()
{
    $sponsored_id = 'user1'; // or $this->input->post('sponsored_id');
    $preferred_position = 'right'; // strtolower($this->input->post('position'));

    $slot = $this->Home_model->binary_find_available_slot($sponsored_id, $preferred_position);

    if (!$slot) {
        $this->session->set_flashdata('msg_invalid', "No available position under sponsor.");
        $this->session->set_flashdata('msg_class', 'alert alert-danger');
        $this->load->view('users/register'); // fixed
        return;
    }

    $user_id = "FSL" . mt_rand(100000, 999999);

    $insertData = [
        "user_id"         => $user_id,
        "sponserd_id"    => $sponsored_id,  // corrected spelling
        "parent_idd"      => $slot['parent_idd'],
        "position"        => $slot['position'],
        "actual_position" => $preferred_position,
        "email"           => 'test111145@gmail.com',
        "mobile"          => '7845124578',
        "fullname"        => 'M012',
        "password"        => '12345',
        "txn_password"    => '654321',
        "register_date"   => date("Y-m-d H:i:s"),
        "istopup"         => 1,
    ];

    $result = $this->Home_model->binary_register_user($insertData);

    if ($result['status']) {
        $user = getUserDetailsById($result['last_id']);
        $node_id = $user->user_id;
        $this->yourtopupppp($node_id);
    }
}

public function yourtopupppp($node)
{
    $targe_ttopupid = $node;
            $packval = 700; //$this->input->post("roipackselect");

            $packdetals = getpackdetals($packval);
            $pack_id = $packdetals->id;
            $pack_pv = $packdetals->pv;
            $pack_APV = $packdetals->APV;
            $pack_name = $packdetals->packnm;

            $my_id ='user1';
            $my_lastTOpup = my_last_topup($targe_ttopupid);
            $last_amt = !empty($my_lastTOpup) ? $my_lastTOpup->topup_amt : 0;

            if ($packval >= $last_amt) {
                $topup = [
                    "registeruser_id" => $targe_ttopupid,
                    "topup_amt" => $packval,
                    "topupdate" => date("Y-m-d H:i:s"),
                    "pack_type" => $pack_name,
                    "pv" => $pack_pv,
                    "pack_id" => $pack_id,
                    "apv" => $pack_APV,
                    "topup_by" => $my_id,
                ];

                $result = $this->User_model->topup($topup);
                $resultidtop = $result["last_id"] ?? null;

                if ($resultidtop) {
                    $top_upId = $resultidtop;
                    $resultmsg = $result["msg"];

                    if ($resultmsg) {
                        $tranferactive = [
                            "registeruser_id" => $my_id,
                            "debit" => $packval,
                            "to_Id" => $targe_ttopupid,
                            "wdate" => date("Y-m-d H:i:s"),
                            "wstatus" => "Top-Up to " . $targe_ttopupid,
                            "show_for" => $my_id,
                        ];

                        $resulty = $this->User_model->transferfund_activewallf1($tranferactive);

                        if ($resulty) {

                             $mytopupppp = $this->User_model->check_user_topup($targe_ttopupid);
                             if($mytopupppp==1)
                             {
                                $coupon_210 = 210;
                                $coupon_175 = 175;
                                $coupon_140 = 140;
                                $coupon_105 = 105;

                                $num_counon = [5, 15, 30, 50];

                                $coupon_values = [$coupon_210, $coupon_175, $coupon_140, $coupon_105];

                                // Define the full details strings
                                $details_array = [
                                    "1-5 0% Discount On off ₹700 Shopping on any Grocery\nCOUPONS ₹210 x 5 = ₹1050",
                                    "6 to 20 25% Discount On off ₹700 Shopping on any Grocery\nCOUPONS ₹175 x 15 = ₹2625",
                                    "21 to 50 20% Discount On off ₹700 Shopping on any Grocery\nCOUPONS ₹140 x 30 = ₹4200",
                                    "51 to 100 15% Discount On off ₹700 Shopping on any Grocery\nCOUPONS ₹105 x 50 = ₹5250"
                                ];

                                $this->load->database();

                                $data_batch = array();

                                foreach ($num_counon as $index => $num) {
                                    $coupon_amount = $coupon_values[$index % count($coupon_values)];
                                    $details_text = $details_array[$index];

                                    $data_batch[] = array(
                                        'registeruser_id' => $targe_ttopupid,
                                        'Coupon_code'     => 'Coupon_' . $coupon_amount,
                                        'credit'          => $num,
                                        'details'         => $details_text,
                                        't_id'=>$top_upId,
                                        'create_at'       => date('Y-m-d H:i:s')
                                    );
                                }


                                $this->db->insert_batch('coupons', $data_batch);
                                
                             }
                           
                            

                            $category_id = $targe_ttopupid;
                            $parents_fetch = $this->User_model->get_parents_with_depth($category_id);

                            if (!empty($parents_fetch)) {
                                foreach ($parents_fetch as $parent) {
                                    if ($parent["depth"] == 0) continue;

                                    $get_teambus = getUserDetailsByspon_Id($parent["user_id"]);
                                    $team = $get_teambus->teambusiness;
                                    $updteambuns = $packval + $team;

                                    $this->User_model->update_teambusiness($updteambuns, $parent["user_id"]);
                                }
                            }

                            echo "ggod topup";
                        } else {
                           echo 'topup but transfer not done';
                        }
                    }
                }

             echo  'sorry topup not done';
            } 
}

    public function knowgetdepth($root_id, $pool_no)
    {
        $this->load->model("Autopool_model"); 
         // or any starting ID
//$filled_depth = $this->Autopool_model->full_filled_depth($root_id);
$result = $this->Autopool_model->refull_filled_subtree_depth($root_id, $pool_no);

echo "Complete depth: " . $result['depth'] . "<br>";
echo "Remaining nodes with pool_no=2: " . implode(', ', $result['remaining_nodes']);
echo "Count: " . count($result['remaining_nodes']);


    }
     public function chechpooldepth($root_id, $pool_no)
    {
        $this->load->model("Autopool_model"); 
         // or any starting ID
$depth= $this->Autopool_model->full_filled_subtree_depth($root_id, $pool_no);
 echo "Complete subtree depth: " . $depth; 
    }
	public function autopoolvalue($myid, $after_id)
	{

		
   		$this->load->model("Pool_model"); 
		$resut=$this->Pool_model->full_depth($myid, $after_id);
		print_r($resut);
	}

    // Example: yourdomain.com/tree/full_depth/1/6
    public function Ffull_depth($root_id = 1, $after = 0)
    {
        $total_nodes = 1 + (int)$after; // root + children
        $level = 0;
        $remaining_nodes = $total_nodes;

        while (true) {
            $nodes_required = pow(2, $level);

            if ($remaining_nodes >= $nodes_required) {
                $remaining_nodes -= $nodes_required;
                $level++;
            } else {
                break;
            }
        }

        $complete_depth = $level - 1; // depth = levels - 1

        echo "<h3>Binary Tree Complete Depth Calculation</h3>";
        echo "🟢 Root ID: <b>$root_id</b><br>";
        echo "🧮 Nodes After Root: <b>$after</b><br>";
        echo "🔢 Total Nodes: <b>$total_nodes</b><br>";
        echo "✅ Fully Complete Levels: <b>$level</b><br>";
        echo "🔽 Fully Complete Depth: <b>$complete_depth</b>";
    }
    public function get_amt_apck_value()
    {
        $pv=$this->input->post('pv');
        if($pv){
            $data=$this->User_model->get_pack_by_pv($pv);
        echo json_encode($data);
        }else{
            $data=null;
        echo json_encode($data);
        }
        
    }


}
