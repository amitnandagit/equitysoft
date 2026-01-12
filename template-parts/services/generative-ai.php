<?php
/**
 * Template Name: Generative AI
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
        alt="futuristic AI neural network visualization with flowing data streams, holographic interfaces, dark blue and purple gradient background"  fetchpriority="high">
      <div class="absolute inset-0 bg-gradient-to-br from-slate-900/80 via-teal-900/70 to-blue-900/80"></div>
    </div>
    <div class="container w-[90%] mx-auto relative z-10 text-center">
      <div class="max-w-5xl mx-auto space-y-8">
        <div
          class="inline-flex items-center gap-3 px-6 py-3 rounded-full bg-teal-500/20 border border-teal-500/30 backdrop-blur-xl mb-8">
          <i class="fa-solid fa-wand-sparkles text-teal-400"></i>
          <span class="text-teal-300 font-semibold">Generative AI Development Service</span>
        </div>
        <h1 class="text-5xl lg:text-6xl xl:text-7xl font-black leading-tight">
          <span class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300">
            Generative AI
          </span>
          <br>
          <span class="text-white">Development Service</span>
        </h1>
        <p class="text-xl text-gray-300 leading-relaxed max-w-2xl mx-auto">
          Elevate your business with Generative AI solutions that drive speed, scale, and smarter growth.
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
          We create generative AI solutions that write, design, and automate to help your business work faster,
          think smarter, and create more with less effort.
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
                    Your business needs AI solutions that really work. We create Generative AI tools that
                    handle repetitive tasks, write content quickly, and speed up your daily work. From
                    smart chatbots to AI agents, our solutions give customers a better experience, save
                    costs, and grow with your business. They connect easily with your website, app, or CRM
                    and also provide useful insights so you can make better decisions and grow faster.
                  </p>
                </div>
              </div>

              <!-- Right Image -->
              <div class="lg:w-1/2 relative h-64 lg:h-auto lg:w-1/2 w-full">
                <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/167076.jpg" alt="what we do"
                  class="absolute inset-0 w-full h-full object-cover rounded" />
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
  <!-- Generative AI Development Services Section -->
  <section id="generative-services" class="py-10 md:py-20 relative">
    <div class="absolute inset-0 bg-gradient-to-r from-teal-900/20 via-blue-900/30 to-purple-900/20"></div>
    <div class="container w-[90%] mx-auto relative z-10">
      <div class="text-center mb-16">
        <h2 class="text-3xl md:text-4xl font-black text-white mb-6">
          Generative AI Development Services<br>
          <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">
            We Offer
          </span>
        </h2>
        <p class="text-lg text-gray-300 max-w-3xl mx-auto leading-relaxed">
          We provide customized generative AI solutions that help automate content creation, streamline workflows,
          and enhance business productivity through intelligent innovation.
        </p>
      </div>

      <div class="flex flex-col md:flex-row gap-8 min-h-[500px]">
        <!-- Left Navigation (Hidden on mobile) -->
        <div class="hidden md:block w-1/3 p-5 sticky top-20 self-start max-h-[80vh] overflow-y-auto">
          <div class="space-y-3" id="generative-service-nav">
            <div
              class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-teal-500/20 to-blue-500/10 border border-teal-500/30 transition-all duration-300 cursor-pointer"
              data-service="model-dev">
              Generative AI Model Development
            </div>
            <div
              class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-blue-500/20 to-purple-500/10 border border-blue-500/30 transition-all duration-300 cursor-pointer"
              data-service="replication">
              Generative AI Model Replication
            </div>
            <div
              class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-purple-500/20 to-pink-500/10 border border-purple-500/30 transition-all duration-300 cursor-pointer"
              data-service="integration">
              Model Integration & Deployment
            </div>
            <div
              class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-green-500/20 to-blue-500/10 border border-green-500/30 transition-all duration-300 cursor-pointer"
              data-service="finetune">
              AI Model Fine-Tuning
            </div>
            <div
              class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-yellow-500/20 to-pink-500/10 border border-yellow-500/30 transition-all duration-300 cursor-pointer"
              data-service="architect">
              AI Model Architecting
            </div>
            <div
              class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-cyan-500/20 to-blue-500/10 border border-cyan-500/30 transition-all duration-300 cursor-pointer"
              data-service="custom">
              Custom Generative AI Solutions
            </div>
            <div
              class="service-nav-item px-4 py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-indigo-500/20 to-slate-500/10 border border-indigo-500/30 transition-all duration-300 cursor-pointer"
              data-service="maintenance">
              AI Upgrade & Maintenance
            </div>
          </div>
        </div>

        <!-- Right Content -->
        <div class="w-full md:w-2/3" id="generative-service-details-container">
          <div id="generative-service-details" class="space-y-8">
            <!-- Model Development -->
            <div
              class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-teal-500/20 transition-all duration-300"
              id="model-dev">
              <h3 class="text-2xl font-bold text-white mb-4">Generative AI Model Development</h3>
              <p class="text-gray-300 leading-relaxed mb-6">
                We build custom generative AI models tailored to your business. From creating text, images, videos, or
                audio automatically, our solutions save time, reduce manual work, and deliver personalized experiences
                for your customers.
              </p>
              <img class="w-full rounded-xl mt-4"
                src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/gen-ai-model-development.png"
                alt="Generative AI Model Development">
            </div>

            <!-- Model Replication -->
            <div
              class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-blue-500/20 transition-all duration-300"
              id="replication">
              <h3 class="text-2xl font-bold text-white mb-4">Generative AI Model Replication</h3>
              <p class="text-gray-300 leading-relaxed mb-6">
                We replicate and customize successful AI models for your industry or use case. This gives you access to
                advanced AI technology faster, at lower cost, and fully aligned with your business objectives.
              </p>
              <img class="w-full rounded-xl mt-4"
                src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/gen-ai-model-replication.png"
                alt="Generative AI Model Replication">
            </div>

            <!-- Integration & Deployment -->
            <div
              class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-purple-500/20 transition-all duration-300"
              id="integration">
              <h3 class="text-2xl font-bold text-white mb-4">Model Integration & Deployment</h3>
              <p class="text-gray-300 leading-relaxed mb-6">
                We integrate your AI models seamlessly into your apps, websites, or digital products. With real-time
                performance, scalability, and security, your business can leverage AI-driven automation and insights
                instantly.
              </p>
              <img class="w-full rounded-xl mt-4"
                src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/model-integration-and-deployment.png"
                alt="Model Integration & Deployment">
            </div>

            <!-- Fine-Tuning -->
            <div
              class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-green-500/20 transition-all duration-300"
              id="finetune">
              <h3 class="text-2xl font-bold text-white mb-4">AI Model Fine-Tuning</h3>
              <p class="text-gray-300 leading-relaxed mb-6">
                We fine-tune pre-trained AI models using your company’s data. This ensures smarter, more relevant
                outputs that understand your business, whether for customer service, content generation, or data
                analysis.
              </p>
              <img class="w-full rounded-xl mt-4"
                src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/gen-ai-model-replication.png"
                alt="AI Model Fine-Tuning">
            </div>

            <!-- Architecting -->
            <div
              class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-yellow-500/20 transition-all duration-300"
              id="architect">
              <h3 class="text-2xl font-bold text-white mb-4">AI Model Architecting</h3>
              <p class="text-gray-300 leading-relaxed mb-6">
                We design a robust AI infrastructure tailored to your current and future needs. From technology stack
                selection to secure cloud pipelines, your AI system stays scalable, optimized, and easy to maintain.
              </p>
              <img class="w-full rounded-xl mt-4"
                src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/ai-model-architechting.png"
                alt="AI Model Architecting">
            </div>

            <!-- Custom Solutions -->
            <div
              class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-cyan-500/20 transition-all duration-300"
              id="custom">
              <h3 class="text-2xl font-bold text-white mb-4">Custom Generative AI Solutions</h3>
              <p class="text-gray-300 leading-relaxed mb-6">
                We develop fully customized AI solutions for unique business challenges. Whether it’s a branded AI
                assistant, data synthesis engine, or automated design tool, our solutions drive efficiency and
                measurable business impact.
              </p>
              <img class="w-full rounded-xl mt-4"
                src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/custom-generative-ai-solution.png"
                alt="Custom Generative AI Solutions">
            </div>

            <!-- Maintenance -->
            <div
              class="ring-2 ring-transparent service-detail bg-slate-800/30 backdrop-blur-sm rounded-2xl p-8 border border-indigo-500/20 transition-all duration-300"
              id="maintenance">
              <h3 class="text-2xl font-bold text-white mb-4">AI Upgrade & Maintenance</h3>
              <p class="text-gray-300 leading-relaxed mb-6">
                AI evolves with your business. We continuously update, retrain, and optimize your models to keep them
                accurate, relevant, and competitive, so you can focus on growth without technical worry.
              </p>
              <img class="w-full rounded-xl mt-4"
                src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/ai-upgrade-and-maintaince.png"
                alt="AI Upgrade & Maintenance">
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

  <!-- AI Solutions Section -->
  <section id="ai-solutions" class="py-10 md:py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-teal-900/30 via-blue-900/40 to-purple-900/30"></div>
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>

    <div class="container w-[90%] mx-auto relative z-10">
      <!-- Header -->
      <div class="text-center mb-16">
        <h2 class="text-3xl md:text-4xl font-black text-white mb-6">
          AI Solutions That Drive
          <br>
          <span class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 to-blue-400">
            Innovation and Growth
          </span>
        </h2>
        <p class="text-lg text-gray-300 max-w-4xl mx-auto leading-relaxed">
          As a trusted generative AI development partner, we help businesses harness the power of advanced AI
          models to create intelligent solutions that drive innovation, automation, and personalized
          experiences. These AI models enable smarter business tools, improved user experiences, optimized
          processes, and new possibilities for growth.
        </p>
      </div>

      <!-- AI Solutions Grid -->
      <div class="grid lg:grid-cols-2 xl:grid-cols-3 gap-8">
        <!-- GPT Card -->
        <div
          class="group relative bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-teal-400/50 rounded-2xl p-6 transition-all duration-500 hover:transform hover:-translate-y-2 overflow-hidden">
          <div
            class="absolute top-0 right-0 w-32 h-32 bg-teal-500/10 rounded-full -translate-y-16 translate-x-16 group-hover:scale-150 transition-transform duration-500">
          </div>
          <div class="relative z-10">
            <div class="flex items-center gap-4 mb-4">
              <div
                class="w-14 h-14 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <span class="text-2xl">💡</span>
              </div>
              <h3 class="text-2xl font-bold text-white">GPT</h3>
            </div>
            <p class="text-gray-300 leading-relaxed mb-6">
              Integrate GPT-3, GPT-3.5, or GPT-4 into your applications to enable natural language
              understanding, intelligent conversations, and AI-powered chatbots that enhance customer
              interactions and support.
            </p>
          </div>
        </div>

        <!-- DALL·E Card -->
        <div
          class="group relative bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-purple-400/50 rounded-2xl p-6 transition-all duration-500 hover:transform hover:-translate-y-2 overflow-hidden">
          <div
            class="absolute top-0 right-0 w-32 h-32 bg-purple-500/10 rounded-full -translate-y-16 translate-x-16 group-hover:scale-150 transition-transform duration-500">
          </div>
          <div class="relative z-10">
            <div class="flex items-center gap-4 mb-4">
              <div
                class="w-14 h-14 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <span class="text-2xl">💡</span>
              </div>
              <h3 class="text-2xl font-bold text-white">DALL·E</h3>
            </div>
            <p class="text-gray-300 leading-relaxed mb-6">
              Create unique and realistic visuals with DALL·E. We help your business generate compelling
              images for marketing, design, and digital content, boosting creativity while saving time and
              resources.
            </p>
          </div>
        </div>

        <!-- Whisper Card -->
        <div
          class="group relative bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-blue-400/50 rounded-2xl p-6 transition-all duration-500 hover:transform hover:-translate-y-2 overflow-hidden">
          <div
            class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full -translate-y-16 translate-x-16 group-hover:scale-150 transition-transform duration-500">
          </div>
          <div class="relative z-10">
            <div class="flex items-center gap-4 mb-4">
              <div
                class="w-14 h-14 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <span class="text-2xl">💡</span>
              </div>
              <h3 class="text-2xl font-bold text-white">Whisper</h3>
            </div>
            <p class="text-gray-300 leading-relaxed mb-6">
              Leverage Whisper for advanced speech recognition, language identification, translation, and
              multilingual support. Deliver seamless voice experiences for your customers across diverse
              markets and languages.
            </p>
          </div>
        </div>

        <!-- MidJourney Card -->
        <div
          class="group relative bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-pink-400/50 rounded-2xl p-6 transition-all duration-500 hover:transform hover:-translate-y-2 overflow-hidden">
          <div
            class="absolute top-0 right-0 w-32 h-32 bg-pink-500/10 rounded-full -translate-y-16 translate-x-16 group-hover:scale-150 transition-transform duration-500">
          </div>
          <div class="relative z-10">
            <div class="flex items-center gap-4 mb-4">
              <div
                class="w-14 h-14 bg-gradient-to-r from-pink-500 to-rose-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <span class="text-2xl">💡</span>
              </div>
              <h3 class="text-2xl font-bold text-white">MidJourney</h3>
            </div>
            <p class="text-gray-300 leading-relaxed mb-6">
              Bring creativity to life with MidJourney's AI-generated visuals. Produce expressive and artistic
              images that resonate with your audience and elevate your brand's digital presence.
            </p>
          </div>
        </div>

        <!-- Bard Card -->
        <div
          class="group relative bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-amber-400/50 rounded-2xl p-6 transition-all duration-500 hover:transform hover:-translate-y-2 overflow-hidden">
          <div
            class="absolute top-0 right-0 w-32 h-32 bg-amber-500/10 rounded-full -translate-y-16 translate-x-16 group-hover:scale-150 transition-transform duration-500">
          </div>
          <div class="relative z-10">
            <div class="flex items-center gap-4 mb-4">
              <div
                class="w-14 h-14 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <span class="text-2xl">💡</span>
              </div>
              <h3 class="text-2xl font-bold text-white">Bard</h3>
            </div>
            <p class="text-gray-300 leading-relaxed mb-6">
              Enhance customer engagement with Bard, a LaMDA-powered AI chatbot. Provide personalized
              recommendations, smooth support, and interactive experiences that keep your users satisfied and
              connected.
            </p>
          </div>
        </div>

        <!-- Stable Diffusion Card -->
        <div
          class="group relative bg-gradient-to-br from-gray-900/80 to-gray-800/80 backdrop-blur-sm border border-gray-700/50 hover:border-emerald-400/50 rounded-2xl p-6 transition-all duration-500 hover:transform hover:-translate-y-2 overflow-hidden">
          <div
            class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-full -translate-y-16 translate-x-16 group-hover:scale-150 transition-transform duration-500">
          </div>
          <div class="relative z-10">
            <div class="flex items-center gap-4 mb-4">
              <div
                class="w-14 h-14 bg-gradient-to-r from-emerald-500 to-green-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <span class="text-2xl">💡</span>
              </div>
              <h3 class="text-2xl font-bold text-white">Stable Diffusion</h3>
            </div>
            <p class="text-gray-300 leading-relaxed mb-6">
              Use Stable Diffusion to generate high-quality images across marketing, content creation, and
              design projects. Optimize your creative processes while delivering visually impactful results
              that align with your business goals.
            </p>
          </div>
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
            Today's Smart Generative AI Development
          </span>
        </h2>
      </div>
      <div class="grid lg:grid-cols-2 gap-8">
        <!-- 1 Real-Time Data Processing -->
        <div
          class="group flex items-start gap-6 border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-2xl p-4 h-full">
          <span class="text-4xl md:text-6xl font-extrabold text-teal-300">1</span>
          <div>
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Real-Time Data Processing</h3>
            <p class="text-lg text-gray-300 leading-relaxed">Analyze large volumes of data instantly to make
              faster, smarter business decisions.</p>
          </div>
        </div>

        <!-- 2 Scalable System Architecture -->
        <div
          class="group flex items-start gap-6 border-2 border-transparent hover:border-blue-400 transition-all duration-300 rounded-2xl p-4 h-full">
          <span class="text-4xl md:text-6xl font-extrabold text-blue-300">2</span>
          <div>
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Scalable System Architecture</h3>
            <p class="text-lg text-gray-300 leading-relaxed">Our AI solutions grow with your business,
              maintaining optimal performance under increasing workloads.</p>
          </div>
        </div>

        <!-- 3 Personalized AI Experiences -->
        <div
          class="group flex items-start gap-6 border-2 border-transparent hover:border-purple-400 transition-all duration-300 rounded-2xl p-4 h-full">
          <span class="text-4xl md:text-6xl font-extrabold text-purple-300">3</span>
          <div>
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Personalized AI Experiences</h3>
            <p class="text-lg text-gray-300 leading-relaxed">Offer tailored interactions powered by intelligent
              algorithms to boost user engagement and satisfaction.</p>
          </div>
        </div>

        <!-- 4 Industry-Specific Solutions -->
        <div
          class="group flex items-start gap-6 border-2 border-transparent hover:border-emerald-400 transition-all duration-300 rounded-2xl p-4 h-full">
          <span class="text-4xl md:text-6xl font-extrabold text-emerald-300">4</span>
          <div>
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Industry-Specific Solutions</h3>
            <p class="text-lg text-gray-300 leading-relaxed">AI designed for your industry, addressing unique
              challenges, compliance, and regulatory needs.</p>
          </div>
        </div>

        <!-- 5 Seamless Business Integration -->
        <div
          class="group flex items-start gap-6 border-2 border-transparent hover:border-yellow-400 transition-all duration-300 rounded-2xl p-4 h-full">
          <span class="text-4xl md:text-6xl font-extrabold text-yellow-300">5</span>
          <div>
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Seamless Business Integration</h3>
            <p class="text-lg text-gray-300 leading-relaxed">Integrate AI into existing workflows, apps, and
              systems for uninterrupted operations.</p>
          </div>
        </div>

        <!-- 6 Enterprise-Grade Security -->
        <div
          class="group flex items-start gap-6 border-2 border-transparent hover:border-pink-400 transition-all duration-300 rounded-2xl p-4 h-full">
          <span class="text-4xl md:text-6xl font-extrabold text-pink-300">6</span>
          <div>
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Enterprise-Grade Security</h3>
            <p class="text-lg text-gray-300 leading-relaxed">Protect your data and AI models with robust
              security, compliance, and encryption standards.</p>
          </div>
        </div>

        <!-- 7 Continuous Optimization -->
        <div
          class="group flex items-start gap-6 border-2 border-transparent hover:border-indigo-400 transition-all duration-300 rounded-2xl p-4 h-full">
          <span class="text-4xl md:text-6xl font-extrabold text-indigo-300">7</span>
          <div>
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Continuous Optimization</h3>
            <p class="text-lg text-gray-300 leading-relaxed">Regular monitoring and improvements ensure your AI
              stays accurate, efficient, and effective.</p>
          </div>
        </div>

        <!-- 8 Cost-Efficient Automation -->
        <div
          class="group flex items-start gap-6 border-2 border-transparent hover:border-cyan-400 transition-all duration-300 rounded-2xl p-4 h-full">
          <span class="text-4xl md:text-6xl font-extrabold text-cyan-300">8</span>
          <div>
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Cost-Efficient Automation</h3>
            <p class="text-lg text-gray-300 leading-relaxed">Automate repetitive and complex processes to
              reduce costs and increase productivity.</p>
          </div>
        </div>

        <!-- 9 Multi-Modal Capabilities -->
        <div
          class="group flex items-start gap-6 border-2 border-transparent hover:border-teal-400 transition-all duration-300 rounded-2xl p-4 h-full">
          <span class="text-4xl md:text-6xl font-extrabold text-teal-300">9</span>
          <div>
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Multi-Modal Capabilities</h3>
            <p class="text-lg text-gray-300 leading-relaxed">Support for text, images, audio, and video enables
              rich, versatile AI-driven solutions.</p>
          </div>
        </div>

        <!-- 10 Ethical & Compliant AI -->
        <div
          class="group flex items-start gap-6 border-2 border-transparent hover:border-blue-400 transition-all duration-300 rounded-2xl p-4 h-full">
          <span class="text-4xl md:text-6xl font-extrabold text-blue-300">10</span>
          <div>
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Ethical & Compliant AI</h3>
            <p class="text-lg text-gray-300 leading-relaxed">Our AI is transparent, fair, and adheres strictly
              to data privacy regulations.</p>
          </div>
        </div>

        <!-- 11 Multilingual Capabilities -->
        <div
          class="group flex items-start gap-6 border-2 border-transparent hover:border-rose-400 transition-all duration-300 rounded-2xl p-4 h-full">
          <span class="text-4xl md:text-6xl font-extrabold text-rose-300">11</span>
          <div>
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Multilingual Capabilities</h3>
            <p class="text-lg text-gray-300 leading-relaxed">Reach global audiences with AI that supports
              multiple languages.</p>
          </div>
        </div>

        <!-- 12 Human-AI Collaboration -->
        <div
          class="group flex items-start gap-6 border-2 border-transparent hover:border-emerald-400 transition-all duration-300 rounded-2xl p-4 h-full">
          <span class="text-4xl md:text-6xl font-extrabold text-emerald-300">12</span>
          <div>
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Human-AI Collaboration</h3>
            <p class="text-lg text-gray-300 leading-relaxed">Combine AI intelligence with human expertise to
              enhance decision-making and business outcomes.</p>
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
            Industry-Specific Generative AI Solutions
            <br>
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-purple-400 via-blue-400 to-teal-400">
              That Drive Innovation
            </span>
          </h2>
          <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed mb-12">
            We create generative AI solutions tailored to your industry, helping you automate processes,
            enhance customer experiences, and increase business efficiency. Our solutions integrate
            seamlessly with eCommerce, healthcare, banking, insurance, education, real estate, automotive,
            manufacturing, and enterprise systems ensuring your business stays ahead.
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
              <div class="p-6 pt-0 text-gray-300">
                Support patients with HIPAA-compliant healthcare chatbots that manage appointments, provide
                symptom checks, offer telehealth assistance, and send reminders. They reduce admin workload
                while enabling better, faster patient care.
              </div>
            </div>
          </div>

          <!-- eCommerce Generative AI -->
          <div
            class="group relative bg-gradient-to-br from-slate-800/60 via-orange-900/20 to-yellow-900/40 rounded-2xl border border-orange-500/30 overflow-hidden hover:border-orange-400/60 transition-all duration-500">
            <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-shopping-cart text-2xl text-orange-400"></i>
                <h3 class="text-lg font-bold text-white">eCommerce Generative AI</h3>
              </div>
              <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
            </button>
            <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
              <div class="p-6 pt-0 text-gray-300">
                Deliver personalized shopping experiences with AI that generates product recommendations,
                marketing content, and visual assets. Automate order updates, optimize promotions, and
                enhance customer engagement 24/7.
              </div>
            </div>
          </div>

          <!-- Manufacturing & Supply Chain Generative AI -->
          <div
            class="relative group bg-gradient-to-br from-slate-800/60 via-indigo-900/20 to-purple-900/40 rounded-2xl border border-indigo-500/30 hover:border-indigo-400/60 transition-all duration-500">
            <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-industry text-2xl text-indigo-400"></i>
                <h3 class="text-lg font-bold text-white">Manufacturing & Supply Chain Generative AI</h3>
              </div>
              <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
            </button>
            <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
              <div class="p-6 pt-0 text-gray-300">
                Optimize operations with AI that generates production forecasts, inventory reports,
                maintenance alerts, and vendor communications giving you better control, visibility, and
                efficiency.
              </div>
            </div>
          </div>

          <!-- Real Estate Generative AI -->
          <div
            class="relative group bg-gradient-to-br from-slate-800/60 via-amber-900/20 to-rose-900/40 rounded-2xl border border-amber-500/30 hover:border-amber-400/60 transition-all duration-500">
            <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-house text-2xl text-amber-400"></i>
                <h3 class="text-lg font-bold text-white">Real Estate Generative AI</h3>
              </div>
              <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
            </button>
            <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
              <div class="p-6 pt-0 text-gray-300">
                Assist clients in finding properties with AI that generates listings, market analyses,
                virtual staging visuals, and property descriptions streamlining the buying or renting
                journey.
              </div>
            </div>
          </div>

          <!-- Automotive Generative AI -->
          <div
            class="relative group bg-gradient-to-br from-slate-800/60 via-blue-900/20 to-cyan-900/40 rounded-2xl border border-blue-500/30 hover:border-blue-400/60 transition-all duration-500">
            <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-car text-2xl text-blue-400"></i>
                <h3 class="text-lg font-bold text-white">Automotive Generative AI</h3>
              </div>
              <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
            </button>
            <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
              <div class="p-6 pt-0 text-gray-300">
                Boost sales and aftercare with AI that generates vehicle comparisons, maintenance
                reminders, marketing content, and customer follow-ups ensuring a smooth experience from
                purchase to ownership.
              </div>
            </div>
          </div>

          <!-- Banking & Finance Generative AI -->
          <div
            class="relative group bg-gradient-to-br from-slate-800/60 via-teal-900/20 to-cyan-900/40 rounded-2xl border border-teal-500/30 hover:border-teal-400/60 transition-all duration-500">
            <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-building-columns text-2xl text-teal-400"></i>
                <h3 class="text-lg font-bold text-white">Banking & Finance Generative AI</h3>
              </div>
              <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
            </button>
            <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
              <div class="p-6 pt-0 text-gray-300">
                Enhance digital banking with AI that generates financial reports, assists with loan
                processing, fraud detection alerts, and customer support content providing safe, efficient,
                and intelligent banking experiences.
              </div>
            </div>
          </div>

          <!-- Insurance Generative AI -->
          <div
            class="relative group bg-gradient-to-br from-slate-800/60 via-pink-900/20 to-red-900/40 rounded-2xl border border-pink-500/30 hover:border-pink-400/60 transition-all duration-500">
            <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-shield-heart text-2xl text-pink-400"></i>
                <h3 class="text-lg font-bold text-white">Insurance Generative AI</h3>
              </div>
              <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
            </button>
            <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
              <div class="p-6 pt-0 text-gray-300">
                Simplify policy management, claims processing, and customer communication with
                AI-generated insights, automated document creation, and personalized policy guidance
                ensuring compliance and faster resolutions.
              </div>
            </div>
          </div>

          <!-- Education Generative AI -->
          <div
            class="relative group bg-gradient-to-br from-slate-800/60 via-emerald-900/20 to-green-900/40 rounded-2xl border border-emerald-500/30 hover:border-emerald-400/60 transition-all duration-500">
            <button class="accordion-header w-full flex items-center justify-between p-6 text-left">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-graduation-cap text-2xl text-emerald-400"></i>
                <h3 class="text-lg font-bold text-white">Education Generative AI</h3>
              </div>
              <i class="fa-solid fa-chevron-down text-gray-400 transition-transform duration-300"></i>
            </button>
            <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500">
              <div class="p-6 pt-0 text-gray-300">
                Improve learning outcomes with AI that creates personalized study plans, content
                summaries, tutoring assistance, and automated student support keeping students engaged and
                staff more productive.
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

  <section id="cta-card" class="py-20">
    <div class="container w-[90%] mx-auto px-6">
      <div class="bg-slate-800 rounded-3xl shadow-2xl overflow-hidden">
        <div class="flex">
          <!-- Left Column - Text Content -->
          <div class="p-12 flex flex-col justify-center">
            <div class="space-y-8">
              <h2 class="text-3xl md:text-4xl font-bold text-white leading-tight">
                Generative AI Is Transforming Businesses Faster Than You Imagine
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
                      <svg class="svg-inline--fa fa-arrow-right group-hover:translate-x-1 transition-transform"
                        aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-right" role="img"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg="">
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

  <!-- AI Chatbot Process Section -->
  <section id="chatbot-process" class="py-10 md:py-20 relative">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/40 via-purple-900/30 to-slate-900/50"></div>
    <div class="absolute top-1/4 left-10 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-1/4 right-10 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl"></div>

    <div class="container w-[90%] mx-auto relative z-10">
      <div class="text-center mb-20">
        <h2 class="text-3xl md:text-4xl font-black text-white mb-8 leading-tight">
          Step-by-Step Generative AI
          <br>
          <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-purple-400">
            Process for Business
          </span>
        </h2>
        <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
          We follow a structured and transparent process to ensure your AI Chatbot is a seamless success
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
               <div class="swiper generative-testimonials-swiper">
                  <!-- Navigation -->
                  <div class="flex justify-end items-center gap-4 mb-4">
                     <div
                        class="generative-swiper-button-prev select-none flex items-center justify-center hover:bg-white/10 text-white text-xl rounded-full w-12 h-12 border border-white/10">
                        <i class="fas fa-chevron-left"></i>
                     </div>
                     <div
                        class="generative-swiper-button-next select-none flex items-center justify-center hover:bg-white/10 text-white text-xl rounded-full w-12 h-12 border border-white/10">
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
         .generative-testimonials-swiper .swiper-slide {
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
                                 <span class="px-3 py-1 bg-teal-400/80 text-white text-xs font-medium rounded-full">AI Development</span>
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
                              <a href="<?php echo get_site_url();?>/contact-us/" aria-label="Let's Discuss Your Idea">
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
                                 <span class="px-3 py-1 bg-teal-400/80 text-white text-xs font-medium rounded-full shadow-sm">AI Development</span>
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
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  How can Generative AI benefit my business?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Generative AI automates content creation, enhances customer experiences, streamlines
                  workflows, and provides actionable insights helping you save time, reduce costs, and stay
                  competitive.
                </p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  Do you offer a proof of concept (PoC) before full-scale development?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Yes! We provide PoC solutions to demonstrate feasibility, validate AI performance, and
                  ensure it aligns with your business goals before full deployment.
                </p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  How long does it take to develop a Generative AI solution?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  The timeline depends on your requirements, data complexity, and customization level.
                  Typically, projects take a few weeks to a few months from planning to deployment.
                </p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  Can you integrate Generative AI into my existing systems?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Absolutely. We ensure seamless integration with your apps, websites, CRM, ERP, or other
                  digital platforms for real-time AI-powered functionality.
                </p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  What is the cost structure of Generative AI development?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Costs vary based on solution complexity, model customization, and integration needs. We
                  offer transparent pricing and scalable options tailored to your business.
                </p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  Can your team help create a custom Generative AI solution?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Yes! We build fully customized AI models designed specifically for your industry,
                  processes, and business objectives.
                </p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  Is Generative AI secure for enterprise use?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Security is a top priority. Our AI solutions follow enterprise-grade security protocols,
                  data encryption, and compliance standards to protect sensitive information.
                </p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  Which industries can benefit most from Generative AI?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Industries like eCommerce, healthcare, banking, insurance, education, real estate,
                  automotive, manufacturing, and enterprise services can gain significant value from
                  AI-driven automation and insights.
                </p>
              </div>
            </div>
          </button>
        </div>
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  How do I get started with your Generative AI development services?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Simply reach out to our team via our contact form or consultation call. We'll understand
                  your goals, suggest the right AI strategy, and guide you through the entire development
                  process.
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