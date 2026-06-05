<?php include('admin_header.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Fastest User Details </h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="">User Details</a></li>
              <li class="breadcrumb-item active">Fastest User Details </li>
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
                      <th scope="col">Credit</th>
                      <th scope="col">Date</th>
                      <th scope="col">Status</th>
                      <th scope="col">Remark</th>
                      <th scope="col">Get L1</th>
                      <th scope="col">Get L2</th>
                      <th scope="col">Get L3</th>
                      <th scope="col">Required L1</th>
                      <th scope="col">Required L2</th>
                      <th scope="col">Required L3</th>
                      <th scope="col">Get All</th>
                      <th scope="col">Required All</th>
                      <th scope="col">Tag</th>


                     
                  </tr>
        
          </thead>
          <tbody>
          <?php foreach($fastesta_user as $extra_fund)
          {
            ?>
            <tr>
              <td></td>
              <td><?php echo $extra_fund['registeruser_id'];?></td>
              <td>₹ <?php echo $extra_fund['credit'];?></td>
              <td><?php echo $extra_fund['wdate'];?></td>
              <td><?php echo $extra_fund['wstatus'];?></td>
              <td><?php echo $extra_fund['remark'];?></td>
              <td>₹<?php echo $extra_fund['get_amt_level1'];?></td>
              <td>₹<?php echo $extra_fund['get_amt_level2'];?></td>
              <td>₹<?php echo $extra_fund['get_amt_level3'];?></td>
              <td>₹<?php echo $extra_fund['required_amt_level1'];?></td>
              <td>₹<?php echo $extra_fund['required_amt_level2'];?></td>
              <td>₹<?php echo $extra_fund['required_amt_level3'];?></td>
              <td>₹<?php echo $extra_fund['get_all'];?></td>
              <td>₹<?php echo $extra_fund['required_all_amt'];?></td>
              <td><?php echo $extra_fund['tag'];?></td>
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
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

<?php include('admin_footer.php');?>




