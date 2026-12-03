
# BookManager

Sistema de gestión de librería desarrollado en PHP
con Programación Orientada a Objetos y MySQL.

## Funcionalidades

- Registro, consulta, edición y eliminación de tiendas.
- Registro, consulta, edición y eliminación de libros.
- Selección dinámica de editoriales.
- Dashboard con estadísticas.
- Validación de datos.
- Notificaciones con SweetAlert2.
- Protección de registros relacionados.

## Tecnologías utilizadas

- PHP 8
- MySQL
- PDO
- Bootstrap 5
- Bootstrap Icons
- SweetAlert2

## Instalación local

1. Instalar XAMPP.
2. Colocar el proyecto dentro de htdocs.
3. Crear la base de datos dblibreria.
4. Importar el archivo SQL proporcionado.
5. Copiar config/credentials.example.php como
   config/credentials.php y configurar las credenciales.
6. Iniciar Apache y MySQL.
7. Acceder a http://localhost/bookmanager/

## Arquitectura

El proyecto utiliza clases para la conexión a la base
de datos y los modelos Tienda y Titulo. Las operaciones
SQL se realizan mediante PDO y sentencias preparadas.

## Autor

Alex Yunior Balbuena
