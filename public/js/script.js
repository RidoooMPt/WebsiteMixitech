// ================== SIDEBAR ==================
const hamburgerBtn = document.getElementById("hamburgerBtn");
const sidebar = document.getElementById("sidebar");

if (hamburgerBtn && sidebar) {
    hamburgerBtn.addEventListener("click", () => {
        hamburgerBtn.classList.toggle("active");
        sidebar.classList.toggle("active");
    });
}

// ================== SLIDER (Horizontal) ==================
let currentSlide = 0;
const slides = document.querySelectorAll(".slide");
const slidesContainer = document.querySelector(".slides");

function updateSlide() {
    slidesContainer.style.transform = `translateX(-${currentSlide * 100}vw)`;
}

const nextBtn = document.getElementById("next");
const prevBtn = document.getElementById("prev");

if (nextBtn && prevBtn) {
    nextBtn.addEventListener("click", () => {
        currentSlide = (currentSlide + 1) % slides.length;
        updateSlide();
    });

    prevBtn.addEventListener("click", () => {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        updateSlide();
    });
}

// ================== ACCORDION ==================
document.querySelectorAll(".accordion-header").forEach((btn) => {
    btn.addEventListener("click", () => {
        const item = btn.parentElement;

        // Tutup accordion lain
        document.querySelectorAll(".accordion-item").forEach((el) => {
            if (el !== item) {
                el.classList.remove("active");
            }
        });

        // Toggle klik
        item.classList.toggle("active");
    });
});

// ================== DOMContentLoaded ==================
document.addEventListener("DOMContentLoaded", () => {
    console.log("Halaman siap ✅");
});

/* ====== JS Scroll Artikel ====== */
function scrollArtikel(direction) {
  const grid = document.getElementById('artikelGrid');
  if (!grid) return;

  const card = grid.querySelector('.artikel-card');
  if (!card) return;

  const cardWidth = card.offsetWidth + 20; // + gap
  grid.scrollBy({ left: direction * cardWidth, behavior: 'smooth' });
}

  // Fungsi tombol scroll artikel
  function scrollArtikel(direction) {
      const container = document.getElementById("artikelContainer");
      const scrollAmount = 300; // jarak scroll
      container.scrollBy({
          left: direction * scrollAmount,
          behavior: "smooth",
      });
  }

  document.addEventListener("DOMContentLoaded", function () {
      const container = document.getElementById("artikelContainer");
      const btnLeft = document.querySelector(".scroll-btn.left");
      const btnRight = document.querySelector(".scroll-btn.right");

      function calculateScrollDistance() {
          const card = container.querySelector(".artikel-card");
          if (!card) return 300;
          const style = getComputedStyle(container);
          const gap = parseFloat(style.gap) || 18;
          return Math.round(card.getBoundingClientRect().width + gap);
      }

      function scrollArtikel(direction) {
          if (!container) return;
          const distance = calculateScrollDistance();
          container.scrollBy({
              left: direction * distance,
              behavior: "smooth",
          });
      }

      if (btnLeft) btnLeft.addEventListener("click", () => scrollArtikel(-1));
      if (btnRight) btnRight.addEventListener("click", () => scrollArtikel(1));

      // auto-hide tombol kalau tidak ada overflow
      function updateButtons() {
          if (!container) return;
          const isOverflowing =
              container.scrollWidth > container.clientWidth + 1;
          btnLeft.style.display = isOverflowing ? "flex" : "none";
          btnRight.style.display = isOverflowing ? "flex" : "none";
      }
      updateButtons();
      window.addEventListener("resize", updateButtons);
  });
