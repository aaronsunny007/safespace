<?php get_header(); ?>
<main id="content" class="ss-wrap ss-prose">
<?php while ( have_posts() ) : the_post(); $id = get_the_ID(); ?>
	<nav class="ss-breadcrumb" aria-label="Breadcrumb">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> ›
		<a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">Resources</a> ›
		<span aria-current="page"><?php the_title(); ?></span>
	</nav>
	<h1><?php the_title(); ?></h1>
	<?php if ( function_exists( 'ss_status_label' ) ) : ?>
		<p><?php echo ss_status_label( $id ); ?></p>
		<p><strong><?php echo esc_html( get_the_excerpt() ); ?></strong></p>
		<?php the_content(); ?>
		<section class="ss-record" aria-labelledby="ss-record-title">
			<h2 id="ss-record-title">How this was checked</h2>
			<dl>
				<dt>Source</dt>
				<dd><a href="<?php echo esc_url( get_post_meta( $id, 'ss_source_url', true ) ); ?>"><?php echo esc_html( get_post_meta( $id, 'ss_source_name', true ) ); ?></a></dd>
				<dt>Owner</dt>
				<dd><?php the_author(); ?></dd>
				<dt>Last reviewed</dt>
				<dd><?php echo esc_html( ss_date( get_post_meta( $id, 'ss_last_reviewed', true ) ) ); ?></dd>
				<dt>Next review</dt>
				<dd><?php echo esc_html( ss_date( get_post_meta( $id, 'ss_next_review', true ) ) ); ?></dd>
				<dt>For</dt>
				<dd><?php echo esc_html( ss_term_names( $id, 'ss_audience' ) ); ?></dd>
			</dl>
		</section>
		<?php $related = ss_related( $id ); if ( $related ) : ?>
			<h2>Related resources</h2>
			<ul class="ss-cards"><?php foreach ( $related as $item ) { echo ss_card( $item->ID ); } ?></ul>
		<?php endif; ?>
	<?php else : the_content(); endif; ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
