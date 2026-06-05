<?php include('admin_header.php');?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Admin Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v2</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Info boxes style="display:inline-block; background-color: #f0f0f0; padding: 10px; cursor: pointer;"-->
        <div class="row">
          <div class="col-12 col-sm-4 col-md-4" onclick="window.location.href = '<?php echo base_url(); ?>our-all-users';" style="cursor: pointer;">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2"><h5>All Members</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php $usrno=alluser(); 
                if(!empty($usrno))
                  {
                    echo $usrno;
                  }
                  else{
                    echo 0;
                  }?></span></h5></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /. col-->
           <!-- /.col -->
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fas fa-users"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2"><h5>Total Team Active</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php echo $total_total_active;
                 

                ?></span></h5></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-users"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2"><h5>Total Team Inactive</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php echo $total_inactive;
                 ?></span></h5></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
           <!-- /.col -->
          <!-- <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-cog"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2 "><h5>Total Add Funds Bonus</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php //echo $adds_fund_bonus; ?></span></h5>
                 
                  <small></small>
                </span>
              </div>
               /.info-box-content  close this
            </div>
             /.info-box ///close this
          </div> -->
          <!-- col -->
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fa fa-arrow-circle-up"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2 "><h5>Total Activation Amount</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php echo $total_bussiness;?></span></h5>
                 
                  <small></small>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fa fa-arrow-circle-down"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2 "><h5>Total Non Working Balance</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php $tablee='ax_tbl_nonworking'; echo get_amount_wid($tablee);?></span></h5>
                 
                  <small></small>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fa fa-arrow-circle-down"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2 "><h5>Total Re-Purchase Advertisement Balance</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php $tableet='direct_wallet'; echo get_amount_wid($tableet);?></span></h5>
                 
                  <small></small>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
           <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fa fa-arrow-circle-down"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2 "><h5>Total Re-Purchase binary Balance</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php $tableet='rpv_wallet'; echo get_amount_wid($tableet);?></span></h5>
                 
                  <small></small>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fa fa-wallet"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2 "><h5>Total Buy Fund </h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php echo $total_request_amt_success;?></span></h5>
                 
                  <small></small>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->

          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-money-bill-wave"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2 "><h5>Total Withdrawal Approved </h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php echo  $ttwitdh_apprved; ?></span></h5>
                 
                  <small></small>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <div class="col-12 col-sm-12 col-md-12">
   <hr style="border: 3px solid black;">
    
</div>  
          <!-- /.col -->
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fas fa-gift"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2"><h5>Shopping Income</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php 
$count_ttlcoupnvalue = 
ggget_mycoupon_bycode('Coupon_210') * 210 +
ggget_mycoupon_bycode('Coupon_210') * 175 +
ggget_mycoupon_bycode('Coupon_210') * 140 +
ggget_mycoupon_bycode('Coupon_210') * 105;
    

                echo  $count_ttlcoupnvalue;
                 ?></span></h5></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fa fa-chart-line"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2"><h5>Advertisement Income</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php 
                echo  $total_advertise;
                 
                ?></span></h5></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fa fa-chart-line"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2"><h5>Binary Income</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php 
        echo $binary_level_incom;
                 
                ?></span></h5></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fa fa-chart-line"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2"><h5>Re- Purchase Income</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php 
                $repurache_advertise_income+$re_puchage_bp;
                 
                ?></span></h5></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fa fa-chart-line"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2"><h5>Autopool Income</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php 
                echo $auto_pool;
                 
                ?></span></h5></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fa fa-chart-line"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2"><h5>Royalty Income</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary"><?php 
             $royalty_income;
                 
                ?></span></h5></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
           
          <!-- /.col -->
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fa fa-chart-line"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2"><h5>Award & Rewards </h5></span>
                <span class="info-box-number ml-2"><h5> 
                <span class="badge badge-secondary"><?php echo $reward_award;                 
                ?></span></h5></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>

          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fa fa-chart-line"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2"><h5>Re-topup Point</h5></span>
                <span class="info-box-number ml-2"><h5> 
                <span class="badge badge-secondary"><?php echo $retopupp;                 
                ?></span></h5></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          
          <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-info elevation-1"><i class="fa fa-chart-line"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2"><h5>Monthly Turnover </h5></span>
                <span class="info-box-number ml-2"><h5> 
                <span class="badge badge-secondary"><?php echo $monthtopup;                 
                ?></span></h5></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>

          
          <!-- <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>

              <div class="info-box-content">
                <span class="info-box-text ml-2"><h5>Total Sallery Bonus</h5></span>
                <span class="info-box-number ml-2"><h5><span class="badge badge-secondary">$<?php //echo $total_salary_incom;
                 ?></span></h5></span>
              </div>-->
              <!-- /.info-box-content -->
            <!--</div>-->
            <!-- /.info-box -->
          <!--</div>
 -->          <!-- /.col -->
          
         
          <!-- /.col -->
         
          <!-- fix for small devices only -->
          <div class="clearfix hidden-md-up"></div>

         <!-- <div class="col-12 col-sm-4 col-md-4">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Sales</span>
                <span class="info-box-number">760</span>
              </div>
         -->     
              <!-- /.info-box-content -->
       <!--     </div>           -->
            <!-- /.info-box -->
       <!--   </div> -->
          <!-- /.col -->
          
        </div>
        <!-- /.row -->


        <!-- /.row -->
      </div><!--/. container-fluid -->
    </section>
    <section class="content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
        <div class="col-12 col-sm-12 col-md-12">
   <hr style="border: 3px solid black;">
    
</div>   
                                                                             
                                                                             <!--<div class="col-lg-4 col-sm-6">
                                                                               <div class="info-box mb-3">
                                                                                  <?php /*$er="ROI";
                                                                      $res=services_SRTART_STOP($er);
                                                                     $roi_Status=$res->status;
                                                                    if($roi_Status==1)
                                                                    {
                                                                      $roi_msg=" btn-success text-white";
                                                                      $msg_cldd="ROI Running";
                                                                    }
                                                                    elseif ($roi_Status==0) {
                                                                      $roi_msg=" btn-danger text-white ";
                                                                      $msg_cldd="ROI STOP";
                                                                     } 
                                                                      # code...
                                                                      */
                                                                      ?>

                                                                                  <div class="info-box-content">
                                                                                    <form action="<?php // echo base_url();?>change_status_services" method="POST">
                                                                                      <input type="text" name="status" value="<?php// echo $roi_Status;?>" style="display:none;">
                                                                                      <input type="text" name="service_name" value="ROI" style="display:none;">
                                                                                    <input type="submit"   class="btn <?php // echo $roi_msg;?>" value="<?php // echo $msg_cldd;?>">  
                                                                                  </form>
                                                                                  </div>
                                                                                
                                                                                </div>
                                                                             
                                                                            </div>-->
        <div class="col-lg-4 col-sm-6">
          <div class="info-box mb-3">
             <?php $vaer="Withdraw";
  $re_s=services_SRTART_STOP($vaer);
 $width_Status=$re_s->status;
if($width_Status==1)
{
  $w_idth_msg=" btn-success text-white";
  $msg_c_wldd="Withdraw Running";
}
elseif ($width_Status==0) {
  $w_idth_msg=" btn-danger text-white ";
  $msg_c_wldd="Withdraw STOP";
 } 
  # code...

  ?>
              <div class="info-box-content">
                <form action="<?php echo base_url();?>change_status_services" method="POST">
                  <input type="text" name="status" value="<?php echo $width_Status;?>" style="display:none;">
                  <input type="text" name="service_name" value="Withdraw" style="display:none;">
                <input type="submit"   class="btn <?php echo $w_idth_msg;?>" value="<?php  echo $msg_c_wldd;?>">  
              </form>
          
      </div>
    </div>
          <!-- /.col -->
        </div>
          <div class="col-12 col-sm-12 col-md-12">
   <hr style="border: 3px solid black;">
    
<!-- </div>   
        <div class="col-lg-4 col-sm-6">
    <div class="info-box mb-3">
        <div class="info-box-content">
            <button class="btn btn-success" id="create_silver">Close Silver User</button> 
        </div>
    </div>
</div>

<div class="col-lg-4 col-sm-6">
    <div class="info-box mb-3">
        <div class="info-box-content">
            <button class="btn btn-warning" id="create_gold">Create Gold User</button>
        </div>
    </div>
</div>

<div class="col-lg-4 col-sm-6">
    <div class="info-box mb-3">
        <div class="info-box-content">
            <button class="btn btn-primary" id="create_dimond">Create Diamond User</button>
        </div>
    </div>
</div>

<div class="col-lg-4 col-sm-6">
    <div class="info-box mb-3">
        <div class="info-box-content">
            <button class="btn btn-danger" id="create_crown">Create Crown User</button>
        </div>
    </div>
</div>

<div class="col-lg-4 col-sm-6">
    <div class="info-box mb-3">
        <div class="info-box-content">
            <button class="btn btn-info" id="create_paradise">Create Paradise User</button>
        </div>
    </div>
</div>

<div class="col-lg-4 col-sm-6">
    <div class="info-box mb-3">
        <div class="info-box-content">
            <button class="btn btn-dark" id="generate_royal_income">Generate Royal Income</button>
        </div>
    </div>
</div>

<div class="col-lg-4 col-sm-6">
    <div class="info-box mb-3">
        <div class="info-box-content">
            <button class="btn btn-secondary" id="create_reward">Create Reward User</button>
        </div>
    </div>
</div>

<div class="col-lg-4 col-sm-6">
    <div class="info-box mb-3">
        <div class="info-box-content">
            <button class="btn btn-success" id="fastest_reward">Create Fastest Reward</button>
        </div>
    </div>
</div>

<div class="col-lg-4 col-sm-6">
    <div class="info-box mb-3">
        <div class="info-box-content">
            <button class="btn btn-info" id="insert_fatest_monthly_income">Insert Fastest Monthly Income</button>
        </div>
    </div>
</div> -->

        <!-- <div class="col-lg-4 col-sm-6">
           <div class="info-box mb-3">
    

              <div class="info-box-content">
                 <button class="btn btn-success" id="trrade_roi">close trade</a>
              </div>
             
            </div>
         
        </div>
        <div class="col-lg-4 col-sm-6">
           <div class="info-box mb-3">
              

              <div class="info-box-content">
                 <button class="btn btn-success" id="Level_roi">close level</button>
              </div>
             
            </div>
         
        </div>
        <div class="col-lg-4 col-sm-6">
           <div class="info-box mb-3">
              

              <div class="info-box-content">
                <button class="btn btn-success" id="Level_booster">close booster</button>
              </div>
             
            </div>
         
        </div>
        <div class="col-lg-4 col-sm-6">
           <div class="info-box mb-3">
           

              <div class="info-box-content">
                <button class="btn btn-success" id="sallry_booster">close sallary</button>
              </div>
            
            </div>
         
        </div> -->
        <!-- /.row -->
      </div>

        <!-- /.row -->
      </div><!--/. container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2024 <a href="">Me</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b></b> 
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="<?php echo base_url();?>Assets_s/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo  base_url(); ?>Assets_s/plugins/base_urll.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/admin_custom.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/cronn.js"></script>
<!-- Bootstrap -->
<script src="<?php echo base_url();?>Assets_s/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
 <!-- DataTables -->
 <link rel="stylesheet" href="<?php echo base_url();?>Assets_s/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?php echo base_url();?>Assets_s/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
<!-- overlayScrollbars -->
<script src="<?php echo base_url();?>Assets_s/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url();?>Assets_s/dist/js/adminlte.js"></script>

<!-- OPTIONAL SCRIPTS -->
<script src="<?php echo base_url();?>Assets_s/dist/js/demo.js"></script>

<!-- PAGE PLUGINS -->
<!-- jQuery Mapael -->
<script src="<?php echo base_url();?>Assets_s/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/raphael/raphael.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/jquery-mapael/jquery.mapael.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/jquery-mapael/maps/usa_states.min.js"></script>
<!-- ChartJS -->
<script src="<?php echo base_url();?>Assets_s/plugins/chart.js/Chart.min.js"></script>

<!-- PAGE SCRIPTS -->
<script src="<?php echo base_url();?>Assets_s/dist/js/pages/dashboard2.js"></script>
<script>
$(document).ready( function () {
    $('#admin_usertable').DataTable();
    });
    </script>
</body>
</html>
