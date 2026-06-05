  <footer class="adminuiux-mobile-footer hide-on-scrolldown style-1">
         <div class="container">
            <ul class="nav nav-pills nav-justified">
               <li class="nav-item"><a class="nav-link" href="<?php echo base_url();?>dashboard"><span><i class="nav-icon bi bi-columns-gap"></i> <span class="nav-text">Home</span></span></a></li>
               <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url(); ?>funds-request">
                     <span>
                       <i class="bi bi-wallet2"></i>
                        <span class="nav-text">Deposit</span>
                     </span>
                  </a>
               </li>
               <li class="nav-item">
                  <a href="<?php echo base_url(); ?>withdrawal" class="nav-link">
                     <span>
                       <i class="bi bi-bank"></i>
                        <span class="nav-text">withdrawal</span>
                     </span>
                  </a>
               </li>
					 <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url();?>profile">
                     <span>
                        <figure class="avatar avatar-20 rounded-circle coverimg align-middle mb-2"><img src="<?php echo base_url(); ?>user_assets/img/fitness/image-6.jpg" alt=""></figure>
                        <br><span class="nav-text">Profile</span>
                     </span>
                  </a>
               </li>
               <!-- <li class="nav-item" onclick="initSidebar()">
                  <a class="nav-link" href="#"><span><i class="nav-icon bi bi-three-dots"></i> 
                  <span class="nav-text">More</span></span></a>
               </li> -->
            </ul>
         </div>
      </footer>
      <!-- <div class="offcanvas offcanvas-end shadow border-0 maxwidth-300" tabindex="-1" id="theming" data-bs-scroll="true" data-bs-backdrop="false" aria-labelledby="theminglabel">
         <div class="offcanvas-header border-bottom">
            <div>
               <h5 class="offcanvas-title" id="theminglabel">Personalize</h5>
               <p class="text-secondary small">Make it more like your own</p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
         </div>
         <div class="offcanvas-body">
            <h6 class="offcanvas-title">Colors</h6>
            <p class="text-secondary small mb-4">Change colors of templates</p>
            <div class="row gx-3 mb-3 theme-select">
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title=""><span class="avatar avatar-40 rounded-circle mb-2 bg-default"><i class="bi bi-arrow-clockwise"></i></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-blue"><span class="avatar avatar-40 rounded-circle mb-2 bg-blue"></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-indigo"><span class="avatar avatar-40 rounded-circle mb-2 bg-indigo"></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-purple"><span class="avatar avatar-40 rounded-circle mb-2 bg-purple"></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-pink"><span class="avatar avatar-40 rounded-circle mb-2 bg-pink"></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-red"><span class="avatar avatar-40 rounded-circle mb-2 bg-red"></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-orange"><span class="avatar avatar-40 rounded-circle mb-2 bg-orange"></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-yellow"><span class="avatar avatar-40 rounded-circle mb-2 bg-yellow"></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-green"><span class="avatar avatar-40 rounded-circle mb-2 bg-green"></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-teal"><span class="avatar avatar-40 rounded-circle mb-2 bg-teal"></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-cyan"><span class="avatar avatar-40 rounded-circle mb-2 bg-cyan"></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-grey"><span class="avatar avatar-40 rounded-circle mb-2 bg-grey"></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-brown"><span class="avatar avatar-40 rounded-circle mb-2 bg-brown"></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-chocolate"><span class="avatar avatar-40 rounded-circle mb-2 bg-chocolate"></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="theme-black"><span class="avatar avatar-40 rounded-circle mb-2 bg-dark"></span></div>
               </div>
            </div>
            <h6 class="offcanvas-title">Backgrounds</h6>
            <p class="text-secondary small mb-4">Change color for background</p>
            <div class="row gx-3 mb-3 theme-background">
               <div class="col-auto">
                  <div class="gradient-box text-center mb-2" data-title="bg-default"><span class="avatar avatar-40 rounded-circle mb-2 bg-default"><i class="bi bi-arrow-clockwise"></i></span></div>
               </div>
               <div class="col-auto">
                  <div class="gradient-box text-center mb-2" data-title="bg-white"><span class="avatar avatar-40 rounded-circle mb-2 bg-white"></span></div>
               </div>
               <div class="col-auto">
                  <div class="gradient-box text-center mb-2" data-title="bg-r-gradient"><span class="avatar avatar-40 rounded-circle mb-2 bg-r-gradient"></span></div>
               </div>
               <div class="col-auto">
                  <div class="gradient-box text-center mb-2" data-title="bg-gradient-1"><span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-1"></span></div>
               </div>
               <div class="col-auto">
                  <div class="gradient-box text-center mb-2" data-title="bg-gradient-2"><span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-2"></span></div>
               </div>
               <div class="col-auto">
                  <div class="gradient-box text-center mb-2" data-title="bg-gradient-3"><span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-3"></span></div>
               </div>
               <div class="col-auto">
                  <div class="gradient-box text-center mb-2" data-title="bg-gradient-4"><span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-4"></span></div>
               </div>
               <div class="col-auto">
                  <div class="gradient-box text-center mb-2" data-title="bg-gradient-5"><span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-5"></span></div>
               </div>
               <div class="col-auto">
                  <div class="gradient-box text-center mb-2" data-title="bg-gradient-6"><span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-6"></span></div>
               </div>
               <div class="col-auto">
                  <div class="gradient-box text-center mb-2" data-title="bg-gradient-7"><span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-7"></span></div>
               </div>
               <div class="col-auto">
                  <div class="gradient-box text-center mb-2" data-title="bg-gradient-8"><span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-8"></span></div>
               </div>
               <div class="col-auto">
                  <div class="gradient-box text-center mb-2" data-title="bg-gradient-9"><span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-9"></span></div>
               </div>
               <div class="col-auto">
                  <div class="gradient-box text-center mb-2" data-title="bg-gradient-10"><span class="avatar avatar-40 rounded-circle mb-2 bg-gradient-10"></span></div>
               </div>
            </div>
            <h6 class="offcanvas-title">Sidebar Layout</h6>
            <p class="text-secondary small mb-4">Change sidebar layout style</p>
            <div class="row gx-3 mb-3 sidebar-layout">
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="adminuiux-sidebar-standard" data-bs-toggle="tooltip" title="None"><span class="avatar avatar-40 rounded-circle mb-2 bg-default"><i class="bi bi-arrow-clockwise"></i></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="adminuiux-sidebar-iconic" data-bs-toggle="tooltip" title="Iconic"><span class="avatar avatar-40 rounded-circle mb-2 bg-default"><i class="bi bi-bezier h4"></i></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="adminuiux-sidebar-boxed" data-bs-toggle="tooltip" title="Boxed"><span class="avatar avatar-40 rounded-circle mb-2 bg-default"><i class="bi bi-box h5"></i></span></div>
               </div>
               <div class="col-auto">
                  <div class="select-box text-center mb-2" data-title="adminuiux-sidebar-boxed adminuiux-sidebar-iconic" data-bs-toggle="tooltip" title="Iconic+Boxed"><span class="avatar avatar-40 rounded-circle mb-2 bg-default"><i class="bi bi-bounding-box h5"></i></span></div>
               </div>
            </div>
            <div class="text-center mb-3"><a href="#" class="btn btn-sm btn-outline-theme">More options <i class="bi bi-arrow-right-short"></i></a></div>
         </div>
      </div> -->
      <footer class="adminuiux-footer has-adminuiux-sidebar mt-auto">
         <div class="container-fluid text-center"><span class="small">❤️ Copyright &copy; 2025 by Free Shopping ❤️</span></div>
      </footer>
      <div class="position-fixed bottom-0 end-0 m-3 z-index-5" id="fixedbuttons">
         <!-- <button class="btn btn-square btn-theme shadow rounded-circle" type="button" data-bs-toggle="offcanvas" data-bs-target="#theming" aria-controls="theming"><i class="bi bi-palette"></i></button>
         <br> -->
         <button class="btn btn-theme btn-square shadow mt-2 d-none rounded-circle" id="backtotop">
            <i class="bi bi-arrow-up"></i>
         </button>
         
      </div>
      <!-- <div class="modal adminuiux-modal fade" id="addreminder" tabindex="-1" aria-labelledby="addremindermodalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <div class="modal-header">
                  <p class="modal-title h5" id="addremindermodalLabel">Add Reminder</p>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  <div class="form-floating mb-3"><input type="email" class="form-control" id="subject" placeholder="Enter Subject"> <label for="subject">Subject</label></div>
                  <div class="form-floating"><textarea class="form-control" id="description" rows="3" placeholder="Description"></textarea> <label for="description">Description</label></div>
               </div>
               <div class="modal-footer justify-content-between"><button type="button" class="btn btn-theme">Add</button> <button type="button" class="btn btn-link theme-red" data-bs-dismiss="modal">Cancel</button></div>
            </div>
         </div>
      </div> -->
      <script src="<?php echo base_url(); ?>user_assets/js/fitness/fitness-dashboard.js"></script>

      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
		<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>




      <script src="<?php echo base_url();?>user_assets/base_urll.js"></script>

		<script>
			$(document).ready(function() {
				$('#example').DataTable({
						"paging": true,
						"searching": true,
						"ordering": true,
						"info": true
				});
			});
		</script>

      <script>
  function confirmLogout() {
    return confirm("Are you sure you want to logout?");
  }
</script>

		<script type="text/javascript">
			function togglePassword(passwordFieldId, eyeIcon) {
				const passwordField = document.getElementById(passwordFieldId);
				const icon = eyeIcon.querySelector('i');

				if (passwordField.type === "password") {
					passwordField.type = "text";
					icon.classList.remove("bi-eye");
					icon.classList.add("bi-eye-slash");
				} else {
					passwordField.type = "password";
					icon.classList.remove("bi-eye-slash");
					icon.classList.add("bi-eye");
				}
			}
		</script>

          <script>
function getsponserdId()
{

var us_val = $('#sponsed_id').val();
$.ajax({
                url: ubase_Url+'Home/getspornserd',
                data: {id: us_val},
                cache: false,
                dataType: 'html',
                type: "POST",
                success: function(data)
                {
                    //alert(data);
          if(data==0)
        {
            $("#alertmsg").html('<span class="text-danger">User ID Not Available</span>');
            $("#sponsed_id").val('');
            
    

        }
        if(data != 0)
        {
            $("#alertmsg").html('<span class="text-success">'+data+'</span>');
          
          $("#sponsed_id").val(us_val);
         
          
        }
        
        
     },
      error: function (jqXHR, textStatus, errorThrown)
      {
      alert('ajaxError get data from ajax');
      }

      });

    }

    </script>
   </body>
</html>
