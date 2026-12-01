# Gestión de Biblioteca - Prueba Técnica (Laravel & PHP)

Aplicación backend desarrollada en **Laravel** y **PHP** para la gestión de una biblioteca de libros y categorías. Implementa operaciones CRUD completas, filtrado por categoría, relaciones con Eloquent ORM, validaciones mediante Form Requests y reglas de negocio sobre integridad referencial.

---

## Requisitos Previos

* **PHP** >= 8.2
* **Composer**
* **MySQL** (o MariaDB, por ejemplo mediante XAMPP)
* **Git**

---

## Instalación y Ejecución Local

1. **Clonar el repositorio e ingresar al directorio del proyecto:**
   ```bash
   git clone https://github.com/veramarycela/biblioteca.git
   cd biblioteca

2. **Instalar dependencias de PHP**:

Bash
composer install

3. **Configurar las variables de entorno:**
Copia el archivo de ejemplo y genera la clave de aplicación:

Bash
cp .env.example .env
php artisan key:generate

4. **Configurar la base de datos en .env:**
Crea una base de datos vacía en MySQL llamada biblioteca y ajusta los parámetros en el archivo .env:

Fragmento de código
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca
DB_USERNAME=root
DB_PASSWORD=

5. **Ejecutar migraciones y seeders iniciales:**

Bash
php artisan migrate --seed

6. **Levantar el servidor local de desarrollo:**

Bash
php artisan serve
La aplicación quedará disponible por defecto en http://127.0.0.1:8000 (o en la ruta de servidor local configurada en Apache/XAMPP).

**Endpoints Disponibles**
Libros (/books)
**Listar todos los libros**

GET /books

**Filtrar libros por categoría**

GET /books?category={category_id}

**Crear un nuevo libro**

POST /books

**Cuerpo JSON requerido:**

JSON
{
  "title": "El Principito",
  "author": "Antoine de Saint-Exupéry",
  "description": "Relato corto y filosófico.",
  "published_year": 1943,
  "category_id": 1
}
**Actualizar un libro existente**

PUT /books/{id}

**Cuerpo JSON requerido:**

JSON
{
  "title": "El Principito (Edición Revisada)",
  "author": "Antoine de Saint-Exupéry",
  "description": "Descripción actualizada.",
  "published_year": 1943,
  "category_id": 1
}
**Eliminar un libro específico**

DELETE /books/{id}

Categorías (/categories)
**Crear una nueva categoría**

POST /categories

**Cuerpo JSON requerido (name obligatorio y único):**

JSON
{
  "name": "Ciencia"
}

**Eliminar una categoría**

DELETE /categories/{id}

Regla de negocio: No permite eliminar una categoría si tiene libros asociados (409 Conflict).

**Reglas de Validación y Lógica de Negocio**
Libros:

title: obligatorio, mínimo 3 caracteres.

author: obligatorio.

description: opcional.

published_year: obligatorio, año válido.

category_id: obligatorio, debe existir en la tabla categories.

Se verifica la existencia del libro antes de editarlo o eliminarlo (404 Not Found si no existe).

Categorías:

name: obligatorio y único en la tabla categories.

Se verifica que la categoría no tenga libros asociados antes de permitir su eliminación.