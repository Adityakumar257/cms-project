import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import api from '../services/api';

const Posts = () => {
  const [posts, setPosts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [deletingId, setDeletingId] = useState(null);

  useEffect(() => {
    fetchPosts();
  }, []);

  const fetchPosts = async () => {
    try {
      const res = await api.get('/posts');
      setPosts(res.data.data || res.data);  // Handle pagination if present
    } catch (err) {
      setError('Failed to load posts');
    } finally {
      setLoading(false);
    }
  };

  const handleDelete = async (id) => {
    if (!window.confirm('Delete this post?')) return;
    setDeletingId(id);
    try {
      await api.delete(`/posts/${id}`);
      setPosts(posts.filter(p => p.id !== id));
    } catch (err) {
      setError('Failed to delete post');
    } finally {
      setDeletingId(null);
    }
  };

  const togglePublish = async (post) => {
    try {
      await api.patch(`/posts/${post.id}/publish`, { published: !post.published });
      setPosts(posts.map(p => p.id === post.id ? { ...p, published: !p.published } : p));
    } catch (err) {
      setError('Failed to toggle publish');
    }
  };

  if (loading) return <div className="container mt-5"><div className="spinner-border mx-auto d-block"></div></div>;

  return (
    <div className="container mt-5">
      <div className="d-flex justify-content-between align-items-center mb-4">
        <h2>Posts</h2>
        <Link to="/posts/create" className="btn btn-primary">Create New Post</Link>
      </div>
      {error && <div className="alert alert-danger">{error}</div>}
      <div className="card shadow-sm">
        <div className="table-responsive">
          <table className="table table-hover">
            <thead className="table-dark">
              <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Published</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              {posts.length === 0 ? (
                <tr><td colSpan="5" className="text-center">No posts found</td></tr>
              ) : (
                posts.map(post => (
                  <tr key={post.id}>
                    <td>{post.id}</td>
                    <td>{post.title}</td>
                    <td>
                      <span className={`badge ${post.published ? 'bg-success' : 'bg-secondary'}`}>
                        {post.published ? 'Yes' : 'No'}
                      </span>
                    </td>
                    <td>{new Date(post.created_at).toLocaleDateString()}</td>
                    <td>
                      <Link to={`/posts/${post.id}/edit`} className="btn btn-sm btn-warning me-1">Edit</Link>
                      <button onClick={() => togglePublish(post)} className="btn btn-sm btn-info me-1">
                        {post.published ? 'Unpublish' : 'Publish'}
                      </button>
                      <button onClick={() => handleDelete(post.id)} className="btn btn-sm btn-danger" disabled={deletingId === post.id}>
                        {deletingId === post.id ? <span className="spinner-border spinner-border-sm"></span> : 'Delete'}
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

export default Posts;