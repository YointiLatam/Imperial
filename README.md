# Imperial Parts Import SAC

Landing page y catálogo de autopartes de **Imperial Parts Import SAC**, con un panel de administración para gestionar productos y usuarios.

Desarrollado por **Yointi Latam**.

## Stack

| Capa | Tecnología |
|---|---|
| Backend | Laravel 13 (PHP 8.3+) |
| Vistas públicas | Blade, renderizado en servidor (SEO del catálogo) |
| Panel de administración | Livewire 4 + Alpine.js (incluido en Livewire) |
| Estilos | Tailwind CSS 4 vía Vite |
| Base de datos | MySQL 8 |
| Autenticación | Sesión de Laravel (login propio, sin registro público) |

Es un único repositorio: no hay API ni frontend separado.

## Roles

| Rol | Permisos |
|---|---|
| `administrador` | Todo: productos, marcas, **usuarios** y **configuración del sitio** |
| `trabajador` | Productos y marcas; editar su propio perfil |
| Visitante | Ver el inicio y el detalle de producto |

- No hay registro público: los usuarios los crea el administrador.
- No hay recuperación de contraseña por correo: el login indica escribir a contacto.
- Los roles se manejan con un enum (`App\Enums\Role`) y Policies (`app/Policies`).

## Módulos

**Sitio público**
- Inicio, de una sola página con anclas: hero, buscador "Encuentra tu repuesto", novedades (los más recientes), marcas (informativo, sin enlace), repuestos por sistema, nosotros y contacto.
- Catálogo (sección del inicio): búsqueda por pieza o referencia (nombre, código, OEM, aplicación) y filtros por sistema, marca y OEM.
- Detalle de producto: imagen, marca con su logo, código, OEM, descripción, aplicación y productos similares (mismo sistema).

**Panel (`/admin`)**
- Productos: listar, crear, editar, ver, eliminar y compartir el enlace público. Las marcas nuevas se crean desde el mismo formulario.
- Marcas.
- Usuarios (solo administrador).
- Configuración: contacto y redes (solo administrador).
- Mi perfil.

## Modelo de datos

```
users ──(created_by / updated_by)──┐
marcas   ──<                       ▼
sistemas ──<  productos
```

| Tabla | Columnas |
|---|---|
| `users` | nombres, apellidos, dni (único), email (único, login), telefono, role, password, timestamps, soft delete |
| `marcas` | nombre (único), slug, logo_path |
| `sistemas` | nombre (único), slug |
| `settings` | clave (única), valor |
| `productos` | nombre, slug, marca_id, sistema_id, codigo (único entre productos activos), oem, precio, stock, descripcion, aplicacion, imagen_path, created_by, updated_by, timestamps, soft delete |

- **Sistema** es la parte del vehículo a la que pertenece el repuesto (Frenos, Suspensión, Motor...) y hace de categoría del catálogo. La lista se carga con `SistemaSeeder`.
- **Aplicación** es el vehículo en el que se usa (Volvo FH, Scania P...).
- "EN STOCK / FUERA DE STOCK" se calcula con `stock > 0` (`$producto->en_stock`).
- El slug del producto se genera al crearlo (`nombre-codigo`) y no cambia, para no romper enlaces compartidos.
- `created_by` / `updated_by` se llenan solos con el usuario autenticado.
- No se puede borrar una marca o un sistema que tenga productos. Productos y usuarios usan soft delete.
- Papelera (pestaña en Productos y Usuarios): los productos se restauran o se eliminan definitivamente, borrando también su imagen. Un producto no se restaura si otro activo ya usa su código. Los usuarios se restauran (solo el administrador) y vuelven a poder ingresar. Una marca con productos en la papelera se puede borrar una vez que se eliminan definitivamente.
- Contacto y redes van en la tabla `settings` y se leen con `App\Support\SiteSettings` (con caché; se limpia al guardar desde el modelo `Setting`).
- Los textos de "Nosotros" van en `config/imperial.php`, no en la BD.
- SEO: cada página pública tiene `canonical` (sin los filtros del catálogo), Open Graph y Twitter Card. Al compartir un producto se ve su foto; si no tiene, `public/images/og-imperial.jpg` (1200×630, se puede reemplazar). El inicio y el detalle llevan datos estructurados de schema.org (`App\Support\DatosEstructurados`). El panel y el login llevan `noindex`.
- Errores: `resources/views/errors/` tiene páginas propias en español (403, 404, 419, 429, 500, 503 y genéricas 4xx/5xx). Su plantilla no consulta la base de datos ni Vite, para que se vea aunque ambos fallen. Si una acción de Livewire falla (sesión expirada, sin conexión, error del servidor) `resources/js/avisos.js` muestra un aviso en español en vez del diálogo en inglés; con `APP_DEBUG=true` se mantiene el detalle técnico.
- Carga: el catálogo y las tablas del panel se atenúan y muestran una barra naranja mientras se filtra o se cambia de página.
- Idioma: `lang/es/` traduce los mensajes del framework (validación, acceso, paginación, contraseñas).
- Libro de Reclamaciones: `/libro-de-reclamaciones` registra la hoja con número correlativo por año (`2026-000001`), envía la constancia al cliente (con copia oculta al correo de Configuración) y muestra una constancia para imprimir. En el panel, **Reclamaciones** (solo administrador) lista las hojas, marca las vencidas (15 días hábiles, contados en hora de Lima) y envía la respuesta por correo. La razón social y el RUC se editan en Configuración. Para que los correos salgan de verdad hay que configurar `MAIL_*` en el `.env` (por defecto `MAIL_MAILER=log`).

## Estado actual

- Ya funcionan con datos reales: login, roles, datos de contacto (`settings`) y su pantalla de configuración, la gestión de usuarios, Mi perfil, las marcas, los productos del panel (con buscador y filtros), el catálogo público, las novedades y el detalle de producto con su botón de WhatsApp.
- Configuración (`/admin/configuracion`) edita WhatsApp, teléfono, correo, dirección y redes. Un celular peruano de 9 dígitos se guarda con `+51`, y los enlaces de redes deben ser del dominio de cada red (se acepta sin `https://`).
- El camión 3D del inicio es `public/models/volvo-fmx/volvo.glb` (licencia en la misma carpeta), comprimido con meshopt.

## Rutas

```
/                       Inicio (secciones con anclas)
/catalogo/{slug}        Detalle de producto
/sitemap.xml            Inicio y productos activos con su imagen (para Google)
/libro-de-reclamaciones Libro de Reclamaciones virtual (formulario y constancia)
/robots.txt             Fuera de producción bloquea todo; en producción enlaza el sitemap
/login, /logout

/admin                  Panel (auth)
/admin/productos        trabajador + administrador
/admin/marcas           trabajador + administrador
/admin/perfil
/admin/usuarios         solo administrador
/admin/reclamaciones    solo administrador
/admin/configuracion    solo administrador
```

## Estructura de carpetas

```
app/
  Enums/                        Role y otros enums
  Http/Controllers/Auth/        Login / logout
  Http/Controllers/Public/      Inicio, catálogo, detalle
  Http/Middleware/              Restricción por rol
  Livewire/Admin/               Componentes del panel (lógica)
  Models/
  Support/                      Servicios (SiteSettings)
  Policies/                     ProductoPolicy, UserPolicy
database/
  migrations/  factories/  seeders/
resources/
  views/layouts/                Layout público y layout del panel
  views/components/             Componentes Blade reutilizables (header, footer, tarjeta de producto)
  views/public/                 Páginas del sitio
  views/auth/                   Login
  views/admin/                  Páginas del panel
  views/livewire/admin/         Vistas de los componentes Livewire
  css/  js/
public/images/                  Logo, imágenes estáticas del diseño
storage/app/public/             Imágenes subidas (productos, marcas) → public/storage
```

Los componentes Livewire se hacen **con clase** (`app/Livewire/Admin`) y su vista aparte (`resources/views/livewire/admin`), para que la lógica no se toque cuando llegue el diseño final.

## Instalación local

Requisitos: PHP 8.3+, Composer, Node.js 20.19+ / 22+ y MySQL 8 (Laragon, XAMPP o similar).

```bash
git clone https://github.com/YointiLatam/Imperial.git
cd Imperial
composer install
cp .env.example .env          # en Windows: copy .env.example .env
php artisan key:generate
```

Crear la base de datos y ajustar `DB_*` en `.env` según tu MySQL (por defecto: `127.0.0.1:3306`, BD `imperial`, usuario `root` sin contraseña). Completar también `ADMIN_EMAIL` y `ADMIN_PASSWORD`: con esos datos se crea el primer administrador.

```sql
CREATE DATABASE imperial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php artisan migrate --seed    # sistemas, settings, administrador, marcas iniciales y (en local) datos de prueba
php artisan storage:link      # logos e imágenes subidas
# PHP debe permitir subidas de 5 MB: upload_max_filesize y post_max_size de 6M o más
# PHP necesita la extensión GD con soporte WebP para optimizar las imágenes (sin ella se guardan tal cual)
npm install
npm run build
php artisan serve             # http://localhost:8000
```

### Comandos frecuentes

```bash
npm run dev                                       # Vite con recarga en caliente
php artisan migrate
php artisan make:livewire Admin/Productos --class
php artisan test
php artisan imperial:optimizar-imagenes          # pasa a WebP las imágenes subidas antes de B12 (--simular para ver qué haría)
```

## Convenciones

- Tablas, columnas y modelos del dominio en español (`Producto`, `Marca`, `Sistema`). Si un modelo nuevo no pluraliza bien con las reglas de Laravel, se declara `$table`.
- Validación en FormRequests o en los componentes Livewire.
- Imágenes subidas siempre en el disco `public`; en BD solo se guarda la ruta. Se reducen (productos 1200 px, logos 600 px; ver `config/imperial.php`) y se guardan como WebP con `App\Support\OptimizadorImagenes`.
- Tests de Feature para los permisos por rol.
