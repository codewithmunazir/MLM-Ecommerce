<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo $title;?></title>
    <!-- favicon -->
    <link rel=icon href=favicon.png sizes="20x20" type="image/png">
    <!-- animate -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/animate.css">
    <!-- bootstrap -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
    <!-- magnific popup -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/magnific-popup.css">
    <!-- owl carousel -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/owl.carousel.min.css">
    <!-- fontawesome -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/font-awesome.min.css">
    <!-- flaticon -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/flaticon.css">
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/style.css">
    <!-- responsive Stylesheet -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/responsive.css">

</head>

<body>
    <!-- //. search Popup -->
    <div class="body-overlay" id="body-overlay"></div>
    <div class="search-popup" id="search-popup">
        <form action="index.html" class="search-form">
            <div class="form-group">
                <input type="text" class="form-control" placeholder="Search.....">
            </div>
            <button class="close-btn border-none"><i class="fas fa-times"></i></button>
        </form>
    </div>
    <div class="header">
        <!-- support bar area end -->
        <nav class="navbar nav-custom navbar-expand-lg">
            <div class="container nav-custom-container">
                <div class="responsive-mobile-menu">
                    <div class="logo-wrapper">
                        <a href="<?php echo base_url();?>" class="logo">
                            <img class="def" src="<?php echo base_url();?>assets/img/logo.png" alt="">
                            <!--<img class="alt" src="<?php echo base_url();?>assets/img/logo-alt.png" alt="ghghjg">-->
                        </a>
                    </div>
                    <button class="navbar-toggler cross-menu" type="button" data-toggle="collapse" data-target="#bizcoxx_main_menu" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="cross-menu-wrapper">
                            <span class="bar1"></span>
                            <span class="bar2"></span>
                            <span class="bar3"></span>
                        </span>
                    </button>
                </div>
                <div class="collapse navbar-collapse" id="bizcoxx_main_menu">
                    <ul class="nav-custom-menu navbar-nav">
                        <li class="current-menu-item">
                            <a href="<?php echo base_url();?>">Home</a>
                        </li>
                        <li class="menu-item-has-children">
                            <a href="#">Pages</a>
                            <ul class="sub-menu">
                                <li><a href="<?php echo base_url();?>about-us">About</a></li>
                                <li><a href="<?php echo base_url();?>service-details">Service Single</a></li>
                                <li><a href="<?php echo base_url();?>contact">Contact</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="<?php echo base_url();?>services">Services</a>
                        </li>
                        <li><a href="<?php echo base_url();?>assets/Vanjio Marketing.pdf" target="_blank">Business Plan</a></li>
                        <li><a href="<?php echo base_url();?>blog-details">Blog</a></li>
                         <li><a href="<?php echo base_url();?>signin">SignIn</a></li>
                        <li><a href="<?php echo base_url();?>signup/fresh">Signup</a></li>

                    </ul>
                </div>
                <div class="nav-right-content">
                    
                    <!-- <div class="btn-wrapper">
                        <a href="<?php //echo base_url();?>signin" class="boxed-btn blank">Sign-In</a>
                    </div> -->
                     <div class="btn-wrapper">
                        <a href="<?php echo base_url();?>signup/fresh" class="boxed-btn blank">Sign-Up</a>
                    </div>
                </div>
            </div>
        </nav>
        <!-- navbar area end -->
    </div>