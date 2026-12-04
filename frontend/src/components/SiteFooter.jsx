import { Link } from "react-router-dom";
import { useHotelContent } from "../context/useHotelContent.js";
import "./SiteFooter.css";

function isExternalUrl(url = "") {
  return /^(https?:\/\/|mailto:|tel:)/i.test(String(url).trim());
}

function normalizeMenuUrl(url = "") {
  const trimmed = String(url).trim();
  if (!trimmed) {
    return "/";
  }
  if (isExternalUrl(trimmed) || trimmed.startsWith("/") || trimmed.startsWith("#")) {
    return trimmed;
  }
  return `/${trimmed}`;
}

function renderFooterLink(item, index, extraClassName = "") {
  const url = normalizeMenuUrl(item.url);
  const newTab = Boolean(item.new_tab);
  const key = `${index}-${url}-${item.label}`;

  if (newTab || isExternalUrl(url)) {
    return (
      <a
        className={extraClassName || undefined}
        href={url}
        key={key}
        rel={newTab ? "noreferrer" : undefined}
        target={newTab ? "_blank" : undefined}
      >
        {item.label}
      </a>
    );
  }

  return (
    <Link className={extraClassName || undefined} key={key} to={url}>
      {item.label}
    </Link>
  );
}

export default function SiteFooter() {
  const { rooms, settings } = useHotelContent();

  const col1Links = Array.isArray(settings.footer_col_1_links)
    ? settings.footer_col_1_links.filter((item) => item && item.label && item.url)
    : [];

  const col2Links = Array.isArray(settings.footer_col_2_links)
    ? settings.footer_col_2_links.filter((item) => item && item.label && item.url)
    : [];

  const showAutoRooms = String(settings.footer_col_2_auto_rooms ?? "1") !== "0";

  const socialLinks = [
    { label: "Instagram", href: settings.footer_instagram_url },
    { label: "Facebook", href: settings.footer_facebook_url },
    { label: "Pinterest", href: settings.footer_pinterest_url },
  ].filter((item) => Boolean(item.href));

  function scrollToTop(event) {
    event.preventDefault();
    window.scrollTo({ top: 0, behavior: "smooth" });
  }

  return (
    <footer className="site-footer">
      <div className="site-footer__container">
        <div className="site-footer__invitation">
          <div>
            <p className="site-footer__eyebrow">{settings.footer_cta_eyebrow}</p>
            <h2>{settings.footer_cta_title}</h2>
          </div>
          <Link className="site-footer__cta" to="/contact">
            {settings.footer_cta_button || "Make a Private Enquiry"}{" "}
            <span aria-hidden="true">→</span>
          </Link>
        </div>

        <div className="site-footer__main">
          <div className="site-footer__brand-block">
            <Link
              aria-label={`${settings.brand_name} home`}
              className={`site-footer__brand${settings.footer_logo_url ? " has-logo" : ""}`}
              to="/"
            >
              {settings.footer_logo_url ? (
                <img
                  alt={settings.brand_name || "Hotel Logo"}
                  className="site-footer__logo-img"
                  src={settings.footer_logo_url}
                />
              ) : (
                settings.brand_name
              )}
            </Link>
            {!settings.footer_logo_url && settings.brand_subtitle && (
              <span className="site-footer__brand-subtitle">
                ◆ {settings.brand_subtitle} ◆
              </span>
            )}
            <p>{settings.footer_tagline}</p>
            {settings.footer_booking_note && (
              <p className="site-footer__booking-note">
                {settings.footer_booking_note}
              </p>
            )}
            {socialLinks.length > 0 && (
              <div className="site-footer__socials">
                {socialLinks.map((social) => (
                  <a
                    href={social.href}
                    key={social.label}
                    rel="noreferrer"
                    target="_blank"
                  >
                    {social.label}
                  </a>
                ))}
              </div>
            )}
          </div>

          <nav
            aria-label={settings.footer_explore_label || "Explore the hotel"}
            className="site-footer__column"
          >
            <span className="site-footer__label">
              {settings.footer_explore_label || "Explore"}
            </span>
            {col1Links.map((item, idx) => renderFooterLink(item, idx))}
          </nav>

          <nav
            aria-label={settings.footer_rooms_label || "Suites & Villas"}
            className="site-footer__column"
          >
            <span className="site-footer__label">
              {settings.footer_rooms_label || "Suites & Villas"}
            </span>
            {showAutoRooms &&
              rooms.slice(0, 4).map((room) => (
                <Link key={room.slug} to={`/rooms/${room.slug}`}>
                  {room.name}
                </Link>
              ))}
            {col2Links.map((item, idx) =>
              renderFooterLink(
                item,
                idx,
                idx === 0 && showAutoRooms ? "site-footer__all-rooms" : "",
              ),
            )}
          </nav>

          <div className="site-footer__column">
            <span className="site-footer__label">
              {settings.footer_contact_label || "Concierge Desk"}
            </span>
            {settings.footer_address && (
              <span>{settings.footer_address}</span>
            )}
            {settings.footer_phone && (
              <a
                href={`tel:${settings.footer_phone.replace(/[^\d+]/g, "")}`}
              >
                {settings.footer_phone}
              </a>
            )}
            {settings.footer_email && (
              <a href={`mailto:${settings.footer_email}`}>
                {settings.footer_email}
              </a>
            )}
            {settings.footer_hours && (
              <span className="site-footer__hours">{settings.footer_hours}</span>
            )}
            <Link to="/contact">Private reservation desk</Link>
            <a
              className="site-footer__top"
              href="#top"
              onClick={scrollToTop}
            >
              Back to top <span aria-hidden="true">↑</span>
            </a>
          </div>
        </div>

        <div aria-hidden="true" className="site-footer__watermark">
          {settings.brand_name}
        </div>

        <div className="site-footer__bottom">
          <span>
            © {new Date().getFullYear()}{" "}
            {settings.footer_copyright_name || `${settings.brand_name} House`}
          </span>
          <span>{settings.footer_bottom_middle}</span>
          <span>{settings.footer_bottom_right}</span>
        </div>
      </div>
    </footer>
  );
}
