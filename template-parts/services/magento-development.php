<?php
/**
 * Template Name: Magento Development
 */
get_header();
?>
<div class="bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
  <!-- Hero Section -->
  <section id="hero" class="relative min-h-screen flex items-center overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0">
      <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 opacity-90"></div>
      <div
        class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
      </div>
    </div>

    <!-- Content Container -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-20">
      <div class="flex flex-col items-center justify-center text-center w-full max-w-6xl mx-auto">
        <!-- Text Content -->
        <div class="space-y-6 w-full">
          <div class="flex flex-wrap justify-center gap-3 mb-6">
            <span
              class="flex items-center gap-2 px-4 py-2 rounded-xl bg-teal-500/20 text-teal-300 text-sm backdrop-blur-xl">
              <i class="fa-brands fa-magento"></i> Magento Experts
            </span>
            <span
              class="flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-500/20 text-blue-300 text-sm backdrop-blur-xl">
              <i class="fa-solid fa-cart-shopping"></i> eCommerce Solutions
            </span>
          </div>
          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight">
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300">
              Magento Development Services
            </span>
          </h1>

          <p class="text-lg sm:text-xl text-gray-300 leading-relaxed max-w-3xl mx-auto">
            At Equitysoft Technologies, we specialize in building
            high-performing, scalable e-commerce platforms using Magento
            (Adobe Commerce). Our expert Magento developers craft customized
            online marketplaces designed for seamless user experiences,
            enhanced functionality, and long-term business growth.
          </p>
        </div>

        <!-- CTA Buttons & Social Proof -->
        <div class="mt-10 flex flex-col items-center justify-center gap-6 sm:gap-8 w-full">
          <!-- Primary Button -->
          <a class="w-full sm:w-fit" href="<?php echo get_site_url(); ?>/contact-us/">
            <button
              class="group relative px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden transition-all duration-300 hover:shadow-lg hover:shadow-orange-500/20">
              <div
                class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
              </div>
              <span class="relative flex items-center gap-2">
                Request Free Magento Consultation
                <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform duration-200"></i>
              </span>
            </button>
          </a>

          <!-- Social Proof -->
          <div
            class="bg-white/5 backdrop-blur-xl px-4 sm:px-8 py-4 rounded-2xl border border-white/10 flex items-center gap-6">
            <div class="flex -space-x-4">
              <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/mad3.webp"
                class="w-12 h-12 rounded-full border-2 border-teal-900 object-cover"  alt="Mr. Darnell Reid"/>
              <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/mad-4.webp"
                class="w-12 h-12 rounded-full border-2 border-teal-900 object-cover" alt="Mr. Albert"/>
              <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/mad-5.webp"
                class="w-12 h-12 rounded-full border-2 border-teal-900 object-cover"  alt="Mr. Chris"/>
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

  <!-- Stats Section -->
  <section class="bg-black/30 p-8">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
      <div class="text-center group">
        <div
          class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
          <i class="fa-solid fa-rocket text-2xl text-white"></i>
        </div>
        <div class="text-3xl font-bold text-white mb-2">680+</div>
        <p class="text-gray-300 font-medium">Projects Delivered</p>
      </div>

      <div class="text-center group">
        <div
          class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-blue-500 to-purple-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
          <i class="fa-solid fa-face-smile text-2xl text-white"></i>
        </div>
        <div class="text-3xl font-bold text-white mb-2">98%</div>
        <p class="text-gray-300 font-medium">Client Satisfaction Rate</p>
      </div>

      <div class="text-center group">
        <div
          class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
          <i class="fa-solid fa-users text-2xl text-white"></i>
        </div>
        <div class="text-3xl font-bold text-white mb-2">50+</div>
        <p class="text-gray-300 font-medium">Team Members</p>
      </div>

      <div class="text-center group">
        <div
          class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-pink-500 to-red-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
          <i class="fa-solid fa-award text-2xl text-white"></i>
        </div>
        <div class="text-3xl font-bold text-white mb-2">15+</div>
        <p class="text-gray-300 font-medium">Industry Awards</p>
      </div>
    </div>
  </section>

  <!-- Technologies We Use for Magento Development Section -->
  <section id="web-technologies"
    class="py-20 px-4 bg-gradient-to-br from-teal-900 to-blue-900 relative overflow-hidden">
    <div
      class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(139,69,19,0.1)_0%,transparent_100%)] animate-pulse">
    </div>

    <div class="container mx-auto relative z-10">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-white mb-6">
          Technologies & Tools for Magento Development
        </h2>
        <p class="text-xl text-gray-300 max-w-3xl mx-auto">
          We leverage the latest Magento tools, extensions, and integrations
          to deliver high-performing, scalable, and visually stunning
          eCommerce stores.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Magento Platform -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-orange-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-orange-500/10 to-teal-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-500 to-teal-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-brands fa-magento text-2xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Magento Platform
            </h3>
            <p class="text-gray-300 text-center text-sm">
              Powerful, secure, and scalable eCommerce platform for all
              business sizes
            </p>
          </div>
        </div>

        <!-- Magento Theme & UI Customization -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-blue-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-sky-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-blue-500 to-sky-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-paint-brush text-2xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Theme & UI Customization
            </h3>
            <p class="text-gray-300 text-center text-sm">
              Custom Magento themes and dynamic storefronts for unique brand
              experiences
            </p>
          </div>
        </div>

        <!-- Magento Extensions & Integrations -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-purple-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-plug text-2xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Extensions & Integrations
            </h3>
            <p class="text-gray-300 text-center text-sm">
              Payment gateways, shipping, CRM, ERP, and marketing integrations
            </p>
          </div>
        </div>

        <!-- Performance & SEO Tools -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-yellow-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-amber-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-yellow-500 to-amber-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-chart-line text-2xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Performance & SEO Tools
            </h3>
            <p class="text-gray-300 text-center text-sm">
              Speed optimization, analytics, and SEO best practices for higher
              conversions
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Industries We Serve Section -->
  <section id="industries"
    class="py-20 px-4 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 relative overflow-hidden">
    <!-- Background Effect -->
    <div
      class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
    </div>

    <div class="container mx-auto relative z-10">
      <!-- Section Header -->
      <div class="text-center mb-16">
        <h2 class="text-4xl text-white font-bold mb-6">
          Industries We Serve
        </h2>
        <p class="text-xl text-gray-300 max-w-3xl mx-auto">
          We build Magento stores for a wide range of industries—helping
          brands of all sizes sell online with confidence.
        </p>
      </div>

      <!-- Industries Grid -->
      <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
        <!-- Industry Card Template (Repeat for each industry) -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-heart-pulse text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Healthcare</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-coins text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Finance</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-utensils text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Restaurant</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-shopping-cart text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">eCommerce</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-truck text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Logistics</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-users text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Social Networking</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-gamepad text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Games & Sports</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-plane text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Travel</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-plane-departure text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Aviation</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-building text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Real Estate</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-graduation-cap text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Education</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-clock text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">On-Demand</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-music text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Entertainment</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-landmark text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Government</h3>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Awards & Recognition Section -->
  <section id="awards-recognition" class="pt-10 md:pt-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="text-center mb-8 md:mb-16">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
          Awards &amp; Recognition
        </h2>
        <p class="text-lg md:text-xl text-gray-300">
          We have received numerous awards and recognition for our work
        </p>
      </div>
      <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 md:col-span-8">
          <a href="https://www.ambitionbox.com/reviews/equitysoft-technologies-reviews">
            <div
              class="group h-full bg-gradient-to-br from-teal-500/10 to-blue-500/10 p-6 sm:p-8 rounded-2xl border border-teal-500/20 hover:bg-white/5 transition-all duration-500 relative overflow-hidden">
              <div
                class="absolute inset-0 bg-gradient-to-r from-teal-500/0 via-teal-500/10 to-blue-500/0 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-1000">
              </div>
              <div class="relative flex flex-col md:flex-row items-start md:items-center gap-8">
                <div
                  class="w-24 h-24 p-4 rounded-2xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-500">
                  <i class="fa-solid fa-trophy text-5xl text-teal-400"></i>
                </div>
                <div>
                  <h3 class="text-xl md:text-2xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                    Best Mobile App Development Company 2025
                  </h3>
                  <p class="text-gray-300">
                    Recognized for excellence in mobile app development and
                    innovation by the International Mobile Technology Awards
                  </p>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="col-span-12 md:col-span-4">
          <a href="https://clutch.co/profile/equitysoft-technologies?">
            <div
              class="group bg-gradient-to-br from-blue-500/10 to-teal-500/10 p-6 rounded-2xl border border-teal-500/20 hover:bg-white/5 transition-all duration-500 h-full transform hover:-translate-y-2">
              <div
                class="w-16 h-16 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500">
                <i class="fa-solid fa-star text-3xl text-teal-400"></i>
              </div>
              <h3 class="text-xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                Top Rated Developer
              </h3>
              <p class="text-gray-300">
                Clutch Top Mobile App Developer 2025
              </p>
            </div>
          </a>
        </div>
        <div class="col-span-12 md:col-span-4">
          <a href="https://www.glassdoor.co.in/Overview/Working-at-Equitysoft-Technologies-EI_IE2217585.11,34.htm">
            <div
              class="group bg-gradient-to-br from-teal-500/10 to-blue-500/10 p-6 rounded-2xl border border-teal-500/20 hover:bg-white/5 transition-all duration-500 transform hover:-translate-y-2">
              <div
                class="w-16 h-16 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-6 group-hover:rotate-12 transition-transform duration-500">
                <i class="fa-solid fa-medal text-3xl text-teal-400"></i>
              </div>
              <h3 class="text-xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                Design Excellence
              </h3>
              <p class="text-gray-300">Mobile UX Design Awards Winner</p>
            </div>
          </a>
        </div>
        <div class="col-span-12 md:col-span-8 h-full">
          <a
            href="https://www.google.com/maps/place/Equitysoft+Technologies+Pvt.+Ltd./@23.1140372,72.540843,15z/data=!4m6!3m5!1s0x395e83174e8dff25:0x9986b25f59688893!8m2!3d23.1140372!4d72.540843!16s%2Fg%2F11c8450_tp?entry=ttu&g_ep=EgoyMDI1MDQyMy4wIKXMDSoASAFQAw%3D%3D">
            <div
              class="group bg-gradient-to-br h-full from-blue-500/10 to-teal-500/10 p-6 sm:p-8 rounded-2xl border border-teal-500/20 hover:bg-white/5 transition-all duration-500 relative overflow-hidden">
              <div
                class="absolute inset-0 bg-gradient-to-r from-blue-500/0 via-blue-500/10 to-teal-500/0 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-1000">
              </div>
              <div class="relative flex flex-col md:flex-row items-start md:items-center gap-8">
                <div
                  class="w-24 h-24 p-4 rounded-2xl bg-gradient-to-br from-blue-500/20 to-teal-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-500">
                  <i class="fa-solid fa-award text-5xl text-teal-400"></i>
                </div>
                <div>
                  <h3 class="text-xl md:text-2xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                    Innovation in Mobile Technology
                  </h3>
                  <p class="text-gray-300">
                    Awarded for groundbreaking advancements in mobile app
                    development and emerging technologies
                  </p>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="col-span-12 md:col-span-6">
          <a
            href="https://docs.google.com/document/u/0/d/e/2PACX-1vTIgI65Xft_hxnwKIIEom5KPsPV1MLdoPZ2Znf66Q6GTmG83fYjisWjI8AwwyIR887CjmRwcpW8WZwj/pub?pli=1">
            <div
              class="group bg-gradient-to-br from-teal-500/10 to-blue-500/10 p-6 rounded-2xl border border-teal-500/20 hover:bg-white/5 transition-all duration-500 transform hover:-translate-y-2">
              <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                <div
                  class="w-16 h-16 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-500">
                  <i class="fa-solid fa-certificate text-3xl text-teal-400"></i>
                </div>
                <div>
                  <h3 class="text-xl font-bold text-white mb-2 group-hover:text-teal-400 transition-colors">
                    Best Enterprise Solution
                  </h3>
                  <p class="text-gray-300">Enterprise Mobile Awards 2025</p>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="col-span-12 md:col-span-6 h-full">
          <a href="https://medium.com/@equitysoft">
            <div
              class="group bg-gradient-to-br h-full from-blue-500/10 to-teal-500/10 p-6 rounded-2xl border border-teal-500/20 hover:bg-white/5 transition-all duration-500 transform hover:-translate-y-2">
              <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                <div
                  class="w-16 h-16 p-4 rounded-xl bg-gradient-to-br from-blue-500/20 to-teal-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-500">
                  <i class="fa-solid fa-crown text-3xl text-teal-400"></i>
                </div>
                <div>
                  <h3 class="text-xl font-bold text-white mb-2 group-hover:text-teal-400 transition-colors">
                    Mobile Excellence
                  </h3>
                  <p class="text-gray-300">Global Mobile Awards Winner</p>
                </div>
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>
  <!-- Our Process Section -->
  <section id="app-features" class="pt-10 md:pt-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="text-center mb-8 md:mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Development Process</span>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
          Our Proven Development Process, Step by Step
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
              We begin by conducting thorough research and analysis to
              understand your business needs, target audience, and project
              objectives. This phase involves:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-teal-400"></i>
                <span class="text-gray-300">Stakeholder interviews and workshops</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-teal-400"></i>
                <span class="text-gray-300">Market and competitor analysis</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-teal-400"></i>
                <span class="text-gray-300">Feature prioritization and scope definition</span>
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
              We develop a comprehensive project plan that outlines:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-blue-400"></i>
                <span class="text-gray-300">Technical architecture and stack selection</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-blue-400"></i>
                <span class="text-gray-300">Project timeline and milestones</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-blue-400"></i>
                <span class="text-gray-300">Resource allocation and team structure</span>
              </li>
            </ul>
          </div>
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
              We create interactive prototypes to visualize the application
              flow and validate concepts:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">Wireframing key screens and user flows</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">Interactive prototype development</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">Early user feedback collection</span>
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
              Our design team creates visually appealing and user-friendly
              interfaces:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-pink-400"></i>
                <span class="text-gray-300">Visual identity and style guide creation</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-pink-400"></i>
                <span class="text-gray-300">High-fidelity UI design</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-pink-400"></i>
                <span class="text-gray-300">Responsive design across all devices</span>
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
              Our experienced development team brings your vision to life:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-amber-400"></i>
                <span class="text-gray-300">Frontend and backend development</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-amber-400"></i>
                <span class="text-gray-300">API integration and third-party services</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-amber-400"></i>
                <span class="text-gray-300">Agile development with regular iterations</span>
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
              Rigorous testing ensures your application works flawlessly:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-green-400"></i>
                <span class="text-gray-300">Functional and integration testing</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-green-400"></i>
                <span class="text-gray-300">Performance and security testing</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-green-400"></i>
                <span class="text-gray-300">User acceptance testing</span>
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
              We handle the launch process with care and attention to
              detail:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-cyan-400"></i>
                <span class="text-gray-300">Production environment setup</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-cyan-400"></i>
                <span class="text-gray-300">Data migration and system integration</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-cyan-400"></i>
                <span class="text-gray-300">Launch monitoring and issue resolution</span>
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
              We provide ongoing support to keep your application running
              smoothly:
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
  <!-- Testimonials Section -->
  <section id="testimonials" class="pt-10 md:pt-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="text-center mb-6 md:mb-16">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
          Words From Our Clients That Matter Most
        </h2>
        <p class="text-lg md:text-xl text-gray-300">
          Real stories from real clients
        </p>
      </div>
      <?php get_template_part('template-parts/testimonials/testimonial-part'); ?>
    </div>
  </section>
  <!-- Other Services Section -->
  <section id="other-services" class="py-10 md:py-20 px-4 bg-black/30">
    <div class="container mx-auto overflow-hidden">
      <div class="flex flex-col lg:flex-row gap-12">
        <div class="lg:w-[30%] lg:sticky lg:top-20 self-start space-y-6">
          <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase block">Our Services</span>
          <h2 class="text-3xl md:text-4xl font-bold text-white heading">
            See What Other Services We Provide
          </h2>
          <p class="text-lg md:text-xl text-gray-300 leading-relaxed">
            Transform your business with our full spectrum of digital
            services and innovative solutions.
          </p>
        </div>
        <div class="lg:w-[70%]">
          <!-- Swiper container -->
          <div class="swiper services-swiper">
            <div class="swiper-wrapper">
              <!-- Slide 1 -->
              <div class="swiper-slide">
                <a href="<?php echo get_site_url(); ?>/services/web-development-services/">
                  <div
                    class="group h-full bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl border border-teal-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-teal-500/20 hover:to-blue-500/20 transition-all duration-500">
                    <div
                      class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                      <i class="fa-solid fa-code text-3xl text-teal-400"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-white mb-4">
                      Web Development
                    </h3>
                    <p class="text-gray-300 mb-6 line-clamp-2">
                      Custom web solutions with cutting-edge technologies
                      and responsive design
                    </p>
                    <div class="flex flex-wrap gap-2 mb-6">
                      <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-sm">React</span>
                      <span class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-sm">Node.js</span>
                    </div>
                    <div class="flex items-center gap-2 text-teal-400 group-hover:translate-x-2 transition-transform">
                      <span>Learn More</span>
                      <i class="fa-solid fa-arrow-right"></i>
                    </div>
                  </div>
                </a>
              </div>
              <!-- Slide 2 -->
              <div class="swiper-slide">
                <a href="<?php echo get_site_url(); ?>/services/ui-ux-design-services/">
                  <div
                    class="group h-full bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-2xl border border-purple-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-purple-500/20 hover:to-pink-500/20 transition-all duration-500">
                    <div
                      class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                      <i class="fa-solid fa-pen-ruler text-3xl text-purple-400"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-white mb-4">
                      UI/UX Design
                    </h3>
                    <p class="text-gray-300 mb-6 line-clamp-2">
                      User-centered design solutions that delight and engage
                      your audience
                    </p>
                    <div class="flex flex-wrap gap-2 mb-6">
                      <span class="px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 text-sm">Figma</span>
                      <span class="px-3 py-1 rounded-full bg-pink-500/20 text-pink-300 text-sm">Adobe XD</span>
                    </div>
                    <div class="flex items-center gap-2 text-purple-400 group-hover:translate-x-2 transition-transform">
                      <span>Learn More</span>
                      <i class="fa-solid fa-arrow-right"></i>
                    </div>
                  </div>
                </a>
              </div>

              <!-- Slide 3 -->
              <!-- <div class="swiper-slide">
                    <a
                      href="<?php echo get_site_url(); ?>/services/digital-marketing-services/"
                    >
                      <div
                        class="group h-full bg-gradient-to-br from-blue-500/10 to-indigo-500/10 rounded-2xl border border-blue-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-blue-500/20 hover:to-indigo-500/20 transition-all duration-500"
                      >
                        <div
                          class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300"
                        >
                          <i
                            class="fa-solid fa-bullhorn text-3xl text-blue-400"
                          ></i>
                        </div>
                        <h3
                          class="text-xl md:text-2xl font-bold text-white mb-4"
                        >
                          Digital Marketing
                        </h3>
                        <p class="text-gray-300 mb-6 line-clamp-2">
                          Result-driven marketing strategies to boost your
                          online presence
                        </p>
                        <div class="flex flex-wrap gap-2 mb-6">
                          <span
                            class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-sm"
                            >SEO</span
                          >
                          <span
                            class="px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-sm"
                            >PPC</span
                          >
                        </div>
                        <div
                          class="flex items-center gap-2 text-blue-400 group-hover:translate-x-2 transition-transform"
                        >
                          <span>Learn More</span>
                          <i class="fa-solid fa-arrow-right"></i>
                        </div>
                      </div>
                    </a>
                  </div> -->

              <!-- Slide 4 -->
              <div class="swiper-slide">
                <a href="<?php echo get_site_url(); ?>/services/ai-development-services/">
                  <div
                    class="group h-full bg-gradient-to-br from-emerald-500/10 to-teal-500/10 rounded-2xl border border-emerald-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-emerald-500/20 hover:to-teal-500/20 transition-all duration-500">
                    <div
                      class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500/20 to-teal-500/20 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                      <i class="fa-solid fa-brain text-3xl text-emerald-400"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-white mb-4">
                      AI Development
                    </h3>
                    <p class="text-gray-300 mb-6 line-clamp-2">
                      Advanced AI solutions to automate and enhance your
                      business processes
                    </p>
                    <div class="flex flex-wrap gap-2 mb-6">
                      <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-sm">ML</span>
                      <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-sm">NLP</span>
                    </div>
                    <div
                      class="flex items-center gap-2 text-emerald-400 group-hover:translate-x-2 transition-transform">
                      <span>Learn More</span>
                      <i class="fa-solid fa-arrow-right"></i>
                    </div>
                  </div>
                </a>
              </div>

              <!-- Slide 5 -->
              <div class="swiper-slide">
                <a href="<?php echo get_site_url(); ?>/services/mobile-app-development/">
                  <div
                    class="group h-full bg-gradient-to-br from-blue-500/10 to-indigo-500/10 rounded-2xl border border-blue-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-blue-500/20 hover:to-indigo-500/20 transition-all duration-500">
                    <div
                      class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                      <i class="fa-solid fa-mobile-screen text-3xl text-blue-400"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-white mb-4">
                      Mobile App Development
                    </h3>
                    <p class="text-gray-300 mb-6 line-clamp-2">
                      Build innovative apps that drive transformation and
                      engage customers.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-6">
                      <span class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-sm">Flutter</span>
                      <span class="px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-sm">Native</span>
                    </div>
                    <div class="flex items-center gap-2 text-blue-400 group-hover:translate-x-2 transition-transform">
                      <span>Learn More</span>
                      <i class="fa-solid fa-arrow-right"></i>
                    </div>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <!-- Initialize Swiper -->
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const servicesSwiper = new Swiper(".services-swiper", {
          // Default parameters
          slidesPerView: 1,
          spaceBetween: 24,
          grabCursor: true,
          loop: true,
          autoplay: {
            delay: 3000,
            disableOnInteraction: false,
            loop: true,
          },

          // Navigation arrows
          navigation: {
            nextEl: "#next-service",
            prevEl: "#prev-service",
          },

          // Responsive breakpoints
          breakpoints: {
            // when window width is >= 640px
            640: {
              slidesPerView: 1.5,
              spaceBetween: 24,
            },
            // when window width is >= 768px
            768: {
              slidesPerView: 2,
              spaceBetween: 24,
            },
            // when window width is >= 1024px
            1024: {
              slidesPerView: 2,
              spaceBetween: 24,
            },
          },
        });
      });
    </script>
  </section>
  <?php
  $upload_dir = wp_upload_dir();
  $upload_url = $upload_dir['baseurl'];
  ?>
  <section id="case-studies" class="py-10 md:py-20 px-4">
    <div class="container mx-auto">
      <div class="text-center mb-8 md:mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Success Stories</span>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
          Explore Our Portfolio of Successful Projects
        </h2>
        <p class="text-lg md:text-xl text-gray-300">
          Discover how we've helped businesses transform through web & app
          innovation
        </p>
      </div>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php
        $upload_url = wp_get_upload_dir()['baseurl']; // If needed for custom image fallback
        $portfolio_query = new WP_Query(array(
          'post_type' => 'portfolio',
          'posts_per_page' => 3,
          'post_status' => 'publish',
          'category_name' => 'app-development',
        ));

        if ($portfolio_query->have_posts()):
          while ($portfolio_query->have_posts()):
            $portfolio_query->the_post();
            $featured_img_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
            $portfolio_excerpt = get_field('portfolio_excerpt', get_the_ID());
            $thumb_id = get_post_thumbnail_id();
            $image_title = get_the_title($thumb_id); // Get media title
            ?>
            <a href="<?php the_permalink(); ?>">
              <div class="group relative overflow-hidden rounded-2xl cursor-pointer h-full">
                <div
                  class="absolute inset-0 bg-gradient-to-r from-teal-500/30 to-blue-500/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                </div>
                <div
                  class="relative bg-white/5 border border-teal-500/20 rounded-2xl overflow-hidden transform group-hover:scale-[1.02] transition-transform duration-300 flex flex-col h-full">
                  <div class="aspect-video overflow-hidden">
                    <img
                      class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500"
                      src="<?php echo esc_url($featured_img_url); ?>" alt="<?php echo $image_title; ?>"
                      title="<?php echo $image_title; ?>" />
                  </div>
                  <div class="p-6 flex flex-col flex-grow">
                    <div class="flex items-center gap-2">
                      <?php
                      $blogs_category = get_category_by_slug('portfolio');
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

                      // Display them
                      foreach (array_merge($first_level, $second_level) as $term) {
                        echo '<span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs inline-block w-fit">'
                          . esc_html($term->name) . '</span>';
                      }
                      ?>

                    </div>
                    <h3 class="text-xl font-semibold text-white group-hover:text-teal-400 transition-colors mt-4">
                      <?php the_title(); ?>
                    </h3>
                    <p class="text-gray-300 mt-4 line-clamp-2">
                      <?php echo $portfolio_excerpt; ?>
                    </p>
                    <div class="mt-auto pt-4">
                      <div class="flex items-center gap-2 text-teal-400 group-hover:translate-x-2 transition-transform">
                        <span>View</span>
                        <i class="fa-solid fa-arrow-right"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </a>
          <?php endwhile;
          wp_reset_postdata();
        else: ?>
          <p class="text-white">No portfolio items found.</p>
        <?php endif; ?>
      </div>

    </div>
  </section>

  <!-- Magento Development Services Section -->
  <section id="services-section" class="bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 py-20 px-6">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-white mb-6">
          Our Magento Development Services
        </h2>
        <p class="text-xl text-gray-300 max-w-3xl mx-auto">
          Accelerate your e-commerce success with end-to-end Magento
          development solutions—tailored to launch, scale, and optimize your
          store for lasting performance.
        </p>
      </div>

      <div class="grid md:grid-cols-2 gap-8">
        <!-- B2C & B2B eCommerce Development -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-orange-500/50 to-teal-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-orange-500/10 to-teal-500/10 rounded-2xl border border-orange-500/20 p-6 sm:p-8 hover:border-orange-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-orange-500/20 to-teal-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-users text-3xl text-orange-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  B2C & B2B eCommerce Development
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              We develop scalable B2B and B2C eCommerce platforms using
              Magento, empowered by AI personalization and custom workflows.
              Whether you're managing complex accounts or delivering
              frictionless customer experiences, we ensure secure
              transactions, personalized shopping, and high conversion rates.
            </p>
          </div>
        </div>

        <!-- Marketplace Development -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-blue-500/50 to-indigo-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-blue-500/10 to-indigo-500/10 rounded-2xl border border-blue-500/20 p-6 sm:p-8 hover:border-blue-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-store text-3xl text-blue-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  Marketplace Development
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Build multi-vendor marketplaces that rival global eCommerce
              giants. Our Magento experts help you drive massive traffic,
              increase conversions, and maximize ROI with responsive,
              performance-optimized, and user-centric marketplace solutions.
            </p>
          </div>
        </div>

        <!-- eCommerce Consulting -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-purple-500/50 to-fuchsia-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-purple-500/10 to-fuchsia-500/10 rounded-2xl border border-purple-500/20 p-6 sm:p-8 hover:border-purple-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-purple-500/20 to-fuchsia-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-chart-line text-3xl text-purple-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  eCommerce Consulting
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              We analyze your sales funnel, business workflows, and existing
              tech stack to identify growth opportunities. Our Magento
              consulting services ensure you get the most efficient,
              high-performance solution tailored to your long-term goals.
            </p>
          </div>
        </div>

        <!-- Custom Magento Theme Development -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-green-500/50 to-teal-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-green-500/10 to-teal-500/10 rounded-2xl border border-green-500/20 p-6 sm:p-8 hover:border-green-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-green-500/20 to-teal-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-paint-brush text-3xl text-green-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  Custom Magento Theme Development
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Boost your brand identity with visually appealing,
              mobile-responsive custom themes. We design flexible and engaging
              Magento themes that enhance UX, streamline navigation, and
              convert casual visitors into loyal customers.
            </p>
          </div>
        </div>

        <!-- Magento Extension Development -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-cyan-500/50 to-blue-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-cyan-500/10 to-blue-500/10 rounded-2xl border border-cyan-500/20 p-6 sm:p-8 hover:border-cyan-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-cyan-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-puzzle-piece text-3xl text-cyan-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  Magento Extension Development
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Add advanced features to your store with custom Magento
              extensions. From enhanced checkout to marketing tools and
              third-party integrations, our extensions improve functionality,
              user retention, and store scalability.
            </p>
          </div>
        </div>

        <!-- Upgrade to Adobe Commerce -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-yellow-500/50 to-orange-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-yellow-500/10 to-orange-500/10 rounded-2xl border border-yellow-500/20 p-6 sm:p-8 hover:border-yellow-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-yellow-500/20 to-orange-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-arrow-up text-3xl text-yellow-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  Upgrade to Adobe Commerce
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Stay ahead of the curve with Adobe Commerce upgrades. We help
              you access the latest features, performance enhancements,
              security updates, and SEO-ready functionalities to scale your
              digital commerce ecosystem.
            </p>
          </div>
        </div>

        <!-- Magento Migration & Upgrade -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-red-500/50 to-pink-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-red-500/10 to-pink-500/10 rounded-2xl border border-red-500/20 p-6 sm:p-8 hover:border-red-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-red-500/20 to-pink-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-arrows-rotate text-3xl text-red-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  Magento Migration & Upgrade
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Switch seamlessly from platforms like Shopify, WooCommerce,
              WordPress, or Drupal to Magento. We ensure zero data loss,
              minimal downtime, and a smooth migration process for a
              future-ready eCommerce presence.
            </p>
          </div>
        </div>

        <!-- Hosting & Infrastructure Management -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-indigo-500/50 to-purple-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-indigo-500/10 to-purple-500/10 rounded-2xl border border-indigo-500/20 p-6 sm:p-8 hover:border-indigo-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-indigo-500/20 to-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-server text-3xl text-indigo-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  Hosting & Infrastructure Management
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Get robust hosting and cloud infrastructure management for
              fast-loading, secure, and high-traffic Magento websites. We
              offer performance tuning, server optimization, and scalable
              environments that power peak sales seasons.
            </p>
          </div>
        </div>

        <!-- Magento Customization Services -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-violet-500/50 to-pink-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-violet-500/10 to-pink-500/10 rounded-2xl border border-violet-500/20 p-6 sm:p-8 hover:border-violet-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-violet-500/20 to-pink-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fa-solid fa-sliders text-3xl text-violet-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  Magento Customization Services
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Customize storefront elements, user flows, and features based on
              your business needs. From UI tweaks to backend logic, our
              Magento customization services ensure a fully personalized and
              conversion-focused experience.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section id="cta" class="py-10 md:py-20 px-4 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
    <div class="container mx-auto">
      <div
        class="bg-gradient-to-r from-orange-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8 sm:p-12 relative overflow-hidden">
        <div
          class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
        </div>
        <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
          <div class="lg:w-2/3">
            <h2 class="text-xl md:text-2xl lg:text-4xl font-bold text-white mb-4 heading">
              Ready to Grow Your Magento Store?
            </h2>
            <p class="text-gray-300 mb-2">
              Let’s take your eCommerce business to the next level—book a free
              Magento consultation with our experts today.
            </p>
          </div>
          <div class="flex flex-wrap gap-4">
            <a href="<?php echo get_site_url(); ?>/contact-us/">
              <button
                class="px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold hover:shadow-xl hover:shadow-teal-500/20 transition-all">
                Request a Free Magento Consultation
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
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
          Frequently Asked Questions
        </h2>
        <p class="text-lg md:text-xl text-gray-300">
          Common questions about our Magento development services
        </p>
      </div>
      <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  Is Magento SEO-friendly?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Yes, Magento (Adobe Commerce) is built with SEO in mind. It
                  offers advanced features like customizable URLs, meta tags,
                  sitemaps, and mobile optimization to boost your online
                  visibility and search engine rankings.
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
                  Why choose Magento over other eCommerce platforms?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Magento stands out for its scalability, extensive
                  customization options, and enterprise-level performance.
                  Unlike simpler platforms, Magento supports complex product
                  catalogs, multiple stores, and advanced integrations, making
                  it ideal for growing and large-scale businesses.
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
                  How much does it cost to develop a Magento eCommerce store?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  The cost of developing a Magento store varies based on the
                  complexity, design customizations, third-party integrations,
                  and features required. At Equitysoft Technologies, we offer
                  tailored packages to fit various business needs and budgets.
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
                  Can I migrate my existing online store to the Magento
                  platform?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Absolutely. Our expert Magento developers ensure a seamless
                  migration from platforms like Shopify, WooCommerce, or
                  BigCommerce with minimal downtime, zero data loss, and
                  improved performance.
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
                  Is Magento Commerce secure?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Yes. Magento provides robust security features such as
                  two-factor authentication, regular security patches, and PCI
                  compliance. Equitysoft Technologies also ensures additional
                  security enhancements and monitoring to safeguard your
                  store.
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
                  Can I customize Magento to fit my business needs?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Definitely. Magento is highly flexible and allows deep
                  customization of everything from themes and layouts to
                  checkout flows and backend logic. Our team specializes in
                  delivering fully personalized Magento solutions tailored to
                  your goals.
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
                  What are the differences between Magento and WooCommerce for
                  eCommerce development?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Magento is a powerful, scalable platform ideal for medium to
                  large businesses needing complex features. WooCommerce is
                  easier to set up and best suited for small-scale stores.
                  Magento excels in performance, scalability, and multi-store
                  management, making it the preferred choice for
                  enterprise-grade eCommerce.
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
                  Can Salesforce help enhance my Magento eCommerce store?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Yes, integrating Salesforce with Magento can significantly
                  enhance customer relationship management, marketing
                  automation, and personalized customer experiences. We offer
                  custom Salesforce-Magento integration services to streamline
                  your business processes.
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