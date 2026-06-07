<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AIOBT_Contact_View {

    //  Icône SVG officielle WhatsApp
    private static function wa_icon( $size = 24 ) {
        return '<svg xmlns="http://www.w3.org/2000/svg" width="' . (int)$size . '" height="' . (int)$size . '"
                     viewBox="0 0 175.216 175.552" fill="white" aria-hidden="true"
                     style="display:block;flex-shrink:0;">
            <path d="M148.898 25.388C132.42 8.91 110.463 0 87.108 0 39.488 0 .756 38.732.756 86.352c0 15.22 3.969 30.076 11.521 43.15L0 175.552l47.064-12.342c12.607 6.875 26.8 10.498 41.265 10.498h.036c47.585 0 86.851-38.732 86.851-86.352 0-23.068-8.983-44.772-26.318-61.974zm-61.79 132.807h-.029c-12.89 0-25.52-3.467-36.546-10.007l-2.622-1.557-27.17 7.126 7.252-26.477-1.707-2.714c-7.18-11.414-10.977-24.602-10.977-38.213 0-39.497 32.146-71.643 71.679-71.643 19.131 0 37.115 7.458 50.636 20.991 13.52 13.533 20.97 31.518 20.961 50.67-.009 39.506-32.155 71.824-71.477 71.824zm39.27-53.714c-2.153-1.078-12.741-6.287-14.715-7.003-1.974-.716-3.409-.072-4.843 2.153-1.435 2.225-5.558 7.003-6.813 8.438-1.256 1.434-2.512 1.614-4.665.537-2.153-1.077-9.089-3.35-17.313-10.682-6.4-5.706-10.72-12.755-11.977-14.908-1.255-2.153-.134-3.317.943-4.387.967-.963 2.153-2.511 3.23-3.767 1.077-1.255 1.434-2.153 2.153-3.588.718-1.434.359-2.69-.18-3.767-.538-1.077-4.843-11.665-6.634-15.98-1.747-4.194-3.522-3.627-4.843-3.693-1.254-.063-2.69-.077-4.124-.077-1.435 0-3.767.538-5.741 2.69-1.974 2.153-7.534 7.362-7.534 17.952 0 10.59 7.713 20.822 8.79 22.257 1.077 1.434 15.189 23.194 36.802 32.528 5.145 2.222 9.162 3.549 12.292 4.543 5.163 1.644 9.863 1.412 13.575.856 4.14-.617 12.741-5.21 14.536-10.242 1.794-5.031 1.794-9.345 1.256-10.242-.538-.896-1.974-1.434-4.127-2.511z"/>
        </svg>';
    }

    //  Shortcode [aiobt_contact] — Formulaire de contact
    public static function render_form( $atts ) {

        $couleur        = get_option( 'aiobt_contact_couleur',      '#0073aa' );
        $captcha_key    = get_option( 'aiobt_recaptcha_site_key',   '' );
        $font_size      = absint( get_option( 'aiobt_form_font_size',     '15' ) );
        $font_style     = get_option( 'aiobt_form_font_style',      'normal' );
        $border_radius  = absint( get_option( 'aiobt_form_border_radius', '4' ) );
        $margin_top     = absint( get_option( 'aiobt_form_margin_top',    '0' ) );
        $margin_bottom  = absint( get_option( 'aiobt_form_margin_bottom', '0' ) );
        $btn_label      = get_option( 'aiobt_form_btn_label', 'Envoyer le message' );

        // Champs actifs (configurés dans l'admin)
        $field_nom      = get_option( 'aiobt_field_nom',      '1' );
        $field_email    = get_option( 'aiobt_field_email',    '1' );
        $field_phone    = get_option( 'aiobt_field_phone',    '0' );
        $field_sujet    = get_option( 'aiobt_field_sujet',    '0' );
        $field_message  = get_option( 'aiobt_field_message',  '1' );

        // Message retour après soumission
        $msg_retour = '';
        if ( isset( $_GET['aiobt_contact'] ) ) {
            if ( $_GET['aiobt_contact'] === 'ok' ) {
                $msg_retour = '<div class="aiobt-alert aiobt-alert-ok">&#10003; Message envoyé avec succès !</div>';
            } elseif ( $_GET['aiobt_contact'] === 'erreur' ) {
                $msg_retour = '<div class="aiobt-alert aiobt-alert-err">&#10007; Erreur, veuillez réessayer.</div>';
            }
        }

        $c = esc_attr( $couleur );

        ob_start(); ?>
        <style>
            .aiobt-form-wrap {
                margin-top:<?php echo $margin_top; ?>px;
                margin-bottom:<?php echo $margin_bottom; ?>px;
                font-size:<?php echo $font_size; ?>px;
                font-style:<?php echo esc_attr($font_style); ?>;
            }
            .aiobt-form-wrap label { font-weight:bold; display:block; margin-bottom:4px; }
            .aiobt-form-wrap p { margin-bottom:14px; }
            .aiobt-form-wrap input[type="text"],
            .aiobt-form-wrap input[type="email"],
            .aiobt-form-wrap input[type="tel"],
            .aiobt-form-wrap textarea {
                width:100%; padding:9px 12px; box-sizing:border-box;
                border:1.5px solid <?php echo $c; ?>;
                border-radius:<?php echo $border_radius; ?>px;
                font-size:<?php echo $font_size; ?>px;
                font-style:<?php echo esc_attr($font_style); ?>;
                outline:none; transition:box-shadow .2s;
            }
            .aiobt-form-wrap input:focus,
            .aiobt-form-wrap textarea:focus { box-shadow:0 0 0 3px <?php echo $c; ?>33; }
            .aiobt-btn-submit {
                background:<?php echo $c; ?>; color:#fff;
                padding:11px 28px; border:none;
                border-radius:<?php echo $border_radius; ?>px;
                cursor:pointer; font-size:<?php echo $font_size; ?>px;
                font-style:<?php echo esc_attr($font_style); ?>;
                transition:opacity .2s;
            }
            .aiobt-btn-submit:hover { opacity:.85; }
            .aiobt-alert { padding:12px 16px; border-radius:<?php echo $border_radius; ?>px; margin-bottom:16px; font-size:<?php echo $font_size; ?>px; }
            .aiobt-alert-ok  { background:#d4edda; color:#155724; }
            .aiobt-alert-err { background:#f8d7da; color:#721c24; }
        </style>

        <div class="aiobt-form-wrap">
            <?php echo $msg_retour; ?>
            <form method="POST" action="">
                <?php wp_nonce_field( 'aiobt_contact_envoyer', 'aiobt_nonce' ); ?>

                <?php if ( $field_nom ) : ?>
                <p>
                    <label><?php esc_html_e( 'Nom', 'aiobt' ); ?> *</label>
                    <input type="text" name="aiobt_nom" required>
                </p>
                <?php endif; ?>

                <?php if ( $field_email ) : ?>
                <p>
                    <label><?php esc_html_e( 'Email', 'aiobt' ); ?> *</label>
                    <input type="email" name="aiobt_email" required>
                </p>
                <?php endif; ?>

                <?php if ( $field_phone ) : ?>
                <p>
                    <label><?php esc_html_e( 'Téléphone', 'aiobt' ); ?></label>
                    <input type="tel" name="aiobt_phone" placeholder="+212600000000">
                </p>
                <?php endif; ?>

                <?php if ( $field_sujet ) : ?>
                <p>
                    <label><?php esc_html_e( 'Sujet', 'aiobt' ); ?></label>
                    <input type="text" name="aiobt_sujet">
                </p>
                <?php endif; ?>

                <?php if ( $field_message ) : ?>
                <p>
                    <label><?php esc_html_e( 'Message', 'aiobt' ); ?> *</label>
                    <textarea name="aiobt_message" rows="5" required></textarea>
                </p>
                <?php endif; ?>

                <?php if ( $captcha_key ) : ?>
                <div style="margin-bottom:14px;">
                    <div class="g-recaptcha" data-sitekey="<?php echo esc_attr( $captcha_key ); ?>"></div>
                    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                </div>
                <?php endif; ?>

                <!-- Honeypot anti-spam (invisible) -->
                <input type="text" name="aiobt_website" style="display:none" tabindex="-1" autocomplete="off">

                <p>
                    <button type="submit" name="aiobt_contact_submit" class="aiobt-btn-submit">
                        <?php echo esc_html( $btn_label ); ?>
                    </button>
                </p>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }

    //  Shortcode [aiobt_whatsapp] — Bouton WhatsApp 
    public static function render_whatsapp( $atts ) {

        $numero = get_option( 'aiobt_contact_whatsapp', '' );
        if ( ! $numero ) return '';

        $mode      = get_option( 'aiobt_whatsapp_mode',     'flottant' ); // flottant | inline
        $position  = get_option( 'aiobt_whatsapp_position', 'droite' );   // droite | gauche
        $wa_label  = get_option( 'aiobt_whatsapp_label',    'WhatsApp' );
        $wa_size   = absint( get_option( 'aiobt_whatsapp_size',   '16' ) );
        $wa_mt     = absint( get_option( 'aiobt_whatsapp_mt',     '0' ) );
        $wa_mb     = absint( get_option( 'aiobt_whatsapp_mb',     '0' ) );
        $wa_radius = absint( get_option( 'aiobt_whatsapp_radius', '50' ) );
        $wa_color  = get_option( 'aiobt_whatsapp_color', '#25D366' );
        $wa_url    = 'https://wa.me/' . esc_attr( $numero );
        $icon      = self::wa_icon( $wa_size + 8 );

        $pos_css = ( $position === 'gauche' ) ? 'left:24px;right:auto;' : 'right:24px;left:auto;';

        $btn_style = sprintf(
            'background:%s;color:#fff;border-radius:%dpx;font-size:%dpx;padding:12px 20px;'
            . 'display:inline-flex;align-items:center;gap:10px;text-decoration:none;font-weight:bold;'
            . 'border:none;cursor:pointer;margin-top:%dpx;margin-bottom:%dpx;',
            esc_attr( $wa_color ), $wa_radius, $wa_size, $wa_mt, $wa_mb
        );

        ob_start();

        if ( $mode === 'flottant' ) : ?>
            <style>
                .aiobt-wa-float {
                    position:fixed; bottom:24px; z-index:9999;
                    <?php echo $pos_css; ?>
                    box-shadow:0 4px 14px rgba(0,0,0,.25);
                }
                .aiobt-wa-float:hover { opacity:.9; }
            </style>
            <a href="<?php echo $wa_url; ?>" target="_blank" rel="noopener"
               class="aiobt-wa-float" style="<?php echo $btn_style; ?>" aria-label="WhatsApp">
                <?php echo $icon; ?>
                <?php echo esc_html( $wa_label ); ?>
            </a>
        <?php elseif ( $mode === 'inline' ) : ?>
            <a href="<?php echo $wa_url; ?>" target="_blank" rel="noopener"
               style="<?php echo $btn_style; ?>" aria-label="WhatsApp">
                <?php echo $icon; ?>
                <?php echo esc_html( $wa_label ); ?>
            </a>

        <?php endif;

        return ob_get_clean();
    }

}