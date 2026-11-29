document.addEventListener("DOMContentLoaded", () => {
  /* =========================================================================
     1. GSAP Scroll Animations
     ========================================================================= */
  if (typeof gsap !== "undefined") {
    gsap.registerPlugin(ScrollTrigger);
    let prefersReducedMotion = window.matchMedia(
      "(prefers-reduced-motion: reduce)",
    ).matches;

    if (!prefersReducedMotion) {
      const heroTl = gsap.timeline({ defaults: { ease: "power4.out" } });
      heroTl.to(".hero-3d-slider", { opacity: 1, x: 0, duration: 1.4 });
      heroTl.to(".hero-content", { opacity: 1, y: 0, duration: 1 }, "-=1");

      gsap.from(".feature-card", {
        scrollTrigger: { trigger: ".features-section", start: "top 80%" },
        opacity: 0,
        y: 20,
        stagger: 0.15,
        duration: 0.6,
      });
      gsap.from(".category-block", {
        scrollTrigger: { trigger: ".categories-section", start: "top 80%" },
        opacity: 0,
        y: 20,
        stagger: 0.1,
        duration: 0.8,
      });
      gsap.from(".product-card", {
        scrollTrigger: { trigger: ".products-section", start: "top 80%" },
        opacity: 0,
        y: 20,
        stagger: 0.15,
        duration: 0.8,
      });
    } else {
      gsap.set(".hero-content, .hero-3d-slider", { opacity: 1, y: 0, x: 0 });
    }
  }

  /* =========================================================================
     2. 3D Hero Slider Controller
     ========================================================================= */
  const sliderContainer = document.querySelector(".hero-3d-slider");
  if (sliderContainer) {
    const slides = sliderContainer.querySelectorAll(".hero-slide");
    let currentIndex = 0;
    const totalSlides = slides.length;
    let slideInterval;

    function updateSlides() {
      slides.forEach((slide, index) => {
        slide.className = "hero-slide";
        let position = (index - currentIndex + totalSlides) % totalSlides;

        if (position === 0) slide.classList.add("slide-active");
        else if (position === 1) slide.classList.add("slide-next-1");
        else if (position === 2) slide.classList.add("slide-next-2");
        else slide.classList.add("slide-hidden");
      });
    }

    function nextSlide() {
      currentIndex = (currentIndex + 1) % totalSlides;
      updateSlides();
    }

    updateSlides();

    sliderContainer.addEventListener("click", () => {
      nextSlide();
      clearInterval(slideInterval);
      slideInterval = setInterval(nextSlide, 4000);
    });

    slideInterval = setInterval(nextSlide, 4000);
  }

  /* =========================================================================
     3. Drag to Scroll functionality for Carousels
     ========================================================================= */
  const sliders = document.querySelectorAll(".carousel-wrapper");
  sliders.forEach((slider) => {
    let isDown = false;
    let isDragging = false;
    let startX;
    let scrollLeft;

    slider.querySelectorAll("img, a").forEach((el) => {
      el.addEventListener("dragstart", (e) => e.preventDefault());
      el.addEventListener("click", (e) => {
        if (isDragging) e.preventDefault();
      });
    });

    slider.style.cursor = "grab";

    slider.addEventListener("mousedown", (e) => {
      isDown = true;
      isDragging = false;
      slider.style.cursor = "grabbing";
      slider.style.scrollSnapType = "none";
      startX = e.pageX - slider.offsetLeft;
      scrollLeft = slider.scrollLeft;
    });

    slider.addEventListener("mouseleave", () => {
      isDown = false;
      slider.style.cursor = "grab";
      slider.style.scrollSnapType = "x mandatory";
    });

    slider.addEventListener("mouseup", () => {
      isDown = false;
      slider.style.cursor = "grab";
      slider.style.scrollSnapType = "x mandatory";
      setTimeout(() => {
        isDragging = false;
      }, 50);
    });

    slider.addEventListener("mousemove", (e) => {
      if (!isDown) return;
      isDragging = true;
      e.preventDefault();
      const x = e.pageX - slider.offsetLeft;
      const walk = (x - startX) * 2;
      slider.scrollLeft = scrollLeft - walk;
    });
  });

  /* =========================================================================
     4. Mobile Drawer Accordion Toggle
     ========================================================================= */
  const accordions = document.querySelectorAll(
    ".mobile-drawer-accordion-toggle",
  );
  accordions.forEach((toggle) => {
    toggle.addEventListener("click", function (e) {
      e.preventDefault();
      this.classList.toggle("active");
      const content = this.nextElementSibling;
      if (content) {
        content.style.display =
          content.style.display === "block" ? "none" : "block";
      }
    });
  });

  /* =========================================================================
     5. Mobile Menu Drawer Toggles
     ========================================================================= */
  const openMobileMenuBtn = document.getElementById("openMobileMenuTrigger");
  const closeMobileMenuBtn = document.getElementById("closeMobileMenu");
  const mobileDrawer = document.getElementById("mobileDrawer");
  const mobileOverlay = document.getElementById("mobileOverlay");

  if (openMobileMenuBtn && mobileDrawer && mobileOverlay) {
    const toggleDrawer = (open) => {
      mobileDrawer.classList.toggle("active", open);
      mobileOverlay.classList.toggle("active", open);
      document.body.style.overflow = open ? "hidden" : "";
    };

    openMobileMenuBtn.addEventListener("click", () => toggleDrawer(true));
    if (closeMobileMenuBtn)
      closeMobileMenuBtn.addEventListener("click", () => toggleDrawer(false));
    mobileOverlay.addEventListener("click", () => toggleDrawer(false));
  }
});
