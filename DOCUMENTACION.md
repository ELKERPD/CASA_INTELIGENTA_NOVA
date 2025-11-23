# 📚 DOCUMENTACIÓN - NOVA ASISTENTE

## 🏠 Descripción General

**NOVA** es un sistema domótico inteligente con asistente de voz que permite controlar dispositivos del hogar mediante:
- Interfaz web moderna
- Comandos de voz/texto
- Chat interactivo
- Control de dispositivos IoT (ESP32)
- Monitoreo de temperatura

---

## 📁 Estructura del Proyecto

```
APP_WEB/
├── index.php              ← Página de inicio
├── BACK/                  ← Backend (lógica de servidor)
│   ├── asistenteia.php   ← IA Chat (Flask API)
│   └── envio_sp32.php    ← Control de dispositivos ESP32
├── FRONT/                 ← Frontend (interfaces)
│   ├── botones.html      ← Panel de control
│   ├── chat.html         ← Chat inteligente
│   └── voz.html          ← Control por voz
├── CSS/
│   └── estilos.css       ← Estilos globales
├── JS/
│   └── app.js            ← Lógica compartida (NovaApp)
└── DOCUMENTACION.md      ← Este archivo
```

---

## 🔧 Componentes Principales

### 1. **Backend (BACK/)**

#### **asistenteia.php** - Asistente de IA
- **Propósito**: Procesar comandos de texto y generar respuestas inteligentes
- **Flujo**:
  1. Recibe JSON con campo `texto` del usuario
  2. Envía prompt a API Flask (`http://127.0.0.1:5002/chat`)
  3. Retorna respuesta JSON con la respuesta de IA
  
- **Características**:
  - Máximo 30 palabras por respuesta
  - Personalidad: Serio pero simpático
  - Respuestas en español
  - Sistema de prompt configurado

- **Endpoint**:
  ```
  POST /BACK/asistenteia.php
  Content-Type: application/json
  
  Body: { "texto": "encender sala" }
  Response: { "success": true, "respuesta": "Muy bien, activando sala" }
  ```

#### **envio_sp32.php** - Control de Dispositivos
- **Propósito**: Comunicación con ESP32 para controlar dispositivos del hogar
- **Funciones**:
  1. **get_temp**: Obtiene temperatura actual
  2. **get_foto**: Captura foto de cámara
  3. **Control de dispositivos**: Enciende/apaga dispositivos

- **Dispositivos Soportados**:
  - Pasadizo
  - Sala
  - Cocina
  - Cocina Inteligente
  - Comedor
  - TV
  - Baño
  - Habitación
  - Cochera (puerta y luz)
  - Puerta principal

- **Configuración**:
  ```php
  $esp32_ip = "192.168.0.105";  // IP del ESP32
  $timeout = 3;                  // Timeout en segundos
  ```

- **Endpoint - Temperatura**:
  ```
  POST /BACK/envio_sp32.php
  { "accion": "get_temp" }
  Response: { "ok": true, "temperatura": "24.50" }
  ```

- **Endpoint - Foto**:
  ```
  POST /BACK/envio_sp32.php
  { "accion": "get_foto" }
  Response: { "ok": true, "imagen_base64": "..." }
  ```

- **Endpoint - Control de Dispositivo**:
  ```
  POST /BACK/envio_sp32.php
  { "dispositivo": "sala", "estado": "on" }
  Response: { "ok": true }
  ```

---

### 2. **Frontend (FRONT/)**

#### **index.php** - Página de Inicio
- Pantalla bienvenida con redirección a panel de control
- Branding: "NOVA - Tu hogar inteligente, redefinido"
- Diseño moderno con gradiente cian-blanco

#### **botones.html** - Panel de Control
- Panel principal con botones para cada dispositivo
- Muestra temperatura en tiempo real
- Control ON/OFF de dispositivos
- Acceso a Chat y Voz

#### **chat.html** - Chat Inteligente
- Interfaz de chat bidireccional
- Entrada de texto con botón enviar
- Mensajes animados del usuario y sistema
- Integración con API de IA

#### **voz.html** - Control por Voz
- Reconocimiento de voz Web Speech API
- Procesamiento de comandos de voz
- Respuesta por síntesis de voz
- Traducción de comandos a acciones

---

### 3. **Frontend - JavaScript (JS/app.js)**

#### **Clase NovaApp**
- **Configuración Central**:
  ```javascript
  CONFIG = {
    api: {
      control: '../BACK/envio_sp32.php',
      ai: '../BACK/asistenteia.php'
    },
    refreshInterval: 5000  // Actualizar cada 5 segundos
  }
  ```

- **Métodos Principales**:
  - `sendCommand(device, action)`: Envía comando a ESP32
  - `getTemperature()`: Obtiene temperatura actual
  - `showToast(message, type)`: Notificaciones visuales
  - `processVoiceCommand()`: Procesa comandos de voz

- **Mapeos**:
  - `DISPOSITIVOS`: Mapea variantes de nombres a dispositivos reales
  - `ACCIONES`: Mapea palabras clave a ON/OFF

---

### 4. **Estilos (CSS/estilos.css)**

#### **Variables CSS**:
```css
--primary: #00f2ff        /* Cian brillante */
--secondary: #00d9ff
--bg-dark: #0a0e27        /* Fondo oscuro */
--bg-panel: rgba(255, 255, 255, 0.1)
--text-main: #ffffff
--text-muted: rgba(255, 255, 255, 0.7)
--border-light: rgba(255, 255, 255, 0.1)
--radius-md: 12px
```

#### **Clases Principales**:
- `.app-container`: Contenedor principal
- `.glass-panel`: Efecto vidrio (glassmorphism)
- `.btn`: Botones
- `.header`: Encabezado
- `.toast`: Notificaciones

---

## 🚀 Guía de Uso

### Iniciando la Aplicación
1. Acceder a `http://localhost/NOVA_ASISTENTE/APP_WEB/`
2. Hacer clic en "Ingresar al Sistema"
3. Seleccionar interfaz: Botones, Chat o Voz

### Controlando Dispositivos

**Por Botones**:
- Hacer clic en botón de dispositivo
- Confirmar acción ON/OFF

**Por Chat**:
- Escribir comando: "Encender sala"
- Nova responde y ejecuta acción

**Por Voz**:
- Hacer clic en micrófono
- Decir comando: "Apagar cocina"
- Nova responde con síntesis de voz

---

## 🔌 API REST Endpoints

### **asistenteia.php**
| Método | Path | Body | Response |
|--------|------|------|----------|
| POST | `/BACK/asistenteia.php` | `{"texto": "..."}` | `{"success": true, "respuesta": "..."}` |

### **envio_sp32.php**
| Acción | Body | Response |
|--------|------|----------|
| Temperatura | `{"accion": "get_temp"}` | `{"ok": true, "temperatura": "24.5"}` |
| Foto | `{"accion": "get_foto"}` | `{"ok": true, "imagen_base64": "..."}` |
| Control | `{"dispositivo": "sala", "estado": "on"}` | `{"ok": true}` |

---

## ⚙️ Configuración

### Cambiar IP del ESP32
```php
// BACK/envio_sp32.php - Línea 13
$esp32_ip = "192.168.0.105";  // Cambiar esta IP
```

### Cambiar URL de Flask
```php
// BACK/asistenteia.php - Línea 6
$flask_api_url = "http://127.0.0.1:5002/chat";  // Cambiar URL
```

### Modificar Prompt de IA
```php
// BACK/asistenteia.php - Línea 26-46
$systemPrompt = <<<EOT
// Personalizar aquí
EOT;
```

---

## 🧠 Lógica de Procesamiento de Comandos

### Comando de Voz/Chat
```
Usuario: "Encender la sala"
        ↓
Procesar: Identificar dispositivo ("sala") + acción ("encender"/"on")
        ↓
Enviar a ESP32: POST {"dispositivo": "sala", "estado": "on"}
        ↓
ESP32 activa relé de sala
        ↓
Responder al usuario: "Muy bien, activando sala"
```

---

## 📊 Flujo de Datos

### Comunicación Completa

```
USUARIO (Frontend)
    ↓
HTML/JS (app.js)
    ↓
API Chat (asistenteia.php) ←→ Flask IA
    ↓
API Control (envio_sp32.php)
    ↓
ESP32 (192.168.0.105)
    ↓
Dispositivos del Hogar (Relés, Sensores)
```

---

## 🐛 Solución de Problemas

### "No se puede conectar con ESP32"
- Verificar IP: `ping 192.168.0.105`
- Verificar que ESP32 esté en la misma red
- Revisar timeout en `envio_sp32.php`

### "Error en IA Chat"
- Verificar que Flask está corriendo: `http://127.0.0.1:5002`
- Revisar logs de Flask
- Reiniciar servidor Flask

### "Comandos no se ejecutan"
- Verificar mapeo en `DISPOSITIVOS` y `ACCIONES` (app.js)
- Revisar consola del navegador (F12)
- Verificar rutas en ESP32 (`envio_sp32.php`)

---

## 📝 Ejemplos de Uso

### JavaScript - Enviar Comando
```javascript
const app = new NovaApp();

// Encender sala
app.sendCommand('sala', 'on');

// Obtener temperatura
app.getTemperature().then(temp => {
    console.log('Temperatura:', temp);
});
```

### PHP - Llamar API
```php
$payload = json_encode([
    "dispositivo" => "cocina",
    "estado" => "off"
]);

$ch = curl_init('http://localhost/BACK/envio_sp32.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$response = curl_exec($ch);
```

### Curl - Controlar Dispositivo
```bash
curl -X POST http://localhost/BACK/envio_sp32.php \
  -H "Content-Type: application/json" \
  -d '{"dispositivo":"tv","estado":"on"}'
```

---

## 🎯 Características Principales

✅ Control remoto de dispositivos  
✅ Asistente de IA conversacional  
✅ Reconocimiento de voz  
✅ Síntesis de voz  
✅ Monitoreo de temperatura  
✅ Captura de cámara  
✅ Interfaz moderna y responsiva  
✅ Notificaciones en tiempo real  

---

## 📞 Información de Contacto

**Desarrollador**: Eustaq Home Systems  
**Año**: 2025  
**Versión**: 1.0  
**Licencia**: Privada  

---

## 📋 Checklist de Instalación

- [ ] Clonar/descargar proyecto
- [ ] Colocar en `htdocs` (XAMPP)
- [ ] Iniciar Apache y MySQL
- [ ] Configurar IP del ESP32
- [ ] Verificar conexión a Flask
- [ ] Pruebas de comandos
- [ ] Verificar permisos de archivos

---

**Última actualización**: 23 de Noviembre 2025
