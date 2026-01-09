<?php
/**
 * Title: Hero - Mit Schnellanmeldung
 * Slug: hero-with-form
 * Description: Hero-Bereich mit zweispaltigem Layout und Anmeldeformular
 * Categories: rg-fahrschule
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"backgroundColor":"background-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-light-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"3rem","fontWeight":"700"}}} -->
<h1 class="wp-block-heading" style="font-size:3rem;font-weight:700">Starte jetzt durch mit deinem Führerschein!</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.125rem"},"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|40"}}},"textColor":"text-light"} -->
<p class="has-text-light-color has-text-color" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--40);font-size:1.125rem">Professionelle Fahrausbildung für alle Führerscheinklassen. Flexible Termine, moderne Fahrzeuge und erfahrene Fahrlehrer.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"style":{"typography":{"fontSize":"1rem"}}} -->
<ul style="font-size:1rem"><!-- wp:list-item -->
<li>✅ Über 95% Erfolgsquote bei Prüfungen</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>✅ Moderne Fahrzeuge mit neuester Technik</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>✅ Flexible Fahrstunden - auch abends &amp; am Wochenende</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>✅ Individuelle Betreuung von Anfang an</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"16px"}},"backgroundColor":"white","className":"shadow-xl"} -->
<div class="wp-block-group shadow-xl has-white-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.75rem"}}} -->
<h3 class="wp-block-heading" style="font-size:1.75rem">Kostenlose Beratung anfragen</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"fontSize":"small"} -->
<p class="has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--40)">Fülle das Formular aus und wir melden uns innerhalb von 24 Stunden bei dir!</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<form class="contact-form rg-quick-form" style="display: flex; flex-direction: column; gap: 1rem;">
    <input type="text" name="name" placeholder="Dein Name *" required style="padding: 0.875rem; border: 2px solid #E5E7EB; border-radius: 8px; font-size: 1rem;">
    <input type="email" name="email" placeholder="Deine E-Mail *" required style="padding: 0.875rem; border: 2px solid #E5E7EB; border-radius: 8px; font-size: 1rem;">
    <input type="tel" name="phone" placeholder="Deine Telefonnummer" style="padding: 0.875rem; border: 2px solid #E5E7EB; border-radius: 8px; font-size: 1rem;">
    <select name="course" style="padding: 0.875rem; border: 2px solid #E5E7EB; border-radius: 8px; font-size: 1rem;">
        <option value="">Führerscheinklasse wählen</option>
        <option value="B">B - PKW</option>
        <option value="A">A - Motorrad</option>
        <option value="A2">A2 - Motorrad (ab 18)</option>
        <option value="BE">BE - PKW mit Anhänger</option>
    </select>
    <button type="submit" style="padding: 1rem; background: #F97316; color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer;">
        Jetzt Beratung anfragen
    </button>
</form>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
