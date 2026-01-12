<?php
/**
 * Template Name: Cueillette
 */
//get_header();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <script src="<?php echo get_site_url();?>/wp-content/themes/equitysoft/css/tailwind.css?ver=1747826146"></script>
   <link rel="icon" href="<?php echo get_site_url();?>/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-32x32.png" sizes="32x32" alt="equitysoft-favicon" />
   <script>tailwind.config = {
         "theme": {
            "extend": {
               "colors": {
                  "primary": "rgba(61, 177, 141, 1)",
                  "primary-light": "rgba(61, 177, 141, 0.1)",
                  "mint-bg": "#E8F5F0"
               },
               "fontFamily": {
                  "inter": [
                     "Inter",
                     "sans-serif"
                  ],
                  "sans": [
                     "Inter",
                     "sans-serif"
                  ]
               }
            }
         }
      };
   </script>
   <script>window.FontAwesomeConfig = { autoReplaceSvg: 'nest' };</script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous"
      referrerpolicy="no-referrer"></script>
   <style>
      ::-webkit-scrollbar {
         display: none;
      }
   </style>
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
   <link rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;500;600;700;800;900&amp;display=swap">
   <style>
      body {
         font-family: 'Inter', sans-serif !important;
      }

      /* Preserve Font Awesome icons */
      .fa,
      .fas,
      .far,
      .fal,
      .fab {
         font-family: "Font Awesome 6 Free", "Font Awesome 6 Brands" !important;
      }
   </style>
   <style>
      .highlighted-section {
         outline: 2px solid #3F20FB;
         background-color: rgba(63, 32, 251, 0.1);
      }

      .edit-button {
         position: absolute;
         z-index: 1000;
      }

      ::-webkit-scrollbar {
         display: none;
      }

      html,
      body {
         -ms-overflow-style: none;
         scrollbar-width: none;
      }

      @keyframes float {

         0%,
         100% {
            transform: translateY(0);
         }

         50% {
            transform: translateY(-20px);
         }
      }

      .animate-float {
         animation: float 6s ease-in-out infinite;
      }
   </style>
    <?php wp_head(); ?>
</head>

<body class="font-inter bg-gradient-to-br from-mint-bg to-primary-light">
   <!-- Main Container -->
   <main id="main-container" class="min-h-screen overflow-hidden relative">
      <!-- Hero Section -->
      <section class="grid grid-cols-1 lg:grid-cols-2 bg-white min-h-screen pt-8 gap-8 relative"
         style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/hero-bg.svg'); background-size: cover; background-position: center;">
         <!-- Left Side - Brand & Info -->
         <div id="brand-section" class="flex flex-col sm:mt-28 items-center space-y-8 w-[90%] mx-auto">
            <!-- Logo Card with Torn Paper Effect -->
            <div class="relative">
               <!-- Background Image -->
               <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/rockbg.webp" alt="Background" class="w-full h-auto min-h-[200px]">

               <!-- Overlay: Centered Logo + Text -->
               <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                  <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/main-logo.webp" alt="logo" class="w-20 md:w-48 mb-4">
                  <h1 class="text-[rgba(11,49,66,1)] md:text-xl font-medium max-w-md">
                     Revolutionize Your Shopping Experience with Our Mobile App
                   </h1>
               </div>
            </div>

            <!-- Platform Icons -->
            <div id="platform-icons" class="flex space-x-6">
               <!-- Figma -->
               <div
                  class="w-16 h-16 bg-white rounded-xl flex items-center justify-center border-2 border-[rgba(93,190,160,1)] transition-all duration-300 hover:scale-110 hover:shadow-lg hover:border-[#0b3142] hover:bg-[rgba(93,190,160,0.1)]">
                  <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/figma-icon.svg" alt="figma-icon" class="w-8 h-8">
               </div>

               <!-- Flutter -->
               <div
                  class="w-16 h-16 bg-white rounded-xl flex items-center justify-center border-2 border-[rgba(93,190,160,1)] transition-all duration-300 hover:scale-110 hover:shadow-lg hover:border-[#0b3142] hover:bg-[rgba(93,190,160,0.1)]">
                  <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/flutter-icon.svg" alt="flutter-icon" class="w-8 h-8">
               </div>

               <!-- Firebase -->
               <div
                  class="w-16 h-16 bg-white rounded-xl flex items-center justify-center border-2 border-[rgba(93,190,160,1)] transition-all duration-300 hover:scale-110 hover:shadow-lg hover:border-[#0b3142] hover:bg-[rgba(93,190,160,0.1)]">
                  <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/firebase-icon.svg" alt="firebase-icon" class="w-8 h-8">
               </div>

               <!-- Node -->
               <div
                  class="w-16 h-16 bg-white rounded-xl flex items-center justify-center border-2 border-[rgba(93,190,160,1)] transition-all duration-300 hover:scale-110 hover:shadow-lg hover:border-[#0b3142] hover:bg-[rgba(93,190,160,0.1)]">
                  <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/node-icon.svg" alt="node-icon" class="w-8 h-8">
               </div>
            </div>

            <!-- Illustration -->
            <img class="static md:absolute md:bottom-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/undraw_package_arrived.svg" alt="package-arrived">
         </div>
         <!-- Right Side - Mobile Mockups -->
         <div class="h-full relative">
            <!-- <img class="absolute right-10 top-20" src="./assets//design-element-one.svg" alt="vector-design"> -->
            <img class="absolute bottom-0 right-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/half-ellipse.svg" alt="half-ellipse">
            <img class="relative lg:absolute bottom-0 right-0 max-w-[400px] mx-auto lg:max-w-full"
               src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/hero-mockup.webp" alt="mobile-mockup">
         </div>
      </section>
      <!-- Overview Section -->
      <section class="grid grid-cols-1 lg:grid-cols-2 bg-white min-h-screen"
         style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/pattern-bg.svg'); background-size: cover; background-position: center;">
         <!-- Left Side - Dashboard Mockups -->
         <div id="mockup-section-2" class="flex justify-center items-center py-6 bg-[rgba(61,177,141,1)] flex-1">
            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/overview-mockup.webp" alt="overview-mockup">
         </div>
         <!-- Right Side - Project Overview -->
         <div id="project-overview-section" class="flex flex-col justify-center p-4 flex-1 min-h-[500px] md:min-h-auto">
            <div>
               <!-- Description -->
               <div class="space-y-4 max-w-xl mx-auto">
                  <div id="overview-label" class="mb-6">
                     <span class="bg-[rgba(30,88,70,1)] text-white px-8 py-4 rounded-full font-medium text-xl">
                        Project Overview
                     </span>
                  </div>
                  <div class="flex items-start space-x-3">
                     <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet-star" class="w-12 mt-1">
                     <p class="text-gray-700 leading-relaxed text-lg">
                        <span class="font-semibold text-primary mr-1">Cueillette</span>is a two-sided marketplace
                        that empowers users to seamlessly switch between buying and selling. This means anyone can
                        participate as a buyer looking for unique products or a seller offering their own goods.
                     </p>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- Problem Statement Section -->
      <section class="bg-gradient-to-b from-[rgba(158,216,198,1)] to-[rgba(216,239,232,1)]">
         <div class="flex justify-center items-center min-h-24 relative w-fit mx-auto">
            <h2 class="text-[rgba(20,59,47,1)] text-2xl md:text-4xl">
               Problem Statements
            </h2>
            <img class="absolute bottom-9 -right-8" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/design-element-two.svg" alt="design-vector">
         </div>
      </section>
      <!-- Buyers Section -->
      <section class="grid grid-cols-1 lg:grid-cols-2 bg-white min-h-screen"
         style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/pattern-bg.svg'); background-size: cover; background-position: center;">
         <!-- Left Side -->
         <div id="project-overview-section" class="flex flex-col justify-center p-4 flex-1 min-h-[500px] md:min-h-auto">
            <div>
               <!-- Description -->
               <div class="space-y-4 max-w-xl mx-auto">
                  <div id="overview-label" class="mb-6">
                     <span
                        class="bg-[rgba(61,177,141,1)] shadow-[8px_8px_18px_0px_rgba(158,_216,_198,_1)] text-white px-8 py-4 rounded-full font-medium text-xl">
                        For Buyers
                     </span>
                  </div>
                  <div class="flex items-start space-x-3">
                     <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet-star" class="w-12 mt-1">
                     <p class="text-gray-700 leading-relaxed text-lg">
                        With online anonymity, buyers might hesitate to purchase from unfamiliar sellers, especially for
                        pre-owned items.
                     </p>
                  </div>
               </div>
            </div>
         </div>
         <!-- Right Side -->
         <div id="mockup-section-2" class="flex justify-center items-center py-6 bg-[rgba(61,177,141,1)] flex-1">
            <img class="relative xl:right-24" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/buyers-mockup-2.webp" alt="overview-mockup">
         </div>
      </section>
      <!-- Sellers Section -->
      <section class="grid grid-cols-1 lg:grid-cols-2 bg-white min-h-screen"
         style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/pattern-bg.svg'); background-size: cover; background-position: center;">

         <!-- Mockup Section (Mobile: Second | Desktop: Left) -->
         <div id="mockup-section-2"
            class="order-2 lg:order-1 flex justify-center items-center py-6 bg-[rgba(61,177,141,1)] flex-1">
            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/sellers-mockup-1.webp" alt="overview-mockup">
         </div>

         <!-- Overview Section (Mobile: First | Desktop: Right) -->
         <div id="project-overview-section"
            class="order-1 lg:order-2 flex flex-col justify-center p-4 flex-1 min-h-[500px] md:min-h-auto">
            <div>
               <div class="space-y-4 max-w-xl mx-auto">
                  <div id="overview-label" class="mb-6">
                     <span
                        class="bg-[rgba(61,177,141,1)] shadow-[8px_8px_18px_0px_rgba(158,_216,_198,_1)] text-white px-8 py-4 rounded-full font-medium text-xl">
                        For Sellers
                     </span>
                  </div>
                  <div class="flex items-start space-x-3">
                     <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet-star" class="w-12 mt-1">
                     <p class="text-gray-700 leading-relaxed text-lg">
                        Sellers struggle to get their unique products in front of the right buyers on crowded online
                        platforms.
                     </p>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- Problem Solution Section -->
      <section class="bg-gradient-to-b from-[rgba(158,216,198,1)] to-[rgba(216,239,232,1)]">
         <div class="flex justify-center items-center min-h-24 relative w-fit mx-auto">
            <h2 class="text-[rgba(20,59,47,1)] text-2xl md:text-4xl">
               Problem Solution
            </h2>
            <img class="absolute bottom-9 -right-8" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/design-element-two.svg" alt="design-vector">
         </div>
      </section>
      <!-- Buyers Section -->
      <section class="grid grid-cols-1 lg:grid-cols-2 bg-white min-h-screen"
         style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/pattern-bg.svg'); background-size: cover; background-position: center;">
         <!-- Left Side -->
         <div id="project-overview-section" class="flex flex-col justify-center p-4 flex-1 min-h-[500px] md:min-h-auto">
            <div>
               <!-- Description -->
               <div class="space-y-4 max-w-xl mx-auto">
                  <div id="overview-label" class="mb-6">
                     <span
                        class="bg-[rgba(61,177,141,1)] shadow-[8px_8px_18px_0px_rgba(158,_216,_198,_1)] text-white px-8 py-4 rounded-full font-medium text-xl">
                        For Buyers
                     </span>
                  </div>
                  <div class="flex items-start space-x-3">
                     <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet-star" class="w-12 mt-1">
                     <p class="text-gray-700 leading-relaxed text-lg">
                        Encourage buyers to leave reviews and ratings for sellers, fostering trust and
                        transparency. Integrate them prominently in product listings.
                     </p>
                  </div>
               </div>
            </div>
         </div>
         <!-- Right Side -->
         <div id="mockup-section-2" class="flex justify-center items-center py-6 bg-[rgba(61,177,141,1)] flex-1">
            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/buyers-two-mockup.webp" alt="overview-mockup">
         </div>
      </section>
      <!-- Sellers Section -->
      <section class="grid grid-cols-1 lg:grid-cols-2 bg-white min-h-screen"
         style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/pattern-bg.svg'); background-size: cover; background-position: center;">
         <!-- Left Side - Dashboard Mockups -->
         <div id="mockup-section-2"
            class="order-2 lg:order-1 flex justify-center items-center py-6 bg-[rgba(61,177,141,1)] flex-1">
            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/sellers-two-mockup.webp" alt="overview-mockup">
         </div>
         <!-- Right Side - Project Overview -->
         <div id="project-overview-section"
            class="order-1 lg:order-2 flex flex-col justify-center p-4 flex-1 min-h-[500px] md:min-h-auto">
            <div>
               <!-- Description -->
               <div class="space-y-4 max-w-xl mx-auto">
                  <div id="overview-label" class="mb-6">
                     <span
                        class="bg-[rgba(61,177,141,1)] shadow-[8px_8px_18px_0px_rgba(158,_216,_198,_1)] text-white px-8 py-4 rounded-full font-medium text-xl">
                        For Sellers
                     </span>
                  </div>
                  <div class="flex items-start space-x-3">
                     <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet-star" class="w-12 mt-1">
                     <p class="text-gray-700 leading-relaxed text-lg">
                        Consider a lower commission structure compared to mainstream marketplaces to incentivize
                        sellers, particularly those with smaller businesses or handcrafted items.
                     </p>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- Features Section -->
      <section
         class="min-h-screen py-20 bg-gradient-to-l from-[rgba(190,229,217,1)] to-[rgba(255,255,255,1)] bg-blend-multiply"
         style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/pattern-bg.svg'); background-size: cover; background-position: center;">
         <div class="container mx-auto px-4">
            <!-- Section Heading -->
            <div class="mb-16 text-center">
               <h2 class="text-4xl md:text-5xl font-bold text-[rgba(20,59,47,1)]">Features</h2>
               <div class="w-[90%] mx-auto mt-2">
                  <img class="w-full mx-auto max-w-[120px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/heading-vector.svg" alt="vector">
               </div>
            </div>

            <!-- Features Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-7 gap-8 items-center">
               <!-- Left Column - Buyers (3 cols) -->
               <div class="lg:col-span-2 bg-white p-8 rounded-3xl shadow-[0_10px_40px_rgba(158,216,198,0.3)]">
                  <div class="mb-8 text-center">
                     <span
                        class="inline-block bg-[rgba(61,177,141,1)] text-white px-6 py-3 rounded-full font-semibold text-lg shadow-lg">
                        For Buyers
                     </span>
                  </div>
                  <ul class="space-y-5">
                     <!-- List items same as before -->
                     <li class="flex items-start gap-4">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                        <p class="text-gray-700 text-lg leading-relaxed">User Registration and Profile Management</p>
                     </li>
                     <li class="flex items-start gap-4">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                        <p class="text-gray-700 text-lg leading-relaxed">Product Search and Browsing</p>
                     </li>
                     <li class="flex items-start gap-4">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                        <p class="text-gray-700 text-lg leading-relaxed">Product Details</p>
                     </li>
                     <li class="flex items-start gap-4">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                        <p class="text-gray-700 text-lg leading-relaxed">Order Placement</p>
                     </li>
                     <li class="flex items-start gap-4">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                        <p class="text-gray-700 text-lg leading-relaxed">Customer Support</p>
                     </li>
                     <li class="flex items-start gap-4">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                        <p class="text-gray-700 text-lg leading-relaxed">Notifications</p>
                     </li>
                     <!-- ... other list items ... -->
                  </ul>
               </div>

               <!-- Middle Column - Image (3 cols) -->
               <div class="lg:col-span-3 order-first lg:order-none flex justify-center my-12 lg:my-0">
                  <div
                     class="relative w-full aspect-square rounded-full bg-gradient-to-br from-[rgba(61,177,141,0.1)] to-[rgba(216,239,232,0.3)] p-4 md:p-8 flex items-center justify-center">
                     <img class="max-w-[400px] sm:max-w-[800px] animate-float" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/features-mockup.webp"
                        alt="App features">
                     <div class="absolute inset-0 rounded-full"></div>
                  </div>
               </div>

               <!-- Right Column - Sellers (2 cols) -->
               <div class="lg:col-span-2 bg-white p-8 rounded-3xl shadow-[0_10px_40px_rgba(158,216,198,0.3)]">
                  <div class="mb-8 text-center">
                     <span
                        class="inline-block bg-[rgba(61,177,141,1)] text-white px-6 py-3 rounded-full font-semibold text-lg shadow-lg">
                        For Sellers
                     </span>
                  </div>
                  <ul class="space-y-5">
                     <!-- List items same as before -->
                     <li class="flex items-start gap-4">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                        <p class="text-gray-700 text-lg leading-relaxed">Seller Registration and Profile Management</p>
                     </li>
                     <li class="flex items-start gap-4">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                        <p class="text-gray-700 text-lg leading-relaxed">Product Management</p>
                     </li>
                     <li class="flex items-start gap-4">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                        <p class="text-gray-700 text-lg leading-relaxed">Order Management</p>
                     </li>
                     <li class="flex items-start gap-4">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                        <p class="text-gray-700 text-lg leading-relaxed">Sales Analytics</p>
                     </li>
                     <li class="flex items-start gap-4">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                        <p class="text-gray-700 text-lg leading-relaxed">Customer Communication</p>
                     </li>
                     <li class="flex items-start gap-4">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/star-bullet.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                        <p class="text-gray-700 text-lg leading-relaxed">Promotions and Marketing</p>
                     </li>
                     <!-- ... other list items ... -->
                  </ul>
               </div>
            </div>
         </div>
      </section>

      <!-- Download Now Section -->
      <section class="grid grid-cols-1 lg:grid-cols-2 bg-white min-h-screen"
         style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/pattern-bg.svg'); background-size: cover; background-position: center;">
         <!-- Left Side -->
         <div class="flex flex-col justify-center p-4 flex-1 min-h-[500px] md:min-h-auto"
            style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/download-pattern.webp'); background-size: cover; background-position: center;">
            <div>
               <!-- Description -->
               <div class="max-w-xl mx-auto text-center">
                  <h2
                     class="text-4xl md:text-5xl font-semibold text-[rgba(30,88,70,1)] [text-shadow:_3px_3px_0_#7ECBB3]">
                     Download Now
                  </h2>
                  <div class="w-[90%] mx-auto mt-2">
                     <img class="w-full mx-auto max-w-[200px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/fancy-underline-two.webp" alt="vector">
                  </div>
                  <p class="text-[rgba(82,135,118,1)] text-xl mt-3">
                     Discover the joy of harvesting your own fruits and vegetables with Cueillette, your go-to app for
                     finding local pick-your-own farms and orchards. Download now to start your fresh and fun
                     agricultural adventure!
                  </p>
                  <div class="flex flex-col items-center justify-center sm:flex-row gap-4 mt-8">
                     <a class="hover:scale-[1.1] transition-all" href="https://play.google.com/store/apps/details?id=com.cueillette.store&hl=en-IN" target="_blank"
                        rel="noopener noreferrer">
                        <img class="max-w-[160px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/play-store-icon.svg" alt="play-store-icon">
                     </a>
                     <a class="hover:scale-[1.1] transition-all" href="https://apps.apple.com/rs/app/cueillette/id6446402746" target="_blank"
                        rel="noopener noreferrer">
                        <img class="max-w-[160px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/app-store-icon.svg" alt="app-store-icon">
                     </a>
                  </div>
               </div>
            </div>
         </div>
         <!-- Right Side -->
         <div id="mockup-section-2"
            class="relative flex justify-center items-center py-6 bg-[rgba(61,177,141,1)] flex-1">
            <img class="absolute bottom-0 w-full" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/download-mockup.webp" alt="overview-mockup">
         </div>
      </section>

      <!-- Client Testimonial Section -->
      <section class="py-20 bg-gradient-to-l from-[rgba(216,239,232,1)] to-[rgba(255,255,255,1)] relative"
         style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/pattern-bg.svg'); background-size: cover; background-position: center;">
         <img class="absolute left-0 top-32" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/curly-vector.svg" alt="curly-line">
         <div class="text-center">
            <h2 class="text-4xl md:text-5xl font-bold text-[rgba(30,88,70,1)]">Client Testimonial</h2>
            <div class="w-[90%] mx-auto mt-2">
               <img class="w-full mx-auto max-w-[150px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/fancy-underline.svg" alt="vector">
            </div>
            <p class="text-[rgba(61,177,141,1)] text-xl mt-2">User Stories that Inspire Change</p>
         </div>
         <div class="bg-[rgba(61,177,141,1)] w-[80%] sm:w-auto max-w-3xl mx-auto rounded-3xl mt-24">
            <div
               class="p-8 rotate-[-5deg] relative bottom-6 bg-gradient-to-l from-[rgba(190,229,217,1)] to-[rgba(255,255,255,1)] rounded-3xl border-2 border-dashed border-[rgba(61,177,141,1)]">
               <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/blockqoute-icon.svg" alt="blockqoute-icon">
               <p class="text-xl text-[rgba(20,59,47,1)]">
                  Partnering with <span class="text-[rgba(61,177,141,1)]">Cueillette</span> has been a
                  game-changer for our organic jam business. We now source the
                  freshest berries directly from local farms, ensuring top quality for our products. The app made it
                  easy to find and connect with reliable farms. Our customers have noticed the difference, and our sales
                  have skyrocketed!"
               </p>
            </div>
         </div>
         <img class="absolute right-0 bottom-16" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/curly-vector-two.svg" alt="curly-line">
      </section>

      <!-- CTA Section -->
      <section class="grid grid-cols-1 lg:grid-cols-2 bg-white min-h-[600px] pt-20"
         style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/pattern-bg.svg'); background-size: cover; background-position: center;">
         <!-- Left Side -->
         <div id="project-overview-section" class="flex flex-col justify-center p-4 flex-1 md:min-h-auto">

            <!-- Description -->
            <div class="max-w-xl mx-auto">
               <div class="flex items-start">
                  <p class="text-[rgba(30,88,70,1)] leading-relaxed text-4xl">
                     Discover the <span class="font-semibold">Joy of <a href="https://equitysofttechnologies.com/uk/portfolio/cuiellette-connecting-local-farms-and-gardens-for-fresh-sustainable-produce/" rel="noopener" class="text-[rgba(61,177,141,1)] font-bold">Fresh Harvests</a></span>
                     with Your Own <span class="font-semibold">Cueillette App!</span>
                  </p>
               </div>
               <div class="mt-8">
                  <button class="bg-[rgba(190,229,217,1)] rounded-2xl relative">
                     <a href="<?php echo get_site_url();?>/contact-us/" rel="noopener noreferrer"
                        class="bg-[rgba(0,116,105,1)] text-2xl text-white px-8 py-4 rounded-2xl font-medium shadow-lg hover:bg-[rgba(61,177,141,0.9)] transition duration-300">
                        Talk with us
                     </a>
                  </button>
               </div>
            </div>
         </div>
         <!-- Right Side Mockups -->
         <div class="h-full relative">
            <img class="absolute bottom-0 sm:right-0 " src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/half-ellipse.svg" alt="half-ellipse">
            <img class="relative sm:absolute bottom-0 lg:right-0 max-w-[400px] lg:max-w-[700px]"
               src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/cta-mockup.webp" alt="mobile-mockup">
         </div>
      </section>

      <!-- Design System Section -->
      <section class="py-20 bg-[rgba(51,147,117,0.9)] bg-blend-multiply text-white"
         style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/pattern-bg.svg'); background-size: cover; background-position: center;">
         <div class="container mx-auto mb-8 max-w-[90%]">
            <h2 class="text-4xl md:text-5xl font-bold">Design System</h2>
         </div>
         <div class="container mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 items-center max-w-[90%]">
            <div class="flex flex-col space-y-10">
               <!-- Heading -->
               <!-- Color Swatches -->
               <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                  <!-- Light Carmine Pink -->
                  <div class="bg-[#FDF3F3] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#007469]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">Light Carmine Pink</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">ED6F6D<br>RGBA(237, 111, 109, 1)</p>
                     </div>
                  </div>

                  <!-- White -->
                  <div class="bg-[#FDF3F3] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#0B3142]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">White</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#FFFFFF<br>RGBA(1, 1, 1, 1)</p>
                     </div>
                  </div>

                  <!-- Silver Chalice -->
                  <div class="bg-[#FDF3F3] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#FAEEEA]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">Silver Chalice</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#ADABAB<br>RGBA(173, 171, 171, 1)</p>
                     </div>
                  </div>

                  <!-- Raisin Black -->
                  <div class="bg-[#FDF3F3] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#3DB18D]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">Raisin Black</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#272A25<br>RGBA(39, 36, 37, 1)</p>
                     </div>
                  </div>
               </div>

               <!-- Color Gradients -->
               <div class="mt-8">
                  <div class="grid sm:grid-cols-10">
                     <div class="w-full h-24 bg-[#D8EFE8]"></div>
                     <div class="w-full h-24 bg-[#BEE5D9]"></div>
                     <div class="w-full h-24 bg-[#9ED8C6]"></div>
                     <div class="w-full h-24 bg-[#7ECBB3]"></div>
                     <div class="w-full h-24 bg-[#5DBEA0]"></div>
                     <div class="w-full h-24 bg-[#339375]"></div>
                     <div class="w-full h-24 bg-[#29765E]"></div>
                     <div class="w-full h-24 bg-[#1E5846]"></div>
                     <div class="w-full h-24 bg-[#113227]"></div>
                     <div class="w-full h-24 bg-[#0C231C]"></div>
                  </div>

                  <div class="grid sm:grid-cols-10 mt-8">
                     <div class="w-full h-24 bg-[#CED6D9]"></div>
                     <div class="w-full h-24 bg-[#AEBAC0]"></div>
                     <div class="w-full h-24 bg-[#8598A0]"></div>
                     <div class="w-full h-24 bg-[#4D6975]"></div>
                     <div class="w-full h-24 bg-[#345361]"></div>
                     <div class="w-full h-24 bg-[#092937]"></div>
                     <div class="w-full h-24 bg-[#07212C]"></div>
                     <div class="w-full h-24 bg-[#051821]"></div>
                     <div class="w-full h-24 bg-[#041016]"></div>
                     <div class="w-full h-24 bg-[#020A0D]"></div>
                  </div>
               </div>
            </div>

            <!-- Typography Section -->
            <div class="flex items-center justify-center mt-8 lg:mt-0">
               <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/theme-font.webp" alt="Typography" class="w-full max-w-lg">
            </div>
         </div>
      </section>


   </main>
</body>

</html>