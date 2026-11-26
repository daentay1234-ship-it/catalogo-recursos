# Catálogo de recursos educativos

Aplicación web para guardar y encontrar tutoriales, papers, videos y herramientas útiles para materias de desarrollo de software en la UM. Un alumno o docente puede filtrar por tema y nivel para encontrar lo que necesita.

Proyecto de la Opción C: sistemas cliente-servidor con PHP, HTML, CSS, JavaScript y MySQL.

## Qué hace

Sin iniciar sesión:

- Ver el catálogo completo.
- Buscar por título.
- Filtrar por tema, nivel y tipo sin recargar la página.
- Abrir el enlace de cada recurso.

Con sesión iniciada:

- Agregar recursos.
- Editar recursos.
- Eliminar recursos con confirmación.

## Tecnologías

| Capa | Herramientas |
| --- | --- |
| Presentación | HTML, CSS, Bootstrap 5, jQuery |
| Lógica | PHP 8 |
| Datos | MySQL o MariaDB con PDO |

Bootstrap y jQuery se cargan desde CDN, así que se necesita conexión a internet.

## Instalación con XAMPP

1. Instala [XAMPP](https://www.apachefriends.org/) con PHP 8 o superior.
2. Clona el repositorio dentro de la carpeta `htdocs`:

   ```
   git clone URL_DEL_REPOSITORIO catalogo-recursos
   ```

3. Abre el panel de XAMPP e inicia **Apache** y **MySQL**.
4. Entra a `http://localhost/phpmyadmin`, abre la pestaña **Importar**, selecciona `sql/base.sql` y ejecuta.
5. Abre `http://localhost/catalogo-recursos`.

Si tu MySQL tiene otro usuario o contraseña, cámbialos en `config/db.php`.

Al importar `sql/base.sql` de nuevo, las tablas se borran y se crean con los datos iniciales.

## Usuario de prueba

| Usuario | Contraseña |
| --- | --- |
| admin | admin123 |

Esta cuenta es solo para pruebas locales.

## Cómo usarlo

1. En la página principal usa el buscador o las listas de tema, nivel y tipo.
2. Presiona **Limpiar** para quitar los filtros.
3. Presiona **Abrir** para ir al recurso.
4. Para administrar el catálogo, presiona **Iniciar sesión**.
5. Usa **Agregar recurso**, **Editar** o **Eliminar**.

## Estructura

```
catalogo-recursos/
├── config/db.php            Conexión a la base de datos
├── includes/
│   ├── funciones.php        Sesión, validaciones y funciones de apoyo
│   ├── header.php           Encabezado y mensajes
│   └── footer.php           Pie y scripts
├── css/estilos.css
├── js/app.js                Filtros y ventanas modales
├── sql/base.sql             Tablas y datos iniciales
├── index.php                Catálogo y filtros
├── guardar.php              Crear y actualizar
├── eliminar.php             Eliminar
├── login.php
└── logout.php
```

## Base de datos

- `temas`: temas disponibles.
- `recursos`: título, tipo, tema, nivel, enlace y valoración. Se relaciona con `temas` por medio de `tema_id`.
- `usuarios`: cuentas que pueden administrar el catálogo.

## Operaciones CRUD

| Operación | Archivo | Consulta |
| --- | --- | --- |
| Crear | `guardar.php` | `INSERT` |
| Leer | `index.php` | `SELECT` con `INNER JOIN` |
| Actualizar | `guardar.php` | `UPDATE` |
| Eliminar | `eliminar.php` | `DELETE` |

## Seguridad

- Consultas preparadas con PDO.
- Contraseñas guardadas con `password_hash`.
- Validación en el navegador y en el servidor.
- Escape de datos antes de mostrarlos.
- Token en los formularios que envían datos por POST.
- Cookie opcional para recordar el nombre de usuario durante 30 días.
