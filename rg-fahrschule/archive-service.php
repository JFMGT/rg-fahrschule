<?php
/**
 * The template for displaying course archive
 *
 * @package RG_Fahrschule
 */

get_header();
?>

<main id="main" class="site-main">

    <div class="page-header" style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%); padding: 4rem 0;">
        <div class="container">
            <div style="text-align: center; max-width: 800px; margin: 0 auto;">
                <h1 style="color: white; margin: 0 0 1rem 0; font-size: 3rem;">Unsere Führerschein-Kurse</h1>
                <p style="color: rgba(255,255,255,0.9); font-size: 1.25rem; margin: 0;">
                    Finde den passenden Kurs für deinen Führerschein - wir begleiten dich zum Erfolg!
                </p>
            </div>
        </div>
    </div>

    <?php
    // Get all course categories
    $categories = get_terms(array(
        'taxonomy'   => 'kurs_kategorie',
        'hide_empty' => true,
    ));
    ?>

    <?php if (!empty($categories) && !is_wp_error($categories)) : ?>
        <!-- Category Filter -->
        <div style="background: var(--color-background-light); padding: 2rem 0; border-bottom: 2px solid var(--color-background-dark);">
            <div class="container">
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="<?php echo esc_url(get_post_type_archive_link('service')); ?>" class="btn btn-outline" style="<?php echo !is_tax() ? 'background: var(--color-primary); color: white;' : ''; ?>">
                        Alle Kurse
                    </a>
                    <?php foreach ($categories as $category) : ?>
                        <a href="<?php echo esc_url(get_term_link($category)); ?>" class="btn btn-outline" style="<?php echo (is_tax('kurs_kategorie', $category->term_id)) ? 'background: var(--color-primary); color: white;' : ''; ?>">
                            <?php echo esc_html($category->name); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <section class="services-section" style="padding: 4rem 0;">
        <div class="container">

            <?php if (have_posts()) : ?>

                <div class="grid-3" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                    <?php
                    while (have_posts()) :
                        the_post();

                        $icon = get_post_meta(get_the_ID(), '_service_icon', true);
                        $price = get_post_meta(get_the_ID(), '_service_price', true);
                        $license_class = get_post_meta(get_the_ID(), '_course_license_class', true);
                        $theory_hours = get_post_meta(get_the_ID(), '_course_theory_hours', true);
                        $practice_hours = get_post_meta(get_the_ID(), '_course_practice_hours', true);
                        $min_age = get_post_meta(get_the_ID(), '_course_min_age', true);
                        ?>

                        <div class="course-card" style="background: var(--color-background-light); border-radius: var(--radius-lg); padding: 2rem; transition: all 0.3s ease; display: flex; flex-direction: column;">
                            <?php if ($icon) : ?>
                                <div class="course-icon" style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--color-primary), var(--color-primary-light)); border-radius: var(--radius-xl); display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; margin-bottom: 1.5rem;">
                                    <?php
                                    $allowed_html = array(
                                        'i' => array('class' => array(), 'aria-hidden' => array()),
                                        'span' => array('class' => array()),
                                    );
                                    echo wp_kses($icon, $allowed_html);
                                    ?>
                                </div>
                            <?php endif; ?>

                            <h3 class="course-title" style="font-size: 1.5rem; margin-bottom: 0.75rem; color: var(--color-text);">
                                <?php the_title(); ?>
                            </h3>

                            <?php if ($license_class) : ?>
                                <span class="badge badge-primary" style="display: inline-block; padding: 0.25rem 0.75rem; font-size: 0.875rem; font-weight: 600; border-radius: 999px; background: #DBEAFE; color: #1E40AF; margin-bottom: 1rem; width: fit-content;">
                                    Klasse <?php echo esc_html($license_class); ?>
                                </span>
                            <?php endif; ?>

                            <div style="margin-bottom: 1rem; color: var(--color-text-light); flex-grow: 1;">
                                <?php if (has_excerpt()) : ?>
                                    <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                                <?php else : ?>
                                    <?php echo wp_trim_words(get_the_content(), 20); ?>
                                <?php endif; ?>
                            </div>

                            <div class="course-meta" style="display: grid; gap: 0.5rem; padding-top: 1rem; border-top: 1px solid var(--color-background-dark); margin-bottom: 1.5rem;">
                                <?php if ($theory_hours) : ?>
                                    <div style="font-size: 0.875rem; color: var(--color-text-light);">
                                        📚 <?php echo esc_html($theory_hours); ?> Theorie-Einheiten
                                    </div>
                                <?php endif; ?>

                                <?php if ($practice_hours) : ?>
                                    <div style="font-size: 0.875rem; color: var(--color-text-light);">
                                        🚗 Ab <?php echo esc_html($practice_hours); ?> Fahrstunden
                                    </div>
                                <?php endif; ?>

                                <?php if ($min_age) : ?>
                                    <div style="font-size: 0.875rem; color: var(--color-text-light);">
                                        👤 Ab <?php echo esc_html($min_age); ?> Jahren
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if ($price) : ?>
                                <div class="course-price" style="font-size: 2rem; font-weight: 700; color: var(--color-primary); margin-bottom: 1.5rem;">
                                    <?php echo esc_html($price); ?>
                                </div>
                            <?php endif; ?>

                            <a href="<?php the_permalink(); ?>" class="btn btn-primary" style="display: block; text-align: center; margin-top: auto;">
                                Mehr erfahren
                            </a>
                        </div>

                    <?php endwhile; ?>
                </div>

                <?php
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => __('← Zurück', 'rg-fahrschule'),
                    'next_text' => __('Weiter →', 'rg-fahrschule'),
                ));
                ?>

            <?php else : ?>

                <div style="text-align: center; padding: 5rem 2rem;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">🚗</div>
                    <p style="font-size: 1.5rem; color: var(--color-text-light); margin-bottom: 2rem;">
                        Keine Kurse gefunden.
                    </p>
                    <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="btn btn-primary">
                        Kontaktiere uns für mehr Infos
                    </a>
                </div>

            <?php endif; ?>

        </div>
    </section>

    <!-- CTA Section -->
    <section style="background: linear-gradient(135deg, var(--color-secondary), var(--color-secondary-light)); padding: 4rem 0;">
        <div class="container">
            <div style="text-align: center; max-width: 800px; margin: 0 auto; color: white;">
                <h2 style="color: white; margin-bottom: 1rem; font-size: 2.5rem;">Noch Fragen zu unseren Kursen?</h2>
                <p style="font-size: 1.25rem; margin-bottom: 2rem; opacity: 0.95;">
                    Wir beraten dich gerne persönlich und finden gemeinsam den perfekten Kurs für dich!
                </p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="btn btn-primary" style="background: white; color: var(--color-secondary);">
                        Jetzt Termin vereinbaren
                    </a>
                    <a href="tel:<?php echo esc_attr(get_theme_mod('master_phone', '0123-456789')); ?>" class="btn btn-outline" style="border-color: white; color: white;">
                        📞 Direkt anrufen
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<style>
.course-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-xl);
}

@media (max-width: 768px) {
    .grid-3 {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php
get_footer();
