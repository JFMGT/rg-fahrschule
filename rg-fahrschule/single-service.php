<?php
/**
 * The template for displaying single course (service)
 *
 * @package RG_Fahrschule
 */

get_header();
?>

<main id="main" class="site-main">

    <?php
    while (have_posts()) :
        the_post();

        // Standard Service Meta
        $icon = get_post_meta(get_the_ID(), '_service_icon', true);
        $duration = get_post_meta(get_the_ID(), '_service_duration', true);
        $price = get_post_meta(get_the_ID(), '_service_price', true);

        // Fahrschul-spezifische Meta Fields
        $license_class = get_post_meta(get_the_ID(), '_course_license_class', true);
        $theory_hours = get_post_meta(get_the_ID(), '_course_theory_hours', true);
        $practice_hours = get_post_meta(get_the_ID(), '_course_practice_hours', true);
        $min_age = get_post_meta(get_the_ID(), '_course_min_age', true);
        $course_duration = get_post_meta(get_the_ID(), '_course_duration', true);
        $requirements = get_post_meta(get_the_ID(), '_course_requirements', true);
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <!-- Course Header -->
            <div class="page-header" style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%); padding: 4rem 0;">
                <div class="container">
                    <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                        <?php if ($icon) : ?>
                            <div style="font-size: 4rem; margin-bottom: 1rem; color:white">
                                <?php
                                $allowed_html = array(
                                    'i' => array('class' => array(), 'aria-hidden' => array()),
                                    'span' => array('class' => array()),
                                );
                                echo wp_kses($icon, $allowed_html);
                                ?>
                            </div>
                        <?php endif; ?>

                        <h1 style="color: white; margin-bottom: 1rem;"><?php the_title(); ?></h1>

                        <?php if ($license_class) : ?>
                            <div style="margin-bottom: 1.5rem;">
                                <span style="background: rgba(255,255,255,0.2); color: white; padding: 0.5rem 1.5rem; border-radius: 999px; font-weight: 600; font-size: 1.125rem;">
                                    Führerscheinklasse <?php echo esc_html($license_class); ?>
                                </span>
                            </div>
                        <?php endif; ?>

                        <?php if ($course_duration || $price) : ?>
                            <div style="color: rgba(255, 255, 255, 0.9); font-size: 1.1rem; display: flex; justify-content: center; gap: 1.5rem; flex-wrap: wrap;">
                                <?php if ($course_duration) : ?>
                                    <span>⏱️ <?php echo esc_html($course_duration); ?></span>
                                <?php endif; ?>
                                <?php if ($price) : ?>
                                    <span>💶 <?php echo esc_html($price); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Course Content -->
            <div class="container" style="padding: 4rem 2rem;">

                <div style="display: grid; grid-template-columns: 1fr 350px; gap: 3rem; align-items: start;">

                    <!-- Main Content -->
                    <div>
                        <?php if (has_post_thumbnail()) : ?>
                            <div style="margin-bottom: 3rem; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-lg);">
                                <?php the_post_thumbnail('large', array('style' => 'width: 100%; height: auto;')); ?>
                            </div>
                        <?php endif; ?>

                        <div class="entry-content" style="line-height: 1.8; font-size: 1.1rem;">
                            <?php the_content(); ?>
                        </div>

                        <?php if ($requirements) : ?>
                            <div style="background: #FEF3C7; border-left: 4px solid #F59E0B; padding: 1.5rem; margin-top: 2rem; border-radius: var(--radius-md);">
                                <h4 style="margin: 0 0 0.5rem 0; color: #92400E;">
                                    ℹ️ Voraussetzungen
                                </h4>
                                <p style="margin: 0; color: #92400E;">
                                    <?php echo esc_html($requirements); ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Sidebar: Course Details (Sticky) -->
                    <div style="position: sticky; top: 100px;">
                        <div style="background: var(--color-background-light); border-radius: var(--radius-lg); padding: 2rem; border: 3px solid var(--color-primary);">
                            <h3 style="margin-bottom: 1.5rem; color: var(--color-primary); text-align: center;">Kurs-Details</h3>

                            <div style="display: grid; gap: 1.25rem;">
                                <?php if ($theory_hours) : ?>
                                    <div style="display: flex; gap: 1rem; align-items: start; padding-bottom: 1rem; border-bottom: 1px solid var(--color-background-dark);">
                                        <span style="font-size: 1.5rem;">📚</span>
                                        <div>
                                            <strong>Theorie-Einheiten</strong><br>
                                            <span style="color: var(--color-text-light);"><?php echo esc_html($theory_hours); ?> x 90 Minuten</span>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if ($practice_hours) : ?>
                                    <div style="display: flex; gap: 1rem; align-items: start; padding-bottom: 1rem; border-bottom: 1px solid var(--color-background-dark);">
                                        <span style="font-size: 1.5rem;">🚗</span>
                                        <div>
                                            <strong>Praxis-Fahrstunden</strong><br>
                                            <span style="color: var(--color-text-light);">Ab <?php echo esc_html($practice_hours); ?> x 45 Min.</span>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if ($min_age) : ?>
                                    <div style="display: flex; gap: 1rem; align-items: start; padding-bottom: 1rem; border-bottom: 1px solid var(--color-background-dark);">
                                        <span style="font-size: 1.5rem;">👤</span>
                                        <div>
                                            <strong>Mindestalter</strong><br>
                                            <span style="color: var(--color-text-light);"><?php echo esc_html($min_age); ?> Jahre</span>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if ($course_duration) : ?>
                                    <div style="display: flex; gap: 1rem; align-items: start; padding-bottom: 1rem; border-bottom: 1px solid var(--color-background-dark);">
                                        <span style="font-size: 1.5rem;">⏱️</span>
                                        <div>
                                            <strong>Kursdauer</strong><br>
                                            <span style="color: var(--color-text-light);"><?php echo esc_html($course_duration); ?></span>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if ($price) : ?>
                                    <div style="background: white; border-radius: var(--radius-md); padding: 1.5rem; text-align: center; margin-top: 1rem;">
                                        <div style="font-size: 0.875rem; color: var(--color-text-light); text-transform: uppercase; margin-bottom: 0.5rem;">
                                            Kurs-Preis
                                        </div>
                                        <div style="font-size: 2.5rem; font-weight: 700; color: var(--color-primary); line-height: 1;">
                                            <?php echo esc_html($price); ?>
                                        </div>
                                        <div style="font-size: 0.875rem; color: var(--color-text-light); margin-top: 0.5rem;">
                                            Ratenzahlung möglich
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- CTA Buttons -->
                            <div style="margin-top: 1.5rem; display: grid; gap: 0.75rem;">
                                <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="btn btn-primary" style="text-align: center; display: block; width: 100%;">
                                    Jetzt anmelden
                                </a>
                                <a href="tel:<?php echo esc_attr(get_theme_mod('master_phone', '0123-456789')); ?>" class="btn btn-outline" style="text-align: center; display: block; width: 100%;">
                                    📞 Anrufen
                                </a>
                            </div>
                        </div>

                        <!-- Trust Badge -->
                        <div style="margin-top: 1.5rem; text-align: center; padding: 1rem; background: white; border-radius: var(--radius-md);">
                            <div style="font-size: 1.5rem; margin-bottom: 0.5rem;">⭐⭐⭐⭐⭐</div>
                            <div style="font-size: 0.875rem; color: var(--color-text-light);">
                                4.9 von 5 Sternen<br>
                                127 Google-Bewertungen
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Related Courses -->
                <div style="margin-top: 5rem; padding-top: 3rem; border-top: 2px solid var(--color-background-dark);">
                    <h3 style="margin-bottom: 2rem; text-align: center; font-size: 2rem;">Weitere Kurse</h3>

                    <?php
                    $related_courses = new WP_Query(array(
                        'post_type'      => 'service',
                        'posts_per_page' => 3,
                        'post__not_in'   => array(get_the_ID()),
                        'orderby'        => 'rand',
                    ));

                    if ($related_courses->have_posts()) :
                        ?>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                            <?php
                            while ($related_courses->have_posts()) : $related_courses->the_post();
                                $other_icon = get_post_meta(get_the_ID(), '_service_icon', true);
                                $other_price = get_post_meta(get_the_ID(), '_service_price', true);
                                $other_license = get_post_meta(get_the_ID(), '_course_license_class', true);
                                ?>
                                <div class="course-card" style="background: var(--color-background-light); border-radius: var(--radius-lg); padding: 2rem; transition: all 0.3s ease;">
                                    <?php if ($other_icon) : ?>
                                        <div style="font-size: 3rem; margin-bottom: 1rem;">
                                            <?php
                                            $allowed_html = array(
                                                'i' => array('class' => array(), 'aria-hidden' => array()),
                                                'span' => array('class' => array()),
                                            );
                                            echo wp_kses($other_icon, $allowed_html);
                                            ?>
                                        </div>
                                    <?php endif; ?>

                                    <h4 style="margin-bottom: 0.5rem; color: var(--color-primary); font-size: 1.25rem;">
                                        <?php the_title(); ?>
                                    </h4>

                                    <?php if ($other_license) : ?>
                                        <span class="badge badge-primary" style="margin-bottom: 1rem; display: inline-block;">
                                            Klasse <?php echo esc_html($other_license); ?>
                                        </span>
                                    <?php endif; ?>

                                    <p style="font-size: 0.9375rem; color: var(--color-text-light); margin-bottom: 1rem;">
                                        <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                                    </p>

                                    <?php if ($other_price) : ?>
                                        <div style="font-size: 1.5rem; font-weight: 700; color: var(--color-primary); margin-bottom: 1rem;">
                                            <?php echo esc_html($other_price); ?>
                                        </div>
                                    <?php endif; ?>

                                    <a href="<?php the_permalink(); ?>" class="btn btn-primary" style="display: inline-block; width: 100%; text-align: center;">
                                        Mehr erfahren
                                    </a>
                                </div>
                            <?php endwhile; ?>
                        </div>
                        <?php
                        wp_reset_postdata();
                    endif;
                    ?>

                    <div style="text-align: center; margin-top: 2rem;">
                        <a href="<?php echo esc_url(get_post_type_archive_link('service')); ?>" class="btn btn-outline">
                            Alle Kurse ansehen
                        </a>
                    </div>
                </div>

            </div>

        </article>

    <?php endwhile; ?>

</main>

<style>
@media (max-width: 992px) {
    .container > div {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php
get_footer();
