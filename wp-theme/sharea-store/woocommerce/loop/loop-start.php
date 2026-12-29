<?php
/**
 * Product loop start: v21 product grid.
 *
 * @package sharea-store
 * @version 3.3.0
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="grid products columns-<?php echo esc_attr( (string) wc_get_loop_prop( 'columns' ) ); ?>" id="grid">
