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
const slidesContainer = document.querySelector(".slides");
const slides = document.querySelectorAll(".slide");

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
            if (el !== item) el.classList.remove("active");
        });

        // Toggle klik
        item.classList.toggle("active");
    });
});

// ================== SCROLL ARTIKEL (Tombol Kiri-Kanan) ==================
document.addEventListener("DOMContentLoaded", () => {
    console.log("Halaman siap ✅");

    const container = document.getElementById("artikelContainer");
    const btnLeft = document.querySelector(".scroll-btn.left");
    const btnRight = document.querySelector(".scroll-btn.right");

    if (!container || !btnLeft || !btnRight) return;

    const calculateScrollDistance = () => {
        const card = container.querySelector(".artikel-card");
        if (!card) return 300;
        const style = getComputedStyle(container);
        const gap = parseFloat(style.gap) || 18;
        return Math.round(card.getBoundingClientRect().width + gap);
    };

    const scrollArtikel = (direction) => {
        const distance = calculateScrollDistance();
        container.scrollBy({ left: direction * distance, behavior: "smooth" });
    };

    btnLeft.addEventListener("click", () => scrollArtikel(-1));
    btnRight.addEventListener("click", () => scrollArtikel(1));

    // auto-hide tombol kalau tidak ada overflow
    const updateButtons = () => {
        const isOverflowing = container.scrollWidth > container.clientWidth + 1;
        btnLeft.style.display = isOverflowing ? "flex" : "none";
        btnRight.style.display = isOverflowing ? "flex" : "none";
    };

    updateButtons();
    window.addEventListener("resize", updateButtons);
});

// ================== ANIMASI SAAT WEBSITE DIMUAT ==================
document.addEventListener("DOMContentLoaded", () => {
  const animatedElements = document.querySelectorAll(
    ".banner, .artikel-section, .about-section, .right-panel, .left-panel"
  );

  animatedElements.forEach((el, i) => {
    setTimeout(() => {
      el.style.opacity = "1";
    }, 400 + i * 150);
  });
});

// ================== ANIMASI KARTU ARTIKEL SAAT SCROLL ==================
window.addEventListener("scroll", () => {
  const cards = document.querySelectorAll(".artikel-card");
  const triggerBottom = window.innerHeight * 0.9;

  cards.forEach((card) => {
    const cardTop = card.getBoundingClientRect().top;
    if (cardTop < triggerBottom) {
      card.classList.add("visible");
    }
  });
});
