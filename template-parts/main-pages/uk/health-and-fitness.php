<?php
/**
 * Template Name: Health & Fitness UK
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
              <i class="fa-solid fa-heart-pulse"></i> Wellness &amp; Fitness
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
              Fitness App Development Services
            </h1>
          </div>
          <p class="text-lg md:text-xl text-gray-300 leading-relaxed max-w-xl">
            Equitysoft Technologies delivers custom digital solutions for UK wellness and fitness businesses to boost
            engagement, streamline services, and support growth.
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
                  alt="health and fitness app development in uk" class="w-full h-auto rounded-xl image-radius" />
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
                  alt="health and fitness app development in uk" class="w-full h-auto rounded-xl image-radius" />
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
          End-to-End Fitness & Wellness App Solutions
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
                  Personalised Training App Development
                </h2>
                <p class="space-y-4 text-gray-300">Offer custom-built fitness apps tailored to your users’ fitness
                  goals, experience levels, and preferences. From strength training to home workouts, our fitness app
                  solutions help users stay motivated with smart progress milestones and AI-driven suggestions.</p>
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
                <p class="space-y-4 text-gray-300">Build a feature-rich diet tracking app that includes meal planners,
                  calorie counters, macro tracking, and personalised guidance. Perfect for brands looking to promote
                  better health and help users meet lifestyle goals.</p>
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
                  Activity & Step Tracker App
                </h2>
                <p class="space-y-4 text-gray-300">Create an advanced activity tracker that monitors daily steps,
                  calories burned, distance, and heart rate. With real-time sync and gamified progress, your fitness
                  platform keeps users engaged and accountable.</p>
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
                  All-in-One Fitness Tracker App
                </h2>
                <p class="space-y-4 text-gray-300">Develop a fitness app that merges workout logs, fitness analytics,
                  and health dashboards in one place. Ideal for gyms, online coaches, and personal brands offering
                  digital wellness experiences.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-6.webp"
                  alt="All-in-One Fitness Tracker App">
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
                <p class="space-y-4 text-gray-300">Design a calming and fully branded app for yoga, Pilates, or
                  meditation with video sessions, class booking, reminders, and instructor profiles. Build a loyal
                  community around mindfulness and mental wellness.</p>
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
                  Wearable App Integration
                </h2>
                <p class="space-y-4 text-gray-300">Seamlessly connect your app with smartwatches and fitness devices to
                  track sleep, steps, heart rate, and other metrics. Offer deep health insights powered by real-time
                  wearable integration.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-7.webp" alt="Wearable App Integration">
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
                <p class="space-y-4 text-gray-300">Turn wellness into a social experience. Let users join communities,
                  track group challenges, share progress, and connect with others. Drive app retention through social
                  gamification.</p>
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
                  Virtual Coaching & Wellness Platforms
                </h2>
                <p class="space-y-4 text-gray-300">Offer live consultations, therapy, coaching, or wellness check-ins
                  through secure video and chat. Integrated scheduling, reminders, and payment gateways make your
                  virtual platform efficient and reliable.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-11.webp"
                  alt="Virtual Coaching & Wellness Platforms">
              </div>
            </div>
          </div>
          <!-- Solution Card 9 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Health Monitoring & IoT App Development
                </h2>
                <p class="space-y-4 text-gray-300">Track key health metrics like blood pressure, weight, glucose, and
                  heart rate through connected devices or manual input. Ideal for wellness startups, biohacking brands,
                  and health professionals.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-12.webp"
                  alt="Health Monitoring & IoT App Development">
              </div>
            </div>
          </div>
          <!-- Solution Card 10 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Subscription & Membership App Development
                </h2>
                <p class="space-y-4 text-gray-300">Simplify fitness business management with recurring billing, class
                  bookings, loyalty rewards, and usage analytics. Ideal for fitness studios, gyms, and wellness
                  communities.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-15.webp"
                  alt="Subscription & Membership App Development">
              </div>
            </div>
          </div>

          <!-- Solution Card 11 -->
          <div class="swiper-slide">
            <div
              class="p-6 rounded-xl flex flex-col-reverse sm:flex-row justify-between gap-2 bg-white/5 backdrop-blur-lg border border-gray-700 h-full">
              <div>
                <h2 class="text-xl font-bold text-teal-300 mb-4">
                  Corporate Wellness App Solutions
                </h2>
                <p class="space-y-4 text-gray-300">Create employee wellness platforms with team fitness challenges,
                  webinars, step tracking, leaderboards, and HR dashboards. Help companies boost team health and
                  productivity.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-16.webp"
                  alt="Corporate Wellness App Solutions">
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
                <p class="space-y-4 text-gray-300">Offer clients a GDPR-compliant portal with secure access to reports,
                  past sessions, prescriptions, and billing. Ideal for therapists, clinics, and private wellness
                  services.</p>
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
                  AI-Based Health Coach Apps
                </h2>
                <p class="space-y-4 text-gray-300">Build a 24/7 smart health coach powered by AI that helps users manage
                  sleep, fitness routines, nutrition, and stress levels — tailored in real-time to user behaviour.</p>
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
                  Digital Onboarding & Assessments
                </h2>
                <p class="space-y-4 text-gray-300">Make a powerful first impression with personalised onboarding flows
                  and interactive assessments that guide new users into their ideal fitness plans from day one.</p>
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
                  Goal Tracking & Gamification
                </h2>
                <p class="space-y-4 text-gray-300">Add streaks, leaderboards, badges, and challenges to turn fitness
                  milestones into fun goals. Keep users motivated and coming back every day.</p>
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
                  Wellness eCommerce App Development
                </h2>
                <p class="space-y-4 text-gray-300">Sell supplements, fitness gear, or digital products with a mobile
                  storefront integrated with secure payments, subscriptions, and logistics. Perfect for wellness brands
                  looking to grow online.</p>
              </div>
              <div>
                <img class="max-w-[150px] rounded"
                  src="<?php echo $site_url; ?>/wp-content/uploads/2025/07/image-20.webp"
                  alt="Wellness eCommerce App Development">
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
              Want to Build a Powerful Fitness App in the UK?
            </h2>
            <p class="text-lg md:text-xl text-gray-300">
              Work with expert fitness app developers to grow your business digitally.
            </p>
          </div>
          <div class="flex flex-wrap gap-4">
            <a href="<?php echo get_site_url(); ?>/contact-us/">
              <button
                class="px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold hover:shadow-xl hover:shadow-teal-500/20 transition-all">
                Get Your Free App Consultation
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
          wellness &amp; fitness industry
        </p>
      </div>
      <div class="grid grid-cols-12 gap-8">
        <div class="col-span-12 lg:col-span-4">
          <div class="sticky top-8 flex flex-col gap-4" id="process-nav">
            <a href="#category-fitness-studios">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-teal-400/20">
                <h3 class="text-2xl font-bold text-teal-400 mb-3">
                  Fitness Studios & Chains
                </h3>
              </div>
            </a>

            <a href="#category-yoga-studios">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-blue-500/20">
                <h3 class="text-2xl font-bold text-blue-400 mb-3">
                  Yoga & Mindfulness Studios
                </h3>
              </div>
            </a>

            <a href="#category-online-fitness">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-pink-500/20">
                <h3 class="text-2xl font-bold text-pink-400 mb-3">
                  Online Fitness Platforms
                </h3>
              </div>
            </a>

            <a href="#category-nutrition-brands">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-rose-400/20">
                <h3 class="text-2xl font-bold text-rose-400 mb-3">
                  Health & Nutrition Brands
                </h3>
              </div>
            </a>

            <a href="#category-wellness-clinics">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-amber-400/20">
                <h3 class="text-2xl font-bold text-amber-400 mb-3">
                  Wellness Clinics & Telehealth
                </h3>
              </div>
            </a>

            <a href="#category-wellness-ecommerce">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-indigo-400/20">
                <h3 class="text-2xl font-bold text-indigo-400 mb-3">
                  Wellness eCommerce Brands
                </h3>
              </div>
            </a>

            <a href="#category-mental-health">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-sky-400/20">
                <h3 class="text-2xl font-bold text-sky-400 mb-3">
                  Mental Health & Therapy Groups
                </h3>
              </div>
            </a>

            <a href="#category-corporate-wellness">
              <div class="transition-all duration-300 p-6 rounded-2xl backdrop-blur-xl border border-gray-400/20">
                <h3 class="text-2xl font-bold text-gray-400 mb-3">
                  Corporate Wellness Programs
                </h3>
              </div>
            </a>

            <a href="#category-biohacking">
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
            <!-- Fitness Studios -->
            <div id="category-fitness-studios"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-dumbbell text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Fitness Studios & Chains
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> Develop a branded app for class booking,
                  digital workouts, and subscription management — across all locations.</p>
                <p><span class="font-semibold text-white">Real value:</span> Unified member experience with seamless
                  access to both in-person and virtual fitness offerings.</p>
              </div>
            </div>

            <!-- Yoga Studios -->
            <div id="category-yoga-studios"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-spa text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Yoga & Mindfulness Studios
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> Offer hybrid in-studio and online experiences
                  with class calendars, meditation videos, and membership subscriptions.</p>
                <p><span class="font-semibold text-white">Real value:</span> Expands reach beyond physical location
                  while maintaining community connection.</p>
              </div>
            </div>

            <!-- Online Fitness -->
            <div id="category-online-fitness"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-laptop text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Online Fitness Platforms
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> Build your fitness brand with a personal app
                  that hosts challenges, daily workouts, meal plans, and private chat communities.</p>
                <p><span class="font-semibold text-white">Real value:</span> Creates dedicated space for your community
                  with monetization opportunities.</p>
              </div>
            </div>

            <!-- Nutrition Brands -->
            <div id="category-nutrition-brands"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-apple-whole text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Health & Nutrition Brands
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> Create apps that offer personalised
                  supplement recommendations, loyalty programs, and subscriptions — integrated with your eCommerce
                  backend.</p>
                <p><span class="font-semibold text-white">Real value:</span> Increases customer retention and average
                  order value through personalized experiences.</p>
              </div>
            </div>

            <!-- Wellness Clinics -->
            <div id="category-wellness-clinics"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-clinic-medical text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Wellness Clinics & Telehealth
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> Launch secure platforms for online
                  consultations, test result dashboards, and virtual patient engagement — including payment and CRM
                  integration.</p>
                <p><span class="font-semibold text-white">Real value:</span> Enhances patient care while streamlining
                  clinic operations.</p>
              </div>
            </div>

            <!-- Wellness eCommerce -->
            <div id="category-wellness-ecommerce"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-cart-shopping text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Wellness eCommerce Brands
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> Develop a product catalogue app with
                  personalised quizzes, subscription bundles, and referral features to boost brand engagement.</p>
                <p><span class="font-semibold text-white">Real value:</span> Creates direct marketing channel with
                  higher conversion than traditional eCommerce.</p>
              </div>
            </div>

            <!-- Mental Health -->
            <div id="category-mental-health"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-brain text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Mental Health & Therapy Groups
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> Build an app with journaling, daily
                  check-ins, CBT exercises, secure chat, and online bookings for therapy or coaching.</p>
                <p><span class="font-semibold text-white">Real value:</span> Extends care between sessions and makes
                  support more accessible.</p>
              </div>
            </div>

            <!-- Corporate Wellness -->
            <div id="category-corporate-wellness"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-briefcase text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Corporate Wellness Programs
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> Offer fitness tracking, stress check-ins,
                  webinars, and company-wide dashboards to support employee wellbeing initiatives.</p>
                <p><span class="font-semibold text-white">Real value:</span> Demonstrates company investment in employee
                  health while collecting valuable wellness metrics.</p>
              </div>
            </div>

            <!-- Biohacking -->
            <div id="category-biohacking"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-dna text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Personalized Wellness & Biohacking
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> Create apps based on DNA results, biomarker
                  analysis, or gut health reports — with AI-powered coaching and dashboards.</p>
                <p><span class="font-semibold text-white">Real value:</span> Delivers premium, data-driven wellness
                  experiences that command higher prices.</p>
              </div>
            </div>

            <!-- Senior Wellness -->
            <div id="category-senior-wellness"
              class="space-y-6 group bg-white/5 backdrop-blur-xl rounded-2xl border border-transparent p-6 transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div
                  class="w-12 h-12 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-wheelchair text-2xl text-teal-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">
                  Senior Wellness & Active Ageing
                </h3>
              </div>
              <div class="text-gray-300 space-y-2">
                <p><span class="font-semibold text-white">Use Case:</span> Design easy-to-use wellness apps for older
                  adults, with features like fall detection, medication reminders, and carer messaging.</p>
                <p><span class="font-semibold text-white">Real value:</span> Supports independent living while giving
                  families peace of mind.</p>
              </div>
            </div>

            <!-- Pet Wellness -->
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
                <p><span class="font-semibold text-white">Use Case:</span> Track pet activity, manage vet visits, log
                  diets, and offer product recommendations for pet owners with a custom wellness app.</p>
                <p><span class="font-semibold text-white">Real value:</span> Creates ongoing engagement in the
                  fast-growing pet wellness market.</p>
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
          Wellness & Fitness Trends Transforming UK Markets
        </h2>
        <p class="text-xl text-gray-300">
          Explore emerging trends shaping the UK wellness & health-tech landscape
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
              Wellness centres and recovery studios across the UK now offer contrast therapy using infrared saunas and
              ice baths to support physical recovery and mental clarity.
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
                  Boosts circulation, reduces inflammation, and improves energy levels.
                </p>
              </div>
              <div class="bg-white/5 rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fa-solid fa-location-dot text-teal-400"></i>
                  <h4 class="text-white font-semibold">Example</h4>
                </div>
                <p class="text-gray-300">
                  A boutique wellness spa in London launched a contrast therapy zone with hot-cold immersion pools and
                  guided breathwork.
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
                Wellness Retreats & <br />Holistic Well-Being UK
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              More Britons are booking holistic wellness retreats in the UK focused on yoga, nutrition, mindfulness, and
              forest bathing—far beyond the traditional spa weekend.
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
                  Rising demand for mind-body rejuvenation over luxury getaways.
                </p>
              </div>
              <div class="bg-white/5 rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fa-solid fa-location-dot text-purple-400"></i>
                  <h4 class="text-white font-semibold">Example</h4>
                </div>
                <p class="text-gray-300">
                  A Lake District retreat blends yoga, journaling, and plant-based meals with mental wellness coaching.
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
                Longevity Science & <br />Anti-Ageing Technology UK
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              UK-based healthtech firms and clinics are investing in longevity therapies, including gene-based
              treatments, personalised supplements, and cellular regeneration.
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
                  People are searching for ways to increase “healthspan” not just lifespan.
                </p>
              </div>
              <div class="bg-white/5 rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fa-solid fa-location-dot text-amber-400"></i>
                  <h4 class="text-white font-semibold">Example</h4>
                </div>
                <p class="text-gray-300">
                  A Cambridge-based startup raised £50M for age reversal and preventative health tech.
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
                Personalised Wellness Travel UK
              </h3>
            </div>
            <p class="text-gray-300 mb-6 leading-relaxed">
              High-net-worth individuals and biohackers now search for personalised health travel experiences including
              sleep monitoring, fitness analytics, and bespoke diet coaching.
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
                  Combines luxury travel with deep health optimisation.
                </p>
              </div>
              <div class="bg-white/5 rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fa-solid fa-location-dot text-cyan-400"></i>
                  <h4 class="text-white font-semibold">Example</h4>
                </div>
                <p class="text-gray-300">
                  A UK travel company offers biometric-based retreat planning including sleep labs and gut health
                  analysis.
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
          Latest Trends in Wellness &amp; Fitness UK
        </h2>
        <p class="text-xl text-gray-300">
          Discover how wellness & fitness tech is evolving for UK users
        </p>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">
        <div class="group relative overflow-hidden">
          <div
            class="absolute inset-0 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-2xl opacity-0 group-hover:opacity-20 transition-opacity">
          </div>
          <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-purple-500/20 p-8 h-full relative">
            <div
              class="absolute top-0 right-0 w-32 h-32 bg-purple-500/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700">
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-8">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-purple-500/20 to-indigo-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-brain text-3xl text-purple-400 group-hover:animate-pulse"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                AI-Driven Personalisation
              </h3>
            </div>
            <div class="space-y-4 relative">
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 p-2 rounded-full bg-purple-500/20 flex items-center justify-center mt-1">
                  <i class="fa-solid fa-check text-purple-400"></i>
                </div>
                <p class="text-gray-300">
                  Dynamic workouts and nutrition plans adapt to user behaviour, sleep data, and goals.
                </p>
              </div>
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 p-2 rounded-full bg-purple-500/20 flex items-center justify-center mt-1">
                  <i class="fa-solid fa-check text-purple-400"></i>
                </div>
                <p class="text-gray-300">
                  <b>Key Benefit:</b> Continuously optimised health plans based on real-time data.
                </p>
              </div>
            </div>
          </div>
        </div>

        <div class="group relative overflow-hidden">
          <div
            class="absolute inset-0 bg-gradient-to-r from-sky-500 to-cyan-500 rounded-2xl opacity-0 group-hover:opacity-20 transition-opacity">
          </div>
          <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-sky-500/20 p-8 h-full relative">
            <div
              class="absolute top-0 right-0 w-32 h-32 bg-sky-500/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700">
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-8">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-sky-500/20 to-cyan-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-mobile-screen text-3xl text-sky-400 group-hover:animate-pulse"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Mobile-First Wellness
              </h3>
            </div>
            <div class="space-y-4 relative">
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 p-2 rounded-full bg-sky-500/20 flex items-center justify-center mt-1">
                  <i class="fa-solid fa-check text-sky-400"></i>
                </div>
                <p class="text-gray-300">
                  Daily workouts, guided meditation, and healthy habit reminders delivered through apps.
                </p>
              </div>
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 p-2 rounded-full bg-sky-500/20 flex items-center justify-center mt-1">
                  <i class="fa-solid fa-check text-sky-400"></i>
                </div>
                <p class="text-gray-300">
                  <b>Key Benefit:</b> Accessible wellness support anytime, anywhere.
                </p>
              </div>
            </div>
          </div>
        </div>

        <div class="group relative overflow-hidden">
          <div
            class="absolute inset-0 bg-gradient-to-r from-emerald-500 to-lime-500 rounded-2xl opacity-0 group-hover:opacity-20 transition-opacity">
          </div>
          <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-emerald-500/20 p-8 h-full relative">
            <div
              class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700">
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-8">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-emerald-500/20 to-lime-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-flask text-3xl text-emerald-400 group-hover:animate-pulse"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                At-Home Testing
              </h3>
            </div>
            <div class="space-y-4 relative">
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 p-2 rounded-full bg-emerald-500/20 flex items-center justify-center mt-1">
                  <i class="fa-solid fa-check text-emerald-400"></i>
                </div>
                <p class="text-gray-300">
                  DNA and blood test data is used to personalise fitness, diet, and supplement plans.
                </p>
              </div>
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 p-2 rounded-full bg-emerald-500/20 flex items-center justify-center mt-1">
                  <i class="fa-solid fa-check text-emerald-400"></i>
                </div>
                <p class="text-gray-300">
                  <b>Key Benefit:</b> Science-based recommendations tailored to your biology.
                </p>
              </div>
            </div>
          </div>
        </div>

        <div class="group relative overflow-hidden">
          <div
            class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-fuchsia-500 rounded-2xl opacity-0 group-hover:opacity-20 transition-opacity">
          </div>
          <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-indigo-500/20 p-8 h-full relative">
            <div
              class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700">
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-8">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-indigo-500/20 to-fuchsia-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-face-smile text-3xl text-indigo-400 group-hover:animate-pulse"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Emotional Wellness
              </h3>
            </div>
            <div class="space-y-4 relative">
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 p-2 rounded-full bg-indigo-500/20 flex items-center justify-center mt-1">
                  <i class="fa-solid fa-check text-indigo-400"></i>
                </div>
                <p class="text-gray-300">
                  Journals, CBT, breathing exercises, and AI mood check-ins for mental wellbeing.
                </p>
              </div>
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 p-2 rounded-full bg-indigo-500/20 flex items-center justify-center mt-1">
                  <i class="fa-solid fa-check text-indigo-400"></i>
                </div>
                <p class="text-gray-300">
                  <b>Key Benefit:</b> Comprehensive mental health support in your pocket.
                </p>
              </div>
            </div>
          </div>
        </div>

        <div class="group relative overflow-hidden">
          <div
            class="absolute inset-0 bg-gradient-to-r from-rose-500 to-pink-500 rounded-2xl opacity-0 group-hover:opacity-20 transition-opacity">
          </div>
          <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-rose-500/20 p-8 h-full relative">
            <div
              class="absolute top-0 right-0 w-32 h-32 bg-rose-500/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700">
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-8">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-rose-500/20 to-pink-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-trophy text-3xl text-rose-400 group-hover:animate-pulse"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Gamified Fitness
              </h3>
            </div>
            <div class="space-y-4 relative">
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 p-2 rounded-full bg-rose-500/20 flex items-center justify-center mt-1">
                  <i class="fa-solid fa-check text-rose-400"></i>
                </div>
                <p class="text-gray-300">
                  Leaderboards, challenges, and streaks increase daily usage and motivation.
                </p>
              </div>
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 p-2 rounded-full bg-rose-500/20 flex items-center justify-center mt-1">
                  <i class="fa-solid fa-check text-rose-400"></i>
                </div>
                <p class="text-gray-300">
                  <b>Key Benefit:</b> Makes fitness fun and habit-forming through game mechanics.
                </p>
              </div>
            </div>
          </div>
        </div>

        <div class="group relative overflow-hidden">
          <div
            class="absolute inset-0 bg-gradient-to-r from-orange-500 to-yellow-500 rounded-2xl opacity-0 group-hover:opacity-20 transition-opacity">
          </div>
          <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-orange-500/20 p-8 h-full relative">
            <div
              class="absolute top-0 right-0 w-32 h-32 bg-orange-500/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700">
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-8">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-orange-500/20 to-yellow-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-users text-3xl text-orange-400 group-hover:animate-pulse"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Community-Driven Fitness
              </h3>
            </div>
            <div class="space-y-4 relative">
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 p-2 rounded-full bg-orange-500/20 flex items-center justify-center mt-1">
                  <i class="fa-solid fa-check text-orange-400"></i>
                </div>
                <p class="text-gray-300">
                  Chat groups, social feeds, and group goals boost engagement and stickiness.
                </p>
              </div>
              <div class="flex items-start gap-3">
                <div class="w-6 h-6 p-2 rounded-full bg-orange-500/20 flex items-center justify-center mt-1">
                  <i class="fa-solid fa-check text-orange-400"></i>
                </div>
                <p class="text-gray-300">
                  <b>Key Benefit:</b> Social accountability increases long-term adherence.
                </p>
              </div>
            </div>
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
          Transform Wellness &amp; Fitness Business Today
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
                  alt="health and fitness app development in uk" />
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
                  alt="health and fitness app development in uk" />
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
                  alt="health and fitness app development in uk" />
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
            We design and build fully customised fitness apps that align with your brand vision and goals. Whether you
            need a personal training app, mental wellness tool, or a hybrid fitness tracker — we deliver powerful,
            scalable solutions.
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
            Launch your app quickly with a white-label solution that’s fully brandable. From video workouts to
            subscriptions, these apps are ready to personalise and scale for gyms, coaches, or wellness startups.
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
            Our team helps you validate your idea, map user journeys, plan features, and choose the right tech stack —
            ensuring your app hits the market successfully.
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
            Wearable Device Integration
          </h3>
          <p class="text-gray-300">
            Connect your app to devices like Apple Watch, Fitbit, Garmin, and more to enhance user tracking and
            engagement with real-time activity data and biometrics.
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
            UI/UX Design & Engagement Strategy
          </h3>
          <p class="text-gray-300">
            Our fitness apps are known for intuitive navigation, smart dashboards, and motivating user interfaces that
            turn downloads into loyal users.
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
        <a href="/blogs" class="group inline-flex items-center gap-2 mt-4 md:mt-0">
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
              Take Your Fitness Business Digital with a Custom App
            </h2>
          </div>
          <div class="flex flex-wrap gap-4">
            <a href="<?php echo get_site_url(); ?>/contact-us/">
              <button
                class="px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold hover:shadow-xl hover:shadow-teal-500/20 transition-all">
                Start Your Free App Consultation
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
          Get answers to common questions about our fitness and wellness
        </p>
      </div>
      <div class="max-w-3xl mx-auto space-y-6">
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
                  The cost of developing a fitness app depends on features, platform (iOS/Android), complexity, and third-party integrations. At Equitysoft, we offer scalable solutions tailored to your budget.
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
                  How long does it take to develop a fitness app?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                 The development timeline typically ranges from 6 to 16 weeks based on project scope and complexity. We ensure timely delivery with agile development practices.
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
                  What are the benefits of fitness app development?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  A custom fitness app boosts brand engagement, increases user retention, and allows you to monetize your fitness offerings through subscriptions, in-app purchases, or ads.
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
                  Can we integrate the app with wearable devices?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  Yes! We support integration with popular wearables like Fitbit, Apple Watch, and Google Fit to enhance real-time tracking and user experience.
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
                  Do you provide analytics to track user progress?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  Absolutely. We implement robust analytics dashboards that track workouts, user goals, engagement rates, and retention insights.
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
                  What will our communication process be like during development?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  We follow a transparent and collaborative approach using tools like Slack, Trello, or email. Weekly updates, milestone demos, and instant feedback loops keep you involved throughout.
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
                  How do you test & debug fitness apps?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  We perform manual and automated testing, ensuring your app is secure, bug-free, and optimized for performance across devices before launch.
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
                  How does your team ensure that my fitness app is successful?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  Our process includes thorough market research, UX/UI excellence, performance optimization, and post-launch support to ensure user satisfaction and business success.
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
                  How do I choose the right fitness app development company?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  Look for a company with a strong portfolio, experience in fitness app development, clear communication, and scalable solutions. Equitysoft Technologies checks all these boxes to deliver reliable, high-quality apps.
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
                  What features can be included in a fitness app?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  Key features include personalized workout plans, nutrition tracking, step and calorie counters, live session booking, progress analytics, and wearable device integration.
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