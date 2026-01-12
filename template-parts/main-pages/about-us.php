<?php
/**
 * Template Name: About Us Page
 */
get_header();
?>
<div id="main-container" class="min-h-screen bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
    <!-- Hero Section -->
    <section id="about-hero"
        class="relative min-h-[calc(100vh-80px)] flex items-center justify-center px-4 py-10 md:py-20 overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 opacity-90"></div>
            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
            </div>
        </div>
        <div class="container mx-auto relative z-10">
            <div class="max-w-4xl mx-auto text-center space-y-8">
                <div class="flex flex-wrap justify-center gap-3">
                    <span
                        class="animate-float-1 flex items-center gap-2 px-4 py-2 rounded-xl bg-teal-500/20 text-teal-300 text-sm backdrop-blur-xl">
                        <i class="fa-solid fa-code"></i> Innovative Solutions
                    </span>
                    <span
                        class="animate-float-2 flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-500/20 text-blue-300 text-sm backdrop-blur-xl">
                        <i class="fa-solid fa-rocket"></i> Global Impact
                    </span>
                </div>
                <div class="relative">
                    <h1 class="relative text-4xl sm:text-5xl xl:text-7xl font-bold leading-tight">
                        <span
                            class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300 animate-gradient">
                            Innovative Minds
                        </span>
                        <br />
                        <span class="text-white">Digital Excellence</span>
                    </h1>
                </div>
                <p class="sm:text-xl text-gray-300 leading-relaxed mx-auto">
                    Equitysoft Technologies brings 10+ years of experience in
                    delivering smart, future-ready digital solutions for startups and
                    enterprises worldwide.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="#company-timeline">
                        <button
                            class="w-full group relative px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl text-white font-semibold overflow-hidden">
                            <div
                                class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                            </div>
                            <span class="relative flex items-center gap-2">
                                Join Our Journey
                                <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </button>
                    </a>
                    <!-- <a href="">
                        <button
                            class="w-full group relative px-8 py-4 rounded-xl text-white font-semibold overflow-hidden">
                            <div class="absolute inset-0 border-2 border-teal-500/50 rounded-xl"></div>
                            <div
                                class="absolute inset-0 bg-teal-500/10 scale-x-0 group-hover:scale-x-100 transition-transform origin-left">
                            </div>
                            <span class="relative flex items-center gap-2">
                                <i class="fa-solid fa-play text-teal-400"></i>
                                Our Story
                            </span>
                        </button>
                    </a> -->
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-3xl mx-auto mt-16">
                    <div class="backdrop-blur-xl p-4 rounded-xl border border-white/10">
                        <div class="text-3xl font-bold text-teal-400 mb-2">50+</div>
                        <p class="text-gray-400">Global Experts</p>
                    </div>
                    <div class="backdrop-blur-xl p-4 rounded-xl border border-white/10">
                        <div class="text-3xl font-bold text-blue-400 mb-2">680+</div>
                        <p class="text-gray-400">Projects</p>
                    </div>
                    <div class="backdrop-blur-xl p-4 rounded-xl border border-white/10">
                        <div class="text-3xl font-bold text-purple-400 mb-2">10+</div>
                        <p class="text-gray-400">Years Experiance</p>
                    </div>
                    <div class="backdrop-blur-xl p-4 rounded-xl border border-white/10">
                        <div class="text-3xl font-bold text-pink-400 mb-2">50+</div>
                        <p class="text-gray-400">Peoples</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Who Are We Section -->
    <section id="who-we-are" class="pt-10 md:pt-20 px-4">
        <div class="container mx-auto">
            <div class="text-center mb-16">
                <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase block">
                    Who We Are
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-white">
                    Pioneering Digital Innovation Since 2015
                </h2>
            </div>
            <div class="grid lg:grid-cols-12 gap-12 items-stretch">
                <!-- Title Section (in Grid, but Outside the Image) -->
                <!-- Left Column with Background Image and Description -->
                <div class="lg:col-span-6 min-h-[500px] relative flex items-center justify-center">
                    <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/about-1-1.webp"
                        class="rounded-2xl" alt="about-us">
                </div>

                <!-- Right Column with Journey and Mission -->
                <div class="lg:col-span-6 flex flex-col justify-between gap-6">
                    <!-- Our Journey -->
                    <div
                        class="bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl p-4 sm:p-8 border border-teal-500/20">
                        <h3 class="text-2xl font-semibold text-white mb-6">
                            Our Journey
                        </h3>

                        <p class="text-gray-300 leading-relaxed mt-6">
                            Equitysoft Technologies is a leading provider of custom mobile
                            app development and web application development services.
                        </p>
                        <p class="text-gray-300 leading-relaxed mt-6">
                            We specialize in building high-performance, user-friendly
                            digital solutions tailored to meet your unique business
                            requirements.
                        </p>
                        <p class="text-gray-300 leading-relaxed mt-6">
                            Our expert team designs and develops scalable mobile apps and
                            responsive web applications that drive real business growth.
                        </p>
                        <p class="text-gray-300 leading-relaxed mt-6">
                            With a strong focus on quality, innovation, and timely
                            delivery, we ensure every solution is flexible, reliable, and
                            results-driven.
                        </p>
                        <p class="text-gray-300 leading-relaxed mt-6">
                            At Equitysoft Technologies, we are committed to delivering
                            exceptional customer support and long-term value.
                        </p>
                        <p class="text-gray-300 leading-relaxed mt-6">
                            Our mission is simple to help businesses succeed through
                            smart, customized digital solutions.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Creative Code Culture Section -->
    <section id="creative-culture" class="pt-10 md:pt-20 px-4">
        <div class="container mx-auto">
            <div class="text-center mb-16">
                <div class="relative inline-block">
                    <h2 class="relative text-3xl md:text-4xl font-bold text-white">
                        Creative Code Culture
                    </h2>
                </div>
                <p class="sm:text-xl text-gray-300 mt-6 max-w-3xl mx-auto">
                    We build innovative digital solutions that transform ideas into
                    seamless and impactful customer experiences.
                </p>
            </div>
            <div class="grid lg:grid-cols-2 gap-8 mb-12">
                <div
                    class="group bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl p-4 sm:p-8 border border-teal-500/20 hover: transition-all duration-500">
                    <div class="flex flex-col sm:flex-row items-start gap-4 sm:gap-6">
                        <div
                            class="w-16 h-16 p-6 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fa-solid fa-eye text-3xl text-teal-400"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white sm:mb-4">
                                Our Vision
                            </h3>
                            <p class="text-gray-300 leading-relaxed">
                                A company that is well-known among its clients on a global
                                scale for its broad range of services. Equitysoft
                                Technologies envisions itself as a global leader in
                                delivering cutting-edge technology solutions that drive
                                digital transformation for businesses of all sizes.
                            </p>
                        </div>
                    </div>
                </div>
                <div
                    class="group bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-2xl p-4 sm:p-8 border border-blue-500/20 hover: transition-all duration-500">
                    <div class="flex flex-col sm:flex-row items-start gap-4 sm:gap-6">
                        <div
                            class="w-16 h-16 p-6 rounded-xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fa-solid fa-bullseye text-3xl text-blue-400"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white sm:mb-4">
                                Our Mission
                            </h3>
                            <p class="text-gray-300 leading-relaxed">
                                At Equitysoft Technologies, our mission is to empower
                                organizations with tools and expertise for success in a
                                fast-changing digital landscape. We prioritize fairness,
                                excellence, and strong relationships, continuously refining
                                our processes to deliver top-quality solutions to clients
                                and partners.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-2xl p-4 sm:p-8 border border-purple-500/20 hover:bg-white/5 transition-all duration-500">
                <div class="flex flex-col sm:flex-row items-start gap-4 sm:gap-6">
                    <div
                        class="w-16 h-16 p-6 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-target text-3xl text-purple-400"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-white sm:mb-4">
                            Our Purpose
                        </h3>
                        <p class="text-gray-300 leading-relaxed">
                            Equitysoft Technologies aims to make digital transformation
                            easy and doable for companies worldwide. We want to tear down
                            the obstacles that stop businesses from using and creating new
                            tech. This lets them use digital tools to improve what they
                            offer, make their work better, and give great value to their
                            customers and partners.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section id="core-values" class="pt-10 md:pt-20 px-4">
        <div class="container mx-auto">
            <div class="text-center mb-16">
                <div class="relative inline-block">
                    <h2 class="relative text-3xl md:text-4xl font-bold text-white">
                        Our Core Values
                    </h2>
                </div>
                <p class="sm:text-xl text-gray-300 mt-6 max-w-3xl mx-auto">
                    The principles that guide our actions and shape our culture
                </p>
            </div>
            <div class="grid lg:grid-cols-2 gap-8">
                <div
                    class="group relative bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-2xl overflow-hidden">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-teal-500/0 via-teal-500/10 to-blue-500/0 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-1000">
                    </div>
                    <div class="relative p-4 sm:p-8 flex flex-col sm:flex-row items-start gap-4 sm:gap-6">
                        <div class="relative">
                            <div
                                class="absolute inset-0 bg-teal-400/20 rounded-xl blur-xl group-hover:blur-2xl transition-all">
                            </div>
                            <div
                                class="relative w-16 h-16 rounded-xl bg-gradient-to-br from-teal-500/20 to-blue-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <i class="fa-solid fa-lightbulb text-3xl text-teal-400"></i>
                            </div>
                        </div>
                        <div>
                            <h3
                                class="text-2xl font-bold text-white sm:mb-4 group-hover:text-teal-400 transition-colors">
                                Innovation
                            </h3>
                            <p class="text-gray-300 leading-relaxed">
                                We are committed to our technologies to provide high-quality
                                solutions that would help other organizations transform
                                their business.
                            </p>
                            <div class="mt-6 flex flex-wrap gap-3">
                                <span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-sm">Forward
                                    Thinking</span>
                                <span class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-sm">Creative
                                    Solutions</span>
                                <span class="px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 text-sm">Tech
                                    Leadership</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="group relative bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-2xl overflow-hidden">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-blue-500/0 via-blue-500/10 to-purple-500/0 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-1000">
                    </div>
                    <div class="relative p-4 sm:p-8 flex flex-col sm:flex-row items-start gap-4 sm:gap-6">
                        <div class="relative">
                            <div
                                class="absolute inset-0 bg-blue-400/20 rounded-xl blur-xl group-hover:blur-2xl transition-all">
                            </div>
                            <div
                                class="relative w-16 h-16 rounded-xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <i class="fa-solid fa-star text-3xl text-blue-400"></i>
                            </div>
                        </div>
                        <div>
                            <h3
                                class="text-2xl font-bold text-white sm:mb-4 group-hover:text-blue-400 transition-colors">
                                Excellence
                            </h3>
                            <p class="text-gray-300 leading-relaxed">
                                Our work is characterized by quality, which is reflected in
                                the effectiveness, reliability, and positive contribution to
                                the improvement of organizations.
                            </p>
                            <div class="mt-6 flex flex-wrap gap-3">
                                <span class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-sm">Quality
                                    First</span>
                                <span class="px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 text-sm">Best
                                    Practices</span>
                                <span class="px-3 py-1 rounded-full bg-pink-500/20 text-pink-300 text-sm">Continuous
                                    Growth</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="group relative bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-2xl overflow-hidden">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-purple-500/0 via-purple-500/10 to-pink-500/0 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-1000">
                    </div>
                    <div class="relative p-4 sm:p-8 flex flex-col sm:flex-row items-start gap-4 sm:gap-6">
                        <div class="relative">
                            <div
                                class="absolute inset-0 bg-purple-400/20 rounded-xl blur-xl group-hover:blur-2xl transition-all">
                            </div>
                            <div
                                class="relative w-16 h-16 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <i class="fa-solid fa-users text-3xl text-purple-400"></i>
                            </div>
                        </div>
                        <div>
                            <h3
                                class="text-2xl font-bold text-white sm:mb-4 group-hover:text-purple-400 transition-colors">
                                Customer-Centricity
                            </h3>
                            <p class="text-gray-300 leading-relaxed">
                                It is not only the clients who work with you, but rather the
                                success of the individuals that forms our success. That is
                                why our primary focus is.
                            </p>
                            <div class="mt-6 flex flex-wrap gap-3">
                                <span class="px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 text-sm">Client
                                    Focus</span>
                                <span class="px-3 py-1 rounded-full bg-pink-500/20 text-pink-300 text-sm">Dedicated
                                    Support</span>
                                <span
                                    class="px-3 py-1 rounded-full bg-red-500/20 text-red-300 text-sm">Partnership</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="group relative bg-gradient-to-br from-pink-500/10 to-red-500/10 rounded-2xl overflow-hidden">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-pink-500/0 via-pink-500/10 to-red-500/0 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-1000">
                    </div>
                    <div class="relative p-4 sm:p-8 flex flex-col sm:flex-row items-start gap-4 sm:gap-6">
                        <div class="relative">
                            <div
                                class="absolute inset-0 bg-pink-400/20 rounded-xl blur-xl group-hover:blur-2xl transition-all">
                            </div>
                            <div
                                class="relative w-16 h-16 rounded-xl bg-gradient-to-br from-pink-500/20 to-red-500/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <i class="fa-solid fa-shield-halved text-3xl text-pink-400"></i>
                            </div>
                        </div>
                        <div>
                            <h3
                                class="text-2xl font-bold text-white sm:mb-4 group-hover:text-pink-400 transition-colors">
                                Integrity
                            </h3>
                            <p class="text-gray-300 leading-relaxed">
                                We have a policy of dealing with integrity so as to
                                establish loyalty between our company and the clients or any
                                other stakeholders.
                            </p>
                            <div class="mt-6 flex flex-wrap gap-3">
                                <span class="px-3 py-1 rounded-full bg-pink-500/20 text-pink-300 text-sm">Trust</span>
                                <span
                                    class="px-3 py-1 rounded-full bg-red-500/20 text-red-300 text-sm">Transparency</span>
                                <span
                                    class="px-3 py-1 rounded-full bg-orange-500/20 text-orange-300 text-sm">Ethics</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Leadership Team Section -->
    <section id="leadership-team" class="py-10 md:py-20 px-4">
        <div class="container mx-auto">
            <div class="text-center mb-16">
                <div class="relative inline-block">
                    <h2 class="relative text-3xl md:text-4xl font-bold text-white">
                        The Minds Behind Equitysoft Technologies
                    </h2>
                </div>
                <p class="sm:text-xl text-gray-300 mt-6 max-w-3xl mx-auto">
                    Meet our visionary leadership team driving innovation and
                    excellence
                </p>
            </div>
            <div class="flex flex-col gap-12">
                <div class="group relative">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-teal-500/20 to-blue-500/20 rounded-3xl blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                    </div>
                    <div
                        class="relative flex flex-col md:flex-row gap-4 sm:gap-8 bg-gradient-to-br from-teal-500/10 to-blue-500/10 rounded-3xl p-4 sm:p-8 border border-teal-500/20">
                        <div class="text-center sm:text-left">
                            <div class="relative inline-block sm:w-[200px]">
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-teal-500/30 to-blue-500/30 rounded-2xl blur-xl">
                                </div>
                                <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/56407402146359-6.webp"
                                    class="relative rounded-2xl object-cover border-4 border-teal-500/30 group-hover:scale-105 transition-transform duration-500"
                                    alt="parth-rajani" />
                            </div>
                            <div class="mt-6">
                                <div class="flex justify-center sm:justify-start gap-4 mt-4">
                                    <a href="https://in.linkedin.com/in/parth-rajani" target="_blank"
                                        rel="noopener noreferrer">
                                        <span
                                            class="w-10 h-10 flex items-center justify-center rounded-full bg-white/5 text-gray-400 hover:bg-blue-500/20 hover:text-blue-400 transition-all cursor-pointer">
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
                        class="absolute inset-0 bg-gradient-to-r from-blue-500/20 to-purple-500/20 rounded-3xl blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                    </div>
                    <div
                        class="relative flex flex-col-reverse md:flex-row items-center gap-4 sm:gap-8 bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-3xl p-4 sm:p-8 border border-blue-500/20">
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
                                <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/09/hardik-rupareliya.webp"
                                    class="relative rounded-2xl object-cover border-4 border-blue-500/30 group-hover:scale-105 transition-transform duration-500"
                                    alt="hardik-rupareliya" />
                            </div>
                            <div class="mt-6">
                                <div class="flex justify-center md:justify-end gap-4 mt-4">
                                    <a href="https://in.linkedin.com/in/hardik-rupareliya-ceo" target="_blank"
                                        rel="noopener noreferrer">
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
                <div class="group relative">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-3xl blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                    </div>
                    <div
                        class="relative flex flex-col md:flex-row gap-4 sm:gap-8 bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-3xl p-4 sm:p-8 border border-purple-500/20">
                        <div class="text-center sm:text-left sm:w-1/3">
                            <div class="relative inline-block sm:w-[200px]">
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-purple-500/30 to-pink-500/30 rounded-2xl blur-xl">
                                </div>
                                <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/56407402146359-4.webp"
                                    class="relative rounded-2xl object-cover border-4 border-purple-500/30 group-hover:scale-105 transition-transform duration-500"
                                    alt="mehul-rupavatiya" />
                            </div>
                            <div class="mt-6">
                                <div class="flex justify-center sm:justify-start gap-4 mt-4">
                                    <a href="https://www.linkedin.com/in/mehul-rupavatiya-7275baaa" target="_blank"
                                        rel="noopener noreferrer">
                                        <span
                                            class="w-10 h-10 flex items-center justify-center rounded-full bg-white/5 text-gray-400 hover:bg-blue-500/20 hover:text-blue-400 transition-all cursor-pointer">
                                            <i class="fa-brands fa-linkedin text-xl"></i>
                                        </span>
                                    </a>
                                    <!-- <span
                                        class="w-10 h-10 flex items-center justify-center rounded-full bg-white/5 text-gray-400 hover:bg-purple-500/20 hover:text-purple-400 transition-all cursor-pointer">
                                        <i class="fa-brands fa-twitter text-xl"></i>
                                    </span> -->
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="mb-2 text-center sm:text-left">
                                <h3 class="text-xl xl:text-3xl font-bold text-white">
                                    Mr. Mehul Rupavatiya
                                </h3>
                                <p class="text-purple-400 font-medium mt-2">
                                    Co-Founder &amp; Delivery Head
                                </p>
                            </div>
                            <p class="sm:text-xl text-center sm:text-left text-gray-300 leading-relaxed">
                                At Equitysoft Technologies, we aim to catalyze progress and growth by delivering exceptional products and services that enrich people’s lives. We are driven by a passion for excellence and a commitment to our customers, employees, and communities. With determination and a focus on innovation, we will continue to be a leader in our industry, creating opportunities for growth and positively impacting the world.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Timeline Section -->
    <section id="company-timeline"
        class="py-10 md:py-20 px-4 overflow-hidden bg-gradient-to-r from-teal-800 to-blue-900">
        <div class="container mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white">
                    Our Growth Journey
                </h2>
                <p class="sm:text-xl text-gray-300 mt-6 max-w-3xl mx-auto">
                    A timeline of milestones and achievements that shaped our success
                </p>
            </div>

            <div class="container mx-auto sm:px-4 max-w-5xl">
                <div class="swiper-container history-timeline">
                    <div class="swiper-wrapper">
                        <?php
                        $args = array(
                            'post_type' => 'about-us-timeline',
                            'posts_per_page' => -1, // or limit as needed
                            'orderby' => 'date',
                            'order' => 'ASC',
                        );

                        $timeline_query = new WP_Query($args);

                        if ($timeline_query->have_posts()):
                            while ($timeline_query->have_posts()):
                                $timeline_query->the_post();
                                $year = get_the_title(); // Assuming year is in the title
                                $content = get_field('year_text', get_the_ID()); // or use get_the_content()
                                $bg_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
                                ?>
                                <div class="swiper-slide relative bg-cover bg-center bg-no-repeat rounded-xl text-white" data-year="<?php echo esc_attr($year); ?>">
                                    <!-- Gradient Overlay -->
                                    <!-- <div
                                        class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-teal-800/30 to-transparent rounded-xl">
                                    </div> -->

                                    <!-- Content Positioned at Bottom -->
                                    <div
                                        class="p-4 sm:p-8 z-10 bg-gradient-to-t from-gray-900/80 via-teal-800/30 to-transparent rounded-xl">
                                        <img class="h-auto w-full rounded-xl mb-4"
                                            src="<?php echo esc_url($bg_image); ?>"
                                            alt="timeline-image">
                                        <h3 class="text-5xl sm:text-7xl font-bold mb-4 opacity-70">
                                            <?php echo esc_html($year); ?>
                                        </h3>
                                        <p class="text-xs sm:text-base text-gray-200">
                                            <?php echo wp_kses_post($content); ?>
                                        </p>
                                    </div>
                                </div>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>

                        <!-- Additional slides can be added here in the future -->
                    </div>
                </div>

                <!-- Timeline Container -->
                <div class="timeline-container relative w-full mx-auto mt-16 hidden sm:block">
                    <!-- Timeline Year Labels -->
                    <div id="timeline-years" class="flex justify-between text-white font-medium mb-2">
                        <!-- Years will be dynamically generated -->
                    </div>

                    <!-- Timeline Bar with Dots -->
                    <div class="timeline-bar-container relative">
                        <!-- Base Line -->
                        <div class="timeline-base h-1 bg-white w-full absolute transform -translate-y-1/2"></div>

                        <!-- Progress Line -->
                        <div id="progress-bar"
                            class="timeline-progress h-1 bg-white absolute transform -translate-y-1/2 left-0"
                            style="width: 0%"></div>

                        <!-- Timeline Dots -->
                        <div id="timeline-dots" class="absolute top-0 left-0 w-full">
                            <!-- Dots will be dynamically generated -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .history-timeline .swiper-wrapper {
                height: auto !important;
            }

            .timeline-bar-container {
                height: 28px;
                position: relative;
            }

            .timeline-base {
                opacity: 0.3;
            }

            .timeline-dot {
                width: 16px;
                height: 16px;
                background-color: rgba(255, 255, 255, 0.5);
                border: 2px solid white;
                border-radius: 50%;
                position: absolute;
                top: 50%;
                transform: translate(-50%, -50%);
                z-index: 2;
                transition: all 0.3s ease;
                cursor: pointer;
            }

            .timeline-dot.completed {
                background-color: white;
                border-color: white;
            }

            .timeline-dot.active {
                width: 28px;
                height: 28px;
                background-color: white;
                box-shadow: 0 0 10px rgba(255, 255, 255, 0.7);
            }

            .timeline-year {
                position: absolute;
                top: -28px;
                transform: translateX(-50%);
                text-align: center;
            }

            .history-timeline .swiper-slide {
                /* height: 500px !important;
                max-height: 500px !important; */
                opacity: 0;
                transition: opacity 0.5s ease;
                touch-action: pan-y;
            }

            .swiper-slide-active {
                opacity: 1;
            }

            .swiper-button-next,
            .swiper-button-prev {
                color: rgba(255, 255, 255, 0.8) !important;
                transition: all 0.3s ease;
            }

            .swiper-button-next:hover,
            .swiper-button-prev:hover {
                color: white !important;
                transform: scale(1.1);
            }

            @media (max-width: 768px) {
                .timeline-dot {
                    width: 12px;
                    height: 12px;
                }

                .timeline-dot.active {
                    width: 20px;
                    height: 20px;
                }

                .timeline-year {
                    font-size: 0.875rem;
                }
            }
        </style>


        <script>
            document.addEventListener("DOMContentLoaded", function () {
                // Get all slides and extract years
                const slides = document.querySelectorAll(
                    ".history-timeline .swiper-slide"
                );
                const years = Array.from(slides).map((slide) =>
                    slide.getAttribute("data-year")
                );

                // Generate year labels and dots dynamically
                const timelineYears = document.getElementById("timeline-years");
                const timelineDots = document.getElementById("timeline-dots");

                // Clear any existing content
                timelineYears.innerHTML = "";
                timelineDots.innerHTML = "";

                // Calculate positions based on total number of years
                years.forEach((year, index) => {
                    const position = (index / (years.length - 1)) * 100;

                    // Create dot element
                    const dot = document.createElement("div");
                    dot.className = "timeline-dot";
                    dot.setAttribute("data-index", index);
                    dot.style.left = `${position}%`;
                    timelineDots.appendChild(dot);

                    // Create year label
                    const yearLabel = document.createElement("div");
                    yearLabel.className = "timeline-year";
                    yearLabel.textContent = year;
                    yearLabel.style.left = `${position}%`;
                    timelineYears.appendChild(yearLabel);
                });

                // Re-select dots after creating them dynamically
                const dots = document.querySelectorAll(".timeline-dot");
                const progressBar = document.getElementById("progress-bar");

                // Initialize Swiper
                const swiper = new Swiper(".swiper-container", {
                    effect: "fade",
                    fadeEffect: {
                        crossFade: true,
                    },
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                        loop: true,
                    },
                    speed: 700,
                    allowTouchMove: true,
                    touchRatio: 1,
                    grabCursor: true,
                    threshold: 20,
                    spaceBetween: 30,
                    observer: true,
                    observeParents: true,
                    resistance: true,
                    resistanceRatio: 0.85,
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                    keyboard: {
                        enabled: true,
                    },
                });

                // Initial timeline setup
                updateTimeline(0);

                // Add event listener for slide change
                swiper.on("slideChange", function () {
                    updateTimeline(swiper.activeIndex);
                });

                // Add click event listeners to dots
                dots.forEach((dot, index) => {
                    dot.addEventListener("click", () => {
                        swiper.slideTo(index);
                    });
                });

                // Function to update the timeline
                function updateTimeline(activeIndex) {
                    // Update dots
                    dots.forEach((dot, i) => {
                        // Reset all dots
                        dot.classList.remove("active", "completed");

                        // Set completed dots
                        if (i < activeIndex) {
                            dot.classList.add("completed");
                        }
                        // Set active dot
                        else if (i === activeIndex) {
                            dot.classList.add("active");
                        }
                    });

                    // Update progress bar - only if there are dots
                    if (dots.length > 1) {
                        const totalDots = dots.length - 1;
                        const percentage = (activeIndex / totalDots) * 100;
                        progressBar.style.width = `${percentage}%`;
                    }
                }

                // Handle window resize for responsiveness
                window.addEventListener("resize", function () {
                    swiper.update();
                });
            });
        </script>
    </section>
    <!-- Success Partners Swiper -->
    <section id="partners" class="py-10 sm:py-20 px-4 bg-black/30">
        <div class="container mx-auto">
            <div
                class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900/50 to-slate-800/50 border border-white/10 p-6 sm:p-12">
                <div
                    class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse">
                </div>
                <div class="relative flex flex-col md:flex-row gap-8">
                    <div class="flex flex-col justify-center gap-8">
                        <div class="space-y-2">
                            <span
                                class="text-teal-400 text-sm font-semibold tracking-wider uppercase block">Success</span>
                            <h2 class="text-3xl font-bold text-white">Featured In</h2>
                            <p class="text-gray-400 sm:max-w-[400px]">
                                Our clients say it best. Here’s how we’ve made a meaningful
                                impact on their journey.
                            </p>
                        </div>
                    </div>

                    <!-- Swiper Styles & Scripts -->
                    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" /> -->

                    <!-- Swiper Container -->
                    <div class="swiper partner-swiper w-full sm:w-[80vw]">
                        <div class="swiper-wrapper">
                            <!-- SLIDE 1 -->
                            <div
                                class="swiper-slide group min-w-[150px] relative h-full rounded-md p-2 transition-all duration-300">
                                <a rel="nofollow">
                                    <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Yourstory.svg"
                                        alt="Your Story" class="rounded-sm object-cover" />
                                </a>
                            </div>

                            <!-- SLIDE 2 -->
                            <div
                                class="swiper-slide group min-w-[150px] relative h-full rounded-md p-2 transition-all duration-300">
                                <a rel="nofollow">
                                    <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Yahoo.svg"
                                        alt="Yahoo" class="rounded-sm object-cover" />
                                </a>
                            </div>
                            <!-- SLIDE 3 -->
                            <div
                                class="swiper-slide group min-w-[150px] relative h-full rounded-md p-2 transition-all duration-300">
                                <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/revenue-cat.svg"
                                    alt="Revenue Cat" class="rounded-sm object-cover" />
                            </div>

                            <!-- SLIDE 4 -->
                            <div
                                class="swiper-slide group min-w-[150px] relative !h-full rounded-md p-2 transition-all duration-300">
                                <a rel="nofollow">
                                    <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/techcrunch.svg"
                                        alt="Tech Crunch" class="rounded-sm object-cover" />
                                </a>
                            </div>

                            <!-- SLIDE 6 -->
                            <div
                                class="swiper-slide group min-w-[150px] relative h-full rounded-md p-2 transition-all duration-300">
                                <a href="http://revenuecat" rel="nofollow" target="_blank">
                                    <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/Bloomberg.svg"
                                        alt="Bloomberg" class="rounded-sm object-cover" />
                                </a>
                            </div>
                        </div>
                    </div>
                    <style>
                        .partner-swiper .swiper-slide {
                            display: flex;
                            justify-content: center;
                            align-items: center;
                        }
                    </style>
                    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
                    <script>
                        const swiper = new Swiper(".partner-swiper", {
                            loop: true,
                            autoplay: {
                                delay: 2000,
                                disableOnInteraction: true,
                            },
                            breakpoints: {
                                640: {
                                    slidesPerView: 1,
                                    spaceBetween: 5,
                                },

                                768: {
                                    slidesPerView: 2,
                                    spaceBetween: 10,
                                },

                                1024: {
                                    slidesPerView: 3,
                                    spaceBetween: 20,
                                },
                                1440: {
                                    slidesPerView: 4,
                                    spaceBetween: 20,
                                },
                            },
                        });
                    </script>
                </div>
            </div>
        </div>
    </section>
    <!-- Events Section -->
    <section id="events" class="py-10 md:py-20 px-4">
        <div class="container mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <!-- <span class="text-teal-400 text-sm font-semibold uppercase block mb-2">
                    Upcoming Events
                </span> -->
                <h2 class="text-3xl md:text-4xl font-bold text-white">
                    Events
                </h2>
                <p class="text-gray-300 mt-4 max-w-xl mx-auto">
                    Discover the latest tech events where innovation meets excellence.
                </p>
            </div>

            <?php
$events = [];
if (have_rows('event_details')):
    while (have_rows('event_details')):
        the_row();
        $serial = get_sub_field('serial_number'); // Replace with your actual ACF field name
        $events[] = [
            'serial'      => $serial,
            'title'       => get_sub_field('event_title'),
            'description' => get_sub_field('event_short_description'),
            'image'       => get_sub_field('event_image'),
            'location'    => get_sub_field('event_location'),
            'date'        => get_sub_field('event_date'),
            'url'         => get_sub_field('event_page_url'),
        ];
    endwhile;

      // Sort by serial number descending
    usort($events, function($a, $b) {
        return intval($a['serial']) - intval($b['serial']);
    });


    ?>
    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-8 h-full">
        <?php foreach ($events as $event): ?>
            <a href="<?php echo esc_url($event['url']); ?>" target="_blank" rel="noopener" class="h-full">
                <div class="group bg-gradient-to-br from-teal-500/10 to-blue-500/10 border border-transparent hover:border-teal-400/30 rounded-2xl overflow-hidden transform transition duration-300 hover:shadow-lg hover:scale-[1.02] h-full">
                    <div class="overflow-hidden h-[250px]">
                        <img src="<?php echo esc_url($event['image']['url']); ?>"
                             alt="<?php echo esc_attr($event['image']['alt'] ?? $event['title']); ?>"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
                    </div>
                    <div class="p-6">
                        <h3 class="text-white text-xl font-bold mb-2"><?php echo esc_html($event['title']); ?></h3>
                        <p class="text-gray-300 text-sm mb-4"><?php echo esc_html($event['description']); ?></p>
                        <div class="flex flex-col items-left gap-4 text-sm text-gray-300">
                            <div class="flex items-left gap-2">
                                <i class="fa-solid fa-calendar text-teal-400"></i>
                                <?php echo esc_html($event['date']); ?>
                            </div>
                            <div class="flex items-left gap-2">
                                <i class="fa-solid fa-location-dot text-teal-400"></i>
                                <?php echo esc_html($event['location']); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

        </div>
    </section>
    <!-- Industry Leaders Section -->
    <?php get_template_part('template-parts/industry-leaders/industry-leaders-part'); ?>
</div>
<?php

get_footer();
