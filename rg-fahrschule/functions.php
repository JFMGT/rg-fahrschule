<?php
/**
 * RG Fahrschule Child Theme Functions
 *
 * @package RG_Fahrschule
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue Parent and Child Theme Styles
 */
function rg_fahrschule_enqueue_styles() {
    // Parent Theme Style
    wp_enqueue_style(
        'master-pro-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->parent()->get('Version')
    );

    // Child Theme Style
    wp_enqueue_style(
        'rg-fahrschule-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('master-pro-style'),
        wp_get_theme()->get('Version')
    );

    // Google Fonts - Poppins & Inter
    wp_enqueue_style(
        'rg-fahrschule-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );

    // Custom JavaScript
    wp_enqueue_script(
        'rg-fahrschule-script',
        get_stylesheet_directory_uri() . '/assets/js/fahrschule.js',
        array('jquery'),
        wp_get_theme()->get('Version'),
        true
    );
}
add_action('wp_enqueue_scripts', 'rg_fahrschule_enqueue_styles');


/**
 * CPT Customizations - Kurse (Services)
 */
function rg_fahrschule_modify_services_labels() {
    global $wp_post_types;

    if (isset($wp_post_types['service'])) {
        // Deutsch: "Kurse" statt "Services"
        $labels = &$wp_post_types['service']->labels;
        $labels->name = 'Kurse';
        $labels->singular_name = 'Kurs';
        $labels->add_new = 'Neuer Kurs';
        $labels->add_new_item = 'Neuen Kurs hinzufügen';
        $labels->edit_item = 'Kurs bearbeiten';
        $labels->new_item = 'Neuer Kurs';
        $labels->view_item = 'Kurs ansehen';
        $labels->search_items = 'Kurse suchen';
        $labels->not_found = 'Keine Kurse gefunden';
        $labels->not_found_in_trash = 'Keine Kurse im Papierkorb gefunden';
        $labels->menu_name = 'Kurse';

        // Update menu icon
        $wp_post_types['service']->menu_icon = 'dashicons-car';
    }
}
add_action('init', 'rg_fahrschule_modify_services_labels', 999);


/**
 * Registriere Custom Taxonomie: Kurs-Kategorien
 */
function rg_fahrschule_register_course_taxonomy() {
    $labels = array(
        'name'              => 'Kurs-Kategorien',
        'singular_name'     => 'Kurs-Kategorie',
        'search_items'      => 'Kategorien suchen',
        'all_items'         => 'Alle Kategorien',
        'parent_item'       => 'Übergeordnete Kategorie',
        'parent_item_colon' => 'Übergeordnete Kategorie:',
        'edit_item'         => 'Kategorie bearbeiten',
        'update_item'       => 'Kategorie aktualisieren',
        'add_new_item'      => 'Neue Kategorie hinzufügen',
        'new_item_name'     => 'Neuer Kategoriename',
        'menu_name'         => 'Kategorien',
    );

    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud'     => false,
        'show_in_rest'      => true,
        'rewrite'           => array('slug' => 'kurs-kategorie'),
    );

    register_taxonomy('kurs_kategorie', 'service', $args);
}
add_action('init', 'rg_fahrschule_register_course_taxonomy');


/**
 * Füge zusätzliche Meta Fields für Kurse hinzu
 */
function rg_fahrschule_course_meta_boxes() {
    add_meta_box(
        'rg_course_details',
        'Kurs-Details',
        'rg_fahrschule_course_details_callback',
        'service',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'rg_fahrschule_course_meta_boxes');


/**
 * Callback für Kurs-Details Meta Box
 */
function rg_fahrschule_course_details_callback($post) {
    wp_nonce_field('rg_course_details_nonce', 'rg_course_details_nonce_field');

    // Hole vorhandene Werte
    $theorie_einheiten = get_post_meta($post->ID, '_course_theory_hours', true);
    $praxis_einheiten = get_post_meta($post->ID, '_course_practice_hours', true);
    $mindestalter = get_post_meta($post->ID, '_course_min_age', true);
    $fuehrerscheinklasse = get_post_meta($post->ID, '_course_license_class', true);
    $kursdauer = get_post_meta($post->ID, '_course_duration', true);
    $voraussetzungen = get_post_meta($post->ID, '_course_requirements', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="course_license_class">Führerscheinklasse</label></th>
            <td>
                <select name="course_license_class" id="course_license_class" style="width: 100%;">
                    <option value="">-- Bitte wählen --</option>
                    <option value="B" <?php selected($fuehrerscheinklasse, 'B'); ?>>B - PKW</option>
                    <option value="BE" <?php selected($fuehrerscheinklasse, 'BE'); ?>>BE - PKW mit Anhänger</option>
                    <option value="A" <?php selected($fuehrerscheinklasse, 'A'); ?>>A - Motorrad (ab 24 Jahre)</option>
                    <option value="A2" <?php selected($fuehrerscheinklasse, 'A2'); ?>>A2 - Motorrad (ab 18 Jahre)</option>
                    <option value="A1" <?php selected($fuehrerscheinklasse, 'A1'); ?>>A1 - Leichtkraftrad (ab 16 Jahre)</option>
                    <option value="AM" <?php selected($fuehrerscheinklasse, 'AM'); ?>>AM - Moped/Roller (ab 15 Jahre)</option>
                    <option value="C" <?php selected($fuehrerscheinklasse, 'C'); ?>>C - LKW</option>
                    <option value="CE" <?php selected($fuehrerscheinklasse, 'CE'); ?>>CE - LKW mit Anhänger</option>
                    <option value="C1" <?php selected($fuehrerscheinklasse, 'C1'); ?>>C1 - Leichter LKW</option>
                    <option value="D" <?php selected($fuehrerscheinklasse, 'D'); ?>>D - Bus</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="course_theory_hours">Theorie-Einheiten</label></th>
            <td>
                <input type="number" name="course_theory_hours" id="course_theory_hours" value="<?php echo esc_attr($theorie_einheiten); ?>" style="width: 100%;" min="0">
                <p class="description">Anzahl der Theoriestunden (à 90 Minuten)</p>
            </td>
        </tr>
        <tr>
            <th><label for="course_practice_hours">Praxis-Einheiten (Fahrstunden)</label></th>
            <td>
                <input type="number" name="course_practice_hours" id="course_practice_hours" value="<?php echo esc_attr($praxis_einheiten); ?>" style="width: 100%;" min="0">
                <p class="description">Empfohlene Anzahl Fahrstunden (à 45 Minuten)</p>
            </td>
        </tr>
        <tr>
            <th><label for="course_min_age">Mindestalter</label></th>
            <td>
                <input type="number" name="course_min_age" id="course_min_age" value="<?php echo esc_attr($mindestalter); ?>" style="width: 100%;" min="15" max="25">
                <p class="description">Mindestalter in Jahren</p>
            </td>
        </tr>
        <tr>
            <th><label for="course_duration">Kursdauer</label></th>
            <td>
                <input type="text" name="course_duration" id="course_duration" value="<?php echo esc_attr($kursdauer); ?>" style="width: 100%;" placeholder="z.B. 3-6 Monate">
                <p class="description">Geschätzte Gesamtdauer des Kurses</p>
            </td>
        </tr>
        <tr>
            <th><label for="course_requirements">Voraussetzungen</label></th>
            <td>
                <textarea name="course_requirements" id="course_requirements" rows="3" style="width: 100%;"><?php echo esc_textarea($voraussetzungen); ?></textarea>
                <p class="description">Besondere Voraussetzungen (z.B. "Vorbesitz Klasse B erforderlich")</p>
            </td>
        </tr>
    </table>
    <?php
}


/**
 * Speichere Kurs-Details Meta Fields
 */
function rg_fahrschule_save_course_details($post_id) {
    // Sicherheitsprüfungen
    if (!isset($_POST['rg_course_details_nonce_field'])) {
        return;
    }
    if (!wp_verify_nonce($_POST['rg_course_details_nonce_field'], 'rg_course_details_nonce')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Speichere Meta Fields
    $fields = array(
        'course_theory_hours',
        'course_practice_hours',
        'course_min_age',
        'course_license_class',
        'course_duration',
        'course_requirements',
    );

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post_service', 'rg_fahrschule_save_course_details');


/**
 * Team CPT - Labels auf Deutsch anpassen
 */
function rg_fahrschule_modify_team_labels() {
    global $wp_post_types;

    if (isset($wp_post_types['team'])) {
        $labels = &$wp_post_types['team']->labels;
        $labels->name = 'Fahrlehrer';
        $labels->singular_name = 'Fahrlehrer';
        $labels->add_new = 'Neuer Fahrlehrer';
        $labels->add_new_item = 'Neuen Fahrlehrer hinzufügen';
        $labels->edit_item = 'Fahrlehrer bearbeiten';
        $labels->menu_name = 'Fahrlehrer';
    }
}
add_action('init', 'rg_fahrschule_modify_team_labels', 999);


/**
 * Füge Fahrlehrer-spezifische Meta Fields hinzu
 */
function rg_fahrschule_instructor_meta_boxes() {
    add_meta_box(
        'rg_instructor_details',
        'Fahrlehrer-Zusatzinformationen',
        'rg_fahrschule_instructor_details_callback',
        'team',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'rg_fahrschule_instructor_meta_boxes');


/**
 * Callback für Fahrlehrer-Details Meta Box
 */
function rg_fahrschule_instructor_details_callback($post) {
    wp_nonce_field('rg_instructor_details_nonce', 'rg_instructor_details_nonce_field');

    $spezialisierung = get_post_meta($post->ID, '_instructor_specialization', true);
    $sprachen = get_post_meta($post->ID, '_instructor_languages', true);
    $erfahrung = get_post_meta($post->ID, '_instructor_experience_years', true);
    $fuehrerscheinklassen = get_post_meta($post->ID, '_instructor_license_classes', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="instructor_specialization">Spezialisierung</label></th>
            <td>
                <input type="text" name="instructor_specialization" id="instructor_specialization" value="<?php echo esc_attr($spezialisierung); ?>" style="width: 100%;" placeholder="z.B. PKW, Motorrad, LKW">
            </td>
        </tr>
        <tr>
            <th><label for="instructor_license_classes">Führerscheinklassen</label></th>
            <td>
                <input type="text" name="instructor_license_classes" id="instructor_license_classes" value="<?php echo esc_attr($fuehrerscheinklassen); ?>" style="width: 100%;" placeholder="z.B. B, BE, A, A2">
                <p class="description">Kommagetrennt (z.B. B, BE, A)</p>
            </td>
        </tr>
        <tr>
            <th><label for="instructor_languages">Sprachen</label></th>
            <td>
                <input type="text" name="instructor_languages" id="instructor_languages" value="<?php echo esc_attr($sprachen); ?>" style="width: 100%;" placeholder="z.B. Deutsch, Englisch, Türkisch">
            </td>
        </tr>
        <tr>
            <th><label for="instructor_experience_years">Berufserfahrung (Jahre)</label></th>
            <td>
                <input type="number" name="instructor_experience_years" id="instructor_experience_years" value="<?php echo esc_attr($erfahrung); ?>" style="width: 100%;" min="0">
            </td>
        </tr>
    </table>
    <?php
}


/**
 * Speichere Fahrlehrer-Details
 */
function rg_fahrschule_save_instructor_details($post_id) {
    if (!isset($_POST['rg_instructor_details_nonce_field'])) {
        return;
    }
    if (!wp_verify_nonce($_POST['rg_instructor_details_nonce_field'], 'rg_instructor_details_nonce')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = array(
        'instructor_specialization',
        'instructor_languages',
        'instructor_experience_years',
        'instructor_license_classes',
    );

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post_team', 'rg_fahrschule_save_instructor_details');


/**
 * Registriere Block Pattern Kategorie
 */
function rg_fahrschule_register_pattern_category() {
    if (function_exists('register_block_pattern_category')) {
        register_block_pattern_category(
            'rg-fahrschule',
            array('label' => __('RG Fahrschule', 'rg-fahrschule'))
        );
    }
}
add_action('init', 'rg_fahrschule_register_pattern_category');


/**
 * Automatisches Laden von Block Patterns aus /patterns/ Ordner
 */
function rg_fahrschule_register_block_patterns() {
    $pattern_dir = get_stylesheet_directory() . '/patterns/';

    if (!is_dir($pattern_dir)) {
        return;
    }

    $patterns = glob($pattern_dir . '*.php');

    foreach ($patterns as $pattern_file) {
        $pattern_data = get_file_data($pattern_file, array(
            'title'       => 'Title',
            'slug'        => 'Slug',
            'description' => 'Description',
            'categories'  => 'Categories',
        ));

        if (!empty($pattern_data['title']) && !empty($pattern_data['slug'])) {
            ob_start();
            include $pattern_file;
            $pattern_content = ob_get_clean();

            // Entferne PHP-Kommentare aus dem Content
            $pattern_content = preg_replace('/^<\?php[\s\S]*?\?>/m', '', $pattern_content);
            $pattern_content = trim($pattern_content);

            if (function_exists('register_block_pattern')) {
                register_block_pattern(
                    'rg-fahrschule/' . $pattern_data['slug'],
                    array(
                        'title'       => $pattern_data['title'],
                        'description' => $pattern_data['description'],
                        'categories'  => array_map('trim', explode(',', $pattern_data['categories'])),
                        'content'     => $pattern_content,
                    )
                );
            }
        }
    }
}
add_action('init', 'rg_fahrschule_register_block_patterns');


/**
 * Custom Shortcode: Kurs-Grid (erweiterte Version)
 */
function rg_fahrschule_courses_grid_shortcode($atts) {
    $atts = shortcode_atts(array(
        'limit' => 6,
        'category' => '',
    ), $atts);

    $args = array(
        'post_type'      => 'service',
        'posts_per_page' => intval($atts['limit']),
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    );

    if (!empty($atts['category'])) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'kurs_kategorie',
                'field'    => 'slug',
                'terms'    => $atts['category'],
            ),
        );
    }

    $query = new WP_Query($args);

    if (!$query->have_posts()) {
        return '';
    }

    ob_start();
    ?>
    <div class="rg-courses-grid grid-3">
        <?php while ($query->have_posts()) : $query->the_post();
            $price = get_post_meta(get_the_ID(), '_service_price', true);
            $duration = get_post_meta(get_the_ID(), '_service_duration', true);
            $icon = get_post_meta(get_the_ID(), '_service_icon', true);
            $license_class = get_post_meta(get_the_ID(), '_course_license_class', true);
            ?>
            <div class="course-card">
                <?php if ($icon) : ?>
                    <div class="course-icon"><?php echo wp_kses_post($icon); ?></div>
                <?php endif; ?>

                <h3 class="course-title"><?php the_title(); ?></h3>

                <?php if ($license_class) : ?>
                    <span class="badge badge-primary">Klasse <?php echo esc_html($license_class); ?></span>
                <?php endif; ?>

                <div class="course-excerpt">
                    <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                </div>

                <?php if ($price) : ?>
                    <div class="course-price"><?php echo esc_html($price); ?></div>
                <?php endif; ?>

                <div class="course-meta">
                    <?php if ($duration) : ?>
                        <span class="course-meta-item">
                            <i class="fa fa-clock"></i> <?php echo esc_html($duration); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <a href="<?php the_permalink(); ?>" class="btn btn-primary" style="margin-top: auto;">
                    Mehr erfahren
                </a>
            </div>
        <?php endwhile; ?>
    </div>
    <?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('rg_courses', 'rg_fahrschule_courses_grid_shortcode');


/**
 * Theme Setup
 */
function rg_fahrschule_setup() {
    // Lade Text Domain für Übersetzungen
    load_child_theme_textdomain('rg-fahrschule', get_stylesheet_directory() . '/languages');
}
add_action('after_setup_theme', 'rg_fahrschule_setup');
