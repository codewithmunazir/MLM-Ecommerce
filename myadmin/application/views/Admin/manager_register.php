<?php include('admin_header.php'); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Info boxes -->
                 <div class="row">
              
                      <div class="col-lg-12 col-12">
                              <div class="card" style="background-color:#f7f9fc">
                                    <div class="card-header">
                                     <h1>Manager Register</h1>
                                              <div class="mt-3 mb-3">
                                                               <?php  if($smsg=$this->session->flashdata('success')) {
                                                          $smsg_class=$this->session->flashdata('msg_class');?>
                                                          <div class="input-group mb-3 alert <?php echo $smsg_class;?>">
                                                               <?= $smsg; ?>
                                                          </div>
                                                        <?php } ?>
                                              </div>
                                    </div>
                                    <form role="form" action="<?php echo base_url();?>salles-manager" method="POST" style="background-color: #fef6f0;">
                                          <div class="card-body">
                                                  <div class="form-group">

                                                        <label for="sponserd_id">User Id</label>
                                                        <input type="text" name="sponserd_id" class="form-control" placeholder="Create Id  " id="sponserd_id" >
                                                         <?php echo form_error('sponserd_id'); ?>
                                                  </div>
                                                  <div class="form-group">
                                                      <label for="fullname">Name</label>
                                                     <input type="password" class="form-control" name="name" placeholder="Enter Your Name">
                                                      <?php echo form_error('name'); ?>
                                                  </div>
                                                  <div class="form-group">
                                                    <label for="exampleInputEmail1">Email address</label>
                                                    <input type="email" class="form-control" name="email" id="exampleInputEmail1" placeholder="Enter email">
                                                     <?php echo form_error('email'); ?>
                                                  </div>
                                                  <div class="form-group">
                                                    <label for="mobile">Mobile No</label>
                                                    <input type="number" class="form-control" id="mobile" placeholder="Enter Mobile " name="mobile">
                                                     <?php echo form_error('mobile'); ?>
                                                  </div>
                                          </div>
                                      <div class="card-footer">
                                        <input type="submit" class="btn btn-primary" value="Submit" >
                                      </div>
                                  </form>
                              </div>
                      </div>
                

                <div class="col-lg-12 col-12">
                    <label for="user_id">Filter by :</label>
                    <input type="text" id="user_id" placeholder="Enter User ID">
                    <button id="filter">Filter</button>
                    <table class="table table-dark" id="recordsTable">
                        <thead>
                            <tr>
                            
                                <th scope="col">Id</th>
                                <th scope="col">Manager Id</th>
                                <th scope="col">Name</th>
                                <th scope="col">Mobile</th>
                                <th scope="col">Email</th>
                                <th scope="col">Date</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>

                    <div id="pagination">
                        <button id="prev" disabled>Previous</button>
                        <span id="page_info">Page 1</span>
                        <button id="next">Next</button>
                    </div>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!--/. container-fluid -->
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->

<!-- Main Footer -->
<footer class="main-footer">
    <strong>Copyright &copy; 2024 <a href="">Me</a>.</strong> All rights reserved.
    <div class="float-right d-none d-sm-inline-block"><b></b></div>
</footer>

</div><!-- ./wrapper -->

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

<script type="text/javascript">
    $(document).ready(function() {
        let current_page = 1;
        let total_records = 0;
        const records_per_page = 20;
        let unique_id = 'page_' + Math.random().toString(36).substr(2, 9);  // Generate a unique ID for the pagination

        // Function to load data with or without filter and paginate
        function load_data(user_id = '', page = 1) {
            $.ajax({
                url: base_Url + 'Admin/fetch_data_managerlist',
                type: "POST",
                data: { user_id: user_id, page: page },
                dataType: "json",
                success: function(data) {
                    const tableBody = $('#recordsTable tbody');
                    tableBody.empty(); // Clear the table before adding new rows

                    total_records = data.total_records;

                    if (data.records.length > 0) {
                        data.records.forEach(function(record) {
                            const row = `<tr>
                                            <td>${record.id}</td>
                                            <td>${record.manager_id} </td>
                                            <td>${record.Name}</td>
                                            <td>${record.Mobile} </td>        
                                            <td>${record.email}</td>
                                            <td>${record.create_at}</td>

                                          </tr>`;
                            tableBody.append(row);
                        });
                    } else {
                        tableBody.append('<tr><td colspan="3">No records found</td></tr>');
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
            const total_pages = Math.ceil(total_records / records_per_page);
            $('#page_info').text(`Page ${page} of ${total_pages}`);

            // Enable/disable pagination buttons based on the current page
            $('#prev').prop('disabled', page <= 1);
            $('#next').prop('disabled', page >= total_pages);
        }

        // Load all data when the page loads
        load_data();

        // Filter data when the filter button is clicked
        $('#filter').on('click', function() {
            const user_id = $('#user_id').val();
            current_page = 1; // Reset to page 1 when filtering
            load_data(user_id, current_page);
        });

        // Pagination buttons
        $('#prev').on('click', function() {
            if (current_page > 1) {
                current_page--;
                const user_id = $('#user_id').val();
                load_data(user_id, current_page);
            }
        });

        $('#next').on('click', function() {
            const total_pages = Math.ceil(total_records / records_per_page);
            if (current_page < total_pages) {
                current_page++;
                const user_id = $('#user_id').val();
                load_data(user_id, current_page);
            }
        });
    });
</script>
<script type="text/javascript">
 
  // Attach event listener on form submission
  document.querySelector('form').addEventListener('submit', function (e) {
    const input = document.getElementById('sponserd_id');
    const prefix = "VMKM";
    if (!input.value.startsWith(prefix)) {
      input.value = prefix + input.value;
    }
  });
</script>
</body>
</html>
