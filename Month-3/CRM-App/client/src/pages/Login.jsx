import { useEffect, useState } from "react";
import "../assets/css/login.css";
import { useMyContext } from "../ContextApi";
import Cookies from "js-cookie";
import { useNavigate } from "react-router";

export const Login = () => {
    let navigate = useNavigate();
    let { user, loading, setLoading, showLoader, showToast } = useMyContext();

    useEffect(() => {
        if (Cookies.get("token"))
            console.log(user);
        if (user && user.role == "employee") return navigate("/employee/dashboard");
    }, []);

    let [myUser, setUser] = useState({
        email: "", password: ""
    });

    const login = async (e) => {
        setLoading(true);
        e.preventDefault();

        let res = await fetch(`${import.meta.env.VITE_BACKEND_URL}/api/login`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify(myUser)
        });
        let myRes = await res.json();

        if (res.ok) {

            // Expires in 2 days
            Cookies.set("token", myRes.token, { expires: 2, path: '/' });
            showToast("success", myRes.message);

            if (myRes.user.role == "employee") {
                setTimeout(() => {
                    window.location.href = "/employee/dashboard";
                }, 1000);
            }
        }
        else showToast("error", myRes.message);

        res && setLoading(false);
    }

    return (
        <main className="login-page">

            {/* <!-- ============ LEFT: brand panel (desktop only) ============ --> */}
            <section className="brand-panel" aria-hidden="true">
                <div className="brand-panel__grid"></div>
                <div className="blob blob--one"></div>
                <div className="blob blob--two"></div>
                <div className="blob blob--three"></div>

                <div className="brand-panel__top logo">
                    <div className="logo__icon">
                        <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m10-6.13a4 4 0 11-8 0 4 4 0 018 0zm6 2a3 3 0 11-6 0m-12 0a3 3 0 106 0" />
                        </svg>
                    </div>
                    <span className="logo__text">NexaCRM</span>
                </div>

                <div className="brand-panel__content">
                    <span className="badge">
                        <span className="badge__dot"></span>
                        Customer Relationship Management
                    </span>

                    <h1 className="brand-panel__title">
                        Build stronger relationships,<br />
                        <span>close more deals.</span>
                    </h1>

                    <p className="brand-panel__text">
                        Manage clients, contacts and notes in one secure place. Stay organised,
                        collaborate with your team and never miss a follow-up.
                    </p>

                    <ul className="feature-list">
                        <li className="feature-list__item">
                            <span className="feature-list__check">
                                <svg fill="none" stroke="currentColor" strokeWidth="3" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" /></svg>
                            </span>
                            Centralised clients and contacts
                        </li>
                        <li className="feature-list__item">
                            <span className="feature-list__check">
                                <svg fill="none" stroke="currentColor" strokeWidth="3" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" /></svg>
                            </span>
                            Private notes with role-based access
                        </li>
                        <li className="feature-list__item">
                            <span className="feature-list__check">
                                <svg fill="none" stroke="currentColor" strokeWidth="3" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" /></svg>
                            </span>
                            Fast, secure and always available
                        </li>
                    </ul>
                </div>

                <div className="brand-panel__stats">
                    <div className="stat-card">
                        <p className="stat-card__value">12k+</p>
                        <p className="stat-card__label">Clients managed</p>
                    </div>
                    <div className="stat-card">
                        <p className="stat-card__value">98%</p>
                        <p className="stat-card__label">Team satisfaction</p>
                    </div>
                    <div className="stat-card">
                        <p className="stat-card__value">24/7</p>
                        <p className="stat-card__label">Secure access</p>
                    </div>
                </div>
            </section>

            {/* <!-- ============ RIGHT: login form ============ --> */}
            <section className="form-panel">
                <div className="form-panel__blob form-panel__blob--top"></div>
                <div className="form-panel__blob form-panel__blob--bottom"></div>

                <div className="form-wrapper">

                    {/* <!-- logo shown on mobile / tablet --> */}
                    <div className="mobile-logo logo">
                        <div className="logo__icon">
                            <svg fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m10-6.13a4 4 0 11-8 0 4 4 0 018 0zm6 2a3 3 0 11-6 0m-12 0a3 3 0 106 0" />
                            </svg>
                        </div>
                        <span className="logo__text">NexaCRM</span>
                    </div>

                    <div className="login-card">
                        <header className="login-card__header">
                            <h2 className="login-card__title">Welcome back 👋</h2>
                            <p className="login-card__subtitle">Sign in to continue to your CRM dashboard.</p>
                        </header>

                        <form className="login-form" onSubmit={login}>

                            {/* <!-- Email --> */}
                            <div className="form-group">
                                <label className="form-label" htmlFor="email">Email address</label>
                                <div className="input-wrapper">
                                    <svg className="input-wrapper__icon" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <input
                                        className="form-input"
                                        id="email"
                                        name="email"
                                        type="email"
                                        value={myUser.email}
                                        onChange={(e) => setUser((prev) => ({ ...prev, ["email"]: e.target.value }))}
                                        placeholder="you@company.com"
                                        autoComplete="email"
                                        required
                                    />
                                </div>
                            </div>

                            {/* <!-- Password --> */}
                            <div className="form-group">
                                <div className="form-group__label-row">
                                    <label className="form-label" htmlFor="password">Password</label>
                                    <a className="form-link" href="#">Forgot password?</a>
                                </div>
                                <div className="input-wrapper">
                                    <svg className="input-wrapper__icon" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                    <input
                                        className="form-input"
                                        id="password"
                                        name="password"
                                        type="password"
                                        value={myUser.password}
                                        onChange={(e) => setUser((prev) => ({ ...prev, ["password"]: e.target.value }))}
                                        placeholder="Enter your password"
                                        autoComplete="current-password"
                                        minLength="8"
                                        required
                                    />
                                </div>
                            </div>

                            {/* <!-- Remember me --> */}
                            <label className="checkbox">
                                <input className="checkbox__input" type="checkbox" name="remember" />
                                Keep me signed in
                            </label>

                            {/* <!-- Submit --> */}
                            <button className="btn" type="submit">Sign in
                                {loading ? showLoader("full", 20, "#ffffff") :
                                    <svg className="btn__icon" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>}
                            </button>
                        </form>

                        <p className="login-card__footer">Protected by secure token authentication.</p>
                    </div>

                    <p className="page-footer">&copy; 2026 NexaCRM. All rights reserved.</p>
                </div>
            </section>

        </main>
    );
}