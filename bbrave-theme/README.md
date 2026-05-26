# Bbrave.Studio — WordPress Theme

## Instalación

1. Sube la carpeta `bbrave-theme` a `/wp-content/themes/`
2. Activa el tema en **Apariencia → Temas**
3. Al activar se registran los CPTs y se vacían los permalinks automáticamente
4. Si los permalinks no funcionan, ir a **Ajustes → Permalinks** y guardar sin cambiar nada

---

## Estructura de archivos

```
bbrave-theme/
├── style.css                  ← Declaración del tema (requerido por WP)
├── functions.php              ← Setup, CPTs, meta boxes, helpers
├── header.php                 ← Cursor, curtain, nav
├── footer.php                 ← Footer + ticker
├── index.php                  ← Fallback template
├── page.php                   ← Página genérica
├── front-page.php             ← Home (se usa si hay "Página estática" configurada)
├── archive-bbrave_work.php    ← Lista de works /works/
├── single-bbrave_work.php     ← Work individual /works/nombre/
├── page-about.php             ← /about/ (Template Name: About)
├── page-gallery.php           ← /gallery/ (Template Name: Gallery)
├── page-contact.php           ← /contact/ (Template Name: Contact)
└── assets/
    ├── css/main.css           ← Todos los estilos
    └── js/main.js             ← Cursor, curtain, floating img, scroll reveal
```

---

## Configuración post-instalación

### 1. Configurar la página de inicio
- **Ajustes → Lectura → Tu página de inicio muestra:** "Una página estática"
- **Página de inicio:** crear una página llamada "Home" (no necesita contenido)
- WordPress usará `front-page.php` automáticamente

### 2. Crear páginas con sus templates
Crear las siguientes páginas en **Páginas → Añadir nueva** y asignar el template en el panel derecho ("Template"):

| Página  | Slug     | Template        |
|---------|----------|-----------------|
| About   | about    | About           |
| Gallery | gallery  | Gallery         |
| Contact | contact  | Contact         |

### 3. Cargar Works (portfolio)
- Ir a **Works → Añadir nuevo**
- Título = nombre del proyecto
- Imagen destacada = foto principal (usar proporción 3:4 o 16:9)
- Panel lateral: año, subtítulo (ej. `-/ Branding & Identity`), tags (ej. `Branding, Campaign`), imagen hover opcional
- El orden se controla con el campo **Order** (menú → orden del menú, menor = primero)

### 4. Cargar Gallery
- Ir a **Gallery → Add Image**
- Sólo necesita título e imagen destacada (proporción 3:4 recomendada)
- El orden se controla con **Menu Order** en el panel derecho (Document → Page Attributes → Order)

### 5. Datos de contacto
En la página Contact, se pueden editar el email, teléfono e Instagram usando **Custom Fields** visibles en el editor:
- `_bbrave_contact_email`
- `_bbrave_contact_phone`
- `_bbrave_contact_instagram`

O simplemente editar directamente el archivo `page-contact.php` con los valores fijos.

### 6. Formulario de contacto (opcional)
- Instalar plugin **Contact Form 7**
- Crear un formulario
- Copiar su ID numérico
- Añadir el custom field `_bbrave_cf7_id` en la página Contact con ese ID

---

## Plugins recomendados

| Plugin | Para qué |
|--------|----------|
| Contact Form 7 | Formulario de contacto |
| Classic Editor | Si prefieres editar sin Gutenberg |
| Advanced Custom Fields (ACF) | Para gestionar galería de imágenes en works de forma visual |
| Yoast SEO | SEO básico |
| WP Rocket | Cache y performance |

---

## Personalización

### Cambiar colores
Editar las CSS variables al inicio de `assets/css/main.css`:
```css
:root {
  --cream:  #f2ede6;   /* fondo principal */
  --ink:    #1a1814;   /* texto e ink */
  --mid:    #9a9488;   /* textos secundarios */
}
```

### Cambiar email/datos fijos
Buscar y reemplazar `hola@bbrave.studio` y `+56 9 6208 0410` en `page-contact.php`

### Añadir imágenes hero en Home
Los 2 works con menor **Menu Order** aparecen automáticamente en el hero de la home.

---

## Requisitos
- WordPress 6.0+
- PHP 8.0+
- Imágenes recomendadas: mínimo 1400px de ancho
