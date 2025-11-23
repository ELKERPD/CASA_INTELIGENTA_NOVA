/**
 * NOVA ASISTENTE - Shared Logic
 * Handles API calls, state management, and common UI interactions.
 */

const CONFIG = {
    api: {
        control: '../BACK/envio_sp32.php',
        ai: '../BACK/asistenteia.php'
    },
    refreshInterval: 5000
};

const DISPOSITIVOS = {
    "pasadizo": "pasadizo", "sala": "sala", "cocina": "cocina", "cocina inteligente": "cocina inteligente",
    "comedor": "comedor", "tv": "tv", "tele": "tv", "television": "tv",
    "bano": "baño", "banio": "baño", "baño": "baño",
    "habitacion": "habitación", "habitación": "habitación", "cuarto": "habitación",
    "dormitorio": "habitación", "puerta de la cochera": "puerta de la cochera", "cochera luz": "cochera luz",
    "puerta cochera": "puerta de la cochera", "luz cochera": "cochera luz", "puerta": "puerta", "entrada": "puerta"
};

const ACCIONES = {
    on: ["encender", "prender", "activar", "subir", "abrir", "enciende", "prende"],
    off: ["apagar", "desactivar", "bajar", "cerrar", "apaga"]
};

class NovaApp {
    constructor() {
        this.state = {
            temperature: '--',
            devices: {}
        };
        this.initNotifications();
    }

    initNotifications() {
        // Create container if not exists
        if (!document.getElementById('toast-container')) {
            const container = document.createElement('div');
            container.id = 'toast-container';
            document.body.appendChild(container);
        }
    }

    showToast(message, type = 'info') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast toast--${type}`;
        toast.textContent = message;
        
        container.appendChild(toast);
        
        // Trigger animation
        requestAnimationFrame(() => toast.classList.add('show'));

        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    async sendCommand(device, action) {
        try {
            const res = await fetch(CONFIG.api.control, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ dispositivo: device, estado: action })
            });
            const data = await res.json();
            
            if (data.ok) {
                this.showToast(`${device}: ${action === 'on' ? 'Activado' : 'Desactivado'}`, 'success');
                return true;
            } else {
                throw new Error(data.error || 'Error desconocido');
            }
        } catch (error) {
            console.error(error);
            this.showToast(`Error: ${error.message}`, 'error');
            return false;
        }
    }

    async getTemperature() {
        try {
            const res = await fetch(CONFIG.api.control, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ accion: 'get_temp' })
            });
            const data = await res.json();
            if (data.ok) {
                this.state.temperature = data.temperatura;
                return data.temperatura;
            }
        } catch (error) {
            console.error("Error fetching temp:", error);
        }
        return null;
    }

    async askAI(text) {
        try {
            const res = await fetch(CONFIG.api.ai, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ texto: text })
            });
            const data = await res.json();
            return data.respuesta || "No entendí.";
        } catch (error) {
            return "Error de conexión con IA.";
        }
    }

    parseCommand(text) {
        const normalized = text.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim();
        
        // Check for temperature
        if (normalized.includes("temperatura")) return { type: 'temp' };

        // Check for device control
        const action = ACCIONES.on.some(a => normalized.includes(a)) ? 'on' :
                       ACCIONES.off.some(a => normalized.includes(a)) ? 'off' : null;

        if (action) {
            // Find longest matching device name
            const deviceKey = Object.keys(DISPOSITIVOS)
                .sort((a, b) => b.length - a.length)
                .find(d => normalized.includes(d));
            
            if (deviceKey) {
                return { type: 'control', device: DISPOSITIVOS[deviceKey], action };
            }
        }

        return { type: 'ai', text: text };
    }
}

// Export instance
window.Nova = new NovaApp();
