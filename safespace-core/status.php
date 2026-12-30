<?php
/** Pure review rules, kept apart from WordPress so they can be tested alone. */

const SS_STATUS_LABELS = array(
	'overdue'  => 'Overdue',
	'due-soon' => 'Due within 30 days',
	'current'  => 'Current',
);

function ss_is_date( $value ) {
	return is_string( $value )
		&& preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m )
		&& checkdate( (int) $m[2], (int) $m[3], (int) $m[1] );
}

/** Calculated, never typed. A missing date counts as overdue. Both dates are Y-m-d. */
function ss_review_status( $next, $today ) {
	if ( ! ss_is_date( $next ) || $next < $today ) {
		return 'overdue';
	}
	$soon = gmdate( 'Y-m-d', strtotime( $today . ' UTC +30 days' ) );
	return $next <= $soon ? 'due-soon' : 'current';
}

/** Stops a spreadsheet running a cell as a formula. */
function ss_csv_cell( $value ) {
	$value = (string) $value;
	return preg_match( '/^[=+\-@\t\r]/', $value ) ? "'" . $value : $value;
}
