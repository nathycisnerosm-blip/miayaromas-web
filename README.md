# Mía & Aromas · tema de WordPress

Tema de WordPress hecho a medida para **Mía & Aromas**, un emprendimiento de velas artesanales de soya hechas a mano en Quito, Ecuador.

Sitio en línea: https://miayaromas.online

## Qué hace el sitio

- **Catálogo de velas** con fichas de producto, galería de fotos y productos relacionados.
- **Pedidos por WhatsApp**: cada vela tiene su botón «Pedir» que abre el chat con el nombre de la vela ya escrito. No hay carrito ni pago en línea.
- **Filtros por ocasión** (Navidad, novena, regalos, decoración, etc.) y **por colección** (tipo de envase).
- **Portada** con carrusel, compra por ocasión, destacados, «Cómo pedir» y banner de regalos.
- **Precio opcional**: si una vela no tiene precio cargado, se muestra «Consulta el precio por WhatsApp».
- **Página de ajustes** (Ajustes › Mía & Aromas) para cambiar WhatsApp, correo, Instagram y ciudad sin tocar código.
- **Contenido inicial**: al activar el tema se crean las ocasiones, las colecciones, velas de ejemplo y las páginas básicas.
- Menú móvil, botón flotante de WhatsApp y diseño adaptado a celulares.

## Tecnología

- WordPress con tema clásico en PHP (sin constructor de páginas).
- Tipo de contenido propio `producto` («Velas») con taxonomías `ocasion` y `envase`.
- Campos propios de precio, aroma, tamaño y galería.
- CSS propio y JavaScript sin librerías. Tipografías Playfair Display y Montserrat desde Google Fonts.

## Estructura

```
style.css                 estilos y cabecera del tema
functions.php             tipo de contenido, taxonomías, campos, ajustes y funciones de WhatsApp
inc/seed.php              contenido inicial
front-page.php            portada
archive-producto.php      catálogo
taxonomy.php              catálogo filtrado por ocasión o colección
single-producto.php       ficha de una vela
page.php, index.php, 404.php
header.php, footer.php
template-parts/card.php   tarjeta de vela
assets/js/main.js         menú móvil, carrusel y galería
```

## Instalación

1. Copiá la carpeta del tema en `wp-content/themes/miayaromas`.
2. Agregá las imágenes en `assets/img/` (ver nota abajo).
3. Activá el tema en Apariencia › Temas.
4. Revisá los datos de contacto en Ajustes › Mía & Aromas.

> Las imágenes (`assets/img/`, incluidos los logos) no están en este repositorio porque son fotos y marca del negocio.

## Créditos

Diseño y desarrollo: Nathaly Cisneros.
La marca, los textos, los productos y las fotos son de Mía & Aromas.
