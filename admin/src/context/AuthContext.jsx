import React, { createContext, useContext, useState, useEffect } from 'react';
import axios from 'axios';

const AuthContext = createContext();

export const useAuth = () => {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth must be used within an AuthProvider');
  }
  return context;
};

export const AuthProvider = ({ children }) => {
  const [user, setUser] = useState(null);
  const [token, setToken] = useState(localStorage.getItem('token') || null);
  const [loading, setLoading] = useState(true);

  // API base URL
  const API_URL = 'http://localhost:8000/api';

  // Axios instance for API calls (token-based auth)
  const api = axios.create({
    baseURL: API_URL,
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    },
  });

  // Add Bearer token to every request if available
  api.interceptors.request.use((config) => {
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  });

  // Response interceptor for 401 (token expire)
  api.interceptors.response.use(
    (response) => response,
    (error) => {
      if (error.response?.status === 401) {
        setToken(null);
        localStorage.removeItem('token');
        setUser(null);
        window.location.href = '/login';
      }
      return Promise.reject(error);
    }
  );

  // Logout
  const logout = async () => {
    try {
      await api.post('/logout');
    } catch (err) {
      console.error('Logout error:', err);
    } finally {
      setUser(null);
      setToken(null);
      localStorage.removeItem('token');
      window.location.href = '/login';
    }
  };

  // Check auth on load
  useEffect(() => {
    const checkAuth = async () => {
      if (token) {
        try {
          const response = await api.get('/user');
          setUser(response.data.user);
        } catch (err) {
          if (err.response?.status === 401) {
            setToken(null);
            localStorage.removeItem('token');
          }
          console.error('Auth check failed:', err);
        }
      }
      setLoading(false);
    };
    checkAuth();
  }, [token]);

  // Login (No CSRF – direct token)
  const login = async (email, password) => {
    try {
      console.log('Attempting login with email:', email);
      const response = await api.post('/login', { email, password });
      const newToken = response.data.token;
      setToken(newToken);
      localStorage.setItem('token', newToken);
      setUser(response.data.user);
      console.log('Login successful:', response.data);
      return response.data;
    } catch (err) {
      console.error('Login error details:', err.response || err);
      let errorMessage = 'Login failed!';
      if (err.response?.status === 422) {
        errorMessage = err.response.data.message || 'Invalid email or password!';
      } else if (err.response?.status === 419) {
        errorMessage = 'CSRF error – backend config check karo (api routes par CSRF middleware remove karo).';
      } else if (err.response?.data?.message) {
        errorMessage = err.response.data.message;
      } else if (err.code === 'ERR_NETWORK') {
        errorMessage = 'Server off hai – php artisan serve chala.';
      }
      throw new Error(errorMessage);
    }
  };

  // Register (similar)
  const register = async (userData) => {
    try {
      const response = await api.post('/register', userData);
      const newToken = response.data.token;
      setToken(newToken);
      localStorage.setItem('token', newToken);
      setUser(response.data.user);
      return response.data;
    } catch (err) {
      let errorMessage = 'Registration failed!';
      if (err.response?.status === 422) {
        errorMessage = err.response.data.message || 'Check inputs.';
      } else if (err.response?.data?.message) {
        errorMessage = err.response.data.message;
      }
      throw new Error(errorMessage);
    }
  };

  const value = {
    user,
    token,
    loading,
    login,
    logout,
    register,
    setUser,
  };

  return (
    <AuthContext.Provider value={value}>
      {children}
    </AuthContext.Provider>
  );
};

export default AuthProvider;  // Export default add kiya (agar kahin use kar rahe ho)