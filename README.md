# ClientesApp — Gestión de Clientes

Aplicación web local desarrollada en **PHP puro + MySQL** para gestionar un catálogo de clientes con autenticación, CRUD completo, búsqueda, paginación y panel de estadísticas.

---

## Estructura de carpetas

```
clientes-app/
├── assets/
│   ├── css/app.css          # Estilos propios (Bootstrap 5 + custom)
│   └── js/app.js            # JavaScript cliente (confirmaciones, validaciones)
├── auth/
│   ├── login.php            # Inicio de sesión
│   ├── registro.php         # Registro de nuevos usuarios
│   ├── logout.php           # Cierre de sesión
│   ├── recuperar.php        # Solicitud de recuperación de contraseña
│   ├── reset_password.php   # Restablecimiento con token
│   ├── perfil.php           # Editar perfil propio
│   └── usuarios.php         # Gestión de usuarios (solo Admin)
├── clientes/
│   ├── index.php            # Listado con búsqueda, filtros y paginación
│   ├── crear.php            # Formulario de creación
│   ├── ver.php              # Vista de detalle
│   ├── editar.php           # Formulario de edición
│   └── eliminar.php         # Acción de eliminación
├── config/
│   ├── config.php           # Constantes de configuración
│   └── database.php         # Clase PDO Singleton
├── includes/
│   ├── session.php          # Gestión de sesiones y CSRF
│   ├── functions.php        # Funciones de utilidad
│   ├── header.php           # Cabecera HTML común (navbar)
│   └── footer.php           # Pie de página HTML
├── sql/
│   └── schema.sql           # Script SQL completo
├── index.php                # Dashboard / página principal
├── init_admin.php           # Inicializar contraseña admin (eliminar después)
└── README.md
```

---

## Requisitos

| Componente | Versión mínima |
|------------|---------------|
| PHP        | 7.4 o superior (recomendado 8.1+) |
| MySQL      | 5.7+ o MariaDB 10+ |
| Servidor   | Apache con mod_rewrite (XAMPP, Laragon, WAMP, Herd) |

---

## Instalación paso a paso

### Opción A — XAMPP (Windows/macOS/Linux)

1. **Descarga e instala XAMPP** desde <https://www.apachefriends.org/>

2. **Copia el proyecto** en la carpeta raíz del servidor:
   ```
   Windows: C:\xampp\htdocs\clientes-app\
   macOS:   /Applications/XAMPP/htdocs/clientes-app/
   Linux:   /opt/lampp/htdocs/clientes-app/
   ```

3. **Inicia Apache y MySQL** desde el Panel de Control de XAMPP.

4. **Crea la base de datos** con phpMyAdmin:
   - Abre `http://localhost/phpmyadmin`
   - Haz clic en **Nueva** (New)
   - Nombre: `clientes_app`, charset `utf8mb4_unicode_ci`
   - Haz clic en **Importar** → selecciona `sql/schema.sql` → **Continuar**

   O desde la terminal:
   ```bash
   mysql -u root -p < sql/schema.sql
   ```

5. **Configura la conexión** en `config/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'clientes_app');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // tu contraseña de MySQL (vacío por defecto en XAMPP)
   define('APP_URL',  'http://localhost/clientes-app');
   ```

6. **Inicializa el administrador** abriendo en el navegador:
   ```
   http://localhost/clientes-app/init_admin.php
   ```
   Esto genera el hash bcrypt correcto para la contraseña del admin.
   **Elimina `init_admin.php` después de ejecutarlo.**

7. **Inicia sesión**:
   ```
   http://localhost/clientes-app/auth/login.php
   Email:      admin@demo.com
   Contraseña: Admin1234!
   ```

---

### Opción B — Laragon (Windows)

1. Coloca la carpeta `clientes-app` en `C:\laragon\www\`.
2. Laragon detecta el proyecto automáticamente y crea un virtual host:
   `http://clientes-app.test`
3. Actualiza `APP_URL` en `config/config.php`:
   ```php
   define('APP_URL', 'http://clientes-app.test');
   ```
4. Crea la BD desde **HeidiSQL** (incluido en Laragon) e importa `sql/schema.sql`.
5. Ejecuta `http://clientes-app.test/init_admin.php` y elimínalo.

---

### Opción C — PHP Built-in Server (desarrollo rápido)

> Requiere MySQL corriendo por separado.

```bash
# Desde la carpeta del proyecto
cd /ruta/a/clientes-app
php -S localhost:8080
```

Ajusta en `config/config.php`:
```php
define('APP_URL', 'http://localhost:8080');
```

---

## Funcionalidades

### Autenticación
- Registro con validación de email único y contraseña segura (mín. 8 chars, 1 mayúscula, 1 número)
- Inicio de sesión con protección contra session fixation
- Cierre de sesión seguro (destruye cookie y sesión)
- Recuperación de contraseña con token de un solo uso (expira en 1 hora)
- Cambio de contraseña desde el perfil

### Clientes (CRUD completo)
| Acción | Ruta |
|--------|------|
| Listar | `/clientes/index.php` |
| Crear  | `/clientes/crear.php` |
| Ver    | `/clientes/ver.php?id=N` |
| Editar | `/clientes/editar.php?id=N` |
| Eliminar | `/clientes/eliminar.php?id=N` |

### Búsqueda y filtros
- Búsqueda por nombre, apellido, email, teléfono o empresa
- Filtro por estado (activo / inactivo)
- Ordenación por múltiples columnas (ASC/DESC)
- Paginación configurable (default: 10 por página)

### Dashboard
- Total de clientes, activos, registrados hoy, registrados en el mes
- Tabla con los últimos 5 clientes
- Distribución por estado (barras de progreso)
- Top 5 empresas con más clientes

### Roles de usuario
| Rol | Permisos |
|-----|---------|
| `admin` | Todo + gestión de usuarios (`/auth/usuarios.php`) |
| `usuario` | CRUD de clientes, perfil propio |

---

## Seguridad implementada

| Medida | Dónde |
|--------|-------|
| Hash bcrypt (cost 12) | Registro y cambio de contraseña |
| Prepared statements PDO | Todas las consultas SQL |
| Token CSRF en formularios | `includes/session.php` |
| `htmlspecialchars()` en outputs | `includes/functions.php → h()` |
| Session regeneration en login | `auth/login.php` |
| Cookies HttpOnly + SameSite=Lax | `includes/session.php` |
| Whitelist de columnas para ORDER BY | `clientes/index.php` |
| Protección de rutas | `requireLogin()` en cada página privada |
| No revelar existencia de email en recuperación | `auth/recuperar.php` |

---

## Personalización

### Cambiar registros por página
En `config/config.php`:
```php
define('ITEMS_POR_PAGINA', 15);  // lo que necesites
```

### Cambiar zona horaria
```php
date_default_timezone_set('America/Bogota');  // América/Lima, Europe/Madrid, etc.
```

### Colores y estilos
Edita `assets/css/app.css` o cambia las variables CSS en `:root`.

---

## Créditos y dependencias

- [Bootstrap 5.3](https://getbootstrap.com/) — UI framework
- [Bootstrap Icons 1.11](https://icons.getbootstrap.com/) — Iconografía
- PHP PDO + bcrypt — Acceso a datos y seguridad

---

## Notas de desarrollo

- El archivo `init_admin.php` **debe eliminarse en producción**.
- En producción, desactiva `display_errors` en `config/config.php`.
- Para envío real de emails (recuperación de contraseña), integra PHPMailer o un servicio SMTP en `auth/recuperar.php`.
