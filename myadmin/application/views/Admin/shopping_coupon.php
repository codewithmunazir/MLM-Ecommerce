<?php include('admin_header.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Shopping Coupon</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item ">All Coupon</li>
              <li class="breadcrumb-item"><a href="javascript:;">Coupon</a></li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <style>
        .full-card {
            background-color: #f5f5f5;
            border: 2px solid #ccc;
            border-radius: 8px;
            padding: 15px;
        }

        .bg-green {
            background-color: #28a745; /* Bootstrap green */
        }

        .coupon-card {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 15px;
        }

    </style>
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row m-aoto">
        	<div class="col-sm-12">
            
          </div>
        </div>
        <div class="row m-aoto">
        <div class="col-lg-12 col-12">
            <div class="card full-card">
                <div class="card-header p-3 bg-yellow text-white">
                  <div class="d-flex justify-content-between">
                    <h3>All Coupons</h3>
                    <a class="btn btn-primary" href="<?php echo base_url("purchage-request_admin"); ?>">Purchase Request</a>
                  </div>
                </div>
                           <?php
                              if($smsg=$this->session->flashdata('msg_success')) {
                                  $smsg_class=$this->session->flashdata('msg_class');?>
                                <div class="<?php echo $smsg_class;?>" role="alert">
                                  <?= $smsg; ?>
                                </div>
                          <?php } ?>
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="card-body coupon-card">
               
                            <div class="d-flex justify-content-between">
                                <h4>Coupon ₹210</h4>
                                <?php 
                                  $id = $this->uri->segment(2);
                                 ?>
                                <h4><i class="nav-icon fas fa-coins"></i> &nbsp; <?php echo gget_mycoupon_bycode($id, 'Coupon_210');?></h4>
                            </div>
                            <form action="<?php echo base_url('shopping-coupon'); ?>" method="post" onsubmit="return conformation(this);">
                                <input type="hidden" name="coupon_value" value="<?php echo gget_mycoupon_bycode($id, 'Coupon_210'); ?>">
                                <input type="number" name="coupon" class="form-control mt-2" placeholder="Enter Coupon">
                                <input type="hidden" name="couponcode" value="Coupon_210">
                                <input type="hidden" name="user_idd" value="<?php echo $id; ?>">
                                <button type="submit" class="btn btn-primary mt-3">Use</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="card-body coupon-card">
                            <div class="d-flex justify-content-between">
                                <h4>Coupon ₹175</h4>
                                <h4><i class="nav-icon fas fa-coins"></i> &nbsp; <?php echo gget_mycoupon_bycode($id, 'Coupon_175');?></h4>
                            </div>
                            <form action="<?php echo base_url('shopping-coupon'); ?>" method="post" onsubmit="return conformation(this);">
                              <input type="hidden" name="coupon_value" value="<?php echo gget_mycoupon_bycode($id, 'Coupon_175'); ?>">
                              <input type="number" name="coupon" class="form-control mt-2" placeholder="Enter Coupon">
                              <input type="hidden" name="couponcode" value="Coupon_175">
                              <input type="hidden" name="user_idd" value="<?php echo $id; ?>">
                              <button type="submit" class="btn btn-primary mt-3">Use</button>
                          </form>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="card-body coupon-card">
                            <div class="d-flex justify-content-between">
                                <h4>Coupon ₹140</h4>
                                <h4><i class="nav-icon fas fa-coins"></i> &nbsp; <?php echo gget_mycoupon_bycode($id, 'Coupon_140');?></h4>
                            </div>
                            <form action="<?php echo base_url('shopping-coupon'); ?>" method="post" onsubmit="return conformation(this);">
                                <input type="hidden" name="coupon_value" value="<?php echo gget_mycoupon_bycode($id, 'Coupon_140'); ?>">
                                <input type="number" name="coupon" class="form-control mt-2" placeholder="Enter Coupon">
                                <input type="hidden" name="couponcode" value="Coupon_140">
                                <input type="hidden" name="user_idd" value="<?php echo $id; ?>">
                                <button type="submit" class="btn btn-primary mt-3">Use</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="card-body coupon-card">
                            <div class="d-flex justify-content-between">
                                <h4>Coupon ₹105</h4>
                                <h4><i class="nav-icon fas fa-coins"></i> &nbsp; <?php echo gget_mycoupon_bycode($id, 'Coupon_105');?></h4>
                            </div>
                            <form action="<?php echo base_url('shopping-coupon'); ?>" method="post" onsubmit="return conformation(this);">
                                <input type="hidden" name="coupon_value" value="<?php echo gget_mycoupon_bycode($id, 'Coupon_105'); ?>">
                                <input type="number" name="coupon" class="form-control mt-2" placeholder="Enter Coupon">
                                <input type="hidden" name="couponcode" value="Coupon_105">
                                <input type="hidden" name="user_idd" value="<?php echo $id; ?>">
                                <button type="submit" class="btn btn-primary mt-3">Use</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
                  <!-- /.col -->
        </div>
        <!-- /.row -->


        <!-- /.row -->
      </div><!--/. container-fluid -->
    </section>
    <!-- start modal --><!-- Button trigger modal -->

		<!-- Modal -->
		
    <!-- end modal -->

    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

<?php include('admin_footer.php');?>


<script>
  function conformation(form) {
      var couponNum = parseInt(form.querySelector('input[name="coupon_value"]').value);
      var couponVal = parseInt(form.querySelector('input[name="coupon"]').value);

      if (isNaN(couponVal) || couponVal <= 0) {
          alert("Please enter a valid coupon.");
          return false;
      }

      if (couponNum < couponVal) {
          alert("You don't have enough coupon!");
          return false;
      }

      return true;
  }
</script>
