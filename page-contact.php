<?php get_header(); ?>
    <!-- Page Breadcrumb Start -->
    <div style="--image-url: url(<?php echo get_the_post_thumbnail_url(); ?>)" class="container-fluid page-header py-6 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center pt-5 pb-3">
            <h1 class="display-4 text-white animated slideInDown mb-3">Contact Us</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="<?php echo get_site_url(); ?>">Home</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">Contact</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Breadcrumb End -->
    <!-- Contact Start -->
    <?php                 
        $call_item = get_theme_mod('call_item', array());
        $call_us = !empty($call_item) ? sanitize_text_field($call_item) : '';
    ?>
    <div class="container-xxl py-6">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-6 mb-4"><?php echo get_field('heading'); ?></h1>
            </div>
            <div class="row g-0 justify-content-center">
                <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="text-center mb-4">
                        <?php echo get_the_content(); ?>
                    </div>
                    <form>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="person" name="person" placeholder="Your Name">
                                    <label for="person">Your Name</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Leave a message here" id="message" name="message" style="height: 200px"></textarea>
                                    <label for="message">Message</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input type="hidden" class="form-control" id="contact" name="contact" value="<?php echo $call_us; ?>">
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" id="submit" class="btn btn-primary rounded-pill py-3 px-5"><a class="text-white" id="send" href="" target="_blank">Send WhatsApp</a></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->


    <!-- Google Map Start -->
    <div class="container-xxl py-6 px-0 wow fadeInUp" data-wow-delay="0.1s">
        <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3325.8072941368655!2d73.12856997569439!3d33.532395573357036!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMzPCsDMxJzU2LjYiTiA3M8KwMDcnNTIuMSJF!5e0!3m2!1sen!2s!4v1703171527517!5m2!1sen!2s" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <!-- Google Map End -->



<?php get_footer(); ?>