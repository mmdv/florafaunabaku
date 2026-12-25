/* Products catalog: category filter + text search (no reload). */
(function () {
  "use strict";

  var cards = Array.prototype.slice.call(document.querySelectorAll(".pcat"));
  var filters = Array.prototype.slice.call(document.querySelectorAll(".catalog .filter"));
  var search = document.getElementById("catalog-search");
  var count = document.getElementById("catalog-count");
  var empty = document.getElementById("catalog-empty");
  var reset = document.getElementById("catalog-reset");
  var category = "all";

  // Case/diacritic-insensitive matching (Azerbaijani + Russian friendly)
  function norm(s) {
    return s.toLocaleLowerCase(document.documentElement.lang || "az")
      .replace(/ə/g, "e").replace(/ı/g, "i").replace(/ö/g, "o").replace(/ü/g, "u")
      .replace(/ş/g, "s").replace(/ç/g, "c").replace(/ğ/g, "g")
      .normalize("NFD").replace(/[̀-ͯ]/g, "");
  }
  cards.forEach(function (c) { c._text = norm(c.getAttribute("data-search") || ""); });

  function apply() {
    var q = norm(search.value.trim());
    var shown = 0;
    cards.forEach(function (c) {
      var ok = (category === "all" || c.getAttribute("data-category") === category) && (!q || c._text.indexOf(q) !== -1);
      c.hidden = !ok;
      if (ok) shown++;
    });
    count.textContent = count.getAttribute("data-template").replace("%d", shown);
    empty.hidden = shown > 0;
  }

  function setCategory(btn) {
    category = btn.getAttribute("data-filter");
    filters.forEach(function (b) {
      var on = b === btn;
      b.classList.toggle("is-active", on);
      b.setAttribute("aria-pressed", String(on));
    });
    apply();
  }

  filters.forEach(function (btn) { btn.addEventListener("click", function () { setCategory(btn); }); });

  // Pre-select a group from the URL, e.g. /az/mehsullar?nov=micro (links from the home page)
  var fromUrl = new URLSearchParams(location.search).get("nov");
  var preset = filters.filter(function (b) { return b.getAttribute("data-filter") === fromUrl; })[0];
  if (preset) setCategory(preset);
  search.addEventListener("input", apply);
  reset.addEventListener("click", function () { search.value = ""; setCategory(filters[0]); search.focus(); });
})();
