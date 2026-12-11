import { useEffect, useState } from "react";
import { NavLink } from "react-router";
import { deleteOneClient, getClients, getFilteredClients } from "../../api/functions";
import Cookies from "js-cookie";
import { useMyContext } from "../../ContextApi";

const Clients = () => {

    useEffect(() => {
        document.title = "Clients | NexaCRM";
    }, []);

    let { showLoader, showToast } = useMyContext();

    let [clientsLoading, setClientsLoading] = useState(false);
    let [clients, setClients] = useState([]);
    let [pagination, setPagination] = useState();

    let [filter, setFilter] = useState({ search: "", sort: "created_at,desc" });

    useEffect(() => {
        const fetchClients = async () => {
            setClientsLoading(true);
            let data = await getClients(showToast, {paginate: 5});

            if (data && data.message)
                showToast("error", data.message);
            else {
                setClients(data.data);
                setPagination(data.links);
            }
            setClientsLoading(false);

        }

        fetchClients();
    }, []);


    const changePage = async (url) => {
        setClientsLoading(true);
        let res = await fetch(`${url}&search=${filter.search}&sort=${filter.sort}&paginate=5`, {
            method: "GET",
            headers: {
                "Authorization": `Bearer ${Cookies.get("token")}`,
                "Content-Type": "application/json",
                "Accept": "application/json"
            }
        });
        if (res.ok) {
            let my = await res.json();
            setClients(my.data);
            setPagination(my.links);
        }
        setClientsLoading(false);
    }

    const filterClients = async (e) => {
        e.preventDefault();
        let data = await getFilteredClients(filter);

        setClients(data.data);
        setPagination(data.links);
    }

    const deleteClient = async (id) => {
        await deleteOneClient(id, showToast);
        setClients([]);
    }



    return (
        <main className="content">
            <div className="page-header">
                <div>
                    <nav className="breadcrumb" aria-label="Breadcrumb"><NavLink to="/employee/dashboard">Dashboard</NavLink> / <span>Clients</span></nav>
                    <h1 className="page-header__title">Clients</h1>
                    <p className="page-header__subtitle">View, search and manage all your clients.</p>
                </div>
                <div className="page-header__actions">
                    <NavLink className="button button--primary" to="/employee/client-add"><span className="icon icon--sm icon-plus"></span>Add client</NavLink>
                </div>
            </div>

            <section className="card">
                {/* <!-- Search / filter bar (GET request, maps to ?search=&status=&sort= on your API) --> */}
                <form className="filters" onSubmit={filterClients}>
                    <div className="field--icon">
                        <span className="icon icon--sm icon-search"></span>
                        <input className="field__control" type="search" name="search"
                            value={filter.search} onChange={(e) => setFilter((prev) => ({ ...prev, ["search"]: e.target.value }))} placeholder="Search by name, email or company" />
                    </div>
                    <select className="field__control field__control--select" name="sort" aria-label="Sort clients" defaultValue={filter.sort}
                        onChange={(e) => (setFilter((prev) => ({ ...prev, ["sort"]: e.target.value })))}>
                        <option value="created_at,desc">Newest first</option>
                        <option value="created_at,asc">Oldest first</option>
                        <option value="company_name,asc">Company (A-Z)</option>
                    </select>
                    <button className="button" type="submit">Apply</button>
                </form>

                {clientsLoading && showLoader(100, 40)}

                {!clientsLoading && clients.length <= 0 && <div className="flex justify-center items-center h-100">
                    <h3 className="text-xl">No Clients found</h3>
                </div>}

                {!clientsLoading && clients.length > 0 &&
                    <>
                        <div className="table-wrap">
                            {!clientsLoading && <table className="table">
                                <thead>
                                    <tr><th>Client</th><th>Email</th><th>Phone</th><th>Notes</th><th>Actions</th></tr>
                                </thead>
                                <tbody>
                                    {clients.map((ele) => (
                                        <tr key={ele.id}>
                                            <td>
                                                <div className="cell-person">
                                                    <span className="avatar">{(ele.company_name).substring(0, 2)}</span>
                                                    <div>
                                                        <p className="cell-person__name">{ele.company_name}</p>
                                                        <a href={ele.website} target="_blank" className="cell-person__sub">{ele.website}</a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{ele.email}</td><td>{ele.phone}</td>
                                            <td>{ele.notes_count}</td>
                                            <td><div className="row-actions">
                                                <NavLink className="action-btn" to={`/employee/client-details/${ele.id}`} aria-label="View client"><span className="icon icon--sm icon-eye"></span></NavLink>
                                                <NavLink className="action-btn" to="/employee/note-add" aria-label="Add note"><span className="icon icon--sm icon-note"></span></NavLink>
                                                <button className="action-btn action-btn--danger" onClick={() => deleteClient(ele.id)}><span className="icon icon--sm icon-trash"></span></button>
                                            </div></td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>}
                        </div>

                        <nav className="pagination" aria-label="Pagination">
                            <span>Showing {clients.length} clients</span>
                            <div className="pagination__pages">
                                {pagination && pagination.map((ele) => (
                                    <button className="pagination__page" aria-current={`${(ele.active) && "page"}`} disabled={!(ele.url)} onClick={() => changePage(ele.url)} key={ele.label}>{(ele.label).replace("&laquo;", "<").replace("&raquo;", ">")}</button>
                                ))}
                            </div>
                        </nav>
                    </>}
            </section>
        </main>
    );
}

export default Clients;