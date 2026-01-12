<?php
/**
 * Template Name: Health & Fitness
 */
get_header();
$site_url = get_site_url();
?>
<div id="main-container" class="min-h-screen bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
  <!-- Hero Section -->
  <section id="hero"
    class="relative py-10 md:py-20 min-h-[calc(100vh-80px)] flex items-center justify-center px-4 overflow-hidden">
    <div class="absolute inset-0">
      <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 opacity-90"></div>
      <div
        class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
      </div>
      <div
        class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJub25lIiBzdHJva2U9InJnYmEoMCwyNTUsMjU1LDAuMSkiIHN0cm9rZS13aWR0aD0iMiIvPjwvc3ZnPg==')] opacity-10">
      </div>
    </div>
    <div class="container mx-auto relative">
      <div class="grid grid-cols-12 sm:gap-8">
        <div class="col-span-12 lg:col-span-6 space-y-8">
          <div class="flex flex-wrap gap-3">
            <span
              class="animate-float-1 flex items-center gap-2 px-4 py-2 rounded-xl bg-teal-500/20 text-teal-300 text-sm backdrop-blur-xl">
              <i class="fa-solid fa-heart-pulse"></i> Health &amp; Fitness
            </span>
            <span
              class="animate-float-2 flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-500/20 text-blue-300 text-sm backdrop-blur-xl">
              <i class="fa-solid fa-mobile-screen"></i> Digital Solutions
            </span>
          </div>
          <div class="relative">
            <div class="absolute -inset-1"></div>
            <h1
              class="relative text-4xl sm:text-5xl md:text-7xl xl:text-7xl font-bold leading-tight bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300 animate-gradient">
              Fitness app development services
            </h1>
          </div>
          <p class="text-lg md:text-xl text-gray-300 leading-relaxed max-w-xl">
            Build a Premium Fitness App with Maximum Features at Minimum Cost – with Equitysoft Technologies
          </p>
          <div class="flex flex-col sm:flex-row items-center gap-4">
            <a class="w-full sm:w-fit" href="<?php echo $site_url; ?>/contact-us/">
              <button
                class="group w-full sm:w-fit relative px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden">
                <div
                  class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                </div>
                <span class="relative flex items-center gap-2">
                  Start your Fitness Journey
                  <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </span>
              </button>
            </a>
            <a class="w-full sm:w-fit" href="<?php echo $site_url; ?>/our-portfolio/">
              <button
                class="group w-full sm:w-fit relative px-8 py-4 rounded-xl text-white font-semibold overflow-hidden">
                <div class="absolute inset-0 border-2 border-teal-500/50 rounded-xl"></div>
                <div
                  class="absolute inset-0 bg-teal-500/10 btn-bg scale-x-0 group-hover:scale-x-100 transition-transform origin-left">
                </div>
                <span class="relative flex items-center gap-2">
                  <i class="fa-solid fa-play text-teal-400"></i>
                  Our portfolio
                </span>
              </button>
            </a>
          </div>
          <div class="flex flex-col sm:flex-row items-start sm:items-center gap-8 sm:pt-8">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 rounded-full bg-teal-500/20 flex items-center justify-center">
                <i class="fa-solid fa-users text-2xl text-teal-400"></i>
              </div>
              <div>
                <div class="text-2xl font-bold text-white">1M+</div>
                <div class="text-gray-400">Active Users</div>
              </div>
            </div>
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center">
                <i class="fa-solid fa-dumbbell text-2xl text-blue-400"></i>
              </div>
              <div>
                <div class="text-2xl font-bold text-white">500+</div>
                <div class="text-gray-400">Fitness Partners</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-span-12 lg:col-span-6 relative">
          <div class="absolute top-0 right-0 w-80 h-80 bg-teal-500/30 rounded-full blur-3xl animate-pulse"></div>
          <div class="absolute bottom-0 left-0 w-80 h-80 bg-blue-500/30 rounded-full blur-3xl animate-pulse delay-700">
          </div>
          <div class="relative grid sm:grid-cols-2 gap-4 p-4 mt-4 sm:mt-0">
            <div class="space-y-4 animate-float-1">
              <div
                class="bg-white/5 backdrop-blur-xl p-6 rounded-2xl border border-white/10 transform hover:scale-105 transition-transform">
                <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/health1.webp"
                  alt="health and fitness app development" class="w-full h-auto rounded-xl image-radius" />
              </div>
              <div class="bg-gradient-to-r from-teal-500/20 to-blue-500/20 backdrop-blur-xl p-4 rounded-xl">
                <div class="flex items-center gap-3">
                  <i class="fa-solid fa-heart-pulse text-2xl text-teal-400"></i>
                  <div>
                    <p class="text-white font-medium">Health Tracking</p>
                    <p class="text-sm text-gray-400">
                      Real-time Monitoring
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="space-y-4 sm:pt-12 animate-float-2">
              <div class="bg-gradient-to-r from-blue-500/20 to-teal-500/20 backdrop-blur-xl p-4 rounded-xl">
                <div class="flex items-center gap-3">
                  <i class="fa-solid fa-dumbbell text-2xl text-blue-400"></i>
                  <div>
                    <p class="text-white font-medium">Workout Plans</p>
                    <p class="text-sm text-gray-400">Personalized</p>
                  </div>
                </div>
              </div>
              <div
                class="bg-white/5 backdrop-blur-xl p-6 rounded-2xl border border-white/10 transform hover:scale-105 transition-transform">
                <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/health-2.webp"
                  alt="health and fitness app development" class="w-full h-auto rounded-xl image-radius" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <style>
      .animate-float-1 {
        animation: float1 6s ease-in-out infinite;
      }

      .animate-float-2 {
        animation: float2 8s ease-in-out infinite;
      }

      .animate-gradient {
        background-size: 200% 200%;
        animation: gradient 8s ease infinite;
      }

      @keyframes float1 {

        0%,
        100% {
          transform: translateY(0);
        }

        50% {
          transform: translateY(-10px);
        }
      }

      @keyframes float2 {

        0%,
        100% {
          transform: translateY(0);
        }

        50% {
          transform: translateY(-15px);
        }
      }

      @keyframes gradient {
        0% {
          background-position: 0% 50%;
        }

        50% {
          background-position: 100% 50%;
        }

        100% {
          background-position: 0% 50%;
        }
      }
    </style>
  </section>
  <!-- Solutions List Section -->
  <section id="health-solutions" class="pt-10 md:pt-20 px-4 relative overflow-hidden">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Our Solutions</span>
        <h2 class="text-4xl font-bold text-white mb-4">
          Comprehensive Health &amp; Fitness Solutions
        </h2>
        <p class="text-xl text-gray-300">
          Empowering your wellness journey with innovative digital solutions
        </p>
      </div>

      <!-- Swiper Container -->
      <div class="swiper solutionsSwiper">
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
          <!-- Solution Card 1 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl bg-white/5 flex flex-col-reverse sm:flex-row justify-between gap-2 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Personalized Training App Development
                </h2>
                <p class="space-y-4 text-gray-300">Offer custom-built fitness app development that delivers
                  tailored workout plans based on your users’ fitness levels, goals, and preferences. Our personalized
                  training apps keep them motivated with smart milestones, boosting retention and results. Partner with
                  us
                  to build your branded personal training app.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-3.webp"
                  alt="Personalized Training App Development">
              </div>
            </div>
          </div>

          <!-- Solution Card 2 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Nutrition & Diet Tracking Platform
                </h2>
                <p class="space-y-4 text-gray-300">Launch a feature-rich nutrition tracking platform that offers meal
                  planning, calorie and macro tracking, and smart dietary guidance. Help your users achieve weight goals
                  and overall wellness with intuitive nutrition apps. We’ll design your diet & nutrition app from
                  scratch.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-4.webp"
                  alt="Nutrition & Diet Tracking Platform">
              </div>
            </div>
          </div>
          <!-- Solution Card 3 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Advanced Activity Tracking Apps
                </h2>
                <p class="space-y-4 text-gray-300">Create a powerful activity tracking app that monitors steps,
                  distance, calories burned, and daily physical goals. Keep your users accountable with real-time
                  insights and gamified progress. Let’s build a fitness tracker your customers will love.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-5.webp"
                  alt="Advanced Activity Tracking Apps">
              </div>
            </div>
          </div>
          <!-- Solution Card 4 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Workout & Exercise App Solutions
                </h2>
                <p class="space-y-4 text-gray-300">Offer an interactive workout app complete with video libraries,
                  timers, and personalized exercise routines. Perfect for gyms, trainers, and studios looking to scale
                  their services with digital tools. We’ll tailor it to your business.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-6.webp"
                  alt="Workout & Exercise App Solutions">
              </div>
            </div>
          </div>
          <!-- Solution Card 5 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Yoga & Meditation App Development
                </h2>
                <p class="space-y-4 text-gray-300">Create serene, fully-branded yoga center apps with class scheduling,
                  instructor profiles, meditation timers, and on-demand videos. Grow your membership and foster a loyal
                  wellness community. Launch your yoga app with us.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-8.webp"
                  alt="Yoga & Meditation App Development">
              </div>
            </div>
          </div>
          <!-- Solution Card 6 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Wearable Fitness App Integration
                </h2>
                <p class="space-y-4 text-gray-300">We build wearable fitness apps that seamlessly integrate with Fitbit,
                  Garmin, Apple Watch, and other IoT devices to track heart rate, sleep, and daily activity. Offer
                  next-level health insights by syncing real-time data into your platform.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-7.webp"
                  alt="Wearable Fitness App Integration">
              </div>
            </div>
          </div>
          <!-- Solution Card 7 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Social Fitness Platform Development
                </h2>
                <p class="space-y-4 text-gray-300">Turn your wellness services into a social fitness app where users can
                  join groups, compete in challenges, and share their milestones. Drive engagement and community growth
                  with social-driven features.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-9.webp"
                  alt="Social Fitness Platform Development">
              </div>
            </div>
          </div>
          <!-- Solution Card 8 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Virtual Coaching & Telehealth Platforms
                </h2>
                <p class="space-y-4 text-gray-300">Deliver secure virtual health & wellness platforms for therapy,
                  coaching, or specialized care with video calls, chat, scheduling, and payment systems. Expand your
                  reach and offer services anytime, anywhere.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-11.webp"
                  alt="Virtual Coaching & Telehealth Platforms">
              </div>
            </div>
          </div>
          <!-- Solution Card 9 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Health Monitoring Systems & IoT Integration
                </h2>
                <p class="space-y-4 text-gray-300">Use wearable sync and manual inputs to track metrics like weight,
                  blood pressure, heart rate, or glucose. Perfect for health clinics, biohacking brands, and wellness
                  startups needing a comprehensive health monitoring system.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-12.webp"
                  alt="Health Monitoring Systems & IoT Integration">
              </div>
            </div>
          </div>
          <!-- Solution Card 10 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Subscription & Membership Management Solutions
                </h2>
                <p class="space-y-4 text-gray-300">Simplify your operations with software that manages memberships,
                  recurring payments, loyalty rewards, and usage analytics. Ideal for gyms, online fitness platforms,
                  and wellness studios. Automate your subscription business with us.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-15.webp"
                  alt="Subscription & Membership Management Solutions">
              </div>
            </div>
          </div>

          <!-- Solution Card 11 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Corporate Wellness SaaS Platforms
                </h2>
                <p class="space-y-4 text-gray-300">Offer businesses a custom-built corporate wellness SaaS platform
                  where employees can track steps, join team challenges, or attend online workshops. Complete with
                  company dashboards and detailed analytics. Grow your B2B wellness services.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-16.webp"
                  alt="Corporate Wellness SaaS Platforms">
              </div>
            </div>
          </div>

          <!-- Solution Card 12 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Secure Client & Patient Portals
                </h2>
                <p class="space-y-4 text-gray-300">Build trust with a HIPAA & GDPR-compliant patient portal where
                  clients can view reports, prescriptions, past visits, and handle secure payments or renewals. Designed
                  for clinics, specialized therapy, or personalized wellness programs.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-17.webp"
                  alt="Secure Client & Patient Portals">
              </div>
            </div>
          </div>

          <!-- Solution Card 13 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  AI Health Coaching Apps
                </h2>
                <p class="space-y-4 text-gray-300">Leverage the power of AI with a personal wellness app that acts as a
                  smart coach. Offer chatbot guidance on sleep, fitness, nutrition, and mental health — delivering 24/7
                  support that feels personal.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-19.webp" alt="AI Health Coaching Apps">
              </div>
            </div>
          </div>
          <!-- Solution Card 14 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Digital Health Assessments & Onboarding Tools
                </h2>
                <p class="space-y-4 text-gray-300">Onboard new users with interactive digital assessments that build
                  personalized fitness or wellness profiles and set custom goals from the start. Automate your first
                  impression and show your expertise instantly.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-18.webp"
                  alt="Digital Health Assessments & Onboarding Tools">
              </div>
            </div>
          </div>

          <!-- Solution Card 15 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Gamified Progress & Goal Tracking
                </h2>
                <p class="space-y-4 text-gray-300">Keep users hooked with goal tracking features, achievement badges,
                  and progress dashboards — whether they’re focused on weight loss, strength building, or mindfulness
                  streaks. Turn milestones into motivation.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-21.webp"
                  alt="Gamified Progress & Goal Tracking">
              </div>
            </div>
          </div>
          <!-- Solution Card 16 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  eCommerce & Wellness Store Development
                </h2>
                <p class="space-y-4 text-gray-300">Sell supplements, fitness gear, pet wellness products, or exclusive
                  digital courses with our custom eCommerce storefronts. We integrate secure payment gateways,
                  inventory, and shipping tools to grow your online wellness business.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-20.webp"
                  alt="eCommerce & Wellness Store Development">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Background Elements -->
    <div class="absolute top-40 left-20 w-72 h-72 bg-teal-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 right-20 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl"></div>

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const swiper = new Swiper(".solutionsSwiper", {
          slidesPerView: 1,
          spaceBetween: 24,
          grabCursor: true,
          loop: true,
          autoplay: {
            delay: 15000,
            disableOnInteraction: false,
            loop: true,
          },
          grid: {
            rows: 2,
            fill: "row",
          },
          navigation: {
            nextEl: ".custom-swiper-button-next",
            prevEl: ".custom-swiper-button-prev",
          },
          breakpoints: {
            // Mobile
            640: {
              slidesPerView: 1,
              grid: {
                rows: 2,
              },
            },
            // Tablet
            768: {
              slidesPerView: 2,
              grid: {
                rows: 2,
              },
            },
            // Desktop
            1024: {
              slidesPerView: 2,
              grid: {
                rows: 2,
              },
            },
          },
        });
      });
    </script>

    <style>
      .solutionsSwiper .swiper-wrapper {
        height: fit-content;
      }
    </style>
  </section>
  <!-- CTA Section -->
  <section id="cta-1" class="pt-10 md:pt-20 px-4">
    <div class="container mx-auto">
      <div class="bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-2xl p-8 sm:p-12 relative overflow-hidden">
        <div
          class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
        </div>
        <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
          <div class="lg:w-2/3">
            <h2 class="text-xl md:text-2xl lg:text-4xl font-bold text-white mb-4 heading">
              Empower Your Vision – Build a Fitness & Wellness App That Changes Lives
            </h2>
            <!-- <p class="text-lg md:text-xl text-gray-300">
                          Get a free consultation and project estimate tailored to your
                          needs
                        </p> -->
          </div>
          <div class="flex flex-wrap gap-4">
            <a href="<?php echo get_site_url(); ?>/contact-us/">
              <button
                class="px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold hover:shadow-xl hover:shadow-teal-500/20 transition-all">
                Schedule Consultation
              </button>
            </a>
            <!-- <button
                          class="px-8 py-4 border-2 border-teal-500/50 rounded-xl text-white font-semibold hover:bg-teal-500/10 transition-all"
                        >
                          View Portfolio
                        </button> -->
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Industry Use Cases Section -->
  <section id="industry-use-cases" class="py-10 md:py-20 px-4 relative">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Industry
          Applications</span>
        <h2 class="text-4xl font-bold text-white mb-4">
          Real-World Use Cases by Wellness & Fitness Sector
        </h2>
        <p class="text-xl text-gray-300">
          Explore how our solutions transform different segments of the
          health &amp; fitness industry
        </p>
      </div>
      <div class="grid grid-cols-12 gap-8">
        <div class="col-span-12 lg:col-span-4">
          <div class="sticky top-8 flex flex-col gap-4" id="process-nav">
            <a href="#category-healthcare">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-teal-400/20">
                <h3 class="text-2xl font-bold text-teal-400 mb-3">
                  Gyms & Fitness Studios
                </h3>
              </div>
            </a>

            <a href="#category-fitness">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-blue-500/20">
                <h3 class="text-2xl font-bold text-blue-400 mb-3">
                  Yoga, Pilates & Mindfulness Studios
                </h3>
              </div>
            </a>

            <a href="#category-wearable">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-pink-500/20">
                <h3 class="text-2xl font-bold text-pink-400 mb-3">
                  Online Fitness & Wellness Platforms
                </h3>
              </div>
            </a>

            <a href="#category-ai">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-rose-400/20">
                <h3 class="text-2xl font-bold text-rose-400 mb-3">
                  Nutrition & Healthy Lifestyle Brands
                </h3>
              </div>
            </a>

            <a href="#category-retail">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-amber-400/20">
                <h3 class="text-2xl font-bold text-amber-400 mb-3">
                  Private Health & Wellness Clinics
                </h3>
              </div>
            </a>

            <a href="#category-mentalhealth">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-indigo-400/20">
                <h3 class="text-2xl font-bold text-indigo-400 mb-3">
                  Wellness Product Brands & eCommerce
                </h3>
              </div>
            </a>

            <a href="#category-education">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-sky-400/20">
                <h3 class="text-2xl font-bold text-sky-400 mb-3">
                  Mental Health & Emotional Wellness
                </h3>
              </div>
            </a>

            <a href="#category-security">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-gray-400/20">
                <h3 class="text-2xl font-bold text-gray-400 mb-3">
                  Corporate Wellness Solutions
                </h3>
              </div>
            </a>

            <a href="#category-personalized-wellness">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-teal-400/20">
                <h3 class="text-2xl font-bold text-teal-400 mb-3">
                  Personalized Wellness & Biohacking
                </h3>
              </div>
            </a>

            <a href="#category-senior-wellness">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-orange-400/20">
                <h3 class="text-2xl font-bold text-orange-400 mb-3">
                  Senior Wellness & Active Ageing
                </h3>
              </div>
            </a>

            <a href="#category-pet-wellness">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-purple-400/20">
                <h3 class="text-2xl font-bold text-purple-400 mb-3">
                  Pet Wellness & Lifestyle Brands
                </h3>
              </div>
            </a>
          </div>
        </div>
        <div class="col-span-12 lg:col-span-8">
          <div class="space-y-6" id="process-content">
            <!-- Healthcare Cards -->
            <div id="category-healthcare"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-globe text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Gyms & Fitness Studios
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> A fitness chain needed a custom mobile app
                  to manage class bookings, live workout streaming, direct trainer communication, and seamless
                  subscription payments.</p>
                <p><span class="font-semibold text-white">Real value:</span> Boosts member retention and automates
                  scheduling and billing across multiple locations with modern fitness app development.</p>
              </div>
            </div>

            <div id="category-fitness"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-spa text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Yoga, Pilates & Mindfulness Studios
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> A boutique yoga studio offers hybrid
                  sessions (in-person and online) through a branded app that supports booking, monthly subscriptions,
                  and an on-demand video class library.</p>
                <p><span class="font-semibold text-white">Real value:</span> Increases online revenue, builds a loyal
                  community, and expands reach through integrated digital wellness features.</p>
              </div>
            </div>

            <div id="category-wearable"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-headphones text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Online Fitness & Wellness Platforms
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> A fitness influencer wanted a personal app
                  to host 30-day workout challenges, daily exercise videos, meal plans, and a private community chat.
                </p>
                <p><span class="font-semibold text-white">Real value:</span> Transforms followers into paying
                  subscribers and builds a scalable digital fitness brand.</p>
              </div>
            </div>

            <div id="category-ai"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-chart-pie text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Nutrition & Healthy Lifestyle Brands
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> A supplement company selling through
                  Shopify wanted a dedicated app to provide personalized supplement recommendations, manage monthly
                  subscriptions, and offer loyalty rewards.</p>
                <p><span class="font-semibold text-white">Real value:</span> Drives user engagement and increases
                  lifetime value with targeted nutrition and wellness app solutions.</p>
              </div>

            </div>

            <div id="category-retail"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-store text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Private Health & Wellness Clinics
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> A preventive health clinic offering lab
                  tests and nutrition consultations needed online booking, secure dashboards for test results,
                  teleconsultation video calls, and a CRM for patient follow-ups.</p>
                <p><span class="font-semibold text-white">Real value:</span> Enhances client convenience, improves
                  care coordination, and drives repeat visits through secure health and wellness platforms.</p>
              </div>
            </div>

            <div id="category-mentalhealth"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-spa text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Wellness Product Brands & eCommerce
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> A brand selling organic skincare products
                  wanted a mobile app to display their product catalog, run personalized skin quizzes, support
                  subscription box setup, and manage referral rewards.</p>
                <p><span class="font-semibold text-white">Real value:</span> Boosts conversion rates and builds
                  customer loyalty through personalized shopping experiences in wellness eCommerce apps.</p>
              </div>
            </div>

            <div id="category-education"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-book text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Mental Health & Emotional Wellness
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> A therapist group launched a mental
                  wellness app offering guided CBT programs, mood tracking, daily journals, and secure therapy session
                  bookings.</p>
                <p><span class="font-semibold text-white">Real value:</span> Scales mental health support and enables
                  hybrid care models with accessible digital wellness technology.</p>
              </div>
            </div>

            <div id="category-security"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-database text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Corporate Wellness Solutions
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> A company collaborated with a wellness tech
                  provider to deliver employee wellness programs featuring fitness goal tracking, step challenges,
                  weekly webinars, and burnout risk assessments.</p>
                <p><span class="font-semibold text-white">Real value:</span> Helps HR teams improve employee health,
                  productivity, and engagement through advanced corporate wellness platforms.</p>
              </div>
            </div>

            <div id="category-personalized-wellness"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-database text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Personalized Wellness & Biohacking
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> A biohacking startup provided DNA-based
                  health profiles, mobile dashboards for results, and AI-powered nutrition and fitness recommendations.
                </p>
                <p><span class="font-semibold text-white">Real value:</span> Creates hyper-personalized wellness
                  journeys, increasing user satisfaction and perceived value with intelligent wellness applications.</p>
              </div>
            </div>

            <div id="category-senior-wellness"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-user-shield text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Senior Wellness & Active Ageing
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> A brand focused on senior care launched an
                  app featuring simple workout videos, fall detection with wearable integration, medication reminders,
                  and caregiver messaging.</p>
                <p><span class="font-semibold text-white">Real value:</span> Promotes independent living and reduces
                  caregiver stress through thoughtful digital wellness solutions.</p>
              </div>
            </div>

            <div id="category-pet-wellness"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-paw text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Pet Wellness & Lifestyle Brands
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> A pet supplement company developed a wellness
                  tracker app that allows owners to log food, walks, and vet visits, receive AI-based health tips, and
                  set up auto-ship orders.</p>
                <p><span class="font-semibold text-white">Real value:</span> Increases product usage and builds lasting
                  trust with pet owners through engaging pet wellness platforms.</p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
    <div class="absolute top-40 left-20 w-72 h-72 bg-teal-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 right-20 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl"></div>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        // Get all navigation items and category sections
        const navItems = document.querySelectorAll("#process-nav a");
        const categoryContainers = document.querySelectorAll(
          "#process-content > div"
        );

        // Initialize Intersection Observer
        const observerOptions = {
          root: null,
          rootMargin: "-20% 0px -60% 0px", // Adjusted margins for better highlighting
          threshold: 0.2, // Lower threshold for earlier detection
        };

        const observer = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              // Get the corresponding nav item for the visible section
              const targetId = entry.target.id;
              navItems.forEach((item) => {
                // Remove highlighting from all nav items
                item
                  .querySelector("div")
                  .classList.remove("bg-white/5", "border-teal-500/20");

                // Add highlighting to the matching nav item
                if (item.getAttribute("href") === `#${targetId}`) {
                  item
                    .querySelector("div")
                    .classList.add("bg-white/5", "border-teal-500/20");
                }
              });

              // Highlight right card
              categoryContainers.forEach((section) => {
                section.classList.remove("border-teal-500", "bg-white/10");
              });
              entry.target.classList.add("border-teal-500", "bg-white/10");
            }
          });
        }, observerOptions);

        // Observe each category section
        categoryContainers.forEach((section) => {
          observer.observe(section);
        });

        // Handle click events for smooth scrolling
        navItems.forEach((item) => {
          item.addEventListener("click", function (e) {
            e.preventDefault();
            const targetId = this.getAttribute("href").substring(1);
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
              // Smooth scroll to target section
              targetElement.scrollIntoView({
                behavior: "smooth",
                block: "start",
                inline: "nearest",
              });

              // Update highlighting manually
              navItems.forEach((navItem) => {
                navItem
                  .querySelector("div")
                  .classList.remove("bg-white/5", "border-teal-500/20");
              });
              this.querySelector("div").classList.add(
                "bg-white/5",
                "border-teal-500/20"
              );
            }
          });
        });

        // Set first nav item as active by default
        if (navItems.length > 0) {
          navItems[0]
            .querySelector("div")
            .classList.add("bg-white/5", "border-teal-500/20");
        }
      });
    </script>
  </section>
  <section class="pt-10 md:pt-20 px-4 bg-slate-900 relative overflow-hidden">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-white mb-4">
          User Side Fitness App by Equitysoft Technologies
        </h2>
        <p class="text-xl text-gray-300">
          At Equitysoft Technologies, we specialize in fitness app development that empowers users to stay dedicated
          to their health goals with AI-powered fitness solutions, smart tracking, and real-time insights. Our robust
          mobile app solutions simplify progress monitoring, boost motivation, and support daily healthy habits.
        </p>
      </div>

      <img class="w-full max-w-7xl mx-auto"
        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/07/Fitness-User-Mockup.webp"
        alt="Fitness-User-Mockup">

    </div>
    <!-- Decorative Backgrounds -->
    <div class="absolute top-24 left-10 w-56 h-56 bg-blue-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-24 right-10 w-56 h-56 bg-teal-500/20 rounded-full blur-3xl"></div>
    <div
      class="absolute top-1/2 left-1/2 w-32 h-32 bg-pink-500/10 rounded-full blur-2xl -translate-x-1/2 -translate-y-1/2">
    </div>
  </section>
  <section
    class="py-10 md:py-20 px-4 bg-gradient-to-br from-blue-900 via-teal-900 to-slate-900 relative overflow-hidden">
    <div class="container mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-10">
        <!-- Feature 1 -->
        <div class="group p-8 transition-all flex gap-4 items-center hover:scale-105 duration-300">
          <div class="text-8xl font-extrabold mb-4 rotate-[-5deg] group-hover:rotate-0 transition-all duration-300">
            <span class="bg-gradient-to-br from-pink-500 to-purple-500 bg-clip-text text-transparent">1</span>
          </div>
          <div>
            <h3 class="text-2xl font-bold text-pink-300 mb-2">
              Personalized workout plans
            </h3>
            <p class="text-gray-300">
              Custom fitness routines tailored to your goals, lifestyle, and body type.
            </p>
          </div>
        </div>

        <!-- Feature 2 -->
        <div class="group p-8 transition-all flex gap-4 items-center hover:scale-105 duration-300">
          <div class="text-8xl font-extrabold mb-4 rotate-[-5deg] group-hover:rotate-0 transition-all duration-300">
            <span class="bg-gradient-to-br from-blue-500 to-teal-500 bg-clip-text text-transparent">2</span>
          </div>
          <div>
            <h3 class="text-2xl font-bold text-blue-300 mb-2">
              Wearable integration
            </h3>
            <p class="text-gray-300">
              Seamlessly sync with smartwatches and fitness trackers for real-time updates.
            </p>
          </div>
        </div>

        <!-- Feature 3 -->
        <div class="group p-8 transition-all flex gap-4 items-center hover:scale-105 duration-300">
          <div class="text-8xl font-extrabold mb-4 rotate-[-5deg] group-hover:rotate-0 transition-all duration-300">
            <span class="bg-gradient-to-br from-teal-500 to-blue-500 bg-clip-text text-transparent">3</span>
          </div>
          <div>
            <h3 class="text-2xl font-bold text-teal-300 mb-2">
              AI-driven meal planning & nutrition guidance
            </h3>
            <p class="text-gray-300">
              Smart meal plans and nutrition tips based on your fitness goals.
            </p>
          </div>
        </div>

        <!-- Feature 4 -->
        <div class="group p-8 transition-all flex gap-4 items-center hover:scale-105 duration-300">
          <div class="text-8xl font-extrabold mb-4 rotate-[-5deg] group-hover:rotate-0 transition-all duration-300">
            <span class="bg-gradient-to-br from-cyan-500 to-blue-500 bg-clip-text text-transparent">4</span>
          </div>
          <div>
            <h3 class="text-2xl font-bold text-cyan-300 mb-2">
              Push notifications
            </h3>
            <p class="text-gray-300">
              Get timely reminders and motivational nudges to stay on track.
            </p>
          </div>
        </div>

        <!-- Feature 5 -->
        <div class="group p-8 transition-all flex gap-4 items-center hover:scale-105 duration-300">
          <div class="text-8xl font-extrabold mb-4 rotate-[-5deg] group-hover:rotate-0 transition-all duration-300">
            <span class="bg-gradient-to-br from-purple-500 to-pink-500 bg-clip-text text-transparent">5</span>
          </div>
          <div>
            <h3 class="text-2xl font-bold text-purple-300 mb-2">
              Subscription management
            </h3>
            <p class="text-gray-300">
              Easily manage your plan, payments, and upgrades in one place.
            </p>
          </div>
        </div>

        <!-- Feature 6 -->
        <div class="group p-8 transition-all flex gap-4 items-center hover:scale-105 duration-300">
          <div class="text-8xl font-extrabold mb-4 rotate-[-5deg] group-hover:rotate-0 transition-all duration-300">
            <span class="bg-gradient-to-br from-emerald-500 to-lime-500 bg-clip-text text-transparent">6</span>
          </div>
          <div>
            <h3 class="text-2xl font-bold text-emerald-300 mb-2">
              Step tracking & calorie monitoring
            </h3>
            <p class="text-gray-300">
              Track your daily steps, distance, and calories with accurate insights.
            </p>
          </div>
        </div>
      </div>

    </div>
    <!-- Decorative Backgrounds -->
    <div class="absolute top-24 left-10 w-56 h-56 bg-blue-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-24 right-10 w-56 h-56 bg-teal-500/20 rounded-full blur-3xl"></div>
    <div
      class="absolute top-1/2 left-1/2 w-32 h-32 bg-pink-500/10 rounded-full blur-2xl -translate-x-1/2 -translate-y-1/2">
    </div>
  </section>
  <section class="pt-10 md:pt-20 px-4 bg-slate-900 relative overflow-hidden">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-white mb-4">
          Admin Side Fitness App by Equitysoft Technologies
        </h2>
        <p class="text-xl text-gray-300">
          At Equitysoft Technologies, we build robust admin-side fitness apps that empower gym owners, fitness
          studios, and wellness brands to seamlessly manage members, trainers, subscriptions, and digital content. Our
          fitness management software simplifies operations, enhances user engagement, and delivers actionable
          insights through powerful analytics.
        </p>
      </div>

      <img class="w-full max-w-7xl mx-auto"
        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/07/Fitness-Admin-Mockup.webp"
        alt="Fitness-Admin-Mockup">

    </div>
    <!-- Decorative Backgrounds -->
    <div class="absolute top-24 left-10 w-56 h-56 bg-blue-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-24 right-10 w-56 h-56 bg-teal-500/20 rounded-full blur-3xl"></div>
    <div
      class="absolute top-1/2 left-1/2 w-32 h-32 bg-pink-500/10 rounded-full blur-2xl -translate-x-1/2 -translate-y-1/2">
    </div>
  </section>
  <section
    class="py-10 md:py-20 px-4 bg-gradient-to-br from-blue-900 via-teal-900 to-slate-900 relative overflow-hidden">
    <div class="container mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-10">
        <!-- Feature 1 -->
        <div class="group p-8 transition-all flex gap-4 items-center hover:scale-105 duration-300">
          <div class="text-8xl font-extrabold mb-4 rotate-[-5deg] group-hover:rotate-0 transition-all duration-300">
            <span class="bg-gradient-to-br from-pink-500 to-purple-500 bg-clip-text text-transparent">1</span>
          </div>
          <div>
            <h3 class="text-2xl font-bold text-pink-300 mb-2">
              User & Trainer Management Dashboard
            </h3>
            <p class="text-gray-300">
              Easily handle user profiles, trainer roles, and access controls from one place.
            </p>
          </div>
        </div>

        <!-- Feature 2 -->
        <div class="group p-8 transition-all flex gap-4 items-center hover:scale-105 duration-300">
          <div class="text-8xl font-extrabold mb-4 rotate-[-5deg] group-hover:rotate-0 transition-all duration-300">
            <span class="bg-gradient-to-br from-blue-500 to-teal-500 bg-clip-text text-transparent">2</span>
          </div>
          <div>
            <h3 class="text-2xl font-bold text-blue-300 mb-2">
              Subscription & Billing Control
            </h3>
            <p class="text-gray-300">
              Manage plans, payments, and renewals with secure billing options.
            </p>
          </div>
        </div>

        <!-- Feature 3 -->
        <div class="group p-8 transition-all flex gap-4 items-center hover:scale-105 duration-300">
          <div class="text-8xl font-extrabold mb-4 rotate-[-5deg] group-hover:rotate-0 transition-all duration-300">
            <span class="bg-gradient-to-br from-teal-500 to-blue-500 bg-clip-text text-transparent">3</span>
          </div>
          <div>
            <h3 class="text-2xl font-bold text-teal-300 mb-2">
              Class Scheduling & Session Management
            </h3>
            <p class="text-gray-300">
              Schedule, reschedule, and organise sessions with ease and flexibility.
            </p>
          </div>
        </div>

        <!-- Feature 4 -->
        <div class="group p-8 transition-all flex gap-4 items-center hover:scale-105 duration-300">
          <div class="text-8xl font-extrabold mb-4 rotate-[-5deg] group-hover:rotate-0 transition-all duration-300">
            <span class="bg-gradient-to-br from-cyan-500 to-blue-500 bg-clip-text text-transparent">4</span>
          </div>
          <div>
            <h3 class="text-2xl font-bold text-cyan-300 mb-2">
              Real-time Analytics & Performance Reports
            </h3>
            <p class="text-gray-300">
              Track progress, engagement, and performance with live analytics.
            </p>
          </div>
        </div>

        <!-- Feature 5 -->
        <div class="group p-8 transition-all flex gap-4 items-center hover:scale-105 duration-300">
          <div class="text-8xl font-extrabold mb-4 rotate-[-5deg] group-hover:rotate-0 transition-all duration-300">
            <span class="bg-gradient-to-br from-purple-500 to-pink-500 bg-clip-text text-transparent">5</span>
          </div>
          <div>
            <h3 class="text-2xl font-bold text-purple-300 mb-2">
              Content Management System (CMS)
            </h3>
            <p class="text-gray-300">
              Effortlessly manage and update app content without any coding.
            </p>
          </div>
        </div>

        <!-- Feature 6 -->
        <div class="group p-8 transition-all flex gap-4 items-center hover:scale-105 duration-300">
          <div class="text-8xl font-extrabold mb-4 rotate-[-5deg] group-hover:rotate-0 transition-all duration-300">
            <span class="bg-gradient-to-br from-emerald-500 to-lime-500 bg-clip-text text-transparent">6</span>
          </div>
          <div>
            <h3 class="text-2xl font-bold text-emerald-300 mb-2">
              Push Notifications
            </h3>
            <p class="text-gray-300">
              Send timely alerts, updates, and reminders to boost engagement.
            </p>
          </div>
        </div>
      </div>

    </div>
    <!-- Decorative Backgrounds -->
    <div class="absolute top-24 left-10 w-56 h-56 bg-blue-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-24 right-10 w-56 h-56 bg-teal-500/20 rounded-full blur-3xl"></div>
    <div
      class="absolute top-1/2 left-1/2 w-32 h-32 bg-pink-500/10 rounded-full blur-2xl -translate-x-1/2 -translate-y-1/2">
    </div>
  </section>
  <!-- Trends Interactive Section -->
  <section id="industry-trends" class="pt-10 md:pt-20 px-4 relative overflow-hidden">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Latest Innovations</span>
        <h2 class="text-4xl font-bold text-white mb-4">
          What's New Across Multiple Industries
        </h2>
        <p class="text-xl text-gray-300">
          Discover emerging trends reshaping the wellness landscape
        </p>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-3xl p-8 border border-teal-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div class="relative">
                <div class="absolute inset-0 bg-teal-400/20 rounded-2xl blur animate-pulse"></div>
                <div
                  class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-500/40 to-blue-500/40 flex items-center justify-center relative">
                  <i class="fa-solid fa-temperature-half text-3xl text-teal-400"></i>
                </div>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Hot &amp; Cold Therapy<br />(Contrast Therapy)
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              More people are turning to contrast therapy, which involves
              switching between heat (saunas) and cold (ice baths) to
              improve recovery, reduce inflammation, and boost circulation.
              This method is becoming popular in wellness centers, gyms, and
              even at home with portable ice baths and infrared saunas.
            </p>
            <div class="space-y-4">
              <div class="bg-white/5 rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fa-solid fa-chart-line text-teal-400"></i>
                  <h4 class="text-white font-semibold">
                    Why it's trending
                  </h4>
                </div>
                <p class="text-gray-300">
                  It helps with muscle recovery, reduces stress, and
                  improves mental clarity.
                </p>
              </div>
              <div class="bg-white/5 rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fa-solid fa-location-dot text-teal-400"></i>
                  <h4 class="text-white font-semibold">Example</h4>
                </div>
                <p class="text-gray-300">
                  Arc, a new wellness hub in London, offers guided sessions
                  combining saunas with ice baths for a complete
                  rejuvenation experience.
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-3xl p-8 border border-purple-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div class="relative">
                <div class="absolute inset-0 bg-purple-400/20 rounded-2xl blur animate-pulse"></div>
                <div
                  class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500/40 to-pink-500/40 flex items-center justify-center relative">
                  <i class="fa-solid fa-spa text-3xl text-purple-400"></i>
                </div>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Longevity Retreats &amp;<br />Holistic Well-Being
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              Wellness retreats are evolving beyond traditional spa
              treatments. They now focus on improving longevity and overall
              health through physical activity, mental wellness exercises,
              and social connection. These programs help people maintain a
              positive mindset, stay active, and build lifelong healthy
              habits.
            </p>
            <div class="space-y-4">
              <div class="bg-white/5 rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fa-solid fa-chart-line text-purple-400"></i>
                  <h4 class="text-white font-semibold">
                    Why it's trending
                  </h4>
                </div>
                <p class="text-gray-300">
                  People are looking for ways to stay healthy as they age,
                  beyond just diet and exercise.
                </p>
              </div>
              <div class="bg-white/5 rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fa-solid fa-location-dot text-purple-400"></i>
                  <h4 class="text-white font-semibold">Example</h4>
                </div>
                <p class="text-gray-300">
                  A retreat in Coachella Valley combines hiking, journaling,
                  meditation, and group activities to promote both physical
                  and mental well-being.
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-amber-500/10 to-orange-500/10 rounded-3xl p-8 border border-amber-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div class="relative">
                <div class="absolute inset-0 bg-amber-400/20 rounded-2xl blur animate-pulse"></div>
                <div
                  class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-500/40 to-orange-500/40 flex items-center justify-center relative">
                  <i class="fa-solid fa-flask text-3xl text-amber-400"></i>
                </div>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Big Investments in<br />Longevity Science
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              Companies and wellness brands are investing in scientific
              research to slow aging and improve health. There is a strong
              focus on nutrition, advanced medical treatments, and
              movement-based therapies that can extend both lifespan and
              healthspan (years spent in good health).
            </p>
            <div class="space-y-4">
              <div class="bg-white/5 rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fa-solid fa-chart-line text-amber-400"></i>
                  <h4 class="text-white font-semibold">
                    Why it's trending
                  </h4>
                </div>
                <p class="text-gray-300">
                  The demand for anti-aging solutions and
                  longevity-enhancing technologies is growing, and more
                  funding is being directed toward research and innovation.
                </p>
              </div>
              <div class="bg-white/5 rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fa-solid fa-location-dot text-amber-400"></i>
                  <h4 class="text-white font-semibold">Example</h4>
                </div>
                <p class="text-gray-300">
                  Clinique La Prairie has launched a €100 million Longevity
                  Fund to support cutting-edge health technologies,
                  personalized nutrition plans, and wellness innovations.
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-cyan-500/10 to-sky-500/10 rounded-3xl p-8 border border-cyan-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div class="relative">
                <div class="absolute inset-0 bg-cyan-400/20 rounded-2xl blur animate-pulse"></div>
                <div
                  class="w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-500/40 to-sky-500/40 flex items-center justify-center relative">
                  <i class="fa-solid fa-plane text-3xl text-cyan-400"></i>
                </div>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Personalized &amp; Data-Driven<br />Wellness Travel
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              Luxury wellness resorts and retreats are offering customized
              experiences based on personal health data. Guests receive
              tailored fitness routines, stress management techniques, diet
              recommendations, and even genetic insights to improve their
              well-being.
            </p>
            <div class="space-y-4">
              <div class="bg-white/5 rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fa-solid fa-chart-line text-cyan-400"></i>
                  <h4 class="text-white font-semibold">
                    Why it's trending
                  </h4>
                </div>
                <p class="text-gray-300">
                  Travelers want more than just relaxation—they want a
                  health transformation with measurable results.
                </p>
              </div>
              <div class="bg-white/5 rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fa-solid fa-location-dot text-cyan-400"></i>
                  <h4 class="text-white font-semibold">Example</h4>
                </div>
                <p class="text-gray-300">
                  Sensei Lānaʻi, a high-end wellness resort, combines luxury
                  with science-backed wellness strategies, providing
                  personalized health tracking and treatments.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="absolute top-40 left-20 w-72 h-72 bg-teal-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 right-20 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl"></div>
  </section>
  <!-- Trends Section -->
  <section id="fitness-trends" class="pt-10 md:pt-20 px-4 relative overflow-hidden">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Industry Insights</span>
        <h2 class="text-4xl font-bold text-white mb-4">
          Latest Trends in Health &amp; Fitness
        </h2>
        <p class="text-xl text-gray-300">
          Discover the emerging trends shaping the future of fitness
          technology
        </p>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">
        <!-- AI-Powered Personalization -->
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-3xl p-8 border border-teal-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-500/40 to-blue-500/40 flex items-center justify-center">
                <i class="fa-solid fa-brain text-3xl text-teal-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                AI-Powered Personalization in Fitness & Wellness
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              Users now expect AI wellness apps that adapt workouts, nutrition plans, and mindfulness routines in real
              time. From mood-based exercise suggestions to meal plans driven by sleep and activity data, personalized
              wellness solutions are driving higher engagement and loyalty.
            </p>
          </div>
        </div>
        <!-- Mobile-First Fitness App Development -->
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-sky-500/10 to-cyan-500/10 rounded-3xl p-8 border border-sky-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-sky-500/40 to-cyan-500/40 flex items-center justify-center">
                <i class="fa-solid fa-mobile-screen text-3xl text-sky-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Mobile-First Fitness App Development
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              The demand for fitness app development is booming as more businesses go mobile-first. Brands are
              creating exclusive mobile platforms for workouts, guided meditations, and habit tracking — building
              daily engagement through push notifications and mobile-only rewards.
            </p>
          </div>
        </div>
        <!-- At-Home Testing & Biohacking Platforms -->
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-amber-500/10 to-orange-500/10 rounded-3xl p-8 border border-amber-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-500/40 to-orange-500/40 flex items-center justify-center">
                <i class="fa-solid fa-vial text-3xl text-amber-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                At-Home Testing & Biohacking Platforms
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              Consumers are embracing biohacking with at-home DNA, gut, and blood tests, paired with apps that deliver
              personalized health insights. These platforms then recommend tailored supplements, exercise plans, and
              lifestyle changes — increasing user lifetime value.
            </p>
          </div>
        </div>
        <!-- Mental Health & Emotional Wellness Apps -->
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-pink-500/10 to-purple-500/10 rounded-3xl p-8 border border-pink-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-pink-500/40 to-purple-500/40 flex items-center justify-center">
                <i class="fa-solid fa-spa text-3xl text-pink-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Mental Health & Emotional Wellness Apps
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              Mental health apps are becoming essentials, not extras. Daily mood tracking, CBT exercises, journaling
              prompts, and mindfulness challenges help users build resilience. This shift positions mental wellness as
              a core feature in most new health platforms.
            </p>
          </div>
        </div>
        <!-- Gamification in Fitness & Wellness Platforms -->
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-indigo-500/10 to-fuchsia-500/10 rounded-3xl p-8 border border-indigo-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500/40 to-fuchsia-500/40 flex items-center justify-center">
                <i class="fa-solid fa-gamepad text-3xl text-indigo-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Gamification in Fitness & Wellness Platforms
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              Gamified fitness platforms use streaks, badges, leaderboards, and challenges to keep users motivated.
              This trend doubles engagement, making health goals more enjoyable and sticky.
            </p>
          </div>
        </div>
        <!-- Community & Social Wellness Solutions -->
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-green-500/10 to-blue-500/10 rounded-3xl p-8 border border-green-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-green-500/40 to-blue-500/40 flex items-center justify-center">
                <i class="fa-solid fa-users text-3xl text-green-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Community & Social Wellness Solutions
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              Users want to be part of a tribe. Wellness solutions are integrating social feeds, community groups, and
              live challenges so people stay accountable and motivated — whether in a yoga app, mental wellness tool,
              or corporate wellness program.
            </p>
          </div>
        </div>
        <!-- Specialized Wellness Apps for Every Life Stage -->
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-orange-500/10 to-yellow-500/10 rounded-3xl p-8 border border-orange-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-500/40 to-yellow-500/40 flex items-center justify-center">
                <i class="fa-solid fa-person-cane text-3xl text-orange-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Specialized Wellness Apps for Every Life Stage
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              Apps are getting hyper-targeted. Whether it’s menopause trackers, fertility and PCOS support, men’s
              health coaching, or senior fitness solutions, people want tools that directly address their unique stage
              of life.
            </p>
          </div>
        </div>
        <!-- Virtual Corporate Wellness Programs -->
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-blue-500/10 to-teal-500/10 rounded-3xl p-8 border border-blue-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/40 to-teal-500/40 flex items-center justify-center">
                <i class="fa-solid fa-briefcase text-3xl text-blue-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Virtual Corporate Wellness Programs
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              Businesses are investing in corporate wellness platforms that offer remote-friendly fitness tracking,
              stress management, and team wellness challenges. These platforms often include HR dashboards for
              tracking engagement and productivity metrics.
            </p>
          </div>
        </div>
        <!-- Subscription-Based Wellness Services -->
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-3xl p-8 border border-purple-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500/40 to-pink-500/40 flex items-center justify-center">
                <i class="fa-solid fa-repeat text-3xl text-purple-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Subscription-Based Wellness Services
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              Wellness-as-a-Service (WaaS) is on the rise. Companies bundle digital coaching, fitness and nutrition
              tracking, wearables, and even supplements into monthly subscription models, creating predictable revenue
              and building deeper customer relationships.
            </p>
          </div>
        </div>
        <!-- Hybrid Health & Wellness Platforms -->
        <div class="group relative">
          <div
            class="bg-gradient-to-br from-cyan-500/10 to-sky-500/10 rounded-3xl p-8 border border-cyan-500/20 hover:bg-white/5 transition-all duration-300 h-full">
            <div class="flex flex-col gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-500/40 to-sky-500/40 flex items-center justify-center">
                <i class="fa-solid fa-house-medical text-3xl text-cyan-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Hybrid Health & Wellness Platforms
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              The boundary between healthcare and wellness continues to blur. New hybrid health platforms combine
              telehealth services, GP access, and insurance integrations with fitness, nutrition, and mental wellness
              — offering total care under one digital roof.
            </p>
          </div>
        </div>
      </div>
    </div>
    <div class="absolute top-40 left-20 w-72 h-72 bg-teal-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 right-20 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl"></div>
  </section>
  <!-- Projects List Section -->
  <section id="fitness-projects" class="py-10 md:py-20 px-4 relative overflow-hidden">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Success Stories</span>
        <h2 class="text-4xl font-bold text-white mb-4">
          Transforming Health &amp; Fitness
        </h2>
        <p class="text-xl text-gray-300">
          Discover how we've helped businesses revolutionize the fitness
          industry
        </p>
      </div>
      <div class="flex flex-col space-y-12">
        <div id="case-study-1"
          class="group relative bg-gradient-to-r from-white/5 to-transparent backdrop-blur-xl rounded-3xl p-8 border border-teal-500/20 hover:border-teal-400/40 transition-all">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5 relative">
              <div
                class="absolute -inset-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-2xl opacity-20 blur group-hover:opacity-30 transition-opacity">
              </div>
              <div class="relative aspect-square rounded-2xl overflow-hidden">
                <img
                  class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                  src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/07/fit-plus-cover.webp"
                  alt="health and fitness app development" />
              </div>
            </div>
            <div class="lg:col-span-7">
              <div class="flex items-center gap-4 mb-6">
                <span class="px-4 py-2 rounded-xl bg-teal-500/20 text-teal-300 text-sm">Fitness Tracking</span>
                <!-- <span class="px-4 py-2 rounded-xl bg-blue-500/20 text-blue-300 text-sm">AI-Powered</span> -->
              </div>
              <h3 class="text-3xl font-bold text-white mb-4">
                FitPlus : Custom Fitness App Development Case Study
              </h3>
              <p class="text-xl text-gray-300 mb-8">
                Revolutionary fitness tracking platform with AI-driven
                personalization
              </p>
              <div class="grid grid-cols-3 gap-6 mb-8">
                <div class="bg-white/5 rounded-2xl p-4">
                  <div class="text-2xl font-bold text-teal-400 mb-1">
                    500K+
                  </div>
                  <div class="text-gray-400">Active Users</div>
                </div>
                <div class="bg-white/5 rounded-2xl p-4">
                  <div class="text-2xl font-bold text-blue-400 mb-1">
                    95%
                  </div>
                  <div class="text-gray-400">User Retention</div>
                </div>
                <div class="bg-white/5 rounded-2xl p-4">
                  <div class="text-2xl font-bold text-purple-400 mb-1">
                    4.9/5
                  </div>
                  <div class="text-gray-400">App Rating</div>
                </div>
              </div>
              <a href="<?php echo get_site_url(); ?>/case-studies/fitness-app-development-fitplus/" target="_blank">
                <button
                  class="group/btn flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-teal-500/20 to-blue-500/20 rounded-xl text-white hover:from-teal-500/30 hover:to-blue-500/30 transition-all">
                  <span>View Case Study</span>
                  <i class="fa-solid fa-arrow-right group-hover/btn:translate-x-1 transition-transform"></i>
                </button>
              </a>
            </div>
          </div>
        </div>
        <!-- <div id="case-study-2"
          class="group relative bg-gradient-to-r from-white/5 to-transparent backdrop-blur-xl rounded-3xl p-8 border border-purple-500/20 hover:border-purple-400/40 transition-all">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 order-2 lg:order-1">
              <div class="flex items-center gap-4 mb-6">
                <span class="px-4 py-2 rounded-xl bg-purple-500/20 text-purple-300 text-sm">Virtual Training</span>
                <span class="px-4 py-2 rounded-xl bg-pink-500/20 text-pink-300 text-sm">Live Classes</span>
              </div>
              <h3 class="text-3xl font-bold text-white mb-4">
                VirtualFit Studio
              </h3>
              <p class="text-xl text-gray-300 mb-8">
                Global virtual fitness platform connecting trainers and
                enthusiasts
              </p>
              <div class="grid grid-cols-3 gap-6 mb-8">
                <div class="bg-white/5 rounded-2xl p-4">
                  <div class="text-2xl font-bold text-purple-400 mb-1">
                    1M+
                  </div>
                  <div class="text-gray-400">Class Bookings</div>
                </div>
                <div class="bg-white/5 rounded-2xl p-4">
                  <div class="text-2xl font-bold text-pink-400 mb-1">
                    10K+
                  </div>
                  <div class="text-gray-400">Trainers</div>
                </div>
                <div class="bg-white/5 rounded-2xl p-4">
                  <div class="text-2xl font-bold text-blue-400 mb-1">
                    98%
                  </div>
                  <div class="text-gray-400">Satisfaction</div>
                </div>
              </div>
              <button
                class="group/btn flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-xl text-white hover:from-purple-500/30 hover:to-pink-500/30 transition-all">
                <span>View Case Study</span>
                <i class="fa-solid fa-arrow-right group-hover/btn:translate-x-1 transition-transform"></i>
              </button>
            </div>
            <div class="lg:col-span-5 relative order-1 lg:order-2">
              <div
                class="absolute -inset-4 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl opacity-20 blur group-hover:opacity-30 transition-opacity">
              </div>
              <div class="relative aspect-square rounded-2xl overflow-hidden">
                <img
                  class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/health-4.webp"
                  alt="health and fitness app development" />
              </div>
            </div>
          </div>
        </div>
        <div id="case-study-3"
          class="group relative bg-gradient-to-r from-white/5 to-transparent backdrop-blur-xl rounded-3xl p-8 border border-blue-500/20 hover:border-blue-400/40 transition-all">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5 relative">
              <div
                class="absolute -inset-4 bg-gradient-to-r from-blue-500 to-teal-500 rounded-2xl opacity-20 blur group-hover:opacity-30 transition-opacity">
              </div>
              <div class="relative aspect-square rounded-2xl overflow-hidden">
                <img
                  class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/health-5.webp"
                  alt="health and fitness app development" />
              </div>
            </div>
            <div class="lg:col-span-7">
              <div class="flex items-center gap-4 mb-6">
                <span class="px-4 py-2 rounded-xl bg-blue-500/20 text-blue-300 text-sm">Nutrition</span>
                <span class="px-4 py-2 rounded-xl bg-teal-500/20 text-teal-300 text-sm">AI Analysis</span>
              </div>
              <h3 class="text-3xl font-bold text-white mb-4">
                NutriTech AI
              </h3>
              <p class="text-xl text-gray-300 mb-8">
                Smart nutrition planning and analysis platform
              </p>
              <div class="grid grid-cols-3 gap-6 mb-8">
                <div class="bg-white/5 rounded-2xl p-4">
                  <div class="text-2xl font-bold text-blue-400 mb-1">
                    750K+
                  </div>
                  <div class="text-gray-400">Meal Plans</div>
                </div>
                <div class="bg-white/5 rounded-2xl p-4">
                  <div class="text-2xl font-bold text-teal-400 mb-1">
                    85%
                  </div>
                  <div class="text-gray-400">Goal Achievement</div>
                </div>
                <div class="bg-white/5 rounded-2xl p-4">
                  <div class="text-2xl font-bold text-green-400 mb-1">
                    40%
                  </div>
                  <div class="text-gray-400">Cost Reduction</div>
                </div>
              </div>
              <button
                class="group/btn flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-blue-500/20 to-teal-500/20 rounded-xl text-white hover:from-blue-500/30 hover:to-teal-500/30 transition-all">
                <span>View Case Study</span>
                <i class="fa-solid fa-arrow-right group-hover/btn:translate-x-1 transition-transform"></i>
              </button>
            </div>
          </div>
        </div> -->
      </div>
    </div>
    <div class="absolute top-40 left-20 w-72 h-72 bg-teal-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 right-20 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl"></div>
  </section>
  <!-- Fitness App Services Section -->
  <section id="fitness-app-services" class="py-10 md:py-20 px-4 bg-black/20 relative">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">
          What We Offer
        </span>
        <h2 class="text-4xl font-bold text-white mb-4">
          Our Fitness App Development Services Transform Digital Wellness
        </h2>
        <p class="text-xl text-gray-300">
          End-to-end solutions for fitness, wellness, and health platforms
        </p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8">
        <!-- Service 1 -->
        <div
          class="bg-white/5 backdrop-blur-xl rounded-2xl border border-teal-500/20 p-8 hover:bg-white/10 transition-all flex flex-col items-start">
          <div
            class="w-14 h-14 mb-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
            <i class="fa-solid fa-mobile-screen text-3xl text-teal-300"></i>
          </div>
          <h3 class="text-xl font-bold text-teal-300 mb-3">
            Custom Fitness App Development
          </h3>
          <p class="text-gray-300">
            At Equitysoft Technologies, we specialize in custom fitness app development tailored to your brand’s
            vision. Whether you’re building a platform for personal training, group workouts, or holistic health
            management, we create intuitive apps with advanced features that drive user engagement and long-term
            loyalty. This positions your business as a standout leader in the competitive health and wellness
            industry.
          </p>
        </div>
        <!-- Service 2 -->
        <div
          class="bg-white/5 backdrop-blur-xl rounded-2xl border border-blue-500/20 p-8 hover:bg-white/10 transition-all flex flex-col items-start">
          <div
            class="w-14 h-14 mb-4 rounded-xl bg-gradient-to-br from-blue-500/20 to-teal-500/20 flex items-center justify-center">
            <i class="fa-solid fa-clone text-3xl text-blue-300"></i>
          </div>
          <h3 class="text-xl font-bold text-blue-300 mb-3">
            White-Label Fitness App Solutions
          </h3>
          <p class="text-gray-300">
            Get to market faster with our white-label fitness app development services. We deliver robust, scalable
            apps you can fully brand and customize. This solution is perfect for gyms, studios, and wellness
            startups
            that want to offer a premium digital experience without the cost of building from scratch. Our
            white-label
            platforms help you tap into the booming demand for fitness and health apps, quickly and
            cost-effectively.
          </p>
        </div>
        <!-- Service 3 -->
        <div
          class="bg-white/5 backdrop-blur-xl rounded-2xl border border-purple-500/20 p-8 hover:bg-white/10 transition-all flex flex-col items-start">
          <div
            class="w-14 h-14 mb-4 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
            <i class="fa-solid fa-comments text-3xl text-purple-300"></i>
          </div>
          <h3 class="text-xl font-bold text-purple-300 mb-3">
            Fitness App Consulting
          </h3>
          <p class="text-gray-300">
            Leverage our expertise in fitness and wellness technology consulting to build a product users will love.
            We help validate your app idea, define user journeys, analyze real-world fitness behaviors, and shape a
            platform that’s designed to succeed. Our goal is to ensure your app not only functions flawlessly but
            also
            truly resonates with your target audience.
          </p>
        </div>
        <!-- Service 4 -->
        <div
          class="bg-white/5 backdrop-blur-xl rounded-2xl border border-cyan-500/20 p-8 hover:bg-white/10 transition-all flex flex-col items-start">
          <div
            class="w-14 h-14 mb-4 rounded-xl bg-gradient-to-br from-cyan-500/20 to-blue-500/20 flex items-center justify-center">
            <i class="fa-solid fa-heart-pulse text-3xl text-cyan-300"></i>
          </div>
          <h3 class="text-xl font-bold text-cyan-300 mb-3">
            Wearable App Development & Integration
          </h3>
          <p class="text-gray-300">
            Expand your reach with smart wearable app development that connects seamlessly to devices like Fitbit,
            Garmin, and Apple Watch. We create solutions that track heart rate, steps, sleep patterns, and more,
            giving your users actionable wellness insights right on their phones. This integration boosts user
            satisfaction and positions your brand as a modern health leader.
          </p>
        </div>
        <!-- Service 5 -->
        <div
          class="bg-white/5 backdrop-blur-xl rounded-2xl border border-pink-500/20 p-8 hover:bg-white/10 transition-all flex flex-col items-start">
          <div
            class="w-14 h-14 mb-4 rounded-xl bg-gradient-to-br from-pink-500/20 to-purple-500/20 flex items-center justify-center">
            <i class="fa-solid fa-palette text-3xl text-pink-300"></i>
          </div>
          <h3 class="text-xl font-bold text-pink-300 mb-3">
            UI/UX Design Optimization
          </h3>
          <p class="text-gray-300">
            First impressions matter. Our team delivers stunning, user-friendly interfaces that keep customers
            engaged
            on their fitness journey. From simple navigation to motivating dashboards, we optimize your app’s UI/UX
            design to maximize conversions and encourage long-term use—key drivers for success in the fitness and
            wellness app market.
          </p>
        </div>
      </div>
    </div>
    <div class="absolute top-40 left-20 w-72 h-72 bg-teal-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 right-20 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl"></div>
  </section>
  <!-- Fitness App Features Section -->
  <section id="fitness-app-features"
    class="py-14 md:py-24 px-4 bg-gradient-to-br from-blue-900 via-teal-900 to-slate-900 relative overflow-hidden">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-pink-400 text-sm font-semibold tracking-wider uppercase mb-4 block">
          App Features
        </span>
        <h2 class="text-4xl font-bold text-white mb-4">
          Powerful Features of Our Next-Gen Fitness & Wellness App
        </h2>
        <p class="text-xl text-gray-300">
          Discover the essential tools that make our fitness apps engaging, personalized, and easy to use.
        </p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-10">
        <!-- Feature 1 -->
        <div
          class="group bg-white/5 backdrop-blur-xl rounded-2xl border border-pink-500/20 p-8 hover:bg-pink-500/10 transition-all flex flex-col items-start shadow-lg hover:scale-105 duration-300">
          <div
            class="w-14 h-14 mb-4 rounded-xl bg-gradient-to-br from-pink-500/30 to-purple-500/30 flex items-center justify-center">
            <i class="fa-solid fa-user-plus text-3xl text-pink-300"></i>
          </div>
          <h3 class="text-xl font-bold text-pink-300 mb-3">
            Sign Up Seamlessly
          </h3>
          <p class="text-gray-300">
            Let users register with ease using social media, email, or other online accounts, creating a
            frictionless
            start to their fitness journey.
          </p>
        </div>
        <!-- Feature 2 -->
        <div
          class="group bg-white/5 backdrop-blur-xl rounded-2xl border border-blue-500/20 p-8 hover:bg-blue-500/10 transition-all flex flex-col items-start shadow-lg hover:scale-105 duration-300">
          <div
            class="w-14 h-14 mb-4 rounded-xl bg-gradient-to-br from-blue-500/30 to-teal-500/30 flex items-center justify-center">
            <i class="fa-solid fa-user-circle text-3xl text-blue-300"></i>
          </div>
          <h3 class="text-xl font-bold text-blue-300 mb-3">
            Personalized User Profiles
          </h3>
          <p class="text-gray-300">
            The app builds individual profiles to understand each user’s preferences, enabling customized workout
            and
            wellness plans that align with their goals.
          </p>
        </div>
        <!-- Feature 3 -->
        <div
          class="group bg-white/5 backdrop-blur-xl rounded-2xl border border-teal-500/20 p-8 hover:bg-teal-500/10 transition-all flex flex-col items-start shadow-lg hover:scale-105 duration-300">
          <div
            class="w-14 h-14 mb-4 rounded-xl bg-gradient-to-br from-teal-500/30 to-blue-500/30 flex items-center justify-center">
            <i class="fa-solid fa-bullseye text-3xl text-teal-300"></i>
          </div>
          <h3 class="text-xl font-bold text-teal-300 mb-3">
            Goal Setting & Progress Tracking
          </h3>
          <p class="text-gray-300">
            A smart goal tracker helps users set, monitor, and achieve their fitness milestones, keeping them
            motivated with real-time progress insights.
          </p>
        </div>
        <!-- Feature 4 -->
        <div
          class="group bg-white/5 backdrop-blur-xl rounded-2xl border border-cyan-500/20 p-8 hover:bg-cyan-500/10 transition-all flex flex-col items-start shadow-lg hover:scale-105 duration-300">
          <div
            class="w-14 h-14 mb-4 rounded-xl bg-gradient-to-br from-cyan-500/30 to-blue-500/30 flex items-center justify-center">
            <i class="fa-solid fa-heart-pulse text-3xl text-cyan-300"></i>
          </div>
          <h3 class="text-xl font-bold text-cyan-300 mb-3">
            Device & Wearable Sync
          </h3>
          <p class="text-gray-300">
            Easily connect the app with smartphones, smartwatches, and other wearables for automatic health and
            activity data syncing, enhancing the overall wellness experience.
          </p>
        </div>
        <!-- Feature 5 -->
        <div
          class="group bg-white/5 backdrop-blur-xl rounded-2xl border border-purple-500/20 p-8 hover:bg-purple-500/10 transition-all flex flex-col items-start shadow-lg hover:scale-105 duration-300">
          <div
            class="w-14 h-14 mb-4 rounded-xl bg-gradient-to-br from-purple-500/30 to-pink-500/30 flex items-center justify-center">
            <i class="fa-solid fa-dumbbell text-3xl text-purple-300"></i>
          </div>
          <h3 class="text-xl font-bold text-purple-300 mb-3">
            Extensive Workout Library
          </h3>
          <p class="text-gray-300">
            Access a rich library of workouts tailored to different fitness levels and objectives, guiding users to
            adopt the best training methods for their personal goals.
          </p>
        </div>
        <!-- Feature 6 -->
        <div
          class="group bg-white/5 backdrop-blur-xl rounded-2xl border border-emerald-500/20 p-8 hover:bg-emerald-500/10 transition-all flex flex-col items-start shadow-lg hover:scale-105 duration-300">
          <div
            class="w-14 h-14 mb-4 rounded-xl bg-gradient-to-br from-emerald-500/30 to-lime-500/30 flex items-center justify-center">
            <i class="fa-solid fa-chart-line text-3xl text-emerald-300"></i>
          </div>
          <h3 class="text-xl font-bold text-emerald-300 mb-3">
            Advanced Activity Tracker
          </h3>
          <p class="text-gray-300">
            Users can monitor daily activities, calories burned, steps taken, and other health metrics by linking
            their devices directly with the app.
          </p>
        </div>
      </div>
    </div>
    <!-- Decorative Backgrounds -->
    <div class="absolute top-24 left-10 w-56 h-56 bg-pink-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-24 right-10 w-56 h-56 bg-blue-500/20 rounded-full blur-3xl"></div>
    <div
      class="absolute top-1/2 left-1/2 w-32 h-32 bg-teal-500/10 rounded-full blur-2xl -translate-x-1/2 -translate-y-1/2">
    </div>
  </section>
  <!-- Why Choose Equitysoft Section -->
  <section id="why-equitysoft"
    class="py-16 md:py-28 px-4 bg-gradient-to-br from-blue-900 via-teal-900 to-slate-900 relative overflow-hidden">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-blue-400 text-sm font-semibold tracking-wider uppercase mb-4 block">
          Why Choose Us
        </span>
        <h2 class="text-4xl font-bold text-white mb-4">
          Why Choose Equitysoft Technologies for Your Fitness & Wellness App Development?
        </h2>
        <p class="text-xl text-gray-300">
          Trusted by leading fitness brands for innovation, reliability, and results.
        </p>
      </div>
      <!-- Custom Grid Layout with Center Image -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 xl:gap-10 items-stretch">
        <!-- Card 1 -->
        <div
          class="w-full bg-white/5 backdrop-blur-xl rounded-2xl border border-blue-500/20 p-8 shadow-lg flex flex-col justify-center hover:bg-blue-500/10 transition-all">
          <h3 class="text-xl font-bold text-blue-300 mb-3">Industry-Specific Knowledge</h3>
          <p class="text-gray-300">
            We have a background in delivering sophisticated fitness applications for gyms, personal trainers and
            health brands based on current health tech trends.
          </p>
        </div>
        <!-- Card 2 -->
        <div
          class="w-full bg-white/5 backdrop-blur-xl rounded-2xl border border-teal-500/20 p-8 shadow-lg flex flex-col justify-center hover:bg-teal-500/10 transition-all">
          <h3 class="text-xl font-bold text-teal-300 mb-3">Custom Features & Integrations</h3>
          <p class="text-gray-300">
            We build customized features into applications like workout planners, diet charts, wearable device
            integrations and real-time systems that track user progress.
          </p>
        </div>
        <!-- Card 3 -->
        <div
          class="w-full bg-white/5 backdrop-blur-xl rounded-2xl border border-pink-500/20 p-8 shadow-lg flex flex-col justify-center hover:bg-pink-500/10 transition-all">
          <h3 class="text-xl font-bold text-pink-300 mb-3">User-Centric Design</h3>
          <p class="text-gray-300">
            We develop your fitness app with user environments that are easy to use and enjoyable as they keep the
            user motivated, engaged and committed to their fitness journey over time.
          </p>
        </div>
        <!-- Card 4 -->
        <div
          class="w-full bg-white/5 backdrop-blur-xl rounded-2xl border border-purple-500/20 p-8 shadow-lg flex flex-col justify-center hover:bg-purple-500/10 transition-all">
          <h3 class="text-xl font-bold text-purple-300 mb-3">Scalable Architecture</h3>
          <p class="text-gray-300">
            Our app builds accommodate future scalability in regards to features and new users.
          </p>
        </div>
        <!-- Center Image -->
        <div class="w-full flex items-center justify-center md:col-span-2">
          <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/weight-lifting.webp"
            alt="Fitness App Development"
            class="rounded-xl shadow-xl object-cover w-full h-64 md:h-72 xl:h-80 border-4 border-blue-500/30" />
        </div>
        <!-- Card 5 -->
        <div
          class="w-full bg-white/5 backdrop-blur-xl rounded-2xl border border-teal-500/20 p-8 shadow-lg flex flex-col justify-center hover:bg-teal-500/10 transition-all">
          <h3 class="text-xl font-bold text-teal-300 mb-3">Cross Platform Usability</h3>
          <p class="text-gray-300">
            We deliver fitness apps usable by web where ever the app was developed, including iOS and Android
            platforms.
          </p>
        </div>
        <!-- Card 6 -->
        <div
          class="w-full bg-white/5 backdrop-blur-xl rounded-2xl border border-blue-500/20 p-8 shadow-lg flex flex-col justify-center hover:bg-blue-500/10 transition-all">
          <h3 class="text-xl font-bold text-blue-300 mb-3">Data Privacy & Security</h3>
          <p class="text-gray-300">
            Through using HIPAA compliant methods of application development, we can ensure your user's data is
            encrypted, logins are secure, user's data is stored with privacy security measures.
          </p>
        </div>
        <!-- Card 7 -->
        <div
          class="w-full bg-white/5 backdrop-blur-xl rounded-2xl border border-pink-500/20 p-8 shadow-lg flex flex-col justify-center hover:bg-pink-500/10 transition-all">
          <h3 class="text-xl font-bold text-pink-300 mb-3">End-to-End Support</h3>
          <p class="text-gray-300">
            We provide an end-to-end commitment after initial app launch! Using an ongoing analysis of
            change/fixes/upgrades, through our continuous support, we ensure your app stays competitive in the
            growing
            fitness tech space.
          </p>
        </div>
      </div>
    </div>
    <!-- Decorative Backgrounds -->
    <div class="absolute top-24 left-10 w-56 h-56 bg-blue-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-24 right-10 w-56 h-56 bg-teal-500/20 rounded-full blur-3xl"></div>
    <div
      class="absolute top-1/2 left-1/2 w-32 h-32 bg-pink-500/10 rounded-full blur-2xl -translate-x-1/2 -translate-y-1/2">
    </div>
  </section>
  <!-- Our Blogs Section -->
  <section id="our-blogs" class="py-10 md:py-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 sm:mb-16">
        <div class="space-y-4">
          <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase block">Featured Stories</span>
          <h2 class="text-3xl md:text-4xl font-bold text-white">
            Our Latest Articles
          </h2>
          <p class="sm:text-xl text-gray-300">
            Insights and knowledge from our expert team
          </p>
        </div>
        <a href="<?php echo get_site_url(); ?>/blogs/" class="group inline-flex items-center gap-2 mt-4 md:mt-0">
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
  <section id="cta-1" class="py-10 md:py-20 px-4">
    <div class="container mx-auto">
      <div class="bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-2xl p-8 sm:p-12 relative overflow-hidden">
        <div
          class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
        </div>
        <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
          <div class="lg:w-2/3">
            <h2 class="text-xl md:text-2xl lg:text-4xl font-bold text-white mb-4 heading">
              Looking to scale your business? Let’s build your custom fitness app together.
            </h2>
          </div>
          <div class="flex flex-wrap gap-4">
            <a href="<?php echo get_site_url(); ?>/contact-us/">
              <button
                class="px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold hover:shadow-xl hover:shadow-teal-500/20 transition-all">
                Schedule Consultation
              </button>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- FAQ Section -->
  <section id="faq" class="py-10 md:py-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="text-center mb-8 md:mb-16">
        <!-- <span
              class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block"
              >FAQ</span
            > -->
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
          Frequently Asked Questions
        </h2>
        <p class="text-lg md:text-xl text-gray-300">
          Get answers to common questions about our Health & Fitness solution
        </p>
      </div>
      <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  Why should we choose your team for our fitness app development?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  We bring deep expertise in building custom fitness and wellness apps that deliver engaging user
                  experiences, robust performance, and future-ready scalability. From advanced workout tracking to
                  AI-powered recommendations, we ensure your app aligns with your brand and business goals.
                </p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  How much does it cost to develop a fitness app?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  The cost of developing a fitness app depends on factors like features, tech stack, platforms (iOS,
                  Android, or both), and integrations (wearables, payment gateways, CRMs). We provide transparent
                  estimates tailored to your requirements to help you make the best decision.
                </p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  What types of fitness apps can you build?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  We develop a wide range of fitness and wellness apps including personal training apps, gym management
                  apps, on-demand workout video platforms, diet & nutrition tracking apps, mental wellness tools,
                  corporate wellness platforms, and more.
                </p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  What features can I include in my fitness app?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  Popular features include user profiles, goal setting, workout libraries, live streaming, AI-based
                  recommendations, wearable device sync, activity tracking, nutrition plans, in-app purchases, and
                  social or community features.
                </p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  Do you offer post-launch maintenance and support?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  Yes. We provide ongoing maintenance, upgrades, and feature enhancements to ensure your app stays
                  secure, bug-free, and up-to-date with the latest technologies and user expectations.
                </p>
              </div>
            </div>
          </button>
        </div>
      </div>
    </div>
    <script>
      function toggleFaq(button) {
        const content = button.querySelector(".max-h-0");
        const icon = button.querySelector(".fa-plus");
        const allContents = document.querySelectorAll("#faq .max-h-0");
        const allIcons = document.querySelectorAll("#faq .fa-plus");

        allContents.forEach((item) => {
          if (item !== content) {
            item.style.maxHeight = null;
          }
        });

        allIcons.forEach((item) => {
          if (item !== icon) {
            item.style.transform = "rotate(0deg)";
          }
        });

        if (content.style.maxHeight) {
          content.style.maxHeight = null;
          icon.style.transform = "rotate(0deg)";
        } else {
          content.style.maxHeight = content.scrollHeight + "px";
          icon.style.transform = "rotate(135deg)";
        }
      }
    </script>
  </section>
  <!-- Industry Leaders Section -->
  <?php get_template_part('template-parts/industry-leaders/industry-leaders-part'); ?>
</div>
<?php
get_footer();