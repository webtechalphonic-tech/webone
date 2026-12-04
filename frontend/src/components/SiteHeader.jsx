import { useEffect, useState } from "react";
import { Link, NavLink, useLocation } from "react-router-dom";
import { useHotelContent } from "../context/useHotelContent.js";
import "./SiteHeader.css";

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

export default function SiteHeader({ onOpenReserve }) {
  const [menuOpen, setMenuOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);
  const { settings } = useHotelContent();
  const { pathname } = useLocation();

  const rawMenu = Array.isArray(settings.header_menu_items)
    ? settings.header_menu_items
    : [];

  const normalizedMenu = rawMenu
    .filter((item) => item && item.label && item.url)
    .map((item, idx) => ({
      key: `${idx}-${item.url}-${item.label}`,
      label: String(item.label).trim(),
      url: normalizeMenuUrl(item.url),
      position: item.position === "right" ? "right" : "left",
      newTab: Boolean(item.new_tab),
    }));

  const leftNav = normalizedMenu.filter((item) => item.position !== "right");
  const rightNav = normalizedMenu.filter((item) => item.position === "right");
  const mobileNav = [...leftNav, ...rightNav];

  const ctaUrl = normalizeMenuUrl(settings.header_cta_url || "/contact");
  const ctaIsExternal = isExternalUrl(ctaUrl);

  useEffect(() => {
    setMenuOpen(false);
  }, [pathname]);

  useEffect(() => {
    function handleScroll() {
      setScrolled(window.scrollY > 28);
    }

    handleScroll();
    window.addEventListener("scroll", handleScroll, { passive: true });
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  useEffect(() => {
    if (!menuOpen) {
      return undefined;
    }

    function handleKeyDown(event) {
      if (event.key === "Escape") {
        setMenuOpen(false);
      }
    }

    document.addEventListener("keydown", handleKeyDown);
    return () => document.removeEventListener("keydown", handleKeyDown);
  }, [menuOpen]);

  function closeMenu() {
    setMenuOpen(false);
  }

  function renderNavItem(item, baseClassName, onClickHandler) {
    if (item.newTab || isExternalUrl(item.url)) {
      return (
        <a
          className={baseClassName}
          href={item.url}
          key={item.key}
          onClick={onClickHandler}
          rel={item.newTab ? "noreferrer" : undefined}
          target={item.newTab ? "_blank" : undefined}
        >
          {item.label}
        </a>
      );
    }

    return (
      <NavLink
        className={({ isActive }) =>
          `${baseClassName}${isActive ? " is-active" : ""}`
        }
        end={item.url === "/"}
        key={item.key}
        onClick={onClickHandler}
        to={item.url}
      >
        {item.label}
      </NavLink>
    );
  }

  return (
    <header
      className={`site-header${scrolled ? " is-scrolled" : ""}${menuOpen ? " is-menu-open" : ""}`}
      id="top"
    >
      {(settings.header_topbar_text ||
        settings.footer_phone ||
        settings.header_availability_text) && (
        <div className="site-topbar">
          <div className="site-topbar__inner">
            <span className="site-topbar__left">
              <span className="site-topbar__diamond" aria-hidden="true">
                ◆
              </span>
              {settings.header_topbar_text}
            </span>
            <div className="site-topbar__right">
              {settings.footer_phone && (
                <a
                  href={`tel:${settings.footer_phone.replace(/[^\d+]/g, "")}`}
                >
                  {settings.footer_phone}
                </a>
              )}
              {settings.header_availability_text && (
                <span className="site-topbar__status">
                  <span className="site-topbar__dot" aria-hidden="true" />
                  {settings.header_availability_text}
                </span>
              )}
            </div>
          </div>
        </div>
      )}

      <div className="site-header__bar">
        <div className="site-header__inner">
          <button
            aria-controls="site-mobile-nav"
            aria-expanded={menuOpen}
            aria-label={menuOpen ? "Close navigation" : "Open navigation"}
            className="site-header__menu-button"
            onClick={() => setMenuOpen((isOpen) => !isOpen)}
            type="button"
          >
            <span />
            <span />
            <span />
          </button>

          <nav aria-label="Primary navigation" className="site-header__nav">
            {leftNav.map((item) =>
              renderNavItem(item, "site-header__nav-link"),
            )}
          </nav>

          <Link
            aria-label={`${settings.brand_name} home`}
            className={`site-header__brand${settings.header_logo_url ? " has-logo" : ""}`}
            onClick={closeMenu}
            to="/"
          >
            {settings.header_logo_url && (
              <img
                alt={settings.brand_name || "Hotel Logo"}
                className="site-header__logo-img"
                src={settings.header_logo_url}
              />
            )}
            {(!settings.header_logo_url ||
              String(settings.header_logo_show_text) === "1") && (
              <>
                <span className="site-header__brand-name">
                  {settings.brand_name}
                </span>
                {settings.brand_subtitle && (
                  <span className="site-header__brand-subtitle">
                    <span aria-hidden="true">◆</span> {settings.brand_subtitle}{" "}
                    <span aria-hidden="true">◆</span>
                  </span>
                )}
              </>
            )}
          </Link>

          <div className="site-header__right">
            <nav
              aria-label="Secondary navigation"
              className="site-header__right-nav"
            >
              {rightNav.map((item) =>
                renderNavItem(item, "site-header__nav-link"),
              )}
            </nav>
            {settings.header_cta_label &&
              (ctaIsExternal ? (
                <a
                  className="site-header__enquire"
                  href={ctaUrl}
                  onClick={closeMenu}
                  rel="noreferrer"
                  target="_blank"
                >
                  {settings.header_cta_label} <span aria-hidden="true">→</span>
                </a>
              ) : onOpenReserve ? (
                <button
                  className="site-header__enquire"
                  onClick={() => {
                    closeMenu();
                    onOpenReserve();
                  }}
                  type="button"
                >
                  {settings.header_cta_label} <span aria-hidden="true">→</span>
                </button>
              ) : (
                <Link
                  className="site-header__enquire"
                  onClick={closeMenu}
                  to={ctaUrl}
                >
                  {settings.header_cta_label} <span aria-hidden="true">→</span>
                </Link>
              ))}
          </div>
        </div>
      </div>

      <nav
        aria-label="Mobile navigation"
        className={`site-header__mobile-drawer${menuOpen ? " is-open" : ""}`}
        id="site-mobile-nav"
      >
        {mobileNav.map((item) =>
          renderNavItem(item, "site-header__mobile-link", closeMenu),
        )}
      </nav>
    </header>
  );
}
