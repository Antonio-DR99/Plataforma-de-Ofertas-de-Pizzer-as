# 🍕 Plataforma de Ofertas de Pizzerías 🍕

Una aplicación web interactiva diseñada para compartir y gestionar ofertas de pizzerías de forma sencilla y eficiente. El proyecto destaca por su **estética retro "8-bit"** inspirada en las consolas clásicas, ofreciendo una experiencia de usuario única y visualmente atractiva.

![Vista Previa](https://img.shields.io/badge/Aesthetic-Retro_8--bit-brightgreen)
![PHP](https://img.shields.io/badge/Backend-PHP-777bb4)
![JSON](https://img.shields.io/badge/Storage-JSON-f0f0f0)

---

## 🚀 Funcionalidades Principales

- **🏷️ Gestión de Ofertas:** Permite crear y eliminar ofertas detalladas, incluyendo título, descripción, tipo de descuento (directo o cupón), código promocional y enlace externo.
- **📍 Filtros y Categorización:** Clasificación de ofertas por cadena de pizzería (Domino's, Telepizza, Papa John's, etc.) y por provincia.
- **💰 Control de Precios:** Visualización clara del precio original y el precio rebajado para identificar las mejores oportunidades.
- **📁 Almacenamiento Dinámico:** Los datos se gestionan mediante archivos **JSON**, eliminando la necesidad de una base de datos externa y facilitando la portabilidad.
- **🎨 Interfaz Retro:** Estilo visual inspirado en monitores CRT con efectos de _scanlines_, fuentes pixeladas (`Press Start 2P`) y bordes estilizados.
- **✅ Validación Doble:** Implementación de validaciones tanto en el lado del cliente (HTML5) como en el servidor (PHP) para garantizar la integridad de los datos.

---

## 🛠️ Tecnologías Utilizadas

- **HTML5** y **CSS3**: Maquetación y diseño personalizado con variables CSS.
- **PHP**: Lógica del servidor, procesamiento de formularios y gestión de archivos.
- **JSON**: Formato de intercambio de datos para el almacenamiento de ofertas y configuración.
- **Google Fonts**: Uso de familias tipográficas `Press Start 2P` y `VT323`.

---

## 📂 Estructura del Proyecto

```text
06-practica/
├── css/                # Hojas de estilo personalizadas
├── data/               # Archivos JSON (ofertas, configuración, índices)
├── offers/             # Archivos individuales por oferta (opcional)
├── logs/               # Registro de actividad del sistema
├── js/                 # Scripts de JavaScript (interacciones menores)
├── php/                # Scripts de configuración y lógica secundaria
├── index.php           # Archivo principal de la aplicación
└── README.md           # Guía del proyecto
```

---

## ⚙️ Instalación y Uso

1.  **Entorno:** Asegúrate de tener instalado un servidor local como **XAMPP** o **WAMP** con soporte para PHP 7+.
2.  **Clonar/Copia:** Coloca la carpeta `06-practica` dentro de tu directorio de servidor (`htdocs` en XAMPP).
3.  **Permisos:** Asegúrate de que las carpetas `data/` y `logs/` tengan permisos de escritura para que PHP pueda guardar las ofertas.
4.  **Acceso:** Abre tu navegador y navega a `http://localhost/06-practica/index.php`.

---

## 📝 Notas de Desarrollo

- La aplicación implementa el patrón **PRG (Post-Redirect-Get)** para evitar el reenvío de formularios al recargar la página.
- Se utiliza `$_SESSION` para gestionar "flash messages" que informan al usuario sobre el éxito o fracaso de sus acciones.

---

_Desarrollado como parte de la práctica de desarrollo web en PHP._
