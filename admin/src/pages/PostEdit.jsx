import React, { useEffect, useState, useRef } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import api from '../services/api';
import { Editor } from '@tinymce/tinymce-react';

const PostEdit = () => {
  const { id } = useParams();
  const navigate = useNavigate();
  const editorRef = useRef(null);

  const [title, setTitle] = useState('');
  const [content, setContent] = useState('');
  const [featuredImage, setFeaturedImage] = useState(null);
  const [currentImage, setCurrentImage] = useState('');
  const [published, setPublished] = useState(false);
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState('');

  useEffect(() => {
    const fetchPost = async () => {
      try {
        const res = await api.get(`/posts/${id}`);
        const post = res.data;

        setTitle(post.title);
        setContent(post.content);
        setPublished(post.published);
        setCurrentImage(post.featured_image || '');
      } catch (err) {
        setError('Failed to load post');
        console.error('Fetch error:', err);
      } finally {
        setLoading(false);
      }
    };
    fetchPost();
  }, [id]);

  const handleSubmit = async (e) => {
    e.preventDefault();
    setSaving(true);
    setError('');

    try {
      const formData = new FormData();
      formData.append('title', title);
      formData.append('content', content);
      formData.append('published', published ? '1' : '0');

      if (featuredImage) {
        formData.append('featured_image', featuredImage);
      }

      await api.post(`/posts/${id}?_method=PUT`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
      navigate('/posts');
    } catch (err) {
      setError(err.response?.data?.message || 'Failed to update post');
      console.error('Update error:', err);
    } finally {
      setSaving(false);
    }
  };

  if (loading) {
    return (
      <div className="container mt-5">
        <div className="text-center">
          <div className="spinner-border" role="status">
            <span className="visually-hidden">Loading...</span>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="container mt-5">
      <div className="card shadow-sm">
        <div className="card-header bg-warning text-dark">
          <h3 className="mb-0">Edit Post</h3>
        </div>
        <div className="card-body">
          {error && (
            <div className="alert alert-danger" role="alert">
              {error}
            </div>
          )}

          <form onSubmit={handleSubmit}>
            <div className="mb-3">
              <label htmlFor="title" className="form-label">Post Title</label>
              <input
                type="text"
                id="title"
                value={title}
                onChange={(e) => setTitle(e.target.value)}
                className="form-control"
                placeholder="Enter post title"
                required
                disabled={saving}
              />
            </div>

            <div className="mb-3">
              <label className="form-label">Content</label>
              <Editor
                apiKey="obrve5n67kxtjtzvbhvgk2d1ennnpaseyeewcgsuu7wtlcc5"
                onInit={(evt, editor) => editorRef.current = editor}
                value={content}
                onEditorChange={(newValue) => setContent(newValue)}
                init={{
                  height: 400,
                  menubar: true,
                  plugins: [
                    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap',
                    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                    'insertdatetime', 'media', 'table', 'preview', 'help', 'wordcount'
                  ],
                  toolbar: 'undo redo | blocks | ' +
                    'bold italic forecolor | alignleft aligncenter ' +
                    'alignright alignjustify | bullist numlist outdent indent | ' +
                    'link image | removeformat | code | help',
                  content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }',
                }}
                disabled={saving}
              />
            </div>

            <div className="mb-3">
              <label htmlFor="featuredImage" className="form-label">Featured Image</label>

              {currentImage && !featuredImage && (
                <div className="mb-2">
                  <img
                    src={currentImage}
                    alt="Current featured"
                    className="img-thumbnail"
                    style={{ maxWidth: '200px', maxHeight: '200px' }}
                  />
                  <p className="text-muted small mt-1">Current image</p>
                </div>
              )}

              <input
                type="file"
                id="featuredImage"
                onChange={(e) => setFeaturedImage(e.target.files[0])}
                className="form-control"
                accept="image/*"
                disabled={saving}
              />
              {featuredImage && (
                <small className="text-success d-block mt-1">
                  New image selected: {featuredImage.name}
                </small>
              )}
            </div>

            <div className="form-check mb-3">
              <input
                type="checkbox"
                id="published"
                checked={published}
                onChange={(e) => setPublished(e.target.checked)}
                className="form-check-input"
                disabled={saving}
              />
              <label htmlFor="published" className="form-check-label">
                Published
              </label>
            </div>

            <div className="d-flex gap-2">
              <button
                type="submit"
                className="btn btn-success"
                disabled={saving}
              >
                {saving ? 'Updating...' : 'Update Post'}
              </button>
              <button
                type="button"
                className="btn btn-secondary"
                onClick={() => navigate('/posts')}
                disabled={saving}
              >
                Cancel
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
};

export default PostEdit;