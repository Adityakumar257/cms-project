import React, { useState, useRef } from "react";
import { useNavigate } from "react-router-dom";
import api from "../services/api";
import { Editor } from '@tinymce/tinymce-react';

const PageCreate = () => {
  const [title, setTitle] = useState("");
  const [content, setContent] = useState("");
  const [featuredImage, setFeaturedImage] = useState(null);
  const [published, setPublished] = useState(true);
  const [showInMenu, setShowInMenu] = useState(false);
  const [menuOrder, setMenuOrder] = useState(0);
  const [metaTitle, setMetaTitle] = useState("");
  const [metaDescription, setMetaDescription] = useState("");
  const [metaKeywords, setMetaKeywords] = useState("");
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

      // ⭐ FIX: Convert boolean to 1/0 for FormData
      formData.append('published', published ? '1' : '0');
      formData.append('show_in_menu', showInMenu ? '1' : '0');

      formData.append('menu_order', menuOrder.toString());
      formData.append('meta_title', metaTitle);
      formData.append('meta_description', metaDescription);
      formData.append('meta_keywords', metaKeywords);

      if (featuredImage) formData.append('featured_image', featuredImage);

      console.log("FormData contents:");
      for (let [key, value] of formData.entries()) {
        console.log(key, value);
      }

      await api.post("/pages", formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
      navigate("/pages");
    } catch (err) {
      setError(err.response?.data?.message || "Failed to create page");
      console.error("Create page error:", err);

      // ⭐ Show detailed validation errors
      if (err.response?.data?.errors) {
        const errorMessages = Object.values(err.response.data.errors).flat().join(', ');
        setError(`Validation failed: ${errorMessages}`);
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="container mt-5">
      <div className="card shadow-sm">
        <div className="card-header bg-success text-white">
          <h3 className="mb-0">Create New Page</h3>
        </div>
        <div className="card-body">
          {error && (
            <div className="alert alert-danger" role="alert">
              <strong>Error:</strong> {error}
            </div>
          )}

          <form onSubmit={handleSubmit}>
            <div className="mb-3">
              <label htmlFor="title" className="form-label">Page Title *</label>
              <input
                type="text"
                id="title"
                className="form-control"
                placeholder="Enter page title"
                value={title}
                onChange={(e) => setTitle(e.target.value)}
                required
                disabled={loading}
              />
            </div>

            <div className="row">
              <div className="col-md-6">
                <div className="mb-3">
                  <label htmlFor="metaTitle" className="form-label">Meta Title</label>
                  <input
                    type="text"
                    id="metaTitle"
                    className="form-control"
                    placeholder="SEO meta title"
                    value={metaTitle}
                    onChange={(e) => setMetaTitle(e.target.value)}
                    disabled={loading}
                  />
                  <small className="text-muted">Optional - for SEO</small>
                </div>
              </div>
              <div className="col-md-6">
                <div className="mb-3">
                  <label htmlFor="menuOrder" className="form-label">Menu Order</label>
                  <input
                    type="number"
                    id="menuOrder"
                    className="form-control"
                    placeholder="0"
                    value={menuOrder}
                    onChange={(e) => setMenuOrder(parseInt(e.target.value) || 0)}
                    min="0"
                    disabled={loading}
                  />
                  <small className="text-muted">Lower numbers appear first</small>
                </div>
              </div>
            </div>

            <div className="mb-3">
              <label htmlFor="metaDescription" className="form-label">Meta Description</label>
              <textarea
                id="metaDescription"
                className="form-control"
                placeholder="SEO meta description"
                value={metaDescription}
                onChange={(e) => setMetaDescription(e.target.value)}
                rows="2"
                disabled={loading}
              />
            </div>

            <div className="mb-3">
              <label htmlFor="metaKeywords" className="form-label">Meta Keywords</label>
              <input
                type="text"
                id="metaKeywords"
                className="form-control"
                placeholder="keyword1, keyword2, keyword3"
                value={metaKeywords}
                onChange={(e) => setMetaKeywords(e.target.value)}
                disabled={loading}
              />
            </div>

            <div className="row">
              <div className="col-md-4">
                <div className="mb-3">
                  <div className="form-check form-switch">
                    <input
                      className="form-check-input"
                      type="checkbox"
                      id="published"
                      checked={published}
                      onChange={(e) => setPublished(e.target.checked)}
                      disabled={loading}
                    />
                    <label className="form-check-label" htmlFor="published">
                      Published
                    </label>
                  </div>
                  <small className="text-muted">Show this page publicly</small>
                </div>
              </div>
              <div className="col-md-4">
                <div className="mb-3">
                  <div className="form-check form-switch">
                    <input
                      className="form-check-input"
                      type="checkbox"
                      id="showInMenu"
                      checked={showInMenu}
                      onChange={(e) => setShowInMenu(e.target.checked)}
                      disabled={loading}
                    />
                    <label className="form-check-label" htmlFor="showInMenu">
                      Show in Menu
                    </label>
                  </div>
                  <small className="text-muted">Display in navigation menu</small>
                </div>
              </div>
              <div className="col-md-4">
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
                    <small className="text-success d-block mt-1">
                      <i className="fas fa-check me-1"></i>
                      {featuredImage.name}
                    </small>
                  )}
                </div>
              </div>
            </div>

            <div className="mb-3">
              <label className="form-label">Content *</label>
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

            <div className="d-flex gap-2">
              <button
                type="submit"
                className="btn btn-success"
                disabled={loading}
              >
                {loading ? (
                  <>
                    <span className="spinner-border spinner-border-sm me-2" role="status"></span>
                    Creating...
                  </>
                ) : (
                  <>
                    <i className="fas fa-plus me-2"></i>
                    Create Page
                  </>
                )}
              </button>
              <button
                type="button"
                className="btn btn-secondary"
                onClick={() => navigate("/pages")}
                disabled={loading}
              >
                <i className="fas fa-times me-2"></i>
                Cancel
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
};

export default PageCreate;