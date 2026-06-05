<?php include('admin_header.php'); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark"><?php echo $tittle;?></h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">All users</a></li>
            <li class="breadcrumb-item active">Users List</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12 col-12">
          <label for="user_id_ref">Filter by User ID:</label>
          <input type="text" id="user_id_ref" placeholder="Enter User ID">
          <button id="filter_ref">Filter</button>

          <table class="table table-dark" id="recordsTable_ref">
            <thead>
              <tr>
                <th scope="col">Sr. No</th>
                <th scope="col">UserID</th>
                <th scope="col">Credit</th>
                <th scope="col">Debit</th>
                <th scope="col">Date</th>
                <th scope="col">Status</th>
                <th scope="col">Remark</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
          <div id="pagination_ref">
            <button id="prev_ref" disabled>Previous</button>
            <span id="page_info_ref">Page 1</span>
            <button id="next_ref">Next</button>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
</aside>
<!-- /.control-sidebar -->

<!-- Main Footer -->
<footer class="main-footer">
  <strong>Copyright &copy; 2024 <a href="">Me</a>.</strong>
  All rights reserved.
</footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<script src="<?php echo base_url();?>Assets_s/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>Assets_s/plugins/base_urll.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/admin_custom.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url();?>Assets_s/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>Assets_s/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
<script src="<?php echo base_url();?>Assets_s/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/dist/js/adminlte.js"></script>
<script src="<?php echo base_url();?>Assets_s/dist/js/demo.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/raphael/raphael.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/jquery-mapael/jquery.mapael.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/jquery-mapael/maps/usa_states.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/chart.js/Chart.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/dist/js/pages/dashboard2.js"></script>

<script type="text/javascript">
$(document).ready(function() {
  var current_page_ref = 1;
  var total_records_ref = 0;
  var records_per_page_ref = 20;

  function load_data_ref(user_id = '', page = 1) {
    $.ajax({
      url: base_Url + 'Admin/fetch_data_advertisementincome',
      type: "POST",
      data: { user_id: user_id, page: page },
      dataType: "json",
      success: function(data) {
        var tableBody = $('#recordsTable_ref tbody');
        tableBody.empty();

        total_records_ref = data.total_records;

        if (data.records.length > 0) {
          $.each(data.records, function(index, record) {
            var stts = (record.wstatus == 'A12B13') ? "Received From Admin" : record.wstatus;
            var row = '<tr>' +
              '<td>' + record.id + '</td>' +
              '<td>' + record.registeruser_id + '</td>' +
              '<td>' + record.credit + '</td>' +
              '<td>' + record.debit + '</td>' +
              '<td>' + record.wdate + '</td>' +
              '<td>' + stts + '</td>' +
              '<td>' + record.remark + '</td>' +
              '</tr>';
            tableBody.append(row);
          });
        } else {
          tableBody.append('<tr><td colspan="7">No records found</td></tr>');
        }

        update_pagination_info_ref(page);
      },
      error: function() {
        alert('Failed to fetch data');
      }
    });
  }

  function update_pagination_info_ref(page) {
    var total_pages = Math.ceil(total_records_ref / records_per_page_ref);
    $('#page_info_ref').text('Page ' + page + ' of ' + total_pages);

    $('#prev_ref').prop('disabled', page <= 1);
    $('#next_ref').prop('disabled', page >= total_pages);
  }

  load_data_ref();

  $('#filter_ref').on('click', function() {
    var user_id = $('#user_id_ref').val();
    current_page_ref = 1;
    load_data_ref(user_id, current_page_ref);
  });

  $('#prev_ref').on('click', function() {
    if (current_page_ref > 1) {
      current_page_ref--;
      var user_id = $('#user_id_ref').val();
      load_data_ref(user_id, current_page_ref);
    }
  });

  $('#next_ref').on('click', function() {
    var total_pages = Math.ceil(total_records_ref / records_per_page_ref);
    if (current_page_ref < total_pages) {
      current_page_ref++;
      var user_id = $('#user_id_ref').val();
      load_data_ref(user_id, current_page_ref);
    }
  });
});
</script>

</body>
</html>
