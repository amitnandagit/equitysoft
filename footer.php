<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Equitysoft
 */

?>

<!-- < !-- Footer  -->
<footer id="footer"
  class="bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 border-t border-white/10 pt-8 md:pt-16">
  <div class="container mx-auto px-4">
    <div
      class="sm:max-w-[75%] mx-auto flex flex-col sm:flex-row items-start sm:items-center gap-6 border-b border-gray-300 pb-4">
      <a href="<?php echo get_site_url(); ?>">
        <img class="max-w-[200px]" src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/logo-main.webp"
          alt="logo" />
      </a>
      <p class="text-gray-300">
        <!-- A leading mobile app development company in Gujarat, India,
        specializing in innovative web and mobile app solutions along with
        expert digital marketing services to elevate your brand. -->

        We're a mobile app development company that brings your ideas to life through smart web and mobile solutions.
        With a strong focus on AI and clean, user-friendly UI/UX design, we build products that are both innovative and
        easy to use.
      </p>
    </div>

    <!-- <h2 class="text-2xl font-bold text-white text-center mb-8">
      Global Offices
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 md:mx-auto md:w-[w-80%] xl:w-[70%]">
      <div
        class="relative bg-black/30 rounded-2xl p-6 border border-teal-500/20 hover:border-teal-500/40 transition group">
        <div class="absolute inset-0 opacity-5">
          <img class="w-full h-full object-cover rounded-2xl"
            src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/india-office.webp"
            alt="minimal outline map of India, single line art style" />
        </div>
        <h3 class="text-xl font-bold text-white mb-4">India</h3>
        <div class="space-y-3 relative z-10">
          <p class="text-gray-400 text-sm">
            C-405 Ganesh Glory 11, SG Highway, Jagatpur Road, Ahmedabad, GJ India 382470
          </p>
        </div>
      </div>
      <div
        class="relative bg-black/30 rounded-2xl p-6 border border-teal-500/20 hover:border-teal-500/40 transition group">
        <div class="absolute inset-0 opacity-5">
          <img class="w-full h-full object-cover rounded-2xl"
            src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/germany-office.webp"
            alt="minimal outline map of Germany, single line art style" />
        </div>
        <h3 class="text-xl font-bold text-white mb-4">Germany</h3>
        <div class="space-y-3 relative z-10">
          <p class="text-gray-400 text-sm">
            Bahnhofstrasse 17, 61250 Usingen, Hesse, Germany
          </p>
        </div>
      </div>
    </div> -->
  </div>
  <div class="container mx-auto px-4 py-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
      <div class="space-y-4">
        <h4 class="text-lg font-bold text-white mb-6">Quick Links</h4>
        <ul class="space-y-3">
          <li>
            <a href="<?php echo get_site_url(); ?>/about/"
              class="text-gray-400 hover:text-teal-400 transition cursor-pointer">About Us</a>
          </li>
          <li>
            <a href="<?php echo get_site_url(); ?>/our-portfolio/"
              class="text-gray-400 hover:text-teal-400 transition cursor-pointer">Our Portfolio</a>
          </li>
          <li>
            <a href="<?php echo get_site_url(); ?>/blogs/"
              class="text-gray-400 hover:text-teal-400 transition cursor-pointer">Our Blog</a>
          </li>
          <li>
            <a href="<?php 
                              if ( get_current_blog_id() == 2 ) {
                                  echo site_url('/on-demand-app-development/');
                              } else {
                                  echo site_url('/on-demand-solutions/');
                              }?>"
              class="text-gray-400 hover:text-teal-400 transition cursor-pointer">On Demand Solution</a>
          </li>
          <li>
            <a href="<?php echo get_site_url(); ?>/contact-us/"
              class="text-gray-400 hover:text-teal-400 transition cursor-pointer">Contact Us</a>
          </li>
          <li>
            <a href="<?php echo get_site_url(); ?>/privacy-terms/"
              class="text-gray-400 hover:text-teal-400 transition cursor-pointer">Privacy & Terms</a>
          </li>
          <!-- <li>
            <a href="<?php echo get_site_url(); ?>"
              class="text-gray-400 hover:text-teal-400 transition cursor-pointer">Terms of Service</a>
          </li>
          <li>
            <a href="<?php echo get_site_url(); ?>"
              class="text-gray-400 hover:text-teal-400 transition cursor-pointer">Refund Policy</a>
          </li> -->
        </ul>
      </div>
      <div class="space-y-4">
        <h4 class="text-lg font-bold text-white mb-6">Our Expertise</h4>
        <ul class="space-y-3">
          <li>
            <a href="<?php echo get_site_url(); ?>/services/mobile-app-development/"
              class="text-gray-400 hover:text-teal-400 transition cursor-pointer">Mobile App Development Services</a>
          </li>
          <li>
            <a href="<?php echo get_site_url(); ?>/services/web-development-services/"
              class="text-gray-400 hover:text-teal-400 transition cursor-pointer">Web Development Services</a>
          </li>
          <li>
            <a href="<?php echo get_site_url(); ?>/services/ui-ux-design-services/"
              class="text-gray-400 hover:text-teal-400 transition group cursor-pointer"><span class="relative">UI/UX
                Design Services</span></a>
          </li>
          <li>
            <a href="<?php echo get_site_url(); ?>/services/ai-development-services/"
              class="text-gray-400 hover:text-teal-400 transition group cursor-pointer"><span class="relative">AI
                Development Services</span></a>
          </li>
          <li>
            <a href="<?php echo get_site_url(); ?>/services/ecommerce-web-development/"
              class="text-gray-400 hover:text-teal-400 transition group cursor-pointer"><span
                class="relative">E-Commerce Development</span></a>
          </li>
        </ul>
      </div>
      <div class="">
        <div>
          <h4 class="text-lg font-bold text-white mb-6">Sales Inquiry</h4>
          <ul class="space-y-3">
            <li>
              <div class="space-y-3 relative z-10">
                <div class="flex items-center gap-2 text-teal-400">
                  <i class="fa-solid fa-envelope"></i><a href="mailto:business@equitysoft.in">
                    business@equitysoft.in</a>
                </div>
              </div>
            </li>
            <li>
              <div class="flex items-center gap-2 text-teal-400">
                <i class="fa-solid fa-phone"></i><a href="tel:+919227092288">+91 92270 92288</a>
              </div>
            </li>
          </ul>
        </div>
        <div class="mt-8">
          <h4 class="text-lg font-bold text-white mb-6">HR Inquiry</h4>
          <ul class="space-y-3">
            <li>
              <div class="space-y-3 relative z-10">
                <div class="flex items-center gap-2 text-teal-400">
                  <i class="fa-solid fa-envelope"></i><a href="mailto:hr@equitysoft.in"> hr@equitysoft.in</a>
                </div>
              </div>
            </li>
            <li>
              <div class="flex items-center gap-2 text-teal-400">
                <i class="fa-solid fa-phone"></i><a href="tel:+917984336071">+91 7984 336071</a>
              </div>
            </li>
          </ul>
        </div>
      </div>
      <div class="space-y-4">
        <h4 class="text-lg font-bold text-white mb-6">Our Offices</h4>
        <div class="flex items-center gap-2 text-teal-400">
          <img src="https://equitysofttechnologies.com/wp-content/uploads/2025/10/india-flag.png" alt="India Flag"  class="w-12 h-12 object-cover"/><span class="text-white font-bold text-lg">India</span>
        </div>
        <address class="text-gray-400 not-italic">
          C-405 Ganesh Glory 11, SG Highway, Jagatpur Road, Ahmedabad, GJ India 382470
        </address>
        <div class="flex items-center gap-2 text-teal-400">
          <img src="https://equitysofttechnologies.com/wp-content/uploads/2025/10/germany.png" alt="Germany Flag"  class="w-12 h-12 object-cover"/><span class="text-white font-bold text-lg">Germany</span>
        </div>
        <address class="text-gray-400 not-italic">
          Bahnhofstrasse 17, 61250 Usingen, Hesse, Germany
        </address>
        <div class="flex items-center gap-2 text-teal-400">
          <img src="https://equitysofttechnologies.com/wp-content/uploads/2025/10/france.png" alt="France Flag"  class="w-12 h-12 object-cover"/><span class="text-white font-bold text-lg">France</span>
        </div>
        <address class="text-gray-400 not-italic">
          16 Le Cosquer, Gouesnach, France
        </address>
        <!-- <div
          class="relative bg-black/30 rounded-2xl p-6 border border-teal-500/20 hover:border-teal-500/40 transition group">
          <div class="absolute inset-0 opacity-5">
            <img class="w-full h-full object-cover rounded-2xl"
              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/india-office.webp"
              alt="minimal outline map of India, single line art style" />
          </div>
          <h3 class="text-xl font-bold text-white mb-4">India</h3>
          <div class="space-y-3 relative z-10">
            <p class="text-gray-400 text-sm">
              C-405 Ganesh Glory 11, SG Highway, Jagatpur Road, Ahmedabad, GJ India 382470
            </p>
          </div>
        </div> -->

        <!-- <div
          class="relative bg-black/30 rounded-2xl p-6 border border-teal-500/20 hover:border-teal-500/40 transition group">
          <div class="absolute inset-0 opacity-5">
            <img class="w-full h-full object-cover rounded-2xl"
              src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/germany-office.webp"
              alt="minimal outline map of Germany, single line art style" />
          </div>
          <h3 class="text-xl font-bold text-white mb-4">Germany</h3>
          <div class="space-y-3 relative z-10">
            <p class="text-gray-400 text-sm">
              Bahnhofstrasse 17, 61250 Usingen, Hesse, Germany
            </p>
          </div>
        </div> -->
      </div>
    </div>
  </div>
  <div class="border-t border-white/10 bg-black/30">
    <div class="container mx-auto px-4 py-8">
      <div class="flex flex-wrap justify-center gap-4">
        <a href="https://in.linkedin.com/company/equitysoft"
          aria-label="Linkedin"    class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
            class="fa-brands fa-linkedin-in"></i></a>
        <a href="https://www.instagram.com/equitysoft/?hl=en"
         aria-label="Instagram" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
            class="fa-brands fa-instagram"></i></a>
        <a href="https://www.facebook.com/equitysoft.in/"
          aria-label="Facebook"  class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
          class="fa-brands fa-facebook-f"></i></a>
        <a href="https://twitter.com/equitysoft?lang=en"
         aria-label="Twitter"  class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
           class="fa-brands fa-x-twitter"></i></a>
        <a href="https://www.behance.net/equitysoft"
           aria-label="Behance"   class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
         class="fa-brands fa-behance"></i></a>
        <a href="https://www.youtube.com/channel/UCpJZny8UNvuz59QPfplR0Tw"
         aria-label="Youtube"   class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
          class="fa-brands fa-youtube"></i></a>
        <a href="https://dribbble.com/equitysoft"
        aria-label="Dribbble"   class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
        class="fa-brands fa-dribbble"></i></a>
      </div>
    </div>
    <div class="container mx-auto text-center text-gray-300 border-t border-gray-300 pt-4 pb-8 md:pb-16">
      <p>&copy; 2025 Equitysoft Technologies | All Rights Reserved.</p>
    </div>
  </div>
</footer>
</div><!-- #page -->



<?php wp_footer(); ?>

</body>

</html>