<?php
/**
 * Template Name: UI/UX Development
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
                            <i class="fa-solid fa-mobile-screen"></i> Mobile App
                            Development
                        </span>
                        <span
                            class="animate-float-2 flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-500/20 text-blue-300 text-sm backdrop-blur-xl">
                            <i class="fa-solid fa-code"></i> Native &amp; Cross-Platform
                        </span>
                    </div>
                    <div class="relative">
                        <div class="absolute -inset-1"></div>
                        <h1 class="relative text-4xl sm:text-5xl md:text-7xl xl:text-7xl font-bold leading-tight">
                            <span
                                class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300 animate-gradient">
                                UI-UX Design
                            </span>
                            <span class="text-white">Services</span>
                        </h1>
                    </div>
                    <p class="text-lg md:text-xl text-gray-300 leading-relaxed max-w-xl">
                        We create intuitive, AI-powered UI/UX designs that evolve with
                        your business. Let’s craft smart, seamless experiences your
                        customers will love and that push your brand forward.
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
                                <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/ui-ux-1.avif"
                                    alt="UI-UX Design Services" class="w-full h-full rounded-xl max-h-[300px]" />
                            </div>
                            <div
                                class="bg-gradient-to-r from-teal-500/20 to-blue-500/20 backdrop-blur-xl p-4 rounded-xl">
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-mobile-screen-button text-2xl text-teal-400"></i>
                                    <div>
                                        <p class="text-white font-medium">Native Apps</p>
                                        <p class="text-sm text-gray-400">iOS &amp; Android</p>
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
                                <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/ui-ux-2.avif"
                                    alt="AI Design" class="w-full h-full rounded-xl max-h-[300px]" />
                            </div>
                        </div>
                    </div>
                    <div
                        class="absolute -bottom-8 left-1/2 -translate-x-1/2 bg-white/5 backdrop-blur-xl px-4 sm:px-8 py-4 rounded-2xl border border-white/10 flex items-center gap-6 w-full sm:w-4/5 md:w-3/5">
                        <div class="flex -space-x-4">
                            <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/mad3.webp"
                                class="w-12 h-12 rounded-full border-2 border-teal-900 object-cover" alt="Mr. Darnell Reid"/>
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
                    Transforming ideas into exceptional design experiences
                </p>
            </div>
            <div class="grid lg:grid-cols-2 gap-8">
                <div class="relative bg-white/5 rounded-2xl border border-teal-500/20 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-teal-500/10 to-blue-500/10"></div>
                    <div class="relative p-6 sm:p-8">
                        <div class="flex flex-col sm:flex-row flex-start sm:items-center gap-6 mb-8">
                            <div
                                class="w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                <i class="fa-brands fa-figma text-3xl text-teal-400"></i>
                            </div>
                            <div>
                                <h3 class="text-xl md:text-2xl font-semibold text-white mb-2">
                                    UI/UX Design Services
                                </h3>
                                <div class="flex items-center gap-4">
                                    <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs">Web &
                                        Mobile Interfaces</span>
                                    <span
                                        class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-xs">AI-Enhanced
                                        Workflows</span>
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
                                    80+
                                </div>
                                <p class="text-sm sm:text-base text-gray-300">
                                    Projects Delivered
                                </p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-check-circle text-teal-400"></i>
                                <span class="text-gray-300">Human-Centered Design Approach</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-check-circle text-teal-400"></i>
                                <span class="text-gray-300">Adaptive Wireframes &amp; Interactive Prototypes</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="fa-solid fa-check-circle text-teal-400"></i>
                                <span class="text-gray-300">AI-Driven User Behavior Insights</span>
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
                                <i class="fa-solid fa-lightbulb text-2xl text-teal-400"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-white mb-2">
                                    Smart & Scalable Experiences
                                </h3>
                                <p class="text-gray-300">
                                    Our designs evolve with your brand, ensuring
                                    responsiveness, consistency, and performance across
                                    devices and platforms.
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
                                    AI-Powered Design Intelligence
                                </h3>
                                <p class="text-gray-300">
                                    Leverage AI to analyze user patterns and craft interfaces
                                    that feel intuitive and drive higher engagement. We turn
                                    data into design decisions that matter.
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
                                    Design Testing & User Feedback Integration
                                </h3>
                                <p class="text-gray-300">
                                    Utilize AI-enhanced tools for usability testing, heatmaps,
                                    and rapid iteration to ensure your final product resonates
                                    with your audience.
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
                    UI/UX Design Services
                </h2>
                <p class="text-lg md:text-xl text-gray-300">
                    Comprehensive design solutions for your business
                </p>
            </div>
            <div class="grid xl:grid-cols-2 gap-8">
                <a href="">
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
                                        <i class="fa-solid fa-object-group text-3xl text-teal-400 relative"></i>
                                    </div>
                                    <h3
                                        class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                                        Wireframing & Prototyping
                                    </h3>
                                    <p class="text-gray-300 mb-2">
                                        At Equitysoft Technologies, we utilize industry-leading
                                        tools to craft navigational product wireframes that
                                        define structure and layout.
                                    </p>
                                    <p class="text-gray-300">
                                        Our team creates interactive, clickable prototypes that
                                        simulate the user experience and functionality of your
                                        final digital product.
                                    </p>
                                </div>

                                <div
                                    class="flex items-center gap-2 text-teal-400 group-hover:translate-x-2 transition-transform">
                                    <span>Learn More</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </div>
                            <div class="sm:w-1/3">
                                <img class="w-full h-full rounded-xl object-cover app-service-images"
                                    src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/ui-ux-3-3.webp"
                                    alt="Flutter App Development" />
                            </div>
                        </div>
                    </div>
                </a>
                <a href="">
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
                                        <i class="fa-solid fa-globe text-3xl text-blue-400 relative"></i>
                                    </div>
                                    <h3
                                        class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-blue-400 transition-colors">
                                        Web Design
                                    </h3>
                                    <p class="text-gray-300 mb-2">
                                        Our design process begins by deeply understanding your
                                        business goals and users.
                                    </p>
                                    <p class="text-gray-300">
                                        We create visually appealing, responsive, and
                                        user-focused websites and web applications that ensure
                                        seamless navigation while elevating your brand’s digital
                                        presence.
                                    </p>
                                </div>

                                <div
                                    class="flex items-center gap-2 text-blue-400 group-hover:translate-x-2 transition-transform">
                                    <span>Learn More</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </div>
                            <div class="sm:w-1/3">
                                <img class="w-full h-full rounded-xl object-cover app-service-images"
                                    src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/ui-ux-4.webp"
                                    alt="iOS App Development" />
                            </div>
                        </div>
                    </div>
                </a>
                <a href="">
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
                                        <i class="fa-solid fa-mobile-screen text-3xl text-purple-400 relative"></i>
                                    </div>
                                    <h3
                                        class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-purple-400 transition-colors">
                                        Mobile App Design
                                    </h3>
                                    <p class="text-gray-300 mb-2">
                                        From in-depth UX research to refined UI execution, our
                                        experts design engaging and user-friendly mobile app
                                        interfaces.
                                    </p>
                                    <p class="text-gray-300">
                                        We ensure clear navigation paths, intuitive user flows,
                                        and interactive elements that enhance usability and user
                                        satisfaction.
                                    </p>
                                </div>

                                <div
                                    class="flex items-center gap-2 text-purple-400 group-hover:translate-x-2 transition-transform">
                                    <span>Learn More</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </div>
                            <div class="sm:w-1/3">
                                <img class="w-full h-full rounded-xl object-cover app-service-images"
                                    src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/mad-8.avif"
                                    alt="Android App Development" />
                            </div>
                        </div>
                    </div>
                </a>
                <a href="">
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
                                        <i class="fa-solid fa-mobile text-3xl text-pink-400 relative"></i>
                                    </div>
                                    <h3
                                        class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-pink-400 transition-colors">
                                        SaaS Product Design
                                    </h3>
                                    <p class="text-gray-300 mb-2">
                                        We specialize in user-centered SaaS design that delivers
                                        smooth, consistent experiences across all devices.
                                    </p>
                                    <p class="text-gray-300">
                                        Our designs make your software more accessible and
                                        visually impactful, helping you unlock your product’s
                                        full potential.
                                    </p>
                                </div>

                                <div
                                    class="flex items-center gap-2 text-pink-400 group-hover:translate-x-2 transition-transform">
                                    <span>Learn More</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </div>
                            <div class="sm:w-1/3">
                                <img class="w-full h-full rounded-xl object-cover app-service-images"
                                    src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/mad1.webp"
                                    alt="MVP Development" />
                            </div>
                        </div>
                    </div>
                </a>
                <a href="">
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
                                        <i class="fa-solid fa-pencil text-3xl text-blue-400 relative"></i>
                                    </div>
                                    <h3
                                        class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-blue-400 transition-colors">
                                        Digital Product Redesign
                                    </h3>
                                    <p class="text-gray-300 mb-2">
                                        At Equitysoft Technologies, we revamp digital
                                        experiences by enhancing usability, optimizing
                                        workflows, and refreshing the overall visual appeal.
                                    </p>
                                    <p class="text-gray-300">
                                        Whether it’s your mobile app or website, our redesign
                                        services help modernize the interface and boost user
                                        engagement giving your digital presence a measurable
                                        upgrade.
                                    </p>
                                </div>

                                <div
                                    class="flex items-center gap-2 text-blue-400 group-hover:translate-x-2 transition-transform">
                                    <span>Learn More</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </div>
                            <div class="sm:w-1/3">
                                <img class="w-full h-full rounded-xl object-cover app-service-images"
                                    src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/WD4.avif"
                                    alt="iOS App Development" />
                            </div>
                        </div>
                    </div>
                </a>
                <a href="<?php echo get_site_url(); ?>/services/flutter-app-development/">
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
                                        <i class="fa-solid fa-users text-3xl text-teal-400 relative"></i>
                                    </div>
                                    <h3
                                        class="text-xl sm:text-2xl font-bold text-white mb-4 group-hover:text-teal-400 transition-colors">
                                        UI/UX Design Consulting
                                    </h3>
                                    <p class="text-gray-300 mb-2">
                                        We offer expert UI/UX consulting to ensure your digital
                                        products deliver seamless and satisfying user
                                        experiences.
                                    </p>
                                    <p class="text-gray-300">
                                        Our team provides strategic guidance on UX research,
                                        usability testing, behavior analysis, and design
                                        implementation empowering your brand to meet user
                                        expectations effectively.
                                    </p>
                                </div>

                                <div
                                    class="flex items-center gap-2 text-teal-400 group-hover:translate-x-2 transition-transform">
                                    <span>Learn More</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </div>
                            </div>
                            <div class="sm:w-1/3">
                                <img class="w-full h-full rounded-xl object-cover app-service-images"
                                    src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/ecommerce-6.avif"
                                    alt="Flutter App Development" />
                            </div>
                        </div>
                    </div>
                </a>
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
                <div class="relative flex flex-col lg:flex-row items-center justify-between">
                    <div class="lg:w-2/3">
                        <h2
                            class="text-xl md:text-2xl lg:text-4xl font-bold text-white mb-4 heading text-center sm:text-start">
                            Design faster. Impress users. Our user-focused UI/UX solutions
                            do both.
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
                    Industries Transformed with Our Custom UI/UX Design Expertise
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
                    Cutting-edge technologies for exceptional design experiences
                </p>
            </div>
            <div class="grid lg:grid-cols-2 gap-8">
                <div class="space-y-8">
                    <div class="bg-gradient-to-r from-teal-500/10 to-blue-500/10 rounded-2xl p-6 sm:p-8">
                        <h3 class="text-xl md:text-2xl font-semibold text-white mb-6">
                            UI UX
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
                                        <p class="text-sm text-gray-400">
                                            Hifi &amp; Wireframe
                                        </p>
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
                                        <i class="fa-solid fa-x text-3xl text-teal-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            Adobe XD
                                        </h4>
                                        <p class="text-sm text-gray-400">Vector design</p>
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
                            Motion Graphics &amp; Animations
                        </h3>
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <i class="fa-solid fa-e text-3xl text-teal-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            Adobe After Effects
                                        </h4>
                                        <p class="text-sm text-gray-400">Visual Effects</p>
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
                                        <i class="fa-solid fa-a text-3xl text-teal-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            Adobe Premiere Pro
                                        </h4>
                                        <p class="text-sm text-gray-400">Video Editing</p>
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
                            Illustrator &amp; Graphics
                        </h3>
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <i class="fa-solid fa-pen-nib text-3xl text-teal-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            Illustrator
                                        </h4>
                                        <p class="text-sm text-gray-400">Vector Graphics</p>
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
                                        <!-- <i class="fa-solid fa-p text-3xl text-teal-400"></i> -->
                                        <svg width="50" height="50" viewBox="0 0 50 50" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect width="50" height="50" rx="5" fill="#0D9488" fill-opacity="0.2" />
                                            <path
                                                d="M17.6353 34.6317V28.3406C17.9708 28.3733 18.3666 28.3903 18.7985 28.3903C21.4308 28.3903 23.5592 27.6959 24.9542 26.3815C26.0969 25.2959 26.7265 23.6785 26.7265 21.8275C26.7265 20.0297 25.9746 18.4041 24.6649 17.3684C23.3773 16.3386 21.4853 15.8379 18.8806 15.8379C16.6243 15.8379 14.7177 15.9677 13.2133 16.2238C13.0901 16.2446 13 16.3514 13 16.4764V34.6317C13 34.7732 13.1147 34.888 13.2563 34.888H17.379C17.5206 34.888 17.6353 34.7732 17.6353 34.6317ZM17.6353 24.619V19.6023C17.887 19.554 18.3597 19.4901 19.0988 19.4901C21.0007 19.4901 22.0914 20.3818 22.0914 21.9366C22.0914 23.6565 20.8504 24.6834 18.7712 24.6834C18.2725 24.6834 17.9172 24.6637 17.6353 24.619Z"
                                                fill="#2DD4BF" />
                                            <path
                                                d="M34.1972 26.2264C32.4986 25.632 32.2121 25.3489 32.2121 24.9395C32.2121 24.2123 33.0434 24.1037 33.5392 24.1037C34.5919 24.1037 35.69 24.4986 36.3105 24.8367C36.38 24.8746 36.4626 24.8783 36.5353 24.8468C36.6076 24.8152 36.6616 24.7521 36.6813 24.6756L37.4185 21.8092C37.4486 21.6922 37.3929 21.5701 37.2849 21.5162C36.5196 21.1336 35.0979 20.7246 33.4026 20.7246C30.0528 20.7246 27.7132 22.6263 27.7132 25.3447C27.6906 26.671 28.3609 28.4869 31.6834 29.6053C33.2973 30.1433 33.4739 30.4229 33.4739 30.8911C33.4739 31.1046 33.4739 31.7541 31.9557 31.7541C30.8183 31.7541 29.2827 31.249 28.5122 30.7811C28.4423 30.7388 28.3568 30.7321 28.2813 30.7633C28.2061 30.7943 28.15 30.8594 28.1303 30.9386L27.3933 33.9146C27.3652 34.0281 27.4175 34.1461 27.5202 34.2016C28.6477 34.811 30.2645 35.1606 31.9557 35.1606C35.6839 35.1606 37.9998 33.4096 37.9998 30.5874C37.9703 28.4661 36.797 27.121 34.1972 26.2264Z"
                                                fill="#2DD4BF" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            Photoshop
                                        </h4>
                                        <p class="text-sm text-gray-400">Graphics Editor</p>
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
                            Wireframe &amp; Prototyping
                        </h3>
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div class="group bg-black/30 p-6 rounded-xl hover:bg-black/50 transition-all">
                                <div class="flex items-center gap-4 mb-4">
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center">
                                        <!-- <i class="fa-solid fa-e text-3xl text-teal-400"></i> -->
                                        <svg width="50" height="50" viewBox="0 0 50 50" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect width="50" height="50" rx="5" fill="#0D9488" fill-opacity="0.2" />
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M31.2639 13H27.5833L30.6389 18.3472L23.9722 13H20.2917L23.625 19.5278L16.6806 13H13L16.6806 21.3333L13 38H16.6806L23.6944 20.1528L20.2917 38H23.9722L30.7083 18.9722L27.6528 38H31.3333L38 17.1667L31.2639 13Z"
                                                fill="#2DD4BF" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            Miro
                                        </h4>
                                        <p class="text-sm text-gray-400">Wireframe</p>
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
                                                d="M18.2335 17.6699C18.014 17.6699 17.8129 17.7618 17.6765 17.9123C17.5536 18.0398 17.4772 18.2132 17.4717 18.4017V18.4519C17.4741 18.5413 17.4918 18.6252 17.5235 18.7024C17.5248 18.7092 17.5277 18.7147 17.5301 18.7215C17.5549 18.7797 17.5862 18.8338 17.6258 18.8841C17.6393 18.9032 17.6546 18.9208 17.671 18.9369C17.6741 18.9413 17.6778 18.9455 17.6818 18.9492L20.11 21.8101L20.9867 22.8427L23.6117 25.9344L24.4884 26.9655L26.8386 29.7345L27.7138 30.7656V37.9987C28.2098 38 28.6866 37.8089 29.0427 37.4662C29.0442 37.4662 29.0442 37.4662 29.0442 37.4647L29.3022 37.1599L35.6061 29.7345L37.7639 27.1918C37.7748 27.1811 37.7843 27.1688 37.794 27.1567C37.8403 27.0998 37.8771 27.0358 37.9043 26.9655C37.9386 26.8815 37.9564 26.7895 37.9564 26.6917V18.4261C37.9564 18.2268 37.8784 18.0437 37.7502 17.911C37.6793 17.8345 37.5931 17.7736 37.4971 17.7321C37.4012 17.6906 37.2975 17.6694 37.1928 17.6699H18.2335Z"
                                                fill="black" />
                                            <path
                                                d="M18.2335 17.6699C18.014 17.6699 17.8129 17.7618 17.6765 17.9123C17.5536 18.0398 17.4772 18.2132 17.4717 18.4017V18.4519C17.4741 18.5413 17.4918 18.6252 17.5235 18.7024C17.5248 18.7092 17.5277 18.7147 17.5301 18.7215C17.5549 18.7797 17.5862 18.8338 17.6258 18.8841C17.6393 18.9032 17.6546 18.9208 17.671 18.9369C17.6741 18.9413 17.6778 18.9455 17.6818 18.9492L20.11 21.8101L20.9867 22.8427L23.6117 25.9344L24.4884 26.9655L26.8386 29.7345L27.7138 30.7656V37.9987C28.2098 38 28.6866 37.8089 29.0427 37.4662C29.0442 37.4662 29.0442 37.4662 29.0442 37.4647L29.3022 37.1599L35.6061 29.7345L37.7639 27.1918C37.7748 27.1811 37.7843 27.1688 37.794 27.1567C37.8403 27.0998 37.8771 27.0358 37.9043 26.9655C37.9386 26.8815 37.9564 26.7895 37.9564 26.6917V18.4261C37.9564 18.2268 37.8784 18.0437 37.7502 17.911C37.6793 17.8345 37.5931 17.7736 37.4971 17.7321C37.4012 17.6906 37.2975 17.6694 37.1928 17.6699H18.2335Z"
                                                fill="#2DD4BF" />
                                            <path
                                                d="M27.714 34.9054V37.9979C27.2182 37.9984 26.7416 37.8073 26.3851 37.4652C26.3838 37.4652 26.3838 37.4652 26.3838 37.4641L26.1258 37.1591L19.8219 29.7337L17.6765 27.206C17.671 27.2029 17.6667 27.1981 17.6641 27.1924L17.63 27.1533C17.6274 27.1504 17.6256 27.1478 17.6234 27.1449C17.5813 27.0901 17.5477 27.0293 17.5235 26.9647C17.4916 26.8858 17.474 26.8019 17.4717 26.7168V26.6654C17.4717 26.6491 17.473 26.6327 17.4759 26.6164C17.4907 26.4459 17.5645 26.2938 17.6765 26.1747C17.7476 26.0986 17.8338 26.0379 17.9296 25.9964C18.0255 25.955 18.1289 25.9336 18.2335 25.9336H20.0952L20.9705 26.9647L23.3207 29.7337L27.1744 34.2725L27.7125 34.9068L27.714 34.9054Z"
                                                fill="#CAFCF0" />
                                            <path
                                                d="M27.714 30.7668V34.9063L27.7127 34.9076L27.175 34.2736L23.3214 29.7354L20.9708 26.9666L20.0952 25.9349L17.6623 23.0709C17.6023 23.0041 17.5551 22.927 17.5228 22.8434C17.4914 22.7636 17.4741 22.679 17.4717 22.5934V22.5424C17.4767 22.3598 17.5497 22.1856 17.6765 22.0534C17.7471 21.9765 17.8331 21.9152 17.929 21.8734C18.025 21.8315 18.1287 21.8101 18.2335 21.8106H20.1104L20.9874 22.8434L23.6122 25.9349L24.4878 26.9666L26.8384 29.7352L27.714 30.7668Z"
                                                fill="#8DFFD7" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-white font-medium group-hover:text-teal-400 transition-colors">
                                            Protopie
                                        </h4>
                                        <p class="text-sm text-gray-400">Prototyping</p>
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
                                class="w-16 h-16 p-4 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center mb-6 transition-transform duration-500">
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

        <!-- Swiper.js CDN -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/10.3.1/swiper-bundle.min.css" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/10.3.1/swiper-bundle.min.js"></script>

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
                    Explore Our Portfolio of Successful Projects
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
                    'post_type' => 'portfolio',
                    'posts_per_page' => 3,
                    'post_status' => 'publish',
                    'category_name' => 'web-development',
                ));

                if ($portfolio_query->have_posts()):
                    while ($portfolio_query->have_posts()):
                        $portfolio_query->the_post();
                        $featured_img_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
                        $portfolio_excerpt = get_field('portfolio_excerpt', get_the_ID());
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
                                            $blogs_category = get_category_by_slug('portfolio');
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
                    Get answers to common questions about our UI-UX design services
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
                                    What kind of UI/UX design services do you offer?
                                </h3>
                                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                            </div>
                            <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                                <p class="mb-2">
                                    At Equitysoft Technologies, we provide end-to-end UI/UX
                                    design services including wireframing, prototyping, user
                                    research, interaction design, mobile & web app UI design,
                                    and usability testing.
                                </p>
                                <p>
                                    Our goal is to deliver intuitive, user-centered designs
                                    that align with your brand and business goals.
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
                                    How much do you charge for UI/UX design?
                                </h3>
                                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                            </div>
                            <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                                <p class="mb-2">
                                    Our pricing is flexible and depends on the scope,
                                    complexity, and timeline of the project.
                                </p>
                                <p>
                                    We offer competitive packages tailored for startups, SMEs,
                                    and enterprises. Get in touch with us for a custom quote
                                    based on your requirements.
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
                                    What is your design approach?
                                </h3>
                                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                            </div>
                            <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                                <p class="mb-2">
                                    We follow a user-centric and iterative design process. It
                                    starts with understanding your business goals, target
                                    users, and market.
                                </p>
                                <p>
                                    We then move through stages of research, wireframing,
                                    prototyping, UI design, and usability testing ensuring
                                    that every step enhances user experience and meets your
                                    objectives.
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
                                    How can Equitysoft Technologies help improve my website or
                                    app’s user interface and experience?
                                </h3>
                                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                            </div>
                            <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                                <p class="mb-2">
                                    Our team focuses on creating designs that not only look
                                    stunning but also function smoothly.
                                </p>
                                <p>
                                    We analyze user behavior, identify pain points, and
                                    redesign interfaces to enhance usability, engagement, and
                                    satisfaction ultimately driving better results for your
                                    business.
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
                                    How do I start the design project with Equitysoft
                                    Technologies?
                                </h3>
                                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                            </div>
                            <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                                <p class="mb-2">
                                    Starting is easy. Simply reach out to us through our
                                    website or contact form.
                                </p>
                                <p>
                                    We’ll schedule a discovery session to understand your
                                    vision and objectives, after which we’ll provide a
                                    tailored proposal and project roadmap.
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
                                    What if I do not like the designs you created?
                                </h3>
                                <i class="fa-solid fa-plus text-teal-400 transition-transform duration-300"></i>
                            </div>
                            <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                                <p class="mb-2">
                                    Client satisfaction is our top priority. We offer revision
                                    rounds to refine the design until it meets your
                                    expectations.
                                </p>
                                <p>
                                    Your feedback is an essential part of our process, and we
                                    ensure you're fully satisfied before final delivery.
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