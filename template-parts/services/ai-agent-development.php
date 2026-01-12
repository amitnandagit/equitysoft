<?php
/**
 * Template Name: AI Agent Development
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
               <span class="text-teal-300 font-semibold">AI Agent Development Services</span>
            </div>
            <h1 class="text-5xl lg:text-6xl xl:text-7xl font-black leading-tight">
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300">
                  Artificial Intelligence
               </span>
               <br>
               <span class="text-white">(AI) Agent Development Services</span>
            </h1>
            <p class="text-xl text-gray-300 leading-relaxed max-w-2xl mx-auto">
               Empower your business with AI agents that simplify processes, strengthen customer experience, and improve
               productivity.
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
               Empowering enterprises with intelligent AI agents that automate operations, enhance decision-making, and deliver seamless, personalized customer experiences at scale.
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
                              Your business deserves AI solutions that actually solve your problems. We integrate AI
                              into your systems to automate repetitive tasks, streamline workflows, and reduce
                              errors. Our AI tools analyze data and provide actionable insights to help make smarter
                              decisions. From chatbots and virtual assistants to predictive analytics, we enhance
                              customer experiences and engagement. These solutions work seamlessly with your website,
                              mobile app, CRM, or payment systems. With AI integration, your operations become
                              faster, more efficient, and ready for growth.
                           </p>
                        </div>
                     </div>

                     <!-- Right Image -->
                     <div class="lg:w-1/2 relative h-64 lg:h-auto lg:w-1/2 w-full">
                        <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/167076.jpg"
                           alt="what we do" class="absolute inset-0 w-full h-full object-cover rounded" />
                     </div>
                  </div>
               </div>
            </div>
         </div>

      </div>
   </section>
   <!-- AI Agent Development Services Section -->
   <section id="services" class="py-10 md:py-20 relative">
      <div class="absolute inset-0 bg-gradient-to-r from-teal-900/20 via-blue-900/30 to-purple-900/20"></div>
      <div class="container w-[90%] mx-auto relative z-10">
         <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-6">
               All-Inclusive Artificial Intelligence<br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">
                  Agent Development Services
               </span>
            </h2>
            <p class="text-lg text-gray-300 max-w-3xl mx-auto leading-relaxed">
               We build AI solutions that are easy to adopt and actually make a difference. Whether it’s automating everyday tasks or helping you make smarter business decisions, our AI agents are designed to simplify your workflows and deliver real, measurable results.
            </p>
         </div>

         <!-- Unified Layout -->
         <div class="flex flex-col md:flex-row gap-8 min-h-[500px]">
            <!-- Left Navigation (Hidden on mobile) -->
            <div class="hidden md:block w-1/3 p-5 sticky top-20 self-start max-h-[80vh] overflow-y-auto">
               <div class="space-y-3 pr-4" id="service-nav">
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-teal-500/20 to-blue-500/10 border border-teal-500/30 transition-all duration-300 cursor-pointer"
                     data-service="consulting">
                     AI Agent Consulting & Strategy
                  </div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-blue-500/20 to-purple-500/10 border border-blue-500/30 transition-all duration-300 cursor-pointer"
                     data-service="automation">
                     Custom AI Agent Development
                  </div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-purple-500/20 to-pink-500/10 border border-purple-500/30 transition-all duration-300 cursor-pointer"
                     data-service="analytics">
                     </i>AI Agent Integration
                  </div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-green-500/20 to-blue-500/10 border border-green-500/30 transition-all duration-300 cursor-pointer"
                     data-service="aiml">
                     Conversational AI Agent Development
                  </div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-yellow-500/20 to-pink-500/10 border border-yellow-500/30 transition-all duration-300 cursor-pointer"
                     data-service="nlp">
                     AI Chatbot Development
                  </div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-cyan-500/20 to-blue-500/10 border border-cyan-500/30 transition-all duration-300 cursor-pointer"
                     data-service="chatgpt">
                     AI Agent Fine-Tuning & Optimization
                  </div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-pink-500/20 to-rose-500/10 border border-pink-500/30 transition-all duration-300 cursor-pointer"
                     data-service="chatbot">
                     Continuous Improvement & Monitoring
                  </div>
                  <div
                     class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-emerald-500/20 to-teal-500/10 border border-emerald-500/30 transition-all duration-300 cursor-pointer"
                     data-service="iot">
                     Ongoing Maintenance & Support
                  </div>
               </div>
            </div>

            <!-- Right Content (Visible on all screens) -->
            <div class="w-full md:w-2/3" id="service-details-container">
               <div id="service-details" class="space-y-8">
                  <!-- Consulting -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-teal-500/20 transition-all duration-300"
                     id="consulting">
                     <h3 class="text-2xl font-bold text-white mb-4">AI Agent Consulting & Strategy</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        We analyze your business goals and challenges to design a tailored AI strategy. Our experts
                        guide you from planning to execution, ensuring <a href="<?php echo get_site_url();?>/blogs/perfect-business-solutions/" target="_blank" rel="noopener" class="text-pink-400 font-bold">AI adoption that delivers</a> measurable results,
                        improves efficiency, and supports smarter, data-driven business decisions.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/ai-agent-consulting.png"
                        alt="AI Agent Consulting">
                  </div>

                  <!-- Automation -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-blue-500/20 transition-all duration-300"
                     id="automation">
                     <h3 class="text-2xl font-bold text-white mb-4">Custom AI Agent Development</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        We build AI agents designed specifically for your business needs. From automating tasks to
                        aiding decision-making or providing virtual assistance, <a href="<?php echo get_site_url();?>/blogs/custom-ai-software-development-business/" target="_blank" rel="noopener" class="text-pink-400 font-bold">our custom solutions</a> save time, reduce
                        operational costs, and enable innovation, giving your team the freedom to focus on high-value
                        work.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/custom-ai-degvelopment.png"
                        alt="Custom AI Agent Development">
                  </div>

                  <!-- Analytics -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-purple-500/20 transition-all duration-300"
                     id="analytics">
                     <h3 class="text-2xl font-bold text-white mb-4">AI Agent Integration</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        Our team ensures your <a href="<?php echo get_site_url();?>/blogs/ai-agents-how-they-work-use/" target="_blank" rel="noopener" class="text-pink-400 font-bold">AI agents seamlessly</a> connect with your existing systems, including CRM,
                        ERP, apps, and platforms. This integration improves workflow efficiency, reduces manual effort,
                        and allows your business to leverage AI effectively across all departments and touchpoints.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/ai-agent-integration.png"
                        alt="AI Agent Integration">
                  </div>

                  <!-- AI/ML Models -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-green-500/20 transition-all duration-300"
                     id="aiml">
                     <h3 class="text-2xl font-bold text-white mb-4">Conversational AI Agent Development</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        We <a href="<?php echo get_site_url();?>/blogs/ai-transforming-ecommerce/" target="_blank" rel="noopener" class="text-pink-400 font-bold">create AI agents</a> capable of human-like conversations, handling complex queries and
                        personalizing responses for each user. These solutions enhance customer engagement, deliver
                        instant support, and strengthen your brand's reputation by providing smooth, natural, and
                        intelligent interactions.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/conversational-ai-agent.png"
                        alt="Conversational AI Agent">
                  </div>

                  <!-- NLP -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-yellow-500/20 transition-all duration-300"
                     id="nlp">
                     <h3 class="text-2xl font-bold text-white mb-4">AI Chatbot Development</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        Our <a href="<?php echo get_site_url();?>/blogs/best-ai-chatbot-use-cases-in-healthcare-finance-and-e-commerce/" target="_blank" rel="noopener" class="text-pink-400 font-bold">AI chatbots automate</a> customer support across multiple channels, responding instantly and
                        resolving common issues. Leveraging natural language processing, they reduce wait times, improve
                        satisfaction, and allow your support team to focus on high-priority tasks that require human
                        attention.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/ai-chatbot-development.png"
                        alt="AI Chatbot Development">
                  </div>

                  <!-- ChatGPT -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-cyan-500/20 transition-all duration-300"
                     id="chatgpt">
                     <h3 class="text-2xl font-bold text-white mb-4">AI Agent Fine-Tuning & Optimization</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        We continuously optimize your AI agents to maintain peak performance. By refining algorithms,
                        adapting to new data, and improving accuracy, we ensure your business receives smarter
                        decisions, reliable predictions, and maximum efficiency from every AI solution deployed.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/ai-fine-tuning.png"
                        alt="AI Agent Fine-Tuning">
                  </div>

                  <!-- Chatbot -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-pink-500/20 transition-all duration-300"
                     id="chatbot">
                     <h3 class="text-2xl font-bold text-white mb-4">Continuous Improvement & Performance Monitoring</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        We provide ongoing monitoring and improvements to keep your AI agents performing optimally.
                        Real-time insights and regular updates ensure efficiency, adaptability, and effectiveness,
                        helping your business stay ahead in a fast-paced market with constantly evolving needs.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/contionus-learning.png"
                        alt="Continuous Learning">
                  </div>

                  <!-- IoT -->
                  <div
                     class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-emerald-500/20 transition-all duration-300"
                     id="iot">
                     <h3 class="text-2xl font-bold text-white mb-4">Ongoing Maintenance & Support</h3>
                     <p class="text-gray-300 leading-relaxed mb-6">
                        Our team provides round-the-clock support and proactive maintenance, keeping your AI systems
                        reliable and secure. By minimizing downtime, addressing issues promptly, and ensuring consistent
                        performance, we help your business get maximum ROI from your AI investment.
                     </p>
                     <img class="w-full rounded-xl object-cover h-64"
                        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/ongoing-maintaince.png"
                        alt="Ongoing Maintenance">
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
               Why Businesses Rely on Us for
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                  AI Agent Development
               </span>
               Services
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
               Startups and enterprises trust us to bring their AI ideas to life. We don’t just build agents we create solutions that blend innovation, technology, and real-world understanding. Our AI development services help businesses stay ahead of the curve, work smarter, and grow with confidence.
            </p>
         </div>
         <div class="grid grid-cols-1 lg:grid-cols-2">
            <div
               class="bg-transparent border border-teal-500/20 p-8 hover:bg-teal-600 hover:scale-[1.04] lg:hover:scale-[1.06] hover:rounded-xl transition-all duration-500">
               <div class="mb-6">
                  <i
                     class="fa-solid fa-puzzle-piece text-3xl text-teal-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Tailored AI Agents for Your Business</h3>
               <p class="text-gray-300">We create custom AI agents designed specifically for your needs from customer
                  support and workflow automation to intelligent decision-making. Each solution fits seamlessly into
                  your operations, delivering measurable results and real business impact.</p>
            </div>
            <div
               class="bg-transparent hover:bg-blue-600 border border-blue-500/20 p-8 hover:scale-[1.04] lg:hover:scale-[1.06] hover:rounded-xl transition-all duration-500">
               <div class="mb-6">
                  <i
                     class="fa-solid fa-award text-3xl text-blue-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Expertise from Our AI Center of Excellence</h3>
               <p class="text-gray-300">Our AI Center of Excellence ensures every solution follows best practices,
                  innovation standards, and ethical AI guidelines. This guarantees consistent quality, faster adoption,
                  and scalable automation built to grow with your business.</p>
            </div>
            <div
               class="group bg-transparent hover:bg-purple-600 border border-purple-500/20 p-8 hover:rounded-xl hover:scale-[1.04] lg:hover:scale-[1.06] transition-all duration-500">
               <div class="mb-6">
                  <i
                     class="fa-solid fa-chart-line text-3xl text-purple-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">ROI-Focused and Scalable Solutions</h3>
               <p class="text-gray-300">We develop AI agents with efficiency and growth in mind. From process automation
                  to multi-agent systems, our solutions cut costs, optimize operations, and maximize value from every
                  investment.</p>
            </div>
            <div
               class="group bg-transparent hover:bg-pink-600 border border-pink-500/20 p-8 hover:rounded-xl hover:scale-[1.04] lg:hover:scale-[1.06] transition-all duration-500">
               <div class="mb-4">
                  <i
                     class="fa-solid fa-microchip text-3xl text-pink-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Advanced AI Technologies</h3>
               <p class="text-gray-300"> Harnessing machine learning, NLP, computer vision, and predictive analytics, we
                  build AI agents capable of handling complex business challenges. Our solutions are future-ready,
                  adaptable, and designed to meet evolving market demands.</p>
            </div>
            <div
               class="group bg-transparent hover:bg-blue-600 to-teal-500/10 border border-emerald-500/20 p-8 hover:rounded-xl hover:scale-[1.04] lg:hover:scale-[1.06] transition-all duration-500">
               <div class="mb-4">
                  <i
                     class="fa-solid fa-shield-halved text-3xl text-emerald-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Security and Compliance at the Core</h3>
               <p class="text-gray-300">Trust is essential. Our AI solutions come with enterprise-grade security and
                  global compliance, ensuring safe data handling and giving your business confidence in adopting AI.</p>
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
               We Deploy AI That
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                  Drives Innovation
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
               From concept to launch, we help you make the most of AI accelerating innovation, reducing costs, and opening doors to new growth opportunities. Our approach ensures every solution moves your business forward, faster and smarter.
            </p>
         </div>

         <div class="swiper mySwiper-agent">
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
                           Scalability & Flexibility
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Our AI agents grow with your business, handling higher workloads seamlessly. Flexible
                           solutions adapt to different industries and enterprise systems, delivering reliable
                           performance without additional overhead as your operations expand.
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
                           Real-Time Decision Making
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Get instant data analysis for faster, smarter decisions. From fraud detection to logistics
                           and monitoring, our AI agents provide actionable insights that save time, reduce risks, and
                           keep your business ahead.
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
                           Engage customers naturally with chatbots and voice assistants that understand human language.
                           Deliver seamless support, personalized onboarding, and better interactions, boosting
                           satisfaction and loyalty.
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
                           Predictive Analytics & Insights
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Plan proactively with AI-driven predictions. Forecast trends, assess risks, and optimize
                           processes to reduce wasted resources and make informed decisions that improve overall
                           business performance.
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
                           Automation Efficiency
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Streamline repetitive workflows, cut operational costs, and minimize errors. Our AI solutions
                           increase productivity, letting your team focus on high-value tasks that drive growth and
                           reduce labor expenses.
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
                           Continuous Learning
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           AI agents improve continuously by analyzing past data and user behavior. Over time, they
                           deliver more accurate recommendations, personalized experiences, and cost savings by
                           preventing inefficiencies.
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
                           Seamless Integration
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Connect AI agents effortlessly with your CRM, ERP, or enterprise platforms. Smooth
                           integration avoids operational disruption, reduces manual intervention, and maximizes ROI
                           from existing systems.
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
                           Security & Compliance
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Enterprise-grade AI ensures sensitive data stays protected. Our solutions comply with GDPR,
                           HIPAA, and industry standards, preventing costly breaches and maintaining customer trust.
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
                           Multi-Agent Performance
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Multiple AI agents collaborate to manage complex processes efficiently. Ideal for supply
                           chain, autonomous systems, or simulations, these systems improve performance while lowering
                           operational costs.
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
                           Cost-Effective AI Solutions
                        </h3>
                        <p class="text-gray-300 leading-relaxed group-hover:text-gray-200 transition-colors">
                           Our AI agents provide measurable ROI. By reducing labor, minimizing errors, and optimizing
                           processes, businesses save money while gaining smarter, faster, and more efficient
                           operations.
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
               Smart AI Agent Solutions
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">
                  Tailored for Your Business
               </span>
            </h2>
         </div>
         <div class="grid lg:grid-cols-2 gap-16">
            <!-- Automation -->
            <div
               class="group flex items-start gap-6 border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4 h-full">
               <span class="text-4xl md:text-6xl font-extrabold text-teal-300">1</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Rule-Based Agents</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Automate routine tasks like spam filtering, alerts, and basic workflows, saving time and reducing
                     human errors so your team can focus on higher-value work.
                  </p>
               </div>
            </div>
            <!-- Optimization -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-blue-300">2</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Goal-Oriented Agents</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Achieve business targets efficiently with AI that evaluates options, plans actions, and optimizes
                     processes to deliver measurable results.
                  </p>
               </div>
            </div>
            <!-- Data-Driven Insights -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-purple-300">3</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Learning Agents</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Adapt and improve continuously. These agents learn from data and user behavior to provide
                     personalized recommendations, predictive insights, and smarter solutions.
                  </p>
               </div>
            </div>
            <!-- Personalized Customer Experiences -->
            <div
               class="group flex items-start gap-6 border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4 h-full">
               <span class="text-4xl md:text-6xl font-extrabold text-pink-300">4</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Utility-Based Agents</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Make better decisions by selecting the option with the highest benefit. Ideal for finance, risk
                     management, and resource allocation to maximize efficiency.
                  </p>
               </div>
            </div>
            <!-- Enhanced Efficiency -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-emerald-300 ">5</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Autonomous Agents</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Operate independently in real time. From logistics to robotics and smart systems, these agents
                     enhance productivity without human intervention.
                  </p>
               </div>
            </div>
            <!-- Risk Mitigation -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-orange-300">6</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Reactive Agents</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Respond instantly to changes or threats. Monitor systems in real time for fraud, security, or
                     emergencies, ensuring swift and reliable actions.
                  </p>
               </div>
            </div>
            <div
               class="group flex items-start gap-6 border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4 h-full">
               <span class="text-4xl md:text-6xl font-extrabold text-teal-300">7</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Hybrid Agents</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Combine learning, reactive, and goal-oriented capabilities for versatile AI solutions. Perfect for
                     complex industries like fintech, gaming, and customer service.
                  </p>
               </div>
            </div>
            <!-- Optimization -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-blue-300">8</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Multi-Agent Systems</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Enable collaboration among multiple AI agents to handle complex tasks such as supply chain
                     management, traffic systems, and large-scale business simulations.
                  </p>
               </div>
            </div>
            <!-- Data-Driven Insights -->
            <div
               class="group flex items-start gap-6 h-full border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4">
               <span class="text-4xl md:text-6xl font-extrabold text-purple-300">9</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Conversational Agents</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Engage customers naturally with chatbots and voice assistants that understand intent, provide
                     instant support, and improve onboarding and overall satisfaction.
                  </p>
               </div>
            </div>
            <!-- Personalized Customer Experiences -->
            <div
               class="group flex items-start gap-6 border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-t-2xl rounded-2xl p-4 h-full">
               <span class="text-4xl md:text-6xl font-extrabold text-pink-300">10</span>
               <div>
                  <h3 class="text-3xl font-bold text-white mb-4">Robotic Agents</h3>
                  <p class="text-lg text-gray-300 leading-relaxed">
                     Automate smart physical tasks in healthcare, manufacturing, and warehouse operations, increasing
                     accuracy, safety, and operational efficiency.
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
                  AI Agents Services
                  <br>
                  <span class="bg-clip-text text-transparent bg-gradient-to-r from-purple-400 via-blue-400 to-teal-400">
                     Across Industries
                  </span>
               </h2>
               <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
                  Transform the way your industry works with custom AI agents that streamline operations, uncover insights, and accelerate growth.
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
                        Our AI solutions help hospitals, clinics, and research organizations streamline operations and
                        improve patient outcomes. From virtual health assistants to automated monitoring and intelligent
                        data processing, care becomes more precise, efficient, and patient-focused.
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
                           Supply Chain</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Achieve visibility, efficiency, and predictive accuracy in supply chains. AI-powered tracking,
                        forecasting, and dynamic pricing streamline operations and optimize resource management across
                        industries.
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
                        Transform online retail with AI-driven personalization and automation. Recommendation agents,
                        dynamic pricing, and automated customer support increase engagement, boost sales, and optimize
                        inventory management for smarter scaling.
                     </div>
                  </div>
               </div>


               <!-- Gaming AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-pink-900/20 to-red-900/40 rounded-2xl border border-pink-500/30 hover:border-pink-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-gamepad text-2xl text-pink-400"></i>
                        <h3 class="text-lg font-bold text-white">Gaming</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Deliver immersive player experiences and streamline development with AI. Real-time performance
                        agents, behavior analysis, and automated testing enhance gameplay, analytics, and development
                        efficiency across gaming platforms.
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
                        Modernize production lines and boost efficiency with AI. From factory automation and defect
                        detection to collaborative robotics, our agents reduce downtime, improve quality, and increase
                        output.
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
                        Support smarter financial decisions and faster operations. AI agents automate loan approvals,
                        financial advisory, and predictive investments, reducing risks and increasing operational speed
                        for fintech companies.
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
                        AI agents in banking enhance security, compliance, and customer satisfaction. From fraud
                        detection to smart chatbots and automated reporting, financial institutions gain speed, trust,
                        and efficiency in everyday operations.
                     </div>
                  </div>
               </div>

               <!-- Insurance AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-pink-900/20 to-red-900/40 rounded-2xl border border-pink-500/30 hover:border-pink-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-shield text-2xl text-pink-400"></i>
                        <h3 class="text-lg font-bold text-white">Insurance</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Speed up claims processing and enhance risk evaluation with AI. Automated claims management,
                        risk prediction, and dynamic pricing improve accuracy, efficiency, and customer satisfaction.
                     </div>
                  </div>
               </div>

               <!-- Payment AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-purple-900/20 to-fuchsia-900/40 rounded-2xl border border-purple-500/30 hover:border-purple-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-bullhorn text-2xl text-purple-400"></i>
                        <h3 class="text-lg font-bold text-white">Marketing</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Personalize campaigns and optimize targeting with AI. Customer segmentation, trend analysis, and
                        automated personalization boost ROI, engagement, and data-driven decision-making for brands.
                     </div>
                  </div>
               </div>

               <!-- Energy AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-green-900/20 to-lime-900/40 rounded-2xl border border-lime-500/30 hover:border-lime-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-bolt text-2xl text-lime-400"></i>
                        <h3 class="text-lg font-bold text-white">Food Industry</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Ensure food safety, quality, and efficient supply chains. AI vision systems, compliance
                        monitoring, and demand forecasting improve consistency, reduce waste, and optimize operations.
                     </div>
                  </div>
               </div>

               <!-- Logistics AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-orange-900/20 to-amber-900/40 rounded-2xl border border-orange-500/30 hover:border-orange-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-truck-fast text-2xl text-orange-400"></i>
                        <h3 class="text-lg font-bold text-white">Fitness</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Create personalized health platforms with AI automation. Virtual coaching, predictive analytics,
                        and personalized workouts enhance engagement, track performance, and deliver smarter fitness
                        solutions.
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
            <h2 class="text-5xl lg:text-6xl font-black text-white mb-8 leading-tight">
               Our AI Agent Approach
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-purple-400">
                  for Business
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
               Our process is designed to make AI agent development simple and effective from understanding your goals to delivering intelligent agents that drive results.
            </p>
         </div>

         <div class="max-w-5xl mx-auto space-y-8">
            <!-- Step 1 -->
            <div id="process-step-1"
               class="group backdrop-blur-2xl border-t rounded-3xl p-8 transition-all duration-500 sticky top-24">
               <div class="flex flex-col md:flex-row items-center gap-8">
                  <div class="flex-1">
                     <h3 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                        <span class="text-teal-400 mr-4">01</span> Discovery & Process Analysis
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        We start by understanding your business operations, workflows, and challenges. This helps us
                        identify AI automation opportunities that reduce manual effort and deliver measurable results.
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
                        <span class="text-blue-400 mr-4">02</span> Tailored Automation Roadmap
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        We create a step-by-step plan for deploying AI agents, ensuring alignment with your business
                        goals and long-term scalability.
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
                        <span class="text-purple-400 mr-4">03</span> AI Agent Design & Prototyping
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        Our team designs intelligent AI agents rule-based, conversational, or autonomous and develops
                        prototypes to validate functionality before full deployment.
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
                        <span class="text-pink-400 mr-4">04</span> Seamless Deployment & Integration
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        We integrate AI agents into your existing systems without disrupting operations, enabling smooth
                        adoption and faster results.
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
                        <span class="text-green-400 mr-4">05</span> Optimization & Scalability
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        Post-deployment, we continuously monitor, fine-tune, and optimize your AI agents to maximize
                        efficiency, ROI, and adaptability as your business grows.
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
                        <span class="text-orange-400 mr-4">06</span> Continuous Support & Innovation
                     </h3>
                     <p class="text-lg text-gray-300 leading-relaxed list-item list-inside ml-2 mb-4">
                        We provide ongoing support, updates, and innovations to ensure your AI agents remain effective,
                        secure, and future-ready in a dynamic digital landscape.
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
   <!-- <section id="cta" class="py-10 md:py-20 relative overflow-hidden">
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
                  Ready to Transform Your
                  <br>
                  <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">
                     Business with AI Integration?
                  </span>
               </h2>
               <p class="text-xl text-gray-300 leading-relaxed mb-12">
                  Start your AI integration journey today and unlock the full potential of artificial intelligence for
                  your business.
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
      </section> -->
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
         .agent-testimonials-swiper .swiper-slide {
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
               Frequently Asked
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                  Questions
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
               Get answers to common questions about our AI agent development services.
            </p>
         </div>

         <div class="max-w-3xl mx-auto space-y-6">
            <div
               class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
               <button onclick="toggleFaq(this)" class="w-full">
                  <div class="p-6">
                     <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                           How can AI agents improve customer experience?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           AI agents provide 24/7 support, personalized interactions, and instant query resolution,
                           delivering faster responses and smoother experiences. Your team can focus on higher-value
                           tasks, improving engagement and satisfaction.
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
                           What types of AI agents and automations can you build?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           We develop a wide range, including:
                        </p>
                        <ul class="list-disc pl-6 text-gray-300 mb-4 space-y-2 pt-2">
                           <li>Conversational AI agents (chatbots, voice assistants)</li>
                           <li>Task automation bots for repetitive processes</li>
                           <li>Decision-making agents for analytics and predictions</li>
                           <li>Rule-based, goal-oriented, and hybrid agents</li>
                           <li>End-to-end process automations connecting multiple systems</li>
                        </ul>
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
                           Can you integrate AI agents with my existing software?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Yes. We specialize in seamless integration with CRMs, ERPs, and other business software using
                           APIs, microservices, and modern architectures. Your AI agents work smoothly within your
                           existing ecosystem.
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
                           What is the cost and timeline for development?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Costs and timelines depend on project complexity, AI type, and integration requirements. We
                           provide transparent pricing and a detailed plan after assessing your business needs, ensuring
                           maximum ROI.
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
                           Can AI agents handle complex customer inquiries?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Absolutely. With machine learning, NLP, and fine-tuning, our AI agents handle complex
                           queries, escalate issues when needed, and learn from interactions to improve over time.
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
                           How do you ensure data security and privacy?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           We prioritize enterprise-grade security and compliance. All systems follow encryption
                           protocols, GDPR practices, and secure data handling to protect customer information and
                           maintain trust.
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
            var swiper = new Swiper(".mySwiper-agent", {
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