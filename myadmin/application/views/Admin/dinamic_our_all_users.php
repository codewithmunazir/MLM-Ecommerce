<?php include('admin_header.php');?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">All User</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">All user</a></li>
            <li class="breadcrumb-item active">Users List</li>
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
    <a href="<?php echo base_url();?>admin/get_all_user_report" class="btn btn-success">Export All User</a>
</div>
<br>
        <div class="col-lg-12 col-12">
          <label for="user_id">Filter by User ID:</label>
          <input type="text" id="user_id" placeholder="Enter User ID">
          <button id="filter">Filter</button>

          <table class="table table-dark" id="recordsTable">
            <thead>
              <tr>
                <th scope="col">SI.No</th>
                <th scope="col">UserID</th>
                <th scope="col">Sponser</th>
                <th scope="col">Full Name</th>
                <th scope="col">Mobile</th>
                <th scope="col">Password</th>
                <th scope="col">Tnx Password</th>
                <th scope="col">Join</th>
                <th scope="col">Status</th>
                <th scope="col">Top-Up</th>
                <th scope="col">Top-Up Date</th>
                <th scope="col">Email</th>
                <th scope="col">Activation Balance</th>
                <th scope="col">Income Balance</th>
                <th scope="col" class="text-center">Action</th>
              </tr>
            </thead>
            <tbody>
              <!-- Data will be populated here dynamically using Ajax -->
            </tbody>
          </table>

          <!-- Pagination controls -->
          <div id="pagination">
            <button id="prev" disabled>Previous</button>
            <span id="page_info">Page 1</span>
            <button id="next">Next</button>
          </div>
        </div>
      </div><!-- /.row -->
    </div><!--/. container-fluid -->
  </section><!-- /.content -->
</div><!-- /.content-wrapper -->

<!-- REQUIRED SCRIPTS -->
<script src="<?php echo base_url(); ?>Assets_s/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>Assets_s/plugins/base_urll.js"></script>
<script src="<?php echo base_url(); ?>Assets_s/plugins/admin_custom.js"></script>
<script src="<?php echo base_url(); ?>Assets_s/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
  $(document).ready(function () {
    var current_page = 1;
    var total_records = 0;
    var records_per_page = 10;
  var baseUrlll = '<?php echo rtrim(dirname(base_url()), '/'); ?>';
    // Function to load data with or without filter and paginate
    function load_data(user_id = '', page = 1) {
      $.ajax({
        url: base_Url + 'Admin/fetch_data_alluser',
        type: 'POST',
        data: { user_id: user_id, page: page },
        dataType: 'json',
        success: function (data) {
          var tableBody = $('#recordsTable tbody');
          tableBody.empty(); // Clear the table before adding new rows

          total_records = data.total_records;

          if (data.records.length > 0) {
            $.each(data.records, function (index, record) {
              var row = '<tr>' +
                '<td>' + record.id + '</td>' +
                '<td><a href="' + baseUrlll + '/godirect/' + record.user_id + '/' + encodeURIComponent(record.password) + '" target="_blank">' + record.user_id + '</a></td>' +
                '<td>' + record.sponserd_id + '</td>' +
                '<td>' + record.fullname + '</td>' +
                '<td>' + record.mobile + '</td>' +
                '<td>' + record.password + '</td>' +
                '<td>' + record.txn_password + '</td>' +
                '<td>' + record.register_date + '</td>' +
                '<td><span class="' + record.kmsg + '">' + record.kyc + '</span></td>' +
                '<td><span class="' + record.kmsg + '">₹' + record.topam_t + '</span></td>' +
                '<td><span class="' + record.kmsg + '">' + record.topupdate + '</span></td>' +
                '<td>' + record.email + '</td>' +
                '<td>₹ ' + record.activation_balance + '</td>' +
                '<td>₹ ' + record.income_balance + '</td>' +
                '<td class="text-center"><a href="' + base_Url + 'update_user_profile/' + record.user_id + '" class="btn btn-info m-1 p-1">Edit</a>' +
                '<a onclick="return block_unblok(\'' + record.user_id + '\');" class="btn ' + record.actmsg + ' m-1 p-1">' + record.activity + '</a></td>' +
                '</tr>';
              tableBody.append(row);
            });
          } else {
            tableBody.append('<tr><td colspan="13">No records found</td></tr>');
          }

          update_pagination_info(page);
        },
        error: function () {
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
    $('#filter').on('click', function () {
      var user_id = $('#user_id').val();
      current_page = 1; // Reset to page 1 when filtering
      load_data(user_id, current_page);
    });

    // Pagination buttons
    $('#prev').on('click', function () {
      if (current_page > 1) {
        current_page--;
        var user_id = $('#user_id').val();
        load_data(user_id, current_page);
      }
    });

    $('#next').on('click', function () {
      var total_pages = Math.ceil(total_records / records_per_page);
      if (current_page < total_pages) {
        current_page++;
        var user_id = $('#user_id').val();
        load_data(user_id, current_page);
      }
    });
  });
</script>

</body>
</html>
