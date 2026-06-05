<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
      <meta name="application-name" content="Free Shopping Life">
      <meta name="apple-mobile-web-app-title" content="Free Shopping Life">
      <meta name="apple-mobile-web-app-capable" content="yes">
      <meta name="mobile-web-app-capable" content="yes">
      <meta name="apple-mobile-web-app-status-bar-style" content="white">
      <link rel="apple-touch-icon" href="<?php echo base_url(); ?>assets/images/logo-free-shop.png">
      <meta http-equiv="x-ua-compatible" content="ie=edge">
      <title>Free Shopping Life - <?php echo $title; ?></title>
      <meta name="description" content="Free Shopping Life">
      <link rel="icon" type="image/png" href="<?php echo base_url(); ?>assets/images/logo-free-shop.png">
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
      <link href="<?php echo base_url(); ?>user_assets/css2-1?family=Open+Sans:wght@300..800&family=SUSE:wght@100..800&display=swap" rel="stylesheet">
      <style>:root{--adminuiux-content-font:"Open Sans",sans-serif;--adminuiux-content-font-weight:400;--adminuiux-title-font:"SUSE",sans-serif;--adminuiux-title-font-weight:600}</style>
      <script defer="defer" src="<?php echo base_url(); ?>user_assets/js/app.js?fab783f777a9313468de"></script>
      <link href="<?php echo base_url(); ?>user_assets/css/app.css?fab783f777a9313468de" rel="stylesheet">
   </head>
   <body class="main-bg main-bg-opac roundedui adminuiux-header-standard adminuiux-sidebar-standard theme-orange adminuiux-header-transparent adminuiux-sidebar-fill-theme bg-white scrollup" data-theme="theme-orange" data-sidebarfill="adminuiux-sidebar-fill-theme" data-bs-spy="scroll" data-bs-target="#list-example" data-bs-smooth-scroll="true" tabindex="0" data-sidebarlayout="adminuiux-sidebar-standard" data-headerlayout="adminuiux-header-standard" data-headerfill="adminuiux-header-transparent">
      <div class="pageloader">
         <div class="container h-100">
            <div class="row justify-content-center align-items-center text-center h-100 pb-ios">
               <div class="col-12 mb-auto pt-4"></div>
               <div class="col-auto">
                  <img src="<?php echo base_url(); ?>assets/images/logo-free-shop.png" alt="" class="height-80 mb-3">
                  <p class="h2 mb-0 text-theme-accent-1">Free Shopping</p>
                  <p class="display-3 text-theme-1 fw-bold mb-4">Life</p>
                  <div class="loader3 mb-2 mx-auto"></div>
               </div>
               <div class="col-12 mt-auto pb-4">
                  <p class="small text-secondary">Please wait we are preparing awesome things...</p>
               </div>
            </div>
         </div>
      </div>
      <main class="adminuiux-content container-fluid vh-100">
         <div class="auth-wrapper d-flex flex-column h-100">
            <header class="adminuiux-header">
               <nav class="navbar navbar-expand-lg fixed-top">
                  <div class="container-fluid">
                     <button class="btn btn-square btn-link" onclick="goBack()"><i class="bi bi-arrow-left"></i></button>
                     <div class="ms-auto"><a href="<?php echo base_url();?>signin" class="btn btn-link">Sign in</a></div>
                  </div>
               </nav>
            </header>
            <script>document.addEventListener("DOMContentLoaded",(function(){$("#title").length>0&&$(".title").html($("#title").html())}))</script>
            <div id="title" class="d-none"></div>
            <div class="row gx-3 align-items-center justify-content-center py-4 mt-auto">
               <div class="col-11 col-sm-8 col-md-11 col-xl-11 col-xxl-10 login-box">
                  <div class="mb-4">
                     <div class="text-center">
                        <img src="<?php echo base_url(); ?>assets/images/logo-free-shop.png" alt="Logo" style="width: 150px;">
                        </div>
                     <h2 class="text-theme-accent-1 mb-0">Welcome to Free Shopping</h2>
                     <h1 class="fw-bold text-theme-1">Sign up now!</h1>
                  </div>
				  <form id="user-form" action="<?php echo base_url();?>signup/fresh" method="POST" class="sign-up">
					<span id="alertmsg"></span> <?php echo form_error('sponsed_id'); ?>
						<div class="form-floating mb-3">
                        <input  type="text"  placeholder="sponsored id" name="sponsed_id" class="form-control" value="<?php echo $refral;?>" id="sponsed_id" onchange="return getsponserdId();" >
                       
							<label for="namef">Sponsored Id</label>
						</div>


                  <?php echo form_error('position'); ?>  
                  <div class="form-floating mb-3">
							
                     <select name="position" required class="form-control" id="Position">
                        <option value="left">Left</option>
                        <option value="right">Right</option>
                     </select>
                   
							<label for="namef">Position</label>
						</div>

                     <?php echo form_error('fullname'); ?>
						<div class="form-floating mb-3">
							<?php echo form_input(['type'=>'text','id'=>'last-name', 'class'=>'form-control', 'name'=>'fullname','placeholder'=>'Enter your fullname', 'value'=>set_value('fullname')]);?>
							<label for="fullname">Full Name</label>
						</div>

                  	<?php echo form_error('email'); ?>
						<div class="form-floating mb-3">
							<?php echo form_input(['type'=>'email','id'=>'email', 'class'=>'form-control', 'name'=>'email','placeholder'=>'Enter your email ( valid for OTP)', 'value'=>set_value('email')]);?>
							<label for="email">Enter your email ( valid for OTP)</label>
						</div>
						<!-- <div class="row gx-3">
							<div class="col">
								<div class="form-floating mb-3">
									<input class="form-control" id="namef" placeholder="Enter first name" value="Max" autofocus="">
									 <label for="namef">First Name</label>
								</div>
							</div>
							<div class="col">
								<div class="form-floating mb-3">
									<input class="form-control" id="namel" placeholder="Enter last name" value="Doe"> 
									<label for="namel">Last Name</label>
								</div>
							</div>
						</div> -->
						<!-- <div class="form-floating mb-3">
							<input type="email" class="form-control" id="emailadd" placeholder="Enter email address" value="info@adminuiux"> 
							<label for="emailadd">Email Address</label>
						</div> -->

                  <?php echo form_error('mobile'); ?> <?php echo form_error('countryName'); ?>
						<div class="input-group mb-3">
							<div class="form-floating maxwidth-100">
								<select class="form-select" id="code" aria-label="Country code">
								<option value="1">+1</option>
								<option selected="selected">+44</option>
								<option value="3">+66</option>
								<option value="2">+91</option>
								</select>
								<label for="code">Code</label>
							</div>
							<div class="form-floating">
								<?php echo form_input(['type'=>'tel','id'=>'mobile', 'class'=>'form-control', 'name'=>'mobile','placeholder'=>'Enter your mobile', 'value'=>set_value('mobile')]);?>
                    
								<label for="mobile">Phone Number</label>
							</div>
						</div>
						<div class="position-relative">
							<div class="form-floating mb-3">
								<?php echo form_input(['type'=>'password','id'=>'password', 'class'=>'form-control', 'name'=>'password','placeholder'=>'Enter password', 'value'=>set_value('password')]);?>
                      			<?php echo form_error('password'); ?>
								<label for="password">Password</label>
							</div>
							<span class="btn btn-square btn-link text-theme-1 position-absolute end-0 top-0 mt-2 me-2" onclick="togglePassword('password', this)"><i class="bi bi-eye"></i></span>
						</div>
						<div class="feedback mb-3">
							<div class="row">
								<div class="col">
								<div class="check-strength" id="checksterngthdisplay">
									<div></div>
									<div></div>
									<div></div>
									<div></div>
									<div></div>
									<div></div>
								</div>
								</div>
								<div class="col-auto"><span class="small" id="textpassword"></span> <i class="bi bi-info-circle text-theme ms-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Password should contain atleast 1 capital, 1 alphanumeric & min. 8 characters"></i></div>
							</div>
						</div>
						<div class="position-relative">
							<div class="form-floating mb-3">
								 <?php echo form_input(['type'=>'password','id'=>'account-cpass', 'class'=>'form-control', 'name'=>'txn_password','placeholder'=>'Enter tnx password', 'value'=>set_value('txn_password')]);?>

								<?php echo form_error('txn_password'); ?>
								<label for="account-cpass">Transection Password</label>
							</div>
							<span class="btn btn-square btn-link text-theme-1 position-absolute end-0 top-0 mt-2 me-2" onclick="togglePassword('account-cpass', this)"><i class="bi bi-eye"></i></span>
						</div>
						<input type="submit"  class="btn btn-lg btn-theme w-100 mb-4" value="Sign up" >
					</form>
               </div>
            </div>
            <footer class="adminuiux-footer mt-auto">
               <div class="container-fluid text-center"><span class="small">Copyright @2025 by Free Shopping Life ❤️</span></div>
            </footer>
            <div class="position-fixed bottom-0 end-0 m-3 z-index-5" id="fixedbuttons"><button class="btn btn-square btn-theme shadow rounded-circle" type="button" data-bs-toggle="offcanvas" data-bs-target="#theming" aria-controls="theming"><i class="bi bi-palette"></i></button><br><button class="btn btn-theme btn-square shadow mt-2 d-none rounded-circle" id="backtotop"><i class="bi bi-arrow-up"></i></button></div>
            <div class="offcanvas offcanvas-end shadow border-0 maxwidth-300" tabindex="-1" id="theming" data-bs-scroll="true" data-bs-backdrop="false" aria-labelledby="theminglabel">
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
            </div>
         </div>
      </main>
      <script src="<?php echo base_url(); ?>user_assets/js/fitness/fitness-auth.js"></script>
      <script src="<?php echo base_url(); ?>user_assets/base_urll.js"></script>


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


		function getsponserdId()
		{
			var delurl = ubase_Url + 'Home/getspornserd';
			var us_val = $('#sponsed_id').val();
			$.ajax({
				url: delurl,
				data: {id: us_val},
				cache: false,
				dataType: 'html',
				type: "POST",
				success: function(data)
				{
				// alert(data);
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
