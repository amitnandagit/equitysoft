<?php
/**
 * Template Name: AI Integration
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
               <span class="text-teal-300 font-semibold">AI Integration Services</span>
            </div>
            <h1 class="text-5xl lg:text-6xl xl:text-7xl font-black leading-tight">
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300">
                  Artificial Intelligence
               </span>
               <br>
               <span class="text-white">(AI) Integration Services</span>
            </h1>
            <p class="text-xl text-gray-300 leading-relaxed max-w-2xl mx-auto">
               Boost your business with powerful AI solutions for smart automation, improved decision-making, and
               rapid growth.
            </p>
            <div class="flex flex-wrap justify-center items-center gap-6 pt-8">
               <?php echo do_shortcode('[popup_anything id="14966"]'); ?>
               <!-- <a class="w-full sm:w-fit" href="<?php //echo get_site_url();?>/contact-us/">
                  <button
                     class="group relative px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden">
                     <span class="relative flex items-center gap-2">
                        Consult Our Expert
                        <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                     </span>
                  </button>
               </a> -->
               <a class="w-full sm:w-fit" href="<?php echo get_site_url();?>/our-portfolio/">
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
               Transforming businesses through intelligent AI solutions that drive innovation and growth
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
                           <h3 class="text-3xl font-bold text-white">What we do for your business</h3>
                           <p class="text-gray-300 leading-relaxed">
                              Your business deserves AI solutions that actually solve your problems. We integrate AI
                              into your systems to <a class="text-teal-400 font-medium"
                                 href="<?php echo get_site_url();?>/services/ai-development-services"
                                 target="_blank" rel="noopener noreferrer">automate repetitive tasks</a>, streamline
                              workflows, and reduce
                              errors. Our AI tools analyze data and provide actionable insights to help make smarter
                              decisions. From <a class="text-teal-400 font-medium"
                                 href="<?php echo get_site_url();?>/blogs/best-ai-chatbot-use-cases-in-healthcare-finance-and-e-commerce/"
                                 target="_blank" rel="noopener noreferrer">chatbots and virtual assistants</a> to
                              predictive analytics, we enhance
                              customer experiences and engagement. These solutions work seamlessly with your website,
                              mobile app, CRM, or payment systems. <a class="text-teal-400 font-medium"
                                 href="<?php echo get_site_url();?>/blogs/custom-ai-software-development-business"
                                 target="_blank" rel="noopener noreferrer">With AI</a> integration, your operations
                              become
                              faster, more efficient, and ready for growth.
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

   <!-- AI Integration Services Section -->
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
               We provide easy-to-adopt, reliable, and result-driven AI solutions. From seamless automation to
               <a class="text-teal-400 font-medium" href="<?php echo get_site_url();?>/mvp-development-services/"
                  target="_blank" rel="noopener noreferrer">smarter decision-making</a>, our integrations help your
               business move forward with measurable results.
            </p>
         </div>

         <!-- Unified Layout (Visible for both desktop & mobile) -->
         <div class="flex flex-col md:flex-row gap-8 min-h-[500px]">
            <!-- Left Navigation (Hidden on mobile) -->
            <div class="hidden md:block w-1/3 p-5 sticky top-20 self-start max-h-[80vh] overflow-y-auto">
               <div class="space-y-3 pr-4" id="service-nav">
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-teal-500/20 to-blue-500/10 border border-teal-500/30 transition-all duration-300 cursor-pointer"
                     data-service="consulting">AI Integration Consulting</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-blue-500/20 to-purple-500/10 border border-blue-500/30 transition-all duration-300 cursor-pointer"
                     data-service="automation">Workflow Automation</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-purple-500/20 to-pink-500/10 border border-purple-500/30 transition-all duration-300 cursor-pointer"
                     data-service="analytics">Data Integration & Analytics</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-green-500/20 to-blue-500/10 border border-green-500/30 transition-all duration-300 cursor-pointer"
                     data-service="aiml">AI/ML Models Integration</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-yellow-500/20 to-pink-500/10 border border-yellow-500/30 transition-all duration-300 cursor-pointer"
                     data-service="nlp">NLP Solutions</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-cyan-500/20 to-blue-500/10 border border-cyan-500/30 transition-all duration-300 cursor-pointer"
                     data-service="chatgpt">ChatGPT Integration</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-pink-500/20 to-rose-500/10 border border-pink-500/30 transition-all duration-300 cursor-pointer"
                     data-service="chatbot">AI Chatbot Assistants</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-emerald-500/20 to-teal-500/10 border border-emerald-500/30 transition-all duration-300 cursor-pointer"
                     data-service="iot">AI & IoT Integration</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-indigo-500/20 to-purple-500/10 border border-indigo-500/30 transition-all duration-300 cursor-pointer"
                     data-service="vision">Image & Video Recognition</div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-orange-500/20 to-yellow-500/10 border border-orange-500/30 transition-all duration-300 cursor-pointer"
                     data-service="predictive">Predictive Analytics</div>
               </div>
            </div>

            <!-- Right Content (Now visible on all screens) -->
            <div class="w-full md:w-2/3" id="service-details-container">
               <div id="service-details" class="space-y-8">
                  <!-- Consulting -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-teal-500/20 transition-all duration-300"
                     id="consulting">
                     <h3 class="text-2xl font-bold text-white mb-4">AI Integration and Implementation Consulting</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        Many businesses struggle to adopt AI because of its complexity and uncertainty. We make it
                        simple by guiding you through strategy, planning, and execution. Our team aligns AI solutions
                        with your business goals and ensures smooth integration into your existing ecosystem.
                     </p>
                     <img class="w-full rounded-xl mt-4 h-64 object-cover"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ai-integration.png"
                        alt="AI Integration and Implementation Consulting">
                  </div>

                  <!-- Automation -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-blue-500/20 transition-all duration-300"
                     id="automation">
                     <h3 class="text-2xl font-bold text-white mb-4">Workflow Automation</h3>
                     <p class="text-gray-300 leading-relaxed">
                        Manual, repetitive tasks slow down productivity and waste resources. With AI-powered workflow
                        automation, we <a class="text-teal-400 font-medium"
                           href="<?php echo get_site_url();?>/mvp-development-services" target="_blank"
                           rel="noopener noreferrer">streamline your operations</a>, reduce errors, and improve
                        efficiency. This means
                        your team can focus on high-value work while AI handles the routine.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/workflow-integration.png"
                        alt="Workflow Automation">
                  </div>

                  <!-- Analytics -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-purple-500/20 transition-all duration-300"
                     id="analytics">
                     <h3 class="text-2xl font-bold text-white mb-4">Data Integration and Analytics</h3>
                     <p class="text-gray-300 leading-relaxed">
                        Businesses often sit on large volumes of data but don't know how to use it effectively. We
                        collect, integrate, and analyze your data with AI-driven tools to deliver clear insights and
                        smarter decision-making.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/data-integration-and-analytics.png"
                        alt="Data Integration and Analytics">
                  </div>

                  <!-- AI/ML Models -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-green-500/20 transition-all duration-300"
                     id="aiml">
                     <h3 class="text-2xl font-bold text-white mb-4">AI/ML Models Integration</h3>
                     <p class="text-gray-300 leading-relaxed">
                        Generic solutions rarely solve specific business challenges. That's why we integrate
                        customized AI/ML models designed for your unique needs. From <a
                           class="text-teal-400 font-medium"
                           href="<?php echo get_site_url();?>/blogs/ai-in-digital-marketing/" target="_blank"
                           rel="noopener noreferrer">predictive analytics to
                           intelligent</a> automation.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ai-ml.png"
                        alt="AI/ML Models Integration">
                  </div>

                  <!-- NLP -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-yellow-500/20 transition-all duration-300"
                     id="nlp">
                     <h3 class="text-2xl font-bold text-white mb-4">NLP Solutions Integration</h3>
                     <p class="text-gray-300 leading-relaxed">
                        Communicating effectively with customers and processing text data is a challenge for many
                        businesses. Our <a class="text-teal-400 font-medium"
                           href="<?php echo get_site_url();?>/blogs/ai-transforming-ecommerce/" target="_blank"
                           rel="noopener noreferrer">NLP solutions</a> make this easier by enabling sentiment
                        analysis and automated
                        text processing.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/nlp-solution-integration.png"
                        alt="NLP Solutions Integration">
                  </div>

                  <!-- ChatGPT -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-cyan-500/20 transition-all duration-300"
                     id="chatgpt">
                     <h3 class="text-2xl font-bold text-white mb-4">ChatGPT Integration Services</h3>
                     <p class="text-gray-300 leading-relaxed">
                        Customers expect fast, human-like responses 24/7. By integrating ChatGPT into your systems,
                        we give you a <a class="text-teal-400 font-medium"
                           href="<?php echo get_site_url();?>/blogs/best-ai-chatbot-use-cases-in-healthcare-finance-and-e-commerce/"
                           target="_blank" rel="noopener noreferrer">virtual assistant that answers</a> queries and
                        automates conversations.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/chatgpt-integration-services.png"
                        alt="ChatGPT Integration Services">
                  </div>

                  <!-- Chatbot -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-pink-500/20 transition-all duration-300"
                     id="chatbot">
                     <h3 class="text-2xl font-bold text-white mb-4">AI-Powered Chatbot Assistants</h3>
                     <p class="text-gray-300 leading-relaxed">
                        High support costs and delayed responses hurt customer trust. Our <a
                           class="text-teal-400 font-medium"
                           href="<?php echo get_site_url();?>/blogs/best-ai-chatbot-use-cases-in-healthcare-finance-and-e-commerce/"
                           target="_blank" rel="noopener noreferrer">AI-driven chatbot
                           assistants</a> solve this with instant, personalized, and round-the-clock support.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/powerd-chatbot-assistant.png"
                        alt="AI-Powered Chatbot Assistants">
                  </div>

                  <!-- IoT -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-emerald-500/20 transition-all duration-300"
                     id="iot">
                     <h3 class="text-2xl font-bold text-white mb-4">AI and IoT Integration</h3>
                     <p class="text-gray-300 leading-relaxed">
                        Managing connected devices and extracting value from them is often complex. We combine <a
                           class="text-teal-400 font-medium"
                           href="<?php echo get_site_url();?>/blogs/what-is-vibe-coding" target="_blank"
                           rel="noopener noreferrer">AI
                           with IoT</a> to create smart ecosystems that monitor, automate, and optimize processes in
                        real-time.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ai-and-iot.png"
                        alt="AI and IoT Integration">
                  </div>

                  <!-- Vision -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-indigo-500/20 transition-all duration-300"
                     id="vision">
                     <h3 class="text-2xl font-bold text-white mb-4">Intelligent Image and Video Recognition</h3>
                     <p class="text-gray-300 leading-relaxed">
                        From security to quality control, businesses often miss insights hidden in visual data. Our
                        AI-powered image and video recognition detects objects and analyzes defects in real-time.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/intelligent-image-and-video.png"
                        alt="AI Integration Consulting">
                  </div>

                  <!-- Predictive -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-orange-500/20 transition-all duration-300"
                     id="predictive">
                     <h3 class="text-2xl font-bold text-white mb-4">Predictive Analytics and Forecasting</h3>
                     <p class="text-gray-300 leading-relaxed">
                        Uncertainty in business planning leads to missed opportunities and risks. With predictive
                        analytics, we analyze historical and real-time data to forecast outcomes accurately.
                     </p>
                     <img class="w-full rounded-xl mt-4"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/predctive-analysis-and-forcasting.png"
                        alt="Predictive Analytics and Forecasting">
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

   <!-- AI Expertise Section -->
   <section id="ai-tech-solutions" class="py-10 md:py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/30 via-purple-900/40 to-pink-900/30"></div>
      <div class="absolute top-1/4 left-0 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl animate-pulse"></div>
      <div class="absolute bottom-1/4 right-0 w-96 h-96 bg-pink-500/20 rounded-full blur-3xl animate-pulse delay-500">
      </div>
      <div class="w-[90%] mx-auto relative z-10">
         <div class="text-center mb-20">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               We Deploy AI That
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                  Drives Innovation
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
               From strategy to deployment, we create AI solutions that accelerate innovation,
               streamline operations, and unlock new opportunities for growth.
            </p>
         </div>

         <div class="swiper mySwiper">
            <div class="swiper-wrapper">

               <!-- Machine Learning -->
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
                           Machine Learning
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           We build AI models that learn from your data, uncover patterns, and help make smarter,
                           data-driven decisions to improve efficiency and results.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- Generative AI -->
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
                           Generative AI
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           We create AI that produces realistic text, images, and content, enabling creative
                           automation, content generation, and innovative designs.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- NLP -->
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
                           Natural Language Processing
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Our NLP solutions process and understand text, automate document handling, detect
                           sentiment, and extract meaningful insights from unstructured data.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- Robotic Process Automation -->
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
                           Robotic Process Automation
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           We automate repetitive tasks with RPA, reducing errors, saving time, and accelerating your
                           business workflows.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- Computer Vision -->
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
                           Computer Vision
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Our computer vision AI interprets images and videos for intelligent surveillance, quality
                           control, medical imaging, and more.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- Data Science & Analytics -->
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
                           Data Science & Analytics
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           We turn raw data into actionable insights through advanced analytics, visualization, and
                           modeling, helping you make smarter business decisions.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- Predictive Analysis -->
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
                           Predictive Analysis
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           We build predictive models to forecast trends, anticipate challenges, and uncover new
                           business opportunities proactively.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- Conversational AI -->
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
                              class="fa-solid fa-headset text-4xl text-pink-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-pink-300 transition-colors">
                           Conversational AI
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           We develop chatbots and virtual assistants that provide human-like interactions, improving
                           customer support and engagement while cutting operational costs.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- Edge AI -->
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
                              class="fa-solid fa-microchip text-4xl text-indigo-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-indigo-300 transition-colors">
                           Edge AI
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Our edge AI processes data in real-time at the source, reducing delays, improving privacy,
                           and boosting performance for IoT and mobile devices.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- Sentiment Analysis -->
               <div class="swiper-slide">
                  <div
                     class="group relative bg-gradient-to-br from-slate-800/50 via-red-900/30 to-rose-900/50 rounded-3xl border border-red-500/30 overflow-hidden hover:border-red-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-red-500/30">
                     <div
                        class="absolute inset-0 bg-gradient-to-br from-red-500/10 to-rose-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                     </div>
                     <div class="relative p-10 text-center">
                        <div
                           class="w-20 h-20 rounded-full bg-gradient-to-br from-red-500/20 to-rose-500/30 flex items-center justify-center mx-auto mb-8 group-hover:scale-125 group-hover:rotate-180 transition-all duration-700">
                           <i
                              class="fa-solid fa-face-smile text-4xl text-red-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-red-300 transition-colors">
                           Sentiment Analysis
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           We analyze customer emotions and feedback to help you strengthen relationships and deliver
                           personalized, empathetic experiences.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- Explainable AI -->
               <div class="swiper-slide">
                  <div
                     class="group relative bg-gradient-to-br from-slate-800/50 via-gray-900/30 to-neutral-900/50 rounded-3xl border border-gray-500/30 overflow-hidden hover:border-gray-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-gray-500/30">
                     <div
                        class="absolute inset-0 bg-gradient-to-br from-gray-500/10 to-neutral-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                     </div>
                     <div class="relative p-10 text-center">
                        <div
                           class="w-20 h-20 rounded-full bg-gradient-to-br from-gray-500/20 to-neutral-500/30 flex items-center justify-center mx-auto mb-8 group-hover:scale-125 group-hover:rotate-180 transition-all duration-700">
                           <i
                              class="fa-solid fa-scale-balanced text-4xl text-gray-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-gray-300 transition-colors">
                           Explainable AI
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Our XAI models provide transparent decision-making so you can understand how AI reaches
                           conclusions and stay compliant with regulations.
                        </p>
                     </div>
                  </div>
               </div>

               <!-- Green AI -->
               <div class="swiper-slide">
                  <div
                     class="group relative bg-gradient-to-br from-slate-800/50 via-green-900/30 to-emerald-900/50 rounded-3xl border border-green-500/30 overflow-hidden hover:border-green-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-green-500/30">
                     <div
                        class="absolute inset-0 bg-gradient-to-br from-green-500/10 to-emerald-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                     </div>
                     <div class="relative p-10 text-center">
                        <div
                           class="w-20 h-20 rounded-full bg-gradient-to-br from-green-500/20 to-emerald-500/30 flex items-center justify-center mx-auto mb-8 group-hover:scale-125 group-hover:rotate-180 transition-all duration-700">
                           <i
                              class="fa-solid fa-leaf text-4xl text-green-400 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-green-300 transition-colors">
                           Green AI
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           We design energy-efficient AI solutions that minimize computing power and reduce your
                           carbon footprint, promoting sustainable technology use.
                        </p>
                     </div>
                  </div>
               </div>

            </div>
         </div>

      </div>
      <script>
         document.addEventListener('DOMContentLoaded', function () {
            var swiper = new Swiper(".mySwiper", {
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

            });
         });
      </script>
   </section>

   <!-- AI Integration Benefits Section -->
   <section id="benefits" class="py-10 md:py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-teal-900/30 via-blue-900/40 to-purple-900/30"></div>
      <div class="hidden sm:block absolute top-0 left-1/4 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl"></div>
      <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
      <div class="container w-[90%] mx-auto relative z-10">
         <div class="text-center mb-20">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8">
               AI Integration Benefits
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
                  <h3 class="text-3xl font-bold text-white mb-4">Automation</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Doing the same tasks again and again takes a lot of time. With AI, these routine jobs get
                     done automatically. This saves time, reduces mistakes, and allows teams to focus on more
                     important work.
                  </p>
               </div>
            </div>
            <!-- Optimization -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-blue-300">2</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Optimization</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Sometimes work feels slow and resources don't get used properly. AI helps make processes
                     faster and smoother by cutting out extra steps. This means less effort, better use of
                     resources, and quicker results.
                  </p>
               </div>
            </div>
            <!-- Data-Driven Insights -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-purple-300">3</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Data-Driven Insights</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Businesses often collect a lot of data but don't know how to use it. AI turns this data into
                     clear insights and predictions. This makes it easier to plan, solve problems early, and make
                     smart decisions.
                  </p>
               </div>
            </div>
            <!-- Personalized Customer Experiences -->
            <div
               class="group flex items-start gap-6 border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4 h-full">
               <span class="text-4xl md:text-6xl font-extrabold text-pink-300">4</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Personalized Customer Experiences</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Customers don't like being treated the same as everyone else. With AI, businesses can give
                     personal experiences like chatbots that answer quickly or recommendations based on what
                     people like. This keeps customers happy and connected.
                  </p>
               </div>
            </div>
            <!-- Enhanced Efficiency -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-emerald-300 ">5</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Enhanced Efficiency</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Manual work slows things down and can lead to errors. AI makes work faster and more accurate
                     by automating repetitive tasks. This improves overall performance and saves both time and
                     cost.
                  </p>
               </div>
            </div>
            <!-- Risk Mitigation -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-orange-300">6</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Risk Mitigation</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Problems often show up when it's too late. AI helps spot unusual activities and possible
                     risks in advance. This way, businesses can prevent issues before they happen and keep
                     operations running smoothly.
                  </p>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- Meet the Minds Section -->
   <section id="ai-team-section" class="py-20 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
      <div class="max-w-7xl mx-auto px-6">
         <div id="section-header" class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Meet the Minds <br> <span
                  class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400"> Powering
                  Your AI
                  Integration</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-4xl mx-auto leading-relaxed">
               Our team builds more than software. We blend data science, systems engineering, and industry know-how
               to design AI solutions that produce measurable results. With practical strategy and deep technical
               experience, we help you adopt AI in ways that are secure, scalable, and aligned with your business
               goals.
            </p>
         </div>

         <div class="relative">
            <!-- Swiper -->
            <div class="swiper aiTeamSwiper">
               <div class="swiper-wrapper">
                  <!-- Slide 1 -->
                  <div class="swiper-slide ">
                     <div class="mx-1.5 ">
                        <div
                           class=" bg-slate-800/60 backdrop-blur-xl border border-teal-500/30 rounded-2xl p-8 shadow-2xl hover:shadow-teal-500/20 transition-all duration-300  hover:border-teal-400/60 group">
                           <div class="mb-6 overflow-hidden rounded-xl">
                              <img class="w-full h-48 object-cover"
                                 src="https://storage.googleapis.com/uxpilot-auth.appspot.com/a19494a393-c1f540cf53fb3246be11.png"
                                 alt="professional data scientist analyzing charts and algorithms in modern office with multiple monitors" />
                           </div>
                           <h3 class="text-2xl font-bold text-white mb-4">Data Scientists</h3>
                           <p class="text-gray-300 leading-relaxed">
                              They mine and model your data to uncover actionable signals, build predictive models,
                              and turn raw information into practical strategies that power smarter products.
                           </p>
                        </div>
                     </div>
                  </div>

                  <!-- Slide 2 -->
                  <div class="swiper-slide ">
                     <div class="mx-1.5 ">
                        <div
                           class=" bg-slate-800/60 backdrop-blur-xl border border-blue-500/30 rounded-2xl p-8 shadow-2xl hover:shadow-blue-500/20 transition-all duration-300  hover:border-blue-400/60 group">
                           <div class="mb-6 overflow-hidden rounded-xl">
                              <img class="w-full h-48 object-cover"
                                 src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/machine-learning.png"
                                 alt="machine learning engineer optimizing neural network models on high-tech workstation with code and graphs" />
                           </div>
                           <h3 class="text-2xl font-bold text-white mb-4">Machine Learning Engineers</h3>
                           <p class="text-gray-300 leading-relaxed">
                              They refine and optimize models for real-world use, handling feature pipelines, model
                              tuning, and production-ready code so AI performs reliably at scale.
                           </p>
                        </div>
                     </div>
                  </div>

                  <!-- Slide 3 -->
                  <div class="swiper-slide ">
                     <div class="mx-1.5 ">
                        <div
                           class=" bg-slate-800/60 backdrop-blur-xl border border-purple-500/30 rounded-2xl p-8 shadow-2xl hover:shadow-purple-500/20 transition-all duration-300  hover:border-purple-400/60 group">
                           <div class="mb-6 overflow-hidden rounded-xl">
                              <img class="w-full h-48 object-cover"
                                 src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/solution-architects.png"
                                 alt="solution architect designing system blueprints with network diagrams and cloud infrastructure planning" />
                           </div>
                           <h3 class="text-2xl font-bold text-white mb-4">Solution Architects</h3>
                           <p class="text-gray-300 leading-relaxed">
                              They design the system-level plan that connects AI with your existing tech, defining
                              interfaces, data flows, and deployment patterns to ensure smooth implementation.
                           </p>
                        </div>
                     </div>
                  </div>

                  <!-- Slide 4 -->
                  <div class="swiper-slide ">
                     <div class="mx-1.5 ">
                        <div
                           class=" bg-slate-800/60 backdrop-blur-xl border border-pink-500/30 rounded-2xl p-8 shadow-2xl hover:shadow-pink-500/20 transition-all duration-300  hover:border-pink-400/60 group">
                           <div class="mb-6 overflow-hidden rounded-xl">
                              <img class="w-full h-48 object-cover"
                                 src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/AI-developers.png"
                                 alt="AI developer coding custom interfaces and integrations with multiple programming languages on modern setup" />
                           </div>
                           <h3 class="text-2xl font-bold text-white mb-4">AI Developers</h3>
                           <p class="text-gray-300 leading-relaxed">
                              They integrate models into applications, craft custom modules and APIs, and build the
                              interfaces that let teams and customers interact with AI safely and easily.
                           </p>
                        </div>
                     </div>
                  </div>

                  <!-- Slide 5 -->
                  <div class="swiper-slide ">
                     <div class="mx-1.5 ">
                        <div
                           class=" bg-slate-800/60 backdrop-blur-xl border border-emerald-500/30 rounded-2xl p-8 shadow-2xl hover:shadow-emerald-500/20 transition-all duration-300  hover:border-emerald-400/60 group">
                           <div class="mb-6 overflow-hidden rounded-xl">
                              <img class="w-full h-48 object-cover"
                                 src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/product-manager.png"
                                 alt="product manager reviewing AI roadmap with stakeholders in modern conference room with digital displays" />
                           </div>
                           <h3 class="text-2xl font-bold text-white mb-4">Product Managers</h3>
                           <p class="text-gray-300 leading-relaxed">
                              They steer delivery from kickoff to launch, coordinate cross-functional teams, track
                              milestones, and keep communication clear so projects finish on time and on budget.
                           </p>
                        </div>
                     </div>
                  </div>

                  <!-- Slide 6 -->
                  <div class="swiper-slide ">
                     <div class="mx-1.5 ">
                        <div
                           class=" bg-slate-800/60 backdrop-blur-xl border border-orange-500/30 rounded-2xl p-8 shadow-2xl hover:shadow-orange-500/20 transition-all duration-300  hover:border-orange-400/60 group">
                           <div class="mb-6 overflow-hidden rounded-xl">
                              <img class="w-full h-48 object-cover"
                                 src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/devops-engineer.png"
                                 alt="DevOps engineer managing AI infrastructure deployment with cloud services and monitoring dashboards" />
                           </div>
                           <h3 class="text-2xl font-bold text-white mb-4">DevOps Engineers</h3>
                           <p class="text-gray-300 leading-relaxed">
                              They automate deployment, monitoring, and security, making sure models run
                              continuously, recover from failures, and meet operational and compliance requirements.
                           </p>
                        </div>
                     </div>
                  </div>

                  <!-- Slide 7 -->
                  <div class="swiper-slide ">
                     <div class="mx-1.5 ">
                        <div
                           class=" bg-slate-800/60 backdrop-blur-xl border border-indigo-500/30 rounded-2xl p-8 shadow-2xl hover:shadow-indigo-500/20 transition-all duration-300  hover:border-indigo-400/60 group">
                           <div class="mb-6 overflow-hidden rounded-xl">
                              <img class="w-full h-48 object-cover"
                                 src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ux-designer.png"
                                 alt="UX designer creating intuitive AI interfaces with user journey maps and interaction prototypes" />
                           </div>
                           <h3 class="text-2xl font-bold text-white mb-4">Domain Experts and Business Analysts</h3>
                           <p class="text-gray-300 leading-relaxed">
                              They translate business priorities into technical scope, validate use cases, and ensure
                              solutions align with industry rules and real customer needs.
                           </p>
                        </div>
                     </div>
                  </div>
               </div>

            </div>
         </div>
      </div>

      <style>
         /* Equal height slides */
        .aiTeamSwiper .swiper-wrapper {
            align-items: stretch;
            /* This makes all slides equal height */
         }

        .aiTeamSwiper .swiper-slide {
            height: auto;
            /* Allow natural height */
            display: flex;
            /* Enable flex for child alignment */
         }

        .aiTeamSwiper .swiper-slide>div {
            width: 100%;
            /* Full width */
            display: flex;
            /* Flex for inner content */
            flex-direction: column;
            /* Stack content vertically */
         }

        .aiTeamSwiper .swiper-slide>div>div {
            flex-grow: 1;
            /* Make content area grow to fill space */
            display: flex;
            flex-direction: column;
         }

        .aiTeamSwiper .swiper-slide p {
            flex-grow: 1;
            /* Paragraph takes remaining space */
         }
      </style>

      <script>
         // Initialize Swiper
         document.addEventListener('DOMContentLoaded', function () {
            const swiper = new Swiper('.aiTeamSwiper', {
               slidesPerView: 1,
               spaceBetween: 24,
               loop: true,
               autoplay: {
                  delay: 4000,
                  disableOnInteraction: false,
               },
               pagination: {
                  el: '.swiper-pagination',
                  clickable: true,
                  renderBullet: function (index, className) {
                     return '<div class="' + className + ' w-3 h-3 rounded-full cursor-pointer transition-all duration-300"></div>';
                  },
               },
               navigation: {
                  nextEl: '.swiper-button-next',
                  prevEl: '.swiper-button-prev',
               },
               breakpoints: {
                  640: {
                     slidesPerView: 1,
                     spaceBetween: 24,
                  },
                  768: {
                     slidesPerView: 2,
                     spaceBetween: 24,
                  },
                  1024: {
                     slidesPerView: 3,
                     spaceBetween: 24,
                  },
                  1280: {
                     slidesPerView: 4,
                     spaceBetween: 24,
                  },
               },
            });
         });
      </script>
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
                  Industry-Specific AI Development
                  <br>
                  <span class="bg-clip-text text-transparent bg-gradient-to-r from-purple-400 via-blue-400 to-teal-400">
                     That Drive Innovation
                  </span>
               </h2>
               <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
                  Empower your business with tailored AI solutions designed for your industry.
                  From automation to advanced insights, we build intelligent systems that fuel growth and innovation.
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
                           Healthcare AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Integrate AI into healthcare systems to predict health risks early, analyze patient records,
                        and improve treatment decisions. Automate scheduling and data management to save time and
                        reduce errors.
                     </div>
                  </div>
               </div>

               <!-- Retail AI -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/60 via-green-900/20 to-emerald-900/40 rounded-2xl border border-green-500/30 overflow-hidden hover:border-green-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-store text-2xl text-green-400"></i>
                        <h3 class="text-lg font-bold text-white">
                           Retail AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Streamline retail operations with AI that manages inventory, avoids stockouts, and analyzes
                        buying behavior. Personalized product suggestions and automated marketing campaigns help
                        increase sales and customer loyalty.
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
                           eCommerce AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Enhance eCommerce platforms by integrating AI for product recommendations, order management,
                        and 24/7 chat support. AI also generates engaging product descriptions and visuals to boost
                        customer engagement.
                     </div>
                  </div>
               </div>

               <!-- Manufacturing AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-indigo-900/20 to-purple-900/40 rounded-2xl border border-indigo-500/30 hover:border-indigo-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-industry text-2xl text-indigo-400"></i>
                        <h3 class="text-lg font-bold text-white">Manufacturing AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Bring intelligence to factories with AI that predicts machine breakdowns, ensures product
                        quality, and manages supply chains. This reduces downtime, speeds up production, and lowers
                        costs.
                     </div>
                  </div>
               </div>

               <!-- Automotive AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-blue-900/20 to-cyan-900/40 rounded-2xl border border-blue-500/30 hover:border-blue-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-car text-2xl text-blue-400"></i>
                        <h3 class="text-lg font-bold text-white">Automotive AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI integration helps detect vehicle issues before they become major problems, lowering
                        maintenance costs. It also enables personalized offers and reminders, keeping customers
                        engaged.
                     </div>
                  </div>
               </div>

               <!-- FinTech AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-emerald-900/20 to-green-900/40 rounded-2xl border border-emerald-500/30 hover:border-emerald-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-chart-line text-2xl text-emerald-400"></i>
                        <h3 class="text-lg font-bold text-white">FinTech AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Add AI to financial services to detect risks, prevent fraud, and provide investment insights.
                        Automated approvals, faster monitoring, and better analytics improve financial
                        decision-making.
                     </div>
                  </div>
               </div>

               <!-- Banking AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-teal-900/20 to-cyan-900/40 rounded-2xl border border-teal-500/30 hover:border-teal-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-building-columns text-2xl text-teal-400"></i>
                        <h3 class="text-lg font-bold text-white">Banking AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI-powered chatbots provide instant customer service, while automation speeds up loan
                        approvals and compliance checks. Data analytics support smarter, faster banking operations.
                     </div>
                  </div>
               </div>

               <!-- Insurance AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-pink-900/20 to-red-900/40 rounded-2xl border border-pink-500/30 hover:border-pink-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-shield-heart text-2xl text-pink-400"></i>
                        <h3 class="text-lg font-bold text-white">Insurance AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Integrate AI into insurance systems to process claims faster, suggest personalized policies,
                        and offer instant customer support through chatbots, improving client satisfaction.
                     </div>
                  </div>
               </div>

               <!-- Lending AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-yellow-900/20 to-orange-900/40 rounded-2xl border border-yellow-500/30 hover:border-yellow-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-file-signature text-2xl text-yellow-400"></i>
                        <h3 class="text-lg font-bold text-white">Lending AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI simplifies lending by checking eligibility, verifying documents, and predicting loan
                        defaults. This ensures safer, faster lending with reduced risks.
                     </div>
                  </div>
               </div>

               <!-- Payment AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-purple-900/20 to-fuchsia-900/40 rounded-2xl border border-purple-500/30 hover:border-purple-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-credit-card text-2xl text-purple-400"></i>
                        <h3 class="text-lg font-bold text-white">Payment AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI integration makes payments secure by detecting fraud in real-time and analyzing
                        transactions. Customers also benefit from personalized payment recommendations.
                     </div>
                  </div>
               </div>

               <!-- Energy AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-green-900/20 to-lime-900/40 rounded-2xl border border-lime-500/30 hover:border-lime-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-bolt text-2xl text-lime-400"></i>
                        <h3 class="text-lg font-bold text-white">Energy AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Manage energy systems smarter with AI that predicts equipment issues, optimizes smart grids,
                        and reduces energy waste cutting costs while improving efficiency.
                     </div>
                  </div>
               </div>

               <!-- Logistics AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-orange-900/20 to-amber-900/40 rounded-2xl border border-orange-500/30 hover:border-orange-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-truck-fast text-2xl text-orange-400"></i>
                        <h3 class="text-lg font-bold text-white">Logistics AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI helps logistics companies find faster delivery routes, predict inventory needs, and track
                        shipments in real time. This saves money, reduces delays, and improves customer satisfaction.
                     </div>
                  </div>
               </div>

               <!-- Transportation AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-cyan-900/20 to-sky-900/40 rounded-2xl border border-cyan-500/30 hover:border-cyan-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-bus text-2xl text-cyan-400"></i>
                        <h3 class="text-lg font-bold text-white">Transportation AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Integrate AI to predict traffic patterns, monitor fleets, and schedule drivers efficiently.
                        This improves service reliability, reduces delays, and lowers costs.
                     </div>
                  </div>
               </div>

               <!-- Restaurant AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-rose-900/20 to-pink-900/40 rounded-2xl border border-rose-500/30 hover:border-rose-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-utensils text-2xl text-rose-400"></i>
                        <h3 class="text-lg font-bold text-white">Restaurant AI Integration</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI integration makes restaurant operations seamless with personalized menu suggestions,
                        automated reservations, and real-time customer feedback analysis, leading to better service
                        and happy customers.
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
   <section id="ai-integration-hero" class="py-20">
      <div class="container w-[90%] mx-auto px-6">
         <div class="bg-slate-800 rounded-3xl shadow-2xl overflow-hidden">
            <div class="flex">
               <!-- Left Column - Text Content -->
               <div class="p-12 lg:p-16 flex flex-col justify-center">
                  <div class="space-y-8">
                     <h2 class="text-3xl md:text-4xl font-bold text-white leading-tight">
                        AI Integration Is Transforming Businesses Faster Than You Imagine
                     </h2>

                     <p class="text-xl text-gray-300 leading-relaxed">
                        By 2026, organizations that embed AI into their core operations will lead the way in innovation,
                        efficiency, and market growth. The question is are you ready to take the leap?
                     </p>

                     <div class="space-y-4">
                        <div class="flex items-start space-x-4">
                           <div
                              class="w-6 h-6 bg-gradient-to-r from-teal-500 to-blue-500 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                              <i class="fa-solid fa-check text-white text-sm"></i>
                           </div>
                           <p class="text-lg text-gray-300 font-medium">Simplify processes and reduce IT workload</p>
                        </div>

                        <div class="flex items-start space-x-4">
                           <div
                              class="w-6 h-6 bg-gradient-to-r from-teal-500 to-blue-500 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                              <i class="fa-solid fa-check text-white text-sm"></i>
                           </div>
                           <p class="text-lg text-gray-300 font-medium">Boost response speed with adaptive, intelligent
                              systems</p>
                        </div>

                        <div class="flex items-start space-x-4">
                           <div
                              class="w-6 h-6 bg-gradient-to-r from-teal-500 to-blue-500 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                              <i class="fa-solid fa-check text-white text-sm"></i>
                           </div>
                           <p class="text-lg text-gray-300 font-medium">Enhance reliability, uptime, and performance
                              across platforms</p>
                        </div>

                        <div class="flex items-start space-x-4">
                           <div
                              class="w-6 h-6 bg-gradient-to-r from-teal-500 to-blue-500 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                              <i class="fa-solid fa-check text-white text-sm"></i>
                           </div>
                           <p class="text-lg text-gray-300 font-medium">Gain a competitive edge with AI-powered
                              efficiency</p>
                        </div>
                     </div>

                     <div id="cta-section" class="text-left" bis_skin_checked="1">
                        <a class="w-full sm:w-fit" href="https://equitysofttechnologiespvtltd.zohobookings.in/portal-embed#/pm">
                           <button
                              class="group relative px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden">
                              <span class="relative flex items-center gap-2">
                                 Connect with our AI experts today
                                 <svg
                                    class="svg-inline--fa fa-arrow-right group-hover:translate-x-1 transition-transform"
                                    aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-right"
                                    role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"
                                    data-fa-i2svg="">
                                    <path fill="currentColor"
                                       d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z">
                                    </path>
                                 </svg><!-- <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i> Font Awesome fontawesome.com -->
                              </span>
                           </button>
                        </a>
                     </div>
                  </div>
               </div>

               <!-- Right Column - Visual -->
               <div class="bg-gradient-to-br from-blue-600 via-blue-800 to-black flex items-center justify-center">
                  <div class="w-full h-full flex items-center justify-center">
                     <img class="w-full h-full object-cover"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/ai-integration-cta.png"
                        alt="futuristic AI robot facing forward, interacting with glowing circular digital interface, sci-fi holographic display, blue and cyan lighting, high-tech laboratory setting, sleek metallic design, professional 3D render" />
                  </div>
               </div>
            </div>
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
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               Step-by-Step AI Integration
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-purple-400">
                  Process for Business
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
               We follow a structured and transparent process to ensure your AI integration is a seamless success
               from start to finish.
            </p>
         </div>

         <div class="max-w-5xl mx-auto space-y-8">
            <!-- Step 1 -->
            <div id="process-step-1"
               class="group backdrop-blur-2xl border-t rounded-3xl p-8 transition-all duration-500 sticky top-24">
               <div class="flex flex-col md:flex-row items-center gap-8">
                  <div class="flex-1">
                     <h3 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                        <span class="text-teal-400 mr-4">01</span> Ideation
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        We start by understanding your product, user needs, and business goals. Then we move ahead to
                        the part where we create a clear roadmap.
                     </p>
                     <p class="text-lg text-gray-200">
                        <span class="font-semibold text-teal-300">Outcome:</span> A detailed scope with relevant
                        features and their timeline.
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
                     <h3 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                        <span class="text-blue-400 mr-4">02</span> Data Preparation
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        We always build a scalable AI services and pair it with the right tools to ensure a robust
                        and future-proof system.
                     </p>
                     <p class="text-lg text-gray-200">
                        <span class="font-semibold text-blue-300">Outcome:</span> A rock-solid foundation that is
                        built for long-term maintainability and speed.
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
                     <h3 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                        <span class="text-purple-400 mr-4">03</span> Model Selection
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        Our engineers develop and train the AI models, then seamlessly integrate them into your
                        existing workflows with minimal disruption.
                     </p>
                     <p class="text-lg text-gray-200">
                        <span class="font-semibold text-purple-300">Outcome:</span> A fully functional AI solution
                        integrated into your business operations.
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
                     <h3 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                        <span class="text-pink-400 mr-4">04</span> AI Integration
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        We deploy the solution and continuously monitor its performance, making data-driven
                        optimizations to maximize efficiency and ROI.
                     </p>
                     <p class="text-lg text-gray-200">
                        <span class="font-semibold text-pink-300">Outcome:</span> A deployed, high-performing AI
                        system with ongoing support and improvement.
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
                     <h3 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                        <span class="text-green-400 mr-4">05</span> Testing
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        Rigorous testing is performed to ensure the AI solution works as intended, is secure, and
                        delivers reliable results. We validate performance, accuracy, and stability before going
                        live.
                     </p>
                     <p class="text-lg text-gray-200">
                        <span class="font-semibold text-green-300">Outcome:</span> A thoroughly tested AI system
                        ready for deployment.
                     </p>
                  </div>
                  <div
                     class="w-40 h-40 flex-shrink-0 bg-green-500/10 rounded-2xl flex items-center justify-center border border-green-500/20">
                     <i class="fa-solid fa-clipboard-check text-6xl text-green-400"></i>
                  </div>
               </div>
            </div>
            <!-- Step 6 -->
            <div id="process-step-6"
               class="group backdrop-blur-2xl border-t rounded-3xl p-8 transition-all duration-500 sticky top-24">
               <div class="flex flex-col md:flex-row items-center gap-8">
                  <div class="flex-1">
                     <h3 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                        <span class="text-orange-400 mr-4">06</span> Deployment
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        The final AI solution is deployed to your production environment. We ensure a smooth rollout,
                        provide training if needed, and monitor post-launch performance for continuous improvement.
                     </p>
                     <p class="text-lg text-gray-200">
                        <span class="font-semibold text-orange-300">Outcome:</span> A live, optimized AI solution
                        driving real business value.
                     </p>
                  </div>
                  <div
                     class="w-40 h-40 flex-shrink-0 bg-orange-500/10 rounded-2xl flex items-center justify-center border border-orange-500/20">
                     <i class="fa-solid fa-cloud-upload-alt text-6xl text-orange-400"></i>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>

   <!-- CTA Section -->
   <section class="pt-10 md:pt-20">
      <div class="container w-[90%] mx-auto relative z-10">
         <div
            class="relative bg-gradient-to-br from-slate-900/90 via-slate-800/90 to-slate-900/90 border border-indigo-500/30 rounded-3xl p-8 md:p-12 overflow-hidden group hover:border-indigo-400/60 transition-all duration-500">
            <!-- Background gradient overlay -->
            <div
               class="absolute inset-0 bg-gradient-to-r from-indigo-600/10 via-purple-600/10 to-pink-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
            </div>

            <div class="relative z-10 text-center max-w-4xl mx-auto">
               <h2 class="text-3xl md:text-5xl font-black text-white mb-6 leading-tight">
                  Ready to Transform Your Business with
                  <span
                     class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                     AI Solutions?
                  </span>
               </h2>
               <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto leading-relaxed">
                  Let's discuss how our AI integration services can drive innovation and growth for your
                  organization.
               </p>

               <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                  <a href="<?php echo get_site_url(); ?>/contact-us/"
                     class="group/btn relative inline-flex items-center gap-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold px-8 py-4 rounded-2xl transition-all duration-300 hover:shadow-lg hover:shadow-indigo-500/30 hover:scale-105">
                     <span>Start Your AI Journey</span>
                     <i class="fa-solid fa-arrow-right group-hover/btn:translate-x-1 transition-transform"></i>
                  </a>
               </div>

               <div class="mt-8 flex flex-wrap justify-center gap-6 text-sm text-gray-400">
                  <div class="flex items-center gap-2">
                     <i class="fa-solid fa-check text-green-400"></i>
                     <span>Free Consultation</span>
                  </div>
                  <div class="flex items-center gap-2">
                     <i class="fa-solid fa-check text-green-400"></i>
                     <span>Custom Solutions</span>
                  </div>
                  <div class="flex items-center gap-2">
                     <i class="fa-solid fa-check text-green-400"></i>
                     <span>Expert Team</span>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>

          <!-- Testimonials Section -->
   <section id="testimonials" class="py-12 sm:py-20 px-4">
      <div class="container mx-auto">
         <div class="text-center mb-16">
            <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase block mb-4">Client Stories</span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
               What Our Clients Say
            </h2>
            <p class="sm:text-xl text-gray-300">
               Our clients share their real stories of how our AI solutions helped them solve challenges, improve
               performance, and achieve lasting success.
            </p>
         </div>

         <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Featured Testimonial Slider -->
            <div class="col-span-8">
               <div class="swiper agent-testimonials-swiper">
                  <!-- Navigation -->
                  <div class="flex justify-end items-center gap-4 mb-4">
                     <div
                        class="agent-swiper-button-prev select-none flex items-center justify-center hover:bg-white/10 text-white text-xl rounded-full w-12 h-12 border border-white/10">
                        <i class="fas fa-chevron-left"></i>
                     </div>
                     <div
                        class="agent-swiper-button-next select-none flex items-center justify-center hover:bg-white/10 text-white text-xl rounded-full w-12 h-12 border border-white/10">
                        <i class="fas fa-chevron-right"></i>
                     </div>
                  </div>

                  <!-- Swiper Wrapper -->
                  <div class="swiper-wrapper">
                     <!-- Testimonial 1 -->
                     <div
                        class="swiper-slide bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8 border border-teal-500/20">
                        <div class="flex flex-col md:flex-row gap-8">
                           <div class="relative">
                              <iframe class="rounded-xl w-full sm:w-[400px] h-[250px]"
                                 src="https://www.youtube.com/embed/dH85ACWWyTU" title="Client 1" frameborder="0"
                                 allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                 referrerpolicy="strict-origin-when-cross-origin" allowfullscreen loading="lazy">
                              </iframe>
                           </div>
                           <div>
                              <div class="flex gap-1 mb-4">
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-regular fa-star text-yellow-400"></i>
                              </div>
                              <p class="text-xl text-gray-300 italic leading-relaxed mb-6">
                                 "After a global search, Equitysoft exceeded expectations, and I highly recommend their
                                 software solutions for anyone seeking top results."
                              </p>
                              <h3 class="text-xl font-semibold text-teal-500">Victor Aguilor</h3>
                           </div>
                        </div>
                     </div>

                     <!-- Testimonial 2 -->
                     <div
                        class="swiper-slide bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8 border border-teal-500/20">
                        <div class="flex flex-col md:flex-row gap-8">
                           <div class="relative">
                              <iframe class="rounded-xl w-full sm:w-[400px] h-[250px]"
                                 src="https://www.youtube.com/embed/B6Q83mlwmqo" title="Client 2" frameborder="0"
                                 allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                 referrerpolicy="strict-origin-when-cross-origin" allowfullscreen loading="lazy">
                              </iframe>
                           </div>
                           <div>
                              <div class="flex gap-1 mb-4">
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                              </div>
                              <p class="text-xl text-gray-300 italic leading-relaxed mb-6">
                                 "Equitysoft Technologies guided me through every technical step and quickly delivered
                                 my website well before the deadline, fixing issues swiftly and communicating clearly
                                 throughout."
                              </p>
                              <h3 class="text-xl font-semibold text-teal-500">Sean</h3>
                           </div>
                        </div>
                     </div>

                     <!-- Testimonial 3 -->
                     <div
                        class="swiper-slide bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8 border border-teal-500/20">
                        <div class="flex flex-col md:flex-row gap-8">
                           <div class="relative">
                              <iframe class="rounded-xl w-full sm:w-[400px] h-[250px]"
                                 src="https://www.youtube.com/embed/VSVLZO9pA7s" title="Client 3" frameborder="0"
                                 allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                 referrerpolicy="strict-origin-when-cross-origin" allowfullscreen loading="lazy">
                              </iframe>
                           </div>
                           <div>
                              <div class="flex gap-1 mb-4">
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                              </div>
                              <p class="text-xl text-gray-300 italic leading-relaxed mb-6">
                                 "Outstanding service! Their expert consulting on technology stacks, databases,
                                 architecture, and testing ensured an efficient, reliable development process."
                              </p>
                              <h3 class="text-xl font-semibold text-teal-500">Darnell Reed</h3>
                           </div>
                        </div>
                     </div>

                     <!-- Testimonial 4 -->
                     <div
                        class="swiper-slide bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8 border border-teal-500/20">
                        <div class="flex flex-col md:flex-row gap-8">
                           <div class="relative">
                              <iframe class="rounded-xl w-full sm:w-[400px] h-[250px]"
                                 src="https://www.youtube.com/embed/xR2kWjWD_RU" title="Client 4" frameborder="0"
                                 allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                 referrerpolicy="strict-origin-when-cross-origin" allowfullscreen loading="lazy">
                              </iframe>
                           </div>
                           <div>
                              <div class="flex gap-1 mb-4">
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                                 <i class="fa-solid fa-star text-yellow-400"></i>
                              </div>
                              <p class="text-xl text-gray-300 italic leading-relaxed mb-6">
                                 "Equitysoft Technologies' process - from design to development to ongoing maintenance
                                 was smooth and highly collaborative, with responsive project management."
                              </p>
                              <h3 class="text-xl font-semibold text-teal-500">Christoph</h3>
                           </div>
                        </div>
                     </div>
                  </div> <!-- /swiper-wrapper -->
               </div> <!-- /swiper -->
            </div>

            <!-- Testimonial Stats -->
            <div class="col-span-8 lg:col-span-4 grid grid-cols-1 w-full gap-6">
               <div class="bg-white/5 rounded-xl p-6 w-full border border-teal-500/20">
                  <div class="flex items-center gap-4 w-full">
                     <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-users text-2xl text-teal-400"></i>
                     </div>
                     <div>
                        <div class="text-2xl font-bold text-white">310+</div>
                        <p class="text-gray-400">Happy Clients</p>
                     </div>
                  </div>
               </div>
               <div class="bg-white/5 rounded-xl p-6 border border-teal-500/20">
                  <div class="flex items-center gap-4">
                     <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-star text-2xl text-blue-400"></i>
                     </div>
                     <div>
                        <div class="text-2xl font-bold text-white">4.9/5</div>
                        <p class="text-gray-400">Average Rating</p>
                     </div>
                  </div>
               </div>
               <div class="bg-white/5 rounded-xl p-6 border border-teal-500/20">
                  <div class="flex items-center gap-4">
                     <div
                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
                        <i class="fa-solid fa-trophy text-2xl text-purple-400"></i>
                     </div>
                     <div>
                        <div class="text-2xl font-bold text-white">98%</div>
                        <p class="text-gray-400">Client Retention</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <div class="flex flex-wrap justify-center items-center gap-6 mt-8">
         <a class="w-full sm:w-fit" href="<?php echo get_site_url(); ?>/contact-us/">
            <button
               class="group relative px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden">
               <span class="relative flex items-center gap-2">
                  Future-Proof Your Business with AI
                  <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
               </span>
            </button>
         </a>
      </div>

      <style>
         .agent-testimonials-swiper .swiper-slide {
            height: fit-content;
         }
      </style>
   </section>

   <section id="projects-section" class="py-20 px-8 lg:px-16">
      <div class="max-w-7xl mx-auto">

         <div class="text-center mb-20">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               Case Studies Showcasing the
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-purple-400">
                  Power of
                  AI Solutions
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
               At Equitysoft Technologies, our AI case studies showcase
               real-world business transformations delivering efficiency, reducing costs, and driving sustainable
               growth across industries.
            </p>
         </div>

         <div id="projects-grid" class="grid lg:grid-cols-2 gap-8 mb-16">

            <!-- Project Card 1 -->
            <article id="project-card-1"
               class="bg-slate-800/60 backdrop-blur-xl border border-teal-500/30 rounded-3xl shadow-2xl hover:shadow-3xl hover:border-teal-400/50 transition-all duration-300 hover:-translate-y-2 overflow-hidden group h-[420px] cursor-pointer">
               <div class="flex h-full">
                  <!-- Image Section -->
                  <div class="relative w-1/2 overflow-hidden">
                     <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/skincare.jpg"
                        alt="modern construction safety app interface with AI copilot dashboard, mobile screens, blue and orange color scheme">

                     <!-- Overlay Gradient -->
                     <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>

                     <!-- Tag Pills -->
                     <div id="tags-1" class="absolute top-6 left-6 flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-full shadow-sm">AI
                           Development</span>
                     </div>

                     <!-- CTA Button -->
                     <button aria-label="Next" id="cta-btn-1"
                        class="absolute top-6 right-6 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200">
                        <i class="fa-solid fa-arrow-right text-slate-800 text-sm"></i>
                     </button>

                     <!-- Metrics Overlay -->
                     <!-- <div id="metrics-1" class="absolute bottom-6 left-6 right-6">
                                 <div class="grid grid-cols-2 gap-4 text-white">
                                    <div class="text-center">
                                          <div class="text-2xl font-bold">$3M</div>
                                          <div class="text-xs opacity-90">Funds Raised</div>
                                    </div>
                                    <div class="text-center">
                                          <div class="text-2xl font-bold">95%</div>
                                          <div class="text-xs opacity-90">Safety Score</div>
                                    </div>
                                 </div>
                              </div> -->
                  </div>

                  <!-- Content Section -->
                  <div class="w-1/2 p-8 flex flex-col justify-between">
                     <div>
                        <h3 class="text-xl font-bold text-white mb-4 leading-tight">Created AI Skincare Chatbot That
                           Boosted Customer Trust & Sales</h3>
                        <p class="text-gray-300 text-lg leading-relaxed mb-4">Developed an AI-powered chatbot that
                           identifies skin concerns, provides accurate skincare tips, and recommends personalized
                           products helping users make better choices while driving business growth.</p>
                     </div>
                     <a href="<?php echo get_site_url(); ?>/case-studies/smart-skincare-solutions-ai/" target="_blank">
                        <button
                           class="self-start px-4 py-2 border border-teal-500/50 text-teal-400 text-sm font-medium rounded-lg hover:bg-teal-500 hover:text-white hover:border-teal-500 transition-all duration-200">
                           Let's Discuss Your Idea
                        </button>
                     </a>
                  </div>
               </div>
            </article>

            <!-- Project Card 2 -->
            <article id="project-card-2"
               class="bg-slate-800/60 backdrop-blur-xl border border-blue-500/30 rounded-3xl shadow-2xl hover:shadow-3xl hover:border-blue-400/50 transition-all duration-300 hover:-translate-y-2 overflow-hidden group h-[420px] cursor-pointer">
               <div class="flex h-full">
                  <!-- Content Section -->
                  <div class="w-1/2 p-8 flex flex-col justify-between">
                     <div>
                        <h3 class="text-xl font-bold text-white mb-4 leading-tight">AI Storytelling Platform Preserving
                           Family Memories</h3>
                        <p class="text-gray-300 text-lg leading-relaxed mb-4">An AI storytelling platform that captures
                           personal stories and family memories, transforming them into beautifully designed digital and
                           print books to preserve legacies for generations.</p>
                     </div>
                     <a href="<?php echo get_site_url(); ?>/contact-us/">
                        <button
                           class="self-start px-4 py-2 border border-blue-500/50 text-blue-400 text-sm font-medium rounded-lg hover:bg-blue-500 hover:text-white hover:border-blue-500 transition-all duration-200">
                           Let's Discuss Your Idea
                        </button>
                     </a>
                  </div>

                  <!-- Image Section -->
                  <div class="relative w-1/2 overflow-hidden">
                     <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/story-telling.jpg"
                        alt="modern restaurant POS system interface, tablet screens, order management dashboard, clean UI design">

                     <!-- Overlay Gradient -->
                     <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>

                     <!-- Tag Pills -->
                     <div id="tags-2" class="absolute top-6 right-6 flex flex-wrap gap-2 justify-end">
                        <span class="px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-full shadow-sm">AI
                           Development</span>
                     </div>

                     <!-- CTA Button -->
                     <a class="absolute top-6 left-6" href="<?php echo get_site_url(); ?>/contact-us/">
                        <button aria-label="Next" id="cta-btn-2"
                           class="w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200">
                           <i class="fa-solid fa-arrow-right text-slate-800 text-sm"></i>
                        </button>
                     </a>

                     <!-- Metrics Overlay -->
                     <!-- <div id="metrics-2" class="absolute bottom-6 left-6 right-6">
                                 <div class="grid grid-cols-2 gap-4 text-white">
                                    <div class="text-center">
                                          <div class="text-2xl font-bold">75%</div>
                                          <div class="text-xs opacity-90">Error Reduction</div>
                                    </div>
                                    <div class="text-center">
                                          <div class="text-2xl font-bold">3X</div>
                                          <div class="text-xs opacity-90">Faster Orders</div>
                                    </div>
                                 </div>
                              </div> -->
                  </div>
               </div>
            </article>
         </div>

         <div id="center-cta" class="text-center">
            <a href="<?php echo get_site_url(); ?>/our-portfolio/">
               <button
                  class="px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 text-white font-semibold rounded-xl hover:shadow-lg hover:shadow-teal-500/30 hover:-translate-y-1 transition-all duration-300">
                  View All Case Studies
               </button>
            </a>
         </div>
      </div>
   </section>


   <?php
   $upload_dir = wp_upload_dir();
   $upload_url = $upload_dir['baseurl'];
   ?>
   <section id="case-studies" class="py-10 md:py-20 px-4">
      <div class="container mx-auto">
         <div class="text-center mb-8 md:mb-16">
            <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Success
               Stories</span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
               Explore Our Latest Blogs
            </h2>
            <p class="text-lg md:text-xl text-gray-300">
               Insights, case studies, and stories on how our AI, web, and app solutions are helping businesses grow and
               innovate.
            </p>
         </div>
         <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $upload_url = wp_get_upload_dir()['baseurl']; // If needed for custom image fallback
            $portfolio_query = new WP_Query(array(
               'post_type' => 'blogs',
               'posts_per_page' => 3,
               'post_status' => 'publish',
               'category_name' => 'artificial-intelligence-ai',
            ));

            if ($portfolio_query->have_posts()):
               while ($portfolio_query->have_posts()):
                  $portfolio_query->the_post();
                  $featured_img_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
                  $portfolio_excerpt = get_field('blog_excerpt', get_the_ID());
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
                                 $blogs_category = get_category_by_slug('blogs');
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
                                 <div
                                    class="flex items-center gap-2 text-teal-400 group-hover:translate-x-2 transition-transform">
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
               Get answers to common questions about our AI integration services
            </p>
         </div>

         <div class="max-w-3xl mx-auto space-y-6">
            <div
               class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
               <button onclick="toggleFaq(this)" class="w-full">
                  <div class="p-6">
                     <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                           What is AI integration, and how can it benefit my business?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           AI integration means connecting Artificial Intelligence tools with your current systems
                           and processes. It helps automate repetitive tasks, analyze data faster, improve
                           decision-making, reduce costs, and deliver smarter customer experiences.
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
                           How do I know if my business is ready for AI integration?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           If your business handles a lot of data, spends time on repetitive work, or needs faster
                           decision-making, then AI integration can help. Even small and medium businesses can
                           benefit by starting with simple AI solutions like chatbots, automation, or analytics.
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
                           Do I need to hire a dedicated AI team to implement AI solutions?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           No. You don't need to build a full in-house AI team. Equitysoft Technologies provides
                           complete AI integration services from consulting to development so your business can focus
                           on growth while we handle the technology.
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
                           How long does it take to integrate AI into my business?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           The timeline depends on the type of AI solution. Quick solutions like chatbots or
                           automation may take a few weeks, while more advanced systems like predictive analytics or
                           computer vision could take a few months.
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
                           Can Equitysoft Technologies integrate AI with my existing systems?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Yes. Our experts integrate AI seamlessly with your existing systems whether it's ERP, CRM,
                           eCommerce platforms, or custom applications without disrupting your daily operations.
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
                           What is the cost of AI integration services?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Costs vary depending on project size, complexity, and customization needs. Simple
                           automation solutions are more budget-friendly, while advanced AI projects require higher
                           investment. At Equitysoft Technologies, we provide cost-effective solutions tailored to
                           your business goals.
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
                           Can AI integration help improve customer experiences?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Yes. AI improves customer journeys by personalizing interactions, offering instant support
                           through chatbots, recommending products, and analyzing customer feedback. This leads to
                           higher satisfaction and stronger customer relationships.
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
                           What is Generative AI, and how can it benefit my business?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Generative AI is a powerful AI technology that creates new content such as text, images,
                           videos, or designs. Businesses use it for faster content creation, product design,
                           customer support, and automating creative processes saving both time and resources.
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
                           Why should I choose Equitysoft Technologies over other AI integration providers?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Equitysoft Technologies combines deep expertise with a client-first approach. We deliver
                           customized AI solutions that fit your business, ensure scalability, and integrate smoothly
                           into your operations. With our proven track record across industries, we bring AI that
                           truly transforms businesses.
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
</div>
<?php
get_footer();