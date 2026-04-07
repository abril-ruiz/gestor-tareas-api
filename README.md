# Gestor de Tareas - REST API en PHP

## Descripción

API RESTful completa para gestionar tareas, desarrollada en PHP puro con arquitectura CRUD, PDO y MySQL. Incluye un frontend moderno y responsive que consume la API mediante JavaScript vanilla.

## Tecnologías utilizadas

- PHP 8.5.4
- HTML5
- CSS3
- MySQL 8.0
- PDO (PHP Data Objects)
- JSON API
- JavaScript (ES6+)

## Instalación y Ejecución

### Requisitos previos

- PHP 8.0 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx) o PHP built-in server

### 1. Clonear el repositorio

```bash
git clone https://github.com/abril-ruiz/gestor-tareas-api.git
cd task-api
```

### 2. Configurar la Base de datos

1. Abre MySQL WorkBench o phpMyAdmin
2. Ejecuta el archivo sql_schema.sql para crear la base de datos y tabla
3. El script también puede insertar datos de ejemplo, pero eso es opcional.

### 3. Configurar la conexión PHP

1. Navega a la carpeta config/
2. Renombra database.example.php a database.php
3. Edita las credenciales según tu configuración local:

```bash
define('DB_HOST', 'localhost');
define('DB_NAME', 'task_api');
define('DB_USER', 'root');
define('DB_PASS', 'tu_contraseña');
```

### 4. Iniciar el servidor

```bash
# Desde la raíz del proyecto
cd C:\task-api-project
php -S localhost:8000
```

### 5. Acceder a la aplicación

- _Frontend:_ http://localhost:8000/public/index.html

## Estructura del proyecto

task-api-project/
├── api/
│ └── tasks.php # Lógica CRUD de la API
├── config/
│ └── database.example.php # Plantilla de configuración
├── public/
│ ├── index.html # Frontend HTML
│ ├── style.css # Estilos CSS
│ └── app.js # Lógica JavaScript
├── .gitignore # Archivos excluidos de Git
├── README.md # Documentación del proyecto
└── sql_schema.sql # Esquema de base de datos

## Funcionalidades

- Interfaz moderna y responsive
- Crear, editar y eliminar tareas visualmente
- Marcar tareas como completadas/pendientes
- **Filtro de tareas** (Todas / Pendientes / Completadas)
- Contador dinámico de tareas
- Notificaciones toast para acciones del usuario
- Validación de datos en backend y frontend

## Screenshots

### Listado de tareas

![Listado](screenshots/lista-tareas.png)

Interfaz principal con la lista de tareas, mostrando títulos, descripciones y opciones de gestión.

### Formulario de creación

![Formulario](screenshots/form-crear.png)

Formulario para crear nuevas tareas con validaciones.

### Filtro de tareas

![Pendientes](screenshots/filtro-pendientes.png)

Lista de tareas pendientes por completar.

![Completadas](screenshots/filtro-completadas.png)

Lista de tareas completadas.

### Base de datos

![Base de datos](screenshots/mysql-workbench.png)

Esquema de la base de datos en MySQL Workbench mostrando la tabla 'tasks'.

# Autor

- Abril Ruiz
- [Email](mailto:abrilvalentinaruiz516@gmail.com)
