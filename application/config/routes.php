<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

$route['default_controller'] = 'home';
// $route['default_controller'] = 'Welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
// $route[''] = 'Home';
$route['about-us'] = 'Home/about';
$route['service-details'] = 'Home/service_detials';
$route['contact-us'] = 'Home/contact';
$route['services'] = 'Home/services';
$route['gallery'] = 'Home/gallery';
$route['blog-details'] = 'Home/blog_details';
$route['faqs-details'] = 'Home/faq_details';
$route['terms-condition'] = 'Home/terms_conditions';
$route['features'] = 'Home/features';
$route['product'] = 'Home/product';

$route['forgot-password']='Home/forget_password';
$route['signin'] = 'Home/sign_in';
$route['user-logout']='Home/user_logout';
$route['godirect/(:any)/(:any)']="Home/directLogin/$1/$2";
$route['signup/(:any)'] = 'Home/sign_up/$1';
/////////////////////////////////////////////////////////////------- users controller 
$route['dashboard']='User/index';
$route['profile']="User/profile";
$route['change-password']="User/change_pwd";
$route['change-txn-password']="User/change_Txnpwd";
$route['update-bank']="User/update_bankDetails";
$route['update-usdt']="User/update_usdt";
$route['myrefrral']="User/getdirect";
$route['my-team']="User/getlevelbinaryteams";//getlevel binaryteams
$route['binary-tree']="User/mshow";//bin_show
$route['top-up']="User/mytopup";
// $route['top_up/(:any)']="User/mytop_uppop_up/$1";
$route['top-up-history']="User/mytop_history";
$route['funds-request']="User/my_fund_request";
$route['fund_transfer_active']="User/fundsTransfer_usrs";
$route['fund-request-history']="User/fundrequest_history";
$route['fund-transfer-recieve-details']="User/transfer_receive_fund";
$route['statement']="User/all_statement";

$route['fund-transfer-history']="User/fund_transfer_history";



$route['purchase-request']="User/purchase_request";
$route['purchase-request-history']="User/purchase_request_history";


$route['withdrawal']="User/withdrawal";
$route['withdrawal-request']="User/withdrawal_request";
$route['widthrawal-history']="User/my_withdrawl_history";
 $route['delemail/(:any)'] = 'User/hide_mail/$1';
$route['mail/(:any)'] = "User/mail_page/$1";
$route['support-inbox'] = "User/supportInbox";
$route['support-outbox'] = "User/supportOutbox";
$route['support-email'] = "User/supportEmail";
$route['video-ads']="User/myvideos";

$route['old-income']="User/show_add_income_old";
$route['ads-income']="User/show_add_income";
$route['ads-level-income']="User/show_adds_level_income";
$route['income-statement']="user/myincome";
// $route['royalty-income']="User/royalty_income";
$route['reward-income']="user/reward_income";
$route['nominee']="user/nominee_detisl";
$route['fastest-reward-income']="User/fastest_month_income";
$route['pool-status']="user/show_pool_status";

$route['shopping-income']="User/shopping_income";
$route['advertisement-income']="User/advertisement_income";
$route['binary-income']="User/binary_income";
$route['re-purchase-income-binary']="User/re_purchase_income_bn";
$route['re-purchase-income-adver']="User/re_purchase_income_add";
$route['autopool-income']="User/autopool_income";
$route['royalty-income']="User/royalty_income";
$route['award-rewards']="User/award_rewards";

$route['award-rewards']="User/award_rewards";

$route['non-working-statement']="User/get_non_statement";
$route['binary-statement']="User/repurchase_binar_statement";
$route['add-statement']="User/repuchase_ad_statement";

$route['activation-statment']="User/activation_statement";
$route['purchase-history']="User/purchase_statement";

$route['pv-matched']="User/binarymatched_statement";
$route['rpv-matched']="User/repurchase_binary_match";
$route['completed-autopool']="User/show_complete_pool";
$route['re-topup-point']="User/re_topup_point";




