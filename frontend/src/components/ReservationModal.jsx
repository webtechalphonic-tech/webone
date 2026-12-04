import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";
import { useHotelContent } from "../context/useHotelContent.js";
import { submitHotelInquiry } from "../services/hotelApi.js";
import "./ReservationModal.css";

function getTodayIso() {
  const now = new Date();
  const year = now.getFullYear();
  const month = String(now.getMonth() + 1).padStart(2, "0");
  const day = String(now.getDate()).padStart(2, "0");
  return `${year}-${month}-${day}`;
}

export default function ReservationModal({ isOpen, onClose }) {
  const { rooms, settings } = useHotelContent();
  const navigate = useNavigate();
  const [arrival, setArrival] = useState("");
  const [departure, setDeparture] = useState("");
  const [guests, setGuests] = useState("2 guests");
  const [selectedRoom, setSelectedRoom] = useState("");
  const [status, setStatus] = useState({ state: "idle", message: "" });

  const today = getTodayIso();

  useEffect(() => {
    if (!isOpen) {
      return undefined;
    }

    const previousOverflow = document.body.style.overflow;
    document.body.style.overflow = "hidden";

    function handleKeyDown(event) {
      if (event.key === "Escape") {
        onClose();
      }
    }

    document.addEventListener("keydown", handleKeyDown);
    return () => {
      document.body.style.overflow = previousOverflow;
      document.removeEventListener("keydown", handleKeyDown);
    };
  }, [isOpen, onClose]);

  if (!isOpen) {
    return null;
  }

  async function handleSubmit(event) {
    event.preventDefault();

    if (arrival && departure && departure <= arrival) {
      setStatus({
        state: "error",
        message: "Departure date must be after your arrival date.",
      });
      return;
    }

    setStatus({ state: "pending", message: "" });

    const form = event.currentTarget;
    const formData = new FormData(form);
    const fields = Object.fromEntries(formData.entries());

    try {
      const result = await submitHotelInquiry(fields);
      const matchedRoom = rooms.find((item) => item.slug === fields.room);

      form.reset();
      setArrival("");
      setDeparture("");
      setGuests("2 guests");
      setSelectedRoom("");
      setStatus({ state: "idle", message: "" });
      onClose(true);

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
          source: "popup",
        },
      });
    } catch (error) {
      setStatus({ state: "error", message: error.message });
    }
  }

  const sideImage =
    settings.popup_image_url ||
    settings.rooms_banner_image ||
    settings.hero_image_url;
  const conciergePhone = settings.contact_phone || settings.footer_phone;
  const conciergeEmail = settings.contact_email || settings.footer_email;

  return (
    <div
      aria-labelledby="reservation-modal-title"
      aria-modal="true"
      className="reserve-modal"
      onClick={(event) => {
        if (event.target === event.currentTarget) {
          onClose();
        }
      }}
      role="dialog"
    >
      <div className="reserve-modal__dialog">
        <button
          aria-label="Close reservation popup"
          className="reserve-modal__close"
          onClick={() => onClose()}
          type="button"
        >
          ✕
        </button>

        <aside
          className="reserve-modal__visual"
          style={
            sideImage ? { backgroundImage: `url("${sideImage}")` } : undefined
          }
        >
          <div className="reserve-modal__visual-scrim" />
          <div className="reserve-modal__visual-frame" aria-hidden="true" />
          <div className="reserve-modal__visual-content">
            <div className="reserve-modal__crest">
              {settings.footer_logo_url ? (
                <img
                  alt={settings.brand_name || "Hotel"}
                  className="reserve-modal__crest-logo"
                  src={settings.footer_logo_url}
                />
              ) : (
                <>
                  <span className="reserve-modal__crest-name">
                    {settings.brand_name}
                  </span>
                  {settings.brand_subtitle && (
                    <span className="reserve-modal__crest-sub">
                      ◆ {settings.brand_subtitle} ◆
                    </span>
                  )}
                </>
              )}
            </div>

            <div className="reserve-modal__visual-copy">
              <p className="eyebrow">
                {settings.popup_eyebrow || "Private Concierge Desk"}
              </p>
              <h2 id="reservation-modal-title">
                {settings.popup_title || "Reserve your private sanctuary."}
              </h2>
              <p>{settings.popup_subtitle}</p>
            </div>

            <div className="reserve-modal__privileges">
              {settings.popup_privilege_note && (
                <p className="reserve-modal__privilege-badge">
                  <span aria-hidden="true">◆</span>{" "}
                  {settings.popup_privilege_note}
                </p>
              )}
              {(conciergePhone || conciergeEmail) && (
                <div className="reserve-modal__direct">
                  {conciergePhone && <span>{conciergePhone}</span>}
                  {conciergeEmail && <span>{conciergeEmail}</span>}
                </div>
              )}
            </div>
          </div>
        </aside>

        <div className="reserve-modal__form-pane">
          <div className="reserve-modal__form-head">
            <span className="eyebrow">Private Enquiry</span>
            <h3>Tell us your preferred dates</h3>
          </div>

          <form className="reserve-modal__form" onSubmit={handleSubmit}>
            <div aria-hidden="true" className="reserve-modal__honeypot">
              <label>
                Website
                <input autoComplete="off" name="website" tabIndex={-1} />
              </label>
            </div>

            <div className="reserve-modal__row">
              <label>
                Full Name *
                <input
                  autoComplete="name"
                  name="name"
                  placeholder="Your full name"
                  required
                />
              </label>
              <label>
                Email Address *
                <input
                  autoComplete="email"
                  name="email"
                  placeholder="you@example.com"
                  required
                  type="email"
                />
              </label>
            </div>

            <div className="reserve-modal__row">
              <label>
                Phone / WhatsApp
                <input
                  autoComplete="tel"
                  name="phone"
                  placeholder="+91 98765 43210"
                  type="tel"
                />
              </label>
              <label>
                Guests *
                <select
                  name="guests"
                  onChange={(event) => setGuests(event.target.value)}
                  required
                  value={guests}
                >
                  <option>1 guest</option>
                  <option>2 guests</option>
                  <option>3 guests</option>
                  <option>4+ guests</option>
                </select>
              </label>
            </div>

            <div className="reserve-modal__row">
              <label>
                Arrival Date *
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
                Departure Date *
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
              Suite of Interest
              <select
                name="room"
                onChange={(event) => setSelectedRoom(event.target.value)}
                value={selectedRoom}
              >
                <option value="">Open to concierge recommendation</option>
                {rooms.map((room) => (
                  <option key={room.slug} value={room.slug}>
                    {room.name}
                    {room.price ? ` — ${room.price}` : ""}
                  </option>
                ))}
              </select>
            </label>

            <label>
              Bespoke Requests (Optional)
              <textarea
                name="message"
                placeholder="Celebrations, airport transfer, spa ritual, or suite preferences..."
                rows="2"
              />
            </label>

            {status.message && (
              <p className="reserve-modal__error" role="alert">
                {status.message}
              </p>
            )}

            <button
              className="button button-gold reserve-modal__submit"
              disabled={status.state === "pending"}
              type="submit"
            >
              {status.state === "pending"
                ? "Sending to Concierge..."
                : settings.popup_submit_label || "Request Private Reservation"}{" "}
              <span aria-hidden="true">→</span>
            </button>

            <p className="reserve-modal__note">
              No online prepayment required. Your stay is personally confirmed
              by our concierge.
            </p>
          </form>
        </div>
      </div>
    </div>
  );
}
