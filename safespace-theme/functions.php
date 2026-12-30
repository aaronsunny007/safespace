<?php
add_action( 'after_setup_theme', function () {
	register_nav_menu( 'ss-primary', 'SafeSpace header' );
} );

// The parent's styles would override ours, and this theme draws its own header and footer.
add_filter( 'hello_elementor_enqueue_style', '__return_false' );
add_filter( 'hello_elementor_enqueue_theme_style', '__return_false' );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'safespace', get_stylesheet_uri(), array(), filemtime( get_stylesheet_directory() . '/style.css' ) );
} );

// One description per page: the summary if there is one, else the site tagline.
add_filter( 'hello_elementor_description_meta_tag', '__return_false' );
add_action( 'wp_head', function () {
	$text = is_singular() ? get_post_field( 'post_excerpt', get_queried_object_id() ) : '';
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $text ? $text : get_bloginfo( 'description' ) ) );
} );
