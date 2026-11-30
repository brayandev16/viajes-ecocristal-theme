# Viajes EcoCristal — Tema WordPress

Tema clásico de WordPress para **Viajes EcoCristal**, un portal turístico enfocado en Caño Cristales y destinos de Colombia. Incluye plantillas para inicio, planes, galería, nosotros y contacto, con contenido administrable mediante Advanced Custom Fields (ACF).

## Funcionalidades

- Inicio con hero, destinos, beneficios, planes y secciones editables.
- Plantillas dedicadas para **Contacto**, **Galería de Colores**, **Sobre Nosotros** y **Planes**.
- Grupos de campos ACF registrados en código (sin importar JSON).
- Formulario de contacto mediante shortcode de Contact Form 7 (opcional).
- Menús de navegación principal y footer.
- Estilos Tailwind + CSS propio y tipografías de Google Fonts.
- Diseño responsive y soporte para logo personalizado.

## Stack

| Capa | Tecnología |
| --- | --- |
| CMS | WordPress 6.0+ |
| Lenguaje | PHP 8.0+ |
| Campos | Advanced Custom Fields 6.x |
| Estilos | Tailwind CSS (Play CDN) + CSS propio |
| Formularios | Contact Form 7 (opcional) |
| Tipografías | EB Garamond, Plus Jakarta Sans, Material Symbols |

## Requisitos

- WordPress 6.0 o superior.
- PHP 8.0 o superior.
- ACF 6.x. Los grupos usan campos `repeater`, por lo que **se requiere ACF Pro** para la galería y los planes; con ACF free esos campos no estarán disponibles.
- Contact Form 7 (opcional, para el formulario de contacto).
- Conexión a internet para las fuentes y Tailwind CDN.

## Instalación

1. Clona el tema dentro de `wp-content/themes` con el nombre de carpeta `viajes-ecocristal`:

```bash
cd wp-content/themes
git clone https://github.com/brayandev16/viajes-ecocristal-theme.git viajes-ecocristal
```

2. Activa el tema en **Apariencia → Temas**.
3. Instala y activa ACF Pro y, si lo necesitas, Contact Form 7.
4. Crea las páginas y asigna las plantillas:

| Página | Plantilla | Slug sugerido |
| --- | --- | --- |
| Inicio | Página de inicio (automática) | `inicio` |
| Contacto | Contacto | `contacto` |
| Galería | Galería de Colores | `galeria` |
| Nosotros | Sobre Nosotros | `nosotros` |
| Planes | Planes | `planes` |

5. En **Ajustes → Lectura**, selecciona una página estática como portada.
6. Configura los menús **Primary Menu** y **Footer Menu** en **Apariencia → Menús**.
7. Edita cada página y completa los campos ACF.

### Formulario de contacto

Crea un formulario en Contact Form 7, copia su shortcode y pégalo en el campo **Shortcode del formulario** de la página de Contacto. Si el campo está vacío, la plantilla muestra un formulario de ejemplo deshabilitado.

## Estructura

```text
.
├── assets/
│   ├── css/main.css
│   ├── js/main.js
│   └── images/
├── inc/                    # Grupos de campos ACF
├── template-parts/
│   ├── head-tailwind.php
│   ├── hero.php
│   ├── navbar.php
│   └── footer-main.php
├── front-page.php
├── page-contacto.php
├── page-galeria.php
├── page-nosotros.php
├── page-planes.php
├── functions.php
├── header.php
├── footer.php
└── style.css
```

## Personalización

- **Contenido**: campos ACF por página; los grupos se registran automáticamente desde `inc/acf-*.php`.
- **Colores y configuración de Tailwind**: `template-parts/head-tailwind.php`.
- **Estilos propios**: `assets/css/main.css`.
- **Datos de contacto de respaldo**: `inc/acf-contacto.php` y `page-contacto.php`.
- **Menús y logo**: Personalizador y menús de WordPress.

## Nota de producción

El tema carga Tailwind mediante el Play CDN, útil para desarrollo pero no recomendado para producción. Para un sitio en vivo se recomienda compilar Tailwind a un CSS local y encolarlo desde `functions.php`.

## Seguridad

Este repositorio contiene únicamente el tema. No incluye `wp-config.php`, la base de datos, la carpeta `uploads/`, logs ni credenciales. Si trabajas sobre una instalación completa, mantén esos archivos fuera del control de versiones.

## Referencias

- [Documentación de temas WordPress](https://developer.wordpress.org/themes/)
- [Advanced Custom Fields](https://www.advancedcustomfields.com/)
- [Contact Form 7](https://contactform7.com/)
