<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ── Sauvegarde ───────────────────────────────────────────────────────────────
if ( isset( $_POST['aiobt_save_contact'] ) ) {
    check_admin_referer( 'aiobt_contact_settings' );

    // Email
    update_option( 'aiobt_contact_email_dest',    sanitize_email( $_POST['email_dest'] ) );

    // Champs actifs du formulaire
    update_option( 'aiobt_field_nom',      isset($_POST['field_nom'])     ? '1' : '0' );
    update_option( 'aiobt_field_email',    isset($_POST['field_email'])   ? '1' : '0' );
    update_option( 'aiobt_field_phone',    isset($_POST['field_phone'])   ? '1' : '0' );
    update_option( 'aiobt_field_sujet',    isset($_POST['field_sujet'])   ? '1' : '0' );
    update_option( 'aiobt_field_message',  isset($_POST['field_message']) ? '1' : '0' );

    // Style du formulaire
    update_option( 'aiobt_contact_couleur',       sanitize_hex_color( $_POST['couleur'] ) );
    update_option( 'aiobt_form_font_size',         absint( $_POST['form_font_size'] ) );
    update_option( 'aiobt_form_font_style',        in_array( $_POST['form_font_style'], ['normal','italic','oblique'] ) ? $_POST['form_font_style'] : 'normal' );
    update_option( 'aiobt_form_border_radius',     absint( $_POST['form_border_radius'] ) );
    update_option( 'aiobt_form_margin_top',        absint( $_POST['form_margin_top'] ) );
    update_option( 'aiobt_form_margin_bottom',     absint( $_POST['form_margin_bottom'] ) );
    update_option( 'aiobt_form_btn_label',         sanitize_text_field( $_POST['form_btn_label'] ) );

    // WhatsApp
    update_option( 'aiobt_contact_whatsapp',       sanitize_text_field( $_POST['whatsapp'] ) );
    update_option( 'aiobt_whatsapp_mode',          sanitize_text_field( $_POST['whatsapp_mode'] ) );
    update_option( 'aiobt_whatsapp_position',      sanitize_text_field( $_POST['whatsapp_position'] ) );
    update_option( 'aiobt_whatsapp_label',         sanitize_text_field( $_POST['whatsapp_label'] ) );
    update_option( 'aiobt_whatsapp_color',         sanitize_hex_color( $_POST['whatsapp_color'] ) );
    update_option( 'aiobt_whatsapp_size',          absint( $_POST['whatsapp_size'] ) );
    update_option( 'aiobt_whatsapp_radius',        absint( $_POST['whatsapp_radius'] ) );
    update_option( 'aiobt_whatsapp_mt',            absint( $_POST['whatsapp_mt'] ) );
    update_option( 'aiobt_whatsapp_mb',            absint( $_POST['whatsapp_mb'] ) );

    // reCAPTCHA
    update_option( 'aiobt_recaptcha_site_key',     sanitize_text_field( $_POST['captcha_site'] ) );
    update_option( 'aiobt_recaptcha_secret_key',   sanitize_text_field( $_POST['captcha_secret'] ) );

    echo '<div class="notice notice-success is-dismissible"><p> Réglages sauvegardés.</p></div>';
}

//  Lecture des options
$email_dest       = get_option( 'aiobt_contact_email_dest',   get_option('admin_email') );

$field_nom        = get_option( 'aiobt_field_nom',      '1' );
$field_email      = get_option( 'aiobt_field_email',    '1' );
$field_phone      = get_option( 'aiobt_field_phone',    '0' );
$field_sujet      = get_option( 'aiobt_field_sujet',    '0' );
$field_message    = get_option( 'aiobt_field_message',  '1' );

$couleur          = get_option( 'aiobt_contact_couleur',      '#0073aa' );
$form_font_size   = get_option( 'aiobt_form_font_size',       '15' );
$form_font_style  = get_option( 'aiobt_form_font_style',      'normal' );
$border_radius    = get_option( 'aiobt_form_border_radius',   '4' );
$margin_top       = get_option( 'aiobt_form_margin_top',      '0' );
$margin_bottom    = get_option( 'aiobt_form_margin_bottom',   '0' );
$btn_label        = get_option( 'aiobt_form_btn_label',       'Envoyer le message' );

$whatsapp         = get_option( 'aiobt_contact_whatsapp',     '' );
$whatsapp_mode    = get_option( 'aiobt_whatsapp_mode',        'flottant' );
$whatsapp_pos     = get_option( 'aiobt_whatsapp_position',    'droite' );
$whatsapp_label   = get_option( 'aiobt_whatsapp_label',       'WhatsApp' );
$whatsapp_color   = get_option( 'aiobt_whatsapp_color',       '#25D366' );
$whatsapp_size    = get_option( 'aiobt_whatsapp_size',        '16' );
$whatsapp_radius  = get_option( 'aiobt_whatsapp_radius',      '50' );
$whatsapp_mt      = get_option( 'aiobt_whatsapp_mt',          '0' );
$whatsapp_mb      = get_option( 'aiobt_whatsapp_mb',          '0' );

$captcha_site     = get_option( 'aiobt_recaptcha_site_key',   '' );
$captcha_secret   = get_option( 'aiobt_recaptcha_secret_key', '' );
?>

<div class="wrap">
    <h1>Réglages — Module Contact</h1>

    <form method="POST">
        <?php wp_nonce_field( 'aiobt_contact_settings' ); ?>
        <h2>Email de réception</h2>
        <table class="form-table">
            <tr>
                <th scope="row">Email destinataire</th>
                <td>
                    <input type="email" name="email_dest" value="<?php echo esc_attr($email_dest); ?>" class="regular-text">
                </td>
            </tr>
        </table>>
        <h2>Champs du formulaire</h2>
        <p class="description">Cochez les champs à afficher. Nom, Email et Message sont toujours validés si actifs.</p>
        <table class="form-table">
            <tr>
                <th scope="row">Champs actifs</th>
                <td>
                    <label style="display:block;margin-bottom:8px;">
                        <input type="checkbox" name="field_nom" value="1" <?php checked($field_nom, '1'); ?>>
                        <strong>Nom</strong> <em style="color:#888">(recommandé)</em>
                    </label>
                    <label style="display:block;margin-bottom:8px;">
                        <input type="checkbox" name="field_email" value="1" <?php checked($field_email, '1'); ?>>
                        <strong>Email</strong> <em style="color:#888">(recommandé)</em>
                    </label>
                    <label style="display:block;margin-bottom:8px;">
                        <input type="checkbox" name="field_phone" value="1" <?php checked($field_phone, '1'); ?>>
                        <strong>Téléphone</strong>
                    </label>
                    <label style="display:block;margin-bottom:8px;">
                        <input type="checkbox" name="field_sujet" value="1" <?php checked($field_sujet, '1'); ?>>
                        <strong>Sujet</strong>
                    </label>
                    <label style="display:block;margin-bottom:8px;">
                        <input type="checkbox" name="field_message" value="1" <?php checked($field_message, '1'); ?>>
                        <strong>Message</strong> <em style="color:#888">(recommandé)</em>
                    </label>
                </td>
            </tr>
        </table>
        <h2> Style du formulaire</h2>
        <table class="form-table">
            <tr>
                <th scope="row">Couleur principale</th>
                <td>
                    <input type="color" name="couleur" value="<?php echo esc_attr($couleur); ?>">
                    <p class="description">Couleur des bordures, du focus et du bouton.</p>
                </td>
            </tr>
            <tr>
                <th scope="row">Taille de police</th>
                <td>
                    <input type="number" name="form_font_size" value="<?php echo esc_attr($form_font_size); ?>" min="10" max="30" style="width:80px;"> px
                </td>
            </tr>
            <tr>
                <th scope="row">Style de police</th>
                <td>
                    <select name="form_font_style">
                        <option value="normal"  <?php selected($form_font_style,'normal');  ?>>Normal</option>
                        <option value="italic"  <?php selected($form_font_style,'italic');  ?>>Italic</option>
                        <option value="oblique" <?php selected($form_font_style,'oblique'); ?>>Oblique</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row">Arrondi des bordures</th>
                <td>
                    <input type="number" name="form_border_radius" value="<?php echo esc_attr($border_radius); ?>" min="0" max="50" style="width:80px;"> px
                </td>
            </tr>
            <tr>
                <th scope="row">Marge haute</th>
                <td>
                    <input type="number" name="form_margin_top" value="<?php echo esc_attr($margin_top); ?>" min="0" max="200" style="width:80px;"> px
                </td>
            </tr>
            <tr>
                <th scope="row">Marge basse</th>
                <td>
                    <input type="number" name="form_margin_bottom" value="<?php echo esc_attr($margin_bottom); ?>" min="0" max="200" style="width:80px;"> px
                </td>
            </tr>
            <tr>
                <th scope="row">Texte du bouton</th>
                <td>
                    <input type="text" name="form_btn_label" value="<?php echo esc_attr($btn_label); ?>" class="regular-text">
                </td>
            </tr>
        </table>
        <h2>WhatsApp</h2>
        <table class="form-table">
            <tr>
                <th scope="row">Numéro WhatsApp</th>
                <td>
                    <input type="text" name="whatsapp" value="<?php echo esc_attr($whatsapp); ?>" class="regular-text" placeholder="212600000000">
                    <p class="description">Format international sans <code>+</code> ni espaces. Laisser vide pour désactiver le shortcode.</p>
                </td>
            </tr>
            <tr>
                <th scope="row">Mode d'affichage</th>
                <td>
                    <label style="display:block;margin-bottom:8px;">
                        <input type="radio" name="whatsapp_mode" value="flottant" <?php checked($whatsapp_mode,'flottant'); ?>>
                        <strong>Flottant</strong> — bouton fixe en bas de page (via shortcode <code>[aiobt_whatsapp]</code>)
                    </label>
                    <label style="display:block;margin-bottom:8px;">
                        <input type="radio" name="whatsapp_mode" value="inline" <?php checked($whatsapp_mode,'inline'); ?>>
                        <strong>Inline</strong> — bouton intégré dans la page, là où vous placez <code>[aiobt_whatsapp]</code>
                    </label>
                </td>
            </tr>
            <tr>
                <th scope="row">Position (mode flottant)</th>
                <td>
                    <label style="margin-right:20px;">
                        <input type="radio" name="whatsapp_position" value="droite" <?php checked($whatsapp_pos,'droite'); ?>>
                        Droite
                    </label>
                    <label>
                        <input type="radio" name="whatsapp_position" value="gauche" <?php checked($whatsapp_pos,'gauche'); ?>>
                        Gauche
                    </label>
                </td>
            </tr>
            <tr>
                <th scope="row">Texte du bouton</th>
                <td>
                    <input type="text" name="whatsapp_label" value="<?php echo esc_attr($whatsapp_label); ?>" class="regular-text" placeholder="WhatsApp">
                </td>
            </tr>
            <tr>
                <th scope="row">Couleur du bouton</th>
                <td>
                    <input type="color" name="whatsapp_color" value="<?php echo esc_attr($whatsapp_color); ?>">
                    <p class="description">Par défaut : vert officiel WhatsApp <code>#25D366</code></p>
                </td>
            </tr>
            <tr>
                <th scope="row">Taille de police</th>
                <td>
                    <input type="number" name="whatsapp_size" value="<?php echo esc_attr($whatsapp_size); ?>" min="10" max="30" style="width:80px;"> px
                    <p class="description">L'icône s'adapte automatiquement (+8px).</p>
                </td>
            </tr>
            <tr>
                <th scope="row">Arrondi du bouton</th>
                <td>
                    <input type="number" name="whatsapp_radius" value="<?php echo esc_attr($whatsapp_radius); ?>" min="0" max="100" style="width:80px;"> px
                    <p class="description">50 = pilule arrondie, 0 = carré.</p>
                </td>
            </tr>
            <tr>
                <th scope="row">Marge haute</th>
                <td>
                    <input type="number" name="whatsapp_mt" value="<?php echo esc_attr($whatsapp_mt); ?>" min="0" max="200" style="width:80px;"> px
                </td>
            </tr>
            <tr>
                <th scope="row">Marge basse</th>
                <td>
                    <input type="number" name="whatsapp_mb" value="<?php echo esc_attr($whatsapp_mb); ?>" min="0" max="200" style="width:80px;"> px
                </td>
            </tr>
        </table>
        <h2>reCAPTCHA v2</h2>
        <table class="form-table">
            <tr>
                <th scope="row">Clé publique (Site key)</th>
                <td><input type="text" name="captcha_site" value="<?php echo esc_attr($captcha_site); ?>" class="regular-text"></td>
            </tr>
            <tr>
                <th scope="row">Clé secrète (Secret key)</th>
                <td>
                    <input type="text" name="captcha_secret" value="<?php echo esc_attr($captcha_secret); ?>" class="regular-text">
                    <p class="description">Laisser les deux champs vides pour désactiver le CAPTCHA.</p>
                </td>
            </tr>
        </table>

        <p class="submit">
            <button type="submit" name="aiobt_save_contact" class="button button-primary button-large">Sauvegarder les réglages</button>
        </p>
    </form>
    <hr>
    <h2>Shortcodes disponibles</h2>
    <table class="widefat" style="max-width:600px;">
        <thead>
            <tr><th>Shortcode</th><th>Description</th></tr>
        </thead>
        <tbody>
            <tr>
                <td><code>[aiobt_contact]</code></td>
                <td>Affiche le formulaire de contact</td>
            </tr>
            <tr>
                <td><code>[aiobt_whatsapp]</code></td>
                <td>Affiche le bouton WhatsApp selon le mode choisi ci-dessus</td>
            </tr>
        </tbody>
    </table>

    <hr>

</div>