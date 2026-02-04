# 🤖 AVIS - Sistema de Asistente Virtual Inteligente

![Estado del Proyecto](https://img.shields.io/badge/Estado-En%20Desarrollo-green)
![Licencia](https://img.shields.io/badge/Licencia-MIT-blue)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange)

## 📋 Descripción General

**AVIS** (Asistente Virtual Inteligente System) es una plataforma web modular diseñada para la gestión educativa y asistencia inteligente. El sistema combina un panel de gestión de usuarios con múltiples roles (Administrador, Instructor, Estudiante, Invitado) y un **Chatbot Académico** integrado que responde preguntas educativas.

El chatbot cuenta con un sistema híbrido de respuestas:
1.  **Filtro de Contenido**: Bloquea temas no académicos (farándula, deportes, etc.).
2.  **Respuestas Locales**: Base de conocimiento rápida programada en PHP.
3.  **Inteligencia Artificial**: Integración con la API de **Hugging Face** (Google Flan-T5) para respuestas generativas complejas cuando la base local no es suficiente.

---

## 🖼️ Capturas de Pantalla

*(Placeholder: Agrega aquí tus capturas de pantalla de la pantalla de Login y el Dashboard)*
> 📷 **Login**: Vista de inicio de sesión.
> 📷 **Chatbot**: Interfaz de chat interactiva.
> 📷 **Dashboards**: Vistas personalizadas para Admin e Instructor.

---

## 🚀 Tecnologías Utilizadas

*   **Backend**: PHP (Nativo, sin frameworks).
*   **Base de Datos**: MySQL / MariaDB.
*   **Frontend**: HTML5, CSS3 (Diseño responsivo con Flexbox/Grid) y JavaScript (Fetch API para el chat asíncrono).
*   **IA / API**: Hugging Face Inference API.
*   **Servidor Web**: Apache (vía XAMPP/WAMP).

---

## 📂 Estructura del Proyecto

```text
asistente-virtual/
├── conexion.php           # Configuración de conexión a la base de datos
├── database.sql           # Script SQL para crear la estructura de BD y datos semilla
├── index.php              # Landing page principal
├── login.php              # Formulario de inicio de sesión
├── validar_login.php      # Lógica de autenticación
├── logout.php             # Cierre de sesión
├── style.css              # Estilos globales y del chat
├── procesar_chat.php      # API interna para manejar lógica del chatbot (Local + IA)
├── dashboard.php          # Redireccionador de dashboards según rol
├── dashboard_admin.php    # Panel para Administradores
├── dashboard_instructor.php # Panel para Instructores
├── dashboard_user.php     # Panel para Estudiantes (con Chatbot)
├── dashboard_invitado.php # Panel para Invitados
├── historial.php          # Visualización de historial de chats
└── test_debug_login.php   # Script de utilidad para debug
```

---

## 🛠️ Requisitos Previos

*   **XAMPP** (o cualquier entorno LAMP/WAMP/MAMP).
*   **PHP 7.4** o superior.
*   **MySQL 5.7** o superior.
*   Cuenta en **Hugging Face** (Opcional, para activar la IA generativa).

---

## 📥 Instalación Paso a Paso

1.  **Clonar o Descargar**:
    Descarga el código fuente y colócalo en tu carpeta de servidor web (ej. `C:\xampp\htdocs\asistente virtual`).

2.  **Base de Datos**:
    *   Abre **phpMyAdmin**.
    *   Crea una nueva base de datos llamada `avis_db` (o usa el script que la crea automáticamente).
    *   Importa el archivo `database.sql` incluido en el proyecto.
    *   *Nota*: El script crea tablas `users` y `consultas` e inserta usuarios por defecto.

3.  **Configuración de Conexión**:
    *   Edita el archivo `conexion.php` si tus credenciales de MySQL son diferentes a las por defecto (`root`, sin contraseña).

4.  **Configuración de API (Opcional)**:
    *   Para habilitar la IA completa, abre `procesar_chat.php`.
    *   Busca la línea: `define('HF_API_KEY', 'hf_XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX');`
    *   Reemplaza con tu **API Key** de Hugging Face.

---

## 🖥️ Uso del Proyecto

1.  Abre tu navegador y ve a: `http://localhost/asistente virtual/`
2.  Haz clic en **Iniciar Sesión**.
3.  Utiliza las siguientes credenciales de prueba (Contraseña para todos: `123456`):

| Rol | Usuario | Funcionalidad Principal |
| :--- | :--- | :--- |
| **Administrador** | `admin` | Gestión total del sistema. |
| **Instructor** | `instructor` | Gestión de cursos/contenidos. |
| **Estudiante** | `user` | Acceso al **Chatbot Académico**. |
| **Invitado** | `invitado` | Acceso limitado de lectura. |

### 🤖 Probando el Chatbot
1.  Ingresa como **Estudiante** (`user`).
2.  Escribe preguntas académicas (ej. *"¿Qué es la fotosíntesis?"*).
3.  Prueba el filtro de contenido con temas prohibidos (ej. *"Cuéntame chismes de famosos"*).

---

## ⚙️ Configuración y Personalización

*   **Filtros del Chat**: Puedes agregar más palabras prohibidas en la función `esTemaProhibido()` dentro de `procesar_chat.php`.
*   **Respuestas Locales**: Añade más respuestas rápidas en el array `$respuestas` dentro de la función `obtenerRespuestaLocal()` en `procesar_chat.php` para ahorrar consumo de API.

---

## 🐛 Problemas Comunes

*   **Error de Conexión**: Verifica que MySQL esté corriendo en XAMPP y que `conexion.php` tenga los datos correctos.
*   **Chat no responde**: Revisa la consola del navegador (F12) para errores de red. Si dice "403 Forbidden", tu sesión puede haber expirado; reconecta.
*   **API de Hugging Face lenta**: La API gratuita puede tener tiempos de espera. El sistema tiene un timeout de 5 segundos; si falla, usará la respuesta local.

---

## 📅 Roadmap / Mejoras Futuras

*   [ ] Migrar a arquitectura MVC real.
*   [ ] Implementar sistema de recuperación de contraseñas.
*   [ ] Mejorar la interfaz del chat con avatares y markdown.
*   [ ] Agregar historial de chats persistente visible para el usuario.
*   [ ] Panel de administración para ver estadísticas de uso del chatbot.

---

## 📄 Licencia

Este proyecto está bajo la Licencia **MIT**. Eres libre de usarlo y modificarlo para fines educativos.

---

## 👨‍💻 Créditos

*   **Autor**: [Joan ESteban Ramirez Ospina
                 Jose  Molina Solarte]
*   Desarrollado como parte de un proyecto de Sistema Asistente Virtual.
