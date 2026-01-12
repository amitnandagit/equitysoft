<?php
/**
 * Template Name: Launch MVP
 */
get_header();
$site_url = get_site_url();
?>
<div id="main-container" class="min-h-screen bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
  <!-- Hero Section -->
  <section id="hero"
    class="relative min-h-[800px] flex flex-col md:flex-row items-center justify-center px-4 py-12 xl:py-1 overflow-hidden">
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,...')] opacity-10"></div>
    <div class="container mx-auto relative">
      <div class="flex flex-col lg:flex-row items-center gap-12">
        <!-- <div class="lg:w-1/2 space-y-8">
                    <span class="inline-block px-4 py-2 rounded-full bg-teal-500/20 text-teal-300 text-sm font-medium mb-4">
                        🚀 Launch Faster • Build Better
                    </span>
                    <h1 class="text-6xl font-bold text-white leading-tight bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">
                        Launch Your MVP in Just 2 Weeks
                    </h1>
                    <p class="text-xl text-gray-300">
                        From raw idea to clickable prototype — Validate, Test, Impress Investors. Join 200+ successful startups who trusted us with their vision.
                    </p>
                    <div class="flex gap-4">
                        <button class="px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-lg text-white font-semibold hover:opacity-90 transition">
                            Book a Free Call
                        </button>
                        <button class="px-8 py-4 border-2 border-teal-500 rounded-lg text-white font-semibold hover:bg-teal-500/10 transition">
                            See Sample MVPs
                        </button>
                    </div>
                    <div class="flex items-center gap-4 mt-8">
                        <div class="flex -space-x-2">
                            <img src="https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-1.jpg" class="w-8 h-8 rounded-full border-2 border-teal-900">
                            <img src="https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-2.jpg" class="w-8 h-8 rounded-full border-2 border-teal-900">
                            <img src="https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-3.jpg" class="w-8 h-8 rounded-full border-2 border-teal-900">
                        </div>
                        <p class="text-sm text-gray-400">Trusted by 200+ founders</p>
                    </div>
                </div> -->

        <div class="lg:w-1/2 space-y-8">
          <div class="flex items-center gap-3 bg-white/5 rounded-2xl p-2 w-fit">
            <span class="flex items-center gap-2 px-4 py-2 rounded-xl bg-teal-500/20 text-teal-300 text-sm font-medium">
              <i class="fa-solid fa-rocket"></i> Launch Faster
            </span>
            <span class="flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-500/20 text-blue-300 text-sm font-medium">
              <i class="fa-solid fa-clock"></i> 2 Weeks Delivery
            </span>
          </div>

          <h1 class="text-4xl md:text-7xl font-bold leading-tight">
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300">
              Launch Your MVP
            </span>
            <br />
            <span class="text-white">in Just 2 Weeks</span>
          </h1>
          <p class="text-xl text-gray-300 leading-relaxed">
            At Equitysoft Technologies, we help you design, develop, and launch your product with core features that
            matter. Our MVP development services are designed to reduce time-to-market and help you achieve a faster
            path to success.
          </p>
          <div class="flex flex-col sm:flex-row items-center gap-6">
            <a class="w-full" href="https://equitysofttechnologies2.zohobookings.in/#/HR" target="_blank">
              <button
                class="group w-full sm:w-min-content relative px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold hover:shadow-xl hover:shadow-teal-500/20 transition-all duration-300">
                <span class="flex items-center gap-2">
                  Book a Free Call
                  <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </span>
              </button>
            </a>
            <a class="w-full" href="<?php echo $site_url; ?>/our-portfolio/">
              <button
                class="group w-full sm:w-min-content px-8 py-4 border-2 border-teal-500/50 rounded-xl text-white font-semibold hover:bg-teal-500/10 transition-all">
                <span class="flex items-center gap-2">
                  <i class="fa-solid fa-play text-teal-400"></i>
                  Our Portfolio
                </span>
              </button>
            </a>
          </div>

          <div class="flex flex-col sm:flex-row items-center gap-6 pt-4">
            <div class="flex -space-x-3">
              <img src="<?php echo $site_url; ?>/wp-content/uploads/2024/08/image-1.webp"
                class="w-10 h-10 rounded-full border-2 object-cover border-teal-900 avatar-img"  alt="Mr. Darnell Reid" />
              <img src="<?php echo $site_url; ?>/wp-content/uploads/2024/08/SWOP.webp"
                class="w-10 h-10 rounded-full border-2 object-cover border-teal-900 avatar-img" alt="Mr. Albert"/>
              <img src="<?php echo $site_url; ?>/wp-content/uploads/2024/08/CUEILLITE.webp"
                class="w-10 h-10 rounded-full border-2 object-cover border-teal-900 avatar-img" alt="Mr. Chris" />
              <div
                class="w-10 h-10 rounded-full border-2 border-teal-900 bg-teal-500/20 flex items-center justify-center">
                <span class="text-white text-sm">200+</span>
              </div>
            </div>
            <div class="space-y-1 flex flex-col items-center sm:items-start">
              <div class="flex gap-1">
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
                <i class="fa-solid fa-star text-yellow-400"></i>
              </div>
              <p class="text-sm text-gray-400">
                Trusted by 200+ happy clietns worldwide
              </p>
            </div>
          </div>
        </div>

        <div class="lg:w-1/2 relative">
          <div class="absolute -inset-4 bg-teal-500/20 rounded-xl blur-xl"></div>
          <img class="rounded-xl shadow-2xl relative hero-img"
            src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/mvp1.webp"
            alt="modern laptop displaying futuristic UI interface with glowing elements, dark theme, high tech" />
        </div>
      </div>
    </div>
  </section>

  <!-- Stats Section -->
  <section id="stats" class="py-12 px-4 bg-gradient-to-r from-teal-900/50 to-blue-900/50">
    <div class="container mx-auto">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        <div class="text-center">
          <h3 class="text-2xl sm:text-4xl font-bold text-white mb-2">
            680+
          </h3>
          <p class="text-teal-300">Projects Delivered</p>
        </div>
        <div class="text-center">
          <h3 class="text-2xl sm:text-4xl font-bold text-white mb-2">14</h3>
          <p class="text-teal-300">Days Average</p>
        </div>
        <div class="text-center">
          <h3 class="text-2xl sm:text-4xl font-bold text-white mb-2">
            98%
          </h3>
          <p class="text-teal-300">Client Satisfaction</p>
        </div>
        <div class="text-center">
          <h3 class="text-2xl sm:text-4xl font-bold text-white mb-2">
            $2M+
          </h3>
          <p class="text-teal-300">Raised by Clients</p>
        </div>
      </div>
    </div>
  </section>

  <!-- What You Get Section -->
  <section id="benefits" class="py-20 px-4">
    <div class="container mx-auto">
      <h2 class="text-2xl sm:text-4xl font-bold text-center text-white mb-16">
        What You Get in 2 Weeks
      </h2>
      <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <div
          class="bg-white/5 p-8 rounded-xl backdrop-blur-sm border border-teal-500/20 hover:bg-white/10 transition-all group">
          <div class="flex items-center justify-between mb-6">
            <i class="fa-solid fa-rocket text-4xl text-teal-400 group-hover:scale-110 transition-transform"></i>
            <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Core Feature</span>
          </div>
          <h3 class="text-xl font-semibold text-white mb-4">
            Fully Functional MVP
          </h3>
          <p class="text-gray-300 leading-relaxed mb-4">Launch quickly with a robust Minimum Viable Product tailored to
            your idea.</p>
          <ul class="space-y-3 text-gray-300">
            <li class="flex items-center gap-2">
              <i class="fa-solid fa-check text-teal-400"></i>
              <span>Interactive prototype for early feedback</span>
            </li>
            <li class="flex items-center gap-2">
              <i class="fa-solid fa-check text-teal-400"></i>
              <span>Real-time functionality for dynamic performance</span>
            </li>
            <li class="flex items-center gap-2">
              <i class="fa-solid fa-check text-teal-400"></i>
              <span>User flow implementation for seamless navigation</span>
            </li>
          </ul>
        </div>

        <div
          class="bg-white/5 p-8 rounded-xl backdrop-blur-sm border border-teal-500/20 hover:bg-white/10 transition-all group">
          <div class="flex items-center justify-between mb-6">
            <i class="fa-solid fa-palette text-4xl text-teal-400 group-hover:scale-110 transition-transform"></i>
            <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Design</span>
          </div>
          <h3 class="text-xl font-semibold text-white mb-4">
            Custom UI/UX Design (Design)
          </h3>
          <p class="text-gray-300 leading-relaxed mb-4">Deliver an intuitive and engaging user experience with our
            expert design team.</p>
          <ul class="space-y-3 text-gray-300">
            <li class="flex items-center gap-2">
              <i class="fa-solid fa-check text-teal-400"></i>
              <span>Branded interface that reflects your identity</span>
            </li>
            <li class="flex items-center gap-2">
              <i class="fa-solid fa-check text-teal-400"></i>
              <span>User-centric design to boost engagement</span>
            </li>
            <li class="flex items-center gap-2">
              <i class="fa-solid fa-check text-teal-400"></i>
              <span>Responsive layouts for all devices</span>
            </li>
          </ul>
        </div>

        <div
          class="bg-white/5 p-8 rounded-xl backdrop-blur-sm border border-teal-500/20 hover:bg-white/10 transition-all group">
          <div class="flex items-center justify-between mb-6">
            <i
              class="fa-solid fa-presentation-screen text-4xl text-teal-400 group-hover:scale-110 transition-transform"></i>
            <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Investor Ready</span>
          </div>
          <h3 class="text-xl font-semibold text-white mb-4">
            Pitch Package
          </h3>
          <p class="text-gray-300 leading-relaxed mb-4">Get investor-ready with a compelling pitch toolkit built to
            impress.</p>
          <ul class="space-y-3 text-gray-300">
            <li class="flex items-center gap-2">
              <i class="fa-solid fa-check text-teal-400"></i>
              <span>Demo video to showcase your MVP</span>
            </li>
            <li class="flex items-center gap-2">
              <i class="fa-solid fa-check text-teal-400"></i>
              <span>Investor-ready presentation screens</span>
            </li>
            <li class="flex items-center gap-2">
              <i class="fa-solid fa-check text-teal-400"></i>
              <span>Full source code access for development handoff</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="mt-12 p-6 bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-xl border border-teal-500/20">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
          <div class="flex items-center gap-4">
            <i class="fa-solid fa-shield-check text-3xl text-teal-400"></i>
            <div>
              <h4 class="text-lg font-semibold text-white">
                100% Satisfaction Guaranteed
              </h4>
              <p class="text-gray-300">
                Two weeks to market-ready MVP
              </p>
            </div>
          </div>
          <!-- <button
                class="px-6 py-3 bg-gradient-to-r from-teal-500 to-blue-500 rounded-lg text-white font-semibold hover:opacity-90 transition"
              >
                Start Your Project
              </button> -->
        </div>
      </div>
    </div>
  </section>

  <!-- Why MVP First Section -->
  <section id="why-mvp" class="py-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <h2 class="text-2xl sm:text-4xl font-bold text-center text-white mb-5">
        Why MVP First?
      </h2>
      <p class="text-gray-300 text-xl text-center mb-5">
        At Equitysoft Technologies, we help you start smart with a Minimum Viable Product (MVP) a lean version of your
        idea built to validate quickly, gather feedback, and scale with confidence.
      </p>
      <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 items-center">
        <div class="space-y-8 p-8 bg-white/5 rounded-xl border border-teal-500/20">
          <div class="flex items-start gap-6 group hover:bg-white/5 p-4 rounded-lg transition-all">
            <i class="fa-solid fa-shield-check text-teal-400 text-xl"></i>
            <div>
              <h3 class="text-xl font-semibold text-white mb-2">
                Reduce Risk
              </h3>
              <p class="text-gray-300">
                Jumping straight into full-scale development can burn time and money. MVP development helps you test
                core functionality, identify challenges early, and avoid investing in features users may not need.
              </p>
            </div>
          </div>
          <div class="flex items-start gap-6 group hover:bg-white/5 p-4 rounded-lg transition-all">
            <i class="fa-solid fa-comments text-teal-400 text-xl"></i>
            <div>
              <h3 class="text-xl font-semibold text-white mb-2">
                Get Real Feedback
              </h3>
              <p class="text-gray-300">
                Your assumptions only go so far. With a Minimum Viable Product, you can launch quickly, gather feedback
                from real users, and refine your solution based on actual usage data, not guesswork.
              </p>
            </div>
          </div>
          <div class="flex items-start gap-6 group hover:bg-white/5 p-4 rounded-lg transition-all">
            <i class="fa-solid fa-chart-line text-teal-400 text-xl"></i>
            <div>
              <h3 class="text-xl font-semibold text-white mb-2">
                Build Investor Confidence
              </h3>
              <p class="text-gray-300">
                An MVP isn’t just a prototype it’s proof that you’re serious. Investors are far more likely to fund a
                product that’s already functional, tested, and aligned with user needs.
              </p>
            </div>
          </div>
        </div>
        <div class="relative">
          <div class="absolute -inset-4 bg-gradient-to-r from-teal-500/20 to-blue-500/20 rounded-xl blur-xl"></div>
          <div class="bg-gradient-to-r from-slate-800 to-slate-900 p-8 rounded-xl border border-teal-500/20 relative">
            <h3 class="text-xl sm:text-2xl font-bold text-center text-white mb-8">
              Traditional vs MVP Approach
            </h3>
            <div class="flex flex-col sm:flex-row justify-between items-stretch">
              <div class="p-6 opacity-50 flex-1">
                <div class="mb-6">
                  <i class="fa-solid fa-hourglass text-3xl text-red-400"></i>
                  <h4 class="text-red-400 font-bold mt-4">Traditional</h4>
                </div>
                <div class="space-y-4">
                  <div>
                    <p class="text-3xl font-bold text-white">6 months</p>
                    <p class="text-sm text-gray-400">Development Time</p>
                  </div>
                  <div>
                    <p class="text-3xl font-bold text-white">$50K</p>
                    <p class="text-sm text-gray-400">Investment</p>
                  </div>
                  <div>
                    <p class="text-3xl font-bold text-white">0</p>
                    <p class="text-sm text-gray-400">User Feedback</p>
                  </div>
                </div>
              </div>
              <div class="w-px bg-gradient-to-b from-transparent via-teal-500/20 to-transparent"></div>
              <div class="p-6 flex-1 relative">
                <div class="absolute -inset-2 bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-lg"></div>
                <div class="relative">
                  <div class="mb-6">
                    <i class="fa-solid fa-rocket text-3xl text-teal-400"></i>
                    <h4 class="text-teal-400 font-bold mt-4">MVP First</h4>
                  </div>
                  <div class="space-y-4">
                    <div>
                      <p class="text-3xl font-bold text-white">2 weeks</p>
                      <p class="text-sm text-gray-400">Development Time</p>
                    </div>
                    <div>
                      <p class="text-3xl font-bold text-white">$15K</p>
                      <p class="text-sm text-gray-400">Investment</p>
                    </div>
                    <div>
                      <p class="text-3xl font-bold text-white">20+</p>
                      <p class="text-sm text-gray-400">User Feedback</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Timeline Section -->
  <section id="timeline" class="py-20 px-4">
    <div class="container mx-auto">
      <h2 class="text-2xl sm:text-4xl font-bold text-center text-white mb-16">
        Our Proven Process
      </h2>
      <div class="relative overflow-x-auto select-none scroll-horizontal scroll-smooth pb-8" id="timeline-container">
        <div class="min-w-[1200px] relative">
          <!-- Timeline Line -->

          <!-- Timeline Dots and Topics -->
          <div class="relative h-16">
            <!-- Day 1-2 Topics -->
            <div class="absolute left-[7rem] -translate-x-1/2">
              <div class="flex gap-2 items-center mt-2">
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Project Scope</span>
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Tech Stack</span>
              </div>
              <div
                class="w-4 h-4 bg-teal-400 rounded-full border-4 border-teal-900 relative -bottom-[10px] left-1/2 -translate-x-1/2">
              </div>
            </div>

            <!-- Day 3-5 Topics -->
            <div class="absolute left-[29%] -translate-x-1/2">
              <div class="flex gap-2 items-center mt-2">
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">User Flows</span>
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Wireframes</span>
              </div>
              <div
                class="w-4 h-4 bg-blue-400 rounded-full border-4 border-teal-900 relative -bottom-[10px] left-1/2 -translate-x-1/2">
              </div>
            </div>

            <!-- Day 6-10 Topics -->
            <div class="absolute left-[50%] -translate-x-1/2">
              <div class="flex gap-2 items-center mt-2">
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">MVP Build</span>
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Features</span>
              </div>
              <div
                class="w-4 h-4 bg-teal-400 rounded-full border-4 border-teal-900 relative -bottom-[10px] left-1/2 -translate-x-1/2">
              </div>
            </div>

            <!-- Day 11-13 Topics -->
            <div class="absolute left-[71%] -translate-x-1/2">
              <div class="flex gap-2 items-center mt-2">
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Testing</span>
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Revisions</span>
              </div>
              <div
                class="w-4 h-4 bg-blue-400 rounded-full border-4 border-teal-900 relative -bottom-[10px] left-1/2 -translate-x-1/2">
              </div>
            </div>

            <!-- Day 14 Topics -->
            <div class="absolute left-[93%] -translate-x-1/2">
              <div class="flex gap-2 items-center mt-2">
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Launch</span>
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Demo</span>
              </div>
              <div
                class="w-4 h-4 bg-teal-400 rounded-full border-4 border-teal-900 relative -bottom-[10px] left-1/2 -translate-x-1/2">
              </div>
            </div>
            <div
              class="relative left-0 w-full h-1 bg-gradient-to-r from-teal-500/20 via-blue-500/20 to-teal-500/20 top-[3rem]">
            </div>
          </div>

          <!-- Timeline Cards -->
          <div class="flex justify-between gap-4 items-start relative mt-4">
            <!-- Day 1-2 -->
            <div class="min-w-[20%] h-full relative">
              <div
                class="p-6 bg-white/5 rounded-xl min-h-[11rem] border border-teal-500/20 hover:bg-white/10 transition group">
                <div class="flex items-center gap-4 mb-4">
                  <i class="fa-solid fa-lightbulb text-2xl text-teal-400"></i>
                  <div>
                    <h3 class="text-lg font-semibold text-white text-nowrap">
                      Strategy & Scoping
                    </h3>
                    <p class="text-teal-400 text-sm">Day 1-2</p>
                  </div>
                </div>
                <p class="text-gray-300 text-sm">
                  We align with your vision, define goals, and finalize the MVP scope. This stage lays the foundation
                  for a lean and effective build.
                </p>
              </div>
            </div>

            <!-- Day 3-5 -->
            <div class="min-w-[20%] h-full relative">
              <div
                class="p-6 bg-white/5 rounded-xl min-h-[11rem] border border-teal-500/20 hover:bg-white/10 transition group">
                <div class="flex items-center gap-4 mb-4">
                  <i class="fa-solid fa-pen-ruler text-2xl text-teal-400"></i>
                  <div>
                    <h3 class="text-lg font-semibold text-white text-nowrap">
                      UX Wireframes
                    </h3>
                    <p class="text-teal-400 text-sm">Day 3-5</p>
                  </div>
                </div>
                <p class="text-gray-300 text-sm">
                  Our design team crafts simple, clear wireframes to map the user journey. These early visuals help
                  gather feedback before development begins.
                </p>
              </div>
            </div>

            <!-- Day 6-10 -->
            <div class="min-w-[20%] h-full relative">
              <div
                class="p-6 bg-white/5 rounded-xl min-h-[11rem] border border-teal-500/20 hover:bg-white/10 transition group">
                <div class="flex items-center gap-4 mb-4">
                  <i class="fa-solid fa-code text-2xl text-teal-400"></i>
                  <div>
                    <h3 class="text-lg font-semibold text-white text-nowrap">
                      Build Time
                    </h3>
                    <p class="text-teal-400 text-sm">Day 6-10</p>
                  </div>
                </div>
                <p class="text-gray-300 text-sm">
                  We develop the core features of your MVP just what’s needed to deliver value, validate your concept,
                  and launch faster.
                </p>
              </div>
            </div>

            <!-- Day 11-13 -->
            <div class="min-w-[20%] h-full relative">
              <div
                class="p-6 bg-white/5 rounded-xl min-h-[11rem] border border-teal-500/20 hover:bg-white/10 transition group">
                <div class="flex items-center gap-4 mb-4">
                  <i class="fa-solid fa-magnifying-glass-chart text-2xl text-teal-400"></i>
                  <div>
                    <h3 class="text-lg font-semibold text-white text-nowrap">
                      QA + Revisions
                    </h3>
                    <p class="text-teal-400 text-sm">Day 11-13</p>
                  </div>
                </div>
                <p class="text-gray-300 text-sm">
                  We test the MVP thoroughly for performance, usability, and bugs. Final tweaks are made based on
                  internal review and your feedback.
                </p>
              </div>
            </div>

            <!-- Day 14 -->
            <div class="min-w-[20%] h-full relative">
              <div
                class="p-6 bg-white/5 rounded-xl min-h-[11rem] border border-teal-500/20 hover:bg-white/10 transition group">
                <div class="flex items-center gap-4 mb-4">
                  <i class="fa-solid fa-rocket text-2xl text-teal-400"></i>
                  <div>
                    <h3 class="text-lg font-semibold text-white text-nowrap">
                      Final Build + Demo
                    </h3>
                    <p class="text-teal-400 text-sm">Day 14</p>
                  </div>
                </div>
                <p class="text-gray-300 text-sm">
                  You receive the completed Minimum Viable Product, ready to launch or pitch including a professional
                  demo video to showcase it to investors or users.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- What's Included Section -->
  <section id="package" class="py-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <h2 class="text-2xl sm:text-4xl font-bold text-center text-white mb-3">
        What’s Included in the MVP Development Package
      </h2>
      <p class="text-gray-300 text-xl text-center mb-5">
        At Equitysoft Technologies, we offer a complete, productized service to turn your vision into a functional,
        launch-ready Minimum Viable Product (MVP). Here’s what you’ll get in our fast-track MVP development package:
      </p>
      <div class="swiper included-swiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div
              class="w-full bg-white/5 p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group">
              <div class="flex items-center justify-between mb-6">
                <i class="fa-solid fa-desktop text-4xl text-teal-400 group-hover:scale-110 transition-transform"></i>
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Essential</span>
              </div>
              <h3 class="text-xl font-semibold text-white mb-4">
                Landing Page
              </h3>
              <p class="text-gray-300 mb-6">We design a high-conversion landing page tailored for marketing campaigns,
                user acquisition, or investor outreach. It’s the perfect place to showcase your MVP’s value proposition
                and drive early traction.</p>
              <div class="h-px bg-gradient-to-r from-transparent via-teal-500/20 to-transparent mb-6"></div>
              <!-- <ul class="space-y-3">
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>Responsive Design</span>
                </li>
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>SEO Optimization</span>
                </li>
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>Analytics Integration</span>
                </li>
              </ul> -->
            </div>
          </div>

          <div class="swiper-slide">
            <div
              class="w-full bg-white/5 p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group">
              <div class="flex items-center justify-between mb-6">
                <i class="fa-solid fa-palette text-4xl text-teal-400 group-hover:scale-110 transition-transform"></i>
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Branding</span>
              </div>
              <h3 class="text-xl font-semibold text-white mb-4">
                Logo & Color Scheme
              </h3>
              <p class="text-gray-300 mb-6">
                Build instant recognition with a clean, professional logo and brand-specific color palette. This basic
                branding package ensures your Minimum Viable Product looks polished and consistent across platforms.
              </p>
              <div class="h-px bg-gradient-to-r from-transparent via-teal-500/20 to-transparent mb-6"></div>
              <!-- <ul class="space-y-3">
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>Logo Design</span>
                </li>
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>Color Scheme</span>
                </li>
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>Brand Guidelines</span>
                </li>
              </ul> -->
            </div>
          </div>

          <div class="swiper-slide">
            <div
              class="w-full bg-white/5 p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group">
              <div class="flex items-center justify-between mb-6">
                <i
                  class="fa-solid fa-mobile-screen text-4xl text-teal-400 group-hover:scale-110 transition-transform"></i>
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Core</span>
              </div>
              <h3 class="text-xl font-semibold text-white mb-4">
                MVP Screens (Mobile or Web)
              </h3>
              <p class="text-gray-300 mb-6">
                Get fully designed and functional user interface screens for either mobile or web platforms. These
                screens focus on your core features, delivering a smooth experience for user testing and validation.
              </p>
              <div class="h-px bg-gradient-to-r from-transparent via-teal-500/20 to-transparent mb-6"></div>
              <!-- <ul class="space-y-3">
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>UI Design</span>
                </li>
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>Interactive Prototype</span>
                </li>
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>User Flow</span>
                </li>
              </ul> -->
            </div>
          </div>

          <div class="swiper-slide">
            <div
              class="w-full bg-white/5 p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group">
              <div class="flex items-center justify-between mb-6">
                <i class="fa-solid fa-gauge text-4xl text-teal-400 group-hover:scale-110 transition-transform"></i>
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Backend</span>
              </div>
              <h3 class="text-xl font-semibold text-white mb-4">
                Admin Panel (if required)
              </h3>
              <p class="text-gray-300 mb-6">Need backend control? We’ll include a secure, user-friendly admin panel to
                manage your MVP’s data, content, and performance perfect for startup founders and non-technical users.
              </p>
              <div class="h-px bg-gradient-to-r from-transparent via-teal-500/20 to-transparent mb-6"></div>
              <!-- <ul class="space-y-3">
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>User Management</span>
                </li>
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>Analytics Dashboard</span>
                </li>
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>Content Management</span>
                </li>
              </ul> -->
            </div>
          </div>

          <div class="swiper-slide">
            <div
              class="w-full bg-white/5 p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group">
              <div class="flex items-center justify-between mb-6">
                <i class="fa-solid fa-cloud text-4xl text-teal-400 group-hover:scale-110 transition-transform"></i>
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Infrastructure</span>
              </div>
              <h3 class="text-xl font-semibold text-white mb-4">
                Hosting & Deployment
              </h3>
              <p class="text-gray-300 mb-6">We handle basic cloud hosting and deployment, ensuring your Minimum Viable
                Product is accessible, fast, and secure. You’ll be launch-ready without needing your own infrastructure.
              </p>
              <div class="h-px bg-gradient-to-r from-transparent via-teal-500/20 to-transparent mb-6"></div>
              <!-- <ul class="space-y-3">
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>Cloud Hosting</span>
                </li>
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>SSL Security</span>
                </li>
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>Domain Setup</span>
                </li>
              </ul> -->
            </div>
          </div>

          <div class="swiper-slide">
            <div
              class="w-full bg-white/5 p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group">
              <div class="flex items-center justify-between mb-6">
                <i class="fa-solid fa-comments text-4xl text-teal-400 group-hover:scale-110 transition-transform"></i>
                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Infrastructure</span>
              </div>
              <h3 class="text-xl font-semibold text-white mb-4">
                Feedback & Revision Round
              </h3>
              <p class="text-gray-300 mb-6">One full round of feedback and revisions is included to fine-tune your MVP
                based on your insights or user reactions, ensuring it meets expectations and aligns with real-world
                usage.</p>
              <div class="h-px bg-gradient-to-r from-transparent via-teal-500/20 to-transparent mb-6"></div>
              <!-- <ul class="space-y-3">
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>Cloud Hosting</span>
                </li>
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>SSL Security</span>
                </li>
                <li class="flex items-center gap-3 text-gray-300">
                  <i class="fa-solid fa-check text-teal-400"></i>
                  <span>Domain Setup</span>
                </li>
              </ul> -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Target Audience Section -->
  <section id="audience" class="py-20 px-4">
    <div class="container mx-auto">
      <h2 class="text-2xl sm:text-4xl font-bold text-center text-white mb-3">
        Who This Is For
      </h2>
      <p class="text-gray-300 text-xl text-center mb-5">
        Our expert MVP development services are tailored for bold thinkers and agile teams ready to validate, launch,
        and grow faster with less risk. If you're looking to build a powerful Minimum Viable Product, this is built
        for you:
      </p>
      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8">
        <div class="bg-white/5 p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group">
          <div class="flex flex-col items-center">
            <div
              class="w-24 h-24 mb-6 rounded-full bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
              <i class="fa-solid fa-user-tie text-3xl text-teal-400"></i>
            </div>
            <h3 class="text-xl font-semibold text-white mb-3">
              First-time Founders
            </h3>
            <p class="text-gray-300 text-sm text-center">
              Have a great idea but unsure where to start? We help you turn your concept into a working Minimum Viable
              Product without the technical stress so you can focus on vision and growth.
            </p>
            <div class="mt-6 flex gap-2 flex-wrap justify-center">
              <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">MVP Development</span>
              <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Tech Support</span>
            </div>
          </div>
        </div>

        <div class="bg-white/5 p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group">
          <div class="flex flex-col items-center">
            <div
              class="w-24 h-24 mb-6 rounded-full bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
              <i class="fa-solid fa-users-gear text-3xl text-teal-400"></i>
            </div>
            <h3 class="text-xl font-semibold text-white mb-3">
              Startup Teams
            </h3>
            <p class="text-gray-300 text-sm text-center">
              Need a working proof of concept fast? Our streamlined MVP development process gets your core features
              built and live ideal for user testing, soft launches, or beta programs.
            </p>
            <div class="mt-6 flex gap-2 flex-wrap justify-center">
              <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Quick Launch</span>
              <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Team Collaboration</span>
            </div>
          </div>
        </div>

        <div class="bg-white/5 p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group">
          <div class="flex flex-col items-center">
            <div
              class="w-24 h-24 mb-6 rounded-full bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
              <i class="fa-solid fa-presentation-screen text-3xl text-teal-400"></i>
            </div>
            <h3 class="text-xl font-semibold text-white mb-3">
              Product Leads
            </h3>
            <p class="text-gray-300 text-sm text-center">
              Pitching to investors or stakeholders? A polished, functional MVP demonstrates traction and commitment
              and gives your product strategy a head start.
            </p>
            <div class="mt-6 flex gap-2 flex-wrap justify-center">
              <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Pitch Ready</span>
              <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Investor Focus</span>
            </div>
          </div>
        </div>

        <div class="bg-white/5 p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group">
          <div class="flex flex-col items-center">
            <div
              class="w-24 h-24 mb-6 rounded-full bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
              <i class="fa-solid fa-lightbulb text-3xl text-teal-400"></i>
            </div>
            <h3 class="text-xl font-semibold text-white mb-3">
              Creative Innovators
            </h3>
            <p class="text-gray-300 text-sm text-center">
              Exploring a new idea or market? A Minimum Viable Product lets you test it in real-world conditions
              before you invest in full development or scaling.
            </p>
            <div class="mt-6 flex gap-2 flex-wrap justify-center">
              <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Market Testing</span>
              <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Innovation</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section id="testimonials" class="py-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <h2 class="text-2xl sm:text-4xl font-bold text-white mb-4">
          What Founders Say
        </h2>
        <p class="text-gray-300 text-xl">
          Success stories from our clients
        </p>
      </div>

      <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <div
          class="bg-gradient-to-br from-white/5 to-white/10 p-8 rounded-2xl border border-teal-500/20 hover:border-teal-500/40 transition-all group relative">
          <div
            class="absolute -inset-1 bg-gradient-to-r from-teal-500/20 via-blue-500/20 to-teal-500/20 blur-xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative flex flex-col justify-between h-full">
            <div>
              <i class="fa-solid fa-quote-left text-4xl text-teal-400/30 mb-6"></i>
              <div class="mb-8">
                <p class="text-gray-300 text-lg leading-relaxed">
                  Darnell Reid commends Equitysoft Technologies for turning
                  his app idea into a top-notch solution on Android and iOS,
                  with extra features added. He highly recommends their
                  work.
                </p>
              </div>
            </div>

            <div class="flex items-center gap-4">
              <img src="<?php echo $site_url; ?>/wp-content/uploads/2024/08/image-1.webp"
                class="w-14 h-14 rounded-full border-2 border-teal-500/20 object-cover" alt="Founder" />
              <div>
                <h3 class="text-teal-400 font-semibold">Mr. Darnell Reid</h3>
                <!-- <p class="text-teal-400">Clutch</p> -->
              </div>
              <!-- <div class="ml-auto">
                    <i
                      class="fa-brands fa-linkedin text-2xl text-teal-400 hover:text-teal-300 cursor-pointer"
                    ></i>
                  </div> -->
            </div>
          </div>
        </div>

        <div
          class="bg-gradient-to-br from-white/5 to-white/10 p-8 rounded-2xl border border-teal-500/20 hover:border-teal-500/40 transition-all group relative">
          <div
            class="absolute -inset-1 bg-gradient-to-r from-teal-500/20 via-blue-500/20 to-teal-500/20 blur-xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative flex flex-col justify-between h-full">
            <div>
              <i class="fa-solid fa-quote-left text-4xl text-teal-400/30 mb-6"></i>
              <div class="mb-8">
                <p class="text-gray-300 text-lg leading-relaxed">
                  Albert shares how Equitysoft Technologies brought his app
                  vision to life with exceptional expertise and seamless
                  guidance throughout the entire process.
                </p>
              </div>
            </div>
            <div class="flex items-center gap-4">
              <img src="<?php echo $site_url; ?>/wp-content/uploads/2024/08/SWOP.webp"
                class="w-14 h-14 rounded-full border-2 border-teal-500/20 object-cover" alt="Founder" />
              <div>
                <h3 class="text-teal-400 font-semibold">Mr. Albert</h3>
                <!-- <p class="text-teal-400">Trustpilot</p> -->
              </div>
              <!-- <div class="ml-auto">
                    <i
                      class="fa-brands fa-linkedin text-2xl text-teal-400 hover:text-teal-300 cursor-pointer"
                    ></i>
                  </div> -->
            </div>
          </div>
        </div>

        <div
          class="bg-gradient-to-br from-white/5 to-white/10 p-8 rounded-2xl border border-teal-500/20 hover:border-teal-500/40 transition-all group relative">
          <div
            class="absolute -inset-1 bg-gradient-to-r from-teal-500/20 via-blue-500/20 to-teal-500/20 blur-xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative flex flex-col justify-between h-full">
            <div>
              <i class="fa-solid fa-quote-left text-4xl text-teal-400/30 mb-6"></i>
              <div class="mb-8">
                <p class="text-gray-300 text-lg leading-relaxed">
                  MR Chris highly recommends Equitysoft Technologies for
                  their expert advice, fast development, and high-quality
                  mobile and web applications, giving them a five-star
                  review.
                </p>
              </div>
            </div>

            <div class="flex items-center gap-4">
              <img src="<?php echo $site_url; ?>/wp-content/uploads/2024/08/CUEILLITE.webp"
                class="w-14 h-14 rounded-full border-2 border-teal-500/20 object-cover" alt="Founder" />
              <div>
                <h3 class="text-teal-400 font-semibold">Mr. Chris</h3>
                <!-- <p class="text-teal-400">Trustpilot</p> -->
              </div>
              <!-- <div class="ml-auto">
                    <i
                      class="fa-brands fa-linkedin text-2xl text-teal-400 hover:text-teal-300 cursor-pointer"
                    ></i>
                  </div> -->
            </div>
          </div>
        </div>
      </div>

      <div class="mt-16 text-center">
        <a href="https://www.trustpilot.com/review/equitysoft.in">
          <div
            class="inline-flex flex-col sm:flex-row items-center gap-4 sm:gap-8 px-8 py-4 bg-white/5 rounded-2xl border border-teal-500/20">
            <div class="flex -space-x-4">
              <img src="https://equitysofttechnologies.com/wp-content/uploads/2024/08/CUEILLITE.webp"
                class="w-12 h-12 rounded-full object-cover border-2 border-teal-900 avatar-img" alt="Mr. Darnell Reid" />
              <img src="https://equitysofttechnologies.com/wp-content/uploads/2024/08/SWOP.webp"
                class="w-12 h-12 rounded-full object-cover border-2 border-teal-900 avatar-img"  alt="Mr. Albert" />
              <img src="https://equitysofttechnologies.com/wp-content/uploads/2024/08/image-1.webp"
                class="w-12 h-12 rounded-full object-cover border-2 border-teal-900 avatar-img" alt="Mr. Chris" />
              <div
                class="w-12 h-12 rounded-full border-2 border-teal-900 bg-teal-500/20 flex items-center justify-center">
                <span class="text-white font-semibold">50+</span>
              </div>
            </div>
            <div class="flex items-center gap-4">
              <p class="text-gray-300">
                See Why Founders Trust Us - Read What Our Clients Say
              </p>
              <i class="fa-solid fa-arrow-right text-teal-400"></i>
            </div>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section id="cta" class="py-20 px-4">
    <div class="container mx-auto text-center">
      <h2 class="text-2xl sm:text-4xl font-bold text-white mb-8">
        Want to bring your idea to life in just 2 weeks?
      </h2>
      <p class="text-xl text-gray-300 mb-12">
        We'll show you how, with no pressure and free expert insights.
      </p>
      <div class="flex flex-col sm:flex-row justify-center gap-6">
        <a href="<?php echo $site_url; ?>/contact-us/">
          <button
            class="px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-lg text-white font-semibold hover:opacity-90 transition">
            Book Your Free Call Now
          </button>
        </a>
        <!-- <button
              class="px-8 py-4 border-2 border-teal-500 rounded-lg text-white font-semibold hover:bg-teal-500/10 transition"
            >
              Chat With Us
            </button> -->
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
          Get answers to common questions about our MVP development services
        </p>
      </div>
      <div class="max-w-3xl mx-auto space-y-6">
         <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  What is MVP Development?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
               <p>
                  MVP (Minimum Viable Product) development is the process of building a basic version of a product with essential features that solve a core problem for users. The goal is to launch quickly, test market demand, gather real user feedback, and then iteratively improve the product. At Equitysoft Technologies, we help startups and businesses launch effective MVPs that reduce time to market and validate business ideas before full-scale investment.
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
                  Why is a minimum viable product important?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                 <p>
                An MVP is crucial because it helps businesses:
                </p>
                <ul class="list-disc pl-6">
                  <li>
                    Test product-market fit with minimal resources
                  </li>
                  <li>
                   Validate assumptions early in the product lifecycle
                  </li>
                  <li>
                    Collect real-time user feedback to guide further development
                  </li>
                  <li>
                    Minimize risk and optimize cost efficiency
                  </li>
                </ul>
                <p>By launching an MVP, businesses can make data-driven decisions, saving time and money while building a product users actually want.</p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  How do you build an MVP for business?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
               <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                 <p>
                At Equitysoft Technologies, we follow a structured approach to MVP development:
                </p>
                <ul class="list-decimal pl-6">
                  <li>
                    Discovery & Research – Understand your business goals, target audience, and market needs.
                  </li>
                  <li>
                   Feature Prioritization – Identify and shortlist the core features that solve the primary problem.
                  </li>
                  <li>
                    Prototyping – Design user-friendly wireframes and mockups for early validation.
                  </li>
                  <li>
                    Agile Development – Rapidly develop the MVP using scalable and reliable technologies.
                  </li>
                  <li>
                    Launch & Feedback – Release the MVP, gather user feedback, and analyze performance.
                  </li>
                  <li>
                    Iteration – Refine and enhance based on user data for future product versions.
                  </li>
                </ul>
                <p>By launching an MVP, businesses can make data-driven decisions, saving time and money while building a product users actually want.</p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  How much does MVP app development cost?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
               The cost of developing an MVP app depends on several factors including features, platform, design complexity, and timeline. At Equitysoft Technologies, we offer custom quotes based on your unique project needs. Connect with our team to get a tailored estimate for your MVP development.
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  How many hours does it take to build an MVP app?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                Building an MVP app typically takes 300 to 600+ hours, depending on the project size, features, and integrations. Our agile development model allows us to break the project into sprints, giving you flexibility, regular updates, and faster delivery.
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  Why choose Equitysoft Technologies for MVP development services?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  At Equitysoft Technologies, we bring more than 6 years of experience in developing scalable MVPs for startups and enterprises. Here’s why clients trust us:
                </p>
                  <ul class="list-disc pl-6">
                  <li>
                    Startup-focused approach
                  </li>
                  <li>
                   Agile & transparent process
                  </li>
                  <li>
                    Experienced team across technologies
                  </li>
                  <li>
                    On-time delivery & post-launch support
                  </li>
                  <li>
                    Affordable pricing with premium quality
                  </li>
                </ul>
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
<script>
  document.addEventListener("DOMContentLoaded", function () {
    // List of IDs to target for horizontal scrolling
    const scrollContainerIds = ["timeline-container"];

    scrollContainerIds.forEach(function (id) {
      const scrollContainer = document.getElementById(id);

      if (scrollContainer) {
        // Variables for drag scrolling
        let isDragging = false;
        let startX;
        let scrollLeft;

        // Mouse wheel horizontal scrolling
        scrollContainer.addEventListener("wheel", function (e) {
          e.preventDefault();
          const scrollAmount = e.deltaY;
          scrollContainer.scrollLeft += scrollAmount;
        });

        // Mouse down event - start dragging
        scrollContainer.addEventListener("mousedown", function (e) {
          isDragging = true;
          startX = e.pageX - scrollContainer.offsetLeft;
          scrollLeft = scrollContainer.scrollLeft;
          scrollContainer.style.cursor = "grabbing";
        });

        // Mouse leave & mouse up events - stop dragging
        scrollContainer.addEventListener("mouseleave", function () {
          isDragging = false;
          scrollContainer.style.cursor = "grab";
        });

        scrollContainer.addEventListener("mouseup", function () {
          isDragging = false;
          scrollContainer.style.cursor = "grab";
        });

        // Mouse move event - perform the drag scrolling
        scrollContainer.addEventListener("mousemove", function (e) {
          if (!isDragging) return;
          e.preventDefault();
          const x = e.pageX - scrollContainer.offsetLeft;
          const walk = (x - startX) * 1.5; // Scroll speed multiplier
          scrollContainer.scrollLeft = scrollLeft - walk;
        });

        // Set initial cursor style
        scrollContainer.style.cursor = "grab";
      }
    });

    // Initialize Swiper
    const includedSwiper = new Swiper(".included-swiper", {
      slidesPerView: 1,
      spaceBetween: 24,
      loop: true,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      breakpoints: {
        640: {
          slidesPerView: 2,
        },
        1024: {
          slidesPerView: 3,
        },
        1280: {
          slidesPerView: 4,
        },
      },
    });
  });
</script>
<?php
get_footer();