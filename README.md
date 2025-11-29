 Mini Tienda (PHP + MySQL)


Proyecto taller: mini CRUD de productos (mini tienda) hecho con PHP + MySQL. Ideal para practicar conexión a base de datos, formularios y operaciones básicas (Crear, Leer, Actualizar, Eliminar). Incluye SQL listo para crear la base `inventario`.

---

¿Qué contiene?

* Código PHP simple y ordenado (index, create, edit, delete, list).
* Conexión con PDO (`conexion.php`).
* Archivo SQL `inventario.sql` con tablas: `categorias`, `productos`, `clientes`, `facturas`, `detalle_factura`.
* Estructura básica de carpetas para mantener el proyecto limpio.

---

Requisitos

* Windows (o cualquier SO)
* XAMPP (Apache + MySQL)
* Navegador web
* Git (opcional)

---

Instalación rápida

1. Copia la carpeta del proyecto a `C:\xampp\htdocs\tienda_php\`.
2. Abre XAMPP y arranca **Apache** y **MySQL**.
3. Entra a `http://localhost/phpmyadmin` y crea la BD o importa `inventario.sql`.

   * Si importas desde phpMyAdmin, asegúrate de seleccionar la base `inventario` o añadir `CREATE DATABASE ...; USE inventario;` al archivo.
4. Abre en el navegador: `http://localhost/tienda_php/`

---

Uso básico

* `list.php` — ver productos
* `create.php` — formulario para agregar
* `store.php` — guarda en DB
* `edit.php` / `update.php` — editar producto
* `delete.php` — eliminar producto

---

Conexión a la base (editar si hace falta)

Archivo: `config/conexion.php`

```php
$dsn = 'mysql:host=localhost;dbname=inventario;charset=utf8';
$usuario = 'root';
$contrasena = '';
```

Ajusta usuario/contraseña si tu instalación es distinta.

---

Buenas prácticas rápidas

* Usa PDO y declaraciones preparadas (ya incluidas).
* Añade `.gitignore` para no subir `vendor/`, `node_modules/`, ni archivos sensibles.
* Si vas a sobrescribir GitHub desde local y estás seguro: `git push origin main --force` (pierde historial remoto).

---
