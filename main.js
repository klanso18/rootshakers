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
 * Playlist: one button per track (play / pause), current track highlighted,
 * next track played automatically.
 */
function initPlaylist() {
  const audio = document.querySelector(".player__audio");
  const buttons = [...document.querySelectorAll(".track")];
  if (!audio || !buttons.length) return;

  const label = document.querySelector(".player__label");
  const title = document.querySelector(".player__title");
  let current = null;

  const render = () => {
    buttons.forEach((button) => {
      button.setAttribute("aria-pressed", String(button === current && !audio.paused));
      button.classList.toggle("is-current", button === current);
    });
  };

  const play = (button) => {
    if (button !== current) {
      current = button;
      audio.src = button.dataset.src;
      title.textContent = button.querySelector(".track__title").textContent;
    }
    // play() returns a promise, rejected if the browser blocks playback.
    audio.play().catch(() => {});
  };

  buttons.forEach((button) => {
    button.addEventListener("click", () => {
      if (button === current && !audio.paused) {
        audio.pause();
      } else {
        play(button);
      }
    });
  });

  audio.addEventListener("play", () => {
    label.textContent = "En lecture";
    render();
  });

  audio.addEventListener("pause", () => {
    label.textContent = "En pause";
    render();
  });

  audio.addEventListener("ended", () => {
    const next = buttons[buttons.indexOf(current) + 1];
    if (next) {
      play(next);
    } else {
      label.textContent = "Fin de la playlist";
      render();
    }
  });
}

/**
 * Gallery lightbox with previous / next, built on the native <dialog>.
 * Without JavaScript (or <dialog> support), each link simply opens the photo.
 */
function initGallery() {
  const links = [...document.querySelectorAll(".gallery__link")];
  const dialog = document.querySelector(".lightbox");
  if (!links.length || !dialog || typeof dialog.showModal !== "function") return;

  const image = dialog.querySelector(".lightbox__img");
  const count = dialog.querySelector(".lightbox__count");
  let index = 0;

  const show = (newIndex) => {
    index = (newIndex + links.length) % links.length;
    const link = links[index];
    image.src = link.href;
    image.alt = link.querySelector("img")?.alt ?? "";
    image.hidden = false;
    count.textContent = `${index + 1} / ${links.length}`;
  };

  links.forEach((link, i) => {
    link.addEventListener("click", (event) => {
      event.preventDefault();
      show(i);
      dialog.showModal();
    });
  });

  dialog.querySelector(".lightbox__prev").addEventListener("click", () => show(index - 1));
  dialog.querySelector(".lightbox__next").addEventListener("click", () => show(index + 1));
  dialog.querySelector(".lightbox__close").addEventListener("click", () => dialog.close());

  // Click on the dark background closes the lightbox.
  dialog.addEventListener("click", (event) => {
    if (event.target === dialog || event.target.classList.contains("lightbox__inner")) dialog.close();
  });

  dialog.addEventListener("keydown", (event) => {
    if (event.key === "ArrowLeft") show(index - 1);
    if (event.key === "ArrowRight") show(index + 1);
  });

  // Escape is handled by <dialog>; give focus back to the photo that was opened.
  dialog.addEventListener("close", () => {
    image.hidden = true;
    image.removeAttribute("src");
    links[index].focus();
  });
}

document.addEventListener("DOMContentLoaded", () => {
  initNavigation();
  initPlaylist();
  initGallery();
});
