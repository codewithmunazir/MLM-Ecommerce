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
|$route['dashboard'] = 'pages/dashboard';
$route['distributer-details/(:any)']="pages/user_rs/$1";
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// ----------------------------------- Admin------------------------------------------------------
$route['login-admin']="Home/admin_login";
$route['update_adds']="Admin/update_adds_f";
$route['reply_email/(:any)']="Admin/show_page/$1";
$route['email_reply']="Admin/get_singlmsg";
$route['create_news']="Admin/create_news";
$route['inbox']="Admin/inbox";
$route['outbox']="Admin/outbox";
$route['compose']="Admin/compose_email";
$route['our-all-users']="Admin/our_users";
$route['my_our-all-users']="Admin/our_usersd";
$route['update_user_profile/(:any)']="Admin/update_profile/$1";
$route['fund-transfer']="Admin/fundTransfer";
$route['payment-transfer']="Admin/fundTransfer";

$route['funds-transfer-history']="Admin/fundstransHistory";
$route['top-up-byadmin']="Admin/topup_admin";
$route['top-up-history-byadmin']="Admin/topup_history_admin";
$route['level_income_all_user_list']="Admin/level_income_alluser";
$route['withdrawal-request_admin']="Admin/withdrawal_request";
$route['withdrawal-history_admin']="Admin/withdrawal_history";
$route['change_password']="Admin/change_passwords";
$route['inr-qr']="Admin/update_inr_qr";
$route['usdt-qr']="Admin/update_usdt_qr";
$route['fund-request_admin']="Admin/fund_request";
$route['fund-history_admin']="Admin/fund_request_history";
$route['purchage-request_admin']="Admin/purchage_request";
$route['purchage-history_admin']="Admin/purchage_request_history";


$route['advertisement-income-history_admin']="Admin/trade_income_fund_request_history";
$route['counpons-history']="Admin/oldtrade_income_fund_request_history";
$route['binary-income-history_admin']="Admin/level_income_fund_request_history";
$route['booster-income-history_admin']="Admin/booster_income_fund_request_history";
$route['adver_repurchase-income-history_admin']="Admin/repurchage_income_fund_request_history";
$route['binary-re-purchasing-history_admin']="Admin/binary_repuchase_income_fund_request_history";
$route['auto-pool-history_admin']="Admin/fastest_income_fund_request_history";//addd
$route['royalty-history_admin']="Admin/salary_income_fund_request_history";
$route['reward-income-history_admin']="Admin/funds_income_fund_request_history";
//$route['binary-re-purchasing-history_admin']="Admin/booster_income_fund_request_history";
//$route['direct-income-history_admin']="Admin/direct_income_fund_request_history";

//$route['binary-re-purchasing-history_admin']="Admin/booster_income_fund_request_history";
//$route['direct-income-history_admin']="Admin/direct_income_fund_request_history";

// $route['reward-income-history_admin']="Admin/salary_income_fund_request_history";
// $route['royalty-history_admin']="Admin/funds_income_fund_request_history";
// $route['auto-pool-history_admin']="Admin/fastest_income_fund_request_history";//addd
$route['pay_outs']="Admin/transfer_now";
$route['chkk_ip']="Admin/know_ip";
$route['change_status_services']="Admin/Services_block_unblock";
$route['callback']="Callback/index";
$route['auto_global_team']="Admin/increase_user";
$route['wallete_statement']="Admin/get_all_funds_wllete_statment";
$route['non-working-statement']="Admin/get_all_non_working_wllete_statment";
$route['working-statement']="Admin/get_all_working_wllete_statment";
$route['binary_repucahase-statement']="Admin/get_reprcahge_binaryy";

$route['add-video-link']="Admin/add_vedio_links";
$route['add-video-link-list']="Admin/get_all_adds_list";
$route['kyc-verify']="Admin/get_verify";
$route['kyc-reject']="Admin/kyc_reject_list";

$route['royalty-list']="Admin/royalty_percent_list";
$route['silver']="Admin/silver_list";
$route['gold']="Admin/gold_list";
$route['diamond']="Admin/diamond_list";
$route['crown']="Admin/crown_list";
$route['paradise']="Admin/paradise_list";
$route['nominee-list']="Admin/nominee_history";
$route['export']="Admin/export_wthdra";
$route['fastest-user-list']="Admin/fastest_user_list";// add
$route['reward-user-list']="Admin/reward_user_list";// add
$route['all-royalty-user']="Admin/all_list_rank";// add
$route['fund-transer-wallet']="Admin/common_fundTransfer";
$route['salles-manager']="Admin/add_user_manager";
$route['assign-users']="Admin/our_alluser";
$route['mycoupon/(:any)']="Admin/coupons/$1";
$route['shopping-coupon']="Admin/shopping_coupon";
$route['manually-cron']="Admin/manuallycrone";

$route['purchage-statement']="Admin/purcahging_statement";
$route['binary-pv-matching']="Admin/pv_binarymatch_statement";
$route['re-purchase-binary-pv']="Admin/re_prchasepv_binarymatch_statement";

$route['auto-pool']="Admin/auto_statement";

$route['upgrade-pool_users']="Admin/upgrade_auto_statement";
$route['re-topup-point']="Admin/retopup_income_fund_request_history";

















