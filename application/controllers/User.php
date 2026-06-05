<?php
defined("BASEPATH") or exit("No direct script access allowed");
class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper("commonn_helper");
        $this->load->library("form_validation");
        $this->load->model("Home_model");
        $this->load->model("User_model");
        $this->load->model("Tree_model");
       
        $this->load->model('Treeb_model');
        
        $this->load->library("upload");
        $this->load->library("email");
        $this->load->database();
        $this->load->library("session");
        date_default_timezone_set("Asia/Kolkata");
        $this->load->library("pagination");
        if (!$this->session->userdata("user_id")) {
            return redirect("signin");
        }
    }



    // Full tree page load
    public function mshow($user_id = null) {
        if ($user_id === null) {
            $user_id = $this->session->userdata("user_id"); // default root
        }

        if ($user_id === null) {
            show_error("Please provide a root user_id.");
            return;
        }
        $data['tag']='Binary Tree';
        $data['tree'] = $this->Treeb_model->build_tree($user_id, 2); // depth 2
        $this->load->view('users/trrree', $data);
    }

    // AJAX subtree load
    public function getany_tree() {
        $parent_idd = $this->input->post('user_id') ?? $this->session->userdata("user_id");

        $tree = $this->Treeb_model->build_tree($parent_idd, 2); // depth 2
        echo json_encode($tree); // return JSON
    }


  
   public function get_allDetailsrpvb_pv($parent_idd)
{

     $this->load->model('Treee_model');
    $team_counts = $this->Treee_model->get_side_users_array($parent_idd);

    // Check if left side exists
    if (!empty($team_counts['left_users_array'])) {
        
          $leftuser = count($team_counts['left_users_array']);
        $count_leftpv=$this->User_model->countpvmy($team_counts['left_users_array']);
     
        $count_leftrbpv=$this->User_model->countmyrvpv($team_counts['left_users_array']);
     
    } else {
        $leftuser=0;
        $count_leftpv=0;
         $count_leftrbpv=0;
    }

    

    // Check if right side exists
    if (!empty($team_counts['right_users_array'])) {
        
        $rightuser = count($team_counts['right_users_array']);
         
        $count_rightpv=$this->User_model->countpvmy($team_counts['right_users_array']);
       
        $count_rightrbpv=$this->User_model->countmyrvpv($team_counts['right_users_array']);
        
    } else {
       $rightuser =0;
        $count_rightpv=0;
        $count_rightrbpv=0;
        }
         return array('leftpv'=>$count_leftpv, 'right_pv'=>$count_rightpv, 'leftrbpv'=>$count_leftrbpv, 'right_tbpv'=>$count_rightrbpv, 'heft_teams'=>$leftuser, 'right_teams'=>$rightuser);
   
}
public function get_allDetailsr_pv($parent_idd)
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
   public function get_allDetails_only_rpvb($parent_idd)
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





//    public function get_side_users_array($parent_idd)

// {
//     $this->load->model('Treee_model');

//     if ($parent_idd === null) {
//         show_error("Please provide a parent_idd (root user_id).");
//         return;
//     }

//     // get all nodes
//     $nodes = $this->Treee_model->get_all_nodes();

//     // root node
//     $root = $this->Treee_model->get_node_by_userid($parent_idd);
//     if (!$root) {
//         show_error("User {$parent_idd} not found.");
//         return;
//     }

//     // find left and right children of root
//     $children = array_filter($nodes, function($n) use ($root) {
//         return $n['parent_idd'] === $root['user_id'];
//     });

//     $left_child = null;
//     $right_child = null;
//     foreach ($children as $child) {
//         if (strtolower($child['actual_position']) == 'left') {
//             $left_child = $child;
//         } elseif (strtolower($child['actual_position']) == 'right') {
//             $right_child = $child;
//         }
//     }

//     // collect nodes recursively
//     $left_nodes = [];
//     if ($left_child) {
//         $this->collect_side_nodesss($nodes, $left_child['user_id'], $left_nodes);
//     }

//     $right_nodes = [];
//     if ($right_child) {
//         $this->collect_side_nodesss($nodes, $right_child['user_id'], $right_nodes);
//     }

//     // return only two arrays
//     return [
//         'left_users_array'  => $left_nodes,
//         'right_users_array' => $right_nodes
//     ];
// }

// private function collect_side_nodesss($nodes, $user_id, &$list)
// {
//     $list[] = $user_id;

//     $children = array_filter($nodes, function($n) use ($user_id) {
//         return $n['parent_idd'] === $user_id;
//     });

//     foreach ($children as $child) {
//         $this->collect_side_nodesss($nodes, $child['user_id'], $list);
//     }
// }

public function show_side_summary($parent_idd)
{
   // $parent_idd = $this->session->userdata("user_id");
    $this->load->model('Treee_model');
    $this->load->model('User_model');

    if ($parent_idd === null) {
        show_error("Please provide a parent_idd (root user_id).");
        return;
    }

    // get all nodes
    $nodes = $this->Treee_model->get_all_nodes();

    // root node
    $root = $this->Treee_model->get_node_by_userid($parent_idd);
    if (!$root) {
        show_error("User {$parent_idd} not found.");
        return;
    }

    // find left and right children of root
    $children = array_filter($nodes, function($n) use ($root) {
        return $n['parent_idd'] === $root['user_id'];
    });

    $left_child = null;
    $right_child = null;
    foreach ($children as $child) {
        if (strtolower($child['actual_position']) == 'left') {
            $left_child = $child;
        } elseif (strtolower($child['actual_position']) == 'right') {
            $right_child = $child;
        }
    }

    // collect nodes recursively
    $left_nodes = [];
    if ($left_child) {
        $this->collect_side_nodes($nodes, $left_child['user_id'], $left_nodes);
    }

    $right_nodes = [];
    if ($right_child) {
        $this->collect_side_nodes($nodes, $right_child['user_id'], $right_nodes);
    }

    // fetch PV sums
    $left_pv = 0;
    foreach ($left_nodes as $uid) {
        $left_pv += $this->User_model->get_my_pvsum($uid);
    }

    $right_pv = 0;
    foreach ($right_nodes as $uid) {
        $right_pv += $this->User_model->get_my_pvsum($uid);
    }

    $leftuser = count($left_nodes);
    $rightuser = count($right_nodes);

    // final output as array
    $datat = array(
        'user_left'  => $leftuser,
        'user_right' => $rightuser,
        'pv_left'    => $left_pv,
        'pv_right'   => $right_pv
    );

    return $datat;
}

private function collect_side_nodes($nodes, $user_id, &$list)
{
    $list[] = $user_id;

    $children = array_filter($nodes, function($n) use ($user_id) {
        return $n['parent_idd'] === $user_id;
    });

    foreach ($children as $child) {
        $this->collect_side_nodes($nodes, $child['user_id'], $list);
    }
}


    // greate 
public function show()
{
    $parent_idd = $this->session->userdata("user_id");
    $this->load->model('Treee_model');
    $nodes = $this->Treee_model->get_all_nodes();

    if ($parent_idd === null) {
        show_error("Please provide a parent_idd (root user_id).");
        return;
    }

    // get root node
    $root = $this->Treee_model->get_node_by_userid($parent_idd);
    if (!$root) {
        show_error("User {$parent_idd} not found.");
        return;
    }

    // build tree
    $tree = $this->build_tree($nodes, $root['user_id']);
    $data['tree'] = "<ul><li><div class='node'>{$root['user_id']}</div>{$tree}</li></ul>";

    // // get left/right users + PV sum
    $sides = $this->count_sides($nodes, $root['user_id']);

    $data['left_count']  = count($sides['left']['users']);
    $data['right_count'] = count($sides['right']['users']);
    $data['left_users']  = $sides['left']['users'];
    $data['right_users'] = $sides['right']['users'];

    $data['left_pvsum']  = $sides['left']['pvsum'];
    $data['right_pvsum'] = $sides['right']['pvsum'];

    $this->load->view('tree_view', $data);
}

private function count_sides($nodes, $root_userid)
{
    $result = [
        'left'  => ['users' => [], 'pvsum' => 0],
        'right' => ['users' => [], 'pvsum' => 0],
    ];

    // get direct children
    $children = array_filter($nodes, function($n) use ($root_userid) {
        return $n['parent_idd'] === $root_userid;
    });

    foreach ($children as $child) {
        if (strtolower($child['actual_position']) == 'left') {
            $users = $this->collect_descendants($nodes, $child['user_id']);
            array_unshift($users, $child['user_id']);
            $result['left']['users'] = $users;

            // sum PV of all users in left side
            foreach ($users as $uid) {
                $result['left']['pvsum'] += $this->User_model->get_my_pvsum($uid);
            }
        }
        if (strtolower($child['actual_position']) == 'right') {
            $users = $this->collect_descendants($nodes, $child['user_id']);
            array_unshift($users, $child['user_id']);
            $result['right']['users'] = $users;

            // sum PV of all users in right side
            foreach ($users as $uid) {
                $result['right']['pvsum'] += $this->User_model->get_my_pvsum($uid);
            }
        }
    }
    return $result;
}
private function build_tree($nodes, $parent_idd)
{
    $html = '';

    // find children of this parent
    $children = array_filter($nodes, function($n) use ($parent_idd) {
        return $n['parent_idd'] === $parent_idd;
    });

    if (!empty($children)) {
        // separate left & right
        $left  = null;
        $right = null;

        foreach ($children as $child) {
            if (strtolower($child['actual_position']) == 'left') {
                $left = $child;
            } elseif (strtolower($child['actual_position']) == 'right') {
                $right = $child;
            }
        }

        $html .= "<ul>";

        // left side (only if user exists)
        if ($left) {
            $html .= "<li><div class='node'>{$left['user_id']}</div>";
            $html .= $this->build_tree($nodes, $left['user_id']);
            $html .= "</li>";
        }

        // right side (only if user exists)
        if ($right) {
            $html .= "<li><div class='node'>{$right['user_id']}</div>";
            $html .= $this->build_tree($nodes, $right['user_id']);
            $html .= "</li>";
        }

        $html .= "</ul>";
    }

    return $html;
}


private function collect_descendants($nodes, $userid)
{
    $descendants = [];
    $children = array_filter($nodes, function($n) use ($userid) {
        return $n['parent_idd'] === $userid;
    });

    foreach ($children as $child) {
        $descendants[] = $child['user_id'];
        $descendants = array_merge($descendants, $this->collect_descendants($nodes, $child['user_id']));
    }
    return $descendants;
}


    public function getmyteamsval()
    {
        $user_id=$this->session->userdata("user_id");
        $this->load->model('Tree_model');
$team_counts = $this->Tree_model->get_left_side_user_ids($user_id);
print_r($team_counts);
   
    }
    public function get_user_dataa($user_id)
    {

$arr1 = $this->User_model->get_user_by_id($user_id);

$this->load->model('Tree_model');
// $team_counts = $this->Tree_model->count_team_memberstree($user_id);

// $left_team=$team_counts['left'];
// $right_team=$team_counts['right'];
// $pv_left=$this->Tree_model->get_left_pv($user_id);
// $pv_right=$this->Tree_model->get_right_pv($user_id);
$team_counts = $this->show_side_summary($user_id);
if (isset($team_counts['user_left'])) {
    $left_team  = $team_counts['user_left'];
    $right_team = $team_counts['user_right'];
    $pv_left    = $team_counts['pv_left'];
    $pv_right   = $team_counts['pv_right'];
} else {
    $left_team  = 0;
    $right_team = 0;
    $pv_left    = 0;
    $pv_right   = 0;
}




        $userData=array(
            'istopup'=>$arr1['istopup'],
            'fullname'=>$user_id,
            'sponserd_id'=>$arr1['sponserd_id'],
            'parent_idd'=>$arr1['parent_idd'],
            'left_team'=> $left_team,
            'right_team'=>$right_team,
            'left_pv'=>$pv_left,
            'right_pv'=>$pv_right

        );
          echo json_encode($userData);
        
    }


    public function get_user_data($user_id) {
  $arr1 = $this->User_model->get_user_by_id($user_id);

  $leftusr_id=get_my_left_node_user_id($user_id);
  if($leftusr_id)
  {
    $left_id=$leftusr_id->user_id;
    $leftteambusines=$leftusr_id->teambusiness;
    $left_own= gettopopsum($left_id);
    $finalLeft_business=$left_own+$leftteambusines;
    $arr_left=$this->User_model->count_team_member_s($left_id);
    $left_team=$arr_left+1;
  }
  else{
    $left_team=0;
    $finalLeft_business=0;
  }
  $rightusr_id=get_my_right_node_user_id($user_id);
  if(!empty($rightusr_id))
  {
    $right_id=$rightusr_id->user_id;
    $rightteambusines=$rightusr_id->teambusiness;
    $right_own= gettopopsum($right_id);
    $finalRight_business=$right_own+$rightteambusines;
    $arr_right=$this->User_model->count_team_member_s($right_id);
    $right_team=$arr_right+1;
  }
  else{
    $right_team=0;
    $finalRight_business=0;
  }
  
 $arr2=array("left_team" =>$left_team,"right_team" => $right_team,"left_team_business"=>$finalLeft_business,"right_team_business"=>$finalRight_business); 

 
  $userData = array_merge($arr1, $arr2);

  if ($userData) {
      echo json_encode($userData);
  } else {
      echo json_encode(['error' => 'User not found']);
  }
}

public function bin_show() {

       $getU_id=$this->session->userdata('user_id');
      $getuserdetail=getUserDetailsByspon_Id($getU_id);
      $user_id=$getuserdetail->user_id;
      $istopup=$getuserdetail->istopup;
        // $user_id = $this->session->userdata('id'); // Replace this with the actual logged-in user ID
        $data['tree'] = $this->User_model->get_subtree($user_id, 2);
        $data['usid']= $user_id;
        $data['istopup']=$istopup;
        $data['title']= "My Binary Tree";
        $this->load->view('users/binary_tree_view', $data);
    }
    public function subtree($user_id) {
    $subtree = $this->User_model->get_subtree($user_id, 2);
    echo json_encode($subtree);
}
   
   

    public function get_resulte($node)
    {
        echo get_max_credit($node);
        //$reslt=$this->User_model->level_income_on_video_add($user_id, $video_id, $watch_idd,$amt);
        // $reslt=$this->User_model->get_latest_wdate_by_user($node);
        // if(!empty($reslt))
        // {
        // echo $reslt->latest_wdate;
        // }else{
        //   echo "blank";
        // }
    }
    public function index()
    {
        $data = [];
        $data["title"] = "Dashbord";
        $data["tag"] = "Dashboard";
        //////////////////////////////////////////////////////////////
        $parent_id = $this->session->userdata("user_id");
        $node_id = $this->session->userdata("user_id");
        
        //

        $data["direct_user"] = $this->User_model->count_myteam_member($node_id);
        $data["my_total_income"] = 0;
        $data["mybusiness"] = 0;
        $data["userId"] = $node_id;
        // $data['team_member']=$this->User_model->count_team_member_s($node_id);
        // $data['active_no']=$active;
        //$data['inactive_no']=$inactive;
        $data["fastest_income_u"] = $this->User_model->get_fastestncom(
            $node_id
        );
        $data["ads_inco"] = $this->User_model->get_adsncom($node_id);
        $data["level_inco"] = $this->User_model->get_leveincom($node_id);
        $data["royal"] = $this->User_model->get_royalincom($node_id);
        $data["riwards"] = $this->User_model->get_rewardss($node_id);
        $data["lift_inco"] = 0;
        $data["get_3x_income"] = $this->User_model->get_all_income_sum(
            $node_id
        );
        $data["left_team"] = 0;
        $data["right_team"] = 0;
        $data["left_business"] = 0;
        $data["right_business"] = 0;
        $data["binary_bonus"] = 0;
        $data["ttl_income"] = getfunds_non_working($node_id);
        $data["ttl_activation_amt"] = getfunds($node_id);
        $data["topup_sum"] = gettopopsum($node_id);
        $data["ttl_withdra"] = withdrawal_sum_all($node_id);
        $data["fastest_income"] = $this->get_fastttest($node_id);
        // $data['sstatement']=$this->User_model->get_wallet_data($node_id);
        /////////////////////////////////////////////////////////////////////
        $this->load->view("users/index", $data);
    }


public function get_teams_detailsss()
{
    $node_id = $this->session->userdata('user_id'); // Get logged-in user ID

    $this->load->model('Treee_model');

    // Get total left/right users under this node
    $team_countss = $this->Treee_model->get_side_users_array($node_id);
    print_r($team_countss);
}
public function get_teams_details()
{
    $node_id = $this->session->userdata('user_id'); // Get logged-in user ID

    $this->load->model('Treee_model');

    // Get total left/right users under this node
    $team_countss = $this->Treee_model->get_side_users_array($node_id);
    $leftuser  = count($team_countss['left_users_array']  ?? []);
    $rightuser = count($team_countss['right_users_array'] ?? []);
    $tteam_member = $leftuser + $rightuser;

    // Get active teams from model
    $team_counts = $this->Treee_model->get_all_myleft_right_teams_mynodee($node_id);
    $active_count = !empty($team_counts) 
        ? ((int)$team_counts['left_teams'] + (int)$team_counts['right_teams']) 
        : 0;

    // Calculate inactive
    $inactive_count = max(0, $tteam_member - $active_count); // avoid negative

    // Prepare response
    $data = [
        'active_no'   => $active_count,
        'inactive_no' => $inactive_count,
        'team_member' => $tteam_member
    ];

    // Send JSON response
    echo json_encode($data);
}

// public function get_teams_details() {
//     $node_id = $this->session->userdata('user_id'); // Retrieve the user ID from session
   
//     $this->load->model('Treee_model');
//         $team_countss = $this->Treee_model->get_side_users_array($node_id);
//         $leftuser  = !empty($team_countss['left_users_array'])  ? count($team_countss['left_users_array'])  : 0;
//         $rightuser = !empty($team_countss['right_users_array']) ? count($team_countss['right_users_array']) : 0;
//         $tteam_member=$leftuser + $rightuser;
    
//         $team_counts = $this->Treee_model->get_all_myleft_right_teams_mynodee($node_id);

//         if (!empty($team_counts)) {
//             $active_count = (int)$team_counts['left_teams'] + (int)$team_counts['right_teams'];
//         } else {
//             $active_count = 0;
//         }
   
//     $inactive_count = $tteam_member-$active_count;

   
//     $data = array(
//         'active_no'   => $active_count,        // Return the active count
//         'inactive_no' => $inactive_count,      // Return the inactive count
//         'team_member' => $tteam_member        // Return additional team member data
//     );

//     // Output the data as a JSON response
//     echo json_encode($data);
// }

public function get_point_details()
{
    $node_id = $this->session->userdata('user_id'); 
    $datatop = $this->User_model->ttl_count_pv_apv($node_id);
    $myretorpv=$this->User_model->ttl_count_rpvv($node_id);

    
        $mypv = $datatop['pv'];
        $myapv = $datatop['apv'];
        $datapurch = $this->User_model->getmyrpb_arpvn_rbpv($node_id);
             // Return the inactive count
        $myrpv=$datapurch['rpv'];
         $myarpv=$datapurch['Arpv'];
        $myrbpv=$datapurch['rbpv'];
       
        // $myrbpv=$datapurch['Arpv'];
        // $myarpv=$datapurch['rbpv'];
     $data = array(
        'mypv'   => $mypv,        // Return the active count
        'myapv' => $myapv,      // Return the inactive count
        'myrpv' => $myrpv,
        'myrbpv' => $myrbpv,
        'myarpv' => $myarpv,
        'arpp'  =>$myretorpv,
        'retoppoint'=>$myretorpv   // Return additional team member data
    );

    // Output the data as a JSON response
    echo json_encode($data);
}
public function get_point_details_teams()
{
    $left='left';
    $right='right';
    $user_id = $this->session->userdata('user_id');
$getuserdatat=$this->get_allDetailsrpvb_pv($user_id); // get_allDetailsr_pv get_allDetails_only_rpvb
// print_r($getuserdatat);
// Get total and used PV
    // $left_pv=$this->Tree_model->get_left_pv($user_id);
    // $right_pv=$this->Tree_model->get_right_pv($user_id);      

   

    // // Get total and used RBPV
    // $left_rbpv = $this->Tree_model->gget_left_user_total_rbpv($user_id);
    // $right_rbpv = $this->Tree_model->gget_right_user_total_rbpv($user_id);
$left_pv=$getuserdatat['leftpv'];
    $right_pv=$getuserdatat['right_pv'];      

   

    // // Get total and used RBPV
    $left_rbpv =$getuserdatat['leftrbpv'];
    $right_rbpv =$getuserdatat['right_tbpv'];
    

     $used_leftrrpv = $this->Home_model->user_rbpv($user_id, $left);
    $used_rightrrpv = $this->Home_model->user_rbpv($user_id, $right);
    //$resltlast=get_last_rpv_details($user_id);
    // if(!empty($resltlast))
    // {

    //  $left_carryrpv=$resltlast->left_carry;
    //  $right_carryrpv=$resltlast->right_carry;
    // }else{

    //  $left_carryrpv=0; 
    //  $right_carryrpv=0;
    // }

      
    // $lasreslt_pv= get_last_pv_details($user_id); //left_carry`, `right_carry
    //  if(!empty($lasreslt_pv))
    // {

    //  $left_carrypv=$lasreslt_pv->left_carry; 
    //  $right_carrypv=$lasreslt_pv->right_carry;
    // }else{

    //  $left_carrypv=0; 
    //  $right_carrypv=0;
    // }
     $left_carryrpv=$left_rbpv-$used_leftrrpv; 
     $right_carryrpv=$right_rbpv-$used_rightrrpv;
    $used_leftpvv=$this->Home_model->user_pv($user_id, $left);
    $used_rightpvv=$this->Home_model->user_pv($user_id, $right);
     $left_carrypv=$left_pv-$used_leftpvv; 
     $right_carrypv=$right_pv-$used_rightpvv;

    $pv_matcing=$this->User_model->get_sum_pvmatch($user_id);
    $rbpv_matcing=$this->User_model->get_sum_rpvmatch($user_id);

    // Prepare data for response
    $data = array(
        'leftpv'     => $left_pv,
        'rightpv'    => $right_pv,
        'leftrbpv'   => $left_rbpv,
        'rightrbpv'  => $right_rbpv,
        
        'pv_match'   => $pv_matcing,
        'rbpv_match' => $rbpv_matcing,
        'leftcarry_pv'    => $left_carrypv,
        'leftcarryrb_pv'  => $left_carryrpv,
        'rightcarry_pv'   => $right_carrypv,
        'rightcarry_rbpv' => $right_carryrpv

    );

    // Output as JSON
    echo json_encode($data);
}



    public function get_fastttest($node_id)
    {
        $topupdatee = top_Date_get($node_id);
        if (!empty($topupdatee)) {
            $topupdate = $topupdatee->topupdate;
        } else {
            $topupdate = date("Y-m-d H:i:s");
        }
        $level1 = 1;
        $level2 = 2;
        $level3 = 3;
        $get_leve_custom_user1 = $this->Home_model->showUserTree(
            $node_id,
            $level1
        );
        if (!empty($get_leve_custom_user1)) {
            $totalTopupSumL1 = 0;
            foreach ($get_leve_custom_user1 as $user1) {
                // Assuming each user is represented by a userId field (adjust as necessary)
                $usr_id1 = $user1;
                // Get the total top-up for this user (ensure get_total_topup() is a valid function)
                $Tbusiness1 = $this->Home_model->get_mytop_sum45(
                    $usr_id1,
                    $topupdate
                );
                // Add this user's top-up to the total sum
                $totalTopupSumL1 += $Tbusiness1;
            }
            // Return or display the total sum of top-ups
            $mytBusness_val_levl1 = $totalTopupSumL1;
            //
        } else {
            $mytBusness_val_levl1 = 0;
        }
        $level_1_all_top_up = $mytBusness_val_levl1;
        //
        $get_leve_custom_user2 = $this->Home_model->showUserTree(
            $node_id,
            $level2
        );
        if (!empty($get_leve_custom_user2)) {
            $totalTopupSumL2 = 0;
            foreach ($get_leve_custom_user2 as $user2) {
                // Assuming each user is represented by a userId field (adjust as necessary)
                $usr_id2 = $user2;
                // Get the total top-up for this user (ensure get_total_topup() is a valid function)
                $Tbusiness2 = $this->Home_model->get_mytop_sum45(
                    $usr_id2,
                    $topupdate
                );
                // Add this user's top-up to the total sum
                $totalTopupSumL2 += $Tbusiness2;
            }
            // Return or display the total sum of top-ups
            $mytBusness_val_levl2 = $totalTopupSumL2;
            //
        } else {
            $mytBusness_val_levl2 = 0;
        }
        $level_2_all_top_up = $mytBusness_val_levl2;
        $get_leve_custom_user3 = $this->Home_model->showUserTree(
            $node_id,
            $level3
        );
        if (!empty($get_leve_custom_user3)) {
            $totalTopupSumL3 = 0;
            foreach ($get_leve_custom_user3 as $user3) {
                // Assuming each user is represented by a userId field (adjust as necessary)
                $usr_id3 = $user3;
                // Get the total top-up for this user (ensure get_total_topup() is a valid function)
                $Tbusiness3 = $this->Home_model->get_mytop_sum45(
                    $usr_id3,
                    $topupdate
                );
                // Add this user's top-up to the total sum
                $totalTopupSumL3 += $Tbusiness3;
            }
            // Return or display the total sum of top-ups
            $mytBusness_val_levl3 = $totalTopupSumL3;
            //
        } else {
            $mytBusness_val_levl3 = 0;
        }
        $level_3_all_top_up = $mytBusness_val_levl3;
        $all_buiness_get = [
            "fiest_leg" => $level_1_all_top_up,
            "second_leg" => $level_2_all_top_up,
            "third_leg" => $level_3_all_top_up,
        ];
        //print_r($all_buiness_get);
        return $all_buiness_get;
    }
    public function profile()
    {
        $data = [];
        $data["tag"] = "My Profile";
        $data["title"] = "profile";
        $this->load->view("users/profile", $data);
    }
    public function nominee_detisl()
    {
        $data = [];
        $data["title"] = "Nominee Detials";
        $data["tag"] = "Nominee Detials";
        $node_id = $this->session->userdata("user_id");
        $data["nominee_dss"] = $this->User_model->get_nomminee($node_id);
        if ($_POST) {
            $check_userexist = $this->User_model->get_nomminee($node_id);
            if (empty($check_userexist)) {
                $insert_nominn = [
                    "user_id" => $node_id,
                    "nominee_name" => $this->input->post("nominee_name"),
                    "nominee_relation" => $this->input->post(
                        "nominee_relation"
                    ),
                    "nominee_dob" => $this->input->post("nominee_dob"),
                    "gender" => $this->input->post("gender"),
                    "create_at" => date("Y-m-d H:i:s"),
                ];
                // print_r($insert_nominn);
                $rrrtt = $this->User_model->insert_nomineed($insert_nominn);
                if (rtt) {
                    $this->session->set_flashdata(
                        "msg_success",
                        '<strong>Profile  </strong>Nominee Updated Successfully <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button>'
                    );
                    $this->session->set_flashdata(
                        "msg_class",
                        "alert alert-success alert-dismissible fade show"
                    );
                    redirect("nominee");
                }
            }
        } else {
            $this->load->view("users/form_nomni", $data);
        }
    }
    public function change_pwd()
    {
        $data = [];
        $data["title"] = "Change Password";
        $data["tag"] = "Change Password";
        if ($_POST) {
            $this->form_validation->set_error_delimiters(
                '
<div class="text-danger">',
                '</div>
'
            );
            $this->form_validation->set_rules(
                "password",
                "Password",
                "trim|required|callback_check_password"
            );
            $this->form_validation->set_rules(
                "new_password",
                "New Password",
                'required|min_length[8]|max_length[15]|regex_match[/^[a-zA-Z0-9@!#$%&]+$/]'
            );
            $this->form_validation->set_rules(
                "repeat_npassword",
                "Repeat Password",
                "trim|required|matches[new_password]"
            );
            if ($this->form_validation->run()) {
                $id = $this->session->userdata("user_id");
                $updatePass = $this->input->post("new_password");
                $result = $this->User_model->update_paawaorduser(
                    $updatePass,
                    $id
                );
                if ($result) {
                    $this->session->set_flashdata(
                        "msg_success",
                        '<strong>Profile  </strong>Password Updated Successfully <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button>'
                    );
                    $this->session->set_flashdata(
                        "msg_class",
                        "alert alert-success alert-dismissible fade show"
                    );
                    redirect("change-password");
                } else {
                    $this->session->set_flashdata(
                        "msg_invalid",
                        '<strong>Profile  </strong>Try Again <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button> '
                    );
                    $this->session->set_flashdata(
                        "msg_class",
                        "alert alert-success alert-dismissible fade show"
                    );
                    redirect("change-password");
                }
            } else {
                $this->load->view("users/change_password", $data);
            }
        } else {
            $this->load->view("users/change_password", $data);
        }
    }
    //
    public function change_Txnpwd()
    {
        $data = [];
        $data["title"] = "Change Transaction Password";
        $data["tag"] = "Transaction Password";
        if ($_POST) {
            $this->form_validation->set_error_delimiters(
                '
<div class="text-danger">',
                '</div>
'
            );
            $this->form_validation->set_rules(
                "tnxpassword",
                "Password",
                "trim|required|callback_check_txnpassword"
            );
            $this->form_validation->set_rules(
                "tnxnew_password",
                "New Password",
                "trim|required"
            );
            $this->form_validation->set_rules(
                "repeat_tnxpassword",
                "Repeat Password",
                "trim|required|matches[tnxnew_password]"
            );
            if ($this->form_validation->run()) {
                $id = $this->session->userdata("user_id");
                $updatetnxpass = $this->input->post("tnxnew_password");
                $result = $this->User_model->update_txnpaawaorduser(
                    $updatetnxpass,
                    $id
                );
                if ($result) {
                    $this->session->set_flashdata(
                        "msg_success",
                        '<strong>Profile  </strong>Transaction Password Updated Successfully <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button>'
                    );
                    $this->session->set_flashdata(
                        "msg_class",
                        "alert alert-success alert-dismissible fade show"
                    );
                    redirect("change-txn-password");
                } else {
                    $this->session->set_flashdata(
                        "msg_invalid",
                        '<strong>Profile  </strong>Try Again <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button> '
                    );
                    $this->session->set_flashdata(
                        "msg_class",
                        "alert alert-success alert-dismissible fade show"
                    );
                    redirect("change-txn-password");
                }
            } else {
                // validation error
                $this->load->view("users/change_Txnpassword", $data);
            }
            //Array ( [tnxpassword] => [tnxnew_password] => [repeat_tnxpassword] => )
        } else {
            $this->load->view("users/change_Txnpassword", $data);
        }
    }
    //
    public function update_usdt()
    {
        $data = [];
        $data["title"] = "USDT";
        $data["tag"] = "update usdt";
        if ($_POST) {
            $user_id = $this->session->userdata("user_id");
            //   $getuser=getUserDetailsByspon_Id($getU_id);
            $is_Bank_account = is_bankAccount($user_id);
            if (empty($is_Bank_account)) {
                //     $insert_usddt= array(
                //     'registeruser_id'=>$user_id,
                //     'p_date'=>date('Y-m-d H:i:s'),
                //     'usdt_add'=>$this->input->post('usdt_add')
                //   );
                //     $resultinsert=$upd_insert_usdt=$this->User_model->insert_usddt($insert_usddt);
                //     if($resultinsert)
                //     {
                $this->session->set_flashdata(
                    "msg_success_usdt",
                    "<strong>Please update your kyc first</strong> "
                );
                $this->session->set_flashdata(
                    "msg_class",
                    "alert alert-danger alert-dismissible fade show"
                );
                redirect("update-bank");
                //}
            } else {
                $usdt_is = $is_Bank_account->usdt_add;
                $id = $is_Bank_account->id;
                if (empty($usdt_is)) {
                    $update_usddt = [
                        "usdt_add" => $this->input->post("usdt_add"),
                    ];
                    $update_us = $this->User_model->update_bank_account(
                        $update_usddt,
                        $id
                    );
                    if ($update_us) {
                        $this->session->set_flashdata(
                            "msg_success_usdt",
                            "<strong>USDT </strong>updated  Successfully"
                        );
                        $this->session->set_flashdata(
                            "msg_class",
                            "alert alert-success alert-dismissible fade show"
                        );
                        redirect("update-bank");
                    }
                } else {
                    $this->session->set_flashdata(
                        "msg_invalid_usdt",
                        "<strong>You are not </strong>Update your USDT details  again ! plsaese Contact Admin  "
                    );
                    $this->session->set_flashdata(
                        "msg_class",
                        "alert alert-danger alert-dismissible fade show"
                    );
                    redirect("update-bank");
                }
            }
        } else {
            $this->load->view("users/usdt_profile", $data);
        }
    }
    //
    public function update_bankDetails()
    {
        $data = [];
        $data["title"] = "Update bank details ";
        $data["tag"] = "Update KYC & Bank Details";
        if ($_POST) {
            $this->form_validation->set_error_delimiters(
                '
            <div class="text-danger">',
                            '</div>
            '
            );
            $this->form_validation->set_rules(
                "bank_name",
                "Bank-Name",
                "trim|required"
            );
            $this->form_validation->set_rules(
                "acc_holder_name",
                "Account-Holder",
                "trim|required"
            );
            $this->form_validation->set_rules(
                "acc_no",
                "Account-No",
                "trim|required"
            );
            $this->form_validation->set_rules(
                "confirm_acc_no",
                "Confirm-Account",
                "trim|required|matches[acc_no]"
            );
            $this->form_validation->set_rules("ifsc", "IFSC", "trim|required");
            //$this->form_validation->set_rules('pan_file', 'First Image', 'callback_file_check_1');
            //$this->form_validation->set_rules('bank_file', 'Second Image', 'callback_file_check_2');
            $this->form_validation->set_rules(
                "upi",
                "UPI",
                "trim|required|is_unique[ax_tbl_profile.upi]"
            );
            $this->form_validation->set_rules(
                "pan_no",
                "Pan Card No",
                "trim|required|is_unique[ax_tbl_profile.pan_no]"
            );
            $this->form_validation->set_rules(
                "details",
                "Full Address",
                "trim|required"
            );
            if ($this->form_validation->run()) {
                // Array to store uploaded file names
                $upload_data = [];
                // Configure file upload for Pan Card
                $config["upload_path"] = "./uploads_kyc/";
                $config["allowed_types"] = "jpg|jpeg|png|pdf";
                $config["max_size"] = 1024; // Max file size in KB
                $this->upload->initialize($config);
                // Upload Pan File
                if ($_FILES["pan_file"]["name"] != "") {
                    if ($this->upload->do_upload("pan_file")) {
                        $upload_data["pan_file"] = $this->upload->data(
                            "file_name"
                        );
                    } else {
                        $upload_data["pan_file"] = ""; // Handle error if file is not uploaded
                        $this->session->set_flashdata(
                            "msg_invalid",
                            "<strong>Pan file upload failed</strong>"
                        );
                        $this->session->set_flashdata(
                            "msg_class",
                            "alert alert-danger alert-dismissible fade show"
                        );
                        redirect("update-bank");
                        return;
                    }
                }
                // Configure file upload for Bank Passbook
                $config["upload_path"] = "./uploads_bank/";
                $this->upload->initialize($config);
                // Upload Bank File
                if ($_FILES["bank_file"]["name"] != "") {
                    if ($this->upload->do_upload("bank_file")) {
                        $upload_data["bank_file"] = $this->upload->data(
                            "file_name"
                        );
                    } else {
                        $upload_data["bank_file"] = ""; // Handle error if file is not uploaded
                        $this->session->set_flashdata(
                            "msg_invalid",
                            "<strong>Bank file upload failed</strong>"
                        );
                        $this->session->set_flashdata(
                            "msg_class",
                            "alert alert-danger alert-dismissible fade show"
                        );
                        redirect("update-bank");
                        return;
                    }
                }
                // Process form data and save to the database
                $user_id = $this->session->userdata("user_id");
                $is_Bank_account = is_bankAccount($user_id);
                if (empty($is_Bank_account)) {
                    $insertbankdata = [
                        "registeruser_id" => $user_id,
                        "p_date" => date("Y-m-d H:i:s"),
                        "bank_name" => $this->input->post("bank_name"),
                        "acc_holder_name" => $this->input->post(
                            "acc_holder_name"
                        ),
                        "acc_no" => $this->input->post("acc_no"),
                        "ifsc" => $this->input->post("ifsc"),
                        "upi" => $this->input->post("upi"),
                        "pan_no" => $this->input->post("pan_no"),
                        "pan_file" => $upload_data["pan_file"],
                        "bank_file" => $upload_data["bank_file"],
                        "address" => $this->input->post("details")

                    ];
                    // Insert data into the database
                    $insertResult = $this->User_model->insert_bank_account(
                        $insertbankdata
                    );
                    if ($insertResult) {
                        $this->session->set_flashdata(
                            "msg_success",
                            "<strong>KYC & Bank Details </strong> updated successfully"
                        );
                        $this->session->set_flashdata(
                            "msg_class",
                            "alert alert-success alert-dismissible fade show"
                        );
                        redirect("update-bank");
                    } else {
                        $this->session->set_flashdata(
                            "msg_invalid",
                            "<strong>KYC & Bank Details </strong> not added - Try Again"
                        );
                        $this->session->set_flashdata(
                            "msg_class",
                            "alert alert-danger alert-dismissible fade show"
                        );
                        redirect("update-bank");
                    }
                } else {
                    $this->session->set_flashdata(
                        "msg_invalid",
                        "<strong>Your KYC Bank Details</strong> are pending. Please contact your admin."
                    );
                    $this->session->set_flashdata(
                        "msg_class",
                        "alert alert-warning alert-dismissible fade show"
                    );
                    redirect("update-bank");
                }
            } else {
                // Validation failed, reload the form with validation errors
                $data["validation_errors"] = validation_errors();
                $this->load->view("users/bank_profile", $data);
            }
        } else {
            // not POST request
            $this->load->view("users/bank_profile", $data);
        }
    }
    //
    //team
    // direct Team
    public function getdirect()
    {
        $data = [];
        $data["title"] = "Direct Team";
        $data["tag"] = "Direct";
        $myreff = $this->session->userdata("user_id");
        $data["myreffuser"] = $this->User_model->getreffUser($myreff);
        $this->load->view("users/myreferral_list", $data);
    }
    //topup-history
    public function mytop_history()
    {
        $data = [];
        $data["title"] = "Top-up-history";
        $data["tag"] = "Top-up - History";
        $myuserid = $this->session->userdata("user_id");
        $data["topup_history"] = $this->User_model->gettophistory($myuserid);
        $this->load->view("users/top_up_history", $data);
    }
    //topup
    public function ferrr($top_upId)
    {
        $this->User_model->insert_pool_val($top_upId);
    }
    public function mytopup()
{
    $data = [];
    $data["title"] = "Top-up";
    $data["tag"] = "Top-up";
    $data["getpack"] = $this->User_model->getpack();

    if ($_POST) {
        
        date_default_timezone_set("Asia/Kolkata");

        $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules("sponsed_id", "UserId", "trim|required|callback_check_is_top_upthisId");
        $this->form_validation->set_rules("roipackselect", "Select", "trim|required|callback_check_amount_top_u");
        $this->form_validation->set_rules("tnxpass", "Transaction", "trim|required|callback_check_txnpassword");

        if ($this->form_validation->run()) {
            $targe_ttopupid = $this->input->post("sponsed_id");
            $id = $this->input->post("roipackselect");

            $packdetals = getpackdetalss($id);
            $pack_id = $packdetals->id;
              $pack_name = $packdetals->packnm;
              $packval=$packdetals->packamount1;
            $my_id = $this->session->userdata("user_id");
            $my_lastTOpup = my_last_topup($targe_ttopupid);
            $last_amt = !empty($my_lastTOpup) ? $my_lastTOpup->topup_amt : 0;

            if ($packval >= $last_amt) {
                if($last_amt>0)
                {
                    $pack_pv =0;// $packdetals->pv;
                    $pack_APV = 0;//$packdetals->APV;
                    $RPV=$packval*0.10;
                }else{
                    $pack_pv = $packdetals->pv;
                    $pack_APV = $packdetals->APV;
                    $RPV=0;
                }
                $topup = [
                    "registeruser_id" => $targe_ttopupid,
                    "topup_amt" => $packval,
                    "topupdate" => date("Y-m-d H:i:s"),
                    "pack_type" => $pack_name,
                    "pv" => $pack_pv,
                    "pack_id" => $pack_id,
                    "apv" => $pack_APV,
                    "topup_by" => $my_id,
                    "rpv"=>$RPV,
                ];

                $result = $this->User_model->topup($topup);
                $resultidtop = $result["last_id"] ?? null;

                if ($resultidtop) {
                    $top_upId = $resultidtop;
                    $resultmsg = $result["msg"];

                    if ($resultmsg) {
                        $this->load->model('Auto_poolpv_model');
                        $this->Auto_poolpv_model->insert_pool_val($top_upId);

                        // $this->User_model->insert_pool_val($top_upId);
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

                            $data["top_up_id"] = $top_upId;
                             $this->session->set_flashdata("top_up_id_stak", $top_upId);
                            redirect("top-up");
                        } else {
                            $this->session->set_flashdata("msg_invalid", "Top-up done but transfer not updated in activation account!");
                            $this->session->set_flashdata("msg_class", "alert-danger");
                            redirect("top-up");
                        }
                    }
                }

                $this->session->set_flashdata("msg_invalid", "Sorry! Top-up not confirmed, try again.");
                $this->session->set_flashdata("msg_class", "alert-danger");
                redirect("top-up");
            } else {
                $this->session->set_flashdata("msg_invalid", "Sorry! Package must be equal to or greater than ₹$last_amt.");
                $this->session->set_flashdata("msg_class", "alert-danger");
                redirect("top-up");
            }
        } else {
            // Validation failed
            $this->load->view("users/top_up_page", $data);
        }
    } else {
        // No POST data
        $this->load->view("users/top_up_page", $data);
    }
}

public function get_toptest($top_upId)
{
    //
    $data["tag"]='top-up';
    $data["top_up_id"] = $top_upId;
                            $this->load->view("users/myTop_uppop", $data);
}
    public function topup_msg_done($topup_id)
    {
        $topup_id = $topup_id;
        // $message = $this->get_topup_msgg_message($topup_id);
        // print_r($message);
        $getdtails = Last_top_Details_po_up($topup_id);
        $user1 = $getdtails->registeruser_id;
        $usrdetailstts = getUserDetailsByspon_Id($user1);
        $email = $usrdetailstts->email;
        //  $eemail='codewithmunazir@gmail.com';
        // Load your email configuration
        $this->load->config("email");
        // Set email details
        $to_email = $email; //'devbackend333@gmail.com';  // Recipient's email address
        $subject = "New Activation  for Your Account";
        $message = $this->get_topup_msgg_message($topup_id); // Your message
        // Set the email parameters
        $this->email->from("support@vanjioads.in", "Vanjiods Team"); // Sender's email address
        $this->email->to($to_email); // Recipient's email
        $this->email->subject($subject); // Email subject
        $this->email->message($message); // Email message body
        // Send the email
        if ($this->email->send()) {
            return true;
        } else {
            return true;
        }
        //
    }
    public function get_topup_msgg_message($topup_id)
    {
        $getdtails = Last_top_Details_po_up($topup_id);
        $datetime = $getdtails->topupdate;
        $user1 = $getdtails->registeruser_id;
        $topup_amt = $getdtails->topup_amt;
        $usrdetailstts = getUserDetailsByspon_Id($user1);
        $name = $usrdetailstts->fullname;
        $message = "
<html>
    <body style='font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; padding: 20px;'>
        <table role='presentation' width='100%' cellpadding='0' cellspacing='0' style='background-color: #ffffff; border-radius: 8px; max-width: 600px; margin: 0 auto; padding: 20px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);'>
            <tr>
                <td align='center'>
                    <img src='https://vanjioads.in/User_assets/assets/images/logo-dark.png' alt='Vanjio Marketing Logo' style='width: 150px; height: auto; margin-bottom: 20px;'>
                </td>
            </tr>
            <tr>
                <td>
                    <p style='font-size: 18px; color: #333;'>Hey <b>{$name}</b>!</p>
                    <p style='font-size: 16px; line-height: 1.6; color: #28a745;'>🎉🎉 Congratulations! Your account is now officially ACTIVATED with Vanjio Marketing! 🚀</p>
                    <p style='font-size: 16px; color: #333;'>You are now ready to kickstart your journey with us and unlock amazing opportunities to grow your business. Here's a quick recap of your account details:</p>
                    <ul style='font-size: 16px; color: #333;'>
                        <li><strong>User ID:</strong> {$user1}</li>
                        <li><strong>User Name:</strong> {$name}</li>
                        <li><strong>Amount Activated:</strong> ₹{$topup_amt}</li>
                        <li><strong>Activation Date:</strong> {$datetime}</li>
                    </ul>
                    <p style='font-size: 16px; color: #333;'>Get ready to explore the amazing features and take your business to the next level with Vanjio Marketing. We’re here to support you every step of the way! 💪</p>
                    <p style='font-size: 16px; color: #333;'>If you need any help or have questions, our awesome support team is just a click away. Feel free to reach out to us at <a href='mailto:support@vanjioads.in' style='color: #1a73e8;'>support@vanjioads.in</a>.</p>
                    <p style='font-size: 16px; color: #333;'>Once again, welcome aboard! 🎉 We can’t wait to see all the great things you’ll achieve with us. Let's make it happen! 🚀</p>
                </td>
            </tr>
            <tr>
                <td style='text-align: center; padding-top: 20px;'>
                    <p style='font-size: 14px; color: #777;'>With excitement,</p>
                    <p style='font-size: 14px; color: #777;'>The Vanjioads.in Team</p>
                    <p style='font-size: 14px; color: #777;'>Need assistance? Reach out to us at: <a href='mailto:support@vanjioads.in' style='color: #1a73e8;'>support@vanjioads.in</a></p>
                </td>
            </tr>
        </table>
    </body>
</html>
";
        return $message;
    }
    public function fundsTransfer_usrs()
    {
        $data = [];
        $data["title"] = "Fund Transfer User";
        $data["tag"] = "Fund transfer";
        if ($_POST) {
            //Array ( [userid] => 124578 [amount] => 100 [tnxpass] => 124545
            $this->form_validation->set_error_delimiters(
                '
<div class="text-danger">',
                '</div>
'
            );
            $this->form_validation->set_rules(
                "sponsed_id",
                "UserId",
                "trim|required|callback_check_user_valid_downline"
            );
            $this->form_validation->set_rules(
                "amount",
                "Amount",
                "trim|required|callback_check_amount"
            );
            $this->form_validation->set_rules(
                "tnxpass",
                "Transaction",
                "trim|required|callback_check_txnpassword"
            );
            if ($this->form_validation->run()) {
                $geturid = $this->session->userdata("user_id");
                $usrId = $this->input->post("sponsed_id");
                date_default_timezone_set("Asia/Kolkata");
                $cuurntdate = date("Y-m-d h:i:s");
                $tranferactive = [
                    "registeruser_id" => $geturid,
                    "debit" => $this->input->post("amount"),
                    "to_Id" => $usrId,
                    "wdate" => $cuurntdate,
                    "wstatus" => "Tranfer to " . $usrId,
                    "show_for" => $geturid,
                ];
                $getfirst = $this->User_model->transferfund_activewallf1(
                    $tranferactive
                );
                if ($getfirst) {
                    $recieve_ctive = [
                        "registeruser_id" => $usrId,
                        "credit" => $this->input->post("amount"),
                        "to_Id" => $geturid,
                        "wdate" => $cuurntdate,
                        "wstatus" => "Recieve From " . $geturid,
                        "show_for" => $usrId,
                    ];
                    $getfirst = $this->User_model->transferfund_activewallf_s2(
                        $recieve_ctive
                    );
                    if ($getfirst) {
                        //return redirect('fund_transfer_active');
                        $this->session->set_flashdata(
                            "msg_success",
                            "funds transfer successfully"
                        );
                        $this->session->set_flashdata(
                            "msg_class",
                            "alert-success"
                        );
                        redirect("fund_transfer_active");
                    }
                }
            } else {
                // valdation required field
                $this->load->view("users/active_fund_transfer", $data);
            }
        } else {
            $this->load->view("users/active_fund_transfer", $data);
        }
    }
    //
    // funds request
    public function my_fund_request()
    {
        $data = [];
        $data["title"] = "Fund Funds Request";
        $data["tag"] = "Fund Request";
        if ($_POST) {
            date_default_timezone_set("Asia/Kolkata");
            $this->form_validation->set_error_delimiters(
                '
<div class="text-danger">',
                '</div>
'
            );
            $this->form_validation->set_rules(
                "mycuren_type",
                "Select",
                "trim|required"
            );
            $this->form_validation->set_rules(
                "hash_id",
                "Hash_Id||UTR.NO ",
                "trim|required|is_unique[ax_tbl_fund_request.hash_id]"
            );
            //$this->form_validation->set_rules('file', 'File', 'callback_file_check');
            $this->form_validation->set_rules(
                "diposiramt",
                "Amount",
                "trim|required|numeric|greater_than_equal_to[700]",
                [
                    "required" => "The %s field is required.",
                    "numeric" => "The %s field must be a valid number.",
                    "greater_than_equal_to" =>
                        "The %s must be at least ₹ 700.",
                ]
            );
            //$this->form_validation->set_rules('usdt_add', 'UsDT', 'trim|required');
            if ($this->form_validation->run()) {
                $myruser_id = $this->session->userdata("user_id");
                $upload_data = [];
                // Configure file upload for Pan Card
                $config["upload_path"] = "./uploads_users/";
                $config["allowed_types"] = "jpg|jpeg|png|pdf";
                $config["max_size"] = 1024; // Max file size in KB
                $this->upload->initialize($config);
                if ($this->upload->do_upload("file")) {
                    $upload_data["file"] = $this->upload->data("file_name");
                } else {
                    $upload_data["file"] = ""; // Handle error if file is not uploaded
                }
                // $config['upload_path']="./uploads_users/";
                // $config['allowed_types']='gif|jpg|png|jpeg|pdf';
                // $this->load->library('upload',$config);
                // $this->load->library('upload',$config);
                // if($this->upload->do_upload("file")){
                // $filenamee = $this->upload->data();
                // $request_fnd = array(
                //   'registeruser_id'=>$myruser_id,
                //   'request_amt'=> $this->input->post('diposiramt'),
                //   'hash_id'=> $this->input->post('Utr_no'),
                //   'request_date'=>date('Y-m-d H:i:s'),
                //   'request_status'=>2,
                //   'fund_type'=>"INR",
                //   'Utr'=> $this->input->post('Utr_no'),
                //   'inr_amt'=>$this->input->post('diposiramt'),
                //   'reciept'=> $upload_data['file']
                // );
                $request_fnd = [
                    "registeruser_id" => $myruser_id,
                    "request_amt" => $this->input->post("diposiramt"),
                    "hash_id" => $this->input->post("hash_id"),
                    "request_date" => date("Y-m-d H:i:s"),
                    "request_status" => 2,
                    "fund_type" => $this->input->post("mycuren_type"),
                    "Utr" => $this->input->post("hash_id"),
                    "inr_amt" => $this->input->post("diposiramt"),
                    "reciept" => $upload_data["file"],
                ];
                $getfirst = $this->User_model->request_inr_funds($request_fnd);
                if ($getfirst) {
                    $this->session->set_flashdata(
                        "msg_success",
                        "<strong>Fund Request Submitted </strong>&nbsp; Successfully"
                    );
                    $this->session->set_flashdata(
                        "msg_class",
                        "alert alert-success alert-dismissible fade show"
                    );
                    redirect("funds-request");
                    //$this->load->view('users/fund_request_inr',$data);
                } else {
                    $this->session->set_flashdata(
                        "msg_invalid",
                        "<strong>Request is not complete</strong>Try Again "
                    );
                    $this->session->set_flashdata(
                        "msg_class",
                        "alert alert-danger alert-dismissible fade show"
                    );
                    // $this->load->view('users/fund_request_inr',$data);
                    redirect("funds-request");
                }
                // }else{
                //   $reerror= $this->upload->display_errors();
                //   $this->session->set_flashdata('msg_invalid','<strong>'.$reerror.'</strong><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button> ');
                //   $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');
                //  // $this->load->view('users/fund_request_inr',$data);
                //  redirect('funds-request');
                // }
                //if end
            } else {
                //validation
                $this->load->view("users/usdt_request", $data);
            }
        } else {
            $this->load->view("users/usdt_request", $data);
        }
    }
    //
    public function fundrequest_history()
    {
        $data = [];
        $data["title"] = "Fund - Request - History";
        $data["tag"] = "Funds- Request - History";
        $userid = $this->session->userdata("user_id");
        $data["fundrequest_his"] = $this->User_model->getfundrequest_history(
            $userid
        );
        $this->load->view("users/fund_request_history", $data);
    }
    //start

    public function purchase_request()
    {

        $data = [];
        $data["title"] = "Purchase - Request";
        $data["tag"] = "Purchase- Request";
        $data['product']=$this->User_model->get_product();

        if ($_POST) {
            

            // print_r($this->input->post());
            // die;
 

            date_default_timezone_set("Asia/Kolkata");
            $this->form_validation->set_error_delimiters(
                '
                <div class="text-danger">',
                                '</div>
                '
            );
             $this->form_validation->set_rules('wallett', 'Select Wallete', 'required|callback_check_all_wallete_vall');
           $this->form_validation->set_rules("Product_type", "Select", "trim|required|in_list[1,2]", ['in_list' => 'Please select a valid Product Type.']);
           $this->form_validation->set_rules(
                "mywidrowamt",
                "Amount",
                "trim|required|regex_match[/^[0-9]+$/]|greater_than_equal_to[1]",
                [
                    "required" => "The %s field is required.",
                    "regex_match" => "The %s must be a whole number.",
                    "greater_than_equal_to" => "The %s must be at least ₹ 1.",
                ]
            );
           $this->form_validation->set_rules('mtnxpass', 'Transaction', 'trim|required|callback_check_txnpassword');

            //$this->form_validation->set_rules('usdt_add', 'UsDT', 'trim|required');
            if ($this->form_validation->run()) {

                $userid = $this->session->userdata("user_id");
                 // $res_is_stop=$this->User_model->check_widdrawl_stop();
                 //  if($res_is_stop->status==1)
                 //  {
                    
                      $detils_my_lastwithd=get_my_last_purchage_d($userid);
                      if(!empty($detils_my_lastwithd))
                      {
                          $stuss=$detils_my_lastwithd->request_status; 
                      }
                      else{
                          $stuss=3;   
                        }
                      if($stuss!=2)
                      {

                //
                                
                                
                                $wllet=$this->input->post('wallett');
                                $amt=$this->input->post('mywidrowamt');
                                $prodduct=$this->input->post('Product_type');
                                if($prodduct==1)
                                {
                                    $purc='FMCG';
                                }else{
                                    $purc='Ayurvadic';
                                }



                                  

                                    //

                                    $sttrig= $this->input->post('wallett');
                                    $arrayt = explode(' ', $sttrig);
                                    $walatename=$arrayt[0];
                                    $table=$arrayt[1];
                                    $request_amt = number_format($amt, 2, '.', '');

                                    if($table=='ax_tbl_apv_wallet')
                                    {



                                                        $tlpurch=get_user_creditt_puchase($userid);
                                                        $purchase_50=$tlpurch*0.50;
                                                        $main_amount=$purchase_50-get_user_with_type_puchase($userid, $purc);
                                                                     


                                    }elseif($table=='direct_wallet')
                                    {
                                                        $tlrepurch=get_credid_ad_repurchase($user_id);
                                                        $re_purchase_50=$tlrepurch*0.50;
                                                        $main_amount=$re_purchase_50-get_user_with_type_ad_repurchase($userid, $purc);
                                    }else{

                                        $main_amount=get_amount_wid($table, $userid);
                                    }
                                    // $main_amount = get_amount_wid($table, $userid);
                                    if($main_amount>=$request_amt)
                                    {
                            

                                        $request_fnd = [
                                            "registeruser_id" => $userid,
                                            "request_amt" => $this->input->post("mywidrowamt"),
                                            "hash_id" =>$table,
                                            "request_date" => date("Y-m-d H:i:s"),
                                            "request_status" => 2,
                                            "fund_type" =>'INR', 
                                            "Utr" => $purc, 
                                            "inr_amt" =>$this->input->post("mywidrowamt"),
                                            "reciept" =>$walatename,
                                            "is_coupon" =>$this->input->post("is_coupon"),
                                            "is_discount" =>$this->input->post("is_discount")
                                        ];
                                        $getfirst = $this->User_model->purchese_request($request_fnd);
                                        if ($getfirst) {
                                                        $this->session->set_flashdata(
                                                            "msg_invalid",
                                                            "<strong>Purchase Request Submitted </strong>&nbsp; Successfully"
                                                        );
                                                        $this->session->set_flashdata(
                                                            "msg_class",
                                                            "alert alert-success alert-dismissible fade show"
                                                        );
                                                        redirect("purchase-request");
                                                    } else {
                                                        $this->session->set_flashdata(
                                                            "msg_invalid",
                                                            "<strong>Request is not complete</strong>Try Again "
                                                        );
                                                        $this->session->set_flashdata(
                                                            "msg_class",
                                                            "alert alert-danger alert-dismissible fade show"
                                                        );
                                                        redirect("purchase-request");
                                                    }

                                    }else{
                                         $this->session->set_flashdata(
                                                            "msg_invalid",
                                                            "<strong>Balance is low</strong>Try Again "
                                                        );
                                         $this->session->set_flashdata(
                                                            "msg_class",
                                                            "alert alert-danger alert-dismissible fade show"
                                                        );
                                                        redirect("purchase-request");
                                    }
                        }else{
                            $this->session->set_flashdata(
                                                            "msg_invalid",
                                                            "<strong>You Have Already Pending Request</strong>Try Again "
                                                        );
                                         $this->session->set_flashdata(
                                                            "msg_class",
                                                            "alert alert-danger alert-dismissible fade show"
                                                        );
                                                        redirect("purchase-request");
                        }
                // }else{
                //     $this->session->set_flashdata(
                //                                             "msg_invalid",
                //                                             "<strong>Purchage Te</strong>Try Again "
                //                                         );
                //                          $this->session->set_flashdata(
                //                                             "msg_class",
                //                                             "alert alert-danger alert-dismissible fade show"
                //                                         );
                //                                         redirect("purchase-request");
                // }
                                
                
            } else {
                //validation
                $this->load->view("users/purchase_request", $data);
            }
        } else {
            $this->load->view("users/purchase_requestt", $data);
        }

    }

    //end

    // public function purchase_request()
    // {

    //     $data = [];
    //     $data["title"] = "Purchase - Request";
    //     $data["tag"] = "Purchase- Request";
    //     $data['product']=$this->User_model->get_product();

    //     if ($_POST) {
    //         echo "<pre>";
    //         print_r($this->input->post());
    //         exit();


    //         date_default_timezone_set("Asia/Kolkata");
    //         $this->form_validation->set_error_delimiters(
    //             '
    //             <div class="text-danger">',
    //                             '</div>
    //             '
    //         );
    //         $this->form_validation->set_rules(
    //             "mycuren_type",
    //             "Select",
    //             "trim|required"
    //         );
    //         $this->form_validation->set_rules(
    //             "hash_id",
    //             "Hash_Id||UTR.NO ",
    //             "trim|required|is_unique[ax_tbl_fund_request.hash_id]"
    //         );
    //         //$this->form_validation->set_rules('file', 'File', 'callback_file_check');
    //         $this->form_validation->set_rules(
    //             "diposiramt",
    //             "Amount",
    //             "trim|required|numeric|greater_than_equal_to[700]",
    //             [
    //                 "required" => "The %s field is required.",
    //                 "numeric" => "The %s field must be a valid number.",
    //                 "greater_than_equal_to" =>
    //                 "The %s must be at least ₹ 700.",
    //             ]
    //         );
    //         //$this->form_validation->set_rules('usdt_add', 'UsDT', 'trim|required');
    //         if ($this->form_validation->run()) {
    //             $myruser_id = $this->session->userdata("user_id");
    //             $upload_data = [];
    //             // Configure file upload for Pan Card
    //             $config["upload_path"] = "./uploads_users/";
    //             $config["allowed_types"] = "jpg|jpeg|png|pdf";
    //             $config["max_size"] = 1024; // Max file size in KB
    //             $this->upload->initialize($config);
    //             if ($this->upload->do_upload("file")) {
    //                 $upload_data["file"] = $this->upload->data("file_name");
    //             } else {
    //                 $upload_data["file"] = ""; // Handle error if file is not uploaded
    //             }
    //             $request_fnd = [
    //                 "registeruser_id" => $myruser_id,
    //                 "request_amt" => $this->input->post("diposiramt"),
    //                 "hash_id" => $this->input->post("hash_id"),
    //                 "request_date" => date("Y-m-d H:i:s"),
    //                 "request_status" => 2,
    //                 "fund_type" => $this->input->post("mycuren_type"),
    //                 "Utr" => $this->input->post("hash_id"),
    //                 "inr_amt" => $this->input->post("diposiramt"),
    //                 "reciept" => $upload_data["file"],
    //             ];
    //             $getfirst = $this->User_model->purchese_request($request_fnd);
    //             if ($getfirst) {
    //                 $this->session->set_flashdata(
    //                     "msg_success",
    //                     "<strong>Purchase Request Submitted </strong>&nbsp; Successfully"
    //                 );
    //                 $this->session->set_flashdata(
    //                     "msg_class",
    //                     "alert alert-success alert-dismissible fade show"
    //                 );
    //                 redirect("purchase-request");
    //             } else {
    //                 $this->session->set_flashdata(
    //                     "msg_invalid",
    //                     "<strong>Request is not complete</strong>Try Again "
    //                 );
    //                 $this->session->set_flashdata(
    //                     "msg_class",
    //                     "alert alert-danger alert-dismissible fade show"
    //                 );
    //                 redirect("purchase-request");
    //             }
    //         } else {
    //             //validation
    //             $this->load->view("users/purchase_request", $data);
    //         }
    //     } else {
    //         $this->load->view("users/purchase_requestt", $data);
    //     }

    // }

    public function purchase_request_history()
    {
        $data = [];
        $data["title"] = "Purchase - Request - History";
        $data["tag"] = "Purchase- Request - History";
        $userid = $this->session->userdata("user_id");
        $data["fundrequest_his"] = $this->User_model->purchese_request_history(
            $userid
        );
        $this->load->view("users/purchase_request_history", $data);
    }
public function purchase_statement()
{
     $data = [];
        $data["title"] = "Purchase - History";
        $data["tag"] = "Purchase - History";
        $userid = $this->session->userdata("user_id");
        $data["fundrequest_state"] = $this->User_model->purchese_request_history_state(
            $userid
        );
        $this->load->view("users/purchase_statement", $data);
}

    //
    //
    public function transfer_receive_fund()
    {
        $data = [];
        $data["title"] = "Active wallet history";
        $data["tag"] = "Activation Wallet History";
        $myuserId = $this->session->userdata("user_id");
        $data["fundTran_recieve"] = $this->User_model->getTransferHistory(
            $myuserId
        );
        $this->load->view("users/fund_trans_recive_details", $data);
    }
     public function fund_transfer_history()
    {
        $data = [];
        $data["title"] = "P2P history";
        $data["tag"] = "P2P - History";
        $myuserId = $this->session->userdata("user_id");
        $data["fundp2pTran_recieve"] = $this->User_model->p2pgetTransferHistory($myuserId);
        $this->load->view("users/fund_transfer_history", $data);
    }
    
     public function getlevelbinaryteams()
    {
        $user_id = $this->session->userdata("user_id");
        $data = [];
        $data["title"] = "Our Team";
        $data["tag"] = "Our Team";
        $data["userId"] = $user_id;
        $data["our_list"] = $this->get_allDetailsrpvb_pvtt($user_id);
         
        $this->load->view("users/level_teambinary", $data);
    }
    public function craete_binary_treevalue()
    {
        $user_id = $this->session->userdata("user_id");
        $this->load->model('Treee_model');
        $team_counts = $this->Treee_model->get_side_users_array($user_id);
    }
    public function get_allDetailsrpvb_pvtt($parent_idd)
{
   // $parent_idd = $this->session->userdata("user_id");

     $this->load->model('Treee_model');
    $team_counts = $this->Treee_model->get_side_users_array($parent_idd);

    $parent_idd = $this->session->userdata("user_id");

    $this->load->model('Treee_model');
    $team_counts = $this->Treee_model->get_side_users_array($parent_idd);

    $result = [];

    // Left side
    if (!empty($team_counts['left_users_array'])) {
        foreach ($team_counts['left_users_array'] as $uid) {
            $result[] = [
                'user_id' => $uid,
                'side'    => 'left'
            ];
        }
    }

    // Right side
    if (!empty($team_counts['right_users_array'])) {
        foreach ($team_counts['right_users_array'] as $uid) {
            $result[] = [
                'user_id' => $uid,
                'side'    => 'right'
            ];
        }
    }

    return $result;
}
    public function getlevel()
    {
        $user_id = $this->session->userdata("user_id");
        $alldata = [];
        $alldata["title"] = "Our Team";
        $alldata["tag"] = "Level Team";
        $alldata["userId"] = $user_id;
        $alldata["data"] = $this->User_model->getdata_level();
        //print_r($alldata);
        $this->load->view("users/level_team", $alldata);
    }
    public function getlevell()
    {
         $data=array();    
          $data['title']="leve Team";
          $data['tag']="Level Team";  
             $this->load->model('UserTree_model');
            
            $user_id=$this->session->userdata('user_id');
            $tree = $this->UserTree_model->get_downline($user_id);
            $data['tree'] = $tree;
            $data['user_id'] = $user_id;
            $this->load->view('users/level_team', $data);  
        

    }
    //all statement
    public function all_statement()
    {
        $data = [];
        $data["tag"] = "All Transaction";
        $data["title"] = "statament";
        $node_id = $this->session->userdata("user_id");
        $data["sstatement"] = $this->User_model->get_wallet_data($node_id);
        $this->load->view("users/all_statement", $data);
    }
    // mail
    public function supportInbox()
    {
        $data = [];
        $data["tag"] = "Inbox";
        $data["title"] = "Inbox";
        $my_userid = $this->session->userdata("user_id");
        $data["inbox_box"] = $this->User_model->get_inboxboxmail($my_userid);
        $this->load->view("users/inbox", $data);
    }
    public function supportOutbox()
    {
        $data = [];
        $data["tag"] = "Outbox";
        $data["title"] = "Outbox";
        $my_userid = $this->session->userdata("user_id");
        $data["outbox"] = $this->User_model->get_outboxmail($my_userid);
        $this->load->view("users/outbox", $data);
    }
    public function mail_page($row)
    {
        $mycht_id = $row;
        $datar = [];
        $datar["tag"] = "Mail";
        $datar["title"] = "mail show";
        $datar["mymail"] = $this->User_model->mymail($mycht_id);
        $this->load->view("users/mail_show", $datar);
    }
    public function hide_mail($row)
    {
        $mycht_id = $row;
        $update = $this->User_model->hide_mymail($mycht_id);
        if ($update) {
            redirect("support-outbox");
        } else {
            redirect("support-outbox");
        }
    }
    public function supportEmail()
    {
        $data = [];
        $data["tag"] = "Compose";
        $data["title"] = "Compose mail";
        if ($_POST) {
            $this->form_validation->set_error_delimiters(
                '
<div class="text-danger">',
                '</div>
'
            );
            $this->form_validation->set_rules(
                "subject",
                "Subject",
                "trim|required"
            );
            $this->form_validation->set_rules(
                "message",
                "Message",
                "trim|required"
            );
            if ($this->form_validation->run()) {
                $nodet_id = $this->session->userdata("user_id");
                $cht_key = bin2hex(random_bytes(5));
                $nodet_id = $this->session->userdata("user_id");
                $emailcompose = [
                    "registeruser_id" => $nodet_id,
                    "subject" => $this->input->post("subject"),
                    "description" => $this->input->post("message"),
                    "mail_to" => $this->input->post("emailto"),
                    "create_date" => date("Y-m-d H:i:s"),
                    "chat_key" => $cht_key,
                ];
                $result = $this->User_model->compose_email($emailcompose);
                if ($result) {
                    $this->session->set_flashdata(
                        "msg_successemail",
                        "<strong>Request done !</strong> Successfully"
                    );
                    $this->session->set_flashdata(
                        "msg_class",
                        "alert alert-success alert-dismissible fade show"
                    );
                    redirect("support-email");
                } else {
                    $this->session->set_flashdata(
                        "msg_invalidemail",
                        "<strong>sorry !</strong> requets arise but wallet balance no deduct."
                    );
                    $this->session->set_flashdata(
                        "msg_class",
                        "alert alert-danger alert-dismissible fade show"
                    );
                    redirect("support-email");
                }
            } else {
                //validatio
                $this->load->view("users/write_email", $data);
            }
        } else {
            $this->load->view("users/write_email", $data);
        }
    }
    //withdrawal-history
    public function get_reejct_width()
    {
        $data = [];
        $data["title"] = "My Reject History";
        $data["tag"] = "Refund Withdrawal History ";
        $user_id = $this->session->userdata("user_id");
        $data[
            "refund_withdrawal_history"
        ] = $this->User_model->get_reejct_widthrw($user_id);
        $this->load->view("users/refund_mywithdrawl_history", $data);
    }
    public function my_withdrawl_history()
    {
        $data = [];
        $data["title"] = "My Withdrawal History";
        $data["tag"] = "Withdrawal History ";
        $user_id = $this->session->userdata("user_id");
        $data["withdrawal_history"] = $this->User_model->getwithdrawal_history(
            $user_id
        );
        $this->load->view("users/mywithdrawl_history", $data);
    }
    //start
    // public function withdrawal_request()
    // {
    //     $data = [];
    //     $data["title"] = "Withdrawal";
    //     $data["tag"] = "Withdrawal Request ";
    //     $user_id = $this->session->userdata("user_id");
    //     $is_Bank_account = is_bankAccount($user_id);
    //     $data["bank_details"] = $is_Bank_account;
    //     if ($_POST) {
    //         // print_r($this->input->post());
    //         // exit();
    //         // Array ( [wallte_name] => Non-working ax_tbl_nonworking 37.50 [widthrawal_type] => Withdrawal [currency] => INR [mywidrowamt] => 10 [mtnxpass] => 123456 )
    //         $this->form_validation->set_error_delimiters(
    //             '
    //             <div class="text-danger">',
    //             '</div>
    //             '
    //         );
    //         $this->form_validation->set_rules(
    //             "select_wallete_val",
    //             "Select Wallete",
    //             "required|callback_check_all_wallete_val"
    //         );
    //         $this->form_validation->set_rules(
    //             "mywidrowamt",
    //             "Amount",
    //             "required|callback_check_widtamt"
    //         );
    //         $this->form_validation->set_rules(
    //             "mtnxpass",
    //             "Transaction",
    //             "trim|required|callback_check_txnpassword"
    //         );
    //         $this->form_validation->set_rules(
    //             "widthrawal_type",
    //             "Funds Withdrawal",
    //             "required|callback_check_valid_wtype"
    //         );
    //         $this->form_validation->set_rules(
    //             "currency",
    //             "Currency",
    //             "required|callback_check_valid_currency"
    //         );
    //         $this->form_validation->set_rules(
    //             "working_withdr",
    //             "Type",
    //             "required|in_list[0,1]",
    //             ["in_list" => "The %s field must be either 0 or 1."]
    //         );
    //         if ($this->form_validation->run()) {
    //             $userid = $this->session->userdata("user_id");
    //             $getuserd = getUserDetailsByspon_Id($userid);
    //             $iam_active = $getuserd->isactive;
    //             $i_am_verify = $getuserd->isverify;
    //             $my_block_unblock = $getuserd->withdrawal;
    //             if ($iam_active == 1 && $my_block_unblock == 1) {
    //                 if ($i_am_verify == 1) {
    //                     $sttrig = $this->input->post("select_wallete_val");
    //                     $arrayt = explode(" ", $sttrig);
    //                     $type_widht = $arrayt[0] . " Wallet";
    //                     $table = $arrayt[1];
    //                     $walatename = $arrayt[0] . " Wallet";
    //                     $cureenc = $this->input->post("currency");
    //                     $request_amttt = $this->input->post("mywidrowamt");
    //                     $request_type = $this->input->post("widthrawal_type");
    //                     // $main_amount=get_user_balance($userid);
    //                     $request_amt = number_format(
    //                         $request_amttt,
    //                         2,
    //                         ".",
    //                         ""
    //                     );
    //                     $working_withdr = $this->input->post("working_withdr");
    //                     if ($table == "direct_wallet") {
    //                         $with_percent = 10;
    //                         $all_working_income = get_all_income_valactivation(
    //                             $userid
    //                         );
    //                         $get_succes_woking_widh = get_width_income_success(
    //                             $userid
    //                         );
    //                         $get_acti_wwamt = get_mywamt_inactiva($userid);
    //                         $req_amt_valid_could = $all_working_income * 0.2;
    //                         $get_succes_woking_w =
    //                             $get_succes_woking_widh + $get_acti_wwamt;
    //                         $twenty_percent =
    //                             $req_amt_valid_could - $get_succes_woking_w;
    //                         $get_activation =
    //                             get_user_balance_w($userid) - $twenty_percent;
    //                         $eighty_percent = $get_activation;
    //                         $direct__val_amount = get_amount_wid(
    //                             $table,
    //                             $userid
    //                         );
    //                         if ($request_type == "Withdrawal") {
    //                             $debit_act = $request_amt * 0.05;
    //                             $credit_amyt = $request_amt - $debit_act;
    //                             $main_amount = $twenty_percent;
    //                             //$main_amount= $direct__val_amount * 0.20;
    //                         } else {
    //                             $debit_act = $request_amt * 0.05;
    //                             $credit_amyt = $request_amt - $debit_act;
    //                             //$main_amount=get_user_balance_w($userid);
    //                             $main_amount = $eighty_percent;
    //                         }
    //                     } else {
    //                         $with_percent = 5;
    //                         $credit_amyt = $request_amt;
    //                         $main_amount = get_amount_wid($table, $userid);
    //                     }
    //                     // $result_val = array('table' => $table,
    //                     // 'type' => $type_widht,
    //                     // 'currency' => $cureenc,
    //                     // 'amount' => $request_amt,
    //                     // 'main_amount' =>$main_amount,
    //                     // 'Method' => $request_type,
    //                     // 'credit'=>$credit_amyt);
    //                     //  print_r($result_val);
    //                     //  exit();
    //                     if ($main_amount >= $request_amt) {
    //                         if (
    //                             $request_type === "Withdrawal" &&
    //                             $working_withdr == 0
    //                         ) {
    //                             $res_is_stop = $this->User_model->check_widdrawl_stop();
    //                             if ($res_is_stop->status == 1) {
    //                                 $currentHour = date("H");
    //                                 $startHour = 10;
    //                                 $endHour = 18;
    //                                 $live_date = date("Y-m-d H:i:s");
    //                                 $day_name = date(
    //                                     "l",
    //                                     strtotime($live_date)
    //                                 );
    //                                 if (
    //                                     ($day_name == "Saturday" ||
    //                                         $day_name == "Sunday") &&
    //                                     $currentHour >= $startHour &&
    //                                     $currentHour < $endHour
    //                                 ) {
    //                                     // if($currentHour >= $startHour && $currentHour < $endHour && ($day_name == "Saturday" || $day_name == "Sunday"))
    //                                     $detils_my_lastwithd = get_my_last_widthrawl_d(
    //                                         $userid
    //                                     );
    //                                     if (!empty($detils_my_lastwithd)) {
    //                                         $stuss =
    //                                             $detils_my_lastwithd->request_status;
    //                                         $req_datae =
    //                                             $detils_my_lastwithd->request_date;
    //                                         $lastdate = $req_datae;
    //                                         $livedate = date("Y-m-d H:i:s"); // Current date and
    //                                         $lastdate_obj = new DateTime(
    //                                             $lastdate
    //                                         );
    //                                         $livedate_obj = new DateTime(
    //                                             $livedate
    //                                         );
    //                                         // To make sure the comparison is based on the date part only, reset the time portion of the DateTime objects.
    //                                         $lastdate_obj->setTime(0, 0, 0); // Set to midnight (start of the day)
    //                                         $livedate_obj->setTime(0, 0, 0); // Set to midnight (start of the day)
    //                                         // Calculate the difference between the two dates
    //                                         $interval = $lastdate_obj->diff(
    //                                             $livedate_obj
    //                                         );
    //                                         //   $lastdate =  date('d', strtotime($req_datae));
    //                                         //   $livedate =  date('d', strtotime(date('Y-m-d H:i:s')));
    //                                         if ($stuss == 0) {
    //                                             $gapday = 5;
    //                                         } else {
    //                                             $gapday = $interval->days;
    //                                             //$gapday= abs($lastdate - $livedate);
    //                                         }
    //                                     } else {
    //                                         $stuss = 3;
    //                                         $gapday = 5;
    //                                     }
    //                                     if ($gapday > 4 && $stuss != 2) {
    //                                         //
    //                                         $wamount_t = $this->input->post(
    //                                             "mywidrowamt"
    //                                         );
    //                                         $cureenctt = "INR";
    //                                         $walletamount_t = $main_amount;
    //                                         $tablenam_e = $table;
    //                                         if ($cureenctt == "INR") {
    //                                             $percent = $with_percent;
    //                                             $deduct_amount =
    //                                                 ($percent / 100) *
    //                                                 $wamount_t;
    //                                             $deduct = number_format(
    //                                                 $deduct_amount,
    //                                                 2
    //                                             );
    //                                             $in_inr = $wamount_t;
    //                                             $deduct_inr = $deduct_amount;
    //                                             $deduct_dolor = "";
    //                                         } else {
    //                                             $deduct = "";
    //                                             $in_inr = "";
    //                                             $deduct_inr = "";
    //                                             $deduct_dolor = "";
    //                                         }
    //                                         $mycuren_type = $cureenc;
    //                                         $walletamount_t = $main_amount;
    //                                         $wamount_t = $this->input->post(
    //                                             "mywidrowamt"
    //                                         );
    //                                         $tablenam_e = $table;
    //                                         $withdra_request = [
    //                                             "registeruser_id" => $userid,
    //                                             "request_amt" => $request_amt,
    //                                             "hash_id" => $table,
    //                                             "request_date" => date(
    //                                                 "Y-m-d H:i:s"
    //                                             ),
    //                                             "isactive" => true,
    //                                             "request_status" => 2,
    //                                             "eth_add" => $cureenc,
    //                                             "wallet_namew" => $type_widht,
    //                                             "decuct_amt" => $deduct_amount,
    //                                             "inr_amtt" => $in_inr,
    //                                             "inr_deduct_amout" => $deduct_amount,
    //                                             "Doular_deduct_amont" => $deduct_dolor,
    //                                         ];
    //                                         //
    //                                         $result = $this->User_model->request_withdraw(
    //                                             $withdra_request
    //                                         );
    //                                         $request_Id = $result["last_id"];
    //                                         $request_msg = $result["msg"];
    //                                         if ($request_msg) {
    //                                             $debitfrommain = [
    //                                                 "registeruser_id" => $userid,
    //                                                 "debit" => $request_amt,
    //                                                 "wdate" => date(
    //                                                     "Y-m-d H:i:s"
    //                                                 ),
    //                                                 "wstatus" =>
    //                                                     "withdrawal Request",
    //                                                 "withdra_method" => $mycuren_type,
    //                                             ];
    //                                             $restt = $this->User_model->debitidiffwalleyte(
    //                                                 $debitfrommain,
    //                                                 $table
    //                                             );
    //                                             if ($restt) {
    //                                                 $this->session->set_flashdata(
    //                                                     "msg_successw",
    //                                                     "<strong>Request Done !</strong> Successfully"
    //                                                 );
    //                                                 $this->session->set_flashdata(
    //                                                     "msg_class",
    //                                                     "alert alert-success alert-dismissible fade show"
    //                                                 );
    //                                                 redirect("withdrawal");
    //                                             } else {
    //                                                 $this->session->set_flashdata(
    //                                                     "msg_invalidw",
    //                                                     "<strong>sorry !</strong> requets arise but wallet balnce no deduct."
    //                                                 );
    //                                                 $this->session->set_flashdata(
    //                                                     "msg_class",
    //                                                     "alert alert-danger alert-dismissible fade show"
    //                                                 );
    //                                                 redirect("withdrawal");
    //                                             }
    //                                         } else {
    //                                             $this->session->set_flashdata(
    //                                                 "msg_invalidw",
    //                                                 "<strong>sorry !</strong>request not perform"
    //                                             );
    //                                             $this->session->set_flashdata(
    //                                                 "msg_class",
    //                                                 "alert alert-danger alert-dismissible fade show"
    //                                             );
    //                                             redirect("withdrawal");
    //                                         }
    //                                     } else {
    //                                         $this->session->set_flashdata(
    //                                             "msg_invalidw",
    //                                             "<strong>You Have Already Completed Your 1 Withdrawal Today. Please Try Again Tomorrow.</strong>. "
    //                                         );
    //                                         $this->session->set_flashdata(
    //                                             "msg_class",
    //                                             "alert alert-danger alert-dismissible fade show"
    //                                         );
    //                                         redirect("withdrawal");
    //                                     }
    //                                 } else {
    //                                     $this->session->set_flashdata(
    //                                         "msg_invalidw",
    //                                         "<strong>Withdrawal, Saturday and Sunday  10:00AM to 6:00PM</strong>."
    //                                     );
    //                                     $this->session->set_flashdata(
    //                                         "msg_class",
    //                                         "alert alert-danger alert-dismissible fade show"
    //                                     );
    //                                     redirect("withdrawal");
    //                                 }
    //                             } else {
    //                                 $this->session->set_flashdata(
    //                                     "msg_invalidw",
    //                                     "<strong>Services temparary under the process Please Try Again</strong>. "
    //                                 );
    //                                 $this->session->set_flashdata(
    //                                     "msg_class",
    //                                     "alert alert-danger alert-dismissible fade show"
    //                                 );
    //                                 redirect("withdrawal");
    //                             }
    //                         } elseif (
    //                             $request_type === "Activation" &&
    //                             $working_withdr == 0
    //                         ) {
    //                             $live_date_d = date("Y-m-d H:i:s");
    //                             $day_nname = date("l", strtotime($live_date_d));
    //                             if (
    //                                 $day_nname == "Saturday" ||
    //                                 $day_nname == "Sunday"
    //                             ) {
    //                                 $reslt = $this->User_model->get_latest_wdate_by_user(
    //                                     $user_id
    //                                 );
    //                                 if (!empty($reslt->latest_wdate)) {
    //                                     $lastdateA = $reslt->latest_wdate;
    //                                     $livedateA = date("Y-m-d H:i:s");
    //                                     $Alastdate_obj = new DateTime(
    //                                         $lastdateA
    //                                     );
    //                                     $Alivedate_obj = new DateTime(
    //                                         $livedateA
    //                                     );
    //                                     $Alastdate_obj->setTime(0, 0, 0);
    //                                     $Alivedate_obj->setTime(0, 0, 0);
    //                                     $Ainterval = $Alastdate_obj->diff(
    //                                         $Alivedate_obj
    //                                     );
    //                                     $Agapday = $Ainterval->days;
    //                                 } else {
    //                                     $Agapday = 8;
    //                                 }
    //                                 if ($Agapday > 4) {
    //                                     $tranferactive = [
    //                                         "registeruser_id" => $userid,
    //                                         "debit" => $request_amt,
    //                                         "wdate" => date("Y-m-d H:i:s"),
    //                                         "wstatus" => "Self Transfer",
    //                                         "remark" => $type_widht,
    //                                     ];
    //                                     $getfirst = $this->User_model->debitidiffwalleyte(
    //                                         $tranferactive,
    //                                         $table
    //                                     );
    //                                     if ($getfirst) {
    //                                         $creaditinactiv = [
    //                                             "registeruser_id" => $userid,
    //                                             "credit" => $credit_amyt,
    //                                             "to_Id" => $userid,
    //                                             "wdate" => date("Y-m-d H:i:s"),
    //                                             "wstatus" =>
    //                                                 "Receive From " .
    //                                                 $type_widht,
    //                                             "show_for" => $userid,
    //                                         ];
    //                                         $getfirstcredit = $this->User_model->creditinactive(
    //                                             $creaditinactiv
    //                                         );
    //                                         if ($getfirstcredit) {
    //                                             $this->session->set_flashdata(
    //                                                 "msg_successw",
    //                                                 '<strong>Self</strong> Transfer Successfully.
    //                                                 <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    //                                                 <span aria-hidden="true">&times;</span></button>'
    //                                             );
    //                                             $this->session->set_flashdata(
    //                                                 "msg_class",
    //                                                 "alert alert-success alert-dismissible fade show"
    //                                             );
    //                                             redirect("withdrawal");
    //                                         } else {
    //                                             $this->session->set_flashdata(
    //                                                 "msg_invalidw",
    //                                                 '<strong>Sorry!</strong> Debit done but credit failed.
    //                                                 <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    //                                                 <span aria-hidden="true">&times;</span></button>'
    //                                             );
    //                                             $this->session->set_flashdata(
    //                                                 "msg_class",
    //                                                 "alert alert-danger alert-dismissible fade show"
    //                                             );
    //                                             redirect("withdrawal");
    //                                         }
    //                                     } else {
    //                                         $this->session->set_flashdata(
    //                                             "msg_invalidw",
    //                                             '<strong>Sorry!</strong> Transfer failed. Please try again!
    //                                             <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    //                                             <span aria-hidden="true">&times;</span></button>'
    //                                         );
    //                                         $this->session->set_flashdata(
    //                                             "msg_class",
    //                                             "alert alert-danger alert-dismissible fade show"
    //                                         );
    //                                         redirect("withdrawal");
    //                                     }
    //                                 } else {
    //                                     $this->session->set_flashdata(
    //                                         "msg_invalidw",
    //                                         "<strong>You have already completed your withdrawal or self-activation this week. Try again next week.</strong>"
    //                                     );
    //                                     $this->session->set_flashdata(
    //                                         "msg_class",
    //                                         "alert alert-danger alert-dismissible fade show"
    //                                     );
    //                                     redirect("withdrawal");
    //                                 }
    //                             } else {
    //                                 $this->session->set_flashdata(
    //                                     "msg_invalidw",
    //                                     "<strong>Self Activation is only allowed on Saturday and Sunday.</strong>"
    //                                 );
    //                                 $this->session->set_flashdata(
    //                                     "msg_class",
    //                                     "alert alert-danger alert-dismissible fade show"
    //                                 );
    //                                 redirect("withdrawal");
    //                             }
    //                         } else {
    //                             $live_date_dd = date("Y-m-d H:i:s");
    //                             $day_nnamee = date(
    //                                 "l",
    //                                 strtotime($live_date_dd)
    //                             );
    //                             if (
    //                                 $day_nnamee == "Saturday" ||
    //                                 $day_nnamee == "Sunday"
    //                             ) {
    //                                 $reslt_sew = $this->User_model->get_latest_wdate_by_user(
    //                                     $user_id
    //                                 );
    //                                 if (!empty($reslt_sew->latest_wdate)) {
    //                                     $lastdateB = $reslt_sew->latest_wdate;
    //                                     $livedateB = date("Y-m-d H:i:s");
    //                                     $Blastdate_obj = new DateTime(
    //                                         $lastdateB
    //                                     );
    //                                     $Blivedate_obj = new DateTime(
    //                                         $livedateB
    //                                     );
    //                                     $Blastdate_obj->setTime(0, 0, 0);
    //                                     $Blivedate_obj->setTime(0, 0, 0);
    //                                     $Binterval = $Blastdate_obj->diff(
    //                                         $Blivedate_obj
    //                                     );
    //                                     $Bgapday = $Binterval->days;
    //                                 } else {
    //                                     $Bgapday = 8;
    //                                 }
    //                                 if ($Bgapday > 4) {
    //                                     $tranferactive = [
    //                                         "registeruser_id" => $userid,
    //                                         "debit" => $request_amt,
    //                                         "wdate" => date("Y-m-d H:i:s"),
    //                                         "wstatus" => "Self Transfer With",
    //                                         "remark" => $type_widht,
    //                                     ];
    //                                     $getfirst = $this->User_model->debitidiffwalleyte(
    //                                         $tranferactive,
    //                                         $table
    //                                     );
    //                                     if ($getfirst) {
    //                                         $creaditinactiv = [
    //                                             "registeruser_id" => $userid,
    //                                             "credit" => $credit_amyt,
    //                                             "to_Id" => $userid,
    //                                             "wdate" => date("Y-m-d H:i:s"),
    //                                             "wstatus" =>
    //                                                 "Recieve From " .
    //                                                 $type_widht,
    //                                             "show_for" => $userid,
    //                                         ];
    //                                         $getfirsyt = $this->User_model->creditinactive(
    //                                             $creaditinactiv
    //                                         );
    //                                         if ($getfirsyt) {
    //                                             $this->session->set_flashdata(
    //                                                 "msg_successw",
    //                                                 '<strong>Self </strong> Transfer Successfully.
    //                                                 <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    //                                                 <span aria-hidden="true">&times;</span>
    //                                                 </button>'
    //                                             );
    //                                             $this->session->set_flashdata(
    //                                                 "msg_class",
    //                                                 "alert alert-success alert-dismissible fade show"
    //                                             );
    //                                             redirect("withdrawal");
    //                                         } else {
    //                                             // echo "debit but not creatit";
    //                                             $this->session->set_flashdata(
    //                                                 "msg_invalidw",
    //                                                 '<strong>sorry !</strong>debit but not creati.
    //                                                 <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    //                                                 <span aria-hidden="true">&times;</span>
    //                                                 </button>'
    //                                             );
    //                                             $this->session->set_flashdata(
    //                                                 "msg_class",
    //                                                 "alert alert-danger alert-dismissible fade show"
    //                                             );
    //                                             redirect("withdrawal");
    //                                         }
    //                                     } else {
    //                                         $this->session->set_flashdata(
    //                                             "msg_invalidw",
    //                                             '<strong>sorry !</strong>Transfer not perforn please try again ! .
    //                                             <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    //                                             <span aria-hidden="true">&times;</span>
    //                                             </button>'
    //                                         );
    //                                         $this->session->set_flashdata(
    //                                             "msg_class",
    //                                             "alert alert-danger alert-dismissible fade show"
    //                                         );
    //                                         redirect("withdrawal");
    //                                     }
    //                                 } else {
    //                                     $this->session->set_flashdata(
    //                                         "msg_invalidw",
    //                                         "<strong>You have already completed your withdrawal self-activation this week. Try again next week.</strong>"
    //                                     );
    //                                     $this->session->set_flashdata(
    //                                         "msg_class",
    //                                         "alert alert-danger alert-dismissible fade show"
    //                                     );
    //                                     redirect("withdrawal");
    //                                 }
    //                             } else {
    //                                 $this->session->set_flashdata(
    //                                     "msg_invalidw",
    //                                     "<strong>Self Activation is only allowed on Saturday and Sunday.</strong>"
    //                                 );
    //                                 $this->session->set_flashdata(
    //                                     "msg_class",
    //                                     "alert alert-danger alert-dismissible fade show"
    //                                 );
    //                                 redirect("withdrawal");
    //                             }
    //                             //
    //                         }
    //                     } else {
    //                         $this->session->set_flashdata(
    //                             "msg_invalidw",
    //                             "<strong>Your Wallete Amount low </strong>.  please try again"
    //                         );
    //                         $this->session->set_flashdata(
    //                             "msg_class",
    //                             "alert alert-danger alert-dismissible fade show"
    //                         );
    //                         redirect("withdrawal");
    //                     }
    //                 } else {
    //                     $this->session->set_flashdata(
    //                         "msg_invalidw",
    //                         "<strong>Your KYC  is pending </strong>.  please try again"
    //                     );
    //                     $this->session->set_flashdata(
    //                         "msg_class",
    //                         "alert alert-danger alert-dismissible fade show"
    //                     );
    //                     redirect("withdrawal");
    //                 }
    //             } else {
    //                 $this->session->set_flashdata(
    //                     "msg_invalidw",
    //                     "<strong>Your Withdrawal allready is blocked </strong>.  please try again"
    //                 );
    //                 $this->session->set_flashdata(
    //                     "msg_class",
    //                     "alert alert-danger alert-dismissible fade show"
    //                 );
    //                 redirect("withdrawal");
    //             }
    //         } else {
    //             $this->load->view("users/widthdrawl_request", $data);
    //         }
    //     } else {
    //         $this->load->view("users/widthdrawl_request", $data);
    //     }
    // }
    //end
    //
    public function withdrawal_request()
    {
        $data = [];
        $data["title"] = "Withdrawal";
        $data["tag"] = "Withdrawal Request ";
        $user_id = $this->session->userdata("user_id");
        $is_Bank_account = is_bankAccount($user_id);
        $data["bank_details"] = $is_Bank_account;
        if ($_POST) {

            
            $this->form_validation->set_error_delimiters(
                '
                <div class="text-danger">',
                '</div>
                '
            );
            
            $this->form_validation->set_rules(
                "mywidrowamt",
                "Amount",
                "required|callback_check_widtamt"
            );
            $this->form_validation->set_rules(
                "mtnxpass",
                "Transaction",
                "trim|required|callback_check_txnpassword"
            );
            $this->form_validation->set_rules(
                "widthrawal_type",
                "Funds Withdrawal",
                "required|callback_check_valid_wtype"
            );
            
            if ($this->form_validation->run()) {
                $res_is_stop = $this->User_model->check_widdrawl_stop();
                    if ($res_is_stop->status == 1) {

                            $userid = $this->session->userdata("user_id");
                            $getuserd = getUserDetailsByspon_Id($userid);
                            $iam_active = $getuserd->isactive;
                            $i_am_verify = $getuserd->isverify;
                            $my_block_unblock = $getuserd->withdrawal;
                            if ($iam_active == 1 && $my_block_unblock == 1) {
                                if ($i_am_verify == 1) {

                                    $type_widht =$this->input->post("widthrawal_type"); 
                                    $table = 'ax_tbl_nonworking';
                                    $walatename = "Non Working Wallet";
                                    $cureenc = 'INR';
                                    $request_amttt = $this->input->post("mywidrowamt");
                                    $request_amt = number_format($request_amttt, 2, '.', '');
                                    $main_amount=get_amount_wid($table, $userid);
                                    if($main_amount>=$request_amt)
                                    {
                                                    if($type_widht=='Widthrawal')
                                                {

                                                    $detils_my_lastwithd = get_my_last_widthrawl_d($userid);
                                                    if (!empty($detils_my_lastwithd)) {
                                                        $stuss = $detils_my_lastwithd->request_status;
                                                        $req_datae = $detils_my_lastwithd->request_date;
                                                        $lastdate = $req_datae;
                                                        $livedate = date("Y-m-d H:i:s"); // Current date and
                                                        $lastdate_obj = new DateTime($lastdate);
                                                        $livedate_obj = new DateTime($livedate);
                                                        $lastdate_obj->setTime(0, 0, 0); // Set to midnight (start of the day)
                                                        $livedate_obj->setTime(0, 0, 0); // Set to midnight (start of the day)     
                                                        $interval = $lastdate_obj->diff($livedate_obj);
                                                        if ($stuss == 0) {
                                                            $gapday = 5;
                                                        } else {
                                                            $gapday = $interval->days;
                                                            //$gapday= abs($lastdate - $livedate);
                                                        }
                                                    } else {
                                                        $stuss = 3;
                                                        $gapday = 5;
                                                    }
                                                    if ($gapday >= 1 && $stuss != 2) {

                                                        //
                                                        
                                                        $withdra_request = [
                                                            "registeruser_id" => $userid,
                                                            "request_amt" => $request_amt,
                                                            "hash_id" => $table,
                                                            "request_date" => date("Y-m-d H:i:s"),
                                                            "isactive" => true,
                                                            "request_status" => 2,
                                                            "eth_add" => $cureenc,
                                                            "wallet_namew" => $walatename,
                                                            "decuct_amt" =>0, // $deduct_amount,
                                                            "inr_amtt" => $request_amt,
                                                            "inr_deduct_amout" =>0, // $deduct_amount,
                                                            "Doular_deduct_amont" =>0, // $deduct_dolor,
                                                        ];
                                                        //
                                                        $result = $this->User_model->request_withdraw($withdra_request);
                                                        $request_Id = $result["last_id"];
                                                        $request_msg = $result["msg"];
                                                        if ($request_msg) {
                                                            $debitfrommain = [
                                                                "registeruser_id" => $userid,
                                                                "debit" => $request_amt,
                                                                "wdate" => date("Y-m-d H:i:s" ),
                                                                "wstatus" =>"withdrawal Request",
                                                                "withdra_method" => $mycuren_type,
                                                            ];
                                                            $restt = $this->User_model->debitidiffwalleyte($debitfrommain, $table);
                                                            if ($restt) {
                                                                $this->session->set_flashdata(
                                                                    "msg_successw",
                                                                    "<strong>Request Done !</strong> Successfully"
                                                                );
                                                                $this->session->set_flashdata(
                                                                    "msg_class",
                                                                    "alert alert-success alert-dismissible fade show"
                                                                );
                                                                redirect("withdrawal");
                                                            } else {
                                                                $this->session->set_flashdata(
                                                                    "msg_invalidw",
                                                                    "<strong>sorry !</strong> requets arise but wallet balnce no deduct."
                                                                );
                                                                $this->session->set_flashdata(
                                                                    "msg_class",
                                                                    "alert alert-danger alert-dismissible fade show"
                                                                );
                                                                redirect("withdrawal");
                                                            }
                                                        } else {
                                                            $this->session->set_flashdata(
                                                                "msg_invalidw",
                                                                "<strong>sorry !</strong>request not perform"
                                                            );
                                                            $this->session->set_flashdata(
                                                                "msg_class",
                                                                "alert alert-danger alert-dismissible fade show"
                                                            );
                                                            redirect("withdrawal");
                                                        }
                                                        //





                                                    }else{
                                                        $this->session->set_flashdata(
                                                            "msg_invalidw",
                                                            "<strong>You Have Already Completed Your 1 Withdrawal Today. Please Try Again Tomorrow.</strong>. "
                                                        );
                                                        $this->session->set_flashdata(
                                                            "msg_class",
                                                            "alert alert-danger alert-dismissible fade show"
                                                        );
                                                        redirect("withdrawal");
                                                    }

                                                }else{
                                                  //  self here

                                                     $tranferactive = [
                                                                    "registeruser_id" => $userid,
                                                                    "debit" => $request_amt,
                                                                    "wdate" => date("Y-m-d H:i:s"),
                                                                    "wstatus" => "Self Transfer With",
                                                                    "remark" => $walatename,
                                                                ];
                                                    $getfirst = $this->User_model->debitidiffwalleyte($tranferactive, $table);
                                                    if ($getfirst) {
                                                        $creaditinactiv = [
                                                            "registeruser_id" => $userid,
                                                            "credit" => $request_amt,
                                                            "to_Id" => $userid,
                                                            "wdate" => date("Y-m-d H:i:s"),
                                                            "wstatus" =>"Recieve From " .$walatename,
                                                            "show_for" => $userid,
                                                        ];
                                                        $getfirsyt = $this->User_model->creditinactive($creaditinactiv);
                                                        if ($getfirsyt) {
                                                            $this->session->set_flashdata(
                                                                "msg_successw",
                                                                '<strong>Self </strong> Transfer Successfully.
                                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                                </button>'
                                                            );
                                                            $this->session->set_flashdata(
                                                                "msg_class",
                                                                "alert alert-success alert-dismissible fade show"
                                                            );
                                                            redirect("withdrawal");
                                                            } else {
                                                                // echo "debit but not creatit";
                                                                $this->session->set_flashdata(
                                                                    "msg_invalidw",
                                                                    '<strong>sorry !</strong>debit but not creati.
                                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                    </button>'
                                                                );
                                                                $this->session->set_flashdata(
                                                                    "msg_class",
                                                                    "alert alert-danger alert-dismissible fade show"
                                                                );
                                                                redirect("withdrawal");
                                                            }
                                                        } else {
                                                            $this->session->set_flashdata(
                                                                "msg_invalidw",
                                                                '<strong>sorry !</strong>Transfer not perforn please try again ! .
                                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                                </button>'
                                                            );
                                                            $this->session->set_flashdata(
                                                                "msg_class",
                                                                "alert alert-danger alert-dismissible fade show"
                                                            );
                                                            redirect("withdrawal");
                                                        }


                                                    // end self
                                                }
                                    }else{
                                            $this->session->set_flashdata(
                                                "msg_invalidw",
                                                "<strong>Your Wallete Amount low </strong>.  please try again"
                                            );
                                            $this->session->set_flashdata(
                                                "msg_class",
                                                "alert alert-danger alert-dismissible fade show"
                                            );
                                            redirect("withdrawal");
                                    }
                                    



                                    //


                                    //
                                }else{

                                    $this->session->set_flashdata(
                            "msg_invalidw",
                            "<strong>Your KYC  is pending </strong>.  please try again"
                        );
                                    $this->session->set_flashdata(
                                        "msg_class",
                                        "alert alert-danger alert-dismissible fade show"
                                    );
                                    redirect("withdrawal");
                                }
                            }
                            else{

                                      $this->session->set_flashdata(
                        "msg_invalidw",
                        "<strong>Your Withdrawal allready is blocked </strong>.  please try again"
                    );
                    $this->session->set_flashdata(
                        "msg_class",
                        "alert alert-danger alert-dismissible fade show"
                    );
                    redirect("withdrawal");
                            }
                     }else{

                        $this->session->set_flashdata(
                                        "msg_invalidw",
                                        "<strong>Services temparary under the process Please Try Again</strong>. "
                                    );
                                    $this->session->set_flashdata(
                                        "msg_class",
                                        "alert alert-danger alert-dismissible fade show"
                                    );
                                    redirect("withdrawal");
                     }



            }else{
                // validation
                 $this->load->view("users/widthdrawl_request", $data);
            }

        }else{
             $this->load->view("users/widthdrawl_request", $data);
        }
    }
    //
    public function withdrawal()
    {
        $data = [];
        $data["title"] = "Withdrawal";
        $data["tag"] = "Withdrawal Request ";
        $user_id = $this->session->userdata("user_id");
        $is_Bank_account = is_bankAccount($user_id);
        $data["bank_details"] = $is_Bank_account;
        if (!empty($is_Bank_account)) {
            $result = $this->User_model->checkbankaccount($user_id);
            if ($result) {
                $this->load->view("users/widthdrawl_request", $data);
            } else {
                $data["msg"] =
                    "Your Bank Account is not activate plaese contact your Admin";
                $this->load->view("User/freeze-bank_account_status", $data);
            }
        } else {
            // update bank account
            // $this->load->view('users/bank_profile');
            redirect("update-bank");
        }
    }
    //
    public function myvideos()
    {
        $data = [];
        //$data['video']=$this->User_model->get_video_link();
        //$data['videos'] = $this->User_model->get_all_videos();
        //$this->load->view('user/dashboard', ['videos' => $videos]);
        $data["tag"] = "Watch-video";
        $data["title"] = "video gallery";
        $last_video = $this->User_model->get_last_video();
        $data["video_id"] = $last_video["video_id"];
        $this->load->view("users/video_gallery", $data);
        //$route['']="User/myvideos";
    }
    //savev
    // public function check_vedeo()
    // {
    //   $user_id = 'VMK555210';
    // $todya= date('Y-m-d H:i:s');
    //    $recheck= $this->User_model->check_video_watch_time_exists($user_id, $todya);
    //    print_r($recheck);
    // }
    public function save_watch_time()
    {
        date_default_timezone_set("Asia/Kolkata");
        // Get POST data
        $user_id = $this->session->userdata("user_id");
        $video_id = $this->input->post("video_id");
        $watch_time = 30;
        $watch_idd = "watch" . mt_rand(100000, 999999);
        // Log the received data for debugging
        log_message(
            "debug",
            "Received data: user_id=" .
                $user_id .
                ", video_id=" .
                $video_id .
                ", watch_time=" .
                $watch_time
        );
        // Validate the data (optional)
        if (!$user_id || !$video_id || !$watch_time) {
            log_message(
                "error",
                "Missing required parameters: user_id=" .
                    $user_id .
                    ", video_id=" .
                    $video_id .
                    ", watch_time=" .
                    $watch_time
            );
            echo json_encode([
                "status" => "error",
                "message" => "Missing required parameters",
            ]);
            return;
        }
        // Prepare the data for insertion
        $data = [
            "user_id" => $user_id,
            "video_id" => $video_id,
            "watch_time" => $watch_time,
            "watch_id" => $watch_idd,
            "created_at" => date("Y-m-d H:i:s"),
        ];
        $counttti = $this->User_model->count_adds_get($user_id);
        $today = date("Y-m-d"); // Get today's date in 'Y-m-d' format
        // Call the method in the model to check if the video exists
        $video_exists = $this->User_model->check_user_video_exists(
            $user_id,
            $today
        );
        //$counttti<30000
        if ($video_exists < 1) {
            $resUtsucess = $this->User_model->save_watch_time(
                $data,
                $user_id,
                $video_id,
                $watch_idd
            );
            // if($resUtsucess)
            // {
            //  // $this->User_model->insert_amoun_watch_adds($user_id, $watch_idd, $video_id);
            //   $this->level_income_on_video_add($user_id, $video_id, $watch_idd);
            // }
            $result = true;
        } else {
            $result = true;
        }
        // $result=true;
        // Attempt to save the data to the database
        //$result = $this->User_model->save_watch_time($data);
        // Check if the data was saved successfully
        if ($result) {
            log_message(
                "debug",
                "Watch time saved successfully: user_id=" .
                    $user_id .
                    ", video_id=" .
                    $video_id .
                    ", watch_time=" .
                    $watch_time
            );
            echo json_encode([
                "status" => "success",
                "message" => "Watch time saved successfully",
            ]);
        } else {
            log_message(
                "error",
                "Failed to save watch time: user_id=" .
                    $user_id .
                    ", video_id=" .
                    $video_id .
                    ", watch_time=" .
                    $watch_time
            );
            echo json_encode([
                "status" => "error",
                "message" =>
                    "Failed to save watch time Or your Limit exeeds 300",
            ]);
        }
    }
    public function tyuy($user_id, $video_id, $watch_idd, $amt)
    {
        $this->User_model->level_income_on_video_add(
            $user_id,
            $video_id,
            $watch_idd,
            $amt
        );
    }
    //
    public function myincome()
    {
        $data = [];
        $data["title"] = "My Income";
        $data["tag"] = "My Income";
        $userr_idd = $this->session->userdata("user_id");
        $data["non_work_income"] = $this->User_model->get_non_working_income(
            $userr_idd
        );
        $this->load->view("users/myincome", $data);
    }
    //
    // public function royalty_income()
    // {
    //     $data = [];
    //     $data["tag"] = "Royalty Income";
    //     $data["title"] = "Royalty Income";
    //     $user_id = $this->session->userdata("user_id");
    //     $data["royal_income"] = $this->User_model->get_royal_income($user_id);
    //     // print_r($data);
    //     $this->load->view("users/royalti", $data);
    // }
    public function reward_income()
    {
        $data = [];
        $data["tag"] = "rewards Income";
        $data["title"] = "rewards Income";
        $user_id = $this->session->userdata("user_id");
        $data["rewayrd_income"] = $this->User_model->get_reward_income(
            $user_id
        );
        // print_r($data);
        $this->load->view("users/rewadsincome", $data);
    }
    //
    //
    //
    //
    public function show_add_income_old()
    {
        $data = [];
        $data["tag"] = "Old Ads Income";
        $data["title"] = "Adds Income";
        $user_id = $this->session->userdata("user_id");
        //  $data['oldadds_income']=$this->User_model->get_add_income_old($user_id);
        // print_r($data);
        $this->load->view("users/old_ads_income", $data);
    }
    public function old_income_fetch()
    {
        $node_id = $this->session->userdata("user_id");
        $tradein = [
            "ads",
            "FASTEST REWARDS",
            "Reward Income",
            "Royalty Income",
            "DAILY ADD VIEW LEVEL INCOME",
        ];
        $search = $this->input->post("user_id"); // we use this as general search input
        $limit = $this->input->post("limit")
            ? (int) $this->input->post("limit")
            : 100;
        $page = $this->input->post("page")
            ? (int) $this->input->post("page")
            : 1;
        $offset = ($page - 1) * $limit;
        // Apply base query
        $this->db->from("ax_tbl_nonworking");
        $this->db->where("registeruser_id", $node_id);
        $this->db->where_in("wstatus", $tradein);
        $this->db->where("is_visible", 0);
        // Multi-field search
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like("remark", $search);
            $this->db->or_like("wstatus", $search);
            $this->db->or_like("wdate", $search);
            $this->db->or_like("credit", $search);
            $this->db->group_end();
        }
        // Order & Limit
        $this->db->order_by("id", "DESC");
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        $data["records"] = $query->result_array();
        // Count total matching records
        $this->db->from("ax_tbl_nonworking");
        $this->db->where("registeruser_id", $node_id);
        $this->db->where_in("wstatus", $tradein);
        $this->db->where("is_visible", 0);
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like("remark", $search);
            $this->db->or_like("wstatus", $search);
            $this->db->or_like("wdate", $search);
            $this->db->or_like("credit", $search);
            $this->db->group_end();
        }
        $data["total_records"] = $this->db->count_all_results();
        echo json_encode($data);
    }
    public function show_add_income()
    {
        $data = [];
        $data["tag"] = "Adds Income";
        $data["title"] = "Adds Income";
        $user_id = $this->session->userdata("user_id");
        $data["adds_income"] = $this->User_model->get_add_income($user_id);
        // print_r($data);
        $this->load->view("users/adds_income", $data);
    }

    public function re_topup_point()
    {
        $data = [];
        $data["tag"] = "Re-topup point";
        $data["title"] = "Re-topup point";
        $user_id = $this->session->userdata("user_id");
        $data["re_topup_point"] = $this->User_model->get_retopoint_income($user_id);
        // print_r($data);
        $this->load->view("users/re_topup_point", $data);
    }
    public function fastest_month_income()
    {
        $data = [];
        $data["tag"] = "Fastest Income";
        $data["title"] = "Fastest   Income";
        $user_id = $this->session->userdata("user_id");
        $data["fastest_inmcome"] = $this->User_model->get_fastest_month_income(
            $user_id
        );
        // print_r($data);
        $this->load->view("users/fastest_income", $data);
    }
    public function show_adds_level_income()
    {
        $data = [];
        $data["tag"] = "Adds leve Income";
        $data["title"] = "Adds level Income";
        $user_id = $this->session->userdata("user_id");
        $data["level_addncome"] = $this->User_model->get_add_level_income(
            $user_id
        );
        $this->load->view("users/level_income", $data);
    }

     public function show_pool_status()
    {
        $data = [];
        $data["tag"] = "Current Autopool Status";
        $data["title"] = "Autopool Status";
        $user_id = $this->session->userdata("user_id");
        $data['poolnumber']=$this->User_model->poolnumbber($user_id);
        $data['numberrecieve']=$this->User_model->get_numbers_pool($user_id);
        $data['get_team_table']=$this->User_model->get_pp_pool();
        $data['get_pool']=$this->User_model->get_my_pooldetailssvalue($user_id);
         $this->load->view("users/autopool_pv", $data);
    }
    public function show_complete_pool()
    {
        $data = [];
        $data["tag"] = "Complete Autopool";
        $data["title"] = "Autopool Status";
        $user_id = $this->session->userdata("user_id");
        $data['get_pool']=$this->User_model->get_sucess_pool_status($user_id);
         $this->load->view("users/autopool_pv_complete", $data);
        
    }

    // password match
    public function check_password($pass)
    {
        $getU_id = $this->session->userdata("user_id");
        $getuser = getUserDetailsByspon_Id($getU_id);
        $mypass = $getuser->password;
        if ($mypass === $pass) {
            return true;
        } else {
            $this->form_validation->set_message(
                "check_password",
                "The Current Password Not Valid"
            );
            return false;
        }
    }
    // trnx password
    public function check_txnpassword($txnp)
    {
        $getU_id = $this->session->userdata("user_id");
        $getuser = getUserDetailsByspon_Id($getU_id);
        $mytxn = $getuser->txn_password;
        if ($txnp === $mytxn) {
            return true;
        } else {
            $this->form_validation->set_message(
                "check_txnpassword",
                "The Transaction Password Not Match"
            );
            return false;
        }
    }
    // file checjk
    public function file_check($str)
    {
        $allowed_mime_type_arr = [
            "application/pdf",
            "image/gif",
            "image/jpeg",
            "image/pjpeg",
            "image/png",
            "image/x-png",
        ];
        $mime = get_mime_by_extension($_FILES["file"]["name"]);
        if (isset($_FILES["file"]["name"]) && $_FILES["file"]["name"] != "") {
            if (in_array($mime, $allowed_mime_type_arr)) {
                return true;
            } else {
                $this->form_validation->set_message(
                    "file_check",
                    "Please select only pdf/gif/jpg/png file."
                );
                return false;
            }
        } else {
            $this->form_validation->set_message(
                "file_check",
                "Please choose a file to upload."
            );
            return false;
        }
    }
    //
    public function file_check_1($str)
    {
        $allowed_mime_type_arr = [
            "application/pdf",
            "image/gif",
            "image/jpeg",
            "image/pjpeg",
            "image/png",
            "image/x-png",
        ];
        $mime = get_mime_by_extension($_FILES["pan_file"]["name"]);
        if (
            isset($_FILES["pan_file"]["name"]) &&
            $_FILES["pan_file"]["name"] != ""
        ) {
            if (in_array($mime, $allowed_mime_type_arr)) {
                return true;
            } else {
                $this->form_validation->set_message(
                    "file_check_1",
                    "Please select only pdf/gif/jpg/png file."
                );
                return false;
            }
        } else {
            $this->form_validation->set_message(
                "file_check_1",
                "Please choose a file to upload."
            );
            return false;
        }
    }
    //
    public function file_check_2($str)
    {
        $allowed_mime_type_arr = [
            "application/pdf",
            "image/gif",
            "image/jpeg",
            "image/pjpeg",
            "image/png",
            "image/x-png",
        ];
        $mime = get_mime_by_extension($_FILES["pan_file"]["name"]);
        if (
            isset($_FILES["bank_file"]["name"]) &&
            $_FILES["bank_file"]["name"] != ""
        ) {
            if (in_array($mime, $allowed_mime_type_arr)) {
                return true;
            } else {
                $this->form_validation->set_message(
                    "file_check_2",
                    "Please select only pdf/gif/jpg/png file."
                );
                return false;
            }
        } else {
            $this->form_validation->set_message(
                "file_check_2",
                "Please choose a file to upload."
            );
            return false;
        }
    }
    //
    //check valid user
    public function check_user_valid($usId_d)
    {
        $userdetails = getUserDetailsByspon_Id($usId_d);
        if (!empty($userdetails)) {
            return true;
        } else {
            $this->form_validation->set_message(
                "check_user_valid",
                "User Id is Wrong"
            );
            return false;
        }
    }
    public function check_user_valid_downline($usId_d)
    {
        $userdetails = getUserDetailsByspon_Id($usId_d);
        if (!empty($userdetails)) {
            // $is_indownn=$this->get_downline($usId_d);
            // if($is_indownn==1)
            // {
            //  return TRUE;
            // }else{
            //   $this->form_validation->set_message('check_user_valid_downline', 'User ID does not exist in your downline structure.');
            //    return FALSE;
            // }
            return true;
        } else {
            $this->form_validation->set_message(
                "check_user_valid_downline",
                "User Id is Wrong"
            );
            return false;
        }
    }
    // check_amount
    public function check_amount($number)
    {
        $user_id = $this->session->userdata("user_id");
        $mainactive_amount = getfunds($user_id);
        // $getlast_topval=Last_top_Date_get($userr_idd);
        if (
            $number <= $mainactive_amount &&
            ctype_digit($number) &&
            (int) $number > 0 &&
            $number % 50 === 0
        ) {
            return true;
        } else {
            $this->form_validation->set_message(
                "check_amount",
                "Min withdrawal ₹50 & Its multiple."
            );
            return false;
        }
    } //
    // topupcheck
    public function check_is_top_upthisId($usId_d)
    {
        $userdetails = getUserDetailsByspon_Id($usId_d);
        if (!empty($userdetails)) {
             return TRUE;
            // $is_activeUser = $userdetails->isactive;
            // $isretop_top = $userdetails->isretop_top;
            // if ($is_activeUser == 1 && $isretop_top == 1) {
            //     $get_topup_details = get_topup_date_last($usId_d);
            //     if (!empty($get_topup_details)) {
            //         $lastTopupDateStr = $get_topup_details->topupdate; // e.g. '2025-04-01 12:00:00'
            //         // Convert to DateTime for comparison
            //         $cutoffDate = new DateTime("2025-04-16 13:00:00");
            //         $lastTopupDate = new DateTime($lastTopupDateStr);
            //         // If last top-up was before the cutoff, override it with a fixed date
            //         $effectiveTopupDate =
            //             $lastTopupDate < $cutoffDate
            //                 ? new DateTime("2025-04-05 12:00:00")
            //                 : $lastTopupDate;
            //         // Calculate the difference in days from now
            //         $now = new DateTime();
            //         $interval = $effectiveTopupDate->diff($now);
            //         $gapInDays = $interval->days;
            //     } else {
            //         // Default gap if no top-up record found
            //         $gapInDays = 8;
            //     }
            //     if ($gapInDays > 1) {
            //         return true;
            //     } else {
            //         $this->form_validation->set_message(
            //             "check_is_top_upthisId",
            //             "You can top up only once a day."
            //         );
            //         return false;
            //     }
            //     //return TRUE;
            // } else {
            //     $this->form_validation->set_message(
            //         "check_is_top_upthisId",
            //         "You Allready Account Blocked || Activation Block By Admin"
            //     );
            //     return false;
            // }
        } else {
            $this->form_validation->set_message(
                "check_is_top_upthisId",
                "User Id is Wrong"
            );
            return false;
        }
    }
    public function get_lasttopt($usId_d)
    {
        $get_topup_details = get_topup_date_last($usId_d);
        if (!empty($get_topup_details)) {
            $topup_update = $get_topup_details->topupdate; // Assuming this is the date column in the top-up details
            $currentDaytime = date("Y-m-d H:i:s");
            $topupDate = new DateTime($topup_update);
            $currentDate = new DateTime($currentDaytime);
            $interval = $topupDate->diff($currentDate);
            $gapInDays = $interval->days;
        } else {
            $gapInDays = 8;
        }
        echo $gapInDays;
    }
    //
    public function check_amount_top_u($id)
    {
        $user_id = $this->session->userdata("user_id");
        $main_active_amount = getfunds($user_id);

        $is_not_yes_pack = getpackdetalss($id);
        if (!empty($is_not_yes_pack)) {
               $number=$is_not_yes_pack->packamount1;
            if ($number <= $main_active_amount  ) {
                return true;
            } else {
                $this->form_validation->set_message(
                    "check_amount_top_u",
                    "Your balance is insufficient."
                );
                return false;
            }
        } else {
            $this->form_validation->set_message(
                "check_amount_top_u",
                "Please select a valid plan."
            );
            return false;
        }
    }
    // public function check_amount_top_u($number) {
    //   $userr_idd=$this->session->userdata('user_id');
    //         $mainactive_amount=getfunds($userr_idd);
    //   $is_not_yes_packk=getpackdetals($number);
    //   if(!empty($is_not_yes_packk))
    //   {
    //     if( $number <= $mainactive_amount)
    //     {
    //       $select_typepack= $is_not_yes_packk->packnm;
    //       if($select_typepack=='Silver' || $select_typepack=='Gold')
    //       {
    //         $get_timess=get_Type_of_pack($userr_idd, $select_typepack);
    //         if($get_timess<2)
    //         {
    //           $get_topupdetails=get_topup_date($userr_idd)
    //           if(!empty($get_topupdetails))
    //           {
    //             $currentDaytime = date('Y-m-d H:i:s');
    //             $tpopDate = new DateTime($tpopupdate);
    //             $currentDate = new DateTime($currentDaytime);
    //             $interval = $tpopDate->diff($currentDate);
    //             $gapInDays = $interval->days;
    //           }else{
    //             $gapInDays=8;
    //           }
    //           if($gapInDays>7)
    //           {
    //             return TRUE;
    //           }else{
    //             $this->form_validation->set_message('check_amount_top_u', ' Week Only One.');
    //           }
    //         }else{
    //           $this->form_validation->set_message('check_amount_top_u', ' $select_typepack package activate only 2 Time,.');
    //         }
    //       }else{
    //       }
    //       return TRUE;
    //     }else{
    //       $this->form_validation->set_message('check_amount_top_u', 'your balance is insufficient .');
    //       return FALSE;
    //     }
    //   }else{
    //     $this->form_validation->set_message('check_amount_top_u', 'Please select valid plan.');
    //               return FALSE;
    //   }
    // }
    //
    public function check_all_wallete_vall($val)
    {
        $array = explode(" ", $val);
        $total_count = count($array);
        // Check if the count of array elements is 3
        if ($total_count === 3) {
            $wallt = $array[0]; // First element (wallet type)
            $table = $array[1]; // Second element (table name)
            // Check if wallet type and table match the valid combinations
            if (
                ($wallt === "Activation" || $wallt === "Purchase" || $wallt === "Re-Purchase") &&
                ($table === "ax_tbl_wallet_fund" || $table === "ax_tbl_apv_wallet" || $table === "direct_wallet")
            ) {
                return true;
            } else {
                // If the combinations are not valid
                $this->form_validation->set_message(
                    "check_all_wallete_vall",
                    "Please select valid wallet"
                );
                return false;
            }
        } else {
            // If the total count is not 3, return false with a custom message
            $this->form_validation->set_message(
                "check_all_wallete_vall",
                "Invalid select, please ensure the input has 3 elements"
            );
            return false;
        }
    }
    public function check_all_wallete_val($val)
    {
        $array = explode(" ", $val);
        $total_count = count($array);
        // Check if the count of array elements is 3
        if ($total_count === 3) {
            $wallt = $array[0]; // First element (wallet type)
            $table = $array[1]; // Second element (table name)
            // Check if wallet type and table match the valid combinations
            if (
                ($wallt === "Non-working" || $wallt === "Working") &&
                ($table === "ax_tbl_nonworking" || $table === "direct_wallet")
            ) {
                return true;
            } else {
                // If the combinations are not valid
                $this->form_validation->set_message(
                    "check_all_wallete_val",
                    "Please select valid wallet"
                );
                return false;
            }
        } else {
            // If the total count is not 3, return false with a custom message
            $this->form_validation->set_message(
                "check_all_wallete_val",
                "Invalid select, please ensure the input has 3 elements"
            );
            return false;
        }
    }
    public function check_widtamt($amtt)
    {
        //  if( ctype_digit($amtt) && (int)$amtt > 0 && $amtt % 50 === 0  && (int)$amtt <= 10000 for and maximum ₹10000.)
        if (
            ctype_digit($amtt) &&
            (int) $amtt >= 10 &&
            (int) $amtt % 10 === 0
        ) {
            return true;
        } else {
            $this->form_validation->set_message(
                "check_widtamt",
                "minimum withdrawal ₹ 100 and its multiples."
            );
            return false;
        }
    }
    public function check_valid_wtype($curee)
    {
        if ($curee === "Widthrawal" || $curee === "Activation") {
            return true;
        } else {
            $this->form_validation->set_message(
                "check_valid_wtype",
                "Plaese select valid option ( Widthrawal | Self Activation )"
            );
            return false;
        }
    }
    public function check_valid_currency($inrusdt)
    {
        if ($inrusdt === "INR" || $inrusdt === "USDT") {
            $user_id = $this->session->userdata("user_id");
            $is_Bank_account = is_bankAccount($user_id);
            if (!empty($is_Bank_account)) {
                $myusdt = $is_Bank_account->usdt_add;
                $mybank = $is_Bank_account->bank_name;
                $pan_file = $is_Bank_account->pan_file;
                if (!empty($pan_file)) {
                    if ($inrusdt === "INR") {
                        if (!empty($mybank)) {
                            return true;
                        } else {
                            $this->form_validation->set_message(
                                "check_valid_currency",
                                "Please Update Your Bank Details For INR"
                            );
                            return false;
                        }
                    } else {
                        if (!empty($myusdt)) {
                            return true;
                        } else {
                            $this->form_validation->set_message(
                                "check_valid_currency",
                                "Please Update Your USDT BEP-20 Details For USDT Withdrawal"
                            );
                            return false;
                        }
                    }
                } else {
                    $this->form_validation->set_message(
                        "check_valid_currency",
                        "Please Update Your KYC Details For Withdrawal"
                    );
                    return false;
                }
            } else {
                $this->form_validation->set_message(
                    "check_valid_currency",
                    "Please Update Your Bank Or USDT Profile"
                );
                return false;
            }
        } else {
            $this->form_validation->set_message(
                "check_valid_currency",
                "Please Select a Valid Option (INR | USDT)"
            );
            return false;
        }
    }
    public function get_fundsd_target()
    {
        $target_user_id = $this->input->post("id");
        $data = getsposerd($target_user_id);
        if (!empty($data)) {
            $get_outppt = $this->get_downline($target_user_id);
            if ($get_outppt == 1) {
                $sponserdname = $data->fullname;
                echo $sponserdname;
            } else {
                echo 0;
            }
        } else {
            echo 0;
        }
    }
    public function get_downline($target_user_id)
    {
        $my_user_id = $this->session->userdata("user_id");
        $is_downline = $this->User_model->is_in_downline(
            $my_user_id,
            $target_user_id
        );
        return $is_downline;
    }





    // =============== income section ==================




    public function shopping_income()
    {
        $data = [];
        $data["tag"] = "Shopping Income";
        $data["title"] = "Shopping Income";
        $user_id = $this->session->userdata("user_id");
        $data['coupons']=$this->User_model->get_my_couponn($user_id);
        $this->load->view("users/shopping_income", $data);

    }

    public function advertisement_income()
    {
        $data = [];
        $data["tag"] = "Advertisement Income";
        $data["title"] = "Advertisement Income";
        $user_id = $this->session->userdata("user_id");
        
        $data['advertise']=$this->User_model->get_adverties_income($user_id);
        $this->load->view("users/advertisement_income", $data);
    }
    public function binary_income()
    {
        $data = [];
        $data["tag"] = "Binary Income";
        $data["title"] = "Binary Income";
        $user_id = $this->session->userdata("user_id");
        $data['bnincome']=$this->User_model->get_bnincime_income($user_id);
        $this->load->view("users/binary_income", $data);
    }
    public function re_purchase_income()
    {
        $data = [];
        $data["tag"] = "Re- Purchase Income";
        $data["title"] = "Re- Purchase Income";
        $user_id = $this->session->userdata("user_id");
        
        //$data['re_purchageincome']=
        $data=$this->User_model->get_historybyadmin($user_id);
        //$data = $this->User_model->get_combined_wallet_data($user_id);

// Now $data['rpv_wallet'] and $data['ax_tbl_nonworking'] have your results
print_r($data);
        //$this->load->view("users/re_purchase_income", $data);
    }
      public function re_purchase_income_add()
    {
        $data = [];
        $data["tag"] = "Re- Purchase  Advertisement Income";
        $data["title"] = "Re- Purchase Income";
        $user_id = $this->session->userdata("user_id");
        $data['re_addvert'] = $this->User_model->get_repuchase_addv_data($user_id);
        $this->load->view("users/re_purchase_income_add", $data);
    }
      public function re_purchase_income_bn()
    {
        $data = [];
        $data["tag"] = "Re- Purchase  Binary Income";
        $data["title"] = "Re- Purchase Income";
        $user_id = $this->session->userdata("user_id");
        $data['re_bn'] = $this->User_model->get_repuchase_bn_data($user_id);
        $this->load->view("users/re_purchase_income_bn", $data);
    }
     

    public function autopool_income()
    {
        $data = [];
        $data["tag"] = "Autopool Income";
        $data["title"] = "Autopool Income";
        $user_id = $this->session->userdata("user_id");
        $data['pollincome']=$this->User_model->get_poolincome($user_id);

        $this->load->view("users/autopool_income", $data);
    }
    public function royalty_income()
    {
        $data = [];
        $data["tag"] = "Royalty Income";
        $data["title"] = "Royalty Income";
        $user_id = $this->session->userdata("user_id");
        
        $data['royaltyincome']=$this->User_model->get_royal_income($user_id);
        $this->load->view("users/royalty_income", $data);
    }
    public function award_rewards()
    {
        $data = [];
        $data["tag"] = "Award & Rewards";
        $data["title"] = "Award & Rewards";
        $user_id = $this->session->userdata("user_id");
        $data['awardreward']=$this->User_model->get_awardreward_income($user_id);
        $this->load->view("users/award_rewards", $data);
    }
    public function get_non_statement()
    {
        $data = [];
        $data["tag"] = "Non Working Wallet";
        $data["title"] = "statament";
        $this->load->view("users/non_woking_wallet", $data);
    }
    public function fetch_data_non_working()
{
    $user_id = $this->session->userdata('user_id');
    $inputval = $this->input->post('user_id'); // this is your search input
    $limit = 100;
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // ------------------
    // COUNT TOTAL RECORDS
    // ------------------
    $this->db->from('ax_tbl_nonworking');
    $this->db->where('registeruser_id', $user_id);

    if (!empty($inputval)) {
        $this->db->group_start();
        $this->db->like('wstatus', $inputval);
        $this->db->or_like('remark', $inputval);
        $this->db->or_like('credit', $inputval);
        $this->db->or_like('debit', $inputval);
        $this->db->or_like('wdate', $inputval);
        $this->db->group_end();
    }

    $total_records = $this->db->count_all_results();

    // ------------------
    // FETCH PAGINATED RECORDS
    // ------------------
    $this->db->from('ax_tbl_nonworking');
    $this->db->where('registeruser_id', $user_id);

    if (!empty($inputval)) {
        $this->db->group_start();
        $this->db->like('wstatus', $inputval);
        $this->db->or_like('remark', $inputval);
        $this->db->or_like('credit', $inputval);
        $this->db->or_like('debit', $inputval);
        $this->db->or_like('wdate', $inputval);
        $this->db->group_end();
    }

    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get();

    echo json_encode([
        'total_records' => $total_records,
        'records' => $query->result_array()
    ]);
}
    public function repurchase_binar_statement()
    {
        $data = [];
        $data["tag"] = "Re-Purchase Pv Wallet";
        $data["title"] = "statament";
        $this->load->view("users/rpv_wallett", $data);

    }
    public function fetch_data_binrepurchase()
{
    $user_id = $this->session->userdata('user_id');
    $inputval = $this->input->post('user_id'); // this is your search input
    $limit = 100;
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // ------------------
    // COUNT TOTAL RECORDS
    // ------------------
    $this->db->from('rpv_wallet');
    $this->db->where('registeruser_id', $user_id);

    if (!empty($inputval)) {
        $this->db->group_start();
        $this->db->like('wstatus', $inputval);
        $this->db->or_like('remark', $inputval);
        $this->db->or_like('credit', $inputval);
        $this->db->or_like('debit', $inputval);
        $this->db->or_like('wdate', $inputval);
        $this->db->group_end();
    }

    $total_records = $this->db->count_all_results();

    // ------------------
    // FETCH PAGINATED RECORDS
    // ------------------
    $this->db->from('rpv_wallet');
    $this->db->where('registeruser_id', $user_id);

    if (!empty($inputval)) {
        $this->db->group_start();
        $this->db->like('wstatus', $inputval);
        $this->db->or_like('remark', $inputval);
        $this->db->or_like('credit', $inputval);
        $this->db->or_like('debit', $inputval);
        $this->db->or_like('wdate', $inputval);
        $this->db->group_end();
    }

    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get();

    echo json_encode([
        'total_records' => $total_records,
        'records' => $query->result_array()
    ]);
}

    public function repuchase_ad_statement()
    {
        $data = [];
        $data["tag"] = "Re-Purchase Advertisement Wallet";
        $data["title"] = "statament";
        $this->load->view("users/direct_wallet", $data);
    }
    public function fetch_data_workinghh()
{
    $user_id = $this->session->userdata('user_id');
    $inputval = $this->input->post('user_id'); // this is your search input
    $limit = 100;
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // ------------------
    // COUNT TOTAL RECORDS
    // ------------------
    $this->db->from('direct_wallet');
    $this->db->where('registeruser_id', $user_id);

    if (!empty($inputval)) {
        $this->db->group_start();
        $this->db->like('wstatus', $inputval);
        $this->db->or_like('remark', $inputval);
        $this->db->or_like('credit', $inputval);
        $this->db->or_like('debit', $inputval);
        $this->db->or_like('wdate', $inputval);
        $this->db->group_end();
    }

    $total_records = $this->db->count_all_results();

    // ------------------
    // FETCH PAGINATED RECORDS
    // ------------------
    $this->db->from('direct_wallet');
    $this->db->where('registeruser_id', $user_id);

    if (!empty($inputval)) {
        $this->db->group_start();
        $this->db->like('wstatus', $inputval);
        $this->db->or_like('remark', $inputval);
        $this->db->or_like('credit', $inputval);
        $this->db->or_like('debit', $inputval);
        $this->db->or_like('wdate', $inputval);
        $this->db->group_end();
    }

    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get();

    echo json_encode([
        'total_records' => $total_records,
        'records' => $query->result_array()
    ]);
}
    public function activation_statement()
    {
        $data = [];
        $data["tag"] = "Activation Wallet";
        $data["title"] = "statament";
        $this->load->view("users/activation_wallet", $data);
    }
    public function fetch_data_activation_history_user()
{
    $node_id = $this->session->userdata('user_id');
    $user_id = trim($this->input->post('user_id'));

    $limit = 100;
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // Start building query
    $this->db->from('ax_tbl_wallet_fund');
    $this->db->where('registeruser_id', $node_id);

    if (!empty($user_id)) {
        $this->db->group_start();
        $this->db->or_like('credit', $user_id);
        $this->db->or_like('debit', $user_id);
        $this->db->or_like('wdate', $user_id);
        $this->db->or_like('wstatus', $user_id);
        $this->db->or_like('to_Id', $user_id);
        $this->db->or_like('withdrawal_method', $user_id);
        $this->db->or_like('user_topup_forleve', $user_id);
        $this->db->group_end();
    }

    // Clone before adding limit/offset/order for count query
    $count_query = clone $this->db;

    // Get total count
    $total_records = $count_query->count_all_results();

    // Apply ordering and pagination
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get();

    $data = [
        'results'       => $query->result_array(),
        'total_records' => $total_records,
        'page'          => $page,
        'limit'         => $limit
    ];

    // Return JSON
    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($data));
}
///one
public function binarymatched_statement()
    {
        $data = [];
        $data["tag"] = "Binary Pv Matching";
        $data["title"] = "statament";
        $this->load->view("users/pv_matching", $data);
    }
    public function fetch_data_pv_detail()
{
    $user_id = $this->session->userdata('user_id');
    $inputval = $this->input->post('user_id'); // this is your search input
    $limit = 100;
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;
    // ------------------
    // COUNT TOTAL RECORDS
    // ------------------
    $this->db->from('pv_wallet');
    $this->db->where('registeruser_id', $user_id);

    if (!empty($inputval)) {
        $this->db->group_start();
        $this->db->like('wstatus', $inputval);
        $this->db->or_like('remark', $inputval);
        $this->db->or_like('credit', $inputval);
        $this->db->or_like('debit', $inputval);
        $this->db->or_like('wdate', $inputval);
        $this->db->or_like('left', $inputval);
        $this->db->or_like('right', $inputval);
        $this->db->or_like('left_carry', $inputval);
        $this->db->or_like('right_carry', $inputval);
        $this->db->or_like('pv_match', $inputval);
      $this->db->group_end();
    }

    $total_records = $this->db->count_all_results();

    // ------------------
    // FETCH PAGINATED RECORDS
    // ------------------
    $this->db->from('pv_wallet');
    $this->db->where('registeruser_id', $user_id);

    if (!empty($inputval)) {
        $this->db->group_start();
        $this->db->like('wstatus', $inputval);
        $this->db->or_like('remark', $inputval);
        $this->db->or_like('credit', $inputval);
        $this->db->or_like('debit', $inputval);
        $this->db->or_like('wdate', $inputval);
         $this->db->or_like('left', $inputval);
        $this->db->or_like('right', $inputval);
        $this->db->or_like('left_carry', $inputval);
        $this->db->or_like('right_carry', $inputval);
        $this->db->or_like('pv_match', $inputval);
        $this->db->group_end();
    }

    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get();

    echo json_encode([
        'total_records' => $total_records,
        'records' => $query->result_array()
    ]);
}
// stop// one
// two 





public function repurchase_binary_match()
    {
        $data = [];
        $data["tag"] = "Re-Purchase PV Matching";
        $data["title"] = "statament";
        $this->load->view("users/rpv_matching", $data);
    }



    public function fetch_data_rpv_matchingss()
{
    $user_id = $this->session->userdata('user_id');
    $inputval = $this->input->post('user_id'); // this is your search input
    $limit = 100;
    $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
    $offset = ($page - 1) * $limit;

    // ------------------
    // COUNT TOTAL RECORDS
    // ------------------
    $this->db->from('rpv_wallet');
    $this->db->where('registeruser_id', $user_id);

    if (!empty($inputval)) {
        $this->db->group_start();
        $this->db->like('wstatus', $inputval);
        $this->db->or_like('remark', $inputval);
        $this->db->or_like('credit', $inputval);
        $this->db->or_like('debit', $inputval);
        $this->db->or_like('wdate', $inputval);
        $this->db->or_like('left', $inputval);
        $this->db->or_like('right', $inputval);

        $this->db->or_like('left_carry', $inputval);
        $this->db->or_like('right_carry', $inputval);
         $this->db->or_like('rpv_match', $inputval);
        $this->db->group_end();
    }
    $total_records = $this->db->count_all_results();

    // ------------------
    // FETCH PAGINATED RECORDS
    // ------------------
    $this->db->from('rpv_wallet');
    $this->db->where('registeruser_id', $user_id);

    if (!empty($inputval)) {
        $this->db->group_start();
          $this->db->like('wstatus', $inputval);
        $this->db->or_like('remark', $inputval);
        $this->db->or_like('credit', $inputval);
        $this->db->or_like('debit', $inputval);
        $this->db->or_like('wdate', $inputval);
        $this->db->or_like('left', $inputval);
        $this->db->or_like('right', $inputval);

        $this->db->or_like('left_carry', $inputval);
        $this->db->or_like('right_carry', $inputval);
         $this->db->or_like('rpv_match', $inputval);
        $this->db->group_end();
    }

    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    $query = $this->db->get();

    echo json_encode([
        'total_records' => $total_records,
        'records' => $query->result_array()
    ]);
}
//stop two
}
