<?php include('admin_header.php'); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark"><?php echo $tittle; ?></h1>
        </div>
        
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12 col-12">
          <label for="user_id_ref_clone12">Filter by User ID:</label>
          <input type="text" id="user_id_ref_clone12" placeholder="Enter User ID">
          <button id="filter_ref_clone12">Filter</button>

          <table class="table table-dark" id="recordsTable_ref_clone12">
            <thead>
              <tr>
                <th>Sr. No</th>
                <th>UserID</th>
                <th>Credit</th>
                <th>Date</th>
                <th>Status</th>
                <th>Remark</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>

          <div id="pagination_ref_clone">
            <button id="prev_ref_clone12" disabled>Previous</button>
            <span id="page_info_ref_clone12">Page 1</span>
            <button id="next_ref_clone12">Next</button>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<aside class="control-sidebar control-sidebar-dark"></aside>

<footer class="main-footer">
  <strong>&copy; 2025 <a href="#">Me</a>.</strong> All rights reserved.
</footer>
</div>

<!-- Scripts -->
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
  var current_page_ref_clone12 = 1;
  var total_records_ref_clone12 = 0;
  var records_per_page_ref_clone12 = 100;

  function load_data_ref_clone(user_id = '', page = 1) {
    $.ajax({
      url: base_Url + 'Admin/fetch_data_retopupincome', // You may want to change endpoint if clone uses different data
      type: "POST",
      data: { user_id: user_id, page: page },
      dataType: "json",
      success: function(data) {
        var tableBody = $('#recordsTable_ref_clone12 tbody');
        tableBody.empty();

        total_records_ref_clone12 = data.total_records;

        if (data.records.length > 0) {
          $.each(data.records, function(index, record) {
            var stts = (record.wstatus == 'A12B13') ? "Received From Admin" : record.wstatus;
            var row = '<tr>' +
              '<td>' + ++index + '</td>' +
              '<td>' + record.registeruser_id + '</td>' +
              '<td>' + record.credit + '</td>' +
              '<td>' + record.wdate + '</td>' +
              '<td>' + stts + '</td>' +
              '<td>' + record.remark + '</td>' +
              '</tr>';
            tableBody.append(row);
          });
        } else {
          tableBody.append('<tr><td colspan="7">No records found</td></tr>');
        }

        update_pagination_info_ref_clone(page);
      },
      error: function() {
        alert('Failed to fetch data');
      }
    });
  }

  function update_pagination_info_ref_clone(page) {
    var total_pages = Math.ceil(total_records_ref_clone12 / records_per_page_ref_clone12);
    $('#page_info_ref_clone12').text('Page ' + page + ' of ' + total_pages);

    $('#prev_ref_clone12').prop('disabled', page <= 1);
    $('#next_ref_clone12').prop('disabled', page >= total_pages);
  }

  load_data_ref_clone();

  $('#filter_ref_clone12').on('click', function() {
    var user_id = $('#user_id_ref_clone12').val();
    current_page_ref_clone12 = 1;
    load_data_ref_clone(user_id, current_page_ref_clone12);
  });

  $('#prev_ref_clone12').on('click', function() {
    if (current_page_ref_clone12 > 1) {
      current_page_ref_clone12--;
      var user_id = $('#user_id_ref_clone12').val();
      load_data_ref_clone(user_id, current_page_ref_clone12);
    }
  });

  $('#next_ref_clone12').on('click', function() {
    var total_pages = Math.ceil(total_records_ref_clone12 / records_per_page_ref_clone12);
    if (current_page_ref_clone12 < total_pages) {
      current_page_ref_clone12++;
      var user_id = $('#user_id_ref_clone12').val();
      load_data_ref_clone(user_id, current_page_ref_clone12);
    }
  });
});
</script>
</body>
</html>
