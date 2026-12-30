<?php get_header(); ?>
<main id="content" class="ss-wrap ss-prose">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
	<h1><?php the_title(); ?></h1>
	<?php the_content(); ?>
<?php endwhile; else : ?>
	<h1>Page not found</h1>
	<p>Try the <a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">resource library</a>.</p>
<?php endif; ?>
</main>
<?php get_footer(); ?>
