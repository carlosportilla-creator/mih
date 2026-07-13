/**
 * Cliente de Envío de Correos Moderno (fetch API)
 * Proporciona una interfaz limpia para interactuar con CorreosGraph.php
 */
class MailClient {
    constructor(apiUrl) {
        this.apiUrl = apiUrl; // Ejemplo: https://api.mihsystem.cl/correos_graph
    }

    /**
     * Envía una notificación de correo
     * @param {Object} data - { destinatarios, asunto, cuerpo, adjuntos, usuario }
     */
    async sendMail(data) {
        try {
            const response = await fetch(this.apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${localStorage.getItem('token')}` // Si aplica
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.detalle || 'Error desconocido en el servidor');
            }

            return result;
        } catch (error) {
            console.error('[MailClient Error]', error);
            throw error;
        }
    }
}

// Ejemplo de uso:
/*
const client = new MailClient('https://api-v1.mihsystem.cl/enviar_correo');
const btn = document.getElementById('btnEnviar');

btn.addEventListener('click', async () => {
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Enviando...';

    try {
        await client.sendMail({
            destinatarios: 'cliente@ejemplo.com, socio@ejemplo.com',
            asunto: 'Aviso de Zarpe - Nave Example',
            cuerpo: '<h1>Hola</h1><p>Se ha generado un nuevo aviso.</p>',
            usuario: 'Martin'
        });
        alert('Correo enviado correctamente');
    } catch (err) {
        alert('Error: ' + err.message);
    } finally {
        btn.disabled = false;
        btn.innerText = 'Enviar Correo';
    }
});
*/
