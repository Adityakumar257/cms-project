import React from 'react';
import { useAuth } from '../context/AuthContext';
import { Link } from 'react-router-dom';

const Dashboard = () => {
  const { user, logout } = useAuth();

  const handleLogout = () => {
    if (window.confirm('Are you sure you want to logout?')) {
      logout();
    }
  };

  return (
    <div className="container mt-5">
      <div className="text-center mb-4">
        <h1 className="display-4">Dashboard</h1>
        <p className="lead">Welcome, <strong>{user?.name}</strong> ({user?.role || 'User'})</p>
      </div>

      <div className="row justify-content-center">
        <div className="col-md-3 mb-3">
          <Link to="/posts" className="btn btn-primary btn-lg btn-block shadow-sm">
            <i className="fas fa-edit me-2"></i>Posts
          </Link>
        </div>
        <div className="col-md-3 mb-3">
          <Link to="/pages" className="btn btn-success btn-lg btn-block shadow-sm">
            <i className="fas fa-file-alt me-2"></i>Pages
          </Link>
        </div>
        <div className="col-md-3 mb-3">
          <Link to="/media" className="btn btn-warning btn-lg btn-block shadow-sm">
            <i className="fas fa-images me-2"></i>Media
          </Link>
        </div>
        <div className="col-md-3 mb-3">
          <button onClick={handleLogout} className="btn btn-danger btn-lg btn-block shadow-sm">
            <i className="fas fa-sign-out-alt me-2"></i>Logout
          </button>
        </div>
      </div>
    </div>
  );
};

export default Dashboard;