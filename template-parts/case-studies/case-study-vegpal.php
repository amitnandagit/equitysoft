<?php
/**
 * Template Name: Vegpal
 */
//get_header();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="<?php echo get_site_url();?>/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-32x32.png" sizes="32x32" alt="equitysoft-favicon" />
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Merriweather+Sans:ital,wght@0,300..800;1,300..800&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = {
            "theme": {
                "extend": {
                    "colors": {
                        "primary": "rgba(254, 131, 27, 1)",
                        "primary-light": "rgba(61, 177, 141, 0.1)",
                        "mint-bg": "#E8F5F0"
                    },
                    "fontFamily": {
                        "Manrope": [
                            "Manrope",
                            "sans-serif"
                        ],
                        "MerriweatherSans": [
                            "Merriweather Sans",
                            "sans-serif"
                        ],
                        "Raleway": [
                            "Raleway",
                            "sans-serif"
                        ]
                    },
                    keyframes: {
                        'minor-rotate': {
                            '0%, 100%': { transform: 'rotate(0deg)' },
                            '50%': { transform: 'rotate(5deg)' },
                        },
                    },
                    animation: {
                        'minor-rotate': 'minor-rotate 1s ease-in-out infinite',
                    },
                }
            }
        };
    </script>

    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>

 <?php wp_head(); ?>
 </head>
<body>
    <main>

        <!-- Hero Section -->
        <section class="relative bg-[url(<?php echo get_site_url();?>/wp-content/uploads/2025/07/hero-bg-1-scaled.webp)] bg-cover bg-right lg:bg-bottom">
            <div class="min-h-screen max-w-[1800px] mx-auto w-[90%]">

                <div
                    class="absolute hidden lg:block bottom-0 left-0 font-Manrope py-8 px-20 font-semibold text-5xl text-white text-center  bg-gradient-to-r from-[rgba(124,252,170,0.5)] to-[rgba(0,51,18,0.1)]">
                    <p style="-webkit-text-stroke: 2px white; -webkit-text-fill-color: transparent;"
                        class="text-7xl [text-shadow:5px_4px_4px_rgba(0,0,0,0.25)]">
                        35k+</p>
                    <p class="[text-shadow:5px_4px_4px_rgba(0,0,0,0.25)]">Downloads</p>
                </div>

                <div
                    class="relative min-h-[calc(100vh-100px)] float-right mt-10 flex flex-col items-center justify-center h-full gap-10 md:gap-28">
                    <div class="flex flex-col items-center gap-4">
                        <img class="max-w-sm" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/logo.webp" alt="vegpal-logo">
                        <h1 class="font-MerriweatherSans text-4xl text-white/80 font-[300] text-center">Join the Global
                            Plant-Powered <span class="text-white font-[400]">
                                Dating <br> & Friendship Community
                            </span> </h1>
                    </div>

                    <div
                        class="relative group border hover:rotate-[-5deg] transition-transform duration-500 border-white bg-gradient-to-r rounded-[40px] from-[rgba(124,252,170,0.5)] to-[rgba(0,51,18,0.5)] pt-16 pb-10 px-14">

                        <!-- Grow Icon: centered above -->
                        <div
                            class="absolute -top-10 left-1/2 group-hover:-translate-x-[150px] group-hover:rotate-[-360deg] -translate-x-1/2 p-3 w-fit bg-black border-2 border-white rounded-full transition-transform duration-1000">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/grow.webp" alt="grow">
                        </div>

                        <!-- Fund Amount -->
                        <p
                            class="font-Raleway font-bold text-7xl text-white text-center group-hover:-translate-x-[30px] group-hover:rotate-[-5deg] transition-transform duration-1000">
                            $92,500</p>
                        <!-- Fund Raised: centered below -->
                        <div
                            class="absolute -bottom-5 left-1/2 text-nowrap group-hover:-translate-x-[150px] -translate-x-1/2 py-2 font-Raleway px-8 bg-[rgba(185,255,210,1)] text-[rgba(5,46,20,1)] text-center font-semibold text-2xl rounded-full transition-transform duration-1000">
                            Fund Raised
                        </div>
                    </div>

                    <div class="lg:hidden font-Manrope py-8 w-full font-semibold text-5xl text-white text-center">
                        <p style="-webkit-text-stroke: 2px white; -webkit-text-fill-color: transparent;"
                            class="text-7xl [text-shadow:5px_4px_4px_rgba(0,0,0,0.25)]">
                            35k+</p>
                        <p class="[text-shadow:5px_4px_4px_rgba(0,0,0,0.25)]">Downloads</p>
                    </div>

                </div>

            </div>
        </section>

        <!-- Project Overview Section -->
        <section class="relative bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/vegpal-overview-bg.webp')] bg-cover bg-bottom bg-left bg-no-repeat py-10">
            <img class="hidden sm:block absolute right-6 top-20 md:top-10 max-w-[80px] md:max-w-[150px] animate-minor-rotate"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/triangle-illustration.webp" alt="illustration">
            <div
                class="md:min-h-screen max-w-[1800px] mx-auto w-[90%] flex flex-col lg:flex-row items-center justify-between gap-10">

                <div class="max-w-xl">
                    <div>
                        <div
                            class="relative overflow-hidden bg-[url(<?php echo get_site_url();?>/wp-content/uploads/2025/07/overview-img-scaled.webp)] bg-cover bg-center h-[350px] rounded-[40px]">
                            <img class="absolute top-0 -right-20 sm:right-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/checker-pattern.webp"
                                alt="overview">
                        </div>
                    </div>

                    <h2
                        class="font-MerriweatherSans text-4xl md:text-6xl text-white font-bold text-center mt-10 tracking-wide">
                        Project Overview
                    </h2>
                    <p class="font-MerriweatherSans text-xl md:text-2xl text-white/80 font-[300] text-justify mt-8">
                        Vegpal is a
                        thriving
                        plant-powered global community and support network. Vegpal helps people live their best vegan
                        lives through quality connections, community support and live events. Vegpal is a dating
                        application designed for individuals who follow a vegan lifestyle.</p>
                </div>
                <div>
                </div>


            </div>
        </section>

        <!-- Project Features Section -->
        <section class="relative bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/features-bg-1.webp')] bg-cover bg-bottom bg-left bg-no-repeat py-10">
            <img class="hidden sm:block absolute right-6 bottom-20 md:bottom-10 max-w-[80px] md:max-w-[150px] animate-minor-rotate"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/triangle-illustration.webp" alt="illustration">
            <div
                class="min-h-screen max-w-[1800px] mx-auto w-[90%] grid grid-cols-1 md:grid-cols-2 md:ga-20 items-center justify-between">
                <div
                    class="relative hover:rotate-[2deg] transition-transform duration-300 group overflow-hidden bg-gradient-to-t to-[rgba(154,212,175,1)] from-[rgba(163,203,255,1)] pt-8 rounded-[70px] w-full md:max-w-2xl">
                    <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/vegpal-features-mobile-mockup.webp" alt="project-features-mobile-mockup"
                        class="max-w-[200px] sm:max-w-[400px] mx-auto relative z-10 group-hover:translate-y-20 group-hover:scale-110 group-hover:rotate-[-5deg] transition-transform duration-300">
                    <img class="absolute top-10 group-hover:scale-110 transition-transform duration-300"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/weave-pattern.webp" alt="weavy-pattern">
                    <img class="absolute top-10 left-0 group-hover:scale-110 transition-transform duration-300"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/weavy-pattern-left.webp" alt="weavy-pattern-left">
                    <img class="absolute bottom-10 right-0 group-hover:scale-110 transition-transform duration-300"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/weavy-pattern-right.webp" alt="weavy-pattern-right">
                </div>
                <div class="">
                    <h2
                        class="font-MerriweatherSans text-4xl md:text-6xl text-white font-bold text-center mt-10 tracking-wide">
                        Project Features
                    </h2>
                    <ul class="mt-10 text-xl md:text-4xl flex flex-col gap-6 md:gap-10 max-w-lg mx-auto text-white">
                        <li class="flex items-center">
                            <img class="mt-1 mr-4 w-6 md:w-8 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon.webp"
                                alt="bullet icon">
                            <span class="text-left">
                                Attend live events
                            </span>
                        </li>
                        <li class="flex items-center">
                            <img class="mt-1 mr-4 w-6 md:w-8 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon.webp"
                                alt="bullet icon">
                            <span class="text-left">
                                Match with other vegans
                            </span>
                        </li>
                        <li class="flex items-center">
                            <img class="mt-1 mr-4 w-6 md:w-8 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon.webp"
                                alt="bullet icon">
                            <span class="text-left">
                                Change lives
                            </span>
                        </li>
                        <li class="flex items-center">
                            <img class="mt-1 mr-4 w-6 md:w-8 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon.webp"
                                alt="bullet icon">
                            <span class="text-left">
                                User Profiles
                            </span>
                        </li>
                        <li class="flex items-center">
                            <img class="mt-1 mr-4 w-6 md:w-8 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon.webp"
                                alt="bullet icon">
                            <span class="text-left">
                                Messaging and Chat
                            </span>
                        </li>
                        <li class="flex items-center">
                            <img class="mt-1 mr-4 w-6 md:w-8 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon.webp"
                                alt="bullet icon">
                            <span class="text-left">
                                Search and Filters
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Mobile Flow Section -->
        <section class="bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/flow-bg.webp')] bg-cover bg-bottom bg-no-repeat py-20 relative">
            <div
                class="min-h-screen max-w-[1500px] mx-auto w-[90%] grid grid-cols-1 lg:grid-cols-3 gap-10 items-center justify-between">
                <div class="flex flex-col items-center justify-between gap-6">
                    <img class="relative right-[-150px] hidden lg:block" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/static-arrow.webp"
                        alt="mobile-mockup">
                    <div
                        class="bg-gradient-to-r from-[rgba(159,255,194,0)] to-[rgba(159,255,194,0.25)] border border-white/20 rounded-2xl max-w-sm text-xl text-white p-4">
                        <p>Join a global community of plant-powered members. Create and attend live events</p>
                    </div>
                    <img class="max-w-[150px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/animated-arrow.gif" alt="mobile-mockup">
                    <img class="max-w-[300px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/flow-mockup-left.webp" alt="mobile-mockup">
                    <img class="max-w-[150px] rotate-180" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/animated-arrow.gif" alt="mobile-mockup">
                    <div
                        class="bg-gradient-to-r from-[rgba(159,255,194,0)] to-[rgba(159,255,194,0.25)] border border-white/20 rounded-2xl max-w-sm text-xl text-white p-4">
                        <p>Join a global community of plant-powered members. Create and attend live events</p>
                    </div>
                    <img class="relative right-[-150px] scale-y-[-1] hidden lg:block" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/static-arrow.webp"
                        alt="mobile-mockup">
                </div>
                <div class="flex flex-col items-center justify-between gap-20">
                    <img class="max-w-[300px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/flow-mockup-top.webp" alt="mobile-mockup">
                    <img class="max-w-[300px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/flow-mockup-bottom.webp" alt="mobile-mockup">
                </div>
                <div class="flex flex-col items-center justify-between gap-6">
                    <img class="relative left-[-150px] scale-x-[-1] hidden lg:block" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/static-arrow.webp"
                        alt="mobile-mockup">
                    <div
                        class="bg-gradient-to-r from-[rgba(159,255,194,0)] to-[rgba(159,255,194,0.25)] border border-white/20 rounded-2xl max-w-sm text-xl text-white p-4">
                        <p>Join a global community of plant-powered members. Create and attend live events</p>
                    </div>
                    <img class="max-w-[150px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/animated-arrow.gif" alt="mobile-mockup">
                    <img class="max-w-[300px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/flow-mockup-right.webp" alt="mobile-mockup">
                    <img class="max-w-[150px] rotate-180" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/animated-arrow.gif" alt="mobile-mockup">
                    <div
                        class="bg-gradient-to-r from-[rgba(159,255,194,0)] to-[rgba(159,255,194,0.25)] border border-white/20 rounded-2xl max-w-sm text-xl text-white p-4">
                        <p>Join a global community of plant-powered members. Create and attend live events</p>
                    </div>
                    <img class="relative left-[-150px] scale-y-[-1] scale-x-[-1] hidden lg:block"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/static-arrow.webp" alt="mobile-mockup">
                </div>
            </div>
        </section>

        <!-- Problem Statement & Solution Section -->
        <section
            class="relative bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/features-bg-1.webp')] bg-cover bg-bottom bg-no-repeat py-10 md:py-20 overflow-hidden">
            <img class="hidden sm:block absolute -right-4 top-20 md:top-10 max-w-[100px] md:max-w-[150px] animate-minor-rotate"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/illustration.webp" alt="illustration">
            <div class="min-h-[600px] max-w-[1800px] mx-auto w-[90%]">
                <h2 class=" text-4xl md:text-6xl text-white font-bold">
                    Vegpal is powered by <span
                        class="bg-gradient-to-l from-[rgba(163,203,255,1)] to-[rgba(185,255,210,1)] bg-clip-text text-transparent font-bold">vegans</span>
                    <br class="hidden sm:block"> and aspiring <span
                        class="bg-gradient-to-l from-[rgba(163,203,255,1)] to-[rgba(185,255,210,1)] bg-clip-text text-transparent font-bold">vegans</span>.
                </h2>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center justify-between mt-20">
                    <div
                        class="group bg-gradient-to-r from-[rgba(255,255,255,0)] to-[rgba(255,255,255,0.15)]  text-white border border-white/25 rounded-[40px] p-8">
                        <div class="flex items-center gap-4 mb-8">
                            <img class="group-hover:-rotate-[20deg] group-hover:scale-110 transition-transform duration-300"
                                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/heading-bullet.webp" alt="bullet-icon">
                            <h3
                                class="text-3xl md:text-4xl text-white group-hover:scale-105 transition-transform duration-300">
                                Problem Statement
                            </h3>
                        </div>
                        <ul class="mt-10 text-xl md:text-2xl flex flex-col gap-6 md:gap-10">
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 group-hover:-rotate-90 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-arrow-down.webp" alt="bullet icon">
                                <span class="text-left">
                                    Define the need for a vegetarian-focused dating app.
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 group-hover:-rotate-90 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-arrow-down.webp" alt="bullet icon">
                                <span class="text-left">
                                    Highlight the challenges faced by vegetarians in traditional dating apps.
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 group-hover:-rotate-90 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-arrow-down.webp" alt="bullet icon">
                                <span class="text-left">
                                    Identify the primary users: vegetarians and vegans seeking like-minded partners.
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 group-hover:-rotate-90 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-arrow-down.webp" alt="bullet icon">
                                <span class="text-left">
                                    Explore the growth and potential of the vegetarian/vegan lifestyle market.
                                </span>
                            </li>
                        </ul>
                    </div>
                    <div
                        class="group bg-gradient-to-r from-[rgba(255,255,255,0)] to-[rgba(255,255,255,0.15)]  text-white border border-white/25 rounded-[40px] p-8">
                        <div class="flex items-center gap-4 mb-8">
                            <img class="group-hover:-rotate-[20deg] group-hover:scale-110 transition-transform duration-300"
                                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/heading-bullet.webp" alt="bullet-icon">
                            <h3
                                class="text-3xl md:text-4xl text-white group-hover:scale-105 transition-transform duration-300">
                                Possible Solution
                            </h3>
                        </div>
                        <ul class="mt-10 text-xl md:text-2xl flex flex-col gap-6 md:gap-10">
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 group-hover:-rotate-90 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-arrow-down.webp" alt="bullet icon">
                                <span class="text-left">
                                    Users can create profiles highlighting their dietary preferences (e.g., vegan,
                                    vegetarian, pescatarian)
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 group-hover:-rotate-90 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-arrow-down.webp" alt="bullet icon">
                                <span class="text-left">
                                    Include lifestyle choices such as organic, eco-friendly etc.
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 group-hover:-rotate-90 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-arrow-down.webp" alt="bullet icon">
                                <span class="text-left">
                                    Option to specify cooking skills, favorite dishes, and ethical values related to
                                    food.
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 group-hover:-rotate-90 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-arrow-down.webp" alt="bullet icon">
                                <span class="text-left">
                                    Seamless chat functionality to initiate conversations based on shared interests.
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Download Now Section -->
        <section
            class="relative bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/features-bg-1.webp')] bg-cover bg-bottom bg-no-repeat py-10 overflow-hidden">
            <img class="hidden sm:block absolute right-6 top-20 md:top-10 max-w-[80px] md:max-w-[150px] animate-minor-rotate"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/triangle-illustration.webp" alt="illustration">
            <div class="max-w-[1800px] flex flex-col md:flex-row items-center justify-center gap-10 mx-auto w-[90%]">
                <div>
                    <h2 class=" text-4xl md:text-6xl text-white font-bold">
                        Join <span
                            class="bg-gradient-to-l from-[rgba(163,203,255,1)] to-[rgba(185,255,210,1)] bg-clip-text text-transparent font-bold">VegPal</span>
                        and Meet <br class="hidden sm:block"> Your Veg <span
                            class="bg-gradient-to-l from-[rgba(163,203,255,1)] to-[rgba(185,255,210,1)] bg-clip-text text-transparent font-bold">Match</span>
                        Today!
                    </h2>

                    <!-- <div class="flex items-center gap-6 mt-10">
                        <a class="border p-2 rounded-lg border-transparent hover:scale-110 hover:border-[rgba(185,255,210,1)] transition-all duration-500"
                            href="#" rel="noopener noreferrer">
                            <img src="<?php //echo get_site_url();?>/wp-content/uploads/2025/07/playstore.webp" alt="playstore" class="md:max-w-[200px]">
                        </a>
                        <a class="border p-2 rounded-lg border-transparent hover:scale-110 hover:border-[rgba(185,255,210,1)] transition-all duration-300"
                            href="#" rel="noopener noreferrer">
                            <img src="<?php //echo get_site_url();?>/wp-content/uploads/2025/07/appstore.webp" alt="appstore" class="md:max-w-[200px]">
                        </a>
                    </div> -->
                   <a class="inline-block mt-6" href="<?php echo get_site_url();?>/contact-us/" target="_blank">
                        <button
                            class="text-black text-xl font-semibold hover:bg-gradient-to-l bg-gradient-to-r from-[rgba(163,203,255,1)] to-[rgba(185,255,210,1)] px-6 py-2 rounded-lg border-none hover:scale-110 transition-all duration-500">
                            Talk to Us
                        </button>
                    </a>
                </div>
              
                <img class="transition-transform duration-300 rotate-[10deg] translate-y-48 scale-110 hover:scale-[1] hover:translate-y-0 hover:rotate-0"
                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/download-mockup-1.webp" alt="download-app-mobile-mockup">
            </div>
        </section>

        <!-- Client Testimonial Section -->
        <section
            class="relative bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/features-bg-1.webp')] bg-cover bg-bottom bg-no-repeat pt-10 overflow-hidden">
            <img class="hidden sm:block absolute right-6 top-20 md:top-10 max-w-[80px] md:max-w-[150px] animate-minor-rotate"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/triangle-illustration.webp" alt="illustration">
            <img class="hidden sm:block absolute left-6 bottom-20 md:bottom-10 max-w-[80px] md:max-w-[150px] animate-minor-rotate"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/dots-angle.webp" alt="dots-illustration">
            <div class="max-w-[1800px] flex flex-col md:flex-row items-center justify-between gap-10 mx-auto w-[90%]">
                <div class="">
                    <h2 class=" text-4xl md:text-6xl text-white font-bold">
                        Client Testimonial
                    </h2>
                    <div
                        class="flex flex-col gap-4 p-8 bg-[rgba(0, 51, 18, 0.5)] max-w-2xl border border-b-[10px] border-t-1 border-x-1 border-[rgba(154,212,175,1)] rounded-[40px] mt-10">
                        <img class="max-w-[40px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/quote-icon.webp" alt="quote-icon">
                        <blockquote class="text-white text-2xl">I’ve matched with many people and I have a few that I’ve
                            been
                            speaking to for
                            months. I’ve even met my best friend on here! We talk every day and it wouldn’t be possible
                            without Vegpal. Keep up the good work!</blockquote>
                        <div class="flex items-center gap-4 font-Manrope">
                            <img class="rounded-full max-w-[80px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/alex-mercer.webp"
                                alt="avatar">
                            <div>
                                <p class="text-[rgba(185,255,210,1)] font-bold">Alex Mercer</p>
                                <p class="text-white">Software Engineer</p>
                            </div>
                        </div>
                    </div>
                </div>
                <img class="sm:max-w-md xl:max-w-2xl animate-float relative -bottom-10"
                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/testimonial-mobile-mockup.webp" alt="download-app-mobile-mockup">
            </div>
        </section>

        <!-- Project Synopsis Section -->
        <section
            class="relative bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/features-bg-1.webp')] bg-cover bg-bottom bg-no-repeat py-20 overflow-hidden">
            <img class="hidden sm:block absolute -right-4 top-20 md:top-10 max-w-[100px] md:max-w-[150px] animate-minor-rotate"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/illustration.webp" alt="illustration">
            <img class="hidden sm:block absolute left-6 bottom-20 md:bottom-10 max-w-[80px] md:max-w-[150px] animate-minor-rotate"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/triangle-illustration.webp" alt="triangle-illustration">
            <div
                class="max-w-[1800px] flex flex-col md:flex-row items-center justify-center gap-10 md:gap-20 mx-auto w-[90%]">
                <div class="">
                    <h2 class=" text-4xl md:text-6xl text-white font-bold">
                        Project Synopsis
                    </h2>
                    <div class="flex flex-col gap-4 max-w-2xl mt-10">
                        <h3 style="-webkit-text-stroke: 1px rgba(185,255,210,1); -webkit-text-fill-color: transparent;"
                            class="text-4xl">Connecting Vegetarians and Vegans</h3>
                        <p class="text-white text-xl font-light">
                            VegPal is a specialized dating app designed to facilitate connections and meaningful
                            relationships within the vegetarian and vegan community. The app aims to provide a platform
                            where individuals following plant-based lifestyles can meet like-minded partners who share
                            similar dietary choices, values, and ethical beliefs.
                        </p>
                    </div>
                </div>

                <div class="relative group h-[400px] lg:h-[600px] w-[90%] sm:w-[500px] overflow-hidden rounded-[70px]">
                    <div
                        class="absolute bg-gradient-to-bl rounded-[70px] overflow-hidden border-r-[rgba(185,255,210,0.2)] border-b-[rgba(185,255,210,0.2)] border-r-[10px] border-b-[10px] h-[300px] sm:h-[350px] lg:h-[400px] w-full sm:w-[500px] bottom-0 from-[rgba(163,203,255,1)] to-[rgba(154,212,175,1)]">
                        <img class="absolute right-0 top-0 max-w-[100px] group-hover:scale-110 group-hover:rotate-[10deg] transition-transform duration-300"
                            src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/pattern-design.webp" alt="pattern-design">
                        <img class="absolute left-0 bottom-10 max-w-[100px] group-hover:scale-110 transition-transform duration-300"
                            src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/angle-line-pattern.webp" alt="angle-line-pattern">
                        <img class="absolute group-hover:-translate-x-10 left-0 bottom-20 max-w-[100px] group-hover:scale-110 transition-transform duration-300"
                            src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/angle-line-pattern.webp" alt="angle-line-pattern">
                    </div>
                    <img class="sm:max-w-[400px] lg:max-w-[500px] absolute -right-10 sm:-right-20 xl:-right-10 transition-transform duration-300 translate-y-20 rotate-[-10deg] group-hover:rotate-0 group-hover:-translate-y-10"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/synopsis-mobile-mockup.webp" alt="download-app-mobile-mockup">
                </div>
            </div>
        </section>

        <!-- Looking For Agency? Section -->
        <section
            class="relative bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/features-bg-1.webp')] bg-cover bg-bottom bg-no-repeat py-10 overflow-hidden">
            <img class="hidden sm:block absolute -right-4 top-20 md:top-10 max-w-[100px] md:max-w-[150px] animate-minor-rotate"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/illustration.webp" alt="illustration">
            <div
                class="max-w-[1800px] flex flex-col md:flex-row items-center justify-between xl:justify-evenly gap-10 md:gap-20 mx-auto w-[90%]">
                <div>
                    <h2
                        class="text-4xl md:text-7xl xl:text-8xl text-white font-bold [text-shadow:8px_-4px_0px_rgba(255,255,255,0.14)]">
                        Looking for an <br class="hidden sm:block"><span
                            class="uppercase bg-gradient-to-l from-[rgba(163,203,255,1)] to-[rgba(185,255,210,1)] bg-clip-text text-transparent font-bold">Agency?</span>
                    </h2>
                </div>
                <img class="transition-transform duration-300 translate-y-[250px] sm:scale-[1.3] hover:scale-[1] hover:translate-y-0 hover:rotate-[30deg] md:max-w-[500px]"
                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/agency-mobile-mockup.webp" alt="agency-mobile-mockup">
            </div>
            <img class="hidden md:block absolute -bottom-[100px] left-0 max-w-[400px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/looking.gif"
                alt="looking-for-agency">
        </section>

        <!-- Design System Section -->
        <section class="py-20 bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/features-bg-1.webp')] bg-cover bg-top bg-no-repeat">
            <div class="container mx-auto mb-8 max-w-[90%] text-white">
                <h2 class="text-4xl md:text-5xl font-bold">Design System</h2>
            </div>
            <div class="container mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 items-center max-w-[90%]">
                <div class="flex flex-col space-y-10">
                    <!-- Heading -->
                    <!-- Color Swatches -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                        <!-- Bleu De France -->
                        <div class="bg-white/90 text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#2F80ED]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">Bleu De France</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-black">#2F80ED<br>RGBA(47,128,237,1)</p>
                            </div>
                        </div>

                        <!-- Light Mint -->
                        <div class="bg-white/90 text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#B9FFD2]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">Light Mint</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-black">#B9FFD2<br>RGBA(185,255,210,1)</p>
                            </div>
                        </div>

                        <!-- Baby Blue -->
                        <div class="bg-white/90 text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#A3CBFF]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">Baby Blue</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-black">#A3CBFF<br>RGBA(163,203,255,1)</p>
                            </div>
                        </div>

                        <!-- Thunder -->
                        <div class="bg-white/90 text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#2D2D2D]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">White</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-black">#A3CBFF<br>RGBA(163,203,255,1)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Color Gradients -->
                    <div class="mt-8">
                        <div class="grid sm:grid-cols-10">
                            <div class="w-full h-24 bg-[#E8FFF0]"></div>
                            <div class="w-full h-24 bg-[#DCFFE8]"></div>
                            <div class="w-full h-24 bg-[#D0FFE1]"></div>
                            <div class="w-full h-24 bg-[#C5FFD9]"></div>
                            <div class="w-full h-24 bg-[#B9FFD2]"></div>
                            <div class="w-full h-24 bg-[#9AD4AF]"></div>
                            <div class="w-full h-24 bg-[#7BAA8C]"></div>
                            <div class="w-full h-24 bg-[#5C8069]"></div>
                            <div class="w-full h-24 bg-[#3E5546]"></div>
                            <div class="w-full h-24 bg-[#25332A]"></div>
                        </div>

                        <div class="grid sm:grid-cols-10 mt-8">
                            <div class="w-full h-24 bg-[#E6F0FF]"></div>
                            <div class="w-full h-24 bg-[#D9E9FE]"></div>
                            <div class="w-full h-24 bg-[#CDE2FE]"></div>
                            <div class="w-full h-24 bg-[#C0DAFE]"></div>
                            <div class="w-full h-24 bg-[#B4D3FE]"></div>
                            <div class="w-full h-24 bg-[#96B0D4]"></div>
                            <div class="w-full h-24 bg-[#788DA9]"></div>
                            <div class="w-full h-24 bg-[#5A697F]"></div>
                            <div class="w-full h-24 bg-[#3C4655]"></div>
                            <div class="w-full h-24 bg-[#242A33]"></div>
                        </div>
                    </div>
                </div>

                <!-- Typography Section -->
                <div class="flex items-center justify-center mt-8 lg:mt-0">
                    <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/design-system-1.webp" alt="design-system" class="w-full max-w-lg">
                </div>
            </div>
        </section>

    </main>

</body>

</html>