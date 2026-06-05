<?php include('header.php') ?>

    <!-- Page Header Start -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">Latest <span>Product</span></h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Product</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Blog Start -->
    <div class="page-blog">
        <div class="container">
           <div class="row">
                <?php 

                // your posts data (you can pull this from DB instead)
                $posts = [
                    [
                        'title' => 'Glass vs. Plastic Droppers Which One is Right for You?',
                        'date'  => 'May 17, 2025'
                    ],
                    [
                        'title' => 'Sustainable Beauty Why Reusable dropper are the future',
                        'date'  => 'May 20, 2025'
                    ],
                    [
                        'title' => 'Science Behind Precision Droppers and Their Benefits',
                        'date'  => 'May 23, 2025'
                    ],
                    // … add more titles/dates if you have them
                ];

                // if you only have 30 images but less/more text, you can just loop 30 times:
                for ($i = 1; $i <= 30; $i++):
                    // get title/date (fallback if no data)
                    $title = $posts[($i-1) % count($posts)]['title'] ?? "Post Title $i";
                    $date  = $posts[($i-1) % count($posts)]['date']  ?? "May ".(10+$i).", 2025";
                    // add wow-delay increments (0.2s each)
                    $delay = number_format(($i-1)*0.2, 1); 
                ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="post-item wow fadeInUp" data-wow-delay="<?= $delay ?>s">
                            <div class="post-featured-image">
                                <a href="#!" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="<?= base_url("assets/images/product/img-$i.jpg") ?>" alt="">
                                    </figure>    
                                </a>                            
                            </div>
                            <div class="post-item-body">
                                <div class="post-item-content">
                                    <h2><a href="#!"><?= $title ?></a></h2>
                                </div>
                                <div class="post-item-footer">
                                    <div class="post-meta">
                                        <ul>
                                            <li><i class="fa-solid fa-calendar-days"></i> <?= $date ?></li>
                                        </ul>                                   
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>

        </div>
    </div>
    <!-- Page Blog End -->


<?php include('footer.php') ?>