import Cookies from "js-cookie";

export const logoutUser = async (showToast) => {
    try {
        let res = await fetch(`${import.meta.env.VITE_BACKEND_URL}/api/logout`, {
            method: "GET",
            headers: {
                "Authorization": `Bearer ${Cookies.get("token")}`,
                "Content-Type": "application/json",
                "Accept": "application/json"
            }
        });
        let myRes = await res.json();
        if (res.ok) {
            showToast("success", myRes.message);
            Cookies.remove("token");

            setTimeout(() => {
                window.location.href = "/";
            }, 1000);
        }
        else
            showToast("error", myRes.message);
    } catch (error) {
        return showToast("error", error);
    }
}

export const getUser = async (showToast) => {
    try {
        let res = await fetch(`${import.meta.env.VITE_BACKEND_URL}/api/user`, {
            method: "GET",
            headers: {
                "Authorization": `Bearer ${Cookies.get("token")}`,
                "Content-Type": "application/json",
                "Accept": "application/json"
            }
        });
        return await res.json();

    } catch (error) {
        return showToast("error", error);
    }
}

export const getClients = async (showToast, { limit, paginate }) => {
    let url = `${import.meta.env.VITE_BACKEND_URL}/api/clients?`;

    if (limit && limit != "") url += `limit=${limit}&`;
    if (paginate && paginate != "") url += `paginate=${paginate}`;

    try {
        let res = await fetch(url, {
            method: "GET",
            headers: {
                "Authorization": `Bearer ${Cookies.get("token")}`,
                "Content-Type": "application/json",
                "Accept": "application/json"
            }
        });
        let myRes = await res.json();
        if (res.ok)
            return myRes;
        else
            showToast("error", myRes.message);

    } catch (error) {
        showToast("error", error);
    }
}

export const getFilteredClients = async ({ search, sort }, showToast) => {
    try {
        let res = await fetch(`${import.meta.env.VITE_BACKEND_URL}/api/clients/filter?search=${search}&sort=${sort}`, {
            method: "GET",
            headers: {
                "Authorization": `Bearer ${Cookies.get("token")}`,
                "Content-Type": "application/json",
                "Accept": "application/json"
            }
        });
        let myRes = await res.json();
        if (res.ok)
            return myRes;
        else
            showToast("error", myRes.message);

    } catch (error) {
        showToast("error", error);
    }
}


export const addNewClient = async (client, showToast) => {
    try {
        let res = await fetch(`${import.meta.env.VITE_BACKEND_URL}/api/client/add`, {
            method: "POST",
            headers: {
                "Authorization": `Bearer ${Cookies.get("token")}`,
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify(client)
        });
        let myRes = await res.json();

        if (res.ok) {
            showToast("success", myRes.message);

            setTimeout(() => {
                window.location.href = "/employee/clients";
            }, 1000);
        }
        else
            showToast("error", myRes.message);
    }
    catch (error) {
        showToast("error", error);
    }
}

export const addNewNote = async (note, showToast) => {
    try {
        let res = await fetch(`${import.meta.env.VITE_BACKEND_URL}/api/note/add`, {
            method: "POST",
            headers: {
                "Authorization": `Bearer ${Cookies.get("token")}`,
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify(note)
        });
        let myRes = await res.json();

        if (res.ok) {
            showToast("success", myRes.message);
            setTimeout(() => {
                window.location.href = "/employee/notes";
            }, 1000);
        }
        else
            showToast("error", myRes.message);
    }
    catch (error) {
        showToast("error", error);
    }
}


export const getNotes = async (showToast, { limit, paginate }) => {
    let url = `${import.meta.env.VITE_BACKEND_URL}/api/notes?`;

    if (limit && limit != "") url += `limit=${limit}&`;
    if (paginate && paginate != "") url += `paginate=${paginate}`;

    try {
        let res = await fetch(url, {
            method: "GET",
            headers: {
                "Authorization": `Bearer ${Cookies.get("token")}`,
                "Content-Type": "application/json",
                "Accept": "application/json"
            }
        });
        let myRes = await res.json();
        if (res.ok)
            return myRes;
        else
            showToast("error", myRes.message);

    } catch (error) {
        showToast("error", error);
    }
}

export const getFilteredNotes = async ({ search, client_id, type }, showToast) => {
    try {
        let res = await fetch(`${import.meta.env.VITE_BACKEND_URL}/api/notes/filter?search=${search}&client_id=${client_id}&type=${type}`, {
            method: "GET",
            headers: {
                "Authorization": `Bearer ${Cookies.get("token")}`,
                "Content-Type": "application/json",
                "Accept": "application/json"
            }
        });
        let myRes = await res.json();
        if (res.ok)
            return myRes;
        else
            showToast("error", myRes.message);

    } catch (error) {
        showToast("error", error);
    }
}

export const getOneClient = async (id, showToast) => {
    try {
        let res = await fetch(`${import.meta.env.VITE_BACKEND_URL}/api/client/${id}`, {
            method: "GET",
            headers: {
                "Authorization": `Bearer ${Cookies.get("token")}`,
                "Accept": "application/json",
                "Content-Type": "application/json"
            },
        });
        let myRes = await res.json();
        if (res.ok) return myRes;
        else showToast("error", myRes.message);

    } catch (error) {
        showToast("error", error);
    }
}

export const deleteOneClient = async (id, showToast) => {
    try {
        let res = await fetch(`${import.meta.env.VITE_BACKEND_URL}/api/client/delete/${id}`, {
            method: "GET",
            headers: {
                "Authorization": `Bearer ${Cookies.get("token")}`,
                "Accept": "application/json",
                "Content-Type": "application/json"
            },
        });
        let myRes = await res.json();
        if (res.ok) showToast("success", myRes.message);
        else showToast("error", myRes.message);

    } catch (error) {
        showToast("error", error);
    }
}

export const deleteOneNote = async (id, showToast) => {
    try {
        let res = await fetch(`${import.meta.env.VITE_BACKEND_URL}/api/note/delete/${id}`, {
            method: "GET",
            headers: {
                "Authorization": `Bearer ${Cookies.get("token")}`,
                "Accept": "application/json",
                "Content-Type": "application/json"
            },
        });
        let myRes = await res.json();
        if (res.ok) showToast("success", myRes.message);
        else showToast("error", myRes.message);

    } catch (error) {
        showToast("error", error);
    }
}