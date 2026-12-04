# BookManager

Sistema de gestión de librería (CRUD de **Tiendas** y **Títulos**) hecho con PHP 8 orientado a objetos, PDO y MySQL. Interfaz con AdminLTE 4 (Bootstrap 5) cargado por CDN.

**URL pública:** _(pega aquí la URL de InfinityFree)_

## Estructura

```text
bookmanager/
 ├── config/database.php     Clase Database (conexión PDO)
 ├── models/Tienda.php       Modelo y CRUD de tiendas
 ├── models/Titulo.php       Modelo y CRUD de títulos
 ├── includes/header.php     Navbar, menú lateral y <head>
 ├── includes/footer.php     Cierre del layout y scripts
 ├── views/tiendas/          index, crear, editar, eliminar
 ├── views/titulos/          index, crear, editar, eliminar
 ├── database/dblibreria.sql Base de datos (InnoDB, llaves foráneas)
 └── index.php               Inicio
```

## Instalación local (Laragon)

1. Copia la carpeta en `C:\laragon\www\bookmanager`.
2. En phpMyAdmin crea la base `dblibreria` (utf8mb4) e importa `database/dblibreria.sql`.
3. Abre `http://localhost/bookmanager/`.

Las credenciales están en `config/database.php` (por defecto: usuario `root`, sin contraseña).

## Notas

- Todas las consultas usan sentencias preparadas (PDO).
- La salida HTML se escapa con `htmlspecialchars`.
- Al eliminar una tienda o un título se avisa de los registros que se borrarán en cascada.
