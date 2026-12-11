import { useEffect, useState } from "react";
import { useParams } from "react-router";
import { getOneClient, addNewNote, deleteOneClient } from "../../api/functions";
import { useMyContext } from "../../ContextApi";
import { NavLink } from "react-router";

export const ClientDetails = () => {

    let { id } = useParams();
    let { loading, setLoading, showLoader, showToast } = useMyContext();

    let [client, setClient] = useState("");
    let [note, setNote] = useState({
        client_id: id,
        title: "",
        description: "",
        type: "Call"
    });
    let [noteLoading, setNoteLoading] = useState(false);

    useEffect(() => {
        let fetchClient = async () => {
            setLoading(true);
            let data = await getOneClient(id);
            document.title = `${data.company_name} | NexaCRM`;
            setClient(data);
            setLoading(false);
        }
        !client && fetchClient();
    }, [client]);

    const handleInput = ({ name, value }) => {
        setNote((prev) => ({ ...prev, [name]: value }));
    }

    const addNote = async (e) => {
        e.preventDefault();
        setNoteLoading(true);
        await addNewNote(note, showToast);

        setNote({ client_id: id, title: "", description: "", type: "Call" });
        setClient("");
        setNoteLoading(false);
    }

    const deleteClient = async () => {
        await deleteOneClient(id, showToast);

        setTimeout(() => {
            window.location.href = "/employee/clients";
        }, 1000);
    }


    if (loading || !client) return showLoader(100, 70);

    else {
        return (
            <main className="content">
                <div className="page-header">
                    <div>
                        <nav className="breadcrumb" aria-label="Breadcrumb"><NavLink to="/employee/dashboard">Dashboard</NavLink> / <NavLink to="/employee/clients">Clients</NavLink> / <span>{client.company_name}</span></nav>
                        <h1 className="page-header__title">{client.company_name}</h1>
                        <p className="page-header__subtitle">Client since {new Date(client.created_at).toDateString()}</p>
                    </div>
                    <div className="page-header__actions">
                        <button className="button button--danger" onClick={deleteClient}><span className="icon icon--sm icon-trash"></span>Delete</button>
                    </div>
                </div>

                <div className="grid" style={{ gridTemplateColumns: "minmax(0,1fr)" }}>
                    <div className="grid grid--split">

                        {/* <!-- LEFT: profile + contacts --> */}
                        <div className="grid">
                            <section className="card">
                                <div className="profile">
                                    <span className="avatar avatar--lg">{(client.company_name).substring(0, 2)}</span>
                                    <h2 className="profile__name">{(client.company_name)}</h2>
                                    <p className="profile__sub">{client.email}</p>
                                </div>
                                <div className="card__body">
                                    <div className="detail"><span className="icon icon-globe"></span><div><p className="detail__label">Website</p><a href={client.website}>{client.website}</a></div></div>
                                    <div className="detail"><span className="icon icon-pin"></span><div><p className="detail__label">Address</p>{client.address}</div></div>
                                    <div className="detail"><span className="icon icon-calendar"></span><div><p className="detail__label">Added on</p> {new Date(client.created_at).toDateString()}</div></div>
                                </div>
                            </section>

                            <section className="card">
                                <div className="card__header"><h2 className="card__title">Contacts</h2></div>
                                <div className="list">
                                    {client.contacts && (client.contacts).map((ele) => (
                                        <div className="list__item" key={ele.id}>
                                            <span className="avatar avatar--sm">{(ele.name).substring(0, 2)}</span>
                                            <div><p className="list__title">{ele.name}</p><p className="list__text">{ele.designation}</p><p className="list__text">{ele.email}</p></div>
                                        </div>
                                    ))}
                                </div>
                            </section>
                        </div>

                        {/* <!-- RIGHT: add note + notes timeline --> */}
                        <div className="grid">
                            <section className="card" id="add-note">
                                <div className="card__header"><h2 className="card__title">Add a note for this client</h2></div>
                                <form className="card__body" onSubmit={addNote}>
                                    <div className="form-grid">
                                        <div className="field">
                                            <label className="field__label" htmlFor="title">Title <span>*</span></label>
                                            <input className="field__control" id="title" name="title" value={note.title} onChange={(e) => handleInput(e.target)} type="text" placeholder="e.g. Follow-up call" required />
                                        </div>
                                        <div className="field">
                                            <label className="field__label" htmlFor="type">Type</label>
                                            <select className="field__control" id="type" name="type" defaultValue={note.type} onChange={(e) => handleInput(e.target)}>
                                                <option value="Call">Call</option>
                                                <option value="Meeting">Meeting</option>
                                                <option value="Email">Email</option>
                                                <option value="Task">Task</option>
                                                <option value="General">General</option>
                                            </select>
                                        </div>
                                        <div className="field form-grid__full">
                                            <label className="field__label" htmlFor="body">Note <span>*</span></label>
                                            <textarea className="field__control" id="body" name="description" value={note.description} onChange={(e) => handleInput(e.target)} placeholder="Write your note here..." required></textarea>
                                        </div>
                                    </div>
                                    <div className="form-actions">
                                        <button className="button button--primary" type="submit">{(noteLoading) ? showLoader("full", 15, "#fff") : <span className="icon icon--sm icon-plus"></span>} Save note</button>
                                    </div>
                                </form>
                            </section>

                            <section className="card">
                                <div className="card__header"><h2 className="card__title">Notes ({client.notes.length})</h2></div>

                                {client.notes && (client.notes).map((ele) => (
                                    <article className="note" key={ele.id}>
                                        <div className="note__top"><span className="note__title">{ele.title}</span><span className={`tag tag--${ele.type}`}>{ele.type}</span></div>
                                        <p className="note__body">{ele.description}</p>
                                        <div className="note__footer">
                                            <span>
                                                <span className="icon icon--sm icon-user"></span>
                                                {client.company_name}
                                            </span>
                                            <span>
                                                <span className="icon icon--sm icon-calendar"></span>
                                                {new Date(ele.created_at).toDateString()}
                                            </span>
                                        </div>
                                    </article>
                                ))}
                            </section>
                        </div>
                    </div>
                </div>
            </main>
        );
    }
}