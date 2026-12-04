import { Link, useLocation } from "react-router-dom";
import ScrollReveal from "../../components/ScrollReveal.jsx";
import SeoHead from "../../components/SeoHead.jsx";
import { useHotelContent } from "../../context/useHotelContent.js";
import "./style.css";

function formatDisplayDate(isoDate) {
  if (!isoDate) {
    return "";
  }
  const date = new Date(`${isoDate}T00:00:00`);
  if (Number.isNaN(date.getTime())) {
    return isoDate;
  }
  return date.toLocaleDateString("en-US", {
    weekday: "short",
    month: "long",
    day: "numeric",
    year: "numeric",
  });
}

export default function ThankYou() {
  const { settings } = useHotelContent();
  const { state } = useLocation();
  const summary = state && typeof state === "object" ? state : null;

  const phone = settings.contact_phone || settings.footer_phone;
  const email = settings.contact_email || settings.footer_email;
  const whatsapp = settings.contact_whatsapp || "";
  const whatsappHref = whatsapp
    ? `https://wa.me/${whatsapp.replace(/[^\d]/g, "")}`
    : "";

  const steps = [
    {
      num: "01",
      text:
        settings.thankyou_step_1 ||
        "Our concierge checks bespoke suite availability and seasonal privileges for your dates.",
    },
    {
      num: "02",
      text:
        settings.thankyou_step_2 ||
        "You receive a personal reply via email with tailored rates and suite recommendations.",
    },
    {
      num: "03",
      text:
        settings.thankyou_step_3 ||
        "Once confirmed, your dedicated host arranges transfers, dining, and spa rituals.",
    },
  ];

  const bannerImage =
    settings.closing_image_url ||
    settings.contact_banner_image ||
    settings.hero_image_url;

  return (
    <main className="thankyou-page">
      <SeoHead
        description={settings.thankyou_message}
        robots="noindex, nofollow"
        title={`Enquiry Confirmed | ${settings.brand_name || "AURELIA"}`}
      />

      <section
        className="thankyou-hero"
        style={
          bannerImage ? { backgroundImage: `url("${bannerImage}")` } : undefined
        }
      >
        <div className="thankyou-hero__scrim" />
        <div className="thankyou-hero__frame" aria-hidden="true" />

        <div className="thankyou-hero__inner page-container">
          <div className="thankyou-hero__seal" aria-hidden="true">
            <svg
              fill="none"
              height="28"
              stroke="currentColor"
              strokeLinecap="round"
              strokeLinejoin="round"
              strokeWidth="1.6"
              viewBox="0 0 24 24"
              width="28"
            >
              <polyline points="20 6 9 17 4 12" />
            </svg>
          </div>

          <p className="eyebrow">
            {settings.thankyou_eyebrow || "Enquiry Confirmed"}
          </p>

          <h1>
            {summary?.guestName
              ? `Thank you, ${summary.guestName}.`
              : settings.thankyou_title ||
                "Thank you. Your stay request is with our concierge."}
          </h1>

          {summary?.guestName && (
            <p className="thankyou-hero__subtitle">
              {settings.thankyou_title ||
                "Your private stay request is now with our concierge desk."}
            </p>
          )}

          <p className="thankyou-hero__copy">
            {summary?.serverMessage || settings.thankyou_message}
          </p>

          {summary?.referenceId && (
            <div className="thankyou-hero__ref">
              <span>CONCIERGE REFERENCE</span>
              <strong>{summary.referenceId}</strong>
            </div>
          )}

          <div className="thankyou-hero__actions">
            <Link className="button button-gold" to="/rooms">
              {settings.thankyou_cta_primary || "Explore Our Suites"}{" "}
              <span aria-hidden="true">→</span>
            </Link>
            <Link className="button button-light" to="/">
              {settings.thankyou_cta_secondary || "Return to Sanctuary"}
            </Link>
          </div>
        </div>
      </section>

      <section className="thankyou-content page-container">
        {summary && (
          <ScrollReveal className="thankyou-dossier">
            <div className="thankyou-dossier__head">
              <div>
                <p className="eyebrow">Reservation Dossier</p>
                <h2>Your Private Enquiry Summary</h2>
              </div>
              {summary.referenceId && (
                <span className="thankyou-dossier__badge">
                  {summary.referenceId}
                </span>
              )}
            </div>

            <div className="thankyou-dossier__grid">
              {summary.guestName && (
                <div className="thankyou-dossier__item">
                  <span>PRIMARY GUEST</span>
                  <strong>{summary.guestName}</strong>
                </div>
              )}
              {summary.guestEmail && (
                <div className="thankyou-dossier__item">
                  <span>CONFIRMATION EMAIL</span>
                  <strong>{summary.guestEmail}</strong>
                </div>
              )}
              {summary.roomName && (
                <div className="thankyou-dossier__item">
                  <span>SUITE OF INTEREST</span>
                  <strong>{summary.roomName}</strong>
                </div>
              )}
              {summary.guests && (
                <div className="thankyou-dossier__item">
                  <span>PARTY SIZE</span>
                  <strong>{summary.guests}</strong>
                </div>
              )}
              {summary.arrival && (
                <div className="thankyou-dossier__item">
                  <span>ARRIVAL DATE</span>
                  <strong>{formatDisplayDate(summary.arrival)}</strong>
                </div>
              )}
              {summary.departure && (
                <div className="thankyou-dossier__item">
                  <span>DEPARTURE DATE</span>
                  <strong>{formatDisplayDate(summary.departure)}</strong>
                </div>
              )}
            </div>

            {summary.message && (
              <div className="thankyou-dossier__note">
                <span>YOUR NOTE TO OUR CONCIERGE</span>
                <p>“{summary.message}”</p>
              </div>
            )}
          </ScrollReveal>
        )}

        <ScrollReveal className="thankyou-steps">
          <div className="thankyou-steps__head">
            <p className="eyebrow">The Concierge Process</p>
            <h2 className="section-heading">What happens next.</h2>
          </div>

          <div className="thankyou-steps__grid">
            {steps.map((step) => (
              <div className="thankyou-step-card" key={step.num}>
                <span className="thankyou-step-card__num">{step.num}</span>
                <p>{step.text}</p>
              </div>
            ))}
          </div>
        </ScrollReveal>

        {(phone || email || whatsapp) && (
          <ScrollReveal className="thankyou-concierge-bar">
            <div>
              <p className="eyebrow">Need Immediate Assistance?</p>
              <h3>Speak directly with our personal reservation desk.</h3>
            </div>
            <div className="thankyou-concierge-bar__links">
              {phone && (
                <a
                  className="button button-outline"
                  href={`tel:${phone.replace(/[^\d+]/g, "")}`}
                >
                  {phone}
                </a>
              )}
              {whatsapp && (
                <a
                  className="button button-dark"
                  href={whatsappHref}
                  rel="noreferrer"
                  target="_blank"
                >
                  WhatsApp Concierge →
                </a>
              )}
              {email && (
                <a className="text-link" href={`mailto:${email}`}>
                  {email} <span aria-hidden="true">→</span>
                </a>
              )}
            </div>
          </ScrollReveal>
        )}
      </section>
    </main>
  );
}
