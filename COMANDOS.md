# Comandos útiles para el proyecto Symfony

## 🚀 Iniciar servidor

### Opción 1: Script automático (Recomendado)
```powershell
.\servidor.bat
```

### Opción 2: Comando manual
```powershell
C:\xampp\php\php.exe -S localhost:8000 -t public public\router.php
```

**URL:** http://localhost:8000

---

## 📡 Ver rutas disponibles
```powershell
C:\xampp\php\php.exe bin/console debug:router
```

**Rutas disponibles:**
- `GET /login` - Página de login
- `GET /dashboard` - Dashboard (requiere autenticación)
- `GET /api/user/list` - Listar usuarios
- `POST /api/user/register` - Registrar usuario
- `POST /api/user/update` - Actualizar usuario
- `DELETE /api/user/delete` - Eliminar usuario

---

## 🗄️ Comandos de Base de Datos

### Ejecutar consulta SQL
```powershell
C:\xampp\php\php.exe bin/console doctrine:query:sql "SELECT * FROM usuarios"
```

### Ver estado de migraciones
```powershell
C:\xampp\php\php.exe bin/console doctrine:migrations:status
```

### Ejecutar migraciones
```powershell
C:\xampp\php\php.exe bin/console doctrine:migrations:migrate
```

### Crear nueva migración
```powershell
C:\xampp\php\php.exe bin/console doctrine:migrations:generate
```

---

## 🧹 Limpiar caché
```powershell
C:\xampp\php\php.exe bin/console cache:clear
```

---

## 📦 Usar Composer
```powershell
C:\xampp\php\php.exe composer.phar [comando]
```

**Ejemplos:**
```powershell
# Instalar dependencias
C:\xampp\php\php.exe composer.phar install

# Actualizar dependencias
C:\xampp\php\php.exe composer.phar update

# Regenerar autoload
C:\xampp\php\php.exe composer.phar dump-autoload
```

---

## 🧪 Testing de Endpoints

### Registrar usuario
```powershell
curl -X POST http://localhost:8000/api/user/register -d "nombre=Test&email=test@example.com&password=1234&carrera=1"
```

### Listar usuarios
```powershell
curl http://localhost:8000/api/user/list
```

---

## 📝 Notas

- El servidor debe estar corriendo para acceder a la aplicación
- XAMPP MySQL debe estar activo
- La base de datos `usuario` debe existir
- Para detener el servidor: `Ctrl + C`

