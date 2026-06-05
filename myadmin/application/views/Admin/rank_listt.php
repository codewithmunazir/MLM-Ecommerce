<?php include('admin_header.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Royalty</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="">Royaly</a></li>
              <li class="breadcrumb-item active">All Rank</li>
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
                	<a href="<?php echo base_url();?>admin/get_rewardListexport" class="btn bg-primary">Export Users List</a>
                </div>
                <div class="card-body">
                <table class="table table-dark auto-index" id="Mytable">
                    <thead>

                        <tr class="bg-primary">
                         <th scope="col">SI.No</th>
                         <th scope="col">User Id</th>
                          <th scope="col">NAME</th>
                          <th scope="col">MOBILE</th>
                           <th scope="col">Date</th>
                         <th scope="col">RANK</th>
	                     
                       
	                  </tr>    
                    </thead>
                    <tbody>
                    
                       <?php foreach($silveru_ljisst as $ss_request){
             
        ?>

                      <tr>
                    <td></td>
                    <td><?php echo $ss_request['user_id'];?></td>
                    <td><?php echo $ss_request['fullname'];?></td>
                    <td><?php echo $ss_request['mobile'];?></td>
                    <td><?php echo $ss_request['rank_update_date'];?></td>
                    <td><?php echo  ffetch_rank_by_id($ss_request['royalty']);?></td></td>
                    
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




