<?php
/**
 * Tests the admin menu icon compatibility path.
 *
 * @since 3.3.0
 */

class WPMN_Tests_MenuIcon extends WPMN_UnitTestCase {

	/**
	 * Uses the registered SVG where supported and preserves the Dashicon fallback.
	 *
	 * @since 3.3.0
	 */
	public function test_menu_icon_matches_available_icons_api() {
		if ( function_exists( 'wp_is_valid_icon_name' ) ) {
			$this->assertSame( 'wp-multi-network/network', wpmn_get_menu_icon() );
			$this->assertNotSame( '', wp_get_icon( 'wp-multi-network/network' ) );
			return;
		}

		$this->assertSame( 'dashicons-networking', wpmn_get_menu_icon() );
	}
}
