<?php
/** SafeSpace theme: artwork, assets and page chrome. Data and queries live in the SafeSpace Core plugin. */

/** An illustration from art/, inlined so its layers can move. Decorative unless given a description. */
function ss_art( $name, $alt = '', $class = '' ) {
	$file = get_stylesheet_directory() . '/art/' . sanitize_file_name( $name ) . '.svg';
	if ( ! is_readable( $file ) ) {
		return '';
	}
	$label = $alt ? ' role="img" aria-label="' . esc_attr( $alt ) . '"' : ' aria-hidden="true"';
	return str_replace( '<svg ', '<svg class="' . esc_attr( trim( 'ss-art ' . $class ) ) . '"' . $label . ' ', file_get_contents( $file ) );
}

// [ss_art name="hero" alt="..."] lets editors place or swap artwork in the page editor.
add_shortcode( 'ss_art', function ( $atts ) {
	$atts = shortcode_atts( array( 'name' => '', 'alt' => '', 'class' => '' ), $atts );
	return ss_art( $atts['name'], $atts['alt'], $atts['class'] );
} );

function ss_topic_slug( $post_id ) {
	$terms = get_the_terms( $post_id, 'ss_topic' );
	return $terms && ! is_wp_error( $terms ) ? $terms[0]->slug : '';
}

/** A featured image set in the editor wins; otherwise the resource's own artwork, then its topic's. */
function ss_resource_art( $post_id, $size = 'medium_large' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, $size, array( 'loading' => 'lazy', 'alt' => '' ) );
	}
	$own = ss_art( 'resource-' . get_post_field( 'post_name', $post_id ) );
	if ( $own ) {
		return $own;
	}
	$topic = ss_art( 'topic-' . ss_topic_slug( $post_id ) );
	return $topic ? $topic : ss_art( 'empty' );
}

add_filter( 'ss_card_art', function ( $html, $post_id ) {
	return ss_resource_art( $post_id );
}, 10, 2 );
add_filter( 'ss_topic_art', function ( $html, $slug ) {
	$art = ss_art( 'topic-' . $slug );
	return $art ? $art : ss_art( 'empty' );
}, 10, 2 );
add_filter( 'ss_empty_art', function () {
	return ss_art( 'empty' );
} );

/** Sensitive subjects get a still, quiet page. */
add_filter( 'body_class', function ( $classes ) {
	if ( is_singular( 'ss_resource' ) && in_array( ss_topic_slug( get_the_ID() ), array( 'bullying', 'reporting' ), true ) ) {
		$classes[] = 'ss-calm';
	}
	return $classes;
} );

add_action( 'after_setup_theme', function () {
	register_nav_menu( 'ss-primary', 'SafeSpace header' );
	add_theme_support( 'post-thumbnails' );
} );

// The parent's styles would override ours, and this theme draws its own header and footer.
add_filter( 'hello_elementor_enqueue_style', '__return_false' );
add_filter( 'hello_elementor_enqueue_theme_style', '__return_false' );

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_stylesheet_directory();
	wp_enqueue_style( 'safespace', get_stylesheet_uri(), array(), filemtime( $dir . '/style.css' ) );
	wp_enqueue_script( 'safespace', get_stylesheet_directory_uri() . '/assets/site.js', array(), filemtime( $dir . '/assets/site.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
} );

add_action( 'wp_head', function () {
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_stylesheet_directory_uri() . '/art/mark.svg' ) );
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_stylesheet_directory_uri() . '/fonts/bricolage.woff2' ) );
} );

// One description per page: the summary if there is one, else the site tagline.
add_filter( 'hello_elementor_description_meta_tag', '__return_false' );
add_action( 'wp_head', function () {
	$text = is_singular() ? get_post_field( 'post_excerpt', get_queried_object_id() ) : '';
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $text ? $text : get_bloginfo( 'description' ) ) );
} );
