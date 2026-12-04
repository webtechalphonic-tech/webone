import { Link, Navigate, useParams } from "react-router-dom";
import ScrollReveal from "../../components/ScrollReveal.jsx";
import SeoHead from "../../components/SeoHead.jsx";
import { useHotelContent } from "../../context/useHotelContent.js";
import "./style.css";

export default function BlogPost() {
  const { slug } = useParams();
  const { isLoading, posts, settings } = useHotelContent();
  const post = posts.find((item) => item.slug === slug);

  if (!post) {
    if (isLoading) {
      return (
        <main className="page-container blog-post__loading">
          <p className="eyebrow">The House Journal</p>
          <p>Opening dispatch...</p>
        </main>
      );
    }
    return <Navigate replace to="/blog" />;
  }

  const relatedPosts = posts
    .filter((item) => item.slug !== post.slug)
    .slice(0, 2);

  const articleSchema = {
    "@context": "https://schema.org",
    "@type": "BlogPosting",
    headline: post.seo?.title || post.title,
    description: post.seo?.description || post.excerpt,
    image: post.seo?.ogImage || post.image || undefined,
    author: {
      "@type": "Person",
      name: post.author || settings.brand_name,
    },
    publisher: {
      "@type": "Organization",
      name: settings.footer_copyright_name || settings.brand_name,
    },
  };

  const journalMenuItem = Array.isArray(settings.header_menu_items)
    ? settings.header_menu_items.find((item) => item?.url === "/blog")
    : null;
  const journalLabel = journalMenuItem?.label || "Journal";

  return (
    <main className="blog-post">
      <SeoHead
        canonical={post.seo?.canonical}
        description={post.seo?.description || post.excerpt}
        image={post.seo?.ogImage || post.image}
        keywords={post.seo?.keywords || post.category}
        robots={post.seo?.robots || "index, follow"}
        schema={articleSchema}
        title={post.seo?.title || `${post.title} | ${settings.brand_name}`}
        type="article"
      />
      <header
        className="blog-post__hero"
        style={
          post.image
            ? { backgroundImage: `url("${post.image}")` }
            : undefined
        }
      >
        <div className="blog-post__hero-inner page-container">
          <Link className="blog-post__back" to="/blog">
            ← Back to {journalLabel}
          </Link>
          <p className="eyebrow">{post.category}</p>
          <h1>{post.title}</h1>
          <div className="blog-post__meta">
            <span>By {post.author}</span>
            {post.date && <span>◆ {post.date}</span>}
            <span>◆ {post.readTime}</span>
          </div>
        </div>
      </header>

      <article className="blog-post__body page-container">
        <div className="blog-post__article">
          {post.paragraphs.length > 0 ? (
            post.paragraphs.map((paragraph, idx) => (
              <p
                className={idx === 0 ? "blog-post__lead" : undefined}
                key={`${idx}-${paragraph.slice(0, 18)}`}
              >
                {paragraph}
              </p>
            ))
          ) : (
            <p className="blog-post__lead">{post.excerpt}</p>
          )}

          <div className="blog-post__divider" aria-hidden="true">
            ◆
          </div>

          <div className="blog-post__invite">
            <div>
              <p className="eyebrow">{settings.blog_cta_eyebrow}</p>
              <h3>{settings.blog_cta_title}</h3>
            </div>
            <Link className="button button-gold" to="/contact">
              {settings.blog_cta_button || "Plan Your Stay"}{" "}
              <span aria-hidden="true">→</span>
            </Link>
          </div>
        </div>
      </article>

      {relatedPosts.length > 0 && (
        <ScrollReveal as="section" className="blog-post__related page-container">
          <div className="blog-post__related-head">
            <div>
              <p className="eyebrow">Continue Reading</p>
              <h2 className="section-heading">More from the journal.</h2>
            </div>
            <Link className="text-link" to="/blog">
              All stories <span aria-hidden="true">→</span>
            </Link>
          </div>
          <div className="blog-post__related-grid">
            {relatedPosts.map((item) => (
              <Link
                className="blog-post__related-card"
                key={item.slug}
                to={`/blog/${item.slug}`}
              >
                <div className="blog-post__related-media">
                  {item.image && (
                    <img alt={item.imageAlt} loading="lazy" src={item.image} />
                  )}
                </div>
                <div className="blog-post__related-body">
                  <span>
                    {item.category}
                    {item.date ? ` · ${item.date}` : ""}
                  </span>
                  <h3>{item.title}</h3>
                </div>
              </Link>
            ))}
          </div>
        </ScrollReveal>
      )}
    </main>
  );
}
