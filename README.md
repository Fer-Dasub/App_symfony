# Proyecto Symfony con Arquitectura Hexagonal

Este proyecto es una recreación del sistema de gestión de usuarios y carreras académicas, implementado con **Symfony 7.0** y siguiendo los principios de **Arquitectura Hexagonal (Ports & Adapters)**.

## Requisitos

- PHP 8.2 o superior
- Composer
- MySQL 8.0 o superior
- Symfony CLI (opcional pero recomendado)

## Instalación

### 1. Requisitos Previos

Asegúrate de tener **XAMPP** instalado y **MySQL corriendo**.

### 2. Instalar dependencias

El proyecto utiliza el PHP de XAMPP (que ya tiene OpenSSL habilitado):

```powershell
# Las dependencias ya están instaladas
# Si necesitas reinstalarlas:
C:\xampp\php\php.exe composer.phar install
```

### 3. Configurar Base de Datos

El archivo `.env` ya está configurado. La base de datos `usuario` se creó automáticamente con las migraciones.

### 4. Iniciar el Servidor

**Opción 1: Usar el script servidor.bat (más fácil)**
```powershell
.\servidor.bat
```

**Opción 2: Comando manual**
```powershell
C:\xampp\php\php.exe -S localhost:8000 -t public
```

### 5. Acceder a la Aplicación

Abre tu navegador y visita:
- **Login**: http://localhost:8000/login
- **Dashboard**: http://localhost:8000/dashboard (requiere autenticación)

## Estructura del Proyecto

```
SymfonyApp/
├── src/
│   ├── Domain/                 # Capa de Dominio
│   │   ├── Entity/            # Entidades del negocio
│   │   └── Repository/        # Interfaces de repositorios (puertos)
│   ├── Application/           # Capa de Aplicación
│   │   └── UseCase/          # Casos de uso (comandos y handlers)
│   └── Infrastructure/        # Capa de Infraestructura
│       ├── Controller/       # Controladores HTTP
│       └── Persistence/      # Implementaciones de repositorios (adaptadores)
├── templates/                 # Plantillas Twig
├── config/                   # Configuración de Symfony
├── migrations/               # Migraciones de base de datos
└── public/                  # Punto de entrada web
```

## Funcionalidades

### Autenticación
- ✅ Login de usuarios
- ✅ Registro de nuevos usuarios
- ✅ Cierre de sesión
- ✅ Contraseñas hasheadas con bcrypt

### Gestión de Usuarios
- ✅ Ver perfil del usuario autenticado
- ✅ Editar información del usuario (nombre y email)
- ✅ Eliminar usuario
- ✅ Ver compañeros de la misma carrera

### Carreras Académicas
- ✅ Listado de carreras disponibles
- ✅ Asociación de usuarios con carreras

## Arquitectura Hexagonal

Este proyecto sigue los principios de arquitectura hexagonal:

- **Domain Layer**: Contiene las entidades de negocio y las interfaces de los repositorios (puertos). No tiene dependencias de frameworks.
- **Application Layer**: Contiene los casos de uso que orquestan la lógica de negocio usando los puertos del dominio.
- **Infrastructure Layer**: Contiene los adaptadores que implementan los puertos (repositorios con Doctrine) y los controladores HTTP.

## Diferencias con el Proyecto Original

### Mejoras de Seguridad
- ✅ Contraseñas hasheadas con bcrypt (en lugar de texto plano)
- ✅ Protección CSRF en formularios
- ✅ Validación de entrada mejorada
- ✅ Prepared statements en todas las consultas

### Mejoras Arquitectónicas
- ✅ Separación clara de responsabilidades
- ✅ Inyección de dependencias
- ✅ Interfaces para abstraer la persistencia
- ✅ Casos de uso bien definidos

### Mejoras Técnicas
- ✅ ORM Doctrine para gestión de base de datos
- ✅ Sistema de plantillas Twig
- ✅ Migraciones de base de datos versionadas
- ✅ Autoloading PSR-4

## Testing

Para probar la aplicación:

1. **Registrar un nuevo usuario**:
   - Ve a http://localhost:8000/login
   - Haz clic en "Registrarse"
   - Completa el formulario con tus datos
   - Selecciona una carrera

2. **Iniciar sesión**:
   - Usa las credenciales que acabas de crear

3. **Probar el dashboard**:
   - Verás tu perfil en la primera tabla
   - Si hay otros usuarios en tu carrera, aparecerán en "Compañeros de Carrera"
   - Prueba editar tu perfil
   - Prueba eliminar un usuario

## Comandos Útiles

```powershell
# Ver todas las rutas disponibles
php bin/console debug:router

# Limpiar caché
php bin/console cache:clear

# Crear una nueva migración
php bin/console doctrine:migrations:generate

# Ver el estado de las migraciones
php bin/console doctrine:migrations:status
```

## Solución de Problemas

### Error: "No se puede conectar a la base de datos"
- Verifica que MySQL esté ejecutándose
- Verifica las credenciales en el archivo `.env`
- Asegúrate de que la base de datos `usuario` exista

### Error: "Composer no encontrado"
- Usa `php composer.phar` en lugar de `composer`
- O instala Composer globalmente

### Error: "Class not found"
- Ejecuta `php composer.phar dump-autoload`
- Limpia la caché con `php bin/console cache:clear`
