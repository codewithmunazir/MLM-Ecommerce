<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="apple-mobile-web-app-status-bar-style" content="white">
      <meta http-equiv="x-ua-compatible" content="ie=edge">
      <title>New World Creation - <?php echo $title; ?></title>
      <link rel="icon" type="image/png" href="<?php echo base_url(); ?>user_assets/img/favicon.png">
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="<?php echo base_url(); ?>user_assets/css2-1?family=Open+Sans:wght@300..800&family=SUSE:wght@100..800&display=swap" rel="stylesheet">
      <link href="<?php echo base_url(); ?>user_assets/css/app.css?fab783f777a9313468de" rel="stylesheet">
      <style>
         :root {
            --adminuiux-content-font: "Open Sans", sans-serif;
            --adminuiux-content-font-weight: 400;
            --adminuiux-title-font: "SUSE", sans-serif;
            --adminuiux-title-font-weight: 600;
         }
       
         @media (max-width: 576px) {
            .login-box {
               padding: 1rem !important;
            }
         }
      </style>
      <script defer src="<?php echo base_url(); ?>user_assets/js/app.js?fab783f777a9313468de"></script>
   </head>
   <body class="main-bg main-bg-opac roundedui adminuiux-header-standard adminuiux-sidebar-standard theme-orange adminuiux-header-transparent adminuiux-sidebar-fill-theme bg-white scrollup"
         data-theme="theme-orange"
         data-sidebarfill="adminuiux-sidebar-fill-theme"
         data-bs-spy="scroll"
         data-bs-target="#list-example"
         data-bs-smooth-scroll="true"
         tabindex="0"
         data-sidebarlayout="adminuiux-sidebar-standard"
         data-headerlayout="adminuiux-header-standard"
         data-headerfill="adminuiux-header-transparent">
      <main class="flex-shrink-0 pt-0 position-relative min-vh-100 d-flex flex-column">
         <div class="container-fluid z-index-1 position-relative flex-grow-1">
            <div class="auth-wrapper d-flex flex-column min-vh-100 justify-content-center align-items-center px-2">
               <div class="card w-100 login-box" style="max-width: 600px;">
                  <div class="card-body text-center">
                     <div class="mb-4">
                        <img src="<?php echo base_url(); ?>assets/images/logo-free-shop.png" class="mb-3 img-fluid" alt="" style="width:150px;">
                        <h2 class="text-theme-accent-1 mb-0">Welcome to</h2>
                        <h1 class="fw-bold text-theme-1">Free <b>Shopping</b></h1>
                     </div>

                     <?php $user = getUserDetailsById($id); ?>
                     <h4>Registration Completed Successfully!</h4>
                     <h5 class="mb-3">Your Registration Details</h5>
                     <div class="row rrow g-2 text-start">
                        <div class="d-flex justify-content-between">
                           <div><strong>User ID</strong></div>
                           <div><?php echo $user->user_id; ?></div>
                        </div>
                        <div class="d-flex justify-content-between">
                           <div><strong>User Name</strong></div>
                           <div><?php echo $user->fullname; ?></div>
                        </div>
                        <div class="d-flex justify-content-between">
                           <div><strong>Password</strong></div>
                           <div><?php echo $user->password; ?></div>
                        </div>
                        <div class="d-flex justify-content-between">
                           <div><strong>Transaction Password</strong></div>
                           <div><?php echo $user->txn_password; ?></div>
                        </div>
                        <div class="d-flex justify-content-between">
                           <div><strong>Mobile</strong></div>
                           <div><?php echo $user->mobile; ?></div>
                        </div>
                        <div class="d-flex justify-content-between">
                           <div><strong>Email</strong></div>
                           <div><?php echo $user->email; ?></div>
                        </div>
                        <div class="d-flex justify-content-between">
                           <div><strong>DOJ</strong></div>
                           <div><?php echo $user->register_date; ?></div>
                        </div>
                     </div>

                     <div class="mt-4 d-flex flex-column flex-sm-row justify-content-center gap-2">
                        <form action="<?php echo base_url(); ?>signin" method="POST" class="d-flex flex-column flex-sm-row gap-2">
                           <input type="hidden" name="user_id" value="<?php echo $user->user_id; ?>">
                           <input type="hidden" name="password" value="<?php echo $user->password; ?>">
                           <a href="<?php echo base_url(); ?>" class="btn btn-outline-primary w-100">Home</a>
                           <input type="submit" class="btn btn-primary w-100" style="border-radius: 12px;" value="Go To Dashboard">
                        </form>
                     </div>
                  </div>
               </div>
            </div>

            <footer class="adminuiux-footer text-center py-3">
               <div class="container-fluid small">Copyright ©2025 Free Shopping ❤️</div>
            </footer>

            <div class="position-fixed bottom-0 end-0 m-3 z-index-5" id="fixedbuttons">
               <button class="btn btn-square btn-theme shadow rounded-circle" type="button" data-bs-toggle="offcanvas" data-bs-target="#theming" aria-controls="theming">
                  <i class="bi bi-palette"></i>
               </button><br>
               <button class="btn btn-theme btn-square shadow mt-2 d-none rounded-circle" id="backtotop">
                  <i class="bi bi-arrow-up"></i>
               </button>
            </div>
         </div>
      </main>
      <script src="<?php echo base_url(); ?>user_assets/js/fitness/fitness-auth.js"></script>
   </body>
</html>
