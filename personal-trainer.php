<?php
/**
 * Template Name: Personal Trainer folder
 * Template Post Type: page
 * Description: Template specifically designed for Personal Trainer landing pages.
 *
 * @package fitnexsolutions
 */

get_header(); // Load the theme header

?>

<main id="primary" class="site-main">

    <!-- === HERO SECTION === -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1>Take your personal training skills to the world</h1>
                <p>Fitness & Wellness is everything you need to unlock your clients' true potential and help them smash their
                    fitness goals.</p>

                <form class="hero-form">
                    <div>
                        <input type="text" placeholder="Name*" required>
                        <div class="error-text">⚠️ This field is required.</div>
                    </div>
                    <div>
                        <input type="email" placeholder="Email*" required>
                        <div class="error-text">⚠️ This field is required.</div>
                    </div>
                    <div>
                        <input type="tel" placeholder="(+1) 1234567890*" required>
                        <div class="error-text">⚠️ This field is required.</div>
                    </div>
                    <button class="btn" type="submit">Book a Demo</button>
                </form>
            </div>

            <div class="hero-image">
                <img src="<?php echo get_template_directory_uri(); ?>/public/trainer-image-first-section.png" alt="Trainer and client image">
            </div>
        </div>
    </section>

    <section class="stats">
        <div class="container">
            <h2>Train the world and save precious hours</h2>
            <p class="lead">Transform your clients worldwide from couch potatoes to fitness buffs. Fitness professionals
                using Fitness & Wellness experience:</p>

            <div class="stats-grid">
                <div class="stat-item">
                    <img class="stat-icon" src="<?php echo get_template_directory_uri(); ?>/public/clients-testimonials-icon.svg" alt="time saved">
                    <div class="stat-value">50%</div>
                    <div class="stat-caption">Time saved on training clients</div>
                </div>

                <div class="stat-item">
                    <img class="stat-icon" src="<?php echo get_template_directory_uri(); ?>/public/growth-testimonials-icon.svg" alt="growth">
                    <div class="stat-value">2X</div>
                    <div class="stat-caption">Year-on-year growth</div>
                </div>

                <div class="stat-item">
                    <img class="stat-icon" src="<?php echo get_template_directory_uri(); ?>/public/revenue-testimonials-icon.svg" alt="revenue">
                    <div class="stat-value">200%</div>
                    <div class="stat-caption">Increase in revenue</div>
                </div>
            </div>

            <a class="cta-btn" href="#">Start Free Trial</a>
        </div>
    </section>

    <section class="fitness-software">
        <div class="container">
            <h2>Train the world and save precious hours</h2>
            <p class="lead">Transform your clients worldwide from couch potatoes to fitness buffs. Fitness professionals
                using Fitness & Wellness experience:</p>

            <div class="image-grid">
                <img src="<?php echo get_template_directory_uri(); ?>/public/mobile-app-clients-image.jpg" alt="">
                <img src="<?php echo get_template_directory_uri(); ?>/public/website-dashboard-mockup-image.jpg" alt="">
            </div>

            <a class="cta-btn" href="#">Start Free Trial</a>

        </div>

    </section>

    <section class="features">
        <div class="container">
            <h2>Effortless coaching experience with your branded app</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/dynamic-workout-routine-img.png" alt="Dynamic workout routines">
                    <h3>Dynamic workout routines</h3>
                    <p>Deliver various workouts, including strength training, HIIT, cardio, yoga, follow-along, and
                        more.
                    </p>
                </div>

                <div class="feature-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/dynamic-workout-routine-img.png" alt="Flexible nutrition plans">
                    <h3>Flexible nutrition plans</h3>
                    <p>Assign macro-based or food-based meal plans from an extensive food database instantly.</p>
                </div>

                <div class="feature-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/dynamic-workout-routine-img.png" alt="Habits & lifestyle">
                    <h3>Habits & lifestyle</h3>
                    <p>Assist your clients in forming positive habits with habit trackers and smart watch integrations.
                    </p>
                </div>

                <div class="feature-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/dynamic-workout-routine-img.png" alt="Video calling">
                    <h3>Video calling</h3>
                    <p>Train your clients from the comfort of your home with one-on-one video calling.</p>
                </div>

                <div class="feature-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/dynamic-workout-routine-img.png" alt="Progress tracking">
                    <h3>Progress tracking</h3>
                    <p>Regularly check your clients' performance through weekly check-in photos, body measurements, and
                        activity.</p>
                </div>

                <div class="feature-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/dynamic-workout-routine-img.png" alt="Interactive messaging">
                    <h3>Interactive messaging</h3>
                    <p>Keep your clients motivated with in-app messaging and functional tools such as broadcasts and
                        document sharing.</p>
                </div>
            </div>
            <a class="cta-btn" href="#">Start Free Trial</a>
        </div>
    </section>

    <section class="favorite-apps">
        <div class="container">
            <div class="favorite-apps-grid">
                <div>
                    <h2>Make all your favorite apps work as one</h2>
                    <p class="lead">Transform your clients worldwide from couch potatoes to fitness buffs. Fitness
                        professionals
                        using Fitness & Wellness experience:</p>
                    <a class="cta-btn" href="#">Start Free Trial</a>
                </div>
                <img src="<?php echo get_template_directory_uri(); ?>/public//favorite-apps-img.png" alt="favorite-apps-img">
            </div>
        </div>
    </section>

    <section class="pricing">
        <div class="container">
            <div class="pricing-grid">
                <img src="<?php echo get_template_directory_uri(); ?>/public/mobile-app-mockup-img.png" alt="Pricing">
                <div class="pricing-content">
                    <h2>Pay as you grow</h2>
                    <p class="lead">Go all the way in with your branded app, or take it slow. The choice is yours.</p>
                    <a class="cta-btn" href="#">Checkout Prices</a>
                </div>
            </div>
        </div>
    </section>

    <section class="coach">
        <div class="container">
            <div class="pricing-grid">
                <div class="pricing-content">
                    <h2>How coach Ben Corliss grew his fitness business by 3X with Fitness & Wellness (in Just 4 Months)</h2>
                    <a class="cta-btn" href="#">Read more</a>
                </div>
                <img src="<?php echo get_template_directory_uri(); ?>/public/coach-ben-img.png" alt="coach-ben">
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <h2>Start your 30-day free trial</h2>
            <p class="lead">Why pay when you can start growing for FREE?</p>
            <a class="cta-btn" href="#">Start Free Trial</a>
            <p class="cta-disclaimer">No credit card required • Cancel anytime</p>
        </div>
    </section>

        <section class="helping-hand">
        <div class="container">
            <div class="helping-hand-grid">
                <div class="helping-hand-content">
                    <h2>Need a helping hand?</h2>
                    <p>Talk to your dedicated success manager!</p>
                    <ul class="helping-hand-list">
                        <li>Avoid the stress of DIY</li>
                        <li>Set up your account faster</li>
                        <li>Use Fitness & Wellness like a pro</li>
                    </ul>
                    <a class="cta-btn" href="#">Start Free Trial</a>
                </div>
                <img src="<?php echo get_template_directory_uri(); ?>/public/helping-hand-img.png" alt="Success manager">
            </div>
        </div>
    </section>

    <section class="facebook-community">
        <div class="container">
            <h2>Join our Facebook community!</h2>
            <p>Connect with like-minded personal trainers and coaches worldwide, share tips and advice, and gain access to industry knowledge and resources.</p>
            <div class="trainer-avatars">
                <img class="trainer-avatar" src="<?php echo get_template_directory_uri(); ?>/public/coach-ben-img.png" alt="Trainer 1">
                <img class="trainer-avatar" src="<?php echo get_template_directory_uri(); ?>/public/coach-ben-img.png" alt="Trainer 2">
                <img class="trainer-avatar" src="<?php echo get_template_directory_uri(); ?>/public/coach-ben-img.png" alt="Trainer 3">
                <img class="trainer-avatar" src="<?php echo get_template_directory_uri(); ?>/public/coach-ben-img.png" alt="Trainer 4">
                <img class="trainer-avatar" src="<?php echo get_template_directory_uri(); ?>/public/coach-ben-img.png" alt="Trainer 5">
                <img class="trainer-avatar" src="<?php echo get_template_directory_uri(); ?>/public/coach-ben-img.png" alt="Trainer 6">
                <img class="trainer-avatar" src="<?php echo get_template_directory_uri(); ?>/public/coach-ben-img.png" alt="Trainer 7">
            </div>
            <a class="cta-btn" href="#">Join For Free</a>
        </div>
    </section>


</main>

<?php
get_footer(); // Load the theme footer