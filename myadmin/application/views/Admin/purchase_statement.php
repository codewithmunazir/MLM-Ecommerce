<?php include('admin_header.php'); ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark"><?php echo $tittle; ?></h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Statement</a></li>
            <li class="breadcrumb-item active">Purchase Wallet</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12 col-12">
          <label for="user_id_clone">Filter by User ID:</label>
          <input type="text" id="user_id_clone" placeholder="Enter User ID">
          <button id="filter_clone" class="btn btn-primary btn-sm ml-2">Filter</button>

          <table class="table table-dark mt-3" id="recordsTableClone">
            <thead>
              <tr>
                <th>Sr. No</th>
                <th>UserID</th>
                <th>Purchase ID</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Status</th>
                <th>Remark</th>
                <th>Discount</th>
                <th>Net Amt</th>
                <th>RPV</th>
                <th>ARPV</th>
                <th>Complete Date</th>
                <th>RBPV</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>

          <div id="paginationClone" class="mt-3">
            <nav aria-label="Page navigation">
              <ul class="pagination justify-content-center" id="paginationButtonsClone"></ul>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Footer -->
<footer class="main-footer">
  <strong>Copyright &copy; 2025 <a href="#">Me</a>.</strong>
  All rights reserved.
</footer>
</div>

<!-- REQUIRED SCRIPTS -->
<script src="<?php echo base_url(); ?>Assets_s/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>Assets_s/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url(); ?>Assets_s/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>Assets_s/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>Assets_s/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url(); ?>Assets_s/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>Assets_s/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="<?php echo base_url(); ?>Assets_s/dist/js/adminlte.js"></script>

<!-- Custom Script -->
<script src="<?php echo base_url(); ?>Assets_s/plugins/base_urll.js"></script>
<script>
$(document).ready(function() {
  var current_page = 1;
  var total_records = 0;
  var records_per_page = 100;
  var pages_per_block = 10;

  function load_data(user_id = '', page = 1) {
    $.ajax({
      url: base_Url + 'Admin/get_prchase',  // New backend URL
      type: "POST",
      data: { user_id: user_id, page: page },
      dataType: "json",
      success: function(data) {
        total_records = data.total_records;
        var tableBody = $('#recordsTableClone tbody');
        tableBody.empty();

        if (data.records.length > 0) {
          $.each(data.records, function(index, record) {
            var stts = (record.wstatus == 'A12B13') ? 'Received From Admin' : record.wstatus;
            var serialNo = ((page - 1) * records_per_page) + index + 1;
            var row = '<tr>' +
              '<td>' + serialNo + '</td>' +
              '<td>' + record.purchage_id + '</td>' +
              '<td>' + record.amt + '</td>' +
              '<td>' + record.wdate + '</td>' +
              '<td>' + stts + '</td>' +
              '<td>' + record.remark + '</td>' +
              '<td>' + record.off_value + '</td>' +
              '<td>' + record.final_paid + '</td>' +
              '<td>' + record.rpv + '</td>' +
              '<td>' + record.Arpv + '</td>' +
              '<td>' + record.complete_date + '</td>' +
              '<td>' + record.rbpv + '</td>' +
              '</tr>';
            tableBody.append(row);
          });
        } else {
          tableBody.append('<tr><td colspan="7">No records found</td></tr>');
        }

        update_pagination_buttons(page);
      },
      error: function() {
        alert('Failed to fetch data');
      }
    });
  }

  function update_pagination_buttons(currentPage) {
    var total_pages = Math.ceil(total_records / records_per_page);
    var pagination = $('#paginationButtonsClone');
    pagination.empty();

    var current_block = Math.floor((currentPage - 1) / pages_per_block);
    var block_start = current_block * pages_per_block + 1;
    var block_end = Math.min(block_start + pages_per_block - 1, total_pages);

    var user_id = $('#user_id_clone').val();

    // Prev block
    var prevBlockPage = block_start - 1;
    pagination.append(`<li class="page-item ${prevBlockPage < 1 ? 'disabled' : ''}">
      <a class="page-link" href="#" data-page="${prevBlockPage}">&laquo; Prev</a></li>`);

    // Page number links
    for (let i = block_start; i <= block_end; i++) {
      let active = (i === currentPage) ? 'active' : '';
      pagination.append(`<li class="page-item ${active}">
        <a class="page-link" href="#" data-page="${i}">${i}</a></li>`);
    }

    // Next block
    var nextBlockPage = block_end + 1;
    pagination.append(`<li class="page-item ${nextBlockPage > total_pages ? 'disabled' : ''}">
      <a class="page-link" href="#" data-page="${nextBlockPage}">Next &raquo;</a></li>`);
  }

  load_data();

  $('#filter_clone').on('click', function() {
    current_page = 1;
    load_data($('#user_id_clone').val(), current_page);
  });

  $(document).on('click', '#paginationButtonsClone .page-link', function(e) {
    e.preventDefault();
    var selectedPage = parseInt($(this).data('page'));
    if (!isNaN(selectedPage) && selectedPage > 0) {
      current_page = selectedPage;
      load_data($('#user_id_clone').val(), current_page);
    }
  });
});
</script>
</body>
</html>
