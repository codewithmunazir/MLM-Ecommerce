
<?php include('admin_header.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">KYC & Bank Request- Accept</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="">KYC</a></li>
              <li class="breadcrumb-item active">KYC Success</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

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
            <div class="card">
                <div class="crad-header">
                	<?php
          if($smsg=$this->session->flashdata('msg_success')) {
                $smsg_class=$this->session->flashdata('msg_class');?>
                       <div class="<?php echo $smsg_class;?>" role="alert">

                     <?= $smsg; ?>
                </div>
              <?php } ?>
                </div>
                <div class="card-body">
                <form action="<?= base_url('Admin/action_Selected'); ?>" method="post">
                <table class="table table-dark" id="Mytable">
                    <thead>

                        <tr class="bg-primary">
                         <th scope="col">SI.No</th>
                         <th scope="col">User Id</th>
                         <th scope="col">Name</th>
                  
                       <th scope="col">BANK</th>
                       <th scope="col">Ac Holder</th>
                       <th scope="col">Account No</th>
                       <th scope="col">IFSC</th>
                        <th scope="col">PAN CARD</th>
                         <th scope="col">UPI</th> 
                          <th scope="col">PAN File</th>
                         <th scope="col">Bank File</th> 

	                     <th scope="col">Action</th>
	                  </tr>
                        

                        </tr>
                    </thead>
                    <tbody>
                      
                       <?php foreach($kyc_all as $withdrawal_h){
                   
   $detail_user=getUserDetailsByspon_Id($withdrawal_h['registeruser_id']); 
    $email=$detail_user->email;
    $mobile=$detail_user->mobile;
    $fullname=$detail_user->fullname;
        ?>

                      <tr class="bg-success">
                   <td><?php echo $withdrawal_h['id'];?></td>
                    <td><?php echo $withdrawal_h['registeruser_id'];?></td>
                    <td><?php echo $fullname;?></td>
                    <td><?php echo $withdrawal_h['bank_name'];?></td>
                    <td><?php echo $withdrawal_h['acc_holder_name'];?></td>
                    <td><?php echo $withdrawal_h['acc_no'];?></td>
                    <td><?php echo $withdrawal_h['ifsc'];?></td>
                   <td><?php echo $withdrawal_h['pan_no'];?> </td>
                    <td><?php echo $withdrawal_h['upi'];?></td>
                    <td><a href="https://vanjioads.in/uploads_kyc/<?php echo $withdrawal_h['pan_file'];?>" target="_blank">view</a></td>
                   <td><a href="https://vanjioads.in/uploads_bank/<?php echo $withdrawal_h['bank_file'];?>" target="_blank">view</a></td>
                  
                    <td ><a onclick="return declin_kycAction('<?php echo $withdrawal_h['registeruser_id'] ?>');" class="btn btn-danger mt-1" >REJECTS</a></td>

                      </tr>
                      <?php } ?>
                      
                    </tbody>                  
                      </tbody>
                </table>
                 
                
   

               </form>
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
	
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

<?php include('admin_footer.php');?>




