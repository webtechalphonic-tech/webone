import { useEffect } from "react";
import { useLocation } from "react-router-dom";
import { useHotelContent } from "../context/useHotelContent.js";

function setMetaTag(attrName, attrValue, content) {
  const selector = `meta[${attrName}="${attrValue}"]`;
  let tag = document.head.querySelector(selector);
  if (!content) {
    if (tag) {
      tag.remove();
    }
    return;
  }
  if (!tag) {
    tag = document.createElement("meta");
    tag.setAttribute(attrName, attrValue);
    document.head.appendChild(tag);
  }
  tag.setAttribute("content", content);
}

function setCanonicalLink(href) {
  let link = document.head.querySelector('link[rel="canonical"]');
  if (!href) {
    if (link) {
      link.remove();
    }
    return;
  }
  if (!link) {
    link = document.createElement("link");
    link.setAttribute("rel", "canonical");
    document.head.appendChild(link);
  }
  link.setAttribute("href", href);
}

function setJsonLd(schemaObject) {
  const id = "hotel-cms-jsonld";
  let script = document.getElementById(id);
  if (!schemaObject) {
    if (script) {
      script.remove();
    }
    return;
  }
  if (!script) {
    script = document.createElement("script");
    script.id = id;
    script.type = "application/ld+json";
    document.head.appendChild(script);
  }
  script.textContent = JSON.stringify(schemaObject);
}

function ensureGa4Loaded(measurementId) {
  const cleanId = String(measurementId || "").trim();
  if (!/^G-[A-Z0-9]+$/i.test(cleanId)) {
    return null;
  }

  const scriptId = "hotel-cms-ga4-lib";
  if (!document.getElementById(scriptId)) {
    const lib = document.createElement("script");
    lib.id = scriptId;
    lib.async = true;
    lib.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(cleanId)}`;
    document.head.appendChild(lib);

    window.dataLayer = window.dataLayer || [];
    if (typeof window.gtag !== "function") {
      window.gtag = function gtag() {
        window.dataLayer.push(arguments);
      };
    }
    window.gtag("js", new Date());
    window.gtag("config", cleanId, { send_page_view: false });
  }

  return cleanId;
}

function ensureGtmLoaded(containerId) {
  const cleanId = String(containerId || "").trim();
  if (!/^GTM-[A-Z0-9]+$/i.test(cleanId)) {
    return;
  }

  const scriptId = "hotel-cms-gtm-lib";
  if (document.getElementById(scriptId)) {
    return;
  }

  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({ "gtm.start": Date.now(), event: "gtm.js" });
  const script = document.createElement("script");
  script.id = scriptId;
  script.async = true;
  script.src = `https://www.googletagmanager.com/gtm.js?id=${encodeURIComponent(cleanId)}`;
  document.head.appendChild(script);
}

export default function SeoHead({
  title,
  description,
  keywords,
  image,
  robots = "index, follow",
  canonical,
  type = "website",
  schema = null,
}) {
  const { settings } = useHotelContent();
  const { pathname } = useLocation();

  useEffect(() => {
    const brand = settings.brand_name || "AURELIA";
    const resolvedTitle =
      title || `${brand} | ${settings.site_title_suffix || "Luxury Sanctuary"}`;
    const resolvedDescription =
      description || settings.seo_default_description || "";
    const resolvedImage =
      image || settings.seo_default_og_image || settings.hero_image_url || "";
    const baseSiteUrl = (settings.seo_site_url || window.location.origin).replace(
      /\/+$/,
      "",
    );
    const resolvedCanonical =
      canonical || `${baseSiteUrl}${pathname === "/" ? "" : pathname}`;

    document.title = resolvedTitle;

    setMetaTag("name", "description", resolvedDescription);
    setMetaTag("name", "keywords", keywords || "");
    setMetaTag("name", "robots", robots || "index, follow");
    setMetaTag(
      "name",
      "google-site-verification",
      settings.seo_google_verification || "",
    );

    setMetaTag("property", "og:site_name", brand);
    setMetaTag("property", "og:type", type);
    setMetaTag("property", "og:title", resolvedTitle);
    setMetaTag("property", "og:description", resolvedDescription);
    setMetaTag("property", "og:url", resolvedCanonical);
    setMetaTag("property", "og:image", resolvedImage);

    setMetaTag("name", "twitter:card", "summary_large_image");
    setMetaTag("name", "twitter:title", resolvedTitle);
    setMetaTag("name", "twitter:description", resolvedDescription);
    setMetaTag("name", "twitter:image", resolvedImage);

    setCanonicalLink(resolvedCanonical);

    const sameAs = [
      settings.footer_instagram_url,
      settings.footer_facebook_url,
      settings.footer_pinterest_url,
    ].filter(Boolean);

    const defaultHotelSchema = {
      "@context": "https://schema.org",
      "@type": "Hotel",
      name: settings.footer_copyright_name || brand,
      description: resolvedDescription,
      url: baseSiteUrl,
      image: resolvedImage || undefined,
      priceRange: settings.seo_price_range || "$$$$",
      telephone: settings.contact_phone || settings.footer_phone || undefined,
      email: settings.contact_email || settings.footer_email || undefined,
      address: settings.contact_address || settings.footer_address || undefined,
      sameAs: sameAs.length > 0 ? sameAs : undefined,
    };

    setJsonLd(schema || defaultHotelSchema);

    ensureGtmLoaded(settings.seo_gtm_id);
    const ga4Id = ensureGa4Loaded(settings.seo_ga4_id);
    if (ga4Id && typeof window.gtag === "function") {
      window.gtag("event", "page_view", {
        page_title: resolvedTitle,
        page_location: resolvedCanonical,
        page_path: pathname,
      });
    }
  }, [
    canonical,
    description,
    image,
    keywords,
    pathname,
    robots,
    schema,
    settings,
    title,
    type,
  ]);

  return null;
}
