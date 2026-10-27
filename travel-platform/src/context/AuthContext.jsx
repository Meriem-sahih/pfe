import { createContext, useContext, useEffect, useState } from "react";
import { api } from "../utils/api";
/* eslint-disable react-refresh/only-export-components */
const AuthContext = createContext(null);

export function AuthProvider({ children }) {
 const [user, setUser] = useState(null);
const [loading, setLoading] = useState(() =>
  Boolean(localStorage.getItem("travel_token"))
);

useEffect(() => {
  const token = localStorage.getItem("travel_token");

  if (!token) return;

  let cancelled = false;

  api("/me", { token })
    .then((currentUser) => {
      if (!cancelled) setUser(currentUser);
    })
    .catch((error) => {
      if (error.status === 401 || error.status === 419) {
        localStorage.removeItem("travel_token");
      }
    })
    .finally(() => {
      if (!cancelled) setLoading(false);
    });

  return () => {
    cancelled = true;
  };
}, []);

  async function login(credentials) {
    const data = await api("/login", {
      method: "POST",
      body: credentials,
    });

    localStorage.setItem("travel_token", data.token);
    setUser(data.user);
    return data.user;
  }

  async function register(formData) {
    const data = await api("/register", {
      method: "POST",
      body: formData,
    });

    localStorage.setItem("travel_token", data.token);
    setUser(data.user);
    return data.user;
  }

  async function logout() {
    const token = localStorage.getItem("travel_token");

    try {
      if (token) {
        await api("/logout", { method: "POST", token });
      }
    } finally {
      localStorage.removeItem("travel_token");
      setUser(null);
    }
  }

  return (
    <AuthContext.Provider value={{ user, loading, login, register, logout }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  return useContext(AuthContext);
}