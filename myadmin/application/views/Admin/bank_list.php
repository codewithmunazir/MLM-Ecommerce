
<?php include('admin_header.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">KYC & Bank Request</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="">KYC</a></li>
              <li class="breadcrumb-item active">KYC Request</li>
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
                        <th scope="col">USDT</th>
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

                      <tr>
                   <td><?php echo $withdrawal_h['id'];?></td>
                    <td><?php echo $withdrawal_h['registeruser_id'];?></td>
                    <td><?php echo $fullname;?></td>
                    <td><?php echo $withdrawal_h['usdt_add'];?></td>
                    <td><?php echo $withdrawal_h['bank_name'];?></td>
                    <td><?php echo $withdrawal_h['acc_holder_name'];?></td>
                    <td><?php echo $withdrawal_h['acc_no'];?></td>
                    <td><?php echo $withdrawal_h['ifsc'];?></td>
                   <td><?php echo $withdrawal_h['pan_no'];?> </td>
                    <td><?php echo $withdrawal_h['upi'];?></td>
                   <?php 
$Trr = $withdrawal_h['usdt_add'];
$bankk = $withdrawal_h['bank_name'];

if (!empty($Trr) && empty($bankk)) { ?>
    <td></td>
    <td></td>
<?php } else { ?>
    <td>
        <?php if (!empty($withdrawal_h['pan_file'])) { ?>
            <a href="https://vanjioads.in/uploads_kyc/<?php echo $withdrawal_h['pan_file']; ?>" target="_blank">View PAN File</a>
        <?php } else { ?>
            No PAN File Available
        <?php } ?>
    </td>
    <td>
        <?php if (!empty($withdrawal_h['bank_file'])) { ?>
            <a href="https://vanjioads.in/uploads_bank/<?php echo $withdrawal_h['bank_file']; ?>" target="_blank">View Bank File</a>
        <?php } else { ?>
            No Bank File Available
        <?php } ?>
    </td>
<?php } ?>
                    
                  
                    <td ><a onclick="return Accept_kycAction('<?php echo $withdrawal_h['registeruser_id'] ?>');" class="btn btn-success " >Accept</a><a onclick="return declin_kycAction('<?php echo $withdrawal_h['registeruser_id'] ?>');" class="btn btn-danger mt-1" >Declined</a></td>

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
		<div class="modal fade" id="actionkyc" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
		  <div class="modal-dialog" role="document">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h5 class="modal-title" id="exampleModalLongTitle">Action on Requeest</h5>
		        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		          <span aria-hidden="true">&times;</span>
		        </button>
           
		      </div>
		      <form action="<?php echo base_url();?>withdrawal-request_admin" method="post">
		      <div class="modal-body">
             <div class="row">
              
              <div class="col-sm-12"  id="bankname"></div>
              <div class="col-sm-12" id="Holder_acc"></div>
              <div class="col-sm-12" id="Account_no"></div>
              <div class="col-sm-12" id="ifsc_no"> </div>
              <div class="col-sm-12" id="usdt_no"></div>
              <div class="col-sm-12">
              <label><b>CURRENCY TYPE </b></label>
                <b><span class="text-primary  p-2" id="amountty"></span></b>
              </div>
              <div class="col-sm-12">
              <label><b>Amount </b></label>
                <b><span class="text-primary p-2" id="reqamt"></span></b>
              </div>
              <div class="col-sm-12" id="reqamtinr">
              
              </div>
              
            </div>
            <hr>
		      	<div class="row">
		      		<div class="col-sm-12">
		      			<div class="form-group">
		      				<input type="hidden" name="id" id="withdwal_id">
		      			</div>
		      		</div>
            
		      		<div class="col-sm-12">
		      		 	                      <div class="form-group">
                                        <label><b>ON ACTION</b></label>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="action" value="1">
                          <label class="form-check-label">Accept</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="action" value="0" >
                          <label class="form-check-label">Reject</label>
                        </div>
                        
                      </div>
                    </div>
                    <div class="col-sm-12">
		      		 	      <div class="form-group">
		                   	   <label> Referance / Hash Id / Reason</label>
		                      <input type="text" class="form-control" name="refrence" >
                     	</div>
                    </div>
                   <!-- <div class="col-sm-12">
		      		 	      <div class="form-group">
		                   	   <label>Remark / Comment</label>
		                      <input type="text" class="form-control" name="comment" >
                     	</div>
                    </div>-->
		      	</div>
		      </div>
		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
		        <input type="submit" class="btn btn-primary" value="Submit">
		    </div>
		  </form>
		    </div>
		  </div>
		</div>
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




