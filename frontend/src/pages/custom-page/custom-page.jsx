import { Link, useParams } from "react-router-dom";
import ScrollReveal from "../../components/ScrollReveal.jsx";
import SeoHead from "../../components/SeoHead.jsx";
import { useHotelContent } from "../../context/useHotelContent.js";
import "./style.css";

export default function CustomPage() {
  const { slug } = useParams();
  const { isLoading, pages, settings } = useHotelContent();
  const page = pages.find((item) => item.slug === slug);

  if (!page) {
    if (isLoading) {
      return (
        <main className="custom-page__state page-container">
          <p className="eyebrow">{settings.brand_name || "Sanctuary"}</p>
          <p>Opening page...</p>
        </main>
      );
    }

    return (
      <main className="not-found page-container">
        <SeoHead robots="noindex, nofollow" title="Page Not Found" />
        <p className="eyebrow">404 — Page not found</p>
        <h1>This page could not be found.</h1>
        <p className="section-copy">
          Publish this page in WordPress → Pages, or check the link configured
          in your Header or Footer Menu Builder.
        </p>
        <Link className="button button-dark" to="/">
          Return home <span aria-hidden="true">→</span>
        </Link>
      </main>
    );
  }

  const bannerImage = page.image || settings.about_banner_image || settings.hero_image_url;

  const pageSchema = {
    "@context": "https://schema.org",
    "@type": "WebPage",
    name: page.seo?.title || page.title,
    description: page.seo?.description || page.excerpt,
    image: page.seo?.ogImage || bannerImage || undefined,
    publisher: {
      "@type": "Organization",
      name: settings.footer_copyright_name || settings.brand_name,
    },
  };

  return (
    <main className="custom-page">
      <SeoHead
        canonical={page.seo?.canonical}
        description={page.seo?.description || page.excerpt}
        image={page.seo?.ogImage || bannerImage}
        keywords={page.seo?.keywords}
        robots={page.seo?.robots || "index, follow"}
        schema={pageSchema}
        title={page.seo?.title || `${page.title} | ${settings.brand_name}`}
        type="website"
      />

      <section
        className="page-banner"
        style={
          bannerImage ? { backgroundImage: `url("${bannerImage}")` } : undefined
        }
      >
        <div className="page-banner__inner">
          <p className="eyebrow">{settings.brand_name || "AURELIA"}</p>
          <h1>{page.title}</h1>
          {page.excerpt && <p>{page.excerpt}</p>}
        </div>
      </section>

      <article className="custom-page__body page-container">
        <ScrollReveal className="custom-page__article">
          {page.paragraphs.length > 0 ? (
            page.paragraphs.map((paragraph, idx) => (
              <p
                className={idx === 0 ? "custom-page__lead" : undefined}
                key={`${idx}-${paragraph.slice(0, 18)}`}
              >
                {paragraph}
              </p>
            ))
          ) : (
            <p className="custom-page__lead">
              {page.content ||
                "Add content to this page in WordPress → Pages to publish it here."}
            </p>
          )}

          <div className="custom-page__divider" aria-hidden="true">
            ◆
          </div>

          <div className="custom-page__invite">
            <div>
              <p className="eyebrow">
                {settings.footer_cta_eyebrow || "A Private Invitation"}
              </p>
              <h2>
                {settings.footer_cta_title ||
                  "Let your next unforgettable stay begin here."}
              </h2>
            </div>
            <Link className="button button-gold" to="/contact">
              {settings.footer_cta_button || "Make a Private Enquiry"}{" "}
              <span aria-hidden="true">→</span>
            </Link>
          </div>
        </ScrollReveal>
      </article>
    </main>
  );
}
