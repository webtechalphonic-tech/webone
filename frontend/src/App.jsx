import { useCallback, useEffect, useState } from "react";
import { Link, Route, Routes, useLocation } from "react-router-dom";
import ReservationModal from "./components/ReservationModal.jsx";
import ScrollProgress from "./components/ScrollProgress.jsx";
import SeoHead from "./components/SeoHead.jsx";
import SiteFooter from "./components/SiteFooter.jsx";
import SiteHeader from "./components/SiteHeader.jsx";
import HotelContentProvider from "./context/HotelContentProvider.jsx";
import { useHotelContent } from "./context/useHotelContent.js";
import About from "./pages/about/about.jsx";
import Blog from "./pages/blog/blog.jsx";
import BlogPost from "./pages/blog-post/blog-post.jsx";
import Contact from "./pages/contact/contact.jsx";
import CustomPage from "./pages/custom-page/custom-page.jsx";
import Experiences from "./pages/experiences/experiences.jsx";
import Home from "./pages/home/home.jsx";
import RoomDetails from "./pages/room-details/room-details.jsx";
import Rooms from "./pages/rooms/rooms.jsx";
import ThankYou from "./pages/thank-you/thank-you.jsx";

function ScrollToTop() {
  const { hash, pathname } = useLocation();

  useEffect(() => {
    if (hash) {
      const targetId = decodeURIComponent(hash.slice(1));
      const target = document.getElementById(targetId);
      if (target) {
        target.scrollIntoView({ behavior: "smooth" });
        return;
      }
    }

    window.scrollTo({ top: 0, behavior: "instant" });
  }, [hash, pathname]);

  return null;
}

function NotFound() {
  return (
    <main className="not-found page-container">
      <SeoHead robots="noindex, nofollow" title="Page Not Found" />
      <p className="eyebrow">404 — Page not found</p>
      <h1>This page is not part of the stay.</h1>
      <p className="section-copy">
        The address you followed may have moved, or the sanctuary you are looking
        for lies elsewhere.
      </p>
      <Link className="button button-dark" to="/">
        Return home <span aria-hidden="true">→</span>
      </Link>
    </main>
  );
}

function WordPressNotice() {
  const { errors, isLoading, isConnected } = useHotelContent();

  if (isLoading || isConnected) {
    return null;
  }

  return (
    <div className="wordpress-notice" role="status">
      <div className="wordpress-notice__inner">
        <span>
          WordPress preview mode — activate <strong>Hotel CMS Starter</strong>{" "}
          in WordPress Dashboard to sync live edits.
        </span>
        {errors.length > 0 && (
          <details>
            <summary>Details</summary>
            <ul>
              {errors.map((error, index) => (
                <li key={`${index}-${error}`}>{error}</li>
              ))}
            </ul>
          </details>
        )}
      </div>
    </div>
  );
}

function Website() {
  const { isLoading, settings } = useHotelContent();
  const { pathname } = useLocation();
  const [reserveModalOpen, setReserveModalOpen] = useState(false);

  const handleCloseReserveModal = useCallback(() => {
    setReserveModalOpen(false);
    try {
      sessionStorage.setItem("hotel_popup_dismissed", "1");
    } catch {
      // ignore storage errors
    }
  }, []);

  useEffect(() => {
    if (isLoading) {
      return undefined;
    }
    if (String(settings.popup_auto_open ?? "1") === "0") {
      return undefined;
    }
    if (pathname === "/thank-you" || pathname === "/contact") {
      return undefined;
    }
    try {
      if (sessionStorage.getItem("hotel_popup_dismissed") === "1") {
        return undefined;
      }
    } catch {
      // ignore storage errors
    }

    const delaySeconds = Math.max(
      0,
      Number.parseFloat(settings.popup_delay_seconds ?? "2") || 0,
    );
    const timer = window.setTimeout(() => {
      setReserveModalOpen(true);
    }, delaySeconds * 1000);

    return () => window.clearTimeout(timer);
  }, [isLoading, pathname, settings.popup_auto_open, settings.popup_delay_seconds]);

  useEffect(() => {
    const brand = settings.brand_name || "AURELIA";
    const suffix = settings.site_title_suffix || "Luxury Boutique Sanctuary";
    document.title = `${brand} | ${suffix}`;
  }, [settings.brand_name, settings.site_title_suffix]);

  useEffect(() => {
    if (!settings.site_favicon_url) {
      return;
    }
    let icon = document.head.querySelector('link[rel="icon"]');
    if (!icon) {
      icon = document.createElement("link");
      icon.setAttribute("rel", "icon");
      document.head.appendChild(icon);
    }
    icon.setAttribute("href", settings.site_favicon_url);
  }, [settings.site_favicon_url]);

  return (
    <div
      className="hotel-site"
      style={{
        "--paper": settings.paper_color || "#f5f1e8",
        "--paper-light": settings.surface_color || "#fcfaf5",
        "--ink": settings.ink_color || "#171d1a",
        "--muted": settings.muted_color || "#5f635a",
        "--gold": settings.accent_color || "#c29b59",
        "--forest": settings.dark_color || "#0f231d",
        "--forest-dark": `color-mix(in srgb, ${settings.dark_color || "#0f231d"} 74%, #000)`,
        "--btn-bg": settings.button_bg_color || settings.dark_color || "#0f231d",
        "--btn-text": settings.button_text_color || "#ffffff",
        "--btn-gold-bg": settings.button_gold_bg_color || settings.accent_color || "#c29b59",
        "--btn-gold-text": settings.button_gold_text_color || "#091612",
        "--btn-radius": `${settings.button_radius ?? 0}px`,
        "--header-topbar-bg":
          settings.header_topbar_bg_color || settings.dark_color || "#0f231d",
        "--header-topbar-text": settings.header_topbar_text_color || "#f5f1e8",
        "--header-bg": settings.header_bg_color || "#fcfaf5",
        "--header-text": settings.header_text_color || "#171d1a",
        "--header-nav-size": `${settings.header_nav_font_size || 10.5}px`,
        "--header-cta-bg":
          settings.header_cta_bg_color || settings.dark_color || "#0f231d",
        "--header-cta-text": settings.header_cta_text_color || "#ffffff",
        "--header-logo-height": `${settings.header_logo_height || 40}px`,
        "--footer-bg": settings.footer_bg_color || "#0b1915",
        "--footer-text": settings.footer_text_color || "#f5f1e8",
        "--footer-accent": settings.footer_accent_color || "#d9bb80",
        "--footer-heading-size": `${settings.footer_heading_size || 10}px`,
        "--footer-link-size": `${settings.footer_link_size || 13.5}px`,
        "--footer-logo-height": `${settings.footer_logo_height || 46}px`,
        "--display": `"${settings.display_font || "Cinzel"}", Georgia, serif`,
        "--serif": `"${settings.heading_font || "Cormorant Garamond"}", Georgia, serif`,
        "--sans": `"${settings.body_font || "Plus Jakarta Sans"}", Arial, sans-serif`,
        "--body-size": `${settings.body_font_size || 15.5}px`,
        "--body-lh": String(settings.body_line_height || 1.7),
        "--hero-title-max": `${settings.hero_title_size || 136}px`,
        "--page-title-max": `${settings.page_title_size || 88}px`,
        "--section-heading-max": `${settings.section_heading_size || 68}px`,
        "--eyebrow-size": `${settings.eyebrow_size || 10.5}px`,
        "--heading-weight": String(settings.heading_font_weight || 400),
        "--heading-tracking": `${settings.heading_letter_spacing ?? -0.02}em`,
        "--nav-tracking": `${settings.nav_letter_spacing ?? 0.2}em`,
        "--brand-wordmark-size": `${settings.brand_wordmark_size || 26}px`,
      }}
    >
      <ScrollProgress />
      <ScrollToTop />
      <SiteHeader onOpenReserve={() => setReserveModalOpen(true)} />
      <WordPressNotice />
      <Routes>
        <Route path="/" element={<Home />} />
        <Route path="/rooms" element={<Rooms />} />
        <Route path="/rooms/:slug" element={<RoomDetails />} />
        <Route path="/experiences" element={<Experiences />} />
        <Route path="/blog" element={<Blog />} />
        <Route path="/blog/:slug" element={<BlogPost />} />
        <Route path="/about" element={<About />} />
        <Route path="/contact" element={<Contact />} />
        <Route path="/thank-you" element={<ThankYou />} />
        <Route path="/page/:slug" element={<CustomPage />} />
        <Route path="*" element={<NotFound />} />
      </Routes>
      <SiteFooter />
      <ReservationModal
        isOpen={reserveModalOpen}
        onClose={handleCloseReserveModal}
      />
    </div>
  );
}

export default function App() {
  return (
    <HotelContentProvider>
      <Website />
    </HotelContentProvider>
  );
}
