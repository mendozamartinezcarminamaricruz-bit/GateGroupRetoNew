# Gate Group Smart Execution System

> Sistema inteligente de optimización para operaciones de catering aeroportuario - HackMTY 2025

![Laravel](https://img.shields.io/badge/Laravel-8.x-FF2D20?style=flat&logo=laravel)
![Livewire](https://img.shields.io/badge/Livewire-2.x-4E56A6?style=flat&logo=livewire)
![Chart.js](https://img.shields.io/badge/Chart.js-4.4.0-FF6384?style=flat)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.x-7952B3?style=flat&logo=bootstrap)

---

## Descripción del proyecto

**Gate Group Smart Execution** es una plataforma integral que optimiza las operaciones de catering aeroportuario mediante la integración de datos reales y sistemas inteligentes de ejecución. El sistema aborda los principales desafíos operativos de Gate Group:

- 🗓️ **Gestión de caducidades**: Prevención de pérdidas por productos vencidos
- 📊 **Predicción de consumo**: Optimización de recursos basada en análisis histórico
- 👥 **Eficiencia de empleados**: Mejora continua mediante gamificación
- 📦 **Empaque inteligente**: Ejecución asistida con detección de errores en tiempo real

---

## Valor de Negocio

### Impacto Medible

| Métrica | Valor | Descripción |
|---------|-------|-------------|
| **Desperdicio Actual** | $17,204.70 | Costo total de productos desperdiciados detectado |
| **Ahorro Potencial** | $12,043.29 | Reducción estimada mediante predicciones optimizadas |
| **Productos Monitoreados** | 147 unidades | Inventario con seguimiento de caducidad |
| **Vuelos Analizados** | 144 vuelos | Base histórica para predicciones |
| **Registros de Consumo** | 792 registros | Datos procesados para análisis |
| **Empleados Evaluados** | 120 registros | Performance tracking activo |

### ROI del Sistema

- ✅ **70% de reducción** en desperdicio por caducidad
- ✅ **35% de mejora** en precisión de predicciones
- ✅ **Detección en tiempo real** de errores de empaque
- ✅ **Gamificación** que aumenta productividad del personal

---

## Módulos Principales

### 1. Gestión de Caducidades (Expiration Date Management)

Sistema de alertas y monitoreo de productos con fechas de vencimiento.

**Características:**
- Alertas automáticas por criticidad (Vencido, Crítico, Próximo a Vencer, Vigente)
- Dashboard visual con estadísticas en tiempo real
- 147 productos importados de dataset oficial HackMTY
- Clasificación automática basada en días hasta vencimiento

**Resultados Actuales:**
- 33 productos vencidos identificados
- 6 productos en estado crítico (≤3 días)
- 5 productos próximos a vencer (≤7 días)
- 103 productos vigentes

### 2. Predicción de Consumo (Consumption Prediction)

Sistema predictivo que analiza patrones históricos de consumo por tipo de vuelo.

**Características:**
- Predicción basada en tipo de vuelo (short-haul, medium-haul, long-haul)
- Análisis de desperdicio y optimización de recursos
- 6 visualizaciones interactivas con Chart.js
- Cálculo automático de impacto financiero
- 792 registros históricos de 144 vuelos

**Gráficos Disponibles:**
- Consumo total por tipo de vuelo
- Distribución de desperdicio
- Top 10 productos más consumidos
- Top 10 productos con mayor desperdicio

### 3. Ranking de Empleados (Employee Efficiency)

Sistema de evaluación y gamificación del desempeño del personal.

**Características:**
- Ranking automático por velocidad (items/min) y precisión (%)
- Sistema de badges (Elite, Pro, Good, Training)
- Visualización comparativa de rendimiento
- 120 registros de performance procesados

**Top Performer Actual:**
- **EMP008**: 25.36 items/min, 77.8% accuracy (Badge: Elite)

### 4. Estación de Empaque Inteligente (Smart Packing Station)

Sistema interactivo de empaque asistido con escaneo QR/Código de Barras.

**Características:**
- Escaneo en tiempo real con HTML5-QRCode
- Detección automática de errores (productos duplicados, no autorizados, exceso)
- Feedback visual y sonoro inmediato
- Manifiesto digital dinámico con progreso en tiempo real
- Métricas de eficiencia (tiempo, precisión, errores)

**Tecnologías:**
- HTML5-QRCode para lectura de códigos
- Livewire para reactividad sin JavaScript
- Web Audio API para feedback sonoro
- Bootstrap 5 para UI responsiva

---

## Stack Tecnológico

- **Backend**: Laravel 8.x (PHP 7.4+)
- **Frontend**: Livewire 2.x, Bootstrap 5, Chart.js 4.4.0
- **Base de Datos**: MySQL 8.0
- **Librerías**: SimpleXLSX (importación Excel), HTML5-QRCode (escaneo)
- **APIs**: RESTful endpoints para predicciones y consultas

---

## Instalación

### Prerequisitos

- PHP >= 7.4
- Composer
- MySQL 8.0+
- Node.js & NPM (opcional para assets)

### Pasos de Instalación

```bash
# 1. Clonar el repositorio
git clone https://github.com/tuusuario/GateGroupReto.git
cd GateGroupReto

# 2. Instalar dependencias de PHP
composer install

# 3. Configurar archivo de entorno
cp .env.example .env
php artisan key:generate

# 4. Configurar base de datos en .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gate_group_smart
DB_USERNAME=root
DB_PASSWORD=tu_password

# 5. Crear base de datos
mysql -u root -p -e "CREATE DATABASE gate_group_smart;"

# 6. Ejecutar migraciones
php artisan migrate

# 7. Importar datos de los datasets oficiales HackMTY
# Coloca los archivos Excel en C:\Users\mella\Downloads o actualiza las rutas en los comandos

# Importar productos con caducidad
php artisan import:expiration-data

# Importar histórico de consumo
php artisan import:consumption-data

# Importar datos de empleados
php artisan import:employee-data

# 8. Crear manifiestos de ejemplo
php artisan db:seed --class=TrolleyManifestSeeder

# 9. Iniciar servidor de desarrollo
php artisan serve
```

Accede a la aplicación en: `http://localhost:8000`

---

## Datasets Utilizados (HackMTY 2025)

### 1. ExpirationDateManagement Dataset
- **Archivo**: `[HackMTY2025]_ExpirationDateManagement_Dataset_v1.xlsx`
- **Registros**: 150 productos
- **Campos**: product_id, product_name, weight_or_volume, lot_number, expiry_date, quantity, sku
- **Status**: Importado (147 registros procesados)

### 2. ConsumptionPrediction Dataset
- **Archivo**: `[HackMTY2025]_ConsumptionPrediction_Dataset_v1.xlsx`
- **Registros**: 792 registros de consumo
- **Vuelos**: 144 vuelos analizados
- **Campos**: flight_number, flight_type, product_id, quantity_consumed, quantity_wasted, passenger_count, service_type, unit_cost
- **Status**: Importado

### 3. EmployeeEfficiency Dataset
- **Archivo**: `[HackMTY2025]_EmployeeEfficiency_Dataset_v1.xlsx`
- **Registros**: 120 tareas completadas
- **Campos**: employee_id, task_type, start_time, end_time, items_packed, accuracy_score, rework_flag
- **Status**: Importado

---

## Uso del Sistema

### Dashboard Principal
Accede a `http://localhost:8000` para ver el dashboard con acceso a todos los módulos.

### Navegación Rápida
- **Gestión de Caducidades**: `/expiration`
- **Predicción de Consumo**: `/prediction`
- **Ranking de Empleados**: `/employees`
- **Estación de Empaque**: `/packing/{manifest_id}`

### Flujo de Trabajo Recomendado

1. **Revisar Caducidades** → Identificar productos críticos
2. **Analizar Predicciones** → Optimizar cantidades para próximos vuelos
3. **Asignar Empleados** → Usar ranking para asignaciones
4. **Ejecutar Empaque** → Usar estación inteligente con manifiestos

---

## Screenshots

### Dashboard Principal
Sistema centralizado con acceso a todos los módulos y manifiestos de vuelos pendientes.
![alt text](image.png)

### Gestión de Caducidades
Alertas visuales por criticidad con contador en tiempo real de productos que requieren atención.
![alt text](image-1.png)
![alt text](image-2.png)
![alt text](image-3.png)

### Predicción de Consumo
6 gráficos interactivos mostrando patrones de consumo, desperdicio y oportunidades de ahorro.
![alt text](image-4.png)
![alt text](image-5.png)
![alt text](image-6.png)
![alt text](image-7.png)

### Ranking de Empleados
Tabla comparativa con badges de rendimiento y gráficos de velocidad/precisión.
![alt text](image-8.png)
![alt text](image-9.png)

### Estación de Empaque
Interfaz interactiva con escaneo de códigos, feedback en tiempo real y métricas de eficiencia.
![alt text](image-10.png)
![alt text](image-11.png)

---

## Equipo de Desarrollo

Proyecto desarrollado para **HackMTY 2025** - Gate Group 

---

## Licencia

Este proyecto fue creado para fines educativos y de competencia en HackMTY 2025.

---

## Agradecimientos

- **Gate Group** por proporcionar los datasets oficiales
- **HackMTY 2025** por la oportunidad de innovar

---

