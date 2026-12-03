<?php
/** Fallback: anything WordPress routes here that isn't one of ours is shown as "not found". */
defined( 'ABSPATH' ) || exit;
status_header( 404 );
require __DIR__ . '/404.php';
