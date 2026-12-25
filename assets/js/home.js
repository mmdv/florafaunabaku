/* Home page: hero card fan, count-up stats, parallax, product rail buttons. */
(function () {
  "use strict";

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // ---------- Hero: fan the product cards out, then spread them a little on scroll ----------
  var fan = document.querySelector(".hero__fan");
  if (fan) {
    requestAnimationFrame(function () { setTimeout(function () { fan.classList.add("is-ready"); }, 250); });
  }

  // ---------- Count-up numbers ----------
  var counters = document.querySelectorAll("[data-count]");
  if (!reduceMotion && "IntersectionObserver" in window) {
    var countIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        countIO.unobserve(entry.target);
        var el = entry.target, end = parseInt(el.getAttribute("data-count"), 10), start = performance.now();
        var tick = function (now) {
          var p = Math.min((now - start) / 1200, 1);
          el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3)));
          if (p < 1) requestAnimationFrame(tick);
        };
        el.textContent = "0";
        requestAnimationFrame(tick);
      });
    }, { threshold: 0.6 });
    counters.forEach(function (c) { countIO.observe(c); });
  }

  // ---------- Scroll-linked effects (hero fan spread + [data-parallax]) ----------
  var parallaxEls = Array.prototype.slice.call(document.querySelectorAll("[data-parallax]"));
  var hero = document.querySelector(".hero");
  var ticking = false;
  function update() {
    ticking = false;
    var vh = window.innerHeight;
    if (fan && hero) {
      var p = Math.min(Math.max(window.scrollY / (hero.offsetHeight * 0.7), 0), 1);
      fan.style.setProperty("--spread", p.toFixed(3));
    }
    parallaxEls.forEach(function (el) {
      var r = el.getBoundingClientRect();
      if (r.bottom < 0 || r.top > vh) return;
      var speed = parseFloat(el.getAttribute("data-parallax")) || 0;
      var offset = (r.top + r.height / 2 - vh / 2) * speed;
      el.style.transform = "translate3d(0," + offset.toFixed(1) + "px,0)";
    });
  }
  if (!reduceMotion) {
    var onScroll = function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } };
    if (window.ffScroll) window.ffScroll.on("scroll", onScroll);
    else window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll);
    update();
  }

  // ---------- Product rail: prev / next ----------
  var rail = document.getElementById("rail");
  var buttons = Array.prototype.slice.call(document.querySelectorAll("[data-rail]"));
  if (rail && buttons.length) {
    var step = function () {
      var card = rail.querySelector(".pcat");
      return card ? (card.getBoundingClientRect().width + 16) * 2 : rail.clientWidth * 0.8;
    };
    var sync = function () {
      buttons[0].disabled = rail.scrollLeft <= 4;
      buttons[1].disabled = rail.scrollLeft + rail.clientWidth >= rail.scrollWidth - 4;
    };
    buttons.forEach(function (b) {
      b.addEventListener("click", function () {
        rail.scrollBy({ left: step() * parseInt(b.getAttribute("data-rail"), 10), behavior: reduceMotion ? "auto" : "smooth" });
      });
    });
    rail.addEventListener("scroll", sync, { passive: true });
    window.addEventListener("resize", sync);
    sync();
  }
})();
