<?php include('admin_header.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Nominee User List </h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="">Nominee</a></li>
              <li class="breadcrumb-item active">List</li>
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
                      <th scope="col">Nominee</th>
                      <th scope="col">Relation</th>
                      <th scope="col">DOB</th>
                      <th scope="col">Gender</th>
                      <th scope="col">Update at</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php 
                    foreach($nominiii as $sy_in)
          {
            ?>
            <tr>
              <td></td>
              <td><?php echo $sy_in['user_id'];?></td>
              <td>$<?php echo $sy_in['nominee_name'];?></td>
              <td><?php echo $sy_in['nominee_relation'];?></td>
              <td><?php echo $sy_in['nominee_dob'];?></td>
              <td><?php echo $sy_in['gender'];?></td>
              <td><?php echo $sy_in['create_at'];?></td>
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




