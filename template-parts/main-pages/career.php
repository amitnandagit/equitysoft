<?php
/**
 * Template Name: Career
 */
get_header();
$site_url = get_site_url();
?>
<main class="bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
  <!-- Hero Section -->
  <section id="career-hero" class="relative min-h-[calc(100vh-80px)] overflow-hidden flex items-center">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0">
      <img class="w-full h-full object-cover"
        src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/career-banner.webp"
        alt="Modern tech office with team collaboration in a high-end, professional workspace" />
      <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/40"></div>
    </div>
    <!-- Content Container -->
    <div class="container mx-auto px-4 h-full">
      <div class="relative flex items-center h-full">
        <div class="max-w-2xl space-y-6 pl-0 md:pl-8">
          <!-- Label Tag -->
          <span class="inline-block px-4 py-1.5 bg-blue-600 text-white text-xs font-bold uppercase rounded-full">
            Company
          </span>
          <!-- Main Heading -->
          <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white uppercase leading-tight">
            Join Our Forward-Thinking
            <span class="text-teal-400">Innovators</span>
          </h1>
          <!-- Description -->
          <p class="sm:text-lg text-gray-200 leading-relaxed">
            At Equitysoft Technologies, diverse minds unite to build
            innovative digital solutions. Join us and elevate your IT career
            in a rapidly evolving tech world.
          </p>
          <!-- CTA Buttons -->
          <div class="flex flex-wrap gap-4 pt-4">
            <a class="w-full sm:w-fit" href="#open-positions">
              <button
                class="w-full sm:w-fit px-8 py-4 bg-teal-500 hover:bg-teal-600 text-white rounded-lg transition-all duration-300 font-semibold">
                Explore Opportunities
              </button>
            </a>
            <a class="w-full sm:w-fit" href="<?php echo get_site_url(); ?>/about/">
              <button
                class="w-full sm:w-fit px-8 py-4 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-all duration-300 border border-white/20">
                Learn About Us
              </button>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- What to Expect Section -->
  <section id="expectations" class="py-10 md:py-20">
    <div class="container mx-auto px-4">
      <h2 class="text-3xl font-bold text-white text-center mb-4">
        What You Can Expect @Equitysoft Technologies
      </h2>
      <p class="text-lg text-gray-300 text-center max-w-3xl mx-auto mb-12">
        Take up the pleasures of a company that continually works, making
        you a better individual.
      </p>
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Soft-Skill Training -->
        <div
          class="bg-gradient-to-br from-teal-500/10 to-blue-500/10 backdrop-blur-xl rounded-2xl border border-teal-500/20 p-8 hover:bg-gradient-to-br hover:from-teal-500/20 hover:to-blue-500/20 transition-all duration-300">
          <div
            class="w-14 h-14 bg-gradient-to-br from-teal-500/20 to-blue-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <i class="fa-solid fa-comments text-2xl text-teal-400"></i>
          </div>
          <h3 class="text-xl font-semibold text-white mb-4">
            Continuous Learning
          </h3>
          <p class="text-gray-300">
            Get access to workshops, tech talks, webinars, and training sessions across trending technologies. We invest
            in your professional and personal development.
          </p>
        </div>

        <!-- All-in-One Solution -->
        <div
          class="bg-gradient-to-br from-blue-500/10 to-purple-500/10 backdrop-blur-xl rounded-2xl border border-blue-500/20 p-8 hover:bg-gradient-to-br hover:from-blue-500/20 hover:to-purple-500/20 transition-all duration-300">
          <div
            class="w-14 h-14 bg-gradient-to-br from-blue-500/20 to-purple-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <i class="fa-solid fa-toolbox text-2xl text-blue-400"></i>
          </div>
          <h3 class="text-xl font-semibold text-white mb-4">
            Recognition & Rewards
          </h3>
          <p class="text-gray-300">
            We believe that hard work deserves recognition. Our performance-based culture ensures your efforts never go
            unnoticed expect timely appraisals, awards, and appreciation.
          </p>
        </div>

        <!-- Custom AI Solutions -->
        <div
          class="bg-gradient-to-br from-purple-500/10 to-pink-500/10 backdrop-blur-xl rounded-2xl border border-purple-500/20 p-8 hover:bg-gradient-to-br hover:from-purple-500/20 hover:to-pink-500/20 transition-all duration-300">
          <div
            class="w-14 h-14 bg-gradient-to-br from-purple-500/20 to-pink-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <i class="fa-solid fa-robot text-2xl text-purple-400"></i>
          </div>
          <h3 class="text-xl font-semibold text-white mb-4">
            Innovation-Driven Work
          </h3>
          <p class="text-gray-300">
            At Equitysoft Technologies, we thrive on innovation and creativity. You’ll have the freedom to explore
            ideas, propose solutions, and implement cutting-edge tech across industries.
          </p>
        </div>

        <!-- Technical Training -->
        <div
          class="bg-gradient-to-br from-pink-500/10 to-rose-500/10 backdrop-blur-xl rounded-2xl border border-pink-500/20 p-8 hover:bg-gradient-to-br hover:from-pink-500/20 hover:to-rose-500/20 transition-all duration-300">
          <div
            class="w-14 h-14 bg-gradient-to-br from-pink-500/20 to-rose-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <i class="fa-solid fa-laptop-code text-2xl text-pink-400"></i>
          </div>
          <h3 class="text-xl font-semibold text-white mb-4">
            Work-Life Balance
          </h3>
          <p class="text-gray-300">
            Flexible working hours, friendly management, and a healthy work-life balance because we believe a happy
            employee is a productive one.
          </p>
        </div>
      </div>
    </div>
  </section>
  <!-- Open Positions -->
  <section id="open-positions" class="py-10 md:py-20">
    <div class="container mx-auto px-4">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-white mb-4">Open Positions</h2>
        <p class="text-lg text-gray-300 max-w-3xl mx-auto">
          We're eager to expand our team at Equitysoft Technologies.
          Discover our current job openings and find a role that matches
          your skills and aspirations.
        </p>
      </div>

      <div class="mx-auto space-y-6">
        <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center flex-col sm:flex-row gap-4 justify-between">
                <div>
                  <h3 class="text-xl text-start font-semibold text-white mb-2">
                    Business Development Executive (BDE)
                  </h3>
                  <div class="flex flex-wrap gap-4 text-gray-300 text-sm">
                    <span class="flex items-center gap-2">
                      <i class="fa-solid fa-location-dot"></i> Ahmedabad (Work from Office)
                    </span>
                    <span class="flex items-center gap-2">
                      <i class="fa-solid fa-briefcase"></i> Full-time
                    </span>
                    <span class="flex items-center gap-2">
                      <i class="fa-solid fa-clock"></i> 6 Months – 1 Year
                    </span>
                    <span class="flex items-center gap-2">
                      <i class="fa-solid fa-users"></i> 1 Position
                    </span>
                  </div>
                </div>
                <?php echo do_shortcode('[popup_anything id="13606"]'); ?>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <div>
                  <h4 class="text-lg mt-4 font-semibold text-gray-300 underline mb-2">
                    About Equitysoft Technologies
                  </h4>
                  <p>
                    Equitysoft Technologies Pvt. Ltd. is a growing IT service provider delivering innovative web and
                    mobile solutions worldwide. We specialize in empowering businesses with technology and creative
                    strategies to achieve measurable growth.
                  </p>
                </div>

                <div class="grid md:grid-cols-2 md:gap-4 md:justify-between mt-4">
                  <div>
                    <h4 class="text-lg font-semibold text-gray-300 underline mb-2">
                      Key Responsibilities:
                    </h4>
                    <ul class="list-disc list-inside space-y-1">
                      <li>
                        Identify new business opportunities through various channels (Upwork, LinkedIn, Email, Calls,
                        Networking, etc.)
                      </li>
                      <li>
                        Generate and qualify leads, build strong sales pipelines, and convert them into potential
                        clients.
                      </li>
                      <li>
                        Understand client requirements and collaborate with internal teams to create customized
                        solutions.
                      </li>
                      <li>
                        Prepare and deliver compelling business proposals and presentations.
                      </li>
                      <li>
                        Maintain regular follow-ups with prospects to ensure smooth communication.
                      </li>
                      <li>
                        Achieve monthly and quarterly sales targets as set by the management.
                      </li>
                      <li>
                        Stay updated with industry trends and competitor activities to identify new market
                        opportunities.
                      </li>
                    </ul>
                  </div>


                  <div>
                    <h4 class="text-lg font-semibold text-gray-300 underline mb-2">
                      Required Skills & Qualifications:
                    </h4>
                    <ul class="list-disc list-inside space-y-1">
                      <li>Bachelor's degree in Business, Marketing, IT, or a related field.</li>
                      <li>6 months to 1 year of experience in Business Development / IT Sales (service-based company
                        preferred).</li>
                      <li>Strong communication, negotiation, and interpersonal skills.</li>
                      <li>Familiarity with lead generation platforms (e.g., Upwork, LinkedIn Sales Navigator, Clutch,
                        etc.) is a plus.</li>
                      <li>Self-motivated, target-oriented, and a team player.</li>
                      <li>Excellent English proficiency (written & verbal).</li>
                    </ul>
                  </div>
                </div>

                <div class="grid md:grid-cols-2 md:gap-4 md:justify-between mt-2">
                  <div>
                    <h4 class="text-lg font-semibold text-gray-300 underline mb-2">
                      Why Join Equitysoft?
                    </h4>
                    <ul class="list-disc list-inside space-y-1">
                      <li>
                        Opportunity to work on international projects and clients
                      </li>
                      <li>Career growth in a rapidly expanding organization</li>
                      <li>Supportive team culture with learning opportunities</li>
                      <li>Attractive incentives & performance bonuses</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </button>
          
          <!-- <div class="p-6 flex items-center justify-center">
            <div class="flex flex-col items-center justify-center">
              <i class="fa-solid fa-door-closed text-teal-500 text-4xl"></i>
              <p class="text-gray-400 text-lg italic mt-2">No Openings Available</p>
            </div>
          </div> -->
        </div>


         <div class="bg-white/5 rounded-xl border border-teal-500/20 overflow-hidden hover:bg-white/10 transition-all">
          <button onclick="toggleFaq(this)" class="w-full">
            <div class="p-6">
              <div class="flex items-center flex-col sm:flex-row gap-4 justify-between">
                <div>
                  <h3 class="text-xl text-start font-semibold text-white mb-2">
                    AI/ML Developer
                  </h3>
                  <div class="flex flex-wrap gap-4 text-gray-300 text-sm">
                    <span class="flex items-center gap-2">
                      <i class="fa-solid fa-location-dot"></i> Ahmedabad (Work from Office)
                    </span>
                    <span class="flex items-center gap-2">
                      <i class="fa-solid fa-briefcase"></i> Full-time
                    </span>
                    <span class="flex items-center gap-2">
                      <i class="fa-solid fa-clock"></i> 1+ Year
                    </span>
                    <span class="flex items-center gap-2">
                      <i class="fa-solid fa-users"></i> 1 Position
                    </span>
                  </div>
                </div>
                <?php echo do_shortcode('[popup_anything id="13606"]'); ?>
              </div>
              <div class="text-gray-300 max-h-0 overflow-hidden transition-all duration-300 text-left">
                <div>
                  <h4 class="text-lg mt-4 font-semibold text-gray-300 underline mb-2">
                    About Equitysoft Technologies
                  </h4>
                  <p>
                    We are looking for a motivated and skilled AI/ML Developer with 1 year of experience to join our tech team. The ideal candidate should be passionate about machine learning, data analysis, and model development, and have a strong foundation in programming, algorithms, and real-world ML applications.
                  </p>
                </div>

                <div class="grid md:grid-cols-2 md:gap-4 md:justify-between mt-4">
                  <div>
                    <h4 class="text-lg font-semibold text-gray-300 underline mb-2">
                      Key Responsibilities:
                    </h4>
                    <ul class="list-disc list-inside space-y-1">
                      <li>
                        Develop, test, and deploy machine learning models for real-world use cases.
                      </li>
                      <li>
                        Work with datasets: data cleaning, feature engineering, and transformation.
                      </li>
                      <li>
                        Implement supervised and unsupervised learning algorithms.
                      </li>
                      <li>
                        Collaborate with data scientists, software developers, and business analysts.
                      </li>
                      <li>
                        Use ML frameworks like TensorFlow, PyTorch, or Scikit-learn to build solutions.
                      </li>
                      <li>
                        Monitor model performance and retrain as needed.
                      </li>
                      <li>
                        Integrate ML models into production-level applications.
                      </li>
                    </ul>
                  </div>


                  <div>
                    <h4 class="text-lg font-semibold text-gray-300 underline mb-2">
                      Required Skills & Qualifications:
                    </h4>
                    <ul class="list-disc list-inside space-y-1">
                      <li>Bachelor's degree in Computer Science, Data Science, AI, or a related field.</li>
                      <li>1+ year of hands-on experience in Machine Learning/AI projects.</li>
                      <li>Strong programming skills in Python (preferred), R, or Java.</li>
                      <li>Experience with libraries like Pandas, NumPy, Scikit-learn, TensorFlow, or PyTorch.</li>
                      <li>Familiarity with concepts like regression, classification, clustering, and deep learning.</li>
                      <li>Basic understanding of data structures, algorithms, and statistics.</li>
                      <li>Knowledge of APIs and deploying ML models is a plus.</li>
                    </ul>
                  </div>
                </div>

                <div class="grid md:grid-cols-2 md:gap-4 md:justify-between mt-2">
                  <div>
                    <h4 class="text-lg font-semibold text-gray-300 underline mb-2">
                      Why Join Equitysoft?
                    </h4>
                    <ul class="list-disc list-inside space-y-1">
                      <li>
                        Opportunity to work on international projects and clients
                      </li>
                      <li>Career growth in a rapidly expanding organization</li>
                      <li>Supportive team culture with learning opportunities</li>
                      <li>Attractive incentives & performance bonuses</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </button>
          
          <!-- <div class="p-6 flex items-center justify-center">
            <div class="flex flex-col items-center justify-center">
              <i class="fa-solid fa-door-closed text-teal-500 text-4xl"></i>
              <p class="text-gray-400 text-lg italic mt-2">No Openings Available</p>
            </div>
          </div> -->
        </div>

        <!-- <div class="bg-white/5 rounded-xl border border-teal-500/20 p-6 shadow-lg">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
              <h3 class="text-xl font-bold text-white mb-2">Internship Openings</h3>
              <p class="text-gray-400 text-sm mb-4">Exciting opportunities available for the following roles:</p>
            </div>
            <?php echo do_shortcode('[popup_anything id="13606"]'); ?>
          </div>

          <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mt-4 sm:mt-0">

            <div
              class="bg-white/5 border border-teal-500/20 rounded-lg p-4 text-center hover:bg-white/10 transition-all">
              <div class="flex flex-col items-center gap-1">
                <i class="fa-brands fa-react text-teal-400 text-3xl"></i>
                <h4 class="text-white text-base font-semibold">React JS</h4>
                <p class="text-gray-300 text-sm">1 Opening</p>
              </div>
            </div>


            <div
              class="bg-white/5 border border-teal-500/20 rounded-lg p-4 text-center hover:bg-white/10 transition-all">
              <div class="flex flex-col items-center gap-1">
                <i class="fa-solid fa-robot text-teal-400 text-3xl"></i>
                <h4 class="text-white text-base font-semibold">AI</h4>
                <p class="text-gray-300 text-sm">1 Opening</p>
              </div>
            </div>


            <div
              class="bg-white/5 border border-teal-500/20 rounded-lg p-4 text-center hover:bg-white/10 transition-all">
              <div class="flex flex-col items-center gap-1">
                <i class="fa-solid fa-vial text-teal-400 text-3xl"></i>
                <h4 class="text-white text-base font-semibold">QA</h4>
                <p class="text-gray-300 text-sm">1 Opening</p>
              </div>
            </div>


            <div
              class="bg-white/5 border border-teal-500/20 rounded-lg p-4 text-center hover:bg-white/10 transition-all">
              <div class="flex flex-col items-center gap-1">
                <i class="fa-brands fa-node-js text-teal-400 text-3xl"></i>
                <h4 class="text-white text-base font-semibold">NodeJS</h4>
                <p class="text-gray-300 text-sm">1 Opening</p>
              </div>
            </div>


            <div
              class="bg-white/5 border border-teal-500/20 rounded-lg p-4 text-center hover:bg-white/10 transition-all">
              <div class="flex flex-col items-center gap-1">
                <i class="fa-brands fa-wordpress text-teal-400 text-3xl"></i>
                <h4 class="text-white text-base font-semibold">WordPress</h4>
                <p class="text-gray-300 text-sm">1 Opening</p>
              </div>
            </div>
          </div>



        </div> -->

      </div>
      
      <!-- Load More Button -->
      <!-- <div class="text-center mt-12">
            <button
              class="px-8 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg transition"
            >
              Load More Positions
            </button>
          </div> -->
    </div>
    <!-- JS to handle toggle -->
    <script>
      function toggleFaq(button) {
        const content = button.querySelector(".max-h-0");
        const icon = button.querySelector(".fa-plus");
        const allContents = document.querySelectorAll(
          "#open-positions .max-h-0"
        );
        const allIcons = document.querySelectorAll(
          "#open-positions .fa-plus"
        );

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
  <!-- Upload Resume CTA Section -->
  <section id="upload-resume" class="relative py-10 md:py-20 overflow-hidden">
    <div class="container mx-auto px-4 relative">
      <div class="flex flex-col lg:flex-row items-center gap-12">
        <!-- Left Content -->
        <div class="lg:w-1/2">
          <div class="relative">
            <div class="sm:p-8 relative">
              <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-8">
                <div
                  class="w-16 h-16 p-8 bg-gradient-to-br from-teal-500 to-blue-500 rounded-2xl flex items-center justify-center">
                  <i class="fa-solid fa-file-arrow-up text-3xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold text-white">
                  Couldn't find any suitable openings?
                </h2>
              </div>
              <p class="text-lg text-gray-300 leading-relaxed mb-2">
                We believe in your potential, even if the right opportunity
                hasn't appeared yet. Upload your resume, and we'll keep it
                in our talent pool for future openings that align with your
                skills and expertise.
              </p>
              <p class="text-lg text-gray-300 leading-relaxed mb-8">
                Take the first step toward your dream job today!
              </p>
              <div class="flex flex-wrap gap-4">
                <?php echo do_shortcode('[popup_anything id="13606"]'); ?>
                <!-- <button
                  class="group px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 text-white rounded-xl hover:shadow-lg hover:shadow-teal-500/25 transition-all duration-300 flex items-center gap-3">
                  <i class="fa-solid fa-cloud-arrow-up"></i>
                  Upload Resume
                  <i class="fa-solid fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
                </button> -->
              </div>
            </div>
          </div>
        </div>

        <!-- Right Image -->
        <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/Opening-section.webp" alt="Career Growth"
          class="w-full lg:w-1/2 rounded-2xl" />
      </div>
    </div>
  </section>
  <!-- Life at Equitysoft -->
  <section id="company-life" class="py-10 md:py-20">
    <div class="container mx-auto px-4">
      <div class="text-center mb-16">
        <h2 class="text-3xl font-bold text-white mb-4">
          How Working at Equitysoft Technologies Feels Like?
        </h2>
        <p class="text-lg text-gray-300 max-w-3xl mx-auto">
          At Equitysoft Technologies, creativity and technology come
          together, inspiring you to push boundaries and explore new
          possibilities.
        </p>
      </div>

      <!-- Swiper Container -->
      <div class="swiper testimonialSwiper">
        <div class="swiper-wrapper">
          <!-- Testimonial Cards -->
          <?php
          $args = array(
            'post_type' => 'employee-video',
            'posts_per_page' => -1,
          );

          $video_query = new WP_Query($args);

          if ($video_query->have_posts()):
            while ($video_query->have_posts()):
              $video_query->the_post();

              // ACF Fields
              $video_title = get_field('video_title');
              $video_url = get_field('video_url');
              $position = get_the_content();
              $title = get_the_title();
              ?>

              <div class="swiper-slide">
                <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-white/10 p-6 h-full">
                  <div class="relative mb-6">
                    <iframe class="w-full h-64 object-cover rounded-xl" src="<?php echo $video_url; ?>"
                      title="YouTube video player" frameborder="0"
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                      referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
                  </div>
                  <div class="text-center mb-4">
                    <h3 class="text-xl font-semibold text-white"><?php echo esc_html($title); ?></h3>
                    <p class="text-gray-400"><?php echo esc_html($position); ?></p>
                  </div>
                  <div class="bg-white/5 rounded-xl p-6">
                    <i class="fa-solid fa-quote-left text-2xl text-teal-400 mb-4"></i>
                    <p class="text-gray-300 italic"><?php echo esc_html($video_title); ?></p>
                  </div>
                </div>
              </div>

              <?php
            endwhile;
            wp_reset_postdata();
          endif;
          ?>
        </div>

        <!-- Add pagination and navigation if needed -->
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </section>

  <!-- Initialize Swiper -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      new Swiper('.testimonialSwiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        pagination: {
          el: '.swiper-pagination',
          clickable: true,
        },
        navigation: {
          nextEl: '.swiper-button-next',
          prevEl: '.swiper-button-prev',
        },
        breakpoints: {
          640: {
            slidesPerView: 1,
            spaceBetween: 20,
          },
          768: {
            slidesPerView: 2,
            spaceBetween: 30,
          },
          1024: {
            slidesPerView: 3,
            spaceBetween: 30,
          },
        }
      });
    });
  </script>
  <!-- Global Footprint -->
  <section id="global-presence" class="py-10 md:py-20">
    <div class="container mx-auto px-4">
      <!-- Life at EquitySoft Section -->
      <div class="flex flex-col lg:flex-row gap-12 mb-20">
        <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/car1.webp" alt="Life at Equitysoft Technologies"
          class="w-full lg:w-1/2 rounded-2xl" />
        <div class="lg:w-1/2 flex flex-col justify-center">
          <h2 class="text-4xl font-bold text-white mb-6">
            Life at Equitysoft Technologies
          </h2>
          <p class="text-lg text-gray-300 leading-relaxed mb-8">
            At Equitysoft Technologies, you'll experience a dynamic and
            collaborative environment with a strong focus on innovation and
            cutting-edge technology. Expect a fast-paced atmosphere,
            opportunities for professional growth, and potentially flexible
            work arrangements.
          </p>
          <a href="<?php echo get_site_url(); ?>/about/" class="w-fit">
            <button
              class="px-8 py-3 bg-teal-500 hover:bg-teal-600 text-white rounded-full transition-all duration-300 w-fit">
              View more
            </button>
          </a>
        </div>
      </div>
      <!-- Global Footprint Section -->
      <div class="text-center mb-16">
        <h2 class="text-3xl font-bold text-white mb-4">
          Our Global Footprint
        </h2>
        <p class="text-lg text-gray-300 max-w-3xl mx-auto">
          Equitysoft Technologies has a global footprint with a presence in
          India and Germany. This international reach allows for diverse
          perspectives and expertise across different markets and cultures.
        </p>
      </div>
      <div class="grid md:grid-cols-2 gap-8">
        <!-- India Office -->
        <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-white/10 overflow-hidden">
          <div class="relative h-64">
            <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/car-2.webp" alt="Equitysoft India Office"
              class="w-full h-full object-cover object-top" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
          </div>
          <div class="p-8">
            <div class="flex items-center gap-4 mb-4">
              <i class="fa-solid fa-building text-3xl text-teal-400"></i>
              <h3 class="text-2xl font-semibold text-white">India</h3>
            </div>
            <p class="text-gray-300">
              C- 304-405, Ganesh Glory 11 Sarkhej - Gandhinagar Highway,
              Road, Jagatpur, Ahmedabad, Gujarat 382470
            </p>
            <div class="flex items-center gap-2 mt-4 text-gray-400">
              <i class="fa-solid fa-users text-teal-400"></i>
              <span>50+ Employees</span>
            </div>
          </div>
        </div>
        <!-- Germany Office -->
        <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-white/10 overflow-hidden">
          <div class="relative h-64">
            <img src="<?php echo $site_url; ?>/wp-content/uploads/2025/05/cR-3.webp" alt="Equitysoft Germany Office"
              class="w-full h-full object-cover object-top" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
          </div>
          <div class="p-8">
            <div class="flex items-center gap-4 mb-4">
              <i class="fa-solid fa-building text-3xl text-teal-400"></i>
              <h3 class="text-2xl font-semibold text-white">Germany</h3>
            </div>
            <p class="text-gray-300">
              Bahnhofstrasse 17, 61250 Usingen, Hesse, Germany
            </p>
            <div class="flex items-center gap-2 mt-4 text-gray-400">
              <i class="fa-solid fa-users text-teal-400"></i>
              <span>50+ Team Members</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php get_template_part('template-parts/industry-leaders/industry-leaders-part'); ?>
</main>
<?php
get_footer();