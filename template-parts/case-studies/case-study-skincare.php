<?php
/**
 * Template Name: Case Study Lisa
 */
//get_header();
?>
<html>

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
   <script> window.FontAwesomeConfig = { autoReplaceSvg: 'nest' };</script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous"
      referrerpolicy="no-referrer"></script>
   <style>
      ::-webkit-scrollbar {
         display: none;
      }
   </style>
   <title>Smart Skincare AI Case Study | Lisa Chatbot Solution</title>
   <meta name="description" content="Explore how the Lisa AI-powered skincare chatbot analyzes skin issues, offers personalized advice, and links recommendations to product catalogs for sales uplift."/>
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
      rel="stylesheet">
   <link rel="icon" href="<?php echo get_site_url();?>/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-32x32.png" sizes="32x32" />
   <link rel="icon" href="<?php echo get_site_url();?>/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-192x192.png" sizes="192x192" />
   <link rel="apple-touch-icon" href="<?php echo get_site_url();?>/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-180x180.png" />
   <style>
      body {
         font-family: "Montserrat", sans-serif;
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
       <?php //wp_head(); ?>
</head>

<body>
   <main>
      <section class="overflow-hidden">
         <div
            class="relative backdrop-blur-xl bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/10/hero-bg-pattern.png'),linear-gradient(to_bottom,rgba(253,205,178,1),rgba(255,235,224,1))] bg-cover py-10">
            <div
               class="lg:h-full lg:min-h-screen container w-[90%] mx-auto flex gap-10 flex-col lg:flex-row justify-between">
               <div class="lg:w-[50%] flex flex-col items-center justify-center mx-auto h-full">
                  <div
                     class="backdrop-blur-[2px] lg:p-10 text-center text-black z-10 flex flex-col items-center justify-center max-w-3xl rounded-xl">
                     <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/lisa-logo.svg"
                        alt="Lisa Logo" class="">
                     <h1 class="text-3xl lg:text-5xl font-semibold">
                        Smart Skincare with <br />
                        <span class="text-[rgba(225,127,72,1)]">Lisa AI-Powered Chatbot</span> <br> for Accurate
                        Solutions
                     </h1>
                     <p class="text-black/80 mt-6">Lisa is an AI-powered skincare chatbot that helps users identify skin
                        concerns
                        like acne, dryness, and
                        pigmentation. It provides helpful skincare tips to engage users and recommends the right
                        products
                        to
                        boost sales for businesses.</p>
                  </div>
               </div>
               <div
                  class="w-full h-full top-20 bg-white/50 lg:w-[50%] lg:rotate-[-10deg] lg:scale-[1.2] flex items-center justify-center relative lg:left-20 group lg:hover:translate-y-[500px] lg:hover:rotate-0 transition-all duration-500">
                  <img
                     class="w-full max-w-[150px] -translate-y-20 sm:max-w-[180px] lg:max-w-[200px] lg:max-w-[250px] lg:rotate-[10deg] lg:group-hover:rotate-0 lg:group-hover:-translate-y-[400px] transition-all duration-500"
                     src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/mobile-mockup-scaled.png" alt="mobile mockup">
               </div>
            </div>
         </div>
      </section>

      <!-- Lisa's Challenge Section -->
      <section class="relative bg-[rgba(255,249,245,1)] overflow-hidden">
         <div class="flex flex-col-reverse gap-10 lg:flex-row py-10 md:py-20 container w-[90%] mx-auto">
            <div class="lg:w-1/2 flex flex-col backdrop-blur-[2px] bg-[rgba(255,249,245,0.8)] z-[1]">

               <p class="text-gray-800 font-semibold mb-6 text-xl">For Lisa, the challenge was clear:</p>

               <ul class="list-disc pl-6 text-gray-700 mb-6 text-lg space-y-4">
                  <li class="flex items-start gap-3">
                     <i class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1"></i>
                     <span>
                        How do we make skincare advice simple, accurate, and accessible for everyone, not
                        just experts?
                     </span>
                  </li>
                  <li class="flex items-start gap-3">
                     <i class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1"></i>
                     <span>
                        How can we ensure the chatbot stays focused only on skincare, avoiding unrelated
                        topics?
                     </span>
                  </li>
                  <li class="flex items-start gap-3">
                     <i class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1"></i>
                     <span>
                        And most importantly, how do we build trust by giving reliable recommendations
                        that
                        match each person’s unique needs while also helping businesses boost product sales?
                     </span>
                  </li>
               </ul>

               <p class="text-gray-700 text-lg">
                  This is where Lisa’s AI-powered chatbot stepped in combining intelligent skin
                  analysis, bilingual communication, and personalized product mapping to transform skincare guidance
                  into a
                  trusted, interactive experience.
               </p>
            </div>
            <div class="lg:w-1/2 backdrop-blur-[2px] bg-[rgba(255,249,245,0.8)] z-[1] p-3">
               <h2 class="text-4xl md:text-5xl font-bold mb-6">
                  Lisa’s Challenge: <br>
                  <span class="text-[rgba(225,127,72,1)]">Making Skincare Simple and Accurate</span>
               </h2>

               <p class="text-gray-700 text-lg">
                  Everyone wants healthy, glowing skin but not everyone knows which products are right for them.
                  People often face issues like acne, dryness, or pigmentation and end up confused by the overwhelming
                  number of options in the market. Wrong choices not only waste money but can also harm the skin.
               </p>
            </div>
         </div>
         <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/cosmetic-instruments.png" alt="Lisa's Challenge"
            class="object-cover absolute -bottom-30 -right-20 max-w-lg rotate-[-80deg]" />
      </section>

      <!-- Our Process Section -->
      <section class="w-full py-10 md:py-20 relative">
         <div class="container mx-auto w-[90%] z-[2] relative">
            <div class="max-w-2xl mx-auto text-center pb-10">
               <h2 class="text-5xl font-bold text-[rgba(225,127,72,1)]">
                  Our Process
               </h2>
            </div>
            <div class="space-y-20">
               <div
                  class="flex flex-col md:flex-row justify-between gap-10 shadow-sm border-t-6 rounded-xl group border-[rgba(225,127,72,1)] transition-all duration-500 sticky top-10 backdrop-blur-md bg-white/70 p-4">
                  <div class="md:max-w-[50%] px-10 py-10 md:py-20 flex flex-col w-full items-center justify-center">
                     <!-- <h2
                        class="text-9xl font-bold text-gray-300 group-hover:text-[rgba(225,127,72,1)] text-center transition-all duration-500">
                        1
                     </h2> -->
                     <img class="sm:max-w-md" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/conceptualization-scaled.jpg" alt="conceptualization">
                  </div>
                  <div class="md:px-10 py-10 md:py-20 md:max-w-[50%]">
                     <p
                        class="text-gray-400 font-semibold mb-6 text-xl group-hover:text-[rgba(225,127,72,1)] transition-all duration-500">
                        Conceptualization</p>
                     <ul class="pl-0 text-gray-700 mb-4 text-lg space-y-6">
                        <li class="flex items-start gap-3">
                           <i
                              class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1 group-hover:scale-[1.3] group-hover:-translate-x-3 transition-all duration-500"></i>
                           <span>
                              How do we make skincare advice simple, accurate, and accessible for
                              everyone,
                              not just experts?
                           </span>
                        </li>

                        <li class="flex items-start gap-3">
                           <i
                              class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1 group-hover:scale-[1.3] group-hover:-translate-x-3 transition-all duration-500"></i>
                           <span>
                              How can we ensure the chatbot stays focused only on skincare, avoiding
                              unrelated
                              topics?
                           </span>
                        </li>

                        <li class="flex items-start gap-3">
                           <i
                              class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1 group-hover:scale-[1.3] group-hover:-translate-x-3 transition-all duration-500"></i>
                           <span>
                              And most importantly, how do we build trust by giving reliable
                              recommendations
                              that match each person’s unique needs while also helping businesses boost product sales?
                           </span>
                        </li>
                     </ul>

                  </div>
               </div>
               <div
                  class="flex flex-col-reverse md:flex-row justify-between gap-10 shadow-sm border-t-6 rounded-xl group border-[rgba(225,127,72,1)] transition-all duration-500 sticky top-18 backdrop-blur-md bg-white/70 p-4">
                  <div class="md:px-10 py-10 md:py-20 md:max-w-[50%]">
                     <p
                        class="text-gray-400 font-semibold mb-6 text-xl group-hover:text-[rgba(225,127,72,1)] transition-all duration-500">
                        Design</p>
                     <ul class="pl-0 text-gray-700 mb-4 text-lg space-y-6">
                        <li class="flex items-start gap-3">
                           <i
                              class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1 group-hover:scale-[1.3] group-hover:-translate-x-3 transition-all duration-500"></i>
                           <span>
                              Built a clean and intuitive chatbot interface with simple conversational flows.
                           </span>
                        </li>

                        <li class="flex items-start gap-3">
                           <i
                              class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1 group-hover:scale-[1.3] group-hover:-translate-x-3 transition-all duration-500"></i>
                           <span>
                              Focused on skincare-only responses to build trust and avoid irrelevant queries.
                           </span>
                        </li>

                        <!-- <li class="flex items-start gap-3">
                           <i
                              class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1 group-hover:scale-[1.3] group-hover:-translate-x-3 transition-all duration-500"></i>
                           <span>
                              And most importantly, how do we <strong>build trust</strong> by giving reliable
                              recommendations
                              that match each person’s unique needs while also helping businesses boost product sales?
                           </span>
                        </li> -->
                     </ul>

                  </div>
                  <div class="md:max-w-[50%] px-10 py-10 md:py-20 flex flex-col w-full items-center justify-center">
                     <!-- <h2
                        class="text-9xl font-bold text-gray-300 text-center group-hover:text-[rgba(225,127,72,1)] text-center transition-all duration-500">
                        2
                     </h2> -->
                     <img class="sm:max-w-md" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ui-ux-design-lisa.jpg" alt="ui-ux-design">
                  </div>
               </div>
               <div
                  class="flex flex-col md:flex-row justify-between gap-10 shadow-sm border-t-6 rounded-xl group border-[rgba(225,127,72,1)] transition-all duration-500 sticky top-24 backdrop-blur-md bg-white/70 p-4">
                  <div class="md:max-w-[50%] px-10 py-10 md:py-20 flex flex-col w-full items-center justify-center">
                     <!-- <h2
                        class="text-9xl font-bold text-gray-300 text-center group-hover:text-[rgba(225,127,72,1)] text-center transition-all duration-500">
                        3
                     </h2> -->
                     <img class="sm:max-w-md" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/development-scaled.jpg" alt="development">
                  </div>
                  <div class="md:px-10 py-10 md:py-20 md:max-w-[50%]">
                     <p
                        class="text-gray-400 font-semibold mb-6 text-xl group-hover:text-[rgba(225,127,72,1)] transition-all duration-500">
                        Development</p>
                     <ul class="pl-0 text-gray-700 mb-4 text-lg space-y-6">
                        <li class="flex items-start gap-3">
                           <i
                              class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1 group-hover:scale-[1.3] group-hover:-translate-x-3 transition-all duration-500"></i>
                           <span>
                              Trained AI with verified dermatology datasets for accurate skin issue recognition.
                           </span>
                        </li>

                        <li class="flex items-start gap-3">
                           <i
                              class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1 group-hover:scale-[1.3] group-hover:-translate-x-3 transition-all duration-500"></i>
                           <span>
                              Integrated product catalogs so solutions directly link to the client’s offerings.
                           </span>
                        </li>

                        <li class="flex items-start gap-3">
                           <i
                              class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1 group-hover:scale-[1.3] group-hover:-translate-x-3 transition-all duration-500"></i>
                           <span>
                              Added personalization logic to recommend products based on individual concerns.
                           </span>
                        </li>
                     </ul>

                  </div>
               </div>
               <div
                  class="flex flex-col-reverse md:flex-row justify-between gap-10 shadow-sm border-t-6 rounded-xl group border-[rgba(225,127,72,1)] transition-all duration-500 sticky top-32 backdrop-blur-md bg-white/70 p-4">
                  <div class="md:px-10 py-10 md:py-20 md:max-w-[50%]">
                     <p
                        class="text-gray-400 font-semibold mb-6 text-xl group-hover:text-[rgba(225,127,72,1)] transition-all duration-500">
                        Deployment</p>
                     <ul class="pl-0 text-gray-700 mb-4 text-lg space-y-6">
                        <li class="flex items-start gap-3">
                           <i
                              class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1 group-hover:scale-[1.3] group-hover:-translate-x-3 transition-all duration-500"></i>
                           Deployed the chatbot across digital channels (website and mobile).
                           </span>
                        </li>

                        <li class="flex items-start gap-3">
                           <i
                              class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1 group-hover:scale-[1.3] group-hover:-translate-x-3 transition-all duration-500"></i>
                           <span>
                              Integrated secure payment gateways for seamless checkout.
                           </span>
                        </li>

                        <li class="flex items-start gap-3">
                           <i
                              class="fas fa-arrow-right text-[rgba(225,127,72,1)] mt-1 group-hover:scale-[1.3] group-hover:-translate-x-3 transition-all duration-500"></i>
                           <span>
                              Optimized analytics to track user queries, engagement, and product sales.
                           </span>
                        </li>
                     </ul>

                  </div>
                  <div class="md:max-w-[50%] px-10 py-10 md:py-20 flex flex-col w-full items-center justify-center">
                     <!-- <h2
                        class="text-9xl font-bold text-gray-300 text-center group-hover:text-[rgba(225,127,72,1)] text-center transition-all duration-500">
                        4
                     </h2> -->
                     <img class="sm:max-w-md" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/deployment-scaled.jpg" alt="deployment">
                  </div>
               </div>
            </div>
         </div>
         <img class="bottom-0 max-w-xs sm:max-w-lg absolute" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/skincare-illustration-scaled.png"
            alt="skincare-illustration">
      </section>

      <!-- Project Challenges & Solutions Section -->
      <section class="bg-gray-50 py-10 md:py-20">
         <div class="container mx-auto w-[90%]">
            <div class="grid md:grid-cols-3 gap-10">

               <!-- Left side (sticky title & description) -->
               <div
                  class="md:col-span-1 bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/10/human-ai-robo.png'),linear-gradient(to_bottom,rgba(253,205,178,1),rgba(255,235,224,1))] bg-center min-h-[500px]">
                  <div class="sticky top-24 bg-white/30 backdrop-blur-sm p-4">
                     <h2 class="text-4xl font-bold mb-4">
                        Project <span class="text-[rgba(225,127,72,1)]">Challenges</span> & Solutions
                     </h2>
                     <p class="text-gray-600 text-lg">
                        How we solved key problems in building an AI-powered skincare chatbot balancing user
                        trust, focus, and product integration across multiple platforms.
                     </p>
                  </div>
               </div>

               <!-- Right side (scrollable content) -->
               <div class="md:col-span-2 space-y-8">
                  <!-- Card 1 -->
                  <div class="bg-white p-6">
                     <h3 class="text-xl font-semibold text-black mb-2">
                        Challenge 1: Simplifying Skincare Advice for Everyone
                     </h3>
                     <p class="text-gray-700 mb-4">
                        Skincare guidance can be overwhelming for beginners.
                     </p>
                     <div class="border-t pt-3">
                        <h4 class="font-semibold text-green-600">Solution</h4>
                        <p class="text-gray-700 mt-1">
                           Designed clear user journeys from identifying skin concerns to receiving personalized
                           solutions and making purchases. Adaptive AI prompts make the experience simple and intuitive.
                        </p>
                     </div>
                  </div>

                  <!-- Card 2 -->
                  <div class="bg-white p-6">
                     <h3 class="text-xl font-semibold text-black mb-2">
                        Challenge 2: Keeping the Chatbot Skincare-Focused
                     </h3>
                     <p class="text-gray-700 mb-4">
                        Risk of chatbot drifting into irrelevant or unrelated conversations.
                     </p>
                     <div class="border-t pt-3">
                        <h4 class="font-semibold text-green-600">Solution</h4>
                        <p class="text-gray-700 mt-1">
                           Implemented strict domain control to ensure the chatbot only responds to skincare-related
                           queries.
                        </p>
                     </div>
                  </div>

                  <!-- Card 3 -->
                  <div class="bg-white p-6">
                     <h3 class="text-xl font-semibold text-black mb-2">
                        Challenge 3: Building Trust with Accurate Recommendations
                     </h3>
                     <p class="text-gray-700 mb-4">
                        Users need reliable guidance for their unique skin needs.
                     </p>
                     <div class="border-t pt-3">
                        <h4 class="font-semibold text-green-600">Solution</h4>
                        <p class="text-gray-700 mt-1">
                           Trained AI on verified dermatology datasets to recognize skin issues accurately. Personalized
                           logic matches each user’s concerns with suitable products for reliable guidance.
                        </p>
                     </div>
                  </div>

                  <!-- Card 4 -->
                  <div class="bg-white p-6">
                     <h3 class="text-xl font-semibold text-black mb-2">
                        Challenge 4: Integrating Product Sales Seamlessly
                     </h3>
                     <p class="text-gray-700 mb-4">
                        Users should be able to purchase products without leaving the chatbot.
                     </p>
                     <div class="border-t pt-3">
                        <h4 class="font-semibold text-green-600">Solution</h4>
                        <p class="text-gray-700 mt-1">
                           Linked chatbot recommendations directly to the client’s product catalog and integrated secure
                           payment gateways to allow seamless purchases.
                        </p>
                     </div>
                  </div>

                  <!-- Card 5 -->
                  <div class="bg-white p-6">
                     <h3 class="text-xl font-semibold text-black mb-2">
                        Challenge 5: Supporting a Wide Audience Across Platforms
                     </h3>
                     <p class="text-gray-700 mb-4">
                        Users access the chatbot from web, mobile, and social channels in different languages.
                     </p>
                     <div class="border-t pt-3">
                        <h4 class="font-semibold text-green-600">Solution</h4>
                        <p class="text-gray-700 mt-1">
                           Deployed the chatbot across web, mobile, and social channels with bilingual support.
                           Analytics track engagement, user queries, and product sales for continuous improvement.
                        </p>
                     </div>
                  </div>
               </div>

            </div>
         </div>
      </section>

      <!-- Tech Stack Used Section -->
      <section class="py-10 md:py-20">
         <div class="max-w-2xl mx-auto text-center pb-10 mb-20">
            <h2 class="text-5xl font-bold text-[rgba(225,127,72,1)]">
               Tech Stack Used
            </h2>
         </div>
         <div
            class="container w-[90%] mx-auto px-2 grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <div
               class="group w-full max-w-xs mx-auto h-[160px] xs:h-[180px] sm:h-[200px] flex flex-col gap-4 items-center justify-center p-4 shadow-sm transition-all duration-500 border border-transparent hover:bg-[rgba(255,249,245,1)] rounded-xl">
               <img
                  class="max-w-[100px] xs:max-w-[120px] sm:max-w-[150px] group-hover:scale-[1.1] group-hover:rotate-[-3deg] group-hover:-translate-y-10 sm:group-hover:-translate-y-14 opacity-70 group-hover:opacity-100 transition-all duration-500"
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/flutter-icon.svg" alt="Flutter">
               <b
                  class="opacity-0 group-hover:opacity-100 group-hover:-translate-y-4 sm:group-hover:-translate-y-8 transition-all duration-500 text-[rgba(225,127,72,1)] text-lg sm:text-xl">Flutter</b>
            </div>
            <div
               class="group w-full max-w-xs mx-auto h-[160px] xs:h-[180px] sm:h-[200px] flex flex-col gap-4 items-center justify-center p-4 shadow-sm transition-all duration-500 border border-transparent hover:bg-[rgba(255,249,245,1)] rounded-xl">
               <img
                  class="max-w-[100px] xs:max-w-[120px] sm:max-w-[150px] group-hover:scale-[1.1] group-hover:rotate-[-3deg] group-hover:-translate-y-10 sm:group-hover:-translate-y-14 opacity-70 group-hover:opacity-100 transition-all duration-500"
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/react-icon.svg" alt="React">
               <b
                  class="opacity-0 group-hover:opacity-100 group-hover:-translate-y-4 sm:group-hover:-translate-y-8 transition-all duration-500 text-[rgba(225,127,72,1)] text-lg sm:text-xl">React</b>
            </div>
            <div
               class="group w-full max-w-xs mx-auto h-[160px] xs:h-[180px] sm:h-[200px] flex flex-col gap-4 items-center justify-center p-4 shadow-sm transition-all duration-500 border border-transparent hover:bg-[rgba(255,249,245,1)] rounded-xl">
               <img
                  class="max-w-[100px] xs:max-w-[120px] sm:max-w-[150px] group-hover:scale-[1.1] group-hover:rotate-[-3deg] group-hover:-translate-y-10 sm:group-hover:-translate-y-14 opacity-70 group-hover:opacity-100 transition-all duration-500"
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/flask-icon.svg" alt="Flask">
               <b
                  class="opacity-0 group-hover:opacity-100 group-hover:-translate-y-4 sm:group-hover:-translate-y-8 transition-all duration-500 text-[rgba(225,127,72,1)] text-lg sm:text-xl">Flask</b>
            </div>
            <div
               class="group w-full max-w-xs mx-auto h-[160px] xs:h-[180px] sm:h-[200px] flex flex-col gap-4 items-center justify-center p-4 shadow-sm transition-all duration-500 border border-transparent hover:bg-[rgba(255,249,245,1)] rounded-xl">
               <img
                  class="max-w-[100px] xs:max-w-[120px] sm:max-w-[150px] group-hover:scale-[1.1] group-hover:rotate-[-3deg] group-hover:-translate-y-10 sm:group-hover:-translate-y-14 opacity-70 group-hover:opacity-100 transition-all duration-500"
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/openai-icon.svg" alt="OpenAI">
               <b
                  class="opacity-0 group-hover:opacity-100 group-hover:-translate-y-4 sm:group-hover:-translate-y-8 transition-all duration-500 text-[rgba(225,127,72,1)] text-lg sm:text-xl">Open
                  AI</b>
            </div>
         </div>
         <style>
            @media (max-width: 400px) {
               .max-w-xs {
                  max-width: 95vw !important;
               }
            }
         </style>
      </section>
      <!-- Testimonials Section -->
      <section class="py-10 md:py-20 relative bg-[rgba(255,249,245,1)]">
         <div class="max-w-2xl mx-auto text-center mb-10 sm:mb-20">
            <h2 class="text-5xl font-bold text-[rgba(225,127,72,1)]">
               Client Testimonials
            </h2>
         </div>

         <div class="container w-[90%] mx-auto relative">
            <!-- Grid background -->
            <div class="grid grid-cols-1 sm:grid-cols-3">
               <img class="rounded-xl sm:rounded-none" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ai-woman-robo.png" alt="">
               <img class="hidden sm:block" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ai-woman-robo-two.png" alt="">
               <img class="hidden sm:block" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ai-woman-robo-three.png" alt="">
            </div>

            <!-- Glassmorphism Testimonial Box -->
            <div
               class="group overflow-hidden absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2
             bg-white/20 backdrop-blur-sm shadow-lg
             rounded-2xl p-8 w-[90%] sm:w-sm md:w-auto md:max-w-xl text-center z-20 border-t-4 border-t-transparent hover:border-t-[rgba(225,127,72,1)] transition-all duration-500">
               <p class="sm:text-lg text-white/80 italic mb-4">
                  “This AI-powered skincare chatbot completely changed how I shop for skincare. It’s
                  simple, reliable, and feels like talking to a real expert.”
               </p>
               <h4 class="text-lg sm:text-xl font-semibold text-[rgba(225,127,72,1)]">
                  Lisa, Verified Client
               </h4>
               <div
                  class="rounded-full h-1 w-4 group-hover:w-[30%] mt-2 mx-auto bg-[rgba(225,127,72,1)] transition-all duration-500 relative group-hover:translate-y-0" />
            </div>
         </div>
      </section>

      <section
         class="py-10 md:py-20 bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/10/hero-bg-pattern.png'),linear-gradient(to_bottom,rgba(253,205,178,1),rgba(255,235,224,1))] bg-cover bg-center">
         <div class="container w-[90%] mx-auto">
            <div
               class="flex flex-col items-center justify-center text-center p-10 rounded-2xl relative overflow-hidden">

               <!-- Content -->
               <div class="max-w-3xl relative z-10">
                  <h2 class="text-3xl md:text-5xl font-bold text-black mb-6">
                     <span class="text-[rgba(225,127,72,1)]">Smarter Skincare</span> Starts Here
                  </h2>
                  <p class="text-black/80 mb-8 text-lg md:text-xl">
                     Lisa is an AI-powered skincare chatbot that helps you identify skin concerns like acne, dryness,
                     and pigmentation. Get trusted recommendations and personalized solutions all in one chat.
                  </p>

                  <!-- CTA Buttons -->
                  <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                     <a href="<?php echo get_site_url();?>/contact-us/"
                        class="px-8 py-3 rounded-full bg-[rgba(225,127,72,1)] text-white font-semibold shadow-lg hover:bg-[rgba(225,127,72,0.9)] transition">
                        Contact Us
                     </a>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- Design System Section -->
      <section class="py-10 md:py-20 bg-[url(./assets/overview-bg.webp)] bg-cover bg-center">
         <div class="container mx-auto mb-8 w-[90%]">
            <h2 class="text-4xl md:text-5xl font-bold">Design System</h2>
         </div>
         <div class="container mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 items-center w-[90%]">
            <div class="flex flex-col space-y-10">
               <!-- Heading -->
               <!-- Color Swatches -->
               <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                  <!-- Timberwolf -->
                  <div class="bg-[rgba(255,255,255,1)] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#DDD5D0]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">Timberwolf</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#DDD5D0<br>RGBA(221,213,208,1)]</p>
                     </div>
                  </div>

                  <!-- Soft Peach -->
                  <div class="bg-[rgba(255,255,255,1)] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#F2EDEA]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">Soft Peach</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#F2EDEA<br>RGBA(242,237,234,1)</p>
                     </div>
                  </div>

                  <!-- Spring Wood -->
                  <div class="bg-[rgba(255,255,255,1)] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#F9F6F4]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">Spring Wood</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#F9F6F4<br>RGBA(249,246,244,1)</p>
                     </div>
                  </div>

                  <!-- Black -->
                  <div class="bg-[rgba(255,255,255,1)] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#000000]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">Black</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#000000<br>RGBA(0,0,0,1)</p>
                     </div>
                  </div>
               </div>

               <!-- Color Gradients -->
               <div class="mt-8">
                  <div class="grid sm:grid-cols-10">
                     <div class="w-full h-24 bg-[#F7F3F2]"></div>
                     <div class="w-full h-24 bg-[#F0EAE7]"></div>
                     <div class="w-full h-24 bg-[#DACBC3]"></div>
                     <div class="w-full h-24 bg-[#C3AA9E]"></div>
                     <div class="w-full h-24 bg-[#AA857A]"></div>
                     <div class="w-full h-24 bg-[#996D62]"></div>
                     <div class="w-full h-24 bg-[#8C5D57]"></div>
                     <div class="w-full h-24 bg-[#724B49]"></div>
                     <div class="w-full h-24 bg-[#4A3434]"></div>
                     <div class="w-full h-24 bg-[#271C1C]"></div>
                  </div>

                  <div class="grid sm:grid-cols-10 mt-8">
                     <div class="w-full h-24 bg-[#F8F7F6]"></div>
                     <div class="w-full h-24 bg-[#F0EEEB]"></div>
                     <div class="w-full h-24 bg-[#E5DFDC]"></div>
                     <div class="w-full h-24 bg-[#D9CFCA]"></div>
                     <div class="w-full h-24 bg-[#B9A99F]"></div>
                     <div class="w-full h-24 bg-[#9F8B80]"></div>
                     <div class="w-full h-24 bg-[#877266]"></div>
                     <div class="w-full h-24 bg-[#6E5C53]"></div>
                     <div class="w-full h-24 bg-[#5B4D46]"></div>
                     <div class="w-full h-24 bg-[#28221F]"></div>
                  </div>
               </div>
            </div>

            <!-- Typography Section -->
            <div class="flex items-center justify-center mt-8 lg:mt-0">
               <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/design-system.png" alt="Typography" class="w-full max-w-lg">
            </div>
         </div>
      </section>

   </main>
</body>

</html>