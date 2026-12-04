import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import ScrollReveal from "../../components/ScrollReveal.jsx";
import SeoHead from "../../components/SeoHead.jsx";
import { useHotelContent } from "../../context/useHotelContent.js";
import "./style.css";

export default function Rooms() {
  const { rooms, settings } = useHotelContent();
  const allLabel = settings.rooms_filter_all_label || "All Suites";
  const [activeFilter, setActiveFilter] = useState(allLabel);

  useEffect(() => {
    setActiveFilter((current) =>
      current === "All Suites" ||
      current === "All stays" ||
      !rooms.some((r) => r.category === current)
        ? allLabel
        : current,
    );
  }, [allLabel, rooms]);

  const filters = [
    allLabel,
    ...new Set(rooms.map((room) => room.category).filter(Boolean)),
  ];
  const filteredRooms =
    activeFilter === allLabel
      ? rooms
      : rooms.filter((room) => room.category === activeFilter);

  return (
    <main className="rooms-page">
      <SeoHead
        description={settings.seo_rooms_description}
        image={settings.seo_rooms_og_image || settings.rooms_banner_image}
        keywords={settings.seo_rooms_keywords}
        robots={settings.seo_rooms_robots}
        title={settings.seo_rooms_title}
      />
      <section
        className="page-banner rooms-banner"
        style={
          settings.rooms_banner_image
            ? { backgroundImage: `url("${settings.rooms_banner_image}")` }
            : undefined
        }
      >
        <div className="page-banner__content">
          <p className="eyebrow">{settings.rooms_banner_eyebrow}</p>
          <h1>{settings.rooms_banner_title}</h1>
          <p>{settings.rooms_banner_copy}</p>
        </div>
      </section>

      <section className="rooms-collection page-container">
        <div className="rooms-collection__heading">
          <div>
            <p className="eyebrow">{settings.rooms_collection_eyebrow}</p>
            <h2 className="section-heading">
              {settings.rooms_collection_title}
            </h2>
          </div>
          <span className="rooms-collection__count">
            {String(filteredRooms.length).padStart(2, "0")} PRIVATE RESIDENCES
          </span>
        </div>

        <div aria-label="Filter rooms" className="rooms-filters">
          {filters.map((filter) => (
            <button
              aria-pressed={activeFilter === filter}
              className={activeFilter === filter ? "is-active" : ""}
              key={filter}
              onClick={() => setActiveFilter(filter)}
              type="button"
            >
              {filter}
            </button>
          ))}
        </div>

        <div className="rooms-grid">
          {filteredRooms.map((room, index) => (
            <ScrollReveal
              as="article"
              className="rooms-card"
              delay={(index % 2) * 80}
              key={room.slug}
            >
              <Link
                aria-label={`View ${room.name}`}
                className="rooms-card__image"
                to={`/rooms/${room.slug}`}
              >
                {room.image && (
                  <img alt={room.imageAlt} loading="lazy" src={room.image} />
                )}
                <span className="rooms-card__num">
                  {String(index + 1).padStart(2, "0")}
                </span>
                {room.price && (
                  <span className="rooms-card__price">
                    <strong>{room.price}</strong>
                    {room.priceUnit && <em>{room.priceUnit}</em>}
                  </span>
                )}
                {room.gallery?.length > 1 && (
                  <span className="rooms-card__photos">
                    {room.gallery.length} Photos
                  </span>
                )}
                <span className="rooms-card__arrow" aria-hidden="true">
                  →
                </span>
              </Link>
              <div className="rooms-card__details">
                <div className="rooms-card__meta">
                  <span>{room.category}</span>
                  <span>
                    {[room.size, room.guests, room.bed]
                      .filter(Boolean)
                      .join(" · ")}
                  </span>
                </div>
                <h2>
                  <Link to={`/rooms/${room.slug}`}>{room.name}</Link>
                </h2>
                <p>{room.description}</p>
                {room.features?.length > 0 && (
                  <div className="rooms-card__tags">
                    {room.features.slice(0, 4).map((feat, idx) => (
                      <span key={`${idx}-${feat}`}>{feat}</span>
                    ))}
                  </div>
                )}
                <div className="rooms-card__actions">
                  <Link className="text-link" to={`/rooms/${room.slug}`}>
                    Explore Suite <span aria-hidden="true">→</span>
                  </Link>
                  <Link
                    className="button button-dark rooms-card__btn"
                    to={`/contact?room=${encodeURIComponent(room.slug)}`}
                  >
                    Enquire
                  </Link>
                </div>
              </div>
            </ScrollReveal>
          ))}
        </div>

        {filteredRooms.length === 0 && (
          <p className="rooms-empty">
            No rooms are published yet. Add and publish a room in the WordPress
            Hotel Rooms menu to show it here.
          </p>
        )}

        <p className="rooms-collection__note">
          {settings.rooms_collection_note}
        </p>
      </section>
    </main>
  );
}
