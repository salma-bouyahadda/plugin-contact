<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AIOBT_Contact_Controller {

    public static function init() {

        // Shortcode formulaire de contact
        add_shortcode( 'aiobt_contact',   array( 'AIOBT_Contact_View', 'render_form' ) );

        // Shortcode bouton WhatsApp (séparé)
        add_shortcode( 'aiobt_whatsapp',  array( 'AIOBT_Contact_View', 'render_whatsapp' ) );

        // Traitement du formulaire
        add_action( 'init', array( __CLASS__, 'handle_submit' ) );

    }

    public static function handle_submit() {

        if ( ! isset( $_POST['aiobt_contact_submit'] ) ) return;

        // Vérification nonce
        if ( ! isset( $_POST['aiobt_nonce'] ) || ! wp_verify_nonce( $_POST['aiobt_nonce'], 'aiobt_contact_envoyer' ) ) {
            wp_die( 'Requête non autorisée.' );
        }

        // Honeypot anti-spam
        if ( ! empty( $_POST['aiobt_website'] ) ) {
            wp_die( 'Spam détecté.' );
        }

        // reCAPTCHA v2 (optionnel)
        $captcha_secret = get_option( 'aiobt_recaptcha_secret_key', '' );
        if ( $captcha_secret ) {
            $captcha_response = $_POST['g-recaptcha-response'] ?? '';
            $verify = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', array(
                'body' => array(
                    'secret'   => $captcha_secret,
                    'response' => $captcha_response,
                    'remoteip' => $_SERVER['REMOTE_ADDR'],
                )
            ));
            $verify_body = json_decode( wp_remote_retrieve_body( $verify ), true );
            if ( empty( $verify_body['success'] ) ) {
                wp_redirect( add_query_arg( 'aiobt_contact', 'erreur', wp_get_referer() ) );
                exit;
            }
        }

        // Validation des champs actifs
        $nom     = sanitize_text_field( $_POST['aiobt_nom']     ?? '' );
        $email   = sanitize_email(      $_POST['aiobt_email']   ?? '' );
        $message = sanitize_textarea_field( $_POST['aiobt_message'] ?? '' );
        $phone   = sanitize_text_field( $_POST['aiobt_phone']   ?? '' );
        $sujet   = sanitize_text_field( $_POST['aiobt_sujet']   ?? '' );

        // Les champs Nom, Email, Message sont obligatoires s'ils sont actifs
        if ( get_option('aiobt_field_nom',     '1') && ! $nom )            { wp_redirect( add_query_arg( 'aiobt_contact', 'erreur', wp_get_referer() ) ); exit; }
        if ( get_option('aiobt_field_email',   '1') && ! is_email($email) ) { wp_redirect( add_query_arg( 'aiobt_contact', 'erreur', wp_get_referer() ) ); exit; }
        if ( get_option('aiobt_field_message', '1') && ! $message )         { wp_redirect( add_query_arg( 'aiobt_contact', 'erreur', wp_get_referer() ) ); exit; }

        // Sauvegarde en base de données
        AIOBT_Contact_Model::save( array(
            'nom'     => $nom,
            'email'   => $email,
            'message' => $message,
            'ip'      => $_SERVER['REMOTE_ADDR'] ?? '',
        ));

        // Envoi email
        $smtp_from = get_option( 'aiobt_contact_email_dest', get_option( 'admin_email' ) );
        $dest      = $smtp_from;
        $subject   = '[Contact] Nouveau message' . ( $sujet ? ' — ' . $sujet : ( $nom ? ' de ' . $nom : '' ) );
        $headers   = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . get_bloginfo( 'name' ) . ' <' . $smtp_from . '>',
            'Reply-To: ' . $nom . ' <' . $email . '>',
        );

        $body = '<h3>Nouveau message via le formulaire de contact</h3>';
        if ( $nom )    $body .= '<p><strong>Nom :</strong> '       . esc_html( $nom )    . '</p>';
        if ( $email )  $body .= '<p><strong>Email :</strong> '     . esc_html( $email )  . '</p>';
        if ( $phone )  $body .= '<p><strong>Téléphone :</strong> ' . esc_html( $phone )  . '</p>';
        if ( $sujet )  $body .= '<p><strong>Sujet :</strong> '     . esc_html( $sujet )  . '</p>';
        if ( $message) $body .= '<p><strong>Message :</strong></p><p>' . nl2br( esc_html( $message ) ) . '</p>';

        wp_mail( $dest, $subject, $body, $headers );

        wp_redirect( add_query_arg( 'aiobt_contact', 'ok', wp_get_referer() ) );
        exit;
    }
}