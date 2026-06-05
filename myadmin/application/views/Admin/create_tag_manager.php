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
            <li class="breadcrumb-item"><a href="#">Links</a></li>
            <li class="breadcrumb-item active">Get all Help-History</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <?php if ($msg = $this->session->flashdata('msg_success')): ?>
        <div class="input-group mb-3 alert <?= $this->session->flashdata('msg_class'); ?>">
          <?= $msg; ?>
        </div>
      <?php endif; ?>

      <!-- Manager ID Assignment Form -->
      <div class="mb-2">
        <form action="<?php echo base_url(); ?>assign-users" method="post" id="processForm">
          <label for="manager_id">Manager Id:</label>
          <input type="text" id="manager_id" name="manager_id" placeholder="Enter Manager ID" class="form-control mb-2">

          <!-- Hidden input to hold selected user IDs -->
          <input type="hidden" name="selected_ids" id="selected_ids">

          <button type="submit" class="btn btn-primary btn-sm">Process Selected</button>
        </form>
      </div>

      <!-- Filter input -->
      <div class="mb-2">
        <label for="user_id">Filter by User ID / Mobile / Name:</label>
        <input type="text" id="user_id" placeholder="Enter search keyword">
        <button id="filter" class="btn btn-info btn-sm">Filter</button>
      </div>

      <!-- User Records Table -->
      <table class="table table-dark table-striped" id="recordsTable">
        <thead>
          <tr>
            <th><input type="checkbox" id="select_all"></th>
            <th>SI.No</th>
            <th>UserID</th>
            <th>Sponsor</th>
            <th>Full Name</th>
            <th>Mobile</th>
            <th>Email</th>
            <th>Join Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>

      <!-- Pagination -->
      <div id="pagination">
        <button id="prev" class="btn btn-secondary btn-sm" disabled>Previous</button>
        <span id="page_info" class="mx-2">Page 1</span>
        <button id="next" class="btn btn-secondary btn-sm">Next</button>
      </div>
    </div>
  </section>
</div>

<footer class="main-footer">
  <strong>&copy; 2024 <a href="#">Me</a>.</strong> All rights reserved.
</footer>

<!-- Scripts -->
<script>
  var baseUrl = "<?php echo base_url(); ?>";
</script>

<script src="<?php echo base_url(); ?>Assets_s/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>Assets_s/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
  $(document).ready(function () {
    let current_page = 1;
    let total_records = 0;
    const records_per_page = 100;

    function load_data(user_id = '', page = 1) {
      $.ajax({
        url: baseUrl + 'Admin/fetch_mylinkdata_register_data',
        method: "POST",
        data: { user_id: user_id, page: page },
        dataType: "json",
        success: function (data) {
          let tableBody = $('#recordsTable tbody');
          tableBody.empty();
          total_records = data.total_records || 0;

          if (data.records.length > 0) {
            let sr_no = (page - 1) * records_per_page + 1;
            data.records.forEach(function (record) {
              let status = record.istopup == 1 ? 'Active' : 'Inactive';
              let statusClass = record.istopup == 1 ? 'text-success' : 'text-danger';

              let row = `
                <tr>
                  <td><input type="checkbox" class="row_checkbox" value="${record.user_id}"></td>
                  <td>${sr_no++}</td>
                  <td>${record.user_id}</td>
                  <td>${record.sponserd_id}</td>
                  <td>${record.fullname}</td>
                  <td>${record.mobile}</td>
                  <td>${record.email}</td>
                  <td>${record.register_date}</td>
                  <td class="${statusClass}">${status}</td>
                </tr>
              `;
              tableBody.append(row);
            });
          } else {
            tableBody.append('<tr><td colspan="9">No records found</td></tr>');
          }

          update_pagination_info(page);
        },
        error: function () {
          alert('Failed to fetch data.');
        }
      });
    }

    function update_pagination_info(page) {
      let total_pages = Math.ceil(total_records / records_per_page);
      $('#page_info').text('Page ' + page + ' of ' + total_pages);
      $('#prev').prop('disabled', page <= 1);
      $('#next').prop('disabled', page >= total_pages);
    }

    load_data();

    $('#filter').on('click', function () {
      current_page = 1;
      load_data($('#user_id').val(), current_page);
    });

    $('#prev').on('click', function () {
      if (current_page > 1) {
        current_page--;
        load_data($('#user_id').val(), current_page);
      }
    });

    $('#next').on('click', function () {
      let total_pages = Math.ceil(total_records / records_per_page);
      if (current_page < total_pages) {
        current_page++;
        load_data($('#user_id').val(), current_page);
      }
    });

    $('#select_all').on('click', function () {
      $('.row_checkbox').prop('checked', this.checked);
    });

    // ✅ Process Selected with Manager ID Validation
    $('#processForm').on('submit', function (e) {
      e.preventDefault();

      let selected = $('.row_checkbox:checked').map(function () {
        return $(this).val();
      }).get();

      if (selected.length === 0) {
        alert('Please select at least one user.');
        return;
      }

      let managerId = $('#manager_id').val().trim();
      if (managerId === '') {
        alert('Please enter Manager ID.');
        return;
      }

      $.ajax({
        url: baseUrl + 'admin/check_manager_exists',
        method: 'POST',
        data: { manager_id: managerId },
        dataType: 'json',
        success: function (response) {
          if (response.exists) {
            $('#selected_ids').val(selected.join(','));
            $('#processForm')[0].submit(); // Submit form manually
          } else {
            alert('Manager ID not found!');
            $('#manager_id').val('');
          }
        },
        error: function () {
          alert('Error checking manager. Please try again.');
        }
      });
    });
  });
</script>
