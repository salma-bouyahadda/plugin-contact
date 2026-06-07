<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AIOBT_Loader {

    public static function init() {

        // --- Admin ---
        require_once AIOBT_PATH . 'admin/class-admin-menu.php';
        add_action( 'admin_menu', array( 'AIOBT_Admin_Menu', 'register' ) );

        // --- Module Contact (Phase 1) ---
        require_once AIOBT_PATH . 'modules/contact/class-contact-model.php';
        require_once AIOBT_PATH . 'modules/contact/class-contact-view.php';
        require_once AIOBT_PATH . 'modules/contact/class-contact-controller.php';
        AIOBT_Contact_Controller::init();

    }
}
