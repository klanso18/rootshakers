/**
 * Rootshakers — front-end scripts.
 * Each feature is a small init function that does nothing if its markup is absent.
 */

/**
 * Site navigation: mobile menu and transparent bar over the front page hero.
 */
function initNavigation() {
  const nav = document.getElementById("site-nav");
  if (!nav) return;

  const toggle = nav.querySelector(".site-nav__toggle");
  const panel = document.getElementById("site-nav-panel");

  const setOpen = (open) => {
    nav.classList.toggle("is-open", open);
    toggle.setAttribute("aria-expanded", String(open));
    document.body.classList.toggle("has-menu-open", open);
  };

  toggle?.addEventListener("click", () => {
    setOpen(toggle.getAttribute("aria-expanded") !== "true");
  });

  // Close with Escape and give focus back to the button.
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && nav.classList.contains("is-open")) {
      setOpen(false);
      toggle.focus();
    }
  });

  // Close after choosing a link (anchors stay on the same page).
  panel?.addEventListener("click", (event) => {
    if (event.target.closest("a")) setOpen(false);
  });

  // Back to desktop width: make sure the mobile panel state is reset.
  window.matchMedia("(min-width: 54rem)").addEventListener("change", (event) => {
    if (event.matches) setOpen(false);
  });

  // Front page: transparent bar while the hero is visible, solid afterwards.
  const hero = document.querySelector(".hero");
  if (nav.classList.contains("site-nav--overlay") && hero && "IntersectionObserver" in window) {
    const observer = new IntersectionObserver(
      ([entry]) => nav.classList.toggle("is-transparent", entry.isIntersecting),
      { rootMargin: "-80px 0px 0px 0px" }
    );
    observer.observe(hero);
  } else {
    nav.classList.remove("is-transparent");
  }
}

/**
 * Audio playlist (rewritten with buttons in step D).
 */
function initPlaylist() {
  const player = document.getElementById("audio-player");
  const tracks = document.querySelectorAll(".playlist li");
  if (!player || !tracks.length) return;

  tracks.forEach((track) => {
    track.addEventListener("click", () => {
      player.src = track.dataset.src;
      player.play();
    });
  });
}

/**
 * Gallery modal (replaced by a <dialog> in step D).
 */
function initGalleryModal() {
  const modal = document.getElementById("imageModal");
  const modalImg = document.getElementById("modalImage");
  const closeBtn = document.querySelector(".modal-close");
  if (!modal || !modalImg || !closeBtn) return;

  document.querySelectorAll(".gallery-card img").forEach((img) => {
    img.addEventListener("click", () => {
      modal.style.display = "flex";
      modalImg.src = img.src;
    });
  });

  closeBtn.addEventListener("click", () => {
    modal.style.display = "none";
  });

  modal.addEventListener("click", (event) => {
    if (event.target === modal) modal.style.display = "none";
  });
}

document.addEventListener("DOMContentLoaded", () => {
  initNavigation();
  initPlaylist();
  initGalleryModal();
});
