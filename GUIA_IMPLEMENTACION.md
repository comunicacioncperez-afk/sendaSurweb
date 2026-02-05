PROYECTO SENDA SUR - Guía de Implementación
🎯 INFORMACIÓN DEL PROYECTO
Nombre: Senda Sur - Plataforma Comunitaria
Ubicación: Pasto, Nariño, Colombia
Tipo: Portal web comunitario, informativo, educativo y solidario
Stack: WordPress + Ecosystem
Versión: 1.0.0
Fecha inicio: Febrero 2025

📚 TABLA DE CONTENIDOS
Requisitos Previos
Instalación Localhost
Estructura del Proyecto
Plugins y Temas
Configuración Inicial
Desarrollo por Módulos
Assets y Recursos
Referencias y Inspiración
Checklist de Implementación
1️⃣ REQUISITOS PREVIOS
Software Necesario
bash
✅ XAMPP/MAMP/Local by Flywheel (elegir uno)
✅ WordPress 6.4+
✅ PHP 8.0+
✅ MySQL 5.7+
✅ Node.js 18+ (para compilar assets si es necesario)
✅ Editor de código (VS Code recomendado)
Conocimientos Básicos
HTML/CSS
WordPress básico
Conceptos de plugins y themes
2️⃣ INSTALACIÓN LOCALHOST
OPCIÓN A: Local by Flywheel (RECOMENDADO) ⭐
bash
# 1. Descargar Local
https://localwp.com/

# 2. Crear nuevo sitio
- Clic en "+" (Create a new site)
- Nombre: sendasur-local
- Preferencias: Preferred
- Usuario admin: admin
- Password: [tu password seguro]
- Email: tu@email.com

# 3. Iniciar sitio
- Clic en "Start site"
- Acceder: http://sendasur.local
OPCIÓN B: XAMPP
bash
# 1. Descargar XAMPP
https://www.apachefriends.org/

# 2. Iniciar Apache y MySQL

# 3. Crear base de datos
http://localhost/phpmyadmin
- Nueva base de datos: sendasur_db
- Cotejamiento: utf8mb4_unicode_ci

# 4. Descargar WordPress
https://es.wordpress.org/download/
- Descomprimir en: C:/xampp/htdocs/sendasur

# 5. Instalar WordPress
http://localhost/sendasur
- BD: sendasur_db
- Usuario: root
- Password: (vacío por defecto)
- Prefijo tablas: wp_ss_
Configuración wp-config.php
php
// Configuración recomendada para desarrollo
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('SCRIPT_DEBUG', true);

// Aumentar memoria
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '512M');

// Habilitar HTTPS local (opcional)
define('FORCE_SSL_ADMIN', false);
```

---

## 3️⃣ ESTRUCTURA DEL PROYECTO

### Estructura de Carpetas
```
sendasur/
├── wp-content/
│   ├── themes/
│   │   └── sendasur-theme/          # Tema principal
│   │       ├── assets/
│   │       │   ├── css/
│   │       │   ├── js/
│   │       │   ├── images/
│   │       │   └── fonts/
│   │       ├── inc/                  # Funciones PHP
│   │       ├── templates/            # Templates personalizados
│   │       ├── page-templates/       # Plantillas de página
│   │       ├── functions.php
│   │       └── style.css
│   │
│   ├── plugins/
│   │   ├── [plugins instalados]
│   │   └── sendasur-custom/         # Plugin funcionalidad custom
│   │
│   └── uploads/
│       └── [archivos multimedia]
│
├── docs/                            # Documentación proyecto
│   ├── claude.md                    # Este archivo
│   ├── wireframes/
│   ├── design-system.md
│   └── content-strategy.md
│
└── backups/                         # Backups locales
4️⃣ PLUGINS Y TEMAS
Tema Base (elegir UNO)
bash
# OPCIÓN 1: Astra (RECOMENDADO)
Descargar: https://wpastra.com/
Versión: Free (luego actualizar a Pro)
Características: Ligero, flexible, bien optimizado

# OPCIÓN 2: GeneratePress
Descargar: https://generatepress.com/
Versión: Free/Premium
Características: Rápido, accesible

# OPCIÓN 3: Kadence
Descargar: https://www.kadencewp.com/
Versión: Free/Pro
Características: Diseñado para publishers
Plugins ESENCIALES (Fase 1)
bash
# 1. CONSTRUCTOR DE PÁGINAS
Plugin: Elementor
Versión: Free (luego Pro)
URL: wordpress.org/plugins/elementor
Función: Diseño visual landing page

# 2. CUSTOM POST TYPES
Plugin: Custom Post Type UI
Versión: Free
URL: wordpress.org/plugins/custom-post-type-ui
Función: Crear tipos de contenido (Experiencias, Cursos, etc.)

# 3. CUSTOM FIELDS
Plugin: Advanced Custom Fields (ACF)
Versión: Free (luego Pro)
URL: wordpress.org/plugins/advanced-custom-fields
Función: Campos personalizados para contenido

# 4. SEO
Plugin: Yoast SEO o Rank Math
Versión: Free
Función: Optimización SEO

# 5. PERFORMANCE
Plugin: WP Rocket o W3 Total Cache
Versión: W3TC Free / WP Rocket Premium
Función: Caché y optimización

# 6. SEGURIDAD
Plugin: Wordfence Security
Versión: Free
Función: Firewall y seguridad

# 7. BACKUPS
Plugin: UpdraftPlus
Versión: Free
Función: Backups automáticos
Plugins FUNCIONALES (Fase 2)
bash
# 8. LMS (CURSOS)
Plugin: LearnDash o LifterLMS
Versión: LifterLMS Free / LearnDash Premium
Función: Sistema de cursos online

# 9. E-COMMERCE
Plugin: WooCommerce
Versión: Free
Addons necesarios:
  - WooCommerce Subscriptions (suscripciones)
  - WooCommerce PDF Invoices (facturas)
Función: Tienda solidaria

# 10. MEMBRESÍAS
Plugin: MemberPress o Paid Memberships Pro
Versión: PMP Free / MemberPress Premium
Función: Sistema de membresías

# 11. MAPAS
Plugin: WP Google Maps
Versión: Free/Pro
Función: Mapa de experiencias territoriales

# 12. FORMULARIOS
Plugin: WPForms o Gravity Forms
Versión: WPForms Free / Gravity Forms Premium
Función: Formularios de contacto, registro

# 13. NEWSLETTER
Plugin: MailPoet
Versión: Free
Función: Newsletter integrado

# 14. MULTIMEDIA
Plugin: Seriously Simple Podcasting
Versión: Free
Función: Podcasts

# 15. COMUNIDAD
Plugin: BuddyPress + bbPress
Versión: Free
Función: Red social + foros
Instalación de Plugins
bash
# Método 1: Desde WP Admin
Panel WP → Plugins → Añadir nuevo → Buscar → Instalar → Activar

# Método 2: Subir ZIP
Panel WP → Plugins → Subir plugin → Elegir archivo .zip

# Método 3: FTP/Manual
Descargar plugin → Descomprimir → 
Subir a wp-content/plugins/ → Activar desde panel
5️⃣ CONFIGURACIÓN INICIAL
Paso 1: Ajustes Generales
bash
# Panel WP → Ajustes → Generales
Título del sitio: Senda Sur
Descripción: Plataforma comunitaria, informativa, educativa, reflexiva y solidaria
URL de WordPress: http://sendasur.local
URL del sitio: http://sendasur.local
Zona horaria: America/Bogota
Formato de fecha: d/m/Y
Formato de hora: H:i
Paso 2: Enlaces Permanentes
bash
# Panel WP → Ajustes → Enlaces permanentes
Estructura: Nombre de la entrada
Ejemplo: http://sendasur.local/nombre-articulo/

# Esto genera URLs limpias y SEO-friendly
Paso 3: Lectura
bash
# Panel WP → Ajustes → Lectura
Página de inicio: [Crear página "Inicio"]
Página de entradas: [Crear página "Actualidad"]
Número de entradas: 12
Feed: Texto completo
Paso 4: Medios
bash
# Panel WP → Ajustes → Medios
Tamaño de miniatura: 300 x 300
Tamaño medio: 768 x 432 (16:9)
Tamaño grande: 1200 x 675 (16:9)
Tamaño máximo: 1920 x 1080

# Organizar subidas: Por mes y año ✓
Paso 5: Crear Menús Base
bash
# Panel WP → Apariencia → Menús

# MENÚ PRINCIPAL
Nombre: Menu Principal
Ubicación: Primary Menu
Elementos:
  - Inicio
  - Actualidad
  - Territorios
  - Formación
  - Red Senda
  - Tienda
  - Senda Online
  - Únete

# MENÚ FOOTER
Nombre: Footer Legal
Ubicación: Footer Menu
Elementos:
  - Aviso Legal
  - Política de Privacidad
  - Términos y Condiciones
  - Contacto
6️⃣ DESARROLLO POR MÓDULOS
MÓDULO 1: Custom Post Types (CPTs)
php
// Crear con Custom Post Type UI o código

// functions.php o plugin custom
function sendasur_register_cpts() {
    
    // 1. EXPERIENCIAS TERRITORIALES
    register_post_type('experiencia', [
        'labels' => [
            'name' => 'Experiencias',
            'singular_name' => 'Experiencia'
        ],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-location',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
        'rewrite' => ['slug' => 'experiencias']
    ]);
    
    // 2. CURSOS
    register_post_type('curso', [
        'labels' => [
            'name' => 'Cursos',
            'singular_name' => 'Curso'
        ],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-welcome-learn-more',
        'supports' => ['title', 'editor', 'thumbnail'],
        'rewrite' => ['slug' => 'cursos']
    ]);
    
    // 3. ORGANIZACIONES
    register_post_type('organizacion', [
        'labels' => [
            'name' => 'Organizaciones',
            'singular_name' => 'Organización'
        ],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-groups',
        'supports' => ['title', 'editor', 'thumbnail'],
        'rewrite' => ['slug' => 'organizaciones']
    ]);
    
    // 4. EVENTOS
    register_post_type('evento', [
        'labels' => [
            'name' => 'Eventos',
            'singular_name' => 'Evento'
        ],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => ['title', 'editor', 'thumbnail'],
        'rewrite' => ['slug' => 'eventos']
    ]);
    
    // 5. PODCAST
    register_post_type('podcast', [
        'labels' => [
            'name' => 'Podcasts',
            'singular_name' => 'Podcast'
        ],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-microphone',
        'supports' => ['title', 'editor', 'thumbnail'],
        'rewrite' => ['slug' => 'senda-online/podcast']
    ]);
    
    // 6. CAMPAÑAS
    register_post_type('campana', [
        'labels' => [
            'name' => 'Campañas',
            'singular_name' => 'Campaña'
        ],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-megaphone',
        'supports' => ['title', 'editor', 'thumbnail'],
        'rewrite' => ['slug' => 'campanas']
    ]);
}
add_action('init', 'sendasur_register_cpts');
MÓDULO 2: Taxonomías Personalizadas
php
function sendasur_register_taxonomies() {
    
    // REGIONES (para todo el contenido)
    register_taxonomy('region', 
        ['post', 'experiencia', 'organizacion', 'evento'],
        [
            'labels' => [
                'name' => 'Regiones',
                'singular_name' => 'Región'
            ],
            'hierarchical' => true,
            'rewrite' => ['slug' => 'region']
        ]
    );
    
    // TEMÁTICAS
    register_taxonomy('tematica',
        ['post', 'experiencia', 'curso'],
        [
            'labels' => [
                'name' => 'Temáticas',
                'singular_name' => 'Temática'
            ],
            'hierarchical' => true,
            'rewrite' => ['slug' => 'tematica']
        ]
    );
    
    // TIPOS DE ORGANIZACIÓN
    register_taxonomy('tipo_org',
        ['organizacion'],
        [
            'labels' => [
                'name' => 'Tipos de Organización',
                'singular_name' => 'Tipo'
            ],
            'hierarchical' => true
        ]
    );
}
add_action('init', 'sendasur_register_taxonomies');
MÓDULO 3: ACF Fields (Advanced Custom Fields)
php
// Configurar desde Panel WP → ACF → Field Groups

// GRUPO 1: Experiencia Territorial
Nombre: Datos de Experiencia
Ubicación: Post Type = experiencia
Campos:
  - ubicacion_municipio (Select)
  - coordenadas_lat (Text)
  - coordenadas_lng (Text)
  - contacto_email (Email)
  - contacto_telefono (Text)
  - contacto_whatsapp (Text)
  - sitio_web (URL)
  - redes_sociales (Repeater)
      - red (Select: Facebook, Instagram, Twitter, etc.)
      - url (URL)
  - descripcion_corta (Textarea)
  - areas_trabajo (Checkbox: DDHH, Cultura, Ambiente, etc.)
  - galeria_fotos (Gallery)

// GRUPO 2: Curso
Nombre: Datos de Curso
Ubicación: Post Type = curso
Campos:
  - precio (Number) - 0 = Gratis
  - duracion_horas (Number)
  - nivel (Select: Básico, Intermedio, Avanzado)
  - modalidad (Select: Online, Presencial, Híbrido)
  - fecha_inicio (Date Picker)
  - fecha_fin (Date Picker)
  - inscritos (Number)
  - cupo_maximo (Number)
  - instructor (Text)
  - url_inscripcion (URL)
  - syllabus (File - PDF)

// GRUPO 3: Organización
Nombre: Datos de Organización
Ubicación: Post Type = organizacion
Campos:
  - año_fundacion (Number)
  - ubicacion_municipio (Select)
  - coordenadas (Map - si tienes ACF Pro)
  - logo (Image)
  - contacto (Group)
      - email (Email)
      - telefono (Text)
      - direccion (Text)
  - equipo_numero (Number)
  - enfoque (Textarea)

// GRUPO 4: Evento
Nombre: Datos de Evento
Ubicación: Post Type = evento
Campos:
  - fecha_evento (Date Time Picker)
  - hora_inicio (Time Picker)
  - hora_fin (Time Picker)
  - ubicacion_tipo (Select: Presencial, Virtual, Híbrido)
  - direccion (Text)
  - url_virtual (URL)
  - organizador (Post Object - Organización)
  - registro_requerido (True/False)
  - url_registro (URL)

// GRUPO 5: Campaña
Nombre: Datos de Campaña
Ubicación: Post Type = campana
Campos:
  - meta_firmas (Number)
  - firmas_actuales (Number)
  - urgente (True/False)
  - fecha_limite (Date Picker)
  - url_accion (URL)
  - texto_cta (Text)
MÓDULO 4: Páginas Base (crear desde WP Admin)
bash
# Páginas a crear:

1. INICIO (Home)
   - Template: Homepage
   - Constructor: Elementor

2. ACTUALIDAD
   - Template: Blog Archive
   - Mostrar: Posts

3. TERRITORIOS
   - Template: Mapa + Grid
   - Custom Template

4. EXPERIENCIAS TERRITORIALES
   - Archive de CPT 'experiencia'

5. FORMACIÓN
   - Archive de CPT 'curso'
   - + Biblioteca de Recursos

6. RED SENDA
   - Template: Directorio Organizaciones
   - + Formulario de registro

7. TIENDA SOLIDARIA
   - WooCommerce Shop Page

8. SENDA ONLINE
   - Template: Multimedia Hub
   - Podcasts + Videos

9. ÚNETE
   - Template: Membership
   - Formulario de membresía

10. NOSOTROS
    - Página estándar
    - Quiénes somos, equipo, historia

11. CONTACTO
    - Formulario + Info

12. AVISO LEGAL
13. POLÍTICA DE PRIVACIDAD
14. TÉRMINOS Y CONDICIONES
7️⃣ ASSETS Y RECURSOS
Paleta de Colores (variables CSS)
css
/* wp-content/themes/sendasur-theme/assets/css/variables.css */

:root {
    /* Colores Principales */
    --color-primary: #E8744F;        /* Terracota */
    --color-secondary: #10B981;      /* Verde Andino */
    --color-accent: #F59E0B;         /* Amarillo Maíz */
    
    /* Colores Funcionales */
    --color-info: #0EA5E9;           /* Azul */
    --color-success: #10B981;        /* Verde */
    --color-warning: #F59E0B;        /* Amarillo */
    --color-danger: #EF4444;         /* Rojo */
    
    /* Colores Categorías */
    --cat-ambiente: #10B981;
    --cat-ddhh: #EF4444;
    --cat-cultura: #F59E0B;
    --cat-educacion: #3B82F6;
    --cat-genero: #8B5CF6;
    --cat-economia: #F97316;
    
    /* Neutrales */
    --color-text: #1F2937;
    --color-text-light: #6B7280;
    --color-bg: #FFFFFF;
    --color-bg-gray: #F3F4F6;
    --color-border: #E5E7EB;
    
    /* Tipografía */
    --font-heading: 'Montserrat', sans-serif;
    --font-body: 'Inter', sans-serif;
    
    /* Tamaños */
    --text-xs: 0.75rem;     /* 12px */
    --text-sm: 0.875rem;    /* 14px */
    --text-base: 1rem;      /* 16px */
    --text-lg: 1.125rem;    /* 18px */
    --text-xl: 1.25rem;     /* 20px */
    --text-2xl: 1.5rem;     /* 24px */
    --text-3xl: 1.875rem;   /* 30px */
    --text-4xl: 2.25rem;    /* 36px */
    --text-5xl: 3rem;       /* 48px */
    
    /* Espaciado */
    --space-1: 0.25rem;     /* 4px */
    --space-2: 0.5rem;      /* 8px */
    --space-3: 0.75rem;     /* 12px */
    --space-4: 1rem;        /* 16px */
    --space-5: 1.25rem;     /* 20px */
    --space-6: 1.5rem;      /* 24px */
    --space-8: 2rem;        /* 32px */
    --space-10: 2.5rem;     /* 40px */
    --space-12: 3rem;       /* 48px */
    --space-16: 4rem;       /* 64px */
    
    /* Breakpoints */
    --bp-sm: 640px;
    --bp-md: 768px;
    --bp-lg: 1024px;
    --bp-xl: 1280px;
    --bp-2xl: 1536px;
    
    /* Sombras */
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
    --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
    
    /* Bordes */
    --radius-sm: 0.25rem;   /* 4px */
    --radius: 0.5rem;       /* 8px */
    --radius-md: 0.75rem;   /* 12px */
    --radius-lg: 1rem;      /* 16px */
    --radius-full: 9999px;
    
    /* Transiciones */
    --transition: all 0.3s ease;
}
Fuentes Google
html
<!-- Añadir en header.php -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
```

### Estructura CSS Recomendada
```
assets/css/
├── variables.css         # Variables globales
├── reset.css            # Reset/normalize
├── base.css             # Estilos base
├── components/
│   ├── buttons.css
│   ├── cards.css
│   ├── forms.css
│   ├── header.css
│   ├── footer.css
│   └── navigation.css
├── layouts/
│   ├── grid.css
│   ├── container.css
│   └── sections.css
├── pages/
│   ├── home.css
│   ├── archive.css
│   └── single.css
└── utilities.css        # Clases de utilidad
JavaScript Esencial
javascript
// assets/js/main.js

document.addEventListener('DOMContentLoaded', function() {
    
    // 1. MOBILE MENU TOGGLE
    const menuToggle = document.querySelector('.menu-toggle');
    const mobileMenu = document.querySelector('.mobile-menu');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
        });
    }
    
    // 2. STICKY HEADER
    const header = document.querySelector('header');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            header.classList.add('sticky');
        } else {
            header.classList.remove('sticky');
        }
    });
    
    // 3. SMOOTH SCROLL
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // 4. COUNT UP ANIMATION (stats section)
    const stats = document.querySelectorAll('.stat-number');
    const animateValue = (obj, start, end, duration) => {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            obj.innerHTML = Math.floor(progress * (end - start) + start);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = parseInt(entry.target.dataset.target);
                animateValue(entry.target, 0, target, 2000);
                observer.unobserve(entry.target);
            }
        });
    });
    
    stats.forEach(stat => observer.observe(stat));
    
});
8️⃣ REFERENCIAS Y INSPIRACIÓN
Webs de Referencia
bash
# DISEÑO Y ARQUITECTURA
La Silla Vacía: https://www.lasillavacia.com/
  - Inspiración: Arquitectura, red de expertos, portales regionales

Wambra: https://wambra.ec/
  - Inspiración: Enfoque comunitario, mapeo, plataforma dual
  
Comunidades Wambra: https://comunidades.wambra.ec/
  - Inspiración: Sistema de mapeo, directorio interactivo

Cuestión Pública: https://cuestionpublica.com/
  - Inspiración: Modelo de membresías, diseño limpio

# WORDPRESS PUBLISHERS
The Wire (India): https://thewire.in/
  - Inspiración: Layout, navegación

Epicentro: https://www.epicentro.com.co/
  - Inspiración: Medio local colombiano
Recursos Gratuitos
bash
# IMÁGENES
Unsplash: https://unsplash.com/
Pexels: https://www.pexels.com/
Pixabay: https://pixabay.com/

# ICONOS
Font Awesome: https://fontawesome.com/
Heroicons: https://heroicons.com/
Phosphor Icons: https://phosphoricons.com/

# ILUSTRACIONES
unDraw: https://undraw.co/
Humaaans: https://www.humaaans.com/

# MAPAS
OpenStreetMap: https://www.openstreetmap.org/
Leaflet.js: https://leafletjs.com/

# HERRAMIENTAS
Figma: https://figma.com (wireframes)
Canva: https://canva.com (gráficos)
TinyPNG: https://tinypng.com/ (optimizar imágenes)
9️⃣ CHECKLIST DE IMPLEMENTACIÓN
FASE 1: Setup (Semana 1)
bash
□ Instalar WordPress en localhost
□ Instalar tema base (Astra/GeneratePress/Kadence)
□ Instalar plugins esenciales
□ Configurar ajustes básicos WP
□ Crear estructura de menús
□ Configurar enlaces permanentes
□ Crear páginas base (sin contenido)
FASE 2: Custom Post Types (Semana 2)
bash
□ Crear CPT: Experiencias
□ Crear CPT: Cursos
□ Crear CPT: Organizaciones
□ Crear CPT: Eventos
□ Crear CPT: Podcasts
□ Crear CPT: Campañas
□ Crear taxonomías (Regiones, Temáticas, etc.)
□ Configurar ACF fields para cada CPT
FASE 3: Homepage (Semana 3)
bash
□ Diseñar header
□ Crear hero section
□ Implementar barra de impacto
□ Grid de actualidad
□ Sección mapa (placeholder)
□ Multimedia section
□ Formación destacada
□ Tienda preview
□ Red Senda section
□ Newsletter signup
□ Footer completo
FASE 4: Páginas Internas (Semana 4)
bash
□ Template: Actualidad (blog archive)
□ Template: Single post
□ Template: Experiencias (archive + single)
□ Template: Cursos (archive + single)
□ Template: Organizaciones (directorio)
□ Página: Nosotros
□ Página: Contacto
□ Páginas legales
FASE 5: Funcionalidades (Semana 5-6)
bash
□ Configurar WooCommerce
□ Añadir productos de prueba
□ Configurar pasarela de pagos (test mode)
□ Instalar y configurar LMS
□ Crear curso de prueba
□ Configurar membresías
□ Implementar formularios
□ Configurar newsletter
FASE 6: Mapeo Territorial (Semana 7)
bash
□ Instalar plugin de mapas
□ Configurar API key (Google Maps)
□ Crear sistema de coordenadas
□ Añadir markers de prueba
□ Implementar filtros
□ Conectar con CPT Experiencias
□ Crear popups informativos
□ Testing responsive
FASE 7: Multimedia (Semana 8)
bash
□ Configurar podcasting plugin
□ Diseñar player de audio
□ Integrar con Spotify/Soundcloud (si aplica)
□ Configurar video (YouTube/Vimeo embeds)
□ Crear galería de medios
□ Implementar transmisión en vivo (streaming)
FASE 8: Optimización (Semana 9)
bash
□ Optimizar imágenes
□ Configurar caché
□ Minificar CSS/JS
□ Lazy loading
□ CDN setup (opcional)
□ Performance testing (PageSpeed)
□ Mobile testing
□ Cross-browser testing
FASE 9: Contenido (Semana 10-11)
bash
□ Cargar contenido de prueba (20-30 posts)
□ Crear 10 experiencias territoriales
□ Añadir 5 organizaciones
□ Publicar 3 cursos
□ Crear calendario de eventos
□ Subir 5 episodios de podcast
□ Añadir 10-15 productos tienda
□ Textos legales completos
FASE 10: Pre-Lanzamiento (Semana 12)
bash
□ Testing completo
□ Corrección de bugs
□ SEO on-page (meta descriptions, etc.)
□ Google Analytics setup
□ Google Search Console
□ Backups configurados
□ Seguridad (SSL, firewall)
□ Formulario de contacto testeado
□ Emails transaccionales funcionando
□ Documentación para editores
🚀 COMANDOS ÚTILES
WordPress CLI (si lo tienes instalado)
bash
# Actualizar WordPress
wp core update

# Listar plugins
wp plugin list

# Activar plugin
wp plugin activate nombre-plugin

# Crear usuario admin
wp user create editor editor@sendasur.org --role=editor

# Limpiar caché
wp cache flush

# Exportar base de datos
wp db export backup.sql

# Buscar y reemplazar URLs (migración)
wp search-replace 'http://localhost' 'https://sendasur.org'
Git (Control de versiones - Opcional pero recomendado)
bash
# Inicializar repositorio
git init

# .gitignore para WordPress
wp-config.php
wp-content/uploads/
*.log
.DS_Store

# Primer commit
git add .
git commit -m "Configuración inicial Senda Sur"

# Crear rama de desarrollo
git checkout -b development

# Commits frecuentes
git add .
git commit -m "Descripción del cambio"
📝 NOTAS IMPORTANTES
Seguridad
php
// Siempre sanitizar inputs
$texto = sanitize_text_field($_POST['campo']);
$email = sanitize_email($_POST['email']);
$url = esc_url($_POST['url']);

// Validar nonces en formularios
wp_nonce_field('mi_accion', 'mi_nonce');

// Verificar capacidades de usuario
if (current_user_can('edit_posts')) {
    // código
}
Performance
bash
# Optimizar base de datos regularmente
# Plugin: WP-Optimize

# Usar CDN para assets estáticos
# Cloudflare (free tier)

# Comprimir imágenes ANTES de subir
# TinyPNG o ShortPixel

# Lazy load images
# Plugin: Lazy Load by WP Rocket

# Caché de objetos (si es posible)
# Redis o Memcached
Backups
bash
# Automatizar backups con UpdraftPlus
Frecuencia: Diario
Retención: 7 días
Destino: Google Drive / Dropbox

# Backup manual antes de cambios grandes
wp db export pre-cambio-$(date +%Y%m%d).sql
🆘 RESOLUCIÓN DE PROBLEMAS COMUNES
Error "Error al establecer conexión con la BD"
php
// Verificar wp-config.php
define('DB_NAME', 'sendasur_db');     // ✓ Nombre correcto?
define('DB_USER', 'root');             // ✓ Usuario correcto?
define('DB_PASSWORD', '');             // ✓ Password correcto?
define('DB_HOST', 'localhost');        // ✓ Host correcto?
Página en blanco / Error 500
php
// Activar debug en wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);

// Revisar error_log en:
// wp-content/debug.log

// Desactivar todos los plugins
// Reactivar uno por uno para identificar conflicto
Error de permisos de archivos
bash
# Linux/Mac - Desde terminal en carpeta WordPress
sudo chown -R www-data:www-data .
sudo find . -type d -exec chmod 755 {} \;
sudo find . -type f -exec chmod 644 {} \;

# Windows/XAMPP
# Clic derecho → Propiedades → Seguridad
# Dar permisos completos a usuario actual
Memoria agotada
php
// wp-config.php
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '512M');

// Si no funciona, editar php.ini
memory_limit = 256M
```

---

## 📞 CONTACTO Y SOPORTE
```
Proyecto: Senda Sur
Desarrollador: Cristhian Pérez Ponce
Email: [tu-email]
Ubicación: Pasto, Nariño, Colombia
Inicio: Febrero 2025
📚 RECURSOS DE APRENDIZAJE
WordPress
bash
Documentación oficial: https://developer.wordpress.org/
WP Beginner: https://www.wpbeginner.com/
WP Tavern: https://wptavern.com/
CSS/Diseño
bash
CSS Tricks: https://css-tricks.com/
Smashing Magazine: https://www.smashingmagazine.com/
Frontend Mentor: https://www.frontendmentor.io/
Comunidad
bash
WordPress Support: https://wordpress.org/support/
Stack Overflow: https://stackoverflow.com/questions/tagged/wordpress
Reddit r/WordPress: https://reddit.com/r/wordpress
✅ SIGUIENTE PASO
¡Empieza por aquí!

bash
1. ✅ Instalar Local by Flywheel
2. ✅ Crear sitio "sendasur-local"
3. ✅ Instalar Astra theme
4. ✅ Instalar Elementor
5. ✅ Revisar este documento paso a paso
6. 🚀 ¡A construir!
💡 Consejo Final:
No intentes hacer todo a la vez. Avanza módulo por módulo, valida cada funcionalidad antes de pasar a la siguiente. Guarda este archivo, actualízalo conforme avances, y márcalo como tu "biblia" del proyecto.

¡Éxito con Senda Sur! 🌱

Última actualización: Febrero 2025
Versión: 1.0.0