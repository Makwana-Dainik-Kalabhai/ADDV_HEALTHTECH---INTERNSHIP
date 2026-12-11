import './App.css'
import { ContextProvider } from './ContextApi';
import EmpDashboard from './pages/employee/Dashboard';
import EmpClients from './pages/employee/Clients';
import { Login } from './pages/Login'
import { createBrowserRouter, RouterProvider } from "react-router";
import { Bounce, ToastContainer } from 'react-toastify';
import EmpLayout from './pages/employee/Layout';
import { AddClient } from './pages/employee/AddClient';
import { ClientDetails } from './pages/employee/ClientDetails';
import { Notes } from './pages/employee/Notes';
import { StrictMode } from 'react';
import { AddNote } from './pages/employee/AddNote';

function App() {

  let router = createBrowserRouter([
    {
      path: "/",
      element: <Login />,
    },
    {
      path: "/employee",
      element: <EmpLayout />,
      children: [
        {
          path: "/employee/dashboard",
          element: <EmpDashboard />
        },
        {
          path: "/employee/clients",
          element: <EmpClients />
        },
        {
          path: "/employee/notes",
          element: <Notes />
        },
        {
          path: "/employee/client-add",
          element: <AddClient />
        },
        {
          path: "/employee/note-add",
          element: <AddNote />
        },
        {
          path: "/employee/client-details/:id",
          element: <ClientDetails />
        }
      ]
    }
  ]);

  return (
    <StrictMode>
      <ContextProvider>
        <RouterProvider router={router} />
        <ToastContainer
          position="top-right"
          autoClose={5000}
          hideProgressBar={false}
          newestOnTop={false}
          closeOnClick={false}
          rtl={false}
          pauseOnFocusLoss
          draggable
          pauseOnHover
          theme="light"
          transition={Bounce} />
      </ContextProvider>
    </StrictMode>
  )
}

export default App
