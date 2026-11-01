# El Placer de la Mascota — Sistema Clínico

Aplicación PHP + MySQL + Vanilla JS para la clínica veterinaria. Incluye landing
pública, acceso de tutores y administradores, panel del cliente, panel
administrativo y API JSON.

## Stack

- PHP 8.2 con PDO y sesiones nativas.
- MySQL / MariaDB.
- HTML5, CSS3 y módulos ES6 sin frameworks.
- Apache (XAMPP) o servidor embebido de PHP.

## Estructura

```
public/                 # Único docroot
├── index.php           # Landing
├── cliente.php         # Panel del tutor
├── admin.php           # Panel administrativo
├── api/                # Endpoints JSON
├── assets/             # CSS y JS modulares
├── router.php          # Router solo para `php -S`
└── .htaccess           # Rewrite de API y cabeceras de seguridad
includes/               # Config, auth, repositorios y partials (no público)
sql/                    # 01_schema.sql y 02_seed.sql
```

## Puesta en marcha

1. Copia `.env.example` a `.env` y ajusta las credenciales de MySQL.
2. Importa la base de datos:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -p -e "SOURCE sql/01_schema.sql"
C:\xampp\mysql\bin\mysql.exe -u root -p -e "SOURCE sql/02_seed.sql"
```

3. Apunta el `DocumentRoot` de Apache a la carpeta `public/`.
   Alternativa rápida con PHP:

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8099 -t public public/router.php
```

4. Abre `http://127.0.0.1:8099/`.

## Accesos de demostración

| Rol | Nombre | Correo | Contraseña | Portal |
| --- | --- | --- | --- | --- |
| **Tutor (Cliente)** | María González | `cliente@demo.com` | `Cliente1234!` | `cliente.php` |
| **Administrador** | Administrador Principal | `admin@elplacerdelamascota.com` | `Admin1234!` | `admin.php` |
| **Especialista** | Dra. Elena Gutiérrez | `elena@elplacerdelamascota.com` | `Elena1234!` | `especialista.php` |
| **Especialista** | M.V. Elvis Colmenares | `elvis@elplacerdelamascota.com` | `Vet1234!` | `especialista.php` |
| **Especialista** | Dr. Marcos Valenzuela | `marcos@elplacerdelamascota.com` | `Vet1234!` | `especialista.php` |
| **Especialista** | Dra. Gabriela Mendoza | `gabriela@elplacerdelamascota.com` | `Vet1234!` | `especialista.php` |

El selector del login valida que la cuenta corresponda al portal elegido. Los clientes nuevos también pueden registrarse con el botón **"¿No tienes cuenta? Regístrate aquí"**.

## Funcionalidad

- **Landing:** contenido y catálogo desde MySQL con respaldo local; solicitud de
  cita prellenada por WhatsApp.
- **Panel del tutor:** mascotas, próximas citas, vacunas/refuerzos, perfil y
  creación real de citas con validación de disponibilidad.
- **Panel administrativo:** indicadores, agenda del día, alertas de vacunación y
  pacientes recientes.
- **API:** login/logout/me, catálogos públicos, resumen y citas de cliente,
  resumen de administración.

## Seguridad

- Contraseñas con `password_hash` (bcrypt).
- PDO con consultas preparadas y `ATTR_EMULATE_PREPARES = false`.
- Sesiones con cookie `HttpOnly`, `SameSite=Lax` y regeneración de ID al entrar.
- Token CSRF en formularios y cabecera `X-CSRF-Token` en la API.
- Límite de 5 intentos fallidos de login por 15 minutos.
- Escapado de salida con `e()` y validación/saneamiento de entradas.
- `.htaccess` con CSP, `X-Frame-Options`, `nosniff` y bloqueo de archivos ocultos.

## Notas

- Las imágenes de la landing son URLs remotas del prototipo; conviene moverlas a
  `public/assets/img/` antes de producción.
- Para producción: `APP_ENV=production`, `APP_URL` fijo y HTTPS.
