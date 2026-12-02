# Sistema Web de Vigilancia Epidemiológica Especializada — Leptospirosis (TFM)

Aplicativo web modular desarrollado para la gestión, investigación y seguimiento epidemiológico de pacientes diagnosticados con **Leptospirosis** (CIE-10: `A27`), alineado a la **Directiva Sanitaria N.º 065-MINSA/DGE-V.01** y su actualización mediante **Resolución Ministerial N.º 517-2026/MINSA**, preparado como **Trabajo de Fin de Máster (TFM)**.

---

## Características Principales

- **Entorno Aislado y Reproducible con Datos 100 % Ficticios:**
  - Simulación del sistema externo **NOTI** (`individual`) con 10 casos notificados sintéticos usando personajes históricos y de cine (*Albert Einstein, Marie Curie, Nikola Tesla, Ada Lovelace*, etc.) y fechas cronológicamente válidas.
  - Simulador local de autenticación (`AUTH_MODE=standalone`) que emula los cinco niveles jerárquicos del servicio institucional SSO/JWT del CDC sin exponer claves ni firmas digitales.
- **Flujo Completo de Vigilancia:**
  1. **Casos Notificados (NotiWeb — `/noti/casosNotificados`):** Búsqueda multicriterio de casos pendientes (`verifica = 0`, CIE-10 `A27`) y enlace seguro hacia la ficha.
  2. **Registro y Edición de Ficha Epidemiológica (`/leptospirosis/registro`, `/leptospirosis/editar/{id}`):** Precarga autoritativa desde `individual` con relectura en servidor (`getCasoById`), más de 70 variables clínicas/epidemiológicas, 52 signos y síntomas en dos momentos (`eval_1` / `eval_2`), clasificación clínica automática (`LEVE` / `MODERADA_SEVERA`), muestras y resultados de laboratorio (ELISA, MAT, PCR), tratamientos, transacciones ACID y auditoría diaria en JSON Lines con cifrado **AES-256-CBC** (`audit_helper.php`).
  3. **Bandeja de Fichas y Ficha Oficial PDF (`/leptospirosis/resumen`, `/leptospirosis/resumen/pdf/{id}`):** Consulta con filtros por ámbito territorial RBAC, edición, anulación lógica (revirtiendo `verifica = 0` en `individual`) e impresión del formato oficial PDF.
  4. **Descarga de Base de Datos Asíncrona (`/leptospirosis/descargas`):** Arquitectura basada en **RabbitMQ + Worker PHP-CLI (paginación por cursor *snapshot* `MAX(id_ficha)` en bloques de 500 registros) + Redis (TTL 24 h) + WebSockets (Socket.IO)**, generando CSV UTF-8 BOM con descripciones completas de `maestros` comprimido en ZIP.
  5. **Mapeador de Plantilla PDF (`/leptospirosis/mapper` — Solo Administrador):** Herramienta restringida al perfil Nivel Central (`nivel = 1`) para calibrar coordenadas y agregar nuevas variables sobre la plantilla PDF oficial.

---

## Arquitectura y Tecnologías

- **Backend:** PHP 8.2 + Apache + CodeIgniter 4 (MVC).
- **Frontend:** HTML5, CSS3, Bootstrap 5, AdminKit, JavaScript, jQuery, DataTables, Select2, SweetAlert2, Leaflet y Highcharts.
- **Base de Datos:** MariaDB 10.6 (InnoDB, `utf8mb4`) con 3 esquemas (`zoonoticas`, `maestros`, `individual`) inicializados desde `docker/mysql/`.
- **Colas y Mensajería:** RabbitMQ 3 (AMQP).
- **Caché y Pub/Sub:** Redis 7.
- **WebSockets:** Node.js 20 + Socket.IO.
- **Contenedores:** Docker & Docker Compose.

---

## Despliegue y Ejecución Rápida

### 1. Requisitos Previos
- Docker Desktop en ejecución.

### 2. Configuración de Entorno
```bash
cp .env.example .env
```

### 3. Levantar Servicios con Docker Compose
```bash
docker compose up -d --build
```

### 4. Despliegue en Servidor Cloud (p. ej. Oracle Cloud Free Tier) y Actualizaciones vía Git
El proyecto detecta automáticamente la IP pública o dominio de acceso (`APP_BASE_URL` vacío y `WS_URL=auto`) y usa `mariadb:10.6` compatible con **ARM64 (Ampere A1)** y **AMD64**:

```bash
# En el servidor (Ubuntu) con Docker instalado:
git clone <URL_DE_TU_REPOSITORIO> leptospirosis_tfm
cd leptospirosis_tfm
cp .env.example .env
docker compose up -d --build
```

Para actualizar el servidor tras futuros cambios en GitHub (sin borrar la base de datos):
```bash
git pull origin main
docker compose up -d --build
```

> **Nota de firewall en Oracle Cloud:** Abrir en la *Security List* de la VCN (y en `ufw`/`iptables` de Ubuntu) los puertos `8080` (aplicación web) y `3002` (WebSocket de exportaciones).

### 5. Puertos y Servicios Disponibles
| Servicio | URL / Puerto | Descripción |
| :--- | :--- | :--- |
| **Aplicación Web** | http://localhost:8080 | Sistema de Vigilancia Epidemiológica |
| **RabbitMQ Management** | http://localhost:15673 | Monitoreo de cola `export_jobs` (`guest` / `guest`) |
| **WebSocket Server** | http://localhost:3002 | Retransmisión en tiempo real de progreso de exportaciones |
| **MariaDB** | `localhost:42500` | Base de datos (`root` / `password`) |
| **Redis** | `localhost:6380` | Estado de trabajos asíncronos (TTL 24 h) |

---

## Cuentas Demo para Evaluación (Contraseña: `123456`)

En `http://localhost:8080/login` hay un selector rápido de perfil o puedes ingresar manualmente cualquiera de las cuentas configuradas en `docker/mysql/01-zoonoticas.sql`:

| Nivel | Perfil | Usuario | Contraseña | Alcance |
| :---: | :--- | :--- | :--- | :--- |
| **1** | Nivel Central (Admin) | `admin` / `nacional` | `123456` | Nacional (acceso total + Mapeador PDF) |
| **5** | DIRESA / GERESA | `diresa` | `123456` | Regional — GERESA Loreto (`08`) |
| **6** | Red de Salud | `red` | `123456` | Red Maynas (`01`) |
| **7** | Microred de Salud | `microred` | `123456` | Microred Iquitos Sur (`01`) |
| **8** | Establecimiento (EESS) | `belen` / `establecimiento` | `123456` | Local — C.S. Belén (`00004928`) |
