<?php
/**
 * Template Name: POD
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
    <link rel="icon" href="<?php echo get_site_url();?>/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-32x32.png" sizes="32x32" alt="equitysoft-favicon"/>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Proza+Libre:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&family=Quicksand:wght@300..700&family=Rakkas&family=Sansita:ital,wght@0,400;0,700;0,800;0,900;1,400;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <script src="<?php echo get_site_url();?>/wp-content/themes/equitysoft/css/tailwind.css?ver=1747826146"></script>
    <script>tailwind.config = {
            "theme": {
                "extend": {
                    "colors": {
                        "primary": "rgba(254, 131, 27, 1)",
                        "primary-light": "rgba(61, 177, 141, 0.1)",
                        "mint-bg": "#E8F5F0"
                    },
                    "fontFamily": {
                        "poppins": [
                            "Poppins",
                            "sans-serif"
                        ],
                        "proza": [
                            "Proza Libre",
                            "sans-serif"
                        ],
                        "quicksand": [
                            "Quicksand",
                            "sans-serif"
                        ],
                        "sansita": [
                            "Sansita",
                            "sans-serif"
                        ],
                        "rakkas": ["Rakkas", "serif"],
                    }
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
        <section class="bg-[url(<?php echo get_site_url();?>/wp-content/uploads/2025/07/hero-bg.webp)] bg-cover bg-center pt-10">
            <div
                class="min-h-screen max-w-[1200px] md:max-w-full grid grid-cols-1 lg:grid-cols-2 gap-8 mx-auto w-[90%] md:w-auto">
                <div class="flex flex-col items-start justify-between gap-12 mx-auto">
                    <!-- Logo Card -->
                    <div class="flex flex-col items-center gap-4 mt-20">
                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/pod-logo.svg" alt="photography-logo" class="max-w-[250px]">
                        <div class="relative">
                            <div class="flex flex-col items-center justify-center text-center px-4">
                                <h1
                                    class="font-sansita text-6xl tracking-wider font-[800] italic [text-shadow:4px_4px_0_rgba(250,175,64,0.54)]">
                                    PIXELS THAT INSPIRE
                                </h1>
                                <p class="font-proza mt-6 text-2xl font-normal">
                                    <span class="text-primary font-[600]">POD</span> - India’s first personal
                                    photographer <br class="hidden sm:block">
                                    booking platform.
                                    <br>
                                    <span class="text-primary">#kahibhikabhibhi 📸</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row md:items-end items-center relative md:left-0 w-full">
                        <img class="-mb-4 sm:-mb-0 ml-6 sm:ml-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/camera-man.webp" alt="photography-camera-man">
                        <div class="flex flex-col xl:flex-row items-center gap-4 md:mb-10 md:-ml-20">
                            <div class="flex -space-x-2">
                                <img class="inline-block size-16 rounded-full ring-2 ring-white"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/photo-1491528323818-fdd1faba62cc.webp"
                                    alt="photography" />
                                <img class="inline-block size-16 rounded-full ring-2 ring-white"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/photo-1550525811-e5869dd03032.webp"
                                    alt="photography" />
                                <img class="inline-block size-16 rounded-full ring-2 ring-white"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/photo-1500648767791-00dcc994a43e.webp"
                                    alt="photography" />
                                <img class="inline-block size-16 rounded-full ring-2 ring-white"
                                    src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/photo-1472099645785-5658abf4ff4e.webp"
                                    alt="photography" />
                            </div>
                            <div class="font-poppins">
                                <p class="text-5xl text-primary font-[800]">35K+</p>
                                <p class="font-semibold text-2xl">Downloads</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Side - Mobile Mockups -->
                <div class="h-full relative">
                    <!-- <img class="absolute right-10 top-20" src="./assets//design-element-one.svg" alt="vector-design"> -->
                    <!-- <img class="absolute bottom-0 right-0" src="./assets//half-ellipse.svg" alt="half-ellipse"> -->
                    <img class="relative lg:absolute bottom-0 sm:right-0 lg:min-w-[600px] lg:max-w-full"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/hero-mobile-mockup.webp" alt="photography-mobile-mockup">
                </div>
            </div>
        </section>

        <!-- Problem Statement Section -->
        <section class="bg-[url(<?php echo get_site_url();?>/wp-content/uploads/2025/07/pod-overview-bg.webp)] bg-cover bg-center py-10">
            <div class="container w-[90%] mx-auto">
                <p class="font-quicksand text-2xl font-[600] leading-relaxed tracking-wide">Welcome to <span
                        class="text-[rgba(250,175,64,1)] font-bold">POD,</span> <img
                        class="inline w-[160px] h-[70px] border border-[rgba(252,202,128,1)] object-cover rounded-[3rem] hover:scale-[1.05] transition"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/camera.webp" alt="camera"> your
                    ultimate <span class="text-[rgba(250,175,64,1)] font-bold">photography service app.</span> We
                    understand that
                    life's most cherished
                    moments deserve to be beautifully captured. With <span
                        class="text-[rgba(250,175,64,1)] font-bold">POD,</span>
                    booking a professional photographer has never
                    been simpler.</p>

                <div class="flex flex-col-reverse lg:flex-row justify-between gap-10 mt-20">
                    <div class="w-full lg:w-auto bg-[rgba(254,239,217,1)] rounded-[30px] overflow-hidden">
                        <img class="animate-float -bottom-10 relative -left-14 lg:left-0"
                            src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/problem-mockup.webp" alt="photography-mobile-mockup">
                    </div>
                    <div>
                        <h2
                            class="text-primary py-2 px-6 border border-primary rounded-full font-bold text-3xl font-quicksand w-fit">
                            Problem Statements</h2>

                        <ul class="mt-8 text-xl flex flex-col gap-8 max-w-lg">
                            <li class="flex items-start">
                                <img class="mt-1 mr-2 w-6 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon-1.svg"
                                    alt="photography-icon">
                                <span class="text-left">
                                    Users find it challenging to locate and book professional photographers for various
                                    events and occasions.
                                </span>
                            </li>
                            <li class="flex items-start">
                                <img class="mt-1 mr-2 w-6 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon-1.svg"
                                    alt="photography-icon">
                                <span class="text-left">
                                    Traditional methods of booking photographers often involve lengthy back-and-forth
                                    communications and complex scheduling.
                                </span>
                            </li>
                            <li class="flex items-start">
                                <img class="mt-1 mr-2 w-6 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon-1.svg"
                                    alt="photography-icon">
                                <span class="text-left">
                                    Users lack confidence in the quality and reliability of photographers found through
                                    generic online searches or personal referrals.
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Possible Solution Section -->
        <section class="bg-[url(<?php echo get_site_url();?>/wp-content/uploads/2025/07/pod-overview-bg.webp)] bg-cover bg-center pb-10">
            <div class="container w-[90%] mx-auto">
                <div class="flex flex-col lg:flex-row justify-between gap-10 lg:ml-28">
                    <div class="w-full lg:w-auto bg-[rgba(254,239,217,1)] rounded-[30px] overflow-hidden">
                        <img class="animate-float relative left-4 md:left-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/solution-mockup.webp"
                            alt="mobile-mockup">
                    </div>
                    <div>
                        <h2
                            class="text-primary py-2 px-6 border border-primary rounded-full font-bold text-3xl font-quicksand w-fit">
                            Possible Solution</h2>

                        <ul class="mt-8 text-xl flex flex-col gap-8 max-w-lg">
                            <li class="flex items-start">
                                <img class="mt-1 mr-2 w-6 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon-1.svg"
                                    alt="bullet icon">
                                <span class="text-left">
                                    POD will provide a seamless platform where users can easily search, compare, and
                                    book professional photographers tailored to their needs.
                                </span>
                            </li>
                            <li class="flex items-start">
                                <img class="mt-1 mr-2 w-6 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon-1.svg"
                                    alt="bullet icon">
                                <span class="text-left">
                                    POD will offer an intuitive and efficient booking system with real-time
                                    availability, instant confirmations, and automated scheduling to simplify the
                                    process.
                                </span>
                            </li>
                            <li class="flex items-start">
                                <img class="mt-1 mr-2 w-6 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon-1.svg"
                                    alt="bullet icon">
                                <span class="text-left">
                                    POD will feature detailed photographer profiles, verified reviews, and ratings,
                                    giving users the information they need to make informed decisions and book with
                                    confidence.
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Project Overview Section -->
        <section class="bg-[url(<?php echo get_site_url();?>/wp-content/uploads/2025/07/pod-overview-bg.webp)] bg-cover bg-center py-10">
            <div
                class="lg:container lg:w-[90%] lg:mx-auto bg-gradient-to-l to-[rgba(254,239,217,0)] from-[rgba(254,239,217,1)] rounded-[30px]">
                <div class="flex flex-col-reverse lg:flex-row items-center justify-between gap-10 lg:ml-28">
                    <div class="p-8">
                        <h2
                            class="text-primary py-2 px-6 border border-primary rounded-full font-bold text-3xl font-quicksand w-fit">
                            Project Overview</h2>

                        <ul class="mt-8 text-xl flex flex-col gap-8 max-w-lg">
                            <li class="flex items-start">
                                <img class="mt-1 mr-2 w-6 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon-1.svg"
                                    alt="bullet icon">
                                <span class="text-left">
                                    To revolutionize the way people book professional photographers by providing a
                                    seamless, efficient, and accessible platform that connects users with talented
                                    photographers for any occasion, ensuring that every special moment is beautifully
                                    captured.
                                </span>
                            </li>
                            <li class="flex items-start">
                                <img class="mt-1 mr-2 w-6 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon-1.svg"
                                    alt="bullet icon">
                                <span class="text-left">
                                    To revolutionize the way people book professional photographers by providing a
                                    seamless, efficient, and accessible platform that connects users with talented
                                    photographers for any occasion, ensuring that every special moment is beautifully
                                    captured.
                                </span>
                            </li>
                        </ul>
                    </div>
                    <div class="w-full lg:w-auto">
                        <img class="animate-float relative" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/overview-mobile-mockup.webp"
                            alt="mobile-mockup">
                    </div>
                </div>
            </div>
        </section>

        <!-- Project Features Section -->
        <section class="relative bg-[url(<?php echo get_site_url();?>/wp-content/uploads/2025/07/pod-overview-bg.webp)] bg-cover bg-center pb-10 pt-10 lg:pt-48">
            <div
                class="lg:container lg:w-[90%] lg:mx-auto bg-gradient-to-r to-[rgba(254,239,217,0)] from-[rgba(254,239,217,1)] rounded-[30px]">
                <div class="flex flex-col-reverse lg:flex-row items-center justify-end gap-10 lg:ml-28">
                    <div class="w-full lg:w-auto lg:absolute bottom-0 left-0 max-w-xl xl:max-w-2xl">
                        <img class="" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/pod-features-mobile-mockup.webp" alt="mobile-mockup">
                    </div>
                    <div class="p-8">
                        <h2
                            class="text-primary py-2 px-6 border border-primary rounded-full font-bold text-3xl font-quicksand w-fit">
                            Project Features</h2>

                        <ul class="mt-8 text-xl flex flex-col gap-8 max-w-lg">
                            <li class="flex items-start">
                                <img class="mt-1 mr-2 w-6 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon-1.svg"
                                    alt="bullet icon">
                                <span class="text-left">
                                    To revolutionize the way people book professional photographers by providing a
                                    seamless, efficient.
                                </span>
                            </li>
                            <li class="flex items-start">
                                <img class="mt-1 mr-2 w-6 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon-1.svg"
                                    alt="bullet icon">
                                <span class="text-left">
                                    To revolutionize the way people book professional photographers by providing a
                                    seamless, efficient.
                                </span>
                            </li>
                            <li class="flex items-start">
                                <img class="mt-1 mr-2 w-6 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon-1.svg"
                                    alt="bullet icon">
                                <span class="text-left">
                                    To revolutionize the way people book professional photographers by providing a
                                    seamless, efficient.
                                </span>
                            </li>
                            <li class="flex items-start">
                                <img class="mt-1 mr-2 w-6 flex-shrink-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon-1.svg"
                                    alt="bullet icon">
                                <span class="text-left">
                                    To revolutionize the way people book professional photographers by providing a
                                    seamless, efficient.
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Download App Section -->
        <section class="bg-[url(<?php echo get_site_url();?>/wp-content/uploads/2025/07/download-bg.webp)] bg-cover bg-center py-10">
            <svg viewBox="0 0 1000 300" width="100%" height="auto" preserveAspectRatio="xMidYMid meet"
                class="w-full h-fit -mt-20 sm:-mt-28 xl:-mt-48" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <!-- Extended curve to prevent cropping -->
                    <path id="curve" d="M -50,300 C 250,100 750,100 1050,300" />
                </defs>

                <!-- Curved Background Behind Text -->
                <use href="#curve" stroke="#FEEFD9" stroke-width="80" fill="none" />

                <!-- Text on Curve -->
                <text font-family="Rakkas, serif" font-size="45" fill="orange" letter-spacing="3" word-spacing="10"
                    font-weight="normal">
                    <textPath href="#curve" startOffset="50%" text-anchor="middle">
                        CREATE MEMORIES NOT ILLUSION
                    </textPath>
                </text>
            </svg>


            <div class="container max-w-[90%] mx-auto gap-4 flex flex-col items-center justify-center text-center">
                <div class="flex gap-4 xl:-mt-28">
                    <a href="https://play.google.com/store/apps/details?id=com.seawindsolution.pod" target="_blank"
                        rel="noopener noreferrer">
                        <img class="max-w-[130px] sm:max-w-[200px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/playstore.svg" alt="playstore">
                    </a>
                    <a href="https://apps.apple.com/in/app/photographer-on-demand/id1503321883" target="_blank"
                        rel="noopener noreferrer">
                        <img class="max-w-[130px] sm:max-w-[200px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/appstore.svg" alt="appstore">
                    </a>
                </div>
                <h2
                    class="text-2xl sm:text-3xl lg:text-5xl font-quicksand font-bold [text-shadow:4px_4px_0_rgba(105,105,105,0.4)] mt-4">
                    Download Our App
                </h2>
                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/download-mobile-mockup.webp" alt="download-mobile-mockup">
            </div>
        </section>

        <!-- Client Testimonial Section -->
        <section class="relative bg-[url(<?php echo get_site_url();?>/wp-content/uploads/2025/07/pod-overview-bg.webp)] bg-cover bg-center pb-10">
            <div class="container w-[90%] mx-auto bg-[rgba(254,239,217,1)] rounded-[30px] p-6 md:p-10">

                <h2
                    class="text-primary py-2 px-6 mb-6 border mx-auto border-primary rounded-full font-bold text-3xl font-quicksand w-fit">
                    Client Testimonial</h2>
                <div class="max-w-2xl mx-auto ">
                    <div
                        class="relative p-8 flex flex-col md:flex-row items-start gap-2 font-quicksand font-semibold bg-gradient-to-l to-[#FCD79F] from-[#FAAF40] rounded-tl-[30px] rounded-br-[30px]">
                        <img class="max-w-[90px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/quote-icon.svg" alt="quote-icon">
                        <span>
                            MR Tapan expresses gratitude to Equitysoft Technologies, especially Sachin, for developing a successful app with 24/7 support, helping their business expand across India.
                        </span>
                        <img class="absolute  animate-bounce -bottom-10 left-10 max-w-[50px]"
                            src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/polygon.svg" alt="polygon">
                    </div>
                    <div class="flex gap-2 items-center mt-14 ml-8">
                        <img class="object-cover rounded-full max-w-[60px]"
                            src="<?php echo get_site_url();?>/wp-content/uploads/2024/09/POD.webp"
                            alt="Photographer">
                        <div>
                            <p class="text-[rgba(125,87,32,1)] font-quicksand font-bold text-xl">Tapan Bhandari</p>
                            <p class="text-primary font-quicksand font-bold">Client</p>
                        </div>
                    </div>
                </div>


            </div>
        </section>

        <!-- CTA Section -->
        <section class="relative bg-[url(<?php echo get_site_url();?>/wp-content/uploads/2025/07/pod-overview-bg.webp)] bg-cover bg-center py-10 md:py-20">
            <div class="container w-[90%] mx-auto rounded-[30px]">

                <div class="relative h-full px-10 py-16 rounded-[44px] flex" style="
  background-image: url('https://equitysofttechnologies.com/wp-content/uploads/2025/07/cta-pattern.webp'), linear-gradient(to right, rgba(250,175,64,1), rgba(246,170,58,1), rgba(205,122,0,1));
  background-size: cover, auto;
  background-position: center, center;
  background-repeat: no-repeat, repeat;
">
                    <div class="flex flex-col justify-between gap-10">
                        <h2 class="font-quicksand text-5xl font-bold">
                            Looking for an <br> Agency?
                        </h2>
                        <a href="<?php echo get_site_url();?>/contact-us/">
                        <button
                            class="w-fit bg-[rgba(167,117,43,1)] relative z-[1] py-2 px-6 text-white font-quicksand text-2xl rounded-lg border-[rgba(252,202,128,1)] border-r-4 border-b-4">
                            Talk with us
                        </button>
                        </a>
                    </div>
                    <img class="max-w-[250px] absolute bottom-0 right-10 hidden sm:block"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/cta-mobile-mockup.webp" alt="cta-mobile-mockup">
                    <img class="max-w-[250px] absolute bottom-0 left-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/diaphragm.webp" alt="diaphragm">
                </div>
            </div>
        </section>

        <!-- Mobile Mockup Section -->
        <section class="relative bg-[url(<?php echo get_site_url();?>/wp-content/uploads/2025/07/pod-overview-bg.webp)] bg-cover bg-center pt-28 pb-10">
            <div
                class="relative lg:container lg:w-[90%] lg:mx-auto bg-gradient-to-r from-[rgba(254,239,217,0.5)] to-[rgba(254,239,217,0)] min-h-[300px] lg:min-h-[500px] max-h-[500px] rounded-[30px]">
                <div class="flex justify-center items-end h-full w-full absolute">
                    <img class="max-w-sm lg:max-w-xl" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/mockup-iphone.webp" alt="mobile-mockup">
                </div>
            </div>
        </section>

        <!-- Design System Section -->
        <section class="py-10 md:py-20 bg-[url(<?php echo get_site_url();?>/wp-content/uploads/2025/07/pod-overview-bg.webp)] bg-cover bg-center">
            <div class="container mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 items-center max-w-[90%]">
                <div class="flex flex-col space-y-10">
                    <!-- Heading -->
                    <!-- Color Swatches -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                        <!-- Light Carmine Pink -->
                        <div class="bg-[rgba(243,243,243,1)] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#FAAF40]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">Light Carmine Pink</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-gray-600">#ED6F6D<br>RGBA(237,111,109,1)</p>
                            </div>
                        </div>

                        <!-- White -->
                        <div class="bg-[rgba(243,243,243,1)] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#FFFFFF]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">White</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-gray-600">#FFFFFF<br>RGBA(1,1,1,1)</p>
                            </div>
                        </div>

                        <!-- Silver Chalice -->
                        <div class="bg-[rgba(243,243,243,1)] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#696969]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">Silver Chalice</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-gray-600">#ADABAB<br>RGBA(173,171,171,1)</p>
                            </div>
                        </div>

                        <!-- Black -->
                        <div class="bg-[rgba(243,243,243,1)] text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#000000]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">Raisin Black</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-gray-600">#272425<br>RGBA(230, 230, 230, 1)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Color Gradients -->
                    <div class="mt-8">
                        <div class="grid sm:grid-cols-10">
                            <div class="w-full h-24 bg-[#FEEFD9]"></div>
                            <div class="w-full h-24 bg-[#FDE4BF]"></div>
                            <div class="w-full h-24 bg-[#FCD79F]"></div>
                            <div class="w-full h-24 bg-[#FCCA80]"></div>
                            <div class="w-full h-24 bg-[#FBBC60]"></div>
                            <div class="w-full h-24 bg-[#FAAF40]"></div>
                            <div class="w-full h-24 bg-[#D09235]"></div>
                            <div class="w-full h-24 bg-[#A7752B]"></div>
                            <div class="w-full h-24 bg-[#7D5720]"></div>
                            <div class="w-full h-24 bg-[#533A15]"></div>
                        </div>

                        <div class="grid sm:grid-cols-10 mt-8">
                            <div class="w-full h-24 bg-[#F8F7F7]"></div>
                            <div class="w-full h-24 bg-[#DBDBDB]"></div>
                            <div class="w-full h-24 bg-[#D3D3D3]"></div>
                            <div class="w-full h-24 bg-[#BCBCBC]"></div>
                            <div class="w-full h-24 bg-[#9D9D9D]"></div>
                            <div class="w-full h-24 bg-[#848484]"></div>
                            <div class="w-full h-24 bg-[#6D6D6D]"></div>
                            <div class="w-full h-24 bg-[#5E5E5E]"></div>
                            <div class="w-full h-24 bg-[#4F4F4F]"></div>
                            <div class="w-full h-24 bg-[#000000]"></div>
                        </div>
                    </div>
                </div>

                <!-- Typography Section -->
                <div class="flex items-center justify-center mt-8 lg:mt-0">
                    <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/design-system.webp" alt="Typography" class="w-full max-w-lg">
                </div>
            </div>
        </section>

    </main>

</body>

</html>