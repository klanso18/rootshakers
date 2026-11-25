<?php wp_footer(); ?>

<?php if (!is_admin() && !is_admin_bar_showing()) : ?>
  <script>
    document.addEventListener("DOMContentLoaded", function() {

      const player = document.getElementById("audio-player");
      const tracks = document.querySelectorAll(".playlist li");

      if (player && tracks.length) {
        tracks.forEach(track => {
          track.addEventListener("click", () => {
            player.src = track.dataset.src;
            player.play();
          });
        });
      }

      const modal = document.getElementById("imageModal");
      const modalImg = document.getElementById("modalImage");
      const closeBtn = document.querySelector(".modal-close");

      if (modal && modalImg && closeBtn) {
        document.querySelectorAll(".gallery-card img").forEach(img => {
          img.addEventListener("click", function() {
            modal.style.display = "flex";
            modalImg.src = this.src;
          });
        });

        closeBtn.addEventListener("click", function() {
          modal.style.display = "none";
        });

        modal.addEventListener("click", function(e) {
          if (e.target === modal) {
            modal.style.display = "none";
          }
        });
      }

      const logo = document.querySelector(".logo");
      if (logo) {
        logo.addEventListener("click", function(e) {
          e.preventDefault();
          const target = document.querySelector("#tour");
          if (target) {
            target.scrollIntoView({
              behavior: 'smooth'
            });
          }
        });
      }

    });
  </script>
<?php endif; ?>

<?php if (!is_admin()) : ?>
  <div id="imageModal" class="image-modal">
    <span class="modal-close">&times;</span>
    <img class="modal-content" id="modalImage">
  </div>
<?php endif; ?>

</body>

</html>