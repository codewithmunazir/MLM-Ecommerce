<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
      <meta name="application-name" content="Trade">
      <meta name="apple-mobile-web-app-title" content="Trade">
      <meta name="apple-mobile-web-app-capable" content="yes">
      <meta name="mobile-web-app-capable" content="yes">
      <meta name="apple-mobile-web-app-status-bar-style" content="white">
      <link rel="apple-touch-icon" href="<?php echo base_url(); ?>assets/images/logo-free-shop-2.png">
      <meta http-equiv="x-ua-compatible" content="ie=edge">
      <title>Free Shopping - <?php echo $title; ?></title>
      <meta name="description" content="Trade.">
      <link rel="icon" type="image/png" href="<?php echo base_url(); ?>assets/images/logo-free-shop-2.png">
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
      <link href="<?php echo base_url(); ?>user_assets/css2-1?family=Open+Sans:wght@300..800&family=SUSE:wght@100..800&display=swap" rel="stylesheet">
      <style>:root{--adminuiux-content-font:"Open Sans",sans-serif;--adminuiux-content-font-weight:400;--adminuiux-title-font:"SUSE",sans-serif;--adminuiux-title-font-weight:600}</style>
      <script defer="defer" src="<?php echo base_url(); ?>user_assets/js/app.js?fab783f777a9313468de"></script>
      <link href="<?php echo base_url(); ?>user_assets/css/app.css?fab783f777a9313468de" rel="stylesheet">

		<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
		<!-- <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css"> -->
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
            font: 11px sans-serif;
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
   <body class="main-bg main-bg-opac roundedui adminuiux-header-standard adminuiux-sidebar-standard theme-orange adminuiux-header-transparent adminuiux-sidebar-fill-theme bg-white scrollup" data-theme="theme-orange" data-sidebarfill="adminuiux-sidebar-fill-theme" data-bs-spy="scroll" data-bs-target="#list-example" data-bs-smooth-scroll="true" tabindex="0" data-sidebarlayout="adminuiux-sidebar-standard" data-headerlayout="adminuiux-header-standard" data-headerfill="adminuiux-header-transparent">
      <div class="pageloader">
         <div class="container h-100">
            <div class="row justify-content-center align-items-center text-center h-100 pb-ios">
               <div class="col-12 mb-auto pt-4"></div>
               <div class="col-auto">
                  <img src="<?php echo base_url(); ?>assets/images/logo-free-shop-2.png" alt="" class="height-80 mb-3">
                  <p class="h2 mb-0 text-theme-accent-1">Free Shopping</p>
                  <p class="display-3 text-theme-1 fw-bold mb-4">Life</p>
                  <div class="loader3 mb-2 mx-auto"></div>
               </div>
               <div class="col-12 mt-auto pb-4">
                  <p class="small text-secondary">Please wait we are preparing awesome things...</p>
               </div>
            </div>
         </div>
      </div>
		<?php
			$getU_id=$this->session->userdata('user_id'); 
				$userDetai=getUserDetailsByspon_Id($getU_id);

		?>
      <header class="adminuiux-header">
         <nav class="navbar navbar-expand-lg fixed-top">
            <div class="container-fluid">
               <button class="btn btn-link btn-square sidebar-toggler" type="button" onclick="initSidebar()"><i class="sidebar-svg" data-feather="menu"></i></button> 
               <a class="navbar-brand" href="<?php echo base_url(); ?>dashboard">
                  <img data-bs-img="light" src="<?php echo base_url(); ?>assets/images/logo-free-shop-2.png" alt="" style="width:150px; height: 50px;">
                  <img data-bs-img="dark" src="<?php echo base_url(); ?>assets/images/logo-free-shop-2.png" alt="" style="width:150px; height: 50px;">
                  <!-- <div class="">
                     <span class="h4">Free<span class="fw-bold">Shopping</span></span>
                     <p class="company-tagline">Dashoboard</p>
                  </div> -->
               </a>
               <div class="flex-grow-1 px-3 justify-content-center">
                  <!-- <div class="input-group input-group-md rounded search-wrap maxwidth-300 mx-auto d-none d-lg-flex shadow-sm"><span class="input-group-text border-0 bg-none"><i class="bi bi-search"></i> </span><input class="form-control border-0 bg-none" type="search" placeholder="Search here..." id="searchglobal"></div> -->
               </div>
               <div class="ms-auto">
                  <!-- <button class="btn btn-link btn-square btn-icon btn-link-header d-lg-none" type="button" onclick="openSearch()"><i data-feather="search"></i></button>  -->
                  <button class="btn btn-link btn-square btnsunmoon btn-link-header" id="btn-layout-modes-dark-page"><i class="sun mx-auto" data-feather="sun"></i> <i class="moon mx-auto" data-feather="moon"></i></button>
                 
                 
                  <div class="dropdown d-inline-block">
                     <!-- <button class="btn btn-link btn-square btn-icon btn-link-header dropdown-toggle no-caret" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i data-feather="bell"></i> 
                        <span class="position-absolute top-0 end-0 badge rounded-pill bg-danger p-1"><small>9+</small> 
                        <span class="visually-hidden">unread messages</span></span>
                     </button> -->
                     <!-- <ul class="dropdown-menu dropdown-menu-end notification-dd">
                        <li>
                           <a class="dropdown-item p-2" href="#">
                              <div class="row gx-3">
                                 <div class="col-auto">
                                    <figure class="avatar avatar-40 rounded-circle bg-pink"><i class="bi bi-gift text-white"></i></figure>
                                 </div>
                                 <div class="col">
                                    <p class="mb-2 small">Congratulation! Your property <span class="fw-bold">#H10215</span> has reached 1000 views.</p>
                                    <span class="row"><span class="col"><span class="badge badge-light rounded-pill text-bg-warning small">Directory</span></span> <span class="col-auto small opacity-75">1:00 am</span></span>
                                 </div>
                              </div>
                           </a>
                        </li>
                        <li>
                           <a class="dropdown-item p-2" href="#">
                              <div class="row gx-3">
                                 <div class="col-auto">
                                    <figure class="avatar avatar-40 rounded-circle bg-success"><i class="bi bi-patch-check text-white"></i></figure>
                                 </div>
                                 <div class="col">
                                    <p class="mb-2 small">Your property <span class="fw-bold">#H10215</span> is published and live now.</p>
                                    <span class="row"><span class="col"><span class="badge badge-light rounded-pill text-bg-primary small">System</span></span> <span class="col-auto small opacity-75">1:00 am</span></span>
                                 </div>
                              </div>
                           </a>
                        </li>
                        <li>
                           <a class="dropdown-item p-2" href="#">
                              <div class="row gx-3">
                                 <div class="col-auto">
                                    <figure class="avatar avatar-40 rounded-circle bg-info"><i class="bi bi-clipboard-check text-white"></i></figure>
                                 </div>
                                 <div class="col">
                                    <p class="mb-2 small">User <span class="fw-bold">Rahana</span> has updated <span class="fw-bold">#H10215</span> property.</p>
                                    <span class="row"><span class="col"><span class="badge badge-light rounded-pill text-bg-success small">team</span></span> <span class="col-auto small opacity-75">1:00 am</span></span>
                                 </div>
                              </div>
                           </a>
                        </li>
                        <li>
                           <div class="dropdown-item p-2">
                              <div class="row gx-3">
                                 <div class="col-auto">
                                    <figure class="avatar avatar-40 rounded-circle bg-warning"><i class="bi bi-bell text-white"></i></figure>
                                 </div>
                                 <div class="col">
                                    <p class="mb-2 small">Your subscription going to expire soon. Please <a href="javascript:void();">upgrade</a> to get service interrupt free.</p>
                                    <p class="opacity-75 small">4 days ago</p>
                                 </div>
                              </div>
                           </div>
                        </li>
                        <li class="text-center"><button class="btn btn-link text-center" onclick="notifcationAll()">View all <i class="bi bi-arrow-right fs-14"></i></button></li>
                        <li><a class="btn btn-sm btn-link theme-green" href="javascript:void();" target="_blank"><i data-feather="shopping-bag" class="avatar avatar-18 me-1"></i> Buy Now</a></li>
                     </ul> -->
					
                  </div>
						
				   	
               </div>
					<div class="dropdown d-sm-inline-block">
                  <a href="<?php echo base_url();?>user-logout" onclick="return confirmLogout();" class="btn btn-link btn-square btn-icon btn-link-header no-caret" type="button"><i class="bi bi-power"></i></a>
               </div>
            </div>
         </nav>
         <div class="adminuiux-search-full">
            <div class="row gx-2 align-items-center">
               <div class="col-auto"><button class="btn btn-link btn-square" type="button" onclick="closeSearch()"><i data-feather="arrow-left"></i></button></div>
               <div class="col"><input class="form-control pe-0 border-0" type="search" placeholder="Type something here..."></div>
               <div class="col-auto">
                  <div class="dropdown input-group-text border-0 p-0">
                     <button class="dropdown-toggle btn btn-link btn-square no-caret" type="button" id="searchfilter2" data-bs-toggle="dropdown" aria-expanded="false"><i data-feather="sliders"></i></button>
                     <div class="dropdown-menu dropdown-menu-end dropdown-dontclose width-300">
                        <ul class="nav adminuiux-nav" id="searchtab2" role="tablist">
                           <li class="nav-item" role="presentation"><button class="nav-link active" id="searchall-tab2" data-bs-toggle="tab" data-bs-target="#searchall2" type="button" role="tab" aria-controls="searchall2" aria-selected="true">All</button></li>
                           <li class="nav-item" role="presentation"><button class="nav-link" id="searchorders-tab2" data-bs-toggle="tab" data-bs-target="#searchorders2" type="button" role="tab" aria-controls="searchorders2" aria-selected="false" tabindex="-1">Orders</button></li>
                           <li class="nav-item" role="presentation"><button class="nav-link" id="searchcontacts-tab2" data-bs-toggle="tab" data-bs-target="#searchcontacts2" type="button" role="tab" aria-controls="searchcontacts2" aria-selected="false" tabindex="-1">Contacts</button></li>
                        </ul>
                        <div class="tab-content py-3" id="searchtabContent">
                           <div class="tab-pane fade active show" id="searchall2" role="tabpanel" aria-labelledby="searchall-tab2">
                              <ul class="list-group adminuiux-list-group list-group-flush bg-none show">
                                 <li class="list-group-item">
                                    <div class="row">
                                       <div class="col">Search apps</div>
                                       <div class="col-auto">
                                          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="searchswitch1"> <label class="form-check-label" for="searchswitch1"></label></div>
                                       </div>
                                    </div>
                                 </li>
                                 <li class="list-group-item">
                                    <div class="row">
                                       <div class="col">Include Pages</div>
                                       <div class="col-auto">
                                          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="searchswitch2" checked=""> <label class="form-check-label" for="searchswitch2"></label></div>
                                       </div>
                                    </div>
                                 </li>
                                 <li class="list-group-item">
                                    <div class="row">
                                       <div class="col">Internet resource</div>
                                       <div class="col-auto">
                                          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="searchswitch3" checked=""> <label class="form-check-label" for="searchswitch3"></label></div>
                                       </div>
                                    </div>
                                 </li>
                                 <li class="list-group-item">
                                    <div class="row">
                                       <div class="col">News and Blogs</div>
                                       <div class="col-auto">
                                          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="searchswitch4"> <label class="form-check-label" for="searchswitch4"></label></div>
                                       </div>
                                    </div>
                                 </li>
                              </ul>
                           </div>
                           <div class="tab-pane fade" id="searchorders2" role="tabpanel" aria-labelledby="searchorders-tab2">
                              <ul class="list-group adminuiux-list-group list-group-flush bg-none show">
                                 <li class="list-group-item">
                                    <div class="row">
                                       <div class="col">Show order ID</div>
                                       <div class="col-auto">
                                          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="searchswitch5"> <label class="form-check-label" for="searchswitch5"></label></div>
                                       </div>
                                    </div>
                                 </li>
                                 <li class="list-group-item">
                                    <div class="row">
                                       <div class="col">International Order</div>
                                       <div class="col-auto">
                                          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="searchswitch6" checked=""> <label class="form-check-label" for="searchswitch6"></label></div>
                                       </div>
                                    </div>
                                 </li>
                                 <li class="list-group-item">
                                    <div class="row">
                                       <div class="col">Taxable Product</div>
                                       <div class="col-auto">
                                          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="searchswitch7" checked=""> <label class="form-check-label" for="searchswitch7"></label></div>
                                       </div>
                                    </div>
                                 </li>
                                 <li class="list-group-item">
                                    <div class="row">
                                       <div class="col">Published Product</div>
                                       <div class="col-auto">
                                          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="searchswitch8"> <label class="form-check-label" for="searchswitch8"></label></div>
                                       </div>
                                    </div>
                                 </li>
                              </ul>
                           </div>
                           <div class="tab-pane fade" id="searchcontacts2" role="tabpanel" aria-labelledby="searchcontacts-tab2">
                              <ul class="list-group adminuiux-list-group list-group-flush bg-none show">
                                 <li class="list-group-item">
                                    <div class="row">
                                       <div class="col">Have email ID</div>
                                       <div class="col-auto">
                                          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="searchswitch9"> <label class="form-check-label" for="searchswitch9"></label></div>
                                       </div>
                                    </div>
                                 </li>
                                 <li class="list-group-item">
                                    <div class="row">
                                       <div class="col">Have phone number</div>
                                       <div class="col-auto">
                                          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="searchswitch10" checked=""> <label class="form-check-label" for="searchswitch10"></label></div>
                                       </div>
                                    </div>
                                 </li>
                                 <li class="list-group-item">
                                    <div class="row">
                                       <div class="col">Photo available</div>
                                       <div class="col-auto">
                                          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="searchswitch11" checked=""> <label class="form-check-label" for="searchswitch11"></label></div>
                                       </div>
                                    </div>
                                 </li>
                                 <li class="list-group-item">
                                    <div class="row">
                                       <div class="col">Referral</div>
                                       <div class="col-auto">
                                          <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="searchswitch12"> <label class="form-check-label" for="searchswitch12"></label></div>
                                       </div>
                                    </div>
                                 </li>
                              </ul>
                           </div>
                        </div>
                        <div class="">
                           <div class="row">
                              <div class="col"><button class="btn btn-link">Reset</button></div>
                              <div class="col-auto"><button class="btn btn-theme">Apply</button></div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </header>
