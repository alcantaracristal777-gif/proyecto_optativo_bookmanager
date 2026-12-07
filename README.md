# 📚 BookManager

Sistema de Gestión de Librería desarrollado en PHP utilizando Programación Orientada a Objetos (POO), MySQL, PDO, Bootstrap y JavaScript.

---

# 🎯 Objetivo

Administrar información de tiendas y títulos (libros) mediante operaciones CRUD (Crear, Leer, Actualizar y Eliminar).

El proyecto fue desarrollado como práctica de Programación Orientada a Objetos utilizando PHP y MySQL.

---

# 🚀 Tecnologías Utilizadas

- PHP 8
- MySQL
- PDO
- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- Git y GitHub

---

# 📂 Estructura del Proyecto

```text
bookmanager/
│
├── assets/
│   ├── css/
│   ├── js/
│   └── img/
│
├── config/
│   └── Database.php
│
├── database/
│   └── dblibreria.sql
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── models/
│   ├── Tienda.php
│   ├── Titulo.php
│   └── Publicador.php
│
├── views/
│   ├── tiendas/
│   └── titulos/
│
├── index.php
│
└── README.md
```

---

# ✅ Funcionalidades

## Gestión de Tiendas

- Listar tiendas
- Crear tiendas
- Editar tiendas
- Eliminar tiendas

## Gestión de Títulos

- Listar títulos
- Crear títulos
- Editar títulos
- Eliminar títulos

## Publicadores

- Carga dinámica de editoriales desde la base de datos.
- Uso de listas desplegables para selección de publicadores.

---

# 🔒 Seguridad

El sistema implementa:

- Programación Orientada a Objetos (POO)
- Encapsulamiento mediante clases
- Constructores
- PDO para conexión a bases de datos
- Prepared Statements
- Validación de formularios
- Prevención básica de inyección SQL

---

# 💻 Ejecución Local

## 1. Clonar repositorio

```bash
git clone URL_DEL_REPOSITORIO
```

## 2. Crear base de datos

```sql
CREATE DATABASE dblibreria;
```

## 3. Importar base de datos

Importar el archivo:

```text
database/dblibreria.sql
```

utilizando phpMyAdmin.

## 4. Configurar conexión

Editar:

```php
config/Database.php
```

Ejemplo:

```php
private $host = "localhost";
private $dbname = "dblibreria";
private $user = "root";
private $pass = "";
```

## 5. Ejecutar el proyecto

```bash
php -S localhost:8000
```

Abrir en el navegador:

```text
http://localhost:8000
```

---

# 🌐 Despliegue en InfinityFree

El proyecto fue preparado para ser desplegado en InfinityFree.

Pasos:

1. Crear una cuenta de hosting.
2. Crear una base de datos MySQL.
3. Importar el archivo:

```text
database/dblibreria.sql
```

4. Actualizar las credenciales en:

```php
config/Database.php
```

Ejemplo:

```php
private $host = "sqlXXX.infinityfree.com";
private $dbname = "epiz_xxxxx_dblibreria";
private $user = "epiz_xxxxx";
private $pass = "password";
```

5. Subir los archivos a la carpeta:

```text
htdocs
```

6. Probar la aplicación desde la URL pública.

**Nota:** Durante el proceso de despliegue se presentaron incidencias temporales relacionadas con el acceso al panel de control de InfinityFree, por lo que la configuración final puede completarse posteriormente utilizando las mismas instrucciones.

---

# 📸 Capturas

Las capturas del funcionamiento del sistema se incluyen en la documentación entregada.

- Página principal
- CRUD de Tiendas
- CRUD de Títulos
- Formularios
- Base de datos
- Repositorio GitHub

---

# 👩‍💻 Autor

**Cristal Leidy del Rosario Alcántara**

Proyecto optativo Individual

Programación Orientada a Objetos con PHP y MySQL.