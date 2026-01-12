<?php
/**
 * Template Name: Case Study Storybee
 */
//get_header();
?>
<!DOCTYPE html>
<html lang="en">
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
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link
      href="https://fonts.googleapis.com/css2?family=Atma:wght@300;400;500;600;700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet">
   <style>
      body {
         font-family: "Poppins", sans-serif;
      }

      .atma-font {
         font-family: "Atma", system-ui;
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
   <title>Journey to Storybee: AI Storytelling App</title>
   <meta name="description" content="Discover how our AI development team built Storybee an innovative storytelling app that uses AI to create personalized, engaging stories for every user."/>
   <meta name="robots" content="follow, index"/>
   <link rel="icon" href="<?php echo get_site_url();?>/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-32x32.png" sizes="32x32" />
   <link rel="icon" href="<?php echo get_site_url();?>/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-192x192.png" sizes="192x192" />
   <link rel="apple-touch-icon" href="<?php echo get_site_url();?>/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-180x180.png" />
        <?php // wp_head(); ?>
</head>
<body>
   <main>
      <section class="overflow-hidden bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/10/hero-bg-scaled.jpg')] bg-cover bg-center">
         <div class="relative">
            <div
               class="min-h-screen container w-[90%] mx-auto flex gap-10 flex-col lg:flex-row items-center justify-between">
               <div class="w-full flex flex-col items-center mx-auto h-full gap-4">
                  <div
                     class="backdrop-blur-xs bg-[rgba(255,191,0,0.1)] lg:p-10 text-center text-black z-10 flex flex-col gap-6 items-center justify-center max-w-4xl rounded-xl mt-20">
                     <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/logo-storybee.svg" alt="StoryBee Logo" class="max-w-[200px]">
                     <h1 class="text-3xl lg:text-6xl font-semibold atma-font text-white">
                        Every Bedtime Story <br />
                        <span class="text-[rgba(255,191,0,1)]">Sparks CREATIVITY</span>
                     </h1>
                  </div>
                  <div class="p-[2px] rounded-3xl">
                     <div id="platform-icons" class="flex space-x-3 sm:space-x-6 rounded-3xl p-4">
                        <!-- Figma -->
                        <div
                           class="sm:w-20 sm:h-20 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg bg-[rgba(255,191,0,0.1)] backdrop-blur-[2px] bg-[rgba(93,190,160,0.1)]">
                           <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/figma-icon-1.svg"
                              alt="figma-icon" class="max-w-16">
                        </div>

                        <!-- Adobe Photoshop -->
                        <div
                           class="sm:w-20 sm:h-20 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg bg-[rgba(255,191,0,0.1)] backdrop-blur-[2px] bg-[rgba(93,190,160,0.1)]">
                           <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/photoshop-icon.svg"
                              alt="photoshop-icon" class="max-w-16">
                        </div>

                        <!-- Adobe Illustrotor -->
                        <div
                           class="sm:w-20 sm:h-20 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg bg-[rgba(255,191,0,0.1)] backdrop-blur-[2px] bg-[rgba(93,190,160,0.1)]">
                           <img
                              src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/adobe-illustrator-icon.svg"
                              alt="adobe-illustrator-icon" class="max-w-16">
                        </div>

                        <!-- Protopie Icon -->
                        <div
                           class="sm:w-20 sm:h-20 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg bg-[rgba(255,191,0,0.1)] backdrop-blur-[2px] bg-[rgba(93,190,160,0.1)]">
                           <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/protopie-icon.svg"
                              alt="protopie-icon" class="max-w-16">
                        </div>
                     </div>
                  </div>
               </div>
               <div class="w-full h-full transition-all duration-500 flex items-center lg:mt-56">
                  <img class="w-full max-w-xl animate-float -bottom-10 relative" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/hero-mockup-scaled.png"
                     alt="mobile mockup">
               </div>
            </div>
         </div>
      </section>
      <!-- Overview Section -->
      <section
         class="relative overflow-hidden bg-[linear-gradient(135deg,rgba(13,1,24,0.9),rgba(70,20,120,0.85),rgba(120,60,180,0.75))]">
         <div class="flex flex-col-reverse gap-10 lg:flex-row justify-center pt-10 md:pt-20 container w-[90%] mx-auto">
            <div class="relative">
               <img class="lg:max-w-md" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/overview-mockup.png" alt="overview-mockup">
               <img class="absolute w-40 z-[10] top-10" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/bee-animate.gif" alt="">
            </div>
            <div class="max-w-2xl">
               <h2 class="atma-font font-medium text-3xl md:text-5xl text-white"> <span
                     class="text-[rgba(255,191,0,1)]">Journey to Storybee</span><br> Bedtime Storytelling Reimagined
               </h2>
               <p class="sm:text-lg text-gray-300 mt-4">Journey to Storybee is an immersive bedtime storytelling app
                  designed for children aged 3–8. It transforms nightly routines into magical adventures through
                  personalized audio stories, soothing narration, and AI-powered voices helping kids drift into
                  peaceful sleep while learning values like kindness, courage, and empathy.</p>
               <p class="sm:text-lg text-gray-300 mt-4">Instead of screen-heavy entertainment, Storybee emphasizes
                  audio-first storytelling with calming narration, offline mode, and parent-friendly controls, ensuring
                  a safe and delightful experience for young explorers.</p>
            </div>
         </div>
      </section>
      <!-- StoryBee's Challenge Section -->
      <section
         class="relative overflow-hidden bg-[linear-gradient(135deg,rgba(13,1,24,0.9),rgba(100,20,90,0.8),rgba(255,90,160,0.7))]">

         <!-- Floating Playful Icons -->
         <div class="absolute inset-0 pointer-events-none">
            <!-- Stars -->
            <div class="absolute top-20 left-10 text-yellow-300 text-2xl animate-wiggle opacity-60">
               <i class="fas fa-star"></i>
            </div>
            <div class="absolute top-32 right-20 text-pink-300 text-xl animate-bounce-slow opacity-50">
               <i class="fas fa-heart"></i>
            </div>
            <div class="absolute bottom-40 left-20 text-blue-300 text-3xl animate-float opacity-40">
               <i class="fas fa-magic"></i>
            </div>

            <!-- Book and Story Icons -->
            <div class="absolute top-60 right-10 text-green-300 text-2xl animate-wiggle opacity-50">
               <i class="fas fa-book-open"></i>
            </div>
            <div class="absolute bottom-20 right-32 text-purple-300 text-xl animate-bounce-slow opacity-60">
               <i class="fas fa-feather-alt"></i>
            </div>

            <!-- Fun Shapes -->
            <div class="absolute top-40 left-1/3 text-orange-300 text-2xl animate-float opacity-40">
               <i class="fas fa-crown"></i>
            </div>
            <div class="absolute bottom-60 right-1/4 text-cyan-300 text-xl animate-wiggle opacity-50">
               <i class="fas fa-rainbow"></i>
            </div>

            <!-- Mobile Hidden Icons -->
            <div class="hidden md:block absolute top-80 left-1/2 text-red-300 text-lg animate-bounce-slow opacity-30">
               <i class="fas fa-rocket"></i>
            </div>
            <div class="hidden lg:block absolute bottom-32 left-1/4 text-indigo-300 text-2xl animate-float opacity-40">
               <i class="fas fa-castle"></i>
            </div>
         </div>

         <div class="container w-[90%] mx-auto py-10 md:py-20 relative z-10">
            <div class="max-w-4xl mx-auto">
               <h2 class="atma-font font-medium text-3xl md:text-5xl text-white text-center mb-8">
                  Journey to StoryBee's Challenge: <br> <span class="text-[rgba(255,191,0,1)]"> Making Bedtime Magical
                     Again</span>
               </h2>

               <div
                  class="bg-[rgba(255,255,255,0.05)] backdrop-blur-sm rounded-2xl p-6 md:p-8 border border-[rgba(255,191,0,0.2)]">
                  <p class="sm:text-lg text-gray-300 mb-6 leading-relaxed">
                     Parents everywhere know the bedtime struggle children crave new, engaging stories, but parents
                     don’t always have the energy or time to invent fresh tales every night. Meanwhile, existing apps
                     often rely heavily on screens, robotic narration, or lack emotional depth.
                  </p>

                  <p class="sm:text-lg text-gray-300 mb-6 leading-relaxed">
                     For Journey to StoryBee's, the mission was clear:
                  </p>

                  <ul class="space-y-4 mb-6">
                     <li class="flex items-start gap-4">
                        <div
                           class="bg-[rgba(255,191,0,0.2)] backdrop-blur-sm rounded-full w-8 h-8 items-center justify-center flex flex-shrink-0 mt-1">
                           <i class="fas fa-lightbulb text-[rgba(255,191,0,1)] text-sm"></i>
                        </div>
                        <p class="text-gray-300 leading-relaxed">How can we create imaginative, diverse, and calming
                           stories that feel alive not robotic?</p>
                     </li>
                     <li class="flex items-start gap-4">
                        <div
                           class="bg-[rgba(255,191,0,0.2)] backdrop-blur-sm rounded-full w-8 h-8 items-center justify-center flex flex-shrink-0 mt-1">
                           <i class="fas fa-users text-[rgba(255,191,0,1)] text-sm"></i>
                        </div>
                        <p class="text-gray-300 leading-relaxed">How do we keep children engaged while avoiding excess
                           screen time?</p>
                     </li>
                     <li class="flex items-start gap-4">
                        <div
                           class="bg-[rgba(255,191,0,0.2)] backdrop-blur-sm rounded-full w-8 h-8 items-center justify-center flex flex-shrink-0 mt-1">
                           <i class="fas fa-shield-alt text-[rgba(255,191,0,1)] text-sm"></i>
                        </div>
                        <p class="text-gray-300 leading-relaxed">How can parents personalize bedtime without
                           compromising on safety and privacy?</p>
                     </li>
                     <li class="flex items-start gap-4">
                        <div
                           class="bg-[rgba(255,191,0,0.2)] backdrop-blur-sm rounded-full w-8 h-8 items-center justify-center flex flex-shrink-0 mt-1">
                           <i class="fas fa-expand-arrows-alt text-[rgba(255,191,0,1)] text-sm"></i>
                        </div>
                        <p class="text-gray-300 leading-relaxed">And how do we scale an ever-growing library of
                           adventures while keeping content safe, inclusive, and age appropriate?</p>
                     </li>
                  </ul>

                  <p class="sm:text-lg text-gray-300 leading-relaxed">
                     This is where Equitysoft Technologies partnered with StoryBee's vision to build a storytelling
                     platform that blends AI voices, curated narratives, and a child first design.
                  </p>
               </div>
            </div>
         </div>
      </section>

      <!-- Our Process Section -->
      <section
         class="relative overflow-hidden bg-[linear-gradient(135deg,rgba(13,1,24,0.9),rgba(70,20,120,0.85),rgba(120,60,180,0.75))]">

         <!-- Floating Process Icons -->
         <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-16 left-8 text-yellow-300 text-xl animate-bounce-slow opacity-40">
               <i class="fas fa-pencil-alt"></i>
            </div>
            <div class="absolute top-40 right-12 text-pink-300 text-2xl animate-wiggle opacity-50">
               <i class="fas fa-palette"></i>
            </div>
            <div class="absolute bottom-32 left-16 text-green-300 text-xl animate-float opacity-45">
               <i class="fas fa-cogs"></i>
            </div>
            <div class="absolute bottom-20 right-20 text-blue-300 text-2xl animate-bounce-slow opacity-40">
               <i class="fas fa-paper-plane"></i>
            </div>
         </div>

         <div class="container w-[90%] mx-auto py-10 md:py-20 relative z-10">
            <div class=" mx-auto">
               <h2 class="atma-font font-medium text-3xl md:text-5xl text-white text-center mb-12">
                  Our <span class="text-[rgba(255,191,0,1)]">Process</span>
               </h2>

               <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4">

                  <!-- Conceptualization -->
                  <div
                     class="h-fit bg-[rgba(255,255,255,0.05)] backdrop-blur-sm p-6 border border-[rgba(255,191,0,0.2)] transition-all duration-300 group h-full">
                     <div class="flex gap-6">
                        <div
                           class="flex items-center justify-center text-9xl text-white/20 font-bold group-hover:animate-bounce group-hover:text-[rgba(255,191,0,0.6)] transition-all duration-300">
                           1
                        </div>
                        <div>
                           <div
                              class="bg-gradient-to-br from-yellow-400 to-orange-500 w-16 h-16 rounded-full flex items-center justify-center mb-4 mx-auto group-hover:animate-wiggle">
                              <i class="fas fa-lightbulb text-white text-2xl"></i>
                           </div>
                           <h3 class="atma-font text-xl text-[rgba(255,191,0,1)] text-center mb-3">Conceptualization
                           </h3>

                        </div>
                     </div>
                     <ul class="text-gray-300 text-sm leading-relaxed mb-3 space-y-1 list-disc list-inside">
                        <li>Defined the goal: bring back the magic of bedtime stories in a safe, tech-assisted way.</li>
                        <li>Conducted parent and teacher interviews to validate features like voice cloning, offline
                           mode, and awards for consistent listening.</li>
                        <li>Outlined a library launch plan: 40 stories at release, expanding weekly/monthly.</li>
                     </ul>
                  </div>

                  <!-- Design -->
                  <div
                     class="bg-[rgba(255,255,255,0.05)] backdrop-blur-sm p-6 border border-[rgba(255,191,0,0.2)] transition-all duration-300 group h-full">
                     <div class="flex gap-6">
                        <div
                           class="flex items-center justify-center text-9xl text-white/20 font-bold group-hover:animate-bounce group-hover:text-pink-400/60 transition-all duration-300">
                           2
                        </div>
                        <div>
                           <div
                              class="bg-gradient-to-br from-pink-400 to-purple-500 w-16 h-16 rounded-full flex items-center justify-center mb-4 mx-auto group-hover:animate-wiggle">
                              <i class="fas fa-palette text-white text-2xl"></i>
                           </div>
                           <h3 class="atma-font text-xl text-[rgba(255,191,0,1)] text-center mb-3">Design</h3>
                        </div>
                     </div>
                     <ul class="text-gray-300 text-sm leading-relaxed mb-3 space-y-1 list-disc list-inside">
                        <li>Created intuitive wireframes and prototypes focused on child-friendly navigation.</li>
                        <li>Designed features like voice selection, parental gate, story filters by age/genre, and
                           progress rewards.</li>
                        <li>Built a visually calming, distraction-free interface to emphasize listening over screen
                           interaction.</li>
                     </ul>
                  </div>

                  <!-- Development -->
                  <div
                     class="bg-[rgba(255,255,255,0.05)] backdrop-blur-sm p-6 border border-[rgba(255,191,0,0.2)] transition-all duration-300 group h-full">
                     <div class="flex gap-6">
                        <div
                           class="flex items-center justify-center text-9xl text-white/20 font-bold group-hover:animate-bounce group-hover:text-green-400/60 transition-all duration-300">
                           3
                        </div>
                        <div>
                           <div
                              class="bg-gradient-to-br from-green-400 to-teal-500 w-16 h-16 rounded-full flex items-center justify-center mb-4 mx-auto group-hover:animate-wiggle">
                              <i class="fas fa-cogs text-white text-2xl"></i>
                           </div>
                           <h3 class="atma-font text-xl text-[rgba(255,191,0,1)] text-center mb-3">Development</h3>
                        </div>
                     </div>
                     <ul class="text-gray-300 text-sm leading-relaxed mb-3 space-y-1 list-disc list-inside">
                        <li>Integrated AI voice cloning (ElevenLabs) for natural storytelling.</li>
                        <li>Implemented subscription models (monthly, yearly, educational).</li>
                        <li>Built an admin dashboard for content, voices, categories, and analytics.</li>
                        <li>Added cross-platform support: iOS, Android, and future Echo/Nest device integrations.</li>
                     </ul>
                  </div>

                  <!-- Deployment -->
                  <div
                     class="bg-[rgba(255,255,255,0.05)] backdrop-blur-sm p-6 border border-[rgba(255,191,0,0.2)] transition-all duration-300 group h-full">
                     <div class="flex gap-6">
                        <div
                           class="flex items-center justify-center text-9xl text-white/20 font-bold group-hover:animate-bounce group-hover:text-blue-400/60 transition-all duration-300">
                           4
                        </div>
                        <div>
                           <div
                              class="bg-gradient-to-br from-blue-400 to-indigo-500 w-16 h-16 rounded-full flex items-center justify-center mb-4 mx-auto group-hover:animate-wiggle">
                              <i class="fas fa-rocket text-white text-2xl"></i>
                           </div>
                           <h3 class="atma-font text-xl text-[rgba(255,191,0,1)] text-center mb-3">Deployment</h3>
                        </div>
                     </div>
                     <ul class="text-gray-300 text-sm leading-relaxed mb-3 space-y-1 list-disc list-inside">
                        <li>Stories delivered in audio-first mode, with optional follow-along text.</li>
                        <li>Offline downloads ensure accessibility during travel.</li>
                        <li>Push notifications and bedtime reminders encourage healthy routines.</li>
                        <li>Parental settings ensure safe use, privacy compliance (COPPA/GDPR), and full subscription
                           management.</li>
                     </ul>
                  </div>


               </div>

               <!-- Process Flow Arrow (Hidden on Mobile) -->
               <div class="hidden lg:flex justify-center items-center mt-8 space-x-4">
                  <div class="text-[rgba(255,191,0,0.6)] animate-bounce-slow">
                     <i class="fas fa-arrow-right text-2xl"></i>
                  </div>
                  <div class="text-[rgba(255,191,0,0.6)] animate-bounce-slow" style="animation-delay: 0.5s">
                     <i class="fas fa-arrow-right text-2xl"></i>
                  </div>
                  <div class="text-[rgba(255,191,0,0.6)] animate-bounce-slow" style="animation-delay: 1s">
                     <i class="fas fa-arrow-right text-2xl"></i>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- Project Challenges and Solutions Section -->
      <section
         class="relative bg-[linear-gradient(135deg,rgba(13,1,24,0.9),rgba(40,30,100,0.85),rgba(80,150,255,0.7))]">

         <!-- Floating Challenge Icons -->
         <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-20 left-10 text-yellow-300 text-xl animate-bounce-slow opacity-40">
               <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="absolute top-60 right-16 text-pink-300 text-2xl animate-wiggle opacity-50">
               <i class="fas fa-shield-alt"></i>
            </div>
            <div class="absolute bottom-40 left-20 text-green-300 text-xl animate-float opacity-45">
               <i class="fas fa-lock"></i>
            </div>
            <div class="absolute bottom-24 right-24 text-blue-300 text-2xl animate-bounce-slow opacity-40">
               <i class="fas fa-balance-scale"></i>
            </div>
         </div>

         <div class="container w-[90%] mx-auto py-10 md:py-20 z-10">
            <div class=" mx-auto">


               <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">

                  <!-- Left Side - Sticky Image -->
                  <div class="h-full relative">
                     <div class="lg:sticky lg:top-20 lg:h-fit overflow-hidden">
                        <h2 class="atma-font font-medium text-3xl md:text-5xl text-white text-center">
                           Project <span class="text-[rgba(255,191,0,1)]">Challenges</span> and Solutions
                        </h2>
                        <img class="lg:max-w-[250px] mx-auto relative mt-14 animate-float" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup.png"
                           alt="mobile mockup">
                     </div>
                     <div class="hidden lg:block absolute -bottom-28 lg:left-[10%] xl:left-[24%] ">
                        <img class="max-w-sm" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/mobile-pod.png" alt="mobile-pod">
                     </div>
                  </div>

                  <!-- Right Side - Scrollable Content -->
                  <div class="space-y-8">

                     <!-- Challenge 1 -->
                     <div
                        class="bg-[rgba(255,255,255,0.05)] backdrop-blur-sm p-6 border border-[rgba(255,191,0,0.2)] hover:scale-105 transition-all duration-300 group">
                        <div class="flex items-start gap-4">
                           <div
                              class="bg-gradient-to-br from-red-400 to-pink-500 w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 group-hover:animate-wiggle">
                              <i class="fas fa-robot text-white text-lg"></i>
                           </div>
                           <div>
                              <h3 class="atma-font text-xl text-[rgba(255,191,0,1)] mb-2">Challenge 1: Making Stories
                                 Feel Engaging, Not Robotic</h3>
                           </div>
                        </div>
                        <div class="ml-16">
                           <h4 class="text-green-400 font-semibold mb-2">Solution:</h4>
                           <p class="text-gray-300 text-sm leading-relaxed">
                              We fine-tuned AI voices with emotional tones and natural cadence. Parents can even clone
                              their voices, making bedtime deeply personal.
                           </p>
                        </div>
                     </div>

                     <!-- Challenge 2 -->
                     <div
                        class="bg-[rgba(255,255,255,0.05)] backdrop-blur-sm p-6 border border-[rgba(255,191,0,0.2)] hover:scale-105 transition-all duration-300 group">
                        <div class="flex items-start gap-4">
                           <div
                              class="bg-gradient-to-br from-blue-400 to-indigo-500 w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 group-hover:animate-wiggle">
                              <i class="fas fa-sliders-h text-white text-lg"></i>
                           </div>
                           <div>
                              <h3 class="atma-font text-xl text-[rgba(255,191,0,1)] mb-2">Challenge 2: Balancing
                                 Screen-Free Bedtime with Interactivity</h3>
                           </div>
                        </div>
                        <div class="ml-16">
                           <h4 class="text-green-400 font-semibold mb-2">Solution:</h4>
                           <p class="text-gray-300 text-sm leading-relaxed">
                              Built an audio-only mode with gentle animations and a nightlight option, ensuring
                              engagement without overuse of visuals.
                           </p>
                        </div>
                     </div>

                     <!-- Challenge 3 -->
                     <div
                        class="bg-[rgba(255,255,255,0.05)] backdrop-blur-sm p-6 border border-[rgba(255,191,0,0.2)] hover:scale-105 transition-all duration-300 group">
                        <div class="flex items-start gap-4">
                           <div
                              class="bg-gradient-to-br from-green-400 to-teal-500 w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 group-hover:animate-wiggle">
                              <i class="fas fa-shield-alt text-white text-lg"></i>
                           </div>
                           <div>
                              <h3 class="atma-font text-xl text-[rgba(255,191,0,1)] mb-2">Challenge 3: Ensuring Privacy
                                 and Child Safety</h3>
                           </div>
                        </div>
                        <div class="ml-16">
                           <h4 class="text-green-400 font-semibold mb-2">Solution:</h4>
                           <p class="text-gray-300 text-sm leading-relaxed">
                              No data is collected on children. All parental controls are behind secure PINs. The app is
                              fully COPPA & GDPR compliant.
                           </p>
                        </div>
                     </div>

                     <!-- Challenge 4 -->
                     <div
                        class="bg-[rgba(255,255,255,0.05)] backdrop-blur-sm p-6 border border-[rgba(255,191,0,0.2)] hover:scale-105 transition-all duration-300 group">
                        <div class="flex items-start gap-4">
                           <div
                              class="bg-gradient-to-br from-purple-400 to-pink-500 w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 group-hover:animate-wiggle">
                              <i class="fas fa-user-lock text-white text-lg"></i>
                           </div>
                           <div>
                              <h3 class="atma-font text-xl text-[rgba(255,191,0,1)] mb-2">Challenge 4: Scaling Story
                                 Content</h3>
                           </div>
                        </div>
                        <div class="ml-16">
                           <h4 class="text-green-400 font-semibold mb-2">Solution:</h4>
                           <p class="text-gray-300 text-sm leading-relaxed">
                              Introduced a flexible admin panel to upload, schedule, and tag stories, ensuring a growing
                              library that evolves with time.
                           </p>
                        </div>
                     </div>

                     <!-- Challenge 5 -->
                     <div
                        class="bg-[rgba(255,255,255,0.05)] backdrop-blur-sm p-6 border border-[rgba(255,191,0,0.2)] hover:scale-105 transition-all duration-300 group">
                        <div class="flex items-start gap-4">
                           <div
                              class="bg-gradient-to-br from-orange-400 to-red-500 w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 group-hover:animate-wiggle">
                              <i class="fas fa-balance-scale text-white text-lg"></i>
                           </div>
                           <div>
                              <h3 class="atma-font text-xl text-[rgba(255,191,0,1)] mb-2">Challenge 5: Creating a
                                 Sustainable Business Model</h3>
                           </div>
                        </div>
                        <div class="ml-16">
                           <h4 class="text-green-400 font-semibold mb-2">Solution:</h4>
                           <p class="text-gray-300 text-sm leading-relaxed">
                              Implemented subscription plans and educational enterprise packages, along with token-based
                              story unlocks for future scalability.
                           </p>
                        </div>
                     </div>

                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- Mockup Section -->
      <section
         class="relative overflow-hidden h-screen bg-[radial-gradient(circle_at_left_center,_#e6f4e9_0%,_#e6f4e9_45%,_#b0bdd6_45%,_#b0bdd6_100%)]">
         <img class="w-sm sm:w-full lg:max-w-xl absolute top-40 lg:left-40 opacity-30" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/logo-storybee.svg" alt="">
         <div class="relative w-full h-full">
            <!-- First Marquee - Bottom to Top -->
            <div class="absolute -right-[500px] z-[10] rotate-[-30deg] w-fit inner inner-up">
               <div class="flex flex-col space-y-8 ">
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-one.png" alt="story-mockup-one" /></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-two.png"  alt="story-mockup-two"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-three.png" alt="story-mockup-three" /></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-four.png" alt="story-mockup-four"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-one.png" alt="story-mockup-one"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-two.png" alt="story-mockup-two"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-three.png" alt="story-mockup-three"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-four.png" alt="story-mockup-four"/></div>
               </div>
            </div>

            <!-- Second Marquee - Top to Bottom -->
            <div class="absolute -right-[800px] top-0 z-[10] rotate-[-30deg] w-fit inner inner-down">
               <div class="flex flex-col space-y-8">
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-five.png" alt="story-mockup-five" /></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-six.png" alt="story-mockup-six" /></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-seven.png" alt="story-mockup-seven"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-eight.png" alt="story-mockup-eight"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-five.png" alt="story-mockup-five" /></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-six.png" alt="story-mockup-six"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-seven.png" alt="story-mockup-seven"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-eight.png" alt="story-mockup-eight" /></div>
               </div>
            </div>

            <!-- Third Marquee - Top to Bottom -->
            <div class="absolute -right-[200px] top-0 z-[10] rotate-[-30deg] w-fit inner inner-down">
               <div class="flex flex-col space-y-8">
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-five.png" alt="story-mockup-five" /></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-six.png" alt="story-mockup-six"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-seven.png" alt="story-mockup-seven" /></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-eight.png" alt="story-mockup-eight" /></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-five.png" alt="story-mockup-five"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-six.png" alt="story-mockup-six"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-seven.png" alt="story-mockup-seven"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-eight.png" alt="story-mockup-eight"/></div>
               </div>
            </div>
            <!-- Fourth Marquee - Top to Bottom -->
            <div class="absolute right-[100px] top-0 z-[10] rotate-[-30deg] w-fit inner inner-up">
               <div class="flex flex-col space-y-8">
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-four.png" alt="story-mockup-four"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-three.png" alt="story-mockup-three"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-two.png" alt="story-mockup-two"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-one.png" alt="story-mockup-one"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-four.png" alt="story-mockup-four"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-three.png" alt="story-mockup-three" /></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-two.png" alt="story-mockup-two"/></div>
                  <div class="w-[200px]"><img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-mockup-one.png"  alt="story-mockup-one"/></div>
               </div>
            </div>
         </div>

      </section>

      <!-- Impact Section -->
      <section
         class="relative py-10 md:py-20 bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900 overflow-hidden">
         <!-- Floating Elements -->
         <div class="absolute top-10 left-10 w-20 h-20 bg-yellow-400 rounded-full opacity-20 animate-bounce"></div>
         <div class="absolute top-32 right-20 w-16 h-16 bg-pink-400 rounded-full opacity-30 animate-pulse"></div>
         <div class="absolute bottom-20 left-1/4 w-12 h-12 bg-green-400 rounded-full opacity-25 animate-bounce"
            style="animation-delay: 1s;"></div>

         <div class="container w-[90%] mx-auto relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-16">
               <h2 class="atma-font text-5xl md:text-6xl font-medium text-white mb-6">
                  The Magic <span class="text-[rgba(255,191,0,1)]">Impact</span>
               </h2>
               <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                  Transforming bedtime from routine to adventure, one story at a time
               </p>
            </div>

            <div class="space-y-8 max-w-2xl mx-auto">
               <!-- Main Impact Statement -->
               <div
                  class="bg-gradient-to-r from-purple-500/20 to-pink-500/20 backdrop-blur-sm p-8 rounded-3xl border border-purple-400/30 hover:scale-105 transition-all duration-300">
                  <div class="flex items-center gap-4 mb-6">
                     <h3 class="atma-font text-3xl text-yellow-400 font-medium text-left">✨Journey to Storybee</h3>
                  </div>
                  <p class="text-gray-200 sm:text-lg leading-relaxed mb-6">
                     With Journey to StoryBee, bedtime is no longer a routine it’s an adventure into enchanted
                     forests,
                     space odysseys, and heartwarming tales. Children end the day calmer, more inspired, and eager for
                     tomorrow’s story. Parents gain peace of mind knowing stories are safe, diverse, and personalized.
                  </p>
               </div>

            </div>

         </div>
      </section>

      <!-- CTA Section -->
      <section
         class="group overflow-hidden relative min-h-[600px] bg-[linear-gradient(135deg,rgba(13,1,24,0.9),rgba(80,10,100,0.8),rgba(250,180,90,0.6))]">
         <div
            class="w-[90%] lg:w-full mx-auto lg:mx-none pt-10 lg:pt-0 relative z-10 flex flex-col lg:flex-row items-center gap-8 justify-between min-h-[600px]">
            <div
               class="text-center lg:w-[50%] lg:ml-[10%] mx-auto bg-gradient-to-br from-white/10 via-purple-200/15 to-yellow-200/20 backdrop-blur-sm rounded-3xl p-10 border border-white/20 shadow-2xl">
               <h2 class="atma-font text-5xl md:text-6xl font-medium text-white mb-6">
                  Call to <span class="text-[rgba(255,191,0,1)]">Action</span>
               </h2>
               <p class="sm:text-xl text-gray-200 mb-8 leading-relaxed">
                  At Equitysoft Technologies, we turn imaginative ideas into impactful digital experiences.
                  Ready to build the next story-driven platform with us? Let’s start your journey today.
               </p>
               <p class="sm:text-lg text-gray-300 mb-10">
                  Ready to build the next story-driven platform with us? Let's start your journey today.
               </p>
               <a href="<?php echo get_site_url();?>/contact-us/" target="_blank">
               <button
                  class="bg-gradient-to-r from-[rgba(255,191,0,1)] to-yellow-500 text-black px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl cursor-pointer">
                  Start Your Journey
               </button>
               </a>
            </div>
            <img
               class="max-w-md relative -right-16 lg:right-0 -bottom-20 lg:rotate-[-15deg] transition-all duration-400 lg:group-hover:rotate-0 lg:group-hover:scale-[1.2] lg:translate-y-30 lg:group-hover:translate-y-0"
               src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/mobile-hand-mockup-scaled.png" alt="mobile-hand-mockup">
         </div>
      </section>

      <!-- Design System Section -->
      <section class="py-20 bg-[linear-gradient(to_bottom,rgba(39,39,39,1),rgba(16,16,16,1))] text-white">
         <div class="container mx-auto mb-8 max-w-[90%]">
            <div class="w-fit mx-auto">
               <h2 class="text-white text-2xl md:text-5xl atma-font">
                  Design <span class="text-[rgba(255,226,0,1)]">System</span>
               </h2>
            </div>
         </div>
         <div class="container mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 items-center max-w-[90%]">
            <div class="flex flex-col space-y-10">
               <!-- Heading -->
               <!-- Color Swatches -->
               <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">

                  <!-- ArtyClick Amber -->
                  <div class="bg-white/90 text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#FFC100]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">ArtyClick Amber</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#FFC100<br>RGBA(255, 193, 0, 1)</p>
                     </div>
                  </div>

                  <!-- Yellow Ochre -->
                  <div class="bg-white/90 text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#D39E00]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">Yellow Ochre</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#D39E00<br>RGBA(211, 158, 0, 1)</p>
                     </div>
                  </div>

                  <!-- White -->
                  <div class="bg-white/90 text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#FFFFFF]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">Squash</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#FFFFFF<br>RGBA(255, 255, 255, 1)</p>
                     </div>
                  </div>

                  <!-- Black -->
                  <div class="bg-white/90 text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                     <div class="w-full h-32 bg-[#000000]"></div>
                     <div class="p-2">
                        <div>
                           <p class="text-sm mt-2 font-semibold">Black</p>
                           <div class="w-[30%] h-[1px] bg-black my-2"></div>
                        </div>
                        <p class="text-xs text-gray-600">#000000<br>RGBA(0, 0, 0, 1)</p>
                     </div>
                  </div>
               </div>

               <!-- Color Gradients -->
               <div class="mt-8">
                  <div class="grid sm:grid-cols-10">
                     <div class="w-full h-24 bg-[#FFFFEA]"></div>
                     <div class="w-full h-24 bg-[#FFFBC5]"></div>
                     <div class="w-full h-24 bg-[#FFF885]"></div>
                     <div class="w-full h-24 bg-[#FFED46]"></div>
                     <div class="w-full h-24 bg-[#FFDF1B]"></div>
                     <div class="w-full h-24 bg-[#FFBF00]"></div>
                     <div class="w-full h-24 bg-[#E29300]"></div>
                     <div class="w-full h-24 bg-[#BB6802]"></div>
                     <div class="w-full h-24 bg-[#985008]"></div>
                     <div class="w-full h-24 bg-[#7C420B]"></div>
                  </div>

                  <div class="grid sm:grid-cols-10 mt-8">
                     <div class="w-full h-24 bg-[#FEFEE8]"></div>
                     <div class="w-full h-24 bg-[#FFFEC2]"></div>
                     <div class="w-full h-24 bg-[#FFFB88]"></div>
                     <div class="w-full h-24 bg-[#FFF143]"></div>
                     <div class="w-full h-24 bg-[#FFE010]"></div>
                     <div class="w-full h-24 bg-[#EFC603]"></div>
                     <div class="w-full h-24 bg-[#D39E00]"></div>
                     <div class="w-full h-24 bg-[#A46F04]"></div>
                     <div class="w-full h-24 bg-[#87560C]"></div>
                     <div class="w-full h-24 bg-[#432405]"></div>
                  </div>
               </div>
            </div>

            <!-- Typography Section -->
            <div class="flex items-center justify-center mt-8 lg:mt-0">
               <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/design-system-1.png" alt="Typography" class="w-full max-w-lg">
            </div>
         </div>
      </section>
   </main>
</body>

</html>