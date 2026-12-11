import { useEffect, useState } from "react";
import { NavLink } from "react-router";
import { addNewClient } from "../../api/functions";
import { useMyContext } from "../../ContextApi";

export const AddClient = () => {

    useEffect(() => { document.title = "Add client | NexaCRM"; }, []);

    let { loading, setLoading, showLoader, showToast } = useMyContext();

    let [client, setClient] = useState({
        company_name: "Company name",
        company_email: "company123@example.com",
        company_phone: "1234567890",
        website: "https://tailwindcss.com/docs/font-size",
        address: "221B Market Street, New York, United States",
        name: "D K MAkwana",
        designation: "Backend Developer",
        email: "dk123@gmail.com",
        phone: "0987654321",
    });

    const handleInput = ({ name, value }) => {
        setClient((prev) => ({ ...prev, [name]: value }));
    }

    const addClient = async (e) => {
        setLoading(true);
        e.preventDefault();
        await addNewClient(client, showToast);
        setLoading(false);
    }

    return (
        <main className="content">
            <div className="page-header">
                <div>
                    <nav className="breadcrumb" aria-label="Breadcrumb"><NavLink to="/employee/dashboard">Dashboard</NavLink> / <NavLink to="/employee/clients">Clients</NavLink> / <span>Add client</span></nav>
                    <h1 className="page-header__title">Add new client</h1>
                    <p className="page-header__subtitle">Enter the client's details and at least one contact person. Fields marked * are required.</p>
                </div>
            </div>

            <section className="card">
                <form className="card__body" onSubmit={addClient}>
                    <div className="form-grid">

                        {/* <!-- ===== clients table ===== --> */}
                        <h2 className="form-section-title form-grid__full">Client information</h2>

                        <div className="field form-grid__full">
                            <label className="field__label" htmlFor="company_name">Company name <span>*</span></label>
                            <div className="field--icon">
                                <span className="icon icon--sm icon-building"></span>
                                <input className="field__control" id="company_name" name="company_name"
                                    value={client.company_name} onChange={(e) => handleInput(e.target)} type="text" placeholder="Acme Corporation" maxLength="255" required />
                            </div>
                        </div>

                        <div className="field">
                            <label className="field__label" htmlFor="email">Company email <span>*</span></label>
                            <div className="field--icon">
                                <span className="icon icon--sm icon-mail"></span>
                                <input className="field__control" id="email" name="company_email"
                                    value={client.company_email} onChange={(e) => handleInput(e.target)} type="email" placeholder="info@acme.com" maxLength="255" required />
                            </div>
                        </div>

                        <div className="field">
                            <label className="field__label" htmlFor="phone">Company phone</label>
                            <div className="field--icon">
                                <span className="icon icon--sm icon-phone"></span>
                                <input className="field__control" id="phone" name="company_phone"
                                    value={client.company_phone} onChange={(e) => handleInput(e.target)} type="tel" placeholder="+1 555 010 2211" maxLength="20" />
                            </div>
                        </div>

                        <div className="field form-grid__full">
                            <label className="field__label" htmlFor="website">Website</label>
                            <div className="field--icon">
                                <span className="icon icon--sm icon-globe"></span>
                                <input className="field__control" id="website" name="website"
                                    value={client.website} onChange={(e) => handleInput(e.target)} type="url" placeholder="https://www.acme.com" maxLength="255" />
                            </div>
                        </div>

                        <div className="field form-grid__full">
                            <label className="field__label" htmlFor="address">Address</label>
                            <textarea className="field__control" id="address" name="address"
                                value={client.address} onChange={(e) => handleInput(e.target)} rows="3" placeholder="221B Market Street, New York, United States"></textarea>
                        </div>

                        {/* <!-- ===== contacts table: contact #1 (required) ===== --> */}
                        <h2 className="form-section-title form-grid__full">Primary contact person</h2>

                        <div className="field">
                            <label className="field__label" htmlFor="contact_name_1">Contact name <span>*</span></label>
                            <div className="field--icon">
                                <span className="icon icon--sm icon-user"></span>
                                <input className="field__control" id="contact_name_1" name="name"
                                    value={client.name} onChange={(e) => handleInput(e.target)} type="text" placeholder="Daniel Carter" maxLength="255" required />
                            </div>
                        </div>

                        <div className="field">
                            <label className="field__label" htmlFor="contact_designation_1">Designation</label>
                            <input className="field__control" id="contact_designation_1" name="designation"
                                value={client.designation} onChange={(e) => handleInput(e.target)} type="text" placeholder="Procurement Manager" maxLength="255" />
                        </div>

                        <div className="field">
                            <label className="field__label" htmlFor="contact_email_1">Contact email <span>*</span></label>
                            <div className="field--icon">
                                <span className="icon icon--sm icon-mail"></span>
                                <input className="field__control" id="contact_email_1" name="email"
                                    value={client.email} onChange={(e) => handleInput(e.target)} type="email" placeholder="daniel@acme.com" maxLength="255" required />
                            </div>
                        </div>

                        <div className="field">
                            <label className="field__label" htmlFor="contact_phone_1">Contact phone</label>
                            <div className="field--icon">
                                <span className="icon icon--sm icon-phone"></span>
                                <input className="field__control" id="contact_phone_1" name="phone"
                                    value={client.phone} onChange={(e) => handleInput(e.target)} type="tel" placeholder="+1 555 010 2212" maxLength="20" />
                            </div>
                        </div>
                    </div>

                    <div className="form-actions">
                        <a className="button" href="clients.html">Cancel</a>
                        <button className="button button--primary" type="submit">{loading ? showLoader("full", 15, "#ffffff") : <span className="icon icon--sm icon-check"></span>} Save client</button>
                    </div>
                </form>
            </section>
        </main>
    );
}