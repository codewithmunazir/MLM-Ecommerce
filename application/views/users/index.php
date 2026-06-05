<?php include('uheader.php'); ?>
      <?php include('usidebar.php'); ?>
         <main class="adminuiux-content has-sidebar" onclick="contentClick()">
            <div class="container mt-3" id="main-content">
               <div class="gx-3 align-items-center">
                  <div class="row mb-3">
                     <?php
                        if ($tag === "Dashboard") {
                           $late_news = Lastest_nesw(); // Assuming Lastest_nesw() is a function that fetches the latest news object.
                           
                           // Check if $late_news is an object and if the property exists
                           if (is_object($late_news) && isset($late_news->news_crete)) {
                              $latest_news = $late_news->news_crete;  // Safe to access the property
                           } else {
                              $latest_news = "";  // If it's not an object or property doesn't exist, set it to an empty string
                           }
                        } else {
                           $latest_news = "";  // If not "Dashboard", set $latest_news to an empty string
                        }
                     ?>

                     <?php
$user_id = $userDetai->user_id;
$ttlcoupnvalue = 
    get_mycoupon_bycode($user_id, 'Coupon_210') * 210 +
    get_mycoupon_bycode($user_id, 'Coupon_175') * 175 +
    get_mycoupon_bycode($user_id, 'Coupon_140') * 140 +
    get_mycoupon_bycode($user_id, 'Coupon_105') * 105;

$ttl_earn = 
    advertisement_income($user_id) +
    nonincome_income($user_id, 'Binary Income') +
    advertisement_re_income($user_id) +
    advertisement_bn_income($user_id) +
    nonincome_income($user_id, 'Autopool Income') +
    nonincome_income($user_id, 'Royalty Income');
     
   //  nonincome_income($user_id, 'Award & Rewards');
?>
                     <div class="col-12">
                        <div class="card adminuiux-card border-1">
                           <div class="card-body">
                              <marquee  class="nav-item d-flex align-items-center" direction="left" scrollamount="5" onmouseover="this.stop()" onmouseout="this.start()">
                                 <h2><span><?php echo $latest_news; ?></span></h2>
                              </marquee>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                        <div class="col-auto mb-4">
                           <figure class="avatar avatar-60 rounded-circle coverimg align-middle"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-6.jpg" alt=""></figure>
                        </div>
                        <div class="col-9 col-sm-8 col-md-9 col-xl mb-4">
                           <h1 class="fw-bold text-theme-accent-1 mb-0">Hi, <span><?php echo $userDetai->fullname;?></span></h1>
                           <h5 class="text-theme-1">Welcome to Free Shopping Life</h5>
                        </div>

                        <?php
                            $royalty_rank = get_royalty_name_by_rank($userDetai->user_id, 'royalty');

                            if($royalty_rank) {
                              $royl_status = $royalty_rank;
                            } else {
                              $royl_status = 'NULL';
                            }
                        ?>
                        <div class="col-12 d-flex mb-2 justify-content-between">
                           <div> <h4>Royalty Rank</h4></div>
                           <div>
                              <a href="javascript:;" class="btn btn-secondary"><?php echo $royl_status; ?></a>
                             
                           </div>
                          
                        </div>
                  </div>

                  <div class="row">
                     <div class="col-12">
                        <div class="card adminuiux-card border-0 bg-theme-r-gradient mb-3">
                           <div class="card-body">
                              <div class="row gx-3 align-items-center text-white">
                                 <div class="col mb-0">
                                    <?php
                                       $ttltopupp = gettopopsum($userDetai->user_id)*5;
                                       if($ttltopupp>0)
                                       {
                                       $get_amt = $ttl_earn;
                                       // $percentt = ($get_amt/$ttltopupp)*100;
                                       $percentt = round(($get_amt / $ttltopupp) * 100, 2);

                                    }else{
                                       $get_amt = 0;
                                       $percentt = 0; //($get_amt/$ttltopupp)*100;
                                    }
                                       
                                    ?>
                                    <div class="d-flex justify-content-between">
                                       <h6>Topup Amount ₹<?php echo gettopopsum($userDetai->user_id); ?></h6>
                                       <h6>Total Income 5X</h6>
                                    </div>
                                    <div class="progress bg-white-opacity height-dynamic mb-1" role="progressbar" aria-label="Basic example" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="--h-dynamic:5px">
                                       <div class="progress-bar bg-white" style="width: <?php echo $percentt; ?>%"></div>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                       <p class=""><?php echo $percentt; ?>% Completed</p>
                                       <div>
                                          <!-- <button class="btn btn-accent btn-square"><i class="bi bi-play"></i></button> -->
                                          ₹(<?php echo $ttl_earn;?>/<?php echo gettopopsum($userDetai->user_id)*5; ?>)
                                       </div>
                                    </div>
                                 </div>
                                 
                              </div>
                              <div class="d-flex justify-content-between text-dark">
                                 <h6>Total Purchase ₹<?php echo get_all_purchase($userDetai->user_id) ?></h6>
                                 <h6>Discount ₹<?php echo get_all_discount($userDetai->user_id) ?></h6>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>


                  <div class="col-12 mb-3">
                     <div class="row">
                        <div class="col-md-3 col-6">
                           <div class="card adminuiux-car mb-3">
                              <div class="card-header"><h4 class="mb-0">Activation Balance</h4></div>
                              <div class="card-body position-relative">
                                 <h5>₹ <span class="opacity-75 mb-4"><?php echo get_user_balance_activation($userDetai->user_id);?></span></h5>
                              </div>
                           </div>
                        </div>
                     
                        <div class="col-md-3 col-6">
                           <div class="card adminuiux-car">
                              <div class="card-header"><h4 class="mb-0">Non-Working Balance</h4></div>
                              <div class="card-body position-relative">
                                 <h5>₹<span class="opacity-75 mb-4"> <?php echo get_user_balance($userDetai->user_id);
                                 //+ get_user_balance_ad_puchase($userDetai->user_id) + get_user_balance($userDetai->user_id); ?></span></h5>
                              </div>
                           </div>
                        </div>
                       <div class="col-md-3 col-6">
                           <div class="card adminuiux-car">
                              <div class="card-header"><h4 class="mb-0">Advertisement Balance</h4></div>
                              <div class="card-body position-relative">
                                 <h5>₹ <span class="opacity-75 mb-4"> <?php echo get_user_balance_ad_puchase($userDetai->user_id); ?></span></h5>
                              </div>
                           </div>
                        </div>
                     
                        <div class="col-md-3 col-6">
                           <div class="card adminuiux-car">
                              <div class="card-header"><h4 class="mb-0">Re-Purchase Advertisement</h4></div>
                              <div class="card-body position-relative">
                                 <h5>₹<span class="opacity-75 mb-4"><?php echo get_user_balance_ad_repurchase($userDetai->user_id);?></span></h5>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>



                  <div class="col-12 mb-3">
                     <div class="row">
                        <div class="col-6">
                           <div class="card adminuiux-car theme-green  mb-3">
                              <div class="card-header"><h4 class="mb-0">Total Earning</h4></div>
                              <div class="card-body position-relative">
                                 <h5>₹ <span class="opacity-75 mb-4"><?php echo $ttl_earn;?></span></h5>
                              </div>
                           </div>
                        </div>
                     
                        <div class="col-6">
                           <div class="card adminuiux-car  theme-green">
                              <div class="card-header"><h4 class="mb-0">Total Balance</h4></div>
                              <div class="card-body position-relative">
                                 <h5>₹<span class="opacity-75 mb-4"> <?php echo get_user_balance_ad_repurchase($userDetai->user_id) + get_user_balance_ad_puchase($userDetai->user_id) + get_user_balance($userDetai->user_id); ?></span></h5>
                              </div>
                           </div>
                        </div>
                       <div class="col-6">
                           <div class="card adminuiux-car theme-green">
                              <div class="card-header"><h4 class="mb-0">Topup</h4></div>
                              <div class="card-body position-relative">
                                 <h5>₹ <span class="opacity-75 mb-4"> <?php echo gettopopsum($userDetai->user_id); ?></span></h5>
                              </div>
                           </div>
                        </div>
                     
                        <div class="col-6">
                           <div class="card adminuiux-car theme-green">
                              <div class="card-header"><h4 class="mb-0">Withdrawal</h4></div>
                              <div class="card-body position-relative">
                                 <h5>₹<span class="opacity-75 mb-4"><?php echo get_width_income_success($userDetai->user_id);?></span></h5>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>

                  <div class="row">
                     <h4>My Earning</h4>
                    <!--  <div class="col-6 col-lg-4">
                        <div class="card adminuiux-card mb-3">
                           <div class="card-body text-center">
                              <div class=" mx-auto mb-3">
                                 <?php
                                  
                                    $incomeshop= $ttlcoupnvalue;//$i1+$i2+$i3+$i4;
                                 ?>

                                 <h2>₹ <?php //echo $incomeshop; ?></h2>
                              </div>
                              <h6 class="mb-0">Shopping Income</h6>
                           </div>
                        </div>
                     </div> -->
                      <div class="col-6 col-lg-4">
                        <div class="card adminuiux-card mb-3">
                           <div class="card-body text-center">
                              <div class=" mx-auto mb-3">
                                 <h2>₹ <?php echo advertisement_income($userDetai->user_id); ?></h2>
                              </div>
                              <h6 class="mb-0">Adds Income</h6>
                           </div>
                        </div>
                     </div>
                      <div class="col-6 col-lg-4">
                        <div class="card adminuiux-card mb-3">
                           <div class="card-body text-center">
                              <div class=" mx-auto mb-3">
                                 <h2>₹ <?php echo nonincome_income($userDetai->user_id, 'Binary Income');  ?></h2>
                              </div>
                              <h6 class="mb-0">Binary Income</h6>
                           </div>
                        </div>
                     </div>
                      <div class="col-6 col-lg-4">
                        <div class="card adminuiux-card mb-3">
                           <div class="card-body text-center">
                              <div class=" mx-auto mb-3">
                                 <h2>₹ <?php echo advertisement_re_income($userDetai->user_id) + advertisement_bn_income($userDetai->user_id); ?></h2>
                              </div>
                              <h6 class="mb-0">Re- Purchase Income</h6>
                           </div>
                        </div>
                     </div>
                  
                     <div class="col-6 col-lg-4">
                        <div class="card adminuiux-card mb-3">
                           <div class="card-body text-center">
                              <div class=" mx-auto mb-3">
                                 <h2>₹ <?php echo nonincome_income($userDetai->user_id, 'Autopool Income'); ?></h2>
                              </div>
                              <h6 class="mb-0">Autopool Income</h6>
                           </div>
                        </div>
                     </div>
                     <div class="col-6 col-lg-4">
                        <div class="card adminuiux-card mb-3">
                           <div class="card-body text-center">
                              <div class=" mx-auto mb-3">
                                 <h2>₹ <?php echo nonincome_income($userDetai->user_id, 'Royalty Income'); ?></h2>
                              </div>
                              <h6 class="mb-0">Royalty Income</h6>
                           </div>
                        </div>
                     </div>
                     <div class="col-6 col-lg-4">
                        <div class="card adminuiux-card mb-3">
                           <div class="card-body text-center">
                              <div class="mx-auto mb-3">
                                 <h2>₹ <?php echo ttlmyreward($userDetai->user_id, 'Award & Rewards'); ?></h2>
                              </div>
                              <h6 class="mb-0">Award & Rewards</h6>
                           </div>
                        </div>
                     </div>
                     <div class="col-6 col-lg-4">
                        <div class="card adminuiux-card mb-3">
                           <div class="card-body text-center">
                              <div class="mx-auto mb-3">
                                 <h2>₹ <?php echo nonincome_income($userDetai->user_id, 'Re-top Income');  ?></h2>
                              </div>
                              <h6 class="mb-0">Re-topup Poin Income</h6>
                           </div>
                        </div>
                     </div>
                  </div>

               </div>

               <div class="row">
                  <div class="col-12">
                     <div class="card adminuiux-card border-0 bg-theme-r-gradient mb-3">
                        <div class="card-body">
                           <div class="row gx-3 align-items-center">
                              <div class="card-header align-items-center">
                                    <h4 class="text-black">Referral Link </h4>
                                    <p><?php echo '<span style="color:blue;">'.base_url().'signup/'.$userDetai->user_id.'</sapn>';?></p>
                                    <button onclick="myReferral()" class="btn btn-primary">Copy</button><span id="showcopy" class="text-success"></span>
                                    <input type="text" id="reff_Id" value="<?php echo base_url();?>signup/<?php echo  $userDetai->user_id;?>" style="display:none">
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>

                  <script>
                     function myReferral() {
                        // Get the text field
                        var copyText = document.getElementById("reff_Id");
 
                        copyText.select();
                        copyText.setSelectionRange(0, 99999); // For mobile devices
                     
                        // Copy the text inside the text field
                        navigator.clipboard.writeText(copyText.value);

                        $("#showcopy").html('<b>Link Copied Successfully!</b>');

                         setTimeout(function() {
                           $("#showcopy").html('');
                        }, 4000); // 4000 milliseconds = 4 seconds

                     }
                  </script>

               <div class="col-12">
                  <div class="row gx-3">
                     <div class="d-flex justify-content-between mb-3">
                        <h4>My Team Status</h4>
                        <a href="javascript:;" class="btn btn-primary btn-sm rounded-pill p-2" onclick="myteamStatus()">
                           <span><i class="bi bi-eye me-1"></i>View</span>
                        </a>
                     </div>
                     <div class="col-12 col-md-4">
                        <div class="card adminuiux-card border-0 theme-purple mb-3">
                           <div class="card-header"><h4 class="mb-0">Total Team</h4></div>
                           <div class="card-body position-relative">
                              <h5><span class="opacity-75 mb-4"><i class="bi bi-people"></i> <span id="ttalteam">--</span></span></h5>
                           </div>
                        </div>
                     </div>
                     <div class="col-12 col-md-4">
                        <div class="card adminuiux-card border-0 theme-purple mb-3">
                           <div class="card-header"><h4 class="mb-0">Active Team</h4></div>
                           <div class="card-body position-relative">
                              <h5><span class="opacity-75 mb-4"><i class="bi bi-people"></i> <span id="activeteam">--</span></span></h5>
                           </div>
                        </div>
                     </div>
                     <div class="col-12 col-md-4">
                        <div class="card adminuiux-card border-0 theme-purple mb-3">
                           <div class="card-header"><h4 class="mb-0">Inactive Team</h4></div>
                           <div class="card-body position-relative">
                              <h5><span class="opacity-75 mb-4"><i class="bi bi-people"></i> <span id="inactiveteam">--</span></span></h5>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>

               <div class="col-12">
                  <div class="row gx-3">
                     <div class="d-flex justify-content-between mb-3">
                        <h4>Point Earning</h4>
                     </div>
                     <div class="col-12 col-md-6">
                        <div class="card adminuiux-card border-0 bg-gradient-10 mb-3">
                           <div class="card-header">
                              <div class="d-flex justify-content-between mb-3">
                                 <h4>My Point</h4>
                                 <a href="javascript:;" class="btn btn-primary btn-sm rounded-pill p-2" onclick="mypoint()">
                                    <span><i class="bi bi-eye me-1"></i>View</span>
                                 </a>
                              </div>
                           </div>
                           <div class="card-body position-relative">
                              <div class="d-flex justify-content-between">
                                 <h5><span class="opacity-75 mb-4">PV <span id="mypvd">--</span></span></h5>
                                 <h5><span class="opacity-75 mb-4">APV <span id="myapvd">--</span></span></h5>
                              </div><br>
                              <div class="d-flex justify-content-between">
                                 <h5><span class="opacity-75 mb-4">RPV <span id="myrpvd">--</span></span></h5>
                                 <h5><span class="opacity-75 mb-4">RBPV <span id="myrbpvd">--</span></span></h5>
                                 <h5><span class="opacity-75 mb-4">ARPV <span id="myarpvd">--</span></span></h5>
                              </div>
                              <div class="d-flex justify-content-between mt-4">
                                 <h5><span class="opacity-75 mb-4">Re-topup Point</h5>
                                 <h5><span id="myrtp">--</span></span></h5>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-12 col-md-6">
                        <div class="card adminuiux-card border-0 bg-gradient-10 mb-3">
                           <div class="card-header">
                              <div class="d-flex justify-content-between">
                                 <h4>Team Point</h4>
                                 <a href="javascript:;" class="btn btn-primary btn-sm rounded-pill p-2" onclick="myteampoint()">
                                    <span><i class="bi bi-eye me-1"></i>View</span>
                                 </a>
                              </div>
                           </div>
                           <div class="card-body position-relative">
                              <div class="row mb-3">
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">Details</h5>
                                 </div>
                                 <div class="col-4">
                                   <a href="<?php echo base_url();?>pv-matched" class="btn btn-primary btn-sm rounded-pill p-2" ><span><i class="bi bi-eye me-1"></i></span></a>
                                 </div>
                                 <div class="col-4">
                                  <a href="<?php echo base_url();?>rpv-matched" class="btn btn-primary btn-sm rounded-pill p-2" ><span><i class="bi bi-eye me-1"></i><span></a>
                                 </div>
                              </div>
                              <div class="row mb-3">
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">Right</h5>
                                 </div>
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">PV <span id="rightpvd">--</span></h5>
                                 </div>
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">RBPV <span id="rightrbpvd">--</span></h5>
                                 </div>
                              </div>

                              <div class="row mb-3">
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">Left</h5>
                                 </div>
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">PV <span id="leftpvd">--</span></h5>
                                 </div>
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">RBPV <span id="leftrbpvpvd">--</span></h5>
                                 </div>
                              </div>

                              <div class="row mb-3">
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">Matching</h5>
                                 </div>
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">PV <span id="pv_matcingd">--</span></h5>
                                 </div>
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">RBPV <span id="rbpv_matchd">--</span></h5>
                                 </div>
                              </div>

                              

                              <div class="row mb-3">
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">Right Carry</h5>
                                 </div>
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">PV <span id="rightcarry_pvd">--</span></h5>
                                 </div>
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">RBPV <span id="rightcarry_rbpvd">--</span></h5>
                                 </div>
                              </div>
                              <div class="row mb-3">  
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">Left Carry</h5>
                                 </div>
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">PV <span id="leftcarry_pvd">--</span></h5>
                                 </div>
                                 <div class="col-4">
                                    <h5 class="opacity-75 mb-0">RBPV <span id="leftcarryrb_pvd">--</span></h5>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     
                  </div>
               </div>

               <div class="col-12">
                  <div class="row gx-3">
                     <div class="d-flex justify-content-between mb-3">
                        <h4>Shopping Coupon</h4>
                     </div>
                     <div class="col-12 col-md-3">
                        <div class="card adminuiux-card border-0 bg-r-gradient mb-3">
                           <div class="card-header"><h4 class="mb-0">Coupon ₹210</h4></div>
                           <div class="card-body position-relative">
                             <h5><?php echo get_mycoupon_bycode($userDetai->user_id, 'Coupon_210');?>/5</h5>
                           </div>
                        </div>

                     </div>
                     <div class="col-12 col-md-3">
                        <div class="card adminuiux-card border-0 bg-r-gradient mb-3">
                           <div class="card-header"><h4 class="mb-0">Coupon ₹175</h4></div>
                           <div class="card-body position-relative">
                             <h5><?php echo get_mycoupon_bycode($userDetai->user_id, 'Coupon_175');?>/15</h5>
                           </div>
                        </div>
                     </div>

                     <div class="col-12 col-md-3">
                        <div class="card adminuiux-card border-0 bg-r-gradient mb-3">
                           <div class="card-header"><h4 class="mb-0">Coupon ₹140</h4></div>
                           <div class="card-body position-relative">
                              <h5><?php echo get_mycoupon_bycode($userDetai->user_id, 'Coupon_140');?>/30</h5>
                           </div>
                        </div>
                     </div>
                     <div class="col-12 col-md-3">
                        <div class="card adminuiux-card border-0 bg-r-gradient mb-3">
                           <div class="card-header"><h4 class="mb-0">Coupon ₹105</h4></div>
                           <div class="card-body position-relative">
                              <h5><?php echo get_mycoupon_bycode($userDetai->user_id, 'Coupon_105');?>/50</h5>
                           </div>
                        </div>
                     </div>
                     
                  </div>
               </div>

               <div class="swiper-slide width-140 d-none">
                  <div class="card adminuiux-card theme-cyan">
                     <div class="card-header">
                        <div class="row">
                           <div class="col">
                              <h6>Exercise</h6>
                           </div>
                           <div class="col-auto"><i class="bi bi-bicycle text-theme-1"></i></div>
                        </div>
                     </div>
                     <div class="card-body text-center pt-0">
                        <div class="height-100">
                           <canvas id="areachartblue1"></canvas>
                        </div>
                     </div>
                  </div>
               </div>

               <!-- <div class="row gx-3 align-items-center mb-3">
                  <div class="col">
                     <h6>Top Users</h6>
                  </div>
                  <div class="col-auto"><a href="#" class="btn btn-sm btn-link">View All<i class="bi bi-chevron-double-right"></i></a></div>
               </div>
               <div class="swiper swipernav mb-3">
                  <div class="swiper-wrapper">
                     <div class="swiper-slide width-300">
                        <div class="card adminuiux-card border-0 bg-gradient-7">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-8">
                                    <h6 class="text-truncated">Some</h6>
                                    <p class="me-1"><i class="bi bi-bank me-1"></i>Withdrawal<span class="text-secondary mb-2"> ₹500</span></p>
                                    <p class="me-1"><i class="bi bi-cash me-1"></i>Top Up<span class="text-secondary mb-2"> ₹200</span></p>
                                    <button class="btn btn-sm btn-link bg-white-opacity"><i class="bi bi-cash me-1"></i> Start</button>
                                 </div>
                                 <div class="col-4">
                                    <figure class="height-90 w-100 rounded coverimg mb-0"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-7.jpg" alt=""></figure>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="swiper-slide width-300">
                        <div class="card adminuiux-card border-0 bg-gradient-3">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-8">
                                    <h6 class="text-truncated">Woce fyh</h6>
                                    <p class="me-1"><i class="bi bi-bank me-1"></i>Withdrawal<span class="text-secondary mb-2"> $400</span></p>
                                    <p class="me-1"><i class="bi bi-cash me-1"></i>Top Up<span class="text-secondary mb-2"> ₹200</span></p>
                                    <button class="btn btn-sm btn-link bg-white-opacity"><i class="bi bi-play me-1"></i> Start</button>
                                 </div>
                                 <div class="col-4">
                                    <figure class="height-90 w-100 rounded coverimg mb-0"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-8.jpg" alt=""></figure>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="swiper-slide width-300">
                        <div class="card adminuiux-card border-0 bg-r-gradient">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-8">
                                    <h6 class="text-truncated">Yogesh</h6>
                                    <p class="me-1"><i class="bi bi-bank me-1"></i>Withdrawal<span class="text-secondary mb-2"> ₹500</span></p>
                                    <p class="me-1"><i class="bi bi-cash me-1"></i>Top Up<span class="text-secondary mb-2"> ₹200</span></p>
                                 </div>
                                 <div class="col-4">
                                    <figure class="height-90 w-100 rounded coverimg mb-0"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-3.jpg" alt=""></figure>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="swiper-slide width-300">
                        <div class="card adminuiux-card border-0 bg-gradient-10">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-8">
                                    <h6 class="text-truncated">Routiner</h6>
                                   <p class="me-1"><i class="bi bi-bank me-1"></i>Withdrawal<span class="text-secondary mb-2"> ₹500</span></p>
                                    <p class="me-1"><i class="bi bi-cash me-1"></i>Top Up<span class="text-secondary mb-2"> ₹200</span></p>
                                 </div>
                                 <div class="col-4">
                                    <figure class="height-90 w-100 rounded coverimg mb-0"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-4.jpg" alt=""></figure>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="swiper-slide width-300">
                        <div class="card adminuiux-card border-0 bg-gradient-6">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-8">
                                    <h6 class="text-truncated">testf fh</h6>
                                    <p class="me-1"><i class="bi bi-bank me-1"></i>Withdrawal<span class="text-secondary mb-2"> ₹500</span></p>
                                    <p class="me-1"><i class="bi bi-cash me-1"></i>Top Up<span class="text-secondary mb-2"> ₹200</span></p>
                                 </div>
                                 <div class="col-4">
                                    <figure class="height-90 w-100 rounded coverimg mb-0"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-5.jpg" alt=""></figure>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div> -->

               <div class="height-180" style="display:none;">
                  <canvas id="summarychart"></canvas>
               </div>

               <div class="row gx-3">
                  <div class="col-12">
                     <div class="card adminuiux-card border-0 position-relative border-0 overflow-hidden blur-overlay mb-3">
                        <!-- <div class="position-absolute top-0 start-0 h-100 w-100 coverimg opacity-75 z-index-0">
                           <img src="<?php //echo base_url(); ?>user_assets/img/fitness/image-1.jpg" alt="">
                        </div> -->
                        <div class="card-header z-index-1">
                           <div class="row align-items-center">
                              <div class="col">
                                 <h6>Profile Info</h6>
                              </div>
                              <!-- <div class="col-auto"><span class="badge badge-light text-bg-theme-1 theme-orange"><span class="bi bi-award text-theme-1"></span> Level 9</span></div> -->
                           </div>
                        </div>
                        <div class="card-body py-0 z-index-1">
                           <!-- <div class="height-170 text-center position-relative mb-3"> -->
                              <!-- <div class="position-absolute top-50 start-50 translate-middle z-index-1 bg-white rounded-circle p-1">
                                 <figure class="avatar avatar-120 rounded-circle coverimg align-middle shadow-sm">
                                    <img src="<?php //echo base_url(); ?>user_assets/img/fitness/image-6.jpg" alt="">
                                 </figure>
                              </div> -->
                              <canvas id="doughnutchart" class="position-relative z-index-0 mx-auto" style="display:none;"></canvas>
                           <!-- </div> -->
                           <div class="row">
                              <div class="d-flex justify-content-between mb-2">
                                 <p>Name</p>
                                 <p><?php echo $userDetai->fullname;?></p>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                 <p>User Id</p>
                                 <p><?php echo $userDetai->user_id;?></p>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                 <p>Total Parchase</p>
                                 <p>₹<?php echo purchase_ttl($userDetai->user_id); ?></p>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                 <p>Phone</p>
                                 <p><?php echo $userDetai->mobile;?></p>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                 <p>Email</p>
                                 <p><?php echo $userDetai->email;?></p>
                              </div>
                              <div class="d-flex justify-content-between mb-2">
                                 <p>Register Date</p>
                                 <p><?php echo $userDetai->register_date;?></p>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <!-- <div class="col-12 col-md-6 col-xl-6 col-xxl-3">
                     <div class="row gx-3">
                        <div class="col-6">
                           <div class="card adminuiux-card border-0 height-150 bg-theme-l-gradient mb-3 hover-action">
                              <div class="card-body position-relative">
                                 <div class="hover-action-visible position-absolute top-0 end-0 m-3" data-bs-toggle="modal" data-bs-target="#addreminder" title="Add Reminder"><button class="btn btn-sm btn-square btn-theme theme-blue rounded-circle"><i class="bi bi-plus"></i></button></div>
                                 <h4 class="mb-0">26</h4>
                                 <p class="opacity-75 mb-4">Monday</p>
                                 <p class="text-truncated mb-0">Excercise Events</p>
                                 <p class="text-truncated opacity-75 fs-12 mb-0">125 Bookmarked</p>
                              </div>
                           </div>
                        </div>
                        <div class="col-6">
                           <div class="card adminuiux-card border-0 height-150 mb-3 overflow-hidden hover-action">
                              <figure class="position-absolute start-0 top-0 w-100 h-100 coverimg z-index-0"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-9.jpg" alt=""></figure>
                              <div class="card-body position-relative z-index-1">
                                 <div class="hover-action-visible position-absolute top-0 end-0 m-3" data-bs-toggle="modal" data-bs-target="#addreminder" title="Add Reminder"><button class="btn btn-sm btn-square btn-theme theme-blue rounded-circle"><i class="bi bi-plus"></i></button></div>
                              </div>
                              <div class="card-footer text-white z-index-1 position-relative">
                                 <h4 class="mb-0">27</h4>
                                 <p class="opacity-75">Today's Recipe</p>
                              </div>
                           </div>
                        </div>
                        <div class="col-6">
                           <div class="card adminuiux-card border-0 height-150 mb-3 overflow-hidden hover-action">
                              <figure class="position-absolute start-0 top-0 w-100 h-100 coverimg blur-overlay z-index-0"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-9.jpg" alt=""></figure>
                              <div class="card-body position-relative z-index-1">
                                 <div class="hover-action-visible position-absolute top-0 end-0 m-3" data-bs-toggle="modal" data-bs-target="#addreminder" title="Add Reminder"><button class="btn btn-sm btn-square btn-theme theme-blue rounded-circle"><i class="bi bi-plus"></i></button></div>
                                 <h4 class="mb-0">28</h4>
                                 <p class="opacity-75 mb-3">Wednesday</p>
                                 <figure class="avatar avatar-50 rounded overflow-hidden coverimg"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-11.jpg" alt=""></figure>
                                 <figure class="avatar avatar-50 rounded overflow-hidden coverimg mx-1"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-10.jpg" alt=""></figure>
                              </div>
                           </div>
                        </div>
                        <div class="col-6">
                           <div class="card adminuiux-card border-0 height-150 bg-theme-accent-1 mb-3 hover-action">
                              <div class="card-body position-relative">
                                 <div class="hover-action-visible position-absolute top-0 end-0 m-3" data-bs-toggle="modal" data-bs-target="#addreminder" title="Add Reminder"><button class="btn btn-sm btn-square btn-theme theme-blue rounded-circle"><i class="bi bi-plus"></i></button></div>
                                 <h4 class="mb-0">29</h4>
                                 <p class="opacity-75 mb-4">Thursday</p>
                                 <p class="text-truncated small mb-0">Diet Plan 2</p>
                                 <p class="text-truncated opacity-75 fs-12 mb-0">Session 3</p>
                                 <div class="avatar avatar-20 position-absolute bottom-0 end-0 rounded-circle bg-white-opacity text-white text-center m-2" data-bs-toggle="tooltip" title="Diet Plan 2: Session 4"><span class="fs-12">+1</span></div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div> -->
                  <!-- <div class="col-12 col-md-6 col-xl-4 col-xxl-3">
                     <div class="card adminuiux-card mb-3">
                        <div class="card-body">
                           <div class="swiper swipernav dateselect">
                              <div class="swiper-wrapper">
                                 <div class="swiper-slide text-center pt-1">
                                    <p class="small text-secondary text-uppercase text-truncated mb-0">Wed</p>
                                    <div class="avatar avatar-30 rounded">4</div>
                                 </div>
                                 <div class="swiper-slide text-center pt-1">
                                    <p class="small text-secondary text-uppercase text-truncated mb-0">Thu</p>
                                    <div class="avatar avatar-30 rounded">5</div>
                                 </div>
                                 <div class="swiper-slide text-center pt-1 active">
                                    <p class="small text-secondary text-uppercase text-truncated mb-0">Fri</p>
                                    <div class="avatar avatar-30 rounded">6</div>
                                 </div>
                                 <div class="swiper-slide text-center pt-1">
                                    <p class="small text-secondary text-uppercase text-truncated mb-0">Sat</p>
                                    <div class="avatar avatar-30 rounded">7</div>
                                 </div>
                                 <div class="swiper-slide text-center pt-1">
                                    <p class="small text-secondary text-uppercase text-truncated mb-0">Sun</p>
                                    <div class="avatar avatar-30 rounded">8</div>
                                 </div>
                                 <div class="swiper-slide text-center pt-1">
                                    <p class="small text-secondary text-uppercase text-truncated mb-0">Mon</p>
                                    <div class="avatar avatar-30 rounded">9</div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="card-body height-dynamic overflow-auto pb-0" style="--h-dynamic:225px">
                           <div class="card mb-2">
                              <div class="card-body">
                                 <p class="mb-3 small fw-medium text-secondary">10:00 am - 11:30 am <span class="text-warning bi bi-tag"></span></p>
                                 <div class="row align-items-center gx-2 mb-0">
                                    <div class="col-auto"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-11.jpg" class="avatar avatar-40 rounded" alt=""></div>
                                    <div class="col">
                                       <h6 class="mb-0">Diet Management Event</h6>
                                       <p class="text-secondary small text-truncated">Sweden, Europe.</p>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="card bg-r-gradient mb-2">
                              <div class="card-body">
                                 <p class="mb-3 small fw-medium text-secondary">10:00 am - 11:30 am <span class="text-warning bi bi-tag"></span></p>
                                 <div class="row gx-2 mb-0">
                                    <div class="col-auto"><img src="<?php echo base_url(); ?>user_assets/img/modern-ai-image/user-4.jpg" class="avatar avatar-40 rounded" alt=""> <img src="<?php echo base_url(); ?>user_assets/img/fitness/image-10.jpg" class="avatar avatar-40 rounded" alt=""></div>
                                    <div class="col">
                                       <h6 class="mb-0">Lunch out</h6>
                                       <p class="text-secondary small text-truncated">Chapter 2 starting.</p>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="card mb-2">
                              <div class="card-body">
                                 <p class="mb-3 small fw-medium text-secondary">10:00 am - 11:30 am <span class="text-warning bi bi-tag"></span></p>
                                 <div class="row gx-2 mb-0">
                                    <div class="col-auto"><img src="<?php echo base_url(); ?>user_assets/img/modern-ai-image/user-5.jpg" class="avatar avatar-40 rounded" alt=""> <img src="<?php echo base_url(); ?>user_assets/img/modern-ai-image/user-6.jpg" class="avatar avatar-40 rounded" alt=""></div>
                                    <div class="col">
                                       <h6 class="mb-0">Noon Yoga Session</h6>
                                       <p class="text-secondary small text-truncated">By Jyotika Vaishnav.</p>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div> -->
                  <!-- <div class="col-12 col-md-6 col-xl-6 col-xxl-3">
                     <div class="card adminuiux-card bg-theme-1 overflow-hidden position-relative mb-3">
                        <div class="position-absolute start-0 top-0 h-100 w-100 rounded overflow-hidden coverimg z-index-0"><img src="<?php echo base_url(); ?>user_assets/img/fitness/bg-overlay-1.png" alt=""></div>
                        <div class="card-body height-dynamic position-relative" style="--h-dynamic:315px">
                           <span class="opacity-50 position-absolute end-0 top-0 m-1 mx-2 fs-12">Advertisement</span>
                           <div class="row align-items-center justify-content-center h-100">
                              <div class="col-11">
                                 <h3 class="fw-normal mb-0">Stress relief<br>with Om Aditya</h3>
                                 <p class="opacity-75">By: John Nicolas</p>
                                 <h1 class="mb-0">20% OFF</h1>
                                 <br>
                                 <div class="row align-items-center">
                                    <div class="col"><button class="btn btn-outline-light">Enroll Now</button></div>
                                    <div class="col-auto"><small class="opacity-50">Code:</small><br>NKJF007</div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div> -->
               </div>
            </div>
         </main>
           <style>
               /* Fade overlay when loader shows */
               .overlay {
                  position: fixed;
                  top: 0;
                  left: 0;
                  width: 100vw;
                  height: 100vh;
                  background-color: rgba(0, 0, 0, 0.4); /* dim effect */
                  display: flex;
                  align-items: center;
                  justify-content: center;
                  z-index: 9999;
                  transition: opacity 0.3s ease;
               }

               .overlay.hidden {
                  opacity: 0;
                  pointer-events: none;
               }

               .spinner {
                  width: 60px;
                  height: 60px;
                  border: 6px solid #f3f3f3;
                  border-top: 6px solid #3498db;
                  border-radius: 50%;
                  animation: spin 1s linear infinite;
               }

               @keyframes spin {
                  0% { transform: rotate(0deg); }
                  100% { transform: rotate(360deg); }
               }

               body.dimmed {
                  opacity: 0.5;
               }
            </style>


            <div class="overlay" id="loadererr" style="display:none;">
               <div class="spinner"></div>
            </div>

      </div>
    <?php include('ufooter.php');?>

<script type="text/javascript">
	function myteamStatus() {

	  const loaderOverlay = document.getElementById("loadererr");
  
	  loaderOverlay.style.display = "flex"; // Show overlay and loader
  
	  var delurl = ubase_Url+"user/get_teams_details";
	  var us_val = 'user1'; // Replace this with the actual user identifier, if needed
	  $.ajax({
		url: delurl,
		data: { id: us_val }, // Pass 'us_val' as parameter
		cache: false,
		dataType: 'json', // Expect JSON data from the server
		type: "POST",
		success: function(data) {
		  loaderOverlay.style.display = "none"; // Hide loader
		  // On success, handle the response data
		//  alert('Active Count: ' + data.active_no + '\nInactive Count: ' + data.inactive_no + '\nTeam Members: ' + data.team_member);
		  $('#ttalteam').html(data.team_member);
		  $('#activeteam').html(data.active_no);
		  $('#inactiveteam').html(data.inactive_no);
	   
		},
		error: function (jqXHR, textStatus, errorThrown) {
         loaderOverlay.style.display = "none";
		  alert('ajaxError: Could not get data from the server.');
		}
	  });
	}

   function mypoint() {

	  const loaderOverlay = document.getElementById("loadererr");
  
	  loaderOverlay.style.display = "flex"; // Show overlay and loader
  
	  var delurl = ubase_Url+"user/get_point_details";
	  var us_val = 'user1'; // Replace this with the actual user identifier, if needed
	  $.ajax({
		url: delurl,
		data: { id: us_val }, // Pass 'us_val' as parameter
		cache: false,
		dataType: 'json', // Expect JSON data from the server
		type: "POST",
		success: function(data) {
		  loaderOverlay.style.display = "none"; // Hide loader
		  // On success, handle the response data
		//  alert('Active Count: ' + data.active_no + '\nInactive Count: ' + data.inactive_no + '\nTeam Members: ' + data.team_member);
		  $('#mypvd').html(data.mypv);
		  $('#myapvd').html(data.myapv);
		  $('#myrpvd').html(data.myrpv);
		  $('#myrbpvd').html(data.myrbpv);
		  $('#myarpvd').html(data.myarpv);
		  $('#myrtp').html(data.retoppoint);
	   
		},
		error: function (jqXHR, textStatus, errorThrown) {
         loaderOverlay.style.display = "none";
		  alert('ajaxError: Could not get data from the server.');
		}
	  });
	}

   function myteampoint() {

	  const loaderOverlay = document.getElementById("loadererr");
  
	  loaderOverlay.style.display = "flex"; // Show overlay and loader
  
	  var delurl = ubase_Url+"user/get_point_details_teams";
	  var us_val = 'user1'; // Replace this with the actual user identifier, if needed
	  $.ajax({
		url: delurl,
		data: { id: us_val }, // Pass 'us_val' as parameter
		cache: false,
		dataType: 'json', // Expect JSON data from the server
		type: "POST",
		success: function(data) {
		  loaderOverlay.style.display = "none"; // Hide loader
		  // On success, handle the response data
		//  alert('Active Count: ' + data.active_no + '\nInactive Count: ' + data.inactive_no + '\nTeam Members: ' + data.team_member);
		  $('#leftpvd').html(data.leftpv);
		  $('#rightpvd').html(data.rightpv);
		  $('#leftrbpvpvd').html(data.leftrbpv);
		  $('#rightrbpvd').html(data.rightrbpv);

		  $('#pv_matcingd').html(data.pv_match);
		  $('#rbpv_matchd').html(data.rbpv_match);
		  $('#leftcarry_pvd').html(data.leftcarry_pv);
		  $('#leftcarryrb_pvd').html(data.leftcarryrb_pv);
		  $('#rightcarry_pvd').html(data.rightcarry_pv);
		  $('#rightcarry_rbpvd').html(data.rightcarry_rbpv);

		},
		error: function (jqXHR, textStatus, errorThrown) {
         loaderOverlay.style.display = "none";
		  alert('ajaxError: Could not get data from the server.');
		}
	  });
	}
  </script>