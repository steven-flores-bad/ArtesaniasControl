const BASE_API = "/Artesania/";

class Api {
    async post(url, data) {
        const options = {
            method: "POST",
            headers: {},
        };

        // Si data es FormData, envíalo directamente sin Content-Type
        if (data instanceof FormData) {
            options.body = data;
        } else {
            options.headers["Content-Type"] = "application/json";
            options.body = JSON.stringify(data); // Convierte data a JSON si no es FormData
        }

        try {
            const query = await fetch(`${BASE_API}${url}`, options);
            if (!query.ok) {
                throw new Error("Error en la solicitud POST");
            }
            const json = await query.json();
            return json;
        } catch (error) {
            console.error("Error en POST:", error);
            throw error; // Relanza el error para que pueda manejarse donde se llame
        }
    }

    async get(url) {
        try {
            const query = await fetch(`${BASE_API}${url}`);
            if (!query.ok) {
                throw new Error("Error en la solicitud GET");
            }
            const json = await query.json();
            return json;
        } catch (error) {
            console.error("Error en GET:", error);
            throw error;
        }
    }

    async delete(url) {
        try {
            const response = await fetch(`${BASE_API}${url}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error("Error en la solicitud DELETE");
            }

            return await response.json();
        } catch (error) {
            console.error("Error en DELETE:", error);
            throw error;
        }
    }
}

