import { createContext, useContext, useEffect, useState } from "react";
import { toast } from 'react-toastify';
import { HashLoader } from "react-spinners";
import { getUser } from "./api/functions";
import Cookies from "js-cookie";

export const MyContext = createContext();

export const ContextProvider = ({ children }) => {
    const showToast = (theme, message) => {
        if (theme == "success")
            toast.success(message);
        else if (theme == "warning")
            toast.warn(message);
        else
            toast.error(message);
    }








    let [loading, setLoading] = useState(false);
    let [token, setToken] = useState(Cookies.get("token"));
    let [user, setUser] = useState("");

    useEffect(() => {
        setToken(Cookies.get("token"));
    }, [token]);

    useEffect(() => {
        const fetchUser = async () => {
            let localStorageUser = JSON.parse(localStorage.getItem("user"));

            if (localStorageUser && localStorageUser.email) {
                setUser(localStorageUser);
                return;
            }
            
            let data = await getUser();
            setUser(data);
            localStorage.setItem("user", JSON.stringify(data));
        }
        if (!user && token) fetchUser();
    }, [user]);

    const showLoader = (height = 100, size, color = "#000000") => {
        return (<div className={`h-${height} flex justify-center items-center`}>
            <HashLoader color={color} size={size} />
        </div>);
    }

    let values = { token, setToken, showToast, user, loading, setLoading, showLoader };

    return <MyContext.Provider value={values}>{children}</MyContext.Provider>
}

export const useMyContext = () => {
    return useContext(MyContext);
}