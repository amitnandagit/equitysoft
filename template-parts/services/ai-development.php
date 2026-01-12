<?php
/**
 * Template Name: AI Development
 */
get_header();
?>

<div id="main-container" class="min-h-screen bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
   <!-- Hero Section -->
   <section id="hero" class="relative min-h-screen flex items-center justify-center py-10 md:py-20 overflow-hidden">
      <div class="absolute inset-0 items-center">
         <video autoplay muted loop playsinline class="w-full h-full object-cover opacity-30">
            <source src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/09/ai-hero-video.mp4"
               type="video/mp4">
            Your browser does not support the video tag.
         </video>
         <div class="absolute inset-0 bg-gradient-to-br from-slate-900/70 via-teal-900/60 to-blue-900/70"></div>
         <div
            class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
         </div>
      </div>
      <div class="container w-[90%] mx-auto relative z-10 text-center">
         <div class="max-w-4xl mx-auto space-y-8">
            <div class="flex flex-wrap justify-center gap-3">
               <span
                  class="flex items-center gap-2 px-4 py-2 rounded-xl bg-teal-500/20 text-teal-300 text-sm backdrop-blur-xl">
                  <i class="fa-solid fa-robot"></i> AI Development
               </span>
               <span
                  class="flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-500/20 text-blue-300 text-sm backdrop-blur-xl">
                  <i class="fa-solid fa-brain"></i> Machine Learning
               </span>
            </div>
            <div class="relative">
               <h1 class="text-6xl lg:text-7xl xl:text-8xl font-bold leading-tight">
                  <span class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300">
                     AI Development
                  </span>
                  <br>
                  <span class="text-white">Services</span>
               </h1>
            </div>
            <p class="text-xl text-gray-300 leading-relaxed max-w-2xl mx-auto">
               We deliver secure, scalable AI solutions that automate workflows, provide predictive insights, and
               accelerate business growth.
            </p>
            <div class="flex flex-wrap justify-center items-center gap-6">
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
               What We Do for
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 via-blue-400 to-purple-400">
                  Your Business
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
               Transforming businesses through intelligent AI solutions that drive innovation and growth
            </p>
         </div>
         <div class="relative">
            <div class="flex flex-col lg:flex-row items-center gap-16">
               <div class="lg:w-1/2 space-y-12">
                  <div class="group relative pl-20">
                     <div
                        class="absolute left-0 top-0 w-16 h-16 rounded-full bg-gradient-to-br from-teal-500 to-blue-500 flex items-center justify-center group-hover:scale-125 transition-all duration-500">
                        <i class="fa-solid fa-lightbulb text-2xl text-white"></i>
                     </div>
                     <div class="absolute left-8 top-16 w-0.5 h-20 bg-gradient-to-b from-teal-500/50 to-transparent">
                     </div>
                     <div class="group-hover:translate-x-4 transition-all duration-500">
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-teal-300 transition-colors">
                           Intelligent Automation
                        </h3>
                        <p class="text-gray-300 leading-relaxed mb-6">
                           Automate complex business processes with AI-powered solutions that learn and adapt to your
                           operations, increasing efficiency by up to 80%.
                        </p>
                     </div>
                  </div>
                  <div class="group relative pl-20">
                     <div
                        class="absolute left-0 top-0 w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center group-hover:scale-125 transition-all duration-500">
                        <i class="fa-solid fa-chart-line text-2xl text-white"></i>
                     </div>
                     <div class="absolute left-8 top-16 w-0.5 h-20 bg-gradient-to-b from-blue-500/50 to-transparent">
                     </div>
                     <div class="group-hover:translate-x-4 transition-all duration-500">
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-blue-300 transition-colors">
                           Predictive Analytics
                        </h3>
                        <p class="text-gray-300 leading-relaxed mb-6">
                           Leverage machine learning to predict trends, optimize performance, and make data-driven
                           decisions that give you competitive advantage.
                        </p>
                     </div>
                  </div>
                  <div class="group relative pl-20">
                     <div
                        class="absolute left-0 top-0 w-16 h-16 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center group-hover:scale-125 transition-all duration-500">
                        <i class="fa-solid fa-cogs text-2xl text-white"></i>
                     </div>
                     <div class="group-hover:translate-x-4 transition-all duration-500">
                        <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-purple-300 transition-colors">
                           Custom AI Solutions
                        </h3>
                        <p class="text-gray-300 leading-relaxed mb-6">
                           Tailored <a href="<?php echo get_site_url();?>/blogs/custom-ai-software-development-business/" target="_blank" rel="noopener" class="text-pink-400 font-bold">AI applications</a> designed specifically for your industry and business
                           requirements, delivering measurable ROI and growth.
                        </p>
                     </div>
                  </div>
               </div>
               <div class="lg:w-1/2 relative">
                  <div class="relative w-full rounded-3xl overflow-hidden">
                     <div
                        class="absolute inset-0 bg-gradient-to-br from-teal-500/20 via-blue-500/20 to-purple-500/20 backdrop-blur-xl border border-white/10">
                     </div>
                     <div
                        class="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(0,255,255,0.1)_0%,transparent_70%)] animate-pulse">
                     </div>
                     <div class="relative h-full flex flex-col justify-center items-center p-12">
                        <div
                           class="w-[60px] h-[60px] rounded-full bg-gradient-to-br from-teal-500/30 to-purple-500/30 flex items-center justify-center mb-8 animate-bounce">
                           <i class="fa-solid fa-brain text-4xl text-white"></i>
                        </div>
                        <div class="text-center space-y-6">
                           <h4 class="text-3xl font-bold text-white">AI-Powered Innovation</h4>
                           <p class="text-gray-300 leading-relaxed">
                              Your business needs custom AI solutions that truly work. We create AI platforms, mobile
                              apps, and web solutions that simplify complex tasks, improve customer experiences, and
                              accelerate growth. From AI chatbots and AI agents to enterprise AI software development,
                              our services help you save time, reduce costs, and stay ahead of the competition.
                              Everything we build integrates smoothly with your website, mobile apps, or CRM while
                              giving you data-driven insights to make smarter decisions and grow faster.
                           </p>
                           <!-- <div class="grid grid-cols-2 gap-6 mt-12">
                                 <div class="text-center">
                                    <div class="text-4xl font-bold text-teal-400 mb-2">80%</div>
                                    <div class="text-sm text-gray-300">Efficiency Increase</div>
                                 </div>
                                 <div class="text-center">
                                    <div class="text-4xl font-bold text-blue-400 mb-2">50+</div>
                                    <div class="text-sm text-gray-300">AI Projects</div>
                                 </div>
                                 <div class="text-center">
                                    <div class="text-4xl font-bold text-purple-400 mb-2">24/7</div>
                                    <div class="text-sm text-gray-300">AI Monitoring</div>
                                 </div>
                                 <div class="text-center">
                                    <div class="text-4xl font-bold text-pink-400 mb-2">99%</div>
                                    <div class="text-sm text-gray-300">Accuracy Rate</div>
                                 </div>
                              </div> -->
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- AI Services Section -->
   <section id="services" class="py-10 md:py-20 relative">
      <div class="absolute inset-0 bg-gradient-to-br from-slate-900/80 via-teal-900/40 to-blue-900/60"></div>
      <div class="hidden md:block absolute top-0 left-0 w-96 h-96 bg-teal-500/20 rounded-full blur-3xl animate-pulse">
      </div>
      <div
         class="hidden md:block absolute bottom-0 right-0 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl animate-pulse delay-1000">
      </div>
      <div class="container w-[90%] mx-auto relative z-10">
         <div class="text-center mb-20">
            <div
               class="inline-flex items-center gap-3 px-6 py-3 rounded-full bg-gradient-to-r from-teal-500/20 to-blue-500/20 border border-teal-500/30 mb-8">
               <i class="fa-solid fa-cogs text-teal-400"></i>
               <span class="text-teal-300 font-semibold tracking-wider uppercase">Our Services</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               AI Development Services
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 via-blue-400 to-purple-400">
                  That Fit Your Business Needs
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
               AI development, machine learning, NLP, and automation services designed to optimize workflows, enhance
               customer experiences, and scale business growth.
            </p>
         </div>
         <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="order-2  md:order-none space-y-8 flex flex-col">
               <!-- AI App Development -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/50 via-teal-900/30 to-blue-900/50 rounded-3xl border border-teal-500/30 overflow-hidden hover:border-teal-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-teal-500/20 flex-1 flex flex-col">
                  <div
                     class="absolute inset-0 bg-gradient-to-br from-teal-500/5 to-blue-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                  </div>
                  <div class="relative p-8">
                     <h3 class="text-2xl font-bold text-white mb-6 group-hover:text-teal-300 transition-colors">
                        AI App Development
                     </h3>
                     <p class="text-gray-300 leading-relaxed mb-4 group-hover:text-gray-200 transition-colors">
                        Many businesses struggle to keep their mobile users engaged. As an experienced AI app
                        development company, we build <a href="<?php echo get_site_url();?>/blogs/app-cost-like-blinkit-zepto/" target="_blank" rel="noopener" class="text-pink-400 font-bold">AI-powered mobile apps</a> that personalize user journeys, automate
                        tasks, and boost loyalty. Whether on iOS or Android, your app becomes smarter, engaging
                        customers and driving revenue growth.
                     </p>
                     <a href="<?php echo get_site_url(); ?>/services/mobile-app-development/" target="_blank"
                        rel="noopener noreferrer">
                        <div
                           class="flex items-center text-teal-400 font-bold text-lg group-hover:translate-x-4 transition-transform">
                           <span>Explore Service</span>
                           <i class="fa-solid fa-arrow-right ml-3 group-hover:scale-125 transition-transform"></i>
                        </div>
                     </a>
                  </div>
               </div>

               <!-- AI Web Development -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/50 via-blue-900/30 to-purple-900/50 rounded-3xl border border-blue-500/30 overflow-hidden hover:border-blue-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-blue-500/20 flex-1 flex flex-col">
                  <div
                     class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-purple-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                  </div>
                  <div class="relative p-8">
                     <h3 class="text-2xl font-bold text-white mb-6 group-hover:text-blue-300 transition-colors">
                        AI Web Development
                     </h3>
                     <p class="text-gray-300 leading-relaxed mb-4 group-hover:text-gray-200 transition-colors">
                        Most websites fail to convert visitors into customers. Our <a href="<?php echo get_site_url();?>/blogs/choose-right-ecommerce-platform/" target="_blank" rel="noopener" class="text-pink-400 font-bold">AI web development services</a> deliver
                        personalized experiences, real-time engagement, and automated workflows. This ensures higher
                        conversions, better retention, and long-term business growth.
                     </p>
                     <a href="<?php echo get_site_url(); ?>/services/web-development-services/" target="_blank"
                        rel="noopener noreferrer">
                        <div
                           class="flex items-center text-blue-400 font-bold text-lg group-hover:translate-x-4 transition-transform">
                           <span>Explore Service</span>
                           <i class="fa-solid fa-arrow-right ml-3 group-hover:scale-125 transition-transform"></i>
                        </div>
                     </a>
                  </div>
               </div>

               <!-- Generative AI Development -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/50 via-purple-900/30 to-pink-900/50 rounded-3xl border border-purple-500/30 overflow-hidden hover:border-purple-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-purple-500/20">
                  <div
                     class="absolute inset-0 bg-gradient-to-br from-purple-500/5 to-pink-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                  </div>
                  <div class="relative p-8">
                     <h3 class="text-2xl font-bold text-white mb-6 group-hover:text-purple-300 transition-colors">
                        Generative AI Development
                     </h3>
                     <p class="text-gray-300 leading-relaxed mb-4 group-hover:text-gray-200 transition-colors">
                        Content creation consumes time and resources. Our <a href="<?php echo get_site_url();?>/blogs/ai-software-development-opportunities-challenges/" target="_blank" rel="noopener" class="text-pink-400 font-bold">generative AI solutions</a> produce text, images,
                        and videos tailored to your brand. From marketing automation to eCommerce content creation, your
                        business becomes more consistent and competitive.
                     </p>
                     <a href="<?php echo get_site_url(); ?>/services/generative-ai-development/" target="_blank"
                        rel="noopener noreferrer">
                        <div
                           class="flex items-center text-purple-400 font-bold text-lg group-hover:translate-x-4 transition-transform">
                           <span>Explore Service</span>
                           <i class="fa-solid fa-arrow-right ml-3 group-hover:scale-125 transition-transform"></i>
                        </div>
                     </a>
                  </div>
               </div>

               <!-- Smart AI Assistants & Chatbots -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/50 via-pink-900/30 to-rose-900/50 rounded-3xl border border-pink-500/30 overflow-hidden hover:border-pink-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-pink-500/20">
                  <div
                     class="absolute inset-0 bg-gradient-to-br from-pink-500/5 to-rose-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                  </div>
                  <div class="relative p-8">
                     <h3 class="text-2xl font-bold text-white mb-6 group-hover:text-pink-300 transition-colors">
                        Smart AI Assistants & Chatbots
                     </h3>
                     <p class="text-gray-300 leading-relaxed mb-4 group-hover:text-gray-200 transition-colors">
                        Customers dislike long wait times. Our AI chatbot development services <a href="<?php echo get_site_url();?>/blogs/ai-chatbots-vs-human-support/" target="_blank" rel="noopener" class="text-pink-400 font-bold">provide instant 24/7
                        support</a>, capture leads, and personalize conversations improving customer satisfaction while
                        reducing support costs.
                     </p>
                     <a href="#" target="_blank" rel="noopener noreferrer">
                        <div
                           class="flex items-center text-pink-400 font-bold text-lg group-hover:translate-x-4 transition-transform">
                           <span>Explore Service</span>
                           <i class="fa-solid fa-arrow-right ml-3 group-hover:scale-125 transition-transform"></i>
                        </div>
                     </a>
                  </div>
               </div>
            </div>

            <div
               class="order-1  md:order-none h-[200px] flex items-center justify-center gradient-background rounded-xl md:sticky md:top-36 mt-20">
               <img class="max-w-[240px] animate-bounce"
                  src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/09/ai-robot.webp" alt="AI Robot">
            </div>

            <div class="order-3  md:order-none space-y-8 flex flex-col">

               <!-- AI Agent Development -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/50 via-emerald-900/30 to-teal-900/50 rounded-3xl border border-emerald-500/30 overflow-hidden hover:border-emerald-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-emerald-500/20 h-full">
                  <div
                     class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-teal-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                  </div>
                  <div class="relative p-8">
                     <h3 class="text-2xl font-bold text-white mb-6 group-hover:text-emerald-300 transition-colors">
                        AI Agent Development
                     </h3>
                     <p class="text-gray-300 leading-relaxed mb-4 group-hover:text-gray-200 transition-colors">
                        Repetitive processes slow businesses down. As a trusted <a href="<?php echo get_site_url();?>/blogs/ai-agents-how-they-work-use/" target="_blank" rel="noopener" class="text-pink-400 font-bold">AI agent developer</a>, we build intelligent
                        AI voice agents and automation agents that adapt in real-time, handle routine workflows, and
                        free your team to focus on innovation.
                     </p>
                     <a href="#" target="_blank" rel="noopener noreferrer">
                        <div
                           class="flex items-center text-emerald-400 font-bold text-lg group-hover:translate-x-4 transition-transform">
                           <span>Explore Service</span>
                           <i class="fa-solid fa-arrow-right ml-3 group-hover:scale-125 transition-transform"></i>
                        </div>
                     </a>
                  </div>
               </div>

               <!-- AI Integration Services -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/50 via-amber-900/30 to-orange-900/50 rounded-3xl border border-amber-500/30 overflow-hidden hover:border-amber-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-amber-500/20 h-full">
                  <div
                     class="absolute inset-0 bg-gradient-to-br from-amber-500/5 to-orange-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                  </div>
                  <div class="relative p-8">
                     <h3 class="text-2xl font-bold text-white mb-6 group-hover:text-amber-300 transition-colors">
                        AI Integration Services
                     </h3>
                     <p class="text-gray-300 leading-relaxed mb-4 group-hover:text-gray-200 transition-colors">
                        Switching systems is often complex. Our AI integration services make it seamless by connecting
                        AI into your apps, CRMs, ERPs, and workflows driving efficiency without disrupting operations.
                     </p>
                     <a href="#" target="_blank" rel="noopener noreferrer">
                        <div
                           class="flex items-center text-amber-400 font-bold text-lg group-hover:translate-x-4 transition-transform">
                           <span>Explore Service</span>
                           <i class="fa-solid fa-arrow-right ml-3 group-hover:scale-125 transition-transform"></i>
                        </div>
                     </a>
                  </div>
               </div>

               <!-- AI Product Development -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/50 via-cyan-900/30 to-blue-900/50 rounded-3xl border border-cyan-500/30 overflow-hidden hover:border-cyan-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-cyan-500/20 h-full">
                  <div
                     class="absolute inset-0 bg-gradient-to-br from-cyan-500/5 to-blue-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                  </div>
                  <div class="relative p-8">
                     <h3 class="text-2xl font-bold text-white mb-6 group-hover:text-cyan-300 transition-colors">
                        AI Product Development
                     </h3>
                     <p class="text-gray-300 leading-relaxed mb-4 group-hover:text-gray-200 transition-colors">
                        Turning ideas into reality requires expertise. We specialize in <a href="<?php echo get_site_url();?>/blogs/all-in-one-digital-solutions-equitysoft/" target="_blank" rel="noopener" class="text-pink-400 font-bold">AI product engineering</a>,
                        designing and building products that improve operations, drive innovation, and give your
                        business a competitive edge.
                     </p>
                     <a href="#" target="_blank" rel="noopener noreferrer">
                        <div
                           class="flex items-center text-cyan-400 font-bold text-lg group-hover:translate-x-4 transition-transform">
                           <span>Explore Service</span>
                           <i class="fa-solid fa-arrow-right ml-3 group-hover:scale-125 transition-transform"></i>
                        </div>
                     </a>
                  </div>
               </div>

               <!-- AI Automation Solutions -->
               <div
                  class="group relative bg-gradient-to-br from-slate-800/50 via-indigo-900/30 to-purple-900/50 rounded-3xl border border-indigo-500/30 overflow-hidden hover:border-indigo-400/60 transition-all duration-700 hover:shadow-2xl hover:shadow-indigo-500/20 h-full">
                  <div
                     class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-purple-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
                  </div>
                  <div class="relative p-8">
                     <h3 class="text-2xl font-bold text-white mb-6 group-hover:text-indigo-300 transition-colors">
                        AI Automation Solutions
                     </h3>
                     <p class="text-gray-300 leading-relaxed mb-4 group-hover:text-gray-200 transition-colors">
                        Manual work drains time and increases errors. Our AI automation services streamline processes
                        across departments, reduce costs, and improve accuracy making your business more productive and
                        future-ready.
                     </p>
                     <a href="#" target="_blank" rel="noopener noreferrer">
                        <div
                           class="flex items-center text-indigo-400 font-bold text-lg group-hover:translate-x-4 transition-transform">
                           <span>Explore Service</span>
                           <i class="fa-solid fa-arrow-right ml-3 group-hover:scale-125 transition-transform"></i>
                        </div>
                     </a>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- Why Choose Us Section -->
   <section id="why-us" class="py-10 md:py-20">
      <div class="container w-[90%] mx-auto">
         <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               Why Businesses Rely on Us for
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                  AI Development
               </span>
               Services
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
               Trusted by startups and enterprises, we provide custom AI development services that combine innovation,
               advanced technology, and industry expertise. Our solutions help businesses stay competitive,
               future-ready, and achieve measurable growth.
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
               <p class="text-gray-300">We develop tailored enterprise AI solutions for automation, predictive
                  analytics, and decision-making integrated seamlessly into your existing systems.</p>
            </div>
            <div
               class="bg-transparent hover:bg-blue-600 border border-blue-500/20 p-8 hover:scale-[1.04] lg:hover:scale-[1.06] hover:rounded-xl transition-all duration-500">
               <div class="mb-6">
                  <i
                     class="fa-solid fa-award text-3xl text-blue-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">AI Center of Excellence (CoE)</h3>
               <p class="text-gray-300">Our AI consulting services bring innovation, best practices, and ethical AI
                  standards to every project.</p>
            </div>
            <div
               class="group bg-transparent hover:bg-purple-600 border border-purple-500/20 p-8 hover:rounded-xl hover:scale-[1.04] lg:hover:scale-[1.06] transition-all duration-500">
               <div class="mb-6">
                  <i
                     class="fa-solid fa-chart-line text-3xl text-purple-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">ROI-Focused and Scalable Solutions</h3>
               <p class="text-gray-300">Our AI development company builds scalable solutions that reduce costs, handle
                  high-volume data, and grow with your business.</p>
            </div>
            <div
               class="group bg-transparent hover:bg-pink-600 border border-pink-500/20 p-8 hover:rounded-xl hover:scale-[1.04] lg:hover:scale-[1.06] transition-all duration-500">
               <div class="mb-4">
                  <i
                     class="fa-solid fa-microchip text-3xl text-pink-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Advanced AI Technologies</h3>
               <p class="text-gray-300">We use machine learning, NLP, computer vision, predictive analytics, and
                  conversational AI to build intelligent solutions that continuously learn and improve.</p>
            </div>
            <div
               class="group bg-transparent hover:bg-blue-600 to-teal-500/10 border border-emerald-500/20 p-8 hover:rounded-xl hover:scale-[1.04] lg:hover:scale-[1.06] transition-all duration-500">
               <div class="mb-4">
                  <i
                     class="fa-solid fa-shield-halved text-3xl text-emerald-400 group-hover:text-white transition-all duration-500"></i>
               </div>
               <h3 class="text-xl font-semibold text-white mb-4">Security and Compliance First</h3>
               <p class="text-gray-300">Every project follows strict data security and compliance standards (GDPR,
                  HIPAA) so you can adopt AI with confidence.</p>
            </div>
         </div>
      </div>
   </section>
   <!-- Success Partners Marquee -->
   <section id="partners" class="py-12 sm:py-20 px-4 bg-black/30">
      <div class="container mx-auto">
           <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               Powerful AI Models Tailored for
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                  Business Growth
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-4">
               We build AI models that solve real business challenges, boost efficiency, and unlock new growth opportunities
            </p>
         </div>
         <div
            class="relative overflow-hidden rounded-3xl">
            <div
               class="absolute inset-0 animate-pulse">
            </div>
            <div class="relative flex flex-col md:flex-row gap-8">
               <!-- <div class="flex flex-col justify-center gap-8">
            <div class="space-y-2">
              <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase block">Partners</span>
              <h2 class="text-3xl font-bold text-white">
                Success Partners
              </h2>
              <p class="text-gray-400">
                Trusted by leading global companies
              </p>
            </div>
          </div> -->

               <!-- <link crossorigin rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" /> -->
               <style>
                  /* Outer swiper container */
                  .swiper.marquee-swiper {
                     mask-image: linear-gradient(to right,
                           transparent 0%,
                           white 10%,
                           white 90%,
                           transparent 100%);
                  }

                  .swiper-wrapper.marquee-swiper {
                     transition-timing-function: linear;
                     align-items: center;
                  }

                  /* Individual slides */
                  .swiper-slide.marquee-swiper {
                     /* width: 12rem; */
                     display: flex;
                     align-items: center;
                     justify-content: center;
                  }
               </style>
               <!-- Swiper Container for Partner Logos -->
               <div class="swiper marquee-swiper w-full">
                  <div class="swiper-wrapper">
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-teal-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-teal-500/0 to-blue-500/0 group-hover:from-teal-500/10 group-hover:to-blue-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <!-- Add fetchpriority="high" to first visible logo for LCP -->
                           <img loading="eager" fetchpriority="high"
                              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Albert.png" alt="Albert"
                              class="object-cover rounded-sm" />
                        </div>
                     </div>
                      <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-teal-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-teal-500/0 to-blue-500/0 group-hover:from-teal-500/10 group-hover:to-blue-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <!-- Add fetchpriority="high" to first visible logo for LCP -->
                           <img loading="eager" fetchpriority="high"
                              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Alpaca.png" alt="Alpaca"
                              class="object-cover rounded-sm" />
                        </div>
                     </div>
                      <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-blue-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-blue-500/0 to-purple-500/0 group-hover:from-blue-500/10 group-hover:to-purple-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy"
                              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Bert.png"
                              alt="Bert" class="rounded-sm" />
                        </div>
                     </div>
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-blue-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-blue-500/0 to-purple-500/0 group-hover:from-blue-500/10 group-hover:to-purple-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy"
                              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Bloom.png"
                              alt="Bloom" class="rounded-sm" />
                        </div>
                     </div>
                     
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-teal-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Chat-Gpt.png"
                              alt="Chat-Gpt" class="rounded-sm" />
                        </div>
                     </div>

                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-teal-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-teal-500/0 to-blue-500/0 group-hover:from-teal-500/10 group-hover:to-blue-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy"
                              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Claude.png"
                              alt="Claude" class="rounded-sm" />
                        </div>
                     </div>
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-blue-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-blue-500/0 to-purple-500/0 group-hover:from-blue-500/10 group-hover:to-purple-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy"
                              src="<?php  echo get_site_url(); ?>/wp-content/uploads/2025/10/Gemini.png"
                              alt="Gemini" class="rounded-sm" />
                        </div>
                     </div>
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-gray-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-gray-500/0 to-gray-500/0 group-hover:from-gray-500/10 group-hover:to-gray-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy"
                              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Gemma.png"
                              alt="Gemma" class="rounded-sm" />
                        </div>
                     </div>
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-yellow-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Midjourney.png"
                              alt="Midjourney" class="rounded-sm" />
                        </div>
                     </div>
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-yellow-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy"
                              src="<?php  echo get_site_url(); ?>/wp-content/uploads/2025/10/Mistral.png" alt="Mistral"
                              class="rounded-sm" />
                        </div>
                     </div>
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-yellow-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Orca.png"
                              alt="Orca" class="rounded-sm" />
                        </div>
                     </div>
                      <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-yellow-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Palm-3.png"
                              alt="Palm-3" class="rounded-sm" />
                        </div>
                     </div>
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-yellow-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Phi-3.png"
                              alt="Phi-3" class="rounded-sm" />
                        </div>
                     </div>
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-yellow-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy"
                              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Sora.png" alt="Sora"
                              class="rounded-sm" />
                        </div>
                     </div>
                      <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-yellow-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy"
                              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/StableDiffusion.png" alt="StableDiffusion"
                              class="rounded-sm" />
                        </div>
                     </div>
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-yellow-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy"
                              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/T5.png" alt="T5"
                              class="rounded-sm" />
                        </div>
                     </div>
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-yellow-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy"
                              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Turing-NLG.png" alt="Turing-NLG.png"
                              class="rounded-sm" />
                        </div>
                     </div>
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-yellow-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy"
                              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Whisper.png" alt="Whisper"
                              class="rounded-sm" />
                        </div>
                     </div>
                     <div class="swiper-slide marquee-swiper">
                        <div
                           class="group relative object-cover min-w-[100px] p-2 hover:border-yellow-500/30 transition-all duration-300">
                           <div
                              class="absolute inset-0 bg-gradient-to-br from-yellow-500/0 to-yellow-500/0 group-hover:from-yellow-500/10 group-hover:to-yellow-500/10 transition-all duration-500 rounded-xl">
                           </div>
                           <img loading="lazy"
                              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/XLM.png" alt="XLM"
                              class="rounded-sm" />
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- Industry-Specific AI Section -->
   <section id="industry-ai" class="py-10 md:py-20 px-4 relative">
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
                  We build AI solutions designed around your industry needs whether in healthcare, retail, finance, or
                  logistics so you can streamline operations, understand your customers better, and grow faster.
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
                           Healthcare AI</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        <a href="<?php echo get_site_url();?>/blogs/ai-in-healthcare-use-cases-examples/" target="_blank" rel="noopener" class="text-pink-400 font-bold">Predict health risks, automate records</a>, and improve patient care.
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
                           Retail AI</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        <a href="<?php echo get_site_url();?>/portfolio/returnease-hassle-free-transparent-and-efficient-product-returns/" target="_blank" rel="noopener" class="text-pink-400 font-bold">Manage inventory</a>, personalize shopping, and boost sales.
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
                           eCommerce AI</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Power product recommendations, <a href="<?php echo get_site_url();?>/blogs/ai-transforming-ecommerce/" target="_blank" rel="noopener" class="text-pink-400 font-bold">chatbots, and automated</a> order management.
                     </div>
                  </div>
               </div>

               <!-- Manufacturing AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-indigo-900/20 to-purple-900/40 rounded-2xl border border-indigo-500/30 hover:border-indigo-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-industry text-2xl text-indigo-400"></i>
                        <h3 class="text-lg font-bold text-white">Manufacturing AI</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Predict machine failures, ensure quality, and optimize supply chains.
                     </div>
                  </div>
               </div>

               <!-- Automotive AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-blue-900/20 to-cyan-900/40 rounded-2xl border border-blue-500/30 hover:border-blue-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-car text-2xl text-blue-400"></i>
                        <h3 class="text-lg font-bold text-white">Automotive AI</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Detect issues early, automate maintenance, and engage customers.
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
                        Spot fraud, automate loans, and provide financial insights.
                     </div>
                  </div>
               </div>

               <!-- Banking AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-teal-900/20 to-cyan-900/40 rounded-2xl border border-teal-500/30 hover:border-teal-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-building-columns text-2xl text-teal-400"></i>
                        <h3 class="text-lg font-bold text-white">Banking AI</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI chatbots provide instant help to customers, while automated processes speed up loans.
                        Analytics help you make smarter banking decisions.
                     </div>
                  </div>
               </div>

               <!-- Insurance AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-pink-900/20 to-red-900/40 rounded-2xl border border-pink-500/30 hover:border-pink-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-shield-heart text-2xl text-pink-400"></i>
                        <h3 class="text-lg font-bold text-white">Insurance AI</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Speed up claims, personalize policies, and improve client support.
                     </div>
                  </div>
               </div>

               <!-- Lending AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-yellow-900/20 to-orange-900/40 rounded-2xl border border-yellow-500/30 hover:border-yellow-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-file-signature text-2xl text-yellow-400"></i>
                        <h3 class="text-lg font-bold text-white">Lending AI</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI checks loan eligibility, verifies documents, and predicts defaults.
                        This helps you make faster and safer lending decisions.
                     </div>
                  </div>
               </div>

               <!-- Payment AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-purple-900/20 to-fuchsia-900/40 rounded-2xl border border-purple-500/30 hover:border-purple-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-credit-card text-2xl text-purple-400"></i>
                        <h3 class="text-lg font-bold text-white">Payment AI</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        AI detects fraud and analyzes transactions to keep payments safe.
                        It also recommends the best payment options for your customers.
                     </div>
                  </div>
               </div>

               <!-- Energy AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-green-900/20 to-lime-900/40 rounded-2xl border border-lime-500/30 hover:border-lime-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-bolt text-2xl text-lime-400"></i>
                        <h3 class="text-lg font-bold text-white">Energy AI</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Manage smart grids, predict failures, and reduce energy costs.
                     </div>
                  </div>
               </div>

               <!-- Logistics AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-orange-900/20 to-amber-900/40 rounded-2xl border border-orange-500/30 hover:border-orange-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-truck-fast text-2xl text-orange-400"></i>
                        <h3 class="text-lg font-bold text-white">Logistics & Transportation AI</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Optimize routes, predict demand, and cut costs.
                     </div>
                  </div>
               </div>

               <!-- Restaurant AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-rose-900/20 to-pink-900/40 rounded-2xl border border-rose-500/30 hover:border-rose-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-utensils text-2xl text-rose-400"></i>
                        <h3 class="text-lg font-bold text-white">Restaurant & Real Estate AI</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Personalize menus, create virtual tours, and streamline reservations.
                     </div>
                  </div>
               </div>

               <!-- OTT AI -->
               <div
                  class="relative group bg-gradient-to-br from-slate-800/60 via-violet-900/20 to-purple-900/40 rounded-2xl border border-violet-500/30 hover:border-violet-400/60 transition-all duration-500">
                  <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
                     <div class="flex items-center gap-2">
                        <i class="fa-solid fa-tv text-2xl text-violet-400"></i>
                        <h3 class="text-lg font-bold text-white">OTT AI</h3>
                     </div>
                     <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                  </button>
                  <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
                     <div class="p-6 pt-0 text-gray-300">
                        Deliver personalized content recommendations and boost subscriptions.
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
               From idea to execution, we help you harness AI to innovate faster, cut costs, and unlock new growth
               opportunities.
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
            <!-- <div class="swiper-pagination"></div> -->
         </div>

      </div>
   </section>

    <section id="ai-integration-challenges" class="py-20 px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div id="feature-card" class="backdrop-blur-xl rounded-2xl shadow-2xl overflow-hidden transition-all duration-300 hover:shadow-3xl hover:border-teal-400/50">
                <div class="grid lg:grid-cols-2 gap-0">
                    <!-- Left Column - Copy Area -->
                    <div id="copy-section" class="p-12 lg:p-16 lg:pr-8 bg-slate-800">
                        <!-- Headline -->
                        <h2 id="main-headline" class="text-4xl lg:text-5xl font-bold mb-6 text-white leading-tight">
                            AI That Fits Your Business
                        </h2>
                        
                        <!-- Intro Paragraph -->
                        <p id="intro-text" class="text-lg mb-6 leading-relaxed max-w-lg text-gray-300">
                           Equitysoft Technologies built AI solutions around our business goals and workflows. The integration was seamless, and the results were real.
                        </p>
                        
                        <!-- Feature Blocks -->
                        <div id="features-grid" class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                            <!-- Feature 1 -->
                            <div id="feature-1" class="text-center group cursor-pointer transition-all duration-300 hover:transform hover:-translate-y-2">
                                <div class="w-16 h-16 bg-teal-500/10 border border-teal-500/20 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-teal-500/20 transition-colors duration-300">
                                    <i class="fa-solid fa-gear text-2xl text-teal-400"></i>
                                </div>
                                <h3 class="font-semibold text-lg mb-3 text-gray-300">Smooth integration</h3>
                                <p class="text-sm leading-relaxed text-gray-300 ">AI models were tailored to fit into our existing tech stack without extra complexity.</p>
                            </div>
                            
                            <!-- Feature 2 -->
                            <div id="feature-2" class="text-center group cursor-pointer transition-all duration-300 hover:transform hover:-translate-y-2">
                                <div class="w-16 h-16 bg-blue-500/10 border border-blue-500/20 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-500/20 transition-colors duration-300">
                                    <i class="fa-solid fa-database text-2xl text-blue-400"></i>
                                </div>
                                <h3 class="font-semibold text-lg mb-3 text-gray-300 ">Real-time decision-making</h3>
                                <p class="text-sm leading-relaxed text-gray-300 ">custom workflows powered by live data pipelines gave us faster, more accurate insights.</p>
                            </div>
                            
                            <!-- Feature 3 -->
                            <div id="feature-3" class="text-center group cursor-pointer transition-all duration-300 hover:transform hover:-translate-y-2">
                                <div class="w-16 h-16 bg-purple-500/10 border border-purple-500/20 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-500/20 transition-colors duration-300">
                                    <i class="fa-solid fa-triangle-exclamation text-2xl text-purple-400"></i>
                                </div>
                                <h3 class="font-semibold text-lg mb-3 text-gray-300 ">Trust and transparency</h3>
                                <p class="text-sm leading-relaxed text-gray-300 ">governance, security, and compliance were built into every layer, which gave us confidence.</p>
                            </div>
                        </div>
                        
                        <!-- CTA Button -->
                        <div id="cta-section" class="text-left">
                            <a class="w-full sm:w-fit" href="https://equitysofttechnologiespvtltd.zohobookings.in/portal-embed#/pm">
                              <button class="group relative px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden">
                                 <span class="relative flex items-center gap-2">
                                     Kickstart Your AI Develpoment journey 
                                    <svg class="svg-inline--fa fa-arrow-right group-hover:translate-x-1 transition-transform" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-right" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"></path></svg><!-- <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i> Font Awesome fontawesome.com -->
                                 </span>
                              </button>
                           </a>
                        </div>
                        <!-- <iframe width='100%' height='750px' src='https://equitysofttechnologiespvtltd.zohobookings.in/portal-embed#/pm' frameborder='0' allowfullscreen='' > </iframe> -->
                    </div>
                    
                    <!-- Right Column - Hero Image -->
                    <div id="image-section" class="relative">
                        <div class="h-full min-h-[500px] lg:min-h-[700px] relative overflow-hidden lg:rounded-r-2xl">
                            <img class="w-full h-full object-cover" src="<?php echo get_site_url();?>/wp-content/uploads/2025/10/ai-for-business.png" alt="professional business person interacting with holographic AI data visualization, futuristic 3D charts and graphs floating in air, modern office setting, high-tech atmosphere, blue and white color scheme">
                            <div class="absolute inset-0 bg-gradient-to-r from-slate-900/20 to-transparent lg:hidden"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
   <!-- AI Development Roadmap Section -->
   <section id="development-roadmap" class="py-10 md:py-20 relative">
      <div class="absolute inset-0 bg-gradient-to-r from-teal-700/20 via-cyan-700/30 to-blue-700/20"></div>
      <div class="hidden md:block absolute top-0 left-1/3 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl animate-pulse">
      </div>

      <div class="container w-[90%] max-w-5xl mx-auto z-[10] relative">
         <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               Our
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                  Agile AI Development
               </span>
               Roadmap
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
               A step-by-step AI development process designed to uncover opportunities, prepare data, build prototypes,
               and deliver scalable AI solutions aligned with your business goals.
            </p>
         </div>

         <div class="space-y-10">
            <div class="flex gap-4 group">
               <div class="hidden sm:block text-8xl relative overflow-hidden font-bold text-white p-8 border-r">
                  <p class="translate-x-20 group-hover:translate-x-0 transition-all duration-500 text-blue-400">
                     1
                  </p>
               </div>
               <div class="space-y-4">
                  <div class="flex gap-2">
                     <div class="block sm:hidden text-4xl pr-4 relative overflow-hidden font-bold text-white border-r">
                        <p class="translate-x-20 group-hover:translate-x-0 transition-all duration-500 text-blue-400">
                           1
                        </p>
                     </div>
                     <h3 class="text-xl md:text-2xl text-white group-hover:text-blue-400 transition-all duration-500">
                        Discovery & Insight Gathering
                     </h3>
                  </div>
                  <p class="text-gray-300">We start by understanding your business deeply, running workshops, and
                     analyzing your systems and
                     data to identify the best AI opportunities. You’ll get a clear roadmap tailored to your
                     goals.
                  </p>
               </div>
            </div>

            <div class="flex gap-4 group">
               <div class="hidden sm:block text-8xl relative overflow-hidden font-bold text-white p-8 border-r">
                  <p class="translate-x-20 group-hover:translate-x-0 transition-all duration-500 text-pink-400">
                     2
                  </p>
               </div>
               <div class="space-y-4">
                  <div class="flex gap-2">
                     <div class="block sm:hidden text-4xl pr-4 relative overflow-hidden font-bold text-white border-r">
                        <p class="translate-x-20 group-hover:translate-x-0 transition-all duration-500 text-pink-400">
                           2
                        </p>
                     </div>
                     <h3 class="text-xl md:text-2xl text-white group-hover:text-pink-400 transition-all duration-500">
                        Data Acquisition & Preparation
                     </h3>
                  </div>
                  <p class="text-gray-300">We gather and clean your data from internal and external sources using
                     tools
                     like Pandas, SpaCy, and OpenCV to ensure your AI performs at its best.</p>
               </div>
            </div>

            <div class="flex gap-4 group">
               <div class="hidden sm:block text-8xl relative overflow-hidden font-bold text-white p-8 border-r">
                  <p class="translate-x-20 group-hover:translate-x-0 transition-all duration-500 text-yellow-400">
                     3
                  </p>
               </div>
               <div class="space-y-4">
                  <div class="flex gap-2">
                     <div class="block sm:hidden text-4xl pr-4 relative overflow-hidden font-bold text-white border-r">
                        <p class="translate-x-20 group-hover:translate-x-0 transition-all duration-500 text-yellow-400">
                           3
                        </p>
                     </div>
                     <h3 class="text-xl md:text-2xl text-white group-hover:text-yellow-400 transition-all duration-500">
                        Model Development & Experimentation
                     </h3>
                  </div>

                  <p class="text-gray-300">We build AI models using supervised, unsupervised, or deep learning
                     approaches, creating solutions that directly address your business challenges.</p>
               </div>
            </div>

            <div class="flex gap-4 group">
               <div class="hidden sm:block text-8xl relative overflow-hidden font-bold text-white p-8 border-r">
                  <p class="translate-x-20 group-hover:translate-x-0 transition-all duration-500 text-teal-400">
                     4
                  </p>
               </div>
               <div class="space-y-4">
                  <div class="flex gap-2">
                     <div class="block sm:hidden text-4xl pr-4 relative overflow-hidden font-bold text-white border-r">
                        <p class="translate-x-20 group-hover:translate-x-0 transition-all duration-500 text-teal-400">
                           4
                        </p>
                     </div>
                     <h3 class="text-xl md:text-2xl text-white group-hover:text-teal-400 transition-all duration-500">
                        Training & Model Optimization
                     </h3>
                  </div>
                  <p class="text-gray-300">Your models are trained on real business data and fine-tuned for
                     accuracy,
                     robustness, and real-world performance using techniques like cross-validation and transfer
                     learning.</p>
               </div>
            </div>

            <div class="flex gap-4 group">
               <div class="hidden sm:block text-8xl relative overflow-hidden font-bold text-white p-8 border-r">
                  <p class="translate-x-20 group-hover:translate-x-0 transition-all duration-500 text-slate-400">
                     5
                  </p>
               </div>
               <div class="space-y-4">
                  <div class="flex gap-2">
                     <div class="block sm:hidden text-4xl pr-4 relative overflow-hidden font-bold text-white border-r">
                        <p class="translate-x-20 group-hover:translate-x-0 transition-all duration-500 text-slate-400">
                           5
                        </p>
                     </div>
                     <h3 class="text-xl md:text-2xl text-white group-hover:text-slate-400 transition-all duration-500">
                        Deployment & Integration
                     </h3>
                  </div>
                  <p class="text-gray-300">We make your AI live by integrating it via APIs or event systems and

                     deploying on platforms like AWS SageMaker, Azure ML, or GCP Vertex AI, ensuring seamless
                     operation
                     from day one.</p>
               </div>
            </div>

            <div class="flex gap-4 group">
               <div class="hidden sm:block text-8xl relative overflow-hidden font-bold text-white p-8 border-r">
                  <p class="translate-x-20 group-hover:translate-x-0 transition-all duration-500 text-purple-400">
                     6
                  </p>
               </div>
               <div class="space-y-4">
                  <div class="flex gap-2">
                     <div class="block sm:hidden text-4xl pr-4 relative overflow-hidden font-bold text-white border-r">
                        <p class="translate-x-20 group-hover:translate-x-0 transition-all duration-500 text-purple-400">
                           6
                        </p>
                     </div>
                     <h3 class="text-xl md:text-2xl text-white group-hover:text-purple-400 transition-all duration-500">
                        Monitoring, Support & Continuous Improvement
                     </h3>
                  </div>
                  <p class="text-gray-300">We continuously track and improve your AI with tools like MLflow,
                     Prometheus,
                     and Grafana, automatically retraining models so your AI evolves with your business.</p>
               </div>
            </div>
         </div>
      </div>
   </section>


   <!-- CTA Section -->
   <section class="pb-10 md:pb-20">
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
                  Let's discuss how our AI development services can drive innovation and growth for your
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

   <!-- Tech Stack Section -->
   <section class="container w-[90%] mx-auto pb-10 md:pb-20">
      <div class="text-center mb-10">
         <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
            Our High Performance
            <br>
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
               TechStack
            </span>
         </h2>
         <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
            We use the right mix of AI frameworks, cloud platforms, and modern tools to build solutions that are fast,
            secure, and grow with your business.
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
                              <button id="cta-btn-1" aria-label="AI Skincare" class="absolute top-6 right-6 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200">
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
                              <button aria-label="AI Storytelling" class="self-start px-4 py-2 border border-blue-500/50 text-blue-400 text-sm font-medium rounded-lg hover:bg-blue-500 hover:text-white hover:border-blue-500 transition-all duration-200">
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
                              <button id="cta-btn-2" aria-label="AI Storytelling" class="absolute top-6 left-6 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200">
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
   <section id="faq" class="py-10 md:py-20 px-4 bg-black/30">
      <div class="container mx-auto">

         <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
               Frequently Asked
               <br>
               <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">
                  Questions
               </span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
               Everything you need to know about our AI development process, solutions, and how we can support your
               business goals.
            </p>
         </div>

         <div class="max-w-3xl mx-auto space-y-6">
            <div
               class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
               <button onclick="toggleFaq(this)" class="w-full">
                  <div class="p-6">
                     <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                           What is the cost to develop an AI application with Equitysoft Technologies?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           The cost of developing an AI application depends on several factors, including the complexity of your project, the type of AI models required, and the level of integration with your existing systems. At Equitysoft Technologies, we provide a customized cost estimate after understanding your business needs and goals, ensuring full transparency and value-driven solutions.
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
                           How long does it take to build an AI-based product?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Development timelines vary based on scope and complexity. At Equitysoft Technologies, most AI projects take 3 to 9 months, from concept to deployment. Simpler AI models may take less time, while enterprise-level AI systems require longer development and testing.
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
                           When should a business invest in custom AI development services?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Businesses should consider investing in custom AI solutions when they need:
                        </p>
                         <ul class="list-disc pl-6 text-gray-300 mb-4 space-y-2 pt-2">
                              <li>Automation of repetitive tasks</li>
                              <li>Predictive insights for decision-making</li>
                              <li>Improved customer experiences</li>
                        </ul>
                        <p>
                           Scalable systems that adapt to unique workflows Equitysoft helps you identify the right stage for AI adoption to maximize ROI.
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
                           How do I hire the best artificial intelligence software development company?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           When choosing an AI partner, look for:
                        </p>
                        <ul class="list-disc pl-6 text-gray-300 mb-4 space-y-2 pt-2">
                              <li>Proven expertise in AI and ML development</li>
                              <li>Industry-specific case studies</li>
                              <li>A strong technical team and transparent process</li>
                        </ul>
                        <p>
                           At Equitysoft Technologies, we bring all three delivering AI solutions that are reliable, secure, and business-driven.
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
                           How do you ensure the security and integrity of AI projects throughout the development process?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           We follow strict data security protocols, end-to-end encryption, and compliance standards (such as GDPR & PCI DSS). Every AI project at Equitysoft undergoes rigorous testing to ensure data protection, system reliability, and ethical AI practices.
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
                           Can AI integrate with my existing systems?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Yes. Our AI integration services connect AI to CRMs, ERPs, and business apps seamlessly.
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
                           What is the role of the RAG framework in AI projects?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Retrieval-Augmented Generation (RAG) ensures context-aware, accurate responses for better
                           decision-making and customer support.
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
                           What support do you provide after AI deployment?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           We provide AI maintenance, automated retraining, and monitoring tools to ensure continuous
                           business value.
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
                           Is it possible to integrate AI into my existing systems?
                        </h3>
                        <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                     </div>
                     <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                        <p>
                           Yes! Equitysoft specializes in AI integration with existing tools, CRMs, ERPs, and cloud-based systems. Our team ensures a seamless transition without disrupting your current workflows.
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
         // pagination: {
         //    el: ".swiper-pagination",
         //    clickable: true,
         // },
      });
   });
</script>

<?php
get_footer();