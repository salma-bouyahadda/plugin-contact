<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) exit;

global $wpdb;

// Supprimer la table
$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}aiobt_messages" );

// Supprimer les options
$options = array(
    'aiobt_contact_email_dest',
    'aiobt_contact_couleur',
    'aiobt_contact_whatsapp',
    'aiobt_recaptcha_site_key',
    'aiobt_recaptcha_secret_key',
);
foreach ( $options as $opt ) {
    delete_option( $opt );
}
