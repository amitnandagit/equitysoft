<?php
/**
 * Template Name: AI Test Development
 */
get_header();
?>
<div class="bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
  <!-- Hero Section -->
  <section id="hero" class="relative min-h-screen flex items-center overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0">
      <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 opacity-90"></div>
      <div
        class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
      </div>
    </div>

    <!-- Content Container -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-20">
      <div class="flex flex-col items-center justify-center text-center w-full max-w-6xl mx-auto">
        <!-- Text Content -->
        <div class="space-y-6 w-full">
          <div class="flex flex-wrap justify-center gap-3 mb-6">
            <span
              class="flex items-center gap-2 px-4 py-2 rounded-xl bg-teal-500/20 text-teal-300 text-sm backdrop-blur-xl">
              <i class="fa-solid fa-brain"></i> AI Solutions
            </span>
            <span
              class="flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-500/20 text-blue-300 text-sm backdrop-blur-xl">
              <i class="fa-solid fa-robot"></i> AI Agent Experts
            </span>
          </div>
          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight">
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300">
              Ai Agent Development services
            </span>
          </h1>

          <p class="text-lg sm:text-xl text-gray-300 leading-relaxed max-w-3xl mx-auto">
            Empower your business with AI agents that simplify processes, strengthen customer experience, and improve productivity.
          </p>
        </div>

        <!-- CTA Buttons & Social Proof -->
        <div class="mt-10 flex flex-col items-center justify-center gap-6 sm:gap-8 w-full">
          <a class="w-full sm:w-fit" href="<?php echo get_site_url(); ?>/contact-us/">
            <!-- Primary Button -->
            <button
              class="group relative px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden transition-all duration-300 hover:shadow-lg hover:shadow-teal-500/20">
              <div
                class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
              </div>
              <span class="relative flex items-center gap-2">
                Request Free AI Consultation
                <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform duration-200"></i>
              </span>
            </button>
          </a>

          <!-- Social Proof -->
          <div
            class="bg-white/5 backdrop-blur-xl px-4 sm:px-8 py-4 rounded-2xl border border-white/10 flex items-center gap-6">
            <div class="flex -space-x-4">
              <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/mad3.webp"
                class="w-12 h-12 rounded-full border-2 border-teal-900 object-cover"  alt="Mr. Darnell Reid" />
              <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/mad-4.webp"
                class="w-12 h-12 rounded-full border-2 border-teal-900 object-cover" alt="Mr. Albert" />
              <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/mad-5.webp"
                class="w-12 h-12 rounded-full border-2 border-teal-900 object-cover"  alt="Mr. Chris"/>
            </div>
            <div class="h-12 w-px bg-white/10"></div>
            <div>
              <div class="flex gap-1">
                <i class="text-xs sm:text-base fa-solid fa-star text-yellow-400"></i>
                <i class="text-xs sm:text-base fa-solid fa-star text-yellow-400"></i>
                <i class="text-xs sm:text-base fa-solid fa-star text-yellow-400"></i>
                <i class="text-xs sm:text-base fa-solid fa-star text-yellow-400"></i>
                <i class="text-xs sm:text-base fa-solid fa-star text-yellow-400"></i>
              </div>
              <p class="text-xs sm:text-sm text-gray-400">
                Trusted by 310+ Clients
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


 <section class="bg-black/30 py-20">
  <div class="container mx-auto mb-20">
    <!-- Centered Header with Underline -->
    <div class="text-center mb-16">
        <h2 class="text-3xl md:text-4xl font-bold text-white">
          What We Do For You
        </h2>
    </div>

    <!-- Two Column Layout -->
    <div class="flex flex-col lg:flex-row gap-12 items-center">
      <!-- Image Column -->
      <div class="lg:w-1/2 w-full">
        <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/car1.webp" alt="Life at Equitysoft Technologies"
          class="w-full rounded-2xl object-cover" />
      </div>

      <!-- Description Column -->
      <div class="lg:w-1/2 w-full flex flex-col justify-center">
        <p class="text-lg text-gray-300 leading-relaxed mb-8">
          Your business deserves solutions that work smarter, not harder. With our AI agent development services, you get intelligent tools designed around your unique goals. Instead of generic software, we create custom AI agents that automate your workflows, enhance customer service, and support smarter decisions. Our role is simple — to give you the right AI solutions that save time, cut costs, and help your business grow without limits.
        </p>
      </div>
    </div>
  </div>
</section>

  <!-- Generative AI Development Services Section -->
  <section id="services-section" class="bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 py-20 px-6">
    <div class="container mx-auto">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-white mb-6">
         AI Agent Development and Automation Services
        </h2>
        <p class="text-xl text-gray-300 max-w-3xl mx-auto">
          From ideation to deployment, we deliver end-to-end AI Agent Development
          solutions tailored to your business needs.
        </p>
      </div>

      <div class="grid md:grid-cols-2 gap-8">
        <!-- Generative AI Model Development -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-blue-500/50 to-indigo-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-blue-500/10 to-indigo-500/10 rounded-2xl border border-blue-500/20 p-6 sm:p-8 hover:border-blue-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-cubes text-3xl text-blue-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  AI Agent Consulting and Strategy
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
             We work closely with you to understand your goals and challenges. Our experts use their AI agent development experience to provide personalized consulting and success-driven strategies—from ideation to execution—so you can confidently implement resilient AI solutions.
            </p>
          </div>
        </div>

        <!-- Generative AI Model Replication -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-green-500/50 to-teal-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-green-500/10 to-teal-500/10 rounded-2xl border border-green-500/20 p-6 sm:p-8 hover:border-green-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-green-500/20 to-teal-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-copy text-3xl text-green-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  Custom AI Agent Development
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Your business is unique, and your AI should be too. We design custom AI agents that solve real challenges, whether it’s task automation, decision-making, or virtual assistance. With our tailored solutions, you gain efficiency, reduce costs, and drive innovation.
            </p>
          </div>
        </div>

        <!-- Model Integration and Deployment -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-purple-500/50 to-pink-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-2xl border border-purple-500/20 p-6 sm:p-8 hover:border-purple-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-plug text-3xl text-purple-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  AI Agent Integration
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              We make it easy for you to adopt AI into your business. Our team integrates single-agent or multi-agent systems into your existing software ecosystem using APIs, microservices, and modern architecture—ensuring seamless collaboration across platforms.
            </p>
          </div>
        </div>

        <!-- Upgrade and Maintenance -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-orange-500/50 to-red-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-orange-500/10 to-red-500/10 rounded-2xl border border-orange-500/20 p-6 sm:p-8 hover:border-orange-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-orange-500/20 to-red-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-sync text-3xl text-orange-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  Conversational AI Agent Development
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              Give your customers natural, human-like interactions with our conversational AI agents. We build AI-driven solutions that can handle complex queries, personalize responses, and enhance the overall customer experience.
            </p>
          </div>
        </div>

        <!-- AI Model Fine-Tuning -->
        <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-cyan-500/50 to-blue-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-cyan-500/10 to-blue-500/10 rounded-2xl border border-cyan-500/20 p-6 sm:p-8 hover:border-cyan-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-cyan-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-sliders-h text-3xl text-cyan-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  AI Chatbot Development
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
              We create AI-powered chatbots that automate customer support, provide instant responses, and resolve issues across multiple platforms. With our expertise in NLP and machine learning, you deliver faster, smarter, and more satisfying interactions.
            </p>
          </div>
        </div>

         <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-blue-500/50 to-indigo-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-blue-500/10 to-indigo-500/10 rounded-2xl border border-blue-500/20 p-6 sm:p-8 hover:border-blue-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-cubes text-3xl text-blue-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  AI Agent Fine-Tuning and Optimization
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
                Your AI agents should always perform at their best. We fine-tune existing systems, improve accuracy, and adapt them to new data—helping you achieve smarter decisions, better predictions, and reliable outcomes.
             </p>
          </div>
        </div>

         <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-green-500/50 to-teal-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-green-500/10 to-teal-500/10 rounded-2xl border border-green-500/20 p-6 sm:p-8 hover:border-green-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-green-500/20 to-teal-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-copy text-3xl text-green-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  Continuous Improvement and Performance Monitoring
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
                We help you stay ahead with real-time monitoring and continuous improvement services. Our team tracks performance, analyzes data, and applies updates to ensure your AI agents remain efficient and effective.
            </p>
          </div>
        </div>

         <div class="relative group">
          <div
            class="absolute inset-0 bg-gradient-to-r from-purple-500/50 to-pink-500/50 rounded-2xl blur-xl opacity-0 group-hover:opacity-20 transition-opacity duration-500">
          </div>
          <div
            class="relative h-full bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-2xl border border-purple-500/20 p-6 sm:p-8 hover:border-purple-400/40 transition-all duration-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
              <div
                class="w-14 h-14 p-4 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-plug text-3xl text-purple-400"></i>
              </div>
              <div>
                <h3 class="text-2xl font-bold text-white">
                  Ongoing Maintenance and Support
                </h3>
              </div>
            </div>
            <p class="text-gray-300 mt-4">
                Our job doesn’t end at development. We provide round-the-clock maintenance and proactive support to keep your AI systems running smoothly. With our dedicated assistance, you can count on long-term reliability and maximum ROI.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Technologies We Use for Generative AI Development Section -->
  <section id="web-technologies"
    class="py-20 px-4 bg-gradient-to-br from-teal-900 to-blue-900 relative overflow-hidden">
    <div
      class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(139,69,19,0.1)_0%,transparent_100%)] animate-pulse">
    </div>

    <div class="container mx-auto relative z-10">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-white mb-6">
          Smart AI Agent Solutions Tailored for Your Business
        </h2>
        <p class="text-xl text-gray-300 max-w-3xl mx-auto">
          We harness the latest AI frameworks, APIs, and cloud platforms to
          build robust, scalable, and innovative generative AI solutions for
          your business.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- OpenAI GPT / LLMs -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-pink-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-pink-500/10 to-fuchsia-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-pink-500 to-fuchsia-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
        <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/06/GPT.webp" alt="chatGPT logo">
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Rule-Based Agents
            </h3>
            <p class="text-gray-300 text-center text-sm">
              Our rule-based AI agents work on simple if-then logic to make quick decisions. They are best for routine tasks like spam filtering, fraud detection alerts, or basic workflow automation.
            </p>
          </div>
        </div>

        <!-- Stable Diffusion / DALL·E -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-orange-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-orange-500/10 to-yellow-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-500 to-yellow-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-image text-2xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Goal-Oriented Agents
            </h3>
            <p class="text-gray-300 text-center text-sm">
              With goal-oriented AI agents, you can achieve specific business targets. These agents analyze different actions and choose the best path—ideal for process optimization, smart navigation, and planning.
            </p>
          </div>
        </div>

        <!-- LangChain / RAG -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-yellow-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-amber-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-yellow-500 to-amber-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/06/Langchain.webp" alt="LangChain logo">
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Learning Agents
            </h3>
            <p class="text-gray-300 text-center text-sm">
              Learning agents powered by machine learning improve over time by learning from data and user behavior. They are widely used for personalized recommendations, predictive analytics, and dynamic pricing.
            </p>
          </div>
        </div>

        <!-- Cloud AI Platforms -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-blue-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-sky-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-blue-500 to-sky-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-cloud text-2xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Utility-Based Agents
            </h3>
            <p class="text-gray-300 text-center text-sm">
              Utility-based AI agents compare options and pick the one with the highest benefit. Perfect for industries like finance, risk assessment, and resource allocation where smart decision-making matters most.
            </p>
          </div>
        </div>

        <!-- Vector Databases -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-green-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-green-500/10 to-lime-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-green-500 to-lime-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-database text-2xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Autonomous Agents
            </h3>
            <p class="text-gray-300 text-center text-sm">
              Our autonomous AI agents make real-time decisions without human help. They are used in logistics, robotics, smart homes, and self-operating systems.
            </p>
          </div>
        </div>

        <!-- Custom Model Training -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-lime-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-lime-500/10 to-green-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-lime-500 to-green-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-gears text-2xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Reactive Agents
            </h3>
            <p class="text-gray-300 text-center text-sm">
             Reactive AI agents give instant responses to changes without storing past data. They are best for real-time monitoring, fraud detection, emergency alerts, and network security.
            </p>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-pink-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-pink-500/10 to-fuchsia-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-pink-500 to-fuchsia-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
        <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/06/GPT.webp" alt="chatGPT logo">
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Hybrid Agents
            </h3>
            <p class="text-gray-300 text-center text-sm">
              Hybrid AI agents combine learning, reactive, and goal-based features. This makes them adaptable for complex industries like fintech, gaming, and customer service.
            </p>
          </div>
        </div>

        <!-- Stable Diffusion / DALL·E -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-orange-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-orange-500/10 to-yellow-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-500 to-yellow-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-image text-2xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Multi-Agent Systems
            </h3>
            <p class="text-gray-300 text-center text-sm">
              We build multi-agent AI systems where multiple agents work together for complex tasks. Common applications include supply chain management, traffic systems, and business simulations.
            </p>
          </div>
        </div>

        <!-- LangChain / RAG -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-yellow-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-amber-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-yellow-500 to-amber-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/06/Langchain.webp" alt="LangChain logo">
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Conversational Agents
            </h3>
            <p class="text-gray-300 text-center text-sm">
              Our conversational AI agents (chatbots and voice assistants) understand user intent and give natural replies. They are essential for AI-powered customer support, onboarding, and user engagement.
            </p>
          </div>
        </div>

        <!-- Cloud AI Platforms -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-blue-500/50 transition-all duration-300 hover:scale-105">
          <div
            class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-sky-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-blue-500 to-sky-600 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-cloud text-2xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2 text-center">
              Robotic Agents
            </h3>
            <p class="text-gray-300 text-center text-sm">
              By combining AI with robotics, our robotic agents perform smart physical tasks. They are used in healthcare, manufacturing, warehouse automation, and field inspections.
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Industries We Serve Section -->
  <section id="industries"
    class="py-20 px-4 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 relative overflow-hidden">
    <!-- Background Effect -->
    <div
      class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
    </div>

    <div class="container mx-auto relative z-10">
      <!-- Section Header -->
      <div class="text-center mb-16">
        <h2 class="text-4xl text-white font-bold mb-6">
          Industries We Serve
        </h2>
        <p class="text-xl text-gray-300 max-w-3xl mx-auto">
          We deliver generative AI solutions for a diverse range of
          industries—empowering organizations of all sizes to innovate,
          automate, and grow with advanced AI technology.
        </p>
      </div>

      <!-- Industries Grid -->
      <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
        <!-- Industry Card Template (Repeat for each industry) -->
        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-heart-pulse text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Healthcare</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-coins text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Finance</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-utensils text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Restaurant</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-shopping-cart text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">eCommerce</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-truck text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Logistics</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-users text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Social Networking</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-gamepad text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Games & Sports</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-plane text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Travel</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-plane-departure text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Aviation</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-building text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Real Estate</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-graduation-cap text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Education</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-clock text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">On-Demand</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-music text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Entertainment</h3>
          </div>
        </div>

        <div
          class="group relative bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10 hover:border-teal-500/50 transition-all duration-300 hover:scale-[1.02] cursor-pointer">
          <div
            class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="relative text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-teal-500 to-blue-500 rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
              <i class="fa-solid fa-landmark text-2xl text-white"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Government</h3>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Awards & Recognition Section -->
  <section id="awards-recognition" class="pt-10 md:pt-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="text-center mb-8 md:mb-16">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
          Awards &amp; Recognition
        </h2>
        <p class="text-lg md:text-xl text-gray-300">
          We have received numerous awards and recognition for our work
        </p>
      </div>
      <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 md:col-span-8">
          <a href="https://www.ambitionbox.com/reviews/equitysoft-technologies-reviews">
            <div
              class="group h-full bg-gradient-to-br from-teal-500/10 to-blue-500/10 p-6 sm:p-8 rounded-2xl border border-teal-500/20 hover:bg-white/5 transition-all duration-500 relative overflow-hidden">
              <div
                class="absolute inset-0 bg-gradient-to-r from-teal-500/0 via-teal-500/10 to-blue-500/0 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-1000">
              </div>
              <div class="relative flex flex-col md:flex-row items-start md:items-center gap-8">
                <div
                  class="w-24 h-24 p-4 rounded-2xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-500">
                  <i class="fa-solid fa-trophy text-5xl text-teal-400"></i>
                </div>
                <div>
                  <h3 class="text-xl md:text-2xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                    Best Mobile App Development Company 2025
                  </h3>
                  <p class="text-gray-300">
                    Recognized for excellence in mobile app development and
                    innovation by the International Mobile Technology Awards
                  </p>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="col-span-12 md:col-span-4">
          <a href="https://clutch.co/profile/equitysoft-technologies?">
            <div
              class="group bg-gradient-to-br from-blue-500/10 to-teal-500/10 p-6 rounded-2xl border border-teal-500/20 hover:bg-white/5 transition-all duration-500 h-full transform hover:-translate-y-2">
              <div
                class="w-16 h-16 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500">
                <i class="fa-solid fa-star text-3xl text-teal-400"></i>
              </div>
              <h3 class="text-xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                Top Rated Developer
              </h3>
              <p class="text-gray-300">
                Clutch Top Mobile App Developer 2025
              </p>
            </div>
          </a>
        </div>
        <div class="col-span-12 md:col-span-4">
          <a href="https://www.glassdoor.co.in/Overview/Working-at-Equitysoft-Technologies-EI_IE2217585.11,34.htm">
            <div
              class="group bg-gradient-to-br from-teal-500/10 to-blue-500/10 p-6 rounded-2xl border border-teal-500/20 hover:bg-white/5 transition-all duration-500 transform hover:-translate-y-2">
              <div
                class="w-16 h-16 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-6 group-hover:rotate-12 transition-transform duration-500">
                <i class="fa-solid fa-medal text-3xl text-teal-400"></i>
              </div>
              <h3 class="text-xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                Design Excellence
              </h3>
              <p class="text-gray-300">Mobile UX Design Awards Winner</p>
            </div>
          </a>
        </div>
        <div class="col-span-12 md:col-span-8 h-full">
          <a
            href="https://www.google.com/maps/place/Equitysoft+Technologies+Pvt.+Ltd./@23.1140372,72.540843,15z/data=!4m6!3m5!1s0x395e83174e8dff25:0x9986b25f59688893!8m2!3d23.1140372!4d72.540843!16s%2Fg%2F11c8450_tp?entry=ttu&g_ep=EgoyMDI1MDQyMy4wIKXMDSoASAFQAw%3D%3D">
            <div
              class="group bg-gradient-to-br h-full from-blue-500/10 to-teal-500/10 p-6 sm:p-8 rounded-2xl border border-teal-500/20 hover:bg-white/5 transition-all duration-500 relative overflow-hidden">
              <div
                class="absolute inset-0 bg-gradient-to-r from-blue-500/0 via-blue-500/10 to-teal-500/0 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-1000">
              </div>
              <div class="relative flex flex-col md:flex-row items-start md:items-center gap-8">
                <div
                  class="w-24 h-24 p-4 rounded-2xl bg-gradient-to-br from-blue-500/20 to-teal-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-500">
                  <i class="fa-solid fa-award text-5xl text-teal-400"></i>
                </div>
                <div>
                  <h3 class="text-xl md:text-2xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                    Innovation in Mobile Technology
                  </h3>
                  <p class="text-gray-300">
                    Awarded for groundbreaking advancements in mobile app
                    development and emerging technologies
                  </p>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="col-span-12 md:col-span-6">
          <a
            href="https://docs.google.com/document/u/0/d/e/2PACX-1vTIgI65Xft_hxnwKIIEom5KPsPV1MLdoPZ2Znf66Q6GTmG83fYjisWjI8AwwyIR887CjmRwcpW8WZwj/pub?pli=1">
            <div
              class="group bg-gradient-to-br from-teal-500/10 to-blue-500/10 p-6 rounded-2xl border border-teal-500/20 hover:bg-white/5 transition-all duration-500 transform hover:-translate-y-2">
              <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                <div
                  class="w-16 h-16 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-500">
                  <i class="fa-solid fa-certificate text-3xl text-teal-400"></i>
                </div>
                <div>
                  <h3 class="text-xl font-bold text-white mb-2 group-hover:text-teal-400 transition-colors">
                    Best Enterprise Solution
                  </h3>
                  <p class="text-gray-300">Enterprise Mobile Awards 2025</p>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="col-span-12 md:col-span-6 h-full">
          <a href="https://medium.com/@equitysoft">
            <div
              class="group bg-gradient-to-br h-full from-blue-500/10 to-teal-500/10 p-6 rounded-2xl border border-teal-500/20 hover:bg-white/5 transition-all duration-500 transform hover:-translate-y-2">
              <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                <div
                  class="w-16 h-16 p-4 rounded-xl bg-gradient-to-br from-blue-500/20 to-teal-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-500">
                  <i class="fa-solid fa-crown text-3xl text-teal-400"></i>
                </div>
                <div>
                  <h3 class="text-xl font-bold text-white mb-2 group-hover:text-teal-400 transition-colors">
                    Mobile Excellence
                  </h3>
                  <p class="text-gray-300">Global Mobile Awards Winner</p>
                </div>
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>
  <!-- Our Process Section -->
  <section id="app-features" class="pt-10 md:pt-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="text-center mb-8 md:mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Development Process</span>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
          Our Proven Development Process, Step by Step
        </h2>
        <p class="text-lg md:text-xl text-gray-300">
          A systematic approach to transforming your vision into reality
        </p>
      </div>
      <div class="grid lg:grid-cols-12 gap-8">
        <!-- Left navigation - sticky sidebar -->
        <div class="lg:col-span-4 lg:sticky lg:top-[8rem] self-start">
          <div class="bg-white/5 rounded-2xl border border-teal-500/20 p-6">
            <ul class="space-y-4" id="process-nav">
              <li>
                <a href="#requirements"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-clipboard-list text-2xl text-teal-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-teal-400">
                      Requirements
                    </h3>
                    <p class="text-sm text-gray-400">
                      Discovery &amp; Planning
                    </p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#planning"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-sitemap text-2xl text-blue-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-blue-400">
                      Planning
                    </h3>
                    <p class="text-sm text-gray-400">
                      Strategy &amp; Architecture
                    </p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#prototyping"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-bezier-curve text-2xl text-purple-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-purple-400">
                      Prototyping
                    </h3>
                    <p class="text-sm text-gray-400">Initial Design</p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#design"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-pink-500/20 to-rose-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-pen-ruler text-2xl text-pink-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-pink-400">
                      UI/UX Design
                    </h3>
                    <p class="text-sm text-gray-400">Visual Design</p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#development"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-code text-2xl text-amber-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-amber-400">
                      Development
                    </h3>
                    <p class="text-sm text-gray-400">Implementation</p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#testing"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-vial text-2xl text-green-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-green-400">
                      Testing
                    </h3>
                    <p class="text-sm text-gray-400">Quality Assurance</p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#deployment"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500/20 to-teal-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-rocket text-2xl text-cyan-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-cyan-400">
                      Deployment
                    </h3>
                    <p class="text-sm text-gray-400">
                      Launch &amp; Release
                    </p>
                  </div>
                </a>
              </li>
              <li>
                <a href="#maintenance"
                  class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition-all group cursor-pointer">
                  <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500/20 to-violet-500/20 flex items-center justify-center">
                    <i class="fa-solid fa-wrench text-2xl text-indigo-400"></i>
                  </div>
                  <div>
                    <h3 class="text-white font-semibold group-hover:text-indigo-400">
                      Maintenance
                    </h3>
                    <p class="text-sm text-gray-400">
                      Support &amp; Updates
                    </p>
                  </div>
                </a>
              </li>
            </ul>
          </div>
        </div>
        <!-- Right content - scrollable area -->
        <div class="lg:col-span-8 space-y-8" id="process-content">
          <div id="requirements" class="bg-white/5 rounded-2xl border border-teal-500/20 p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                <i class="fa-solid fa-clipboard-list text-3xl text-teal-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Requirements Gathering
                </h3>
                <p class="text-gray-400">
                  Understanding your vision and goals
                </p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              We begin by conducting thorough research and analysis to
              understand your business needs, target audience, and project
              objectives. This phase involves:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-teal-400"></i>
                <span class="text-gray-300">Stakeholder interviews and workshops</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-teal-400"></i>
                <span class="text-gray-300">Market and competitor analysis</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-teal-400"></i>
                <span class="text-gray-300">Feature prioritization and scope definition</span>
              </li>
            </ul>
          </div>
          <div id="planning" class="bg-white/5 rounded-2xl border border-blue-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                <i class="fa-solid fa-sitemap text-3xl text-blue-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Project Planning
                </h3>
                <p class="text-gray-400">Creating a roadmap for success</p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              We develop a comprehensive project plan that outlines:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-blue-400"></i>
                <span class="text-gray-300">Technical architecture and stack selection</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-blue-400"></i>
                <span class="text-gray-300">Project timeline and milestones</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-blue-400"></i>
                <span class="text-gray-300">Resource allocation and team structure</span>
              </li>
            </ul>
          </div>
          <div id="prototyping" class="bg-white/5 rounded-2xl border border-purple-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
                <i class="fa-solid fa-bezier-curve text-3xl text-purple-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Prototyping
                </h3>
                <p class="text-gray-400">
                  Initial Design and Concept Validation
                </p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              We create interactive prototypes to visualize the application
              flow and validate concepts:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">Wireframing key screens and user flows</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">Interactive prototype development</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-purple-400"></i>
                <span class="text-gray-300">Early user feedback collection</span>
              </li>
            </ul>
          </div>
          <div id="design" class="bg-white/5 rounded-2xl border border-pink-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-pink-500/20 to-rose-500/20 flex items-center justify-center">
                <i class="fa-solid fa-pen-ruler text-3xl text-pink-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  UI/UX Design
                </h3>
                <p class="text-gray-400">
                  Creating beautiful user experiences
                </p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Our design team creates visually appealing and user-friendly
              interfaces:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-pink-400"></i>
                <span class="text-gray-300">Visual identity and style guide creation</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-pink-400"></i>
                <span class="text-gray-300">High-fidelity UI design</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-pink-400"></i>
                <span class="text-gray-300">Responsive design across all devices</span>
              </li>
            </ul>
          </div>
          <div id="development" class="bg-white/5 rounded-2xl border border-amber-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 flex items-center justify-center">
                <i class="fa-solid fa-code text-3xl text-amber-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Development
                </h3>
                <p class="text-gray-400">Building your solution</p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Our experienced development team brings your vision to life:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-amber-400"></i>
                <span class="text-gray-300">Frontend and backend development</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-amber-400"></i>
                <span class="text-gray-300">API integration and third-party services</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-amber-400"></i>
                <span class="text-gray-300">Agile development with regular iterations</span>
              </li>
            </ul>
          </div>
          <div id="testing" class="bg-white/5 rounded-2xl border border-green-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center">
                <i class="fa-solid fa-vial text-3xl text-green-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Testing
                </h3>
                <p class="text-gray-400">
                  Ensuring quality and reliability
                </p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              Rigorous testing ensures your application works flawlessly:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-green-400"></i>
                <span class="text-gray-300">Functional and integration testing</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-green-400"></i>
                <span class="text-gray-300">Performance and security testing</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-green-400"></i>
                <span class="text-gray-300">User acceptance testing</span>
              </li>
            </ul>
          </div>
          <div id="deployment" class="bg-white/5 rounded-2xl border border-cyan-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-500/20 to-teal-500/20 flex items-center justify-center">
                <i class="fa-solid fa-rocket text-3xl text-cyan-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Deployment
                </h3>
                <p class="text-gray-400">Taking your product live</p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              We handle the launch process with care and attention to
              detail:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-cyan-400"></i>
                <span class="text-gray-300">Production environment setup</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-cyan-400"></i>
                <span class="text-gray-300">Data migration and system integration</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-cyan-400"></i>
                <span class="text-gray-300">Launch monitoring and issue resolution</span>
              </li>
            </ul>
          </div>
          <div id="maintenance" class="bg-white/5 rounded-2xl border border-indigo-500/20 p-6 sm:p-8">
            <div class="flex flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-6">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500/20 to-violet-500/20 flex items-center justify-center">
                <i class="fa-solid fa-wrench text-3xl text-indigo-400"></i>
              </div>
              <div>
                <h3 class="text-xl md:text-2xl font-bold text-white">
                  Maintenance
                </h3>
                <p class="text-gray-400">Ongoing support and evolution</p>
              </div>
            </div>
            <p class="text-gray-300 mb-6">
              We provide ongoing support to keep your application running
              smoothly:
            </p>
            <ul class="space-y-4">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-indigo-400"></i>
                <span class="text-gray-300">Regular updates and feature enhancements</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-indigo-400"></i>
                <span class="text-gray-300">Performance monitoring and optimization</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-indigo-400"></i>
                <span class="text-gray-300">Technical support and troubleshooting</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        // Get all navigation items
        const navItems = document.querySelectorAll("#process-nav a");

        // Add click event for smooth scrolling
        navItems.forEach((item) => {
          item.addEventListener("click", function (e) {
            e.preventDefault();
            const targetId = this.getAttribute("href").substring(1);
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
              // Smooth scroll to the target
              window.scrollTo({
                top: targetElement.offsetTop - 100, // Offset to account for any fixed headers
                behavior: "smooth",
              });

              // Add active state to clicked item and remove from others
              navItems.forEach((navItem) => {
                navItem.classList.remove("bg-white/5");
              });
              this.classList.add("bg-white/5");
            }
          });
        });

        // Highlight nav items on scroll
        const observerOptions = {
          root: null,
          rootMargin: "-20% 0px -70% 0px", // Adjust these values to control when highlights change
          threshold: 0,
        };

        const observer = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const targetId = entry.target.id;
              navItems.forEach((item) => {
                const href = item.getAttribute("href").substring(1);
                if (href === targetId) {
                  item.classList.add("bg-white/5");
                } else {
                  item.classList.remove("bg-white/5");
                }
              });
            }
          });
        }, observerOptions);

        // Observe each section
        document
          .querySelectorAll("#process-content > div")
          .forEach((section) => {
            observer.observe(section);
          });

        // Set first nav item as active by default
        if (navItems.length > 0) {
          navItems[0].classList.add("bg-white/5");
        }
      });
    </script>
  </section>
  <!-- Testimonials Section -->
  <section id="testimonials" class="pt-10 md:pt-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="text-center mb-6 md:mb-16">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
          Words From Our Clients That Matter Most
        </h2>
        <p class="text-lg md:text-xl text-gray-300">
          Real stories from real clients
        </p>
      </div>
      <?php get_template_part('template-parts/testimonials/testimonial-part'); ?>
    </div>
  </section>
  <!-- Other Services Section -->
  <section id="other-services" class="py-10 md:py-20 px-4 bg-black/30">
    <div class="container mx-auto overflow-hidden">
      <div class="flex flex-col lg:flex-row gap-12">
        <div class="lg:w-[30%] lg:sticky lg:top-20 self-start space-y-6">
          <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase block">Our Services</span>
          <h2 class="text-3xl md:text-4xl font-bold text-white heading">
            See What Other Services We Provide
          </h2>
          <p class="text-lg md:text-xl text-gray-300 leading-relaxed">
            Transform your business with our full spectrum of digital
            services and innovative solutions.
          </p>
        </div>
        <div class="lg:w-[70%]">
          <!-- Swiper container -->
          <div class="swiper services-swiper">
            <div class="swiper-wrapper">
              <!-- Slide 1 -->
              <div class="swiper-slide">
                <a href="<?php echo get_site_url(); ?>/services/web-development-services/">
                  <div
                    class="group h-full bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl border border-teal-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-teal-500/20 hover:to-blue-500/20 transition-all duration-500">
                    <div
                      class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                      <i class="fa-solid fa-code text-3xl text-teal-400"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-white mb-4">
                      Web Development
                    </h3>
                    <p class="text-gray-300 mb-6 line-clamp-2">
                      Custom web solutions with cutting-edge technologies
                      and responsive design
                    </p>
                    <div class="flex flex-wrap gap-2 mb-6">
                      <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-sm">React</span>
                      <span class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-sm">Node.js</span>
                    </div>
                    <div class="flex items-center gap-2 text-teal-400 group-hover:translate-x-2 transition-transform">
                      <span>Learn More</span>
                      <i class="fa-solid fa-arrow-right"></i>
                    </div>
                  </div>
                </a>
              </div>
              <!-- Slide 2 -->
              <div class="swiper-slide">
                <a href="<?php echo get_site_url(); ?>/services/ui-ux-design-services/">
                  <div
                    class="group h-full bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-2xl border border-purple-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-purple-500/20 hover:to-pink-500/20 transition-all duration-500">
                    <div
                      class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                      <i class="fa-solid fa-pen-ruler text-3xl text-purple-400"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-white mb-4">
                      UI/UX Design
                    </h3>
                    <p class="text-gray-300 mb-6 line-clamp-2">
                      User-centered design solutions that delight and engage
                      your audience
                    </p>
                    <div class="flex flex-wrap gap-2 mb-6">
                      <span class="px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 text-sm">Figma</span>
                      <span class="px-3 py-1 rounded-full bg-pink-500/20 text-pink-300 text-sm">Adobe XD</span>
                    </div>
                    <div class="flex items-center gap-2 text-purple-400 group-hover:translate-x-2 transition-transform">
                      <span>Learn More</span>
                      <i class="fa-solid fa-arrow-right"></i>
                    </div>
                  </div>
                </a>
              </div>

              <!-- Slide 3 -->
              <!-- <div class="swiper-slide">
                    <a
                      href="<?php echo get_site_url(); ?>/services/digital-marketing-services/"
                    >
                      <div
                        class="group h-full bg-gradient-to-br from-blue-500/10 to-indigo-500/10 rounded-2xl border border-blue-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-blue-500/20 hover:to-indigo-500/20 transition-all duration-500"
                      >
                        <div
                          class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300"
                        >
                          <i
                            class="fa-solid fa-bullhorn text-3xl text-blue-400"
                          ></i>
                        </div>
                        <h3
                          class="text-xl md:text-2xl font-bold text-white mb-4"
                        >
                          Digital Marketing
                        </h3>
                        <p class="text-gray-300 mb-6 line-clamp-2">
                          Result-driven marketing strategies to boost your
                          online presence
                        </p>
                        <div class="flex flex-wrap gap-2 mb-6">
                          <span
                            class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-sm"
                            >SEO</span
                          >
                          <span
                            class="px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-sm"
                            >PPC</span
                          >
                        </div>
                        <div
                          class="flex items-center gap-2 text-blue-400 group-hover:translate-x-2 transition-transform"
                        >
                          <span>Learn More</span>
                          <i class="fa-solid fa-arrow-right"></i>
                        </div>
                      </div>
                    </a>
                  </div> -->

              <!-- Slide 4 -->
              <div class="swiper-slide">
                <a href="<?php echo get_site_url(); ?>/services/ai-development-services/">
                  <div
                    class="group h-full bg-gradient-to-br from-emerald-500/10 to-teal-500/10 rounded-2xl border border-emerald-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-emerald-500/20 hover:to-teal-500/20 transition-all duration-500">
                    <div
                      class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500/20 to-teal-500/20 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                      <i class="fa-solid fa-brain text-3xl text-emerald-400"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-white mb-4">
                      AI Development
                    </h3>
                    <p class="text-gray-300 mb-6 line-clamp-2">
                      Advanced AI solutions to automate and enhance your
                      business processes
                    </p>
                    <div class="flex flex-wrap gap-2 mb-6">
                      <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-sm">ML</span>
                      <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-sm">NLP</span>
                    </div>
                    <div
                      class="flex items-center gap-2 text-emerald-400 group-hover:translate-x-2 transition-transform">
                      <span>Learn More</span>
                      <i class="fa-solid fa-arrow-right"></i>
                    </div>
                  </div>
                </a>
              </div>

              <!-- Slide 5 -->
              <div class="swiper-slide">
                <a href="<?php echo get_site_url(); ?>/services/mobile-app-development/">
                  <div
                    class="group h-full bg-gradient-to-br from-blue-500/10 to-indigo-500/10 rounded-2xl border border-blue-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-blue-500/20 hover:to-indigo-500/20 transition-all duration-500">
                    <div
                      class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                      <i class="fa-solid fa-mobile-screen text-3xl text-blue-400"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-white mb-4">
                      Mobile App Development
                    </h3>
                    <p class="text-gray-300 mb-6 line-clamp-2">
                      Build innovative apps that drive transformation and
                      engage customers.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-6">
                      <span class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-sm">Flutter</span>
                      <span class="px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-sm">Native</span>
                    </div>
                    <div class="flex items-center gap-2 text-blue-400 group-hover:translate-x-2 transition-transform">
                      <span>Learn More</span>
                      <i class="fa-solid fa-arrow-right"></i>
                    </div>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Initialize Swiper -->
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const servicesSwiper = new Swiper(".services-swiper", {
          // Default parameters
          slidesPerView: 1,
          spaceBetween: 24,
          grabCursor: true,
          loop: true,
          autoplay: {
            delay: 3000,
            disableOnInteraction: false,
            loop: true,
          },

          // Navigation arrows
          navigation: {
            nextEl: "#next-service",
            prevEl: "#prev-service",
          },

          // Responsive breakpoints
          breakpoints: {
            // when window width is >= 640px
            640: {
              slidesPerView: 1.5,
              spaceBetween: 24,
            },
            // when window width is >= 768px
            768: {
              slidesPerView: 2,
              spaceBetween: 24,
            },
            // when window width is >= 1024px
            1024: {
              slidesPerView: 2,
              spaceBetween: 24,
            },
          },
        });
      });
    </script>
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
                    Discover how we've helped businesses transform through web & app
                    innovation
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
                                        <img class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500"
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
                                        <h3
                                            class="text-xl font-semibold text-white group-hover:text-teal-400 transition-colors mt-4">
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

  <!-- CTA Section -->
  <section id="cta" class="py-10 md:py-20 px-4 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
    <div class="container mx-auto">
      <div
        class="bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8 sm:p-12 relative overflow-hidden">
        <div
          class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
        </div>
        <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
          <div class="lg:w-2/3">
            <h2 class="text-xl md:text-2xl lg:text-4xl font-bold text-white mb-4 heading">
              Ready to Build with Generative AI?
            </h2>
            <p class="text-gray-300 mb-2">
              Let’s transform your business with custom generative AI
              solutions—book a free consultation with our experts today.
            </p>
          </div>
          <div class="flex flex-wrap gap-4">
            <a href="https://equitysofttechnologies.com/contact-us/">
              <button
                class="px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold hover:shadow-xl hover:shadow-teal-500/20 transition-all">
                Request a Free AI Consultation
              </button>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section id="faq" class="py-10 md:py-20 px-4 bg-black/30">
    <div class="container mx-auto">
      <div class="text-center mb-8 md:mb-16">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
          Frequently Asked Questions
        </h2>
        <p class="text-lg md:text-xl text-gray-300">
          Common questions about our generative AI development services
        </p>
      </div>
      <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                  How much does it cost to develop a Generative AI solution?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  The cost of developing a Generative AI solution depends on
                  factors like project complexity, data requirements, custom
                  model development, and integration needs. At Equitysoft
                  Technologies, we offer flexible pricing models tailored to
                  your business goals and scale.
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
                  How long does it take to build a robust Generative AI model?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Timelines can range from a few weeks to several months,
                  based on project scope, data availability, and desired
                  functionality. Our team follows an agile approach to ensure
                  efficient development, rapid iteration, and timely delivery.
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
                  What is Equitysoft Technologies’ Generative AI integration
                  process?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Our integration process includes requirement analysis, model
                  design, training, testing, and seamless deployment. We also
                  offer post-deployment support and fine-tuning to ensure
                  optimal performance within your business environment.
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
                  Why choose Equitysoft Technologies for Generative AI
                  services?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  We bring deep AI expertise, secure infrastructure, and
                  industry-focused solutions. Our team combines innovative
                  thinking with practical execution to deliver scalable,
                  responsible, and impactful Generative AI applications
                  tailored to your goals.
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
                  Can Equitysoft Technologies fine-tune existing Generative AI
                  models for specific business needs?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Yes, we specialize in fine-tuning pre-trained models using
                  your domain-specific data. This enhances accuracy,
                  relevance, and performance to ensure the model aligns
                  precisely with your business use case.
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
                  Is Generative AI secure and compliant for enterprise use?
                </h3>
                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <p>
                  Absolutely. At Equitysoft Technologies, we prioritize data
                  privacy, ethical AI use, and compliance with global
                  standards. Our solutions are built with enterprise-grade
                  security, ensuring responsible and trustworthy AI
                  deployment.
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
  <!-- Industry Leaders Section -->
  <?php get_template_part('template-parts/industry-leaders/industry-leaders-part'); ?>
</div>

<?php
get_footer();