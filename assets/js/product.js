/* Product page interactions: section sub-nav, crop finder, read-more */
(function () {
  "use strict";

  // ---------- Sub-nav: highlight the section in view ----------
  var links = Array.prototype.slice.call(document.querySelectorAll(".subnav__list a"));
  var sections = links.map(function (a) { return document.querySelector(a.getAttribute("href")); }).filter(Boolean);

  function setActive(id) {
    links.forEach(function (a) {
      var on = a.getAttribute("href") === "#" + id;
      a.classList.toggle("is-active", on);
      if (on) {
        a.setAttribute("aria-current", "true");
        // keep the active tab visible on narrow screens
        var list = a.parentNode.parentNode;
        var left = a.offsetLeft - list.clientWidth / 2 + a.clientWidth / 2;
        list.scrollTo({ left: left, behavior: "smooth" });
      } else {
        a.removeAttribute("aria-current");
      }
    });
  }

  // Active = last section whose top has passed the sticky bars
  var activeId = null;
  var ticking = false;
  function onScroll() {
    ticking = false;
    var current = null;
    sections.forEach(function (s) {
      if (s.getBoundingClientRect().top <= 180) current = s.id;
    });
    if (current !== activeId) { activeId = current; setActive(current); }
  }
  if (sections.length) {
    window.addEventListener("scroll", function () {
      if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
    }, { passive: true });
    onScroll();
  }

  // ---------- Crop finder: group filter + text search ----------
  var apps = Array.prototype.slice.call(document.querySelectorAll(".app"));
  var filters = Array.prototype.slice.call(document.querySelectorAll(".filter"));
  var search = document.getElementById("crop-search");
  var empty = document.getElementById("apps-empty");
  var group = "all";

  // Case/diacritic-insensitive matching for Azerbaijani letters
  function norm(s) {
    return s.toLocaleLowerCase("az")
      .replace(/ə/g, "e").replace(/ı/g, "i").replace(/ö/g, "o").replace(/ü/g, "u")
      .replace(/ş/g, "s").replace(/ç/g, "c").replace(/ğ/g, "g")
      .normalize("NFD").replace(/[̀-ͯ]/g, "");
  }

  function apply() {
    var q = search ? norm(search.value.trim()) : "";
    var shown = 0;
    apps.forEach(function (app) {
      var inGroup = group === "all" || app.getAttribute("data-group") === group;
      var hit = !q;
      app.querySelectorAll(".crops li").forEach(function (li) {
        var m = !!q && norm(li.textContent).indexOf(q) !== -1;
        li.classList.toggle("is-match", m);
        if (m) hit = true;
      });
      var show = inGroup && hit;
      app.hidden = !show;
      if (show) shown++;
    });
    if (empty) empty.hidden = shown > 0;
  }

  filters.forEach(function (btn) {
    btn.addEventListener("click", function () {
      group = btn.getAttribute("data-filter");
      filters.forEach(function (b) {
        var on = b === btn;
        b.classList.toggle("is-active", on);
        b.setAttribute("aria-pressed", String(on));
      });
      apply();
    });
  });
  if (search) search.addEventListener("input", function () {
    // searching should look across all groups
    if (search.value && group !== "all") filters[0].click();
    apply();
  });

  // ---------- Read more ----------
  var more = document.getElementById("about-more");
  var toggle = document.querySelector(".readmore");
  if (more && toggle) {
    var inner = document.createElement("div");
    inner.className = "prose__more-inner";
    while (more.firstChild) inner.appendChild(more.firstChild);
    more.appendChild(inner);
    more.setAttribute("aria-hidden", "true");
    inner.inert = true;

    toggle.addEventListener("click", function () {
      var open = toggle.getAttribute("aria-expanded") !== "true";
      toggle.setAttribute("aria-expanded", String(open));
      more.classList.toggle("is-open", open);
      more.setAttribute("aria-hidden", String(!open));
      inner.inert = !open;
      if (!open) document.getElementById("haqqinda").scrollIntoView({ block: "start" });
    });
  }
})();
