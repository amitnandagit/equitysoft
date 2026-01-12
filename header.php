<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Equitysoft
 */
$upload_dir = wp_upload_dir();
$upload_url = $upload_dir['baseurl'];
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <?php
  $site_url = get_site_url();

  // Example: UK subsite GTM
  if (strpos($site_url, '/uk') !== false || get_locale() === 'en_GB') {
    ?>
    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
        w[l] = w[l] || []; w[l].push({
          'gtm.start':
            new Date().getTime(), event: 'gtm.js'
        }); var f = d.getElementsByTagName(s)[0],
          j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
            'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
      })(window, document, 'script', 'dataLayer', 'GTM-WP8QBL2W');</script>
    <!-- End Google Tag Manager -->
    <?php
  } else {
    ?>
    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
        w[l] = w[l] || []; w[l].push({
          'gtm.start':
            new Date().getTime(), event: 'gtm.js'
        }); var f = d.getElementsByTagName(s)[0],
          j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
            'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
      })(window, document, 'script', 'dataLayer', 'GTM-NKK4PJNN');</script>
    <!-- End Google Tag Manager -->

    <?php
  }
  ?>


  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;500;600;700;800;900&display=swap"
    rel="stylesheet">

  <?php wp_head(); ?>

  <style>
    @keyframes background-move {

      0%,
      100% {
        background-position: 0% 50%;
      }

      50% {
        background-position: 100% 50%;
      }
    }

    .animate-background {
      animation: background-move 6s ease infinite;
    }

    .gradient-background {
      /* background: linear-gradient(67deg, #e4ddc1, #ae10ed, #1b0ef8); */
      background: linear-gradient(67deg, #2dd4bf, #c084fc, #60a5fa);
      background-size: 180% 180%;
      animation: gradient-animation 6s ease infinite;
    }

    @keyframes gradient-animation {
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
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <?php
  if (strpos($site_url, '/uk') !== false || get_locale() === 'en_GB') {
    ?>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WP8QBL2W" height="0" width="0"
        style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
  <?php } ?>
  <div id="page" class="site">
    <!-- <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'equitysoft'); ?></a> -->
    <header id="header" class="sticky top-0 z-50 bg-slate-900 backdrop-blur-xl border-b border-white/10">
      <nav class="container mx-auto px-4 relative">
        <div class="flex items-center justify-between h-20">
          <!-- Logo -->
          <div class="flex items-center gap-2">
            <a href="<?php echo get_site_url(); ?>">
              <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/logo-main.webp" alt="logo-equitysoft"
                class="max-w-48" />
            </a>
          </div>
          <!-- Desktop Navigation -->
          <div class="hidden lg:flex items-center gap-6">
            <a href="<?php echo get_site_url(); ?>/mvp-development-services/">
              <span
                class="relative inline-block px-4 border border-transparent py-2 text-gray-300 hover:text-emerald-400 cursor-pointer transition rounded-xl animate-border"
                style="
                background: linear-gradient(#0f172a, #0f172a) padding-box,
                  conic-gradient(
                      from var(--border-angle),
                      #3341557a 80%,
                      #10b981 86%,
                      #6ee7b7 90%,
                      #10b981 94%,
                      #3341557a
                    )
                    border-box;
              ">
                Launch MVP
              </span>
            </a>

            <!-- AI Development Dropdown -->
            <div class="group">
              <!-- <button class="flex items-center gap-2 px-3 py-2 text-gray-300 hover:text-teal-400 transition">
                <span>AI Development</span>
                <i class="fa-solid fa-chevron-down text-xs transition group-hover:rotate-180"></i>
              </button> -->
              <button
                class="group flex items-center gap-2 animate-background rounded-full bg-gradient-to-r from-green-300 via-blue-600 to-red-300 bg-[length:400%_400%] p-[2px]">
                <span
                  class="flex items-center gap-2 rounded-full bg-slate-900 text-gray-300 transition-all duration-300 group-hover:text-teal-400 px-4 py-1">
                  <!-- SVG icon -->
                  <svg stroke="none" viewBox="0 0 24 24" fill="currentColor"
                    class="w-5 h-5 rotate-45 scale-[0.9] group-hover:scale-1 group-hover:rotate-0 transition-all duration-300 group-hover:text-teal-400">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M9 4.5a.75.75 0 01.721.544l.813 2.846a3.75 3.75 0 002.576 2.576l2.846.813a.75.75 0 010 1.442l-2.846.813a3.75 3.75 0 00-2.576 2.576l-.813 2.846a.75.75 0 01-1.442 0l-.813-2.846a3.75 3.75 0 00-2.576-2.576l-2.846-.813a.75.75 0 010-1.442l2.846-.813A3.75 3.75 0 007.466 7.89l.813-2.846A.75.75 0 019 4.5zM18 1.5a.75.75 0 01.728.568l.258 1.036c.236.94.97 1.674 1.91 1.91l1.036.258a.75.75 0 010 1.456l-1.036.258c-.94.236-1.674.97-1.91 1.91l-.258 1.036a.75.75 0 01-1.456 0l-.258-1.036a2.625 2.625 0 00-1.91-1.91l-1.036-.258a.75.75 0 010-1.456l1.036-.258a2.625 2.625 0 001.91-1.91l.258-1.036A.75.75 0 0118 1.5zM16.5 15a.75.75 0 01.712.513l.394 1.183c.15.447.5.799.948.948l1.183.395a.75.75 0 010 1.422l-1.183.395c-.447.15-.799.5-.948.948l-.395 1.183a.75.75 0 01-1.422 0l-.395-1.183a1.5 1.5 0 00-.948-.948l-1.183-.395a.75.75 0 010-1.422l1.183-.395c.447-.15.799-.5.948-.948l.395-1.183A.75.75 0 0116.5 15z">
                    </path>
                  </svg>

                  <!-- Text -->
                  AI
                </span>
              </button>

              <div class="absolute w-full top-19 left-1/2 -translate-x-1/2 hidden group-hover:block pt-4 z-50">
                <div class="bg-slate-900 backdrop-blur-xl rounded-xl shadow-2xl border border-teal-500/20 p-2">
                  <div class="flex gap-4">
                    <div
                      class="relative flex items-center justify-center w-[450px] h-[250px] rounded-xl overflow-hidden gradient-background">
                      <span class="font-bold text-7xl text-white">AI</span>
                    </div>
                    <div class="p-2">
                      <a href="<?php echo get_site_url(); ?>/services/ai-development-services/"
                        class="flex w-fit items-center gap-4 p-2 text-gray-300 rounded-md hover:bg-white/5 hover:text-teal-400 cursor-pointer mb-2">
                        <h3 class="text-lg font-medium">AI Development</h3>
                        <i class="fa-solid fa-up-right-from-square heart-pulse text-teal-400 mr-2"></i>
                      </a>
                      <div class="grid grid-cols-2 gap-3">
                        <!-- AI Integrations -->
                        <a href="<?php echo get_site_url(); ?>/services/ai-integration-services/"
                          class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                          <div class="text-xl text-center w-6 text-teal-400">
                            <i class="fa-solid fa-plug"></i>
                          </div>
                          <div>
                            <div class="text-gray-300 font-medium">AI Integrations</div>
                            <div class="text-sm text-gray-400">
                              Seamlessly integrate AI into existing systems
                            </div>
                          </div>
                        </a>

                        <!-- AI Automations & Agents -->
                        <a href="<?php echo get_site_url(); ?>/services/ai-agent-development-services/"
                          class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                          <div class="text-xl text-center w-6 text-teal-400">
                            <i class="fa-solid fa-robot"></i>
                          </div>
                          <div>
                            <div class="text-gray-300 font-medium">
                              AI Agent Development
                            </div>
                            <div class="text-sm text-gray-400">
                              Intelligent automation and AI agents
                            </div>
                          </div>
                        </a>

                        <!-- AI Technology Consulting -->
                        <a href="<?php echo get_site_url(); ?>/services/ai-technology-consulting/"
                          class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                          <div class="text-xl text-center w-6 text-teal-400">
                            <i class="fa-solid fa-lightbulb"></i>
                          </div>
                          <div>
                            <div class="text-gray-300 font-medium">
                              AI Technology Consulting
                            </div>
                            <div class="text-sm text-gray-400">
                              Strategic AI guidance and implementation
                            </div>
                          </div>
                        </a>

                        <!-- AI Chatbot -->
                        <a href="<?php echo get_site_url(); ?>/services/ai-chatbot-services/"
                          class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                          <div class="text-xl text-center w-6 text-teal-400">
                            <i class="fa-solid fa-comments"></i>
                          </div>
                          <div>
                            <div class="text-gray-300 font-medium">
                              AI Chatbot
                            </div>
                            <div class="text-sm text-gray-400">
                              Conversational AI for customer engagement
                            </div>
                          </div>
                        </a>

                        <!-- Generative AI Development -->
                        <a href="<?php echo get_site_url(); ?>/services/generative-ai-development/"
                          class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                          <div class="text-xl text-center w-6 text-teal-400">
                            <i class="fa-solid fa-brain"></i>
                          </div>
                          <div>
                            <div class="text-gray-300 font-medium">
                              Generative AI Development
                            </div>
                            <div class="text-sm text-gray-400">
                              Custom generative AI solutions
                            </div>
                          </div>
                        </a>


                        
                      </div>
                    </div>
                  </div>

                  <div class="bg-slate-900 px-6 py-6 flex justify-between items-center border-t border-teal-500/10">
                    <!-- Left Text -->
                    <div>
                      <h2 class="text-xl font-semibold text-white">
                        Your Vision. Our AI.
                      </h2>
                      <p class="text-gray-400 mt-1">Let's Build Intelligence.</p>
                    </div>

                    <!-- CTA Button -->
                    <a href="https://equitysofttechnologiespvtltd.zohobookings.in/#/pm" target="_blank"
                      class="bg-teal-500 text-slate-900 font-semibold px-5 py-3 rounded-xl shadow-md hover:bg-teal-400 transition">
                      Book a meeting
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <div class="group">
              <button class="flex items-center gap-2 px-3 py-2 text-gray-300 hover:text-teal-400 transition">
                <span>Solutions</span>
                <i class="fa-solid fa-chevron-down text-xs transition group-hover:rotate-180"></i>
              </button>
              <div class="absolute w-full top-19 left-1/2 -translate-x-1/2 hidden group-hover:block pt-4 z-50">
                <div class="bg-slate-900 backdrop-blur-xl rounded-xl shadow-2xl border border-teal-500/20 p-2">
                  <div class="flex">
                    <div class="w-1/4 p-2 space-y-2 border-r border-teal-500/10">
                      <button
                        class="solution-tab w-full text-left px-3 py-2 rounded-lg bg-teal-500/20 text-teal-400 flex items-center"
                        data-tab="ondemand">
                        <i class="fa-solid fa-truck-fast mr-2 w-5 text-center"></i>
                        <span>On Demand Solution</span>
                      </button>
                      <button
                        class="solution-tab w-full text-left px-3 py-2 rounded-lg text-gray-400 hover:bg-white/5 flex items-center"
                        data-tab="health">
                        <i class="fa-solid fa-heart-pulse mr-2 w-5 text-center"></i>
                        <span> Healthcare</span>
                      </button>
                      <button
                        class="solution-tab w-full text-left px-3 py-2 rounded-lg text-gray-400 hover:bg-white/5 flex items-center"
                        data-tab="custom">
                        <i class="fa-solid fa-gear mr-2 w-5 text-center"></i>
                        <span>Custom Solution</span>
                      </button>

                    </div>

                    <!-- Content Column -->
                    <div class="w-full p-2">
                      <!-- On-Demand Solutions -->
                      <div id="ondemand-content" class="">
                        <a href="<?php
                        if (get_current_blog_id() == 2) {
                          echo site_url('/on-demand-app-development/');
                        } else {
                          echo site_url('/on-demand-solutions/');
                        } ?>"
                          class="flex w-fit items-center gap-4 p-2 text-gray-300 rounded-md hover:bg-white/5 hover:text-teal-400 cursor-pointer mb-2">
                          <h3 class="text-lg font-medium">
                            On Demand Solutions
                          </h3>
                          <i class="fa-solid fa-up-right-from-square heart-pulse text-teal-400 mr-2"></i>
                        </a>
                        <div class="grid grid-cols-2 gap-3">
                          <!-- <a href="<?php //echo get_site_url(); ?>/health-and-fitness/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-utensils"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Health & Fitness
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Apps for wellness, workout, and fitness coaching.
                            </div>
                          </a> -->
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-utensils"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Food Delivery App
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Seamless food ordering with real-time tracking.
                            </div>
                          </a>
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-basket-shopping"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Grocery Delivery App
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Quick delivery solutions for supermarkets and
                              grocers.
                            </div>
                          </a>
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-pills"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Medicine Delivery App
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Secure and timely pharmaceutical deliveries.
                            </div>
                          </a>
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-box"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Multi Delivery App
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Unified platform for food, grocery, and parcel
                              delivery.
                            </div>
                          </a>
                        </div>
                      </div>

                      <!-- Custom Solutions -->
                      <div id="custom-content" class="grid grid-cols-2 gap-3 hidden">
                        <a href="<?php echo get_site_url(); ?>/contact-us/"
                          class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                          <div class="flex items-center gap-3">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-mobile-screen"></i>
                            </div>
                            <div class="text-gray-300 font-medium">
                              Custom Mobile App
                            </div>
                          </div>
                          <div class="text-sm text-gray-400 pl-9">
                            Tailored mobile apps for iOS and Android platforms.
                          </div>
                        </a>
                        <a href="<?php echo get_site_url(); ?>/contact-us/"
                          class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                          <div class="flex items-center gap-3">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-globe"></i>
                            </div>
                            <div class="text-gray-300 font-medium">
                              Custom Web App
                            </div>
                          </div>
                          <div class="text-sm text-gray-400 pl-9">
                            Robust web applications with scalable backend
                            solutions.
                          </div>
                        </a>
                        <a href="<?php echo get_site_url(); ?>/contact-us/"
                          class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                          <div class="flex items-center gap-3">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-cart-shopping"></i>
                            </div>
                            <div class="text-gray-300 font-medium">
                              Custom E-commerce
                            </div>
                          </div>
                          <div class="text-sm text-gray-400 pl-9">
                            Custom shopping platforms with payment and cart
                            integration.
                          </div>
                        </a>
                        <a href="<?php echo get_site_url(); ?>/contact-us/"
                          class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                          <div class="flex items-center gap-3">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-building"></i>
                            </div>
                            <div class="text-gray-300 font-medium">
                              Enterprise Solutions
                            </div>
                          </div>
                          <div class="text-sm text-gray-400 pl-9">
                            Custom enterprise-grade software for business
                            operations.
                          </div>
                        </a>
                        <a href="<?php echo get_site_url(); ?>/contact-us/"
                          class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                          <div class="flex items-center gap-3">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-robot"></i>
                            </div>
                            <div class="text-gray-300 font-medium">
                              AI Applications
                            </div>
                          </div>
                          <div class="text-sm text-gray-400 pl-9">
                            Intelligent solutions using AI, ML, and automation.
                          </div>
                        </a>
                      </div>

                      <!--  Health & Fitness -->
                      <div id="health-content" class="hidden">
                        <h3 class="text-lg font-medium text-gray-300 p-2 mb-2">
                          Healthcare
                        </h3>
                        <div class="grid grid-cols-3 gap-3">
                          <a href="<?php echo get_site_url(); ?>/fitness-app-development/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-dumbbell"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Fitness & Wellness
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Personalized fitness & wellness guidance, right from your home.
                            </div>
                          </a>
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-spa"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Yoga, Pilates & Mindfulness Studios
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Data-driven insights to improve patient outcomes.
                            </div>
                          </a>
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-apple-whole"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Nutrition & Healthy Lifestyle Brands
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Personalised diets, product tips, and habit tracking.
                            </div>
                          </a>
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-notes-medical"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Private Health & Wellness Clinics
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Appointments, patient records, and health insights.
                            </div>
                          </a>
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-heart-pulse"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Online Fitness & Wellness Platform
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Personalized fitness & wellness guidance, right from your home.
                            </div>
                          </a>
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-apple-whole"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Wellness Product Brands & eCommerce
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Personalised diets, product tips, and habit tracking.
                            </div>
                          </a>
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-brain"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Mental Health & Emotional Wellness
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Support for emotional well-being, stress relief, and mental clarity.
                            </div>
                          </a>
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-briefcase-medical"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Corporate Wellness Solutions
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Employee wellness programs to boost productivity and workplace health.
                            </div>
                          </a>
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-dna"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Personalised Wellness & Biohacking
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Data-driven health optimization using advanced wellness and biohacking tools.
                            </div>
                          </a>
                          </a>
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-person-cane"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Senior Wellness & Active Ageing
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Programs supporting healthy aging, mobility, and quality of life for seniors.
                            </div>
                          </a>
                          <a href="<?php echo get_site_url(); ?>/contact-us/"
                            class="flex flex-col gap-1 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="flex items-center gap-3">
                              <div class="text-xl text-center w-6 text-teal-400">
                                <i class="fa-solid fa-paw"></i>
                              </div>
                              <div class="text-gray-300 font-medium">
                                Pet Wellness
                              </div>
                            </div>
                            <div class="text-sm text-gray-400 pl-9">
                              Holistic health, nutrition, and care solutions for your furry companions.
                            </div>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="bg-slate-900 px-6 py-6 flex justify-between items-center border-t border-teal-500/10">
                    <!-- Left Text -->
                    <div>
                      <h2 class="text-xl font-semibold text-white">
                        Your Vision. Our Services.
                      </h2>
                      <p class="text-gray-400 mt-1">Let’s Make It Happen.</p>
                    </div>

                    <!-- CTA Button -->
                    <a href="https://equitysofttechnologies2.zohobookings.in/#/HR" target="_blank"
                      class="bg-teal-500 text-slate-900 font-semibold px-5 py-3 rounded-xl shadow-md hover:bg-teal-400 transition">
                      Book a meeting
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <!-- Services Dropdown -->
            <div class="group">
              <button class="flex items-center gap-2 px-3 py-2 text-gray-300 hover:text-teal-400 transition">
                <span>Services</span>
                <i class="fa-solid fa-chevron-down text-xs transition group-hover:rotate-180"></i>
              </button>
              <div class="absolute w-full top-19 left-1/2 -translate-x-1/2 hidden group-hover:block pt-4 z-50">
                <div class="bg-slate-900 backdrop-blur-xl rounded-xl shadow-2xl border border-teal-500/20 p-2">
                  <div class="flex">
                    <!-- Tabs Column -->
                    <div class="w-1/4 p-2 space-y-2 border-r border-teal-500/10">
                      <button
                        class="service-tab w-full text-left px-3 py-2 rounded-lg bg-teal-500/20 text-teal-400 flex items-center"
                        data-tab="mobile">
                        <i class="fa-solid fa-mobile-screen mr-2 w-5 text-center"></i>
                        <span>Mobile App Development</span>
                      </button>
                      <button
                        class="service-tab w-full text-left px-3 py-2 rounded-lg text-gray-400 hover:bg-white/5 flex items-center"
                        data-tab="web">
                        <i class="fa-solid fa-globe mr-2 w-5 text-center"></i>
                        <span>Web Development</span>
                      </button>
                      <button
                        class="service-tab w-full text-left px-3 py-2 rounded-lg text-gray-400 hover:bg-white/5 flex items-center"
                        data-tab="ui-ux">
                        <i class="fa-solid fa-palette mr-2 w-5 text-center"></i>
                        <span>UI/UX Design</span>
                      </button>

                      <button
                        class="service-tab w-full text-left px-3 py-2 rounded-lg text-gray-400 hover:bg-white/5 flex items-center"
                        data-tab="ai">
                        <i class="fa-solid fa-robot mr-2 w-5 text-center"></i>
                        <span>AI Development</span>
                      </button>
                      <button
                        class="service-tab w-full text-left px-3 py-2 rounded-lg text-gray-400 hover:bg-white/5 flex items-center"
                        data-tab="ecommerce">
                        <i class="fa-solid fa-cart-shopping mr-2 w-5 text-center"></i>
                        <span>E-Commerce Development</span>
                      </button>
                    </div>

                    <!-- Content Column -->
                    <div class="w-full p-2">
                      <!-- Mobile App Development -->
                      <div id="mobile-content">
                        <a href="<?php echo get_site_url(); ?>/services/mobile-app-development/"
                          class="flex w-fit items-center gap-4 p-2 text-gray-300 rounded-md hover:bg-white/5 hover:text-teal-400 cursor-pointer mb-2">
                          <h3 class="text-lg font-medium">
                            Mobile App Development
                          </h3>
                          <i class="fa-solid fa-up-right-from-square heart-pulse text-teal-400 mr-2"></i>
                        </a>
                        <div class="grid grid-cols-2 gap-3">
                          <!-- Flutter -->
                          <a href="<?php echo get_site_url(); ?>/services/flutter-app-development/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-brands fa-flutter"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                Flutter Development
                              </div>
                              <div class="text-sm text-gray-400">
                                Cross-platform apps with a single codebase
                              </div>
                            </div>
                          </a>

                          <!-- iOS -->
                          <a href="<?php echo get_site_url(); ?>/services/ios-app-development/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-brands fa-apple"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">iOS Development</div>
                              <div class="text-sm text-gray-400">
                                Native apps tailored for Apple devices
                              </div>
                            </div>
                          </a>

                          <!-- Android -->
                          <a href="<?php echo get_site_url(); ?>/services/android-app-development/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-brands fa-android"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                Android Development
                              </div>
                              <div class="text-sm text-gray-400">
                                Custom Android solutions for all devices
                              </div>
                            </div>
                          </a>

                          <!-- Cross-Platform -->
                          <a href="<?php echo get_site_url(); ?>/blogs/best-mobile-app-frameworks-2025-guide/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-mobile-screen"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                Cross-Platform Apps
                              </div>
                              <div class="text-sm text-gray-400">
                                Unified solutions for iOS & Android
                              </div>
                            </div>
                          </a>
                        </div>
                      </div>

                      <!-- Web Development -->
                      <div id="web-content" class="hidden">
                        <a href="<?php echo get_site_url(); ?>/services/web-development-services/"
                          class="flex w-fit items-center gap-4 p-2 text-gray-300 rounded-md hover:bg-white/5 hover:text-teal-400 cursor-pointer mb-2">
                          <h3 class="text-lg font-medium">Web Development</h3>
                          <i class="fa-solid fa-up-right-from-square heart-pulse text-teal-400 mr-2"></i>
                        </a>
                        <div class="grid grid-cols-2 gap-3">
                          <!-- React -->
                          <a href="<?php echo get_site_url(); ?>/services/web-app-development/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-brands fa-react"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                Web App Development
                              </div>
                              <div class="text-sm text-gray-400">
                                Interactive and responsive front-end apps
                              </div>
                            </div>
                          </a>

                          <!-- Next.js -->
                          <a href="<?php echo get_site_url(); ?>/services/wordpress-development/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-brands fa-wordpress"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                Wordpress Development
                              </div>
                              <div class="text-sm text-gray-400">
                                Fast, SEO-optimized fullstack websites
                              </div>
                            </div>
                          </a>


                          <!-- Custom Web -->
                          <a href="<?php echo get_site_url(); ?>/services/cms-development/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-code"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                CMS Development
                              </div>
                              <div class="text-sm text-gray-400">
                                Tailored business logic and interfaces
                              </div>
                            </div>
                          </a>


                          <a href="<?php echo get_site_url(); ?>/blogs/how-web-development-can-help-you-get-more-customers/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-code"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                Custom Web Application Development
                              </div>
                              <div class="text-sm text-gray-400">
                                Tailored business logic and interfaces
                              </div>
                            </div>
                          </a>
                        </div>
                      </div>

                      <!-- UI/UX Design -->
                      <div id="ui-ux-content" class="hidden">
                        <a href="<?php echo get_site_url(); ?>/services/ui-ux-design-services/"
                          class="flex w-fit items-center gap-4 p-2 text-gray-300 rounded-md hover:bg-white/5 hover:text-teal-400 cursor-pointer mb-2">
                          <h3 class="text-lg font-medium">UI/UX Development</h3>
                          <i class="fa-solid fa-up-right-from-square heart-pulse text-teal-400 mr-2"></i>
                        </a>
                        <div class="grid grid-cols-2 gap-3">
                          <!-- UI Design -->
                          <a href="<?php echo get_site_url(); ?>/services/website-redesign/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-pen-to-square"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                Website Redesign
                              </div>
                              <div class="text-sm text-gray-400">
                                Beautiful, branded interfaces for all screens
                              </div>
                            </div>
                          </a>

                          <!-- UX Design -->
                          <a href="<?php echo get_site_url(); ?>/services/responsive-web-design/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-users"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                Responsive Web Design
                              </div>
                              <div class="text-sm text-gray-400">
                                Streamlined flows to keep users engaged
                              </div>
                            </div>
                          </a>

                        </div>
                      </div>



                      <!-- AI Development -->
                      <div id="ai-content" class="hidden">
                        <a href="<?php echo get_site_url(); ?>/services/ai-development-services/"
                          class="flex w-fit items-center gap-4 p-2 text-gray-300 rounded-md hover:bg-white/5 hover:text-teal-400 cursor-pointer mb-2">
                          <h3 class="text-lg font-medium">AI Development</h3>
                          <i class="fa-solid fa-up-right-from-square heart-pulse text-teal-400 mr-2"></i>
                        </a>
                        <div class="grid grid-cols-2 gap-3">
                          <!-- AI Integrations -->
                          <a href="<?php echo get_site_url(); ?>/services/ai-integration-services/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-plug"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">AI Integrations</div>
                              <div class="text-sm text-gray-400">
                                Seamlessly integrate AI into existing systems
                              </div>
                            </div>
                          </a>

                          <!-- AI Automations & Agents -->
                          <a href="<?php echo get_site_url(); ?>/services/ai-agent-development-services/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-robot"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                AI Agent Development
                              </div>
                              <div class="text-sm text-gray-400">
                                Intelligent automation and AI agents
                              </div>
                            </div>
                          </a>

                          <!-- AI Technology Consulting -->
                          <a href="<?php echo get_site_url(); ?>/services/ai-technology-consulting/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-lightbulb"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                AI Technology Consulting
                              </div>
                              <div class="text-sm text-gray-400">
                                Strategic AI guidance and implementation
                              </div>
                            </div>
                          </a>

                          <!-- AI Chatbot -->
                          <a href="<?php echo get_site_url(); ?>/services/ai-chatbot-services/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-comments"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                AI Chatbot
                              </div>
                              <div class="text-sm text-gray-400">
                                Conversational AI for customer engagement
                              </div>
                            </div>
                          </a>

                          <!-- Generative AI Development -->
                          <a href="<?php echo get_site_url(); ?>/services/generative-ai-development/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-brain"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                Generative AI Development
                              </div>
                              <div class="text-sm text-gray-400">
                                Custom generative AI solutions
                              </div>
                            </div>
                          </a>

                          <!-- AI Development Services -->
                          <a href="<?php echo get_site_url(); ?>/services/ai-development-services/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-microchip"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                AI Development Services
                              </div>
                              <div class="text-sm text-gray-400">
                                Complete AI development solutions
                              </div>
                            </div>
                          </a>
                        </div>
                      </div>

                      <!-- E-Commerce Development -->
                      <div id="ecommerce-content" class="hidden">
                        <a href="<?php echo get_site_url(); ?>/services/ecommerce-web-development/"
                          class="flex w-fit items-center gap-4 p-2 text-gray-300 rounded-md hover:bg-white/5 hover:text-teal-400 cursor-pointer mb-2">
                          <h3 class="text-lg font-medium">
                            E-Commerce Development
                          </h3>
                          <i class="fa-solid fa-up-right-from-square heart-pulse text-teal-400 mr-2"></i>
                        </a>
                        <div class="grid grid-cols-2 gap-3">
                          <!-- WooCommerce -->
                          <a href="<?php echo get_site_url(); ?>/services/wordpress-development/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-brands fa-wordpress"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                WooCommerce Development
                              </div>
                              <div class="text-sm text-gray-400">
                                Scalable WordPress-based online stores
                              </div>
                            </div>
                          </a>

                          <!-- Shopify -->
                          <a href="<?php echo get_site_url(); ?>/services/shopify-development/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-brands fa-shopify"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                Shopify Development
                              </div>
                              <div class="text-sm text-gray-400">
                                Customized, fast Shopify solutions
                              </div>
                            </div>
                          </a>

                          <!-- Payment Integration -->
                          <a href="<?php echo get_site_url(); ?>/services/magento-development/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-brands fa-magento"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                Magento Development
                              </div>
                              <div class="text-sm text-gray-400">
                                Secure and seamless payment setups
                              </div>
                            </div>
                          </a>

                          <!-- Custom Solutions -->
                          <a href="<?php echo get_site_url(); ?>/blogs/how-to-choose-the-right-ecommerce-platform-for-your-business-goals/"
                            class="flex items-center gap-4 p-2 rounded-md hover:bg-white/5 cursor-pointer">
                            <div class="text-xl text-center w-6 text-teal-400">
                              <i class="fa-solid fa-cart-shopping"></i>
                            </div>
                            <div>
                              <div class="text-gray-300 font-medium">
                                Custom E-Commerce Solutions
                              </div>
                              <div class="text-sm text-gray-400">
                                Tailored shopping experiences & backend
                              </div>
                            </div>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="bg-slate-900 px-6 py-6 flex justify-between items-center border-t border-teal-500/10">
                    <!-- Left Text -->
                    <div>
                      <h2 class="text-xl font-semibold text-white">
                        Your Vision. Our Services.
                      </h2>
                      <p class="text-gray-400 mt-1">Let’s Make It Happen.</p>
                    </div>

                    <!-- CTA Button -->
                    <a href="https://equitysofttechnologies4.zohobookings.in/#/mh" target="_blank"
                      class="bg-teal-500 text-slate-900 font-semibold px-5 py-3 rounded-xl shadow-md hover:bg-teal-400 transition">
                      Book a meeting
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <!-- About Dropdown -->
            <div class="group">
              <button class="flex items-center gap-2 px-3 py-2 text-gray-300 hover:text-teal-400 transition">
                <span>Company</span>
                <i class="fa-solid fa-chevron-down text-xs transition group-hover:rotate-180"></i>
              </button>

              <div class="absolute w-full top-19 left-1/2 -translate-x-1/2 hidden group-hover:block pt-4">
                <div class="border border-teal-500/20 bg-slate-900 rounded-xl p-4 backdrop-blur-xl shadow-2xl">
                  <div class="flex gap-4 pb-2">
                    <div class="relative w-[450px] h-[200px] rounded-xl overflow-hidden shadow-lg">
                      <!-- Background Image -->
                      <div class="absolute inset-0 bg-cover bg-center" style="
                          background-image: url('https://equitysofttechnologies.com/wp-content/uploads/2025/05/Opening-section.webp');
                        "></div>

                      <!-- Gradient Overlay + Always-visible Text -->
                      <div
                        class="absolute inset-0 flex items-end bg-gradient-to-t from-black/70 via-black/40 to-transparent">
                        <div class="p-4 text-white">
                          <h3 class="text-lg font-semibold">Equitysoft</h3>
                          <p class="text-sm text-gray-200">
                            We build modern, scalable websites & apps.
                          </p>
                        </div>
                      </div>
                    </div>

                    <div class="grid grid-cols-2 mb-2 w-full">
                      <!-- About Us -->
                      <a href="<?php echo get_site_url(); ?>/about/"
                        class="flex items-center gap-4 p-3 rounded-lg hover:bg-white/5 cursor-pointer">
                        <i class="fa-solid fa-circle-info text-teal-400 text-xl"></i>
                        <div>
                          <div class="text-gray-300">About Us</div>
                          <div class="text-sm text-gray-400">
                            Who we are and what drives us
                          </div>
                        </div>
                      </a>

                      <!-- Blogs -->
                      <a href="<?php echo get_site_url(); ?>/blogs/"
                        class="flex items-center gap-4 p-3 rounded-lg hover:bg-white/5 cursor-pointer">
                        <i class="fa-solid fa-blog text-teal-400 text-xl"></i>
                        <div>
                          <div class="text-gray-300">Blogs</div>
                          <div class="text-sm text-gray-400">
                            Insights, updates, and industry trends
                          </div>
                        </div>
                      </a>

                      <!-- Client Handbook -->
                      <a href="<?php echo get_site_url(); ?>/client-handbook/"
                        class="flex items-center gap-4 p-3 rounded-lg hover:bg-white/5 cursor-pointer">
                        <i class="fa-solid fa-book text-teal-400 text-xl"></i>
                        <div>
                          <div class="text-gray-300">Client Handbook</div>
                          <div class="text-sm text-gray-400">
                            Guidelines to help you work with us
                          </div>
                        </div>
                      </a>

                      <!-- Career -->
                      <a href="<?php echo get_site_url(); ?>/careers/"
                        class="flex items-center gap-4 p-3 rounded-lg hover:bg-white/5 cursor-pointer">
                        <i class="fa-solid fa-briefcase text-teal-400 text-xl"></i>
                        <div>
                          <div class="text-gray-300 flex items-center gap-2">
                            Career
                            <span class="text-xs bg-teal-500 text-white px-2 py-0.5 rounded-full">
                              Hiring!
                            </span>
                          </div>
                          <div class="text-sm text-gray-400">
                            Join our growing, passionate team
                          </div>
                        </div>
                      </a>

                      <a href="<?php echo get_site_url(); ?>/hire-dedicated-developers/"
                        class="flex items-center gap-4 p-3 rounded-lg hover:bg-white/5 cursor-pointer">
                        <i class="fa-solid fa-handshake text-teal-400 text-xl"></i>
                        <div>
                          <div class="text-gray-300">Hire Dedicated Developers</div>
                          <div class="text-sm text-gray-400">
                            Build your ideal dev team with our experts
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                  <div class="bg-slate-900 px-6 py-6 flex justify-between items-center border-t border-teal-500/10">
                    <!-- Left Text -->
                    <div>
                      <h2 class="text-xl font-semibold text-white">
                        Your Vision. Our Services.
                      </h2>
                      <p class="text-gray-400 mt-1">Let’s Make It Happen.</p>
                    </div>

                    <!-- CTA Button -->
                    <a href="https://equitysofttechnologiespvtltd.zohobookings.in/#/pm" target="_blank"
                      class="bg-teal-500 text-slate-900 font-semibold px-5 py-3 rounded-xl shadow-md hover:bg-teal-400 transition">
                      Book a meeting
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <a href="<?php echo get_site_url(); ?>/our-portfolio/"
              class="px-3 py-2 text-gray-300 hover:text-teal-400 transition cursor-pointer">Our Portfolio</a>

          </div>
          <!-- Contact Us button (desktop) -->
          <div class="hidden lg:flex items-center gap-4">
            <a href="<?php echo get_site_url(); ?>/contact-us/">
              <button
                class="px-6 py-2.5 bg-gradient-to-r from-teal-500 to-blue-500 rounded-lg text-white font-medium hover:shadow-lg hover:shadow-teal-500/20 transition">
                Contact Us
              </button>
            </a>
          </div>
          <!-- Mobile Menu Button - Hamburger/Close toggle -->
          <button id="mobileMenuBtn" class="lg:hidden text-white hover:text-teal-400 transition"
            aria-label="Toggle menu">
            <i id="hamburgerIcon" class="fa-solid fa-bars text-2xl"></i>
            <i id="closeIcon" class="fa-solid fa-xmark text-2xl hidden"></i>
          </button>
        </div>
      </nav>
      <!-- Mobile Navigation Menu -->
      <div id="mobileMenu"
        class="lg:hidden hidden overflow-hidden bg-slate-900 backdrop-blur-xl border-t border-teal-500/20">
        <div class="p-4 space-y-4">
          <!-- Mobile Accordion Menu -->
          <!-- Solutions -->
          <div class="border-b border-white/10 pb-3">
            <div class="mobile-accordion-header flex items-center justify-between py-2">
              <span class="text-gray-300 font-medium">Solutions</span>
              <i class="fa-solid fa-chevron-down text-teal-400 transition-transform mobile-accordion-icon"></i>
            </div>
            <div class="mobile-accordion-content hidden pt-2 pl-4">
              <!-- On-Demand Solutions Accordion -->
              <div class="border-t border-white/10 mt-2">
                <div class="nested-accordion-header flex items-center justify-between py-2">
                  <span class="text-gray-300">
                    <i class="fa-solid fa-truck-fast mr-2"></i> On-Demand
                    Solutions
                  </span>
                  <i class="fa-solid fa-chevron-down text-teal-400 transition-transform nested-accordion-icon"></i>
                </div>
                <div class="nested-accordion-content hidden pl-4 py-2 space-y-2">
                  <a href="<?php
                  if (get_current_blog_id() == 2) {
                    echo site_url('/on-demand-app-development/');
                  } else {
                    echo site_url('/on-demand-solutions/');
                  } ?>">
                    <div class="px-2 py-1 flex items-center border-b border-white/10">
                      <i class="fa-solid fa-up-right-from-square heart-pulse text-teal-400 mr-2"></i>
                      <span class="text-gray-300">On Demand Solutions</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/fitness-app-development/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-heart-pulse text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Healthcare</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-utensils text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Food Delivery App</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-basket-shopping text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Grocery Delivery App</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-pills text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Medicine Delivery App</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-box text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Multi Delivery App</span>
                    </div>
                  </a>
                </div>
              </div>

              <!-- Health & Fitness Solutions Accordion -->
              <div class="border-t border-white/10 mt-2">
                <div class="nested-accordion-header flex items-center justify-between py-2">
                  <span class="text-gray-300">
                    <i class="fa-solid fa-heart-pulse mr-2"></i> Healthcare
                  </span>
                  <i class="fa-solid fa-chevron-down text-teal-400 transition-transform nested-accordion-icon"></i>
                </div>
                <div class="nested-accordion-content hidden pl-4 py-2 space-y-2">

                  <a href="<?php echo get_site_url(); ?>/fitness-app-development/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-dumbbell text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Fitness & Wellness</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-spa text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Yoga, Pilates & Mindfulness Studios</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-basket-shopping text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Nutrition & Healthy Lifestyle Brands</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-pills text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Private Health & Wellness Clinics</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-heart-pulse text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Online Fitness & Wellness Platform</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-apple-whole text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Wellness Product Brands & eCommerce</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-brain text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Mental Health & Emotional Wellness</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-briefcase-medical text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Corporate Wellness Solutions</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-dna text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Personalised Wellness & Biohacking</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-person-cane text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Senior Wellness & Active Ageing</span>
                    </div>
                  </a>

                  <a href="<?php echo get_site_url(); ?>/contact-us/">
                    <div class="px-2 py-1 flex items-center">
                      <i class="fa-solid fa-paw text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Pet Wellness</span>
                    </div>
                  </a>

                </div>
              </div>


              <!-- Custom Solutions Accordion -->
              <div class="border-t border-white/10 mt-2">
                <div class="nested-accordion-header flex items-center justify-between py-2">
                  <span class="text-gray-300">
                    <i class="fa-solid fa-gear mr-2"></i> Custom Solutions
                  </span>
                  <i class="fa-solid fa-chevron-down text-teal-400 transition-transform nested-accordion-icon"></i>
                </div>
                <div class="nested-accordion-content hidden pl-4 py-2 space-y-2">
                  <a href="<?php echo get_site_url(); ?>/contact-us">
                    <div class="px-2 py-1">
                      <i class="fa-solid fa-mobile-screen text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Custom Mobile App</span>
                    </div>
                  </a>
                  <a href="<?php echo get_site_url(); ?>/contact-us">
                    <div class="px-2 py-1">
                      <i class="fa-solid fa-globe text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Custom Web App</span>
                    </div>
                  </a>
                  <a href="<?php echo get_site_url(); ?>/contact-us">
                    <div class="px-2 py-1">
                      <i class="fa-solid fa-cart-shopping text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Custom E-commerce</span>
                    </div>
                  </a>
                  <a href="<?php echo get_site_url(); ?>/contact-us">
                    <div class="px-2 py-1">
                      <i class="fa-solid fa-building text-teal-400 mr-2"></i>
                      <span class="text-gray-300">Enterprise Solutions</span>
                    </div>
                  </a>
                  <a href="<?php echo get_site_url(); ?>/contact-us">
                    <div class="px-2 py-1">
                      <i class="fa-solid fa-robot text-teal-400 mr-2"></i>
                      <span class="text-gray-300">AI Applications</span>
                  </a>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Services -->
        <!-- Services Mobile Menu -->
        <div class="border-b border-white/10 pb-3">
          <div class="mobile-accordion-header flex items-center justify-between py-2">
            <span class="text-gray-300 font-medium">Services</span>
            <i class="fa-solid fa-chevron-down text-teal-400 transition-transform mobile-accordion-icon"></i>
          </div>
          <div class="mobile-accordion-content hidden pt-2 pl-4">
            <!-- Nested Accordions -->

            <!-- Mobile App Development Accordion -->
            <div class="border-t border-white/10 mt-2">
              <div class="nested-accordion-header flex items-center justify-between py-2">
                <span class="text-gray-300">
                  <i class="fa-solid fa-mobile-screen mr-2"></i> Mobile App
                  Development
                </span>
                <i class="fa-solid fa-chevron-down text-teal-400 transition-transform nested-accordion-icon"></i>
              </div>
              <div class="nested-accordion-content hidden pl-4 py-2 space-y-2">
                <a href="<?php echo get_site_url(); ?>/services/mobile-app-development/">
                  <div class="px-2 py-1 flex items-center border-b border-white/10">
                    <i class="fa-solid fa-up-right-from-square heart-pulse text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Mobile App Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/flutter-app-development/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-brands fa-flutter text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Flutter Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/ios-app-development/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-brands fa-apple text-teal-400 mr-2"></i>
                    <span class="text-gray-300">iOS Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/android-app-development/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-brands fa-android text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Android Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/blogs/best-mobile-app-frameworks-2025-guide/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-solid fa-mobile-screen text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Cross-Platform Apps</span>
                  </div>
                </a>
              </div>
            </div>

            <!-- Web Development Accordion -->
            <div class="border-t border-white/10">
              <div class="nested-accordion-header flex items-center justify-between py-2">
                <span class="text-gray-300">
                  <i class="fa-solid fa-globe mr-2"></i> Web Development
                </span>
                <i class="fa-solid fa-chevron-down text-teal-400 transition-transform nested-accordion-icon"></i>
              </div>
              <div class="nested-accordion-content hidden pl-4 py-2 space-y-2">
                <a href="<?php echo get_site_url(); ?>/services/web-development-services/">
                  <div class="px-2 py-1 flex items-center border-b border-white/10">
                    <i class="fa-solid fa-up-right-from-square heart-pulse text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Web Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/web-app-development/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-brands fa-react text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Web App Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/wordpress-development/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-brands fa-node-js text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Wordpress Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/cms-development/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-solid fa-code text-teal-400 mr-2"></i>
                    <span class="text-gray-300">CMS Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/blogs/how-web-development-can-help-you-get-more-customers/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-solid fa-code text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Custom Web Application Development</span>
                  </div>
                </a>
              </div>
            </div>

            <!-- UI/UX Design Accordion -->
            <div class="border-t border-white/10">
              <div class="nested-accordion-header flex items-center justify-between py-2">
                <span class="text-gray-300">
                  <i class="fa-solid fa-palette mr-2"></i> UI/UX Design
                </span>
                <i class="fa-solid fa-chevron-down text-teal-400 transition-transform nested-accordion-icon"></i>
              </div>
              <div class="nested-accordion-content hidden pl-4 py-2 space-y-2">
                <a href="<?php echo get_site_url(); ?>/services/ui-ux-design-services/">
                  <div class="px-2 py-1 flex items-center border-b border-white/10">
                    <i class="fa-solid fa-up-right-from-square heart-pulse text-teal-400 mr-2"></i>
                    <span class="text-gray-300">UI/UX Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/website-redesign/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-solid fa-pen-to-square text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Website Redesign</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/responsive-web-design/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-solid fa-users text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Responsive Web Design</span>
                  </div>
                </a>
              </div>
            </div>



            <!-- AI Development Accordion -->
            <div class="border-t border-white/10">
              <div class="nested-accordion-header flex items-center justify-between py-2">
                <span class="text-gray-300">
                  <i class="fa-solid fa-robot mr-2"></i> AI Development
                </span>
                <i class="fa-solid fa-chevron-down text-teal-400 transition-transform nested-accordion-icon"></i>
              </div>
              <div class="nested-accordion-content hidden pl-4 py-2 space-y-2">
                <a href="<?php echo get_site_url(); ?>/services/ai-development-services/">
                  <div class="px-2 py-1 flex items-center border-b border-white/10">
                    <i class="fa-solid fa-up-right-from-square heart-pulse text-teal-400 mr-2"></i>
                    <span class="text-gray-300">AI Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/contact-us/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-solid fa-plug text-teal-400 mr-2"></i>
                    <span class="text-gray-300">AI Integrations</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/ai-agent-development-services/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-solid fa-robot text-teal-400 mr-2"></i>
                    <span class="text-gray-300">AI Agent Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/ai-technology-consulting/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-solid fa-lightbulb text-teal-400 mr-2"></i>
                    <span class="text-gray-300">AI Technology Consulting</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/ai-chatbot-services/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-solid fa-comments text-teal-400 mr-2"></i>
                    <span class="text-gray-300">AI Chatbot</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/generative-ai-development/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-solid fa-brain text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Generative AI Development</span>
                  </div>
                </a>
              </div>
            </div>

            <!-- E-Commerce Development Accordion -->
            <div class="border-t border-white/10">
              <div class="nested-accordion-header flex items-center justify-between py-2">
                <span class="text-gray-300">
                  <i class="fa-solid fa-cart-shopping mr-2"></i> E-Commerce
                  Development
                </span>
                <i class="fa-solid fa-chevron-down text-teal-400 transition-transform nested-accordion-icon"></i>
              </div>
              <div class="nested-accordion-content hidden pl-4 py-2 space-y-2">
                <a href="<?php echo get_site_url(); ?>/services/ecommerce-web-development/">
                  <div class="px-2 py-1 flex items-center border-b border-white/10">
                    <i class="fa-solid fa-up-right-from-square heart-pulse text-teal-400 mr-2"></i>
                    <span class="text-gray-300">E-Commerce Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/wordpress-development/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-brands fa-wordpress text-teal-400 mr-2"></i>
                    <span class="text-gray-300">WooCommerce Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/shopify-development/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-brands fa-shopify text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Shopify Development</span>
                  </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/magento-development/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-brands fa-magento text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Magento Development</span>
                  </div>
                </a>
                <a
                  href="<?php echo get_site_url(); ?>/blogs/how-to-choose-the-right-ecommerce-platform-for-your-business-goals/">
                  <div class="px-2 py-1 flex items-center">
                    <i class="fa-solid fa-cart-shopping text-teal-400 mr-2"></i>
                    <span class="text-gray-300">Custom E-Commerce Solutions</span>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Company -->
        <div class="border-b border-white/10 pb-3">
          <div class="mobile-accordion-header flex items-center justify-between py-2">
            <span class="text-gray-300 font-medium">Company</span>
            <i class="fa-solid fa-chevron-down text-teal-400 transition-transform mobile-accordion-icon"></i>
          </div>
          <div class="mobile-accordion-content hidden pt-2 pl-4 space-y-2">
            <a href="<?php echo get_site_url(); ?>/about/">
              <div class="px-2 py-1 flex items-center">
                <i class="fa-solid fa-circle-info text-teal-400 mr-2"></i>
                <span class="text-gray-300">About Us</span>
              </div>
            </a>
            <a href="<?php echo get_site_url(); ?>/blogs/">
              <div class="px-2 py-1 flex items-center">
                <i class="fa-solid fa-blog text-teal-400 mr-2"></i>
                <span class="text-gray-300">Blogs</span>
              </div>
            </a>
            <a href="<?php echo get_site_url(); ?>/client-handbook/">
              <div class="px-2 py-1 flex items-center">
                <i class="fa-solid fa-book text-teal-400 mr-2"></i>
                <span class="text-gray-300">Client Handbook</span>
              </div>
            </a>
            <a href="<?php echo get_site_url(); ?>/careers/">
              <div class="px-2 py-1 flex items-center gap-2">
                <i class="fa-solid fa-briefcase text-teal-400"></i>
                <span class="text-gray-300">Career</span>
                <span class="text-xs bg-teal-500 text-white px-2 py-0.5 rounded-full">
                  Hiring!
                </span>
              </div>
            </a>
            <a href="<?php echo get_site_url(); ?>/hire-dedicated-developers/">
              <div class="px-2 py-1 flex items-center">
                <i class="fa-solid fa-handshake text-teal-400 mr-2"></i>
                <span class="text-gray-300">Hire Dedicated Developers</span>
              </div>
            </a>
          </div>
        </div>

        <div class="py-2">
          <a href="<?php echo get_site_url(); ?>/our-portfolio/" class="px-2 py-1 text-gray-300">Our Portfolio</a>
        </div>

        <div class="py-2">
          <a href="<?php echo get_site_url(); ?>/services/ai-development-services/" class="px-2 py-1 text-gray-300">AI
            Development</a>
        </div>

        <div class="pt-4">
          <a href="<?php echo get_site_url(); ?>/contact-us/">
            <button class="w-full py-2.5 bg-gradient-to-r from-teal-500 to-blue-500 rounded-lg text-white font-medium">
              Contact Us
            </button>
          </a>
        </div>

        <div class="pt-4">
          <a href="<?php echo get_site_url(); ?>/mvp-development-services/">
            <span
              class="relative inline-block px-4 py-2 text-gray-300 hover:text-emerald-400 cursor-pointer transition rounded-xl border border-transparent animate-border"
              style="
                background: linear-gradient(#0f172a, #0f172a) padding-box,
                  conic-gradient(
                      from var(--border-angle),
                      #3341557a 80%,
                      #10b981 86%,
                      #6ee7b7 90%,
                      #10b981 94%,
                      #3341557a
                    )
                    border-box;
              ">
              Launch MVP
            </span>
          </a>
        </div>
      </div>
  </div>
  <script>
    // Header code started

    /* Mobile menu toggle */
    const mobileMenuBtn = document.getElementById("mobileMenuBtn");
    const mobileMenu = document.getElementById("mobileMenu");
    const hamburgerIcon = document.getElementById("hamburgerIcon");
    const closeIcon = document.getElementById("closeIcon");

    mobileMenuBtn.addEventListener("click", function () {
      /* Toggle mobile menu visibility */
      mobileMenu.classList.toggle("hidden");

      /* Toggle between hamburger and close icons */
      hamburgerIcon.classList.toggle("hidden");
      closeIcon.classList.toggle("hidden");
    });

    /* Mobile accordion functionality */
    const accordionHeaders = document.querySelectorAll(
      ".mobile-accordion-header"
    );
    const nestedAccordionHeaders = document.querySelectorAll(
      ".nested-accordion-header"
    );
    let currentlyOpen = null;
    let currentlyOpenNested = null;

    /* main accordion functionality */
    accordionHeaders.forEach((header) => {
      header.addEventListener("click", function () {
        const content = this.nextElementSibling;
        const icon = this.querySelector(".mobile-accordion-icon");

        /* If clicking the currently open accordion, close it and its nested accordions */
        if (currentlyOpen === content) {
          content.classList.add("hidden");
          icon.style.transform = "rotate(0deg)";
          currentlyOpen = null;
          /* Close any open nested accordions */
          closeAllNestedAccordions();
          return;
        }

        /* Close the currently open accordion if there is one */
        if (currentlyOpen) {
          currentlyOpen.classList.add("hidden");
          currentlyOpen.previousElementSibling.querySelector(
            ".mobile-accordion-icon"
          ).style.transform = "rotate(0deg)";
          /* Close any open nested accordions */
          closeAllNestedAccordions();
        }

        /* Open the clicked accordion */
        content.classList.remove("hidden");
        icon.style.transform = "rotate(180deg)";
        currentlyOpen = content;
      });
    });

    /* Nested accordion functionality */
    nestedAccordionHeaders.forEach((header) => {
      header.addEventListener("click", function (e) {
        e.stopPropagation(); // Prevent triggering parent accordion
        const content = this.nextElementSibling;
        const icon = this.querySelector(".nested-accordion-icon");

        /* If clicking the currently open nested accordion, close it */
        if (currentlyOpenNested === content) {
          content.classList.add("hidden");
          icon.style.transform = "rotate(0deg)";
          currentlyOpenNested = null;
          return;
        }

        /* Close the currently open nested accordion if there is one */
        if (currentlyOpenNested) {
          currentlyOpenNested.classList.add("hidden");
          currentlyOpenNested.previousElementSibling.querySelector(
            ".nested-accordion-icon"
          ).style.transform = "rotate(0deg)";
        }

        /* Open the clicked nested accordion */
        content.classList.remove("hidden");
        icon.style.transform = "rotate(180deg)";
        currentlyOpenNested = content;
      });
    });

    /* Helper function to close all nested accordions */
    function closeAllNestedAccordions() {
      if (currentlyOpenNested) {
        currentlyOpenNested.classList.add("hidden");
        currentlyOpenNested.previousElementSibling.querySelector(
          ".nested-accordion-icon"
        ).style.transform = "rotate(0deg)";
        currentlyOpenNested = null;
      }
    }

    /* Solutions tab switching */
    const solutionTabs = document.querySelectorAll(".solution-tab");
    const ondemandContent = document.getElementById("ondemand-content");
    const customContent = document.getElementById("custom-content");
    const healthContent = document.getElementById("health-content");

    solutionTabs.forEach((tab) => {
      tab.addEventListener("click", () => {
        /* Remove active state from all tabs */
        solutionTabs.forEach((t) => {
          t.classList.remove("bg-teal-500/20", "text-teal-400");
          t.classList.add("text-gray-400");
        });

        /* Add active state to clicked tab */
        tab.classList.add("bg-teal-500/20", "text-teal-400");
        tab.classList.remove("text-gray-400");

        // /* Show/hide content based on tab */
        // if (tab.dataset.tab === "custom") {
        //   ondemandContent.classList.add("hidden");
        //   customContent.classList.remove("hidden");
        // } else {
        //   ondemandContent.classList.remove("hidden");
        //   customContent.classList.add("hidden");
        // }

        /* Hide all content first */
        ondemandContent.classList.add("hidden");
        customContent.classList.add("hidden");
        healthContent.classList.add("hidden");

        /* Show content based on selected tab */
        switch (tab.dataset.tab) {
          case "ondemand":
            ondemandContent.classList.remove("hidden");
            break;
          case "custom":
            customContent.classList.remove("hidden");
            break;
          case "health":
            healthContent.classList.remove("hidden");
            break;
        }
      });
    });

    /* Services tab switching */
    const serviceTabs = document.querySelectorAll(".service-tab");
    const mobileContent = document.getElementById("mobile-content");
    const webContent = document.getElementById("web-content");
    const uiUxContent = document.getElementById("ui-ux-content");
    const aiContent = document.getElementById("ai-content");
    const ecommerceContent = document.getElementById("ecommerce-content");

    serviceTabs.forEach((tab) => {
      tab.addEventListener("click", () => {
        /* Remove active state from all tabs */
        serviceTabs.forEach((t) => {
          t.classList.remove("bg-teal-500/20", "text-teal-400");
          t.classList.add("text-gray-400");
        });

        /* Add active state to clicked tab */
        tab.classList.add("bg-teal-500/20", "text-teal-400");
        tab.classList.remove("text-gray-400");

        /* Hide all content first */
        mobileContent.classList.add("hidden");
        webContent.classList.add("hidden");
        uiUxContent.classList.add("hidden");
        aiContent.classList.add("hidden");
        ecommerceContent.classList.add("hidden");

        /* Show content based on selected tab */
        switch (tab.dataset.tab) {
          case "mobile":
            mobileContent.classList.remove("hidden");
            break;
          case "web":
            webContent.classList.remove("hidden");
            break;
          case "ui-ux":
            uiUxContent.classList.remove("hidden");
            break;
          case "ai":
            aiContent.classList.remove("hidden");
            break;
          case "ecommerce":
            ecommerceContent.classList.remove("hidden");
            break;
        }
      });
    });

    //----------------------------------------------------------------------------------------------------------------------

    /* Mobile Solutions tab switching */
    const mobileSolutionTabs = document.querySelectorAll(".mobile-solution-tab");
    const mobileOndemandContent = document.getElementById(
      "mobile-ondemand-content"
    );
    const mobileCustomContent = document.getElementById("mobile-custom-content");

    mobileSolutionTabs.forEach((tab) => {
      tab.addEventListener("click", () => {
        /* Remove active state from all tabs */
        mobileSolutionTabs.forEach((t) => {
          t.classList.remove("bg-teal-500/10", "text-teal-400");
          t.classList.add("text-gray-400");
        });

        /* Add active state to clicked tab */
        tab.classList.add("bg-teal-500/10", "text-teal-400");
        tab.classList.remove("text-gray-400");

        /* Show/hide content based on tab */
        if (tab.dataset.tab === "custom") {
          mobileOndemandContent.classList.add("hidden");
          mobileCustomContent.classList.remove("hidden");
        } else {
          mobileOndemandContent.classList.remove("hidden");
          mobileCustomContent.classList.add("hidden");
        }
      });
    });
  </script>
  </header>
  <!-- Vertical Floating Flag Button with Matched Favicon & Text Size -->
  <!-- <div class="fixed top-1/2 right-0 z-50 transform -translate-y-1/2">
    <button
      class="group flex flex-col items-center bg-gradient-to-r from-teal-500 to-blue-500 text-white px-3 py-5 rounded-l-2xl shadow-lg hover:scale-105 transition-transform duration-300"
      onclick="window.open('https://equitysofttechnologies.com/gitex-2025/', '_blank')">
      <img src="<?php //echo get_site_url();?>/wp-content/uploads/2025/10/gitex-fav-icon.png" alt="Favicon"
        class="w-6 h-6 mb-2 animate-bounce" />
      <span class="font-bold text-lg leading-[32px] animate-pulse"
        style="writing-mode: vertical-lr; text-align: center;">
        GITEX 2025
      </span>
    </button>
  </div> -->