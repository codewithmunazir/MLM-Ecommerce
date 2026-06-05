<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
     <!-- Title Meta -->
     <meta charset="utf-8" />
     <title>Sign In </title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="description" content="A fully responsive premium admin dashboard template" />
     <!-- <meta name="author" content="Techzaa" /> -->
     <meta http-equiv="X-UA-Compatible" content="IE=edge" />

     <!-- App favicon -->
     <link rel="shortcut icon" href="<?php echo base_url();?>User_assets/assets/images/favicon.png">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">
     <!-- Vendor css (Require in all Page) -->
     <link href="<?php echo base_url();?>User_assets/assets/css/vendor.min.css" rel="stylesheet" type="text/css" />

     <!-- Icons css (Require in all Page) -->
     <link href="<?php echo base_url();?>User_assets/assets/css/icons.min.css" rel="stylesheet" type="text/css" />

     <!-- App css (Require in all Page) -->
     <link href="<?php echo base_url();?>User_assets/assets/css/app.min.css" rel="stylesheet" type="text/css" />

     <!-- Theme Config js (Require in all Page) -->
     <script src="<?php echo base_url();?>User_assets/assets/js/config.js"></script>
</head>

<body class="h-100">
     <div class="d-flex flex-column h-100 p-3">
          <div class="d-flex flex-column flex-grow-1">
               <div class="row h-100">
                    <div class="col-xxl-7">
                         <div class="row justify-content-center h-100">
                              <div class="col-lg-6 py-lg-5">
                                   <div class="d-flex flex-column h-100 justify-content-center">
                                        <div class="auth-logo mb-4">
                                             <a href="index.html" class="logo-dark">
                                                  <!-- <img src="assets/images/logo-dark.png" height="24" alt="logo dark"> -->
                                                  <img src="<?php echo base_url();?>User_assets/assets/images/dark_logo.png"  alt="logo dark">
                                             </a>

                                             <a href="index.html" class="logo-light">
                                                  <!-- <img src="assets/images/logo-light.png" height="24" alt="logo light"> -->
                                                    <img src="<?php echo base_url();?>User_assets/assets/images/dark_logo.png"  alt="logo dark">
                                             </a>
                                        </div>
                                        <?php if($msg=$this->session->flashdata('msg')) {
                $msg_class=$this->session->flashdata('msg_class');?>
                <div class="desc  m-auto mb-2 <?php echo $msg_class;?>">
                     <?= $msg; ?>
                </div>
              <?php } ?>
                                     <h2 class="fw-bold fs-24">Reset Password</h2>

                                        <p class="text-muted mt-1 mb-4">Enter your User Id  and we'll send you an email with instructions to reset your password.</p>

                                        <div>
                                              
                                             <form  class="authentication-form" action="<?php echo base_url();?>forgot-password" method="POST">
                                                  <div class="mb-3">
                                                       <label class="form-label" for="sponsed_id" >User ID  <span id="alertmsg"></span> </label>
                                                       <input class="form-control" placeholder="Enter your User Id" type="text"  placeholder="User id" name="sponsed_id" id="sponsed_id" onchange="return getsponserdId();" required>
                                                  </div>
                                                  <?php echo form_error('sponsed_id'); ?>
                                                  <div class="mb-1 text-center d-grid">
                                                       <input  class="btn btn-primary" type="submit" value="Reset Password">
                                                  </div>
                                             </form>
                                        </div>

                                        <p class="mt-5 text-danger text-center">Back to<a href="<?php echo base_url();?>signin" class="text-dark fw-bold ms-1">Sign In</a></p>
                                     
                                   </div>
                              </div>
                         </div>
                    </div>

                    <div class="col-xxl-5 d-none d-xxl-flex">
                         <div class="card h-100 mb-0 overflow-hidden">
                              <div class="d-flex flex-column h-100">
                                   <img src="<?php echo base_url();?>User_assets/assets/images/small/img-10.jpg" alt="" class="w-100 h-100">
                              </div>
                         </div>
                    </div>
               </div>
          </div>
     </div>

     <!-- Vendor Javascript (Require in all Page) -->
     <script src="<?php echo base_url();?>User_assets/assets/js/vendor.js"></script>

     <!-- App Javascript (Require in all Page) -->
     <script src="<?php echo base_url();?>User_assets/assets/js/app.js"></script>
       <!-- Bootstrap 4 and jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.5/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script>
function getsponserdId()
{
  var delurl = "https://staging.vanjioads.in//Home/pasword_details";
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
          
//             //
            
// "id":"1","user_id":"Masterbot","sponserd_id":"0","email":"infomaster@email.com","mobile":"0000123212","fullname":"Admin","topupdate":"2024-10-05 13:23:22","topup_amt":"0.00","password":"ajsdbvv323@!#$","isactive":"1","register_date":"2024-10-05 13:23:22","txn_password":"123456","isvalid":"0","topupby":"","pack_id":"0","packnm
//             //
            
    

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