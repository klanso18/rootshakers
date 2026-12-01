document.addEventListener("DOMContentLoaded", () => {
  // Audio playlist
  const player = document.getElementById("audio-player");
  const tracks = document.querySelectorAll(".playlist li");

  if (player && tracks.length) {
    tracks.forEach((track) => {
      track.addEventListener("click", () => {
        player.src = track.dataset.src;
        player.play();
      });
    });
  }

  // Gallery modal
  const modal = document.getElementById("imageModal");
  const modalImg = document.getElementById("modalImage");
  const closeBtn = document.querySelector(".modal-close");

  if (modal && modalImg && closeBtn) {
    document.querySelectorAll(".gallery-card img").forEach((img) => {
      img.addEventListener("click", () => {
        modal.style.display = "flex";
        modalImg.src = img.src;
      });
    });

    closeBtn.addEventListener("click", () => {
      modal.style.display = "none";
    });

    modal.addEventListener("click", (e) => {
      if (e.target === modal) {
        modal.style.display = "none";
      }
    });
  }

  // Logo: smooth scroll to tour section
  const logo = document.querySelector(".logo");
  if (logo) {
    logo.addEventListener("click", (e) => {
      e.preventDefault();
      document.querySelector("#tour")?.scrollIntoView({ behavior: "smooth" });
    });
  }
});
