<?php get_header(); ?>
 
 <!-- Carousel Start -->
    <div class="container-fluid p-0 pb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="owl-carousel header-carousel position-relative">
            
            <?php
                $carousel_items = get_theme_mod('carousel_item', array());

                foreach ($carousel_items as $index => $item) {
                    $image_url = !empty($item['image']) ? esc_url($item['image']) : '';
                    $mob_image_url = !empty($item['mobimage']) ? esc_url($item['mobimage']) : '';
                    $heading = !empty($item['heading']) ? sanitize_text_field($item['heading']) : '';
                    $description = !empty($item['description']) ? sanitize_text_field($item['description']) : '';
                    $link = !empty($item['link']) ? esc_url($item['link']) : '';
                    $button = !empty($item['button']) ? sanitize_text_field($item['button']) : '';

                    if ($image_url){
            ?>

            <div class="owl-carousel-item">
                <img class="img-fluid" src="<?php if(wp_is_mobile()) echo $mob_image_url; else echo $image_url; ?>" alt="">
               <div class="owl-carousel-inner">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-lg-8">
                                <p class="text-primary text-uppercase fw-bold mb-2">// The Best Bakery</p>
                                <h3 class="display-3 text-light mb-0 animated slideInDown"><?php echo $heading; ?></h3>
                                <p class="text-light fs-5 mb-4 pb-3"><?php echo $description; ?></p>
                                <?php if($button){ ?>
                                <a href="<?php echo $link ?>" class="btn btn-primary rounded-pill py-3 px-5"><?php echo $button; ?></a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                    }
                }
             ?>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Product Start -->
    <?php 

        $product_banner = get_theme_mod('product_banner', array());
        $banner =  !empty($product_banner) ? sanitize_text_field($product_banner) : '';

        $product_contact = get_theme_mod('product_contact', array());
        $contact =  !empty($product_contact) ? sanitize_text_field($product_contact) : '';

        $product_heading = get_theme_mod('product_heading', array());
        $heading =  !empty($product_heading) ? sanitize_text_field($product_heading) : '';

        $product_url = get_theme_mod('product_link', array());
        $url =  !empty($product_url) ? esc_url($product_url) : '';

     ?>
    <div class="container-xxl bg-light my-2 py-2 pt-0">
        <div class="container">
            <div class="bg-primary text-light rounded-bottom p-5 my-6 mt-0 wow fadeInUp" data-wow-delay="0.1s">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6">
                        <h1 class="display-4 text-light mb-0"><?php echo $banner; ?></h1>
                    </div>
                    <?php if($contact){ ?>
                    <div class="col-lg-6 text-lg-end">
                        <div class="d-inline-flex align-items-center text-start">
                            <i class="fab fa-whatsapp fa-4x flex-shrink-0"></i>
                            <div class="ms-4">
                                <p class="fs-5 fw-bold mb-0">WhatsApp Us For Order</p>
                                <p class="fs-5 fw-bold mb-0"><?php echo $contact; ?></p>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="text-primary text-uppercase mb-2">// Products</p>
                <h1 class="display-6 mb-4"><?php echo $heading; ?></h1>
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
                                <a class="btn btn-lg-square btn-outline-light rounded-circle" href="<?php echo $url; ?>"><i class="fa fa-eye text-primary"></i></a>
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

    <!-- Facts Start -->
    <div class="container-xxl py-2">
        <div class="container">
            <div class="row g-4">
                <?php                 
                    $facts_items = get_theme_mod('facts_item', array());
                        foreach ($facts_items as $index => $item) {
                            $icon =  !empty($item['fa']) ? sanitize_text_field($item['fa']) : '';
                            $fact =  !empty($item['fact']) ? sanitize_text_field($item['fact']) : '';
                            $count =  !empty($item['count']) ? sanitize_text_field($item['count']) : '';
                        if($icon){
                ?>
                <div class="col-lg-3 col-md-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="fact-item bg-light rounded text-center h-100 p-5">
                        <i class="<?php echo $icon; ?> fa-4x text-primary mb-4"></i>
                        <p class="mb-2"><?php echo $fact; ?></p>
                        <h1 class="display-5 mb-0" data-toggle="counter-up"><?php echo $count; ?></h1>
                    </div>
                </div>
                <?php 
                    } 
                } 
                ?>
            </div>
        </div>
    </div>
    <!-- Facts End -->

    <!-- About Start -->
    <div class="container-xxl py-2 mb-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="row img-twice position-relative h-100">
                    <?php                 
                    $image_items = get_theme_mod('about_image', array());
                            $image1 =  !empty($image_items[0]['image']) ? esc_url($image_items[0]['image']) : '';
                            $image2 =  !empty($image_items[1]['image']) ? esc_url($image_items[1]['image']) : '';
                        if($image1){
                    ?>

                        <div class="col-6">
                            <img class="img-fluid rounded" src="<?php echo $image1; ?>" alt="">
                        </div>
                    <?php 
                        }

                        if($image2){

                    ?>
                        <div class="col-6 align-self-end">
                            <img class="img-fluid rounded" src="<?php echo $image2; ?>" alt="">
                        </div>
                    <?php } ?>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="h-100">
                        <p class="text-primary text-uppercase mb-2 text-center">// About Us</p>
                        <?php 
                            $about_heading = get_theme_mod('about_heading', array());
                            $heading =  !empty($about_heading) ? sanitize_text_field($about_heading) : '';

                            $about_description = get_theme_mod('about_description', array());
                            $description =  !empty($about_description) ? sanitize_text_field($about_description) : '';
                         ?>
                        <h1 class="display-6 mb-4 text-center"><?php echo $heading; ?></h1>
                        <p><?php echo $description; ?></p>
                        <div class="row g-2 mb-4">
                            <?php 

                                $quality_items = get_theme_mod('about_quality', array());

                                foreach ($quality_items as $index => $item) {
                                    $quality = !empty($item['quality']) ? sanitize_text_field($item['quality']) : '';
                                    if ($quality){
                            ?>
                            <div class="col-sm-6">
                                <i class="fa fa-check text-primary me-2"></i><?php echo $quality; ?>
                            </div>
                            <?php 
                                }
                            } 

                            ?>
                        </div>
                         <?php 
                            $about_url = get_theme_mod('about_link', array());
                            $url =  !empty($about_url) ? esc_url($about_url) : '';
                            $about_button = get_theme_mod('about_button', array());
                            $button =  !empty($about_button) ? sanitize_text_field($about_button) : '';
                            if($button){
                         ?>
                        <a class="btn btn-primary rounded-pill py-3 px-5" href="<?php echo $url; ?>"><?php echo $button; ?></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Service Start -->
    <div class="container-xxl py-2">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <p class="text-primary text-uppercase mb-2 text-center">// Services</p>
                    <?php                 
                        $services_heading = get_theme_mod('services_heading', array());
                        $services_description = get_theme_mod('services_description', array());
                        $heading =  !empty($services_heading) ? esc_url($services_heading) : '';
                        $description =  !empty($services_description) ? esc_url($services_description) : '';
                    ?>
                    <h1 class="display-6 mb-4 text-center"><?php echo $services_heading; ?></h1>
                    <p class="mb-5 text-center"><?php echo $services_description; ?></p>
                    <div class="row gy-5 gx-4">
                        <?php 
                        $services_quality = get_theme_mod('services_quality', array());

                        foreach ($services_quality as $index => $item) {
                            $icon = !empty($item['icon']) ? sanitize_text_field($item['icon']) : '';
                            $heading = !empty($item['heading']) ? sanitize_text_field($item['heading']) : '';
                            $description = !empty($item['description']) ? sanitize_text_field($item['description']) : '';
                            if ($heading){
                        ?>
                        <div class="col-sm-6 wow fadeIn" data-wow-delay="0.1s">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 btn-square bg-primary rounded-circle me-3">
                                    <i class="<?php echo $icon; ?> text-white"></i>
                                </div>
                                <h5 class="mb-0"><?php echo $heading; ?></h5>
                            </div>
                            <div style="text-align: justify;">
                                <?php echo $description; ?>
                            </div>
                        </div>
                        <?php 
                                }
                            }
                         ?>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="row img-twice position-relative h-100">
                        <?php                 
                        $services_images = get_theme_mod('services_image', array());
                        $image1 =  !empty($services_images[0]['image']) ? esc_url($services_images[0]['image']) : '';
                        $image2 =  !empty($services_images[1]['image']) ? esc_url($services_images[1]['image']) : '';
                        ?>
                        <div class="col-6">
                            <img class="img-fluid rounded" src="<?php echo $image1; ?>" alt="">
                        </div>
                        <div class="col-6 align-self-end">
                            <img class="img-fluid rounded" src="<?php echo $image2; ?>" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->

    <!-- Testimonial Start -->
    <?php 

        $testimonial_heading = get_theme_mod('testimonial_heading', array());
        $heading = !empty($testimonial_heading) ? sanitize_text_field($testimonial_heading) : '';

     ?>
    <div class="container-xxl bg-light my-6 py-2 pb-0">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="text-primary text-uppercase mb-2">// Clients Review</p>
                <h1 class="display-6 mb-4"><?php echo $heading; ?></h1>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
                 <?php 
                 $query = new WP_Query(array(
                'post_type' => 'testimonial',
                'posts_per_page' => 4
                )); 

                if($query->have_posts()){
                    while ($query->have_posts()) {
                        $query->the_post();
                        
                ?>
                <div class="testimonial-item bg-white rounded p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img class="flex-shrink-0 rounded-circle border p-1" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="">
                        <div class="ms-4">
                            <h5 class="mb-1"><?php echo get_the_title(); ?></h5>
                        </div>
                    </div>
                    <p class="mb-0"><?php echo get_the_content(); ?></p>
                </div>
                <?php 

                  }
                }
                    wp_reset_postdata();
                ?>
            </div>
            <?php

                $subscription_heading = get_theme_mod('subscription_heading', array());
                $subscription_email = get_theme_mod('$subscription_email', array());
                $heading =  !empty($subscription_heading) ? sanitize_text_field($subscription_heading) : '';
                $email =  !empty($subscription_email) ? sanitize_text_field($subscription_email) : '';
                
                if(isset($_POST["email"])){

                    $recipient_email = $email; 
                    $subject = "New Website Subscriber";
                    $email = $_POST["email"];
                    $message = "A new person subscribed to your website.";

                    $headers = "From: $name <$email>\r\n";
                    $headers .= "Reply-To: $email\r\n";
                    $headers .= "Content-type: text/html\r\n";

                    $mail_success = mail($recipient_email, $subject, $message, $headers);
                    if($mail_success){
                        $form_message = "Thank you for subscription.";
                    }else{
                        $form_message = "Sorry, something went wrong.";
                    }
                }

                if($heading){

            ?>
            <div id="subscribe" class="bg-primary text-light rounded-top p-5 my-6 mb-0 wow fadeInUp" data-wow-delay="0.1s">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h1 class="display-4 text-light mb-0"><?php echo $heading; ?></h1>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="position-relative">
                            <form id="form" action="#subscribe" method="post">
                                 <input class="form-control bg-transparent border-light w-100 py-3 ps-4 pe-5" type="email" name="email" placeholder="Your email">
                                 <input type="submit" class="btn btn-dark py-2 px-3 position-absolute top-0 end-0 mt-2 me-2" value="Signup">
                                 <p><?php echo $form_message; ?></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php 

                }

             ?>
        </div>
    </div>
    
    <!-- Testimonial End -->


<?php get_footer(); ?>