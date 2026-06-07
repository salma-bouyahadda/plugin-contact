<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AIOBT_Admin_Menu {

    public static function register() {

        // Menu principal
        add_menu_page(
            'All-in-One Business Tools',
            'AIOBT',
            'manage_options',
            'aiobt',
            array( __CLASS__, 'page_accueil' ),
            'dashicons-businessperson',
            30
        );

        // Sous-menu Contact
        add_submenu_page(
            'aiobt',
            'Réglages Contact',
            'Contact',
            'manage_options',
            'aiobt-contact',
            function() {
                require_once AIOBT_PATH . 'admin/views/contact-settings.php';
            }
        );

    }

    public static function page_accueil() { ?>
        <div class="wrap">
            <h1>All-in-One Business Tools</h1>
            <p><strong>Phase 1 — Contact</strong> : actif</p>
        </div>
    <?php }
}
