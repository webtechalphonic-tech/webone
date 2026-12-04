import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import ScrollReveal from "../../components/ScrollReveal.jsx";
import SeoHead from "../../components/SeoHead.jsx";
import { useHotelContent } from "../../context/useHotelContent.js";
import "./style.css";

export default function Blog() {
  const { posts, settings } = useHotelContent();
  const allLabel = settings.blog_all_label || "All Stories";
  const [activeCategory, setActiveCategory] = useState(allLabel);

  useEffect(() => {
    setActiveCategory((current) =>
      current === "All Stories" || !posts.some((p) => p.category === current)
        ? allLabel
        : current,
    );
  }, [allLabel, posts]);

  const categories = [
    allLabel,
    ...new Set(posts.map((post) => post.category).filter(Boolean)),
  ];

  const filteredPosts =
    activeCategory === allLabel
      ? posts
      : posts.filter((post) => post.category === activeCategory);

  const featuredPost = filteredPosts[0] || null;
  const remainingPosts = filteredPosts.slice(1);

  return (
    <main className="blog-page">
      <SeoHead
        description={settings.seo_blog_description}
        image={settings.seo_blog_og_image || settings.blog_banner_image}
        keywords={settings.seo_blog_keywords}
        robots={settings.seo_blog_robots}
        title={settings.seo_blog_title}
      />
      <section
        className="page-banner blog-banner"
        style={
          settings.blog_banner_image
            ? { backgroundImage: `url("${settings.blog_banner_image}")` }
            : undefined
        }
      >
        <div className="page-banner__content">
          <p className="eyebrow">{settings.blog_banner_eyebrow}</p>
          <h1>{settings.blog_banner_title}</h1>
          <p>{settings.blog_banner_copy}</p>
        </div>
      </section>

      <section className="blog-content page-container">
        <div className="blog-toolbar">
          <div aria-label="Filter journal stories" className="blog-filters">
            {categories.map((cat) => (
              <button
                aria-pressed={activeCategory === cat}
                className={activeCategory === cat ? "is-active" : ""}
                key={cat}
                onClick={() => setActiveCategory(cat)}
                type="button"
              >
                {cat}
              </button>
            ))}
          </div>
          <span className="blog-count">
            {String(filteredPosts.length).padStart(2, "0")} STORIES
          </span>
        </div>

        {featuredPost && (
          <ScrollReveal as="article" className="blog-featured">
            <Link
              className="blog-featured__media"
              to={`/blog/${featuredPost.slug}`}
            >
              {featuredPost.image && (
                <img
                  alt={featuredPost.imageAlt}
                  src={featuredPost.image}
                />
              )}
              <span className="blog-featured__badge">
                ◆ {settings.blog_featured_label || "Featured Dispatch"}
              </span>
            </Link>
            <div className="blog-featured__body">
              <div className="blog-meta">
                <span>{featuredPost.category}</span>
                {featuredPost.date && <span>{featuredPost.date}</span>}
                <span>{featuredPost.readTime}</span>
              </div>
              <h2>
                <Link to={`/blog/${featuredPost.slug}`}>
                  {featuredPost.title}
                </Link>
              </h2>
              <p>{featuredPost.excerpt}</p>
              <Link
                className="button button-dark"
                to={`/blog/${featuredPost.slug}`}
              >
                {settings.blog_read_more_label || "Read Article"}{" "}
                <span aria-hidden="true">→</span>
              </Link>
            </div>
          </ScrollReveal>
        )}

        {remainingPosts.length > 0 && (
          <div className="blog-grid">
            {remainingPosts.map((post, index) => (
              <ScrollReveal
                as="article"
                className="blog-card"
                delay={(index % 3) * 70}
                key={post.id || post.slug}
              >
                <Link
                  className="blog-card__media"
                  to={`/blog/${post.slug}`}
                >
                  {post.image && (
                    <img
                      alt={post.imageAlt}
                      loading="lazy"
                      src={post.image}
                    />
                  )}
                  <span className="blog-card__cat">{post.category}</span>
                </Link>
                <div className="blog-card__body">
                  <div className="blog-meta">
                    {post.date && <span>{post.date}</span>}
                    <span>{post.readTime}</span>
                  </div>
                  <h3>
                    <Link to={`/blog/${post.slug}`}>{post.title}</Link>
                  </h3>
                  <p>{post.excerpt}</p>
                  <Link className="text-link" to={`/blog/${post.slug}`}>
                    {settings.blog_read_more_label || "Read Article"}{" "}
                    <span aria-hidden="true">→</span>
                  </Link>
                </div>
              </ScrollReveal>
            ))}
          </div>
        )}

        {filteredPosts.length === 0 && (
          <p className="blog-empty">
            No journal articles are published yet. Publish your first post in
            WordPress Dashboard → Posts to display it here.
          </p>
        )}
      </section>

      <ScrollReveal as="section" className="blog-cta">
        <div>
          <span aria-hidden="true" className="blog-cta__crest">
            ◆
          </span>
          <p className="eyebrow">{settings.blog_cta_eyebrow}</p>
          <h2>{settings.blog_cta_title}</h2>
          <Link className="button button-gold" to="/contact">
            {settings.blog_cta_button || "Plan Your Stay"}{" "}
            <span aria-hidden="true">→</span>
          </Link>
        </div>
      </ScrollReveal>
    </main>
  );
}
