<?php include('admin_header.php');?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark"><?php echo $tittle;?></h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Links</a></li>
              <li class="breadcrumb-item active">Get all Help-History</li>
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
        <div class="row">
            <div class="col-lg-12 col-12">
                 <?php if($msg=$this->session->flashdata('msg_success')) {
                $msg_class=$this->session->flashdata('msg_class');?>
                <div class="input-group mb-3 alert <?php echo $msg_class;?>">
                     <?= $msg; ?>
                </div>
              <?php } ?>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-12">
   <button class="btn btn-success mb-2" data-toggle="modal" data-target="#export_apgemodal">Export All User</button>
</div>
         <div class="col-lg-12 col-12">
          <label for="user_id">Filter by :</label>
    <input type="text" id="user_id" placeholder="Enter ....">
    <button id="filter">Filter</button>
          <table class="table table-dark"  id="recordsTable">
          <thead>
                  <tr>
                    <th scope="col">SI.No</th>
                    <!-- <th scope="col">Userid</th>-->
                     <th scope="col">UserID</th>
                     <th scope="col">Sponser</th>
                     <!-- <th scope="col">Manager Id</th> -->
                     <th scope="col">Full Name</th>
                     <th scope="col">Mobile</th>
                     <th scope="col">Password</th>
                     <th scope="col">Tnx Password</th>
                     <th scope="col">Join</th>
                     <th scope="col">Status</th>
                     <th scope="col">Top-Up</th>
                     <th scope="col">Top-Up Date</th>
                     <th scope="col">Email</th>
                     <th scope="col">Actvation Balance</th>
                     <th scope="col">Income Balance</th>
                     <th scope="col">Coupon</th>
                     <th scope="col" class="text-center">Edit</th>
                      <th scope="col" class="text-center">Account</th>
                     <!-- <th scope="col" class="text-center">Withdrwal</th>
                     <th scope="col" class="text-center">Re-Topup</th> -->
                     <!-- <th scope="col" class="text-center">Income Manage</th> -->
                  </tr>
                     </thead>
                      <tbody>
                           
                  </tbody>
                </table>
                 <div id="pagination">
        <button id="prev" disabled>Previous</button>
        <span id="page_info">Page 1</span>
        <button id="next">Next</button>
    </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>

        <!-- /.row -->
      </div><!--/. container-fluid -->
    </section>
    <!-- start modal-->
  <div class="modal fade" id="export_apgemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      
      <!-- Modal Header -->
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle_exportfile">Action on Request</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- Form Start -->
      <form action="<?php echo base_url(); ?>admin/get_userss_report" method="post">
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="start_date">Start Date</label>
              <input type="date" class="form-control" id="start_date" name="start_date" required>
            </div>
            <div class="form-group col-md-6">
              <label for="end_date">End Date</label>
              <input type="date" class="form-control" id="end_date" name="end_date" required>
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
      </form>

    </div>
  </div>
</div>

    <!--end modal -->
    <div class="modal fade" id="actionwblock" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Action on Requeest</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
           
          </div>
          <form action="<?php echo base_url();?>admin/get_user_details_update_blockuncblock" method="post">
          <div class="modal-body">
            <div class="row">
              <h6>Change Income Status</h6>
              <input type="hidden" name="id" value="" id="income_id">
            </div>
            <hr>
           <div class="col-sm-12">
    <div class="form-check">
        <div class="row">
            <div class="col-6">
                <label>Ads Income</label>
            </div>
            <div class="col-6">
                <input  type="radio" id="adsBlock" name="ads_inc" value="0">
                <label  for="adsBlock">Block</label>

                <input  type="radio" id="adsUnblock" name="ads_inc" value="1">
                <label  for="adsUnblock">Unblock</label>
            </div>
        </div>
    </div>

    <div class="form-check">
        <div class="row">
            <div class="col-6">
                <label>Level Income</label>
            </div>
            <div class="col-6">
                <input  type="radio" id="levelBlock" name="level_inc" value="0">
                <label  for="levelBlock">Block</label>

                <input  type="radio" id="levelUnblock" name="level_inc" value="1">
                <label  for="levelUnblock">Unblock</label>
            </div>
        </div>
    </div>

    <div class="form-check">
        <div class="row">
            <div class="col-6">
                <label>Royalty Income</label>
            </div>
            <div class="col-6">
                <input  type="radio" id="royaltyBlock" name="royalty_inc" value="0">
                <label  for="royaltyBlock">Block</label>

                <input  type="radio" id="royaltyUnblock" name="royalty_inc" value="1">
                <label  for="royaltyUnblock">Unblock</label>
            </div>
        </div>
    </div>

    <div class="form-check">
        <div class="row">
            <div class="col-6">
                <label>Reward Income</label>
            </div>
            <div class="col-6">
                <input  type="radio" id="rewardBlock" name="reward_inc" value="0">
                <label  for="rewardBlock">Block</label>

                <input  type="radio" id="rewardUnblock" name="reward_inc" value="1">
                <label  for="rewardUnblock">Unblock</label>
            </div>
        </div>
    </div>

    <div class="form-check">
        <div class="row">
            <div class="col-6">
                <label>Fastest Income</label>
            </div>
            <div class="col-6">
                <input  type="radio" id="fastestBlock" name="fastest_inc" value="0">
                <label  for="fastestBlock">Block</label>

                <input  type="radio" id="fastestUnblock" name="fastest_inc" value="1">
                <label  for="fastestUnblock">Unblock</label>
            </div>
        </div>
    </div>
</div>



          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <input type="submit" class="btn btn-primary" value="Submit">
          </div>
        </div>
      </form>
        </div>
      </div>
    </div>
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


   
    <script type="text/javascript">
    $(document).ready(function() {
    var current_page = 1;
    var total_records = 0;
    var records_per_page = 20;

    // Function to load data with or without filter and paginate
    function load_data(user_id = '', page = 1) {
        $.ajax({
            url: base_Url+'Admin/fetch_data_register_data',
            type: "POST",
            data: {user_id: user_id, page: page},
            dataType: "json",
            success: function(data) {
                var tableBody = $('#recordsTable tbody');
                tableBody.empty(); // Clear the table before adding new rows
                
                total_records = data.total_records;
                
                if (data.records.length > 0) {
                    var sr_no = (page - 1) * records_per_page + 1; // Start the Sr. No from the correct number based on the page
                    $.each(data.records, function(index, record) {
                        var encoded_password = encodeURIComponent(record.password);
                        var kyc;
                        var kmsg;
                        var activity;
                        var actmsg;
                             var deletee;
                              if(record.istopup==1)
                              {
                                kyc='Active';
                                kmsg='text-success';
                              }else{
                                kyc='Incative';
                                kmsg='text-danger';
                              }
                       
                            if(record.isactive==1){
                              activity="Block";
                              actmsg="btn btn-success";
                            }
                            else {
                             activity="Unblock";
                              actmsg="btn btn-warning"; 
                            }
                            if(record.withdrawal==1){
                              withactivity="Withdrwal-Block";
                              withactmsg="btn btn-success";
                            }
                            else {
                             withactivity="Withdrwal-Unblock";
                              withactmsg="btn btn-warning"; 
                            }
                            if(record.isretop_top==1){
                              topactivity="Topup-Block";
                              topactmsg="btn btn-success";
                            }
                            else {
                             topactivity="Topup-Unblock";
                              topactmsg="btn btn-warning"; 
                            }
                            var   vcvl= '<a onclick="return blockAction(' + record.id+ ');" class="btn btn-info">Click</a>';
                            
                        var row = '<tr>' +
                            '<td>' + sr_no + '</td>' +  // Use the counter variable here for Sr. No
                             '<td><a href="' + main_base_Urll + 'godirect/' + record.user_id + '/' + encoded_password + '" target="_blank">' + record.user_id + '</a></td>' +
                             '<td>' + record.sponserd_id + '</td>' +
                             // '<td>' + record.manager_id + '</td>' +
                            '<td> ' + record.fullname + '</td>' +
                            '<td>' + record.mobile + '</td>' +
                             '<td>' + record.password + '</td>' +
                              '<td>' + record.txn_password + '</td>' +
                               '<td>' + record.register_date + '</td>'+
                                '<td class="' + kmsg + '">' + kyc + '</td>'+
                              '<td> ₹' + record.sumtopup + '</td>'+
                              '<td>' +record.tiopopdate+ '</td>'+
                              '<td>' + record.email + '</td>' +
                              '<td>₹' + record.take_amount_committty + '</td>' +
                                '<td>₹' +record.all_getrequest_withdraw+'</td>'+
                              '<td class="text-center"><a href="' + base_Url + 'mycoupon/' + record.user_id + '" target="_blank" class="btn btn-info m-1 p-1">View</a></td>' +
                             '<td class="text-center"><a href="' + base_Url + 'update_user_profile/' + record.user_id + '" class="btn btn-info m-1 p-1">Edit</a></td>' +
                              '<td class="text-center"><a onclick="return block_unblok(\'' + record.user_id + '\');" class="' + actmsg + '">' + activity + '</a></td>' +
                               // '<td class="text-center"><a onclick="return block_unblokwith(\'' + record.user_id + '\');" class="' + withactmsg + '">' + withactivity + '</a></td>' +
                               //  '<td class="text-center"><a onclick="return block_unbloktopup(\'' + record.user_id + '\');" class="' + topactmsg + '">' + topactivity + '</a></td>' +
                                // '<td>' + vcvl + '</td>' +


                            
                            '</tr>';
                        tableBody.append(row);
                        
                        sr_no++; // Increment Sr. No for the next row
                    });
                } else {
                    tableBody.append('<tr><td colspan="5">No records found</td></tr>');
                }

                update_pagination_info(page);
            },
            error: function() {
                alert('Failed to fetch data');
            }
        });
    }

    // Function to update pagination controls
    function update_pagination_info(page) {
        var total_pages = Math.ceil(total_records / records_per_page);
        $('#page_info').text('Page ' + page + ' of ' + total_pages);

        // Enable/disable pagination buttons based on the current page
        if (page <= 1) {
            $('#prev').attr('disabled', true);
        } else {
            $('#prev').attr('disabled', false);
        }

        if (page >= total_pages) {
            $('#next').attr('disabled', true);
        } else {
            $('#next').attr('disabled', false);
        }
    }

    // Load all data when the page loads
    load_data();

    // Filter data when the filter button is clicked
    $('#filter').on('click', function() {
        var user_id = $('#user_id').val();
        current_page = 1; // Reset to page 1 when filtering
        load_data(user_id, current_page);
    });

    // Pagination buttons
    $('#prev').on('click', function() {
        if (current_page > 1) {
            current_page--;
            var user_id = $('#user_id').val();
            load_data(user_id, current_page);
        }
    });

    $('#next').on('click', function() {
        var total_pages = Math.ceil(total_records / records_per_page);
        if (current_page < total_pages) {
            current_page++;
            var user_id = $('#user_id').val();
            load_data(user_id, current_page);
        }
    });
});

    </script>
    <script>

    $('#startPicker').datetimepicker({
        format: 'YYYY-MM-DD HH:mm:ss',
        icons: { time: 'far fa-clock' }
    });

    $('#endPicker').datetimepicker({
        format: 'YYYY-MM-DD HH:mm:ss',
        icons: { time: 'far fa-clock' },
        useCurrent: false
    });

    // Prevent selecting end date before start date
    $("#startPicker").on("change.datetimepicker", function (e) {
        $('#endPicker').datetimepicker('minDate', e.date);
    });
    $("#endPicker").on("change.datetimepicker", function (e) {
        $('#startPicker').datetimepicker('maxDate', e.date);
    });
</script>

</body>
</html>
