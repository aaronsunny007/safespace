<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<a class="ss-skip" href="#content">Skip to content</a>
<?php wp_body_open(); ?>
<header class="ss-header">
	<div class="ss-wrap">
		<a class="ss-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">SafeSpace</a>
		<button type="button" class="ss-button ss-menu-button" aria-expanded="false" aria-controls="ss-nav">Menu</button>
		<nav class="ss-nav" id="ss-nav" aria-label="Main">
			<?php // The name covers a demo where WordPress drops the location while switching themes.
			wp_nav_menu( array( 'menu' => has_nav_menu( 'ss-primary' ) ? '' : 'SafeSpace header', 'theme_location' => 'ss-primary', 'container' => false, 'fallback_cb' => false ) ); ?>
		</nav>
	</div>
</header>
<script>
(function () {
	var button = document.querySelector('.ss-menu-button'), nav = document.getElementById('ss-nav');
	document.documentElement.className += ' ss-js';
	function set(open) { nav.classList.toggle('is-open', open); button.setAttribute('aria-expanded', open); }
	button.addEventListener('click', function () { set(!nav.classList.contains('is-open')); });
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && nav.classList.contains('is-open')) { set(false); button.focus(); }
	});
})();
</script>
