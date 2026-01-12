<?php
/**
 * Template Name: AI Chatbot Services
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
            src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/service-bg.png"
            alt="futuristic AI neural network visualization with flowing data streams, holographic interfaces, dark blue and purple gradient background">
         <div class="absolute inset-0 bg-gradient-to-br from-slate-900/80 via-teal-900/70 to-blue-900/80"></div>
      </div>
      <div class="container w-[90%] mx-auto relative z-10 text-center">
         <div class="max-w-5xl mx-auto space-y-8">
            <div
               class="inline-flex items-center gap-3 px-6 py-3 rounded-full bg-teal-500/20 border border-teal-500/30 backdrop-blur-xl mb-8">
               <i class="fa-solid fa-wand-sparkles text-teal-400"></i>
               <span class="text-teal-300 font-semibold">AI Integration Service</span>
            </div>
            <h1 class="text-5xl lg:text-6xl xl:text-7xl font-black leading-tight">
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300">
                  AI Chatbot
               </span>
               <br>
               <span class="text-white">Development Service</span>
            </h1>
            <p class="text-xl text-gray-300 leading-relaxed max-w-2xl mx-auto">
               Step into the future with custom AI chatbots that automate tasks, enhance support, and drive stronger
               customer engagement.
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
               With Equitysoft’s AI chatbots, we’ve automated customer support, improved response times, and gained
               valuable insights, all while boosting our sales and efficiency.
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
                              Your business deserves AI solutions that actually solve your problems. We create custom
                              AI chatbots that automate customer support, answer queries instantly, and guide users
                              through your products or services. Using AI and NLP, our chatbots generate leads, boost
                              sales, and integrate seamlessly with your website, mobile app, CRM, or payment systems.
                              They also collect valuable insights from conversations, helping you make smarter
                              decisions and grow your business faster.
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
   <!-- AI Chatbot Development Services Section -->
   <section id="services" class="py-10 md:py-20 relative">
      <div class="absolute inset-0 bg-gradient-to-r from-teal-900/20 via-blue-900/30 to-purple-900/20"></div>
      <div class="container w-[90%] mx-auto relative z-10">
         <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-6">
               Chatbot Development Services<br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">
                  We Offer
               </span>
            </h2>
            <p class="text-lg text-gray-300 max-w-3xl mx-auto leading-relaxed">
               We design smart, easy-to-use chatbots that simplify customer interactions, automate daily tasks, and
               help your business connect with people more efficiently.
            </p>
         </div>

         <!-- Unified Layout (Desktop + Mobile) -->
         <div class="flex flex-col md:flex-row gap-8 min-h-[500px]">
            <!-- Left Navigation -->
            <div class="hidden md:block w-full md:w-1/3 p-5 sticky top-20 self-start max-h-[80vh] overflow-y-auto">
               <div class="space-y-3" id="service-nav">
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-teal-500/20 to-blue-500/10 border border-teal-500/30 transition-all duration-300 cursor-pointer"
                     data-service="consulting">
                     AI Chatbot Strategy & Consulting
                  </div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-blue-500/20 to-purple-500/10 border border-blue-500/30 transition-all duration-300 cursor-pointer"
                     data-service="automation">
                     Chatbot Conversation Design
                  </div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-purple-500/20 to-pink-500/10 border border-purple-500/30 transition-all duration-300 cursor-pointer"
                     data-service="analytics">
                     Chatbot Architecture
                  </div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-green-500/20 to-blue-500/10 border border-green-500/30 transition-all duration-300 cursor-pointer"
                     data-service="aiml">
                     Custom AI Chatbot Solutions
                  </div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-yellow-500/20 to-pink-500/10 border border-yellow-500/30 transition-all duration-300 cursor-pointer"
                     data-service="nlp">
                     Chatbot Integration
                  </div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-cyan-500/20 to-blue-500/10 border border-cyan-500/30 transition-all duration-300 cursor-pointer"
                     data-service="chatgpt">
                     Ongoing Chatbot Support & Optimization
                  </div>
               </div>
            </div>

            <!-- Right Content -->
            <div class="w-full md:w-2/3" id="service-details-container">
               <div id="service-details" class="space-y-8">
                  <!-- Consulting -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-teal-500/20 transition-all duration-300"
                     id="consulting">
                     <h3 class="text-2xl font-bold text-white mb-4">AI Chatbot Strategy & Consulting</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        We help you understand how AI chatbots can add real value to your business. From identifying
                        goals to selecting the right platforms, our consulting ensures a clear roadmap for success.
                        Whether you’re starting from scratch or scaling an existing chatbot, we provide expert guidance
                        for long-term success.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/ai-chatbot-strtegy-and-consulting.png"
                        alt="AI Chatbot Strategy & Consulting">
                  </div>

                  <!-- Automation -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-blue-500/20 transition-all duration-300"
                     id="automation">
                     <h3 class="text-2xl font-bold text-white mb-4">Chatbot Conversation Design</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        We design natural and engaging AI-powered conversations that feel human. By reducing wait times
                        and personalizing interactions, your customers get a satisfying experience, and your brand
                        builds stronger relationships.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/chatbot-conerstaion-design.png"
                        alt="Chatbot Conversation Design">
                  </div>

                  <!-- Analytics -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-purple-500/20 transition-all duration-300"
                     id="analytics">
                     <h3 class="text-2xl font-bold text-white mb-4">Chatbot Architecture</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        Our chatbots are built on a scalable and robust architecture to handle complex queries and
                        evolving business needs. With smooth performance and easy integration, your chatbot stays fast,
                        reliable, and future-ready.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/chatbot-architecture.png"
                        alt="Chatbot Architecture">
                  </div>

                  <!-- AI/ML -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-green-500/20 transition-all duration-300"
                     id="aiml">
                     <h3 class="text-2xl font-bold text-white mb-4">Custom AI Chatbot Solutions</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        Every business is unique, so your chatbot should be too. We develop custom GPT-powered AI
                        chatbots that automate tasks, improve efficiency, and deliver meaningful customer experiences
                        that drive growth.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/custom-ai-chatbot-ai-solution.png"
                        alt="Custom AI Chatbot Solutions">
                  </div>

                  <!-- NLP -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-yellow-500/20 transition-all duration-300"
                     id="nlp">
                     <h3 class="text-2xl font-bold text-white mb-4">Chatbot Integration</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        We integrate chatbots seamlessly with websites, mobile apps, CRMs, ERPs, and support systems.
                        This ensures smooth operations, real-time data flow, and a connected, hassle-free experience for
                        your customers.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/chatbot-integrations.png"
                        alt="Chatbot Integration">
                  </div>

                  <!-- ChatGPT -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-cyan-500/20 transition-all duration-300"
                     id="chatgpt">
                     <h3 class="text-2xl font-bold text-white mb-4">Ongoing Chatbot Support & Optimization</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        Our services don’t stop at deployment. We offer ongoing support, maintenance, and performance
                        optimization, ensuring your chatbot keeps delivering value as your business grows.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/ongoing-chatbot-support.png"
                        alt="Ongoing Chatbot Support">
                  </div>
               </div>
            </div>
         </div>
      </div>

      <script>
         document.addEventListener('DOMContentLoaded', function () {
            const serviceDetails = document.querySelectorAll('.service-detail');
            const navItems = document.querySelectorAll('.service-nav-item');

            function updateActiveNav(service) {
               serviceDetails.forEach(detail => {
                  if (detail.id === service) {
                     detail.classList.add('ring-white/30', 'scale-[1.02]', 'shadow-2xl');
                  } else {
                     detail.classList.remove('ring-white/30', 'scale-[1.02]', 'shadow-2xl');
                  }
               });
               navItems.forEach(item => {
                  if (item.dataset.service === service) {
                     item.classList.add('ring-2', 'ring-white', 'scale-105');
                  } else {
                     item.classList.remove('ring-2', 'ring-white', 'scale-105');
                  }
               });
            }

            navItems.forEach(item => {
               item.addEventListener('click', function () {
                  const target = document.getElementById(this.dataset.service);
                  target.scrollIntoView({ behavior: 'smooth', block: 'center' });
               });
            });

            function detectActiveService() {
               let activeService = null;
               serviceDetails.forEach(detail => {
                  const rect = detail.getBoundingClientRect();
                  if (rect.top <= window.innerHeight / 2 && rect.bottom >= window.innerHeight / 2) {
                     activeService = detail.id;
                  }
               });
               if (activeService) updateActiveNav(activeService);
            }

            window.addEventListener('scroll', detectActiveService);
            detectActiveService();
         });
      </script>

      <style>
         html {
            scroll-behavior: smooth;
         }
      </style>
   </section>

   <!-- AI Chatbot Solutions Section -->
   <section id="chatbot-solutions" class="py-10 md:py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-teal-900/30 via-blue-900/40 to-purple-900/30"></div>
      <div class="absolute top-0 left-1/4 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl"></div>
      <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
      <div class="container w-[90%] mx-auto relative z-10">
         <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-6">
               AI Chatbot Solutions
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">
                  Designed for Your Business Needs
               </span>
            </h2>
            <p class="text-lg text-gray-300 max-w-3xl mx-auto leading-relaxed">
               We create AI chatbots tailored to your goals, helping you engage customers, automate support, and grow
               your business with smarter conversations.
            </p>
         </div>

         <div class="grid lg:grid-cols-3 md:grid-cols-2 gap-8">
            <!-- Voice-First AI Assistants -->
            <div
               class="group bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-teal-400/50 rounded-2xl p-6 transition-all duration-300 hover:transform hover:-translate-y-2">
               <div
                  class="w-12 h-12 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                  <i class="fas fa-microphone text-white text-xl"></i>
               </div>
               <h3 class="text-xl font-bold text-white mb-3">Voice-First AI Assistants</h3>
               <p class="text-gray-300 leading-relaxed">
                  Give your customers a hands-free, easy way to interact with your business. With AI voice
                  assistants, they can get support, make requests, and access services instantly all through natural
                  voice commands.
               </p>
            </div>

            <!-- Social-Channel Conversational Bots -->
            <div
               class="group bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-teal-400/50 rounded-2xl p-6 transition-all duration-300 hover:transform hover:-translate-y-2">
               <div
                  class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                  <i class="fab fa-facebook-messenger text-white text-xl"></i>
               </div>
               <h3 class="text-xl font-bold text-white mb-3">Social-Channel Conversational Bots</h3>
               <p class="text-gray-300 leading-relaxed">
                  Reach your audience directly on Facebook, Instagram, and WhatsApp. With 24/7 availability, these
                  chatbots answer questions, capture leads, and enhance engagement, ensuring your brand remains
                  connected at all times.
               </p>
            </div>

            <!-- GPT-Powered AI Chatbots -->
            <div
               class="group bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-teal-400/50 rounded-2xl p-6 transition-all duration-300 hover:transform hover:-translate-y-2">
               <div
                  class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                  <i class="fas fa-brain text-white text-xl"></i>
               </div>
               <h3 class="text-xl font-bold text-white mb-3">GPT-Powered AI Chatbots</h3>
               <p class="text-gray-300 leading-relaxed">
                  Offer your customers human-like conversations with GPT-powered bots. They understand intent,
                  context, and tone, creating personalized experiences that increase satisfaction and loyalty.
               </p>
            </div>

            <!-- Workflow Automation Bots -->
            <div
               class="group bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-teal-400/50 rounded-2xl p-6 transition-all duration-300 hover:transform hover:-translate-y-2">
               <div
                  class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                  <i class="fas fa-cogs text-white text-xl"></i>
               </div>
               <h3 class="text-xl font-bold text-white mb-3">Workflow Automation Bots</h3>
               <p class="text-gray-300 leading-relaxed">
                  Enhance your internal processes for speed and efficiency. These bots integrate with your CRM, ERP,
                  or support systems to automate repetitive tasks, share real-time insights, and reduce manual work.
               </p>
            </div>

            <!-- Smart Transaction Bots -->
            <div
               class="group bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-teal-400/50 rounded-2xl p-6 transition-all duration-300 hover:transform hover:-translate-y-2">
               <div
                  class="w-12 h-12 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                  <i class="fas fa-credit-card text-white text-xl"></i>
               </div>
               <h3 class="text-xl font-bold text-white mb-3">Smart Transaction Bots</h3>
               <p class="text-gray-300 leading-relaxed">
                  Simplify customer journeys with bots that handle bookings, payments, and orders. Whether in
                  eCommerce, travel, or fintech, they make transactions smooth, accurate, and trustworthy.
               </p>
            </div>

            <!-- AI Search Assistants -->
            <div
               class="group bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-teal-400/50 rounded-2xl p-6 transition-all duration-300 hover:transform hover:-translate-y-2">
               <div
                  class="w-12 h-12 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                  <i class="fas fa-search text-white text-xl"></i>
               </div>
               <h3 class="text-xl font-bold text-white mb-3">AI Search Assistants</h3>
               <p class="text-gray-300 leading-relaxed">
                  Help your customers and employees find the right answers instantly. AI search bots provide
                  real-time, accurate information from internal or external sources, boosting decision-making and
                  efficiency.
               </p>
            </div>

            <!-- Knowledge-Based Chat Assistants -->
            <div
               class="group bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-teal-400/50 rounded-2xl p-6 transition-all duration-300 hover:transform hover:-translate-y-2">
               <div
                  class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                  <i class="fas fa-graduation-cap text-white text-xl"></i>
               </div>
               <h3 class="text-xl font-bold text-white mb-3">Knowledge-Based Chat Assistants</h3>
               <p class="text-gray-300 leading-relaxed">
                  Ensure your users always get fast and consistent answers. Perfect for IT support, HR, or help
                  desks, these chatbots reduce wait times and improve productivity.
               </p>
            </div>

            <!-- Tailored Industry Bots -->
            <div
               class="group bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-teal-400/50 rounded-2xl p-6 transition-all duration-300 hover:transform hover:-translate-y-2">
               <div
                  class="w-12 h-12 bg-gradient-to-r from-pink-500 to-rose-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                  <i class="fas fa-industry text-white text-xl"></i>
               </div>
               <h3 class="text-xl font-bold text-white mb-3">Tailored Industry Bots</h3>
               <p class="text-gray-300 leading-relaxed">
                  Get a chatbot built specifically for your industry, whether healthcare, banking, insurance, or
                  retail. These bots are designed to understand your challenges and deliver smarter solutions.
               </p>
            </div>

            <!-- Employee Support & HR Chatbots -->
            <div
               class="group bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-teal-400/50 rounded-2xl p-6 transition-all duration-300 hover:transform hover:-translate-y-2">
               <div
                  class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                  <i class="fas fa-users text-white text-xl"></i>
               </div>
               <h3 class="text-xl font-bold text-white mb-3">Employee Support & HR Chatbots</h3>
               <p class="text-gray-300 leading-relaxed">
                  Make your workplace more efficient with bots that handle HR queries, leave requests, and employee
                  support. Your team stays productive, informed, and supported.
               </p>
            </div>

            <!-- Global-Ready Multilingual Bots -->
            <div
               class="group bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-teal-400/50 rounded-2xl p-6 transition-all duration-300 hover:transform hover:-translate-y-2">
               <div
                  class="w-12 h-12 bg-gradient-to-r from-violet-500 to-purple-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                  <i class="fas fa-globe text-white text-xl"></i>
               </div>
               <h3 class="text-xl font-bold text-white mb-3">Global-Ready Multilingual Bots</h3>
               <p class="text-gray-300 leading-relaxed">
                  Serve your customers worldwide with chatbots that speak multiple languages via text or voice. This
                  ensures inclusive, personalized experiences for your global audience.
               </p>
            </div>
         </div>
      </div>
   </section>
   <!-- Essential Chatbot Features Section -->
   <section id="features" class="py-10 md:py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-teal-900/30 via-blue-900/40 to-purple-900/30"></div>
      <div class="absolute top-0 left-1/4 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl"></div>
      <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
      <div class="container w-[90%] mx-auto relative z-10">
         <div class="text-center mb-20">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8">
               Essential Features Powering
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">
                  Today's Smart Chatbots
               </span>
            </h2>
         </div>
         <div class="grid lg:grid-cols-2 gap-16">
            <!-- Advanced Natural Language Understanding (NLU) -->
            <div
               class="group flex items-start gap-6 border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4 h-full">
               <span class="text-4xl md:text-6xl font-extrabold text-teal-300">1</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Advanced Natural Language Understanding (NLU)</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Discover the key features that make modern chatbots intelligent, responsive, and capable of
                     delivering exceptional customer experiences.
                  </p>
               </div>
            </div>
            <!-- Data Security -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-blue-300">2</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Data Security</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     We keep your data safe with strong encryption and secure handling, ensuring customer trust and
                     compliance.
                  </p>
               </div>
            </div>
            <!-- Intent-Based Response -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-purple-300">3</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Intent-Based Response</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Our chatbots identify what users really mean, delivering precise and helpful answers that
                     improve satisfaction.
                  </p>
               </div>
            </div>
            <!-- Multimodal Interaction Support -->
            <div
               class="group flex items-start gap-6 border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4 h-full">
               <span class="text-4xl md:text-6xl font-extrabold text-pink-300">4</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Multimodal Interaction Support</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Let your customers interact through text, voice, images, or media, creating a smooth and
                     flexible user experience.
                  </p>
               </div>
            </div>
            <!-- Transitional Intelligence -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-emerald-300 ">5</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Transitional Intelligence</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Chatbots remember past conversations, maintaining context for natural, flowing interactions.
                  </p>
               </div>
            </div>
            <!-- Knowledge Base Integration -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-orange-300">6</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Knowledge Base Integration</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Connect your chatbot to your company's knowledge base so it can provide instant, accurate, and
                     consistent answers.
                  </p>
               </div>
            </div>
            <!-- Modular and Scalable Architecture -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-cyan-300">7</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Modular and Scalable Architecture</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Easily add new features or expand capacity as your business grows, without interrupting
                     performance.
                  </p>
               </div>
            </div>
            <!-- Human Handoff System -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-yellow-300">8</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Human Handoff System</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     When complex queries arise, the chatbot smoothly transfers users to human agents for faster
                     resolution.
                  </p>
               </div>
            </div>
            <!-- Proactive Messaging & Triggers -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-indigo-300">9</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Proactive Messaging & Triggers</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Keep customers engaged with timely reminders, notifications, and prompts that drive action and
                     boost interaction.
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
                  Industry-Specific AI Chatbot Solutions
                  <br>
                  <span class="bg-clip-text text-transparent bg-gradient-to-r from-purple-400 via-blue-400 to-teal-400">
                     That Drive Engagement
                  </span>
               </h2>
               <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
                  We design AI chatbots tailored to your industry needs, helping you improve customer experience,
                  streamline operations, and increase ROI. Our solutions integrate seamlessly with eCommerce,
                  healthcare, banking, insurance, education, real estate, automotive, and enterprise systems,
                  ensuring your business stays ahead.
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
                           Healthcare AI Chatbots</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                        <li>Virtual Health and Appointment Chatbots</li>
                        <li>AI-Based Diagnostics and Patient Monitoring</li>
                        <li>Predictive Analytics for Treatment Planning</li>
                        <li>Chatbots for Medical Queries and Support</li>
                        <li>Healthcare Data Insights and Reporting Systems</li>
                     </ul>
                  </div>
               </div>

               <!-- eCommerce AI -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/60 via-orange-900/20 to-yellow-900/40 rounded-2xl border border-orange-500/30 overflow-hidden hover:border-orange-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-shopping-cart text-2xl text-orange-400"></i>
                        <h3 class="text-lg font-bold text-white">
                           eCommerce AI Chatbots</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                        <li>Smart Shopping Assistants and Product Chatbots</li>
                        <li>Personalized Product Recommendation Systems</li>
                        <li>AI-Powered Order Tracking and Support</li>
                        <li>Demand Forecasting and Inventory Automation</li>
                        <li>Dynamic Pricing & Market Analysis Solutions</li>
                     </ul>
                  </div>
               </div>

               <!-- Manufacturing AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-indigo-900/20 to-purple-900/40 rounded-2xl border border-indigo-500/30 hover:border-indigo-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-hotel text-2xl text-indigo-400"></i>
                        <h3 class="text-lg font-bold text-white">Travel and Hospitality</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                        <li>AI Chatbots for Booking, Check-In & Support</li>
                        <li>Virtual Travel Concierge and Itinerary Planning</li>
                        <li>Predictive Demand and Customer Analytics</li>
                        <li>Real-Time Feedback and Service Optimization</li>
                        <li>Smart Pricing Automation for Hotels & Flights</li>
                     </ul>
                  </div>
               </div>

               <!-- Automotive AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-blue-900/20 to-cyan-900/40 rounded-2xl border border-blue-500/30 hover:border-blue-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-truck text-2xl text-blue-400"></i>
                        <h3 class="text-lg font-bold text-white">Logistics and Supply Chain</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                           <li>Real-Time Tracking & Customer Support Chatbots</li>
                           <li>Route Optimization with Predictive AI</li>
                           <li>Smart Inventory and Warehouse Management</li>
                           <li>AI-Driven Demand Forecasting</li>
                           <li>Fleet Monitoring & Maintenance Automation</li>
                     </ul>
                  </div>
               </div>

               <!-- Banking AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-teal-900/20 to-cyan-900/40 rounded-2xl border border-teal-500/30 hover:border-teal-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-bank text-2xl text-teal-400"></i>
                        <h3 class="text-lg font-bold text-white">Banking & Finance AI Chatbots</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                      <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                        <li>AI-Powered Customer Support Assistants</li>
                        <li>Fraud Detection and Transaction Monitoring Chatbots</li>
                        <li>Loan Origination and Credit Scoring Automation</li>
                        <li>Wealth Management & Investment Advisory Chatbots</li>
                        <li>Predictive Analytics for Customer Insights</li>
                     </ul>
                  </div>
               </div>

               <!-- Insurance AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-pink-900/20 to-red-900/40 rounded-2xl border border-pink-500/30 hover:border-pink-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-gavel text-2xl text-pink-400"></i>
                        <h3 class="text-lg font-bold text-white">Legal and Professional Services</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                        <li>AI Chatbots for Client Communication</li>
                        <li>Document Review and Contract Analysis</li>
                        <li>Predictive Case Outcome Insights</li>
                        <li>Compliance Automation Systems</li>
                        <li>Research and Legal Data Summarization Tools</li>
                     </ul>
                  </div>
               </div>

               <!-- Education AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-emerald-900/20 to-green-900/40 rounded-2xl border border-emerald-500/30 hover:border-emerald-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-school text-2xl text-emerald-400"></i>
                        <h3 class="text-lg font-bold text-white">Education and EdTech AI Chatbots</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                        <li>AI Tutoring and Student Query Chatbots</li>
                        <li>Adaptive Learning Platforms</li>
                        <li>Predictive Student Performance Analytics</li>
                        <li>Virtual Classroom Assistants</li>
                        <li>Personalized Learning Recommendations</li>
                     </ul>
                  </div>
               </div>

                 <!-- Healthcare AI -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/60 via-red-900/20 to-pink-900/40 rounded-2xl border border-red-500/30 overflow-hidden hover:border-red-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-donate text-2xl text-red-400"></i>
                        <h3 class="text-lg font-bold text-white">
                           Nonprofits and NGOs</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                       <li>AI Chatbots for Donor Support & Volunteer Queries</li>
                        <li>Predictive Fundraising and Impact Analytics</li>
                        <li>Outreach Campaign Automation</li>
                        <li>Data-Driven Resource Allocation</li>
                        <li>Performance Tracking and Social Impact Analysis</li>
                     </ul>
                  </div>
               </div>


                <div
                  class="group relative bg-gradient-to-br from-slate-800/60 via-orange-900/20 to-yellow-900/40 rounded-2xl border border-orange-500/30 overflow-hidden hover:border-orange-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-film text-2xl text-orange-400"></i>
                        <h3 class="text-lg font-bold text-white">
                           Entertainment</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                        <li>AI Chatbots for Fan Engagement</li>
                        <li>Personalized Content and Show Recommendations</li>
                        <li>Sentiment Analysis and Audience Insights</li>
                        <li>Automated Script and Metadata Generation</li>
                        <li>Smart Marketing Campaign Optimization</li>
                     </ul>
                  </div>
               </div>


                   <!-- eCommerce AI -->
                <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-indigo-900/20 to-purple-900/40 rounded-2xl border border-indigo-500/30 hover:border-indigo-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-users text-2xl text-indigo-400"></i>
                        <h3 class="text-lg font-bold text-white">HR and Enterprise Operations</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                        <li>Employee Query & HR Chatbots</li>
                        <li>Intelligent Recruitment Automation</li>
                        <li>Workforce Analytics and Engagement Insights</li>
                        <li>AI-Based Performance Tracking</li>
                        <li>Process Automation Across Departments</li>
                     </ul>
                  </div>
               </div>


               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-teal-900/20 to-cyan-900/40 rounded-2xl border border-teal-500/30 hover:border-teal-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-hamburger text-2xl text-teal-400"></i>
                        <h3 class="text-lg font-bold text-white">Food and Beverage</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                      <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                         <li>Restaurant Booking and Menu Chatbots</li>
                         <li>AI-Powered Demand Forecasting</li>
                         <li>Inventory and Supply Chain Automation</li>
                         <li>Personalized Food Recommendations</li>
                         <li>Quality Control and Waste Reduction Tools</li>
                     </ul>
                  </div>
               </div>


               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-pink-900/20 to-red-900/40 rounded-2xl border border-pink-500/30 hover:border-pink-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-tractor text-2xl text-pink-400"></i>
                        <h3 class="text-lg font-bold text-white">Agriculture and Rural Services</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                        <li>AI Chatbots for Farmer Support & Crop Advisory</li>
                        <li>Smart Irrigation Management Systems</li>
                        <li>Yield Forecasting with AI Analytics</li>
                        <li>Supply Chain and Market Price Predictions</li>
                        <li>Weather and Soil Monitoring Solutions</li>
                     </ul>
                  </div>
               </div>

                 <div
                  class="group relative bg-gradient-to-br from-slate-800/60 via-orange-900/20 to-yellow-900/40 rounded-2xl border border-orange-500/30 overflow-hidden hover:border-orange-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-utility-pole text-2xl text-orange-400"></i>
                        <h3 class="text-lg font-bold text-white">
                           Energy and Utilities</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                        <li>AI Chatbots for Customer Billing & Support</li>
                        <li>Predictive Energy Demand Forecasting</li>
                        <li>Smart Grid and Power Optimization Systems</li>
                        <li>Equipment Maintenance Automation</li>
                        <li>Data-Driven Energy Usage Insights</li>
                     </ul>
                  </div>
               </div>

                 <!-- Healthcare AI -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/60 via-red-900/20 to-pink-900/40 rounded-2xl border border-red-500/30 overflow-hidden hover:border-red-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-car text-2xl text-red-400"></i>
                        <h3 class="text-lg font-bold text-white">
                           Automotive and Mobility</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                         <li>Virtual Vehicle Assistant Chatbots</li>
                        <li>Predictive Maintenance & Fleet Analytics</li>
                        <li>Smart Navigation and Route Optimization</li>
                        <li>Driver Behavior Insights</li>
                        <li>Vehicle Sales and Service Automation</li>
                     </ul>
                  </div>
               </div>

              <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-indigo-900/20 to-purple-900/40 rounded-2xl border border-indigo-500/30 hover:border-indigo-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-industry text-2xl text-indigo-400"></i>
                        <h3 class="text-lg font-bold text-white">Government and Public Services</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                       <li>Citizen Query and Support Chatbots</li>
                       <li>AI for Public Resource Management</li>
                       <li>Document and License Automation</li>
                       <li>Fraud Detection Systems</li>
                       <li>Smart City Data and Infrastructure Analytics</li>
                     </ul>
                  </div>
               </div>


               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-pink-900/20 to-red-900/40 rounded-2xl border border-pink-500/30 hover:border-pink-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-industry text-2xl text-pink-400"></i>
                        <h3 class="text-lg font-bold text-white">Manufacturing and Industry 4.0</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                        <li>AI Chatbots for Supplier & Order Management</li>
                        <li>Predictive Maintenance Systems</li>
                        <li>Smart Robotics and Process Automation</li>
                        <li>Quality Control Using AI Vision</li>
                        <li>Production Planning and Forecasting Tools</li>
                     </ul>
                  </div>
               </div>

               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-blue-900/20 to-cyan-900/40 rounded-2xl border border-blue-500/30 hover:border-blue-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-network-wired text-2xl text-blue-400"></i>
                        <h3 class="text-lg font-bold text-white">Telecom and Media</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                            <li>AI Chatbots for Technical Support</li>
                           <li>Predictive Churn and Retention Analytics</li>
                           <li>Smart Content Recommendation Engines</li>
                           <li>Customer Onboarding Automation</li>
                           <li>Voice AI for Service Assistance</li>
                     </ul>
                  </div>
               </div>


               <div
                  class="group relative bg-gradient-to-br from-slate-800/60 via-orange-900/20 to-yellow-900/40 rounded-2xl border border-orange-500/30 overflow-hidden hover:border-orange-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-building text-2xl text-orange-400"></i>
                        <h3 class="text-lg font-bold text-white">
                           Real Estate</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <ul class="list-disc list-inside mb-4 pl-6 text-gray-300">
                         <li>Property Search and Inquiry Chatbots</li>
                        <li>AI-Powered Market & Price Forecasting</li>
                        <li>Virtual Property Tours</li>
                        <li>Predictive Buyer and Seller Insights</li>
                        <li>CRM Automation for Real Estate Agents</li>
                     </ul>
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
   <!-- AI Chatbot Process Section -->
   <section id="chatbot-process" class="py-10 md:py-20 relative">
      <div class="absolute inset-0 bg-gradient-to-br from-blue-900/40 via-purple-900/30 to-slate-900/50"></div>
      <div class="absolute top-1/4 left-10 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>
      <div class="absolute bottom-1/4 right-10 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl"></div>

      <div class="container w-[90%] mx-auto relative z-10">
         <div class="text-center mb-20">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
              Our Proven Process for 
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-purple-400">
                  Building Intelligent AI Chatbots
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
               At Equitysoft Technologies, we follow a thoughtful and structured approach to designing AI chatbots that do more than just chat they understand users, solve problems, and scale with your business.Every step, from idea to implementation, is guided by strategy, precision, and innovation.
            </p>
         </div>

         <div class="max-w-5xl mx-auto space-y-8">
            <!-- Step 1 -->
            <div id="process-step-1"
               class="group backdrop-blur-2xl border-t rounded-3xl p-8 transition-all duration-500 sticky top-24">
               <div class="flex flex-col md:flex-row items-center gap-8">
                  <div class="flex-1">
                     <h3 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                        <span class="text-teal-400 mr-4">01</span> Discovery & Planning
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed mb-4">
                        We begin by understanding your business goals, audience needs, and conversation flow requirements.
                     </p>
                     <p class="text-lg text-gray-200">
                        This stage helps us map out the purpose of your chatbot whether it’s customer support, lead generation, or process automation ensuring we build a solution that adds real value from day one.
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
                        <span class="text-blue-400 mr-4">02</span> Architecture & Strategy Design
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed mb-4">
                        Once the vision is clear, we design the right architecture using robust AI frameworks and NLP engines.
                     </p>
                     <p class="text-lg text-gray-200">
                        Our team plans integrations with your existing CRM, ERP, or support systems to create a unified, intelligent communication ecosystem.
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
                        <span class="text-purple-400 mr-4">03</span> Security-First Development
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed mb-4">
                        Data privacy is non-negotiable.
                     </p>
                     <p class="text-lg text-gray-200">
                        We embed multi-layered security protocols and follow global compliance standards like GDPR and HIPAA to protect user information and maintain trust at every interaction.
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
                        <span class="text-pink-400 mr-4">04</span> Conversation Flow & Experience Design
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed mb-4">
                        A great chatbot doesn’t just respond it connects. We craft intuitive dialogues that feel natural, empathetic, and on-brand.
                     </p>
                     <p class="text-lg text-gray-200">
                        Every message, tone, and response is tested to ensure users enjoy an effortless and meaningful experience.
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
                        <span class="text-green-400 mr-4">05</span> Agile Development & Integration
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed mb-4">
                        Using an agile methodology, our team builds and refines chatbot features in rapid sprints.
                     </p>
                     <p class="text-lg text-gray-200">
                        From real-time assistance to multilingual support, we make sure your chatbot is adaptive, efficient, and ready to integrate seamlessly into your digital systems.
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
                        <span class="text-orange-400 mr-4">06</span> Performance Testing & Optimization
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed mb-4">
                        Before launch, we simulate real-world interactions to test reliability, response accuracy, and load capacity.
                     </p>
                     <p class="text-lg text-gray-200">
                        Our QA team fine-tunes every function to guarantee a flawless, secure, and high-performing chatbot experience.
                     </p>
                  </div>
                  <div
                     class="w-40 h-40 flex-shrink-0 bg-orange-500/10 rounded-2xl flex items-center justify-center border border-orange-500/20">
                     <i class="fa-solid fa-cloud-upload-alt text-6xl text-orange-400"></i>
                  </div>
               </div>
            </div>
             <!-- Step 7 -->
            <div id="process-step-7"
               class="group backdrop-blur-2xl border-t rounded-3xl p-8 transition-all duration-500 sticky top-24">
               <div class="flex flex-col md:flex-row items-center gap-8">
                  <div class="flex-1">
                     <h3 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                        <span class="text-pink-400 mr-4">07</span> Deployment & Launch
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed mb-4">
                        Once tested, we deploy your chatbot on the desired platform cloud, on-premise, or hybrid.We ensure a smooth rollout with zero downtime and full compatibility across all communication channels.
                     </p>
                  </div>
                  <div
                     class="w-40 h-40 flex-shrink-0 bg-pink-500/10 rounded-2xl flex items-center justify-center border border-pink-500/20">
                     <i class="fa-solid fa-rocket text-6xl text-pink-400"></i>
                  </div>
               </div>
            </div>

              <!-- Step 8 -->
            <div id="process-step-8"
               class="group backdrop-blur-2xl border-t rounded-3xl p-8 transition-all duration-500 sticky top-24">
               <div class="flex flex-col md:flex-row items-center gap-8">
                  <div class="flex-1">
                     <h3 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                        <span class="text-blue-400 mr-4">08</span> Continuous Learning & Support
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed mb-4">
                        Post-launch, we actively monitor performance and gather user insights.
                     </p>
                     <p class="text-lg text-gray-200">
                        Through AI-driven learning, we continuously enhance responses, add new features, and evolve your chatbot as your business and customers grow.
                     </p>
                  </div>
                  <div
                     class="w-40 h-40 flex-shrink-0 bg-blue-500/10 rounded-2xl flex items-center justify-center border border-blue-500/20">
                     <i class="fa-solid fa-database text-6xl text-blue-400"></i>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- Tech Stack Section -->
   <section class="container w-[90%] mx-auto py-10 md:py-20">
      <div class="text-center mb-10">
         <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
            Our High Performance
            <br>
            <span class="bg-clip-text text-transparent bg-gradient-to-l from-purple-400 via-blue-400 to-teal-400">
               TechStack
            </span>
         </h2>
         <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
            Built on cutting-edge frameworks and cloud-native tools, our tech stack
            ensures speed, security, and scalability for every AI solution we deliver.
         </p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

         <!-- Programming Languages -->
         <div
            class="group relative bg-slate-900/80 border border-teal-500/40 rounded-3xl p-6 hover:border-teal-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-teal-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i class="fa-solid fa-code text-3xl text-teal-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-teal-300">Programming Languages</h3>
            </div>
            <p class="text-gray-300 mb-4">Core languages for AI development.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Python</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">R</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">C++</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Java</span>
            </div>
         </div>

         <!-- ML & AI Frameworks -->
         <div
            class="group relative bg-slate-900/80 border border-purple-500/40 rounded-3xl p-6 hover:border-purple-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-purple-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i class="fa-solid fa-robot text-3xl text-purple-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-purple-300">ML & AI Frameworks</h3>
            </div>
            <p class="text-gray-300 mb-4">Frameworks powering AI innovation.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">TensorFlow</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">PyTorch</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Scikit-learn</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">XGBoost</span>
            </div>
         </div>

         <!-- Deep Learning Libraries -->
         <div
            class="group relative bg-slate-900/80 border border-pink-500/40 rounded-3xl p-6 hover:border-pink-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-pink-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i class="fa-solid fa-brain text-3xl text-pink-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-pink-300">Deep Learning Libraries</h3>
            </div>
            <p class="text-gray-300 mb-4">Libraries for neural networks.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Keras</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">MXNet</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">JAX</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Theano</span>
            </div>
         </div>

         <!-- Generative AI -->
         <div
            class="group relative bg-slate-900/80 border border-indigo-500/40 rounded-3xl p-6 hover:border-indigo-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-indigo-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i
                  class="fa-solid fa-wand-magic-sparkles text-3xl text-indigo-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-indigo-300">Generative AI</h3>
            </div>
            <p class="text-gray-300 mb-4">AI that creates text, images, and media.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Stable
                  Diffusion</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">MidJourney</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">DALL·E</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">GPT
                  Models</span>
            </div>
         </div>

         <!-- NLP -->
         <div
            class="group relative bg-slate-900/80 border border-blue-500/40 rounded-3xl p-6 hover:border-blue-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-blue-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i class="fa-solid fa-comment-dots text-3xl text-blue-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-blue-300">Natural Language Processing
               </h3>
            </div>
            <p class="text-gray-300 mb-4">Machines that understand human language.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">spaCy</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">NLTK</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">HuggingFace</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">OpenAI
                  GPT</span>
            </div>
         </div>

         <!-- Computer Vision -->
         <div
            class="group relative bg-slate-900/80 border border-rose-500/40 rounded-3xl p-6 hover:border-rose-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-rose-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i class="fa-solid fa-eye text-3xl text-rose-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-rose-300">Computer Vision</h3>
            </div>
            <p class="text-gray-300 mb-4">AI that interprets images & video.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">OpenCV</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">YOLO</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Detectron2</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">MediaPipe</span>
            </div>
         </div>

         <!-- Data Preprocessing -->
         <div
            class="group relative bg-slate-900/80 border border-amber-500/40 rounded-3xl p-6 hover:border-amber-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-amber-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i class="fa-solid fa-database text-3xl text-amber-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-amber-300">Data Preprocessing & ETL</h3>
            </div>
            <p class="text-gray-300 mb-4">Cleaning & transforming raw data.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Pandas</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">NumPy</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Airflow</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Luigi</span>
            </div>
         </div>

         <!-- Visualization -->
         <div
            class="group relative bg-slate-900/80 border border-cyan-500/40 rounded-3xl p-6 hover:border-cyan-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-cyan-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i class="fa-solid fa-chart-line text-3xl text-cyan-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-cyan-300">Data Visualization</h3>
            </div>
            <p class="text-gray-300 mb-4">Turn data into insights visually.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Matplotlib</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Seaborn</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Plotly</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">PowerBI</span>
            </div>
         </div>

         <!-- MLOps -->
         <div
            class="group relative bg-slate-900/80 border border-green-500/40 rounded-3xl p-6 hover:border-green-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-green-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i class="fa-solid fa-gears text-3xl text-green-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-green-300">MLOps Tools</h3>
            </div>
            <p class="text-gray-300 mb-4">For deployment & monitoring.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">MLflow</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Kubeflow</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Weights
                  & Biases</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">DVC</span>
            </div>
         </div>

         <!-- Hyperparameter Tuning -->
         <div
            class="group relative bg-slate-900/80 border border-lime-500/40 rounded-3xl p-6 hover:border-lime-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-lime-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i class="fa-solid fa-sliders text-3xl text-lime-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-lime-300">Hyperparameter Tuning</h3>
            </div>
            <p class="text-gray-300 mb-4">Optimize models efficiently.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Optuna</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Ray
                  Tune</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Hyperopt</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">GridSearchCV</span>
            </div>
         </div>

         <!-- Interpretability -->
         <div
            class="group relative bg-slate-900/80 border border-fuchsia-500/40 rounded-3xl p-6 hover:border-fuchsia-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-fuchsia-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i
                  class="fa-solid fa-magnifying-glass text-3xl text-fuchsia-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-fuchsia-300">Interpretability</h3>
            </div>
            <p class="text-gray-300 mb-4">Understand AI decisions.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">SHAP</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">LIME</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Captum</span>
            </div>
         </div>

         <!-- Cloud Platforms -->
         <div
            class="group relative bg-slate-900/80 border border-sky-500/40 rounded-3xl p-6 hover:border-sky-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-sky-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i class="fa-solid fa-cloud text-3xl text-sky-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-sky-300">Cloud Platforms</h3>
            </div>
            <p class="text-gray-300 mb-4">Scale AI in the cloud.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">AWS</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Azure</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">GCP</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Oracle</span>
            </div>
         </div>

         <!-- Big Data -->
         <div
            class="group relative bg-slate-900/80 border border-yellow-500/40 rounded-3xl p-6 hover:border-yellow-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-yellow-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i class="fa-solid fa-server text-3xl text-yellow-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-yellow-300">Big Data Technologies</h3>
            </div>
            <p class="text-gray-300 mb-4">Handling massive data.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Hadoop</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Spark</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Flink</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Kafka</span>
            </div>
         </div>

         <!-- Vector Databases -->
         <div
            class="group relative bg-slate-900/80 border border-red-500/40 rounded-3xl p-6 hover:border-red-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-red-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i class="fa-solid fa-cubes text-3xl text-red-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-red-300">Vector Databases</h3>
            </div>
            <p class="text-gray-300 mb-4">For semantic search & embeddings.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Pinecone</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Weaviate</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Milvus</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">FAISS</span>
            </div>
         </div>

         <!-- 3D Modeling -->
         <div
            class="group relative bg-slate-900/80 border border-orange-500/40 rounded-3xl p-6 hover:border-orange-400/80 transition-all duration-500 hover:shadow-lg hover:shadow-orange-500/30">
            <div class="flex items-center gap-4 mb-4">
               <i class="fa-solid fa-cube text-3xl text-orange-400 group-hover:text-white transition-colors"></i>
               <h3 class="text-xl font-semibold text-white group-hover:text-orange-300">3D Modeling</h3>
            </div>
            <p class="text-gray-300 mb-4">AI-driven 3D generation.</p>
            <div class="flex flex-wrap gap-2">
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Blender
                  AI</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">NVIDIA
                  Omniverse</span>
               <span
                  class="px-3 py-1 rounded-full text-sm bg-slate-800 border border-slate-700 text-gray-300 group-hover:text-white group-hover:bg-slate-700 transition-all">Unity
                  ML</span>
            </div>
         </div>

      </div>
   </section>
   <!-- Why Choose Us Section -->
   <section id="why-us" class="pb-10 md:pb-20">
      <div class="container w-[90%] mx-auto">
         <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               Why Businesses Rely on Us for
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-l from-purple-400 via-blue-400 to-teal-400">
                  AI Chatbot Development
               </span>
               Services
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
               Businesses trust us for AI chatbot development because we deliver reliable, results-driven solutions
               that improve customer engagement, streamline operations, and drive measurable growth.
            </p>
         </div>
         <div class="grid grid-cols-1 lg:grid-cols-2">
            <div
               class="bg-transparent border border-teal-500/20 p-8 hover:bg-teal-600 hover:scale-[1.04] lg:hover:scale-[1.06] hover:rounded-xl transition-all duration-500">
               <div class="mb-6">
                  <i
                     class="fa-solid fa-puzzle-piece text-3xl text-teal-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Custom AI Solutions for Your Business</h3>
               <p class="text-gray-300">Your business deserves a chatbot that fits your goals. We build tailored AI
                  chatbots for customer support, lead generation, or engagement automation. Each solution integrates
                  seamlessly with your existing systems, delivering personalized experiences and measurable results.
               </p>
            </div>
            <div
               class="bg-transparent hover:bg-blue-600 border border-blue-500/20 p-8 hover:scale-[1.04] lg:hover:scale-[1.06] hover:rounded-xl transition-all duration-500">
               <div class="mb-6">
                  <i
                     class="fa-solid fa-award text-3xl text-blue-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Expertise Backed by an AI Center of Excellence</h3>
               <p class="text-gray-300">With our AI Center of Excellence (CoE), you get more than just development
                  you get innovation, best practices, and ethical AI standards. This ensures your chatbot is
                  reliable, scalable, and future-ready, giving you faster adoption and consistent performance.</p>
            </div>
            <div
               class="group bg-transparent hover:bg-purple-600 border border-purple-500/20 p-8 hover:rounded-xl hover:scale-[1.04] lg:hover:scale-[1.06] transition-all duration-500">
               <div class="mb-6">
                  <i
                     class="fa-solid fa-chart-line text-3xl text-purple-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">ROI-Focused and Scalable Solutions</h3>
               <p class="text-gray-300">Our chatbots are built to reduce operational costs and drive ROI. Whether
                  it’s managing high-volume queries or deploying across multiple platforms, we create scalable
                  chatbot solutions that grow with your business.</p>
            </div>
            <div
               class="group bg-transparent hover:bg-pink-600 border border-pink-500/20 p-8 hover:rounded-xl hover:scale-[1.04] lg:hover:scale-[1.06] transition-all duration-500">
               <div class="mb-4">
                  <i
                     class="fa-solid fa-microchip text-3xl text-pink-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Powered by Advanced AI Technologies</h3>
               <p class="text-gray-300">Using NLP, machine learning, sentiment analysis, and predictive intelligence,
                  we develop chatbots that understand complex queries, learn from interactions, and improve over time
                  keeping your business ahead of the competition.</p>
            </div>
            <div
               class="group bg-transparent hover:bg-blue-600 to-teal-500/10 border border-emerald-500/20 p-8 hover:rounded-xl hover:scale-[1.04] lg:hover:scale-[1.06] transition-all duration-500">
               <div class="mb-4">
                  <i
                     class="fa-solid fa-shield-halved text-3xl text-emerald-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Security and Compliance First</h3>
               <p class="text-gray-300">Trust is at the heart of AI. Every chatbot we deliver is built with robust
                  data security and compliance protocols, following global standards so you can deploy AI
                  confidently, without risk to sensitive information</p>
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
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               Ready to Transform Your
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">
                  Business with AI Chatbot?
               </span>
            </h2>
            <p class="text-xl text-gray-300 leading-relaxed mb-12">
               Start your AI Chatbot journey today and unlock the full potential of artificial intelligence for
               your business.
            </p>
            <div class="flex flex-wrap justify-center gap-6">
               <a href="<?php echo get_site_url();?>/contact-us/">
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
               <div class="swiper client-testimonials-swiper">
                  <!-- Navigation -->
                  <div class="flex justify-end items-center gap-4 mb-4">
                     <div
                        class="client-swiper-button-prev select-none flex items-center justify-center hover:bg-white/10 text-white text-xl rounded-full w-12 h-12 border border-white/10">
                        <i class="fas fa-chevron-left"></i>
                     </div>
                     <div
                        class="client-swiper-button-next select-none flex items-center justify-center hover:bg-white/10 text-white text-xl rounded-full w-12 h-12 border border-white/10">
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
                              <h4 class="text-xl font-semibold text-teal-500">Victor Aguilor</h4>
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
                              <h4 class="text-xl font-semibold text-teal-500">Sean</h4>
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
                              <h4 class="text-xl font-semibold text-teal-500">Darnell Reed</h4>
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
                              <h4 class="text-xl font-semibold text-teal-500">Christoph</h4>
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
         .client-testimonials-swiper .swiper-slide {
            height: fit-content;
         }
      </style>
   </section>


     <section id="projects-section" class="py-20 px-8 lg:px-16">
         <div class="max-w-7xl mx-auto">
                        
         <div id="section-header" class="grid lg:grid-cols-2 gap-8 mb-16">
                  <div id="header-left">
                     <h2 class="text-3xl lg:text-4xl font-bold text-white leading-tight">Case Studies Showcasing the Power of AI Solutions</h2>
                  </div>
                  <div id="header-right" class="lg:pt-2">
                     <p class="text-gray-300 text-lg leading-relaxed">At Equitysoft Technologies, our AI case studies showcase real-world business transformations delivering efficiency, reducing costs, and driving sustainable growth across industries.</p>
                  </div>
      </div>

            <div id="projects-grid" class="grid lg:grid-cols-2 gap-8 mb-16">
                  
                  <!-- Project Card 1 -->
                  <article id="project-card-1" class="bg-slate-800/60 backdrop-blur-xl border border-teal-500/30 rounded-3xl shadow-2xl hover:shadow-3xl hover:border-teal-400/50 transition-all duration-300 hover:-translate-y-2 overflow-hidden group h-[420px] cursor-pointer">
                     <div class="flex h-full">
                        <!-- Image Section -->
                        <div class="relative w-1/2 overflow-hidden">
                              <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/skincare.jpg" alt="modern construction safety app interface with AI copilot dashboard, mobile screens, blue and orange color scheme">
                              
                              <!-- Overlay Gradient -->
                              <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                              
                              <!-- Tag Pills -->
                              <div id="tags-1" class="absolute top-6 left-6 flex flex-wrap gap-2">
                                 <span class="px-3 py-1 bg-blue-500 text-white text-xs font-medium rounded-full shadow-sm">AI Development</span>
                              </div>
                              
                              <!-- CTA Button -->
                              <button id="cta-btn-1" class="absolute top-6 right-6 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200">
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
                                 <h3 class="text-xl font-bold text-white mb-4 leading-tight">Created AI Skincare Chatbot That Boosted Customer Trust & Sales</h3>
                                 <p class="text-gray-300 text-lg leading-relaxed mb-4">Developed an AI-powered chatbot that identifies skin concerns, provides accurate skincare tips, and recommends personalized products helping users make better choices while driving business growth.</p>
                              </div>
                               <a href="<?php echo get_site_url();?>/case-studies/smart-skincare-solutions-ai/" target="_blank">
                              <button class="self-start px-4 py-2 border border-teal-500/50 text-teal-400 text-sm font-medium rounded-lg hover:bg-teal-500 hover:text-white hover:border-teal-500 transition-all duration-200">
                                 Let's Discuss Your Idea
                              </button>
                              </a>
                        </div>
                     </div>
                  </article>

                  <!-- Project Card 2 -->
                  <article id="project-card-2" class="bg-slate-800/60 backdrop-blur-xl border border-blue-500/30 rounded-3xl shadow-2xl hover:shadow-3xl hover:border-blue-400/50 transition-all duration-300 hover:-translate-y-2 overflow-hidden group h-[420px] cursor-pointer">
                     <div class="flex h-full">
                        <!-- Content Section -->
                        <div class="w-1/2 p-8 flex flex-col justify-between">
                              <div>
                                 <h3 class="text-xl font-bold text-white mb-4 leading-tight">AI Storytelling Platform Preserving Family Memories</h3>
                                 <p class="text-gray-300 text-lg leading-relaxed mb-4">An AI storytelling platform that captures personal stories and family memories, transforming them into beautifully designed digital and print books to preserve legacies for generations.</p>
                              </div>
                              <a href="<?php echo get_site_url();?>/contact-us/">
                              <button class="self-start px-4 py-2 border border-blue-500/50 text-blue-400 text-sm font-medium rounded-lg hover:bg-blue-500 hover:text-white hover:border-blue-500 transition-all duration-200">
                                 Let's Discuss Your Idea
                              </button>
                              </a>
                        </div>
                        
                        <!-- Image Section -->
                        <div class="relative w-1/2 overflow-hidden">
                              <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/story-telling.jpg" alt="modern restaurant POS system interface, tablet screens, order management dashboard, clean UI design">
                              
                              <!-- Overlay Gradient -->
                              <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                              
                              <!-- Tag Pills -->
                              <div id="tags-2" class="absolute top-6 right-6 flex flex-wrap gap-2 justify-end">
                                 <span class="px-3 py-1 bg-blue-500 text-white text-xs font-medium rounded-full shadow-sm">AI Development</span>
                              </div>
                              
                              <!-- CTA Button -->
                              <a href="<?php echo get_site_url();?>/contact-us/">
                              <button id="cta-btn-2" class="absolute top-6 left-6 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200">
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
               <a href="<?php echo get_site_url();?>/our-portfolio/">
                  <button class="px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 text-white font-semibold rounded-xl hover:shadow-lg hover:shadow-teal-500/30 hover:-translate-y-1 transition-all duration-300">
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
               Frequently Asked Questions (FAQ)
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-l from-purple-400 via-blue-400 to-teal-400">
                  AI Chatbot Development
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
               Find answers to common questions about our AI chatbot development process, features, integration
               options, and how these solutions can transform your business operations.
            </p>
         </div>

         <div class="max-w-3xl mx-auto space-y-6">
            <div
               class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
               <button onclick="toggleFaq(this)" class="w-full">
                  <div class="p-6">
                     <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                           What is an AI chatbot?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           An AI chatbot is a software application powered by Artificial Intelligence (AI) that can
                           simulate human-like conversations with users. It uses Natural Language Processing (NLP),
                           machine learning, and predictive algorithms to understand queries and provide accurate,
                           contextual responses.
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
                           How can AI chatbots benefit my business?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           AI chatbots can enhance customer support, generate leads, automate repetitive tasks,
                           provide instant responses, and improve engagement across multiple channels. They help
                           reduce operational costs while delivering personalized user experiences.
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
                           Can AI chatbots be integrated with my existing systems?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Yes. AI chatbots can be seamlessly integrated with websites, mobile apps (iOS & Android),
                           CRM, ERP, HR, CMS systems, eCommerce platforms, messaging apps like WhatsApp & Telegram,
                           and even voice assistants like Amazon Alexa and Google Assistant.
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
                           Are AI chatbots customizable?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Absolutely. AI chatbots can be tailored to your business needs, including customer
                           support, sales automation, appointment scheduling, feedback collection, and more. Every
                           solution is designed to align with your brand and business processes.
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
                           Do AI chatbots work 24/7?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Yes. One of the key advantages of AI chatbots is round-the-clock availability, ensuring
                           customers receive instant support anytime, improving satisfaction and engagement.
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
                           How do AI chatbots understand user queries?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           AI chatbots use Natural Language Processing (NLP) and machine learning algorithms to
                           analyze text or voice inputs. They identify user intent, extract relevant information, and
                           respond with accurate and context-aware answers.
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
                           Can AI chatbots handle multiple languages?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Yes. Advanced AI chatbots support multilingual interactions, allowing businesses to engage
                           a global audience and provide localized support efficiently.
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
                           How secure are AI chatbots?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Security and privacy are a top priority. AI chatbots can be developed with encryption,
                           secure data handling, and compliance with global standards like GDPR to ensure user data
                           is safe.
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
                           How long does it take to develop an AI chatbot?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           The timeline depends on the complexity, functionality, and integrations required. A basic
                           AI chatbot can be deployed in a few weeks, while advanced, multi-channel, and
                           enterprise-level solutions may take a few months.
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
                           How do I measure the success of an AI chatbot?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Success metrics include customer satisfaction scores, response accuracy, engagement rates,
                           lead generation, resolution time, and ROI. Advanced analytics can track performance and
                           provide insights for continuous improvement.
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