import { useEffect, useState } from "react";
import { getClients, addNewNote } from "../../api/functions";
import { useMyContext } from "../../ContextApi";

export const AddNote = () => {
    let { loading, setLoading, showLoader, showToast } = useMyContext();

    let [clients, setClients] = useState([]);
    let [note, setNote] = useState({
        client_id: "",
        title: "",
        description: "",
        type: ""
    });

    useEffect(() => {
        document.title = "Add note | NexaCRM";
    }, []);

    useEffect(() => {
        const fetchClients = async () => {
            let data = await getClients(showToast, {});
            setClients(data);
        }

        if (clients.length <= 0) fetchClients();
    }, []);

    const handleInput = ({ name, value }) => {
        setNote((prev) => ({ ...prev, [name]: value }));
    }

    const addNote = async (e) => {
        setLoading(true);
        e.preventDefault();
        await addNewNote(note, showToast);
        setLoading(false);
    }


    return (
        <main className="content">
            <div className="page-header">
                <div>
                    <nav className="breadcrumb" aria-label="Breadcrumb"><a href="dashboard.html">Dashboard</a> / <a href="notes.html">Notes</a> / <span>Add note</span></nav>
                    <h1 className="page-header__title">Add new note</h1>
                    <p className="page-header__subtitle">Write a note and assign it to a client. Fields marked * are required.</p>
                </div>
            </div>

            <section className="card">
                <form className="card__body" onSubmit={addNote}>
                    <div className="form-grid">

                        <h2 className="form-section-title form-grid__full">Note details</h2>

                        {/* <!-- client_id --> */}
                        <div className="field form-grid__full">
                            <label className="field__label" htmlFor="client_id">Client <span>*</span></label>
                            <div className="field--icon">
                                <span className="icon icon--sm icon-building"></span>
                                <select className="field__control" id="client_id" name="client_id" defaultValue={note.client_id} onChange={(e) => handleInput(e.target)} required>
                                    <option value="">Select the client for this note</option>
                                    {clients && clients.map((ele) => (
                                        <option key={ele.id} value={ele.id}>#{ele.id}&emsp; {ele.company_name}&emsp;--&emsp;({ele.email})</option>
                                    ))}
                                </select>
                            </div>
                        </div>

                        {/* <!-- title --> */}
                        <div className="field">
                            <label className="field__label" htmlFor="title">Title <span>*</span></label>
                            <div className="field--icon">
                                <span className="icon icon--sm icon-note"></span>
                                <input className="field__control" id="title" name="title" value={note.title} onChange={(e) => handleInput(e.target)} type="text" placeholder="e.g. Pricing discussion" maxLength="255" required />
                            </div>
                        </div>

                        {/* <!-- type --> */}
                        <div className="field">
                            <label className="field__label" htmlFor="type">Type <span>*</span></label>
                            <select className="field__control" id="type" name="type" defaultValue={note.type} onChange={(e) => handleInput(e.target)} required>
                                <option value="" disabled>Select type</option>
                                <option value="Call">Call</option>
                                <option value="Meeting">Meeting</option>
                                <option value="Email">Email</option>
                                <option value="Task">Task</option>
                                <option value="General">General</option>
                            </select>
                        </div>

                        {/* <!-- description --> */}
                        <div className="field form-grid__full">
                            <label className="field__label" htmlFor="description">Description <span>*</span></label>
                            <textarea className="field__control" id="description" name="description" value={note.description} onChange={(e) => handleInput(e.target)} rows="6" placeholder="Write the details of this note..." required></textarea>
                        </div>
                    </div>

                    <div className="form-actions">
                        <a className="button" href="notes.html">Cancel</a>
                        <button className="button button--primary" type="submit">{loading ? showLoader("full", 15, "#ffffff") : <span className="icon icon--sm icon-check"></span>} Save note</button>
                    </div>
                </form>
            </section>
        </main>
    );
}