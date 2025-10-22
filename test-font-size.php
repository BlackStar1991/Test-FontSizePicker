<?php
/**
 * Plugin Name:       Example Static
 * Plugin URI:        google.com
 * Description:       Example block scaffolded with Create Block tool.
 * Version:           0.1.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Author:            The WordPress Contributors
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       test-font-size
 *
 * @package CreateBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
function create_block_test_font_size_block_init() {
	// ... existing code ...
	register_block_type( __DIR__. '/block.json' );
}
add_action( 'init', 'create_block_test_font_size_block_init' );


