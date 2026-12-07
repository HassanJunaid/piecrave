<?php get_header(); ?>
  <!-- Page Breadcrumb Start -->
    <div style="--image-url: url(<?php echo get_the_post_thumbnail_url(); ?>)" class="container-fluid page-header py-6 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center pt-5 pb-3">
            <h1 class="display-4 text-white animated slideInDown mb-3">About Us</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="<?php echo get_site_url(); ?>">Home</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">About</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Breadcrumb End -->

  <!-- About Start -->
    <div class="container-xxl py-2">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="h-100">
                        <h1 class="display-6 mb-4 text-center"><?php echo get_field('heading'); ?></h1>
                        <div>
                            <?php echo get_the_content(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

<?php get_footer(); ?>