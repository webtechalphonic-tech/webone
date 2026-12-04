import { useEffect, useRef, useState } from "react";

export default function ScrollReveal({
  as: Element = "div",
  children,
  className = "",
  delay = 0,
  ...props
}) {
  const elementRef = useRef(null);
  const [isVisible, setIsVisible] = useState(false);

  useEffect(() => {
    const element = elementRef.current;
    const reduceMotion = window.matchMedia(
      "(prefers-reduced-motion: reduce)",
    ).matches;

    if (!element || reduceMotion || !("IntersectionObserver" in window)) {
      setIsVisible(true);
      return undefined;
    }

    const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          setIsVisible(true);
          observer.unobserve(entry.target);
        }
      },
      { rootMargin: "0px 0px -45px 0px", threshold: 0.12 },
    );

    observer.observe(element);
    return () => observer.disconnect();
  }, []);

  return (
    <Element
      {...props}
      className={`scroll-reveal${isVisible ? " is-visible" : ""} ${className}`}
      ref={elementRef}
      style={{ "--reveal-delay": `${delay}ms`, ...props.style }}
    >
      {children}
    </Element>
  );
}
