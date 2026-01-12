<?php
/**
 * Template Name: Contact Us
 */
get_header();
?>
<main class="bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
  <!-- Hero Section -->
  <section id="contact-hero" class="py-20">
    <div class="container mx-auto px-4 text-center">
      <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
        Contact Us
      </h1>
      <p class="text-xl text-gray-300 max-w-4xl mx-auto">
        At Equitysoft Technologies, we provide outstanding design and
        development services for both mobile and web, catering to businesses
        of all types. our focus remains on quality and innovation.
      </p>
    </div>
  </section>
  <!-- Contact Form & Info Section -->
  <section id="contact-main" class="py-16 -mt-10">
    <div class="container mx-auto px-4">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Contact Info Panel -->
        <div class="lg:col-span-1 h-full">
          <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-white/10 p-4 md:p-8 sticky top-8 h-full">
            <h3 class="text-2xl font-bold text-white mb-6">Get in Touch</h3>
            <!-- Contact Details -->
            <!-- <div class="space-y-6">
              <div class="flex items-start gap-4">
                <span class="w-10 h-10 p-4 rounded-full bg-teal-500/20 flex items-center justify-center text-teal-400">
                  <i class="fa-solid fa-location-dot"></i>
                </span>
                <div>
                  <h4 class="font-semibold text-gray-300">Visit Us</h4>
                  <p class="text-gray-400 mt-1">
                    C-405 Ganesh Glory 11, SG Highway,Jagatpur Road,
                    Ahmedabad, GJ India 382470
                  </p>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <span class="w-10 h-10 p-4 rounded-full bg-teal-500/20 flex items-center justify-center text-teal-400">
                  <i class="fa-solid fa-envelope"></i>
                </span>
                <div>
                  <h4 class="font-semibold text-gray-300">Email Us</h4>
                  <a href="mailto:hr@equitysoft.in" class="text-teal-400 mt-1">hr@equitysoft.in</a>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <span class="w-10 h-10 p-4 rounded-full bg-teal-500/20 flex items-center justify-center text-teal-400">
                  <i class="fa-solid fa-phone"></i>
                </span>
                <div>
                  <h4 class="font-semibold text-gray-300">Call Us</h4>
                  <a href="tel:+917984336071" class="text-teal-400 mt-1">+91 7984 336071</a>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <span class="w-10 h-10 p-4 rounded-full bg-teal-500/20 flex items-center justify-center text-teal-400">
                  <i class="fa-solid fa-clock"></i>
                </span>
                <div>
                  <h4 class="font-semibold text-gray-300">Working Hours</h4>
                  <p class="text-gray-400 mt-1">Mon–Fri: 9 AM – 6 PM IST</p>
                </div>
              </div>
            </div> -->

            <!-- Contact Details -->
            <div class="space-y-6">
              <div class="flex items-start gap-4">
                <span class="w-10 h-10 p-4 rounded-full bg-teal-500/20 flex items-center justify-center text-teal-400">
                  <i class="fa-solid fa-location-dot"></i>
                </span>
                <div>
                  <h4 class="font-semibold text-gray-300 text-lg">Visit Us</h4>
                  <p class="text-gray-400 mt-1">
                    C-405 Ganesh Glory 11, SG Highway, Jagatpur Road,
                    Ahmedabad, GJ India 382470
                  </p>
                </div>
              </div>
              <!-- <div class="flex items-start gap-4">
                <span class="w-10 h-10 p-4 rounded-full bg-teal-500/20 flex items-center justify-center text-teal-400">
                  <i class="fa-solid fa-envelope"></i>
                </span>
                <div>
                  <h4 class="font-semibold text-gray-300">Email Us</h4>
                  <a href="mailto:hr@equitysoft.in" class="text-teal-400 mt-1">hr@equitysoft.in</a>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <span class="w-10 h-10 p-4 rounded-full bg-teal-500/20 flex items-center justify-center text-teal-400">
                  <i class="fa-solid fa-phone"></i>
                </span>
                <div>
                  <h4 class="font-semibold text-gray-300">Call Us</h4>
                  <a href="tel:+917984336071" class="text-teal-400 mt-1">+91 7984 336071</a>
                </div>
              </div> -->
              <!-- Sales Inquiry -->
              <div class="flex items-start gap-4">
                <span class="w-10 h-10 p-4 rounded-full bg-teal-500/20 flex items-center justify-center text-teal-400">
                  <i class="fa-solid fa-briefcase"></i>
                </span>
                <div>
                  <h4 class="text-lg font-semibold text-gray-300">Sales Inquiry</h4>
                  <ul>
                    <li class="flex items-center gap-2"> <i class="fa-solid fa-envelope text-teal-400"></i> <a
                        href="mailto:business@equitysoft.in" class="text-teal-400 mt-1">business@equitysoft.in</a>
                    </li>
                    <li class="flex items-center gap-2"> <i class="fa-solid fa-phone text-teal-400"></i> <a
                        href="tel:+919227092288" class="text-teal-400 mt-1 block">+91 92270 92288</a></li>
                  </ul>
                </div>
              </div>
              <!-- HR Inquiry -->
              <div class="flex items-start gap-4">
                <span class="w-10 h-10 p-4 rounded-full bg-teal-500/20 flex items-center justify-center text-teal-400">
                  <i class="fa-solid fa-user-tie"></i>
                </span>
                <div>
                  <h4 class="text-lg font-semibold text-gray-300">HR Inquiry</h4>
                  <ul>
                    <li class="flex items-center gap-2"> <i class="fa-solid fa-envelope text-teal-400"></i> <a
                        href="mailto:hr@equitysoft.in" class="text-teal-400 mt-1">hr@equitysoft.in</a></li>
                    <li class="flex items-center gap-2"> <i class="fa-solid fa-phone text-teal-400"></i> <a
                        href="tel:+917984336071" class="text-teal-400 mt-1 block">+91 7984 336071</a></li>
                  </ul>
                </div>
              </div>
            </div>
            <!-- Social Links -->
            <div class="mt-8 pt-8 border-t border-white/10">
              <h4 class="font-semibold text-gray-300 mb-4">Follow Us</h4>
              <div class="flex flex-wrap gap-3">
                <a href="https://in.linkedin.com/company/equitysoft"
                  aria-label="Linkedin"  class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
                    class="fa-brands fa-linkedin-in"></i></a>
                <a href="https://www.instagram.com/equitysoft/?hl=en"
                 aria-label="Instagram"  class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
                    class="fa-brands fa-instagram"></i></a>
                <a href="https://www.facebook.com/equitysoft.in/"
                 aria-label="Facebook"  class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
                    class="fa-brands fa-facebook-f"></i></a>
                <a href="https://twitter.com/equitysoft?lang=en"
                 aria-label="Twitter"  class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
                    class="fa-brands fa-x-twitter"></i></a>
                <a href="https://www.behance.net/equitysoft"
                 aria-label="Behance"  class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
                    class="fa-brands fa-behance"></i></a>
                <a href="https://www.youtube.com/channel/UCpJZny8UNvuz59QPfplR0Tw"
                 aria-label="Youtube"  class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
                    class="fa-brands fa-youtube"></i></a>
                <a href="https://dribbble.com/equitysoft"
                  aria-label="Dribbble" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-gradient-to-r hover:from-teal-500 hover:to-blue-500 transition cursor-pointer"><i
                    class="fa-brands fa-dribbble"></i></a>
              </div>
            </div>
          </div>
        </div>
        <!-- Contact Form -->
        <div class="lg:col-span-2">
          <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-white/10 p-4 md:p-8">
            <h3 class="text-2xl font-bold text-white mb-6">
              Send Us a Message
            </h3>
            <?php echo do_shortcode('[contact_us_form]'); ?>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Industry Leaders Section -->
  <?php get_template_part('template-parts/industry-leaders/industry-leaders-part'); ?>
  <!-- Our Global Offices Section -->
  <section id="faq-section" class="py-16 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
    <div class="container mx-auto px-4">
      <h2 class="text-3xl font-bold text-white text-center mb-4">
        Our Global Offices
      </h2>
      <p class="text-gray-300 text-center mb-12 max-w-2xl mx-auto">
        Connect with us at our strategic locations across the globe
      </p>
      <div class="flex flex-col sm:flex-row gap-8">
        <!-- Map Container -->
        <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl overflow-hidden h-[500px] sm:flex-1">
          <div class="relative w-full h-full">
            <div class="absolute inset-0">
              <div class="p-6 bg-white/5 backdrop-blur-xl border-b border-white/10">
                <div class="flex items-center gap-3 mb-4">
                  <i class="fa-solid fa-location-dot text-teal-400 text-xl"></i>
                  <h3 class="font-semibold text-white">
                    Equitysoft Technologies
                  </h3>
                </div>
                <div class="flex items-center gap-2 mb-3">
                  <div class="flex items-center text-yellow-400">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star-half-stroke"></i>
                  </div>
                  <span class="text-gray-300">4.8 (76 reviews)</span>
                </div>
                <span class="inline-flex items-center text-teal-400 hover:text-teal-300 cursor-pointer">
                  <i class="fa-solid fa-directions mr-2"></i>
                  Get Directions
                </span>
              </div>
              <!-- Placeholder for actual Google Map -->
              <div class="w-full h-[380px] bg-white/5 flex items-center justify-center relative">
                <!-- <i class="fa-solid fa-map text-6xl text-teal-400/50"></i> -->
                <iframe
                  src="https://www.google.com/maps/embed?pb=!1m23!1m12!1m3!1d117425.204215343!2d72.45844139803714!3d23.11401580631508!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m8!3e6!4m0!4m5!1s0x395e83174e8dff25%3A0x9986b25f59688893!2sC-%20304-405%2C%20Ganesh%20Glory%2011%20Sarkhej%20-%20Gandhinagar%20Highway%2C%20Road%2C%20Jagatpur%2C%20Ahmedabad%2C%20Gujarat%20382470!3m2!1d23.1140372!2d72.540843!5e0!3m2!1sen!2sin!4v1747654566136!5m2!1sen!2sin"
                  width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"></iframe>
              </div>
            </div>
          </div>
        </div>
        <!-- Office Locations -->
        <div class="flex flex-col flex-1 gap-8">
          <!-- India Office -->
          <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-4 flex-1">
            <div class="flex items-center gap-4 mb-4">
                 <img 
                  src="https://equitysofttechnologies.com/wp-content/uploads/2025/10/india-flag.png" 
                  alt="India Flag" 
                  class="w-12 h-12 object-cover"
                />
              <div>
                <h3 class="text-2xl font-bold text-white">India</h3>
                <div class="flex items-center gap-2 text-gray-300">
                  <!-- <i class="fa-solid fa-clock text-sm"></i> -->
                  <!-- <span class="text-sm">IST (UTC+5:30)</span> -->
                </div>
              </div>
            </div>
            <div class="space-y-4">
              <p class="text-gray-300 leading-relaxed">
                C- 304-405, Ganesh Glory 11 Sarkhej - Gandhinagar Highway,
                Road, Jagatpur, Ahmedabad, Gujarat 382470
              </p>
              <div class="flex items-center gap-4">
                <span class="inline-flex items-center text-teal-400 hover:text-teal-300 cursor-pointer">
                  <i class="fa-solid fa-phone mr-2"></i>
                  <a href="tel:+919227092288">+91 92270 92288</a>
                </span>
              </div>
            </div>
          </div>
          <!-- Germany Office -->
          <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-4 flex-1">
            <div class="flex items-center gap-4 mb-4">
              <img 
                  src="https://equitysofttechnologies.com/wp-content/uploads/2025/10/germany.png" 
                  alt="Germany Flag" 
                  class="w-12 h-12 object-cover"
                />
              <div>
                <h3 class="text-2xl font-bold text-white">
                  Germany
                </h3>
                <div class="flex items-center gap-2 text-gray-300">
                  <!-- <i class="fa-solid fa-clock text-sm"></i> -->
                  <!-- <span class="text-sm">CET (UTC+1)</span> -->
                </div>
              </div>
            </div>
            <div>
              <p class="text-gray-300 leading-relaxed">
                Bahnhofstrasse 17, 61250 Usingen, Hesse, Germany
              </p>
              <div class="flex items-center gap-4">
                <span class="inline-flex items-center text-teal-400 hover:text-teal-300 cursor-pointer">
                  <!-- <i class="fa-solid fa-phone mr-2"></i>
                      <a href="tel:++4915166029809">+49 151 660 29809</a> -->
                </span>
              </div>
            </div>
            
          </div>

            <!-- France Office -->
          <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-4 flex-1">
            <div class="flex items-center gap-4 mb-4">
              <img 
                  src="https://equitysofttechnologies.com/wp-content/uploads/2025/10/france.png" 
                  alt="France Flag" 
                  class="w-12 h-12 object-cover"
                />
              <div>
                <h3 class="text-2xl font-bold text-white">
                  France
                </h3>
                <div class="flex items-center gap-2 text-gray-300">
                  <!-- <i class="fa-solid fa-clock text-sm"></i> -->
                  <!-- <span class="text-sm">CET (UTC+1)</span> -->
                </div>
              </div>
            </div>
            <div>
              <p class="text-gray-300 leading-relaxed">
                16 Le Cosquer, Gouesnach, France
              </p>
              <div class="flex items-center gap-4">
                <span class="inline-flex items-center text-teal-400 hover:text-teal-300 cursor-pointer">
                  <!-- <i class="fa-solid fa-phone mr-2"></i>
                      <a href="tel:++4915166029809">+49 151 660 29809</a> -->
                </span>
              </div>
            </div>
            
          </div>

          
        </div>
      </div>
    </div>
  </section>
</main>
<?php
get_footer();