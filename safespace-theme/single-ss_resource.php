<?php get_header(); ?>
<main id="content">
<?php while ( have_posts() ) : the_post(); $id = get_the_ID(); ?>
	<?php if ( ! function_exists( 'ss_status_label' ) ) : ?>
		<div class="ss-wrap"><h1><?php the_title(); ?></h1><?php the_content(); ?></div>
	<?php continue; endif; ?>
	<header class="ss-article-head">
		<div class="ss-wrap">
			<div>
				<nav class="ss-breadcrumb" aria-label="Breadcrumb">
					<ol>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
						<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>">Guidance</a></li>
						<li aria-current="page"><?php the_title(); ?></li>
					</ol>
				</nav>
				<h1><?php the_title(); ?></h1>
				<p class="ss-standfirst"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<p><?php echo ss_status_label( $id ); ?> <span class="ss-article-head__meta"><?php echo esc_html( ss_term_names( $id, 'ss_type' ) . ' for ' . ss_term_names( $id, 'ss_audience' ) ); ?></span></p>
			</div>
			<div class="ss-article-head__art" aria-hidden="true"><?php echo ss_resource_art( $id, 'large' ); ?></div>
		</div>
	</header>
	<div class="ss-wrap ss-article">
		<article class="ss-article__body ss-type-<?php echo esc_attr( sanitize_title( ss_term_names( $id, 'ss_type' ) ) ); ?>"><?php the_content(); ?></article>
		<aside class="ss-article__side">
			<section class="ss-support" aria-labelledby="ss-support-title">
				<h2 id="ss-support-title">Need to talk to someone?</h2>
				<p>In an emergency call <a href="tel:999">999</a>. Under 19? Childline is free on <a href="tel:08001111">0800 1111</a>.</p>
				<p><a href="<?php echo esc_url( home_url( '/get-help/' ) ); ?>">All support services</a></p>
			</section>
			<section class="ss-record" aria-labelledby="ss-record-title">
				<h2 id="ss-record-title">Source and review</h2>
				<dl>
					<dt>Source</dt>
					<dd><a href="<?php echo esc_url( get_post_meta( $id, 'ss_source_url', true ) ); ?>"><?php echo esc_html( get_post_meta( $id, 'ss_source_name', true ) ); ?></a></dd>
					<dt>Owner</dt>
					<dd><?php the_author(); ?></dd>
					<dt>Last reviewed</dt>
					<dd><?php echo esc_html( ss_date( get_post_meta( $id, 'ss_last_reviewed', true ) ) ); ?></dd>
					<dt>Next review</dt>
					<dd><?php echo esc_html( ss_date( get_post_meta( $id, 'ss_next_review', true ) ) ); ?></dd>
				</dl>
				<p class="ss-note">Demonstration review data. Not verified by a safeguarding professional.</p>
			</section>
		</aside>
	</div>
	<?php $related = ss_related( $id ); if ( $related ) : ?>
		<section class="ss-wrap ss-section" aria-labelledby="ss-related-title">
			<h2 id="ss-related-title">Related guidance</h2>
			<ul class="ss-cards"><?php foreach ( $related as $item ) { echo ss_card( $item->ID ); } ?></ul>
		</section>
	<?php endif; ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
