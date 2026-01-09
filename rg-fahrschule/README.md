# RG Fahrschule Child Theme

Professionelles WordPress Child Theme für RG Fahrschule - Dein Weg zum Führerschein.

## Beschreibung

Dieses Child Theme basiert auf dem **Master Pro** Theme und ist speziell für Fahrschulen entwickelt worden. Es bietet umfangreiche Funktionen für die Verwaltung von Führerscheinkursen, Fahrlehrern und Bewertungen.

## Features

### 🎨 Design
- **Modernes, vertrauenswürdiges Design** mit Premium Blue (#2563EB) und Signal Orange (#F97316)
- **Responsive Layout** - perfekt auf allen Geräten
- **13 vorgefertigte Block Patterns** für den Gutenberg Editor
- **Custom CSS Variables** für einfache Anpassungen

### 🚗 Fahrschul-spezifische Anpassungen

#### Custom Post Types
- **Kurse** (ehemals Services)
  - Führerscheinklassen: B, BE, A, A2, A1, AM, C, CE, C1, D
  - Custom Meta Fields: Theorie-/Praxiseinheiten, Mindestalter, Kursdauer, Voraussetzungen
  - Custom Taxonomie: Kurs-Kategorien (PKW, Motorrad, LKW, etc.)

- **Fahrlehrer** (erweitert Team CPT)
  - Spezialisierung, Sprachen, Erfahrungsjahre
  - Führerscheinklassen-Zuweisung

### 📦 Block Patterns

Das Theme enthält 13 vorgefertigte Block Patterns:

#### Hero-Bereiche (3 Varianten)
1. **Hero Main** - Großer Hero mit CTA
2. **Hero with Form** - Hero mit Schnellanmeldung
3. **Hero Video** - Hero mit Bild-Hintergrund

#### Kurs-Übersichten
4. **Courses Grid** - 3-spaltige Kursübersicht
5. **Courses Featured** - Highlighted Course mit Details

#### Content-Blöcke
6. **Text + Image** - Zweispaltiges Layout
7. **Features Icons** - 6 Icon-Feature-Boxen
8. **Statistics** - Zahlen/Statistiken-Section
9. **FAQ Accordion** - Häufig gestellte Fragen
10. **Pricing Table** - Transparente Preisgestaltung

#### Call-to-Action & Team
11. **CTA Anmeldung** - Anmelde-CTA-Banner
12. **Instructors Grid** - Fahrlehrer-Team-Übersicht

#### Bewertungen
13. **Testimonials Grid** - Kundenbewertungen

### 🎯 Template Overrides

- **single-service.php** - Optimierte Kurs-Detailseite mit:
  - Sticky Sidebar mit Kurs-Details
  - Prominent platzierte CTAs
  - Verwandte Kurse
  - Trust-Badge (Google-Bewertungen)

- **archive-service.php** - Kurs-Übersichtsseite mit:
  - Kategorie-Filter
  - Responsive Grid-Layout
  - Fahrschul-spezifische Meta-Anzeige

### ⚙️ Funktionen

- **Automatisches Pattern Loading** - Alle Patterns aus `/patterns/` werden automatisch geladen
- **Custom Shortcode** `[rg_courses]` - Zeigt Kurse mit Filtering
- **Responsive Design** - Mobile-First Ansatz
- **Performance-optimiert** - Lazy Loading, optimierte Assets
- **SEO-freundlich** - Schema.org Markup (von Parent geerbt)

## Installation

1. Lade den Ordner `rg-fahrschule` in `/wp-content/themes/` hoch
2. Stelle sicher, dass das Parent Theme `Basistheme` installiert ist
3. Aktiviere das Child Theme im WordPress-Backend
4. Passe die Farben/Schriften im Customizer an

## Verwendung

### Block Patterns einfügen
1. Im Block Editor auf das (+) Symbol klicken
2. Nach "RG Fahrschule" suchen
3. Gewünschtes Pattern auswählen und einfügen

### Kurse erstellen
1. Gehe zu **Kurse** > **Neuer Kurs**
2. Fülle alle Kurs-Details aus:
   - Führerscheinklasse
   - Theorie-/Praxiseinheiten
   - Mindestalter
   - Preis
3. Weise eine Kurs-Kategorie zu (PKW, Motorrad, etc.)
4. Veröffentlichen

### Fahrlehrer hinzufügen
1. Gehe zu **Fahrlehrer** > **Neuer Fahrlehrer**
2. Fülle die Zusatzinformationen aus:
   - Spezialisierung
   - Führerscheinklassen
   - Sprachen
   - Berufserfahrung

## Anpassungen

### Farben ändern
Bearbeite die CSS Variablen in `style.css`:
```css
:root {
    --color-primary: #2563EB;
    --color-secondary: #F97316;
}
```

### Neue Block Patterns hinzufügen
Erstelle eine neue `.php`-Datei im `/patterns/` Ordner:
```php
<?php
/**
 * Title: Mein Pattern
 * Slug: my-pattern
 * Description: Beschreibung
 * Categories: rg-fahrschule
 */
?>
<!-- Dein Block-Code hier -->
```

## Dateien-Struktur

```
rg-fahrschule/
├── style.css                 # Child Theme Styles
├── functions.php             # Theme Functions
├── README.md                 # Diese Datei
├── patterns/                 # Block Patterns
│   ├── hero-main.php
│   ├── hero-with-form.php
│   ├── hero-video.php
│   ├── courses-grid.php
│   ├── courses-featured.php
│   ├── text-image.php
│   ├── features-icons.php
│   ├── statistics.php
│   ├── faq-accordion.php
│   ├── pricing-table.php
│   ├── cta-anmeldung.php
│   ├── instructors-grid.php
│   └── testimonials-grid.php
├── assets/
│   ├── js/
│   │   └── fahrschule.js    # Custom JavaScript
│   └── css/
├── single-service.php        # Kurs-Detailseite
└── archive-service.php       # Kurs-Übersicht
```

## Technische Details

- **Version:** 1.0.0
- **Parent Theme:** Basistheme (Master Pro)
- **Requires WordPress:** 5.8+
- **Requires PHP:** 7.4+
- **Text Domain:** rg-fahrschule
- **License:** GPL v2 or later

## Support & Entwicklung

Entwickelt für RG Fahrschule mit Fokus auf:
- ✅ Moderne, vertrauenswürdige Ästhetik
- ✅ Einfache Bedienbarkeit für Redakteure
- ✅ Conversion-optimierte CTAs
- ✅ Mobile-First Design
- ✅ Performance & SEO

## Changelog

### Version 1.0.0 - 2026-01-09
- Initial Release
- 13 Block Patterns
- Custom Post Type Anpassungen
- Template Overrides
- Custom JavaScript Funktionen
- Responsive Design
