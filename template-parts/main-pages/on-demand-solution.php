<?php
/**
 * Template Name: On Demand Solution
 */
get_header();
$site_url = get_site_url();
?>
<div id="main-container" class="min-h-screen bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
  <!-- Hero Section -->
  <section id="hero"
    class="relative min-h-[calc(100vh-80px)] flex items-center justify-center px-4 py-10 md:py-20 overflow-hidden">
    <div class="absolute inset-0">
      <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 opacity-90"></div>
      <div
        class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
      </div>
    </div>
    <div class="container mx-auto relative z-10 text-center">
      <div class="flex flex-col items-center">
        <div class="flex flex-wrap justify-center gap-3 mb-6">
          <span
            class="animate-float-1 flex items-center gap-2 px-4 py-2 rounded-xl bg-teal-500/20 text-teal-300 text-sm backdrop-blur-xl">
            <i class="fa-solid fa-rocket"></i> On-Demand Solutions
          </span>
          <span
            class="animate-float-2 flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-500/20 text-blue-300 text-sm backdrop-blur-xl">
            <i class="fa-solid fa-globe"></i> Global Reach
          </span>
        </div>
        <div class="relative mb-6">
          <div class="absolute -inset-1"></div>
          <h1 class="relative text-2xl md:text-4xl xl:text-7xl font-bold leading-tight">
            <span
              class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300 animate-gradient">
              On-Demand App Development Company
            </span>
            <br />
            <!-- <span class="text-white">Custom Solutions for Instant Innovation</span> -->
          </h1>
        </div>
        <p class="sm:text-xl text-gray-300 leading-relaxed mx-auto mb-8">
          Equitysoft Technologies delivers agile, scalable on-demand app solutions with fast deployment and seamless
          integration for real-time business impact.
        </p>
        <div class="flex flex-col items-center gap-6">
          <a href="<?php echo $site_url; ?>/contact-us/">
            <button
              class="group relative px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden">
              <div
                class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
              </div>
              <span class="relative flex items-center gap-2">
                Start Your Project
                <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
              </span>
            </button>
          </a>
          <div
            class="bg-white/5 backdrop-blur-xl px-4 sm:px-8 py-4 rounded-2xl border border-white/10 flex items-center gap-6 w-full">
            <div class="flex -space-x-4">
              <img src="<?php echo $site_url; ?>/wp-content/uploads/2024/08/image-1.webp"
                class="w-12 h-12 rounded-full border-2 border-teal-900 object-cover" alt="Mr. Darnell Reid" />
              <img src="<?php echo $site_url; ?>/wp-content/uploads/2024/08/SWOP.webp"
                class="w-12 h-12 rounded-full border-2 border-teal-900 object-cover" alt="Mr. Albert" />
              <img src="<?php echo $site_url; ?>/wp-content/uploads/2024/08/CUEILLITE.webp"
                class="w-12 h-12 rounded-full border-2 border-teal-900 object-cover" alt="Mr. Chris" />
            </div>
            <div class="h-12 w-px bg-white/10"></div>
            <div>
              <div class="flex gap-1">
                <i class="text-xs sm:text-base fa-solid fa-star text-yellow-400"></i>
                <i class="text-xs sm:text-base fa-solid fa-star text-yellow-400"></i>
                <i class="text-xs sm:text-base fa-solid fa-star text-yellow-400"></i>
                <i class="text-xs sm:text-base fa-solid fa-star text-yellow-400"></i>
                <i class="text-xs sm:text-base fa-solid fa-star text-yellow-400"></i>
              </div>
              <p class="text-xs sm:text-sm text-gray-400">
                Trusted by 310+ Clients
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- All-in-One Solutions Section -->
  <section id="all-in-one-solutions" class="py-20 px-4">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Complete Solutions</span>
        <h2 class="text-4xl font-bold text-white mb-4">
          All-in-One On-Demand App Development Solutions
        </h2>
        <p class="text-xl text-gray-300">
          Comprehensive solutions for modern business needs
        </p>
      </div>
      <div class="grid lg:grid-cols-2 gap-8">
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-teal-500/50 to-blue-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl border border-teal-500/20 p-8">
            <div class="flex flex-col sm:flex-row items-center gap-6">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-taxi text-3xl text-teal-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">On-Demand Taxi App Development</h3>
                <!-- <p class="text-gray-300">
                  Offers real-time tracking, secure payments, and ride
                  scheduling.
                </p> -->
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Our on-demand app developers can help you with interactive and user-friendly taxi booking app development,
              incorporating advanced features like automated ride booking, real-time GPS tracking, in-app support, and
              secure payments. Inspired by leading platforms such as Uber and Ola, our solutions ensure a smooth and
              reliable ride experience.
            </p>
          </div>
        </div>
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-purple-500/50 to-pink-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-2xl border border-purple-500/20 p-8">
            <div class="flex flex-col sm:flex-row items-center gap-6">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-house text-3xl text-purple-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">On-Demand Laundry App Development</h3>
                <!-- <p class="text-gray-300">
                  Connects users with caregivers for nursing, therapy, and
                  assistance.
                </p> -->
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Our on-demand app developers can help you launch a powerful laundry service app with features like
              doorstep pickup, delivery scheduling, order tracking, and secure online payments. Inspired by popular
              platforms like TumbleDry and Laundryheap, these apps provide a convenient, hygienic laundry experience
              tailored for busy lifestyles.
            </p>
          </div>
        </div>
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-blue-500/50 to-indigo-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-blue-500/10 to-indigo-500/10 rounded-2xl border border-blue-500/20 p-8">
            <div class="flex flex-col sm:flex-row items-center gap-6">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-truck-fast text-3xl text-blue-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  On-Demand Courier App Development
                </h3>
                <!-- <p class="text-gray-300">
                  Provides instant lawyer matching and secure document
                  sharing.
                </p> -->
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Our on-demand app developers build reliable and scalable courier delivery apps with features like
              real-time tracking, pickup scheduling, delivery status updates, and secure digital payments. Inspired by
              apps like Dunzo, Porter, and Borzo, these solutions streamline logistics and ensure faster, smarter
              deliveries for businesses and consumers alike.
            </p>
          </div>
        </div>
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-red-500/50 to-pink-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-red-500/10 to-pink-500/10 rounded-2xl border border-pink-500/20 p-8">
            <div class="flex flex-col sm:flex-row items-center gap-6">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-pink-500/20 to-red-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-shirt text-3xl text-pink-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  On-Demand Beauty & Fashion App Development
                </h3>
                <!-- <p class="text-gray-300">
                  Brings salon services to customers’ homes.
                </p> -->
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Our team builds sleek and intuitive beauty and fashion apps that connect users with professionals for
              salon services, grooming, and personal styling at home. With appointment booking, expert profiles, and
              cashless transactions, apps like Urban Company and Boddess set the benchmark for modern beauty solutions.
            </p>
          </div>
        </div>
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-teal-500/50 to-blue-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-cyan-500/10 to-indigo-500/10 rounded-2xl border border-cyan-500/20 p-8">
            <div class="flex flex-col sm:flex-row items-center gap-6">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/10 to-blue-500/10 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-camera text-3xl text-teal-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">On-Demand Photography App Development</h3>
                <!-- <p class="text-gray-300">
                  Enables instant booking of professional photographers.
                </p> -->
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Create stunning photography booking apps that enable users to hire professionals on-demand for events,
              portraits, and shoots. With instant booking, portfolio browsing, geo-location, and digital gallery
              delivery, platforms like Snappr and PhotoSesh inspire these seamless photography experiences.
            </p>
          </div>
        </div>
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-purple-500/50 to-pink-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-2xl border border-purple-500/20 p-8">
            <div class="flex flex-col sm:flex-row items-start gap-6">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-hospital text-3xl text-purple-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  On-Demand Healthcare & Telemedicine App Development
                </h3>
                <!-- <p class="text-gray-300">
                  Offers virtual doctor consultations and AI-driven
                  insights.
                </p> -->
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Our on-demand app developers create HIPAA-compliant healthcare and telemedicine apps with features like
              virtual doctor consultations, e-prescriptions, appointment scheduling, and AI-based symptom checkers.
              Inspired by trusted platforms like Practo and Tata 1mg, these apps provide accessible and secure medical
              care from anywhere.
            </p>
          </div>
        </div>
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-blue-500/50 to-indigo-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-blue-500/10 to-indigo-500/10 rounded-2xl border border-cyan-500/20 p-8">
            <div class="flex flex-col sm:flex-row items-center gap-6">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-utensils text-3xl text-blue-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">On-Demand Food Delivery App Development</h3>
                <!-- <p class="text-gray-300">
                  Enables instant booking of professional photographers.
                </p> -->
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Our on-demand app developers can build scalable and user-friendly food delivery apps with real-time order
              tracking, restaurant listing, in-app chat, and multiple payment options. Inspired by platforms like Swiggy
              and Zomato, these apps offer a seamless dining experience from kitchen to doorstep.
            </p>
          </div>
        </div>
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-red-500/50 to-pink-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-red-500/10 to-pink-500/10 rounded-2xl border border-pink-500/20 p-8">
            <div class="flex flex-col sm:flex-row items-center gap-6">
              <div
                class="w-16 h-16 rounded-xl bg-gradient-to-br from-pink-500/20 to-red-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-dumbbell text-3xl text-pink-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  On-Demand Fitness Trainer App Development
                </h3>
                <!-- <p class="text-gray-300">
                  Offers virtual doctor consultations and AI-driven
                  insights.
                </p> -->
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              We design interactive fitness trainer apps that offer live workouts, trainer booking, personalized plans,
              and progress tracking. Apps like Cure.fit and Trainiac inspire dynamic experiences for users seeking
              health and wellness on-demand.
            </p>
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
                Trusted by leading global companies
              </p>
            </div>
          </div>

          <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" /> -->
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
            <div class="swiper-wrapper swiper-wrapper">
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-teal-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-teal-500/0 to-blue-500/0 group-hover:from-teal-500/10 group-hover:to-blue-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Aralia.svg" alt="Aralia"
                    class="object-cover rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-blue-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-blue-500/0 to-purple-500/0 group-hover:from-blue-500/10 group-hover:to-purple-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Rosa-pistrina.svg" alt="Rosa Pistrina"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-gray-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-gray-500/0 to-gray-500/0 group-hover:from-gray-500/10 group-hover:to-gray-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Cylkk.svg" alt="Cylkk"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Lashbo.svg" alt="Lashbo"
                    class="rounded-sm" />
                </div>
              </div>

              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-teal-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-teal-500/0 to-blue-500/0 group-hover:from-teal-500/10 group-hover:to-blue-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Micromunchi.svg" alt="Micromunchi"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-blue-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-blue-500/0 to-purple-500/0 group-hover:from-blue-500/10 group-hover:to-purple-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Ndessi-Finance.svg" alt="Ndessi Finance"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-gray-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-gray-500/0 to-gray-500/0 group-hover:from-gray-500/10 group-hover:to-gray-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/payrollninja.svg" alt="payrollninja"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/POD.svg" alt="POD" class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/petdox-ai.svg" alt="Petdx"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Yokey.svg" alt="Yokey"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Spin-up.svg" alt="Spin Up"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Starwear.svg" alt="Spin Up"
                    class="rounded-sm" />
                </div>
              </div>
              <!-- <div class="swiper-slide marquee-swiper">
                    <div
                      class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300"
                    >
                      <div
                        class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl"
                      ></div>
                      <img
                        src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Starwear.svg"
                        alt="Starwear"
                        class="rounded-sm"
                      />
                    </div>
                  </div> -->
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Udlins.svg" alt="Udlins"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/vegpal.svg" alt="Vegpal"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/wander-wings.svg" alt="Wander Wings"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Wish-it.svg" alt="Wish It"
                    class="rounded-sm" />
                </div>
              </div>
              <div class="swiper-slide marquee-swiper">
                <div
                  class="group relative object-cover min-w-[100px] bg-white/5 rounded-md border border-white/10 p-2 hover:border-yellow-500/30 transition-all duration-300">
                  <div
                    class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                  </div>
                  <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Wisl.svg" alt="Wisl"
                    class="rounded-sm" />
                </div>
              </div>
            </div>
          </div>
          <!-- <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->
          <script>
            var swiper = new Swiper(".marquee-swiper", {
              slidesPerView: 3, // Slides take up the width defined in our CSS
              spaceBetween: 50, // Adds breathing room between logos
              loop: true, // If it doesn’t loop, what are we even doing here?
              speed: 6000, // Time in ms for one slide to transition. Change this to your liking.
              allowTouchMove: false, // It’s a marquee, not an interactive carnival ride
              autoplay: {
                delay: 0, // 1 millisecond delay: we’re moving nonstop. Try 0 here too :).
                disableOnInteraction: false, // If someone tries to touch, let them fail in peace
              },
            });
          </script>
        </div>
      </div>
    </div>
  </section>
  <!-- Who Needs On demand Services Section -->
  <section id="who-needs" class="py-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Target Audience</span>
        <h2 class="text-4xl font-bold text-white mb-4">
          Who Needs On-Demand Services?
        </h2>
        <p class="text-xl text-gray-300">
          On-demand services cater to various individuals and businesses,
          providing convenience, flexibility, and efficiency.
        </p>
      </div>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Urban Professionals -->
        <div class="group relative">
          <div
            class="absolute inset-0 bg-gradient-to-r from-purple-600/20 to-pink-600/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
          </div>
          <div
            class="h-full relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/50 p-8 hover:border-purple-500/50 transition-all duration-300">
            <div
              class="absolute -right-8 -top-8 w-24 h-24 bg-purple-500/10 rounded-full blur-2xl group-hover:bg-purple-500/20 transition-all duration-500">
            </div>
            <div class="mb-6">
              <div
                class="w-16 h-16 bg-purple-500/10 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-briefcase text-3xl text-purple-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white mb-2">
                Urban Professionals
              </h3>
              <p class="text-gray-400 mb-2">
                Urban lifestyles are fast-paced, and professionals often lack time for daily chores. On-demand platforms
                offer solutions like meal delivery, ride-hailing, home cleaning, and laundry pickup, helping them stay
                efficient without compromising on comfort.
              </p>
              <!-- <p class="text-gray-400">
                Professionals requiring quick and reliable transportation.
              </p> -->
            </div>
            <div class="space-y-3">
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-clock text-purple-400"></i>
                <span>Quick service access from mobile apps</span>
              </div>
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-star text-purple-400"></i>
                <span>Premium service providers with verified reviews</span>
              </div>
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-mobile text-purple-400"></i>
                <span>Ideal for professionals with busy schedules</span>
              </div>
            </div>
          </div>
        </div>
        <!-- Families -->
        <div class="group relative">
          <div
            class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-teal-600/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
          </div>
          <div
            class="h-full relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/50 p-8 hover:border-blue-500/50 transition-all duration-300">
            <div
              class="absolute -right-8 -top-8 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-all duration-500">
            </div>
            <div class="mb-6">
              <div
                class="w-16 h-16 bg-blue-500/10 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-house-user text-3xl text-blue-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white mb-2">Families</h3>
              <p class="text-gray-400 mb-2">
                Modern families rely on trusted providers for child care, tutoring, home maintenance, and more.
                On-demand services deliver peace of mind with secure, family-friendly options that save time and reduce
                stress.
              </p>
              <!-- <p class="text-gray-400">
                Households requiring grocery delivery or home repair
                solutions.
              </p> -->
            </div>
            <div class="space-y-3">
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-shield text-blue-400"></i>
                <span>Verified babysitters and tutors</span>
              </div>
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-heart text-blue-400"></i>
                <span>Hassle-free home repair booking</span>
              </div>
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-wallet text-blue-400"></i>
                <span>Cost-effective solutions tailored to families</span>
              </div>
            </div>
          </div>
        </div>
        <!-- Small Businesses -->
        <div class="group relative">
          <div
            class="absolute inset-0 bg-gradient-to-r from-emerald-600/20 to-green-600/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
          </div>
          <div
            class="h-full relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/50 p-8 hover:border-emerald-500/50 transition-all duration-300">
            <div
              class="absolute -right-8 -top-8 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all duration-500">
            </div>
            <div class="mb-6">
              <div
                class="w-16 h-16 bg-emerald-500/10 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-store text-3xl text-emerald-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white mb-2">
                Small Businesses
              </h3>
              <p class="text-gray-400 mb-2">
                From content creators to delivery logistics, small businesses benefit from hiring freelancers,
                photographers, and virtual assistants on-demand. These services reduce overhead while allowing
                businesses to scale faster.
              </p>
              <!-- <p class="text-gray-400">
                Logistics and delivery services to support business
                operations.
              </p> -->
            </div>
            <div class="space-y-3">
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-chart-line text-emerald-400"></i>
                <span>Flexible hiring based on need</span>
              </div>
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-money-bill text-emerald-400"></i>
                <span>Budget-conscious service options</span>
              </div>
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-arrows-rotate text-emerald-400"></i>
                <span>Professional quality without long-term contracts</span>
              </div>
            </div>
          </div>
        </div>
        <!-- Remote Workers -->
        <div class="group relative">
          <div
            class="absolute inset-0 bg-gradient-to-r from-pink-600/20 to-red-600/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
          </div>
          <div
            class="h-full relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/50 p-8 hover:border-pink-500/50 transition-all duration-300">
            <div
              class="absolute -right-8 -top-8 w-24 h-24 bg-pink-500/10 rounded-full blur-2xl group-hover:bg-pink-500/20 transition-all duration-500">
            </div>
            <div class="mb-6">
              <div
                class="w-16 h-16 bg-pink-500/10 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-laptop-code text-3xl text-pink-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white mb-2">
                Remote Workers & Freelancers
              </h3>
              <p class="text-gray-400 mb-2">
                Freelancers and remote workers need support to stay productive. On-demand platforms help them access
                graphic design, virtual assistants, project management tools, and editorial support instantly.
              </p>
              <!-- <p class="text-gray-400">
                Freelancers hire assistants, editors, or virtual
                collaborators.
              </p> -->
            </div>
            <div class="space-y-3">
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-list-check text-pink-400"></i>
                <span>Boost productivity with virtual help</span>
              </div>
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-clock text-pink-400"></i>
                <span>Tap into global gig economy talent</span>
              </div>
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-users text-pink-400"></i>
                <span>Seamless collaboration from anywhere</span>
              </div>
            </div>
          </div>
        </div>
        <!-- Startups -->
        <div class="group relative">
          <div
            class="absolute inset-0 bg-gradient-to-r from-cyan-600/20 to-blue-600/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
          </div>
          <div
            class="h-full relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/50 p-8 hover:border-cyan-500/50 transition-all duration-300">
            <div
              class="absolute -right-8 -top-8 w-24 h-24 bg-cyan-500/10 rounded-full blur-2xl group-hover:bg-cyan-500/20 transition-all duration-500">
            </div>
            <div class="mb-6">
              <div
                class="w-16 h-16 bg-cyan-500/10 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-briefcase text-3xl text-cyan-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white mb-2">
                Entrepreneurs & Startups
              </h3>
              <p class="text-gray-400 mb-2">
                Early-stage startups thrive with lean teams and fast execution. On-demand services help them build
                websites, apps, marketing campaigns, and product designs without hiring in-house teams.
              </p>
              <!-- <p class="text-gray-400">
                Startups looking for On demand developers, designers, or
                marketers.
              </p> -->
            </div>
            <div class="space-y-3">
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-users-gear text-cyan-400"></i>
                <span>On-demand tech and creative talent</span>
              </div>
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-code text-cyan-400"></i>
                <span>Scalable services for growth</span>
              </div>
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-chart-line text-cyan-400"></i>
                <span>Ideal for MVPs and agile workflows</span>
              </div>
            </div>
          </div>
        </div>
        <!-- Real Estate -->
        <div class="group relative">
          <div
            class="absolute inset-0 bg-gradient-to-r from-amber-600/20 to-orange-600/20 rounded-2xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
          </div>
          <div
            class="h-full relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/50 p-8 hover:border-amber-500/50 transition-all duration-300">
            <div
              class="absolute -right-8 -top-8 w-24 h-24 bg-amber-500/10 rounded-full blur-2xl group-hover:bg-amber-500/20 transition-all duration-500">
            </div>
            <div class="mb-6">
              <div
                class="w-16 h-16 bg-amber-500/10 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-building text-3xl text-amber-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white mb-2">
                Real Estate Professionals
              </h3>
              <p class="text-gray-400 mb-2">
                Real estate agents and property managers need fast turnaround for showings, maintenance, and marketing.
                On-demand services provide virtual tours, home staging, repairs, and professional photography to close
                deals faster.
              </p>
              <!-- <p class="text-gray-400">
                Handyman services for quick property fixes.
              </p> -->
            </div>
            <div class="space-y-3">
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-camera text-amber-400"></i>
                <span>Faster property listings</span>
              </div>
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-hammer text-amber-400"></i>
                <span>Easy access to staging and maintenance</span>
              </div>
              <div class="flex items-center gap-3 text-sm text-gray-300">
                <i class="fa-solid fa-map-location-dot text-amber-400"></i>
                <span>Increased buyer engagement with virtual tours</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Real-World Applications Section -->
  <section id="real-world-applications" class="pt-10 md:pt-20 px-4">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Industry Solutions</span>
        <h2 class="text-4xl font-bold text-white mb-4">
          Real-World Applications Across Industries
        </h2>
        <p class="text-xl text-gray-300">
          Transforming businesses through innovative On-demand solutions
        </p>
      </div>

      <!-- Swiper Container -->
      <div id="industry-carousel" class="relative">
        <div class="swiper industrySwiper">
          <div class="swiper-wrapper">
            <!-- Healthcare -->
            <div class="swiper-slide industry-slide">
              <div
                class="flex flex-col sm:flex-row items-start gap-8 p-12 bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-700/50 hover:border-teal-500/50 transition-all duration-300">
                <div class="sm:w-1/3">
                  <div class="sticky top-8">
                    <div class="w-20 h-20 bg-teal-500/10 rounded-2xl flex items-center justify-center mb-6">
                      <i class="fa-solid fa-hospital text-4xl text-teal-400"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-4">
                      Healthcare
                    </h3>
                    <div class="space-y-3">
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-teal-400"></i>
                        <span class="text-gray-300">24/7 medical support access</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-teal-400"></i>
                        <span class="text-gray-300">Reduced in-clinic congestion</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-teal-400"></i>
                        <span class="text-gray-300">Convenience for elderly and homebound patients</span>
                      </div>
                      <!-- <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-teal-400"></i>
                        <span class="text-gray-300">Improved patient monitoring at home</span>
                      </div> -->
                    </div>
                  </div>
                </div>
                <div class="sm:w-2/3 space-y-6 text-gray-300 text-xl">
                  <p class="text-xl text-gray-300">
                    On-demand healthcare services enable patients to access medical consultations, mental health
                    support, or home diagnostics without visiting a clinic. Through healthcare apps, users can book
                    telehealth appointments, request lab tests at home, or receive medicine deliveries. Providers
                    benefit from increased efficiency and patient engagement through these tech-driven solutions.
                  </p>
                  <p class="text-xl text-gray-300">
                    Healthcare providers use on-demand platforms for online consultations, lab test bookings, home nurse
                    visits, and emergency services. These solutions enhance accessibility, reduce hospital congestion,
                    and promote preventative care.
                  </p>
                </div>
              </div>
            </div>

            <!-- Transportation & Logistics -->
            <div class="swiper-slide industry-slide">
              <div
                class="flex flex-col sm:flex-row items-start gap-8 p-12 bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-700/50 hover:border-blue-500/50 transition-all duration-300">
                <div class="sm:w-1/3">
                  <div class="sticky top-8">
                    <div class="w-20 h-20 bg-blue-500/10 rounded-2xl flex items-center justify-center mb-6">
                      <i class="fa-solid fa-truck-fast text-4xl text-blue-400"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-4">
                      Logistics Industry
                    </h3>
                    <div class="space-y-3">
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-blue-400"></i>
                        <span class="text-gray-300">Faster order fulfillment</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-blue-400"></i>
                        <span class="text-gray-300">Real-time tracking</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-blue-400"></i>
                        <span class="text-gray-300">Reduced logistic costs</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="sm:w-2/3 space-y-6 text-gray-300 text-xl">
                  <p class="text-xl text-gray-300">
                    The on-demand logistics industry plays a crucial role in fast-paced supply chains by offering
                    real-time package tracking, instant freight bookings, and same-day deliveries. Businesses can
                    optimize operations, cut delays, and meet customer expectations with efficient logistics systems.
                  </p>
                  <p class="text-xl text-gray-300">
                    Courier companies, e-commerce brands, and distributors use on-demand logistics platforms for fleet
                    tracking, warehouse integration, and instant dispatching. These services support both B2B and B2C
                    models, improving delivery speed and transparency.
                  </p>
                  <!-- <ul class="flex flex-col gap-4 list-disc">
                    <li>
                      Ride-Hailing Services: Platforms like Uber or Lyft
                      offer instant cab bookings for personal or shared
                      rides.
                    </li>
                    <li>
                      Freight and Logistics: Real-time freight matching
                      services help businesses transport goods efficiently.
                    </li>
                    <li>
                      Last-Mile Delivery: Fast delivery of goods from
                      distribution centers to customers.
                    </li>
                    <li>
                      Courier Services: On demand parcel pickup and
                      delivery, including same-day options.
                    </li>
                  </ul> -->
                </div>
              </div>
            </div>

            <!-- Food & Beverage -->
            <div class="swiper-slide industry-slide">
              <div
                class="flex flex-col sm:flex-row items-start gap-8 p-12 bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-700/50 hover:border-amber-500/50 transition-all duration-300">
                <div class="sm:w-1/3">
                  <div class="sticky top-8">
                    <div class="w-20 h-20 bg-amber-500/10 rounded-2xl flex items-center justify-center mb-6">
                      <i class="fa-solid fa-utensils text-4xl text-amber-400"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-4">
                      Food &amp; Beverage
                    </h3>
                    <div class="space-y-3">
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-amber-400"></i>
                        <span class="text-gray-300">Increased customer loyalty</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-amber-400"></i>
                        <span class="text-gray-300">Reduced dine-in dependency</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-amber-400"></i>
                        <span class="text-gray-300">Broader reach without extra overhead</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="sm:w-2/3 space-y-6 text-gray-300 text-xl">
                  <p class="text-xl text-gray-300">
                    The on-demand food industry has completely transformed dining habits, letting customers enjoy meals
                    from their favorite restaurants without stepping out. With just a few taps, users can order
                    breakfast, lunch, or dinner through food delivery apps, with real-time updates and secure payment
                    options.
                  </p>
                  <p class="text-xl text-gray-300">
                    Whether it’s quick service restaurants, cloud kitchens, or home-cooked meal subscriptions, the food
                    sector thrives on on-demand services. These platforms enable fast delivery, contactless options, and
                    scheduled meal kits tailored to customers' dietary preferences.
                  </p>
                </div>
              </div>
            </div>

            <!-- Education & Learning -->
            <div class="swiper-slide industry-slide">
              <div
                class="flex flex-col sm:flex-row items-start gap-8 p-12 bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-700/50 hover:border-purple-500/50 transition-all duration-300">
                <div class="sm:w-1/3">
                  <div class="sticky top-8">
                    <div class="w-20 h-20 bg-purple-500/10 rounded-2xl flex items-center justify-center mb-6">
                      <i class="fa-solid fa-graduation-cap text-4xl text-purple-400"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-4">
                      Coaching & Learning
                    </h3>
                    <div class="space-y-3">
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-purple-400"></i>
                        <span class="text-gray-300">Flexible learning hours</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-purple-400"></i>
                        <span class="text-gray-300">Personalized sessions</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-purple-400"></i>
                        <span class="text-gray-300">Global access to experts</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="sm:w-2/3 space-y-6 text-gray-300 text-xl">
                  <p class="text-xl text-gray-300">
                    On-demand coaching platforms are changing how people learn and grow, offering personalized sessions
                    with mentors, tutors, or fitness instructors. Learners can book coaching on their own terms, without
                    the limitations of time or location.
                  </p>
                  <p class="text-xl text-gray-300">
                    Whether it’s academic tutoring, coding bootcamps, or wellness coaching, on-demand services allow
                    learners to access expert guidance 24/7. These platforms also support real-time feedback, progress
                    tracking, and tailored lesson plans.
                  </p>
                  <!-- <ul class="flex flex-col gap-4 list-disc">
                    <li>
                      Tutoring Services: Platforms like TutorMe connect
                      students with expert tutors instantly.
                    </li>
                    <li>
                      E-Learning Platforms: Access to courses and
                      educational resources on demand.
                    </li>
                    <li>
                      Skill-Based Training: On demand workshops for coding,
                      design, and soft skills.
                    </li>
                    <li>
                      Test Preparation: Instant access to practice tests and
                      one-on-one guidance.
                    </li>
                  </ul> -->
                </div>
              </div>
            </div>

            <!-- Retail & E-Commerce -->
            <div class="swiper-slide industry-slide">
              <div
                class="flex flex-col sm:flex-row items-start gap-8 p-12 bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-pink-500/50 hover:border-pink-400/50 transition-all duration-300">
                <div class="sm:w-1/3">
                  <div class="sticky top-8">
                    <div class="w-20 h-20 bg-pink-500/10 rounded-2xl flex items-center justify-center mb-6">
                      <i class="fa-solid fa-store text-4xl text-pink-400"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-4">
                      Retail & E-Commerce
                    </h3>
                    <div class="space-y-3">
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-pink-400"></i><span class="text-gray-300">Personalized
                          customer experience</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-pink-400"></i><span class="text-gray-300">Faster
                          checkout and fulfillment</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-pink-400"></i><span class="text-gray-300">Higher
                          conversion rates</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="sm:w-2/3 space-y-6 text-gray-300 text-xl">
                  <p class="text-xl text-gray-300">
                    The on-demand retail industry has reshaped the way people shop by offering real-time product
                    discovery, instant gratification, and same-day delivery. Customers expect faster service,
                    personalized recommendations, and seamless experiences across channels and on-demand retail
                    platforms deliver exactly that.
                  </p>
                  <p class="text-xl text-gray-300">
                    With features like live inventory tracking, express checkout, and personalized shopping, customers
                    can browse and buy anytime. From curated subscription boxes to last-mile delivery, on-demand
                    services provide retailers a competitive edge in the digital shopping landscape.
                  </p>
                </div>
              </div>
            </div>

            <!-- Super Apps & Seamless Integration -->
            <div class="swiper-slide industry-slide">
              <div
                class="flex flex-col sm:flex-row items-start gap-8 p-12 bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-500/50 hover:border-yellow-400/50 transition-all duration-300">
                <div class="sm:w-1/3">
                  <div class="sticky top-8">
                    <div class="w-20 h-20 bg-yellow-500/10 rounded-2xl flex items-center justify-center mb-6">
                      <i class="fa-solid fa-layer-group text-4xl text-yellow-400"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-4">
                      Commute Industry
                    </h3>
                    <div class="space-y-3">
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-yellow-400"></i><span
                          class="text-gray-300">Cost-effective urban travel</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-yellow-400"></i><span class="text-gray-300">Reduced wait
                          times</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-yellow-400"></i><span class="text-gray-300">Flexible
                          transport options</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="sm:w-2/3 space-y-6 text-gray-300 text-xl">
                  <p class="text-xl text-gray-300">
                    On-demand commute solutions help users reach their destinations with ease by offering quick access
                    to cars, bikes, or autos through ride-hailing apps. Urban travel is now more convenient,
                    cost-effective, and eco-friendly.
                  </p>
                  <p class="text-xl text-gray-300">
                    Commuters can schedule rides, track vehicles, or even book electric scooters for short trips.
                    On-demand transport reduces traffic congestion and offers flexible travel options for daily users
                    and tourists alike.
                  </p>
                  <!-- <ul class="flex flex-col gap-4 list-disc">
                    <li>
                      Multi-service apps offering ride booking, food
                      delivery, bill payments, and messaging in one place.
                    </li>
                    <li>
                      Integrated user data enabling smooth transitions
                      between services without logging in multiple times.
                    </li>
                    <li>
                      Payment gateways, rewards systems, and digital wallets
                      unified across services.
                    </li>
                    <li>
                      Streamlined onboarding and support experiences for all
                      services under a single app umbrella.
                    </li>
                  </ul> -->
                </div>
              </div>
            </div>

            <!-- Home Services -->
            <div class="swiper-slide industry-slide">
              <div
                class="flex flex-col sm:flex-row items-start gap-8 p-12 bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-700/50 hover:border-blue-400/50 transition-all duration-300">
                <div class="sm:w-1/3">
                  <div class="sticky top-8">
                    <div class="w-20 h-20 bg-blue-500/10 rounded-2xl flex items-center justify-center mb-6">
                      <i class="fa-solid fa-house-chimney text-4xl text-blue-400"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-4">
                      At-Home Services
                    </h3>
                    <div class="space-y-3">
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-blue-400"></i>
                        <span class="text-gray-300">Easy booking</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-blue-400"></i>
                        <span class="text-gray-300">Trusted professionals</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-blue-400"></i>
                        <span class="text-gray-300">On-time service delivery</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="sm:w-2/3 space-y-6 text-gray-300 text-xl">
                  <p class="text-xl text-gray-300">
                    On-demand at-home service platforms provide instant access to professionals for home repairs, deep
                    cleaning, installations, and more, eliminating the need to wait days for a technician. With just a
                    few taps, users can schedule trusted service providers at their convenience.
                  </p>
                  <p class="text-xl text-gray-300">
                    From plumbing and electrical work to appliance repair and pest control, these services offer
                    flexibility, transparency, and professionalism. On-demand apps are making home maintenance easier,
                    faster, and safer for busy households.
                  </p>
                  <!-- <ul class="flex flex-col gap-4 list-disc">
                    <li>
                      Cleaning Services: Book On demand house cleaning or
                      deep cleaning services.
                    </li>
                    <li>
                      Handyman Services: Instant booking for repairs,
                      installations, or maintenance.
                    </li>
                    <li>
                      Pest Control: Quick scheduling for pest removal
                      services.
                    </li>
                    <li>
                      Interior Design: Virtual consultations and On demand
                      interior design services.
                    </li>
                  </ul> -->
                </div>
              </div>
            </div>

            <!-- Technology & IT -->
            <div class="swiper-slide industry-slide">
              <div
                class="flex flex-col sm:flex-row items-start gap-8 p-12 bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-500/50 hover:border-purple-400/50 transition-all duration-300">
                <div class="sm:w-1/3">
                  <div class="sticky top-8">
                    <div class="w-20 h-20 bg-purple-500/10 rounded-2xl flex items-center justify-center mb-6">
                      <i class="fa-solid fa-truck text-4xl text-purple-400"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-4">
                      Delivery Services
                    </h3>
                    <div class="space-y-3">
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-purple-400"></i>
                        <span class="text-gray-300">Increased customer satisfaction</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-purple-400"></i>
                        <span class="text-gray-300">Transparent tracking</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-purple-400"></i>
                        <span class="text-gray-300">Lower operational delays</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="sm:w-2/3 space-y-6 text-gray-300 text-xl">
                  <p class="text-xl text-gray-300">
                    On-demand delivery services cater to both consumers and businesses with lightning-fast, real-time
                    deliveries. Whether it's groceries, medicines, or electronics, everything can be delivered within
                    hours through a reliable delivery app.
                  </p>
                  <p class="text-xl text-gray-300">
                    E-commerce brands, local stores, and couriers utilize on-demand delivery solutions for scheduled
                    pickups, express drops, and contactless deliveries. These platforms are designed to handle
                    high-volume orders with efficiency and accuracy.
                  </p>
                  <!-- <ul class="flex flex-col gap-4 list-disc">
                    <li>
                      Tech Support: On demand troubleshooting for software,
                      hardware, or network issues.
                    </li>
                    <li>
                      Cloud Computing: Scalable server resources available
                      on demand for businesses.
                    </li>
                    <li>
                      Freelance Development: Access skilled developers for
                      short-term projects.
                    </li>
                    <li>
                      Cybersecurity Audits: Real-time risk assessments and
                      security patches.
                    </li>
                  </ul> -->
                </div>
              </div>
            </div>

            <!-- Entertainment & Media -->
            <div class="swiper-slide industry-slide">
              <div
                class="flex flex-col sm:flex-row items-start gap-8 p-12 bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-500/50 hover:border-red-400/50 transition-all duration-300">
                <div class="sm:w-1/3">
                  <div class="sticky top-8">
                    <div class="w-20 h-20 bg-red-500/10 rounded-2xl flex items-center justify-center mb-6">
                      <i class="fa-solid fa-suitcase-rolling text-4xl text-cyan-400"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-4">
                      Travel Industry
                    </h3>
                    <div class="space-y-3">
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-red-400"></i>
                        <span class="text-gray-300">Seamless trip planning</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-red-400"></i>
                        <span class="text-gray-300">Better travel personalization</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-red-400"></i>
                        <span class="text-gray-300">24/7 support for travelers</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="sm:w-2/3 space-y-6 text-gray-300 text-xl">
                  <p class="text-xl text-gray-300">
                    On-demand travel services offer travelers unmatched convenience by allowing them to book flights,
                    accommodations, and transport instantly. Whether it’s a last-minute hotel reservation or a custom
                    itinerary, travelers can now manage their entire trip with a smartphone.
                  </p>
                  <p class="text-xl text-gray-300">
                    From ride-hailing for airport pickups to curated local experiences, travel companies use on-demand
                    platforms to streamline bookings and provide real-time updates. These tools ensure flexibility,
                    safety, and personalization for today’s mobile-first travelers.
                  </p>
                  <!-- <ul class="flex flex-col gap-4 list-disc">
                    <li>
                      Streaming Services: Instant access to movies, TV
                      shows, and live events.
                    </li>
                    <li>
                      Gaming: Cloud-based gaming without downloading large
                      files.
                    </li>
                    <li>
                      Content Creation: On demand access to graphic
                      designers, videographers, and editors.
                    </li>
                    <li>
                      Event Ticketing: Instant booking for concerts, sports
                      events, and theaters.
                    </li>
                  </ul> -->
                </div>
              </div>
            </div>

            <!-- Real Estate -->
            <div class="swiper-slide industry-slide">
              <div
                class="flex flex-col sm:flex-row items-start gap-8 p-12 bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-500/50 hover:border-green-400/50 transition-all duration-300">
                <div class="sm:w-1/3">
                  <div class="sticky top-8">
                    <div class="w-20 h-20 bg-green-500/10 rounded-2xl flex items-center justify-center mb-6">
                      <i class="fa-solid fa-film text-4xl text-green-400"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-4">
                      Video Industry
                    </h3>
                    <div class="space-y-3">
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-green-400"></i>
                        <span class="text-gray-300">24/7 content access</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-green-400"></i>
                        <span class="text-gray-300">Interactive media experience</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-green-400"></i>
                        <span class="text-gray-300">Revenue through subscriptions</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="sm:w-2/3 space-y-6 text-gray-300 text-xl">
                  <p class="text-xl text-gray-300">
                    The on-demand video industry empowers users to access entertainment, training, or promotional
                    content anytime, on any device. Viewers no longer depend on scheduled broadcasts they stream what
                    they want, when they want it.
                  </p>
                  <p class="text-xl text-gray-300">
                    Businesses, educators, and content creators now use on-demand video platforms for everything from
                    e-learning to marketing. Whether it's corporate video production or fitness classes, on-demand video
                    enhances reach and engagement.
                  </p>
                  <!-- <ul class="flex flex-col gap-4 list-disc">
                    <li>
                      Virtual Tours: On demand 3D property walkthroughs for
                      buyers and renters.
                    </li>
                    <li>
                      Property Management: Booking maintenance services for
                      rental properties.
                    </li>
                    <li>
                      Short-Term Rentals: Instant accommodation bookings via
                      platforms like Airbnb.
                    </li>
                    <li>
                      Moving Services: On demand packing, moving, and
                      storage solutions.
                    </li>
                  </ul> -->
                </div>
              </div>
            </div>

            <!-- Fashion & Beauty -->
            <div class="swiper-slide industry-slide">
              <div
                class="flex flex-col sm:flex-row items-start gap-8 p-12 bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-500/50 hover:border-fuchsia-400/50 transition-all duration-300">
                <div class="sm:w-1/3">
                  <div class="sticky top-8">
                    <div class="w-20 h-20 bg-fuchsia-500/10 rounded-2xl flex items-center justify-center mb-6">
                      <i class="fa-solid fa-scissors text-4xl text-fuchsia-400"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-4">
                      Beauty Industry
                    </h3>
                    <div class="space-y-3">
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-fuchsia-400"></i>
                        <span class="text-gray-300">Time-saving pampering</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-fuchsia-400"></i>
                        <span class="text-gray-300">Trusted professionals</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <i class="fa-solid fa-check-circle text-fuchsia-400"></i>
                        <span class="text-gray-300">Salon-quality service at home</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="sm:w-2/3 space-y-6 text-gray-300 text-xl">
                  <p class="text-xl text-gray-300">
                    The on-demand beauty industry offers salon-quality experiences at home, where users can book
                    grooming, hairstyling, and wellness treatments without stepping out. Convenience, comfort, and
                    expert care come together through beauty-on-demand platforms.
                  </p>
                  <p class="text-xl text-gray-300">
                    From bridal makeup and home facials to spa therapy and manicures, on-demand beauty services make
                    self-care easier. Freelance beauticians and stylists also benefit from these platforms by reaching
                    more clients and managing flexible schedules.
                  </p>
                  <!-- <ul class="flex flex-col gap-4 list-disc">
                    <li>
                      Styling Services: On demand personal stylists and
                      makeup artists.
                    </li>
                    <li>
                      Beauty at Home: Booking services like haircuts or
                      manicures at home.
                    </li>
                    <li>
                      Wardrobe Rentals: Renting designer clothing and
                      accessories for events.
                    </li>
                    <li>
                      Custom Tailoring: On demand measurement and tailoring
                      services.
                    </li>
                  </ul> -->
                </div>
              </div>
            </div>
          </div>

          <!-- Navigation buttons -->
          <div class="flex justify-center items-center gap-8 mt-4">
            <button
              class="myswiper-button-prev group px-6 py-3 bg-slate-800/50 rounded-xl hover:bg-slate-700/50 transition-all duration-300">
              <i class="fa-solid fa-arrow-left text-white group-hover:text-teal-400 transition-colors"></i>
            </button>

            <!-- Pagination -->
            <div class="swiper-pagination !hidden"></div>

            <button
              class="myswiper-button-next group px-6 py-3 bg-slate-800/50 rounded-xl hover:bg-slate-700/50 transition-all duration-300">
              <i class="fa-solid fa-arrow-right text-white group-hover:text-teal-400 transition-colors"></i>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Swiper JS CDN -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/9.3.2/swiper-bundle.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/9.3.2/swiper-bundle.min.js"></script> -->

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const swiper = new Swiper(".industrySwiper", {
          // Optional parameters
          loop: true,
          speed: 500,
          effect: "fade",
          fadeEffect: {
            crossFade: true,
          },
          autoplay: {
            delay: 15000,
            disableOnInteraction: false,
            loop: true,
          },

          // Navigation arrows
          navigation: {
            nextEl: ".myswiper-button-next",
            prevEl: ".myswiper-button-prev",
          },

          // Pagination
          pagination: {
            el: ".swiper-pagination",
            clickable: true,

            renderBullet: function (index, className) {
              return (
                '<span class="' +
                className +
                ' w-3 h-3 rounded-full bg-gray-600 hover:bg-teal-400 transition-colors"></span>'
              );
            },
          },
        });

        // Add active class to current bullet
        swiper.on("slideChange", function () {
          const bullets = document.querySelectorAll(
            ".swiper-pagination-bullet"
          );
          bullets.forEach((bullet, index) => {
            if (index === swiper.realIndex) {
              bullet.classList.add("bg-teal-400");
            } else {
              bullet.classList.remove("bg-teal-400");
            }
          });
        });
      });
    </script>

    <style>
      /* Custom Swiper Styles */
      .swiper-button-next,
      .swiper-button-prev {
        position: static;
        width: auto;
        height: auto;
        margin: 0;
      }

      .swiper-slide,
      .swiper-wrapper {
        height: min-content;
      }

      .swiper-button-next::after,
      .swiper-button-prev::after {
        display: none;
      }

      .swiper-pagination {
        width: fit-content !important;
        position: static;
        display: flex;
        gap: 0.75rem;
        justify-content: center;
      }

      .swiper-pagination-bullet-active {
        background-color: rgb(45 212 191);
      }
    </style>
  </section>
  <!-- Emerging Trends Section -->
  <section id="emerging-trends" class="py-20 px-4">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Future-Ready</span>
        <h2 class="text-4xl font-bold text-white mb-4">
          Emerging Trends in On-Demand Technology
        </h2>
        <p class="text-xl text-gray-300">
          Staying ahead with cutting-edge solutions
        </p>
      </div>
      <div class="grid lg:grid-cols-2 gap-8">
        <!-- AI & Blockchain Card -->
        <div class="group relative">
          <div
            class="absolute inset-0 bg-gradient-to-r from-purple-600/20 to-blue-600/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-700/50 p-8 hover:border-purple-500/50 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-8">
              <div
                class="w-16 h-16 bg-purple-500/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-brain text-3xl text-purple-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                AI & Blockchain for Smarter Experiences
              </h3>
            </div>
            <div class="space-y-6">
              <div class="space-y-4">
                <h4 class="text-xl font-semibold text-purple-400">
                  AI-Powered Personalization
                </h4>
                <p class="text-gray-300">
                  Top on-demand companies now deploy artificial intelligence to deliver predictive product
                  recommendations, intelligent voice assistants, and hyper-personalized user experiences boosting
                  retention and conversion rates.
                </p>
              </div>
              <div class="space-y-4">
                <h4 class="text-xl font-semibold text-blue-400">
                  Blockchain-Enabled Security
                </h4>
                <p class="text-gray-300">
                  With decentralized technologies, on-demand platforms ensure secure payments, transparent reviews, and
                  real-time fraud prevention building trust and reliability across all service models.
                </p>
              </div>
              <div class="flex flex-wrap gap-3 mt-6">
                <span class="px-4 py-2 rounded-lg bg-purple-500/10 text-purple-400 text-sm">Machine Learning</span>
                <span class="px-4 py-2 rounded-lg bg-blue-500/10 text-blue-400 text-sm">Smart Contracts</span>
                <span class="px-4 py-2 rounded-lg bg-teal-500/10 text-teal-400 text-sm">Predictive Analytics</span>
              </div>
            </div>
          </div>
        </div>
        <!-- Hyperlocal & Green Solutions Card -->
        <div class="group relative">
          <div
            class="absolute inset-0 bg-gradient-to-r from-emerald-600/20 to-teal-600/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-700/50 p-8 hover:border-emerald-500/50 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-8">
              <div
                class="w-16 h-16 bg-emerald-500/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-leaf text-3xl text-emerald-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Hyperlocal & Eco-Friendly Delivery Models
              </h3>
            </div>
            <div class="space-y-6">
              <div class="space-y-4">
                <h4 class="text-xl font-semibold text-emerald-400">
                  Localized Service Optimization
                </h4>
                <p class="text-gray-300">
                  On-demand service providers are scaling micro-fulfillment through hyperlocal logistics offering
                  ultra-fast grocery delivery, home maintenance, and essentials on-demand.
                </p>
              </div>
              <div class="space-y-4">
                <h4 class="text-xl font-semibold text-teal-400">
                  Sustainability at Scale
                </h4>
                <p class="text-gray-300">
                  Green tech adoption is rising with electric vehicle delivery fleets, biodegradable packaging, and
                  carbon offset tracking, aligning on-demand delivery with global environmental goals.
                </p>
              </div>
              <div class="flex flex-wrap gap-3 mt-6">
                <span class="px-4 py-2 rounded-lg bg-emerald-500/10 text-emerald-400 text-sm">Sustainable
                  Delivery</span>
                <span class="px-4 py-2 rounded-lg bg-teal-500/10 text-teal-400 text-sm">Zero Waste</span>
                <span class="px-4 py-2 rounded-lg bg-green-500/10 text-green-400 text-sm">Community Focus</span>
              </div>
            </div>
          </div>
        </div>

        <!-- AR, VR & Instant Services Card -->
        <div class="group relative">
          <div
            class="absolute inset-0 bg-gradient-to-r from-rose-600/20 to-pink-600/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-700/50 p-8 hover:border-rose-500/50 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-8">
              <div
                class="w-16 h-16 bg-rose-500/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-vr-cardboard text-3xl text-rose-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Immersive AR/VR for Instant Service Models
              </h3>
            </div>
            <div class="space-y-6">
              <div class="space-y-4">
                <h4 class="text-xl font-semibold text-rose-400">
                  Virtual Shopping Interfaces
                </h4>
                <p class="text-gray-300">
                  On-demand eCommerce apps now use AR and VR to let users preview products, take virtual tours, and
                  interact with offerings in real time redefining digital storefronts.
                </p>
              </div>
              <div class="space-y-4">
                <h4 class="text-xl font-semibold text-pink-400">
                  Frictionless Fulfillment
                </h4>
                <p class="text-gray-300">
                  With 1-click booking, smart routing, and real-time tracking, on-demand logistics platforms are setting
                  new benchmarks in instant delivery and customer satisfaction.
                </p>
              </div>
              <div class="flex flex-wrap gap-3 mt-6">
                <span class="px-4 py-2 rounded-lg bg-rose-500/10 text-rose-400 text-sm">AR Commerce</span>
                <span class="px-4 py-2 rounded-lg bg-pink-500/10 text-pink-400 text-sm">1-Click Fulfillment</span>
                <span class="px-4 py-2 rounded-lg bg-fuchsia-500/10 text-fuchsia-400 text-sm">Real-Time Tracking</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Fintech & Cashless Transactions Card -->
        <div class="group relative">
          <div
            class="absolute inset-0 bg-gradient-to-r from-yellow-600/20 to-amber-600/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-700/50 p-8 hover:border-yellow-500/50 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-8">
              <div
                class="w-16 h-16 bg-yellow-500/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-wallet text-3xl text-yellow-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Fintech Evolution in On-Demand Transactions
              </h3>
            </div>
            <div class="space-y-6">
              <div class="space-y-4">
                <h4 class="text-xl font-semibold text-yellow-400">
                  Integrated Digital Payments
                </h4>
                <p class="text-gray-300">
                  Leading on-demand platforms integrate wallets, BNPL services, and multi-currency support creating
                  smooth, secure, and scalable transaction systems.
                </p>
              </div>
              <div class="space-y-4">
                <h4 class="text-xl font-semibold text-amber-400">
                  AI-Powered Fintech Solutions
                </h4>
                <p class="text-gray-300">
                  From automated lending to fraud detection and credit risk assessment, AI enhances the financial layer
                  of every modern on-demand service ecosystem.
                </p>
              </div>
              <div class="flex flex-wrap gap-3 mt-6">
                <span class="px-4 py-2 rounded-lg bg-yellow-500/10 text-yellow-400 text-sm">BNPL Integration</span>
                <span class="px-4 py-2 rounded-lg bg-amber-500/10 text-amber-400 text-sm">AI Risk Analysis</span>
                <span class="px-4 py-2 rounded-lg bg-orange-500/10 text-orange-400 text-sm">Seamless Checkout</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Industry-Wide Innovations Card -->
        <div class="group relative">
          <div
            class="absolute inset-0 bg-gradient-to-r from-cyan-600/20 to-indigo-600/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-700/50 p-8 hover:border-cyan-500/50 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-8">
              <div
                class="w-16 h-16 bg-cyan-500/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-lightbulb text-3xl text-cyan-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Sector-Wide On-Demand Innovation
              </h3>
            </div>
            <div class="space-y-6">
              <div class="space-y-4">
                <h4 class="text-xl font-semibold text-cyan-400">
                  Healthcare on-demand
                </h4>
                <p class="text-gray-300">
                  Telehealth apps, AI-based diagnostics, and instant wellness tracking are revolutionizing patient
                  engagement making healthcare more accessible, responsive, and efficient.
                </p>
              </div>
              <div class="space-y-4">
                <h4 class="text-xl font-semibold text-indigo-400">
                  Healthcare Growth
                </h4>
                <p class="text-gray-300">
                  (Other sectors such as education, logistics, beauty, and home services are rapidly onboarding
                  on-demand capabilities to meet customer expectations.)
                </p>
              </div>
              <div class="flex flex-wrap gap-3 mt-6">
                <span class="px-4 py-2 rounded-lg bg-cyan-500/10 text-cyan-400 text-sm">HealthTech</span>
                <span class="px-4 py-2 rounded-lg bg-indigo-500/10 text-indigo-400 text-sm">Remote Diagnostics</span>
                <span class="px-4 py-2 rounded-lg bg-sky-500/10 text-sky-400 text-sm">Instant Access Services</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Super Apps & Seamless Integration Card -->
        <div class="group relative">
          <div
            class="absolute inset-0 bg-gradient-to-r from-violet-600/20 to-purple-600/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-3xl border border-slate-700/50 p-8 hover:border-violet-500/50 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-8">
              <div
                class="w-16 h-16 bg-violet-500/10 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-layer-group text-3xl text-violet-400"></i>
              </div>
              <h3 class="text-2xl font-bold text-white">
                Rise of Super Apps & Unified Ecosystems
              </h3>
            </div>
            <div class="space-y-6">
              <div class="space-y-4">
                <h4 class="text-xl font-semibold text-violet-400">
                  All-in-One On-Demand Platforms
                </h4>
                <p class="text-gray-300">
                  Super apps combine food delivery, ride-hailing, bill payments, and more into one unified
                  solution-driving cross-service engagement and higher user retention.
                </p>
              </div>
              <div class="space-y-4">
                <h4 class="text-xl font-semibold text-purple-400">
                  Seamless Integration Infrastructure
                </h4>
                <p class="text-gray-300">
                  API-first architecture and microservices allow on-demand companies to integrate and scale
                  quickly building robust, interoperable digital service ecosystems.
                </p>
              </div>
              <div class="flex flex-wrap gap-3 mt-6">
                <span class="px-4 py-2 rounded-lg bg-violet-500/10 text-violet-400 text-sm">All-in-One</span>
                <span class="px-4 py-2 rounded-lg bg-purple-500/10 text-purple-400 text-sm">Cross-Platform</span>
                <span class="px-4 py-2 rounded-lg bg-indigo-500/10 text-indigo-400 text-sm">Plug-in Modules</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Our Process Section -->
  <section id="app-features" class="py-10 md:py-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="text-center mb-8 md:mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Development
          Process</span>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
          Our Proven On-Demand Development Process, Step by Step
        </h2>
        <p class="text-lg md:text-xl text-gray-300">
          A systematic approach to transforming your vision into reality
        </p>
      </div>
      <div class="grid lg:grid-cols-12 gap-8">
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
                      Ideation
                    </h3>
                    <p class="text-sm text-gray-400">
                      Understanding your vision and direction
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
                      Laying the foundation for success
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
                      Design
                    </h3>
                    <p class="text-sm text-gray-400">Crafting a seamless interface</p>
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
                    <p class="text-sm text-gray-400">Building a high-performance product</p>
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
                    <p class="text-sm text-gray-400">Ensuring a flawless experience</p>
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
                      Launch
                    </h3>
                    <p class="text-sm text-gray-400">
                      Launch and Deployment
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
                      Keeping your app running at its best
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
                  Ideation and Conceptualization
                </h3>
                <p class="text-gray-400">
                  Understanding your vision and direction
                </p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              We start with a comprehensive understanding of your vision and objectives.
              This phase includes:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-teal-400"></i>
                <span class="text-gray-300">Gathering requirements and goals</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-teal-400"></i>
                <span class="text-gray-300">Brainstorming core features</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-teal-400"></i>
                <span class="text-gray-300">Aligning on the project’s direction</span>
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
                  Planning and Strategy
                </h3>
                <p class="text-gray-400">Laying the foundation for success</p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Our team maps out a robust plan, defining the app’s core.
              We focus on:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-blue-400"></i>
                <span class="text-gray-300">Feature list and user flow</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-blue-400"></i>
                <span class="text-gray-300">Technology stack selection</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-blue-400"></i>
                <span class="text-gray-300">Project timeline and milestones</span>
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
                  Design and User Experience
                </h3>
                <p class="text-gray-400">
                  Crafting a seamless interface
                </p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              We prioritize both aesthetic appeal and usability.
              This stage includes:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">UI/UX wireframing</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">Design mockups and prototypes</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">Feedback loops and iterations</span>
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
                  Development and Coding
                </h3>
                <p class="text-gray-400">Building a high-performance product</p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Skilled developers bring your app to life by writing clean and scalable code.
              This involves:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-amber-400"></i>
                <span class="text-gray-300">Backend and frontend development</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-amber-400"></i>
                <span class="text-gray-300">API integrations</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-amber-400"></i>
                <span class="text-gray-300">Version control and documentation</span>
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
                  Testing and Quality Assurance
                </h3>
                <p class="text-gray-400">
                  Ensuring a flawless experience
                </p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              We rigorously test the app to catch and resolve any issues.
              Our QA process includes:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-green-400"></i>
                <span class="text-gray-300">Functional and performance testing</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-green-400"></i>
                <span class="text-gray-300">Security checks</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-green-400"></i>
                <span class="text-gray-300">Device and browser compatibility</span>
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
                  Launch and Deployment
                </h3>
                <p class="text-gray-400">Going live with confidence</p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              We manage a smooth transition to the marketplace.
              This phase ensures:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-cyan-400"></i>
                <span class="text-gray-300">Final review and optimizations</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-cyan-400"></i>
                <span class="text-gray-300">Store submission and release</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-cyan-400"></i>
                <span class="text-gray-300">Launch support</span>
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
                  Ongoing Support and Maintenance
                </h3>
                <p class="text-gray-400">Keeping your app running at its best</p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Our partnership doesn’t end at launch. We offer:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-indigo-400"></i>
                <span class="text-gray-300">Regular updates and improvements</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-indigo-400"></i>
                <span class="text-gray-300">Bug fixes and technical support</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-indigo-400"></i>
                <span class="text-gray-300">Feature enhancements as you grow</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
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
        document
          .querySelectorAll("#process-content > div")
          .forEach((section) => {
            observer.observe(section);
          });

        // Set first nav item as active by default
        if (navItems.length > 0) {
          navItems[0].classList.add("bg-white/5");
        }
      });
    </script>
  </section>
  <!-- First CTA Section -->
  <section id="cta-1" class="py-10 md:py-20 px-4">
    <div class="container mx-auto">
      <div class="bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-2xl p-8 sm:p-12 relative overflow-hidden">
        <div
          class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
        </div>
        <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
          <div class="lg:w-2/3">
            <h2 class="text-xl md:text-2xl lg:text-4xl font-bold text-white mb-4 heading">
              Get your custom on-demand app developed by experts. start your project with a free consultation today!
            </h2>
          </div>
          <div class="flex flex-wrap gap-4">
            <a href="<?php echo $site_url; ?>/contact-us/">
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
  <!-- Our Blogs Section -->
  <section id="our-blogs" class="pt-10 md:pt-20 px-4 bg-black/30">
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
        <a href="<?php echo get_site_url();?>/blogs/" class="group inline-flex items-center gap-2 mt-4 md:mt-0">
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
          Get answers to common questions about our On-demand solution
        </p>
      </div>
      <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  How much does on-demand app development cost?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  The cost depends on app complexity, features, platform choice, and customizations. We offer flexible
                  pricing tailored to startups and enterprises. Get in touch for a detailed, personalized quote.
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
                  How much time does it take to build an on-demand app?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  On average, development takes 6 to 16 weeks based on features and integrations. We follow agile
                  methods to speed up delivery. Timelines are optimized for fast launch and scalability.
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
                  What is the range of your on-demand mobility solutions?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  We offer on-demand apps for food, taxi, logistics, home services, healthcare, and more. Our solutions
                  are scalable, secure, and user-centric. Every app is built to meet real-time service demands.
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
                  What are the benefits of on-demand mobile app development?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  They enhance engagement and open new revenue channels. A smart way to stay competitive in today’s
                  digital world.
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
                  How customized will the on-demand app be according to my business?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  We build fully customized apps tailored to your brand, audience, and goals. From design to backend,
                  every detail is aligned with your business. Your app, your way scalable and future-ready.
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
                  What are on-demand services?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  At Equitysoft Technologies, on-demand services refer to apps that let users instantly access products or services like rides, food, or home help anytime, anywhere, with real-time delivery and convenience.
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
                  Where can I find the right web and app solutions for my business needs?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p class="mt-4">
                  From concept to launch, we provide complete web, app, and marketing services. Browse our portfolio or speak to our team to discover the best-fit solution for your industry and goals.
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