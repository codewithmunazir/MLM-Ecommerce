     <?php include('uheader.php');?>
          <!-- ========== App Menu End ========== -->

          <!-- ==================================================== -->
          <!-- Start right Content here -->
          <!-- ==================================================== -->
          <div class="page-content">

               <!-- Start Container Fluid -->
               <div class="container-fluid">

                    <!-- Start here.... -->
                    <div class="row">
                    <div class="col-12">
                                        <div class="alert alert-primary text-truncate mb-3" role="alert">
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
                        <marquee  class="nav-item d-flex align-items-center mb-2" direction="left" scrollamount="5" onmouseover="this.stop()" onmouseout="this.start()">
                                   <a href="#" ><span style="color:white;"> <?php echo $latest_news;?></span></a>
                              </marquee>
 
                                        </div>
                                        
                                   </div>
                                     <div class="col-lg-12 col-sm-12">
                              <div class="card card-height-100">
                                   <div class="card-header d-flex align-items-center justify-content-between gap-2">
                                        <h4 class="card-title flex-grow-1">Welcome To  <?php echo '<span class="fw-bold footer-text">'.$userDetai->fullname.'</span> <br> <span style="color:green;">'.$userDetai->user_id.'</sapn><br> <span style="color:white">Rank : </span> <span class="fw-bold footer-text">'.fetch_rank_by_id($userDetai->royalty).'</span>';?></h4>
                                        <?php $istop=$userDetai->istopup;
                                                            if($istop)
                                                            {
                                                                 $sttus= "Active";
                                                                 $hrrf=base_url().'video-ads';
                                                                 $clssmsg ="text-success";
                                                            }else{
                                                                 $sttus="Inactive";
                                                                 $hrrf='';
                                                                 $clssmsg ="text-danger";
                                                            }
                                                            ?>
                                        <a href="#" class="btn btn-sm btn-soft-primary <?php echo $clssmsg;?>"><?php echo $sttus;?></a>


                                   </div>
                                   <div class="row mb-2">

                                             <div class="col-lg-3 col-sm-12 mt-2">
                                                  <div class="text-center">
                                             <a href="<?php echo $hrrf;?>" id="colorButton" class="btn btn-light shadow-none w-100"><span style="font-size:26px;">Watch Ads</span></a>
                                             </div>
                                             </div>
                                             <div class="col-lg-3 col-sm-12 mt-2">
                                                  <div class="text-center">
                                             <a href="<?php echo base_url();?>funds-request" class="btn btn-light shadow-none w-100">Add Fund</a>
                                             </div>
                                             </div>
                                             <div class="col-lg-3 col-sm-12 mt-2">
                                                  <div class="text-center ">
                                             <a href="<?php echo base_url();?>withdrawal" class="btn btn-soft-primary shadow-none w-100">Withdrawal</a>
                                             </div>
                                             </div>
                                             <div class="col-lg-3 col-sm-12 mt-2">
                                                  <div class="text-center">
                                             <a href="<?php echo base_url();?>top-up" class="btn btn-light shadow-none w-100">Id Activation</a>
                                             </div>
                                             </div>
                                             
                                             
                                        </div>
                                        <script type="text/javascript">
                    const colors = ["red", "yellow", "orange", "cyan", "magenta"];
let currentColorIndex = 0;

// Get the button element
const button = document.getElementById("colorButton");

// Function to change background color
function changeColor() {
  // Set the button's background color to the next color in the array
          button.style.backgroundColor = colors[currentColorIndex];
    
    // Update the index to point to the next color, wrapping around when necessary
    currentColorIndex = (currentColorIndex + 1) % colors.length;
}

// Call the changeColor function every 1000 milliseconds (1 second)
setInterval(changeColor, 200);
</script>
                                   
                              </div>
                         </div> <!-- end col -->
                       <!---------------------- -->
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <i class="bx bx-dollar-circle avatar-title fs-24 text-primary"></i>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-truncate">Total Activation Balance</p>
                                                            <h3 class="text-dark mt-1 mb-0">₹ <?php echo $ttl_activation_amt;?></h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                          <!--   <span class="text-Success"> <i class="bx bxs-up-arrow fs-12"></i></span>
                                                            <span class="text-muted ms-1 fs-12"></span> -->
                                                       </div>
                                                       <!-- <a href="" class="text-reset fw-semibold fs-12">View More</a> -->
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                                  
                                 
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <i class="bx bx-dollar-circle avatar-title fs-24 text-primary"></i>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-truncate">My Activation </p>
                                                            <h3 class="text-dark mt-1 mb-0"> ₹ <?php echo $topup_sum;?></h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                         <!--    <span class="text-Success"> <i class="bx bxs-up-arrow fs-12"></i></span>
                                                            <span class="text-muted ms-1 fs-12"></span> -->
                                                       </div>
                                                       <a href="#!" class="text-reset fw-semibold fs-12">View More</a>
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <i class="bx bx-dollar-circle avatar-title text-primary fs-24"></i>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-truncate">Total Withdrawal</p>
                                                            <h3 class="text-dark mt-1 mb-0">₹ <?php echo $ttl_withdra;?></h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                          <!--   <span class="text-danger"> <i class="bx bxs-up-arrow fs-12"></i> 0</span>
                                                            <span class="text-muted ms-1 fs-12"></span> -->
                                                       </div>
                                                       <a href="<?php echo base_url();?>widthrawal-history" class="text-reset fw-semibold fs-12">View More</a>
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                                    <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <i class="bx bx-dollar-circle avatar-title text-primary fs-24"></i>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-truncate">Fastest Income</p>
                                                            <h3 class="text-dark mt-1 mb-0">₹ <?php echo (old_adsimcomesm($userDetai->user_id, 'FASTEST REWARDS', 'ax_tbl_nonworking')+$fastest_income_u); ?>
                                                            </h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                           <!--  <span class="text-danger"> <i class="bx bxs-down-arrow fs-12"></i></span>
                                                            <span class="text-muted ms-1 fs-12"></span> -->
                                                       </div>
                                                       <a href="<?php echo base_url();?>income-statement" class="text-reset fw-semibold fs-12">View More</a>
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                              <!-- -------------------------------------------------- --->
                         <div class="col-xxl-6">
                              <div class="row">
                                   

                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <iconify-icon icon="solar:cart-5-bold-duotone" class="avatar-title fs-32 text-primary"></iconify-icon>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-truncate">My Direct</p>
                                                            <h3 class="text-dark mt-1 mb-0"><?php echo $direct_user;?></h3>
                                                           
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                            <!-- <span class="text-success"> <i class="bx bxs-up-arrow fs-12"></i></span>
                                                            <span class="text-muted ms-1 fs-12"></span> -->
                                                       </div>
                                                       <a href="<?php echo base_url();?>myrefrral" class="text-reset fw-semibold fs-12">View More</a>
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <i class="bx bx-award avatar-title fs-24 text-primary"></i>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                             <p class="text-muted mb-0 text-truncate">Total Team</p>
                                                            <h3 class="text-dark mt-1 mb-0"><?php echo $team_member;?></h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                           <!--  <span class="text-success"> <i class="bx bxs-up-arrow fs-12"></i> </span>
                                                            <span class="text-muted ms-1 fs-12"></span> -->
                                                       </div>
                                                       <a href="<?php echo base_url();?>my-team" class="text-reset fw-semibold fs-12">View More</a>
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <iconify-icon icon="solar:cart-5-bold-duotone" class="avatar-title fs-32 text-primary"></iconify-icon>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-danger">Inactive Team</p>
                                                            <h3 class="text-dark mt-1 mb-0"><?php echo $inactive_no;?></h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                            <!-- <span class="text-danger"> <i class="bx bxs-down-arrow fs-12"></i> 2.3%</span>
                                                            <span class="text-muted ms-1 fs-12">Last Week</span> -->
                                                       </div>
                                                       <!-- <a href="" class="text-reset fw-semibold fs-12">View More</a> -->
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <i class="bx bx-award avatar-title fs-24 text-primary"></i>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-success">Active Team</p>
                                                            <h3 class="text-dark mt-1 mb-0"><?php echo $active_no;?></h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                          <!--   <span class="text-success"> <i class="bx bxs-up-arrow fs-12"></i> 8.1%</span>
                                                            <span class="text-muted ms-1 fs-12">Last Month</span> -->
                                                       </div>
                                                       <!-- <a href="#!" class="text-reset fw-semibold fs-12">View More</a> -->
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                              </div> <!-- end row -->
                         </div> <!-- end col -->

                         <div class="col-xxl-6">
                         <div class="row">
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <i class="bx bx-dollar-circle avatar-title fs-24 text-primary"></i>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-truncate">Ads Income</p>
                                                            <h3 class="text-dark mt-1 mb-0">₹ <?php echo $ads_inco;?></h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                          <!--   <span class="text-Success"> <i class="bx bxs-up-arrow fs-12">0 </i></span>
                                                            <span class="text-muted ms-1 fs-12">watch Ads</span> -->
                                                       </div>
                                                       <a href="<?php echo base_url();?>ads-income" class="text-reset fw-semibold fs-12">View More</a>
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <i class="bx bx-dollar-circle avatar-title text-primary fs-24"></i>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-truncate">Level Income</p>
                                                            <h3 class="text-dark mt-1 mb-0">₹ <?php echo (old_adsimcomesm($userDetai->user_id, 'DAILY ADD VIEW LEVEL INCOME', 'ax_tbl_nonworking')+$level_inco);?></h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                         <!--    <span class="text-danger"> <i class="bx bxs-down-arrow fs-12"></i> 10.6%</span>
                                                            <span class="text-muted ms-1 fs-12">Last Month</span> -->
                                                       </div>
                                                       <a href="<?php echo base_url();?>ads-level-income" class="text-reset fw-semibold fs-12">View More</a>
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                                   
                                 
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <i class="bx bx-dollar-circle avatar-title fs-24 text-primary"></i>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-truncate">Royalty Income</p>
                                                            <h3 class="text-dark mt-1 mb-0"> ₹ <?php echo (old_adsimcomesm($userDetai->user_id, 'Royalty Income', 'ax_tbl_nonworking')+$royal);?></h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                           <!--  <span class="text-Success"> <i class="bx bxs-up-arrow fs-12"></i></span>
                                                            <span class="text-muted ms-1 fs-12"></span> -->
                                                       </div>
                                                       <a href="<?php echo base_url();?>royalty-income" class="text-reset fw-semibold fs-12">View More</a>
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                                   <div class="col-md-6">
                                        <div class="card overflow-hidden">
                                             <div class="card-body">
                                                  <div class="row">
                                                       <div class="col-6">
                                                            <div class="avatar-md bg-soft-primary rounded">
                                                                 <i class="bx bx-dollar-circle avatar-title text-primary fs-24"></i>
                                                            </div>
                                                       </div> <!-- end col -->
                                                       <div class="col-6 text-end">
                                                            <p class="text-muted mb-0 text-truncate">Reward Income</p>
                                                            <h3 class="text-dark mt-1 mb-0">₹ <?php echo (old_adsimcomesm($userDetai->user_id, 'Reward Income', 'ax_tbl_nonworking')+$riwards);?></h3>
                                                       </div> <!-- end col -->
                                                  </div> <!-- end row-->
                                             </div> <!-- end card body -->
                                             <div class="card-footer py-2 bg-light bg-opacity-50">
                                                  <div class="d-flex align-items-center justify-content-between">
                                                       <div>
                                                           <!--  <span class="text-danger"> <i class="bx bxs-up-arrow fs-12"></i></span>
                                                            <span class="text-muted ms-1 fs-12"></span> -->
                                                       </div>
                                                       <a href="<?php echo base_url();?>reward-income" class="text-reset fw-semibold fs-12">View More</a>
                                                  </div>
                                             </div> <!-- end card body -->
                                        </div> <!-- end card -->
                                   </div> <!-- end col -->
                              </div> <!-- end row -->
                         </div> <!-- end col -->
                    </div> <!-- end row -->

                    <div class="row">
                         <div class="col-lg-4">
                              <div class="card">
                                   <div class="card-body">
                                           <?php  $wtchhadss=count_rows_by_status($userDetai->user_id);?>
                                        <h5 class="card-title mb-2">Ads Status</h5>
                                        <div class="row">
                                         <div class="col-6">
                                                
                                                  <p class="text-muted mb-2">Get 3X Income</p>
                                                  <h5 class="text-dark">₹  <?php  echo my3xgetincome($userDetai->user_id);?></h5>
                                             </div> <!-- end col -->
                                             <div class="col-6">
                                                  <p class="text-muted mb-2" >Total 3X Income</p>
                                                  <h5 class="text-dark">₹ <?php echo $topup_sum*3;?></h5>
                                             </div>
                                         </div>
                                        <div id="conversions" class="apex-charts mb-2 mt-n2"></div>
                                        <div class="row text-center" id="binaryBusiness" data-binarybusiness="<?php echo $wtchhadss;?>">
                                             <div class="col-6 badge-soft-primary border border-secondary">
                                                
                                                  <p class="text-muted mb-2">Non Working Income</p>
                                                  <h5 class="text-dark mb-3">₹  <?php echo rejects_credit_non_working($userDetai->user_id);?></h5>
                                             </div> <!-- end col -->
                                             <div class="col-6 badge-soft-primary border border-secondary">
                                                  <p class="text-muted mb-2" >Non Working Balance</p>
                                                  <h5 class="text-dark mb-3">₹ <?php echo get_user_balance($userDetai->user_id);?></h5>
                                             </div>
                                             <div class="col-6 badge-soft-primary border border-secondary">
                                                
                                                  <p class="text-muted mb-2">Working Income</p>
                                                  <h5 class="text-dark mb-3">₹ <?php echo get_all_income_valactivation($userDetai->user_id);?></h5>
                                             </div> <!-- end col -->
                                             <div class="col-6 badge-soft-primary border border-secondary">
                                                  <p class="text-muted mb-2" >Working Balance</p>
                                                  <h5 class="text-dark mb-3">₹ <?php echo get_user_balance_w($userDetai->user_id);?></h5>
                                             </div>
                                             <div class="col-6 badge-soft-primary border border-secondary">
                                                  <p class="text-muted mb-2" >Total Income</p>
                                                  <h5 class="text-dark mb-3">₹ <?php echo myttlgetincome($userDetai->user_id);?></h5>
                                             </div>
                                             <div class="col-6 badge-soft-primary border border-secondary">
                                                  <p class="text-muted mb-2" >Avilable Balance</p>
                                                  <h5 class="text-dark mb-3">₹ <?php echo (get_user_balance($userDetai->user_id)+get_user_balance_w($userDetai->user_id));?></h5>
                                             </div>
                                             <!-- end col -->
                                        </div> <!-- end row -->
                                       <!--  <div class="text-center">
                                             <button type="button" class="btn btn-light shadow-none w-100">View Details</button>
                                        </div> --> <!-- end row -->
                                   </div>
                              </div>
                         </div> <!-- end left chart card -->


                         <div class="col-lg-4">
                              <div class="card card-height-100">
                                   <div class="card-header d-flex align-items-center justify-content-between gap-2">
                                        <h4 class="card-title flex-grow-1">Id Status</h4>

                                        <a href="#" class="btn btn-sm btn-soft-primary">View All</a>
                                   </div>
                                   <?php $istop=$userDetai->istopup;
                                                            if($istop)
                                                            {
                                                                 $sttusyt= "Active";
                                                                 $clssmsg_s ="text-success";
                                                            }else{
                                                                 $sttusyt="Inactive";
                                                                 $clssmsg_s ="text-danger";
                                                            }
                                                            ?>
                                   <div class="table-responsive">
                                        <table class="table table-hover table-nowrap table-centered m-0">
                                             <thead class="bg-light bg-opacity-50">
                                                  <tr>
                                                       <th class="text-muted ps-3">Users</th>
                                                       <!-- <th class="text-muted">Page Views</th> -->
                                                       <th class="text-muted">Details </th>
                                                  </tr>
                                             </thead>
                                             <tbody>
                                                  <tr>
                                                       <td class="ps-3"><a href="#" class="text-muted">Full Name</a></td>
                                                       <!-- <td>465 </td> -->
                                                       <td><span class="badge badge-soft-success"><?php echo $userDetai->fullname;?></span></td>
                                                  </tr>
                                                  <tr>
                                                       <td class="ps-3"><a href="#" class="text-muted">User Id</a></td>
                                                       <!-- <td> 426</td> -->
                                                       <td><span class="badge badge-soft-danger"> <?php echo $userDetai->user_id;?></span></td>
                                                  </tr>
                                                  <tr>
                                                       <td class="ps-3"><a href="#" class="text-muted">Sponser Id</a></td>
                                                       <!-- <td>254 </td> -->
                                                       <td><span class="badge badge-soft-warning"><?php echo $userDetai->sponserd_id;?></span></td>
                                                  </tr>
                                                  <tr>
                                                       <td class="ps-3"><a href="#" class="text-muted">Reg.Date</a></td>
                                                       <!-- <td> 3369</td> -->
                                                       <td><span class="badge badge-soft-success"><?php echo $userDetai->register_date;?></span></td>
                                                  </tr>
                                                  <tr>
                                                       <td class="ps-3"><a href="#" class="text-muted">Email</a></td>
                                                       <!-- <td>985 </td> -->
                                                       <td><span class="badge badge-soft-danger"><?php echo $userDetai->email;?></span></td>
                                                  </tr>
                                                  <tr>
                                                       <td class="ps-3"><a href="#" class="text-muted">Phone</a></td>
                                                       <!-- <td>653 </td> -->
                                                       <td><span class="badge badge-soft-success"><?php echo $userDetai->mobile;?></span></td>
                                                  </tr>
                                                  <tr>
                                                       <td class="ps-3"><a href="#" class="text-muted">Id Status</a></td>
                                                       <!-- <td>478 </td> -->
                                                       <td><span class="badge badge-soft-danger"><?php echo $sttusyt;?></span></td>
                                                  </tr>
                                                   <tr>
                                                       <td class="ps-3"><a href="#" class="text-muted">Activation Date</a></td>
                                                       <!-- <td>478 </td> -->
                                                       <td><span class="badge badge-soft-primary"><?php  $rt=$userDetai->istopup; 
                                                       if($rt==1)
                                                       {
                                                            $topupdatee=top_Date_get($userDetai->user_id);
                                                            echo $topupdatee->topupdate;
                                                       }else{

                                                       }
                                                       ?></span></td>
                                                  </tr>
                                                  <tr>
                                                       <td class="ps-3"><a href="#" class="text-muted">Team Business</a></td>
                                                       <!-- <td>478 </td> -->
                                                       <td><span class="badge badge-soft-danger"><?php echo $userDetai->teambusiness;?></span></td>
                                                  </tr>
                                             </tbody>
                                           
                                        </table>
                                   </div>
                              </div>
                         </div> <!-- end col -->
                         <div class="col-lg-4">
                              <div class="card card-height-100">
                                <?php 
$toppp = $userDetai->istopup;
if ($toppp == 1) {
    $userid = $userDetai->user_id;
    $isquilafiled = qualified_get($userid);
    if (!empty($isquilafiled)) {
        $remainn = '<span style="color:green">Qualified</span>';
    } else {
        $today = date('Y-m-d H:i:s');

        // Get the user's top-up date as a string
        $topup_date = get_topup_dateet($userid);

        // Ensure $topup_date is a valid string before processing
        if ($topup_date) {
            // Convert both today's date and the top-up date to timestamps
            $today_timestamp = strtotime($today);
            $topup_timestamp = strtotime($topup_date);

            // Calculate the difference in days between today's date and the top-up date
            $difference_in_seconds = $today_timestamp - $topup_timestamp;
            $difference_in_days = floor($difference_in_seconds / (60 * 60 * 24));

            // Calculate the remaining days up to 45 days from the top-up date
            $remaining_days = 45 - $difference_in_days;

            if ($remaining_days > 0) {
                $remainn = "Remaining " . $remaining_days . " Days";
            } else {
                $remainn = "Expired.";
            }
        } else {
            $remainn = "Invalid top-up date.";
        }
    }
} else {
    $remainn = "Inactive";
}
?>


                                   <div class="card-header d-flex align-items-center justify-content-between gap-2">
                                        <h4 class="card-title flex-grow-1">Targret 45 Days</h4>

                                        <a href="#" class="btn btn-sm btn-soft-primary"><?php echo $remainn;?></a>
                                   </div>
                                   <div class="table-responsive">
                                        <table class="table table-hover table-nowrap table-centered m-0">
                                             <thead class="bg-light bg-opacity-50">
                                                  <tr>
                                                       <th class="text-muted ps-3">Level</th>
                                                       <!-- <th class="text-muted">Page Views</th> -->
                                                       <th class="text-muted">Business</th>
                                                  </tr>
                                             </thead>
                                             <tbody>
                                                 <?php 
                                                 $countyy=1;
foreach($fastest_income as $fastee_inccm) { 
     ?>
      <tr>
                                                       <td class="ps-3"><a href="#" class="text-muted">Level <?php echo $countyy++;?></a></td>
                                                       <!-- <td>478 </td> -->
                                                       <td><span class="badge badge-soft-danger">₹ <?php echo $fastee_inccm;?></span></td>
                                                  </tr><?php


}
?>


                                                 
                                                  
                                             </tbody>
                                           
                                        </table>
                                   </div>
                              </div>
                         </div> <!-- end col -->

                    </div> <!-- end row -->
                    <div class="row">
                           <div class="col-lg-12 col-sm-12">
                                   <script>
                                        function myReferral() {
    // Get the text field
    var copyText = document.getElementById("reff_Id");
  
    // Select the text field
    copyText.select();
    copyText.setSelectionRange(0, 99999); // For mobile devices
  
    // Copy the text inside the text field
    navigator.clipboard.writeText(copyText.value);
     $("#showcopy").html('<b>Copied !</b>');
    
    // Alert the copied text
    //alert("Copied the text: " + copyText.value);
  }
                                        </script>
                              <div class="card card-height-100">
                                   <div class="card-header d-flex align-items-center justify-content-between gap-2">
                                        <h4 class="card-title flex-grow-1">Referral Link :  <?php echo ' <br> <span style="color:green;">'.base_url().'signup/'.$userDetai->user_id.'</sapn>';?></h4>
                                        <button onclick="myReferral()" class="btn btn-soft-primary">Copy Referral Link</button><span id="showcopy" class="text-success"></span>
                                        <input type="text" id="reff_Id" value="<?php echo base_url();?>signup/<?php echo  $userDetai->user_id;?>" style="display:none">
                                   </div>
                                  
                              </div>

                         </div>     
                    </div>
                    

               </div>
               <!-- End Container Fluid -->

       <?php include('ufooter.php');?>