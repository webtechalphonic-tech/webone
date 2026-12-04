import { useEffect, useState } from "react";
import { Link, Navigate, useParams } from "react-router-dom";
import ScrollReveal from "../../components/ScrollReveal.jsx";
import SeoHead from "../../components/SeoHead.jsx";
import { useHotelContent } from "../../context/useHotelContent.js";
import "./style.css";

export default function RoomDetails() {
  const { slug } = useParams();
  const { isLoading, rooms, settings } = useHotelContent();
  const room = rooms.find((item) => item.slug === slug);
  const [activePhotoIndex, setActivePhotoIndex] = useState(0);

  useEffect(() => {
    setActivePhotoIndex(0);
  }, [slug]);

  if (!room) {
    if (isLoading) {
      return (
        <main className="page-container room-detail__loading">
          <p className="eyebrow">Preparing your residence</p>
          <p>Loading suite details...</p>
        </main>
      );
    }
    return <Navigate replace to="/rooms" />;
  }

  const gallery =
    room.gallery?.length > 0
      ? room.gallery
      : room.image
        ? [room.image]
        : [];
  const activePhoto = gallery[activePhotoIndex] || room.image || "";
  const otherRooms = rooms.filter((item) => item.slug !== room.slug).slice(0, 2);

  function showPreviousPhoto() {
    setActivePhotoIndex((prev) =>
      prev === 0 ? gallery.length - 1 : prev - 1,
    );
  }

  function showNextPhoto() {
    setActivePhotoIndex((prev) =>
      prev === gallery.length - 1 ? 0 : prev + 1,
    );
  }

  const roomSchema = {
    "@context": "https://schema.org",
    "@type": "HotelRoom",
    name: room.name,
    description: room.seo?.description || room.description,
    image: room.seo?.ogImage || room.image || undefined,
    bed: room.bed || undefined,
    amenityFeature: (room.features || []).map((f) => ({
      "@type": "LocationFeatureSpecification",
      name: f,
      value: true,
    })),
  };

  return (
    <main className="room-detail">
      <SeoHead
        canonical={room.seo?.canonical}
        description={room.seo?.description || room.description}
        image={room.seo?.ogImage || room.image}
        keywords={room.seo?.keywords || `${room.name}, ${room.category}`}
        robots={room.seo?.robots || "index, follow"}
        schema={roomSchema}
        title={room.seo?.title || `${room.name} | ${settings.brand_name}`}
      />
      <section
        aria-label={room.imageAlt}
        className="room-detail__hero"
        role="img"
        style={{
          backgroundImage: room.image ? `url("${room.image}")` : "none",
        }}
      >
        <div className="room-detail__hero-caption">
          <span>◆ {room.category}</span>
          <span>
            {[room.size, room.guests, room.view].filter(Boolean).join(" · ")}
          </span>
        </div>
      </section>

      <section className="room-detail__intro page-container">
        <div>
          <Link className="room-detail__back" to="/rooms">
            ← Back to all suites
          </Link>
          <p className="eyebrow">{settings.room_detail_eyebrow}</p>
          <h1>{room.name}</h1>
          <p className="room-detail__description">{room.description}</p>
          <Link
            className="button button-gold"
            to={`/contact?room=${encodeURIComponent(room.slug)}`}
          >
            {settings.room_detail_cta || "Enquire About This Suite"}{" "}
            <span aria-hidden="true">→</span>
          </Link>
        </div>

        <aside className="room-detail__facts">
          {room.price ? (
            <div className="room-detail__rate-box">
              <span>STARTING RATE</span>
              <strong>{room.price}</strong>
              {room.priceUnit && <em>{room.priceUnit}</em>}
            </div>
          ) : (
            <span className="room-detail__facts-title">
              SUITE SPECIFICATIONS
            </span>
          )}

          <div className="room-detail__fact-row">
            <span>CATEGORY</span>
            <strong>{room.category}</strong>
          </div>
          {room.size && (
            <div className="room-detail__fact-row">
              <span>SPACE</span>
              <strong>{room.size}</strong>
            </div>
          )}
          {room.guests && (
            <div className="room-detail__fact-row">
              <span>OCCUPANCY</span>
              <strong>{room.guests}</strong>
            </div>
          )}
          {room.bed && (
            <div className="room-detail__fact-row">
              <span>BEDDING</span>
              <strong>{room.bed}</strong>
            </div>
          )}
          {room.view && (
            <div className="room-detail__fact-row">
              <span>VIEW</span>
              <strong>{room.view}</strong>
            </div>
          )}
          {!room.price && (
            <div className="room-detail__fact-row">
              <span>RATES</span>
              <strong>
                {settings.room_detail_rates_value ||
                  "Shared personally on request"}
              </strong>
            </div>
          )}
        </aside>
      </section>

      {gallery.length > 1 && (
        <ScrollReveal
          as="section"
          className="room-detail__gallery page-container"
        >
          <div className="room-detail__gallery-head">
            <div>
              <p className="eyebrow">{settings.room_detail_gallery_eyebrow}</p>
              <h2 className="section-heading">
                {settings.room_detail_gallery_title}
              </h2>
            </div>
            <div className="room-detail__gallery-controls">
              <span className="room-detail__gallery-counter">
                {String(activePhotoIndex + 1).padStart(2, "0")} /{" "}
                {String(gallery.length).padStart(2, "0")}
              </span>
              <button
                aria-label="Previous suite photo"
                onClick={showPreviousPhoto}
                type="button"
              >
                ←
              </button>
              <button
                aria-label="Next suite photo"
                onClick={showNextPhoto}
                type="button"
              >
                →
              </button>
            </div>
          </div>

          <div className="room-detail__stage">
            <img
              alt={`${room.name} — view ${activePhotoIndex + 1}`}
              src={activePhoto}
            />
          </div>

          <div className="room-detail__thumbs">
            {gallery.map((photoUrl, idx) => (
              <button
                aria-label={`View photo ${idx + 1}`}
                className={`room-detail__thumb${idx === activePhotoIndex ? " is-active" : ""}`}
                key={`${idx}-${photoUrl}`}
                onClick={() => setActivePhotoIndex(idx)}
                type="button"
              >
                <img alt="" loading="lazy" src={photoUrl} />
              </button>
            ))}
          </div>
        </ScrollReveal>
      )}

      {room.features.length > 0 && (
        <ScrollReveal as="section" className="room-detail__features">
          <div className="page-container">
            <p className="eyebrow">{settings.room_detail_features_eyebrow}</p>
            <h2 className="section-heading">
              {settings.room_detail_features_title}
            </h2>
            <div className="room-detail__feature-list">
              {room.features.map((feature, index) => (
                <div key={`${index}-${feature}`}>
                  <span>{String(index + 1).padStart(2, "0")}</span>
                  <strong>{feature}</strong>
                </div>
              ))}
            </div>
          </div>
        </ScrollReveal>
      )}

      {otherRooms.length > 0 && (
        <ScrollReveal as="section" className="room-detail__more page-container">
          <div className="room-detail__more-head">
            <div>
              <p className="eyebrow">Continue Exploring</p>
              <h2 className="section-heading">Other private residences.</h2>
            </div>
            <Link className="text-link" to="/rooms">
              View all suites <span aria-hidden="true">→</span>
            </Link>
          </div>
          <div className="room-detail__more-grid">
            {otherRooms.map((item) => (
              <Link
                className="room-detail__more-card"
                key={item.slug}
                to={`/rooms/${item.slug}`}
              >
                <div className="room-detail__more-media">
                  {item.image && (
                    <img alt={item.imageAlt} loading="lazy" src={item.image} />
                  )}
                  {item.price && (
                    <span className="room-detail__more-price">
                      {item.price}
                    </span>
                  )}
                </div>
                <div className="room-detail__more-body">
                  <div className="room-detail__more-meta">
                    <span>{item.category}</span>
                    <span>{item.size}</span>
                  </div>
                  <h3>{item.name}</h3>
                </div>
              </Link>
            ))}
          </div>
        </ScrollReveal>
      )}
    </main>
  );
}
