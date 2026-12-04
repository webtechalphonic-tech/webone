import { useEffect, useRef, useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import FaqAccordion from "../../components/FaqAccordion.jsx";
import ScrollReveal from "../../components/ScrollReveal.jsx";
import SeoHead from "../../components/SeoHead.jsx";
import { useHotelContent } from "../../context/useHotelContent.js";
import "./style.css";

function getTodayIso() {
  const now = new Date();
  const year = now.getFullYear();
  const month = String(now.getMonth() + 1).padStart(2, "0");
  const day = String(now.getDate()).padStart(2, "0");
  return `${year}-${month}-${day}`;
}

export default function Home() {
  const { experiences, faqs, posts, rooms, settings } = useHotelContent();
  const navigate = useNavigate();
  const videoRef = useRef(null);
  const [arrival, setArrival] = useState("");
  const [departure, setDeparture] = useState("");
  const [guests, setGuests] = useState("2 guests");
  const [videoReady, setVideoReady] = useState(false);
  const [videoFailed, setVideoFailed] = useState(false);
  const [videoPaused, setVideoPaused] = useState(false);

  const today = getTodayIso();

  useEffect(() => {
    setVideoReady(false);
    setVideoFailed(false);
    setVideoPaused(false);
  }, [settings.hero_video_url]);

  function toggleHeroVideo() {
    const el = videoRef.current;
    if (!el) {
      return;
    }
    if (el.paused) {
      el.play().catch(() => {});
      setVideoPaused(false);
    } else {
      el.pause();
      setVideoPaused(true);
    }
  }

  function handleQuickEnquiry(event) {
    event.preventDefault();
    const params = new URLSearchParams();
    if (arrival) params.set("arrival", arrival);
    if (departure) params.set("departure", departure);
    if (guests) params.set("guests", guests);
    const query = params.toString();
    navigate(query ? `/contact?${query}` : "/contact");
  }

  const galleryImages = [
    {
      src: settings.gallery_image_1,
      alt: "Soft morning light across a quiet bedroom",
    },
    {
      src: settings.gallery_image_2,
      alt: "Natural stone and greenery in a tranquil space",
    },
    {
      src: settings.gallery_image_3,
      alt: "An intimate table set for a relaxed meal",
    },
    {
      src: settings.gallery_image_4,
      alt: "A calm outdoor pool framed by lush greenery",
    },
  ].filter((item) => Boolean(item.src));

  const featuredRooms = rooms.slice(0, 3);
  const featuredExperiences = experiences.slice(0, 3);
  const latestPosts = posts.slice(0, 3);

  const stats = [
    { value: settings.home_stat_1_value, label: settings.home_stat_1_label },
    { value: settings.home_stat_2_value, label: settings.home_stat_2_label },
    { value: settings.home_stat_3_value, label: settings.home_stat_3_label },
  ].filter((item) => item.value || item.label);

  return (
    <main className="home-page">
      <SeoHead
        description={settings.seo_home_description}
        image={settings.seo_home_og_image || settings.hero_image_url}
        keywords={settings.seo_home_keywords}
        robots={settings.seo_home_robots}
        title={settings.seo_home_title}
      />
      <section className="home-hero">
        <div
          aria-label="A secluded boutique hotel framed by trees"
          className="home-hero__image"
          role="img"
          style={
            settings.hero_image_url
              ? { "--hero-image": `url("${settings.hero_image_url}")` }
              : undefined
          }
        />
        {settings.hero_video_url && !videoFailed && (
          <video
            aria-hidden="true"
            autoPlay
            className={`home-hero__video${videoReady ? " is-ready" : ""}`}
            key={settings.hero_video_url}
            loop
            muted
            onCanPlay={() => setVideoReady(true)}
            onError={() => setVideoFailed(true)}
            playsInline
            poster={settings.hero_image_url || undefined}
            ref={videoRef}
            src={settings.hero_video_url}
          />
        )}
        <div className="home-hero__scrim" aria-hidden="true" />
        <div className="home-hero__frame" aria-hidden="true" />
        <div className="home-hero__content">
          <p className="eyebrow">{settings.home_eyebrow}</p>
          <h1>
            {settings.home_line_one}
            <br />
            {settings.home_line_two}
            <br />
            {settings.home_line_three} <em>{settings.home_accent_word}</em>
          </h1>
          <p className="home-hero__copy">{settings.home_description}</p>
          <div className="home-hero__actions">
            <Link className="button button-gold" to="/rooms">
              {settings.home_hero_cta || "Explore Suites"}{" "}
              <span aria-hidden="true">→</span>
            </Link>
            <Link className="button button-light" to="/contact">
              {settings.home_hero_secondary_cta || "Private Enquiry"}{" "}
              <span aria-hidden="true">→</span>
            </Link>
          </div>
        </div>

        <div className="home-hero__side-note">
          <span>01</span>
          <span className="home-hero__side-line" />
          <span>{settings.home_hero_side_note}</span>
        </div>

        <div className="home-hero__caption">
          <span>
            ◆ {settings.brand_name} {settings.brand_subtitle}
          </span>
          <div className="home-hero__caption-right">
            <span>{settings.home_hero_caption_right}</span>
            {settings.hero_video_url && videoReady && !videoFailed && (
              <button
                aria-label={
                  videoPaused
                    ? "Play background video"
                    : "Pause background video"
                }
                className="home-hero__video-toggle"
                onClick={toggleHeroVideo}
                type="button"
              >
                {videoPaused ? "▶ Play Film" : "❚❚ Pause Film"}
              </button>
            )}
          </div>
        </div>
      </section>

      <form
        aria-label="Check suite availability"
        className="home-enquiry-bar"
        onSubmit={handleQuickEnquiry}
      >
        <div className="home-enquiry-bar__intro">
          <span className="eyebrow">{settings.home_bar_eyebrow}</span>
          <span>{settings.home_bar_subtitle}</span>
        </div>

        <label className="home-enquiry-bar__field">
          <span>{settings.home_bar_step_1_label || "01 / ARRIVAL"}</span>
          <input
            aria-label={settings.home_bar_step_1_value || "Arrival date"}
            min={today}
            onChange={(event) => setArrival(event.target.value)}
            type="date"
            value={arrival}
          />
        </label>

        <label className="home-enquiry-bar__field">
          <span>{settings.home_bar_step_2_label || "02 / DEPARTURE"}</span>
          <input
            aria-label={settings.home_bar_step_2_value || "Departure date"}
            min={arrival || today}
            onChange={(event) => setDeparture(event.target.value)}
            type="date"
            value={departure}
          />
        </label>

        <label className="home-enquiry-bar__field">
          <span>03 / GUESTS</span>
          <select
            aria-label="Number of guests"
            onChange={(event) => setGuests(event.target.value)}
            value={guests}
          >
            <option>1 guest</option>
            <option>2 guests</option>
            <option>3 guests</option>
            <option>4+ guests</option>
          </select>
        </label>

        <button className="button button-gold" type="submit">
          {settings.home_bar_cta || "Check Availability"}{" "}
          <span aria-hidden="true">→</span>
        </button>
      </form>

      <ScrollReveal as="section" className="home-intro page-container">
        <div className="home-intro__label">
          <span className="eyebrow">{settings.home_intro_eyebrow}</span>
          <span className="home-intro__index">{settings.home_intro_index}</span>
        </div>
        <div className="home-intro__body">
          <h2 className="section-heading">{settings.home_intro_title}</h2>
          <p className="section-copy">{settings.home_intro_copy}</p>
          <Link className="text-link" to="/about">
            {settings.home_intro_cta || "Read Our Story"}{" "}
            <span aria-hidden="true">→</span>
          </Link>
          {stats.length > 0 && (
            <div className="home-intro__stats">
              {stats.map((stat, idx) => (
                <div key={`${idx}-${stat.label}`}>
                  <strong>{stat.value}</strong>
                  <span>{stat.label}</span>
                </div>
              ))}
            </div>
          )}
        </div>
        <div className="home-intro__image-wrap">
          {settings.intro_image_url && (
            <img
              alt="A calm, light-filled interior with natural materials"
              className="home-intro__image"
              loading="lazy"
              src={settings.intro_image_url}
            />
          )}
          {settings.home_intro_image_note && (
            <span className="home-intro__image-note">
              {settings.home_intro_image_note}
            </span>
          )}
        </div>
      </ScrollReveal>

      <ScrollReveal as="section" className="home-rooms">
        <div className="page-container">
          <div className="home-section-head home-section-head--dark">
            <div>
              <p className="eyebrow">{settings.home_rooms_eyebrow}</p>
              <h2 className="section-heading">{settings.home_rooms_title}</h2>
            </div>
            <Link className="text-link text-link--light" to="/rooms">
              {settings.home_rooms_cta || "View All Suites"}{" "}
              <span aria-hidden="true">→</span>
            </Link>
          </div>

          <div className="home-rooms__grid">
            {featuredRooms.map((room, index) => (
              <Link
                className="home-room-card"
                key={room.slug}
                to={`/rooms/${room.slug}`}
              >
                <div className="home-room-card__image-wrap">
                  {room.image && (
                    <img alt={room.imageAlt} loading="lazy" src={room.image} />
                  )}
                  <span className="home-room-card__number">
                    {String(index + 1).padStart(2, "0")}
                  </span>
                  {room.price && (
                    <span className="home-room-card__price">
                      <strong>{room.price}</strong>
                      {room.priceUnit && <em>{room.priceUnit}</em>}
                    </span>
                  )}
                  <div className="home-room-card__overlay">
                    <div className="home-room-card__meta">
                      <span>{room.category}</span>
                      <span>
                        {[room.size, room.guests].filter(Boolean).join(" · ")}
                      </span>
                    </div>
                    <h3>{room.name}</h3>
                    <span className="home-room-card__cta">
                      Explore Suite <span aria-hidden="true">→</span>
                    </span>
                  </div>
                </div>
              </Link>
            ))}
          </div>
        </div>
      </ScrollReveal>

      <ScrollReveal as="section" className="home-experiences page-container">
        <div className="home-section-head">
          <div>
            <p className="eyebrow">{settings.home_experiences_eyebrow}</p>
            <h2 className="section-heading">
              {settings.home_experiences_title}
            </h2>
          </div>
          <Link className="text-link" to="/experiences">
            {settings.home_experiences_cta || "All Experiences"}{" "}
            <span aria-hidden="true">→</span>
          </Link>
        </div>

        <div className="home-experiences__grid">
          {featuredExperiences.map((experience) => (
            <article className="home-experience-card" key={experience.number}>
              <div className="home-experience-card__media">
                {experience.image && (
                  <img
                    alt={experience.imageAlt}
                    loading="lazy"
                    src={experience.image}
                  />
                )}
                <span className="home-experience-card__badge">
                  {experience.number}
                </span>
                {experience.price && (
                  <span className="home-experience-card__price">
                    {experience.price}
                  </span>
                )}
              </div>
              <div className="home-experience-card__body">
                <span>
                  {experience.number} / {experience.tag || "SERVICE"}
                </span>
                <h3>{experience.name}</h3>
                {experience.duration && (
                  <div className="home-experience-card__duration">
                    {experience.duration}
                  </div>
                )}
                <p>{experience.description}</p>
                <Link className="home-experience-card__link" to="/experiences">
                  Discover <span aria-hidden="true">→</span>
                </Link>
              </div>
            </article>
          ))}
        </div>
      </ScrollReveal>

      <ScrollReveal as="section" className="home-promises">
        <div className="page-container">
          <div className="home-section-head">
            <div>
              <p className="eyebrow">{settings.home_promises_eyebrow}</p>
              <h2 className="section-heading">
                {settings.home_promises_title}
              </h2>
            </div>
            <Link className="text-link" to="/about">
              {settings.home_promises_cta || "Discover Our Ethos"}{" "}
              <span aria-hidden="true">→</span>
            </Link>
          </div>
          <div className="home-promises__grid">
            <article>
              <span className="home-promises__num">01</span>
              <span className="home-promises__tag">
                {settings.home_promise_one_label}
              </span>
              <h3>{settings.home_promise_one_title}</h3>
              <p>{settings.home_promise_one_copy}</p>
            </article>
            <article>
              <span className="home-promises__num">02</span>
              <span className="home-promises__tag">
                {settings.home_promise_two_label}
              </span>
              <h3>{settings.home_promise_two_title}</h3>
              <p>{settings.home_promise_two_copy}</p>
            </article>
            <article>
              <span className="home-promises__num">03</span>
              <span className="home-promises__tag">
                {settings.home_promise_three_label}
              </span>
              <h3>{settings.home_promise_three_title}</h3>
              <p>{settings.home_promise_three_copy}</p>
            </article>
          </div>
        </div>
      </ScrollReveal>

      <ScrollReveal as="section" className="home-journal page-container">
        <div className="home-journal__image">
          {settings.journal_image_url && (
            <img
              alt="A quiet corner designed for reading and resting"
              loading="lazy"
              src={settings.journal_image_url}
            />
          )}
          {settings.home_journal_image_caption && (
            <span>{settings.home_journal_image_caption}</span>
          )}
        </div>
        <div className="home-journal__copy">
          <p className="eyebrow">{settings.home_journal_eyebrow}</p>
          <h2 className="section-heading">{settings.home_journal_title}</h2>
          <p className="section-copy">{settings.home_journal_copy}</p>
          <Link className="button button-dark" to="/experiences">
            {settings.home_journal_cta || "Explore Experiences"}{" "}
            <span aria-hidden="true">→</span>
          </Link>
        </div>
      </ScrollReveal>

      <ScrollReveal as="section" className="home-host-note">
        <div className="home-host-note__inner">
          <span aria-hidden="true" className="home-host-note__crest">
            ◆
          </span>
          <p className="eyebrow">{settings.home_host_eyebrow}</p>
          <blockquote>“{settings.home_host_note}”</blockquote>
          <span className="home-host-note__signature">
            {settings.home_host_signature}
          </span>
        </div>
      </ScrollReveal>

      {latestPosts.length > 0 && (
        <ScrollReveal as="section" className="home-blog page-container">
          <div className="home-section-head">
            <div>
              <p className="eyebrow">{settings.home_blog_eyebrow}</p>
              <h2 className="section-heading">{settings.home_blog_title}</h2>
            </div>
            <Link className="text-link" to="/blog">
              {settings.home_blog_cta || "Read The Journal"}{" "}
              <span aria-hidden="true">→</span>
            </Link>
          </div>
          <div className="home-blog__grid">
            {latestPosts.map((post) => (
              <article className="home-blog-card" key={post.id || post.slug}>
                <Link
                  className="home-blog-card__media"
                  to={`/blog/${post.slug}`}
                >
                  {post.image && (
                    <img
                      alt={post.imageAlt}
                      loading="lazy"
                      src={post.image}
                    />
                  )}
                  <span>{post.category}</span>
                </Link>
                <div className="home-blog-card__body">
                  <div className="home-blog-card__meta">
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
              </article>
            ))}
          </div>
        </ScrollReveal>
      )}

      {galleryImages.length > 0 && (
        <ScrollReveal as="section" className="home-gallery page-container">
          <div className="home-section-head">
            <div>
              <p className="eyebrow">{settings.home_gallery_eyebrow}</p>
              <h2 className="section-heading">{settings.home_gallery_title}</h2>
            </div>
            <span className="home-gallery__index">
              {settings.home_gallery_index}
            </span>
          </div>
          <div className="home-gallery__grid">
            {galleryImages.map((item, idx) => (
              <figure
                className="home-gallery__tile"
                key={`${idx}-${item.src}`}
              >
                <img alt={item.alt} loading="lazy" src={item.src} />
              </figure>
            ))}
          </div>
        </ScrollReveal>
      )}

      <ScrollReveal as="section" className="home-faq" id="questions">
        <div className="home-faq__inner page-container">
          <div className="home-faq__intro">
            <p className="eyebrow">{settings.home_faq_eyebrow}</p>
            <h2 className="section-heading">{settings.home_faq_title}</h2>
            <p className="section-copy">{settings.home_faq_copy}</p>
            <Link className="button button-dark" to="/contact">
              {settings.home_faq_cta || "Contact Concierge"}{" "}
              <span aria-hidden="true">→</span>
            </Link>
          </div>
          <FaqAccordion items={faqs} />
        </div>
      </ScrollReveal>

      <ScrollReveal
        as="section"
        className="home-closing"
        style={
          settings.closing_image_url
            ? { "--closing-image": `url("${settings.closing_image_url}")` }
            : undefined
        }
      >
        <div className="home-closing__inner">
          <span aria-hidden="true" className="home-closing__crest">
            ◆
          </span>
          <p className="eyebrow">{settings.home_closing_eyebrow}</p>
          <h2>
            {settings.home_closing_line_one}
            <br />
            <em>{settings.home_closing_line_two}</em>
          </h2>
          <Link className="button button-gold" to="/contact">
            {settings.home_closing_cta || "Begin Your Enquiry"}{" "}
            <span aria-hidden="true">→</span>
          </Link>
        </div>
      </ScrollReveal>
    </main>
  );
}
