import { getClients, getNotes } from "../../api/functions";
import { useEffect, useState } from "react";
import { useMyContext } from "../../ContextApi";
import { NavLink } from "react-router";

const Dashboard = () => {

    useEffect(() => {
        document.title = "Dashboard | NexaCRM";
    }, []);

    let { user, loading, setLoading, showLoader, showToast } = useMyContext();
    let [clients, setClients] = useState([]);
    let [notes, setNotes] = useState([]);

    useEffect(() => {
        const fetchClients = async () => {
            setLoading(true);
            let data = await getClients(showToast, { limit: 5 });
            setClients(data);
            setLoading(false);
        }

        clients.length <= 0 && fetchClients();

        const fetchNotes = async () => {
            setLoading(true);
            let data = await getNotes(showToast, { limit: 5 });
            setNotes(data);
            setLoading(false);
        }

        clients.length <= 0 && fetchNotes();
    }, []);


    if (loading) return showLoader(100, 70);
    else {
        return (
            <main className="content">
                <div className="page-header">
                    <div>
                        <h1 className="page-header__title">Good afternoon, {!!user && user.name} 👋</h1>
                        <p className="page-header__subtitle">Here's what's happening with your clients today.</p>
                    </div>
                    <div className="page-header__actions">
                        <NavLink className="button" to="/employee/note-add"><span className="icon icon--sm icon-note"></span>Add note</NavLink>
                        <NavLink className="button button--primary" to="/employee/client-add"><span className="icon icon--sm icon-plus"></span>Add client</NavLink>
                    </div>
                </div>

                <div className="grid grid--two">
                    {/* <!-- Recent clients --> */}
                    <section className="card">
                        <div className="card__header">
                            <h2 className="card__title">Recent clients</h2>
                            {clients.length > 0 && <NavLink className="card__link" to="/employee/clients">View all</NavLink>}
                        </div>
                        <div className="table-wrap">
                            {clients.length <= 0 && <div className="h-50 flex justify-center items-center"><h3>No clients found</h3></div>}
                            {clients.length > 0 && <table className="table">
                                <thead><tr><th>Client</th><th>Contact</th><th>Phone</th><th>Added</th><th></th></tr></thead>
                                <tbody>
                                    {clients && clients.map((ele) => (
                                        <tr key={ele.id}>
                                            <td>
                                                <div className="cell-person">
                                                    <span className="avatar">{(ele.company_name).substring(0, 2)}</span>
                                                    <div><p className="cell-person__name">{ele.company_name}</p>
                                                        <a href={ele.website} target="_blank" className="cell-person__sub">{ele.website}</a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{ele.email}</td>
                                            <td>{ele.phone}</td>
                                            <td>{new Date(ele.created_at).toDateString()}</td>
                                            <td><NavLink className="action-btn" to="client-details.html" aria-label="View"><span className="icon icon--sm icon-eye"></span></NavLink></td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>}
                        </div>
                    </section>

                    {/* <!-- Quick actions --> */}
                    <section className="card">
                        <div className="card__header"><h2 className="card__title">Quick actions</h2></div>
                        <div className="quick">
                            <NavLink className="quick__item" to="/employee/client-add"><span className="icon icon--lg icon-plus"></span>Add client</NavLink>
                            <NavLink className="quick__item" to="/employee/note-add"><span className="icon icon--lg icon-note"></span>Add note</NavLink>
                            <NavLink className="quick__item" to="/employee/clients"><span className="icon icon--lg icon-building"></span>Manage clients</NavLink>
                            <NavLink className="quick__item" to="/employee/notes"><span className="icon icon--lg icon-user"></span>View notes</NavLink>
                        </div>
                    </section>
                </div>

                {/* <!-- Recent notes --> */}
                <section className="card">
                    <div className="card__header">
                        <h2 className="card__title">Recent notes</h2>
                        {notes.length > 0 && <NavLink className="card__link" to="/employee/notes">View all</NavLink>}
                    </div>

                    {notes.length <= 0 && <div className="h-50 flex justify-center items-center"><h3>No notes found</h3></div>}
                    {notes.length > 0 && notes.map((ele) => (
                        <article className="note" key={ele.id}>
                            <div className="note__top"><span className="note__title">{ele.title}</span><span className={`tag tag--${ele.type}`}>{ele.type}</span></div>
                            <p className="note__body">{ele.description}</p>
                            <div className="note__footer"><span><span className="icon icon--sm icon-building"></span>{ele.client.company_name}</span><span><span className="icon icon--sm icon-calendar"></span>{new Date(ele.created_at).toDateString()}</span></div>
                        </article>
                    ))}
                </section>
            </main>
        );
    }
}

export default Dashboard