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
                  <img src="assets/images/logo-free-shop.png" alt="" class="height-80 mb-3">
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
      <main class="flex-shrink-0 pt-0 h-100">
         <div class="container-fluid">
            <div class="auth-wrapper d-flex flex-column minvheight-100">
               <header class="adminuiux-header">
                  <nav class="navbar navbar-expand-lg fixed-top">
                     <div class="container-fluid">
                        <button class="btn btn-square btn-link" onclick="goBack()"><i class="bi bi-arrow-left"></i></button>
                        <div class="ms-auto"><a href="<?php echo base_url();?>signin" class="btn btn-link">Sign in</a></div>
                     </div>
                  </nav>
               </header>
               <script>document.addEventListener("DOMContentLoaded",(function(){$("#title").length>0&&$(".title").html($("#title").html())}))</script>
               <div class="row align-items-center justify-content-center py-4 mt-auto">
                  <div class="col-11 col-sm-8 col-md-11 col-xl-11 col-xxl-10 login-box">
                     <div class="mb-4">
                        <div class="text-center">
                        <img src="<?php echo base_url(); ?>assets/images/logo-free-shop.png" alt="Logo" style="width: 150px;">
                        </div>
                        <h2 class="text-theme-accent-1 mb-0">Sorry! you have to be here</h2>
                        <h1 class="text-theme-1">Reset your password</h1>
                        <p class="text-secondary">Provide your registered email address, we will send you an email with change password link with steps.</p>
                     </div>

                     <form  action="<?php echo base_url();?>forgot-password" method="POST">
                            <span id="alertmsg"></span><?php echo form_error('sponsed_id'); ?>
                           <div class="form-floating mb-3">
                             
                              <input class="form-control" placeholder="Enter your User Id" type="text"  placeholder="User id" name="sponsed_id" id="sponsed_id" autofocus onchange="return getsponserdId();" required>
                              <label for="emailadd">User Id</label>
                              
                           </div>

                           <button type="submit" class="btn btn-lg btn-theme w-100 mb-4">Reset Now</button><br>
                     </form>
                     
                  </div>
               </div>
               <footer class="adminuiux-footer mt-auto">
                  <div class="container-fluid text-center"><span class="small">Copyright @2025 by Free Shopping ❤️</span></div>
               </footer>
               <div class="position-fixed bottom-0 end-0 m-3 z-index-5" id="fixedbuttons"><button class="btn btn-square btn-theme shadow rounded-circle" type="button" data-bs-toggle="offcanvas" data-bs-target="#theming" aria-controls="theming"><i class="bi bi-palette"></i></button><br><button class="btn btn-theme btn-square shadow mt-2 d-none rounded-circle" id="backtotop"><i class="bi bi-arrow-up"></i></button></div>
            </div>
         </div>
      </main>
      <script src="<?php echo base_url(); ?>user_assets/js/fitness/fitness-auth.js"></script>
      <script src="<?php echo base_url(); ?>user_assets/base_urll.js"></script>


       <script>
            function getsponserdId()
            {
            var delurl = ubase_Url + 'Home/pasword_details';
            var us_val = $('#sponsed_id').val();
            $.ajax({
                     url: delurl,
                     data: {id: us_val},
                     cache: false,
                    dataType: 'html',
                    type: "POST",
                    success: function(data)
                    {
                   
                        //  alert(obj.data)
               if(data==0)
            {
                  $("#alertmsg").html('<span class="text-danger">User ID Not Available</span>');
            }
            if(data != 0)
            {
                  const obj = JSON.parse(data);
                  $("#alertmsg").html('<span class="text-success">'+obj.fullname+'</span>');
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
