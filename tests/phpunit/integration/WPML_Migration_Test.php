<?php

namespace No3x\WPML\Tests\Integration;

use No3x\WPML\Migration\Migration;

/**
 * Database upgrade settings after banner dismissal.
 */
class WPML_Migration_Test extends \WP_UnitTestCase {

    /**
     * @access public
     * @return void
     */
    public function test_dismissed_upgrade_is_available_to_admins_without_running_it() {
        wp_set_current_user( self::factory()->user->create( [ 'role' => 'administrator' ] ) );
        update_option( Migration::OPTION_NAME, 0 );
        update_option( Migration::MIGRATION_NOTICE_DISMISS_DB_KEY, true );

        $html = $this->settings_html();

        $this->assertNotFalse( strpos( $html, '<details>' ) );
        $this->assertNotFalse( strpos( $html, 'wp-mail-logging-btn-db-upgrade' ) );
        $this->assertNotFalse( strpos( $html, 'manual-v1-12-0-database-upgrade' ) );
        $this->assertFalse( strpos( $html, 'notice-dismiss' ) );
        $this->assertSame( 0, (int) get_option( Migration::OPTION_NAME ) );

        wp_set_current_user( 0 );
        $this->assertSame( '', $this->settings_html() );
    }

    /**
     * @access public
     * @return void
     */
    public function test_completed_upgrade_stays_hidden() {
        wp_set_current_user( self::factory()->user->create( [ 'role' => 'administrator' ] ) );
        update_option( Migration::OPTION_NAME, Migration::VERSION );
        update_option( Migration::MIGRATION_NOTICE_DISMISS_DB_KEY, true );

        $this->assertSame( '', $this->settings_html() );
    }

    /**
     * @access private
     * @return string
     */
    private function settings_html() {
        $migration = new Migration();
        ob_start();
        $migration->display_migration_section( 'settings' );

        return ob_get_clean();
    }
}
