import { useEffect, useState } from "react";
import { useNavigate, useSearchParams } from "react-router-dom";
import SeoHead from "../../components/SeoHead.jsx";
import { useHotelContent } from "../../context/useHotelContent.js";
import { submitHotelInquiry } from "../../services/hotelApi.js";
import "./style.css";

function getTodayIso() {
  const now = new Date();
  const year = now.getFullYear();
  const month = String(now.getMonth() + 1).padStart(2, "0");
  const day = String(now.getDate()).padStart(2, "0");
  return `${year}-${month}-${day}`;
}

export default function Contact() {
  const { contactPage, rooms, settings } = useHotelContent();
  const navigate = useNavigate();
  const [searchParams] = useSearchParams();
  const roomQuery = searchParams.get("room") || "";
  const [selectedRoom, setSelectedRoom] = useState(roomQuery);
  const [arrival, setArrival] = useState(searchParams.get("arrival") || "");
  const [departure, setDeparture] = useState(
    searchParams.get("departure") || "",
  );
  const [guests, setGuests] = useState(searchParams.get("guests") || "");
  const [submission, setSubmission] = useState({
    state: "idle",
    message: "",
  });

  const today = getTodayIso();

  useEffect(() => {
    if (!roomQuery) {
      return;
    }
    const matchingRoom = rooms.find((item) => item.slug === roomQuery);
    if (matchingRoom) {
      setSelectedRoom(matchingRoom.slug);
    }
  }, [roomQuery, rooms]);

  async function handleSubmit(event) {
    event.preventDefault();

    if (arrival && departure && departure <= arrival) {
      setSubmission({
        state: "error",
        message: "Departure date must be after your arrival date.",
      });
      return;
    }

    setSubmission({ state: "pending", message: "" });

    const form = event.currentTarget;
    const formData = new FormData(form);
    const fields = Object.fromEntries(formData.entries());

    try {
      const result = await submitHotelInquiry(fields);
      const matchedRoom = rooms.find((item) => item.slug === fields.room);
      form.reset();
      setArrival("");
      setDeparture("");
      setGuests("");
      setSelectedRoom("");
      setSubmission({ state: "idle", message: "" });
      navigate("/thank-you", {
        state: {
          guestName: fields.name || "",
          guestEmail: fields.email || "",
          guestPhone: fields.phone || "",
          arrival: fields.arrival || "",
          departure: fields.departure || "",
          guests: fields.guests || "",
          roomName: matchedRoom?.name || fields.room || "Concierge Recommendation",
          message: fields.message || "",
          serverMessage: result.message || "",
          emailSent: Boolean(result.email_sent),
          referenceId: `RES-${String(Date.now()).slice(-6)}`,
          source: "contact",
        },
      });
    } catch (error) {
      setSubmission({ state: "error", message: error.message });
    }
  }

  const bannerImage = contactPage?.image || settings.contact_banner_image;
  const address = settings.contact_address || settings.footer_address;
  const phone = settings.contact_phone || settings.footer_phone;
  const email = settings.contact_email || settings.footer_email;
  const hours = settings.contact_hours || settings.footer_hours;
  const whatsapp = settings.contact_whatsapp || "";
  const whatsappHref = whatsapp
    ? `https://wa.me/${whatsapp.replace(/[^\d]/g, "")}`
    : "";

  const hasDirectDetails = Boolean(
    address || phone || email || hours || whatsapp,
  );

  return (
    <main className="contact-page">
      <SeoHead
        description={settings.seo_contact_description}
        image={settings.seo_contact_og_image || bannerImage}
        keywords={settings.seo_contact_keywords}
        robots={settings.seo_contact_robots}
        title={settings.seo_contact_title}
      />

      <section
        className="page-banner contact-banner"
        style={
          bannerImage ? { backgroundImage: `url("${bannerImage}")` } : undefined
        }
      >
        <div className="page-banner__content">
          <p className="eyebrow">{settings.contact_eyebrow}</p>
          <h1>{contactPage?.title || settings.contact_title}</h1>
          <p>{contactPage?.content || settings.contact_copy}</p>
        </div>
      </section>

      <section className="contact-layout page-container">
        <aside className="contact-aside">
          <span className="eyebrow">{settings.contact_aside_eyebrow}</span>
          <h2>{settings.contact_aside_title}</h2>
          <p>{settings.contact_aside_copy}</p>

          {hasDirectDetails && (
            <div className="contact-aside__details">
              {address && (
                <div>
                  <span>ADDRESS</span>
                  <strong>{address}</strong>
                </div>
              )}
              {phone && (
                <div>
                  <span>TELEPHONE</span>
                  <a href={`tel:${phone.replace(/[^\d+]/g, "")}`}>{phone}</a>
                </div>
              )}
              {whatsapp && (
                <div>
                  <span>WHATSAPP CONCIERGE</span>
                  <a href={whatsappHref} rel="noreferrer" target="_blank">
                    {whatsapp} →
                  </a>
                </div>
              )}
              {email && (
                <div>
                  <span>CONCIERGE EMAIL</span>
                  <a href={`mailto:${email}`}>{email}</a>
                </div>
              )}
              {hours && (
                <div>
                  <span>RECEPTION HOURS</span>
                  <strong>{hours}</strong>
                </div>
              )}
            </div>
          )}

          <div className="contact-aside__note">
            <span>{settings.contact_note_label || "RESERVATION POLICY"}</span>
            <p>{settings.contact_note_copy}</p>
          </div>
        </aside>

        <form className="contact-form" onSubmit={handleSubmit}>
          <div aria-hidden="true" className="contact-form__honeypot">
            <label>
              Leave this field empty
              <input autoComplete="off" name="website" tabIndex={-1} />
            </label>
          </div>

          <div className="contact-form__header">
            <span className="eyebrow">Private Reservation Desk</span>
            <h3>Tell us about your stay</h3>
          </div>

          <div className="contact-form__row">
            <label>
              Your name
              <input
                autoComplete="name"
                name="name"
                placeholder="Full name"
                required
              />
            </label>
            <label>
              Email address
              <input
                autoComplete="email"
                name="email"
                placeholder="you@example.com"
                required
                type="email"
              />
            </label>
          </div>

          <div className="contact-form__row">
            <label>
              Phone / WhatsApp (Optional)
              <input
                autoComplete="tel"
                name="phone"
                placeholder="+91 98765 43210"
                type="tel"
              />
            </label>
            <label>
              Guests
              <select
                name="guests"
                onChange={(event) => setGuests(event.target.value)}
                required
                value={guests}
              >
                <option disabled value="">
                  Select guests
                </option>
                <option>1 guest</option>
                <option>2 guests</option>
                <option>3 guests</option>
                <option>4+ guests</option>
              </select>
            </label>
          </div>

          <div className="contact-form__row">
            <label>
              Arrival
              <input
                min={today}
                name="arrival"
                onChange={(event) => setArrival(event.target.value)}
                required
                type="date"
                value={arrival}
              />
            </label>
            <label>
              Departure
              <input
                min={arrival || today}
                name="departure"
                onChange={(event) => setDeparture(event.target.value)}
                required
                type="date"
                value={departure}
              />
            </label>
          </div>

          <label>
            Suite of interest
            <select
              name="room"
              onChange={(event) => setSelectedRoom(event.target.value)}
              value={selectedRoom}
            >
              <option value="">I am open to recommendations</option>
              {rooms.map((room) => (
                <option key={room.slug} value={room.slug}>
                  {room.name}
                  {room.price ? ` — ${room.price}` : ""}
                </option>
              ))}
            </select>
          </label>

          <label>
            A note for our concierge
            <textarea
              name="message"
              placeholder="Special occasions, arrival preferences, or bespoke requests..."
              rows="4"
            />
          </label>

          <div className="contact-form__submit">
            <p>{settings.contact_consent_text}</p>
            <button
              className="button button-gold"
              disabled={submission.state === "pending"}
              type="submit"
            >
              {submission.state === "pending"
                ? "Sending..."
                : settings.contact_submit_label || "Send Private Enquiry"}{" "}
              <span aria-hidden="true">→</span>
            </button>
          </div>

          {submission.message && (
            <p
              className={`contact-form__status is-${submission.state}`}
              role={submission.state === "error" ? "alert" : "status"}
            >
              {submission.message}
            </p>
          )}
        </form>
      </section>

      {settings.contact_map_embed_url && (
        <section className="contact-map page-container">
          <div className="contact-map__frame">
            <iframe
              allowFullScreen
              loading="lazy"
              referrerPolicy="no-referrer-when-downgrade"
              src={settings.contact_map_embed_url}
              title={`${settings.brand_name} location map`}
            />
          </div>
        </section>
      )}
    </main>
  );
}
