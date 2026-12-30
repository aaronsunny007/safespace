<?php
get_header();
$art = array( 'teachers' => 'audience-teachers', 'parents' => 'audience-parents', 'young-people' => 'audience-young-people', 'resources' => 'topic-artificial-intelligence' );
?>
<main id="content">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); $slug = get_post_field( 'post_name' ); ?>
	<header class="ss-banner ss-banner--<?php echo esc_attr( $slug ); ?>">
		<div class="ss-wrap">
			<h1><?php the_title(); ?></h1>
			<?php echo isset( $art[ $slug ] ) ? ss_art( $art[ $slug ] ) : ''; ?>
		</div>
	</header>
	<div class="ss-wrap ss-page ss-page--<?php echo esc_attr( $slug ); ?>"><?php the_content(); ?></div>
<?php endwhile; else : ?>
	<div class="ss-wrap ss-empty">
		<?php echo ss_art( 'empty' ); ?>
		<h1>Page not found</h1>
		<p>Try the <a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">resource library</a>.</p>
	</div>
<?php endif; ?>
</main>
<?php get_footer(); ?>
