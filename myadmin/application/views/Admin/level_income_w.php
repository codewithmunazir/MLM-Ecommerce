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
            <li class="breadcrumb-item"><a href="#">All user</a></li>
            <li class="breadcrumb-item active">Users List Clone</li>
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
          <label for="user_id_clone">Filter by User ID:</label>
          <input type="text" id="user_id_clone" placeholder="Enter User ID">
          <button id="filter_clone">Filter</button>
          
          <table class="table table-dark" id="recordsTable_clone">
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
              <!-- Data rows will be appended here by JavaScript -->
            </tbody>
          </table>

          <div id="pagination_clone">
            <button id="prev_clone" disabled>Previous</button>
            <span id="page_info_clone">Page 1</span>
            <button id="next_clone">Next</button>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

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
<script src="<?php echo base_url();?>Assets_s/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>Assets_s/plugins/base_urll.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/admin_custom.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="<?php echo base_url();?>Assets_s/dist/js/adminlte.js"></script>

<script type="text/javascript">
$(document).ready(function() {
  var current_page_clone = 1;
  var total_records_clone = 0;
  var records_per_page_clone = 20;

  function load_data_clone(user_id = '', page = 1) {
    $.ajax({
      url: base_Url + 'Admin/get_binary_income_history',
      type: "POST",
      data: { user_id: user_id, page: page },
      dataType: "json",
      success: function(data) {
        var tableBody = $('#recordsTable_clone tbody');
        tableBody.empty();

        total_records_clone = data.total_records;

        if (data.records.length > 0) {
          $.each(data.records, function(index, record) {
            var stts = (record.wstatus == 'A12B13') ? 'Received From Admin' : record.wstatus;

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

        update_pagination_info_clone(page);
      },
      error: function() {
        alert('Failed to fetch data');
      }
    });
  }

  function update_pagination_info_clone(page) {
    var total_pages = Math.ceil(total_records_clone / records_per_page_clone);
    $('#page_info_clone').text('Page ' + page + ' of ' + total_pages);

    if (page <= 1) {
      $('#prev_clone').attr('disabled', true);
    } else {
      $('#prev_clone').attr('disabled', false);
    }

    if (page >= total_pages) {
      $('#next_clone').attr('disabled', true);
    } else {
      $('#next_clone').attr('disabled', false);
    }
  }

  load_data_clone();

  $('#filter_clone').on('click', function() {
    var user_id = $('#user_id_clone').val();
    current_page_clone = 1;
    load_data_clone(user_id, current_page_clone);
  });

  $('#prev_clone').on('click', function() {
    if (current_page_clone > 1) {
      current_page_clone--;
      var user_id = $('#user_id_clone').val();
      load_data_clone(user_id, current_page_clone);
    }
  });

  $('#next_clone').on('click', function() {
    var total_pages = Math.ceil(total_records_clone / records_per_page_clone);
    if (current_page_clone < total_pages) {
      current_page_clone++;
      var user_id = $('#user_id_clone').val();
      load_data_clone(user_id, current_page_clone);
    }
  });
});
</script>

</body>
</html>
