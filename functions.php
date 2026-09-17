<?php
/**
 * Willies functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Willies
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function willies_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on Willies, use a find and replace
		* to change 'willies' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'willies', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'willies' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'willies_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'willies_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function willies_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'willies_content_width', 640 );
}
add_action( 'after_setup_theme', 'willies_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function willies_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'willies' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'willies' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'willies_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function willies_scripts() {
	$theme_uri = get_template_directory_uri();

	$styles = array(
		'willies-bootstrap'              => '/assets/css/bootstrap.css',
		'willies-animate'                => '/assets/css/animate.css',
		'willies-flaticon'               => '/assets/css/flaticon.css',
		'willies-line-awesome'           => '/assets/css/line-awesome.css',
		'willies-jquery-ui'              => '/assets/css/jquery-ui.css',
		'willies-owl'                    => '/assets/css/owl.css',
		'willies-fancybox'               => '/assets/css/jquery.fancybox.min.css',
		'willies-revolution-settings'    => '/assets/plugins/revolution/css/settings.css',
		'willies-revolution-layers'      => '/assets/plugins/revolution/css/layers.css',
		'willies-revolution-navigation'  => '/assets/plugins/revolution/css/navigation.css',
		'willies-color-switcher'         => '/assets/css/color-switcher-design.css',
		'willies-main-style'             => '/assets/css/style.css',
		'willies-responsive'             => '/assets/css/responsive.css',
		'willies-color-theme'            => '/assets/css/color-themes/default-theme.css',
	);

	foreach ( $styles as $handle => $src ) {
		wp_enqueue_style( $handle, $theme_uri . $src, array(), _S_VERSION );
	}

	wp_enqueue_style( 'willies-style', get_stylesheet_uri(), array( 'willies-main-style' ), _S_VERSION );
	wp_style_add_data( 'willies-style', 'rtl', 'replace' );

	wp_enqueue_script( 'jquery' );
	wp_add_inline_script( 'jquery', 'window.$ = window.jQuery;', 'after' );
	wp_enqueue_script( 'willies-popper', $theme_uri . '/assets/js/popper.min.js', array(), _S_VERSION, true );
	wp_enqueue_script( 'willies-bootstrap', $theme_uri . '/assets/js/bootstrap.min.js', array( 'jquery', 'willies-popper' ), _S_VERSION, true );
	wp_enqueue_script( 'willies-revolution-tools', $theme_uri . '/assets/plugins/revolution/js/jquery.themepunch.tools.min.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'willies-revolution', $theme_uri . '/assets/plugins/revolution/js/jquery.themepunch.revolution.min.js', array( 'jquery', 'willies-revolution-tools' ), _S_VERSION, true );

	$revolution_extensions = array(
		'actions',
		'carousel',
		'kenburn',
		'layeranimation',
		'migration',
		'navigation',
		'parallax',
		'slideanims',
		'video',
	);
	$revolution_script_dependencies = array( 'jquery', 'willies-revolution' );

	foreach ( $revolution_extensions as $extension ) {
		$extension_handle = 'willies-revolution-' . $extension;
		$revolution_script_dependencies[] = $extension_handle;

		wp_enqueue_script(
			$extension_handle,
			$theme_uri . '/assets/plugins/revolution/js/extensions/revolution.extension.' . $extension . '.min.js',
			array( 'jquery', 'willies-revolution' ),
			_S_VERSION,
			true
		);
	}

	wp_enqueue_script( 'willies-main-slider', $theme_uri . '/assets/js/main-slider-script.js', $revolution_script_dependencies, _S_VERSION, true );
	wp_enqueue_script( 'willies-jquery-ui', $theme_uri . '/assets/js/jquery-ui.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'willies-fancybox', $theme_uri . '/assets/js/jquery.fancybox.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'willies-owl', $theme_uri . '/assets/js/owl.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'willies-wow', $theme_uri . '/assets/js/wow.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'willies-isotope', $theme_uri . '/assets/js/isotope.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'willies-appear', $theme_uri . '/assets/js/appear.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'willies-color-settings', $theme_uri . '/assets/js/color-settings.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'willies-validate', $theme_uri . '/assets/js/validate.js', array( 'jquery' ), _S_VERSION, true );
	wp_enqueue_script( 'willies-script', $theme_uri . '/assets/js/script.js', array( 'jquery', 'willies-owl', 'willies-validate' ), _S_VERSION, true );

	wp_enqueue_script( 'willies-navigation', $theme_uri . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_page_template( 'custom-template/submit-property.php' ) ) {
		wp_enqueue_script( 'willies-custom-js', $theme_uri . '/assets/js/custom.js', array(), _S_VERSION, true );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'willies_scripts' );

function willies_admin_assets() {
	if ( ! is_page_template( 'custom-template/submit-property.php' ) ) {
		return;
	}

	$admin_styles = array(
		'willies-admin-animate'        => '/assets/admin/css/animate.css',
		'willies-admin-bootstrap'     => '/assets/admin/css/bootstrap.css',
		'willies-admin-dropzone'      => '/assets/admin/css/dropzone.css',
		'willies-admin-flaticon'      => '/assets/admin/css/flaticon.css',
		'willies-admin-jquery-ui'     => '/assets/admin/css/jquery-ui.css',
		'willies-admin-line-awesome'  => '/assets/admin/css/line-awesome.css',
		'willies-admin-pe-icon'      => '/assets/admin/css/pe-icon-7-stroke.css',
		'willies-admin-responsive'   => '/assets/admin/css/responsive.css',
		'willies-admin-main-style'    => '/assets/admin/css/style.css',
	);

	foreach ( $admin_styles as $handle => $src ) {
		wp_enqueue_style( $handle, get_template_directory_uri() . $src, array(), _S_VERSION );
	}

	$admin_scripts = array(
		'willies-admin-appear'     => '/assets/admin/js/appear.js',
		'willies-admin-bootstrap'  => '/assets/admin/js/bootstrap.min.js',
		'willies-admin-dropzone'   => '/assets/admin/js/dropzone.js',
		'willies-admin-jquery-ui'  => '/assets/admin/js/jquery-ui.js',
		'willies-admin-jquery'     => '/assets/admin/js/jquery.js',
		'willies-admin-popper'     => '/assets/admin/js/popper.min.js',
		'willies-admin-script'     => '/assets/admin/js/script.js',
		'willies-admin-wow'        => '/assets/admin/js/wow.js',
	);

	wp_enqueue_script( 'jquery' );

	foreach ( $admin_scripts as $handle => $src ) {
		wp_enqueue_script( $handle, get_template_directory_uri() . $src, array( 'jquery' ), _S_VERSION, true );
	}
}
add_action( 'wp_enqueue_scripts', 'willies_admin_assets', 20 );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

add_action('acf/init', function() {
  if( function_exists('acf_add_options_page') ) {

    acf_add_options_page(array(
        'page_title'    => 'Theme General Settings',
        'menu_title'    => 'Theme Settings',
        'menu_slug'     => 'theme-general-settings',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));

  }
});
//valid rating (comment)
function willies_preprocess_comment($commentdata){
	if(isset($_POST["rating"])) {
		$rating = intval($_POST["rating"]);
		if($rating < 1 || $rating > 5) {
			wp_die('Invalid rating value. Please select a rating between 1 and 5.');
		} 

	} else {
		wp_die('Rating is required. Please select a rating.');
	}

	return $commentdata;

} 

add_filter('preprocess_comment', 'willies_preprocess_comment');

//save to comment database
add_action('comment_post', 'willies_save_comment_rating');

function willies_save_comment_rating($comment_id) {
	if(isset($_POST["rating"])) {
		$rating = intval($_POST["rating"]);
		if($rating >= 1 && $rating <= 5) {
			update_comment_meta($comment_id, 'rating', $rating);
		}
	}

}
function custom_property_search_filter($query) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$post_type = $query->get('post_type');
	$is_property_query = $query->is_post_type_archive('property') || 'property' === $post_type;

	if ( ! $is_property_query ) {
		return;
	}

	$tax_query  = array('relation' => 'AND');
	$meta_query = array('relation' => 'AND');

		//1. Lọc theo city (Custom Field: property_city)
		if ( ! empty( $_GET['property_city'] ) && 'Any' !== $_GET['property_city'] ) {
			$meta_query[] = array( 
				'key' => 'property_city',
				'value' => sanitize_text_field( wp_unslash( $_GET['property_city'] ) ),
				'compare' => '=',
			);
		}
        //2. Lọc property theo status
		if ( ! empty( $_GET['property_status'] ) ) {
			//['sale']
			$status_array = array_map(
				'sanitize_text_field',
				(array) wp_unslash( $_GET['property_status'] )
			);
			$status_query = array('relation' => 'OR');

			foreach ( $status_array as $status ) {
				if ( '' !== $status ) {
					$status_query[] = array(
						'key'     => 'property_status',
						'value'   => $status,
						'compare' => 'LIKE',
					);
				}
			}

			if ( count( $status_query ) > 1 ) {
				$meta_query[] = $status_query;
			}
		}
		//3. Lọc theo Property Type (Tax)
		if ( ! empty( $_GET['property_category'] ) && 'Any' !== $_GET['property_category'] ) {
			
			$tax_query[] = array( 
				'taxonomy' => 'property-type',
				'field' => 'slug',
				'terms' => sanitize_title( wp_unslash( $_GET['property_category'] ) ),
			);
		}

		//Đặt lại tax query nếu có điều kiện
		if(count($tax_query) > 1) {
			$query->set('tax_query', $tax_query);
		}
		//Đặt lại meta query nếu có điều kiện
		if(count($meta_query) > 1) {
			$query->set('meta_query', $meta_query);
		}
}
add_action( 'pre_get_posts', 'custom_property_search_filter' );























