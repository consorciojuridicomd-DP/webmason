# R:. L:. S:. CABALLEROS DE LOS ANDES Nro. 181
## Sistema de Gestión Masónica - Webmason

Sistema completo de gestión de logia masónica con dashboard, CRUD de miembros, login seguro y recuperación de contraseña.

---

## 📋 Requisitos

- **Laragon** (o XAMPP/WAMP) con PHP 8.0+
- **MySQL** 5.7+ o **MariaDB**
- Navegador web moderno (Chrome, Firefox, Edge)

---

## 🚀 Instalación

### 1. Importar Base de Datos

1. Abra **phpMyAdmin** (http://localhost/phpmyadmin)
2. Haga clic en **"Importar"** o **"SQL"**
3. Seleccione el archivo: `database/logia_caballeros_andes.sql`
4. Haga clic en **"Continuar"** para ejecutar

O desde la línea de comandos:
```bash
mysql -u root -p < database/logia_caballeros_andes.sql
```

### 2. Configurar Conexión

Edite el archivo `config/config.php` si necesita cambiar:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Su contraseña de MySQL
define('DB_NAME', 'logia_caballeros_andes');
```

### 3. Crear Carpeta de Uploads

```bash
mkdir uploads
mkdir uploads/avatars
```

---

## 🔐 Credenciales de Acceso

### Usuarios de Prueba (incluidos en la BD):

| Email | Contraseña | Grado |
|-------|-----------|-------|
| `admin@logia181.com` | `Admin123!` | Maestro |
| `roberto@logia181.com` | `Admin123!` | Compañero |
| `miguel@logia181.com` | `Admin123!` | Aprendiz |
| `carlos@logia181.com` | `Admin123!` | Maestro |
| `fernando@logia181.com` | `Admin123!` | Compañero |

**Nota:** La contraseña por defecto es `Admin123!` para todos los usuarios de prueba.

---

## 📁 Estructura de Archivos

```
stitch_masonic_lodge_landing_page/
├── auth/
│   ├── login.php              # Página de login con email
│   ├── forgot-password.php    # Recuperación de contraseña
│   ├── reset-password.php     # Restablecer contraseña
│   └── logout.php             # Cerrar sesión
├── config/
│   └── config.php             # Configuración y funciones
├── dashboard/
│   ├── index.php              # Dashboard principal
│   ├── members.php            # CRUD de miembros
│   ├── activity-log.php       # Logs de actividad (pendiente)
│   └── includes/
│       ├── header.php         # Cabecera del dashboard
│       └── footer.php         # Pie del dashboard
├── database/
│   └── logia_caballeros_andes.sql  # Script de BD
├── uploads/
│   └── avatars/               # Avatares de miembros
├── [carpetas de simbolismo...]
└── index.html                 # Página principal (redirige a login)
```

---

## 🎯 Características

### 🔐 Autenticación
- ✅ Login con **correo electrónico** y contraseña
- ✅ Recordar sesión (Remember Me)
- ✅ Recuperación de contraseña por email
- ✅ Encriptación de contraseñas con bcrypt
- ✅ Logs de actividad (login, logout, cambios)

### 👥 Gestión de Miembros (CRUD)
- ✅ **Crear** nuevos miembros
- ✅ **Leer** listado con paginación y búsqueda
- ✅ **Actualizar** datos de miembros
- ✅ **Eliminar** (soft delete - cambia estado a Inactivo)
- ✅ Campos: nombre, nombre masónico, email, grado, estado, fecha iniciación, teléfono, ocupación

### 📊 Dashboard
- ✅ Estadísticas de miembros (totales por grado)
- ✅ Miembros recientes
- ✅ Acciones rápidas
- ✅ Diseño místico-cibernético

### 🎨 Diseño
- ✅ **Fondo negro absoluto** (#000000)
- ✅ **Marca de agua** del símbolo masónico
- ✅ **Logotipo masónico** oficial en todas las páginas
- ✅ Iconos místicos con **destellos dorados**
- ✅ Anillos holográficos animados
- ✅ Partículas flotantes
- ✅ Efectos cyber-glass

---

## 🔗 URLs de Acceso

### Principal (Login):
```
http://localhost/Webmason/stitch_masonic_lodge_landing_page/
```
o
```
http://localhost/Webmason/stitch_masonic_lodge_landing_page/auth/login.php
```

### Dashboard (después de login):
```
http://localhost/Webmason/stitch_masonic_lodge_landing_page/dashboard/
```

### Gestión de Miembros:
```
http://localhost/Webmason/stitch_masonic_lodge_lodge_landing_page/dashboard/members.php
```

---

## 🛠️ Funcionalidades del CRUD

### Miembros
- **Listar**: Vista con paginación (10 por página)
- **Buscar**: Por nombre, nombre masónico o email
- **Crear**: Formulario completo con validación
- **Editar**: Pre-llenado de datos existentes
- **Eliminar**: Soft delete (cambia estado a Inactivo)

### Campos de Miembros:
| Campo | Tipo | Requerido |
|-------|------|-----------|
| nombre_completo | VARCHAR(150) | ✅ |
| nombre_masónico | VARCHAR(100) | ✅ |
| email | VARCHAR(150) | ✅ Único |
| password | VARCHAR(255) | ✅ (solo crear) |
| grado_masónico | ENUM | ✅ |
| estado | ENUM | ✅ |
| fecha_iniciacion | DATE | |
| telefono | VARCHAR(20) | |
| ocupacion | VARCHAR(100) | |
| fecha_nacimiento | DATE | |

---

## 🔒 Seguridad

- ✅ Contraseñas encriptadas con **bcrypt** (coste 10)
- ✅ **Prepared Statements** (PDO) para prevenir SQL Injection
- ✅ **XSS Protection** con sanitize()
- ✅ **Session Management** seguro
- ✅ **Token único** para recuperación de contraseña
- ✅ **Expiración** de tokens (1 hora)
- ✅ **Logs de actividad** para auditoría

---

## 📝 Notas

1. **Recuperación de Contraseña**: 
   - En producción, configure SMTP en `config/config.php`
   - Actualmente muestra el enlace de recuperación en pantalla (modo demo)

2. **Avatares**:
   - La funcionalidad de upload está preparada pero no implementada en esta versión
   - Los avatares se guardarían en `uploads/avatars/`

3. **Email**:
   - Configure las credenciales SMTP en `config/config.php` para envío real de emails

---

## 🎨 Personalización

### Colores
- **Primario**: `#f4c025` (Dorado masónico)
- **Fondo**: `#000000` (Negro absoluto)
- **Acento Cyan**: `#00d9ff` (Toque cibernético)

### Logotipo
- Se utiliza el símbolo masónico oficial de Wikimedia Commons
- URL: `https://upload.wikimedia.org/wikipedia/commons/c/c3/Square_compasses.svg`

---

## 📞 Soporte

Para asistencia técnica o personalización adicional, contacte al administrador del sistema.

---

**A.·. L.·. G.·. D.·. G.·. A.·. D.·. U.·.**

© 6024 R:. L:. S:. Caballeros de los Andes Nro. 181
