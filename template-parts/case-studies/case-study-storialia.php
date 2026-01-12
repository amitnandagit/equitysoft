<?php
/**
 * Template Name: Case Study Storialia
 */
//get_header();
?>

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
   <script>
      tailwind.config = {
         theme: {
            extend: {
               fontFamily: {
                  sans: ['Inter', 'sans-serif']
               }
            }
         }
      };
   </script>
   <script> window.FontAwesomeConfig = { autoReplaceSvg: 'nest' };</script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous"
      referrerpolicy="no-referrer"></script>
   <style>
      ::-webkit-scrollbar {
         display: none;
      }
   </style>
   <title>Storialia: AI-Driven Storytelling Platform</title>
   <meta name="description" content="Explore how Storialia uses AI to transform personal stories into beautifully designed digital and print books through smart chat interviews and customization."/>
   <meta name="robots" content="follow, index"/>
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link
      href="https://fonts.googleapis.com/css2?family=Limelight&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet">
   <link rel="icon" href="<?php echo get_site_url();?>/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-32x32.png" sizes="32x32" />
   <link rel="icon" href="<?php echo get_site_url();?>/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-192x192.png" sizes="192x192" />
   <link rel="apple-touch-icon" href="<?php echo get_site_url();?>/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-180x180.png" />
   <style>
      body {
         font-family: "Poppins", sans-serif;
      }

      .limelight-font {
         font-family: "Limelight", sans-serif;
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

      @keyframes bounce {

         0%,
         100% {
            transform: translateY(0) rotate(0deg);
         }

         25% {
            transform: translateY(-10px) rotate(5deg);
         }

         75% {
            transform: translateY(-5px) rotate(-3deg);
         }
      }

      @keyframes wiggle {

         0%,
         100% {
            transform: rotate(0deg) scale(1);
         }

         25% {
            transform: rotate(3deg) scale(1.05);
         }

         75% {
            transform: rotate(-3deg) scale(0.95);
         }
      }

      .animate-bounce-slow {
         animation: bounce 4s ease-in-out infinite;
      }

      .animate-wiggle {
         animation: wiggle 3s ease-in-out infinite;
      }

      /* Preserve Font Awesome icons */
      .fa,
      .fas,
      .far,
      .fal,
      .fab {
         font-family: "Font Awesome 6 Free", "Font Awesome 6 Brands" !important;
      }

      @keyframes loop {
         0% {
            transform: translateY(0);
         }

         100% {
            transform: translateY(-100%);
         }
      }

      @keyframes loopReverse {
         0% {
            transform: translateY(-100%);
         }

         100% {
            transform: translateY(0);
         }
      }

      .inner {
         animation-timing-function: linear;
         animation-iteration-count: infinite;
         animation-duration: 40s;
      }

      .inner-up {
         animation-name: loop;
      }

      .inner-down {
         animation-name: loopReverse;
      }
   </style>
</head>

<body>
   <main>
      <section
         class="relative overflow-hidden bg-linear-to-b bg-[linear-gradient(rgba(79,195,247,0.4),rgba(249,250,251,0.7)),url('<?php echo get_site_url();?>/wp-content/uploads/2025/10/hero-bg.svg')] bg-cover bg-center">
         <!-- <img class="absolute inset-0 -z-10 max-w-xl" src="./hero-pattern.png" alt="bg-pattern"> -->
         <div class="relative">
            <div
               class="xl:min-h-screen container w-[90%] mx-auto pt-10 flex gap-10 flex-col items-center justify-between">
               <img
                  class="absolute rounded-full bottom-70 right-10 md:top-20 md:left-10 max-w-[100px] md:max-w-[150px] animate-float"
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/main-logo.png" alt="logo">
               <div>
                  <div class="max-w-4xl p-6 gap-4">
                     <h1 class="limelight-font font-medium text-4xl md:text-6xl text-[rgba(9,47,72,1)] text-center">
                        A story, <span class="text-[rgba(79,195,247,1)]"> a life… </span><br> <span
                           class="text-[rgba(79,195,247,1)]"> a book</span> forever
                     </h1>
                  </div>

                  <div class="p-[2px] rounded-3xl">
                     <div class="w-fit mx-auto flex gap-4 rounded-3xl p-4">
                        <!-- Figma -->
                        <div
                           class="sm:w-20 sm:h-20 rounded flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg backdrop-blur-[2px] shadow-sm">
                           <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/figma-icon-1.svg"
                              alt="figma-icon" class="max-w-16">
                        </div>

                        <!-- Adobe Photoshop -->
                        <div
                           class="sm:w-20 sm:h-20 rounded flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg backdrop-blur-[2px] shadow-sm">
                           <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/photoshop-icon.svg"
                              alt="photoshop-icon" class="max-w-16">
                        </div>

                        <!-- Adobe Illustrotor -->
                        <div
                           class="sm:w-20 sm:h-20 rounded flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg backdrop-blur-[2px] shadow-sm">
                           <img
                              src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/adobe-illustrator-icon.svg"
                              alt="adobe-illustrator-icon" class="max-w-16">
                        </div>

                        <!-- Protopie Icon -->
                        <div
                           class="sm:w-20 sm:h-20 rounded flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg backdrop-blur-[2px] shadow-sm">
                           <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/protopie-icon.svg"
                              alt="protopie-icon" class="max-w-16">
                        </div>
                     </div>
                  </div>
               </div>

               <div class="sm:flex sm:justify-between sm:gap-4 relative bottom-0">
                  <div class="relative flex items-end">
                     <img class="w-56 md:w-full xl:max-w-xs"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/hero-mobile-mockup.png"
                        alt="mobile-mockup">
                  </div>
                  <div class="relative hidden md:flex items-end">
                     <img class="w-full xl:max-w-4xl hidden md:block"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/hero-mockup-two-scaled.png"
                        alt="mobile mockup">
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- Overview Section -->
      <section
         class="relative overflow-hidden bg-[linear-gradient(135deg,rgba(0,0,0,0.2),rgba(0,0,0,0.2)),url('https://equitysofttechnologies.com/wp-content/uploads/2025/10/hero-bg-1.png')] bg-cover  bg-center">
         <div class="flex flex-col-reverse gap-10 lg:flex-row justify-center py-10 md:py-20 container w-[90%] mx-auto">
            <!-- <div class="relative">
               <img class="lg:max-w-md" src="./overview-mockup.png" alt="overview-mockup">
               <img class="absolute w-40 z-[10] top-10" src="./bee-animate.gif" alt="">
            </div> -->
            <div
               class="max-w-4xl rounded-xl backdrop-blur-[15px] bg-[rgba(0,0,0,0.3)] p-6 sm:p-16 text-center text-[rgba(9,47,72,1)] shadow-sm shadow-[rgba(9,47,72,0.6)] border border-[rgba(79,195,247,0.5)] hover:border-[rgba(79,195,247,0.7)] transition-all duration-300">
               <h2 class="limelight-font font-medium text-3xl md:text-5xl text-white">About <span
                     class="text-[rgba(79,195,247,1)]">Storialia</span></h2>
               <div class="mt-6">
                  <h3 class="text-2xl mb-4 text-white/90">How Storialia’s AI-driven platform transformed
                     personal
                     storytelling into a scalable publishing solution</h3>
                  <p class="sm:text-lg mt-4 text-white/90 font-light">Storialia is an AI-powered platform that helps
                     people,
                     families, and
                     communities preserve their memories beautifully. With the help of an easy-to-use AI interviewer and
                     smart design tools, anyone can turn their life stories into professionally designed books—without
                     needing any technical skills.</p>
               </div>
            </div>
         </div>
      </section>
      <!-- Storialia’s Challenge Section -->
      <section
         class="group relative bg-[linear-gradient(180deg,rgba(9,47,72,1)_0%,rgba(79,195,247,1)_100%)] overflow-hidden">
         <div class="flex flex-col lg:gap-10 lg:flex-row items-center pt-10 md:pt-20 container w-[90%] mx-auto">
            <div class="flex flex-col justify-between lg:w-1/2 backdrop-blur-[2px] z-[1] p-3">
               <h2 class="limelight-font text-4xl text-gray-50 md:text-5xl font-medium mb-6">
                  Storialia’s Challenge: <br>
                  <span class="text-[rgba(79,195,247,1)]">Turning Memories into Lasting Storybooks</span>
               </h2>
               <p class="text-gray-50 text-lg mb-6 font-light">
                  Everyone has a story worth telling but not everyone has the time, skills, or confidence to put it
                  into words. Families often lose precious memories because they remain unshared, scattered across
                  photos, or locked in conversations that fade over time.
               </p>
               <div class="mt-40 relative">
                  <i
                     class="hidden lg:block fa-solid fa-arrow-up absolute left-[47%] text-4xl -translate-y-12 text-white/50 group-hover:-translate-y-56 transition-all duration-500 group-hover:opacity-0 animate-float"></i>
                  <img
                     class="max-w-[120px] sm:max-w-[210px] absolute -translate-y-26 lg:-translate-y-0 lg:group-hover:-translate-y-26 left-[30%] lg:left-[35%] transition-all duration-500 animate-float"
                     src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/hero-mobile-mockup.png"
                     alt="mobile-mockup">
                  <img class="relative z-[5] -bottom-5 w-full"
                     src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/open-book.png" alt="book">
               </div>
            </div>
            <div
               class="h-fit lg:w-1/2 flex flex-col backdrop-blur-[2px] shadow-md p-8 z-[1] mb-10 border border-transparent rounded-xl group-hover:border-[rgba(79,195,247,0.3)] transition-all duration-400">
               <p class="text-gray-50 mb-6 text-xl">For Storialia, the challenge was clear:</p>
               <ul class="list-disc pl-6 text-gray-50 mb-6 text-lg space-y-4 font-light">
                  <li class="flex items-start gap-3">
                     <i class="fa-solid fa-book text-[rgba(79,195,247,1)] mt-1"></i>
                     <span>
                        How do we make personal storytelling easy for anyone, not just writers?
                     </span>
                  </li>
                  <li class="flex items-start gap-3">
                     <i class="fa-solid fa-book text-[rgba(79,195,247,1)] mt-1"></i>
                     <span>
                        How can design and publishing feel effortless instead of complicated?
                     </span>
                  </li>
                  <li class="flex items-start gap-3">
                     <i class="fa-solid fa-book text-[rgba(79,195,247,1)] mt-1"></i>
                     <span>
                        And most importantly, how do we build trust by giving reliable recommendations
                        that
                        match each person’s unique needs while also helping businesses boost product sales?
                     </span>
                  </li>
               </ul>

               <p class="text-gray-50 text-lg font-light">
                  This is where Lisa’s AI-powered chatbot stepped in — blending smart interviews, automated writing, and
                  creative layouts to transform scattered memories into timeless, beautifully designed storybooks.
               </p>
            </div>
         </div>
      </section>
      <!-- Our Process Section -->
      <section class="relative py-10 md:py-20 bg-[linear-gradient(180deg,rgba(9,47,72,1)_0%,rgba(79,195,247,1)_100%)]">
         <!-- Decorative Circles -->
         <div class="absolute -top-20 -left-20 w-72 h-72 bg-sky-400 rounded-full opacity-20 blur-3xl"></div>
         <div class="absolute -bottom-32 -right-24 w-96 h-96 bg-cyan-300 rounded-full opacity-20 blur-3xl"></div>

         <div class="container mx-auto px-6 md:px-12 text-center relative z-10">
            <!-- Heading -->
            <h2 class="limelight-font text-4xl md:text-5xl font-medium text-white mb-16">
               Our <span class="text-[rgba(79,195,247,1)]">Process</span>
            </h2>

            <!-- Process Steps -->
            <div class="grid grid-cols-1 gap-8 mx-auto max-w-6xl mx-auto">

               <!-- Step 1 - Image Left -->
               <div class="flex flex-col lg:flex-row justify-between gap-6 lg:gap-10 lg:sticky lg:top-10">
                  <div class="w-full lg:w-1/2 h-full backdrop-blur-sm">
                     <img class="w-full rounded-xl"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/conceptualization.png"
                        alt="Conceptualization">
                  </div>
                  <div
                     class="w-full lg:w-1/2 flex flex-col p-6 lg:p-8 items-center justify-center text-center backdrop-blur-sm rounded-xl shadow-xl bg-[rgba(9,47,72,0.2)]">
                     <div class="w-16 h-16 flex items-center justify-center bg-white/20 text-white rounded-full mb-6">
                        <i class="fa-solid fa-lightbulb text-2xl"></i>
                     </div>
                     <h3 class="text-xl font-medium text-white mb-3">Conceptualization</h3>
                     <p class="text-white/80 text-sm leading-relaxed font-light">
                        Ideas are transformed into clear storytelling goals. AI-driven prompts help users frame life
                        events, memories, and milestones into meaningful narratives.
                     </p>
                  </div>
               </div>

               <!-- Step 2 - Image Right -->
               <div class="flex flex-col lg:flex-row justify-between gap-6 lg:gap-10 lg:sticky lg:top-10">
                  <div
                     class="w-full lg:w-1/2 flex flex-col p-6 lg:p-8 items-center justify-center text-center backdrop-blur-sm rounded-xl shadow-xl bg-[rgba(9,47,72,0.2)] order-2 lg:order-1">
                     <div class="w-16 h-16 flex items-center justify-center bg-white/20 text-white rounded-full mb-6">
                        <i class="fa-solid fa-pen-nib text-2xl"></i>
                     </div>
                     <h3 class="text-xl font-medium text-white mb-3">Design</h3>
                     <p class="text-white/80 text-sm leading-relaxed font-light">
                        Smart templates and customization options shape the look and feel of the storybook. Users select
                        layouts, fonts, and themes while Storialia ensures a polished, professional design.
                     </p>
                  </div>
                  <div class="w-full lg:w-1/2 h-full backdrop-blur-sm order-1 lg:order-2">
                     <img class="w-full rounded-xl "
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/design.png" alt="Design">
                  </div>
               </div>

               <!-- Step 3 - Image Left -->
               <div class="flex flex-col lg:flex-row justify-between gap-6 lg:gap-10 lg:sticky lg:top-10">
                  <div class="w-full lg:w-1/2 h-full backdrop-blur-sm">
                     <img class="w-full rounded-xl"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/development.png"
                        alt="Development">
                  </div>
                  <div
                     class="w-full lg:w-1/2 flex flex-col p-6 lg:p-8 items-center justify-center text-center backdrop-blur-sm rounded-xl shadow-xl bg-[rgba(9,47,72,0.2)]">
                     <div class="w-16 h-16 flex items-center justify-center bg-white/20 text-white rounded-full mb-6">
                        <i class="fa-solid fa-code text-2xl"></i>
                     </div>
                     <h3 class="text-xl font-medium text-white mb-3">Development</h3>
                     <p class="text-white/80 text-sm leading-relaxed font-light">
                        Stories are structured, refined, and enhanced using AI. Multimedia elements like photos and
                        personal notes are integrated seamlessly.
                     </p>
                  </div>
               </div>

               <!-- Step 4 - Image Right -->
               <div class="flex flex-col lg:flex-row justify-between gap-6 lg:gap-10 lg:sticky lg:top-10">
                  <div
                     class="w-full lg:w-1/2 flex flex-col p-6 lg:p-8 items-center justify-center text-center backdrop-blur-sm rounded-xl shadow-xl bg-[rgba(9,47,72,0.2)] order-2 lg:order-1">
                     <div class="w-16 h-16 flex items-center justify-center bg-white/20 text-white rounded-full mb-6">
                        <i class="fa-solid fa-cloud-upload-alt text-2xl"></i>
                     </div>
                     <h3 class="text-xl font-medium text-white mb-3">Deployment</h3>
                     <p class="text-white/80 text-sm leading-relaxed font-light">
                        The final storybook is prepared for both digital and print formats. Users can share it online,
                        gift
                        physical copies, or preserve it as a family legacy.
                     </p>
                  </div>
                  <div class="w-full lg:w-1/2 h-full backdrop-blur-sm order-1 lg:order-2">
                     <img class="w-full rounded-xl"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/deployment.png"
                        alt="Deployment">
                  </div>
               </div>

            </div>
         </div>
         <img src="./white book.png" alt="book" class="absolute -bottom-1 max-w-sm rotate-[15deg] -left-20 opacity-70">
      </section>

      <!-- Project Challenges and Solutions Section -->
      <section class="relative bg-[linear-gradient(180deg,rgba(9,47,72,1)_0%,rgba(79,195,247,1)_100%)]">

         <!-- Floating Challenge Icons -->
         <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-20 left-10 text-[rgba(79,195,247,1)] text-xl animate-bounce-slow opacity-40">
               <i class="fas fa-book"></i>
            </div>
            <div class="absolute top-60 right-16 text-[rgba(79,195,247,1)] text-2xl animate-wiggle opacity-50">
               <i class="fas fa-edit"></i>
            </div>
            <div class="absolute bottom-40 left-20 text-[rgba(79,195,247,1)] text-xl animate-float opacity-45">
               <i class="fas fa-print"></i>
            </div>
            <div class="absolute bottom-24 right-24 text-[rgba(79,195,247,1)] text-2xl animate-bounce-slow opacity-40">
               <i class="fas fa-credit-card"></i>
            </div>
         </div>

         <div class="container w-[90%] mx-auto py-10 md:py-20 z-10">
            <div>

               <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">

                  <!-- Left Side - Sticky Image -->
                  <div class="h-full relative">
                     <div class="lg:sticky lg:top-20 lg:h-fit overflow-hidden">
                        <h2 class="limelight-font font-medium text-3xl md:text-5xl text-white text-center">
                           Project <span class="text-[rgba(79,195,247,1)]">Challenges</span> & Solutions
                        </h2>
                        <img class="lg:max-w-[400px] mx-auto relative mt-14 animate-float"
                           src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/double-mobile-mockup.png"
                           alt="mobile mockup">
                     </div>
                  </div>

                  <!-- Right Side - Scrollable Content -->
                  <div class="space-y-8">

                     <!-- Challenge 1 -->
                     <div
                        class="bg-[rgba(9,47,72,0.4)] rounded-xl p-6 hover:scale-102 transition-all duration-300 group">
                        <div class="flex items-start gap-4">
                           <div
                              class="bg-gradient-to-br from-[rgba(79,195,247,1)] to-blue-500 w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 group-hover:animate-wiggle">
                              <i class="fas fa-book text-white text-lg"></i>
                           </div>
                           <div>
                              <h4 class="limelight-font text-xl text-[rgba(79,195,247,1)] mb-2">1. Keeping Stories Real
                              </h4>
                           </div>
                        </div>
                        <div class="ml-16">
                           <h5 class="text-white font-semibold mb-2">Challenge:</h5>
                           <p class="text-gray-300 text-sm leading-relaxed mb-3 font-light">
                              AI-generated text risked sounding generic or robotic.
                           </p>
                           <h5 class="text-[rgba(79,195,247,1)] font-semibold mb-2">Solution:</h5>
                           <p class="text-gray-300 text-sm leading-relaxed font-light">
                              Built adaptive follow-up prompts in the chatbot that personalize the interview, ensuring
                              authentic, emotional responses.
                           </p>
                        </div>
                     </div>

                     <!-- Challenge 2 -->
                     <div
                        class="bg-[rgba(9,47,72,0.4)] rounded-xl p-6 hover:scale-102 transition-all duration-300 group">
                        <div class="flex items-start gap-4">
                           <div
                              class="bg-gradient-to-br from-[rgba(79,195,247,1)] to-cyan-500 w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 group-hover:animate-wiggle">
                              <i class="fas fa-edit text-white text-lg"></i>
                           </div>
                           <div>
                              <h4 class="limelight-font text-xl text-[rgba(79,195,247,1)] mb-2">2. Easy Yet Creative
                              </h4>
                           </div>
                        </div>
                        <div class="ml-16">
                           <h5 class="text-white font-semibold mb-2">Challenge:</h5>
                           <p class="text-gray-300 text-sm leading-relaxed mb-3 font-light">
                              Many users are non-technical and might feel overwhelmed.
                           </p>
                           <h5 class="text-[rgba(79,195,247,1)] font-semibold mb-2">Solution:</h5>
                           <p class="text-gray-300 text-sm leading-relaxed font-light">
                              Built a simple but powerful editor with auto-save, drag-and-drop images, and smart
                              templates, so anyone can design confidently.
                           </p>
                        </div>
                     </div>

                     <!-- Challenge 3 -->
                     <div
                        class="bg-[rgba(9,47,72,0.4)] rounded-xl p-6 hover:scale-102 transition-all duration-300 group">
                        <div class="flex items-start gap-4">
                           <div
                              class="bg-gradient-to-br from-[rgba(79,195,247,1)] to-teal-500 w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 group-hover:animate-wiggle">
                              <i class="fas fa-print text-white text-lg"></i>
                           </div>
                           <div>
                              <h4 class="limelight-font text-xl text-[rgba(79,195,247,1)] mb-2">3. Seamless Printing
                              </h4>
                           </div>
                        </div>
                        <div class="ml-16">
                           <h5 class="text-white font-semibold mb-2">Challenge:</h5>
                           <p class="text-gray-300 text-sm leading-relaxed mb-3 font-light">
                              Users expect smooth physical book delivery.
                           </p>
                           <h5 class="text-[rgba(79,195,247,1)] font-semibold mb-2">Solution:</h5>
                           <p class="text-gray-300 text-sm leading-relaxed font-light">
                              Integrated with Lulu's Print-on-Demand API so orders flow automatically, from book file to
                              doorstep.
                           </p>
                        </div>
                     </div>

                     <!-- Challenge 4 -->
                     <div
                        class="bg-[rgba(9,47,72,0.4)] rounded-xl p-6 hover:scale-102 transition-all duration-300 group">
                        <div class="flex items-start gap-4">
                           <div
                              class="bg-gradient-to-br from-[rgba(79,195,247,1)] to-indigo-500 w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 group-hover:animate-wiggle">
                              <i class="fas fa-credit-card text-white text-lg"></i>
                           </div>
                           <div>
                              <h4 class="limelight-font text-xl text-[rgba(79,195,247,1)] mb-2">4. Trust in Payments
                              </h4>
                           </div>
                        </div>
                        <div class="ml-16">
                           <h5 class="text-white font-semibold mb-2">Challenge:</h5>
                           <p class="text-gray-300 text-sm leading-relaxed mb-3 ">
                              Ensuring users feel safe paying online.
                           </p>
                           <h5 class="text-[rgba(79,195,247,1)] font-semibold mb-2 font-light">Solution:</h5>
                           <p class="text-gray-300 text-sm leading-relaxed font-light">
                              Integrated Stripe checkout with PCI-compliant security measures.
                           </p>
                        </div>
                     </div>

                     <!-- Challenge 5 -->
                     <div
                        class="bg-[rgba(9,47,72,0.4)] rounded-xl p-6 hover:scale-102 transition-all duration-300 group">
                        <div class="flex items-start gap-4">
                           <div
                              class="bg-gradient-to-br from-[rgba(79,195,247,1)] to-purple-500 w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 group-hover:animate-wiggle">
                              <i class="fas fa-expand-arrows-alt text-white text-lg"></i>
                           </div>
                           <div>
                              <h4 class="limelight-font text-xl text-[rgba(79,195,247,1)] mb-2">5. Scope Expansion
                                 Requests (Ongoing)</h4>
                           </div>
                        </div>
                        <div class="ml-16">
                           <p class="text-gray-300 text-sm leading-relaxed mb-3 font-light">
                              <strong class="text-white">Audio/Video upload + QR playback:</strong> Requires ~4–6 extra
                              weeks of development.
                           </p>
                           <p class="text-gray-300 text-sm leading-relaxed font-light">
                              <strong class="text-white">Gift Cards & Jewelry Partnerships:</strong> Out of Phase 1
                              scope, potential Phase 2 roadmap.
                           </p>
                        </div>
                     </div>

                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- Tech Stack Section -->
      <section
         class="relative py-20 bg-gradient-to-b from-[#092F48] via-[#0B395E] to-[#0E4F74] text-white overflow-hidden">
         <!-- Glowing Background Shapes -->
         <div class="absolute -top-24 -left-32 w-96 h-96 bg-sky-400 opacity-20 blur-3xl rounded-full"></div>
         <div class="absolute -bottom-32 -right-24 w-[450px] h-[450px] bg-cyan-300 opacity-20 blur-3xl rounded-full">
         </div>

         <div class="container mx-auto px-6 md:px-12 relative z-10">
            <!-- Heading -->
            <h2 class="limelight-font text-4xl md:text-5xl font-medium text-center mb-14">
               <span class="text-[rgba(79,195,247,1)]">Tech Stack</span> Used
            </h2>

            <!-- Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

               <!-- Frontend -->
               <div
                  class="group backdrop-blur-xl bg-white/10 border border-white/20 rounded-3xl p-8 flex flex-col items-center text-center shadow-lg hover:shadow-cyan-400/30 transition-all duration-300">
                  <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/nextjs-original-wordmark.svg"
                     alt="Next.js"
                     class="w-20 h-20 object-contain mb-5 invert brightness-200 group-hover:scale-110 transition-transform duration-300">
                  <h3 class="text-2xl font-semibold text-sky-300 mb-3">Frontend (User App)</h3>
                  <p class="text-gray-200 text-sm">Next.js</p>
               </div>

               <!-- Admin Panel -->
               <div
                  class="group backdrop-blur-xl bg-white/10 border border-white/20 rounded-3xl p-8 flex flex-col items-center text-center shadow-lg hover:shadow-sky-400/30 transition-all duration-300">
                  <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/react-icon.svg" alt="React.js"
                     class="w-20 h-20 object-contain mb-5 group-hover:scale-110 transition-transform duration-300">
                  <h3 class="text-2xl font-semibold text-sky-300 mb-3">Web Admin Panel</h3>
                  <p class="text-gray-200 text-sm">React.js</p>
               </div>

               <!-- Backend -->
               <div
                  class="group backdrop-blur-xl bg-white/10 border border-white/20 rounded-3xl p-8 flex flex-col items-center text-center shadow-lg hover:shadow-teal-400/30 transition-all duration-300">
                  <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/nodejs-original-wordmark.svg"
                     alt="Node.js"
                     class="w-20 h-20 object-contain mb-5 group-hover:scale-110 transition-transform duration-300">
                  <h3 class="text-2xl font-semibold text-sky-300 mb-3">Backend APIs</h3>
                  <p class="text-gray-200 text-sm">Node.js</p>
               </div>

               <!-- Database -->
               <div
                  class="group backdrop-blur-xl bg-white/10 border border-white/20 rounded-3xl p-8 flex flex-col items-center text-center shadow-lg hover:shadow-cyan-400/30 transition-all duration-300">
                  <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/mysql-original-wordmark.svg"
                     alt="MySQL"
                     class="w-20 h-20 object-contain mb-5 group-hover:scale-110 transition-transform duration-300">
                  <h3 class="text-2xl font-semibold text-sky-300 mb-3">Database</h3>
                  <p class="text-gray-200 text-sm">MySQL (hosted on VPS)</p>
               </div>

               <!-- Payment -->
               <div
                  class="group backdrop-blur-xl bg-white/10 border border-white/20 rounded-3xl p-8 flex flex-col items-center text-center shadow-lg hover:shadow-indigo-400/30 transition-all duration-300">
                  <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/Stripe_Logo_revised_2016.svg"
                     alt="Stripe"
                     class="w-20 h-20 object-contain mb-5 group-hover:scale-110 transition-transform duration-300">
                  <h3 class="text-2xl font-semibold text-sky-300 mb-3">Payment</h3>
                  <p class="text-gray-200 text-sm">Stripe</p>
               </div>

               <!-- Publishing -->
               <div
                  class="group backdrop-blur-xl bg-white/10 border border-white/20 rounded-3xl p-8 flex flex-col items-center text-center shadow-lg hover:shadow-pink-400/30 transition-all duration-300">
                  <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/lulu-logo-slate.svg"
                     alt="Lulu API"
                     class="w-24 h-20 object-contain mb-5 group-hover:scale-110 transition-transform duration-300">
                  <h3 class="text-2xl font-semibold text-sky-300 mb-3">Publishing</h3>
                  <p class="text-gray-200 text-sm">Lulu Print-on-Demand API</p>
               </div>

               <!-- AI Services -->
               <div
                  class="group sm:col-span-2 lg:col-span-3 backdrop-blur-xl bg-white/10 border border-white/20 rounded-3xl p-8 flex flex-col items-center text-center shadow-lg hover:shadow-cyan-400/30 transition-all duration-300">
                  <i
                     class="fa-solid fa-robot text-6xl text-cyan-400 mb-5 group-hover:scale-110 transition-transform duration-300"></i>
                  <h3 class="text-2xl font-semibold text-sky-300 mb-3">AI Services</h3>
                  <p class="text-gray-200 text-sm">
                     LLM integration for empathetic interviewing & narrative generation.
                  </p>
               </div>

            </div>
         </div>
      </section>

      <!-- CTA Section -->
      <section
         class="relative py-10 md:py-20 bg-[linear-gradient(180deg,rgba(9,47,72,1)_0%,rgba(79,195,247,1)_100%)] text-white overflow-hidden">
         <!-- Background Glow -->
         <!-- <div
            class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-cyan-400 opacity-20 blur-3xl rounded-full">
         </div> -->

         <div class="container mx-auto px-6 md:px-12 relative z-10 flex flex-col items-center justify-center">
            <!-- CTA Wrapper -->
            <div class="relative group w-full max-w-4xl text-center">

               <!-- Glass Card -->
               <div class="relative rounded-3xl p-10 md:p-14 transition-all duration-500">
                  <h2 class="limelight-font text-3xl md:text-4xl font-medium text-white mb-6">
                     Let’s Create <span class="text-[rgba(79,195,247,1)]">Timeless Stories</span> Together
                  </h2>
                  <p class="text-gray-200 text-base md:text-lg mb-10 leading-relaxed font-light">
                     At <span class="text-sky-300 font-semibold">Equitysoft Technologies</span>, we help craft platforms
                     where
                     <span class="text-cyan-300">AI meets creativity</span>,
                     turning personal memories into <span class="text-sky-200">timeless legacies</span>.
                  </p>
                  <a href="<?php echo get_site_url();?>/contact-us/"
                     class="inline-block px-8 py-3 bg-gradient-to-r from-sky-500 to-cyan-400 text-white font-semibold rounded-full shadow-lg hover:shadow-cyan-400/30 transition-all duration-300 hover:scale-105">
                     Get Started
                  </a>
               </div>
            </div>
         </div>
         <img class="absolute bottom-0 -right-0 max-w-[300px] md:max-w-md z-[]"
            src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/books-pile-isolated.png"
            alt="book-illustration">
      </section>

      <section
         class="relative py-24 bg-gradient-to-b from-[#0E4F74] via-[#0B395E] to-[#092F48] text-white overflow-hidden">
         <!-- Background Glow Orbs -->
         <div
            class="absolute top-0 left-1/2 -translate-x-1/2 w-[500px] h-[500px] bg-cyan-400 opacity-20 blur-3xl rounded-full">
         </div>
         <div
            class="absolute bottom-0 right-1/2 translate-x-1/2 w-[400px] h-[400px] bg-sky-500 opacity-10 blur-3xl rounded-full">
         </div>

         <div class="container mx-auto px-6 md:px-12 relative z-10 flex flex-col items-center text-center">
            <!-- Section Heading -->
            <h2 class="limelight-font text-4xl md:text-5xl font-medium mb-12 text-white">Client <span
                  class="text-[rgba(79,195,247,1)]">Testimonial</span></h2>

            <!-- Testimonial Card -->
            <div
               class="relative group max-w-3xl mx-auto p-6 md:p-12 rounded-3xl backdrop-blur-xl bg-white/10 border border-white/20 shadow-2xl transition-all duration-500 hover:shadow-cyan-400/10 hover:bg-white/15">

               <!-- Optional Client Image -->
               <div class="flex flex-col items-center mb-8">
                  <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ceo-storialia.jpg" alt="Client Photo"
                     class="w-20 h-20 rounded-full border-2 border-cyan-400 shadow-md mb-4 group-hover:scale-105 transition-all duration-500">
                  <h3 class="text-xl font-medium text-sky-300">CEO & Founder, Storialia</h3>
               </div>

               <!-- Quote -->
               <blockquote class="text-lg md:text-xl text-gray-100 italic leading-relaxed font-light">
                  “We wanted a platform that captures the <span class="text-cyan-300 font-medium">human side of
                     storytelling</span> while scaling it for thousands of users.
                  The team delivered a solution that feels <span class="text-sky-200 font-medium">personal, intuitive,
                     and future-ready</span>.
                  Our families now have a way to preserve memories that would otherwise be lost.”
               </blockquote>

               <!-- Accent Line -->
               <div
                  class="mt-8 w-24 h-[2px] bg-gradient-to-r from-sky-400 to-cyan-400 mx-auto rounded-full group-hover:w-36 transition-all duration-500">
               </div>
            </div>
         </div>
      </section>

      <!-- Design System Section -->
      <section class="py-20 bg-[linear-gradient(to_bottom,rgba(39,39,39,1),rgba(16,16,16,1))] text-white">
         <div class="container mx-auto mb-8 max-w-[90%]">
            <div>
               <h2 class="text-white text-2xl md:text-5xl limelight-font font-medium">
                  Design <span class="text-[rgba(79,195,247,1)]">System</span></span>
               </h2>
            </div>
         </div>
         <div class="container mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 items-center max-w-[90%]">
            <div class="flex flex-col space-y-10">
               <!-- Heading -->
               <!-- Color Swatches -->
               <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">

                  <!-- light blue -->
                  <div class="bg-white/90 text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#4FC3F7]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">Light blue</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#4FC3F7<br>RGBA(79, 195, 247, 1)</p>
                     </div>
                  </div>

                  <!-- gray -->
                  <div class="bg-white/90 text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#B0BEC5]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">Gray</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#B0BEC5<br>RGBA(176, 190, 197, 1)</p>
                     </div>
                  </div>

                  <!-- White -->
                  <div class="bg-white/90 text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#FFFFFF]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">White</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#FFFFFF<br>RGBA(255, 255, 255, 1)</p>
                     </div>
                  </div>

                  <!-- Prussian Blue -->
                  <div class="bg-white/90 text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#092F48]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">Prussian Blue</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">\#092F48<br>RGBA(9, 47, 72, 1)</p>
                     </div>
                  </div>
               </div>

               <!-- Color Gradients -->
               <div class="mt-8">
                  <div class="grid sm:grid-cols-10">
                     <div class="w-full h-24 bg-[#F0F9FF]"></div>
                     <div class="w-full h-24 bg-[#E0F2FE]"></div>
                     <div class="w-full h-24 bg-[#BBE6FC]"></div>
                     <div class="w-full h-24 bg-[#7ED3FB]"></div>
                     <div class="w-full h-24 bg-[#4FC3F7]"></div>
                     <div class="w-full h-24 bg-[#10A4E7]"></div>
                     <div class="w-full h-24 bg-[#0483C5]"></div>
                     <div class="w-full h-24 bg-[#05699F]"></div>
                     <div class="w-full h-24 bg-[#085984]"></div>
                     <div class="w-full h-24 bg-[#0D4A6D]"></div>
                  </div>

                  <div class="grid sm:grid-cols-10 mt-8">
                     <div class="w-full h-24 bg-[#F6F7F8]"></div>
                     <div class="w-full h-24 bg-[#EAEDEF]"></div>
                     <div class="w-full h-24 bg-[#D9E0E4]"></div>
                     <div class="w-full h-24 bg-[#B0BEC5]"></div>
                     <div class="w-full h-24 bg-[#A1B1B9]"></div>
                     <div class="w-full h-24 bg-[#8A9BA7]"></div>
                     <div class="w-full h-24 bg-[#788898]"></div>
                     <div class="w-full h-24 bg-[#6C7989]"></div>
                     <div class="w-full h-24 bg-[#5B6472]"></div>
                     <div class="w-full h-24 bg-[#4B545D]"></div>
                  </div>
               </div>
            </div>

            <!-- Typography Section -->
            <div class="flex items-center justify-center mt-8 lg:mt-0">
               <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/design-system-2.png"
                  alt="Typography" class="w-full max-w-lg">
            </div>
         </div>
      </section>
   </main>
</body>

</html>