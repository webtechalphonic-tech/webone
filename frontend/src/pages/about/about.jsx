import { Link } from "react-router-dom";
import ScrollReveal from "../../components/ScrollReveal.jsx";
import SeoHead from "../../components/SeoHead.jsx";
import { useHotelContent } from "../../context/useHotelContent.js";
import "./style.css";

export default function About() {
  const { aboutPage, settings } = useHotelContent();
  const bannerImage = aboutPage?.image || settings.about_banner_image;

  return (
    <main className="about-page">
      <SeoHead
        description={settings.seo_about_description}
        image={settings.seo_about_og_image || bannerImage}
        keywords={settings.seo_about_keywords}
        robots={settings.seo_about_robots}
        title={settings.seo_about_title}
      />
      <section
        className="page-banner about-banner"
        style={
          bannerImage ? { backgroundImage: `url("${bannerImage}")` } : undefined
        }
      >
        <div className="page-banner__content">
          <p className="eyebrow">{settings.about_banner_eyebrow}</p>
          <h1>{aboutPage?.title || settings.about_banner_title}</h1>
        </div>
      </section>

      <ScrollReveal as="section" className="about-story page-container">
        <div className="about-story__aside">
          <p className="eyebrow">{settings.about_story_eyebrow}</p>
          <span>{settings.about_story_tag}</span>
        </div>
        <div className="about-story__body">
          <h2 className="section-heading">{settings.about_story_heading}</h2>
          <p>{aboutPage?.content || settings.about_story_copy}</p>
          {settings.about_story_secondary_copy && (
            <p>{settings.about_story_secondary_copy}</p>
          )}
        </div>
      </ScrollReveal>

      {settings.about_band_image && (
        <ScrollReveal as="section" className="about-image-band">
          <img
            alt="A quiet architectural retreat surrounded by nature"
            loading="lazy"
            src={settings.about_band_image}
          />
          {settings.about_band_caption && (
            <span>◆ {settings.about_band_caption}</span>
          )}
        </ScrollReveal>
      )}

      <ScrollReveal as="section" className="about-values page-container">
        <p className="eyebrow">{settings.about_values_eyebrow}</p>
        <div className="about-values__grid">
          <article>
            <span>01</span>
            <h2>{settings.about_value_1_title}</h2>
            <p>{settings.about_value_1_copy}</p>
          </article>
          <article>
            <span>02</span>
            <h2>{settings.about_value_2_title}</h2>
            <p>{settings.about_value_2_copy}</p>
          </article>
          <article>
            <span>03</span>
            <h2>{settings.about_value_3_title}</h2>
            <p>{settings.about_value_3_copy}</p>
          </article>
        </div>
      </ScrollReveal>

      <ScrollReveal as="section" className="about-cta">
        <span aria-hidden="true" className="about-cta__crest">
          ◆
        </span>
        <p className="eyebrow">{settings.about_cta_eyebrow}</p>
        <h2>{settings.about_cta_title}</h2>
        <Link className="button button-gold" to="/contact">
          {settings.about_cta_button || "Contact Concierge"}{" "}
          <span aria-hidden="true">→</span>
        </Link>
      </ScrollReveal>
    </main>
  );
}
