/* ==========================================
 * API Helper - Confipym
 * Centraliza todas las peticiones al backend.
 * ========================================== */

const api = {

    async get(url) {
        const respuesta = await fetch(url);
        return await respuesta.json();
    },

    async post(url, datos) {
        const respuesta = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(datos)
        });
        return await respuesta.json();
    },

    async put(url, datos) {
        const respuesta = await fetch(url, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(datos)
        });
        return await respuesta.json();
    },

    async delete(url) {
        const respuesta = await fetch(url, {
            method: "DELETE"
        });
        return await respuesta.json();
    }

};