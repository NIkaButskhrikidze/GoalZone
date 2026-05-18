document.addEventListener("DOMContentLoaded", function () {

  /* ── Mobile nav toggle ── */
  const toggle = document.getElementById("mobile-menu");
  const navbar = document.querySelector(".navbar");
  if (toggle && navbar) {
    toggle.addEventListener("click", () => {
      navbar.classList.toggle("active");
      toggle.setAttribute("aria-expanded", navbar.classList.contains("active"));
    });
    document.addEventListener("click", (e) => {
      if (!toggle.contains(e.target) && !navbar.contains(e.target)) {
        navbar.classList.remove("active");
      }
    });
  }

  /* ── Active nav link ── */
  const currentUrl = window.location.href;
  const currentSearch = window.location.search;
  document.querySelectorAll(".navbar a").forEach((link) => {
    const href = link.getAttribute("href") || "";
    // For index.php (main page), only highlight if no 'name' param
    if (href.includes("index.php")) {
      if (currentUrl.includes("index.php") || window.location.pathname.endsWith("/football-blog/") || window.location.pathname.endsWith("/")) {
        if (!currentUrl.includes("league.php")) link.classList.add("active-nav");
      }
    } else if (href.includes("league.php")) {
      // Extract the name param from both href and current URL
      try {
        const hrefParams = new URLSearchParams(href.split("?")[1] || "");
        const currentParams = new URLSearchParams(currentSearch);
        const hrefName = hrefParams.get("name");
        const currentName = currentParams.get("name");
        if (hrefName && currentName && hrefName === currentName) {
          link.classList.add("active-nav");
        }
      } catch(e) {}
    }
  });

  /* ── Lazy-load images ── */
  if ("IntersectionObserver" in window) {
    const imgs = document.querySelectorAll("img[data-src]");
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) {
          e.target.src = e.target.dataset.src;
          io.unobserve(e.target);
        }
      });
    }, { rootMargin: "200px" });
    imgs.forEach((img) => io.observe(img));
  }

  /* ── Smooth card entrance animation ── */
  const cards = document.querySelectorAll(".post-card");
  if ("IntersectionObserver" in window && cards.length) {
    cards.forEach((c) => { c.style.opacity = "0"; c.style.transform = "translateY(16px)"; });
    const cardIO = new IntersectionObserver((entries) => {
      entries.forEach((e, i) => {
        if (e.isIntersecting) {
          setTimeout(() => {
            e.target.style.transition = "opacity .4s ease, transform .4s ease";
            e.target.style.opacity = "1";
            e.target.style.transform = "translateY(0)";
          }, i * 60);
          cardIO.unobserve(e.target);
        }
      });
    }, { rootMargin: "0px 0px -40px 0px" });
    cards.forEach((c) => cardIO.observe(c));
  }

  /* ── Confirm delete ── */
  document.querySelectorAll("[data-confirm]").forEach((el) => {
    el.addEventListener("click", (e) => {
      if (!confirm(el.dataset.confirm || "დარწმუნებული ხართ?")) e.preventDefault();
    });
  });

  /* ── Flash messages auto-hide ── */
  document.querySelectorAll(".alert").forEach((el) => {
    setTimeout(() => { el.style.transition = "opacity .5s"; el.style.opacity = "0"; }, 4000);
  });

});
