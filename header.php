<?php
/**
 * The header.
 *
 * This is the template that displays all of the <head> section and everything up until main.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since Twenty Twenty-One 1.0
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> <?php twentytwentyone_the_html_classes(); ?>>

<head>
    <title>PieCrave - Freshly Baked Pies</title>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="description" content="Best Pie Shop in Pakistan." />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#content">
		<?php
		/* translators: Hidden accessibility text. */
		esc_html_e( 'Skip to content', 'twentytwentyone' );
		?>
	</a>

	<!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->

    <!-- Topbar Start -->
    <?php                 
        $social_items = get_theme_mod('social_item', array());
        $facebook = !empty($social_items[0]['facebook']) ? esc_url($social_items[0]['facebook']) : '';
        $instagram = !empty($social_items[1]['instagram']) ? esc_url($social_items[1]['instagram']) : '';
        $pinterest = !empty($social_items[2]['pinterest']) ? esc_url($social_items[2]['pinterest']) : '';

    ?>
    <div class="container-fluid top-bar bg-dark text-light px-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="row gx-0 align-items-center d-none d-lg-flex">
            <div class="col-lg-6 px-5 text-start">
                <ol class="breadcrumb mb-0">
                    <?php if(is_front_page()){ ?>
                    <li class="breadcrumb-item"><a class="small text-light" href="<?php echo get_site_url(); ?>">Home</a></li>
                    <?php
                    }else{ 
                    ?>
                    <li class="breadcrumb-item"><a class="small text-light" href="<?php echo get_site_url(); ?>">Home</a></li>
                    <li class="breadcrumb-item"><a class="small text-primary"><?php echo get_the_title(); ?></a></li>
                    <?php } ?>
                </ol>
            </div>
            <?php if($facebook OR $instagram OR $pinterest){ ?>
            <div class="col-lg-6 px-5 text-end">
                <small>Follow us:</small>
                <div class="h-100 d-inline-flex align-items-center">
                    <?php if($facebook){ ?>
                    <a class="btn-lg-square text-primary border-end rounded-0" href="<?php echo $facebook; ?>"><i class="fab fa-facebook-f"></i></a>
                    <?php } ?>
                    <?php if($instagram){  ?>
                    <a class="btn-lg-square text-primary border-end pe-0" href="<?php echo $instagram; ?>"><i class="fab fa-instagram"></i></a>
                    <?php } ?>
                    <?php if($pinterest){  ?>
                    <a class="btn-lg-square text-primary pe-0" href="<?php echo $pinterest; ?>"><i class="fab fa-pinterest"></i></a>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    <!-- Topbar End -->
    <!-- Navbar Start -->
    <?php                 
        $call_item = get_theme_mod('call_item', array());
        $call_us = !empty($call_item) ? sanitize_text_field($call_item) : '';
    ?>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s" >
        <a href="<?php echo get_site_url(); ?>" aria-label="PieCrave Homepage Link" class="navbar-brand ms-4 ms-lg-0">
            <?php echo get_custom_logo(); ?>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav mx-auto p-4 p-lg-0">
                <?php wp_nav_menu(array(
                    'theme_location' => 'primary'
                    )); ?>
            </div>
            <?php if($call_us){ ?>
            <div class=" d-none d-lg-flex">
                <div class="flex-shrink-0 btn-lg-square">
                    <i class="fab fa-whatsapp text-primary" style="font-size: 40px;"></i>
                </div>
                <div class="ps-3">
                    <small class="text-primary mb-0">WhatsApp Call</small>
                    <a href="https://wa.me/<?php echo $call_us; ?>/"><p class="text-primary fs-5 mb-0"><?php echo $call_us; ?></p></a>
                </div>
            </div>
            <?php } ?>
        </div>
    </nav>
    <!-- Navbar End -->
   
	<div id="content" class="site-content">
		<div id="primary" class="content-area">
			<main id="main" class="site-main">
