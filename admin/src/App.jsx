import React from 'react';
import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import { AuthProvider } from './context/AuthContext';

import Login from './pages/Login';
import Dashboard from './pages/Dashboard';

import Posts from './pages/Posts';
import PostCreate from './pages/PostCreate';
import PostEdit from './pages/PostEdit';

import PageList from './pages/Pages';      // ⭐ ADD THIS
import PageCreate from './pages/PageCreate';
import PageEdit from './pages/PageEdit';

import MediaManager from './pages/MediaManager';
import ProtectedRoute from './components/ProtectedRoute';

import './App.css';

function App() {
  return (
    <AuthProvider>
      <Router>
        <Routes>
          {/* Public Login Route */}
          <Route path="/login" element={<Login />} />

          {/* Protected Dashboard */}
          <Route
            path="/"
            element={
              <ProtectedRoute>
                <Dashboard />
              </ProtectedRoute>
            }
          />

          {/* ⭐ POSTS ROUTES */}
          <Route
            path="/posts"
            element={
              <ProtectedRoute>
                <Posts />
              </ProtectedRoute>
            }
          />
          <Route
            path="/posts/create"
            element={
              <ProtectedRoute>
                <PostCreate />
              </ProtectedRoute>
            }
          />
          <Route
            path="/posts/:id/edit"
            element={
              <ProtectedRoute>
                <PostEdit />
              </ProtectedRoute>
            }
          />

          {/* ⭐ PAGES ROUTES (FIXED) */}
          <Route
            path="/pages"
            element={
              <ProtectedRoute>
                <PageList />
              </ProtectedRoute>
            }
          />

          <Route
            path="/pages/create"
            element={
              <ProtectedRoute>
                <PageCreate />
              </ProtectedRoute>
            }
          />

          <Route
            path="/pages/:id/edit"
            element={
              <ProtectedRoute>
                <PageEdit />
              </ProtectedRoute>
            }
          />

          {/* ⭐ MEDIA ROUTE */}
          <Route
            path="/media"
            element={
              <ProtectedRoute>
                <MediaManager />
              </ProtectedRoute>
            }
          />
        </Routes>
      </Router>
    </AuthProvider>
  );
}

export default App;
