<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AIOBT_Contact_Model {

    private static function table() {
        global $wpdb;
        return $wpdb->prefix . 'aiobt_messages';
    }

    // Créer la table à l'activation
    public static function create_table() {
        global $wpdb;
        $table   = self::table();
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS $table (
            id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            nom         VARCHAR(100) NOT NULL,
            email       VARCHAR(150) NOT NULL,
            message     TEXT NOT NULL,
            ip          VARCHAR(45) DEFAULT '',
            date_envoi  DATETIME DEFAULT CURRENT_TIMESTAMP
        ) $charset;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    // Sauvegarder un message
    public static function save( $data ) {
        global $wpdb;
        $wpdb->insert( self::table(), array(
            'nom'     => sanitize_text_field( $data['nom'] ),
            'email'   => sanitize_email( $data['email'] ),
            'message' => sanitize_textarea_field( $data['message'] ),
            'ip'      => $data['ip'] ?? '',
        ));
        return $wpdb->insert_id;
    }

}
