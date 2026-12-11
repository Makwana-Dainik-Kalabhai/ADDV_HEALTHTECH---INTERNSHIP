import { NavLink } from "react-router";
import { useMyContext } from "../../ContextApi";

export const Header = () => {
    let { user } = useMyContext();

    return (
        <header className="topbar">
            <label htmlFor="nav-toggle" className="topbar__menu" aria-label="Open menu"><span className="icon icon--lg icon-menu"></span></label>

            <form className="topbar__search field--icon" action="clients.html" method="get" role="search">
                <span className="icon icon--sm icon-search"></span>
                <input className="field__control" type="search" name="q" placeholder="Search clients..." aria-label="Search clients" />
            </form>

            <div className="topbar__actions">
                <NavLink className="button button--primary" to="/employee/client-add"><span className="icon icon--sm icon-plus"></span>Add client</NavLink>
                <button className="icon-button" type="button" aria-label="Notifications">
                    <span className="icon icon-bell"></span><span className="icon-button__dot"></span>
                </button>
                <div className="topbar__user"><span className="avatar avatar--sm">{user && (user.name).substring(0, 2)}</span><span>{user && user.name}</span></div>
            </div>
        </header>
    );
}