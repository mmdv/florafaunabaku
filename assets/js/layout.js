/*
 * Shared site behaviour (markup comes from includes/header.php):
 * smooth scrolling, scroll-reveal animations, compact sticky header, mobile menu.
 */
(function () {
  "use strict";

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // ---------- Smooth scrolling (Lenis) ----------
  // Exposed as window.ffScroll so page scripts can scroll or listen to it.
  var lenis = null;
  if (window.Lenis && !reduceMotion) {
    lenis = new window.Lenis({ duration: 1.15, smoothWheel: true });
    var raf = function (time) { lenis.raf(time); requestAnimationFrame(raf); };
    requestAnimationFrame(raf);
  }
  window.ffScroll = lenis;

  // Offset for in-page anchors = the html scroll-padding-top (sticky header + sub-nav)
  function anchorOffset() {
    return -(parseFloat(getComputedStyle(document.documentElement).scrollPaddingTop) || 0);
  }

  // In-page links (#section) glide instead of jumping
  document.addEventListener("click", function (e) {
    var link = e.target.closest('a[href*="#"]');
    if (!link || !lenis || e.defaultPrevented || e.metaKey || e.ctrlKey) return;
    var url = new URL(link.href, location.href);
    if (url.pathname !== location.pathname || !url.hash || url.hash === "#") return;
    var target = document.getElementById(decodeURIComponent(url.hash.slice(1)));
    if (!target) return;
    e.preventDefault();
    lenis.scrollTo(target, { offset: anchorOffset() });
    history.pushState(null, "", url.hash);
  });

  // Arriving with a #hash (e.g. /az/haqqimizda#section): settle on it once fonts/images have laid out
  if (location.hash && lenis) {
    window.addEventListener("load", function () {
      var target = document.getElementById(decodeURIComponent(location.hash.slice(1)));
      if (target) lenis.scrollTo(target, { offset: anchorOffset(), immediate: true });
    });
  }

  // ---------- Scroll reveal ----------
  var revealEls = document.querySelectorAll("[data-reveal]");
  if ("IntersectionObserver" in window && !reduceMotion) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add("is-visible"); });
  }

  // ---------- Sticky header: compact state after scrolling ----------
  var headerEl = document.getElementById("site-header");
  if (headerEl) {
    var onScroll = function () { headerEl.classList.toggle("is-scrolled", window.scrollY > 40); };
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  // ---------- Mobile navigation ----------
  var mnav = document.getElementById("mobile-nav");
  var opener = document.querySelector(".site-header .menu-toggle");
  if (mnav && opener) {
    var setOpen = function (open) {
      mnav.classList.toggle("is-open", open);
      mnav.setAttribute("aria-hidden", String(!open));
      opener.setAttribute("aria-expanded", String(open));
      document.documentElement.classList.toggle("no-scroll", open);
      if (lenis) open ? lenis.stop() : lenis.start();
      if (open) mnav.querySelector(".mobile-nav__link, a").focus();
      else opener.focus();
    };
    opener.addEventListener("click", function () { setOpen(true); });
    mnav.addEventListener("click", function (e) {
      if (e.target.closest("[data-close]")) setOpen(false);
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && mnav.classList.contains("is-open")) setOpen(false);
    });
    window.matchMedia("(min-width: 1024px)").addEventListener("change", function (m) {
      if (m.matches && mnav.classList.contains("is-open")) setOpen(false);
    });
  }
})();
