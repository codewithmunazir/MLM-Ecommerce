<!DOCTYPE html>
<html lang="en">

<head>
     <!-- Title Meta -->
     <meta charset="utf-8" />
     <title><?php echo $title;?></title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="description" content="A fully responsive premium admin dashboard template" />
     <meta name="author" content="Techzaa" />
     <meta http-equiv="X-UA-Compatible" content="IE=edge" />

     <!-- App favicon -->
     <link rel="shortcut icon" href="<?php echo base_url();?>User_assets/assets/images/favicon.png">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
     
     <link href="<?php echo base_url();?>User_assets/assets/vendor/gridjs/theme/mermaid.min.css" rel="stylesheet" type="text/css" />

     <!-- <link href="<?php echo base_url();?>User_assets/css2.css" rel="stylesheet" type="text/css" /> -->

     <!-- Vendor css (Require in all Page) -->
     <link href="<?php echo base_url();?>User_assets/assets/css/vendor.min.css" rel="stylesheet" type="text/css" />

     <!-- Icons css (Require in all Page) -->
     <link href="<?php echo base_url();?>User_assets/assets/css/icons.min.css" rel="stylesheet" type="text/css" />

     <!-- App css (Require in all Page) -->
     <link href="<?php echo base_url();?>User_assets/assets/css/app.min.css" rel="stylesheet" type="text/css" />
     <!-- <link href="<?php echo base_url();?>User_assets/css2.css" rel="stylesheet" type="text/css" /> -->
     <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
     <style type="text/css" data-href="<?php echo base_url();?>User_assets/lib/style.css"></style>
     <!-- Theme Config js (Require in all Page) -->
     <script src="<?php echo base_url();?>User_assets/assets/js/config.js"></script>
      <script src="https://d3js.org/d3.v7.min.js"></script>



     
<style>
 body
{
    counter-reset: Serial;           /* Set the Serial counter to 0 */
}


    .auto-index td:first-child:before
{
  counter-increment: Serial;      /* Increment the Serial counter */
  content: counter(Serial); /* Display the counter */
}
  

        .node circle {
            fill: #ff6c2f;
            cursor: pointer;
            height: 100px;
            width: 100px;
        }
        .node text {
            font: 12px sans-serif;
            pointer-events: none; /* Prevent mouse events on the text */
        }



      .tooltip {
        position: absolute;
        padding: 8px;
        background: lightgray;
        border: 1px solid #ddd;
        border-radius: 4px;
        pointer-events: none;
        font-size: 12px;
        color: #333;
        display: none;
    }

    /* Tooltip table styling */
    .tooltip table {
        width: 100%;
        border-collapse: collapse;
    }

    .tooltip th, .tooltip td {
        padding: 4px;
        border: 1px solid #ccc;
        text-align: left;
        
    }

    .tooltip th, .tooltip td{
        background-color: #2D2D2D;
        font-weight: bold;
    }

    </style>
</head>

<body>
<?php
                        $getU_id=$this->session->userdata('user_id'); 
                        $userDetai=getUserDetailsByspon_Id($getU_id);
            ?>

     <!-- START Wrapper -->
     <div class="wrapper">

          <!-- ========== Topbar Start ========== -->
          <header class="topbar">
               <div class="container-fluid">
                    <div class="navbar-header">
                         <div class="d-flex align-items-center">
                              <!-- Menu Toggle Button -->
                              <div class="topbar-item">
                                   <button type="button" class="button-toggle-menu me-2">
                                        <iconify-icon icon="solar:hamburger-menu-broken" class="fs-24 align-middle"></iconify-icon>
                                   </button>
                              </div>

                              <!-- Menu Toggle Button -->
                              <div class="topbar-item">
                                   <!-- <h4 class="fw-bold topbar-button pe-none text-uppercase mb-0">Welcome!</h4> -->
                                   <img src="<?php echo base_url();?>User_assets/assets/images/logo-dark.png" class="logo-lg" alt="logo dark">
                              </div>
                         </div>

                         <div class="d-flex align-items-center gap-1">

                             

                              

                             

                              <!-- User -->
                              <div class="dropdown topbar-item">
                                   <a type="button" class="topbar-button" href="<?php echo base_url();?>user-logout">
                                        <span class="d-flex align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="currentColor">
                                   <!-- Door/Frame -->
                                   <rect x="4" y="4" width="14" height="24" rx="2" ry="2" stroke="red" stroke-width="2" fill="none"/>

                                   <!-- Arrow -->
                                   <path d="M20 16h-8" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"/>
                                   <path d="M23 12l4 4-4 4" stroke="currentColor" stroke-width="2" fill="" stroke-linecap="round" stroke-linejoin="round"/>
                                   </svg> 
                                        <!-- <img class="rounded-circle" width="32" src="<?php echo base_url();?>User_assets/assets/images/users/avatar-1.jpg" alt="avatar-3"> -->
                                        </span>
                                        

                                   </a>
                                   
                              </div>

                              <!-- App Search-->
                              <!-- <form class="app-search d-none d-md-block ms-2">
                                   <div class="position-relative">
                                        <input type="search" class="form-control" placeholder="Search..." autocomplete="off" value="">
                                        <iconify-icon icon="solar:magnifer-linear" class="search-widget-icon"></iconify-icon>
                                   </div>
                              </form> -->
                         </div>
                    </div>
               </div>
          </header>

          <!-- Activity Timeline -->
          <div>
               <div class="offcanvas offcanvas-end border-0" tabindex="-1" id="theme-activity-offcanvas" style="max-width: 450px; width: 100%;">
                    <div class="d-flex align-items-center bg-primary p-3 offcanvas-header">
                         <h5 class="text-white m-0 fw-semibold">Activity Stream</h5>
                         <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>

                    <div class="offcanvas-body p-0">
                         <div data-simplebar class="h-100 p-4">
                              <div class="position-relative ms-2">
                                   <span class="position-absolute start-0  top-0 border border-dashed h-100"></span>
                                   <div class="position-relative ps-4">
                                        <div class="mb-4">
                                             <span class="position-absolute start-0 avatar-sm translate-middle-x bg-danger d-inline-flex align-items-center justify-content-center rounded-circle text-light fs-20"><iconify-icon icon="iconamoon:folder-check-duotone"></iconify-icon></span>
                                             <div class="ms-2">
                                                  <h5 class="mb-1 text-dark fw-semibold fs-15 lh-base">Report-Fix / Update </h5>
                                                  <p class="d-flex align-items-center">Add 3 files to <span class=" d-flex align-items-center text-primary ms-1"><iconify-icon icon="iconamoon:file-light"></iconify-icon> Tasks</span></p>
                                                  <div class="bg-light bg-opacity-50 rounded-2 p-2">
                                                       <div class="row">
                                                            <div class="col-lg-6 border-end border-light">
                                                                 <div class="d-flex align-items-center gap-2">
                                                                      <i class="bx bxl-figma fs-20 text-red"></i>
                                                                      <a href="#!" class="text-dark fw-medium">Concept.fig</a>
                                                                 </div>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                 <div class="d-flex align-items-center gap-2">
                                                                      <i class="bx bxl-file-doc fs-20 text-success"></i>
                                                                      <a href="#!" class="text-dark fw-medium">larkon.docs</a>
                                                                 </div>
                                                            </div>
                                                       </div>
                                                  </div>
                                                  <h6 class="mt-2 text-muted">Monday , 4:24 PM</h6>
                                             </div>
                                        </div>
                                   </div>
                                   <div class="position-relative ps-4">
                                        <div class="mb-4">
                                             <span class="position-absolute start-0 avatar-sm translate-middle-x bg-success d-inline-flex align-items-center justify-content-center rounded-circle text-light fs-20"><iconify-icon icon="iconamoon:check-circle-1-duotone"></iconify-icon></span>
                                             <div class="ms-2">
                                                  <h5 class="mb-1 text-dark fw-semibold fs-15 lh-base">Project Status
                                                  </h5>
                                                  <p class="d-flex align-items-center mb-0">Marked<span class=" d-flex align-items-center text-primary mx-1"><iconify-icon icon="iconamoon:file-light"></iconify-icon> Design </span> as <span class="badge bg-success-subtle text-success px-2 py-1 ms-1"> Completed</span></p>
                                                  <div class="d-flex align-items-center gap-3 mt-1 bg-light bg-opacity-50 p-2 rounded-2">
                                                       <a href="#!" class="fw-medium text-dark">UI/UX Figma Design</a>
                                                       <div class="ms-auto">
                                                            <a href="#!" class="fw-medium text-primary fs-18" data-bs-toggle="tooltip" data-bs-title="Download" data-bs-placement="bottom"><iconify-icon icon="iconamoon:cloud-download-duotone"></iconify-icon></a>
                                                       </div>
                                                  </div>
                                                  <h6 class="mt-3 text-muted">Monday , 3:00 PM</h6>
                                             </div>
                                        </div>
                                   </div>
                                   <div class="position-relative ps-4">
                                        <div class="mb-4">
                                             <span class="position-absolute start-0 avatar-sm translate-middle-x bg-primary d-inline-flex align-items-center justify-content-center rounded-circle text-light fs-16">UI</span>
                                             <div class="ms-2">
                                                  <h5 class="mb-1 text-dark fw-semibold fs-15">Larkon Application UI v2.0.0 <span class="badge bg-primary-subtle text-primary px-2 py-1 ms-1"> Latest</span>
                                                  </h5>
                                                  <p>Get access to over 20+ pages including a dashboard layout, charts, kanban board, calendar, and pre-order E-commerce & Marketing pages.</p>
                                                  <div class="mt-2">
                                                       <a href="#!" class="btn btn-light btn-sm">Download Zip</a>
                                                  </div>
                                                  <h6 class="mt-3 text-muted">Monday , 2:10 PM</h6>
                                             </div>
                                        </div>
                                   </div>
                                   <div class="position-relative ps-4">
                                        <div class="mb-4">
                                             <span class="position-absolute start-0 translate-middle-x bg-success bg-gradient d-inline-flex align-items-center justify-content-center rounded-circle text-light fs-20"><img src="<?php echo base_url();?>User_assets/assets/images/users/avatar-7.jpg" alt="avatar-5" class="avatar-sm rounded-circle"></span>
                                             <div class="ms-2">
                                                  <h5 class="mb-0 text-dark fw-semibold fs-15 lh-base">Alex Smith Attached Photos
                                                  </h5>
                                                  <div class="row g-2 mt-2">
                                                       <div class="col-lg-4">
                                                            <a href="#!">
                                                                 <img src="<?php echo base_url();?>User_assets/assets/images/small/img-6.jpg" alt="" class="img-fluid rounded">
                                                            </a>
                                                       </div>
                                                       <div class="col-lg-4">
                                                            <a href="#!">
                                                                 <img src="<?php echo base_url();?>User_assets/assets/images/small/img-3.jpg" alt="" class="img-fluid rounded">
                                                            </a>
                                                       </div>
                                                       <div class="col-lg-4">
                                                            <a href="#!">
                                                                 <img src="<?php echo base_url();?>User_assets/assets/images/small/img-4.jpg" alt="" class="img-fluid rounded">
                                                            </a>
                                                       </div>
                                                  </div>
                                                  <h6 class="mt-3 text-muted">Monday 1:00 PM</h6>
                                             </div>
                                        </div>
                                   </div>
                                   <div class="position-relative ps-4">
                                        <div class="mb-4">
                                             <span class="position-absolute start-0 translate-middle-x bg-success bg-gradient d-inline-flex align-items-center justify-content-center rounded-circle text-light fs-20"><img src="<?php echo base_url();?>User_assets/assets/images/users/avatar-6.jpg" alt="avatar-5" class="avatar-sm rounded-circle"></span>
                                             <div class="ms-2">
                                                  <h5 class="mb-0 text-dark fw-semibold fs-15 lh-base">Rebecca J. added a new team member
                                                  </h5>
                                                  <p class="d-flex align-items-center gap-1"><iconify-icon icon="iconamoon:check-circle-1-duotone" class="text-success"></iconify-icon> Added a new member to Front Dashboard</p>
                                                  <h6 class="mt-3 text-muted">Monday 10:00 AM</h6>
                                             </div>
                                        </div>
                                   </div>
                                   <div class="position-relative ps-4">
                                        <div class="mb-4">
                                             <span class="position-absolute start-0 avatar-sm translate-middle-x bg-warning d-inline-flex align-items-center justify-content-center rounded-circle text-light fs-20"><iconify-icon icon="iconamoon:certificate-badge-duotone"></iconify-icon></span>
                                             <div class="ms-2">
                                                  <h5 class="mb-0 text-dark fw-semibold fs-15 lh-base">Achievements
                                                  </h5>
                                                  <p class="d-flex align-items-center gap-1 mt-1">Earned a <iconify-icon icon="iconamoon:certificate-badge-duotone" class="text-danger fs-20"></iconify-icon>" Best Product Award"</p>
                                                  <h6 class="mt-3 text-muted">Monday 9:30 AM</h6>
                                             </div>
                                        </div>
                                   </div>
                              </div>
                              <a href="#!" class="btn btn-outline-dark w-100">View All</a>
                         </div>
                    </div>
               </div>
          </div>

          <!-- Right Sidebar (Theme Settings) -->
         
          <!-- ========== Topbar End ========== -->

          <!-- ========== App Menu Start ========== -->
          <div class="main-nav">
               <!-- Sidebar Logo -->
               <div class="logo-box">
                    <a href="<?php echo base_url();?>" class="logo-dark">
                         <!-- <img src="<?php //echo base_url();?>User_assets/assets/images/logo-sm.png" class="logo-sm" alt="logo sm">-->
                         <img src="<?php echo base_url();?>User_assets/assets/images/logo-dark.png" class="logo-lg" alt="logo dark"> 
                        
                         
                    </a>

                    <a href="<?php echo base_url();?>" class="logo-light">
                         <!-- <img src="<?php //echo base_url();?>User_assets/assets/images/logo-sm.png" class="logo-sm" alt="logo sm"> -->
                         <img src="<?php echo base_url();?>User_assets/assets/images/logo-dark.png" class="logo-lg" alt="logo dark"> 
                    </a>
               </div>

               <!-- Menu Toggle Button (sm-hover) -->
               <button type="button" class="button-sm-hover" aria-label="Show Full Sidebar">
                    <iconify-icon icon="solar:double-alt-arrow-right-bold-duotone" class="button-sm-hover-icon"></iconify-icon>
               </button>

               <div class="scrollbar" data-simplebar>
                    <ul class="navbar-nav" id="navbar-nav">

                         <li class="menu-title">General</li>

                         <li class="nav-item">
                              <a class="nav-link" href="<?php echo base_url();?>dashboard">
                                   <span class="nav-icon">
                                        <iconify-icon icon="solar:widget-5-bold-duotone"></iconify-icon>
                                   </span>
                                   <span class="nav-text"> Dashboard </span>
                              </a>
                         </li>

                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarProducts" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarProducts">
                                   <span class="nav-icon">
                                        <iconify-icon icon="solar:t-shirt-bold-duotone"></iconify-icon>
                                   </span>
                                   <span class="nav-text"> Profile </span>
                              </a>
                              <div class="collapse" id="sidebarProducts">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>profile">My Profile</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>change-password">Change Password</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>change-txn-password">Change Transaction Password</a>
                                        </li>
                                         <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>nominee">Update Nominee Details</a>
                                        </li> 
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>update-bank"> Update  KYC & Bank Details</a>
                                        </li>
                                      
                                   </ul>
                              </div>
                         </li>
      
                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarCategory" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCategory">
                                   <span class="nav-icon">
                                        <iconify-icon icon="solar:clipboard-list-bold-duotone"></iconify-icon>
                                   </span>
                                   <span class="nav-text"> My Team </span>
                              </a>
                              <div class="collapse" id="sidebarCategory">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>myrefrral">My Direct</a>
                                        </li>                         
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>my-team">My Team</a>
                                        </li>
                                        <!-- <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php //echo base_url();?>binary-tree">binary tree</a>
                                        </li> -->
                                   </ul>
                              </div>
                         </li>

                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarInventory" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarInventory">
                                   <span class="nav-icon">
                                        <iconify-icon icon="solar:box-bold-duotone"></iconify-icon>
                                   </span>
                                   <span class="nav-text"> Activation </span>
                              </a>
                              <div class="collapse" id="sidebarInventory">
                                   <ul class="nav sub-navbar-nav">

                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link"  href="<?php echo base_url();?>top-up" >Activation</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>top-up-history" >Activation-History</a>
                                        </li>
                                   </ul>
                              </div>
                         </li>
  
                </a>
           
                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarOrders" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarOrders">
                                   <span class="nav-icon">
                                        <iconify-icon icon="solar:bag-smile-bold-duotone"></iconify-icon>
                                   </span>
                                   <span class="nav-text"> Fund </span>
                              </a>
                              <div class="collapse" id="sidebarOrders">
                                   <ul class="nav sub-navbar-nav">

                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>funds-request"> Fund Request</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>fund_transfer_active">  Fund Transfer</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>fund-request-history">Fund-Request-History</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>fund-transfer-recieve-details"> Wallet-History</a>
                                        </li>
                                   </ul>
                              </div>
                         </li>

                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarPurchases" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarPurchases">
                                   <span class="nav-icon">
                                        <iconify-icon icon="solar:card-send-bold-duotone"></iconify-icon>
                                   </span>
                                   <span class="nav-text">  Statement </span>
                              </a>
                              <div class="collapse" id="sidebarPurchases">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>statement" > All transaction </a>
                                        </li>
                                       <!--  <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="purchase-order.html">Order</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="purchase-returns.html">Return</a>
                                        </li> -->
                                   </ul>
                              </div>
                         </li>

                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarAttributes" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarAttributes">
                                   <span class="nav-icon">
                                        <iconify-icon icon="solar:dollar-minimalistic-bold-duotone"></iconify-icon>
                                   </span>
                                   <span class="nav-text"> Income </span>
                              </a>
                              <div class="collapse" id="sidebarAttributes">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link"href="<?php echo base_url();?>ads-income">Ads income</a>
                                        </li>
                                         
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>ads-level-income">Level Income</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>royalty-income">Royalty Income</a>
                                        </li> 
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>reward-income">Reward Income</a>
                                        </li> 
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>fastest-reward-income">Fastest Reward Income</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link"href="<?php echo base_url();?>old-income">Old  Income</a>
                                        </li>
                                   </ul>
                              </div>
                         </li>

                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarInvoice" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarInvoice">
                                   <span class="nav-icon">
                                        <iconify-icon icon="solar:bill-list-bold-duotone"></iconify-icon>
                                   </span>
                                   <span class="nav-text">  Withdrawal </span>
                              </a>
                              <div class="collapse" id="sidebarInvoice">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>withdrawal"> Withdrawal-Request</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php echo base_url();?>widthrawal-history">Withdrawal-History</a>
                                        </li>                            
                                        <!-- <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?php// echo base_url();?>widthrawal-history">Create</a>
                                        </li> -->

                                   </ul>
                              </div>
                         </li>

                         

                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarRoles" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarRoles">
                                   <span class="nav-icon">
                                          <iconify-icon icon="solar:mailbox-bold-duotone"></iconify-icon>
                                   </span>
                                   <span class="nav-text"> Support </span>
                              </a>
                              <div class="collapse" id="sidebarRoles">
                                   <ul class="nav sub-navbar-nav">
                                        <ul class="nav sub-navbar-nav">
                                             <li class="sub-nav-item">
                                                  <a class="sub-nav-link" href="<?php echo base_url();?>support-inbox">Inbox</a>
                                             </li>
                                             <li class="sub-nav-item">
                                                  <a class="sub-nav-link" href="<?php echo base_url();?>support-outbox">Outbox</a>
                                             </li>
                                             <li class="sub-nav-item">
                                                  <a class="sub-nav-link" href="<?php echo base_url();?>support-email">Write Email</a>
                                             </li>
                                            
                                        </ul>
                                   </ul>
                              </div>
                         </li>

                         

                        <!--  <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarCustomers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCustomers">
                                   <span class="nav-icon">
                                        <iconify-icon icon="solar:users-group-two-rounded-bold-duotone"></iconify-icon>
                                   </span>
                                   <span class="nav-text"> Community </span>
                              </a>
                              <div class="collapse" id="sidebarCustomers">
                                   <ul class="nav sub-navbar-nav">
            
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="https://wa.me/1234567890" target="_blank"> <i class="bi bi-whatsapp"></i>  WhatsApp</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="https://t.me/yourtelegramusername"  target="_blank"> <i class="bi bi-telegram"></i> Telegram</a>
                                        </li>
                                   </ul>
                              </div>
                         </li> -->
                              <li class="nav-item">
                              <a class="nav-link" href="<?php echo base_url();?>user-logout">
                                   <span class="nav-icon icon-danger">
                                        <iconify-icon icon="solar:logout-bold-duotone"></iconify-icon>
                                   </span>
                                   <span class="nav-text text-danger">Logout </span>
                              </a>
                         </li>
                         
                    </ul>
               </div>
          </div>