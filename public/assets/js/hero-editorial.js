/* =========================================================
   Elegant Dark Editorial — subtle hero portrait parallax
   ========================================================= */
(function heroEditorial() {
  const hero = document.querySelector("[data-hero-editorial]");
  const portrait = hero && hero.querySelector(".de-portrait");
  if (!hero || !portrait) return;

  const reduced = window.matchMedia("(prefers-reduced-motion: reduce)");
  const desktop = window.matchMedia("(min-width: 1024px)");
  let queued = false;

  function update() {
    queued = false;

    if (reduced.matches || !desktop.matches) {
      portrait.style.setProperty("--de-parallax", "0px");
      return;
    }

    const rect = hero.getBoundingClientRect();
    const viewport = window.innerHeight || 1;
    const progress = Math.max(
      -1,
      Math.min(1, (viewport / 2 - (rect.top + rect.height / 2)) / viewport)
    );

    portrait.style.setProperty("--de-parallax", `${(progress * 16).toFixed(1)}px`);
  }

  function schedule() {
    if (queued) return;
    queued = true;
    window.requestAnimationFrame(update);
  }

  window.addEventListener("scroll", schedule, { passive: true });
  window.addEventListener("resize", schedule);
  if (reduced.addEventListener) reduced.addEventListener("change", schedule);
  if (desktop.addEventListener) desktop.addEventListener("change", schedule);

  update();
})();
