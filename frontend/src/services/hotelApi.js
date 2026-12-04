import {
  defaultHotelSettings,
  hotelExperiences,
  hotelPosts,
  hotelRooms,
} from "../data/hotel.js";

const API_BASE = (
  import.meta.env.VITE_WORDPRESS_API_URL || "/wp-api/wp/v2"
).replace(/\/+$/, "");
const API_ROOT = API_BASE.replace(/\/wp\/v2$/, "");

function stripMarkup(markup = "") {
  const parsed = new DOMParser().parseFromString(markup, "text/html");
  return parsed.body.textContent?.trim() || "";
}

function extractParagraphs(markup = "") {
  const parsed = new DOMParser().parseFromString(markup, "text/html");
  const blocks = Array.from(
    parsed.body.querySelectorAll("p, h2, h3, blockquote, li"),
  )
    .map((el) => el.textContent?.trim() || "")
    .filter(Boolean);

  if (blocks.length > 0) {
    return blocks;
  }

  const fallback = parsed.body.textContent?.trim() || "";
  return fallback ? [fallback] : [];
}

function formatPostDate(isoDate) {
  if (!isoDate) {
    return "";
  }
  const date = new Date(isoDate);
  if (Number.isNaN(date.getTime())) {
    return "";
  }
  return date.toLocaleDateString("en-US", {
    month: "long",
    day: "numeric",
    year: "numeric",
  });
}

function estimateReadTime(text = "") {
  const words = text.split(/\s+/).filter(Boolean).length;
  const minutes = Math.max(1, Math.round(words / 200));
  return `${minutes} min read`;
}

function getFeaturedImage(item) {
  const media = item?._embedded?.["wp:featuredmedia"]?.[0];
  const fallbackCover = item?.meta?.hotel_cover_image_url || "";
  return {
    image: media?.source_url || fallbackCover,
    imageAlt: media?.alt_text || stripMarkup(item?.title?.rendered || ""),
  };
}

async function getJson(url) {
  const response = await fetch(url);
  if (!response.ok) {
    throw new Error(
      `WordPress request failed (${response.status}) for ${url}. Check the Hotel CMS plugin and API URL.`,
    );
  }

  return response.json();
}

async function getCollection(endpoint) {
  const data = await getJson(
    `${API_BASE}/${endpoint}?per_page=50&_embed=1`,
  );
  if (!Array.isArray(data)) {
    throw new Error(`WordPress returned an invalid ${endpoint} collection.`);
  }
  return data;
}

function extractSeoMeta(meta = {}) {
  return {
    title: meta.hotel_seo_title || "",
    description: meta.hotel_seo_description || "",
    keywords: meta.hotel_seo_keywords || "",
    canonical: meta.hotel_seo_canonical || "",
    ogImage: meta.hotel_seo_og_image || "",
    robots: meta.hotel_seo_robots || "index, follow",
  };
}

function normalizeRoom(item, index) {
  const image = getFeaturedImage(item);
  const meta = item.meta || {};
  const description =
    stripMarkup(item.excerpt?.rendered) ||
    stripMarkup(item.content?.rendered);
  const rawFeatures = meta.hotel_room_features || "";
  const rawGallery = meta.hotel_room_gallery || "";

  const extraGallery = String(rawGallery)
    .split(/[\r\n,]+/)
    .map((url) => url.trim())
    .filter(Boolean);

  const gallery = [
    ...new Set([image.image, ...extraGallery].filter(Boolean)),
  ];

  return {
    slug: item.slug,
    name: stripMarkup(item.title?.rendered) || "Hotel Suite",
    category: meta.hotel_room_type || "Suites",
    price: meta.hotel_room_price || "",
    priceUnit: meta.hotel_room_price_unit || "",
    size: meta.hotel_room_size || "",
    guests: meta.hotel_room_guests || "",
    bed: meta.hotel_room_bed || "",
    view: meta.hotel_room_view || "",
    description,
    image: image.image || gallery[0] || "",
    imageAlt: image.imageAlt,
    gallery,
    features: Array.isArray(rawFeatures)
      ? rawFeatures
      : String(rawFeatures)
          .split(/[,\r\n]+/)
          .map((feature) => feature.trim())
          .filter(Boolean),
    seo: extractSeoMeta(meta),
    order: index,
  };
}

function normalizeExperience(item, index) {
  const image = getFeaturedImage(item);
  const meta = item.meta || {};
  return {
    number: String(index + 1).padStart(2, "0"),
    tag: meta.hotel_experience_tag || "",
    duration: meta.hotel_experience_duration || "",
    price: meta.hotel_experience_price || "",
    name: stripMarkup(item.title?.rendered) || "Hotel service",
    description:
      stripMarkup(item.excerpt?.rendered) ||
      stripMarkup(item.content?.rendered),
    image: image.image,
    imageAlt: image.imageAlt,
    seo: extractSeoMeta(meta),
  };
}

function normalizeFaq(item) {
  return {
    id: item.id,
    question: stripMarkup(item.title?.rendered),
    answer:
      stripMarkup(item.content?.rendered) ||
      stripMarkup(item.excerpt?.rendered),
  };
}

function normalizePost(item) {
  const image = getFeaturedImage(item);
  const categories = item?._embedded?.["wp:term"]?.[0];
  const categoryName =
    Array.isArray(categories) && categories[0]?.name
      ? stripMarkup(categories[0].name)
      : "Journal";
  const authorName =
    item?._embedded?.author?.[0]?.name || "Editorial Desk";
  const paragraphs = extractParagraphs(item.content?.rendered);
  const fullText = paragraphs.join(" ");
  const rawExcerpt = stripMarkup(item.excerpt?.rendered);

  return {
    id: item.id,
    slug: item.slug,
    title: stripMarkup(item.title?.rendered) || "Journal Dispatch",
    category: categoryName,
    date: formatPostDate(item.date),
    readTime: estimateReadTime(fullText || rawExcerpt),
    author: authorName,
    image: image.image,
    imageAlt: image.imageAlt,
    excerpt: rawExcerpt || paragraphs[0] || "",
    paragraphs,
    seo: extractSeoMeta(item.meta || {}),
  };
}

function normalizePage(item) {
  if (!item) {
    return null;
  }

  const image = getFeaturedImage(item);
  const paragraphs = extractParagraphs(item.content?.rendered);
  const rawExcerpt = stripMarkup(item.excerpt?.rendered);

  return {
    id: item.id,
    slug: item.slug,
    title: stripMarkup(item.title?.rendered) || "Page",
    excerpt: rawExcerpt || paragraphs[0] || "",
    content: stripMarkup(item.content?.rendered),
    paragraphs,
    image: image.image,
    imageAlt: image.imageAlt,
    date: formatPostDate(item.modified || item.date),
    seo: extractSeoMeta(item.meta || {}),
  };
}

const ARRAY_SETTING_KEYS = new Set([
  "header_menu_items",
  "footer_col_1_links",
  "footer_col_2_links",
]);

function mergeSettings(rawSettings) {
  if (!rawSettings || typeof rawSettings !== "object") {
    return { ...defaultHotelSettings };
  }

  const merged = { ...defaultHotelSettings };
  for (const [key, value] of Object.entries(rawSettings)) {
    if (value === null || value === undefined) {
      continue;
    }
    if (ARRAY_SETTING_KEYS.has(key)) {
      if (Array.isArray(value)) {
        merged[key] = value;
      }
      continue;
    }
    merged[key] = value;
  }
  return merged;
}

export async function fetchHotelContent() {
  const results = await Promise.allSettled([
    getCollection("hotel_room"),
    getCollection("hotel_experience"),
    getCollection("hotel_faq"),
    getJson(`${API_ROOT}/hotel/v1/settings`),
    getCollection("pages"),
    getCollection("posts"),
  ]);

  const errors = [
    ...new Set(
      results
        .filter((result) => result.status === "rejected")
        .map((result) => result.reason.message),
    ),
  ];

  const rooms =
    results[0].status === "fulfilled" && results[0].value.length > 0
      ? results[0].value.map(normalizeRoom)
      : results[0].status === "fulfilled"
        ? []
        : hotelRooms;

  const experiences =
    results[1].status === "fulfilled"
      ? results[1].value.map(normalizeExperience)
      : hotelExperiences;

  const faqs =
    results[2].status === "fulfilled"
      ? results[2].value.map(normalizeFaq)
      : [];

  const settings =
    results[3].status === "fulfilled"
      ? mergeSettings(results[3].value)
      : { ...defaultHotelSettings };

  const pages =
    results[4].status === "fulfilled"
      ? results[4].value.map(normalizePage).filter(Boolean)
      : [];

  const aboutPage = pages.find((page) => page.slug === "about") || null;
  const contactPage = pages.find((page) => page.slug === "contact") || null;

  const posts =
    results[5].status === "fulfilled"
      ? results[5].value.map(normalizePost)
      : hotelPosts;

  return {
    rooms,
    experiences,
    faqs,
    posts,
    pages,
    settings,
    aboutPage,
    contactPage,
    errors,
    isConnected: errors.length === 0,
  };
}

export async function submitHotelInquiry(fields) {
  let response;
  try {
    response = await fetch(`${API_ROOT}/hotel/v1/inquiries`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(fields),
    });
  } catch {
    throw new Error(
      "Unable to reach the reservation desk right now. Please check your connection and try again.",
    );
  }

  let result = null;
  const contentType = response.headers.get("content-type") || "";
  if (contentType.includes("application/json")) {
    try {
      result = await response.json();
    } catch {
      result = null;
    }
  }

  if (!response.ok) {
    throw new Error(
      result?.message ||
        `Could not submit your enquiry (HTTP ${response.status}). Please try again later.`,
    );
  }

  return (
    result || {
      message: "Your enquiry has been received. Our concierge will be in touch.",
      email_sent: true,
    }
  );
}
