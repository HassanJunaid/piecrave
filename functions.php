<?php
/**
 * Functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since Twenty Twenty-One 1.0
 */

// This theme requires WordPress 5.3 or later.
if ( version_compare( $GLOBALS['wp_version'], '5.3', '<' ) ) {
	require get_template_directory() . '/inc/back-compat.php';
}

if ( ! function_exists( 'twenty_twenty_one_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 *
	 * @since Twenty Twenty-One 1.0
	 *
	 * @return void
	 */
	function twenty_twenty_one_setup() {

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * This theme does not use a hard-coded <title> tag in the document head,
		 * WordPress will provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/**
		 * Add post-formats support.
		 */
		add_theme_support(
			'post-formats',
			array(
				'link',
				'aside',
				'gallery',
				'image',
				'quote',
				'status',
				'video',
				'audio',
				'chat',
			)
		);

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );
		set_post_thumbnail_size( 1568, 9999 );

		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary menu', 'twentytwentyone' ),
				'footer'  => esc_html__( 'Secondary menu', 'twentytwentyone' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
				'navigation-widgets',
			)
		);

		/*
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		$logo_width  = 300;
		$logo_height = 100;

		add_theme_support(
			'custom-logo',
			array(
				'height'               => $logo_height,
				'width'                => $logo_width,
				'flex-width'           => true,
				'flex-height'          => true,
				'unlink-homepage-logo' => true,
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Add support for Block Styles.
		add_theme_support( 'wp-block-styles' );

		// Add support for full and wide align images.
		add_theme_support( 'align-wide' );

		// Add support for editor styles.
		add_theme_support( 'editor-styles' );
		$background_color = get_theme_mod( 'background_color', 'D1E4DD' );
		if ( 127 > Twenty_Twenty_One_Custom_Colors::get_relative_luminance_from_hex( $background_color ) ) {
			add_theme_support( 'dark-editor-style' );
		}

		$editor_stylesheet_path = './assets/css/style-editor.css';

		// Note, the is_IE global variable is defined by WordPress and is used
		// to detect if the current browser is internet explorer.
		global $is_IE;
		if ( $is_IE ) {
			$editor_stylesheet_path = './assets/css/ie-editor.css';
		}

		// Enqueue editor styles.
		add_editor_style( $editor_stylesheet_path );

		// Add custom editor font sizes.
		add_theme_support(
			'editor-font-sizes',
			array(
				array(
					'name'      => esc_html__( 'Extra small', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'XS', 'Font size', 'twentytwentyone' ),
					'size'      => 16,
					'slug'      => 'extra-small',
				),
				array(
					'name'      => esc_html__( 'Small', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'S', 'Font size', 'twentytwentyone' ),
					'size'      => 18,
					'slug'      => 'small',
				),
				array(
					'name'      => esc_html__( 'Normal', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'M', 'Font size', 'twentytwentyone' ),
					'size'      => 20,
					'slug'      => 'normal',
				),
				array(
					'name'      => esc_html__( 'Large', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'L', 'Font size', 'twentytwentyone' ),
					'size'      => 24,
					'slug'      => 'large',
				),
				array(
					'name'      => esc_html__( 'Extra large', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'XL', 'Font size', 'twentytwentyone' ),
					'size'      => 40,
					'slug'      => 'extra-large',
				),
				array(
					'name'      => esc_html__( 'Huge', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'XXL', 'Font size', 'twentytwentyone' ),
					'size'      => 96,
					'slug'      => 'huge',
				),
				array(
					'name'      => esc_html__( 'Gigantic', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'XXXL', 'Font size', 'twentytwentyone' ),
					'size'      => 144,
					'slug'      => 'gigantic',
				),
			)
		);

		// Custom background color.
		add_theme_support(
			'custom-background',
			array(
				'default-color' => 'd1e4dd',
			)
		);

		// Editor color palette.
		$black     = '#000000';
		$dark_gray = '#28303D';
		$gray      = '#39414D';
		$green     = '#D1E4DD';
		$blue      = '#D1DFE4';
		$purple    = '#D1D1E4';
		$red       = '#E4D1D1';
		$orange    = '#E4DAD1';
		$yellow    = '#EEEADD';
		$white     = '#FFFFFF';

		add_theme_support(
			'editor-color-palette',
			array(
				array(
					'name'  => esc_html__( 'Black', 'twentytwentyone' ),
					'slug'  => 'black',
					'color' => $black,
				),
				array(
					'name'  => esc_html__( 'Dark gray', 'twentytwentyone' ),
					'slug'  => 'dark-gray',
					'color' => $dark_gray,
				),
				array(
					'name'  => esc_html__( 'Gray', 'twentytwentyone' ),
					'slug'  => 'gray',
					'color' => $gray,
				),
				array(
					'name'  => esc_html__( 'Green', 'twentytwentyone' ),
					'slug'  => 'green',
					'color' => $green,
				),
				array(
					'name'  => esc_html__( 'Blue', 'twentytwentyone' ),
					'slug'  => 'blue',
					'color' => $blue,
				),
				array(
					'name'  => esc_html__( 'Purple', 'twentytwentyone' ),
					'slug'  => 'purple',
					'color' => $purple,
				),
				array(
					'name'  => esc_html__( 'Red', 'twentytwentyone' ),
					'slug'  => 'red',
					'color' => $red,
				),
				array(
					'name'  => esc_html__( 'Orange', 'twentytwentyone' ),
					'slug'  => 'orange',
					'color' => $orange,
				),
				array(
					'name'  => esc_html__( 'Yellow', 'twentytwentyone' ),
					'slug'  => 'yellow',
					'color' => $yellow,
				),
				array(
					'name'  => esc_html__( 'White', 'twentytwentyone' ),
					'slug'  => 'white',
					'color' => $white,
				),
			)
		);

		add_theme_support(
			'editor-gradient-presets',
			array(
				array(
					'name'     => esc_html__( 'Purple to yellow', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $purple . ' 0%, ' . $yellow . ' 100%)',
					'slug'     => 'purple-to-yellow',
				),
				array(
					'name'     => esc_html__( 'Yellow to purple', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $yellow . ' 0%, ' . $purple . ' 100%)',
					'slug'     => 'yellow-to-purple',
				),
				array(
					'name'     => esc_html__( 'Green to yellow', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $green . ' 0%, ' . $yellow . ' 100%)',
					'slug'     => 'green-to-yellow',
				),
				array(
					'name'     => esc_html__( 'Yellow to green', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $yellow . ' 0%, ' . $green . ' 100%)',
					'slug'     => 'yellow-to-green',
				),
				array(
					'name'     => esc_html__( 'Red to yellow', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $red . ' 0%, ' . $yellow . ' 100%)',
					'slug'     => 'red-to-yellow',
				),
				array(
					'name'     => esc_html__( 'Yellow to red', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $yellow . ' 0%, ' . $red . ' 100%)',
					'slug'     => 'yellow-to-red',
				),
				array(
					'name'     => esc_html__( 'Purple to red', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $purple . ' 0%, ' . $red . ' 100%)',
					'slug'     => 'purple-to-red',
				),
				array(
					'name'     => esc_html__( 'Red to purple', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $red . ' 0%, ' . $purple . ' 100%)',
					'slug'     => 'red-to-purple',
				),
			)
		);

		/*
		* Adds starter content to highlight the theme on fresh sites.
		* This is done conditionally to avoid loading the starter content on every
		* page load, as it is a one-off operation only needed once in the customizer.
		*/
		if ( is_customize_preview() ) {
			require get_template_directory() . '/inc/starter-content.php';
			add_theme_support( 'starter-content', twenty_twenty_one_get_starter_content() );
		}

		// Add support for responsive embedded content.
		add_theme_support( 'responsive-embeds' );

		// Add support for custom line height controls.
		add_theme_support( 'custom-line-height' );

		// Add support for link color control.
		add_theme_support( 'link-color' );

		// Add support for experimental cover block spacing.
		add_theme_support( 'custom-spacing' );

		// Add support for custom units.
		// This was removed in WordPress 5.6 but is still required to properly support WP 5.5.
		add_theme_support( 'custom-units' );

		// Remove feed icon link from legacy RSS widget.
		add_filter( 'rss_widget_feed_link', '__return_empty_string' );

	}
}
add_action( 'after_setup_theme', 'twenty_twenty_one_setup' );

/**
 * Registers widget area.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 *
 * @return void
 */
function twenty_twenty_one_widgets_init() {

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer', 'twentytwentyone' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here to appear in your footer.', 'twentytwentyone' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'twenty_twenty_one_widgets_init' );

/**
 * Sets the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @global int $content_width Content width.
 *
 * @return void
 */
function twenty_twenty_one_content_width() {
	// This variable is intended to be overruled from themes.
	// Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$GLOBALS['content_width'] = apply_filters( 'twenty_twenty_one_content_width', 750 );
}
add_action( 'after_setup_theme', 'twenty_twenty_one_content_width', 0 );

/*
 * Enqueues scripts and styles.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @global bool       $is_IE
 * @global WP_Scripts $wp_scripts
 *
 * @return void
 */
function twenty_twenty_one_scripts() {
		
		wp_enqueue_script('jquery-js','https://code.jquery.com/jquery-3.4.1.min.js',array(),'',true);
		wp_enqueue_script('bootstrap-js','https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js',array(),'',true);
		wp_enqueue_script('wow-js',get_template_directory_uri() . '/assets/lib/wow/wow.min.js',array(),'',true);
		wp_enqueue_script('easing-js',get_template_directory_uri() . '/assets/lib/easing/easing.min.js',array(),'',true);
		wp_enqueue_script('waypoints-js',get_template_directory_uri() . '/assets/lib/waypoints/waypoints.min.js',array(),'',true);
		wp_enqueue_script('counterup-js',get_template_directory_uri() . '/assets/lib/counterup/counterup.min.js',array(),'',true);
		wp_enqueue_script('owlcarousel-js',get_template_directory_uri() . '/assets/lib/owlcarousel/owl.carousel.min.js',array(),'',true);
		wp_enqueue_script('main-js',get_template_directory_uri() . '/assets/js/main.js',array(),'',true);


		wp_enqueue_style( 'piecrave-animate', get_template_directory_uri() . '/assets/lib/animate/animate.min.css', array());
		wp_enqueue_style( 'piecrave-carousel', get_template_directory_uri() . '/assets/lib/owlcarousel/assets/owl.carousel.min.css', array());
		wp_enqueue_style( 'piecrave-bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array());
		wp_enqueue_style( 'piecrave-style', get_template_directory_uri() . '/assets/css/style.css', array());		
}
add_action( 'wp_enqueue_scripts', 'twenty_twenty_one_scripts' );

/**
 * Enqueues block editor script.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @return void
 */
function twentytwentyone_block_editor_script() {

	wp_enqueue_script( 'twentytwentyone-editor', get_theme_file_uri( '/assets/js/editor.js' ), array( 'wp-blocks', 'wp-dom' ), wp_get_theme()->get( 'Version' ), true );
}

add_action( 'enqueue_block_editor_assets', 'twentytwentyone_block_editor_script' );

/**
 * Fixes skip link focus in IE11.
 *
 * This does not enqueue the script because it is tiny and because it is only for IE11,
 * thus it does not warrant having an entire dedicated blocking script being loaded.
 *
 * @since Twenty Twenty-One 1.0
 * @deprecated Twenty Twenty-One 1.9 Removed from wp_print_footer_scripts action.
 *
 * @link https://git.io/vWdr2
 */
function twenty_twenty_one_skip_link_focus_fix() {

	// If SCRIPT_DEBUG is defined and true, print the unminified file.
	if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
		echo '<script>';
		include get_template_directory() . '/assets/js/skip-link-focus-fix.js';
		echo '</script>';
	} else {
		// The following is minified via `npx terser --compress --mangle -- assets/js/skip-link-focus-fix.js`.
		?>
		<script>
		/(trident|msie)/i.test(navigator.userAgent)&&document.getElementById&&window.addEventListener&&window.addEventListener("hashchange",(function(){var t,e=location.hash.substring(1);/^[A-z0-9_-]+$/.test(e)&&(t=document.getElementById(e))&&(/^(?:a|select|input|button|textarea)$/i.test(t.tagName)||(t.tabIndex=-1),t.focus())}),!1);
		</script>
		<?php
	}
}

/**
 * Enqueues non-latin language styles.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @return void
 */
function twenty_twenty_one_non_latin_languages() {
	$custom_css = twenty_twenty_one_get_non_latin_css( 'front-end' );

	if ( $custom_css ) {
		wp_add_inline_style( 'twenty-twenty-one-style', $custom_css );
	}
}
add_action( 'wp_enqueue_scripts', 'twenty_twenty_one_non_latin_languages' );

// SVG Icons class.
require get_template_directory() . '/classes/class-twenty-twenty-one-svg-icons.php';

// Custom color classes.
require get_template_directory() . '/classes/class-twenty-twenty-one-custom-colors.php';
new Twenty_Twenty_One_Custom_Colors();

// Enhance the theme by hooking into WordPress.
require get_template_directory() . '/inc/template-functions.php';

// Menu functions and filters.
require get_template_directory() . '/inc/menu-functions.php';

// Custom template tags for the theme.
require get_template_directory() . '/inc/template-tags.php';

// Customizer additions.
require get_template_directory() . '/classes/class-twenty-twenty-one-customize.php';
new Twenty_Twenty_One_Customize();

// Block Patterns.
require get_template_directory() . '/inc/block-patterns.php';

// Block Styles.
require get_template_directory() . '/inc/block-styles.php';

// Dark Mode.
require_once get_template_directory() . '/classes/class-twenty-twenty-one-dark-mode.php';
new Twenty_Twenty_One_Dark_Mode();

/**
 * Enqueues scripts for the customizer preview.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @return void
 */
function twentytwentyone_customize_preview_init() {
	wp_enqueue_script(
		'twentytwentyone-customize-helpers',
		get_theme_file_uri( '/assets/js/customize-helpers.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);

	wp_enqueue_script(
		'twentytwentyone-customize-preview',
		get_theme_file_uri( '/assets/js/customize-preview.js' ),
		array( 'customize-preview', 'customize-selective-refresh', 'jquery', 'twentytwentyone-customize-helpers' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'customize_preview_init', 'twentytwentyone_customize_preview_init' );

/**
 * Enqueues scripts for the customizer.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @return void
 */
function twentytwentyone_customize_controls_enqueue_scripts() {

	wp_enqueue_script(
		'twentytwentyone-customize-helpers',
		get_theme_file_uri( '/assets/js/customize-helpers.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'customize_controls_enqueue_scripts', 'twentytwentyone_customize_controls_enqueue_scripts' );

/**
 * Calculates classes for the main <html> element.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @return void
 */
function twentytwentyone_the_html_classes() {
	/**
	 * Filters the classes for the main <html> element.
	 *
	 * @since Twenty Twenty-One 1.0
	 *
	 * @param string The list of classes. Default empty string.
	 */
	$classes = apply_filters( 'twentytwentyone_html_classes', '' );
	if ( ! $classes ) {
		return;
	}
	echo 'class="' . esc_attr( $classes ) . '"';
}

/**
 * Adds "is-IE" class to body if the user is on Internet Explorer.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @return void
 */
function twentytwentyone_add_ie_class() {
	?>
	<script>
	if ( -1 !== navigator.userAgent.indexOf( 'MSIE' ) || -1 !== navigator.appVersion.indexOf( 'Trident/' ) ) {
		document.body.classList.add( 'is-IE' );
	}
	</script>
	<?php
}
add_action( 'wp_footer', 'twentytwentyone_add_ie_class' );

if ( ! function_exists( 'wp_get_list_item_separator' ) ) :
	/**
	 * Retrieves the list item separator based on the locale.
	 *
	 * Added for backward compatibility to support pre-6.0.0 WordPress versions.
	 *
	 * @since 6.0.0
	 */
	function wp_get_list_item_separator() {
		/* translators: Used between list items, there is a space after the comma. */
		return __( ', ', 'twentytwentyone' );
	}
endif;

// Customization Settings
function customization_settings($wp_customize) {
	
	/* Carousel Settings Start */

    // Create a Customizer Section for the Carousel
    $wp_customize->add_section('carousel_section', array(
        'title' => __('Carousel', 'textdomain'),
        'priority' => 30,
    ));
    	for ($i=0; $i < 3 ; $i++) { 
    		// Add settings and controls for carousel item 

	    	// Image Settings 
	        $wp_customize->add_setting("carousel_item[$i][image]", array(
	            'default' => '',
	            'sanitize_callback' => 'esc_url_raw',
	        ));

	        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "carousel_item[$i][image]", array(
	            'label' => __('Carousel Image '.(string) $i+1, 'textdomain'),
	            'section' => 'carousel_section',
	        )));

	        // Mobile Image Settings 
	        $wp_customize->add_setting("carousel_item[$i][mobimage]", array(
	            'default' => '',
	            'sanitize_callback' => 'esc_url_raw',
	        ));

	        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "carousel_item[$i][mobimage]", array(
	            'label' => __('Carousel Image (Mobile) '.(string) $i+1, 'textdomain'),
	            'section' => 'carousel_section',
	        )));

	        // Heading Settings
	        $wp_customize->add_setting("carousel_item[$i][heading]", array(
	            'default' => '',
	            'sanitize_callback' => 'sanitize_text_field',
	        ));

	        $wp_customize->add_control("carousel_item[$i][heading]", array(
	            'label' => __('Heading '.(string) $i+1, 'textdomain'),
	            'section' => 'carousel_section',
	            'type' => 'text',
	        ));

	        // Description Settings
	        $wp_customize->add_setting("carousel_item[$i][description]", array(
	            'default' => '',
	            'sanitize_callback' => 'sanitize_text_field',
	        ));

	        $wp_customize->add_control("carousel_item[$i][description]", array(
	            'label' => __('Description '.(string) $i+1, 'textdomain'),
	            'section' => 'carousel_section',
	            'type' => 'text',
	        ));

	        // Link Settings
	        $wp_customize->add_setting("carousel_item[$i][link]", array(
	            'default' => '',
	            'sanitize_callback' => 'sanitize_text_field',
	        ));

	        $wp_customize->add_control("carousel_item[$i][link]", array(
	            'label' => __('Link '.(string) $i+1, 'textdomain'),
	            'section' => 'carousel_section',
	            'type' => 'text',
	        ));

	        // Button Settings
	        $wp_customize->add_setting("carousel_item[$i][button]", array(
	            'default' => '',
	            'sanitize_callback' => 'sanitize_text_field',
	        ));

	        $wp_customize->add_control("carousel_item[$i][button]", array(
	            'label' => __('Button Text '.(string) $i+1, 'textdomain'),
	            'section' => 'carousel_section',
	            'type' => 'text',
	        ));
		
    	}
    	
    /* Carousel Settings End */
   
    /* Contact Settings Start */
    	// Create a Customizer Section for the Contact
	    $wp_customize->add_section('contact_section', array(
	        'title' => __('Contact', 'textdomain'),
	        'priority' => 31,
	    ));

    	// Add settings and controls for call
        $wp_customize->add_setting("call_item", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("call_item", array(
            'label' => __('Call', 'textdomain'),
            'section' => 'contact_section',
            'type' => 'text',
        ));

        // Add settings and controls for address
        $wp_customize->add_setting("address_item", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("address_item", array(
            'label' => __('Address', 'textdomain'),
            'section' => 'contact_section',
            'type' => 'text',
        ));

        // Add settings and controls for email
        $wp_customize->add_setting("email_item", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("email_item", array(
            'label' => __('Email', 'textdomain'),
            'section' => 'contact_section',
            'type' => 'text',
        ));

    /* Contact Settings End */ 

    /* Social Media Links Start */
    	// Create a Customizer Section for the Social
	    $wp_customize->add_section('social_section', array(
	        'title' => __('Social', 'textdomain'),
	        'priority' => 32,
	    ));

	    // Add settings and controls for facebook
	    $wp_customize->add_setting("social_item[0][facebook]", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("social_item[0][facebook]", array(
            'label' => __('Facebook', 'textdomain'),
            'section' => 'social_section',
            'type' => 'text',
        ));

        // Add settings and controls for instagram
	    $wp_customize->add_setting("social_item[1][instagram]", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("social_item[1][instagram]", array(
            'label' => __('Instagram', 'textdomain'),
            'section' => 'social_section',
            'type' => 'text',
        ));

        // Add settings and controls for pinterest
	    $wp_customize->add_setting("social_item[2][pinterest]", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("social_item[2][pinterest]", array(
            'label' => __('Pinterest', 'textdomain'),
            'section' => 'social_section',
            'type' => 'text',
        ));

    /* Social Media Links End */

    /* Facts Section Start */

		// Create a Customizer Section for the Facts
	    $wp_customize->add_section('facts_section', array(
	        'title' => __('Facts', 'textdomain'),
	        'priority' => 33,
	    ));    	

	    
	    for ($i=0; $i < 4 ; $i++) { 
	    	// Add settings and controls for facts

		    // Icon Settings
		    $wp_customize->add_setting("facts_item[$i][fa]", array(
	           'default' => 'fa fa-star',
	            'sanitize_callback' => 'sanitize_text_field',

	        ));

	        $wp_customize->add_control("facts_item[$i][fa]", array(
	            'label' => __('Icon '.(string)$i+1, 'textdomain'),
	            'section' => 'facts_section',
	            'type' => 'text',
	        ));
		   
	        // Fact Settings
		    $wp_customize->add_setting("facts_item[$i][fact]", array(
	            'default' => '',
	            'sanitize_callback' => 'sanitize_text_field',
	        ));

	        $wp_customize->add_control("facts_item[$i][fact]", array(
	            'label' => __('Fact '.(string)$i+1, 'textdomain'),
	            'section' => 'facts_section',
	            'type' => 'text',
	        ));

	        // Count Settings
		    $wp_customize->add_setting("facts_item[$i][count]", array(
	            'default' => '',
	            'sanitize_callback' => 'sanitize_text_field',
	        ));

	        $wp_customize->add_control("facts_item[$i][count]", array(
	            'label' => __('Count '.(string)$i+1, 'textdomain'),
	            'section' => 'facts_section',
	            'type' => 'text',
	        ));

	    }
	        
    /* Facts Section End */ 

    /* About Section Start */
    	
    	// Create a Customizer Section for the About
	    $wp_customize->add_section('about_section', array(
	        'title' => __('About', 'textdomain'),
	        'priority' => 34,
	    )); 

    	// Add settings and controls for about item 
	    	for ($i=0; $i < 2 ; $i++) { 
	    		// Image Settings 
		        $wp_customize->add_setting("about_image[$i][image]", array(
		            'default' => '',
		            'sanitize_callback' => 'esc_url_raw',
		        ));

		        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "about_image[$i][image]", array(
		            'label' => __('About Image '.(string)$i+1, 'textdomain'),
		            'section' => 'about_section',
		        )));
	
	    	}
	    	// Heading Settings
	        $wp_customize->add_setting("about_heading", array(
	            'default' => '',
	            'sanitize_callback' => 'sanitize_text_field',
	        ));

	        $wp_customize->add_control("about_heading", array(
	            'label' => __('Heading', 'textdomain'),
	            'section' => 'about_section',
	            'type' => 'text',
	        ));
	        // Description Settings
	        $wp_customize->add_setting("about_description", array(
	            'default' => '',
	            'sanitize_callback' => 'sanitize_text_field',
	        ));

	        $wp_customize->add_control("about_description", array(
	            'label' => __('Description', 'textdomain'),
	            'section' => 'about_section',
	            'type' => 'textarea',
	        ));
	        // Quality Settings
		        for ($i=0; $i < 4 ; $i++) { 
		        	 $wp_customize->add_setting("about_quality[$i][quality]", array(
		            'default' => '',
		            'sanitize_callback' => 'sanitize_text_field',
		        ));

		        $wp_customize->add_control("about_quality[$i][quality]", array(
		            'label' => __('Quality '.(string)$i+1, 'textdomain'),
		            'section' => 'about_section',
		            'type' => 'text',
		        ));
	        }

	       // Button Settings 
	         $wp_customize->add_setting("about_button", array(
	            'default' => '',
	            'sanitize_callback' => 'sanitize_text_field',
	        ));

	        $wp_customize->add_control("about_button", array(
	            'label' => __('Button', 'textdomain'),
	            'section' => 'about_section',
	            'type' => 'text',
	        ));

	       // Link Settings 
	         $wp_customize->add_setting("about_link", array(
	            'default' => '',
	            'sanitize_callback' => 'sanitize_text_field',
	        ));

	        $wp_customize->add_control("about_link", array(
	            'label' => __('Link', 'textdomain'),
	            'section' => 'about_section',
	            'type' => 'text',
	        ));


    /* About Section End */

    /* Products Section Start */

    	// Create a Customizer Section for the Products
	    $wp_customize->add_section('product_section', array(
	        'title' => __('Products', 'textdomain'),
	        'priority' => 35,
	    )); 
    	// Add settings and controls for product item

	    	// Banner Title Settings
		        $wp_customize->add_setting("product_banner", array(
		            'default' => '',
		            'sanitize_callback' => 'sanitize_text_field',
		        ));

		        $wp_customize->add_control("product_banner", array(
		            'label' => __('Banner Text', 'textdomain'),
		            'section' => 'product_section',
		            'type' => 'text',
		        ));

		        // Banner Contact Settings
		        $wp_customize->add_setting("product_contact", array(
		            'default' => '',
		            'sanitize_callback' => 'sanitize_text_field',
		        ));

		        $wp_customize->add_control("product_contact", array(
		            'label' => __('Contact', 'textdomain'),
		            'section' => 'product_section',
		            'type' => 'text',
		        ));

		        // Product Heading Settings
		        $wp_customize->add_setting("product_heading", array(
		            'default' => '',
		            'sanitize_callback' => 'sanitize_text_field',
		        ));

		        $wp_customize->add_control("product_heading", array(
		            'label' => __('Heading', 'textdomain'),
		            'section' => 'product_section',
		            'type' => 'text',
		        ));

		        // Product Link Settings
		        $wp_customize->add_setting("product_link", array(
		            'default' => '',
		            'sanitize_callback' => 'sanitize_text_field',
		        ));

		        $wp_customize->add_control("product_link", array(
		            'label' => __('Link', 'textdomain'),
		            'section' => 'product_section',
		            'type' => 'text',
		        ));

    /* Products Section End */


    /* Services Section Start */
    	
    	// Create a Customizer Section for the Services
	    $wp_customize->add_section('services_section', array(
	        'title' => __('Services', 'textdomain'),
	        'priority' => 36,
	    )); 

    	// Add settings and controls for about item 
	    	for ($i=0; $i < 2 ; $i++) { 
	    		// Image Settings 
		        $wp_customize->add_setting("services_image[$i][image]", array(
		            'default' => '',
		            'sanitize_callback' => 'esc_url_raw',
		        ));

		        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "services_image[$i][image]", array(
		            'label' => __('Services Image '.(string)$i+1, 'textdomain'),
		            'section' => 'services_section',
		        )));
	
	    	}
	    	// Heading Settings
	        $wp_customize->add_setting("services_heading", array(
	            'default' => '',
	            'sanitize_callback' => 'sanitize_text_field',
	        ));

	        $wp_customize->add_control("services_heading", array(
	            'label' => __('Heading', 'textdomain'),
	            'section' => 'services_section',
	            'type' => 'text',
	        ));
	        // Description Settings
	        $wp_customize->add_setting("services_description", array(
	            'default' => '',
	            'sanitize_callback' => 'sanitize_text_field',
	        ));

	        $wp_customize->add_control("services_description", array(
	            'label' => __('Description', 'textdomain'),
	            'section' => 'services_section',
	            'type' => 'textarea',
	        ));
	        // Quality Settings
		        for ($i=0; $i < 4 ; $i++) { 
		        	// Quality Icon
		        	 $wp_customize->add_setting("services_quality[$i][icon]", array(
		            'default' => '',
		            'sanitize_callback' => 'sanitize_text_field',
			        ));

			        $wp_customize->add_control("services_quality[$i][icon]", array(
			            'label' => __('Quality Icon '.(string)$i+1, 'textdomain'),
			            'section' => 'services_section',
			            'type' => 'text',
			        ));

		        	// Quality Heading
		        	 $wp_customize->add_setting("services_quality[$i][heading]", array(
		            'default' => '',
		            'sanitize_callback' => 'sanitize_text_field',
			        ));

			        $wp_customize->add_control("services_quality[$i][heading]", array(
			            'label' => __('Quality Heading '.(string)$i+1, 'textdomain'),
			            'section' => 'services_section',
			            'type' => 'text',
			        ));

			        // Quality Description
			        $wp_customize->add_setting("services_quality[$i][description]", array(
		            'default' => '',
		            'sanitize_callback' => 'sanitize_text_field',
			        ));

			        $wp_customize->add_control("services_quality[$i][description]", array(
			            'label' => __('Quality Description '.(string)$i+1, 'textdomain'),
			            'section' => 'services_section',
			            'type' => 'textarea',
			        ));


	        }

    /* Services Section End */

    /* Testimonial Settings Start */
    	// Create a Customizer Section for the testimonial
	    $wp_customize->add_section('testimonial_section', array(
	        'title' => __('Testimonial', 'textdomain'),
	        'priority' => 37,
	    ));

        // Add settings and controls for heading
        $wp_customize->add_setting("testimonial_heading", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("testimonial_heading", array(
            'label' => __('Heading', 'textdomain'),
            'section' => 'testimonial_section',
            'type' => 'text',
        ));

    /* Testimonial Settings End */

     /* Subsription Settings Start */
    	// Create a Customizer Section for the subscription
	    $wp_customize->add_section('subscription_section', array(
	        'title' => __('Subscription', 'textdomain'),
	        'priority' => 38,
	    ));

        // Add settings and controls for heading
        $wp_customize->add_setting("subscription_heading", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("subscription_heading", array(
            'label' => __('Heading', 'textdomain'),
            'section' => 'subscription_section',
            'type' => 'text',
        ));

        // Add settings and controls for email
        $wp_customize->add_setting("subscription_email", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("subscription_email", array(
            'label' => __('Email', 'textdomain'),
            'section' => 'subscription_section',
            'type' => 'text',
        ));

    /* Subscription Settings End */

 

}
add_action('customize_register', 'customization_settings');

// Custom Post Type Product

function custom_post_type_products() {
    $labels = array(
        'name'               => 'Products',
        'singular_name'      => 'Product',
        'menu_name'          => 'Products',
        'name_admin_bar'     => 'Product',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Product',
        'edit_item'          => 'Edit Product',
        'view_item'          => 'View Product',
        'all_items'          => 'All Products',
        'search_items'       => 'Search Products',
        'parent_item_colon'  => 'Parent Products:',
        'not_found'          => 'No products found',
        'not_found_in_trash' => 'No products found in trash'
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'products'), 
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => null,
        'menu_icon'          => 'dashicons-products', 
        'supports'           => array('title', 'editor', 'thumbnail')
    );

    register_post_type('product', $args);
}
add_action('init', 'custom_post_type_products');

// Custom Post Type Testimonial

function custom_post_type_testimonials() {
    $labels = array(
        'name'               => 'Testimonials',
        'singular_name'      => 'Testimonial',
        'menu_name'          => 'Testimonials',
        'name_admin_bar'     => 'Testimonial',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Testimonial',
        'edit_item'          => 'Edit Testimonial',
        'view_item'          => 'View Testimonial',
        'all_items'          => 'All Testimonials',
        'search_items'       => 'Search Testimonials',
        'parent_item_colon'  => 'Parent Testimonials:',
        'not_found'          => 'No testimonials found',
        'not_found_in_trash' => 'No testimonials found in trash'
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'testimonials'), 
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => null,
        'menu_icon'          => 'dashicons-testimonial', 
        'supports'           => array('title', 'editor', 'thumbnail')
    );

    register_post_type('testimonial', $args);
}
add_action('init', 'custom_post_type_testimonials');

?>
