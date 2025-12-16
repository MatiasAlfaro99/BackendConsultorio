# 🏥 Backend de Intranet Administrativa CESFAM Santa Rosa

**Repositorio del Proyecto:** [https://github.com/MatiasAlfaro99/BackendConsultorio/](https://github.com/MatiasAlfaro99/BackendConsultorio/)

Este repositorio contiene la implementación del API RESTful que sirve como el cerebro del sistema de intranet administrativa para el Centro de Salud Familiar (CESFAM) Santa Rosa. El enfoque principal del Backend es la **automatización de la gestión de recursos humanos** (solicitudes de permiso, saldos de días) y la **centralización segura de la gestión documental**.

## 💻 Stack Tecnológico

La arquitectura Backend está diseñada bajo el principio de **separación de responsabilidades** (API RESTful + SPA) para garantizar velocidad, seguridad y mantenibilidad.

| Componente | Tecnología | Versión | Propósito |
| :--- | :--- | :--- | :--- |
| **Framework** | **Laravel** | 12 | Manejo de la lógica de negocio, rutas y autenticación. |
| **Lenguaje** | **PHP** | 8.5 | Base del desarrollo, elegido por su robustez y facilidad de mantenimiento. |
| **Base de Datos** | **PostgreSQL** | N/A | Almacenamiento crítico de documentos, usuarios y registros de solicitudes. |
| **ORM** | **Eloquent** | N/A | Uso exclusivo para las consultas a la base de datos, eliminando el riesgo de inyección SQL. |
| **Contenedorización** | **Docker** y **Docker Compose** | N/A | Entorno de desarrollo/despliegue consistente y reproducible. |

## ✨ Funcionalidades Clave del Backend (Requisitos Funcionales)

El Backend implementa la lógica de negocio detrás de las funcionalidades críticas del CESFAM:

1.  **Gestión de Saldos y Reglas de Días Hábiles (RF1)**:
    * Calcula y gestiona el saldo de días administrativos y feriados legales.
    * Aplica la lógica de negocio esencial: el conteo solo considera días hábiles (Lunes a Viernes), excluyendo fines de semana y feriados nacionales.
    * Permite a la Dirección gestionar y modificar estos saldos.
2.  **Flujo de Aprobación Jerárquica de Solicitudes (RF4)**:
    * Implementa un flujo de aprobación de **tres niveles**: Funcionario $\rightarrow$ Jefatura/Subdirección $\rightarrow$ Dirección.
    * Automatiza el proceso de RR.HH., reemplazando documentos físicos por un flujo de trabajo digital.
3.  **Gestión Centralizada y Segura de Documentos (RF2)**:
    * Permite a los roles de Dirección o Jefatura subir, eliminar y categorizar documentos (Circulares, Protocolos).
    * Asegura el almacenamiento en una **ruta privada y segura** del servidor (fuera de carpetas públicas).

## 🛡️ Seguridad y Roles (RBAC)

La seguridad es gestionada en dos pilares:

### 1. Control de Acceso Basado en Roles (RBAC)

Se implementó un sistema riguroso para reflejar la jerarquía interna y garantizar que cada usuario solo acceda a las funciones correspondientes a su nivel de responsabilidad.

| Rol | Responsabilidades Clave del Backend |
| :--- | :--- |
| **Funcionario** | Crear solicitudes de permiso, ver su saldo de días. |
| **Jefatura** | Revisar y realizar la **primera aprobación** o rechazo de solicitudes a su cargo. |
| **Subdirección** | Puede crear eventos y comunicados, y es el único nivel que puede emitir licencias. |
| **Dirección** | **Aprobación final** de solicitudes (dispara el descuento de días del saldo), gestión completa de saldos de días y repositorio documental. |
| **Administrador** | Acceso total (Pensado para la producción). |

### 2. Mecanismos de Seguridad Adicionales

* **Autenticación**: Comunicación protegida mediante **Tokens (JWT)**, donde cada acción requiere un "pase digital" único tras el inicio de sesión.
* **Prevención de Inyección SQL**: Todas las consultas a la BD se realizan exclusivamente mediante el ORM **Eloquent** y el Query Builder de Laravel.
* **Validación de Datos**: Uso de **Form Requests** para validar la información de entrada de manera obligatoria, garantizando que los datos estén limpios antes de ser procesados.

## 🧱 Arquitectura y Mantenibilidad

El código interno se construyó priorizando la mantenibilidad a largo plazo y el principio de "separar las tareas".

### Patrón Service Layer

* **Controladores Livianos**: Los Controladores solo reciben el pedido del Frontend.
* **Servicios Especializados**: Toda la lógica de negocio pesada (como el cálculo preciso de días hábiles o la lógica de la aprobación de solicitudes) se delegó a una capa de "Servicios" (`CalculoService.php`, `SolicitudService.php`, etc.).
* **Ventaja**: Si una regla administrativa cambia, solo se modifica el Servicio específico, reduciendo drásticamente el riesgo de romper otras funciones.

### Gestión Ordenada de Datos (DTOs)

* **Form Requests**: Validan la información que **ingresa** al sistema.
* **DTOs / API Resources**: Estandarizan la información que el sistema **envía** de vuelta al Frontend, asegurando que la interfaz sepa exactamente qué está recibiendo.

## 🚀 Despliegue y Ejecución

El despliegue está diseñado para ser totalmente reproducible gracias a Docker.

### Requisitos

* Docker y Docker Compose.

### Puesta en Marcha (Entorno Local)

1.  Clonar el repositorio:
    ```bash
    git clone [https://github.com/MatiasAlfaro99/BackendConsultorio/](https://github.com/MatiasAlfaro99/BackendConsultorio/)
    cd BackendConsultorio
    ```
2.  Configurar las variables de entorno:
    * Crear el archivo `.env` a partir del `.env.example`.
    * Configurar las variables de la base de datos (PostgreSQL).
3.  Levantar el Stack completo (Backend y BD):
    ```bash
    docker compose up -d
    ```
    *(Un único comando levanta todos los servicios, eliminando configuraciones manuales complejas).*

### Persistencia de Datos

Para asegurar que los archivos subidos (circulares, licencias) no se pierdan al actualizar o reiniciar los contenedores Docker, se implementa un **Volumen Mapeado (Docker Volume)**. Este sincroniza el directorio privado de almacenamiento de Laravel con una carpeta en el disco del servidor host.
