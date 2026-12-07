<?php get_header(); ?>

<!-- Page Breadcrumb Start -->
<div style="--image-url: url(<?php echo get_the_post_thumbnail_url(); ?>)" class="container-fluid page-header py-6 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center pt-5 pb-3">
        <h1 class="display-4 text-white animated slideInDown mb-3">Products</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a class="text-white" href="<?php echo get_site_url(); ?>">Home</a></li>
                <li class="breadcrumb-item text-primary active" aria-current="page">Products</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Breadcrumb End -->

<!-- Product Start -->
<div class="container-xxl bg-light my-6 py-2 pt-0">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
            <h1 class="display-6 mb-4"><?php echo get_field('heading'); ?></h1>
        </div>
        <div class="row g-4">
            <?php 
             $query = new WP_Query(array(
            'post_type' => 'product',
            'posts_per_page' => -1
            )); 

            if($query->have_posts()){
                while ($query->have_posts()) {
                    $query->the_post();
                    
            ?>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="product-item d-flex flex-column bg-white rounded overflow-hidden h-100">
                    <div class="text-center p-4">
                        <div class="d-inline-block border border-primary rounded-pill px-3 mb-3"><?php echo get_field('price'); ?></div>
                        <h3 class="mb-3"><?php echo get_the_title(); ?></h3>
                        <span><?php echo get_the_content(); ?></span>
                    </div>
                    <div class="position-relative mt-auto">
                        <img class="img-fluid" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="">
                        <div class="product-overlay">
                            <p>WhatsApp to Order</p>
                        </div>
                    </div>
                </div>
            </div>
            <?php 

              }
            }
                wp_reset_postdata();
            ?>
        </div>
    </div>
</div>
<!-- Product End -->


<?php get_footer(); ?>