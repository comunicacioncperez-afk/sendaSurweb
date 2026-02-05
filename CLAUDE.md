# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**Senda Sur** is a community web platform for Pasto, Nariño, Colombia. It serves as an informative, educational, and solidarity-oriented portal built on WordPress.

- **Stack:** WordPress 6.4+ / PHP 8.0+ / MySQL 5.7+
- **Language:** Spanish (Colombia - es_CO)
- **Developer:** Cristhian Perez Ponce
- **Full implementation guide:** `GUIA_IMPLEMENTACION.md`

## Current Status

The project is in early setup. WordPress core is installed but no custom theme, custom plugins, or custom post types have been created yet. Only default WordPress themes (TwentyTwenty series) and plugins (Akismet, Hello Dolly) are present. `wp-config.php` has not been created yet (only `wp-config-sample.php` exists).

## Architecture

### Planned Custom Post Types (CPTs)

| CPT | Slug | Purpose |
|-----|------|---------|
| Experiencias | `experiencia` | Territorial experiences with geolocation |
| Cursos | `curso` | Online/in-person courses |
| Organizaciones | `organizacion` | Community organizations directory |
| Eventos | `evento` | Calendar events |
| Podcasts | `podcast` | Audio content |
| Campanas | `campana` | Advocacy campaigns |

### Planned Custom Taxonomies

- **Regiones** (`region`) - Geographic classification, applies to posts, experiencias, organizaciones, eventos
- **Tematicas** (`tematica`) - Topic classification, applies to posts, experiencias, cursos
- **Tipos de Organizacion** (`tipo_org`) - Organization types, applies to organizaciones

### Planned Directory Structure

```
wp-content/
  themes/sendasur-theme/     # Custom theme (not yet created)
    assets/css/              # Stylesheets with CSS variables
    assets/js/               # JavaScript
    assets/images/
    assets/fonts/
    inc/                     # PHP includes
    templates/               # Custom templates
    page-templates/          # Page templates
  plugins/sendasur-custom/   # Custom plugin (not yet created)
```

## Design System

### Colors

```
Primary:   #E8744F  (Terracota)
Secondary: #10B981  (Verde Andino)
Accent:    #F59E0B  (Amarillo Maiz)
Info:      #0EA5E9
Success:   #10B981
Warning:   #F59E0B
Danger:    #EF4444
Text:      #1F2937
Text-light:#6B7280
Background:#FFFFFF
BG-gray:   #F3F4F6
Border:    #E5E7EB
```

### Category Colors

- Ambiente: `#10B981` | DDHH: `#EF4444` | Cultura: `#F59E0B`
- Educacion: `#3B82F6` | Genero: `#8B5CF6` | Economia: `#F97316`

### Typography

- Headings: **Montserrat** (600, 700, 800)
- Body: **Inter** (400, 500, 600, 700)

## Key Plugins (Planned)

**Phase 1 (Essential):** Astra theme, Elementor, Custom Post Type UI, ACF, Yoast SEO/Rank Math, W3 Total Cache/WP Rocket, Wordfence, UpdraftPlus

**Phase 2 (Functional):** LearnDash/LifterLMS, WooCommerce, MemberPress/Paid Memberships Pro, WP Google Maps, WPForms/Gravity Forms, MailPoet, Seriously Simple Podcasting, BuddyPress + bbPress

## WordPress CLI Commands

```bash
wp core update                    # Update WordPress
wp plugin list                    # List plugins
wp plugin activate <name>         # Activate plugin
wp cache flush                    # Clear cache
wp db export backup.sql           # Export database
wp search-replace 'old' 'new'     # Search and replace (for migrations)
```

## Development Notes

- Database table prefix: `wp_ss_`
- WordPress debug should be enabled in development (`WP_DEBUG`, `WP_DEBUG_LOG`)
- Memory limits: `WP_MEMORY_LIMIT` 256M, `WP_MAX_MEMORY_LIMIT` 512M
- Always sanitize inputs: `sanitize_text_field()`, `sanitize_email()`, `esc_url()`
- Always use nonces for form submissions
- Check capabilities with `current_user_can()` before privileged operations
- Permalink structure: Post name (`/%postname%/`)
- Timezone: `America/Bogota`

## MCP WordPress Tools

This project has WordPress MCP tools available (`mcp__claude_ai_senda_sur_web__wp_*`). Use these for direct WordPress operations like managing posts, terms, media, users, comments, options, and metadata without needing WP-CLI.
