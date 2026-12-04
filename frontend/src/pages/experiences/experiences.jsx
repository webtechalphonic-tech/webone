import { Link } from "react-router-dom";
import ScrollReveal from "../../components/ScrollReveal.jsx";
import SeoHead from "../../components/SeoHead.jsx";
import { useHotelContent } from "../../context/useHotelContent.js";
import "./style.css";

export default function Experiences() {
  const { experiences, settings } = useHotelContent();

  return (
    <main className="experiences-page">
      <SeoHead
        description={settings.seo_services_description}
        image={
          settings.seo_services_og_image || settings.experiences_banner_image
        }
        keywords={settings.seo_services_keywords}
        robots={settings.seo_services_robots}
        title={settings.seo_services_title}
      />
      <section
        className="page-banner experiences-banner"
        style={
          settings.experiences_banner_image
            ? { backgroundImage: `url("${settings.experiences_banner_image}")` }
            : undefined
        }
      >
        <div className="page-banner__content">
          <p className="eyebrow">{settings.experiences_banner_eyebrow}</p>
          <h1>{settings.experiences_banner_title}</h1>
          <p>{settings.experiences_banner_copy}</p>
        </div>
      </section>

      <section className="experiences-list page-container">
        <div className="experiences-list__intro">
          <p className="eyebrow">{settings.experiences_intro_eyebrow}</p>
          <p className="section-copy">{settings.experiences_intro_copy}</p>
        </div>

        <div className="experiences-list__grid">
          {experiences.map((experience) => (
            <ScrollReveal
              as="article"
              className="experience-detail-card"
              key={experience.number}
            >
              <div className="experience-detail-card__image">
                {experience.image && (
                  <img
                    alt={experience.imageAlt}
                    loading="lazy"
                    src={experience.image}
                  />
                )}
                <span>{experience.number}</span>
                {experience.price && (
                  <em className="experience-detail-card__price">
                    {experience.price}
                  </em>
                )}
              </div>
              <div className="experience-detail-card__text">
                <p className="eyebrow">
                  {experience.tag ||
                    settings.experiences_card_eyebrow ||
                    "SIGNATURE SERVICE"}
                </p>
                <h2>{experience.name}</h2>
                {experience.duration && (
                  <div className="experience-detail-card__duration">
                    {experience.duration}
                  </div>
                )}
                <p>{experience.description}</p>
                <Link
                  className="experience-detail-card__availability"
                  to="/contact"
                >
                  {settings.experiences_card_note ||
                    "Arrange with our concierge"}{" "}
                  <span aria-hidden="true">→</span>
                </Link>
              </div>
            </ScrollReveal>
          ))}
        </div>

        {experiences.length === 0 && (
          <p className="experiences-empty">
            No experiences are published yet. Add them in the WordPress
            Experiences menu.
          </p>
        )}
      </section>

      <ScrollReveal as="section" className="experiences-cta">
        <div>
          <span aria-hidden="true" className="experiences-cta__crest">
            ◆
          </span>
          <p className="eyebrow">{settings.experiences_cta_eyebrow}</p>
          <h2>{settings.experiences_cta_title}</h2>
          <Link className="button button-gold" to="/contact">
            {settings.experiences_cta_button || "Speak With Concierge"}{" "}
            <span aria-hidden="true">→</span>
          </Link>
        </div>
      </ScrollReveal>
    </main>
  );
}
