import { useEffect, useState } from "react";
import { NavLink } from "react-router";
import { deleteOneNote, getClients, getFilteredNotes, getNotes } from "../../api/functions";
import { useMyContext } from "../../ContextApi";
import Cookies from "js-cookie";

export const Notes = () => {
    let { loading, showLoader, showToast } = useMyContext();

    let [clients, setClients] = useState([]);
    let [notes, setNotes] = useState([]);
    let [notesLoading, setNotesLoading] = useState(false);
    let [pagination, setPagination] = useState();

    let [filter, setFilter] = useState({ search: "", client_id: "", type: "" });


    useEffect(() => {
        document.title = "Notes | NexaCRM";
    }, []);

    useEffect(() => {
        const fetchClients = async () => {
            let data = await getClients(showToast, {});
            setClients(data);
        }

        if (clients.length <= 0) fetchClients();
    }, []);

    useEffect(() => {
        const fetchNotes = async () => {
            setNotesLoading(true);
            let data = await getNotes(showToast, { paginate: 5 });
            setNotes(data.data);
            setPagination(data.links);

            setNotesLoading(false);
        }

        if (notes.length <= 0) fetchNotes();
    }, []);

    const changePage = async (url) => {
        setNotesLoading(true);
        let res = await fetch(`${url}&search=${filter.search}&client_id=${filter.client_id}&type=${filter.type}&paginate=5`, {
            method: "GET",
            headers: {
                "Authorization": `Bearer ${Cookies.get("token")}`,
                "Content-Type": "application/json",
                "Accept": "application/json"
            }
        });
        if (res.ok) {
            let my = await res.json();
            setNotes(my.data);
            setPagination(my.links);
        }
        setNotesLoading(false);
    }


    const filterNotes = async (e) => {
        setNotesLoading(true);
        e.preventDefault();
        let data = await getFilteredNotes(filter, showToast);
        console.log(data);

        if (data) {
            setNotes(data.data);
            setPagination(data.links);
        }
        setNotesLoading(false);
    }


    const deleteNote = async (id) => {
        await deleteOneNote(id, showToast);
        setNotes([]);
    }




    if (loading) return showLoader(100, 70);
    else {
        return (
            <main className="content">
                <div className="page-header">
                    <div>
                        <nav className="breadcrumb" aria-label="Breadcrumb"><NavLink to="/employee/dashboard">Dashboard</NavLink> / <span>Notes</span></nav>
                        <h1 className="page-header__title">Notes</h1>
                        <p className="page-header__subtitle">Add notes and assign them to any of your clients.</p>
                    </div>
                </div>

                <div className="grid">

                    {/* <!-- Notes list --> */}
                    <section className="card">
                        <form className="filters" onSubmit={filterNotes}>
                            <div className="field--icon">
                                <span className="icon icon--sm icon-search"></span>
                                <input className="field__control" type="search" name="search"
                                    value={filter.search} onChange={(e) => setFilter((prev) => ({ ...prev, ["search"]: e.target.value }))} placeholder="Search notes" />
                            </div>
                            <select className="field__control field__control--select" name="client_id"
                                defaultValue={filter.client_id} onChange={(e) => setFilter((prev) => ({ ...prev, ["client_id"]: e.target.value }))} aria-label="Filter by client">
                                <option value="">All clients</option>
                                {clients && clients.map((ele) => (
                                    <option key={ele.id} value={ele.id}>{ele.company_name}</option>
                                ))}
                            </select>
                            <select className="field__control field__control--select" name="type"
                                defaultValue={filter.type} onChange={(e) => setFilter((prev) => ({ ...prev, ["type"]: e.target.value }))} aria-label="Filter by type">
                                <option value="">All types</option>
                                <option value="General">General</option>
                                <option value="Call">Call</option>
                                <option value="Meeting">Meeting</option>
                                <option value="Email">Email</option>
                                <option value="Task">Task</option>
                            </select>
                            <button className="button" type="submit">Apply</button>
                        </form>

                        {notesLoading && showLoader(100, 40)}

                        {!notesLoading && notes.length > 0 && <>
                            {notes.map((ele) => (
                                <article className="note" key={ele.id}>
                                    <div className="note__top"><span className="note__title">{ele.title}</span><span className={`tag tag--${ele.type}`}>{ele.type}</span></div>
                                    <p className="note__body">{ele.description}</p>
                                    <div className="note__footer">
                                        <span><span className="icon icon--sm icon-building"></span><a href="client-details.html">{ele.client.company_name}</a></span>
                                        <span><span className="icon icon--sm icon-calendar"></span>{new Date(ele.created_at).toDateString()}</span>
                                        <div className="row-actions">
                                            <a className="action-btn" href="#" aria-label="Edit note"><span className="icon icon--sm icon-pencil"></span></a>
                                            <button className="action-btn action-btn--danger" onClick={() => deleteNote(ele.id)}><span className="icon icon--sm icon-trash"></span></button>
                                        </div>
                                    </div>
                                </article>
                            ))}


                            <nav className="pagination" aria-label="Pagination">
                                <span>Showing {notes.length} notes</span>
                                <div className="pagination__pages">
                                    {pagination && pagination.map((ele) => (
                                        <button className="pagination__page" aria-current={`${(ele.active) && "page"}`} disabled={!(ele.url)} onClick={() => changePage(ele.url)} key={ele.label}>{(ele.label).replace("&laquo;", "<").replace("&raquo;", ">")}</button>
                                    ))}
                                </div>
                            </nav>
                        </>}

                        {notes.length <= 0 && <div className="h-50 flex justify-center items-center"><h3>No notes found</h3></div>}
                    </section>
                </div>
            </main>
        );
    }
}