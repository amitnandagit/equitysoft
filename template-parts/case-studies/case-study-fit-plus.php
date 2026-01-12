<?php
/**
 * Template Name: Fit Plus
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
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <script src="<?php echo get_site_url();?>/wp-content/themes/equitysoft/css/tailwind.css?ver=1747826146"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif !important;
        }

        @keyframes rotate {
            100% {
                -webkit-transform: rotate(360deg);
                -moz-transform: rotate(360deg);
                -ms-transform: rotate(360deg);
                -o-transform: rotate(360deg);
                transform: rotate(360deg);
            }
        }

        @keyframes ripple {
            from {
                opacity: 1;
                transform: scale(0);
            }

            to {
                opacity: 0;
                transform: scale(3);
            }
        }

        .custom-spin {
            animation: rotate 10s linear infinite;
        }

        .animate-ripple {
            animation: ripple 1.5s ease-out infinite;
        }
    </style>
     <?php wp_head(); ?>
</head>

<body>
    <main class="overflow-hidden">
        <section class="bg-white pt-8 relative"
            style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/hero-bg-1.svg'); background-size: cover; background-position: center;">
            <!-- Left Side - Brand & Info -->
            <div
                class="max-w-[1200px] min-h-screen md:max-w-full grid grid-cols-1 lg:grid-cols-2 gap-8 mx-auto w-[90%] md:w-auto">
                <div id="brand-section" class="flex flex-col items-center justify-center gap-12 w-[90%] mx-auto">
                    <!-- Logo Card -->
                    <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/main-logo-1.webp" alt="logo" class="max-w-[250px]">
                    <div class="relative">
                        <div class="flex flex-col items-center justify-center text-center px-4">
                            <h1 class="text-white text-2xl md:text-4xl font-medium max-w-md uppercase leading-1">
                                <span
                                    class="bg-[rgba(255,226,0,1)] text-black rounded-full py-1 px-2 font-bold mr-2 mb-2 inline-block">
                                    united souls
                                </span>
                                is here to transform your fitness journey
                            </h1>
                        </div>
                    </div>

                    <!-- Platform Icons -->
                    <div
                        class="p-[2px] bg-gradient-to-l from-[rgba(196,215,57,0.56)] to-[rgba(141,141,141,1)] rounded-3xl">
                        <div id="platform-icons"
                            class="flex sm:space-x-6 bg-[rgba(0,0,0,1)] rounded-3xl p-4 backdrop-blur-xl">
                            <!-- Figma -->
                            <div
                                class="sm:w-20 sm:h-20 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg hover:border-[#0b3142] hover:bg-[rgba(93,190,160,0.1)]">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/figma-icon-1.svg" alt="figma-icon" class="max-w-16">
                            </div>

                            <!-- Adobe Photoshop -->
                            <div
                                class="sm:w-20 sm:h-20 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg hover:border-[#0b3142] hover:bg-[rgba(93,190,160,0.1)]">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/photoshop-icon.svg" alt="photoshop-icon" class="max-w-16">
                            </div>

                            <!-- Adobe Illustrotor -->
                            <div
                                class="sm:w-20 sm:h-20 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg hover:border-[#0b3142] hover:bg-[rgba(93,190,160,0.1)]">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/adobe-illustrator-icon.svg" alt="adobe-illustrator-icon"
                                    class="max-w-16">
                            </div>

                            <!-- Protopie Icon -->
                            <div
                                class="sm:w-20 sm:h-20 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg hover:border-[#0b3142] hover:bg-[rgba(93,190,160,0.1)]">
                                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/protopie-icon.svg" alt="protopie-icon" class="max-w-16">
                            </div>
                        </div>
                    </div>

                </div>
                <!-- Right Side - Mobile Mockups -->
                <div class="h-full relative">
                    <!-- <img class="absolute right-10 top-20" src="./assets//design-element-one.svg" alt="vector-design"> -->
                    <!-- <img class="absolute bottom-0 right-0" src="./assets//half-ellipse.svg" alt="half-ellipse"> -->
                    <img class="relative lg:absolute bottom-0 sm:right-0  lg:min-w-[700px] lg:max-w-full"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/hero-mockup-1.webp" alt="mobile-mockup">
                </div>
            </div>
        </section>

        <section
            style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/overview-bg.webp'); background-size: cover; background-position: center;">
            <div class="max-w-[1200px] min-h-screen pt-20 md:max-w-full mx-auto w-[90%] gap-8 grid lg:grid-cols-2">
                <!-- Text Block: Shown first on mobile, second on desktop -->
                <div class="order-1 lg:order-2 flex flex-col items-center justify-center text-center gap-8">
                    <div class="w-fit">
                        <h2 class="text-white text-2xl md:text-5xl">
                            Project <span class="text-[rgba(255,226,0,1)]">Overview</span>
                        </h2>
                        <img class="w-full mt-4" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/fancy-underline-1.svg" alt="fancy-underline">
                    </div>

                    <div class="text-white">
                        <h3 class="mb-4 text-3xl">Personalized Fitness and Diet App</h3>
                        <p class="font-light md:text-xl leading-relaxed">
                            In the fast-paced world we live in, maintaining a healthy lifestyle can often be
                            challenging. Recognizing this need, Jyim was conceptualized as a comprehensive fitness app
                            designed to provide users with <a href="https://equitysofttechnologies.com/uk/portfolio/activents-simplifies-your-fitness-journey/" class="text-[rgba(255,226,0,1)] font-bold">personalized fitness and diet plans</a>. Jyim aims to
                            revolutionize the way individuals approach their fitness goals by offering tailored exercise
                            experiences
                        </p>
                    </div>
                </div>

                <!-- Boxer Image: Shown second on mobile, first on desktop -->
                <div class="order-2 lg:order-1 relative">
                    <img class="relative lg:absolute bottom-0" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/boxer.webp" alt="boxer">
                </div>
            </div>

        </section>

        <section
            style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/features-bg.webp'); background-size: cover; background-position: center;">
            <div class="max-w-[1200px] min-h-screen pt-20 md:max-w-full mx-auto w-[90%] gap-8 grid lg:grid-cols-2">
                <!-- Text Block: Shown first on mobile, second on desktop -->
                <div class="flex flex-col justify-center gap-8">
                    <div class="w-fit">
                        <h2 class="text-white text-2xl md:text-5xl">
                            Project <span class="text-[rgba(255,226,0,1)]">Features</span>
                        </h2>
                        <img class="w-full mt-4" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/fancy-underline-1.svg" alt="fancy-underline">
                    </div>

                    <ul class="space-y-5">
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">Reminder and Goal Setting</p>
                        </li>
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">Personalized Fitness Plans</p>
                        </li>
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">Customized Diet Plans</p>
                        </li>
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">Nutritional Database</p>
                        </li>
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">In-App Community</p>
                        </li>
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">Progress Tracking</p>
                        </li>
                    </ul>
                </div>

                <!-- Boxer Image: Shown second on mobile, first on desktop -->
                <div class=" relative">
                    <img class="relative lg:absolute bottom-0 right-0 lg:max-w-[600px]"
                        src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/features-mockup-1.webp" alt="boxer">
                </div>
            </div>

        </section>

        <section
            style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/mockups-bg.webp'); background-size: cover; background-position: center;">
            <div
                class="max-w-[1200px] min-h-screen py-20 md:max-w-full mx-auto w-[90%] gap-8 grid lg:grid-cols-3 text-white">

                <div class="text-center flex flex-col justify-center items-center gap-2">
                    <div>
                        <h3 class="text-4xl font-semibold mb-4">
                            JyimCast
                        </h3>
                        <p class="leading-relaxed font-light md:text-2xl">Expert insights, tips for your fitness journey -
                            tune in and elevate your fitness game with
                            JyimCast</p>
                    </div>
                    <img class="md:max-w-[350px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/jyimcast-mockup.webp" alt="jyimcast-mockup">
                </div>
                <div class="text-center flex flex-col-reverse md:flex-col justify-center items-center gap-2">
                    <img class="md:max-w-[350px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/findyourfit-mockup.webp" alt="findyourfit-mockup">
                    <h3 class="text-4xl font-semibold mb-4">
                        Find Your Fit
                    </h3>
                    <p class="leading-relaxed font-light md:text-2xl">Explore tailored workouts, recipes, and tips - Find
                        Your Fit empowers you to reach your fitness
                        goals</p>
                </div>
                <div class="text-center flex flex-col justify-center items-center gap-2">
                    <div>
                        <h3 class="text-4xl font-semibold mb-4">
                            NutriFusion
                        </h3>
                        <p class="leading-relaxed font-light md:text-2xl">Delicious recipes tailored to your goals -
                            discover NutriFusion your body with nutrients needs to thrive</p>
                    </div>
                    <img class="md:max-w-[350px]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/nutrifusion-mockup.webp" alt="nutrifusion-mockup">
                </div>
            </div>
        </section>

        <section
            style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/statement-bg.webp'); background-size: cover; background-position: center;">
            <div class="min-h-[600px] py-20 lg:pt-20 w-full gap-20 grid lg:grid-cols-2">
                <!-- Text Block: Shown first on mobile, second on desktop -->
                <div class="flex flex-col justify-center gap-8">
                    <div class="max-w-[90%] lg:w-full mx-auto lg:max-w-full">
                        <h2 class="text-[rgba(255,226,0,1)] text-2xl md:text-5xl text-center lg:text-right">
                            Problem <span class="text-white">Statement</span>
                        </h2>
                        <img class="w-full mx-auto mt-4 rotate-180 lg:float-right" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/fancy-underline-1.svg"
                            alt="fancy-underline">
                    </div>

                    <ul class="space-y-5 text-left p-8 bg-[rgba(10,10,10,1)]">
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-tick-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">Limited quiz topics hinder diverse learning
                                experiences.</p>
                        </li>
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-tick-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">Complex interfaces impede user engagement.</p>
                        </li>
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-tick-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">Inadequate sharing options social interaction.
                            </p>
                        </li>
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-tick-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">Absence of progress tracking undermines
                                motivation.</p>
                        </li>
                    </ul>
                </div>

                <div class="flex flex-col lg:items-start justify-center gap-8">
                    <div class="max-w-[90%] lg:w-full mx-auto lg:max-w-full">
                        <h2 class="text-white text-2xl md:text-5xl text-center lg:text-left">
                            Possible <span class="text-[rgba(255,226,0,1)]">Solution</span>
                        </h2>
                        <img class="w-full mx-auto mt-4 lg:float-left" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/fancy-underline-1.svg"
                            alt="fancy-underline">
                    </div>

                    <ul class="space-y-5 p-8 bg-[rgba(10,10,10,1)] w-full lg:text-left">
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-tick-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">Introduce diverse quiz categories for
                                comprehensive learning.</p>
                        </li>
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-tick-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">Simplify interface enhanced user engagement.
                            </p>
                        </li>
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-tick-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">Improve sharing to foster social interaction.
                            </p>
                        </li>
                        <li class="flex items-start gap-4 list-inside">
                            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/bullet-tick-icon.svg" alt="bullet" class="flex-shrink-0 w-6 h-6 mt-1">
                            <p class="text-white md:text-xl leading-relaxed">Implement progress tracking features to
                                sustain motivation.</p>
                        </li>
                    </ul>
                </div>
            </div>

        </section>

        <section
            style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/launch-bg.webp'); background-size: cover; background-position: center;">
            <div
                class="container max-w-[90%] mx-auto flex-col lg:flex-row flex gap-20 items-center justify-between gap-2 py-20">
                <div class="flex flex-col items-center justify-center text-start">
                    <h2 class="text-white text-2xl md:text-5xl">
                        LOOKING TO <span class="text-[rgba(255,226,0,1)]"> LAUNCH</span> <br />A
                        <span class="text-[rgba(255,226,0,1)]"> SUCCESSFUL </span>
                        PRODUCT ?
                    </h2>
                    <img class="mt-4 w-full" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/fancy-underline-1.svg" alt="fancy-underline">
                </div>
                <div class="flex items-center justify-center p-8 rounded-full border-2 border-[rgba(255,226,0,0.2)]">
                    <div
                        class="flex items-center justify-center relative p-2 rounded-full bg-[rgb(247,243,211)] border-[20px] border-[rgba(255,226,0,0.7)]">
                        <div
                            class="flex items-center justify-center p-8 border-2 border-[rgba(255,226,0,0.26)] rounded-full">
                            <div
                                class="relative custom-spin flex items-center justify-center p-5 border-2 border-[rgba(255,226,0,0.26)] rounded-full">
                                <div class="bg-white rounded-full">
                                    <div
                                        class="w-[200px] h-[200px] bordre-2 border-[rgba(255,226,0,0.26)] rounded-full p-2">
                                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/orbit-location.webp"
                                            class="absolute -top-6 left-[100px] w-[35px]" alt="orbit-location" />
                                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/orbit-post.webp" class="absolute top-28 -right-4 w-[35px]" alt="fitness-post" />
                                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/orbit-chat.webp" class="absolute top-24 -left-4 w-[35px]"  alt="fitnes-chat"/>
                                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/orbit-hand.webp"
                                            class="absolute -bottom-4 left-[100px] w-[35px]"  alt="fitness-hand"/>
                                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/orbit-profile.webp" class="absolute left-2 w-[35px]" alt="fitness-profile" />
                                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/orbit-mail.webp"
                                            class="absolute bottom-[20px] left-[16px] w-[35px]" alt="fitness-mail"/>
                                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/orbit-call.webp" class="absolute right-2 w-[35px]" alt="fitness-call"/>
                                        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/orbit-web.webp"
                                            class="absolute bottom-[20px] right-[16px] w-[35px]" alt="fitness-web" />
                                    </div>
                                </div>
                            </div>
                            <div
                                class="absolute top-1/2 right-1/2 translate-x-1/2 -translate-y-1/2 p-8 bg-[rgb(247,243,211)] w-[150px] h-[150px] rounded-full flex items-center justify-center">
                                <img class="relative z-[2]" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/orbit-logo.svg" alt="logo" />
                                <span class="animate-ripple p-6 rounded-full absolute bg-[rgb(101,167,176)]"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section
            style="background-image: url('<?php echo get_site_url();?>/wp-content/uploads/2025/07/testimonials-bg.webp'); background-size: cover; background-position: center;">
            <div class="max-w-[1200px] md:min-h-screen py-20 md:max-w-full mx-auto w-[90%] flex flex-col justify-center">
                <!-- Added flex classes here -->
                <!-- Text Block: Shown first on mobile, second on desktop -->
                <div class="w-fit mx-auto max-w-[90%]">
                    <h2 class="text-[rgba(255,226,0,1)] text-2xl md:text-5xl">
                        Client <span class="text-white">Testimonial</span>
                    </h2>
                    <img class="w-full mt-4 max-w-md" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/fancy-underline-1.svg" alt="fancy-underline">
                </div>

                <div
                    class="bg-[linear-gradient(to_bottom,rgba(255,226,0,1),rgba(70,80,0,0))] p-1 mt-28 max-w-2xl mx-auto rounded-[3rem] relative">
                    <div class="bg-[rgba(10,10,10,1)] rounded-[3rem] p-6">
                        <div
                            class=" absolute -top-14 left-1/2 transform -translate-x-1/2 w-28 h-28 p-1 z-[2] rounded-full overflow-hidden bg-[linear-gradient(to_bottom,rgba(255,226,0,1),rgba(70,80,0,0))]">
                            <div class="w-full h-full flex items-center justify-center">
                                <img src="https://avatar.iran.liara.run/public/17" alt="avatar">
                            </div>
                        </div>
                        <blockquote class="text-white text-center mt-14 md:text-xl leading-relaxed">
                            <img class="inline max-w-[30px] animate-pulse" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/quotes-start-icon.svg"
                                alt="quote"> We're
                            delighted with
                            the app! Its diverse quizzes, user-friendly interface, and social
                            sharing options are fantastic. The progress tracking feature is a real motivator. Kudos to
                            the team for delivering beyond our expectations! <img
                                class="inline max-w-[30px] -scale-x-100 animate-pulse"
                                src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/quotes-start-icon.svg" alt="quote">
                        </blockquote>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-[linear-gradient(to_bottom,rgba(39,39,39,1),rgba(16,16,16,1))] relative">
            <div class="max-w-[1200px] py-20 md:max-w-full mx-auto w-[90%]">
                <!-- Text Block: Shown first on mobile, second on desktop -->
                <div class="w-fit mx-auto">
                    <h2 class="text-white text-2xl md:text-5xl">
                        Project <span class="text-[rgba(255,226,0,1)]">Synopsis</span>
                    </h2>
                    <img class="w-full mt-4 max-w-md" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/fancy-underline-1.svg" alt="fancy-underline">
                </div>

                <p class="text-white text-center leading-relaxed md:text-xl max-w-4xl mx-auto mt-8">
                    The project entails creating a user-friendly mobile application focused on improving users' general
                    knowledge through diverse quiz categories. The app will feature an intuitive interface, enabling
                    seamless navigation and interaction. Users will have the opportunity to explore a wide range of
                    topics, including Computer.
                </p>
                <img class="hidden xl:block absolute top-8 -right-[100px] max-w-md xl:max-w-lg" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/fitness-model.webp"
                    alt="fitness-model">
            </div>
        </section>

        <section class="py-20 bg-[linear-gradient(to_bottom,rgba(39,39,39,1),rgba(16,16,16,1))] text-white">
            <div class="container mx-auto mb-8 max-w-[90%]">
                <div class="w-fit mx-auto">
                    <h2 class="text-white text-2xl md:text-5xl">
                        Design <span class="text-[rgba(255,226,0,1)]">System</span>
                    </h2>
                    <img class="w-full mt-4 max-w-sm" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/fancy-underline-1.svg" alt="fancy-underline">
                </div>
            </div>
            <div class="container mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 items-center max-w-[90%]">
                <div class="flex flex-col space-y-10">
                    <!-- Heading -->
                    <!-- Color Swatches -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                        <!-- Golden Yellow -->
                        <div class="bg-white text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#FFE200]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">Golden Yellow</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-gray-600">#FFE200<br>RGBA(255, 226, 0, 1)</p>
                            </div>
                        </div>

                        <!-- ArtyClick Amber -->
                        <div class="bg-white text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#FFC100]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">ArtyClick Amber</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-gray-600">#FFC100<br>RGBA(255, 193, 0, 1)</p>
                            </div>
                        </div>

                        <!-- Squash -->
                        <div class="bg-white text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#F4AC1A]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">Squash</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-gray-600">#F4AC1A<br>RGBA(244, 172, 26, 1)</p>
                            </div>
                        </div>

                        <!-- Mercury -->
                        <div class="bg-white text-black shadow-[0_4px_24px_rgba(45,_45,_45,_0.4)]">
                            <div class="w-full h-32 bg-[#E6E6E6]"></div>
                            <div class="p-2">
                                <div>
                                    <p class="text-sm mt-2 font-semibold">Raisin Black</p>
                                    <div class="w-[30%] h-[1px] bg-black my-2"></div>
                                </div>
                                <p class="text-xs text-gray-600">#E6E6E6<br>RGBA(230, 230, 230, 1)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Color Gradients -->
                    <div class="mt-8">
                        <div class="grid sm:grid-cols-10">
                            <div class="w-full h-60 bg-[#FFF9CC]"></div>
                            <div class="w-full h-60 bg-[#FFF5AA]"></div>
                            <div class="w-full h-60 bg-[#FFF080]"></div>
                            <div class="w-full h-60 bg-[#FFEC55]"></div>
                            <div class="w-full h-60 bg-[#FFE72A]"></div>
                            <div class="w-full h-60 bg-[#FFE200]"></div>
                            <div class="w-full h-60 bg-[#D4BC00]"></div>
                            <div class="w-full h-60 bg-[#AA9700]"></div>
                            <div class="w-full h-60 bg-[#554B00]"></div>
                            <div class="w-full h-60 bg-[#332D00]"></div>
                        </div>
                    </div>
                </div>

                <!-- Typography Section -->
                <div class="flex items-center justify-center mt-8 lg:mt-0">
                    <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/design-font.webp" alt="Typography" class="w-full max-w-lg">
                </div>
            </div>
        </section>


    </main>
</body>

</html>