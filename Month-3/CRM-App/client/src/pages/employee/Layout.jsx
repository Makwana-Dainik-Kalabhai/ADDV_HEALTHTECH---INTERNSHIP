import "../../assets/css/employee/layout.css";

import { Outlet, useNavigate } from "react-router";
import { Header } from "./Header";
import { Sidebar } from "./Sidebar";
import { useMyContext } from "../../ContextApi";
import Cookies from "js-cookie";
import { useEffect } from "react";

const Layout = () => {
    let navigate = useNavigate();
    let { loading, user, token } = useMyContext();

    useEffect(() => {
        if (!token || (user && user.role != "employee")) {
            navigate("/");
            return;
        }
    }, []);



    if (token) return (
        <div className="app">
            {/* <!-- ============ SIDEBAR ============ --> */}
            <Sidebar />


            {/* <!-- ============ MAIN ============ --> */}
            <div className="main">
                {/* <!-- ============ HEADER ============ --> */}
                <Header />

                <Outlet />
            </div>
        </div>
    );
}

export default Layout;