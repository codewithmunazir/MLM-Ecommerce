<?php include('uheader.php'); ?>

<div class="page-content">
  <div class="container-xxl">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">

            <h5 class="card-title anchor mb-1" id="overview"></h5>
            <p class="sub-header">Ads Income</p>

            <!-- Filter & Limit Controls -->
            <div class="mb-3">
              <label for="user_id">Filter by User ID:</label>
              <input type="text" id="user_id" class="form-control w-auto d-inline-block" placeholder="Enter User ID">
              <label for="rows_per_page" class="ms-2">Rows per page:</label>
              <select id="rows_per_page" class="form-select w-auto d-inline-block">
                <option value="20">20</option>
                <option value="50">50</option>
                <option value="100" selected>100</option>
                <option value="200">200</option>
              </select>
              <button id="filter" class="btn btn-primary btn-sm ms-2">Filter</button>
            </div>

            <!-- Table -->
            <div class="table-responsive">
              <table id="datatable-example" class="table table-centered table-striped">
                <thead>
                  <tr>
                    <th>Sr No.</th>
                    <!-- <th>User ID</th> -->
                    <th>Income</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Remark</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- Rows will be loaded here -->
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div id="pagination" class="mt-3">
              <button id="prev" class="btn btn-secondary btn-sm" disabled>Previous</button>
              <span id="page_info">Page 1</span>
              <button id="next" class="btn btn-secondary btn-sm">Next</button>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('ufooter.php'); ?>

<script>
  $(document).ready(function () {
    let current_page = 1;
    let total_records = 0;
    let records_per_page = parseInt($('#rows_per_page').val());

    function load_data(user_id = '', page = 1) {
      $.ajax({
        url: "<?php echo base_url('user/old_income_fetch'); ?>",
        type: "POST",
        data: {
          user_id: user_id,
          page: page,
          limit: records_per_page
        },
        dataType: "json",
        success: function (data) {
          total_records = data.total_records;
          const tbody = $('#datatable-example tbody');
          tbody.empty();

          if (data.records.length > 0) {
            $.each(data.records, function (index, record) {
              const statusText = (record.wstatus === 'A12B13') ? 'Received From Admin' : record.wstatus;
              const row = `<tr>
                  <td>${(index + 1) + ((page - 1) * records_per_page)}</td>
                 
                  <td>₹ ${record.credit}</td>
                  <td>${record.wdate}</td>
                  <td>${statusText}</td>
                  <td>${record.remark}</td>
                </tr>`;
              tbody.append(row);
            });
          } else {
            tbody.append(`<tr><td colspan="6" class="text-center">No records found</td></tr>`);
          }

          updatePagination(page);
        },
        error: function () {
          alert('Error fetching data.');
        }
      });
    }

    function updatePagination(page) {
      const total_pages = Math.ceil(total_records / records_per_page);
      $('#page_info').text(`Page ${page} of ${total_pages}`);
      $('#prev').prop('disabled', page <= 1);
      $('#next').prop('disabled', page >= total_pages);
    }

    // Initial load
    load_data();

    // Filter click
    $('#filter').click(function () {
      current_page = 1;
      records_per_page = parseInt($('#rows_per_page').val());
      const user_id = $('#user_id').val().trim();
      load_data(user_id, current_page);
    });

    // Change rows per page
    $('#rows_per_page').change(function () {
      records_per_page = parseInt($(this).val());
      current_page = 1;
      load_data($('#user_id').val().trim(), current_page);
    });

    // Pagination buttons
    $('#prev').click(function () {
      if (current_page > 1) {
        current_page--;
        load_data($('#user_id').val().trim(), current_page);
      }
    });

    $('#next').click(function () {
      const total_pages = Math.ceil(total_records / records_per_page);
      if (current_page < total_pages) {
        current_page++;
        load_data($('#user_id').val().trim(), current_page);
      }
    });
  });
</script>
