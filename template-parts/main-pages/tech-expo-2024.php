<?php
/**
 * Template Name: Tech Expo 2024
 */
get_header();
?>
  <!-- Hero Section -->
   <section id="hero"
      class="relative min-h-screen flex items-center bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 overflow-hidden">
      <div
         class="container mx-auto px-4 relative z-10 py-16 flex flex-col lg:flex-row items-center justify-between gap-12">
         <!-- Text Content -->
         <div class="lg:w-1/2 space-y-8 text-center lg:text-left">
            <div class="flex justify-center lg:justify-start">
               <div class="flex flex-wrap gap-4 justify-center">
                  <span
                     class="px-4 py-2 rounded-xl bg-white/10 backdrop-blur-xl border border-white/20 text-teal-400 text-sm animate-float">
                     <i class="fa-solid fa-calendar mr-2"></i>December 15-17, 2024
                  </span>
                  <span
                     class="px-4 py-2 rounded-xl bg-white/10 backdrop-blur-xl border border-white/20 text-blue-400 text-sm animate-float-slow">
                     <i class="fa-solid fa-location-dot mr-2"></i>Ahmedabad, Gujarat
                  </span>
               </div>
            </div>

            <div class="relative">
               <h1 class="relative text-4xl sm:text-5xl xl:text-6xl 2xl:text-7xl font-bold leading-tight">
                  <span
                     class="inline-block bg-clip-text text-transparent bg-gradient-to-r from-teal-300 to-blue-300 animate-gradient">
                     Tech Expo
                  </span>
                  <br>
                  <span class="text-white">Gujarat 2024</span>
               </h1>
            </div>

            <p class="text-gray-300 text-lg md:text-xl max-w-2xl mx-auto lg:mx-0 leading-relaxed">
               Gujarat's Largest Tech Expo with Industry Leaders
            </p>

            <div class="flex flex-wrap gap-4 justify-center lg:justify-start">
            <a class="w-full sm:w-fit" href="https://equitysofttechnologies.com/contact-us/">
               <button
                  class="group relative px-6 py-3 sm:px-8 sm:py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden hover:shadow-lg hover:shadow-teal-500/25 transition-all duration-300">
                  <div
                     class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                  </div>
                  <span class="relative flex items-center gap-2">
                     <!-- <i class="fa-solid fa-ticket"></i> -->
                     Contact Us
                     <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                  </span>
               </button>
            </a>
               <!-- <button
                  class="group px-6 py-3 sm:px-8 sm:py-4 bg-white/10 hover:bg-white/20 rounded-xl text-white font-semibold backdrop-blur-sm border border-white/20 hover:border-white/30 transition-all duration-300">
                  <span class="flex items-center gap-2">
                     <i class="fa-solid fa-play"></i>
                     Watch Teaser
                  </span>
               </button> -->
            </div>
         </div>
         <!-- Video Content -->
         <div class="lg:w-1/2 w-full max-w-2xl mx-auto lg:mx-0">
            <div class="relative aspect-video rounded-2xl overflow-hidden bg-slate-800 shadow-xl">
               <iframe class="w-full h-full" src="https://www.youtube.com/embed/VFtUE3vze-M?si=xalEmN6tQ5ecgSG2"
                  title="Equitysoft Technologies at Tech Expo Gujarat 2024" frameborder="0"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                  allowfullscreen></iframe>
            </div>
         </div>
      </div>

      <!-- Decorative elements can be added here -->
      <div class="absolute inset-0 overflow-hidden opacity-20">
         <!-- You can add decorative background elements here if needed -->
      </div>
   </section>
   <!-- Key Highlights Section -->
   <section id="highlights" class="py-10 md:py-20 px-4 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
      <div class="container mx-auto">
         <div class="text-center mb-16">
            <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Event Features</span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Key Highlights of Tech Expo Gujarat 2024</h2>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto">Discover the most exciting features and
               attractions that
               make this the premier technology event in Gujarat</p>
         </div>
         <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Exhibition -->
            <div class="group relative">
               <div
                  class="absolute inset-0 bg-gradient-to-r from-teal-600/20 to-blue-600/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
               </div>
               <div
                  class="relative h-full bg-gradient-to-br from-slate-800/60 to-slate-900/60 rounded-3xl border border-slate-700/50 p-6 sm:p-8 hover:border-teal-500/50 transition-all duration-300 backdrop-blur-sm">
                  <div
                     class="w-16 h-16 mb-6 rounded-2xl bg-gradient-to-r from-teal-500 to-blue-500 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                     <i class="fa-solid fa-briefcase text-3xl text-white"></i>
                  </div>
                  <h3 class="text-2xl font-bold text-white mb-4">Exhibition</h3>
                  <p class="text-gray-300 mb-6">Engage with industry leaders and experts to discuss the latest trends
                     and technological transformations shaping the state.</p>
               </div>
            </div>

            <!-- Knowledge Sessions -->
            <div class="group relative">
               <div
                  class="absolute inset-0 bg-gradient-to-r from-purple-600/20 to-pink-600/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
               </div>
               <div
                  class="relative h-full bg-gradient-to-br from-slate-800/60 to-slate-900/60 rounded-3xl border border-slate-700/50 p-6 sm:p-8 hover:border-purple-500/50 transition-all duration-300 backdrop-blur-sm">
                  <div
                     class="w-16 h-16 mb-6 rounded-2xl bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                     <i class="fa-solid fa-lightbulb text-3xl text-white"></i>
                  </div>
                  <h3 class="text-2xl font-bold text-white mb-4">Knowledge Sessions</h3>
                  <p class="text-gray-300 mb-6">Gain valuable insights as industry leaders and mentors share their
                     experiences and expertise across various sectors at Tech Expo Gujarat.</p>
               </div>
            </div>

            <!-- Networking -->
            <div class="group relative">
               <div
                  class="absolute inset-0 bg-gradient-to-r from-emerald-600/20 to-green-600/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
               </div>
               <div
                  class="relative h-full bg-gradient-to-br from-slate-800/60 to-slate-900/60 rounded-3xl border border-slate-700/50 p-6 sm:p-8 hover:border-emerald-500/50 transition-all duration-300 backdrop-blur-sm">
                  <div
                     class="w-16 h-16 mb-6 rounded-2xl bg-gradient-to-r from-emerald-500 to-green-500 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                     <i class="fa-solid fa-people-arrows text-3xl text-white"></i>
                  </div>
                  <h3 class="text-2xl font-bold text-white mb-4">Networking</h3>
                  <p class="text-gray-300 mb-6">Utilize the InterlinX One-on-One partnering tool for targeted B2B
                     meetings, fostering meaningful connections at the summit.</p>
               </div>
            </div>

            <!-- CEO Conclave -->
            <div class="group relative">
               <div
                  class="absolute inset-0 bg-gradient-to-r from-amber-600/20 to-orange-600/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
               </div>
               <div
                  class="relative h-full bg-gradient-to-br from-slate-800/60 to-slate-900/60 rounded-3xl border border-slate-700/50 p-6 sm:p-8 hover:border-amber-500/50 transition-all duration-300 backdrop-blur-sm">
                  <div
                     class="w-16 h-16 mb-6 rounded-2xl bg-gradient-to-r from-amber-500 to-orange-500 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                     <i class="fa-solid fa-users-cog text-3xl text-white"></i>
                  </div>
                  <h3 class="text-2xl font-bold text-white mb-4">CEO Conclave</h3>
                  <p class="text-gray-300 mb-6">The CEO Conclave unites top Indian CEOs, government officials,
                     policymakers, and industry leaders for high-level discussions and networking.</p>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- Explore What We Offer Section -->
   <section id="explore-offers" class="py-10 md:py-20 px-4 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
      <div class="container mx-auto">
         <div class="text-center mb-16">
            <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Our Services</span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Explore What We Offer</h2>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto">Comprehensive technology solutions to
               accelerate your
               business growth and digital transformation</p>
         </div>
         <div class="grid grid-cols-1 lg:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- App Development -->
            <div class="group relative">
               <div
                  class="absolute inset-0 bg-gradient-to-br from-teal-500/20 to-blue-500/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
               </div>
               <div
                  class="relative h-full bg-gradient-to-br from-slate-800/80 to-slate-900/80 rounded-3xl border border-slate-700/50 p-6 sm:p-8 hover:border-teal-500/50 transition-all duration-300 backdrop-blur-sm overflow-hidden">
                  <div
                     class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-teal-500/5 to-blue-500/5 rounded-full -translate-y-16 translate-x-16">
                  </div>
                  <div class="relative z-10">
                     <div
                        class="w-16 h-16 mb-6 rounded-2xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-mobile-screen-button text-3xl text-teal-400"></i>
                     </div>
                     <h3 class="text-2xl font-bold text-white mb-4">App Development</h3>
                     <p class="text-gray-300 mb-6 leading-relaxed">We bring your mobile ideas to life with tailored,
                        user-friendly applications. Our custom app solutions are designed to meet your specific needs,
                        ensuring smooth performance and outstanding user experiences.</p>
                  </div>
               </div>
            </div>
            <!-- Web Development -->
            <div class="group relative">
               <div
                  class="absolute inset-0 bg-gradient-to-br from-purple-500/20 to-pink-500/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
               </div>
               <div
                  class="relative h-full bg-gradient-to-br from-slate-800/80 to-slate-900/80 rounded-3xl border border-slate-700/50 p-6 sm:p-8 hover:border-purple-500/50 transition-all duration-300 backdrop-blur-sm overflow-hidden">
                  <div
                     class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-500/5 to-pink-500/5 rounded-full -translate-y-16 translate-x-16">
                  </div>
                  <div class="relative z-10">
                     <div
                        class="w-16 h-16 mb-6 rounded-2xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-globe text-3xl text-purple-400"></i>
                     </div>
                     <h3 class="text-2xl font-bold text-white mb-4">Web Development</h3>
                     <p class="text-gray-300 mb-6 leading-relaxed">We craft engaging web solutions that captivate your
                        audience and drive your business growth. From visually appealing designs to fully functional
                        websites, our team delivers results that matter.</p>
                  </div>
               </div>
            </div>
            <!-- Digital Marketing -->
            <div class="group relative">
               <div
                  class="absolute inset-0 bg-gradient-to-br from-emerald-500/20 to-green-500/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
               </div>
               <div
                  class="relative h-full bg-gradient-to-br from-slate-800/80 to-slate-900/80 rounded-3xl border border-slate-700/50 p-6 sm:p-8 hover:border-emerald-500/50 transition-all duration-300 backdrop-blur-sm overflow-hidden">
                  <div
                     class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-emerald-500/5 to-green-500/5 rounded-full -translate-y-16 translate-x-16">
                  </div>
                  <div class="relative z-10">
                     <div
                        class="w-16 h-16 mb-6 rounded-2xl bg-gradient-to-br from-emerald-500/20 to-green-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-chart-line text-3xl text-emerald-400"></i>
                     </div>
                     <h3 class="text-2xl font-bold text-white mb-4">Digital Marketing</h3>
                     <p class="text-gray-300 mb-6 leading-relaxed">Our digital marketing strategies drive online
                        visibility, engage your target audience, and achieve measurable results. With innovative tools
                        and techniques, we help you accelerate growth and meet your business objectives.</p>
                  </div>
               </div>
            </div>
            <!-- UI/UX Design -->
            <div class="group relative">
               <div
                  class="absolute inset-0 bg-gradient-to-br from-amber-500/20 to-orange-500/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
               </div>
               <div
                  class="relative h-full bg-gradient-to-br from-slate-800/80 to-slate-900/80 rounded-3xl border border-slate-700/50 p-6 sm:p-8 hover:border-amber-500/50 transition-all duration-300 backdrop-blur-sm overflow-hidden">
                  <div
                     class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-amber-500/5 to-orange-500/5 rounded-full -translate-y-16 translate-x-16">
                  </div>
                  <div class="relative z-10">
                     <div
                        class="w-16 h-16 mb-6 rounded-2xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-palette text-3xl text-amber-400"></i>
                     </div>
                     <h3 class="text-2xl font-bold text-white mb-4">UI/UX Design</h3>
                     <p class="text-gray-300 mb-6 leading-relaxed">EquitySoft Technologies transforms your digital
                        presence with intuitive and engaging UI/UX designs. We focus on creating seamless user
                        experiences that enhance usability and boost engagement across all platforms.</p>
                  </div>
               </div>
            </div>
            <!-- Branding -->
            <div class="group relative">
               <div
                  class="absolute inset-0 bg-gradient-to-br from-blue-500/20 to-cyan-500/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
               </div>
               <div
                  class="relative h-full bg-gradient-to-br from-slate-800/80 to-slate-900/80 rounded-3xl border border-slate-700/50 p-6 sm:p-8 hover:border-blue-500/50 transition-all duration-300 backdrop-blur-sm overflow-hidden">
                  <div
                     class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-500/5 to-cyan-500/5 rounded-full -translate-y-16 translate-x-16">
                  </div>
                  <div class="relative z-10">
                     <div
                        class="w-16 h-16 mb-6 rounded-2xl bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-pen-nib text-3xl text-blue-400"></i>
                     </div>
                     <h3 class="text-2xl font-bold text-white mb-4">Branding</h3>
                     <p class="text-gray-300 mb-6 leading-relaxed">We help you define your identity with impactful
                        branding solutions that set you apart. From strategy to design, we create a strong, cohesive
                        brand presence that resonates with your audience.</p>
                  </div>
               </div>
            </div>
            <!-- Shopify Development -->
            <div class="group relative">
               <div
                  class="absolute inset-0 bg-gradient-to-br from-rose-500/20 to-red-500/20 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
               </div>
               <div
                  class="relative h-full bg-gradient-to-br from-slate-800/80 to-slate-900/80 rounded-3xl border border-slate-700/50 p-6 sm:p-8 hover:border-rose-500/50 transition-all duration-300 backdrop-blur-sm overflow-hidden">
                  <div
                     class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-rose-500/5 to-red-500/5 rounded-full -translate-y-16 translate-x-16">
                  </div>
                  <div class="relative z-10">
                     <div
                        class="w-16 h-16 mb-6 rounded-2xl bg-gradient-to-br from-rose-500/20 to-red-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-shopping-bag text-3xl text-rose-400"></i>
                     </div>
                     <h3 class="text-2xl font-bold text-white mb-4">Shopify Development</h3>
                     <p class="text-gray-300 mb-6 leading-relaxed">Our Shopify development services empower e-commerce
                        businesses with custom, scalable, and high-performing online stores. We ensure seamless
                        functionality and a user-friendly experience tailored to your goals.</p>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- Meet Our Experts Section -->
   <section id="meet-experts" class="py-10 md:py-20 px-4 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
      <div class="container mx-auto">
         <div class="text-center mb-16">
            <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Expert Speakers</span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Meet Our Experts at Tech Expo 2024</h2>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto">Learn from industry leaders and visionaries
               who are
               shaping the future of technology</p>
         </div>
         <div class="grid grid-cols-1 gap-8">
            <div class="group relative">
               <div
                  class="absolute inset-0 bg-gradient-to-br from-teal-500/20 to-blue-500/20 rounded-3xl blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500">
               </div>
               <div
                  class="relative flex flex-col md:flex-row gap-4 sm:gap-8 bg-gradient-to-br from-slate-800/80 to-slate-900/80 to-blue-500/10 rounded-3xl p-4 sm:p-8 border border-teal-500/20">
                  <div class="text-center sm:text-left">
                     <div class="relative inline-block sm:w-[200px]">
                        <div
                           class="absolute inset-0 bg-gradient-to-r from-teal-500/30 to-blue-500/30 rounded-2xl blur-xl">
                        </div>
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/05/56407402146359-6.webp"
                           class="relative rounded-2xl object-cover border-4 border-teal-500/30 group-hover:scale-105 transition-transform duration-500" alt="parth-rajani" />
                     </div>
                     <div class="mt-6">
                        <div class="flex justify-center sm:justify-start gap-4 mt-4">
                        <a href="https://in.linkedin.com/in/parth-rajani" target="_blank" rel="noopener noreferrer">
                           <span
                              class="w-10 h-10 flex items-center justify-center rounded-full bg-white/5 text-gray-400 hover:bg-teal-500/20 hover:text-teal-400 transition-all cursor-pointer">
                              <i class="fa-brands fa-linkedin text-xl"></i>
                           </span>
                        </a>
                           <!-- <span
                              class="w-10 h-10 flex items-center justify-center rounded-full bg-white/5 text-gray-400 hover:bg-teal-500/20 hover:text-teal-400 transition-all cursor-pointer">
                              <i class="fa-brands fa-twitter text-xl"></i>
                           </span> -->
                        </div>
                     </div>
                  </div>
                  <div>
                     <div class="mb-2 text-center sm:text-left">
                        <h3 class="text-xl xl:text-3xl font-bold text-white">
                           Mr. Parth Rajani
                        </h3>
                        <p class="text-teal-400 font-medium mt-2">
                           CEO &amp; Co-Founder
                        </p>
                     </div>
                     <p class="sm:text-xl text-center sm:text-left text-gray-300 leading-relaxed">
                        We found Equitysoft Technologies to shape the future by
                        empowering people through innovative technology. We believe
                        in creating solutions that simplify lives, bring communities
                        together, and positively impact the world. As a team, we
                        strive to challenge ourselves, embrace change, and
                        continuously push the boundaries of what is possible.
                        Together, we will create a brighter tomorrow.
                     </p>
                  </div>
               </div>
            </div>
            <div class="group relative">
               <div
                  class="absolute inset-0 bg-gradient-to-br from-teal-500/20 to-blue-500/20 rounded-3xl blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500">
               </div>
               <div
                  class="relative flex flex-col-reverse md:flex-row items-start gap-4 sm:gap-8 bg-gradient-to-br from-slate-800/80 to-slate-900/80 rounded-3xl p-4 sm:p-8 border border-blue-500/20">
                  <div class="text-center sm:text-left">
                     <h3 class="text-xl xl:text-3xl font-bold text-white">
                        Mr. Hardik Rupareliya
                     </h3>
                     <p class="text-blue-400 font-medium my-2">
                        Co-Founder &amp; Sales Head
                     </p>
                     <p class="sm:text-xl text-gray-300 leading-relaxed">
                        We have been serving our unparalleled service for the last
                        years. For vertical industries, we have built the solutions.
                        We not only guarantee results but satisfaction too! Our
                        commitment to excellence and progress will guide us toward a
                        brighter future, and we are excited to connect with new
                        people on this journey. As a team, we are devoted to
                        excellence and continuous improvement.
                     </p>
                  </div>
                  <div class="text-center sm:text-right sm:w-1/3">
                     <div class="relative inline-block sm:w-[200px]">
                        <div
                           class="absolute inset-0 bg-gradient-to-r from-blue-500/30 to-purple-500/30 rounded-2xl blur-xl">
                        </div>
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/05/56407402146359-5.webp"
                           class="relative rounded-2xl object-cover border-4 border-blue-500/30 group-hover:scale-105 transition-transform duration-500" alt="hardik-rupareliya"/>
                     </div>
                     <div class="mt-6">
                        <div class="flex justify-center md:justify-end gap-4 mt-4">
                            <a href="https://in.linkedin.com/in/hardik-rupareliya-ceo" target="_blank" rel="noopener noreferrer">
                           <span
                              class="w-10 h-10 flex items-center justify-center rounded-full bg-white/5 text-gray-400 hover:bg-blue-500/20 hover:text-blue-400 transition-all cursor-pointer">
                              <i class="fa-brands fa-linkedin text-xl"></i>
                           </span>
                           </a>
                           <!-- <span
                              class="w-10 h-10 flex items-center justify-center rounded-full bg-white/5 text-gray-400 hover:bg-blue-500/20 hover:text-blue-400 transition-all cursor-pointer">
                              <i class="fa-brands fa-twitter text-xl"></i>
                           </span> -->
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- Join Us Section -->
   <section id="join-us" class="py-10 md:py-20 px-4 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
      <div class="container mx-auto">
         <div class="text-center mb-16">
            <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Be Part of
               History</span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Join Us at Tech Expo Gujarat 2024</h2>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto">Don't miss this opportunity to be part of
               Gujarat's
               largest technology gathering</p>
         </div>
         <div class="flex flex-col lg:flex-row gap-12 items-center justify-center">
            <div class="space-y-8">
               <div class="space-y-6">
                  <div class="flex flex-col sm:flex-row items-start gap-4 group">
                     <div
                        class="w-12 h-12 rounded-xl bg-teal-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-calendar-check text-2xl text-teal-400"></i>
                     </div>
                     <div>
                        <h3 class="text-xl font-semibold text-white mb-2">Event Details</h3>
                        <p class="text-gray-300">December 20-21, 2024 | Ahmedabad Convention Center</p>
                        <p class="text-gray-300">2 Days of Innovation, Learning, and Networking</p>
                     </div>
                  </div>
                  <div class="flex flex-col sm:flex-row items-start gap-4 group">
                     <div
                        class="w-12 h-12 rounded-xl bg-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-users text-2xl text-purple-400"></i>
                     </div>
                     <div>
                        <h3 class="text-xl font-semibold text-white mb-2">Who Should Attend</h3>
                        <p class="text-gray-300">Tech Entrepreneurs, Developers, Students, Investors, Industry Leaders
                        </p>
                        <p class="text-gray-300">Anyone passionate about technology and innovation</p>
                     </div>
                  </div>
                  <div class="flex flex-col sm:flex-row items-start gap-4 group">
                     <div
                        class="w-12 h-12 rounded-xl bg-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-ticket text-2xl text-blue-400"></i>
                     </div>
                     <div>
                        <h3 class="text-xl font-semibold text-white mb-2">Ticket Information</h3>
                        <p class="text-gray-300 max-w-2xl">Tickets can be purchased online at www.techexpogujarat.com or
                           directly
                           at the venue. To save time and avoid waiting at the registration desk, we recommend
                           purchasing tickets online.</p>
                     </div>
                  </div>
               </div>
            </div>

            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/tech-expo-hall.webp"
               alt="tech expo hall" class="max-w-[500px] w-full" />

         </div>
      </div>
   </section>
   <!-- Contact Form Section -->
   <section id="contact-form" class="py-10 md:py-20 px-4 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
      <div class="container mx-auto max-w-3xl">

         <!-- Left Side - Content -->
         <div class="space-y-8">
            <div class="space-y-6 text-center">
               <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase block">Get In
                  Touch</span>
               <h2 class="text-3xl md:text-4xl font-bold text-white leading-tight">
                  Experience Innovation at Gujarat's Premier Tech Event
               </h2>
               <p class="text-lg md:text-xl text-gray-300 leading-relaxed">
                  Join us on December 20-21 at Vigyan Bhavan, Science City, Ahmedabad as we showcase
                  our expertise and innovative IT solutions. Connect with 3,000+ attendees, explore
                  the latest technologies, and discover how Equitysoft Technologies can transform your
                  business. Visit our booth and experience the future of IT!
               </p>
            </div>
            <div class="grid sm:grid-cols-2 gap-6">
               <div class="group">
                  <div
                     class="flex items-center gap-3 p-4 rounded-xl bg-slate-800/50 border border-slate-600/50 group-hover:border-teal-500/50 transition-all duration-300">
                     <div class="w-10 h-10 rounded-lg bg-teal-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-calendar text-teal-400"></i>
                     </div>
                     <div>
                        <p class="text-white font-semibold">Dec 20-21</p>
                        <p class="text-gray-400 text-sm">Event Dates</p>
                     </div>
                  </div>
               </div>
               <div class="group">
                  <div
                     class="flex items-center gap-3 p-4 rounded-xl bg-slate-800/50 border border-slate-600/50 group-hover:border-blue-500/50 transition-all duration-300">
                     <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-users text-blue-400"></i>
                     </div>
                     <div>
                        <p class="text-white font-semibold">3,000+</p>
                        <p class="text-gray-400 text-sm">Attendees</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- Right Side - Form -->
         <!-- <div class="group relative">
               <div
                  class="absolute inset-0 bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-3xl opacity-0 group-hover:opacity-100 transition-all duration-500 blur-xl">
               </div>
               <div
                  class="relative bg-gradient-to-br from-slate-800/80 to-slate-900/80 rounded-3xl border border-slate-700/50 p-6 sm:p-8 backdrop-blur-sm">
                  <div class="mb-8">
                     <h3 class="text-2xl font-bold text-white mb-2">Connect With Us</h3>
                     <p class="text-gray-300">Fill out the form below and we'll get back to you shortly
                     </p>
                  </div>
                  <form class="space-y-6">
                     <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="group">
                           <input type="text" placeholder="Name"
                              class="w-full px-4 py-4 bg-slate-700/50 border border-slate-600/50 rounded-xl text-white placeholder-gray-400 focus:border-teal-500 focus:bg-slate-700/70 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                        </div>
                        <div class="group">
                           <input type="email" placeholder="Email"
                              class="w-full px-4 py-4 bg-slate-700/50 border border-slate-600/50 rounded-xl text-white placeholder-gray-400 focus:border-teal-500 focus:bg-slate-700/70 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                        </div>
                     </div>
                     <div class="group">
                        <input type="tel" placeholder="Contact No"
                           class="w-full px-4 py-4 bg-slate-700/50 border border-slate-600/50 rounded-xl text-white placeholder-gray-400 focus:border-teal-500 focus:bg-slate-700/70 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                     </div>
                     <div class="group">
                        <textarea rows="5" placeholder="Message"
                           class="w-full px-4 py-4 bg-slate-700/50 border border-slate-600/50 rounded-xl text-white placeholder-gray-400 focus:border-teal-500 focus:bg-slate-700/70 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-teal-500/20 resize-none"></textarea>
                     </div>
                     <button type="submit"
                        class="w-full px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold hover:shadow-lg hover:shadow-teal-500/25 transition-all duration-300 group flex items-center justify-center gap-2">
                        <span>Submit</span>
                        <i class="fa-solid fa-paper-plane group-hover:translate-x-1 transition-transform"></i>
                     </button>
                  </form>
               </div>
            </div> -->

      </div>
   </section>
   <!-- FAQ Section -->
   <section id="faq" class="py-10 md:py-20 px-4 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
      <div class="container mx-auto">
         <div class="text-center mb-8 md:mb-16">
            <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">FAQ</span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
               Frequently Asked Questions
            </h2>
            <p class="text-lg md:text-xl text-gray-300">
               Get answers to common questions about gujarat tech expo 2024, including event details,
               ticketing, and more.
            </p>
         </div>
         <div class="max-w-3xl mx-auto space-y-6">
            <div
               class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
               <button onclick="toggleFaq(this)" class="w-full">
                  <div class="p-6">
                     <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                           What are the dates and timings of Tech Expo Gujarat 2024?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Tech Expo Gujarat 2024 will take place on Friday, December 20th, and Saturday, December 21st,
                           2024, from 10:00 AM to 5:00 PM each day. The event will be hosted at Vigyan Bhavan, Science
                           City, Ahmedabad.
                        </p>
                     </div>
                  </div>
               </button>
            </div>
            <div
               class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
               <button onclick="toggleFaq(this)" class="w-full">
                  <div class="p-6">
                     <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                           When and Where is the Event Taking Place?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Tech Expo Gujarat will be held at Vigyan Bhavan, Science City, Ahmedabad.
                        </p>
                     </div>
                  </div>
               </button>
            </div>
            <div
               class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
               <button onclick="toggleFaq(this)" class="w-full">
                  <div class="p-6">
                     <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                           Is There a Fee to Enter the Expo?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Yes, entry to the expo is ticketed. Ticket prices, including details on early bird and group
                           discounts, can be found on the official website. Please note, there is no free entry.
                        </p>
                     </div>
                  </div>
               </button>
            </div>
            <div
               class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
               <button onclick="toggleFaq(this)" class="w-full">
                  <div class="p-6">
                     <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                           How Can I Purchase Tickets for the Expo?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Tickets can be purchased online at <a class="text-teal-500"
                              href="http://www.techexpogujarat.com" target="_blank"
                              rel="noopener noreferrer">www.techexpogujarat.com</a> or directly at the venue. To save
                           time and avoid waiting at the registration desk, we recommend purchasing tickets online.
                        </p>
                     </div>
                  </div>
               </button>
            </div>
            <div
               class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
               <button onclick="toggleFaq(this)" class="w-full">
                  <div class="p-6">
                     <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                           How can I get a discount on tickets for Tech Expo Gujarat 2024?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           You can use the coupon code EQUITYSOFT20 to receive a 20% discount on your Tech Expo Gujarat
                           2024 tickets. Simply apply the code during the booking process to enjoy the savings!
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
<?php
get_footer();