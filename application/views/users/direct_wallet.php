<?php include('uheader.php'); ?>
<?php include('usidebar.php'); ?>
<script>
document.addEventListener("DOMContentLoaded", (function () {
  $("#title").length > 0 && $(".title").html($("#title").html());
}))
</script>

<div class="adminuiux-wrap">
  <main class="adminuiux-content has-sidebar" onclick="contentClick()">
    <div class="container mt-3" id="main-content">
      <div class="row gx-3">
        <div class="col-12 col-md-6 col-lg-12 mb-3">
          <div class="card adminuiux-card">
            <div class="card-header">
              <h3><?php echo $tag; ?></h3>
            </div>
            <div class="card-body pt-2">
              <div class="table-responsive">
                <input type="text" id="searchInputClone" class="form-control" placeholder="Search credit, debit, status, remark, or date">

                <table class="table table-bordered text-center table-striped" id="myTableClone">
                  <thead class="text-capitalize">
                    <tr>
                      <th>Sr No.</th>
                      <th>Credit</th>
                      <th>Debit</th>
                      <th>Date</th>
                      <th>Status</th>
                      <th>Remark</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
                <div id="paginationClone" class="text-center mt-3"></div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </main>
</div>
<?php include('ufooter.php'); ?>

<script>
$(document).ready(function () {
  let current_page = 1;
  const records_per_page = 100;
  const pages_per_block = 10;

  function load_data(search = '', page = 1) {
    $.ajax({
      url: ubase_Url + 'User/fetch_data_workinghh',  // Example: You can update this as per your clone controller/method
      type: 'POST',
      data: { user_id: search, page: page },
      dataType: 'json',
      success: function (data) {
        const tbody = $('#myTableClone tbody');
        tbody.empty();

        if (data.records.length > 0) {
          $.each(data.records, function (index, record) {
            const serial = ((page - 1) * records_per_page) + index + 1;
            tbody.append(`
              <tr>
                <td>${serial}</td>
                <td>${record.credit}</td>
                <td>${record.debit}</td>
                <td>${record.wdate}</td>
                <td>${record.wstatus}</td>
                <td>${record.remark}</td>
              </tr>
            `);
          });
        } else {
          tbody.append('<tr><td colspan="6">No records found</td></tr>');
        }

        render_pagination(data.total_records, page);
      },
      error: function () {
        alert('Error fetching data.');
      }
    });
  }

  function render_pagination(total, current) {
    const total_pages = Math.ceil(total / records_per_page);
    const pagination = $('#paginationClone');
    pagination.empty();

    const start = Math.floor((current - 1) / pages_per_block) * pages_per_block + 1;
    const end = Math.min(start + pages_per_block - 1, total_pages);

    if (start > 1) {
      pagination.append('<button class="btn btn-outline-dark me-1 prev-block">&laquo;</button>');
    }

    for (let i = start; i <= end; i++) {
      const active = i === current ? 'btn-dark' : 'btn-outline-secondary';
      pagination.append(`<button class="btn ${active} mx-1 page-btn" data-page="${i}">${i}</button>`);
    }

    if (end < total_pages) {
      pagination.append('<button class="btn btn-outline-dark ms-1 next-block">&raquo;</button>');
    }
  }

  $('#paginationClone').on('click', '.page-btn', function () {
    current_page = parseInt($(this).data('page'));
    load_data($('#searchInputClone').val().trim(), current_page);
  });

  $('#paginationClone').on('click', '.prev-block', function () {
    current_page = current_page - pages_per_block;
    load_data($('#searchInputClone').val().trim(), current_page);
  });

  $('#paginationClone').on('click', '.next-block', function () {
    current_page = current_page + pages_per_block;
    load_data($('#searchInputClone').val().trim(), current_page);
  });

  $('#searchInputClone').on('keyup', function () {
    current_page = 1;
    load_data($(this).val().trim(), current_page);
  });

  load_data();
});
</script>
