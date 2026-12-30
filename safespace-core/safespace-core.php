<?php
/**
 * Plugin Name: SafeSpace Core
 * Description: Resource records, review status, library search, review register and demo banner.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require __DIR__ . '/status.php';

const SS_TAXONOMIES = array(
	'ss_audience' => array( 'Audiences', 'Audience' ),
	'ss_topic'    => array( 'Topics', 'Topic' ),
	'ss_type'     => array( 'Resource types', 'Resource type' ),
);

const SS_FIELDS = array(
	'ss_source_name'   => 'Source name',
	'ss_source_url'    => 'Source link',
	'ss_last_reviewed' => 'Last reviewed',
	'ss_next_review'   => 'Next review',
);

add_action( 'init', 'ss_register' );
function ss_register() {
	register_post_type( 'ss_resource', array(
		'labels'      => array(
			'name'          => 'Resources',
			'singular_name' => 'Resource',
			'add_new_item'  => 'Add resource',
			'edit_item'     => 'Edit resource',
		),
		'public'      => true,
		'has_archive' => false, // /resources/ is a normal page holding [ss_library].
		'rewrite'     => array( 'slug' => 'resources', 'with_front' => false ),
		'menu_icon'   => 'dashicons-shield',
		// Classic edit screen, so missing-field notices show straight after saving.
		'supports'    => array( 'title', 'editor', 'excerpt', 'author', 'revisions', 'thumbnail' ),
	) );

	foreach ( SS_TAXONOMIES as $slug => $names ) {
		register_taxonomy( $slug, 'ss_resource', array(
			'labels'            => array( 'name' => $names[0], 'singular_name' => $names[1] ),
			'hierarchical'      => true, // Tick boxes in the editor.
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
		) );
	}
}

/* Editor fields */

add_action( 'add_meta_boxes_ss_resource', function () {
	add_meta_box( 'ss_review', 'Source and review (required)', 'ss_review_box', 'ss_resource', 'normal', 'high' );
} );

function ss_review_box( $post ) {
	wp_nonce_field( 'ss_review', 'ss_review_nonce' );
	echo '<p>The summary goes in the Excerpt box. The owner is the Author. Tick at least one audience, topic and type.</p>';
	foreach ( SS_FIELDS as $key => $label ) {
		$type = 'ss_source_url' === $key ? 'url' : ( 'ss_source_name' === $key ? 'text' : 'date' );
		printf(
			'<p><label for="%1$s"><strong>%2$s</strong></label><br><input type="%3$s" id="%1$s" name="%1$s" value="%4$s" class="widefat"></p>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( $type ),
			esc_attr( get_post_meta( $post->ID, $key, true ) )
		);
	}
}

/** Names of the required fields a resource is still missing. */
function ss_missing_fields( $post_id ) {
	$missing = array();
	if ( '' === trim( get_post_field( 'post_title', $post_id ) ) ) {
		$missing[] = 'Title';
	}
	if ( '' === trim( get_post_field( 'post_excerpt', $post_id ) ) ) {
		$missing[] = 'Summary (Excerpt)';
	}
	foreach ( SS_TAXONOMIES as $slug => $names ) {
		if ( ! get_the_terms( $post_id, $slug ) ) {
			$missing[] = $names[1];
		}
	}
	foreach ( SS_FIELDS as $key => $label ) {
		if ( '' === (string) get_post_meta( $post_id, $key, true ) ) {
			$missing[] = $label;
		}
	}
	$last = get_post_meta( $post_id, 'ss_last_reviewed', true );
	$next = get_post_meta( $post_id, 'ss_next_review', true );
	if ( $last && $next && $next < $last ) {
		$missing[] = 'Next review must not be before Last reviewed';
	}
	return $missing;
}

add_action( 'save_post_ss_resource', 'ss_save', 10, 2 );
function ss_save( $post_id, $post ) {
	if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( isset( $_POST['ss_review_nonce'] )
		&& wp_verify_nonce( sanitize_key( $_POST['ss_review_nonce'] ), 'ss_review' )
		&& current_user_can( 'edit_post', $post_id ) ) {
		foreach ( SS_FIELDS as $key => $label ) {
			$value = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
			if ( 'ss_source_url' === $key ) {
				$value = esc_url_raw( $value, array( 'http', 'https' ) );
			} elseif ( 'ss_source_name' === $key ) {
				$value = sanitize_text_field( $value );
			} else {
				$value = ss_is_date( $value ) ? $value : '';
			}
			update_post_meta( $post_id, $key, wp_slash( $value ) );
		}
	}

	// An incomplete resource can be saved, but never published.
	if ( in_array( $post->post_status, array( 'publish', 'future' ), true ) ) {
		$missing = ss_missing_fields( $post_id );
		if ( $missing ) {
			set_transient( 'ss_missing_' . get_current_user_id(), $missing, 60 );
			remove_action( 'save_post_ss_resource', 'ss_save', 10 );
			wp_update_post( array( 'ID' => $post_id, 'post_status' => 'draft' ) );
			add_action( 'save_post_ss_resource', 'ss_save', 10, 2 );
		}
	}
}

add_action( 'admin_notices', function () {
	$key     = 'ss_missing_' . get_current_user_id();
	$missing = get_transient( $key );
	if ( $missing ) {
		delete_transient( $key );
		printf(
			'<div class="notice notice-error"><p>Saved as a draft, not published. Still needed: %s.</p></div>',
			esc_html( implode( ', ', $missing ) )
		);
	}
} );

/* Public output */

function ss_today() {
	return current_time( 'Y-m-d' );
}

function ss_post_status( $post_id ) {
	return ss_review_status( get_post_meta( $post_id, 'ss_next_review', true ), ss_today() );
}

function ss_status_label( $post_id ) {
	$status = ss_post_status( $post_id );
	return sprintf( '<span class="ss-status ss-status--%s">%s</span>', esc_attr( $status ), esc_html( SS_STATUS_LABELS[ $status ] ) );
}

function ss_date( $ymd ) {
	return ss_is_date( $ymd ) ? mysql2date( 'j F Y', $ymd ) : 'Not set';
}

function ss_term_names( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	return $terms && ! is_wp_error( $terms ) ? implode( ', ', wp_list_pluck( $terms, 'name' ) ) : '';
}

function ss_card( $post_id ) {
	// The theme supplies the picture, so the data still works under any other theme.
	$art = apply_filters( 'ss_card_art', '', $post_id );
	return sprintf(
		'<li class="ss-card">%1$s<div class="ss-card__body"><p class="ss-card__meta"><span>%2$s</span> <span>%3$s</span></p><h3><a href="%4$s">%5$s</a></h3><p>%6$s</p><p class="ss-card__foot">%7$s <span class="ss-card__for">For %8$s</span></p></div></li>',
		$art ? '<div class="ss-card__art" aria-hidden="true">' . $art . '</div>' : '',
		esc_html( ss_term_names( $post_id, 'ss_topic' ) ),
		esc_html( ss_term_names( $post_id, 'ss_type' ) ),
		esc_url( get_permalink( $post_id ) ),
		esc_html( get_the_title( $post_id ) ),
		esc_html( get_post_field( 'post_excerpt', $post_id ) ),
		ss_status_label( $post_id ),
		esc_html( ss_term_names( $post_id, 'ss_audience' ) )
	);
}

/** A query-string value as a plain string, or ''. */
function ss_query_value( $key ) {
	return isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : '';
}

function ss_library_url() {
	$page = get_page_by_path( 'resources' );
	return $page ? get_permalink( $page ) : home_url( '/resources/' );
}

/** [ss_library] or [ss_library audience="teachers"]. A fixed audience cannot be changed from the URL. */
add_shortcode( 'ss_library', function ( $atts ) {
	$atts    = shortcode_atts( array( 'audience' => '' ), $atts );
	$chosen  = array();
	$filters = SS_TAXONOMIES;
	$search  = ss_query_value( 'ss_q' );
	$query   = array(
		'post_type'   => 'ss_resource',
		'post_status' => 'publish',
		'numberposts' => 100, // shortcut: no paging, add it past 100 resources.
		'orderby'     => 'title',
		'order'       => 'ASC',
		'tax_query'   => array(),
	);
	if ( '' !== $search ) {
		$query['s']       = $search;
		$query['orderby'] = 'relevance';
		$query['order']   = 'DESC';
	}
	foreach ( SS_TAXONOMIES as $taxonomy => $names ) {
		$chosen[ $taxonomy ] = sanitize_title( ss_query_value( $taxonomy ) );
		if ( 'ss_audience' === $taxonomy && $atts['audience'] ) {
			$chosen[ $taxonomy ] = $atts['audience'];
			unset( $filters[ $taxonomy ] );
		}
		if ( $chosen[ $taxonomy ] ) {
			$query['tax_query'][] = array( 'taxonomy' => $taxonomy, 'field' => 'slug', 'terms' => $chosen[ $taxonomy ] );
		}
	}
	$posts = get_posts( $query );
	$url   = get_permalink();

	// Each active filter, linking to the same search without it.
	$values = array_filter( array( 'ss_q' => $search ) + array_intersect_key( $chosen, $filters ), 'strlen' );
	$chips  = array();
	foreach ( $values as $key => $value ) {
		$term    = 'ss_q' === $key ? null : get_term_by( 'slug', $value, $key );
		$label   = $term ? $term->name : $value;
		$rest    = array_diff_key( $values, array( $key => 1 ) );
		$chips[] = array( $label, add_query_arg( array_map( 'rawurlencode', $rest ), $url ) . '#results' );
	}

	ob_start();
	?>
	<form class="ss-filters" method="get" action="<?php echo esc_url( $url ); ?>#results" role="search" aria-label="Filter resources">
		<div class="ss-filters__search">
			<label for="ss_q">Search guidance</label>
			<input type="search" id="ss_q" name="ss_q" value="<?php echo esc_attr( $search ); ?>" placeholder="Try bullying or passwords">
			<button type="submit" class="ss-button">Search</button>
		</div>
		<button type="button" class="ss-filters__toggle" aria-expanded="false" aria-controls="ss-filter-fields">Filters</button>
		<div class="ss-filters__fields" id="ss-filter-fields">
			<?php foreach ( $filters as $taxonomy => $names ) : ?>
				<p><label for="<?php echo esc_attr( $taxonomy ); ?>"><?php echo esc_html( $names[1] ); ?></label>
				<select id="<?php echo esc_attr( $taxonomy ); ?>" name="<?php echo esc_attr( $taxonomy ); ?>">
					<option value="">All</option>
					<?php foreach ( get_terms( array( 'taxonomy' => $taxonomy ) ) as $term ) : ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $chosen[ $taxonomy ], $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
					<?php endforeach; ?>
				</select></p>
			<?php endforeach; ?>
			<button type="submit" class="ss-button ss-button--quiet">Apply filters</button>
		</div>
	</form>
	<div class="ss-results" id="results">
		<div class="ss-results__head">
			<h2 class="ss-count"><?php echo esc_html( sprintf( _n( '%d resource', '%d resources', count( $posts ) ), count( $posts ) ) ); ?></h2>
			<?php if ( $chips ) : ?>
				<ul class="ss-chips" aria-label="Active filters">
					<?php foreach ( $chips as $chip ) : ?>
						<li><a href="<?php echo esc_url( $chip[1] ); ?>"><span class="screen-reader-text">Remove filter </span><?php echo esc_html( $chip[0] ); ?> <span aria-hidden="true">×</span></a></li>
					<?php endforeach; ?>
					<li><a class="ss-chips__clear" href="<?php echo esc_url( $url ); ?>">Clear all</a></li>
				</ul>
			<?php endif; ?>
		</div>
		<?php if ( $posts ) : ?>
			<ul class="ss-cards"><?php foreach ( $posts as $post ) { echo ss_card( $post->ID ); } ?></ul>
		<?php else : ?>
			<div class="ss-empty">
				<?php echo apply_filters( 'ss_empty_art', '' ); ?>
				<p>Nothing matches. Try a shorter keyword, set a filter back to All, or <a href="<?php echo esc_url( $url ); ?>">clear the search</a>.</p>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
} );

/** [ss_search]: a search box that lands in the library. */
add_shortcode( 'ss_search', function () {
	return '<form class="ss-search" method="get" action="' . esc_url( ss_library_url() ) . '#results" role="search">'
		. '<label for="ss-home-q">Search the guidance</label><div><input type="search" id="ss-home-q" name="ss_q" placeholder="Try bullying or passwords">'
		. '<button type="submit" class="ss-button">Search</button></div></form>';
} );

/** [ss_topics]: every topic that has resources, linking to the filtered library. */
add_shortcode( 'ss_topics', function () {
	$items = '';
	foreach ( get_terms( array( 'taxonomy' => 'ss_topic' ) ) as $term ) {
		$art    = apply_filters( 'ss_topic_art', '', $term->slug );
		$items .= sprintf(
			'<li class="ss-topic"><a href="%s">%s<strong>%s</strong><span>%s</span><span class="ss-topic__count">%s</span></a></li>',
			esc_url( add_query_arg( 'ss_topic', $term->slug, ss_library_url() ) . '#results' ),
			$art ? '<span class="ss-topic__art" aria-hidden="true">' . $art . '</span>' : '',
			esc_html( $term->name ),
			esc_html( $term->description ),
			esc_html( sprintf( _n( '%d resource', '%d resources', $term->count ), $term->count ) )
		);
	}
	return '<ul class="ss-topics">' . $items . '</ul>';
} );

/** [ss_featured slugs="a,b"]: the chosen resources in that order, else the four newest. */
add_shortcode( 'ss_featured', function ( $atts ) {
	$atts  = shortcode_atts( array( 'slugs' => '' ), $atts );
	$slugs = array_filter( array_map( 'sanitize_title', explode( ',', $atts['slugs'] ) ) );
	$query = array( 'post_type' => 'ss_resource', 'numberposts' => 4 );
	$posts = $slugs ? get_posts( $query + array( 'post_name__in' => $slugs, 'orderby' => 'post_name__in' ) ) : array();
	$posts = $posts ? $posts : get_posts( $query );
	return '<ul class="ss-cards ss-cards--featured">' . implode( '', array_map( 'ss_card', wp_list_pluck( $posts, 'ID' ) ) ) . '</ul>';
} );

/** Up to three other resources on the same topic. */
function ss_related( $post_id ) {
	$topics = wp_get_post_terms( $post_id, 'ss_topic', array( 'fields' => 'ids' ) );
	if ( ! $topics || is_wp_error( $topics ) ) {
		return array();
	}
	return get_posts( array(
		'post_type'    => 'ss_resource',
		'numberposts'  => 3,
		'post__not_in' => array( $post_id ),
		'tax_query'    => array( array( 'taxonomy' => 'ss_topic', 'terms' => $topics ) ),
	) );
}

/* Demonstration banner, in the plugin so it survives a theme change. */
add_action( 'wp_body_open', function () {
	$page = get_page_by_path( 'get-help' );
	echo '<div class="ss-demo-banner"><p><strong>SafeSpace is a demonstration, not a support service.</strong> Nobody monitors it. ';
	if ( $page ) {
		printf( '<a href="%s">Get real help</a>.', esc_url( get_permalink( $page ) ) );
	} else {
		echo 'In an emergency call 999.';
	}
	echo '</p></div>';
} );

/* No comments or pingbacks anywhere: nothing here invites a child to disclose. */
add_filter( 'comments_open', '__return_false' );
add_filter( 'pings_open', '__return_false' );

/* Review register */

add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=ss_resource', 'Review register', 'Review register', 'edit_others_posts', 'ss-register', 'ss_register_page' );
} );

/** One row per resource, most urgent first. */
function ss_register_rows() {
	$rows = array();
	foreach ( get_posts( array( 'post_type' => 'ss_resource', 'post_status' => 'publish', 'numberposts' => -1 ) ) as $post ) {
		$status = ss_post_status( $post->ID );
		$rows[] = array(
			'id'     => $post->ID,
			'status' => $status,
			'cells'  => array(
				SS_STATUS_LABELS[ $status ],
				$post->post_title,
				get_the_author_meta( 'display_name', $post->post_author ),
				get_post_meta( $post->ID, 'ss_last_reviewed', true ),
				get_post_meta( $post->ID, 'ss_next_review', true ),
				get_post_meta( $post->ID, 'ss_source_name', true ),
				get_post_meta( $post->ID, 'ss_source_url', true ),
			),
		);
	}
	usort( $rows, function ( $a, $b ) {
		return strcmp( $a['cells'][4], $b['cells'][4] );
	} );
	return $rows;
}

const SS_REGISTER_HEADINGS = array( 'Status', 'Resource', 'Owner', 'Last reviewed', 'Next review', 'Source', 'Source link' );

function ss_register_page() {
	$rows   = ss_register_rows();
	$counts = array_count_values( wp_list_pluck( $rows, 'status' ) );
	echo '<div class="wrap"><h1>Review register</h1><p>';
	foreach ( SS_STATUS_LABELS as $status => $label ) {
		printf( '<strong>%s:</strong> %d &nbsp; ', esc_html( $label ), isset( $counts[ $status ] ) ? (int) $counts[ $status ] : 0 );
	}
	echo '</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="ss_export">';
	wp_nonce_field( 'ss_export' );
	submit_button( 'Export as spreadsheet (CSV)', 'primary', 'submit', false );
	echo '</form><br><table class="widefat striped"><thead><tr>';
	foreach ( SS_REGISTER_HEADINGS as $heading ) {
		echo '<th scope="col">' . esc_html( $heading ) . '</th>';
	}
	echo '</tr></thead><tbody>';
	foreach ( $rows as $row ) {
		echo '<tr>';
		foreach ( $row['cells'] as $i => $cell ) {
			if ( 1 === $i ) {
				printf( '<td><a href="%s">%s</a></td>', esc_url( get_edit_post_link( $row['id'] ) ), esc_html( $cell ) );
			} else {
				echo '<td>' . esc_html( $cell ) . '</td>';
			}
		}
		echo '</tr>';
	}
	echo '</tbody></table></div>';
}

add_action( 'admin_post_ss_export', function () {
	check_admin_referer( 'ss_export' );
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		wp_die( 'You cannot export the register.', '', array( 'response' => 403 ) );
	}
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="safespace-review-register-' . ss_today() . '.csv"' );
	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" ); // So Excel reads UTF-8.
	fputcsv( $out, SS_REGISTER_HEADINGS, ',', '"', '\\' );
	foreach ( ss_register_rows() as $row ) {
		fputcsv( $out, array_map( 'ss_csv_cell', $row['cells'] ), ',', '"', '\\' );
	}
	exit;
} );
