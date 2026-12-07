<?php

/*
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since Twenty Twenty-One 1.0
 */

?>
			</main><!-- #main -->
		</div><!-- #primary -->
	</div><!-- #content -->


	<footer id="colophon" class="site-footer">
		 <!-- Footer Start -->
	    <div class="container-fluid bg-dark text-light footer my-6 mb-0 py-5 wow fadeIn" data-wow-delay="0.1s">
	        <div class="container py-5">
	            <div class="row g-5">
	            	<?php                 
				        $call_item = get_theme_mod('call_item', array());
				        $call = !empty($call_item) ? sanitize_text_field($call_item) : '';
				        $address_item = get_theme_mod('address_item', array());
				        $address = !empty($address_item) ? sanitize_text_field($address_item) : '';
				        $email_item = get_theme_mod('email_item', array());
				        $email = !empty($email_item) ? sanitize_text_field($email_item) : '';


				        $social_items = get_theme_mod('social_item', array());
				        $facebook = !empty($social_items[0]['facebook']) ? esc_url($social_items[0]['facebook']) : '';
				        $instagram = !empty($social_items[1]['instagram']) ? esc_url($social_items[1]['instagram']) : '';
				        $pinterest = !empty($social_items[2]['pinterest']) ? esc_url($social_items[2]['pinterest']) : '';

   
				    ?>
	                <div class="col-lg-4 col-md-6">
	                    <h4 class="text-light mb-4">Address</h4>
	                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i><?php echo $address; ?></p>
	                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i><?php echo $call; ?></p>
	                    <p class="mb-2"><i class="fa fa-envelope me-3"></i><?php echo $email; ?></p>
	                    <div class="d-flex pt-2">
	                <?php if($facebook){ ?>
	                    <a class="btn btn-square btn-outline-light rounded-circle me-1" href="<?php echo $facebook; ?>"><i class="fab fa-facebook-f"></i></a>
	                    <?php } ?>
	                    <?php if($instagram){  ?>
	                    <a class="btn btn-square btn-outline-light rounded-circle me-1" href="<?php echo $instagram; ?>"><i class="fab fa-instagram"></i></a>
	                    <?php } ?>
	                    <?php if($pinterest){  ?>
	                    <a class="btn btn-square btn-outline-light rounded-circle me-1" href="<?php echo $pinterest; ?>"><i class="fab fa-pinterest"></i></a>
                    <?php } ?>
	                    </div>
	                </div>
	                <div class="col-lg-4 col-md-6">
	                    <h4 class="text-light mb-4">Quick Links</h4>
		                    <?php wp_nav_menu(array(
		                    'theme_location' => 'footer'
		                    )); ?>
	                </div>
	                
	                <div class="col-lg-4 col-md-6">
	                    <h4 class="text-light mb-4">Products Gallery</h4>
	                    <div class="row g-2">
	                    	<?php 
			                 $query = new WP_Query(array(
			                'post_type' => 'product',
			                'posts_per_page' => -1
			                )); 

			                if($query->have_posts()){
			                    while ($query->have_posts()) {
			                        $query->the_post();
			                        
			                ?>
	                        <div class="col-4">
	                            <img class="img-fluid bg-light rounded p-1" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="Image">
	                        </div>
	                        <?php 

			                  }
			                }
			                    wp_reset_postdata();
			                ?>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>
	    <!-- Footer End -->


	    <!-- Copyright Start -->
	    <div class="container-fluid copyright text-light py-4 wow fadeIn" data-wow-delay="0.1s">
	        <div class="container">
	            <div class="row">
	                <div class="col-md-6 text-center text-md-mid mb-3 mb-md-0">
	                    &copy; <?php echo date('Y'); ?> <a href="#">Piecrave</a> - Copyright
	                </div>
	                <div class="col-md-6 text-center text-md-mid"> Developed By <a href="https://www.spidawebs.com">Spidawebs</a>
	                </div>
	            </div>
	        </div>
	    </div>
	    <!-- Copyright End -->


	    <!-- Back to Top -->
	    <a href="#" class="back-to-top" style="font-size: 40px;color: gray;"><i class="far fa-hand-point-up"></i></a>
	</footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
