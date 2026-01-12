document.addEventListener("DOMContentLoaded", function () {
  //----------------------------------------------------------------------------------------------------------

  const featuredEl = document.querySelector(".featured-testimonials-swiper");
  if (featuredEl) {
    new Swiper(featuredEl, {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      navigation: {
        nextEl: ".custom-swiper-button-next",
        prevEl: ".custom-swiper-button-prev",
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      virtual: {
        enabled: true,
      },
    });
  }


  const clientEl = document.querySelector(".client-testimonials-swiper");
  if (clientEl) {
    new Swiper(clientEl, {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      navigation: {
        nextEl: ".client-swiper-button-next",
        prevEl: ".client-swiper-button-prev",
      },
    });
  }

    const intclientEl = document.querySelector(".integration-client-testimonials-swiper");
  if (intclientEl) {
    new Swiper(intclientEl, {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      navigation: {
        nextEl: ".integration-client-swiper-button-next",
        prevEl: ".integration-client-swiper-button-prev",
      },
    });
  }

   const genclientEl = document.querySelector(".generative-testimonials-swiper");
  if (genclientEl) {
    new Swiper(genclientEl, {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      navigation: {
        nextEl: ".generative-swiper-button-next",
        prevEl: ".generative-swiper-button-prev",
      },
    });
  }

  const agentclientEl = document.querySelector(".agent-testimonials-swiper");
  if (agentclientEl) {
    new Swiper(agentclientEl, {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      navigation: {
        nextEl: ".agent-swiper-button-next",
        prevEl: ".agent-swiper-button-prev",
      },
    });
  }

  //----------------------------------------------------------------------------------------------------------

  // const marqueeEl = document.querySelector(".marquee-swiper");
  // if (marqueeEl) {
  //   new Swiper(marqueeEl, {
  //     slidesPerView: 5,
  //     spaceBetween: 10,
  //     loop: true,
  //     speed: 6000,
  //     allowTouchMove: false,
  //     autoplay: {
  //       delay: 0,
  //       disableOnInteraction: false,
  //     },
  //     virtual: {
  //       enabled: true,
  //     },
  //   });
  // }

  const marqueeEl = document.querySelector(".marquee-swiper");
  if (marqueeEl) {
    new Swiper(marqueeEl, {
      // slidesPerView: 5,
      spaceBetween: 10,
      loop: true,
      speed: 6000,
      allowTouchMove: false,
      autoplay: {
        delay: 0,
        disableOnInteraction: false,
      },
      // virtual: {
      //   enabled: true,
      // },
      breakpoints: {
        // when window width is >= 320px
        320: {
          slidesPerView: 1,
          spaceBetween: 5,
        },
        // when window width is >= 640px
        640: {
          slidesPerView: 2,
          spaceBetween: 8,
        },
        // when window width is >= 768px
        768: {
          slidesPerView: 3,
          spaceBetween: 10,
        },
        // when window width is >= 1024px
        1024: {
          slidesPerView: 4,
          spaceBetween: 10,
        },
        // when window width is >= 1280px
        1280: {
          slidesPerView: 4,
          spaceBetween: 12,
        },
      },
    });
  }


  //----------------------------------------------------------------------------------------------------------

  const caseStudiesEl = document.querySelector(".case-studies-swiper");
  if (caseStudiesEl) {
    new Swiper(caseStudiesEl, {
      effect: "fade",
      fadeEffect: {
        crossFade: true,
      },
      loop: true,
      autoplay: {
        delay: 5000,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      breakpoints: {
        320: {
          slidesPerView: 1,
          spaceBetween: 20,
        },
      },
    });
  }

  const gitexEl = document.querySelector(".gitex-testimonials-swiper");
  if (gitexEl) {
    new Swiper(gitexEl, {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      navigation: {
        nextEl: ".gitex-swiper-button-next",
        prevEl: ".gitex-swiper-button-prev",
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      virtual: {
        enabled: true,
      },
    });
  }
  const phrases = [
    "Digital Excellence",
    "Innovative Solutions",
    "Impactful Experiences",
  ];

  const el = document.getElementById("typewriter");

  // Exit if element not found to avoid errors
  if (!el) return;

  let currentPhrase = 0;
  let currentChar = 0;
  let isDeleting = false;

  function type() {
    const phrase = phrases[currentPhrase];
    const delay = isDeleting ? 50 : 100;

    el.textContent = phrase.substring(0, currentChar);

    if (!isDeleting && currentChar < phrase.length) {
      currentChar++;
    } else if (isDeleting && currentChar > 0) {
      currentChar--;
    } else {
      if (!isDeleting) {
        setTimeout(() => { isDeleting = true; type(); }, 1000);
        return; // Return early to avoid double call to type()
      } else {
        isDeleting = false;
        currentPhrase = (currentPhrase + 1) % phrases.length;
      }
    }

    setTimeout(type, delay);
  }

  type();

  //----------------------------------------------------------------------------------------------------------
});
