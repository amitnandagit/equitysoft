<?php
/**
 * Template Name: Home Page
 */

get_header();
?>
<!-- Preload main hero image and fonts for better LCP/FCP -->
<link rel="preload" as="image" href="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Aralia.svg" fetchpriority="high">
<!-- Preconnect to CDN for faster font and Swiper loading -->
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
<link rel="dns-prefetch" href="https://fonts.gstatic.com">

<div id="main-container" class="min-h-screen bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
  <!-- Hero Section -->

  <section id="hero"
    class="min-h-[calc(100vh-80px)] relative flex items-center justify-center px-4 py-16 overflow-hidden">
    <div class="absolute inset-0">
      <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 opacity-90"></div>
      <div
        class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
      </div>
    </div>
    <div class="container mx-auto relative">
      <div class="flex flex-col items-center text-center mb-12">
        <div
          class="inline-flex text-sm sm:text-base items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 backdrop-blur-xl mb-6">
          <span class="text-teal-400">Innovation</span>
          <span class="w-1 h-1 rounded-full bg-white/20"></span>
          <span class="text-blue-400">Excellence</span>
          <span class="w-1 h-1 rounded-full bg-white/20"></span>
          <span class="text-purple-400">Results</span>
        </div>
        <h1 class="text-4xl md:text-5xl xl:text-6xl font-bold text-white mb-6 leading-tight">
          Transforming Ideas Into <br />
          <span class="text-3xl md:text-5xl xl:text-6xl bg-clip-text text-transparent bg-gradient-to-r from-teal-400 via-blue-400 to-purple-400">
            <span id="typewriter" class="whitespace-nowrap border-r-2 border-white pr-1"></span>
          </span>
        </h1>
        <p class="sm:text-xl text-gray-300 max-w-3xl mb-12" style="font-display: swap;">
          At Equitysoft Technologies, we turn visionary ideas into high-impact digital experiences.
          With proven expertise in AI development, AI-powered solutions, and custom web and mobile app development, our team helps businesses innovate faster and scale smarter. By integrating advanced artificial intelligence technologies, we enable organizations to achieve intelligent automation, data-driven growth, and long-term digital success.
        </p>
        <div class="flex flex-wrap justify-center gap-6">
          <a href="<?php echo get_site_url(); ?>/contact-us/">
            <button
              class="w-full sm:w-fit group relative px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden">
              <div
                class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
              </div>
              <span class="relative flex items-center gap-2">
                Start Your Journey
                <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
              </span>
            </button>
          </a>
          <a href="<?php echo get_site_url(); ?>/about/">
            <button
              class="w-full sm:w-fit group px-8 py-4 border-2 border-teal-500/50 rounded-xl text-white bg-white/10 font-semibold hover:bg-teal-500/10 transition-all">
              <span class="flex items-center gap-2">
                <i class="fa-solid fa-play text-teal-400"></i>
                Our Story
              </span>
            </button>
          </a>
        </div>
      </div>
      <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6 mt-16">
        <div class="bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10">
          <div class="text-3xl font-bold text-teal-400 mb-2">680+</div>
          <p class="text-gray-300">Projects Delivered</p>
        </div>
        <div class="bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10">
          <div class="text-3xl font-bold text-blue-400 mb-2">98%</div>
          <p class="text-gray-300">Client Satisfaction</p>
        </div>
        <div class="bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10">
          <div class="text-3xl font-bold text-purple-400 mb-2">50+</div>
          <p class="text-gray-300">Team Members</p>
        </div>
        <div class="bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10">
          <div class="text-3xl font-bold text-pink-400 mb-2">15+</div>
          <p class="text-gray-300">Industry Awards</p>
        </div>
      </div>
    </div>
  </section>
  <!-- About Us Section -->
  <section id="about-us" class="py-12 sm:py-20 px-4">
    <div class="container mx-auto">
      <div class="grid lg:grid-cols-2 gap-12">
        <div class="space-y-8">
          <div>
            <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase block mb-4">About Us</span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
              Empowering Businesses Through AI and Technology
            </h2>
            <p class="sm:text-xl text-gray-300 leading-relaxed">
             At Equitysoft Technologies, we design intelligent, data-driven digital products that help organizations grow and thrive in today’s connected world.
             Our expert team builds high-performance AI-enabled web and mobile applications backed by innovative design, reliable engineering, and exceptional customer support.
            </p>
          </div>
          <div class="grid sm:grid-cols-2 gap-6">
            <div class="bg-white/5 rounded-xl p-6 border border-teal-500/20 hover:bg-white/10 transition-all group">
              <div
                class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-rocket text-2xl text-teal-400"></i>
              </div>
              <div class="text-3xl font-bold text-white mb-2">10+</div>
              <p class="text-gray-400">Years Experience</p>
            </div>
            <div class="bg-white/5 rounded-xl p-6 border border-teal-500/20 hover:bg-white/10 transition-all group">
              <div
                class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-users text-2xl text-blue-400"></i>
              </div>
              <div class="text-3xl font-bold text-white mb-2">50+</div>
              <p class="text-gray-400">Team Members</p>
            </div>
          </div>
          <div class="space-y-6">
            <div class="flex flex-col items-start sm:flex-row sm:items-center gap-4">
              <div
                class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-bullseye text-2xl text-teal-400"></i>
              </div>
              <div>
                <h3 class="text-xl font-semibold text-white mb-2">
                  What defines us
                </h3>
                <p class="text-gray-300">
                  At Equitysoft, we harness the power of AI, automation, and analytics to create intelligent, tailored solutions that give our clients a measurable edge. Our expertise ensures scalable, smart, and impactful results that redefine business performance.
                </p>
              </div>
            </div>
            <div class="flex flex-col items-start sm:flex-row sm:items-center gap-4">
              <div
                class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-eye text-2xl text-blue-400"></i>
              </div>
              <div>
                <h3 class="text-xl font-semibold text-white mb-2">
                  What inspires us
                </h3>
                <p class="text-gray-300">
                  We’re driven by innovation and passion transforming industries with AI-driven development that empowers our clients to solve real-world challenges and evolve in a rapidly changing digital era.
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="space-y-8">
          <div class="bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl p-8 border border-teal-500/20">
            <h3 class="text-2xl font-semibold text-white mb-6">
              Company Growth
            </h3>
            <div class="space-y-6">
              <div>
                <div class="flex justify-between mb-2">
                  <span class="text-gray-300">Revenue Growth</span>
                  <span class="text-teal-400 font-semibold">300%</span>
                </div>
                <div class="h-2 bg-black/30 rounded-full overflow-hidden">
                  <div class="h-full w-[90%] bg-gradient-to-r from-teal-500 to-blue-500 rounded-full animate-pulse">
                  </div>
                </div>
              </div>
              <div>
                <div class="flex justify-between mb-2">
                  <span class="text-gray-300">Team Expansion</span>
                  <span class="text-teal-400 font-semibold">200%</span>
                </div>
                <div class="h-2 bg-black/30 rounded-full overflow-hidden">
                  <div class="h-full w-[80%] bg-gradient-to-r from-teal-500 to-blue-500 rounded-full animate-pulse">
                  </div>
                </div>
              </div>
              <div>
                <div class="flex justify-between mb-2">
                  <span class="text-gray-300">Global Presence</span>
                  <span class="text-teal-400 font-semibold">25+ Countries</span>
                </div>
                <div class="h-2 bg-black/30 rounded-full overflow-hidden">
                  <div class="h-full w-[75%] bg-gradient-to-r from-teal-500 to-blue-500 rounded-full animate-pulse">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="grid sm:grid-cols-2 gap-6">
            <div class="bg-white/5 rounded-xl p-6 border border-teal-500/20">
              <div class="flex items-center gap-4 mb-4">
                <i class="fa-solid fa-code-branch text-2xl text-teal-400"></i>
                <h4 class="text-lg font-semibold text-white">
                  Innovation Hub
                </h4>
              </div>
              <p class="text-gray-300">5 Global R&D Centers</p>
            </div>
            <div class="bg-white/5 rounded-xl p-6 border border-teal-500/20">
              <div class="flex items-center gap-4 mb-4">
                <i class="fa-solid fa-certificate text-2xl text-blue-400"></i>
                <h4 class="text-lg font-semibold text-white">
                  Certifications
                </h4>
              </div>
              <p class="text-gray-300">ISO</p>
            </div>
          </div>
          <div class="bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-2xl p-8 border border-purple-500/20">
            <h3 class="text-2xl font-semibold text-white mb-6">
              Core Values
            </h3>
            <div class="grid sm:grid-cols-2 gap-6">
              <div class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">Innovation First</span>
              </div>
              <div class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">Client Success</span>
              </div>
              <div class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">Quality Focus</span>
              </div>
              <div class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">Global Impact</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Success Partners Marquee -->
  <section id="partners" class="py-12 sm:py-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div
        class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900/50 to-slate-800/50 border border-white/10 p-6 sm:p-12">
        <div
          class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
        </div>
        <div class="relative flex flex-col md:flex-row gap-8">
          <div class="flex flex-col justify-center gap-8">
            <div class="space-y-2">
              <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase block">Partners</span>
              <h2 class="text-3xl font-bold text-white">
                Success Partners
              </h2>
              <p class="text-gray-400">
                We proudly collaborate with global brands who trust our innovation and delivery.
              </p>
            </div>
          </div>

          <!-- <link crossorigin rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" /> -->
          <style>
            /* Outer swiper container */
            .swiper.marquee-swiper {
              mask-image: linear-gradient(to right,
                  transparent 0%,
                  white 10%,
                  white 90%,
                  transparent 100%);
            }

            .swiper-wrapper.marquee-swiper {
              transition-timing-function: linear;
              align-items: center;
            }

            /* Individual slides */
            .swiper-slide.marquee-swiper {
              width: 12rem;
              display: flex;
              align-items: center;
              justify-content: center;
            }
          </style>
          <!-- Swiper Container for Partner Logos -->
          <div class="swiper marquee-swiper w-full sm:w-[50vw]">
            <div class="swiper-wrapper">
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-teal-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-teal-500/0 to-blue-500/0 group-hover:from-teal-500/10 group-hover:to-blue-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <!-- Add fetchpriority="high" to first visible logo for LCP -->
                  <img loading="eager" fetchpriority="high" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Aralia.svg" alt="Aralia"
                    class="object-cover rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-blue-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-blue-500/0 to-purple-500/0 group-hover:from-blue-500/10 group-hover:to-purple-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/06/Rosa-pistrina.webp"
                    alt="Rosa Pistrina" class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Lashbo.svg" alt="Lashbo"
                    class="rounded-sm" />
                </div>
              </div>

              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-teal-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-teal-500/0 to-blue-500/0 group-hover:from-teal-500/10 group-hover:to-blue-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Micromunchi.svg" alt="Micromunchi"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-blue-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-blue-500/0 to-purple-500/0 group-hover:from-blue-500/10 group-hover:to-purple-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Ndessi-Finance.svg"
                    alt="Ndessi Finance" class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-gray-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-gray-500/0 to-gray-500/0 group-hover:from-gray-500/10 group-hover:to-gray-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/payrollninja.svg"
                    alt="payrollninja" class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/POD.svg" alt="POD"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/06/petdox-ai.webp" alt="Petdx"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Yokey.svg" alt="Yokey"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Spin-up.svg" alt="Spin Up"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Starwear.svg" alt="Spin Up"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Udlins.svg" alt="Udlins"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/vegpal.svg" alt="Vegpal"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/wander-wings.svg"
                    alt="Wander Wings" class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Wish-it.svg" alt="Wish It"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Wisl.svg" alt="Wisl"
                    class="rounded-sm" />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Explore the Power of Our Expertise Section -->
  <section id="services-section" class="pt-12 sm:pt-20 px-4 lg:px-8">
    <div class="max-w-7xl mx-auto">
      <!-- Header Section -->
      <div id="services-header" class="text-center mb-16">
        <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">
          Explore the Power of Our Expertise
        </h2>
      </div>
      <!-- Services Grid -->
      <div id="services-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <!-- App Development Card -->
        <div id="app-dev-card"
          class="bg-white/5 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:bg-white/10 transition-all duration-300 hover:-translate-y-2">
          <a href="<?php echo get_site_url(); ?>/services/mobile-app-development/">
            <div class="flex flex-col items-center text-center">
              <div class="w-16 h-16 bg-teal-500/20 rounded-full flex items-center justify-center mb-6">
                <i class="fa-solid fa-mobile-screen-button text-2xl text-teal-400"></i>
              </div>
              <h3 class="text-xl font-bold text-white mb-4">App Development</h3>
              <p class="text-gray-300 leading-relaxed">
                Create future-ready mobile applications with AI-enhanced features that deliver exceptional user experiences and measurable business growth across iOS and Android platforms.
              </p>
            </div>
          </a>
        </div>
        <!-- Web Development Card -->
        <div id="web-dev-card"
          class="bg-white/5 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:bg-white/10 transition-all duration-300 hover:-translate-y-2">
          <a href="<?php echo get_site_url(); ?>/services/web-development-services/">
            <div class="flex flex-col items-center text-center">
              <div class="w-16 h-16 bg-blue-500/20 rounded-full flex items-center justify-center mb-6">
                <i class="fa-solid fa-code text-2xl text-blue-400"></i>
              </div>
              <h3 class="text-xl font-bold text-white mb-4">Web Development</h3>
              <p class="text-gray-300 leading-relaxed">
                Build responsive, high-speed websites with AI-driven personalization and smart optimization that converts visitors into loyal customers and elevates your online presence.
              </p>
            </div>
          </a>
        </div>
        <!-- E-commerce Development Card -->
        <div id="ecommerce-dev-card"
          class="bg-white/5 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:bg-white/10 transition-all duration-300 hover:-translate-y-2">
          <a href="<?php echo get_site_url(); ?>/services/ecommerce-web-development/">
            <div class="flex flex-col items-center text-center">
              <div class="w-16 h-16 bg-teal-500/20 rounded-full flex items-center justify-center mb-6">
                <i class="fa-solid fa-shopping-cart text-2xl text-teal-400"></i>
              </div>
              <h3 class="text-xl font-bold text-white mb-4">E-commerce Development</h3>
              <p class="text-gray-300 leading-relaxed">
                Launch intelligent e-commerce platforms with machine learning-based recommendations, seamless checkout automation, and insights that drive sales and customer satisfaction.
              </p>
            </div>
          </a>
        </div>
        <!-- AI Development Card -->
        <div id="ai-dev-card"
          class="bg-white/5 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:bg-white/10 transition-all duration-300 hover:-translate-y-2">
          <a href="<?php echo get_site_url(); ?>/services/ai-development-services/">
            <div class="flex flex-col items-center text-center">
              <div class="w-16 h-16 bg-blue-500/20 rounded-full flex items-center justify-center mb-6">
                <i class="fa-solid fa-brain text-2xl text-blue-400"></i>
              </div>
              <h3 class="text-xl font-bold text-white mb-4">AI Development</h3>
              <p class="text-gray-300 leading-relaxed">
                Leverage the full potential of artificial intelligence with our custom AI development services including machine learning models, natural language processing, and predictive analytics that revolutionize your business operations.
              </p>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>
  <!-- Ratings Section -->
  <section id="ratings" class="py-12 sm:py-20 px-4">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase block mb-4">Recognition</span>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
          Industry Ratings &amp; Certifications
        </h2>
        <p class="sm:text-xl text-gray-300">
          Recognized and rated highly across leading platforms
        </p>
      </div>
      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Google -->
        <a href="https://www.google.com/maps/place/Equitysoft+Technologies+Pvt.+Ltd./@23.1140372,72.540843,15z/data=!4m6!3m5!1s0x395e83174e8dff25:0x9986b25f59688893!8m2!3d23.1140372!4d72.540843!16s%2Fg%2F11c8450_tp?en"
          target="_blank" rel="noopener noreferrer">
          <div
            class="group bg-white/5 rounded-2xl p-6 border border-teal-500/20 hover:bg-gradient-to-br hover:from-teal-500/10 hover:to-blue-500/10 transition-all duration-500">
            <div class="flex items-center gap-4 mb-4">
              <div
                class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fa-brands fa-google text-2xl text-teal-400"></i>
              </div>
              <span class="text-white font-semibold">Google Reviews</span>
            </div>
            <div class="flex items-center gap-2 mb-3">
              <div class="text-3xl font-bold text-white">4.9</div>
              <div class="flex gap-1">
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
              </div>
            </div>
            <p class="text-gray-400">Based on 80+ reviews</p>
          </div>
        </a>
        <!-- Clutch -->
        <a href="https://clutch.co/profile/equitysoft-technologies?" target="_blank" rel="nofollow noopener">
          <div
            class="group bg-white/5 rounded-2xl p-6 border border-teal-500/20 hover:bg-gradient-to-br hover:from-blue-500/10 hover:to-purple-500/10 transition-all duration-500">
            <div class="flex items-center gap-4 mb-4">
              <div
                class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-c text-2xl text-blue-400"></i>
              </div>
              <span class="text-white font-semibold">Clutch</span>
            </div>
            <div class="flex items-center gap-2 mb-3">
              <div class="text-3xl font-bold text-white">4.8</div>
              <div class="flex gap-1">
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star-half-alt text-yellow-400"></i>
              </div>
            </div>
            <p class="text-gray-400">Top B2B Company 2025</p>
          </div>
        </a>
        <!-- Trustpilot -->
        <a href="https://www.trustpilot.com/review/equitysoft.in" target="_blank" rel="nofollow noopener">
          <div
            class="group bg-white/5 rounded-2xl p-6 border border-teal-500/20 hover:bg-gradient-to-br hover:from-green-500/10 hover:to-teal-500/10 transition-all duration-500">
            <div class="flex items-center gap-4 mb-4">
              <div
                class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-500/20 to-teal-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-shield-check text-2xl text-green-400"></i>
              </div>
              <span class="text-white font-semibold">Trustpilot</span>
            </div>
            <div class="flex items-center gap-2 mb-3">
              <div class="text-3xl font-bold text-white">4.7</div>
              <div class="flex gap-1">
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star-half-alt text-yellow-400"></i>
              </div>
            </div>
            <p class="text-gray-400">Excellent Service Rating</p>
          </div>
        </a>
        <!-- ISO -->
        <a href="https://docs.google.com/document/u/0/d/e/2PACX-1vTIgI65Xft_hxnwKIIEom5KPsPV1MLdoPZ2Znf66Q6GTmG83fYjisWjI8AwwyIR887CjmRwcpW8WZwj/pub?pli=1"
          target="_blank" rel="nofollow noopener">
          <div
            class="group bg-white/5 rounded-2xl p-6 border border-teal-500/20 hover:bg-gradient-to-br hover:from-indigo-500/10 hover:to-purple-500/10 transition-all duration-500">
            <div class="flex items-center gap-4 mb-4">
              <div
                class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500/20 to-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-certificate text-2xl text-indigo-400"></i>
              </div>
              <span class="text-white font-semibold">ISO Certified</span>
            </div>
            <div class="flex items-center gap-2 mb-3">
              <div class="text-xl font-bold text-white">ISO 27001:2025</div>
            </div>
            <p class="text-gray-400">Security Certified</p>
          </div>
        </a>
      </div>
      <!-- Additional Ratings -->
      <div class="grid md:grid-cols-3 gap-6 mt-6">
        <!-- Glassdoor -->
        <a href="https://www.glassdoor.co.in/Overview/Working-at-Equitysoft-Technologies-EI_IE2217585.11,34.htm"
          target="_blank" rel="nofollow noopener">
          <div class="bg-white/5 rounded-xl p-6 border border-teal-500/20">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <i class="fa-solid fa-building text-2xl text-teal-400"></i>
                <span class="text-white font-semibold">Glassdoor</span>
              </div>
              <div class="flex items-center gap-2">
                <span class="text-2xl font-bold text-white">4.6</span>
                <i class="fa-solid fa-star text-yellow-400"></i>
              </div>
            </div>
            <p class="text-gray-400 mt-2">Best Place to Work 2025</p>
          </div>
        </a>
        <!-- Ambitionbox -->
        <a href="https://www.ambitionbox.com/reviews/equitysoft-technologies-reviews" target="_blank"
          rel="nofollow noopener">
          <div class="bg-white/5 rounded-xl p-6 border border-teal-500/20">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <i class="fa-solid fa-box text-2xl text-blue-400"></i>
                <span class="text-white font-semibold">Ambitionbox</span>
              </div>
              <div class="flex items-center gap-2">
                <span class="text-2xl font-bold text-white">4.5</span>
                <i class="fa-solid fa-star text-yellow-400"></i>
              </div>
            </div>
            <p class="text-gray-400 mt-2">Top Tech Employer</p>
          </div>
        </a>
        <!-- Medium -->
        <a href="https://medium.com/@equitysoft" target="_blank" rel="nofollow noopener">
          <div class="bg-white/5 rounded-xl p-6 border border-teal-500/20">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <i class="fa-brands fa-medium text-2xl text-purple-400"></i>
                <span class="text-white font-semibold">Medium</span>
              </div>
              <div class="flex items-center gap-2">
                <span class="text-white text-2xl font-semibold">50+</span>
                <i class="fa-solid fa-users text-purple-400"></i>
              </div>
            </div>
            <p class="text-gray-400 mt-2">Active Followers</p>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- Our Process Section -->
  <section id="app-features" class="py-10 md:py-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="text-center mb-8 md:mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Development Process</span>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
          Our Proven Development Process, Step by Step
        </h2>
        <p class="text-lg md:text-xl text-gray-300">
          A systematic approach to turning your ideas into intelligent, scalable digital products.
        </p>
      </div>
      <div class="grid lg:grid-cols-12 gap-20 sm:gap-8">
        <!-- Left navigation - sticky sidebar -->
        <div class="lg:col-span-4 lg:sticky lg:top-[8rem] self-start">
          <div class="bg-white/5 rounded-2xl border border-teal-500/20 p-6">
            <ul class="space-y-4" id="process-nav">
              <li>
                <a href="#requirements"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-clipboard-list text-2xl text-teal-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-teal-400">
                      Requirements
                    </h3>
                    <p class="text-sm text-gray-400">
                      Discovery &amp; Planning
                    </p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#planning"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-sitemap text-2xl text-blue-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-blue-400">
                      Planning
                    </h3>
                    <p class="text-sm text-gray-400">
                      Strategy &amp; Architecture
                    </p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#prototyping"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-bezier-curve text-2xl text-purple-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-purple-400">
                      Prototyping
                    </h3>
                    <p class="text-sm text-gray-400">Initial Design</p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#design"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-pink-500/20 to-rose-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-pen-ruler text-2xl text-pink-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-pink-400">
                      UI/UX Design
                    </h3>
                    <p class="text-sm text-gray-400">Visual Design</p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#development"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-code text-2xl text-amber-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-amber-400">
                      Development
                    </h3>
                    <p class="text-sm text-gray-400">Implementation</p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#testing"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-vial text-2xl text-green-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-green-400">
                      Testing
                    </h3>
                    <p class="text-sm text-gray-400">Quality Assurance</p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#deployment"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500/20 to-teal-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-rocket text-2xl text-cyan-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-cyan-400">
                      Deployment
                    </h3>
                    <p class="text-sm text-gray-400">
                      Launch &amp; Release
                    </p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#maintenance"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500/20 to-violet-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-wrench text-2xl text-indigo-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-indigo-400">
                      Maintenance
                    </h3>
                    <p class="text-sm text-gray-400">
                      Support &amp; Updates
                    </p>
                  </div>
                </a>
              </li>
            </ul>
          </div>
        </div>
        <!-- Right content - scrollable area -->
        <div class="lg:col-span-8 space-y-8" id="process-content">
          <div id="requirements" class="bg-white/5 rounded-2xl border border-teal-500/20 p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                <i class="fa-solid fa-clipboard-list text-3xl text-teal-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Requirements Gathering
                </h3>
                <p class="text-gray-400">
                  Understanding your vision and goals
                </p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              In-depth business analysis and research to understand your objectives and success metrics.
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-teal-400"></i>
                <span class="text-gray-300">Stakeholder interviews</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-teal-400"></i>
                <span class="text-gray-300">Feature prioritization</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-teal-400"></i>
                <span class="text-gray-300">Scope definition</span>
              </li>
            </ul>
          </div>
          <div id="planning" class="bg-white/5 rounded-2xl border border-blue-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                <i class="fa-solid fa-sitemap text-3xl text-blue-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Project Planning
                </h3>
                <p class="text-gray-400">Creating a roadmap for success</p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Building a comprehensive roadmap for smooth execution.
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-blue-400"></i>
                <span class="text-gray-300">Architecture design</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-blue-400"></i>
                <span class="text-gray-300">Timeline creation</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-blue-400"></i>
                <span class="text-gray-300">Resource allocation</span>
              </li>
            </ul>
          </div>
          <!-- Added the remaining sections that were missing -->
          <div id="prototyping" class="bg-white/5 rounded-2xl border border-purple-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
                <i class="fa-solid fa-bezier-curve text-3xl text-purple-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Prototyping
                </h3>
                <p class="text-gray-400">
                  Initial Design and Concept Validation
                </p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
               Bringing your vision to life with interactive prototypes and real-time validation.
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">User flow mapping</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">Iterative design feedback</span>
              </li>
            </ul>
          </div>
          <div id="design" class="bg-white/5 rounded-2xl border border-pink-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-pink-500/20 to-rose-500/20 flex items-center justify-center">
                <i class="fa-solid fa-pen-ruler text-3xl text-pink-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  UI/UX Design
                </h3>
                <p class="text-gray-400">
                  Creating beautiful user experiences
                </p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
               Creating seamless, visually engaging, and user-friendly interfaces for web and mobile apps.
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-pink-400"></i>
                <span class="text-gray-300">High-fidelity wireframes</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-pink-400"></i>
                <span class="text-gray-300">Brand-aligned visuals</span>
              </li>
            </ul>
          </div>
          <div id="development" class="bg-white/5 rounded-2xl border border-amber-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 flex items-center justify-center">
                <i class="fa-solid fa-code text-3xl text-amber-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Development
                </h3>
                <p class="text-gray-400">Building your solution</p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Transforming design into powerful, functional applications.
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-amber-400"></i>
                <span class="text-gray-300">Frontend & backend coding</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-amber-400"></i>
                <span class="text-gray-300">AI integration and APIs</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-amber-400"></i>
                <span class="text-gray-300">Agile development</span>
              </li>
            </ul>
          </div>
          <div id="testing" class="bg-white/5 rounded-2xl border border-green-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center">
                <i class="fa-solid fa-vial text-3xl text-green-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Testing
                </h3>
                <p class="text-gray-400">
                  Ensuring quality and reliability
                </p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Ensuring stability, security, and flawless performance across all devices.
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-green-400"></i>
                <span class="text-gray-300">Performance & regression testing</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-green-400"></i>
                <span class="text-gray-300">User acceptance validation</span>
              </li>
            </ul>
          </div>
          <div id="deployment" class="bg-white/5 rounded-2xl border border-cyan-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-500/20 to-teal-500/20 flex items-center justify-center">
                <i class="fa-solid fa-rocket text-3xl text-cyan-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Deployment
                </h3>
                <p class="text-gray-400">Taking your product live</p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Launching your project with precision and confidence.
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-cyan-400"></i>
                <span class="text-gray-300">Production setup</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-cyan-400"></i>
                <span class="text-gray-300">Post-launch monitoring</span>
              </li>
            </ul>
          </div>
          <div id="maintenance" class="bg-white/5 rounded-2xl border border-indigo-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500/20 to-violet-500/20 flex items-center justify-center">
                <i class="fa-solid fa-wrench text-3xl text-indigo-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Maintenance
                </h3>
                <p class="text-gray-400">Ongoing support and evolution</p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Continuous optimization, performance tuning, and long-term support for sustainable success.
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-indigo-400"></i>
                <span class="text-gray-300">Regular updates and feature enhancements</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-indigo-400"></i>
                <span class="text-gray-300">Performance monitoring and optimization</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-indigo-400"></i>
                <span class="text-gray-300">Technical support and troubleshooting</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section id="testimonials" class="py-12 sm:py-20 px-4">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase block mb-4">Client Stories</span>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
          What Our Clients Say
        </h2>
        <p class="sm:text-xl text-gray-300">
          Real experiences from businesses we've helped transform
        </p>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Featured Testimonial -->
        <div class="col-span-8">
          <div class="swiper featured-testimonials-swiper">
            <div class="flex justify-end items-center gap-4 mb-4">
              <div
                class="custom-swiper-button-prev select-none flex items-center justify-center hover:bg-white/10 text-white text-xl rounded-full w-12 h-12 border border-white/10">
                <i class="fas fa-chevron-left"></i>
              </div>
              <div
                class="custom-swiper-button-next select-none flex items-center justify-center hover:bg-white/10 text-white text-xl rounded-full w-12 h-12 border border-white/10">
                <i class="fas fa-chevron-right"></i>
              </div>
            </div>
            <div class="swiper-wrapper">
              <!-- Slide 1 -->
              <?php
              $args = array(
                'post_type' => 'testimonials',
                'posts_per_page' => -1, // Change to limit testimonials
              );

              function extract_youtube_id($url)
              {
                if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([^\?&"\'>]+)/', $url, $matches)) {
                  return $matches[1];
                }
                return '';
              }

              $testimonial_query = new WP_Query($args);

              if ($testimonial_query->have_posts()):
                while ($testimonial_query->have_posts()):
                  $testimonial_query->the_post();

                  $title = get_field('client_short_title');
                  $desc = get_field('client_short_desc');
                  $video_url = get_field('video_url');

                  $video_id = extract_youtube_id($video_url);
                  $embed_url = $video_id ? "https://www.youtube.com/embed/{$video_id}" : '';
                  ?>

                  <div
                    class="swiper-slide bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8 border border-teal-500/20">
                    <div class="flex flex-col md:flex-row gap-8">
                      <div>
                        <div class="relative">
                          <?php if ($embed_url): ?>
                            <iframe class="rounded-xl w-full sm:w-[400px] h-[250px]" src="<?php echo esc_url($embed_url); ?>"
                              title="<?php echo esc_attr($title); ?>" frameborder="0"
                              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                              referrerpolicy="strict-origin-when-cross-origin" allowfullscreen loading="lazy">
                            </iframe>
                          <?php endif; ?>
                        </div>
                        <div class="mt-4">
                          <h4 class="text-xl font-semibold text-teal-500">
                            <?php echo esc_html($title); ?>
                          </h4>
                        </div>
                      </div>
                      <div>
                        <?php
                        $rating = floatval(get_field('ratings')); // Ensure it's a float like 4.5
                        ?>

                        <div class="flex gap-1 mb-4">
                          <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?php if ($rating >= $i): ?>
                              <i class="fa-solid fa-star text-yellow-400"></i>
                            <?php elseif ($rating >= $i - 0.5): ?>
                              <i class="fa-solid fa-star-half-stroke text-yellow-400"></i>
                            <?php else: ?>
                              <i class="fa-regular fa-star text-yellow-400"></i>
                            <?php endif; ?>
                          <?php endfor; ?>
                        </div>
                        <p class="text-xl text-gray-300 italic leading-relaxed mb-6">
                          "<?php echo esc_html($desc); ?>"
                        </p>
                        <!-- <div class="flex items-center gap-4">
                                          <div class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-sm">
                                              Mobile App
                                          </div>
                                          <div class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-sm">
                                              Web Platform
                                          </div>
                                      </div> -->
                      </div>
                    </div>
                  </div>

                <?php endwhile;
                wp_reset_postdata();
              endif;
              ?>


            </div>
          </div>
        </div>

        <!-- Testimonial Stats -->
        <div class="col-span-8 lg:col-span-4 grid grid-cols-1 w-full gap-6">
          <div class="bg-white/5 rounded-xl p-6 w-full border border-teal-500/20">
            <div class="flex items-center gap-4 w-full">
              <div
                class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                <i class="fa-solid fa-users text-2xl text-teal-400"></i>
              </div>
              <div>
                <div class="text-2xl font-bold text-white">310+</div>
                <p class="text-gray-400">Happy Clients</p>
              </div>
            </div>
          </div>
          <div class="bg-white/5 rounded-xl p-6 border border-teal-500/20">
            <div class="flex items-center gap-4">
              <div
                class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                <i class="fa-solid fa-star text-2xl text-blue-400"></i>
              </div>
              <div>
                <div class="text-2xl font-bold text-white">4.9/5</div>
                <p class="text-gray-400">Average Rating</p>
              </div>
            </div>
          </div>
          <div class="bg-white/5 rounded-xl p-6 border border-teal-500/20">
            <div class="flex items-center gap-4">
              <div
                class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
                <i class="fa-solid fa-trophy text-2xl text-purple-400"></i>
              </div>
              <div>
                <div class="text-2xl font-bold text-white">98%</div>
                <p class="text-gray-400">Client Retention</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Additional Testimonials -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
        <?php
        $args = array(
          'post_type' => 'contactus-testimonil',
          'posts_per_page' => -1, // You can limit if needed
        );

        $query = new WP_Query($args);

        if ($query->have_posts()):
          while ($query->have_posts()):
            $query->the_post();
            $title = get_the_title();
            $subtitle = get_field('title');
            $description = get_field('description');
            $platform_icon = get_field('review_plateform_icon'); // Should be the icon class, like 'fa-brands fa-clutch'
            $platform_url = get_field('review_plateform_url');
            $post_id = get_the_ID();
            $thumbnail_id = get_post_thumbnail_id($post_id);

            $alt = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
            $title = get_the_title($thumbnail_id);
            ?>
            <div class="bg-white/5 rounded-xl p-6 border border-teal-500/20 hover:bg-white/10 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div>
                  <h4 class="text-white font-medium"><?php echo esc_html($title); ?></h4>
                  <?php if ($platform_url && $platform_icon): ?>
                    <a href="<?php echo esc_url($platform_url); ?>" target="_blank" rel="noopener noreferrer"
                      class="text-gray-400 text-sm inline-flex items-center gap-2">
                      <img loading="lazy" src="<?php echo esc_url($platform_icon); ?>" class="w-[80px] h-[25px] object-contain"
                        alt="<?php echo $title; ?>" title="<?php echo $title; ?>" />
                    </a>
                  <?php endif; ?>
                </div>
              </div>

              <p class="text-gray-300">
                "<?php echo esc_html($subtitle); ?>"
              </p>

              <p class="text-gray-300">
                "<?php echo esc_html($description); ?>"
              </p>
            </div>
            <?php
          endwhile;
          wp_reset_postdata();
        endif;
        ?>

      </div>
    </div>
    <style>
      .featured-testimonials-swiper .swiper-slide {
        height: fit-content;
      }
    </style>
  </section>
  <!-- Portfolio Section -->
  <section id="portfolio" class="py-12 sm:py-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="text-center mb-8 sm:mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase block mb-4">Our Work</span>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
          Featured Projects
        </h2>
        <p class="sm:text-xl text-gray-300">
          Discover our latest success stories and innovative solutions
        </p>
      </div>
      <div class="grid lg:grid-cols-2 gap-8 mb-12">
        <!-- Large Featured Project -->
        <?php
        $latest_portfolio = new WP_Query(array(
          'post_type' => 'portfolio',
          'posts_per_page' => 1,
          'post_status' => 'publish'
        ));

        if ($latest_portfolio->have_posts()):
          while ($latest_portfolio->have_posts()):
            $latest_portfolio->the_post();
            $featured_img = get_the_post_thumbnail_url(get_the_ID(), 'full');
            //$terms = get_the_terms(get_the_ID(), 'category'); // or your custom taxonomy
            $blogs_category = get_category_by_slug('portfolio');
            $portfolio_excerpt = get_field('portfolio_excerpt', get_the_ID());
            $thumb_id = get_post_thumbnail_id();
            $image_title = get_the_title($thumb_id); // Get media title
            $first_level = [];
            $second_level = [];

            if ($blogs_category) {
              $post_categories = get_the_category(get_the_ID());

              foreach ($post_categories as $cat) {
                // First-level child (direct child of "blogs")
                if ($cat->parent == $blogs_category->term_id) {
                  $first_level[] = $cat;
                } else {
                  // Check if it's a second-level child
                  $parent_cat = get_category($cat->parent);
                  if ($parent_cat && $parent_cat->parent == $blogs_category->term_id) {
                    $second_level[] = $cat;
                  }
                }
              }
            }

            ?>
            <div
              class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-teal-500/10 to-blue-500/10 border border-teal-500/20">
              <div class="relative max-h-[300px] overflow-hidden h-full">
                <img loading="lazy" src="<?php echo esc_url($featured_img); ?>"
                  class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500"
                  title="<?php echo $image_title; ?>" alt="<?php echo $image_title; ?>" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent"></div>
                <div class="absolute bottom-4 left-4 flex gap-2 flex-wrap">
                  <?php
                  foreach (array_merge($first_level, $second_level) as $term) {
                    echo '<span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 backdrop-blur-xl text-sm border border-teal-500/20">' . esc_html($term->name) . '</span>';
                  }

                  ?>
                </div>
              </div>
              <div class="p-6 sm:p-8">
                <div class="flex flex-col justify-between gap-4">
                  <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                    <?php the_title(); ?>
                  </h3>
                  <p class="text-gray-300 mb-6">
                    <?php echo $portfolio_excerpt; ?>
                  </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-2 items-start sm:items-center justify-between">
                  <div class="flex items-start w-full sm:w-auto gap-6">
                    <div class="flex items-center gap-2">
                      <i class="fa-solid fa-users text-teal-400"></i>
                      <span class="text-gray-300">1M+ Users</span>
                    </div>
                    <div class="flex items-center gap-2">
                      <i class="fa-solid fa-star text-yellow-400"></i>
                      <span class="text-gray-300">4.9 Rating</span>
                    </div>
                  </div>
                  <a href="<?php the_permalink(); ?>">
                    <button
                      class="group flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-teal-500/20 to-blue-500/20 text-white hover:from-teal-500/30 hover:to-blue-500/30 transition-all">
                      View Details
                      <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </button>
                  </a>
                </div>
              </div>
            </div>
            <?php
          endwhile;
          wp_reset_postdata();
        else:
          echo '<p class="text-white">No portfolio item found.</p>';
        endif;
        ?>
        <!-- Stats & Secondary Project -->
        <div class="space-y-8">
          <?php
          $second_portfolio = new WP_Query(array(
            'post_type' => 'portfolio',
            'posts_per_page' => 1,
            'offset' => 1, // Skip the latest post
            'post_status' => 'publish'
          ));

          if ($second_portfolio->have_posts()):
            while ($second_portfolio->have_posts()):
              $second_portfolio->the_post();
              $featured_img = get_the_post_thumbnail_url(get_the_ID(), 'full');
              $blogs_category = get_category_by_slug('portfolio');
              $portfolio_excerpt = get_field('portfolio_excerpt', get_the_ID());
              $thumb_id = get_post_thumbnail_id();
              $image_title = get_the_title($thumb_id); // Get media title
              $first_level = [];
              $second_level = [];

              if ($blogs_category) {
                $post_categories = get_the_category(get_the_ID());

                foreach ($post_categories as $cat) {
                  // First-level child (direct child of "blogs")
                  if ($cat->parent == $blogs_category->term_id) {
                    $first_level[] = $cat;
                  } else {
                    // Check if it's a second-level child
                    $parent_cat = get_category($cat->parent);
                    if ($parent_cat && $parent_cat->parent == $blogs_category->term_id) {
                      $second_level[] = $cat;
                    }
                  }
                }
              }
              ?>
              <div
                class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-purple-500/10 to-pink-500/10 border border-purple-500/20">
                <div class="relative max-h-[300px] overflow-hidden h-full">
                  <img loading="lazy" src="<?php echo esc_url($featured_img); ?>"
                    class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500"
                    title="<?php echo $image_title; ?>" alt="<?php echo $image_title; ?>" />
                  <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent"></div>
                  <div class="absolute bottom-4 left-4 flex flex-wrap gap-2">
                    <?php
                    foreach (array_merge($first_level, $second_level) as $term) {
                      echo '<span class="px-3 py-1 rounded-full bg-purple-500/20 backdrop-blur-xl text-purple-300 text-sm border border-purple-500/20">' . esc_html($term->name) . '</span>';
                    }
                    ?>
                  </div>
                </div>
                <div class="p-6 sm:p-8">
                  <div class="flex flex-col justify-between gap-4">
                    <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-purple-400 transition-colors">
                      <?php the_title(); ?>
                    </h3>
                    <p class="text-gray-300 mb-6">
                      <?php echo $portfolio_excerpt; ?>
                    </p>
                  </div>
                  <div class="flex flex-col sm:flex-row gap-2 items-start sm:items-center justify-between">
                    <div class="flex items-start w-full sm:w-auto gap-6">
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-users text-teal-400"></i>
                        <span class="text-gray-300">1M+ Users</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-star text-yellow-400"></i>
                        <span class="text-gray-300">4.9 Rating</span>
                      </div>
                    </div>
                    <a href="<?php the_permalink(); ?>">
                      <button
                        class="group flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-teal-500/20 to-blue-500/20 text-white hover:from-teal-500/30 hover:to-blue-500/30 transition-all">
                        View Details
                        <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                      </button>
                    </a>
                  </div>
                </div>
              </div>
              <?php
            endwhile;
            wp_reset_postdata();
          endif;
          ?>
        </div>
      </div>
      <!-- Project Grid -->
      <div class="grid md:grid-cols-3 gap-6">
        <?php
        $third_portfolio = new WP_Query(array(
          'post_type' => 'portfolio',
          'posts_per_page' => 3,
          'offset' => 2, // Skip the first two
          'post_status' => 'publish'
        ));

        if ($third_portfolio->have_posts()):
          while ($third_portfolio->have_posts()):
            $third_portfolio->the_post();
            $featured_img = get_the_post_thumbnail_url(get_the_ID(), 'full');
            $permalink = get_permalink();
            $title = get_the_title();
            $thumb_id = get_post_thumbnail_id();
            $image_title = get_the_title($thumb_id); // Get media title
            $portfolio_excerpt = get_field('portfolio_excerpt', get_the_ID());
            $first_level = [];
            $second_level = [];

            if ($blogs_category) {
              $post_categories = get_the_category(get_the_ID());

              foreach ($post_categories as $cat) {
                // First-level child (direct child of "blogs")
                if ($cat->parent == $blogs_category->term_id) {
                  $first_level[] = $cat;
                } else {
                  // Check if it's a second-level child
                  $parent_cat = get_category($cat->parent);
                  if ($parent_cat && $parent_cat->parent == $blogs_category->term_id) {
                    $second_level[] = $cat;
                  }
                }
              }
            }
            ?>
            <a href="<?php echo esc_url($permalink); ?>">
              <div
                class="group bg-gradient-to-br from-blue-500/10 to-teal-500/10 rounded-xl overflow-hidden border border-blue-500/20 hover:bg-gradient-to-br hover:from-blue-500/20 hover:to-teal-500/20 transition-all">
                <div class="relative aspect-[4/3] overflow-hidden">
                  <img loading="lazy" src="<?php echo esc_url($featured_img); ?>"
                    class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500"
                    title="<?php echo $image_title ?>" alt="<?php echo $image_title; ?>" />
                  <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent"></div>
                  <div class="absolute bottom-4 left-4 flex items-center gap-2">
                    <?php
                    foreach (array_merge($first_level, $second_level) as $term) {
                      echo '<span class="px-3 py-1 rounded-full bg-blue-500/20 backdrop-blur-xl text-blue-300 text-sm border border-blue-500/20">' . esc_html($term->name) . '</span>';
                    }
                    ?>
                  </div>
                </div>
                <div class="p-6">
                  <h3 class="text-xl font-bold text-white mb-3 group-hover:text-blue-400 transition-colors line-clamp-1">
                    <?php echo esc_html($title); ?>
                  </h3>
                  <p class="text-gray-300 mb-4 line-clamp-2">
                    <?php echo esc_html($portfolio_excerpt); ?>
                  </p>
                  <button class="flex items-center gap-2 text-blue-400 group-hover:translate-x-2 transition-transform">
                    View Details
                    <i class="fa-solid fa-arrow-right"></i>
                  </button>
                </div>
              </div>
            </a>
            <?php
          endwhile;
          wp_reset_postdata();
        endif;
        ?>

      </div>
    </div>
  </section>
  <!-- Our Blogs Section -->
  <section id="our-blogs" class="py-12 sm:py-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 sm:mb-16">
        <div class="space-y-4">
          <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase block">Featured Stories</span>
          <h2 class="text-3xl md:text-4xl font-bold text-white">
            Our Latest Insights
          </h2>
          <p class="sm:text-xl text-gray-300">
            Stay ahead with insights from our expert team
          </p>
        </div>
        <a href="/blogs/" class="group inline-flex items-center gap-2 mt-4 md:mt-0">
          <span
            class="relative px-6 py-3 bg-gradient-to-r from-teal-500 to-blue-500 rounded-lg text-white font-medium overflow-hidden">
            <div
              class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
            </div>
            <span class="relative flex items-center gap-2">
              View All Articles
              <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
            </span>
          </span>
        </a>
      </div>
      <?php get_template_part('template-parts/blogs/blog-part'); ?>
    </div>
  </section>
  <!-- CTA Section -->
  <section id="cta" class="py-12 sm:py-20 px-4 relative overflow-hidden">
    <div class="absolute inset-0">
      <div class="absolute inset-0 bg-gradient-to-br from-slate-900/90 via-teal-900/90 to-blue-900/90"></div>
      <div
        class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
      </div>
      <div
        class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJub25lIiBzdHJva2U9InJnYmEoMCwyNTUsMjU1LDAuMSkiIHN0cm9rZS13aWR0aD0iMiIvPjwvc3ZnPg==')] opacity-10">
      </div>
    </div>
    <div class="container mx-auto relative">
      <div class="max-w-4xl mx-auto text-center">
        <h2
          class="text-xl md:text-4xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400 mb-8 leading-tight">
          AI-Driven
          <span class="text-white">Solutions Built for Today’s Market Needs</span>
        </h2>
        <p class="sm:text-xl text-gray-300 mb-12 leading-relaxed">
          At Equitysoft Technologies, we build AI solutions that help businesses move faster, work smarter, and achieve sustainable growth in competitive global markets.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
          <a href="<?php echo get_site_url(); ?>/contact-us/">
            <button
              class="group relative w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden">
              <div
                class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
              </div>
              <span class="relative flex items-center justify-center gap-2">
                Schedule Consultation
                <i class="fa-solid fa-calendar-check group-hover:translate-x-1 transition-transform"></i>
              </span>
            </button>
          </a>
        </div>
        <div class="mt-12 grid grid-cols-2 md:grid-cols-4 gap-6">
          <div class="bg-white/5 backdrop-blur-xl rounded-xl p-4 border border-white/10">
            <div class="text-2xl font-bold text-teal-400 mb-1">24/7</div>
            <p class="text-gray-400 text-sm">Support</p>
          </div>
          <div class="bg-white/5 backdrop-blur-xl rounded-xl p-4 border border-white/10">
            <div class="text-2xl font-bold text-blue-400 mb-1">4.9/5</div>
            <p class="text-gray-400 text-sm">Client Rating</p>
          </div>
          <div class="bg-white/5 backdrop-blur-xl rounded-xl p-4 border border-white/10">
            <div class="text-2xl font-bold text-purple-400 mb-1">
              2 Hours
            </div>
            <p class="text-gray-400 text-sm">Response Time</p>
          </div>
          <div class="bg-white/5 backdrop-blur-xl rounded-xl p-4 border border-white/10">
            <div class="text-2xl font-bold text-pink-400 mb-1">100%</div>
            <p class="text-gray-400 text-sm">Quality Commitment</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Industry Leaders Section -->
  <section id="map-section" class="py-16 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
    <div class="container mx-auto px-4">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-white mb-4">
          Trusted by Industry Leaders
        </h2>
        <p class="text-gray-300 max-w-2xl mx-auto">
          Recognized globally for innovation, reliability, and AI-driven excellence.
        </p>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8 items-center">
        <div
          class="bg-white/5 h-full backdrop-blur-xl border border-white/10 rounded-xl p-6 flex items-center justify-center transition-all duration-300 hover:bg-white/10">
          <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/badge1.webp" alt="Web Dev" title="Web Dev"
            class="object-cover w-[300px]">
        </div>
        <div
          class="bg-white/5 h-full backdrop-blur-xl border border-white/10 rounded-xl p-4 flex items-center justify-center transition-all duration-300 hover:bg-white/10">
          <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/badge2.webp" alt="techreviewer"
            title="techreviewer" class="object-cover w-[300px]">
        </div>
        <div
          class="bg-white/5 h-full backdrop-blur-xl border border-white/10 rounded-xl p-4 flex items-center justify-center transition-all duration-300 hover:bg-white/10">
          <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/badge3.webp" alt="businessfirms"
            title="businessfirms" class="object-cover w-[300px]">
        </div>
        <div
          class="bg-white/5 h-full backdrop-blur-xl border border-white/10 rounded-xl p-4 flex items-center justify-center transition-all duration-300 hover:bg-white/10">
          <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/06/Group-1597880419-1.webp" alt="dallas"
            title="dallas" class="object-cover w-[300px]">

        </div>
        <div
          class="bg-white/5 h-full backdrop-blur-xl border border-white/10 rounded-xl p-4 flex items-center justify-center transition-all duration-300 hover:bg-white/10">
          <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/06/designrush.webp" alt="Designrush"
            title="Designrush" class="object-cover w-[300px]">

        </div>
        <div
          class="bg-white/5 h-full backdrop-blur-xl border border-white/10 rounded-xl p-4flex items-center justify-center transition-all duration-300 hover:bg-white/10">
          <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/06/Frame-36.webp" alt="Cluth" title="Clutch"
            class="object-contain w-[300px]">
        </div>
      </div>
    </div>
  </section>
</div>
<!-- Move Swiper CSS/JS to load async/defer and only on demand -->
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" media="print" onload="this.media='all'">
<noscript>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
</noscript>
<script defer src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->
<!-- Defer FontAwesome if not already deferred -->
<!-- <script defer src="https://kit.fontawesome.com/your-kit.js" crossorigin="anonymous"></script> -->
<!-- Defer custom scripts to reduce TBT -->
<script defer>
  // Get all navigation items
  const navItems = document.querySelectorAll("#process-nav a");

  // Add click event for smooth scrolling
  navItems.forEach((item) => {
    item.addEventListener("click", function (e) {
      e.preventDefault();
      const targetId = this.getAttribute("href").substring(1);
      const targetElement = document.getElementById(targetId);

      if (targetElement) {
        // Smooth scroll to the target
        window.scrollTo({
          top: targetElement.offsetTop - 100, // Offset to account for any fixed headers
          behavior: "smooth",
        });

        // Add active state to clicked item and remove from others
        navItems.forEach((navItem) => {
          navItem.classList.remove("bg-white/5");
        });
        this.classList.add("bg-white/5");
      }
    });
  });

  // Highlight nav items on scroll
  const observerOptions = {
    root: null,
    rootMargin: "-20% 0px -70% 0px", // Adjust these values to control when highlights change
    threshold: 0,
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const targetId = entry.target.id;
        navItems.forEach((item) => {
          const href = item.getAttribute("href").substring(1);
          if (href === targetId) {
            item.classList.add("bg-white/5");
          } else {
            item.classList.remove("bg-white/5");
          }
        });
      }
    });
  }, observerOptions);

  // Observe each section
  document.querySelectorAll("#process-content > div").forEach((section) => {
    observer.observe(section);
  });

  // Set first nav item as active by default
  if (navItems.length > 0) {
    navItems[0].classList.add("bg-white/5");
  }
</script>

<?php
get_footer();
