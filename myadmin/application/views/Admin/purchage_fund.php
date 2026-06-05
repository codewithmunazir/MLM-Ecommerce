
<?php include('admin_header.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Purchase Request</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="">Fund</a></li>
              <li class="breadcrumb-item active">Purchase Request</li>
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
                <table class="table table-dark auto-index" id="Mytable">
                    <thead>

                        <tr class="bg-primary">
                         <th scope="col">SI.No</th>
                         <th scope="col">User Id</th>
                         <th scope="col">Coupon</th>
                         <th scope="col">Discount</th>
                         <th scope="col">Name</th>
	                     <th scope="col">Fund Amount</th>
	                     <th scope="col">Product Tpye</th>
                       <th scope="col">Wallet</th>
	                     <th scope="col">Date</th>
                         <th scope="col">status</th>
                          <!-- <th scope="col">Coupons</th> -->
	                     <th scope="col">Action</th>

	                  </tr>    
                    </thead>
                    <tbody>
                    
                       <?php foreach($fund_request_all as $fund_request){
                                $detail_user=getUserDetailsByspon_Id($fund_request['registeruser_id']);
                                $fullname=$detail_user->fullname;
                                $manage_id=$detail_user->manager_id;
                                $status=$fund_request['request_status'];
                                if( $status == 2)
                                {
                                $statuss= "On pending";
                                $msg="";
                                }
                                
                                else{
                                  $statuss="none";
                                  $msg="";

                                }

                                $is_disco = $fund_request['is_discount'];
                                if($is_disco == 0){
                                  $discount = "No";
                                } else {
                                   $discount = "Yes";
                                }

             


        ?>
                      <tr <?php echo $msg;?>>
                    <td></td>
                    <td><?php echo $fund_request['registeruser_id'];?></td>
                    <td class="text-center"><a href="<?php echo base_url().'/mycoupon/'.$fund_request['registeruser_id'];?>" target="_blank" class="btn btn-info m-1 p-1"><?php echo ssum_ttl_coupon($fund_request['registeruser_id']);?></a></td>
                    <td><?php echo $discount; ?></td>
                    <td><?php echo $fullname;?></td>
                    <td>₹ <?php echo $fund_request['request_amt'];?></td>
                    <td><?php echo $fund_request['utr'];?></td>
                    <td><?php  echo $fund_request['reciept'];?> </td>
                    <td><?php echo $fund_request['request_date'];?></td>
                    
                    <td><?php echo $statuss;?></td>
                   <!-- <td>

                     <a href="<?php //echo base_url().'../uploads_users/'.$fund_request['reciept'];?>" target="_blank">view</a>
                   </td>-->
                    <td>
                      <a href="javascript:void(0)" 
                        onclick="return ppfuncdrequestAction('<?php echo $fund_request['id'] ?>');" 
                        class="btn btn-info">click</a>
                    </td>

                      </tr>
                      <?php } ?>
                    </tbody>
                </table>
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
		<div class="modal fade" id="ppactionfund_rquest" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
		  <div class="modal-dialog" role="document">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h5 class="modal-title" id="exampleModalLongTitle">Shoping Request</h5>
		        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		          <span aria-hidden="true">&times;</span>
		        </button>
           
		      </div>
		      <form action="<?php echo base_url();?>purchage-request_admin" method="post">
		      <div class="modal-body">
             <div class="row">
              
             
              
            </div>
            <hr>
		      	<div class="row">
		      		<div class="col-sm-12">
		      			<div class="form-group">
		      				<input type="hidden" name="id" id="pfundrequest_id">
		      			</div>
		      		</div>
		      		<div class="col-sm-12">
		      		 	                      <div class="form-group">
                                        <label><b>ON ACTION</b></label>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="action" value="1" required>
                          <label class="form-check-label">Accept</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="action" value="0" required>
                          <label class="form-check-label">Reject</label>
                        </div>
                        
                      </div>
                    </div>
                
                    <div class="col-sm-12">
                      <div class="form-group">
                          <label><span id="coupon_block"></span></label>
                          <input type="number" class="form-control" name="coupon_amt"  placeholder="enter off amount">
                      </div>
                    </div>
                    
                    <input type="hidden" name="coupon_discount" id="discount">

                    <div class="col-sm-12">
		      		 	<div class="form-group">
		                   	   <label>UTR No. / Refence</label>
		                      <input type="text" class="form-control" name="refrence" >
		                     
		                   	
                     	</div>
                    </div>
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


<script>
  function confirmSubmit(event) {
    event.preventDefault(); // Stop form submission
    let confirmation = confirm("Are you sure you want to submit this form?");
    if (confirmation) {
        event.target.submit(); // If confirmed, submit the form
    }
  }

  function ppfuncdrequestAction(id) { 
    var delurl = base_Url+'Admin/get_data_result';

    $.ajax({
      url: delurl,
      data: {id: id},
      cache: false,
      dataType: 'html',
      type: "POST",
      success: function(response) {
        let objj = JSON.parse(response);

        console.log(objj);
        
        $('#pfundrequest_id').val(objj.id);
        $('#ppactionfund_rquest').modal('show'); 

        if (objj.is_coupon == 1) {
            $("#coupon_block").text('Used Coupon Amount');
            $("#discount").val('Used Coupon Amount');
        } else if (objj.is_discount == 1) {
            $("#coupon_block").text('Used Request Discount Amount');
            $("#discount").val('Used Request Discount Amount');
        } else {
            $("#coupon_block").text('Used ARPV %');
            $("#discount").val('Used ARPV %');
        }
      },
      error: function(jqXHR, textStatus, errorThrown) {
          alert('AJAX Error: ' + textStatus);
      }
    });

    return false; // prevent link default action
  }
</script>