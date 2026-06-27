# 🚘 Transfrio H5 - Sistema de Cotización y Gestión (PHP MVC + REST API)

Este es un proyecto backend desarrollado desde cero en **PHP 8.x (Vanilla)** que implementa una arquitectura **Modelo-Vista-Controlador (MVC)** limpia, segura y de alto rendimiento. Fue diseñado a la medida de los requerimientos de la oferta de **CCAPA Tecnologías**, ambientándose en el sector de fabricación de furgones refrigerados.

---

## 🛠️ Características Principales (Requerimientos de la Vacante)

1. **Patrón de Arquitectura MVC Propio:** Implementado sin frameworks externos. Demuestra un dominio sólido de la arquitectura orientada a objetos (OOP), enrutamiento HTTP dinámico y mapeo de controladores.
2. **Autocargador PSR-4 Nativo:** Implementa `spl_autoload_register` para resolver namespaces (`App\`) dinámicamente. Esto garantiza una ejecución **zero-config** (no requiere correr `composer install` para funcionar en entornos locales como WampServer/XAMPP).
3. **API RESTful e Interactividad:** Expone endpoints en formato JSON. El formulario de cotización calcula y desglosa presupuestos en tiempo real usando Fetch API asíncrona de JavaScript al interactuar con las dimensiones 3D y componentes térmicos.
4. **Optimización y Diseño de Base de Datos MySQL:** Esquema relacional optimizado con claves foráneas para integridad referencial, índices de alto rendimiento en campos clave (`usuario_id`, `cliente_nombre`, `created_at`) y agrupadores estadísticos.
5. **Buenas Prácticas de Seguridad Informática:**
   * **Inyección SQL (SQLi):** Mitigada al 100% mediante el uso exclusivo de sentencias preparadas con **PDO** y parámetros vinculados.
   * **Falsificación de Petición en Sitios Cruzados (CSRF):** Middleware integrado que genera y valida tokens criptográficos únicos por sesión en formularios `POST`.
   * **Scripting entre Sitios (XSS):** Sanitización activa en la capa de vista utilizando `htmlspecialchars()` y sanitización de entrada de datos.
   * **Secuestro de Sesión (Session Hijacking):** Regeneración del ID de sesión (`session_regenerate_id(true)`) al autenticar.
   * **Almacenamiento de Credenciales:** Contraseñas hasheadas en base de datos utilizando el estándar industrial seguro **Bcrypt** (`password_hash`).

---

## 📂 Estructura del Directorio

```
proyectos php/
├── config/
│   └── database.php       # Conexión PDO Singleton con auto-detección de puerto y contraseña
├── database/
│   └── schema.sql         # Base de datos optimizada y carga de datos de prueba
├── public/                # Directorio Raíz del Servidor Web (Document Root)
│   ├── index.php          # Front Controller (Punto de entrada único)
│   ├── css/
│   │   └── style.css      # Estilos premium CSS responsivos (HSL y Variables)
│   └── js/
│       └── app.js         # JavaScript para consumo asíncrono de la API REST
├── src/                   # Código de la Aplicación (Autocarga PSR-4)
│   ├── Core/              # Clases Núcleo (Autoloader, Router, Controller, Database)
│   ├── Controllers/       # Controladores de la Arquitectura
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── QuoteController.php
│   │   └── Api/
│   │       └── MaterialApiController.php  # Controlador RESTful (JSON)
│   ├── Models/            # Modelos que manejan lógica y persistencia
│   │   ├── User.php
│   │   ├── Quote.php
│   │   └── Material.php
│   └── Views/             # Plantillas de Renderizado (HTML/PHP)
└── README.md              # Documentación técnica
```

---

## 🚀 Guía de Instalación y Uso Local

### 1. Requisitos
* Servidor local con soporte PHP 7.4 / 8.x (por ejemplo: **WampServer** o **XAMPP**).
* Servidor MySQL/MariaDB activo.

### 2. Configurar Base de Datos
1. Abre tu gestor de base de datos (phpMyAdmin, Adminer, DBeaver, etc.).
2. Importa el archivo localizado en `database/schema.sql` en tu servidor local. Esto creará la base de datos `transfrio_h5` e inyectará usuarios de prueba y el catálogo de materiales.

### 3. Implementación en Servidor Web
1. Mueve/copia la carpeta del proyecto a la carpeta raíz de tu servidor local:
   * **WampServer:** `C:\wamp64\www\proyectos_php\`
   * **XAMPP:** `C:\xampp\htdocs\proyectos_php\`
2. Configura tu servidor web para apuntar al directorio `public/` como el directorio raíz, o accede directamente mediante la carpeta:
   👉 `http://localhost/proyectos_php/public/login`

### 4. Credenciales de Acceso (Demo)
* **Usuario:** `admin`  
* **Contraseña:** `admin123`  
*(También disponible vendedor de prueba: `vendedor1` / `admin123`)*

---

## 🔌 API RESTful Endpoints

### 1. Obtener Catálogo de Componentes
* **Método:** `GET`
* **Ruta:** `http://localhost/proyectos_php/public/api/materiales`
* **Respuesta Ejemplo:**
```json
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "nombre": "Poliuretano Inyectado Alta Densidad (3 pulgadas)",
      "categoria": "aislamiento",
      "precio_base": "45.00",
      "descripcion": "Paneles de poliuretano inyectado de 3 pulgadas..."
    }
  ]
}
```

### 2. Cálculo de Presupuesto en Tiempo Real
* **Método:** `POST`
* **Ruta:** `http://localhost/proyectos_php/public/api/cotizar`
* **Cuerpo Petición (JSON):**
```json
{
  "largo": 4.5,
  "ancho": 2.2,
  "alto": 2.0,
  "aislamiento_id": 2,
  "unidad_frio_id": 1
}
```
* **Respuesta Ejemplo:**
```json
{
  "status": "success",
  "data": {
    "dimensiones": {
      "largo": 4.5,
      "ancho": 2.2,
      "alto": 2,
      "superficie_total_m2": 46.6
    },
    "desglose": {
      "costo_aislamiento_paneles": 2796,
      "costo_unidad_refrigeracion": 4800,
      "costo_ensamblaje_estructura": 1500
    },
    "total_estimado": 9096
  }
}
```
