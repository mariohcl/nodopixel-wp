# NodoPixel · Tema WordPress

Tema a medida del sitio [nodopixel.cl](https://nodopixel.cl). Al activarlo deja el sitio armado: crea las páginas con su contenido, importa imágenes y video a la biblioteca de medios, arma los menús y crea el formulario de contacto.

**Versión:** 1.1.0 · **WordPress:** 7.0 o superior · **PHP:** 8.1 o superior

## Plugins necesarios

| Plugin | Para qué |
|---|---|
| Advanced Custom Fields (gratuito) | Editar textos e imágenes de cada página |
| Contact Form 7 | Formulario de contacto (el tema lo crea solo) y Cloudflare Turnstile |
| SMTP2GO | Envío de los correos del formulario |

Si falta alguno, el escritorio muestra un aviso.

## Instalación

1. Copia el tema en `wp-content/themes/nodopixel` (si clonas el repo, renombra la carpeta `nodopixel-wp` a `nodopixel`).
2. Instala y activa los tres plugins.
3. Activa el tema en **Apariencia → Temas**.

Al activarlo se crean estas páginas:

| Página | Plantilla |
|---|---|
| Inicio | `front-page.php` |
| Nosotros | `template-nosotros.php` |
| Servicios | `template-servicios.php` |
| Proceso | `template-proceso.php` |
| Contacto | `template-contacto.php` |
| Gracias | `template-gracias.php` |
| Política de privacidad | `template-legal.php` |
| Política de cookies | `template-legal.php` |

Las páginas de ejemplo de WordPress ("Hola, mundo" y "Página de ejemplo") van a la papelera solo si nadie las editó. Los medios de `seed/` se importan por partes al entrar al escritorio.

En **Apariencia → NodoPixel** se ve el estado de la instalación y hay un botón para revisar y crear lo que falte, sin sobrescribir lo que ya se editó.

## Pasos finales

1. **Correo público:** Páginas → Inicio → pestaña *Ajustes generales*. Se muestra en el sitio y en los datos estructurados.
2. **Destinatario de las consultas:** Contacto → Contacto NodoPixel → pestaña *Correo* → *Para*. Es independiente del correo público (al crearse, el formulario usa el correo del administrador de WordPress).
3. **SMTP2GO:** Ajustes → SMTP2GO → API key y remitente verificado de nodopixel.cl.
4. **Cloudflare Turnstile:** Contacto → Integración → Cloudflare Turnstile, con las claves de un widget en modo *Invisible*.
5. **Políticas:** completar lo resaltado en amarillo en Privacidad y Cookies (razón social, RUT, correo, hosting y proveedor de correo).
6. **Google:** enviar `/wp-sitemap.xml` en Search Console.

## Actualizaciones

Al subir una versión nueva, `inc/upgrade.php` corre una vez al entrar al escritorio. Crea las páginas y medios nuevos y cambia solo los textos que siguen iguales a los de la versión anterior; lo editado no se toca.

## SEO

El tema genera title, description, Open Graph, datos estructurados (JSON-LD), robots y ajusta el sitemap de WordPress. Si hay un plugin de SEO activo (Yoast, Rank Math, AIOSEO o SEOPress), el tema deja de imprimir sus propias etiquetas.

## Estructura

```
├── style.css            Cabecera del tema
├── functions.php        Carga los archivos de /inc
├── front-page.php       Inicio
├── template-*.php       Plantillas de página
├── header.php, footer.php, page.php, index.php, 404.php
├── parts/               Bloques reutilizables (logo, outro, forma de crear)
├── inc/
│   ├── helpers.php      Lectura de campos con valores por defecto, imágenes, textos
│   ├── defaults.php     Contenido inicial de cada página
│   ├── setup.php        Soportes, menús, CSS/JS, limpieza y velocidad
│   ├── acf.php          Campos editables (definidos en PHP)
│   ├── seo.php          Metadatos, Open Graph, JSON-LD, robots, sitemap
│   ├── forms.php        Contact Form 7: plantilla, correo, mensajes, Turnstile
│   ├── menus.php        Walker del menú grande y del footer
│   ├── installer.php    Instalación al activar
│   ├── upgrade.php      Migraciones entre versiones
│   ├── admin.php        Avisos y página Apariencia → NodoPixel
│   └── legal-content.php Textos de privacidad y cookies
├── assets/
│   ├── css/main.css
│   ├── js/main.js
│   ├── vendor/gsap/     GSAP, ScrollTrigger, ScrollSmoother
│   ├── fonts/           Zalando Sans (woff2, con su licencia)
│   └── img/             Logos, favicon, imagen Open Graph
└── seed/                Imágenes y video que se importan al activar
```

## Licencia

Todos los derechos reservados · NodoPixel.
