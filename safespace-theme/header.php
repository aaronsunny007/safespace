<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#12372a">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<a class="ss-skip" href="#content">Skip to content</a>
<?php wp_body_open(); ?>
<header class="ss-header">
	<div class="ss-wrap">
		<a class="ss-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo ss_art( 'mark' ); ?><span>SafeSpace</span></a>
		<button type="button" class="ss-menu-button" aria-expanded="false" aria-controls="ss-nav"><span class="ss-menu-button__bars" aria-hidden="true"></span>Menu</button>
		<nav class="ss-nav" id="ss-nav" aria-label="Main">
			<?php
			// The name covers a demo where WordPress drops the location while switching themes.
			wp_nav_menu( array( 'menu' => has_nav_menu( 'ss-primary' ) ? '' : 'SafeSpace header', 'theme_location' => 'ss-primary', 'container' => false, 'fallback_cb' => false ) );
			?>
		</nav>
	</div>
</header>
