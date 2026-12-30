<?php
/**
 * Demo pages and eight demo resources. Run by blueprint.json, or: wp eval-file seed.php
 * Safe to run twice: anything that already exists is left alone.
 */
if ( ! defined( 'ABSPATH' ) ) {
	require '/wordpress/wp-load.php';
}

ss_register();

update_option( 'blogname', 'SafeSpace' );
update_option( 'blogdescription', 'Online safety guidance for teachers, parents and young people, showing when each page was last checked.' );
update_option( 'timezone_string', 'Europe/London' );
update_option( 'date_format', 'j F Y' );
update_option( 'default_comment_status', 'closed' );
update_option( 'default_ping_status', 'closed' );

// Remove WordPress's sample content.
foreach ( array( array( 'hello-world', 'post' ), array( 'sample-page', 'page' ) ) as $sample ) {
	$found = get_page_by_path( $sample[0], OBJECT, $sample[1] );
	if ( $found ) {
		wp_delete_post( $found->ID, true );
	}
}

$editor = get_user_by( 'login', 'demo-editor' );
$editor = $editor ? $editor->ID : wp_insert_user( array(
	'user_login'   => 'demo-editor',
	'user_pass'    => wp_generate_password( 32 ),
	'display_name' => 'Demo Editor',
	'role'         => 'editor',
) );
$admins = get_users( array( 'role' => 'administrator', 'number' => 1 ) );
wp_set_current_user( $admins[0]->ID ); // Allows the HTML below to be saved unfiltered.

$pages = array(
	'home'          => array( 'Online safety advice you can check', '<p>Short, plain guidance. Every page shows its source and when it was last reviewed. Choose who you are:</p>
<ul class="ss-audiences"><li><a href="/teachers/"><strong>Teachers</strong>Classroom resources</a></li><li><a href="/parents/"><strong>Parents and carers</strong>One worry at a time</a></li><li><a href="/young-people/"><strong>Young people</strong>Clear help, no judgement</a></li></ul>
<p><a href="/resources/">Search all resources</a></p>' ),
	'teachers'      => array( 'Teachers', '<p>Find a classroom resource by topic or type.</p>[ss_library audience="teachers"]' ),
	'parents'       => array( 'Parents and carers', '<p>Pick the worry you have and read one short guide.</p>[ss_library audience="parents"]' ),
	'young-people'  => array( 'Young people', '<p>Nothing here is your fault for asking. If you need to talk to someone now, call Childline free on <a href="tel:08001111">0800 1111</a>.</p>[ss_library audience="young-people"]' ),
	'resources'     => array( 'Resource library', '[ss_library]' ),
	'get-help'      => array( 'Get help', '<div class="ss-help"><p><strong>If someone is in danger now, call <a href="tel:999">999</a>.</strong></p></div>
<h2>If you are under 19</h2><ul><li><a href="https://www.childline.org.uk/">Childline</a>: <a href="tel:08001111">0800 1111</a>, free, any time.</li></ul>
<h2>If you are an adult worried about a child</h2><ul><li><a href="https://www.nspcc.org.uk/helpline/">NSPCC Helpline</a>: <a href="tel:08088005000">0808 800 5000</a>.</li></ul>
<h2>If you are struggling to cope</h2><ul><li><a href="https://www.samaritans.org/how-we-can-help/contact-samaritan/">Samaritans</a>: <a href="tel:116123">116 123</a>, free, any time.</li><li>In Northern Ireland, <a href="https://www.lifelinehelpline.info/">Lifeline</a>: <a href="tel:08088088000">0808 808 8000</a>.</li></ul>
<h2>To report something online</h2><ul><li>Sexual abuse or grooming: <a href="https://www.ceop.police.uk/Safety-Centre/">CEOP Safety Centre</a>.</li><li>A nude image of someone under 18: <a href="https://www.childline.org.uk/remove">Report Remove</a>.</li><li>Other harmful content: <a href="https://reportharmfulcontent.com/">Report Harmful Content</a>.</li></ul>
<p>SafeSpace has no forms and collects nothing about you.</p>' ),
	'about'         => array( 'About', '<p>SafeSpace is an independent portfolio project showing one thing: how safeguarding content can be kept accurate and current. Every resource has an owner, a source, a review date and a status that is worked out automatically.</p>
<p>The people it is designed for are assumed profiles, not research findings. The resources are short demonstrations written with AI help, and are not professional advice.</p>
<p>In the demo copy, editors can open the <a href="/wp-admin/edit.php?post_type=ss_resource&amp;page=ss-register">review register</a>.</p>' ),
	'accessibility' => array( 'Accessibility', '<p>SafeSpace aims to meet WCAG 2.2 level AA. It has not been formally audited, so it does not claim to comply.</p>
<ul><li>Works with a keyboard, with a visible focus outline and a skip link.</li><li>Status labels use words as well as colour.</li><li>Fonts are stored on the site, so reading it contacts no font service.</li></ul>
<p>Not yet tested with a screen reader. There is no built-in read-aloud or translation; your browser may offer both.</p>' ),
);
foreach ( $pages as $slug => $page ) {
	if ( ! get_page_by_path( $slug ) ) {
		wp_insert_post( wp_slash( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $page[0],
			// Full addresses, because the online demo serves the site from a sub-folder.
			'post_content' => str_replace( 'href="/', 'href="' . home_url( '/' ), $page[1] ),
		) ) );
	}
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', get_page_by_path( 'home' )->ID );

$menu = wp_get_nav_menu_object( 'SafeSpace header' );
if ( ! $menu ) {
	$menu_id = wp_create_nav_menu( 'SafeSpace header' );
	foreach ( array( 'teachers' => 'Teachers', 'parents' => 'Parents', 'young-people' => 'Young people', 'resources' => 'Resources', 'get-help' => 'Get help' ) as $slug => $label ) {
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => $label,
			'menu-item-object'    => 'page',
			'menu-item-object-id' => get_page_by_path( $slug )->ID,
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
		) );
	}
	set_theme_mod( 'nav_menu_locations', array( 'ss-primary' => $menu_id ) );
}

// slug, title, audiences, topic, type, source name, source link, reviewed, next review, summary, body.
$resources = array(
	array( 'ai-chatbots-at-home', 'Talking about AI chatbots at home', array( 'Parents', 'Teachers' ), 'Artificial intelligence', 'Guide',
		'NSPCC: Talking to children about AI', 'https://www.nspcc.org.uk/keeping-children-safe/online-safety/talking-to-children-about-ai/', '2026-12-30', '2027-06-30',
		'How to start a calm conversation about chatbots and what to trust.',
		'<h2>Start with curiosity</h2><p>Ask what they use it for and what they like about it, before talking about rules.</p><h2>Check answers together</h2><p>Ask: does this make sense, and how could we check it? A chatbot can sound sure and still be wrong.</p><h2>Keep people first</h2><p>For worries about health, relationships or safety, a trusted person is a better source than a chatbot. Remind them not to share personal details.</p>' ),
	array( 'online-bullying-what-you-can-do', 'Online bullying: what you can do', array( 'Young people' ), 'Bullying', 'Guide',
		'Childline: Online bullying', 'https://www.childline.org.uk/info-advice/bullying-abuse-safety/types-bullying/online-bullying/', '2026-12-30', '2027-06-30',
		'Simple steps if someone is bullying you online. It is not your fault.',
		'<ul><li>You do not have to reply.</li><li>Take a screenshot so you have a record.</li><li>Block and report the account.</li><li>Tell an adult you trust.</li></ul><p>Childline is free on <a href="tel:08001111">0800 1111</a>.</p>' ),
	array( 'cyberbullying-classroom-checklist', 'Cyberbullying: a checklist for school staff', array( 'Teachers' ), 'Bullying', 'Checklist',
		'NSPCC: Bullying and cyberbullying', 'https://www.nspcc.org.uk/what-is-child-abuse/types-of-abuse/bullying-and-cyberbullying/', '2026-12-30', '2027-06-30',
		'What to do when a pupil tells you about bullying online.',
		'<ul><li>Listen, stay calm and take it seriously.</li><li>Do not promise to keep it secret.</li><li>Ask them to keep messages and screenshots.</li><li>Follow your school safeguarding and anti-bullying policies, and tell your safeguarding lead.</li></ul>' ),
	array( 'nude-image-shared', 'If a nude image of you has been shared', array( 'Young people' ), 'Reporting', 'Guide',
		'Childline: Report Remove', 'https://www.childline.org.uk/remove', '2026-12-30', '2027-06-30',
		'You are not to blame, and there is a way to ask for the image to be removed.',
		'<p>If you are under 18 in the UK, <a href="https://www.childline.org.uk/remove">Report Remove</a>, run by Childline and the Internet Watch Foundation, lets you report a nude image or video of yourself so it can be taken down.</p><p>Do not forward the image to anyone. Talk to an adult you trust, or call Childline on <a href="tel:08001111">0800 1111</a>.</p>' ),
	array( 'reporting-to-ceop', 'Worried about grooming: reporting to CEOP', array( 'Parents', 'Teachers' ), 'Reporting', 'Guide',
		'CEOP Safety Centre', 'https://www.ceop.police.uk/Safety-Centre/', '2026-12-30', '2027-06-30',
		'When and how to report online sexual abuse or grooming.',
		'<p>CEOP is part of the police. Use its Safety Centre to report online sexual abuse or grooming. It is not the place for fake accounts or hacking.</p><p>If a child is in immediate danger, call <a href="tel:999">999</a>. School staff should also follow their safeguarding procedure.</p>' ),
	array( 'strong-passwords', 'Stronger passwords and two-step verification', array( 'Parents', 'Young people', 'Teachers' ), 'Privacy and security', 'Checklist',
		'NCSC: Cyber Aware', 'https://www.ncsc.gov.uk/cyberaware/home', '2026-12-30', '2027-01-20',
		'Three habits that make an account much harder to break into.',
		'<ul><li>Join three random words to make a password.</li><li>Use a different password for your email.</li><li>Turn on two-step verification.</li></ul>' ),
	array( 'online-safety-in-the-curriculum', 'Planning online safety lessons', array( 'Teachers' ), 'Online safety at school', 'Guide',
		'Department for Education: Teaching online safety in schools', 'https://www.gov.uk/government/publications/teaching-online-safety-in-schools', '2026-03-01', '2026-09-01',
		'A starting point for planning lessons. This demo page is deliberately overdue for review.',
		'<p>The Department for Education guidance for schools in England explains how online safety can be taught across existing subjects rather than as a single lesson.</p><p>Schools in Northern Ireland, Scotland and Wales should check their own guidance.</p>' ),
	array( 'getting-harmful-content-removed', 'Getting harmful content taken down', array( 'Parents', 'Young people' ), 'Reporting', 'Checklist',
		'Report Harmful Content', 'https://reportharmfulcontent.com/', '2026-12-30', '2027-06-30',
		'What to try when a platform has not removed something harmful.',
		'<ul><li>Report it on the platform first.</li><li>Keep a screenshot and the link, unless the image is sexual and shows a child: never copy that.</li><li>If nothing happens, ask Report Harmful Content for help.</li></ul>' ),
);
foreach ( $resources as $r ) {
	list( $slug, $title, $audiences, $topic, $type, $source, $url, $last, $next, $summary, $body ) = $r;
	if ( get_page_by_path( $slug, OBJECT, 'ss_resource' ) ) {
		continue;
	}
	$id = wp_insert_post( wp_slash( array(
		'post_type'    => 'ss_resource',
		'post_status'  => 'draft',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_excerpt' => $summary,
		'post_content' => $body,
		'post_author'  => $editor,
	) ) );
	foreach ( array( 'ss_audience' => $audiences, 'ss_topic' => array( $topic ), 'ss_type' => array( $type ) ) as $taxonomy => $names ) {
		$ids = array();
		foreach ( $names as $name ) {
			$term  = term_exists( $name, $taxonomy );
			$term  = $term ? $term : wp_insert_term( $name, $taxonomy );
			$ids[] = (int) $term['term_id'];
		}
		wp_set_object_terms( $id, $ids, $taxonomy );
	}
	foreach ( array( 'ss_source_name' => $source, 'ss_source_url' => $url, 'ss_last_reviewed' => $last, 'ss_next_review' => $next ) as $key => $value ) {
		update_post_meta( $id, $key, $value );
	}
	wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ) );
}

global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );
$wp_rewrite->flush_rules( false );
echo 'seeded';
