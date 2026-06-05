<?php include('admin_header.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Reward User Details</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="">Reward</a></li>
              <li class="breadcrumb-item active">Reward Details User </li>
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
        <div class="col-lg-12 col-12">
            <div class="card">
                <div class="crad-header bg-info"><p></p></div>
                <div class="card-body">
                <table class="table table-dark auto-index" id="Mytable">
                   <thead>
                  <tr>
                      <th scope="col">SI.No</th>
                      <th scope="col">User Id</th>
                      <!-- <th scope="col">Credit</th> -->
                      <th scope="col">Date</th>
                      <th scope="col">Tag</th>
                      <th scope="col">Reward</th>
                      <th scope="col">PV Match</th>
                      <th scope="col">Pass Days</th>
                      <th scope="col">Required PV</th>
                      <th scope="col">Required Time</th>
                      <th scope="col">Reward No</th>
                      <th scope="col">Action Date</th>
                      <th scope="col">Status</th>
                      <th scope="col">Action</th>
                  </tr>
          </thead>
          <tbody>
          <?php foreach($reward_user as $extra_fund)
          {
             $status=$extra_fund['isactive'];
                                if( $status == 2)
                                {
                                  $statuss= "On pending";
                                  $msg="";
                                }
                                
                                elseif ($status == 1){
                                  $statuss="Success";
                                  $msg="";

                                } else {
                                   $statuss="Cancel";
                                  $msg="";
                                }
           
            ?>
            <tr>
              <td></td>
              <td><?php echo $extra_fund['registeruser_id'];?></td>
              <!-- <td>₹ <?php //echo $extra_fund['credit'];?></td> -->
              <td><?php echo $extra_fund['wdate'];?></td>
              <td><?php echo $extra_fund['wstatus'];?></td>
              <td><?php echo $extra_fund['remark'];?></td>
              <td><?php echo $extra_fund['first_leg'];?></td>
              <td><?php echo $extra_fund['sec_leg'];?></td>
              <td><?php echo $extra_fund['reuire_first_leg'];?></td>
              <td><?php echo $extra_fund['require_sec_leg'];?></td>
              <td>Award & Reward No <?php echo $extra_fund['require_user'];?></td>
              <td><?php echo $extra_fund['action_date'];?></td>
              <td><?php echo $statuss; ?></td>
              
               <td><a onclick="return kkrewaedtAction('<?php echo $extra_fund['id'] ?>');" class="btn btn-info " >click</a></td>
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
    <!-- /.content -->
     	<!-- Modal -->
		<div class="modal fade" id="reward_rquest" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
		  <div class="modal-dialog" role="document">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h5 class="modal-title" id="exampleModalLongTitle">Reward Request</h5>
		        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		          <span aria-hidden="true">&times;</span>
		        </button>
           
		      </div>
		      <form action="<?php echo base_url();?>reward-user-list" method="post">
		      <div class="modal-body">
             <div class="row">
              
             
              
            </div>
            <hr>
		      	<div class="row">
		      		<div class="col-sm-12">
		      			<div class="form-group">
		      				<input type="hidden" name="id" id="pfundrequest_idwe">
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

  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

<?php include('admin_footer.php');?>
<script type="text/javascript">
  function kkrewaedtAction(id)
    {
      var action_request=id;
      $('#pfundrequest_idwe').val(action_request);
     $('#reward_rquest').modal('show'); 
    }
</script>




