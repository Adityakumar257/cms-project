import React, { useState, useRef } from "react";
import { useNavigate } from "react-router-dom";
import api from "../services/api";
import { Editor } from '@tinymce/tinymce-react';

const PostCreate = () => {
  const [title, setTitle] = useState("");
  const [content, setContent] = useState("");
  const [featuredImage, setFeaturedImage] = useState(null);
  const [published, setPublished] = useState(false);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");
  const editorRef = useRef(null);
  const navigate = useNavigate();

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError("");

    try {
      const formData = new FormData();
      formData.append('title', title);
      formData.append('content', content);
      formData.append('published', published ? 1 : 0);  // Fixed: Send as integer (1/0) for Laravel boolean validation
      if (featuredImage) formData.append('featured_image', featuredImage);

      await api.post("/posts", formData, { headers: { 'Content-Type': 'multipart/form-data' } });
      navigate("/posts");
    } catch (err) {
      setError(err.response?.data?.message || "Failed to create post");
      console.error("Create post error:", err);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="container mt-5">
      <div className="card shadow-sm">
        <div className="card-header bg-primary text-white">
          <h3 className="mb-0">Create New Post</h3>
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
                className="form-control"
                placeholder="Enter post title"
                value={title}
                onChange={(e) => setTitle(e.target.value)}
                required
                disabled={loading}
              />
            </div>

            <div className="mb-3">
              <label htmlFor="featuredImage" className="form-label">Featured Image</label>
              <input
                type="file"
                id="featuredImage"
                onChange={(e) => setFeaturedImage(e.target.files[0])}
                className="form-control"
                accept="image/*"
                disabled={loading}
              />
              {featuredImage && (
                <small className="text-success d-block mt-1">{featuredImage.name}</small>
              )}
            </div>

            <div className="mb-3">
              <label className="form-label">Content</label>
              <Editor
                apiKey="obrve5n67kxtjtzvbhvgk2d1ennnpaseyeewcgsuu7wtlcc5"
                onInit={(evt, editor) => editorRef.current = editor}
                value={content}
                onEditorChange={(newValue) => setContent(newValue)}
                init={{
                  height: 500,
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
                disabled={loading}
              />
            </div>

            <div className="form-check mb-3">
              <input
                type="checkbox"
                id="published"
                checked={published}
                onChange={(e) => setPublished(e.target.checked)}
                className="form-check-input"
                disabled={loading}
              />
              <label htmlFor="published" className="form-check-label">
                Published
              </label>
            </div>

            <div className="d-flex gap-2">
              <button
                type="submit"
                className="btn btn-success"
                disabled={loading}
              >
                {loading ? 'Creating...' : 'Create Post'}
              </button>
              <button
                type="button"
                className="btn btn-secondary"
                onClick={() => navigate("/posts")}
                disabled={loading}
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

export default PostCreate;