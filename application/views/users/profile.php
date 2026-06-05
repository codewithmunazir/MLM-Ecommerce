<?php include('uheader.php'); ?>
      <script>document.addEventListener("DOMContentLoaded",(function(){$("#title").length>0&&$(".title").html($("#title").html())}))</script>
      <div id="title" class="d-none">Profile</div>
      <div class="adminuiux-wrap">
         <main class="adminuiux-content" onclick="contentClick()">
            <div class="container mt-3" id="main-content">
               <div class="card adminuiux-card border-0 overflow-hidden mb-3">
                  <figure class="h-100 w-100 coverimg blur-overlay position-absolute start-0 top-0 z-index-0 opacity-50"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-1.jpg" alt=""></figure>
                  <div class="card-body text-center z-index-1">
                     <div class="avatar avatar-110 border rounded-circle mx-auto border-theme-1 mb-3">
                        <figure class="avatar avatar-100 coverimg rounded-circle"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-6.jpg" alt=""></figure>
                     </div>
                     <h5 class="mb-0"><?php echo $userDetai->fullname;?></h5>
                     <p class="small opacity-75"><?php echo $userDetai->email;?></p>
                  </div>
               </div>
               <div class="row gx-3">
                  <div class="col-12 col-md-12">
                     <div class="card adminuiux-card border-0 bg-theme-1-subtle theme-blue mb-3">
                        <div class="card-body">
                           <div class="row gx-3">
                              <div class="col">
                                 <p class="col-auto">User Id</p>
                              </div>
                              <div class="col-auto"><?php echo $userDetai->user_id;?></div>
                           </div>
                        </div>

						      <div class="card-body">
                        	<div class="row gx-3">
                              <div class="col">
                                 <p class="col-auto">Sponser Id</p>
                              </div>
                              <div class="col-auto"><?php echo $userDetai->user_id;?></div>
                        	</div>
                        </div>

                         <div class="card-body">
                        	<div class="row gx-3">
                              <div class="col">
                                 <p class="col-auto">Total Parchase</p>
                              </div>
                              <div class="col-auto">₹<?php echo purchase_ttl($userDetai->user_id); ?></div>
                        	</div>
                        </div>

						      <div class="card-body">
                        	<div class="row gx-3">
                              <div class="col">
                                 <p class="col-auto">Phone Number</p>
                              </div>
                              <div class="col-auto"><?php echo $userDetai->mobile;?></div>
                        	</div>
                        </div>

						      <div class="card-body">
                           <div class="row gx-3">
                              <div class="col">
                                 <p class="col-auto">Register Date</p>
                              </div>
                              <div class="col-auto"><?php echo $userDetai->register_date;?></div>
                        	</div>
                        </div>

                     </div>
                  </div>

               </div>
               <div class="list-group adminuiux-list-group">
                  <a class="list-group-item list-group-item-action" href="<?php echo base_url(); ?>dashboard">
                     <div class="row gx-0">
                        <div class="col align-self-center"><i data-feather="layout" class="avatar avatar-18 me-1"></i> My Dashboard</div>
                        <div class="col-auto avatar-group">
                           <figure class="avatar avatar-20 coverimg rounded-circle"><img src="<?php echo base_url(); ?>user_assets/img/modern-ai-image/user-1.jpg" alt=""></figure>
                           <figure class="avatar avatar-20 coverimg rounded-circle"><img src="<?php echo base_url(); ?>user_assets/img/modern-ai-image/user-2.jpg" alt=""></figure>
                           <figure class="avatar avatar-20 coverimg rounded-circle"><img src="<?php echo base_url(); ?>user_assets/img/modern-ai-image/user-4.jpg" alt=""></figure>
                           <div class="avatar avatar-20 bg-theme-1 rounded-circle text-center align-middle"><small class="fs-10 align-middle">9+</small></div>
                        </div>
                     </div>
                  </a>
                  <!-- <a class="list-group-item list-group-item-action" href="fitness-earning.html"><i data-feather="dollar-sign" class="avatar avatar-18 me-1"></i> Earning </a>
                  <a class="list-group-item list-group-item-action" href="fitness-subscription.html">
                     <div class="row">
                        <div class="col"><i data-feather="gift" class="avatar avatar-18 me-1"></i> Subscription</div>
                        <div class="col-auto">
                           <p class="small text-success">Upgrade</p>
                        </div>
                        <div class="col-auto"><span class="arrow bi bi-chevron-right"></span></div>
                     </div>
                  </a> -->
                  <a class="list-group-item list-group-item-action" href="<?php echo base_url();?>change-password"><i data-feather="lock" class="avatar avatar-18 me-1"></i> Change Password </a>
                  <a class="list-group-item list-group-item-action" href="<?php echo base_url();?>change-txn-password"><i data-feather="eye" class="avatar avatar-18 me-1"></i> Change Transaction Password </a>
                  <a class="list-group-item list-group-item-action" href="<?php echo base_url();?>update-bank">
                     <i data-feather="credit-card" class="avatar avatar-18 me-1"></i> Update Bank Detials 
                  </a>

				      <a class="list-group-item list-group-item-action theme-red" onclick="return confirmLogout();" href="<?php echo base_url();?>user-logout"><i data-feather="power" class="avatar avatar-18 me-1"></i> Logout</a>
               </div>
            </div>
         </main>
      </div>
     <?php include('ufooter.php') ?>
