<?php
/**
 * Template Name: AI Technology Consulting
 */
get_header();
?>
<style>
   ::-webkit-scrollbar {
      display: none;
   }

   html,
   body {
      -ms-overflow-style: none;
      scrollbar-width: none;
   }
</style>
<div id="main-container" class="bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
   <!-- Hero Section -->
   <section id="hero" class="relative min-h-screen flex items-center justify-center py-10 md:py-20 overflow-hidden">
      <div class="absolute inset-0">
         <img class="w-full h-full object-cover opacity-20"
            src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/09/AI-Visualisation.png"
            alt="futuristic AI neural network visualization with flowing data streams, holographic interfaces, dark blue and purple gradient background">
         <div class="absolute inset-0 bg-gradient-to-br from-slate-900/80 via-teal-900/70 to-blue-900/80"></div>
      </div>
      <div class="container w-[90%] mx-auto relative z-10 text-center">
         <div class="max-w-5xl mx-auto space-y-8">
            <div
               class="inline-flex items-center gap-3 px-6 py-3 rounded-full bg-teal-500/20 border border-teal-500/30 backdrop-blur-xl mb-8">
               <i class="fa-solid fa-wand-sparkles text-teal-400"></i>
               <span class="text-teal-300 font-semibold">AI Consulting Services</span>
            </div>
            <h1 class="text-5xl lg:text-6xl xl:text-7xl font-black leading-tight">
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300">
                  Artificial Intelligence
               </span>
               <br>
               <span class="text-white">(AI) Consulting Services</span>
            </h1>
            <p class="text-xl text-gray-300 leading-relaxed max-w-2xl mx-auto">
               Empower your business with AI consulting that simplifies operations, elevates customer experience, and
               drives measurable growth.
            </p>
            <div class="flex flex-wrap justify-center items-center gap-6 pt-8">
                <?php echo do_shortcode('[popup_anything id="14966"]'); ?>
               <!-- <a class="w-full sm:w-fit" href="<?php //echo get_site_url(); ?>/contact-us/">
                  <button
                     class="group relative px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden">
                     <span class="relative flex items-center gap-2">
                        Consult Our Expert
                        <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                     </span>
                  </button>
               </a> -->
               <a class="w-full sm:w-fit" href="<?php echo get_site_url(); ?>/our-portfolio/">
                  <button class="group relative px-8 py-4 rounded-xl text-white font-semibold overflow-hidden">
                     <div class="absolute inset-0 border-2 border-teal-500/50 rounded-xl"></div>
                     <span class="relative flex items-center gap-2">
                        <i class="fa-solid fa-play text-teal-400"></i>
                        Our Portfolio
                     </span>
                  </button>
               </a>
            </div>
         </div>
      </div>
   </section>
   <!-- What We Do Section -->
   <section id="what-we-do" class="py-10 md:py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-r from-teal-900/20 via-blue-900/30 to-purple-900/20"></div>
      <div class="hidden md:block absolute top-0 left-1/4 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl"></div>
      <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
      <div class="container w-[90%] mx-auto relative z-10">
         <div class="text-center mb-20">
            <div
               class="inline-flex items-center gap-3 px-6 py-3 rounded-full bg-gradient-to-r from-teal-500/20 to-blue-500/20 border border-teal-500/30 mb-8">
               <i class="fa-solid fa-sparkles text-teal-400"></i>
               <span class="text-teal-300 font-semibold tracking-wider uppercase">What We Do</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               AI-Powered
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 via-blue-400 to-purple-400">
                  Innovation
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
               Helping businesses grow smarter with AI consulting that inspires innovation, boosts efficiency, and turns
               data into meaningful progress.
            </p>
         </div>
         <div class="relative">
            <div class="flex flex-col lg:flex-row items-center gap-16">
               <div class="relative w-full rounded-3xl overflow-hidden flex">
                  <!-- Background effects -->
                  <div
                     class="absolute inset-0 bg-gradient-to-br from-teal-500/20 via-blue-500/20 to-purple-500/20 backdrop-blur-xl border border-white/10">
                  </div>
                  <div
                     class="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(0,255,255,0.1)_0%,transparent_70%)] animate-pulse">
                  </div>

                  <!-- Content + Image -->
                  <div class="flex flex-col lg:flex-row items-stretch w-full relative">
                     <!-- Left Content -->
                     <div class="lg:w-1/2 flex flex-col justify-center items-center p-8 lg:p-12">
                        <div
                           class="w-[60px] h-[60px] rounded-full bg-gradient-to-br from-teal-500/30 to-purple-500/30 flex items-center justify-center mb-8 animate-bounce">
                           <i class="fa-solid fa-brain text-4xl text-white"></i>
                        </div>
                        <div class="text-center space-y-6">
                           <h4 class="text-3xl font-bold text-white">What we do for your business</h4>
                           <p class="text-gray-300 leading-relaxed">
                              Your business deserves AI solutions that actually solve your problems. With our consulting
                              services, we help you identify exactly what will improve efficiency, reduce costs, and
                              boost growth. Instead of generic strategies, we create tailored AI tools that automate
                              tasks, enhance customer experience, and turn your data into actionable insights. Our goal
                              is simple give you the right AI solutions so your business works smarter, grows faster,
                              and stays ahead of the competition.
                           </p>
                        </div>
                     </div>

                     <!-- Right Image -->
                     <div class="lg:w-1/2 relative h-64 lg:h-auto lg:w-1/2 w-full">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/167076.jpg"
                           alt="what we do" class="absolute inset-0 w-full h-full object-cover rounded" />
                     </div>
                  </div>
               </div>
            </div>
         </div>

      </div>
   </section>
   <!-- AI Technology Consulting Services Section -->
   <section id="services" class="py-10 md:py-20 relative">
      <div class="absolute inset-0 bg-gradient-to-r from-teal-900/20 via-blue-900/30 to-purple-900/20"></div>
      <div class="container w-[90%] mx-auto relative z-10">
         <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-6">
               All-Inclusive Artificial Intelligence<br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">
                  Integration Services
               </span>
            </h2>
            <p class="text-lg text-gray-300 max-w-3xl mx-auto leading-relaxed">
               We deliver tailored AI consulting solutions designed to simplify your operations and drive meaningful
               business results. Through intelligent automation and data-driven decision-making, our AI experts help
               your business innovate faster, work smarter, and achieve long-term growth.
            </p>
         </div>

         <!-- Unified Layout (Visible for both desktop & mobile) -->
         <div class="flex flex-col md:flex-row gap-8 min-h-[500px]">
            <!-- Left Navigation (Hidden on mobile) -->
            <div class="hidden md:block w-1/3 p-5 sticky top-20 self-start">
               <div class="space-y-3 pr-4" id="service-nav">
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-teal-500/20 to-blue-500/10 border border-teal-500/30 transition-all duration-300 cursor-pointer"
                     data-service="roadmap">Strategic AI Roadmap Design</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-blue-500/20 to-purple-500/10 border border-blue-500/30 transition-all duration-300 cursor-pointer"
                     data-service="assessment">AI Readiness & Opportunity Assessment</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-purple-500/20 to-pink-500/10 border border-purple-500/30 transition-all duration-300 cursor-pointer"
                     data-service="seamless">Seamless AI Process Integration</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-green-500/20 to-blue-500/10 border border-green-500/30 transition-all duration-300 cursor-pointer"
                     data-service="custom">Custom AI Application Development</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-yellow-500/20 to-pink-500/10 border border-yellow-500/30 transition-all duration-300 cursor-pointer"
                     data-service="ai-system">AI System Performance Optimization</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-cyan-500/20 to-blue-500/10 border border-cyan-500/30 transition-all duration-300 cursor-pointer"
                     data-service="project-roadmapping">AI Project Roadmapping</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-pink-500/20 to-rose-500/10 border border-pink-500/30 transition-all duration-300 cursor-pointer"
                     data-service="generative-ai">Generative AI Consulting</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-emerald-500/20 to-teal-500/10 border border-emerald-500/30 transition-all duration-300 cursor-pointer"
                     data-service="testing-reliability">AI Testing & Reliability Validation</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-indigo-500/20 to-purple-500/10 border border-indigo-500/30 transition-all duration-300 cursor-pointer"
                     data-service="data-preparation">Data Preparation & AI Management</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-orange-500/20 to-yellow-500/10 border border-orange-500/30 transition-all duration-300 cursor-pointer"
                     data-service="compliance">Responsible AI Governance & Compliance</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-indigo-500/20 to-purple-500/10 border border-indigo-500/30 transition-all duration-300 cursor-pointer"
                     data-service="performance">AI-Driven Performance Marketing</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-orange-500/20 to-yellow-500/10 border border-orange-500/30 transition-all duration-300 cursor-pointer"
                     data-service="mvp">AI-Powered MVP Development</div>
               </div>
            </div>

            <!-- Right Content (Now visible on all screens) -->
            <div class="w-full md:w-2/3" id="service-details-container">
               <div id="service-details" class="space-y-8">
                  <!-- Strategic AI Roadmap Design -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-teal-500/20 transition-all duration-300"
                     id="roadmap">
                     <h3 class="text-2xl font-bold text-white mb-4">Strategic AI Roadmap Design</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        We help you design an AI strategy that aligns with your unique business goals. You get a clear
                        roadmap showing exactly which AI solutions will drive growth. Our guidance ensures your AI
                        adoption is scalable, cost-effective, and practical. With our expertise, you can implement AI
                        confidently and efficiently.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/strategic-ai-road-map.png"
                        alt="strategic-ai-road-map">
                  </div>

                  <!-- Opportunity Assessment -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-blue-500/20 transition-all duration-300"
                     id="assessment">
                     <h3 class="text-2xl font-bold text-white mb-4">AI Readiness & Opportunity Assessment</h3>
                     <p class="text-gray-300 leading-relaxed">
                        We analyze your current systems, workflows, and data to see how ready your business is for AI.
                        This gives you clarity on opportunities and challenges before any investment. Our assessment
                        provides a step-by-step plan for smooth AI adoption. You know exactly what to prioritize and how
                        to move forward.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ai-readinessa-and-opportunity.png"
                        alt="ai-readinessa-and-opportunity">
                  </div>

                  <!-- Seamless -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-purple-500/20 transition-all duration-300"
                     id="seamless">
                     <h3 class="text-2xl font-bold text-white mb-4">Seamless AI Process Integration</h3>
                     <p class="text-gray-300 leading-relaxed">
                        We connect AI solutions directly with your existing processes to make operations faster and
                        easier. This eliminates repetitive work and increases efficiency without disruption. Our team
                        ensures every integration is seamless, reliable, and fits your business needs. You benefit from
                        automation that truly works for you.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ai-process.png"
                        alt="ai-process">
                  </div>

                  <!-- Custom AI Application Development -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-green-500/20 transition-all duration-300"
                     id="custom">
                     <h3 class="text-2xl font-bold text-white mb-4">Custom AI Application Development</h3>
                     <p class="text-gray-300 leading-relaxed">
                        We build AI applications tailored specifically to your industry and business challenges. These
                        solutions are secure, reliable, and scalable as your company grows. You gain tools that help you
                        stay ahead of competitors and improve performance. Our focus is on giving you AI that directly
                        impacts your business results.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/custom-ai-application.png"
                        alt="custom-ai-application">
                  </div>

                  <!-- AI System -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-yellow-500/20 transition-all duration-300"
                     id="ai-system">
                     <h3 class="text-2xl font-bold text-white mb-4">AI System Performance Optimization</h3>
                     <p class="text-gray-300 leading-relaxed">
                        We improve your current AI systems to make them faster, more accurate, and more effective. This
                        ensures you get higher ROI from your AI investment. Our optimizations address your business
                        needs while maintaining fairness and compliance. You can trust that your AI works smarter, not
                        harder.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/AI-DRIVEN-PERFORMANCE.png"
                        alt="ai-driven-performance">
                  </div>

                  <!-- Project Roadmapping -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-cyan-500/20 transition-all duration-300"
                     id="project-roadmapping">
                     <h3 class="text-2xl font-bold text-white mb-4">AI Project Roadmapping</h3>
                     <p class="text-gray-300 leading-relaxed">
                        We plan your AI projects with clear objectives, timelines, and budgets. This helps you avoid
                        risks, control costs, and stay on track. Our planning process ensures you know exactly how your
                        AI initiatives will progress. You get a structured path from idea to successful implementation.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/strategic-ai-road-map.png"
                        alt="strategic-ai-road-map">
                  </div>

                  <!-- Generative AI Consulting -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-pink-500/20 transition-all duration-300"
                     id="generative-ai">
                     <h3 class="text-2xl font-bold text-white mb-4">Generative AI Consulting</h3>
                     <p class="text-gray-300 leading-relaxed">
                        We show you how to use generative AI for content creation, automation, and engaging customers.
                        This makes your business more creative and productive. Our approach ensures safe and responsible
                        AI use throughout. You gain solutions that boost efficiency and drive innovation.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/gemerative-ai.png"
                        alt="generative-ai">
                  </div>

                  <!-- Testing & Reliability Validation -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-emerald-500/20 transition-all duration-300"
                     id="testing-reliability">
                     <h3 class="text-2xl font-bold text-white mb-4">AI Testing & Reliability Validation</h3>
                     <p class="text-gray-300 leading-relaxed">
                        We test your AI systems to make sure they are accurate, secure, and reliable. This ensures your
                        business decisions are based on trustworthy AI insights. Validation reduces risk and builds
                        confidence in AI adoption. You can implement AI knowing it will perform correctly and
                        responsibly.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ai-testing.png"
                        alt="ai-testing">
                  </div>

                  <!-- Data Preparation & AI Management -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-indigo-500/20 transition-all duration-300"
                     id="data-preparation">
                     <h3 class="text-2xl font-bold text-white mb-4">Data Preparation & AI Management</h3>
                     <p class="text-gray-300 leading-relaxed">
                        We prepare and manage your data so that AI solutions perform optimally. Clean, structured, and
                        compliant data ensures better insights and smooth operations. Our services remove the guesswork
                        from AI decision-making. You gain data you can trust to power smarter solutions.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/data-preparation.png"
                        alt="data-preparation">
                  </div>

                  <!-- Governance & Compliance -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-orange-500/20 transition-all duration-300"
                     id="compliance">
                     <h3 class="text-2xl font-bold text-white mb-4">Responsible AI Governance & Compliance</h3>
                     <p class="text-gray-300 leading-relaxed">
                        We ensure your AI solutions follow ethical standards and industry regulations. This builds trust
                        with your customers and stakeholders. Our frameworks make AI transparent, accountable, and
                        responsible. You can adopt AI confidently without worrying about compliance issues.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/responsive-ai-governce.png"
                        alt="responsive-ai-governce">
                  </div>

                  <!-- Performance Marketing -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-red-500/20 transition-all duration-300"
                     id="performance">
                     <h3 class="text-2xl font-bold text-white mb-4">AI-Driven Performance Marketing</h3>
                     <p class="text-gray-300 leading-relaxed">
                        We use AI to create smarter marketing campaigns that bring better leads, conversions, and ROI.
                        You get precise targeting and measurable growth. Ethical AI ensures customer privacy and trust
                        remain intact. Your business benefits from campaigns that are both effective and responsible.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ai-system-for-performance.png"
                        alt="performance-marketing">
                  </div>

                  <!-- MVP -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-purple-500/20 transition-all duration-300"
                     id="mvp">
                     <h3 class="text-2xl font-bold text-white mb-4">AI-Powered MVP Development</h3>
                     <p class="text-gray-300 leading-relaxed">
                        We build AI-powered MVPs to help you test ideas quickly and safely. This minimizes risk while
                        validating your concept before full-scale investment. You gain practical insights that help you
                        scale confidently. Our approach ensures your AI projects launch faster and smarter.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ai-powerd-mvp-development.png"
                        alt="ai-powerd-mvp-development">
                  </div>
               </div>
            </div>
         </div>
      </div>

      <script>
         document.addEventListener('DOMContentLoaded', function () {
            const serviceDetails = document.querySelectorAll('.service-detail');
            const navItems = document.querySelectorAll('.service-nav-item');

            function updateActiveNav() {
               let activeService = null;
               serviceDetails.forEach(detail => {
                  const rect = detail.getBoundingClientRect();
                  if (rect.top <= window.innerHeight / 2 && rect.bottom >= window.innerHeight / 2) {
                     activeService = detail.id;
                  }
               });

               navItems.forEach(item => {
                  if (item.dataset.service === activeService) {
                     item.classList.add('ring-2', 'ring-white', 'scale-105');
                  } else {
                     item.classList.remove('ring-2', 'ring-white', 'scale-105');
                  }
               });

               serviceDetails.forEach(detail => {
                  if (detail.id === activeService) {
                     detail.classList.add('ring-white/30', 'scale-[1.02]', 'shadow-2xl');
                  } else {
                     detail.classList.remove('ring-white/30', 'scale-[1.02]', 'shadow-2xl');
                  }
               });
            }

            // Smooth scroll for nav
            navItems.forEach(item => {
               item.addEventListener('click', function () {
                  const target = document.getElementById(this.dataset.service);
                  target.scrollIntoView({ behavior: 'smooth', block: 'center' });
               });
            });

            window.addEventListener('scroll', updateActiveNav);
            updateActiveNav();
         });
      </script>

      <style>
         html {
            scroll-behavior: smooth;
         }
      </style>
   </section>

   <!-- Why Choose Us Section -->
   <section id="why-us" class="py-10 md:py-20">
      <div class="container w-[90%] mx-auto">
         <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               Why Choose Equitysoft Technologies for
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                  AI Consulting Services and Solutions
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
               Choosing the right AI consulting partner can redefine how your business operates and grows. At Equitysoft
               Technologies, we specialize in building custom AI solutions that enhance efficiency, boost ROI, and
               enable innovation. Here’s what makes us a trusted choice for your AI transformation journey.
            </p>
         </div>
         <div class="grid grid-cols-1 lg:grid-cols-2">
            <div
               class="bg-transparent border border-teal-500/20 p-8 hover:bg-teal-600 hover:scale-[1.04] lg:hover:scale-[1.06] hover:rounded-xl transition-all duration-500">
               <div class="mb-6">
                  <i
                     class="fa-solid fa-puzzle-piece text-3xl text-teal-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Tailored, Not Template-Based</h3>
               <p class="text-gray-300">We don’t believe in one-size-fits-all AI models. Our experts design custom AI
                  strategies built around your unique goals and challenges. By deeply understanding your business
                  processes, we ensure every AI solution aligns perfectly with your objectives and delivers measurable
                  impact.</p>
            </div>
            <div
               class="bg-transparent hover:bg-blue-600 border border-blue-500/20 p-8 hover:scale-[1.04] lg:hover:scale-[1.06] hover:rounded-xl transition-all duration-500">
               <div class="mb-6">
                  <i
                     class="fa-solid fa-award text-3xl text-blue-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Dedicated AI Expertise</h3>
               <p class="text-gray-300">Our dedicated AI consulting team brings deep technical knowledge and strategic
                  insight to every project. We follow best practices in AI development and implementation to ensure
                  ethical, scalable, and efficient deployments that deliver long-term business value.</p>
            </div>
            <div
               class="group bg-transparent hover:bg-purple-600 border border-purple-500/20 p-8 hover:rounded-xl hover:scale-[1.04] lg:hover:scale-[1.06] transition-all duration-500">
               <div class="mb-6">
                  <i
                     class="fa-solid fa-chart-line text-3xl text-purple-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Focused on ROI and Growth</h3>
               <p class="text-gray-300">We design AI solutions that drive real business outcomes not just automation.
                  From process optimization to data-driven decision-making, our AI models are built to scale, ensuring
                  maximum return on investment while keeping operations efficient and cost-effective.</p>
            </div>
            <div
               class="group bg-transparent hover:bg-pink-600 border border-pink-500/20 p-8 hover:rounded-xl hover:scale-[1.04] lg:hover:scale-[1.06] transition-all duration-500">
               <div class="mb-4">
                  <i
                     class="fa-solid fa-microchip text-3xl text-pink-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Advanced AI Technologies</h3>
               <p class="text-gray-300">We stay ahead of the curve by adopting the latest in machine learning, NLP,
                  predictive analytics, and intelligent automation. Our future-ready solutions help businesses stay
                  competitive and continuously evolve with emerging technologies.</p>
            </div>
            <div
               class="group bg-transparent hover:bg-blue-600 to-teal-500/10 border border-emerald-500/20 p-8 hover:rounded-xl hover:scale-[1.04] lg:hover:scale-[1.06] transition-all duration-500">
               <div class="mb-4">
                  <i
                     class="fa-solid fa-shield-halved text-3xl text-emerald-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Commitment to Security and Compliance</h3>
               <p class="text-gray-300">Data protection is at the heart of everything we do. Our AI solutions are built
                  with multi-layered security, GDPR, and HIPAA compliance, ensuring complete transparency, data
                  integrity, and user trust so your business can innovate with confidence.</p>
            </div>
         </div>
      </div>
   </section>

   <!-- AI Technology Solutions Section -->
   <section id="ai-tech-solutions" class="py-10 md:py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/30 via-purple-900/40 to-pink-900/30"></div>
      <div class="absolute top-1/4 left-0 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl animate-pulse"></div>
      <div class="absolute bottom-1/4 right-0 w-96 h-96 bg-pink-500/20 rounded-full blur-3xl animate-pulse delay-500">
      </div>
      <div class="w-[90%] mx-auto relative z-10">
         <div class="text-center mb-20">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               AI Consulting & Software Capabilities
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                  We Deliver
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
               We provide comprehensive AI consulting services that help your business work smarter, scale faster, and
               cut operational costs. Our expert consultants guide you in adopting the right AI software solutions,
               building future-ready strategies, and integrating intelligent tools that align with your business goals
               and growth vision.
            </p>
         </div>

         <div class="swiper mySwiper-consulting">
            <div class="swiper-wrapper">

               <!-- AI Strategy & Roadmap -->
               <div class="swiper-slide">
                  <div
                     class="group relative bg-gradient-to-br from-slate-800/50 via-indigo-900/30 to-blue-900/50 rounded-3xl border border-indigo-500/30 overflow-hidden hover:border-indigo-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-indigo-500/30">
                     <div
                        class="absolute inset-0 bg-gradient-to-br from-indigo-500/10 to-blue-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                     </div>
                     <div class="relative p-10 text-center">
                        <div
                           class="w-20 h-20 rounded-full bg-gradient-to-br from-indigo-500/20 to-blue-500/30 flex items-center justify-center mx-auto mb-8 group-hover:scale-125 group-hover:rotate-180 transition-all duration-700">
                           <i
                              class="fa-solid fa-brain text-4xl text-indigo-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-indigo-300 transition-colors">
                           AI Strategy & Roadmap
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           We create a step-by-step AI strategy to guide your digital transformation. You get a clear,
                           future-ready plan that keeps your business competitive and efficient.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- AI-Powered Automation -->
               <div class="swiper-slide">
                  <div
                     class="group relative bg-gradient-to-br from-slate-800/50 via-purple-900/30 to-pink-900/50 rounded-3xl border border-purple-500/30 overflow-hidden hover:border-purple-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-purple-500/30">
                     <div
                        class="absolute inset-0 bg-gradient-to-br from-purple-500/10 to-pink-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                     </div>
                     <div class="relative p-10 text-center">
                        <div
                           class="w-20 h-20 rounded-full bg-gradient-to-br from-purple-500/20 to-pink-500/30 flex items-center justify-center mx-auto mb-8 group-hover:scale-125 group-hover:rotate-180 transition-all duration-700">
                           <i
                              class="fa-solid fa-magic-wand-sparkles text-4xl text-purple-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-purple-300 transition-colors">
                           AI-Powered Automation
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Our AI automation solutions reduce manual work and boost operational efficiency. Your team
                           can focus on high-value tasks while AI handles repetitive processes.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- AI App Development -->
               <div class="swiper-slide">
                  <div
                     class="group relative bg-gradient-to-br from-slate-800/50 via-pink-900/30 to-rose-900/50 rounded-3xl border border-pink-500/30 overflow-hidden hover:border-pink-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-pink-500/30">
                     <div
                        class="absolute inset-0 bg-gradient-to-br from-pink-500/10 to-rose-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                     </div>
                     <div class="relative p-10 text-center">
                        <div
                           class="w-20 h-20 rounded-full bg-gradient-to-br from-pink-500/20 to-rose-500/30 flex items-center justify-center mx-auto mb-8 group-hover:scale-125 group-hover:rotate-180 transition-all duration-700">
                           <i
                              class="fa-solid fa-comments text-4xl text-pink-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-pink-300 transition-colors">
                           AI App Development
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           We develop AI-powered mobile apps and websites that deliver real-time, intelligent results.
                           This helps your business provide smarter and faster customer experiences.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- AI Voice & Calling Agents -->
               <div class="swiper-slide">
                  <div
                     class="group relative bg-gradient-to-br from-slate-800/50 via-emerald-900/30 to-teal-900/50 rounded-3xl border border-emerald-500/30 overflow-hidden hover:border-emerald-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-emerald-500/30">
                     <div
                        class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-teal-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                     </div>
                     <div class="relative p-10 text-center">
                        <div
                           class="w-20 h-20 rounded-full bg-gradient-to-br from-emerald-500/20 to-teal-500/30 flex items-center justify-center mx-auto mb-8 group-hover:scale-125 group-hover:rotate-180 transition-all duration-700">
                           <i
                              class="fa-solid fa-robot text-4xl text-emerald-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-emerald-300 transition-colors">
                           AI Voice & Calling Agents
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Our AI voice and calling agents offer human-like conversations to improve customer service.
                           You can deliver instant, personalized support while reducing operational load.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- Custom AI Solutions -->
               <div class="swiper-slide">
                  <div
                     class="group relative bg-gradient-to-br from-slate-800/50 via-cyan-900/30 to-blue-900/50 rounded-3xl border border-cyan-500/30 overflow-hidden hover:border-cyan-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-cyan-500/30">
                     <div
                        class="absolute inset-0 bg-gradient-to-br from-cyan-500/10 to-blue-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                     </div>
                     <div class="relative p-10 text-center">
                        <div
                           class="w-20 h-20 rounded-full bg-gradient-to-br from-cyan-500/20 to-blue-500/30 flex items-center justify-center mx-auto mb-8 group-hover:scale-125 group-hover:rotate-180 transition-all duration-700">
                           <i
                              class="fa-solid fa-eye text-4xl text-cyan-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-cyan-300 transition-colors">
                           Custom AI Solutions
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           We build tailored AI applications for healthcare, finance, retail, e-commerce, and more. Each
                           solution is designed to solve your unique business challenges and improve performance.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- AI Integration with Existing Systems -->
               <div class="swiper-slide">
                  <div
                     class="group relative bg-gradient-to-br from-slate-800/50 via-amber-900/30 to-orange-900/50 rounded-3xl border border-amber-500/30 overflow-hidden hover:border-amber-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-amber-500/30">
                     <div
                        class="absolute inset-0 bg-gradient-to-br from-amber-500/10 to-orange-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                     </div>
                     <div class="relative p-10 text-center">
                        <div
                           class="w-20 h-20 rounded-full bg-gradient-to-br from-amber-500/20 to-orange-500/30 flex items-center justify-center mx-auto mb-8 group-hover:scale-125 group-hover:rotate-180 transition-all duration-700">
                           <i
                              class="fa-solid fa-chart-line text-4xl text-amber-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-amber-300 transition-colors">
                           AI Integration with Existing Systems
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           We integrate advanced AI tools like ChatGPT, Claude AI, Replit, GitHub Copilot, and Vapi into
                           your workflows. This maximizes productivity and ensures seamless operations.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- Data Analytics & AI Insights -->
               <div class="swiper-slide">
                  <div
                     class="group relative bg-gradient-to-br from-slate-800/50 via-teal-900/30 to-emerald-900/50 rounded-3xl border border-teal-500/30 overflow-hidden hover:border-teal-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-teal-500/30">
                     <div
                        class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-emerald-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                     </div>
                     <div class="relative p-10 text-center">
                        <div
                           class="w-20 h-20 rounded-full bg-gradient-to-br from-teal-500/20 to-emerald-500/30 flex items-center justify-center mx-auto mb-8 group-hover:scale-125 group-hover:rotate-180 transition-all duration-700">
                           <i
                              class="fa-solid fa-chart-pie text-4xl text-teal-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-teal-300 transition-colors">
                           Data Analytics & AI Insights
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           We transform raw data into actionable insights using AI analytics and predictive modeling.
                           This helps you make smarter, faster, and data-driven business decisions.
                        </p>
                     </div>
                  </div>
               </div>
            </div>
            <!-- <div class="swiper-pagination"></div> -->
         </div>

      </div>
   </section>
   <!-- AI Integration Benefits Section -->
   <section id="benefits" class="py-10 md:py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-teal-900/30 via-blue-900/40 to-purple-900/30"></div>
      <div class="hidden sm:block absolute top-0 left-1/4 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl"></div>
      <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
      <div class="container w-[90%] mx-auto relative z-10">
         <div class="text-center mb-20">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8">
               Our AI Consulting Approach
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">
                  for Your Business
               </span>
            </h2>
         </div>
         <div class="grid lg:grid-cols-2 gap-16">
            <!-- Automation -->
            <div
               class="group flex items-start gap-6 border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4 h-full">
               <span class="text-4xl md:text-6xl font-extrabold text-teal-300">1</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Discovery & Insights</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Our AI consulting approach blends strategy, innovation, and technology to help your business
                     harness the power of AI for smarter decisions and sustainable growth.
                  </p>
               </div>
            </div>
            <!-- Optimization -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-blue-300">2</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Strategic Roadmap</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Next, we create a custom AI strategy and roadmap aligned with your goals. This ensures long-term
                     growth and a clear plan for successful AI adoption.
                  </p>
               </div>
            </div>
            <!-- Data-Driven Insights -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-purple-300">3</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">AI Solution Design</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Our experts design tailored AI solutions and build prototypes to validate functionality. This
                     allows you to test ideas safely before full-scale deployment.
                  </p>
               </div>
            </div>
            <!-- Personalized Customer Experiences -->
            <div
               class="group flex items-start gap-6 border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4 h-full">
               <span class="text-4xl md:text-6xl font-extrabold text-pink-300">4</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Seamless Implementation</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     We integrate AI into your existing systems and workflows without disrupting daily operations. This
                     ensures smooth, fast, and efficient adoption.
                  </p>
               </div>
            </div>
            <!-- Enhanced Efficiency -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-emerald-300 ">5</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Optimization & Growth</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Post-deployment, we continuously refine and optimize your AI systems for better performance, higher
                     ROI, and scalability.
                  </p>
               </div>
            </div>
            <!-- Risk Mitigation -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-orange-300">6</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Continuous Support & Innovation</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     We provide ongoing support, monitoring, and upgrades to keep your AI solutions updated, efficient,
                     and future-ready.
                  </p>
               </div>
            </div>
         </div>
      </div>
   </section>
    <!-- Ai Models Section -->
   <section id="ai-models-section"
      class="py-24 px-6 lg:px-12 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
      <div class="max-w-7xl mx-auto">
         <!-- Header Section -->
         <div id="header-content" class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold mb-8 leading-tight text-white">
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">Transformative
                  AI Integration Models</span><br>That Deliver Results
            </h2>

            <div class="max-w-4xl mx-auto mb-12">
               <p class="text-lg md:text-xl text-gray-300 leading-relaxed">
                  We specialize in building artificial intelligence system models that revolutionize the way your
                  organization functions. From data processing to decision support, we leverage the top AI models to
                  integrate seamlessly into your infrastructure, boosting productivity, improving customer
                  experiences, and accelerating business outcomes.
               </p>
            </div>

            <!-- Divider -->
            <div class="w-full h-px bg-white opacity-20 mb-16"></div>
         </div>

         <!-- Models Grid - Single Grid Layout -->
         <div id="models-grid"
            class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4 lg:gap-6">

            <!-- All items in one grid -->
            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Gemma</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Orca</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Gemini</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">InstructGPT</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Flan</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">XLM</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">XLNet</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Turing
                  NLG</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Alpaca</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">GPT
                  4</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Llama
                  3</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">PaLM-2</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">UX
                  Pilot</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">DALL-E
                  2</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Whisper</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Stable
                  Diffusion</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Phi-2</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Vicuna</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Mistral</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Bloom
                  560m</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">SORA</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">BERT</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">T5</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">RoBERTa</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">ALBERT</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">ERNIE</span>
            </div>

            <div
               class="model-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-300 hover:bg-slate-800/50 hover:transform hover:translate-x-2 cursor-pointer border border-transparent hover:border-teal-500/30">
               <div
                  class="w-3 h-3 bg-teal-400 rounded-full flex-shrink-0 shadow-lg group-hover:bg-teal-300 transition-colors duration-300">
                  <div class="w-1.5 h-1.5 bg-white rounded-full m-auto"></div>
               </div>
               <span
                  class="text-white font-medium group-hover:text-teal-300 transition-colors duration-300 text-sm">Megatron-LM</span>
            </div>
         </div>
      </div>
   </section>
   <!-- Industry-Specific AI Section -->
   <section id="industry-ai" class="py-10 md:py-20 relative">
      <div class="absolute inset-0 bg-gradient-to-r from-purple-900/20 via-blue-900/30 to-teal-900/20"></div>
      <div class="absolute top-0 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-pulse"></div>
      <div
         class="hidden md:block absolute bottom-0 left-1/4 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl animate-pulse delay-1000">
      </div>
      <div class="container w-[90%] mx-auto z-[10]">
         <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="lg:sticky lg:top-24 lg:self-start">
               <div
                  class="inline-flex items-center gap-3 px-6 py-3 rounded-full bg-gradient-to-r from-purple-500/20 to-teal-500/20 border border-purple-500/30 mb-8">
                  <i class="fa-solid fa-industry text-purple-400"></i>
                  <span class="text-purple-300 font-semibold tracking-wider uppercase">Industry Solutions</span>
               </div>
               <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
                  AI Consulting Services
                  <br>
                  <span class="bg-clip-text text-transparent bg-gradient-to-r from-purple-400 via-blue-400 to-teal-400">
                     Across Industries
                  </span>
               </h2>
               <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
                  We help businesses harness the power of AI with industry-focused consulting solutions that solve real
                  challenges. Whether it’s improving operations, enhancing customer experience, or driving smarter
                  decisions, our AI strategies adapt to your unique goals and deliver measurable results across diverse
                  industries.
               </p>
            </div>
            <div id="accordion" class="space-y-4">
               <!-- Healthcare AI -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/60 via-red-900/20 to-pink-900/40 rounded-2xl border border-red-500/30 overflow-hidden hover:border-red-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-heart-pulse text-2xl text-red-400"></i>
                        <h3 class="text-lg font-bold text-white">
                           Healthcare</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        We help healthcare providers leverage AI for smarter diagnostics, patient monitoring, and
                        treatment planning. Solutions like AI-powered imaging and early disease & cancer detection
                        improve accuracy, speed, and patient outcomes.
                     </div>
                  </div>
               </div>

               <!-- eCommerce AI -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/60 via-orange-900/20 to-yellow-900/40 rounded-2xl border border-orange-500/30 overflow-hidden hover:border-orange-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-shopping-cart text-2xl text-orange-400"></i>
                        <h3 class="text-lg font-bold text-white">
                           E-commerce</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        We empower online businesses with AI to deliver personalized shopping experiences and optimized
                        operations. AI recommendation engines and dynamic pricing & inventory forecasting boost sales
                        and efficiency.
                     </div>
                  </div>
               </div>

               <!-- Manufacturing AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-indigo-900/20 to-purple-900/40 rounded-2xl border border-indigo-500/30 hover:border-indigo-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-industry text-2xl text-indigo-400"></i>
                        <h3 class="text-lg font-bold text-white">Manufacturing</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Our AI consulting modernizes factories with intelligent automation and quality control.
                        Solutions like AI-powered factory automation and defect detection with cobots increase
                        efficiency and reduce errors.
                     </div>
                  </div>
               </div>

               <!-- FinTech AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-emerald-900/20 to-green-900/40 rounded-2xl border border-emerald-500/30 hover:border-emerald-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-chart-line text-2xl text-emerald-400"></i>
                        <h3 class="text-lg font-bold text-white">FinTech</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI enhances decision-making, risk analysis, and customer services for financial solutions.
                        Predictive investment analytics and automated loan approvals enable smarter, faster financial
                        decisions.
                     </div>
                  </div>
               </div>

               <!-- Banking AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-teal-900/20 to-cyan-900/40 rounded-2xl border border-teal-500/30 hover:border-teal-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-building-columns text-2xl text-teal-400"></i>
                        <h3 class="text-lg font-bold text-white">Banking</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Our AI solutions strengthen security, automate compliance, and enhance customer experiences.
                        Tools like AI-driven fraud detection and smart chatbots provide 24/7 protection and support.
                     </div>
                  </div>
               </div>

               <!-- Insurance AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-pink-900/20 to-red-900/40 rounded-2xl border border-pink-500/30 hover:border-pink-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-shield-heart text-2xl text-pink-400"></i>
                        <h3 class="text-lg font-bold text-white">Insurance</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI makes insurance smarter with faster claims processing, accurate predictions, and better
                        pricing. Automated claims management and AI-powered risk prediction enhance customer
                        satisfaction and operational efficiency.
                     </div>
                  </div>
               </div>

               <!-- Lending AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-yellow-900/20 to-orange-900/40 rounded-2xl border border-yellow-500/30 hover:border-yellow-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-file-signature text-2xl text-yellow-400"></i>
                        <h3 class="text-lg font-bold text-white">Marketing</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI-driven strategies enable personalized, data-backed campaigns that boost ROI. Sentiment
                        analysis and AI-powered customer segmentation ensure smarter targeting and higher engagement.
                     </div>
                  </div>
               </div>


               <!-- Energy AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-green-900/20 to-lime-900/40 rounded-2xl border border-lime-500/30 hover:border-lime-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-bolt text-2xl text-lime-400"></i>
                        <h3 class="text-lg font-bold text-white">Supply Chain</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        We deliver predictive AI solutions to optimize supply chain efficiency and transparency.
                        Real-time shipment tracking and AI-based forecasting & dynamic pricing help reduce delays and
                        improve planning.
                     </div>
                  </div>
               </div>

               <!-- Restaurant AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-rose-900/20 to-pink-900/40 rounded-2xl border border-rose-500/30 hover:border-rose-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-utensils text-2xl text-rose-400"></i>
                        <h3 class="text-lg font-bold text-white">Food Industry</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI ensures food safety, compliance, and accurate demand forecasting. AI vision systems for
                        quality control and food safety monitoring help maintain standards while predicting demand
                        accurately.
                     </div>
                  </div>
               </div>

               <!-- Fitness AI -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/60 via-green-900/20 to-emerald-900/40 rounded-2xl border border-green-500/30 overflow-hidden hover:border-green-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-dumbbell text-2xl text-green-400"></i>
                        <h3 class="text-lg font-bold text-white">
                           Fitness</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI consulting in fitness builds platforms for smart personalization and progress tracking.
                        AI-powered workout personalization and virtual fitness coaching enhance user engagement and
                        health insights.
                     </div>
                  </div>
               </div>


            </div>

            <script>
               const headers = document.querySelectorAll(".accordion-header");

               headers.forEach(header => {
                  header.addEventListener("click", () => {
                     const content = header.nextElementSibling;
                     const icon = header.querySelector(".fa-chevron-down");
                     const isOpen = content.style.maxHeight && content.style.maxHeight !== "0px";

                     // Close all accordions
                     document.querySelectorAll(".accordion-content").forEach(c => {
                        c.style.maxHeight = null;
                        c.previousElementSibling.querySelector(".fa-chevron-down").classList.remove("rotate-180");
                     });

                     // Toggle current one
                     if (!isOpen) {
                        content.style.maxHeight = content.scrollHeight + "px";
                        icon.classList.add("rotate-180");
                     }
                  });
               });
            </script>

         </div>



      </div>
   </section>
   <!-- Integration Process Section -->
   <section id="integration-process" class="py-10 md:py-20 relative">
      <div class="absolute inset-0 bg-gradient-to-br from-blue-900/40 via-purple-900/30 to-slate-900/50"></div>
      <div class="absolute top-1/4 left-10 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>
      <div class="absolute bottom-1/4 right-10 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl"></div>

      <div class="container w-[90%] mx-auto relative z-10">
         <div class="text-center mb-20">
            <h2 class="text-3xl lg:text-4xl font-black text-white mb-8 leading-tight">
               Why Businesses Rely on Equitysoft for
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-purple-400">
                  Comprehensive AI Consulting Services
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
               At Equitysoft Technologies, we provide transparent, end-to-end AI consulting services that ensure
               seamless implementation and lasting business impact.
            </p>
         </div>

         <div class="max-w-5xl mx-auto space-y-8">
            <!-- Step 1 -->
            <div id="process-step-1"
               class="group backdrop-blur-2xl border-t rounded-3xl p-8 transition-all duration-500 sticky top-24">
               <div class="flex flex-col md:flex-row items-center gap-8">
                  <div class="flex-1">
                     <h3 class="text-2xl lg:text-3xl font-bold text-white mb-6">
                        <span class="text-teal-400 mr-4">01</span> Tailored AI Solutions, Not One-Size-Fits-All
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        We don’t offer generic AI models. Our consultants design custom AI solutions that match your
                        unique business challenges and goals. By analyzing your processes in detail, we ensure AI
                        integrates seamlessly and delivers measurable business impact.
                     </p>
                  </div>
                  <div
                     class="w-40 h-40 flex-shrink-0 bg-teal-500/10 rounded-2xl flex items-center justify-center border border-teal-500/20">
                     <i class="fa-solid fa-lightbulb text-6xl text-teal-400"></i>
                  </div>
               </div>
            </div>

            <!-- Step 2 -->
            <div id="process-step-2"
               class="group backdrop-blur-2xl border-t rounded-3xl p-8 transition-all duration-500 sticky top-24">
               <div class="flex flex-col md:flex-row items-center gap-8">
                  <div class="flex-1">
                     <h3 class="text-2xl lg:text-3xl font-bold text-white mb-6">
                        <span class="text-blue-400 mr-4">02</span> Dedicated AI Center of Excellence
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        Our AI Center of Excellence (CoE) standardizes best practices and accelerates adoption across
                        your business. With a focus on ethical, responsible AI, we ensure consistent, high-quality, and
                        scalable solutions for every initiative.
                     </p>
                  </div>
                  <div
                     class="w-40 h-40 flex-shrink-0 bg-blue-500/10 rounded-2xl flex items-center justify-center border border-blue-500/20">
                     <i class="fa-solid fa-database text-6xl text-blue-400"></i>
                  </div>
               </div>
            </div>

            <!-- Step 3 -->
            <div id="process-step-3"
               class="group backdrop-blur-2xl border-t rounded-3xl p-8 transition-all duration-500 sticky top-24">
               <div class="flex flex-col md:flex-row items-center gap-8">
                  <div class="flex-1">
                     <h3 class="text-2xl lg:text-3xl font-bold text-white mb-6">
                        <span class="text-purple-400 mr-4">03</span> ROI-Driven and Scalable Consulting
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        We build AI strategies with ROI and scalability in mind. From automation to predictive
                        analytics, our solutions help your business grow efficiently, reduce costs, and maximize returns
                        on every AI investment.
                     </p>
                  </div>
                  <div
                     class="w-40 h-40 flex-shrink-0 bg-purple-500/10 rounded-2xl flex items-center justify-center border border-purple-500/20">
                     <i class="fa-solid fa-gears text-6xl text-purple-400"></i>
                  </div>
               </div>
            </div>

            <!-- Step 4 -->
            <div id="process-step-4"
               class="group backdrop-blur-2xl border-t rounded-3xl p-8 transition-all duration-500 sticky top-24">
               <div class="flex flex-col md:flex-row items-center gap-8">
                  <div class="flex-1">
                     <h3 class="text-2xl lg:text-3xl font-bold text-white mb-6">
                        <span class="text-pink-400 mr-4">04</span> Cutting-Edge AI Technologies
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        We harness the latest in machine learning, NLP, computer vision, and predictive analytics. By
                        integrating modern tools with proven strategies, we provide future-ready AI solutions that adapt
                        to evolving business and market demands.
                     </p>
                  </div>
                  <div
                     class="w-40 h-40 flex-shrink-0 bg-pink-500/10 rounded-2xl flex items-center justify-center border border-pink-500/20">
                     <i class="fa-solid fa-rocket text-6xl text-pink-400"></i>
                  </div>
               </div>
            </div>
            <!-- Step 5 -->
            <div id="process-step-5"
               class="group backdrop-blur-2xl border-t rounded-3xl p-8 transition-all duration-500 sticky top-24">
               <div class="flex flex-col md:flex-row items-center gap-8">
                  <div class="flex-1">
                     <h3 class="text-2xl lg:text-3xl font-bold text-white mb-6">
                        <span class="text-green-400 mr-4">05</span> Data Security and Compliance First
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        Security and compliance are at the core of every solution we deliver. Robust data protection,
                        transparency, and adherence to global standards ensure your AI adoption is safe, trustworthy,
                        and fully compliant.
                     </p>
                  </div>
                  <div
                     class="w-40 h-40 flex-shrink-0 bg-green-500/10 rounded-2xl flex items-center justify-center border border-green-500/20">
                     <i class="fa-solid fa-clipboard-check text-6xl text-green-400"></i>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- CTA Section -->
   <section id="cta" class="py-10 md:py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-blue-900/50 to-purple-900/70"></div>
      <div class="absolute inset-0">
         <div
            class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_30%_40%,rgba(59,130,246,0.15),transparent_50%)]">
         </div>
         <div
            class="absolute top-0 right-0 w-full h-full bg-[radial-gradient(circle_at_70%_60%,rgba(147,51,234,0.15),transparent_50%)]">
         </div>
      </div>
      <div class="container w-[90%] mx-auto relative z-10 text-center">
         <div class="max-w-4xl mx-auto">
            <h2 class="text-5xl lg:text-6xl font-black text-white mb-8 leading-tight">
               Ready to elevate your
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">
                  business with AI?
               </span>
            </h2>
            <p class="text-xl text-gray-300 leading-relaxed mb-12">
               Our consulting solutions transform workflows, driving efficiency, innovation, and sustainable growth.
            </p>
            <div class="flex flex-wrap justify-center gap-6">
               <a href="https://equitysofttechnologies.com/contact-us/">
                  <button
                     class="group px-10 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-bold text-lg hover:shadow-2xl hover:shadow-teal-500/30 transition-all duration-500">
                     <span class="flex items-center gap-3">
                        Get Free Consultation
                        <i class="fa-solid fa-phone text-white"></i>
                     </span>
                  </button>
               </a>
            </div>
            <div class="grid md:grid-cols-3 gap-8 mt-16">
               <div class="text-center">
                  <div class="text-4xl font-bold text-teal-400 mb-2">24/7</div>
                  <div class="text-lg text-gray-300">AI Support</div>
               </div>
               <div class="text-center">
                  <div class="text-4xl font-bold text-blue-400 mb-2">99%</div>
                  <div class="text-lg text-gray-300">Success Rate</div>
               </div>
               <div class="text-center">
                  <div class="text-4xl font-bold text-purple-400 mb-2">100+</div>
                  <div class="text-lg text-gray-300">AI Projects</div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- FAQ Section -->
   <section id="faq" class="py-10 md:py-20 bg-black/30">
      <div class="container w-[90%] mx-auto">

         <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               Frequently Asked
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                  Questions
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
               Find quick answers to the most common queries about our AI consulting and integration services, helping
               you understand how we turn intelligent technology into business growth.
            </p>
         </div>

         <div class="max-w-3xl mx-auto space-y-6">
            <div
               class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
               <button onclick="toggleFaq(this)" class="w-full">
                  <div class="p-6">
                     <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                           How can AI consulting services help my business?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           AI consulting helps you save time, cut costs, and make smarter decisions. With the right
                           strategy, you can automate tasks, improve efficiency, and gain valuable insights from your
                           data.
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
                           Which businesses or industries can use AI consulting?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Almost every industry benefits healthcare, finance, eCommerce, real estate, logistics,
                           education, retail, and more. If you want better customer experience, higher sales, or
                           efficient operations, AI solutions can help.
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
                           What is your approach to AI consulting?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           We start by understanding your goals and challenges, creating a clear AI roadmap, selecting
                           the right tools, and designing solutions tailored to your business. Our focus is on
                           measurable growth and results.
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
                           Can AI be integrated with my current systems and software?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Yes. We integrate AI with CRM, ERP, websites, or mobile apps, so you enjoy AI benefits
                           without replacing your current setup.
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
                           Which technologies and programming languages do you use?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           We work with Python, R, TensorFlow, PyTorch, and cloud platforms like AWS, Azure, Google
                           Cloud, ensuring secure, scalable, high-performing AI solutions.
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
                           How do you ensure my data is safe in AI projects?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           We follow strict data security standards, including encryption, GDPR and HIPAA compliance,
                           and secure access controls. Your business data remains fully protected.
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
                           How long does it take to build an AI solution?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Timelines depend on complexity. A small AI model takes 4–6 weeks, while a complete AI
                           solution usually takes 3–6 months. We provide a clear timeline after reviewing your needs.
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
                           Why should I choose your AI consulting services?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           We are your AI strategy partners, not just developers. From planning to execution, we focus
                           on real business outcomes and provide ongoing support to ensure value.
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
                           Do you provide support after AI implementation?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Yes. We offer full post-implementation support, including monitoring, updates, and
                           optimization, so your AI continues to perform effectively over time.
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
         document.addEventListener('DOMContentLoaded', function () {
            var swiper = new Swiper(".mySwiper-consulting", {
               slidesPerView: 1,
               spaceBetween: 20,
               autoplay: {
                  delay: 2500,
                  disableOnInteraction: false,
               },
               breakpoints: {
                  640: {
                     slidesPerView: 1,
                     spaceBetween: 20,
                  },
                  768: {
                     slidesPerView: 2,
                     spaceBetween: 30,
                  },
                  1024: {
                     slidesPerView: 2,
                     spaceBetween: 30,
                  },
               },
               // pagination: {
               //    el: ".swiper-pagination",
               //    clickable: true,
               // },
            });
         });
      </script>
   </section>
</div>
<?php
get_footer();