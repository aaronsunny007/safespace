<?php get_header(); ?>
<main id="content" class="ss-home">
<?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
</main>
<?php get_footer(); ?>
