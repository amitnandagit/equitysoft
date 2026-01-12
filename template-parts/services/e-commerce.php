<?php
/**
 * Template Name: E-Commerce
 */
get_header();
?>



<div id="main-container" class="min-h-screen bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
    <!-- Hero Section -->
    <section id="hero"
        class="relative pb-20 min-h-[calc(100vh-80px)] flex items-center justify-center px-4 pt-20 overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 opacity-90"></div>
            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
            </div>
            <div
                class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJub25lIiBzdHJva2U9InJnYmEoMCwyNTUsMjU1LDAuMSkiIHN0cm9rZS13aWR0aD0iMiIvPjwvc3ZnPg==')] opacity-10">
            </div>
        </div>
        <div class="container mx-auto relative">
            <div class="grid grid-cols-12 sm:gap-8">
                <div class="col-span-12 lg:col-span-6 space-y-8">
                    <div class="flex flex-wrap gap-3">
                        <span
                            class="animate-float-1 flex items-center gap-2 px-4 py-2 rounded-xl bg-teal-500/20 text-teal-300 text-sm backdrop-blur-xl">
                            <i class="fa-solid fa-code"></i> Custom Web Development
                        </span>
                        <span
                            class="animate-float-2 flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-500/20 text-blue-300 text-sm backdrop-blur-xl">
                            <i class="fa-solid fa-globe"></i> WordPress Development
                        </span>
                    </div>
                    <div class="relative">
                        <div class="absolute -inset-1"></div>
                        <h1 class="relative text-4xl sm:text-5xl md:text-7xl xl:text-7xl font-bold leading-tight">
                            <span
                                class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300 animate-gradient">
                                E-commerce Website Design
                            </span>
                            <br />
                            <span class="text-white"> & Development</span>
                            <br />
                            <span class="text-white">Services</span>
                        </h1>
                    </div>
                    <p class="text-lg md:text-xl text-gray-300 leading-relaxed max-w-xl">
                        We develop high-performing, user-centric eCommerce websites for
                        brands and support agencies in delivering custom online store
                        solutions on time, within budget, and with exceptional quality.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <a class="w-full sm:w-fit" href="<?php echo get_site_url(); ?>/contact-us/">
                            <button
                                class="group w-full sm:w-fit relative px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden">
                                <div
                                    class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                                </div>
                                <span class="relative flex items-center gap-2">
                                    Consult our expert
                                    <i
                                        class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                </span>
                            </button>
                        </a>
                        <a class="w-full sm:w-fit" href="<?php echo get_site_url(); ?>/our-portfolio/">
                            <button
                                class="group w-full sm:w-fit relative px-8 py-4 rounded-xl text-white font-semibold overflow-hidden">
                                <div class="absolute inset-0 border-2 border-teal-500/50 rounded-xl"></div>
                                <div
                                    class="absolute inset-0 bg-teal-500/10 btn-bg scale-x-0 group-hover:scale-x-100 transition-transform origin-left">
                                </div>
                                <span class="relative flex items-center gap-2">
                                    <i class="fa-solid fa-play text-teal-400"></i>
                                    Our portfolio
                                </span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="col-span-12 lg:col-span-6 relative">
                    <div class="absolute top-0 right-0 w-80 h-80 bg-teal-500/30 rounded-full blur-3xl animate-pulse">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 w-80 h-80 bg-blue-500/30 rounded-full blur-3xl animate-pulse delay-700">
                    </div>
                    <div class="relative grid grid-cols-2 gap-4 p-4">
                        <div class="space-y-4 animate-float-1">
                            <div
                                class="bg-white/5 backdrop-blur-xl p-6 rounded-2xl border border-white/10 transform hover:scale-105 transition-transform">
                                <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/ecommerce-1.avif"
                                    alt="AI App Development"
                                    class="w-full h-full max-h-[350px] rounded-xl object-cover" />
                            </div>
                            <div
                                class="bg-gradient-to-r from-teal-500/20 to-blue-500/20 backdrop-blur-xl p-4 rounded-xl">
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-mobile-screen-button text-2xl text-teal-400"></i>
                                    <div>
                                        <p class="text-white font-medium">Web Apps</p>
                                        <p class="text-sm text-gray-400">
                                            React.js &amp; Next.js
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-4 pt-12 animate-float-2">
                            <div
                                class="bg-gradient-to-r from-blue-500/20 to-teal-500/20 backdrop-blur-xl p-4 rounded-xl">
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-code text-2xl text-blue-400"></i>
                                    <div>
                                        <p class="text-white font-medium">Clean Code</p>
                                        <p class="text-sm text-gray-400">Best Practices</p>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="bg-white/5 backdrop-blur-xl p-6 rounded-2xl border border-white/10 transform hover:scale-105 transition-transform">
                                <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/ecommerce-2.avif"
                                    alt="Flutter App Development" class="w-full h-full max-h-[350px] rounded-xl" />
                            </div>
                        </div>
                    </div>
                    <div
                        class="absolute left-1/2 -translate-x-1/2 bg-white/5 backdrop-blur-xl px-4 sm:px-8 py-4 rounded-2xl border border-white/10 flex items-center gap-6 w-full sm:w-4/5 md:w-3/5">
                        <div class="flex -space-x-4">
                            <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/mad3.webp"
                                class="w-12 h-12 rounded-full border-2 border-teal-900 object-cover" alt="Mr. Darnell Reid"  />
                            <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/mad-4.webp"
                                class="w-12 h-12 rounded-full border-2 border-teal-900 object-cover"  alt="Mr. Albert"  />
                            <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/mad-5.webp"
                                class="w-12 h-12 rounded-full border-2 border-teal-900 object-cover" alt="Mr. Chris" />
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
        <style>
            .animate-float-1 {
                animation: float1 6s ease-in-out infinite;
            }

            .animate-float-2 {
                animation: float2 8s ease-in-out infinite;
            }

            .animate-gradient {
                background-size: 200% 200%;
                animation: gradient 8s ease infinite;
            }

            @keyframes float1 {

                0%,
                100% {
                    transform: translateY(0);
                }

                50% {
                    transform: translateY(-10px);
                }
            }

            @keyframes float2 {

                0%,
                100% {
                    transform: translateY(0);
                }

                50% {
                    transform: translateY(-15px);
                }
            }

            @keyframes gradient {
                0% {
                    background-position: 0% 50%;
                }

                50% {
                    background-position: 100% 50%;
                }

                100% {
                    background-position: 0% 50%;
                }
            }
        </style>
    </section>
    <!-- What We Do Section -->
    <section id="what-we-do" class="py-10 md:py-20 px-4">
        <div class="container mx-auto">
            <div class="text-center mb-8 md:mb-16">
                <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Our
                    Expertise</span>
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
                    What We Do
                </h2>
                <p class="text-lg md:text-xl text-gray-300">
                    Transforming ideas into exceptional web experiences
                </p>
            </div>
            <div class="grid lg:grid-cols-2 gap-8">
                <div class="relative bg-white/5 rounded-2xl border border-teal-500/20 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10"></div>
                    <div class="relative p-6 sm:p-8">
                        <div class="flex flex-col sm:flex-row flex-start sm:items-center gap-6 mb-8">
                            <div
                                class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                <i class="fa-solid fa-globe text-3xl text-teal-400"></i>
                            </div>
                            <div>
                                <h3 class="text-xl md:text-2xl font-semibold text-white mb-2">
                                    E-commerce Development
                                </h3>
                                <div class="flex items-center gap-4">
                                    <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Shopify
                                        &amp; WooCommerce</span>
                                    <span class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-xs">Custom
                                        Solutions</span>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-6 mb-8">
                            <div class="bg-black/30 rounded-xl p-4">
                                <div class="text-xl sm:text-3xl font-bold text-teal-400 mb-2">
                                    98%
                                </div>
                                <p class="text-sm sm:text-base text-gray-300">
                                    Client Satisfaction
                                </p>
                            </div>
                            <div class="bg-black/30 rounded-xl p-4">
                                <div class="text-xl sm:text-3xl font-bold text-blue-400 mb-2">
                                    140+
                                </div>
                                <p class="text-sm sm:text-base text-gray-300">
                                    Web Projects Delivered
                                </p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-check-circle text-teal-400"></i>
                                <span class="text-gray-300">Shopify, WooCommerce &amp; Headless Commerce</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-check-circle text-teal-400"></i>
                                <span class="text-gray-300">Custom Storefront Design &amp; Development</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-check-circle text-teal-400"></i>
                                <span class="text-gray-300">Conversion Rate Optimization (CRO)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="grid gap-8">
                    <div class="relative bg-white/5 rounded-2xl border border-teal-500/20 overflow-hidden p-6">
                        <div class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10"></div>
                        <div class="relative flex flex-col sm:flex-row items-start sm:items-center gap-6">
                            <div
                                class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-server text-2xl text-teal-400"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-white mb-2">
                                    API & Platform Integrations
                                </h3>
                                <p class="text-gray-300">
                                    Seamlessly integrate your store with CRMs, ERPs, payment
                                    gateways, and third-party tools to unlock automation and
                                    scalability.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="relative bg-white/5 rounded-2xl border border-teal-500/20 overflow-hidden p-6">
                        <div class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10"></div>
                        <div class="relative flex flex-col sm:flex-row items-start sm:items-center gap-6">
                            <div
                                class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-brain text-2xl text-teal-400"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-white mb-2">
                                    AI-Enhanced Shopping Experiences
                                </h3>
                                <p class="text-gray-300">
                                    Leverage AI-driven features like smart recommendations,
                                    dynamic pricing, and customer behavior analytics to
                                    elevate user engagement and drive more sales.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="relative bg-white/5 rounded-2xl border border-teal-500/20 overflow-hidden p-6">
                        <div class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10"></div>
                        <div class="relative flex flex-col sm:flex-row items-start sm:items-center gap-6">
                            <div
                                class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-vial text-2xl text-teal-400"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-white mb-2">
                                    eCommerce QA & Performance Testing
                                </h3>
                                <p class="text-gray-300">
                                    Ensure your site loads fast, performs across all devices,
                                    and meets security benchmarks with automated and manual
                                    testing workflows.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Our Services Section -->
    <section id="services" class="py-10 md:py-20 px-4 bg-black/30">
        <div class="container mx-auto">
            <div class="text-center mb-8 md:mb-16">
                <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Services</span>
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
                    E-Commerce Services Across All Platforms
                </h2>
                <p class="text-lg md:text-xl text-gray-300">
                    Comprehensive e-commerce for your business
                </p>
            </div>
            <div class="grid xl:grid-cols-2 gap-8">
                    <div
                        class="h-full group bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl border border-teal-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-teal-500/20 hover:to-blue-500/20 transition-all duration-500">
                        <div class="h-full flex flex-col sm:flex-row gap-8">
                            <div class="flex-1 flex flex-col gap-2 justify-between">
                                <div>
                                    <div
                                        class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 relative">
                                        <div
                                            class="absolute inset-0 bg-teal-400/20 rounded-2xl blur-lg group-hover:blur-xl transition-all">
                                        </div>
                                        <i class="fa-brands fa-shopify text-3xl text-teal-400 relative"></i>
                                    </div>
                                    <h3
                                        class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                                        E-Commerce Consulting
                                    </h3>
                                    <p class="text-gray-300">
                                        At Equitysoft Technologies, we help brands build
                                        scalable, result-driven eCommerce platforms with
                                        engaging user experiences that drive conversions and
                                        customer loyalty.
                                    </p>
                                </div>

                            </div>
                            <div class="sm:w-1/3">
                                <img class="w-full h-full rounded-xl object-cover app-service-images"
                                    src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/ecommerce-3.avif"
                                    alt="E-Commerce Consulting" />
                            </div>
                        </div>
                    </div>
    
                    <div
                        class="group h-full bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-2xl border border-blue-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-blue-500/20 hover:to-purple-500/20 transition-all duration-500">
                        <div class="h-full flex flex-col sm:flex-row gap-8">
                            <div class="flex-1 flex flex-col gap-2 justify-between">
                                <div>
                                    <div
                                        class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 relative">
                                        <div
                                            class="absolute inset-0 bg-blue-400/20 rounded-2xl blur-lg group-hover:blur-xl transition-all">
                                        </div>
                                        <i class="fa-solid fa-server text-3xl text-blue-400 relative"></i>
                                    </div>
                                    <h3
                                        class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-blue-400 transition-colors">
                                        Hosting & Infrastructure Management
                                    </h3>
                                    <p class="text-gray-300">
                                        Ensure high performance and uptime with our secure and
                                        optimized eCommerce hosting solutions backed by reliable
                                        infrastructure and proactive management.
                                    </p>
                                </div>

                            </div>
                            <div class="sm:w-1/3">
                                <img class="w-full h-full rounded-xl object-cover app-service-images"
                                    src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/ecommerce-4.avif"
                                    alt="Hosting & Infrastructure Management" />
                            </div>
                        </div>
                    </div>
                    <div
                        class="group h-full bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-2xl border border-purple-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-purple-500/20 hover:to-pink-500/20 transition-all duration-500">
                        <div class="h-full flex flex-col sm:flex-row gap-8">
                            <div class="flex-1 flex-col gap-2 justify-between">
                                <div>
                                    <div
                                        class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 relative">
                                        <div
                                            class="absolute inset-0 bg-purple-400/20 rounded-2xl blur-lg group-hover:blur-xl transition-all">
                                        </div>
                                        <i class="fa-solid fa-gear text-3xl text-purple-400 relative"></i>
                                    </div>
                                    <h3
                                        class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-purple-400 transition-colors">
                                        Manage & Maintain Applications
                                    </h3>
                                    <p class="text-gray-300">
                                        We provide continuous monitoring, updates, and
                                        maintenance to ensure your eCommerce applications run
                                        seamlessly across all channels and customer touchpoints.
                                    </p>
                                </div>

                            </div>
                            <div class="sm:w-1/3">
                                <img class="w-full h-full rounded-xl object-cover app-service-images"
                                    src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/ecommerce-5.avif"
                                    alt="Manage & Maintain Applications" />
                            </div>
                        </div>
                    </div>
                    <div
                        class="group bg-gradient-to-br from-pink-500/10 h-full to-red-500/10 rounded-2xl border border-pink-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-pink-500/20 hover:to-red-500/20 transition-all duration-500">
                        <div class="flex flex-col sm:flex-row gap-8 h-full">
                            <div class="flex-1 flex flex-col gap-2 justify-between">
                                <div>
                                    <div
                                        class="w-16 h-16 rounded-2xl bg-gradient-to-br from-pink-500/20 to-red-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 relative">
                                        <div
                                            class="absolute inset-0 bg-pink-400/20 rounded-2xl blur-lg group-hover:blur-xl transition-all">
                                        </div>
                                        <i class="fa-solid fa-user text-3xl text-pink-400 relative"></i>
                                    </div>
                                    <h3
                                        class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-pink-400 transition-colors">
                                        E-Commerce Audit
                                    </h3>
                                    <p class="text-gray-300">
                                        Maximize your site’s ROI with a comprehensive audit. We
                                        identify areas for improvement across performance,
                                        conversions, SEO, and user engagement.
                                    </p>
                                </div>
                            </div>
                            <div class="sm:w-1/3">
                                <img class="w-full h-full rounded-xl object-cover app-service-images"
                                    src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/ecommerce-6.avif"
                                    alt="E-Commerce Audit" />
                            </div>
                        </div>
                    </div>
                    <div
                        class="h-full group bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl border border-teal-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-teal-500/20 hover:to-blue-500/20 transition-all duration-500">
                        <div class="h-full flex flex-col sm:flex-row gap-8">
                            <div class="flex-1 flex flex-col gap-2 justify-between">
                                <div>
                                    <div
                                        class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 relative">
                                        <div
                                            class="absolute inset-0 bg-teal-400/20 rounded-2xl blur-lg group-hover:blur-xl transition-all">
                                        </div>
                                        <i class="fa-solid fa-upload text-3xl text-teal-400 relative"></i>
                                    </div>
                                    <h3
                                        class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                                        Migration & Upgrades
                                    </h3>
                                    <p class="text-gray-300">
                                        Looking to switch platforms or enhance functionality? We
                                        provide smooth migrations and version upgrades without
                                        affecting your store’s performance or SEO.
                                    </p>
                                </div>

                            </div>
                            <div class="sm:w-1/3">
                                <img class="w-full h-full rounded-xl object-cover app-service-images"
                                    src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/ecommerce-8.avif"
                                    alt="Migration & Upgrades" />
                            </div>
                        </div>
                    </div>
                    <div
                        class="group h-full bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-2xl border border-blue-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-blue-500/20 hover:to-purple-500/20 transition-all duration-500">
                        <div class="h-full flex flex-col sm:flex-row gap-8">
                            <div class="flex-1 flex flex-col gap-2 justify-between">
                                <div>
                                    <div
                                        class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 relative">
                                        <div
                                            class="absolute inset-0 bg-blue-400/20 rounded-2xl blur-lg group-hover:blur-xl transition-all">
                                        </div>
                                        <i class="fa-solid fa-handshake text-3xl text-blue-400 relative"></i>
                                    </div>
                                    <h3
                                        class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-blue-400 transition-colors">
                                        Integration
                                    </h3>
                                    <p class="text-gray-300">
                                        Expand your store’s capabilities with third-party
                                        integrations – from CRMs and ERPs to payment gateways,
                                        logistics, and marketing tools – for streamlined
                                        operations and market growth.
                                    </p>
                                </div>
                            </div>
                            <div class="sm:w-1/3">
                                <img class="w-full h-full rounded-xl object-cover app-service-images"
                                    src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/ecommerce-9.avif"
                                    alt="Integration" />
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </section>
    <!-- First CTA Section -->
    <section id="cta-1" class="py-10 md:py-20 px-4">
        <div class="container mx-auto">
            <div
                class="bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-2xl p-8 sm:p-12 relative overflow-hidden">
                <div
                    class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
                </div>
                <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
                    <div class="lg:w-2/3">
                        <h2 class="text-xl md:text-2xl lg:text-4xl font-bold text-white mb-4 heading">
                            Ready to Launch or Level Up Your Online Store?
                        </h2>
                        <!-- <p class="text-lg md:text-xl text-gray-300">
                  Get a free consultation and project estimate tailored to your
                  needs
                </p> -->
                    </div>
                    <div class="flex flex-wrap gap-4">
                        <a href="<?php echo get_site_url(); ?>/contact-us/">
                            <button
                                class="px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold hover:shadow-xl hover:shadow-teal-500/20 transition-all">
                                Schedule Consultation
                            </button>
                        </a>
                        <!-- <button
                  class="px-8 py-4 border-2 border-teal-500/50 rounded-xl text-white font-semibold hover:bg-teal-500/10 transition-all"
                >
                  View Portfolio
                </button> -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Industries Section -->
    <section id="industries" class="py-10 md:py-20 px-4 bg-black/30">
        <div class="container mx-auto">
            <div class="text-center mb-8 md:mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
                    Industries Transformed with Our Custom Web App Development
                    Expertise
                </h2>
                <p class="text-xl text-gray-300">
                    Specialized app solutions for diverse sectors
                </p>
            </div>
            <!-- Swiper Container -->
            <div class="swiper industries-swiper h-fit py-8">
                <div class="swiper-wrapper h-fit">
                    <!-- Slide Item Start -->
                    <div class="swiper-slide">
                        <div
                            class="bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group flex flex-col gap-4 justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-shopping-cart text-3xl text-teal-400"></i>
                                </div>
                                <h3 class="text-lg md:text-xl font-semibold text-white mb-4">
                                    E-Commerce
                                </h3>
                                <p class="text-gray-300">
                                    We build mobile shopping solutions that offer smooth user
                                    experiences with secure payment integration. From custom
                                    shopping apps to marketplaces and payment gateways, our
                                    solutions drive conversions.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Shopping
                                    Apps</span>
                                <span
                                    class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Marketplace</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Payment
                                    Gateway</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div
                            class="bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group flex flex-col gap-4 justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-heart-pulse text-3xl text-teal-400"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-white mb-4">
                                    Healthcare
                                </h3>
                                <p class="text-gray-300">
                                    Our healthcare apps are HIPAA-compliant and designed for
                                    telemedicine, patient care, and digital health records. We
                                    help medical providers deliver efficient, secure, and
                                    accessible wellness services.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Telemedicine</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Patient
                                    Care</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Health
                                    Records</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div
                            class="bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group flex flex-col gap-4 justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-graduation-cap text-3xl text-teal-400"></i>
                                </div>
                                <h3 class="text-lg md:text-xl font-semibold text-white mb-4">
                                    Education
                                </h3>
                                <p class="text-gray-300">
                                    We create interactive and user-friendly educational
                                    platforms for modern learning environments. Whether it’s
                                    e-learning, course management, or student portals, our
                                    solutions support educators and learners alike.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">E-Learning</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Course
                                    Management</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Student
                                    Portal</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div
                            class="bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group flex flex-col gap-4 justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-shopping-cart text-3xl text-teal-400"></i>
                                </div>
                                <h3 class="text-lg md:text-xl font-semibold text-white mb-4">
                                    FinTech
                                </h3>
                                <p class="text-gray-300">
                                    Our secure and robust financial applications support
                                    mobile banking, digital wallets, and investment tracking.
                                    We help financial institutions and startups streamline
                                    operations and enhance user trust.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Mobile
                                    Banking</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Digital
                                    Wallet</span>
                                <span
                                    class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Investment</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div
                            class="bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group flex flex-col gap-4 justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-shopping-cart text-3xl text-teal-400"></i>
                                </div>
                                <h3 class="text-lg md:text-xl font-semibold text-white mb-4">
                                    Social Media
                                </h3>
                                <p class="text-gray-300">
                                    We develop dynamic platforms for social networking,
                                    content sharing, and real-time messaging. Our apps connect
                                    communities and support scalable digital engagement.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Social
                                    Network</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Content
                                    Sharing</span>
                                <span
                                    class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Messaging</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div
                            class="bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group flex flex-col gap-4 justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-shopping-cart text-3xl text-teal-400"></i>
                                </div>
                                <h3 class="text-lg md:text-xl font-semibold text-white mb-4">
                                    Gaming & Entertainment
                                </h3>
                                <p class="text-gray-300">
                                    Our team creates engaging gaming and entertainment apps
                                    tailored for all age groups. With stunning visuals and
                                    seamless performance, we turn ideas into addictive
                                    experiences.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Gaming
                                    Apps</span>
                                <span
                                    class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Entertainment</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Future
                                    Gaming</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div
                            class="bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group flex flex-col gap-4 justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-dumbbell text-3xl text-teal-400"></i>
                                </div>
                                <h3 class="text-lg md:text-xl font-semibold text-white mb-4">
                                    Fitness & Wellness
                                </h3>
                                <p class="text-gray-300">
                                    Apps designed to promote healthy living with workout
                                    tracking, fitness coaching, diet planning, and wellness
                                    monitoring for individuals and gyms.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Fitness
                                    Apps</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Wellness
                                    Tracker</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Personal
                                    Training</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div
                            class="bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group flex flex-col gap-4 justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-building text-3xl text-teal-400"></i>
                                </div>
                                <h3 class="text-lg md:text-xl font-semibold text-white mb-4">
                                    Real Estate
                                </h3>
                                <p class="text-gray-300">
                                    Powerful apps for property listing, virtual tours, agent
                                    management, and seamless buying, selling, and renting
                                    experiences.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Property
                                    Listing</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Virtual
                                    Tours</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Agent
                                    Management</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div
                            class="bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group flex flex-col gap-4 justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-van-shuttle text-3xl text-teal-400"></i>
                                </div>
                                <h3 class="text-lg md:text-xl font-semibold text-white mb-4">
                                    Travel
                                </h3>
                                <p class="text-gray-300">
                                    Feature-rich travel apps for booking, itinerary
                                    management, travel planning, and personalized experiences
                                    for modern travelers.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Travel
                                    Booking</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Trip
                                    Planner</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Itinerary
                                    Management</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div
                            class="bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group flex flex-col gap-4 justify-between h-full">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-truck text-3xl text-teal-400"></i>
                                </div>
                                <h3 class="text-lg md:text-xl font-semibold text-white mb-4">
                                    Logistics
                                </h3>
                                <p class="text-gray-300">
                                    Efficient logistics apps for real-time tracking, fleet
                                    management, inventory control, and supply chain
                                    optimization.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Fleet
                                    Management</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Real-Time
                                    Tracking</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Supply
                                    Chain</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div
                            class="bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group flex flex-col gap-4 justify-between h-full">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-truck-fast text-3xl text-teal-400"></i>
                                </div>
                                <h3 class="text-lg md:text-xl font-semibold text-white mb-4">
                                    On-Demand Services
                                </h3>
                                <p class="text-gray-300">
                                    Dynamic on-demand apps for services like food delivery,
                                    ride-sharing, home services, and more fast, reliable, and
                                    scalable.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Food
                                    Delivery</span>
                                <span
                                    class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Ride-Sharing</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Home
                                    Services</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div
                            class="bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-white/10 transition-all group flex flex-col gap-4 justify-between h-full">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-truck-fast text-3xl text-teal-400"></i>
                                </div>
                                <h3 class="text-lg md:text-xl font-semibold text-white mb-4">
                                    Government
                                </h3>
                                <p class="text-gray-300">
                                    Secure, citizen-centric apps for public service delivery,
                                    e-governance, resource management, and community
                                    engagement.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">E-Governance</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Public
                                    Services</span>
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Citizen
                                    Engagement</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end items-center gap-4 mt-4">
                    <div
                        class="custom-swiper-button-prev select-none flex items-center justify-center hover:bg-white/10 text-white text-xl rounded-full w-12 h-12 border border-white/10">
                        <i class="fas fa-chevron-left"></i>
                    </div>
                    <div
                        class="custom-swiper-button-next select-none flex items-center justify-center hover:bg-white/10 text-white text-xl rounded-full w-12 h-12 border border-white/10">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Swiper.js CDN -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

        <!-- Initialize Swiper -->
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const servicesSwiper = new Swiper(".industries-swiper", {
                    // Default parameters
                    slidesPerView: 1,
                    spaceBetween: 24,
                    grabCursor: true,
                    loop: true,
                    // autoplay: {
                    //   delay: 3000,
                    //   disableOnInteraction: false,
                    //   loop: true,
                    // },
                    // Navigation arrows
                    navigation: {
                        nextEl: ".custom-swiper-button-next",
                        prevEl: ".custom-swiper-button-prev",
                    },

                    // Responsive breakpoints
                    breakpoints: {
                        640: {
                            slidesPerView: 1.5,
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
                        1440: {
                            slidesPerView: 4,
                            spaceBetween: 24,
                        },
                    },
                });
            });
        </script>
    </section>
    <!-- Tools & Frameworks Section -->
    <section id="tools-frameworks" class="py-10 md:py-20 px-4">
        <div class="container mx-auto">
            <div class="text-center mb-8 md:mb-16">
                <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Technology
                    Stack</span>
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
                    Tools &amp; Technologies
                </h2>
                <p class="text-lg md:text-xl text-gray-300">
                    Cutting-edge technologies for exceptional web experiences
                </p>
            </div>
            <div class="grid lg:grid-cols-2 gap-8">
                <div class="space-y-8">
                    <div class="bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8">
                        <h3 class="text-xl md:text-2xl font-semibold text-white mb-6">
                            Web Development
                        </h3>
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <i class="fa-brands fa-react text-3xl text-teal-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            React
                                        </h4>
                                        <p class="text-sm text-gray-400">Faster Web Apps</p>
                                    </div>
                                </div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div
                                        class="h-full w-[95%] bg-gradient-to-r from-teal-500 to-blue-500 group-hover:animate-pulse">
                                    </div>
                                </div>
                            </div>
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <i class="fa-solid fa-n text-3xl text-teal-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            Next.Js
                                        </h4>
                                        <p class="text-sm text-gray-400"><a href="https://equitysofttechnologies.com/uk/portfolio/millionlogics-digital-upgrade-seo-optimization-and-enhanced-user-experience/" class="text-blue-400 font-bold">SEO Optimization</a></p>
                                    </div>
                                </div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div
                                        class="h-full w-[90%] bg-gradient-to-r from-teal-500 to-blue-500 group-hover:animate-pulse">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8">
                        <h3 class="text-xl md:text-2xl font-semibold text-white mb-6">
                            Languages
                        </h3>
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <i class="fa-brands fa-js text-3xl text-teal-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            JavaScript
                                        </h4>
                                        <p class="text-sm text-gray-400">
                                            Flexible &amp; Popular
                                        </p>
                                    </div>
                                </div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div
                                        class="h-full w-[88%] bg-gradient-to-r from-teal-500 to-blue-500 group-hover:animate-pulse">
                                    </div>
                                </div>
                            </div>
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <i class="fa-solid fa-t text-3xl text-teal-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            TypeScript
                                        </h4>
                                        <p class="text-sm text-gray-400">
                                            Efficient &amp; Structured
                                        </p>
                                    </div>
                                </div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div
                                        class="h-full w-[85%] bg-gradient-to-r from-teal-500 to-blue-500 group-hover:animate-pulse">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8">
                        <h3 class="text-xl md:text-2xl font-semibold text-white mb-6">
                            Design Tools
                        </h3>
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <i class="fa-brands fa-figma text-3xl text-teal-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            Figma
                                        </h4>
                                        <p class="text-sm text-gray-400">Hi-fi design</p>
                                    </div>
                                </div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div
                                        class="h-full w-[88%] bg-gradient-to-r from-teal-500 to-blue-500 group-hover:animate-pulse">
                                    </div>
                                </div>
                            </div>
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <!-- <i class="fa-solid fa-a text-3xl text-teal-400"></i> -->
                                        <svg width="50" height="50" viewBox="0 0 50 50" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect width="50" height="50" rx="5" fill="#0D9488" fill-opacity="0.2" />
                                            <path
                                                d="M21.4672 29.9135H14.515L13.0946 34.324C13.0572 34.4922 12.9077 34.6044 12.7395 34.5857H9.22605C9.02047 34.5857 8.96441 34.4735 9.02047 34.2493L15.0383 16.9997C15.0943 16.8128 15.1504 16.6446 15.2251 16.4203C15.2999 16.0279 15.3373 15.6167 15.3373 15.2056C15.3186 15.1121 15.3933 15.0187 15.4868 15H15.5429H20.3272C20.458 15 20.5514 15.0561 20.5701 15.1495L27.3915 34.2119C27.4476 34.4175 27.3915 34.5109 27.2046 34.5109H23.2987C23.1679 34.5296 23.037 34.4362 22.9997 34.3053L21.4672 29.8201V29.9135ZM15.5989 26.1945H20.3459C20.2337 25.802 20.0842 25.3348 19.916 24.8489C19.7478 24.3443 19.5796 23.8023 19.4114 23.2417C19.2245 22.6623 19.0563 22.1017 18.8694 21.5223C18.6826 20.943 18.5144 20.401 18.3649 19.859C18.2153 19.3358 18.0845 18.8499 17.9537 18.4013H17.9163C17.7481 19.2049 17.5425 20.0085 17.2809 20.8122C17.0006 21.7092 16.7202 22.6436 16.4212 23.5781C16.1783 24.5312 15.8792 25.4096 15.5989 26.1945Z"
                                                fill="#2DD4BF" />
                                            <path
                                                d="M38.399 28.2328H32.4746C32.5494 28.8121 32.7363 29.3915 33.054 29.896C33.3904 30.4006 33.8576 30.7931 34.4183 31.0174C35.1658 31.3351 35.9881 31.5033 36.8104 31.4846C37.4645 31.4659 38.1186 31.4098 38.7541 31.279C39.3334 31.2043 39.8941 31.0547 40.4174 30.8492C40.5108 30.7744 40.5669 30.8118 40.5669 30.9987V33.858C40.5669 33.9328 40.5482 34.0075 40.5295 34.0823C40.4921 34.1384 40.4547 34.1757 40.3987 34.2131C39.8006 34.4748 39.1839 34.6616 38.5298 34.7738C37.6514 34.942 36.7731 35.0167 35.876 34.998C34.4556 34.998 33.2596 34.7738 32.2877 34.3439C31.372 33.9515 30.5684 33.3348 29.933 32.5685C29.3349 31.8397 28.9051 31.0174 28.6434 30.1203C28.3818 29.2419 28.251 28.3262 28.251 27.3918C28.251 26.3826 28.4005 25.3921 28.7182 24.4203C29.0172 23.4859 29.4844 22.6262 30.1199 21.8599C30.7366 21.1124 31.5028 20.5144 32.3812 20.0845C33.2596 19.6547 34.3061 19.5052 35.5022 19.5052C36.4927 19.4865 37.4832 19.6734 38.399 20.0845C39.1652 20.4209 39.838 20.9255 40.3613 21.5796C40.8472 22.215 41.2397 22.9252 41.4826 23.7101C41.7256 24.4577 41.8377 25.2239 41.8377 25.9901C41.8377 26.4387 41.819 26.8311 41.8003 27.1862C41.7629 27.5413 41.7443 27.8029 41.7256 27.9711C41.7069 28.1019 41.5947 28.2141 41.4639 28.2141C41.3518 28.2141 41.1462 28.2328 40.8472 28.2515C40.5482 28.2888 40.1931 28.3075 39.7633 28.3075C39.3334 28.3075 38.8849 28.2328 38.399 28.2328ZM32.4746 25.5042H36.418C36.9039 25.5042 37.259 25.5042 37.4832 25.4855C37.6327 25.4668 37.7822 25.4295 37.9131 25.336V25.1491C37.9131 24.9062 37.8757 24.6819 37.8009 24.4577C37.4645 23.4111 36.474 22.7009 35.3714 22.7383C34.3435 22.6822 33.3717 23.2242 32.8858 24.1586C32.6615 24.5885 32.5307 25.037 32.4746 25.5042Z"
                                                fill="#2DD4BF" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            After Effects
                                        </h4>
                                        <p class="text-sm text-gray-400">Motion Graphics</p>
                                    </div>
                                </div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div
                                        class="h-full w-[85%] bg-gradient-to-r from-teal-500 to-blue-500 group-hover:animate-pulse">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="space-y-8">
                    <div class="bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8">
                        <h3 class="text-xl md:text-2xl font-semibold text-white mb-6">
                            Backend &amp; Cloud
                        </h3>
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <i class="fa-brands fa-aws text-3xl text-teal-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            AWS
                                        </h4>
                                        <p class="text-sm text-gray-400">Cloud Services</p>
                                    </div>
                                </div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div
                                        class="h-full w-[92%] bg-gradient-to-r from-teal-500 to-blue-500 group-hover:animate-pulse">
                                    </div>
                                </div>
                            </div>
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <i class="fa-brands fa-node-js text-3xl text-teal-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            Node.js
                                        </h4>
                                        <p class="text-sm text-gray-400">Backend</p>
                                    </div>
                                </div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div
                                        class="h-full w-[87%] bg-gradient-to-r from-teal-500 to-blue-500 group-hover:animate-pulse">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8">
                        <h3 class="text-xl md:text-2xl font-semibold text-white mb-6">
                            Database &amp; Storage
                        </h3>
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <i class="fa-solid fa-fire text-3xl text-teal-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            Firebase
                                        </h4>
                                        <p class="text-sm text-gray-400">Real-time DB</p>
                                    </div>
                                </div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div
                                        class="h-full w-[94%] bg-gradient-to-r from-teal-500 to-blue-500 group-hover:animate-pulse">
                                    </div>
                                </div>
                            </div>
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <i class="fa-solid fa-database text-3xl text-teal-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            MySQL
                                        </h4>
                                        <p class="text-sm text-gray-400">SQL DB</p>
                                    </div>
                                </div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div
                                        class="h-full w-[89%] bg-gradient-to-r from-teal-500 to-blue-500 group-hover:animate-pulse">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8">
                        <h3 class="text-xl md:text-2xl font-semibold text-white mb-6">
                            Quality Assuarance
                        </h3>
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <!-- <i class="fa-solid fa-p text-3xl text-teal-400"></i> -->
                                        <svg width="50" height="50" viewBox="0 0 50 50" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect width="50" height="50" rx="5" fill="#0D9488" fill-opacity="0.2" />
                                            <path
                                                d="M23.0113 26.513C22.9509 26.513 22.9107 26.4929 22.8704 26.4526L20.4549 24.0573C20.3744 23.9768 20.3744 23.856 20.4549 23.7755C28.9495 15.2813 29.8352 16.0865 31.6267 17.6967C31.6669 17.737 31.6871 17.7773 31.6871 17.8376C31.6871 17.898 31.6669 17.9383 31.6267 17.9785L23.1321 26.4526C23.112 26.4929 23.0516 26.513 23.0113 26.513ZM20.8978 23.9164L23.0113 26.0299L31.2039 17.8376C29.7144 16.5092 28.7079 16.1066 20.8978 23.9164Z"
                                                fill="#2DD4BF" />
                                            <path
                                                d="M25.4472 28.9479C25.3868 28.9479 25.3466 28.9278 25.3063 28.8875L22.9914 26.5727C22.9512 26.5325 22.9512 26.4922 22.9512 26.4318C22.9512 26.3714 22.9713 26.3312 23.0116 26.2909L31.5061 17.7967C31.5866 17.7162 31.7074 17.7162 31.7879 17.7967C32.3113 18.2798 32.5931 18.9642 32.573 19.6687C32.5327 21.9029 29.9964 24.741 25.6082 28.8875C25.5478 28.9278 25.4875 28.9479 25.4472 28.9479ZM23.4141 26.4318C24.7024 27.7402 25.2459 28.2635 25.4472 28.4648C28.8289 25.2442 32.11 21.9432 32.1301 19.6687C32.1502 19.1453 31.949 18.622 31.6068 18.2194L23.4141 26.4318Z"
                                                fill="#2DD4BF" />
                                            <path
                                                d="M18.7245 26.7947C18.4226 26.7947 18.2012 26.5532 18.2012 26.2513C18.2012 26.1104 18.2616 25.9695 18.3622 25.8688L20.4154 23.8157C20.5362 23.7151 20.6972 23.7151 20.818 23.8157L22.529 25.5266C22.6497 25.6273 22.6497 25.8084 22.529 25.9292C22.4887 25.9695 22.4484 25.9896 22.3881 26.0097L18.8453 26.7746C18.8051 26.7746 18.7648 26.7947 18.7245 26.7947ZM20.5966 24.1982L18.6239 26.1707C18.5836 26.211 18.5635 26.2714 18.6038 26.3318C18.6239 26.3922 18.6843 26.4123 18.7447 26.3922L22.066 25.6675L20.5966 24.1982Z"
                                                fill="#2DD4BF" />
                                            <path
                                                d="M33.7415 18.9242C31.8293 18.9242 30.2793 17.3743 30.2793 15.4621C30.2793 13.5499 31.8293 12 33.7415 12C34.6272 12 35.4928 12.3422 36.1369 12.9662C36.1772 13.0064 36.1973 13.0467 36.1973 13.1071C36.1973 13.1675 36.1772 13.2077 36.1369 13.248L33.4195 15.9653L35.5532 18.0989C35.6337 18.1794 35.6337 18.3002 35.5532 18.3807C35.533 18.4009 35.533 18.4009 35.5129 18.421C34.9895 18.743 34.3655 18.9242 33.7415 18.9242ZM33.7415 12.4227C32.0507 12.4227 30.6819 13.7914 30.702 15.4822C30.702 17.173 32.0708 18.5418 33.7617 18.5216C34.2246 18.5216 34.6876 18.421 35.1103 18.1996L32.9967 16.1062C32.9565 16.0659 32.9364 16.0257 32.9364 15.9653C32.9364 15.9049 32.9565 15.8647 32.9967 15.8244L35.6941 13.1272C35.1506 12.6642 34.4662 12.4227 33.7415 12.4227Z"
                                                fill="#2DD4BF" />
                                            <path
                                                d="M35.4316 18.4617C35.3712 18.4617 35.3309 18.4416 35.2907 18.4013L32.9959 16.1067C32.9557 16.0664 32.9355 16.0262 32.9355 15.9658C32.9355 15.9054 32.9557 15.8651 32.9959 15.8249L35.8543 12.9666C35.9348 12.8861 36.0556 12.8861 36.1361 12.9666L36.1965 13.0069C37.5451 14.3555 37.5451 16.5294 36.2166 17.8981C36.0153 18.0994 35.7939 18.2806 35.5524 18.4214C35.492 18.4416 35.4517 18.4617 35.4316 18.4617ZM33.4186 15.9658L35.4517 17.9988C35.6127 17.8981 35.7738 17.7572 35.8945 17.6364C37.0419 16.4891 37.1023 14.6172 35.9952 13.4095L33.4186 15.9658Z"
                                                fill="#2DD4BF" />
                                            <path
                                                d="M23.7565 27.2366C23.6962 27.2366 23.6559 27.2165 23.6156 27.1763L22.3475 25.9082C22.267 25.8276 22.267 25.7069 22.3475 25.6264L29.9362 18.0379C30.4998 17.4743 31.4057 17.4743 31.9693 18.0379C32.5329 18.6015 32.5329 19.5073 31.9693 20.0709C31.9492 20.091 31.929 20.1112 31.9089 20.1313L23.8773 27.1763C23.8572 27.2165 23.8169 27.2366 23.7565 27.2366ZM22.7903 25.7673L23.7767 26.7536L31.6673 19.8294C32.1102 19.4671 32.1504 18.8028 31.7881 18.36C31.4258 17.9172 30.7615 17.8769 30.3187 18.2392C30.2986 18.2593 30.2784 18.2795 30.2382 18.2996L22.7903 25.7673Z"
                                                fill="#2DD4BF" />
                                            <path
                                                d="M16.5307 36.7579C16.3697 36.7579 16.2086 36.6975 16.108 36.5768L13.9139 34.3828C13.8736 34.3425 13.8535 34.3022 13.8535 34.2419C13.8535 34.1815 13.8736 34.1412 13.9139 34.101L21.1403 26.8748C21.1806 26.8346 21.241 26.8145 21.2812 26.8145L23.7772 26.8547C23.8376 26.8547 23.8779 26.8748 23.9181 26.9151L25.609 28.6059C25.6493 28.6461 25.6694 28.7065 25.6694 28.7669C25.6694 28.8273 25.6493 28.8676 25.5889 28.9078L25.448 29.0286C23.3143 30.9005 20.4157 32.7725 16.8125 34.5639L17.1547 35.993C17.2151 36.2547 17.0943 36.5365 16.8528 36.6774C16.732 36.7378 16.6314 36.7579 16.5307 36.7579ZM14.3165 34.2419L16.3898 36.295C16.4502 36.3956 16.571 36.4359 16.6716 36.3755C16.7723 36.3151 16.8125 36.1943 16.7521 36.0937L16.4099 34.6444C16.3697 34.4633 16.4502 34.3022 16.6112 34.2217C20.1741 32.4303 23.0526 30.5785 25.1662 28.7468L23.6766 27.2573L21.3617 27.217L14.3165 34.2419Z"
                                                fill="#2DD4BF" />
                                            <path
                                                d="M16.611 37.0005L12.4845 36.7187C12.1825 36.6986 11.9813 36.4369 12.0014 36.135C12.0215 36.0142 12.0618 35.8934 12.1624 35.8129L13.8935 34.0819C13.9741 34.0014 14.0948 34.0014 14.1753 34.0819L16.7519 36.6583C16.8123 36.7187 16.8324 36.7992 16.7921 36.8797C16.7519 36.9602 16.6915 37.0005 16.611 37.0005ZM14.0344 34.5247L12.4442 36.1148C12.3838 36.1551 12.3838 36.2557 12.4442 36.296C12.4644 36.3161 12.4845 36.3363 12.5247 36.3363L16.0876 36.5778L14.0344 34.5247Z"
                                                fill="#2DD4BF" />
                                            <path
                                                d="M20.5363 27.941C20.4155 27.941 20.335 27.8403 20.335 27.7397C20.335 27.6793 20.3551 27.639 20.3953 27.5988L22.3479 25.6463C22.4284 25.5658 22.5492 25.5658 22.6297 25.6463L23.8978 26.9144C23.9582 26.9748 23.9784 27.0352 23.9582 27.1157C23.9381 27.1761 23.8777 27.2365 23.7972 27.2566L20.5765 27.941C20.5564 27.941 20.5363 27.941 20.5363 27.941ZM22.4888 26.069L21.1603 27.3975L23.3342 26.9345L22.4888 26.069Z"
                                                fill="#2DD4BF" />
                                            <path
                                                d="M21.4827 27.7397C21.2009 27.7397 20.9795 27.5183 20.9795 27.2365C20.9795 27.0956 21.0399 26.9748 21.1204 26.8742L22.3483 25.6463C22.4288 25.5658 22.5496 25.5658 22.6301 25.6463L23.8982 26.9144C23.9586 26.9748 23.9788 27.0352 23.9586 27.1157C23.9385 27.1761 23.8781 27.2365 23.7976 27.2566L21.5834 27.7397C21.5431 27.7397 21.5029 27.7397 21.4827 27.7397ZM22.4892 26.069L21.4022 27.156C21.3619 27.1962 21.3619 27.2365 21.3821 27.2767C21.4022 27.317 21.4425 27.3371 21.5029 27.3371L23.3547 26.9345L22.4892 26.069Z"
                                                fill="#2DD4BF" />
                                            <path
                                                d="M36.075 15.1006C36.0347 14.9798 35.8938 14.9194 35.7731 14.9597C35.6523 14.9999 35.5919 15.1408 35.6322 15.2616C35.6322 15.2817 35.6523 15.3019 35.6523 15.322C35.7731 15.5635 35.7328 15.8655 35.5718 16.0869C35.4912 16.1875 35.5114 16.3284 35.5919 16.4089C35.6925 16.4894 35.8334 16.4693 35.914 16.3687C36.2159 15.9862 36.2763 15.5032 36.075 15.1006Z"
                                                fill="#2DD4BF" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            Postman
                                        </h4>
                                        <p class="text-sm text-gray-400">Test API</p>
                                    </div>
                                </div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div
                                        class="h-full w-[94%] bg-gradient-to-r from-teal-500 to-blue-500 group-hover:animate-pulse">
                                    </div>
                                </div>
                            </div>
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <!-- <i class="fa-solid fa-vial text-3xl text-teal-400"></i> -->
                                        <svg width="50" height="50" viewBox="0 0 50 50" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect width="50" height="50" rx="5" fill="#0D9488" fill-opacity="0.2" />
                                            <path
                                                d="M29.0988 28.6109C29.0832 28.6102 29.0652 28.6102 29.0473 28.6102C28.1676 28.6102 27.4418 29.2727 27.3426 30.1258L27.3418 30.1336C27.3418 30.1352 27.3418 30.1375 27.3418 30.1398C27.3418 30.1719 27.3684 30.1984 27.4004 30.1984H30.8098C30.8418 30.1984 30.8684 30.1719 30.8684 30.1398C30.8684 30.1375 30.8684 30.1359 30.8684 30.1336C30.7988 29.2758 30.0855 28.6062 29.216 28.6062C29.1754 28.6062 29.1348 28.6078 29.0941 28.6109H29.0988ZM32.6957 31.2937C32.6957 31.3977 32.6121 31.4812 32.5082 31.4812H27.4293C27.3973 31.4812 27.3707 31.5078 27.3707 31.5398C27.3707 31.5422 27.3707 31.5437 27.3707 31.5461C27.5355 32.4633 28.3277 33.1508 29.2809 33.1508C29.3324 33.1508 29.3832 33.1484 29.434 33.1445L29.4269 33.1453C30.0879 33.1273 30.6949 32.9102 31.1941 32.5531L31.1848 32.5594C31.216 32.5344 31.2566 32.5195 31.3004 32.5195C31.3637 32.5195 31.4199 32.5516 31.4543 32.5992L32.0754 33.5078C32.0957 33.5375 32.1074 33.575 32.1074 33.6141C32.1074 33.675 32.0793 33.7297 32.0348 33.7648C31.2863 34.3148 30.3465 34.6453 29.3293 34.6453C29.2879 34.6453 29.2465 34.6445 29.2051 34.6437H29.2113C29.1512 34.6477 29.0801 34.6492 29.009 34.6492C26.9996 34.6492 25.3715 33.0203 25.3715 31.0117C25.3715 30.9602 25.3723 30.9094 25.3746 30.8586V30.8656C25.3738 30.8336 25.373 30.7969 25.373 30.7594C25.373 28.7406 27.0098 27.1039 29.0285 27.1039C29.0519 27.1039 29.0746 27.1039 29.098 27.1047H29.0949C29.0996 27.1047 29.1059 27.1047 29.1113 27.1047C31.098 27.1047 32.709 28.7156 32.709 30.7023C32.709 30.8281 32.7027 30.9516 32.6902 31.0742L32.6918 31.0586L32.6957 31.2937ZM20.5527 34.6445C20.4785 34.6484 20.3918 34.65 20.3043 34.65C18.8785 34.65 17.5785 34.1148 16.5934 33.2336L16.5988 33.2383C16.5668 33.2008 16.5473 33.1516 16.5473 33.0977C16.5473 33.0437 16.5668 32.9945 16.5996 32.957L17.4605 31.75C17.5004 31.6945 17.5645 31.6586 17.6371 31.6586C17.6934 31.6586 17.7441 31.6797 17.7824 31.7148C18.5355 32.4156 19.5496 32.8453 20.6629 32.8453C20.6676 32.8453 20.6723 32.8453 20.677 32.8453H20.6762C21.8066 32.8453 22.3574 32.3242 22.3574 31.7734C22.3574 30.0633 16.7926 31.2344 16.7926 27.5969C16.7926 25.9859 18.1863 24.668 20.4598 24.668C20.5176 24.6656 20.5855 24.6648 20.6535 24.6648C21.9566 24.6648 23.1535 25.1234 24.0894 25.8883L24.0801 25.8805C24.1152 25.9187 24.1371 25.9703 24.1371 26.0266C24.1371 26.0828 24.1152 26.1344 24.0801 26.1734L23.1957 27.3453C23.1559 27.3969 23.0934 27.4305 23.0238 27.4305C22.9707 27.4305 22.923 27.4117 22.8848 27.3805C22.1754 26.8109 21.2645 26.4664 20.273 26.4664C20.2621 26.4664 20.252 26.4664 20.241 26.4664H20.2426C19.3582 26.4664 18.866 26.8586 18.866 27.4391C18.866 28.9734 24.4191 27.9484 24.4191 31.5391C24.4246 33.3078 23.1652 34.6437 20.5527 34.6437V34.6445ZM36.409 17.1711L29.1691 25.2961C29.1285 25.3383 29.0715 25.3648 29.0082 25.3648C28.9449 25.3648 28.8879 25.3383 28.8473 25.2961L25.1512 21.4883C25.1215 21.4508 25.1035 21.4031 25.1035 21.3508C25.1035 21.2984 25.1215 21.2508 25.1512 21.2125L26.3519 19.643C26.3926 19.5883 26.4574 19.5531 26.5309 19.5531C26.6043 19.5531 26.6684 19.5883 26.709 19.6422L26.7098 19.643L28.766 21.9336C28.8066 21.9797 28.8668 22.0086 28.9332 22.0086C28.9996 22.0086 29.059 21.9797 29.0996 21.9336L34.8988 14.0313C34.9152 14.0063 34.9254 13.9758 34.9254 13.943C34.9254 13.8586 34.859 13.7898 34.7762 13.7852H14.484C14.3902 13.7852 14.3145 13.8609 14.3145 13.9547V37.0453C14.3145 37.1391 14.3902 37.2148 14.484 37.2148H36.5144C36.6082 37.2148 36.684 37.1391 36.684 37.0453V17.2992C36.6855 17.2914 36.6863 17.2828 36.6863 17.2742C36.6863 17.1867 36.6152 17.1164 36.5285 17.1164C36.4809 17.1164 36.4387 17.1375 36.4098 17.1703L36.409 17.1711Z"
                                                fill="#2DD4BF" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            Selenium
                                        </h4>
                                        <p class="text-sm text-gray-400">Automation</p>
                                    </div>
                                </div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div
                                        class="h-full w-[89%] bg-gradient-to-r from-teal-500 to-blue-500 group-hover:animate-pulse">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Leading E-Commerce Platforms Section -->
    <section id="services" class="pt-10 md:pt-20 px-4 bg-black/30">
        <div class="container mx-auto">
            <div class="text-center mb-8 md:mb-16">
                <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Development
                    Expertise</span>
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
                    Our Development Expertise Across Leading eCommerce Platforms
                </h2>
                <p class="text-lg md:text-xl text-gray-300">
                    Custom solutions built for performance, scalability, and seamless
                    shopping experiences.
                </p>
            </div>
            <div class="grid xl:grid-cols-2 gap-8">
                <div
                    class="h-full group bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl border border-teal-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-teal-500/20 hover:to-blue-500/20 transition-all duration-500">
                    <div class="h-full flex flex-col sm:flex-row gap-8">
                        <div class="flex-1 flex flex-col justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 relative">
                                    <div
                                        class="absolute inset-0 bg-teal-400/20 rounded-2xl blur-lg group-hover:blur-xl transition-all">
                                    </div>
                                    <i class="fa-brands fa-shopify text-3xl text-teal-400 relative"></i>
                                </div>
                                <h3
                                    class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                                    Shopify
                                </h3>
                                <p class="text-gray-300">
                                    We create sleek, high-converting Shopify stores that are
                                    easy to manage, mobile-friendly, and fully scalable. From
                                    theme customization to app integrations, we ensure your
                                    store not only looks stunning but also performs at its
                                    peak.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="group h-full bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-2xl border border-blue-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-blue-500/20 hover:to-purple-500/20 transition-all duration-500">
                    <div class="h-full flex flex-col sm:flex-row gap-8">
                        <div class="flex-1 flex flex-col gap-2 justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 relative">
                                    <div
                                        class="absolute inset-0 bg-blue-400/20 rounded-2xl blur-lg group-hover:blur-xl transition-all">
                                    </div>
                                    <i class="fa-brands fa-wordpress text-3xl text-blue-400 relative"></i>
                                </div>
                                <h3
                                    class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-blue-400 transition-colors">
                                    WooCommerce
                                </h3>
                                <p class="text-gray-300">
                                    Built on WordPress, WooCommerce offers unmatched flexibility. We help you leverage
                                    it to create SEO-optimized, feature-rich stores with custom plugins, secure payment
                                    gateways, and smooth user flows tailored to your audience.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="group h-full bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-2xl border border-purple-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-purple-500/20 hover:to-pink-500/20 transition-all duration-500">
                    <div class="h-full flex flex-col sm:flex-row gap-8">
                        <div class="flex-1 flex-col gap-2 justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 relative">
                                    <div
                                        class="absolute inset-0 bg-purple-400/20 rounded-2xl blur-lg group-hover:blur-xl transition-all">
                                    </div>
                                    <i class="fa-brands fa-magento text-3xl text-purple-400 relative"></i>
                                </div>
                                <h3
                                    class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-purple-400 transition-colors">
                                    Adobe Commerce (Magento)
                                </h3>
                                <p class="text-gray-300">
                                    For enterprise-level eCommerce needs, we offer Magento-based solutions that are
                                    robust, scalable, and packed with advanced features. Our services cover everything
                                    from custom module development to performance optimization and multichannel support.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="group bg-gradient-to-br from-pink-500/10 h-full to-red-500/10 rounded-2xl border border-pink-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-pink-500/20 hover:to-red-500/20 transition-all duration-500">
                    <div class="flex flex-col sm:flex-row gap-8 h-full">
                        <div class="flex-1 flex flex-col gap-2 justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-2xl bg-gradient-to-br from-pink-500/20 to-red-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 relative">
                                    <div
                                        class="absolute inset-0 bg-pink-400/20 rounded-2xl blur-lg group-hover:blur-xl transition-all">
                                    </div>
                                    <i class="fa-solid fa-b text-3xl text-pink-400 relative"></i>
                                </div>
                                <h3
                                    class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-pink-400 transition-colors">
                                    BigCommerce
                                </h3>
                                <p class="text-gray-300">
                                    We build powerful BigCommerce solutions that let you scale fast with a wide range of
                                    built-in tools. Our team ensures seamless API integrations, responsive design, and
                                    optimized product catalogs to grow your online business effortlessly.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div
                    class="h-full group bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl border border-teal-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-teal-500/20 hover:to-blue-500/20 transition-all duration-500">
                    <div class="h-full flex flex-col sm:flex-row gap-8">
                        <div class="flex-1 flex flex-col gap-2 justify-between">
                            <div>
                                <div
                                    class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 relative">
                                    <div
                                        class="absolute inset-0 bg-teal-400/20 rounded-2xl blur-lg group-hover:blur-xl transition-all">
                                    </div>
                                    <i class="fa-brands fa-wix text-3xl text-teal-400 relative"></i>
                                </div>
                                <h3
                                    class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                                    Wix eCommerce
                                </h3>
                                <p class="text-gray-300">
                                    Perfect for small to mid-size businesses, Wix allows quick and attractive online
                                    store setups. We customize Wix stores with branded designs, essential integrations,
                                    and user-friendly checkout experiences while
                                </p>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </section>
    <!-- Why Choose Us Section -->
    <section id="why-choose-us" class="pt-10 md:pt-20 px-4 bg-black/30">
        <div class="container mx-auto">
            <div class="text-center mb-8 md:mb-16">
                <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Why Choose
                    Us</span>
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
                    Building Trust Through Excellence
                </h2>
                <p class="text-lg md:text-xl text-gray-300">
                    A decade of innovation, thousands of successful projects, and
                    countless satisfied clients
                </p>
            </div>
            <div class="grid lg:grid-cols-2 gap-8 mb-12">
                <div
                    class="bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8 border border-teal-500/20">
                    <div class="mb-8">
                        <h3 class="text-xl md:text-2xl font-bold text-white mb-4">
                            Our Journey
                        </h3>
                        <p class="text-gray-300 leading-relaxed">
                            we specialize in building the most sophisticated and engaging
                            mobile web applications. Our services include customized
                            mobile applications and web applications to meet your specific
                            business needs.
                        </p>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="bg-black/30 rounded-xl p-4 text-center">
                            <div class="text-xl sm:text-3xl font-bold text-teal-400 mb-2">
                                680+
                            </div>
                            <p class="text-xs sm:text-sm text-gray-300">
                                Projects Delivered
                            </p>
                        </div>
                        <div class="bg-black/30 rounded-xl p-4 text-center">
                            <div class="text-xl sm:text-3xl font-bold text-blue-400 mb-2">
                                98%
                            </div>
                            <p class="text-xs sm:text-sm text-gray-300">
                                Client Satisfaction
                            </p>
                        </div>
                        <div class="bg-black/30 rounded-xl p-4 text-center">
                            <div class="text-xl sm:text-3xl font-bold text-teal-400 mb-2">
                                40+
                            </div>
                            <p class="text-xs sm:text-sm text-gray-300">
                                Expert Developers
                            </p>
                        </div>
                        <div class="bg-black/30 rounded-xl p-4 text-center">
                            <div class="text-xl sm:text-3xl font-bold text-blue-400 mb-2">
                                10+
                            </div>
                            <p class="text-xs sm:text-sm text-gray-300">
                                Years Experiance
                            </p>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8 border border-teal-500/20">
                    <h3 class="text-xl md:text-2xl font-bold text-white mb-6">
                        Growth Analytics
                    </h3>
                    <div class="space-y-6">
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-gray-300">Project Success Rate</span>
                                <span class="text-teal-400 font-semibold">98%</span>
                            </div>
                            <div class="h-2 bg-black/30 rounded-full overflow-hidden">
                                <div class="h-full w-[98%] bg-gradient-to-r from-teal-500 to-blue-500 rounded-full">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-gray-300">Client Retention</span>
                                <span class="text-teal-400 font-semibold">95%</span>
                            </div>
                            <div class="h-2 bg-black/30 rounded-full overflow-hidden">
                                <div class="h-full w-[95%] bg-gradient-to-r from-teal-500 to-blue-500 rounded-full">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-gray-300">On-time Delivery</span>
                                <span class="text-teal-400 font-semibold">92%</span>
                            </div>
                            <div class="h-2 bg-black/30 rounded-full overflow-hidden">
                                <div class="h-full w-[92%] bg-gradient-to-r from-teal-500 to-blue-500 rounded-full">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div
                    class="group bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-gradient-to-br hover:from-teal-500/10 hover:to-blue-500/10 transition-all duration-300 flex flex-col gap-4 justify-between">
                    <div>
                        <div
                            class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-users-gear text-3xl text-teal-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-4 group-hover:text-teal-400 transition-colors">
                            Expert Team
                        </h3>
                        <p class="text-gray-300">
                            Our 40+ certified developers bring over a decade of
                            experience, delivering expert mobile solutions with precision.
                        </p>
                    </div>

                    <div class="flex items-center gap-4 text-gray-400">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-code text-teal-400"></i>
                            <span>40+ Developers</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-certificate text-teal-400"></i>
                            <span>Certified Experts</span>
                        </div>
                    </div>
                </div>
                <div
                    class="group bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-gradient-to-br hover:from-teal-500/10 hover:to-blue-500/10 transition-all duration-300 flex flex-col gap-4 justify-between">
                    <div>
                        <div
                            class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-rocket text-3xl text-teal-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-4 group-hover:text-teal-400 transition-colors">
                            Innovation Focus
                        </h3>
                        <p class="text-gray-300">
                            We use the latest tech and practices to build future-ready
                            apps that lead in innovation and performance.
                        </p>
                    </div>

                    <div class="flex items-center gap-4 text-gray-400">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-lightbulb text-teal-400"></i>
                            <span>Latest Tech Stack</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-arrow-trend-up text-teal-400"></i>
                            <span>Future-Ready</span>
                        </div>
                    </div>
                </div>
                <div
                    class="group bg-white/5 p-6 sm:p-8 rounded-xl border border-teal-500/20 hover:bg-gradient-to-br hover:from-teal-500/10 hover:to-blue-500/10 transition-all duration-300 flex flex-col gap-4 justify-between">
                    <div>
                        <div
                            class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-clock text-3xl text-teal-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-4 group-hover:text-teal-400 transition-colors">
                            Timely Delivery
                        </h3>
                        <p class="text-gray-300">
                            Proven track record of delivering projects on time and within
                            budget
                        </p>
                    </div>

                    <div class="flex items-center gap-4 text-gray-400">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check-circle text-teal-400"></i>
                            <span>92% On-time</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-shield-check text-teal-400"></i>
                            <span>Quality Assured</span>
                        </div>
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
                                    <h3
                                        class="text-xl md:text-2xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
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
                    <a
                        href="https://www.glassdoor.co.in/Overview/Working-at-Equitysoft-Technologies-EI_IE2217585.11,34.htm">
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
                                    <h3
                                        class="text-xl md:text-2xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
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
                                    <h3
                                        class="text-xl font-bold text-white mb-2 group-hover:text-teal-400 transition-colors">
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
                                    <h3
                                        class="text-xl font-bold text-white mb-2 group-hover:text-teal-400 transition-colors">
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
                <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Development
                    Process</span>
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
                    <!-- Added the remaining sections that were missing -->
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
                                            <span
                                                class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-sm">React</span>
                                            <span
                                                class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-sm">Node.js</span>
                                        </div>
                                        <div
                                            class="flex items-center gap-2 text-teal-400 group-hover:translate-x-2 transition-transform">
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
                                            <span
                                                class="px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 text-sm">Figma</span>
                                            <span
                                                class="px-3 py-1 rounded-full bg-pink-500/20 text-pink-300 text-sm">Adobe
                                                XD</span>
                                        </div>
                                        <div
                                            class="flex items-center gap-2 text-purple-400 group-hover:translate-x-2 transition-transform">
                                            <span>Learn More</span>
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <!-- Slide 3 -->
                            <!-- <div class="swiper-slide">
                                <a href="<?php echo get_site_url(); ?>/services/digital-marketing-services/">
                                    <div
                                        class="group h-full bg-gradient-to-br from-blue-500/10 to-indigo-500/10 rounded-2xl border border-blue-500/20 p-6 sm:p-8 hover:bg-gradient-to-br hover:from-blue-500/20 hover:to-indigo-500/20 transition-all duration-500">
                                        <div
                                            class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                            <i class="fa-solid fa-bullhorn text-3xl text-blue-400"></i>
                                        </div>
                                        <h3 class="text-xl md:text-2xl font-bold text-white mb-4">
                                            Digital Marketing
                                        </h3>
                                        <p class="text-gray-300 mb-6 line-clamp-2">
                                            Result-driven marketing strategies to boost your
                                            online presence
                                        </p>
                                        <div class="flex flex-wrap gap-2 mb-6">
                                            <span
                                                class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-sm">SEO</span>
                                            <span
                                                class="px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-sm">PPC</span>
                                        </div>
                                        <div
                                            class="flex items-center gap-2 text-blue-400 group-hover:translate-x-2 transition-transform">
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
                                            <span
                                                class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-sm">ML</span>
                                            <span
                                                class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-sm">NLP</span>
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
                                            <span
                                                class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-sm">Flutter</span>
                                            <span
                                                class="px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-sm">Native</span>
                                        </div>
                                        <div
                                            class="flex items-center gap-2 text-blue-400 group-hover:translate-x-2 transition-transform">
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
                    'category_name' => 'e-commerce-development',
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
    <!-- Our Portfolios Section -->
    <?php //get_template_part('template-parts/portfolio/portfolio-part'); ?>
    <!-- FAQ Section -->
    <section id="faq" class="py-10 md:py-20 px-4 bg-black/30">
        <div class="container mx-auto">
            <div class="text-center mb-8 md:mb-16">
                <!-- <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">FAQ</span> -->
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
                    Frequently Asked Questions
                </h2>
                <p class="text-lg md:text-xl text-gray-300">
                    Get answers to common questions about our e-commerce
                    services
                </p>
            </div>
            <div class="max-w-3xl mx-auto space-y-6">
                <div
                    class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
                    <button onclick="toggleFaq(this)" class="w-full">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <h3
                                    class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                                    Why is ecommerce web development important?
                                </h3>
                                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                            </div>
                            <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                                <p class="mb-2">
                                    At Equitysoft Technologies, we understand that eCommerce development is more than
                                    just putting products online.
                                </p>
                                <p>
                                    It's about creating a seamless, secure, and engaging shopping experience. A
                                    well-crafted eCommerce platform helps businesses boost sales, build trust, and
                                    expand their reach in a competitive digital world.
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
                                <h3
                                    class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                                    What are the essential features of an ecommerce website?
                                </h3>
                                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                            </div>
                            <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                                <p class="mb-2">
                                    Our eCommerce solutions include must-have features like secure payment gateways,
                                    mobile-responsive design, intuitive navigation, real-time order tracking, product
                                    filtering, and CRM/ERP integration.
                                </p>
                                <p>
                                    We focus on delivering functionality that improves both user experience and sales
                                    performance.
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
                                <h3
                                    class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                                    How can I ensure the security of my ecommerce website?
                                </h3>
                                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                            </div>
                            <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                                <p>
                                    At Equitysoft, we prioritize your platform’s security through SSL encryption,
                                    PCI-compliant payment setups, secure login systems, regular security audits, and
                                    server-level protection ensuring both your business and customer data are safe.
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
                                <h3
                                    class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                                    How long does it take to develop an ecommerce website?
                                </h3>
                                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                            </div>
                            <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                                <p>
                                    Depending on the complexity and features required, a basic site typically takes 2–4
                                    weeks, while more advanced solutions may take 8–12 weeks or longer. We provide a
                                    transparent development timeline tailored to your project scope.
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
                                <h3
                                    class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                                    Why is ecommerce important for small and developing businesses?
                                </h3>
                                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                            </div>
                            <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                                <p class="mb-2">
                                    eCommerce enables small and growing businesses to compete in the digital marketplace
                                    without the high costs of physical infrastructure.
                                </p>
                                <p>
                                    It allows broader customer reach, better marketing, and automation all of which
                                    lead to more growth opportunities. We help businesses build future-ready online
                                    stores.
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
                                <h3
                                    class="text-lg font-semibold text-white hover:text-teal-400 transition-colors text-left">
                                    Can you develop food delivery apps as a part of ecommerce development services?
                                </h3>
                                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                            </div>
                            <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                                <p>
                                    Yes, we do! We design and develop custom food delivery platforms with features like
                                    live delivery tracking, secure online payments, restaurant listing, customer
                                    reviews, and intuitive admin panels fully aligned with your business goals.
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
    <?php get_template_part('template-parts/industry-leaders/industry-leaders-part'); ?>
</div>

<?php
get_footer();