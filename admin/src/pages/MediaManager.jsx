import React, { useState } from 'react';
import api from '../services/api';

const MediaManager = () => {
  const [file, setFile] = useState(null);
  const [medias, setMedias] = useState([]);  // Assume list from API; for now, add on upload
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  const handleUpload = async (e) => {
    e.preventDefault();
    if (!file) return;
    setLoading(true);
    setError('');

    try {
      const formData = new FormData();
      formData.append('file', file);
      const res = await api.post('/media/upload', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
      const newMedia = { url: res.data.url, name: file.name };
      setMedias([...medias, newMedia]);
      setFile(null);
    } catch (err) {
      setError(err.response?.data?.message || 'Upload failed');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="container mt-5">
      <h2>Media Manager</h2>
      {error && <div className="alert alert-danger">{error}</div>}
      <div className="card shadow-sm mb-4">
        <div className="card-header bg-info text-white">
          <h5>Upload New Media</h5>
        </div>
        <div className="card-body">
          <form onSubmit={handleUpload}>
            <div className="mb-3">
              <label className="form-label">Select File</label>
              <input
                type="file"
                onChange={(e) => setFile(e.target.files[0])}
                className="form-control"
                accept="image/*"
                disabled={loading}
              />
            </div>
            <button type="submit" className="btn btn-success" disabled={!file || loading}>
              {loading ? 'Uploading...' : 'Upload'}
            </button>
          </form>
        </div>
      </div>
      <div className="card shadow-sm">
        <div className="card-header bg-secondary text-white">
          <h5>Uploaded Media</h5>
        </div>
        <div className="card-body">
          {medias.length === 0 ? (
            <p className="text-center text-muted">No media uploaded yet.</p>
          ) : (
            <div className="row">
              {medias.map((media, index) => (
                <div key={index} className="col-md-3 mb-3">
                  <div className="card">
                    <img src={media.url} alt={media.name} className="card-img-top" style={{ height: '200px', objectFit: 'cover' }} />
                    <div className="card-body text-center">
                      <p className="card-text small">{media.name}</p>
                      <a href={media.url} target="_blank" rel="noopener noreferrer" className="btn btn-sm btn-outline-primary">View</a>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    </div>
  );
};

export default MediaManager;