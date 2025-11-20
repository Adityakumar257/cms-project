import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import api from '../services/api';

const Pages = () => {
  const [pages, setPages] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [deletingId, setDeletingId] = useState(null);

  useEffect(() => {
    fetchPages();
  }, []);

  const fetchPages = async () => {
    console.log('Fetching pages from API...');  // Debug log
    try {
      const res = await api.get('/pages');
      console.log('API Response for pages:', res.data);  // Debug: Full response
      setPages(res.data.data || res.data || []);  // Handle pagination or array
      setError('');  // Clear error on success
    } catch (err) {
      console.error('Pages fetch error:', err.response || err);  // Full error log
      setError('Failed to load pages: ' + (err.response?.data?.message || err.message));
      setPages([]);  // Empty on error
    } finally {
      setLoading(false);
    }
  };

  const handleDelete = async (id) => {
    if (!window.confirm('Delete this page?')) return;
    setDeletingId(id);
    try {
      await api.delete(`/pages/${id}`);
      setPages(pages.filter(p => p.id !== id));
    } catch (err) {
      setError('Failed to delete page');
      console.error('Delete error:', err);
    } finally {
      setDeletingId(null);
    }
  };

  if (loading) {
    return (
      <div className="container mt-5">
        <div className="text-center">
          <div className="spinner-border" role="status">
            <span className="visually-hidden">Loading pages...</span>
          </div>
          <p className="mt-2">Loading pages...</p>
        </div>
      </div>
    );
  }

  return (
    <div className="container mt-5">
      <div className="d-flex justify-content-between align-items-center mb-4">
        <h2>Pages ({pages.length})</h2>  {/* Count added */}
        <Link to="/pages/create" className="btn btn-primary">Create New Page</Link>
      </div>
      {error && (
        <div className="alert alert-danger">
          {error}
          <button className="btn btn-sm btn-outline-danger ms-2" onClick={fetchPages}>
            Retry
          </button>
        </div>
      )}
      <div className="card shadow-sm">
        <div className="table-responsive">
          <table className="table table-hover">
            <thead className="table-dark">
              <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              {pages.length === 0 ? (
                <tr>
                  <td colSpan="4" className="text-center text-muted py-4">
                    No pages found. <Link to="/pages/create">Create one now!</Link>
                  </td>
                </tr>
              ) : (
                pages.map(page => (
                  <tr key={page.id}>
                    <td>{page.id}</td>
                    <td>{page.title}</td>
                    <td>{new Date(page.created_at).toLocaleDateString()}</td>
                    <td>
                      <Link to={`/pages/${page.id}/edit`} className="btn btn-sm btn-warning me-1">Edit</Link>
                      <button onClick={() => handleDelete(page.id)} className="btn btn-sm btn-danger" disabled={deletingId === page.id}>
                        {deletingId === page.id ? <span className="spinner-border spinner-border-sm"></span> : 'Delete'}
                      </button>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
};

export default Pages;