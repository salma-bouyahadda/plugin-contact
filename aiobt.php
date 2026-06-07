<?php
/**
 * Plugin Name: All-in-One Business Tools
 * Description: Plugin modulaire - Phase 1 : Contact (email + WhatsApp + CAPTCHA)
 * Version:     1.0.0
 * Author:      Dev
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'AIOBT_PATH', plugin_dir_path( __FILE__ ) );
define( 'AIOBT_URL',  plugin_dir_url( __FILE__ ) );
define( 'AIOBT_VERSION', '1.0.0' );

// Activation
register_activation_hook( __FILE__, 'aiobt_activate' );
function aiobt_activate() {
    require_once AIOBT_PATH . 'modules/contact/class-contact-model.php';
    AIOBT_Contact_Model::create_table();
}

// Chargement
require_once AIOBT_PATH . 'includes/class-loader.php';
AIOBT_Loader::init();
