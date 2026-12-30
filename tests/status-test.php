<?php
require '/wordpress/wp-content/plugins/safespace-core/status.php';

$cases = array(
	array( ss_review_status( '2026-12-29', '2026-12-30' ), 'overdue' ),
	array( ss_review_status( '2026-12-30', '2026-12-30' ), 'due-soon' ),
	array( ss_review_status( '2027-01-29', '2026-12-30' ), 'due-soon' ),
	array( ss_review_status( '2027-01-30', '2026-12-30' ), 'current' ),
	array( ss_review_status( '', '2026-12-30' ), 'overdue' ),
	array( ss_is_date( '2027-02-30' ), false ),
	array( ss_csv_cell( '=1+1' ), "'=1+1" ),
	array( ss_csv_cell( 'Childline' ), 'Childline' ),
);
foreach ( $cases as $i => $case ) {
	if ( $case[0] !== $case[1] ) {
		throw new Exception( "status test $i failed: " . var_export( $case[0], true ) );
	}
}
echo 'status tests passed: ' . count( $cases );
