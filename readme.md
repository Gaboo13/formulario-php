## Descripción del proyecto

Este proyecto consiste en el desarrollo de un formulario web que permite a los usuarios registrar peticiones mediante una interfaz sencilla.

Los datos ingresados son enviados a un backend en PHP, donde son validados y almacenados en una base de datos relacional.

El sistema implementa una arquitectura básica por capas:

- **Frontend (Vista):** HTML, CSS, JavaScript
- **Backend (Lógica):** PHP
- **Base de datos (Datos):** MariaDB

## Arquitectura del sistema

El proyecto está dividido en las siguientes capas:

### 1. Vista (Frontend)

Encargada de la interacción con el usuario.

Archivos:

- `index.html`


- `CSS/style.css`


- `JAVASCRIPT/script.js`


Funciones:

- Mostrar formulario
- Validar campos en el navegador
- Enviar datos mediante método POST

---

### 2. Lógica (Backend)

Encargada de procesar los datos.

Archivos:

- `PHP/guardado.php`

Funciones:

- Recibir datos del formulario (`$_POST`)
- Validar información
- Ejecutar consultas SQL
- Redirigir al usuario con estado

---

### 🔹 3. Datos (Base de Datos)

Encargada de almacenar la información.

Gestor utilizado:

- MariaDB

Estructura de la tabla:

```sql
CREATE TABLE formulario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    peticion TEXT,
    fecha DATETIME NOT NULL
);
```

---

## 🔌 Conexión a la base de datos

Archivo:

- `PHP/conexion.php`

Se utiliza la extensión **mysqli** de PHP para establecer la conexión y se incluye validación de errores

---

## Flujo de funcionamiento

1. El usuario accede a `index.html`
2. Completa el formulario
3. Los datos se envían mediante POST a `guardado.php`
4. PHP:
    - recibe los datos
    - valida campos
    - ejecuta INSERT en la base de datos
5. El sistema redirige al usuario con un mensaje de estado sobre el URL

---

## Estilos y diseño

Se utilizó CSS con:

- `display: flex` para organización del formulario
- diseño responsive mediante `@media query`
- efectos visuales en inputs y botones

---

## JavaScript

Archivo:

- `JAVASCRIPT/script.js`

Funciones:

- Asignar automáticamente la fecha actual en formato ISO

---

## 🔐 Validaciones

### Frontend:

- Campos obligatorios (`required`)
- Tipos de input (`email`, `tel`)

### Backend:

- Validación de campos vacíos
- Control de flujo con `die()` en caso de error

---

## Despliegue

El proyecto puede ejecutarse en entorno local usando:

```bash
php -S localhost:8000
```

---

## Conceptos aplicados

- Arquitectura por capas
- CRUD (Create)
- Manejo de formularios en PHP
- Conexión a base de datos con mysqli
- Flujo HTTP (POST)
- Post-Redirect-Get (PRG)
- Manipulación del DOM con JavaScript

## GitHub: