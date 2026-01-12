<?php
/**
 * Template Name: Brest Form
 */
//get_header();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="<?php echo get_site_url();?>/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-32x32.png" sizes="32x32" alt="equitysoft-favicon" />
    <link
        href="https://fonts.googleapis.com/css2?family=Merriweather+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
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
                        "MerriweatherSans": [
                            "Merriweather Sans",
                            "sans-serif"
                        ],
                        "Poppins": [
                            "Poppins",
                            "sans-serif"
                        ],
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

        @keyframes animate {
            0% {
                transform: translateY(0) scaleX(1);
                opacity: 0;
            }

            15% {
                opacity: 1;
            }

            50% {
                transform: translateY(-150px) scaleX(5);
            }

            95% {
                opacity: 0;
            }

            100% {
                transform: translateY(-300px) scaleX(10);
                opacity: 0;
            }
        }

        .vapour span {
            position: relative;
            bottom: 50px;
            display: block;
            margin: 0 2px 50px;
            min-width: 8px;
            height: 120px;
            background: #fff;
            animation: animate 5s linear infinite;
            animation-delay: calc(var(--i) * -0.5s);
            filter: blur(8px);
            border-radius: 50%;
            opacity: 1;
        }

        @keyframes loop {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .inner {
            display: flex;
            gap: 2rem;
            width: fit-content;
            animation-name: loop;
            animation-timing-function: linear;
            animation-iteration-count: infinite;
            animation-direction: var(--direction);
            animation-duration: 30s;
        }
    </style>
    <?php wp_head(); ?>
</head>

<body>
    <main>

        <!-- Hero Section -->
        <section class="relative bg-[url(<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-bg.webp)] bg-cover bg-center lg:bg-bottom overflow-hidden">
            <img class="absolute bottom-0 left-0 translate-y-16 -translate-x-14 hover:translate-x-0 hover:translate-y-0 transition-all duration-300"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hello-icon.webp" alt="hello-icon">
            <div
                class="min-h-screen max-w-[1800px] mx-auto w-[90%] flex flex-col lg:flex-row justify-between gap-10 pt-20">

                <div class="flex flex-col items-center lg:items-start gap-4">
                    <div class="rounded-xl p-4 bg-white relative max-w-[500px] overflow-hidden w-full">
                        <img class="absolute right-0 top-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-blob-shape.webp" alt="blob-shape">
                        <div class=" flex items-center gap-4 relative z-[2]">
                            <img class="max-w-[100px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-girl-icon.webp" alt="girl-icon">
                            <b class="text-[rgba(237,111,109,1)] text-2xl font-Poppins">Health & <br> Self Caring
                                App</b>
                        </div>
                    </div>

                    <div>
                        <h1 class="font-Poppins text-6xl lg:text-8xl font-bold text-[rgba(227,82,80,1)] 
           [-webkit-text-stroke:2px_white] [text-stroke:2px_white] 
           [text-shadow:0px_4px_4px_rgba(237,111,109,0.64)] 
           relative inline-block">
                            BrestInform
                        </h1>
                        <p class="text-2xl sm:text-4xl font-Poppins font-light mt-4 mb-8 sm:mb-0 max-w-xl">Empowering
                            <span class="font-semibold">women</span>
                            with knowledge for a <span class="font-semibold">healthier
                                future</span>
                        </p>
                    </div>

                    <div
                        class="w-full lg:max-w-md group font-Poppins rotate-[-8deg] hover:rotate-0 hover:scale-110 rounded-xl p-4 bg-white relative overflow-hidden -mt-2 hover:translate-y-6 flex items-center justify-between gap-8 transition-all duration-300">
                        <div class="flex flex-col gap-2">
                            <p class="text-[rgba(146,153,163,1)] font-[500]">Cycle Tracker</p>
                            <p class="text-[rgba(10,6,21,1)] font-[500] text-2xl">1st Day of period</p>
                            <p
                                class="bg-[rgba(255,235,237,1)] text-[rgba(237,111,109,1)] py-1 px-4 rounded-md font-[600] w-fit">
                                28-July-2022</p>
                        </div>
                        <img class="max-w-[100px] group-hover:scale-110 transition-all duration-300 group-hover:rotate-[360deg]"
                            src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-girl-part-icon.webp" alt="girl-part-icon">
                    </div>

                    <div class="mt-4 lg:ml-40 group">
                        <div class="flex justify-center gap-2">
                            <div
                                class="rounded-2xl p-4 bg-[rgba(253,238,238,1)] border border-white w-[100px] h-[100px] flex items-center justify-center rotate-[-42deg] transition-all duration-700 group-hover:rotate-0 sm:group-hover:rotate-[360deg] sm:group-hover:translate-x-[200px] group-hover:bg-[rgba(70,209,253,0.1)] group-hover:backdrop-blur-sm">
                                <img class="inline-block w-10" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-flutter-icon.webp" alt="flutter-icon">
                            </div>
                        </div>
                        <div class="flex justify-center gap-2">
                            <div
                                class="rounded-2xl p-4 bg-[rgba(253,238,238,1)] border border-white w-[100px] h-[100px] flex items-center justify-center rotate-[20deg] transition-all duration-700 group-hover:rotate-0 sm:group-hover:rotate-[360deg] sm:group-hover:translate-x-[200px] group-hover:bg-[rgba(0,169,255,0.1)] group-hover:backdrop-blur-sm">
                                <img class="inline-block w-10" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-adobe-photoshop-icon.webp"
                                    alt="adobe-photoshop-icon">
                            </div>
                            <div
                                class="rounded-2xl p-4 bg-[rgba(253,238,238,1)] border border-white w-[100px] h-[100px] flex items-center justify-center rotate-[-24deg] transition-all duration-700 group-hover:rotate-0 sm:group-hover:rotate-[360deg] sm:group-hover:translate-x-[200px] group-hover:bg-[rgba(255,154,0,0.1)] group-hover:backdrop-blur-sm">
                                <img class="inline-block w-10" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-adobe-illustrator-icon.webp"
                                    alt="adobe-illustrator-icon">
                            </div>
                        </div>
                        <div class="flex gap-2 justify-center">
                            <div
                                class="rounded-2xl p-4 bg-[rgba(253,238,238,1)] border border-white w-[100px] h-[100px] flex items-center justify-center rotate-[40deg] transition-all duration-700 group-hover:rotate-0 sm:group-hover:rotate-[360deg] sm:group-hover:translate-x-[200px] group-hover:bg-[rgba(255,202,40,0.1)] group-hover:backdrop-blur-sm">
                                <img class="inline-block w-10" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-firebase-icon.webp" alt="firebase-icon">
                            </div>
                            <div
                                class="rounded-2xl p-4 bg-[rgba(253,238,238,1)] border border-white w-[100px] h-[100px] flex items-center justify-center rotate-[-24deg] transition-all duration-700 group-hover:rotate-0 sm:group-hover:rotate-[360deg] sm:group-hover:translate-x-[200px] group-hover:bg-[rgba(182,89,255,0.1)] group-hover:backdrop-blur-sm">
                                <img class="inline-block w-10" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-figma-icon.webp" alt="figma-icon">
                            </div>
                            <div
                                class="rounded-2xl p-4 bg-[rgba(253,238,238,1)] border border-white w-[100px] h-[100px] flex items-center justify-center rotate-[27deg] transition-all duration-700 group-hover:rotate-0 sm:group-hover:rotate-[360deg] sm:group-hover:translate-x-[200px] group-hover:bg-[rgba(131,205,41,0.1)] group-hover:backdrop-blur-sm">
                                <img class="inline-block w-10" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-nodejs-icon.webp" alt="nodejs-icon">
                            </div>

                        </div>
                    </div>

                </div>

                <div class="relative w-full sm:left-[20%] lg:left-0 max-w-[400px] group">
                    <div
                        class="bg-white p-4 font-Poppins rounded-3xl w-fit border border-[rgba(154,82,81,0.05)] absolute z-[2] shadow-[0_3.26px_3.26px_rgba(0,0,0,0.18)] top-[40%] lg:top-[50%] -left-1 sm:left-4 mx-auto -translate-y-1/2 blur-sm group-hover:scale-[1.1] group-hover:blur-none transition-all duration-300">
                        <div class="flex items-center gap-2 mb-2 sm:mb-4">
                            <b class="font-[500] text-xs sm:text-base">Pregnancy Risk</b>
                            <div
                                class="w-10 h-10 bg-[rgba(237,111,109,0.1)] rounded p-1 flex items-center justify-center">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-fetus-icon.webp" alt="fetus-icon">
                            </div>
                        </div>
                        <b class="text-[rgba(237,111,109,1)] font-[600] sm:text-lg">Low</b>
                    </div>
                    <div
                        class="bg-white p-4 font-Poppins rounded-3xl w-fit border border-[rgba(154,82,81,0.05)] absolute z-[2] shadow-[0_3.26px_3.26px_rgba(0,0,0,0.18)] top-[55%] lg:top-[62%] right-2 sm:-right-4 mx-auto -translate-y-1/2 blur-sm group-hover:scale-[1.1] group-hover:blur-none transition-all duration-300 ">
                        <div class="flex items-center gap-2 mb-4">
                            <b class="font-[500] text-xs sm:text-base">Next <br> Appointment</b>
                            <div
                                class="w-10 h-10 bg-[rgba(237,111,109,0.1)] rounded p-1 flex items-center justify-center">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-calendar-icon.webp" alt="fetus-icon">
                            </div>
                        </div>
                        <b class="text-[rgba(237,111,109,1)] font-[600] sm:text-lg">28-July-2022</b>
                    </div>
                    <img class="w-full mx-auto max-w-[250px] sm:max-w-none sm:w-[350px] lg:absolute -bottom-0 right-0 group-hover:blur-sm"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp" alt="Hero Illustration">
                </div>

            </div>
        </section>

        <!-- Project Overview Section -->
        <section class="relative bg-white bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-blocks-bg-pattern.webp')] bg-cover py-10 overflow-hidden">
            <img class="hidden sm:block absolute right-0 bottom-0 max-w-[100px] md:max-w-[200px] animate-minor-rotate"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-right.webp" alt="illustration">
            <img class="hidden sm:block absolute left-0 bottom-0 max-w-[100px] md:max-w-[200px] animate-minor-rotate"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-left.webp" alt="illustration">
            <div
                class="max-w-[1800px] mx-auto w-[90%] grid grid-cols-1 lg:grid-cols-2 items-center justify-between gap-10 font-Poppins">

                <div class="relative group order-2 lg:order-1">
                    <img class="z-[2] relative animate-float -bottom-20" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-overview-mockup.webp"
                        alt="overview">

                    <span
                        class="absolute -bottom-20 md:bottom-0 group-hover:scale-[1.3] transition-all duration-300 md:left-[100px] inline-block rounded-full w-[350px] h-[350px] sm:w-[400px] sm:h-[400px] bg-[rgba(237,111,109,1)]"></span>
                </div>

                <div class="order-1 lg:order-2">
                    <div class="flex flex-wrap gap-4">
                        <div
                            class="rounded-2xl p-4 w-[100px] h-[100px] flex flex-col items-center justify-center border border-[rgba(237,111,109,1)] gap-2 hover:-translate-y-5 transition-all duration-300">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-fertility-icon.webp" alt="fertility-icon">
                            <b>Fertility</b>
                        </div>
                        <div
                            class="bg-[rgba(237,111,109,1)] rounded-2xl p-4 w-[100px] h-[100px] flex flex-col items-center justify-center border border-[rgba(237,111,109,1)] gap-2 hover:-translate-y-5 transition-all duration-300">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-cycle-icon.webp" alt="cycle-icon">
                            <b class="text-white">Cycle</b>
                        </div>
                        <div
                            class="rounded-2xl p-4 w-[100px] h-[100px] flex flex-col items-center justify-center border border-[rgba(237,111,109,1)] gap-2 hover:-translate-y-5 transition-all duration-300">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-insights-icon.webp" alt="insights-icon">
                            <b>Insights</b>
                        </div>
                    </div>
                    <h2 class="text-4xl md:text-6xl text-[rgba(227,82,80,1)] font-bold mt-10 tracking-wide">
                        Project Overview
                    </h2>
                    <p class="text-xl text-[rgba(65,15,14,0.88)] font-[300] text-justify mt-8 max-w-2xl">
                        We have mainly developed an app that fully supports your menstrual cycles and should be a good
                        companion in your everyday life. Based on a specially developed system that has been practiced
                        by my
                        family for more than 20 years ( with a scientific core), the app is designed to give you the
                        best
                        possible protection against unwanted pregnancy. In addition, the app offers you all the
                        information
                        you need about breast cancer, its risks, and its prevention.
                    </p>
                </div>

            </div>
        </section>

        <!-- Project Features Section -->
        <section
            style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-weavy-pattern.webp'), linear-gradient(to left, rgba(255,255,255,1), rgba(252,228,228,1), rgba(237,111,109,1)); background-repeat: repeat; background-size: cover;"
            class="relative pt-10 overflow-hidden">
            <div
                class="max-w-[1800px] mx-auto w-[90%] grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-20 items-center justify-between font-Poppins">
                <div class="flex flex-col items-center group order-2 lg:order-1">
                    <p class="mb-4 text-xl sm:text-2xl text-center">
                        Your Trusted Menstrual Health Companion
                        and Health & Self Caring App
                    </p>
                    <img class="relative translate-y-[200px] -mt-40 sm:mt-0 sm:max-w-sm group-hover:scale-[0.6] group-hover:translate-y-10 sm:group-hover:translate-y-0 transition-all duration-300"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp" alt="brestinform-features-mockup">
                </div>
                <div class="order-1 lg:order-2">
                    <h2
                        class="font-MerriweatherSans text-4xl lg:text-6xl text-[rgba(227,82,80,1)] font-bold text-center mt-10 tracking-wide">
                        Project Features
                    </h2>
                    <ul
                        class="mt-10 text-xl md:text-4xl flex flex-col gap-6 md:gap-10 max-w-lg mx-auto text-[rgba(65,15,14,1)]">
                        <li class="flex items-center">
                            <img class="mt-1 mr-4 w-6 md:w-8 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-brest-cancer-icon.webp"
                                alt="bullet icon">
                            <span class="text-left">
                                Attend live events
                            </span>
                        </li>
                        <li class="flex items-center">
                            <img class="mt-1 mr-4 w-6 md:w-8 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-brest-cancer-icon.webp"
                                alt="bullet icon">
                            <span class="text-left">
                                Match with other vegans
                            </span>
                        </li>
                        <li class="flex items-center">
                            <img class="mt-1 mr-4 w-6 md:w-8 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-brest-cancer-icon.webp"
                                alt="bullet icon">
                            <span class="text-left">
                                Change lives
                            </span>
                        </li>
                        <li class="flex items-center">
                            <img class="mt-1 mr-4 w-6 md:w-8 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-brest-cancer-icon.webp"
                                alt="bullet icon">
                            <span class="text-left">
                                User Profiles
                            </span>
                        </li>
                        <li class="flex items-center">
                            <img class="mt-1 mr-4 w-6 md:w-8 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-brest-cancer-icon.webp"
                                alt="bullet icon">
                            <span class="text-left">
                                Messaging and Chat
                            </span>
                        </li>
                        <li class="flex items-center">
                            <img class="mt-1 mr-4 w-6 md:w-8 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-brest-cancer-icon.webp"
                                alt="bullet icon">
                            <span class="text-left">
                                Search and Filters
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Our Mission Section -->
        <section
            class="relative py-10 overflow-hidden">
            <div
                class="relative font-Poppins max-w-[1800px] mx-auto w-[90%] flex flex-col lg:flex-row items-center justify-between gap-10">
                <img class="absolute -top-20 -left-8 lg:-left-[200px] xl:-left-[100px] max-w-2xl md:max-w-4xl animate-minor-rotate"
                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-our-mission-pattern.webp" alt="our-mission-pattern">
                <div style="background: radial-gradient(65.86% 65.86% at 50% 50%, #FFFFFF 0%, #FCE4E4 100%);"
                    class="group relative z-10 max-w-2xl border-r-[10px] border-b-[10px] border-[rgba(237,111,109,1)] rounded-[40px] p-8">

                    <h2 class="text-3xl md:text-4xl text-[rgba(79,21,45,1)] tracking-wide font-[500]">
                        Our Mission
                    </h2>
                    <h2 class="text-3xl md:text-4xl text-[rgba(227,82,80,1)] font-bold mt-2 tracking-wide">
                        Aware. Beware. Care.
                    </h2>
                    <p class="text-xl md:text-2xl text-[rgba(65,15,14,1)] font-[300] text-justify mt-8">
                        It's important to raise awareness in general. Young women shouldn't be afraid of the topic; they
                        should be aware of it. Those who are aware of this need not fear. We want to raise awareness
                        everywhere in the world!
                    </p>
                </div>
                <div class="relative z-[2] md:-right-16">
                    <img class=" max-w-md xl:max-w-xl" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-our-mission-mockup.webp"
                        alt="BrestInform Our Mission Mockup">
                </div>
            </div>
        </section>

        <!-- Problem Statement Section -->
        <section
            class="relative bg-gradient-to-l from-[rgba(237,111,109,0.7)] via-[rgba(252,228,228,1)] to-[rgba(255,255,255,1)] overflow-hidden">
            <img class="hidden sm:block absolute right-0 top-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-problem-statement-pattern.webp"
                alt="illustration">
            <div class="max-w-[1800px] mx-auto w-[90%] py-20">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center justify-between mt-20">
                    <div class="group">
                        <div class="flex items-center gap-4 mb-8">
                            <img class="group-hover:rotate-[20deg] group-hover:scale-110 transition-transform duration-300"
                                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-heading-bullet-icon.webp" alt="bullet-icon">
                            <h3
                                class="text-3xl font-semibold md:text-4xl text-[rgba(227,82,80,1)] group-hover:scale-105 transition-transform duration-300">
                                Problem Statement
                            </h3>
                        </div>
                        <ul class="mt-10 text-xl text-[rgba(65,15,14,0.8)] md:text-2xl flex flex-col gap-6 md:gap-8">
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-bullet-arrow-icon.webp" alt="bullet icon">
                                <span class="text-left">
                                    Educating women about breast cancer risk factors
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-bullet-arrow-icon.webp" alt="bullet icon">
                                <span class="text-left">
                                    Encouraging regular breast self-examination practices
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-bullet-arrow-icon.webp" alt="bullet icon">
                                <span class="text-left">
                                    Improving access to breast cancer screening services
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-bullet-arrow-icon.webp" alt="bullet icon">
                                <span class="text-left">
                                    Simplifying breast cancer risk assessment
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-bullet-arrow-icon.webp" alt="bullet icon">
                                <span class="text-left">
                                    Providing culturally sensitive breast health information
                                </span>
                            </li>
                        </ul>
                    </div>
                    <div class="mx-auto lg:mx-none">
                        <div
                            class="w-fit mx-auto border border-[rgba(237,111,109,1)] shadow-[0_4px_14px_0px_rgba(237,111,109,0.24)] lg:max-w-md group font-Poppins rotate-[-23deg] hover:rotate-0 hover:scale-110 rounded-xl p-4 bg-white relative overflow-hidden gap-8 transition-all duration-300">
                            <div class="flex gap-2 justify-between">
                                <p class="text-[rgba(10,6,21,1)] font-[500] sm:text-xl">Days per week</p>
                                <p
                                    class="-translate-x-[75px] group-hover:translate-x-0 transition-all duration-700 bg-[rgba(255,235,237,1)] text-[rgba(237,111,109,1)] py-1 px-4 rounded-md font-[500] w-fit text-xs sm:text-base">
                                    5 days <img class="inline" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-arrow-down-icon.webp" alt="arrow"></p>
                            </div>
                            <div class="mt-2 flex items-center gap-2">
                                <div
                                    class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center bg-[rgba(254,245,246,1)] rounded-lg rotate-[-10deg] group-hover:rotate-0 transition-all duration-700">
                                    <span class="text-[rgba(237,111,109,1)] text-xs sm:text-base">S</span>
                                </div>
                                <div
                                    class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center bg-[rgba(254,245,246,1)] rounded-lg rotate-[10deg] group-hover:rotate-0 transition-all duration-700">
                                    <span class="text-[rgba(237,111,109,1)] text-xs sm:text-base">S</span>
                                </div>
                                <div
                                    class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center bg-[rgba(237,111,109,1)] rounded-lg rotate-[-10deg] group-hover:rotate-0 transition-all duration-700">
                                    <span class="text-white text-xs sm:text-base">M</span>
                                </div>
                                <div
                                    class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center bg-[rgba(237,111,109,1)] rounded-lg rotate-[10deg] group-hover:rotate-0 transition-all duration-700">
                                    <span class="text-white text-xs sm:text-base">T</span>
                                </div>
                                <div
                                    class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center bg-[rgba(237,111,109,1)] rounded-lg rotate-[-10deg] group-hover:rotate-0 transition-all duration-700">
                                    <span class="text-white text-xs sm:text-base">W</span>
                                </div>
                                <div
                                    class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center bg-[rgba(237,111,109,1)] rounded-lg rotate-[10deg] group-hover:rotate-0 transition-all duration-700">
                                    <span class="text-white text-xs sm:text-base">T</span>
                                </div>
                                <div
                                    class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center bg-[rgba(237,111,109,1)] rounded-lg rotate-[-10deg] group-hover:rotate-0 transition-all duration-700">
                                    <span class="text-white text-xs sm:text-base">F</span>
                                </div>
                            </div>
                        </div>

                        <div
                            class="max-w-[350px] border border-[rgba(237,111,109,1)] shadow-[0_4px_14px_0px_rgba(237,111,109,0.24)] group font-Poppins xl:left-[150px] rotate-[-8deg] mt-12 xl:mt-0 hover:rotate-0 hover:scale-110 rounded-xl p-4 bg-white relative overflow-hidden gap-8 transition-all duration-300">
                            <div class="flex gap-2 justify-between">
                                <p class="text-[rgba(10,6,21,1)] font-[500] sm:text-xl">Your Doctor</p>
                                <p
                                    class="-translate-x-[130px] group-hover:translate-x-0 transition-all duration-700 underline font-[500] w-fit text-[rgba(237,111,109,1)]">
                                    Change</p>
                            </div>
                            <div class="mt-2 bg-[rgba(254,245,246,1)] p-2 rounded">
                                <div class="flex items-center gap-4">
                                    <img class="w-10 h-10 rounded-full transition-all duration-700 rotate-[-20deg] translate-y-2 group-hover:translate-y-0 group-hover:rotate-0"
                                        src="https://avatar.iran.liara.run/public/39" alt="doctor-avatar">
                                    <div>
                                        <p
                                            class="text-[rgba(10,6,21,1)] font-[600] -translate-x-[20px] rotate-[-8deg] group-hover:translate-x-0 group-hover:rotate-0 transition-all duration-700">
                                            Dr.
                                            Smith</p>
                                        <p
                                            class="text-[rgba(237,111,109,1)] font-[400] -translate-x-[10px] rotate-[-15deg] group-hover:translate-x-0 group-hover:rotate-0 transition-all duration-700">
                                            Specialist</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            class="w-fit border border-[rgba(237,111,109,1)] shadow-[0_4px_14px_0px_rgba(237,111,109,0.24)] lg:max-w-md group font-Poppins hover:scale-110 rounded-xl p-4 bg-white relative overflow-hidden mt-8 flex items-center justify-between gap-10 transition-all duration-300">
                            <div class="flex flex-col gap-2">
                                <p class="text-[rgba(146,153,163,1)] font-[500]">Cycle Tracker</p>
                                <p class="text-[rgba(10,6,21,1)] font-[500] sm:text-xl">1st Day of period</p>
                                <p
                                    class="bg-[rgba(255,235,237,1)] text-[rgba(237,111,109,1)] py-1 px-4 rounded-md font-[600] w-fit">
                                    28-July-2022</p>
                            </div>
                            <img class="max-w-[100px] group-hover:scale-110 transition-all duration-300 group-hover:rotate-[360deg]"
                                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-girl-part-icon.webp" alt="girl-part-icon">
                        </div>

                        <div
                            class="w-fit border border-[rgba(237,111,109,1)] shadow-[0_4px_14px_0px_rgba(237,111,109,0.24)] lg:max-w-md group font-Poppins rotate-[-10deg] xl:left-[200px] mt-8 hover:rotate-0 hover:scale-110 rounded-xl p-4 bg-white relative overflow-hidden gap-8 transition-all duration-300">
                            <p class="text-[rgba(10,6,21,1)] font-[500] text-xl">Events to get reminder</p>
                            <div class="mt-2 flex items-center gap-2">
                                <div
                                    class="p-2 w-[100px] h-[65px] bg-[rgba(254,245,246,1)] rounded-lg text-center text-sm rotate-[-10deg] group-hover:rotate-0 transition-all duration-700">
                                    <span>Ovulation <br> days</span>
                                </div>
                                <div
                                    class="p-2 w-[100px] h-[65px] bg-[rgba(237,111,109,1)] rounded-lg text-center text-white text-sm rotate-[10deg] group-hover:rotate-0 transition-all duration-700">
                                    <span>Fertile <br> days</span>
                                </div>
                                <div
                                    class="p-2 w-[100px] h-[65px] bg-[rgba(254,245,246,1)] rounded-lg text-center text-sm rotate-[-10deg] group-hover:rotate-0 transition-all duration-700">
                                    <span>Pregnency <br> test days</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Possible Solution Section -->
        <section
            class="relative  bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-solutions-bg-pattern.webp')] bg-cover bg-no-repeat bg-left lg:bg-center overflow-hidden">
            <div class="max-w-[1800px] mx-auto w-[90%] pt-10 pb-10 xl:pb-0">
                <div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-20 items-center justify-between">
                    <div class="group">
                        <div class="flex items-center gap-4 mb-8">
                            <img class="group-hover:rotate-[20deg] group-hover:scale-110 transition-transform duration-300"
                                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-heading-bullet-icon.webp" alt="bullet-icon">
                            <h3
                                class="text-3xl font-semibold md:text-4xl text-[rgba(227,82,80,1)] group-hover:scale-105 transition-transform duration-300">
                                Possible Solution
                            </h3>
                        </div>
                        <ul class="mt-10 text-xl text-[rgba(65,15,14,0.8)] md:text-2xl flex flex-col gap-6 md:gap-8">
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-bullet-arrow-icon.webp" alt="bullet icon">
                                <span class="text-left">
                                    Offer virtual consultations services for breast health queries
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-bullet-arrow-icon.webp" alt="bullet icon">
                                <span class="text-left">
                                    Develop a tool to assess individual breast cancer risk
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-bullet-arrow-icon.webp" alt="bullet icon">
                                <span class="text-left">
                                    Use data analytics to measure user engagement
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-bullet-arrow-icon.webp" alt="bullet icon">
                                <span class="text-left">
                                    Translate app content into multiple languages
                                </span>
                            </li>
                            <li class="flex items-center">
                                <img class="mt-1 mr-4 w-6 flex-shrink-0 transition-transform duration-300"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-bullet-arrow-icon.webp" alt="bullet icon">
                                <span class="text-left">
                                    Provide engaging content on breast cancer prevention
                                </span>
                            </li>
                        </ul>
                    </div>
                    <div class="relative group order-2 lg:order-1">
                        <img class="z-[2] w-full md:w-auto relative animate-float -bottom-[150px] xl:-bottom-[200px]"
                            src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-solutions-mockup.webp" alt="possible-solutions">
                        <span
                            class="absolute -bottom-[150px] sm:-bottom-[300px] left-1/2 -translate-x-1/2 group-hover:scale-[1.2] transition-all duration-300 inline-block rounded-full w-[350px] h-[350px] sm:w-[600px] sm:h-[600px] bg-[rgba(237,111,109,1)]"></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Marquee Stripes Section -->
        <section
            style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/prevention-mockup-1.webp'), linear-gradient(to left, rgba(255,255,255,1), rgba(252,228,228,1), rgba(237,111,109,1)); background-repeat: repeat; background-size: cover;"
            class="relative pt-10 overflow-hidden">
            <div class="relative min-h-[500px] sm:min-h-[600px] lg:min-h-screen mx-auto w-full font-Poppins">
                <div
                    class="absolute w-full left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 flex items-center justify-center">
                    <marquee
                        class="rotate-[10deg] scale-110 bg-[rgba(252,228,228,1)] py-4 md:py-6 text-2xl md:text-4xl font-bold text-[rgba(237,111,109,1)] w-full"
                        behavior="scroll" direction="right" scrollamount="20">
                        <div class="flex items-center gap-2 w-full">
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                        </div>
                    </marquee>
                </div>
                <div
                    class="absolute w-full left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 flex items-center justify-center">
                    <marquee
                        class="rotate-[-10deg] scale-110 bg-white py-4 md:py-6 text-2xl md:text-4xl font-bold text-[rgba(237,111,109,1)] w-full"
                        behavior="scroll" direction="left" scrollamount="20">
                        <div class="flex items-center gap-2 w-full">
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                            <div class="flex items-center ml-10"><span class="font-semibold">BrestInform</span> <img
                                    class="max-w-[50px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-ribbon-icon.webp" alt="brest-cancer-icon"></div>
                        </div>
                    </marquee>
                </div>
                <div class="flex justify-center">
                    <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-marquee-mockup.webp" alt="brestinform-mobile-mockup"
                        class="w-full md:max-w-2xl xl:max-w-4xl absolute bottom-0 mx-auto left-1/2 -translate-x-1/2">
                </div>
                <div
                    class="vapour absolute -bottom-[200px] w-full left-1/2 -translate-x-1/2 flex items-center justify-center border">
                    <span style="--i:1;"></span>
                    <span style="--i:7;"></span>
                    <span style="--i:2;"></span>
                    <span style="--i:11;"></span>
                    <span style="--i:10;"></span>
                    <span style="--i:14;"></span>
                    <span style="--i:18;"></span>
                    <span style="--i:6;"></span>
                    <span style="--i:19;"></span>
                    <span style="--i:20;"></span>
                    <span style="--i:9;"></span>
                    <span style="--i:16;"></span>
                    <span style="--i:4;"></span>
                    <span style="--i:8;"></span>
                    <span style="--i:13;"></span>
                    <span style="--i:5;"></span>
                    <span style="--i:12;"></span>
                    <span style="--i:17;"></span>
                    <span style="--i:3;"></span>
                    <span style="--i:15;"></span>
                </div>
            </div>

            </div>
        </section>

        <!-- Download Now Section -->
        <section
            class="relative bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-download-bg.webp')] bg-cover bg-bottom bg-no-repeat py-10 overflow-hidden">
            <div class="max-w-[1800px] flex flex-col items-center justify-center text-center gap-10 mx-auto w-[90%]">
                <div class="flex flex-col items-center justify-center gap-4">
                    <h2 class="font-erriweatherSans text-4xl text-[rgba(65,15,14,1)]">
                        Empowering Women with Health & Self Caring App
                    </h2>
                    <!-- <h3 class="font-erriweatherSans font-bold text-4xl text-[rgba(65,15,14,1)]">
                        Download Now
                    </h3>
                    <div class="flex items-center gap-6">
                        <a class="border p-2 rounded-lg border-transparent hover:scale-110 hover:border-[rgba(185,255,210,1)] transition-all duration-500"
                            href="#" rel="noopener noreferrer">
                            <img src="./assets/playstore.svg" alt="playstore" class="md:max-w-[200px]">
                        </a>
                        <a class="border p-2 rounded-lg border-transparent hover:scale-110 hover:border-[rgba(185,255,210,1)] transition-all duration-300"
                            href="#" rel="noopener noreferrer">
                            <img src="./assets/appstore.svg" alt="appstore" class="md:max-w-[200px]">
                        </a>
                    </div> -->

                </div>
                <div class="relative flex items-center justify-center gap-10 -mt-20 h-auto group">
                    <img class="ax-w-[120px] sm:max-w-[150px] md:max-w-[250px] lg:max-w-[400px] absolute transition-transform duration-300 group-hover:rotate-[-10deg] group-hover:-translate-x-[100px] sm:group-hover:-translate-x-[150px] md:group-hover:-translate-x-[250px] xl:group-hover:-translate-x-[370px] translate-y-20 md:translate-y-48 group-hover"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brest-cancer-mockup.webp" alt="download-app-mobile-mockup">
                    <img class="max-w-[120px] sm:max-w-[150px] md:max-w-[250px] lg:max-w-[400px] absolute transition-transform duration-300 group-hover:scale-110 relative z-[2] translate-y-[70px] md:translate-y-[150px]"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp" alt="download-app-mobile-mockup">
                    <img class="max-w-[120px] sm:max-w-[150px] md:max-w-[250px] lg:max-w-[400px] absolute transition-transform duration-300 group-hover:rotate-[10deg] group-hover:translate-x-[100px] sm:group-hover:translate-x-[150px] md:group-hover:translate-x-[250px] xl:group-hover:translate-x-[370px] translate-y-20 md:translate-y-48"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/downloadnow-prevention-mockup-image.png" alt="download-app-mobile-mockup">
                </div>
            </div>
        </section>

        <!-- Client Testimonial Section -->
        <section
            class="relative bg-gradient-to-l from-[rgba(237,111,109,0.7)] via-[rgba(252,228,228,1)] to-[rgba(255,255,255,1)] py-20 overflow-hidden">
            <img class="hidden sm:block absolute right-0 top-0 max-w-[200px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-rect-right.webp"
                alt="illustration">
            <img class="hidden sm:block absolute left-0 bottom-0 max-w-[200px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-rect-left.webp"
                alt="dots-illustration">
            <div class="max-w-[1800px] w-[90%] mx-auto">
                <div class="text-center w-fit mx-auto">
                    <h2 class="text-4xl md:text-6xl text-[rgba(227,82,80,1)] font-bold">
                        Client Testimonial
                    </h2>
                    <h3 class="text-2xl text-[rgba(65,15,14,1)] font-Poppins mt-4">
                        User Stories That Inspire Change
                    </h3>
                    <div
                        class="relative group flex flex-col gap-4 p-8 bg-white max-w-2xl hover:rotate-[-5deg] hover:bg-white/70 transition-all duration-300 rounded-[40px] mt-20">
                        <div class="flex items-center gap-4 font-Manrope">
                            <img class="rounded-full max-w-[80px]" src="https://avatar.iran.liara.run/public/34"
                                alt="avatar">
                            <div>
                                <p class="text-white font-bold text-xl">Alex Mercer</p>
                                <p class="text-white/80">Software Engineer</p>
                            </div>
                        </div>
                        <blockquote class="text-white text-2xl">I’ve matched with many people and I have a few that I’ve
                            been
                            speaking to for
                            months. I’ve even met my best friend on here! We talk every day and it wouldn’t be possible
                            without Vegpal. Keep up the good work!</blockquote>

                        <div
                            class="absolute bottom-6 right-6 group-hover:rotate-[5deg] transition-all duration-300 flex flex-col gap-4 p-8 bg-[rgba(227,82,80,1)] max-w-2xl rounded-[40px]">
                            <div class="flex items-center justify-between w-full gap-4 font-Manrope">
                                <div class="flex items-center gap-4">
                                    <img class="rounded-full max-w-[80px] border-2 border-transparent group-hover:border-white transition-all duration-300"
                                        src="https://i.pravatar.cc/300" alt="avatar">
                                    <div>
                                        <p class="text-white font-bold text-xl">Alex Mercer</p>
                                        <p class="text-white/80">Software Engineer</p>
                                    </div>
                                </div>
                                <img class="max-w-[40px] rotate-[146deg] transition-all duration-300 group-hover:rotate-0"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/testmonial-arrow-left.webp" alt="arrow">
                            </div>
                            <blockquote class="text-white text-2xl">I’ve matched with many people and I have a few that
                                I’ve
                                been
                                speaking to for
                                months. I’ve even met my best friend on here! We talk every day and it wouldn’t be
                                possible
                                without Vegpal. Keep up the good work!</blockquote>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="relative grid grid-cols-1 md:grid-cols-2 bg-white min-h-[600px] pt-20 overflow-hidden"
            style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-cta-bg-pattern.webp'); background-size: cover; background-position: center;">
            <!-- Left Side -->
            <img class="absolute top-10 right-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-cta-pattern-right.webp" alt="patter">
            <img class="absolute bottom-10 left-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-cta-pattern-left.webp" alt="pattern">
            <img class="absolute bottom-0 right-0 max-w-2xl" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-cta-weavy-pattern.webp" alt="pattern">
            <div id="project-overview-section" class="flex flex-col justify-center p-4 flex-1 md:min-h-auto">

                <!-- Description -->
                <div class="max-w-xl mx-auto">
                    <div class="flex items-start">
                        <h2 class="text-[rgba(237,111,109,1)] leading-relaxed text-4xl">
                            Develop Your <span class="font-semibold">Health & Self Caring App</span>
                            with Leading Experts.
                        </h2>
                    </div>
                    <div class="mt-8">
                        <a href="<?php echo get_site_url();?>/contact-us/" rel="noopener noreferrer"
                            class="bg-[rgba(253,243,243,1)] text-2xl text-[rgba(227,82,80,1)] hover:bg-[rgba(227,82,80,0.2)] border-t-2 border-l-2 border-r-[8px] border-b-[8px] border-[rgba(227,82,80,1)] px-8 py-4 rounded-2xl font-medium transition duration-300">
                            Talk with us
                        </a>
                    </div>
                </div>
            </div>
            <!-- Right Side Mockups -->
            <div class="h-full relative group">
                <img class="relative md:absolute bottom-0 -right-[5rem] sm:-right-[20rem] md:right-0 max-w-[400px] rotate-[-10deg] group-hover:rotate-0 group-hover:translate-y-0 translate-y-[100px] lg:max-w-[500px] transition-all duration-300"
                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-talkwith-mockup.webp" alt="mobile-mockup">
            </div>
        </section>

        <!-- Mobile Mockup Marquee Section -->
        <section class="h-screen bg-[rgba(237,111,109,1)] overflow-hidden">
            <div class="flex shrink-0 flex-col gap-10 relative rotate-[-215deg] -ml-[60%]">
                <div class="loop-slider" style="--duration: 1951ms; --direction: reverse">
                    <div class="inner">
                        <div>
                            <div class="w-[200px]">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="loop-slider" style="--duration: 1951ms; --direction: normal">
                    <div class="inner">
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="loop-slider" style="--duration: 1951ms; --direction: reverse">
                    <div class="inner">
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="loop-slider" style="--duration: 1951ms; --direction: normal">
                    <div class="inner">
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-hero-mobile-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="hero-mobile-mockup" />
                            </div>
                        </div>
                        <div>
                            <div class="w-[200px] space-x-10">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-features-mockup.webp"
                                    style="width: 100%; height: 100%; transform: rotate(180deg)" alt="features-mockup" />
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </section>

        <!-- Design System Section -->
        <section class="py-20 bg-[url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-designtheme-bg.webp')] bg-cover bg-bottom bg-no-repeat">
            <div class="container mx-auto mb-8 max-w-[90%] text-white">
                <h2 class="text-4xl md:text-5xl font-bold text-[rgba(227,82,80,1)]">Design System</h2>
            </div>
            <div class="container mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 items-center max-w-[90%]">
                <div class="flex flex-col space-y-10">
                    <!-- Heading -->
                    <!-- Color Swatches -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                        <!-- Light Carmine Pink -->
                        <div class="bg-[#FDF3F3] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#ED6F6D]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">Light Carmine Pink</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-black">#ED6F6D<br>RGBA(237,111,109,1)</p>
                            </div>
                        </div>

                        <!-- White -->
                        <div class="bg-[#FDF3F3] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#FFFFFF]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">White</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-black">#FFFFFF<br>RGBA(1,1,1,1)</p>
                            </div>
                        </div>

                        <!-- Silver Chalice -->
                        <div class="bg-[#FDF3F3] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#ADABAB]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">Silver Chalice</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-black">#ADABAB<br>RGBA(173,171,171,1)</p>
                            </div>
                        </div>

                        <!-- Raisin Black -->
                        <div class="bg-[#FDF3F3] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#272425]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">Raisin Black</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-black">#272425<br>RGBA(39,36,37,1)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Color Gradients -->
                    <div class="mt-8">
                        <div class="grid sm:grid-cols-10">
                            <div class="w-full h-24 bg-[#FDF3F3]"></div>
                            <div class="w-full h-24 bg-[#FCE4E4]"></div>
                            <div class="w-full h-24 bg-[#FACFCE]"></div>
                            <div class="w-full h-24 bg-[#F6ACAB]"></div>
                            <div class="w-full h-24 bg-[#ED6F6D]"></div>
                            <div class="w-full h-24 bg-[#E35250]"></div>
                            <div class="w-full h-24 bg-[#CF3533]"></div>
                            <div class="w-full h-24 bg-[#AE2927]"></div>
                            <div class="w-full h-24 bg-[#902624]"></div>
                            <div class="w-full h-24 bg-[#410F0E]"></div>
                        </div>

                        <div class="grid sm:grid-cols-10 mt-8">
                            <div class="w-full h-24 bg-[#F8F7F7]"></div>
                            <div class="w-full h-24 bg-[#F0EEEE]"></div>
                            <div class="w-full h-24 bg-[#C0B9BA]"></div>
                            <div class="w-full h-24 bg-[#9E9293]"></div>
                            <div class="w-full h-24 bg-[#827576]"></div>
                            <div class="w-full h-24 bg-[#6A5F5F]"></div>
                            <div class="w-full h-24 bg-[#574D4D]"></div>
                            <div class="w-full h-24 bg-[#4A4242]"></div>
                            <div class="w-full h-24 bg-[#403A3A]"></div>
                            <div class="w-full h-24 bg-[#221F1F]"></div>
                        </div>
                    </div>
                </div>

                <!-- Typography Section -->
                <div class="flex items-center justify-center mt-8 lg:mt-0">
                    <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/brestinform-design-theme.webp" alt="design-system" class="w-full max-w-lg">
                </div>
            </div>
        </section>

    </main>

</body>

</html>