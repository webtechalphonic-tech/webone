import { useState } from "react";

export default function FaqAccordion({ items }) {
  const [openId, setOpenId] = useState(items[0]?.id ?? null);

  if (items.length === 0) {
    return (
      <p className="faq-accordion__empty">
        FAQs will appear here once they are published in WordPress.
      </p>
    );
  }

  return (
    <div className="faq-accordion">
      {items.map((item, index) => {
        const id = item.id || `faq-${index + 1}`;
        const isOpen = openId === id;
        const answerId = `${id}-answer`;

        return (
          <article
            className={`faq-accordion__item${isOpen ? " is-open" : ""}`}
            key={id}
          >
            <h3>
              <button
                aria-controls={answerId}
                aria-expanded={isOpen}
                className="faq-accordion__trigger"
                onClick={() => setOpenId(isOpen ? null : id)}
                type="button"
              >
                <span className="faq-accordion__question">
                  <span className="faq-accordion__num" aria-hidden="true">
                    {String(index + 1).padStart(2, "0")}
                  </span>
                  <span>{item.question}</span>
                </span>
                <span aria-hidden="true" className="faq-accordion__icon">
                  +
                </span>
              </button>
            </h3>
            <div
              aria-hidden={!isOpen}
              className="faq-accordion__panel"
              id={answerId}
              inert={!isOpen}
            >
              <div className="faq-accordion__panel-inner">
                <p>{item.answer}</p>
              </div>
            </div>
          </article>
        );
      })}
    </div>
  );
}
