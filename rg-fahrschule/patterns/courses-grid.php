<?php
/**
 * Title: Kurse - Grid Übersicht
 * Slug: courses-grid
 * Description: 3-spaltige Kurs-Übersicht mit Icons und Preisen
 * Categories: rg-fahrschule
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-background-color has-background" id="kurse" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"2.5rem","fontWeight":"700"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--20);font-size:2.5rem;font-weight:700">Unsere Führerschein-Kurse</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"1.125rem"},"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}},"textColor":"text-light"} -->
<p class="has-text-align-center has-text-light-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--60);font-size:1.125rem">Wähle den passenden Kurs für deinen Führerschein - wir begleiten dich zum Erfolg!</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"16px"}},"backgroundColor":"background-light","className":"course-card"} -->
<div class="wp-block-group course-card has-background-light-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:html -->
<div class="course-icon" style="width: 64px; height: 64px; background: linear-gradient(135deg, #2563EB, #3B82F6); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
    <svg width="32" height="32" fill="white" viewBox="0 0 24 24">
        <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
    </svg>
</div>
<!-- /wp:html -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.5rem","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--20);font-size:1.5rem;font-weight:600">Führerschein Klasse B</h3>
<!-- /wp:heading -->

<!-- wp:html -->
<span class="badge badge-primary" style="display: inline-block; padding: 0.25rem 0.75rem; font-size: 0.875rem; font-weight: 600; border-radius: 999px; background: #DBEAFE; color: #1E40AF; margin-bottom: 1rem;">PKW</span>
<!-- /wp:html -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"fontSize":"small"} -->
<p class="has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--30)">Der klassische Autoführerschein - für PKW bis 3,5t und bis zu 8 Sitzplätze. Ideal für Fahranfänger ab 17 Jahren (BF17).</p>
<!-- /wp:paragraph -->

<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"backgroundColor":"background-dark"} -->
<hr class="wp-block-separator has-text-color has-background-dark-background-color has-alpha-channel-opacity has-background-dark-background-color has-background" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--30)"/>
<!-- /wp:separator -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"text-light"} -->
<p class="has-text-light-color has-text-color" style="font-size:0.875rem">⏱️ 14 Theorie-Einheiten</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"text-light"} -->
<p class="has-text-light-color has-text-color" style="font-size:0.875rem">🚗 Ab 25 Fahrstunden</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"text-light"} -->
<p class="has-text-light-color has-text-color" style="font-size:0.875rem">👤 Ab 17 Jahren (BF17)</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"2rem","fontWeight":"700"},"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|30"}}},"textColor":"primary"} -->
<p class="has-primary-color has-text-color" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--30);font-size:2rem;font-weight:700">ab 1.890€</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary","width":100,"style":{"border":{"radius":"8px"}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button" style="border-radius:8px">Mehr erfahren</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"16px","width":"3px"}},"backgroundColor":"background-light","borderColor":"secondary","className":"course-card"} -->
<div class="wp-block-group course-card has-border-color has-secondary-border-color has-background-light-background-color has-background" style="border-width:3px;border-radius:16px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:html -->
<div style="position: absolute; top: -12px; right: 20px; background: #F97316; color: white; padding: 0.5rem 1rem; border-radius: 999px; font-weight: 700; font-size: 0.875rem;">
    🔥 BELIEBT
</div>
<div class="course-icon" style="width: 64px; height: 64px; background: linear-gradient(135deg, #F97316, #FB923C); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
    <svg width="32" height="32" fill="white" viewBox="0 0 24 24">
        <path d="M12 2L9 9H2l6 4-2 7 6-4 6 4-2-7 6-4h-7z"/>
    </svg>
</div>
<!-- /wp:html -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.5rem","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--20);font-size:1.5rem;font-weight:600">Führerschein Klasse A</h3>
<!-- /wp:heading -->

<!-- wp:html -->
<span class="badge badge-secondary" style="display: inline-block; padding: 0.25rem 0.75rem; font-size: 0.875rem; font-weight: 600; border-radius: 999px; background: #FFEDD5; color: #9A3412; margin-bottom: 1rem;">Motorrad</span>
<!-- /wp:html -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"fontSize":"small"} -->
<p class="has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--30)">Unbeschränkter Motorradführerschein für alle Zweiräder ohne Leistungsbeschränkung. Für Freiheit auf zwei Rädern!</p>
<!-- /wp:paragraph -->

<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"backgroundColor":"background-dark"} -->
<hr class="wp-block-separator has-text-color has-background-dark-background-color has-alpha-channel-opacity has-background-dark-background-color has-background" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--30)"/>
<!-- /wp:separator -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"text-light"} -->
<p class="has-text-light-color has-text-color" style="font-size:0.875rem">⏱️ 12 Theorie-Einheiten</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"text-light"} -->
<p class="has-text-light-color has-text-color" style="font-size:0.875rem">🏍️ Ab 12 Fahrstunden</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"text-light"} -->
<p class="has-text-light-color has-text-color" style="font-size:0.875rem">👤 Ab 24 Jahren</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"2rem","fontWeight":"700"},"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|30"}}},"textColor":"secondary"} -->
<p class="has-secondary-color has-text-color" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--30);font-size:2rem;font-weight:700">ab 1.290€</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"secondary","width":100,"style":{"border":{"radius":"8px"}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link has-secondary-background-color has-background wp-element-button" style="border-radius:8px">Jetzt anmelden</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"16px"}},"backgroundColor":"background-light","className":"course-card"} -->
<div class="wp-block-group course-card has-background-light-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:html -->
<div class="course-icon" style="width: 64px; height: 64px; background: linear-gradient(135deg, #10B981, #34D399); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
    <svg width="32" height="32" fill="white" viewBox="0 0 24 24">
        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l6.59-6.59L20 9l-8 8z"/>
    </svg>
</div>
<!-- /wp:html -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.5rem","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--20);font-size:1.5rem;font-weight:600">Intensivkurs B</h3>
<!-- /wp:heading -->

<!-- wp:html -->
<span class="badge badge-success" style="display: inline-block; padding: 0.25rem 0.75rem; font-size: 0.875rem; font-weight: 600; border-radius: 999px; background: #D1FAE5; color: #065F46; margin-bottom: 1rem;">Schnell</span>
<!-- /wp:html -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"fontSize":"small"} -->
<p class="has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--30)">Führerschein in nur 2 Wochen! Perfekt für Berufstätige oder Studenten in den Ferien. Kompakt und effektiv.</p>
<!-- /wp:paragraph -->

<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"backgroundColor":"background-dark"} -->
<hr class="wp-block-separator has-text-color has-background-dark-background-color has-alpha-channel-opacity has-background-dark-background-color has-background" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--30)"/>
<!-- /wp:separator -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"text-light"} -->
<p class="has-text-light-color has-text-color" style="font-size:0.875rem">⏱️ 14 Theorie-Einheiten</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"text-light"} -->
<p class="has-text-light-color has-text-color" style="font-size:0.875rem">🚗 Intensive Fahrstunden</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"text-light"} -->
<p class="has-text-light-color has-text-color" style="font-size:0.875rem">⚡ Nur 2 Wochen Dauer</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"2rem","fontWeight":"700"},"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|30"}}},"textColor":"primary"} -->
<p class="has-primary-color has-text-color" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--30);font-size:2rem;font-weight:700">ab 2.190€</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary","width":100,"style":{"border":{"radius":"8px"}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link has-primary-background-color has-background wp-element-button" style="border-radius:8px">Mehr erfahren</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
