import { NavLink } from "react-router";
import { useMyContext } from "../../ContextApi";
import { logoutUser } from "../../api/functions";

export const Sidebar = () => {
    let { user, showToast } = useMyContext();

    const logout = async () => {
        await logoutUser(showToast);
    }

    return (
        <>
            <input type="checkbox" id="nav-toggle" className="nav-toggle" aria-label="Toggle menu" />

            <aside className="sidebar">
                <NavLink to="/employee/dashboard" className="sidebar__logo">
                    <span className="sidebar__logo-icon"><span className="icon icon--lg icon-users"></span></span>
                    <span className="sidebar__logo-text">NexaCRM</span>
                </NavLink>

                <nav>
                    <p className="nav__title">Main</p>
                    <NavLink className="nav__link" to="/employee/dashboard"><span className="icon icon-home"></span>Dashboard</NavLink>
                    <NavLink className="nav__link" to="/employee/clients"><span className="icon icon-building"></span>Clients</NavLink>
                    <NavLink className="nav__link" to="/employee/notes"><span className="icon icon-note"></span>Notes</NavLink>

                    <p className="nav__title">Quick actions</p>
                    <NavLink className="nav__link" to="/employee/client-add"><span className="icon icon-plus"></span>Add client</NavLink>
                    <NavLink className="nav__link" to="/employee/note-add"><span className="icon icon-pencil"></span>Add note</NavLink>

                    <p className="nav__title">Account</p>
                    <button className="nav__link w-full" onClick={logout}>
                        <span className="icon icon-logout"></span>Log out
                    </button>
                </nav>

                <div className="sidebar__user">
                    <span className="avatar">AM</span>
                    <div>
                        <p className="sidebar__user-name">{user && user.name}</p>
                        <p className="sidebar__user-role">Sales Executive</p>
                    </div>
                </div>
            </aside>
            <label htmlFor="nav-toggle" className="sidebar-overlay"></label>
        </>
    );
}