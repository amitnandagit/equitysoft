<?php
get_header();
?>

<!-- Hero Section -->
    <section
      id="portfolio-hero"
      class="relative min-h-[500px] flex items-center justify-center px-4 pt-20"
    >
      <div class="absolute inset-0">
        <div
          class="absolute inset-0 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 opacity-90"
        ></div>
        <div
          class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,255,255,0.1)_0%,transparent_100%)] animate-pulse"
        ></div>
      </div>
      <div class="container mx-auto relative z-10">
        <div class="flex flex-col items-center text-center mb-12">
          <div
            class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 backdrop-blur-xl mb-6"
          >
            <span class="text-xs sm:text-base text-teal-400">Our Works</span>
            <span class="w-1 h-1 rounded-full bg-white/20"></span>
            <span class="text-xs sm:text-base text-blue-400">Case Studies</span>
            <span class="w-1 h-1 rounded-full bg-white/20"></span>
            <span class="text-xs sm:text-base text-purple-400">Portfolio</span>
          </div>
          <h1
            class="text-4xl sm:text-5xl md:text-7xl xl:text-7xl font-bold text-white mb-6 leading-tight"
          >
            Our
            <span
              class="bg-clip-text text-transparent bg-gradient-to-r from-teal-400 via-blue-400 to-purple-400"
            >
              Portfolio
            </span>
          </h1>
          <p class="sm:text-xl text-gray-300 max-w-3xl mb-12">
            At Equitysoft Technologies, we transform businesses through
            innovative, technology-driven solutions. Our portfolio showcases
            impactful results for startups and established enterprises alike.
          </p>
          <div class="grid grid-cols-2 md:grid-cols-4 gap-6 w-full max-w-4xl">
            <div
              class="bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10"
            >
              <div class="text-3xl font-bold text-teal-400 mb-2">680+</div>
              <p class="text-gray-300">Projects Delivered</p>
            </div>
            <div
              class="bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10"
            >
              <div class="text-3xl font-bold text-blue-400 mb-2">98%</div>
              <p class="text-gray-300">Client Satisfaction</p>
            </div>
            <div
              class="bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10"
            >
              <div class="text-3xl font-bold text-purple-400 mb-2">50+</div>
              <p class="text-gray-300">Expert Team</p>
            </div>
            <div
              class="bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10"
            >
              <div class="text-3xl font-bold text-pink-400 mb-2">15+</div>
              <p class="text-gray-300">Industry Awards</p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section id="portfolio" class="py-20 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
  <div class="container mx-auto px-4">
    <div class="flex flex-col lg:flex-row gap-8 mb-12">
      <!-- Sidebar (unchanged) -->
      <div class="lg:w-1/4">
        <div class="sticky top-24">
          <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Our Portfolio</h2>
          <p class="text-gray-400 mb-8">Discover our comprehensive collection of successful projects</p>
          <div class="space-y-4 mb-4">
            <div class="bg-white/5 p-4 rounded-xl">
              <h3 class="text-white mb-4 font-medium">Services</h3>
              <div class="flex flex-wrap gap-2">
               <div class="flex flex-wrap gap-2">
                    <?php
                    $portfolio_posts = get_posts(array(
                        'post_type'      => 'portfolio',
                        'posts_per_page' => -1,
                        'post_status'    => 'publish',
                    ));

                    $used_term_ids = array();

                    if (!empty($portfolio_posts)) {
                        foreach ($portfolio_posts as $post) {
                            $terms = get_the_terms($post->ID, 'category'); // Replace 'category' if using a custom taxonomy

                            if (!empty($terms) && !is_wp_error($terms)) {
                                foreach ($terms as $term) {
                                    if (
                                        $term->slug !== 'uncategorized' &&
                                        $term->parent !== 0 // It's a child
                                    ) {
                                        // Get parent term
                                        $parent_term = get_term($term->parent, 'category');

                                        // Check if parent is a top-level category
                                        if ($parent_term && $parent_term->parent === 0) {
                                            $used_term_ids[$term->term_id] = $term;
                                        }
                                    }
                                }
                            }
                        }

                        if (!empty($used_term_ids)) {
                            foreach ($used_term_ids as $term) { ?>
                                <a href="<?php echo esc_url(get_term_link($term)); ?>">
                                    <button class="px-4 py-2 bg-teal-400/20  text-white rounded-full text-sm">
                                        <?php echo esc_html($term->name); ?>
                                    </button>
                                </a>
                            <?php }
                        } else {
                            echo '<p>No first-level child categories found.</p>';
                        }
                    } else {
                        echo '<p>No portfolio posts found.</p>';
                    }
                    ?>
                    </div>
              </div>
            </div>
          </div>
          <div class="space-y-4">
            <div class="bg-white/5 p-4 rounded-xl">
              <h3 class="text-white mb-4 font-medium">Industries</h3>
              <div class="flex flex-wrap gap-2">
                   <div class="flex flex-wrap gap-2">
                    <?php
                    $portfolio_posts = get_posts(array(
                        'post_type' => 'portfolio',
                        'posts_per_page' => -1,
                        'post_status' => 'publish',
                    ));

                    $second_level_terms = array();

                    if (!empty($portfolio_posts)) {
                        foreach ($portfolio_posts as $post) {
                            $terms = get_the_terms($post->ID, 'category'); // Replace 'category' with your taxonomy if custom

                            if (!empty($terms) && !is_wp_error($terms)) {
                                foreach ($terms as $term) {
                                    if (
                                        $term->slug !== 'uncategorized' &&
                                        $term->parent !== 0 // It has a parent
                                    ) {
                                        // Get the parent term
                                        $parent_term = get_term($term->parent, 'category');

                                        // Check if parent also has a parent (i.e., grandchild category)
                                        if ($parent_term && $parent_term->parent !== 0) {
                                            $second_level_terms[$term->term_id] = $term;
                                        }
                                    }
                                }
                            }
                        }

                        if (!empty($second_level_terms)) {
                            foreach ($second_level_terms as $term) { ?>
                                <a href="<?php echo esc_url(get_term_link($term)); ?>">
                                    <button class="px-4 py-2 bg-teal-400/20 text-white rounded-full text-sm">
                                        <?php echo esc_html($term->name); ?>
                                    </button>
                                </a>
                            <?php }
                        } else {
                            echo '<p>No second-level categories assigned to Portfolio.</p>';
                        }
                    } else {
                        echo '<p>No portfolio posts found.</p>';
                    }
                    ?>
                    </div>
              </div>
            </div>
          </div>
        </div>
      </div>

     <!-- Main content: Portfolio + Case Studies -->
<div class="lg:w-3/4">
  <div class="grid grid-cols-1 md:grid-cols-2 sm:gap-6 gap-y-6">
    <?php
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

    // Portfolio Query - DESC order
    $portfolio_query = new WP_Query([
      'post_type'      => 'portfolio',
      'posts_per_page' => 10,
      'paged'          => $paged,
      'order'          => 'DESC',
      'orderby'        => 'date',
    ]);

    // Case Studies Query - show only 3 per page (no repeats)
    $case_study_query = new WP_Query([
      'post_type'      => 'case-studies',
      'posts_per_page' => 3,
      'paged'          => $paged,
      'order'          => 'DESC',
      'orderby'        => 'date',
    ]);

    $portfolios = [];
    $case_studies = [];

    if ($portfolio_query->have_posts()) {
      while ($portfolio_query->have_posts()) {
        $portfolio_query->the_post();
        $portfolios[] = get_post();
      }
      wp_reset_postdata();
    }

    if ($case_study_query->have_posts()) {
      while ($case_study_query->have_posts()) {
        $case_study_query->the_post();
        $case_studies[] = get_post();
      }
      wp_reset_postdata();
    }

    $p = $c = 0;

    // Loop through portfolios
    while ($p < count($portfolios)) {
      // Show up to two portfolios in one row
      for ($i = 0; $i < 2 && $p < count($portfolios); $i++, $p++) {
        $post = $portfolios[$p];
        $post_id = $post->ID;
        $title = get_the_title($post_id);
        $portfolio_excerpt = get_field('portfolio_excerpt', $post_id);
        $image_id = get_post_thumbnail_id($post_id);
        $image_url = wp_get_attachment_image_url($image_id, 'large');
        $categories = get_the_category($post_id);
        $last_level_category = null;
        if (!empty($categories)) {
          foreach ($categories as $cat) {
            $children = get_categories(['parent' => $cat->term_id, 'hide_empty' => false]);
            if (empty($children)) {
              $last_level_category = $cat;
              break;
            }
          }
        }
        $category_name = $last_level_category ? esc_html($last_level_category->name) : (!empty($categories) ? esc_html($categories[0]->name) : 'Uncategorized');
        $image_title = get_the_title($image_id);
        ?>
        <a href="<?php echo get_permalink($post_id); ?>" class="block">
          <div class="bg-white/5 rounded-2xl overflow-hidden group hover:bg-white/10 transition-all duration-300 h-full">
            <div class="relative h-[300px] overflow-hidden">
              <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_title); ?>" title="<?php echo esc_attr($image_title); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
              <div class="absolute top-4 left-4">
                <span class="px-3 py-1 bg-teal-500/30 backdrop-blur-xl text-white rounded-full text-sm"><?php echo $category_name; ?></span>
              </div>
            </div>
            <div class="p-6 flex flex-col justify-between gap-4">
              <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold text-white line-clamp-2"><?php echo $title; ?></h3>
                <span class="text-teal-500"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
              </div>
              <p class="text-gray-400 mb-4 line-clamp-3"><?php echo $portfolio_excerpt; ?></p>
            </div>
          </div>
        </a>
        <?php
      }

      // After every two portfolios, insert one case study (if available)
      if ($c < count($case_studies)) {
        $post = $case_studies[$c];
        $c++;
        $cs_background_image = get_field('cs_background_image', $post->ID);
        $title = get_the_title($post->ID);
        $terms = get_the_terms($post->ID, 'category');
        ?>
        <div class="h-[450px] relative rounded-2xl overflow-hidden col-span-2">
          <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-transparent z-10"></div>
          <?php if ($cs_background_image) : ?>
            <img src="<?php echo esc_url($cs_background_image); ?>" alt="<?php echo esc_attr($title); ?>" class="w-full h-full object-cover" />
          <?php endif; ?>
          <div class="absolute left-0 top-0 w-full h-full flex items-center z-20">
            <div class="container mx-auto px-4">
              <div class="max-w-2xl">
                <?php
                if (!empty($terms) && !is_wp_error($terms)) {
                  foreach ($terms as $term) {
                    if ($term->parent != 0) { ?>
                      <span class="px-4 py-2 bg-teal-500 text-white rounded-full text-sm mb-6 inline-block"><?php echo esc_html($term->name); ?></span>
                    <?php }
                  }
                }
                ?>
                <h3 class="text-2xl sm:text-4xl font-bold text-white mb-6"><?php echo $title; ?></h3>
                <p class="sm:text-xl text-gray-200 mb-8 line-clamp-2">
                  <?php echo get_the_content(null, false, $post); ?>
                </p>
                <div class="flex gap-4">
                  <a href="<?php echo esc_url(get_permalink($post->ID)); ?>" target="_blank">
                    <button class="px-8 py-3 bg-white hover:bg-white/80 text-slate-900 rounded-lg transition-all duration-300">
                      View Case Study
                    </button>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php
      }
    }
    wp_reset_postdata();
    ?>
  </div>

  <!-- Pagination -->
  <?php
  $total_pages = max($portfolio_query->max_num_pages, $case_study_query->max_num_pages);
  if ($total_pages > 1) {
    $current_page = max(1, get_query_var('paged'));
    $pagination_links = paginate_links(array(
      'base'      => get_pagenum_link(1) . '%_%',
      'format'    => 'page/%#%/',
      'current'   => $current_page,
      'total'     => $total_pages,
      'type'      => 'array',
      'prev_text' => '<i class="fa-solid fa-arrow-left"></i>',
      'next_text' => '<i class="fa-solid fa-arrow-right"></i>',
    ));
    if (!empty($pagination_links)) {
      echo '<div class="flex items-center justify-center space-x-2 mt-12 flex-wrap">';
      foreach ($pagination_links as $link) {
        if (strpos($link, 'current') !== false) {
          echo '<span class="w-10 h-10 bg-teal-500 text-white rounded-lg flex items-center justify-center text-sm">' . wp_strip_all_tags($link) . '</span>';
        } elseif (strpos($link, 'dots') !== false) {
          echo '<span class="text-white px-2">...</span>';
        } else {
          echo str_replace('<a', '<a class="w-10 h-10 bg-white/5 backdrop-blur-xl border border-white/10 text-white rounded-lg hover:bg-white/10 transition-all flex items-center justify-center text-sm"', $link);
        }
      }
      echo '</div>';
    }
  }
  ?>
</div>

    </div>
  </div>
</section>

    <!-- Partner with Us Section -->
    <section
      id="partner-with-us"
      class="py-20 bg-gradient-to-br from-slate-800 to-slate-900"
    >
      <div class="container mx-auto px-4">
        <div
          class="bg-gradient-to-r from-teal-900 to-blue-900 rounded-3xl p-12 relative overflow-hidden"
        >
          <!-- Background Pattern -->
          <div class="absolute inset-0 opacity-10"></div>
          <div
            class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12"
          >
            <div class="lg:w-1/2">
              <span
                class="px-4 py-2 bg-white/10 text-white rounded-full text-sm mb-6 inline-block"
                >Partner With Us</span
              >
              <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                Let's Build Something Amazing Together
              </h2>
              <p class="text-xl text-gray-200 mb-8">
                Ready to transform your digital vision into reality? Our team of
                experts is here to help you create innovative solutions that
                drive real business results.
              </p>
              <div class="flex flex-wrap gap-6 mb-8">
                <div class="flex items-center gap-3">
                  <div
                    class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center"
                  >
                    <i class="fa-solid fa-code text-2xl text-teal-400"></i>
                  </div>
                  <span class="text-white">Expert Development</span>
                </div>
                <div class="flex items-center gap-3">
                  <div
                    class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center"
                  >
                    <i class="fa-solid fa-rocket text-2xl text-teal-400"></i>
                  </div>
                  <span class="text-white">Fast Delivery</span>
                </div>
                <div class="flex items-center gap-3">
                  <div
                    class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center"
                  >
                    <i class="fa-solid fa-headset text-2xl text-teal-400"></i>
                  </div>
                  <span class="text-white">24/7 Support</span>
                </div>
              </div>
              <div class="flex flex-wrap gap-4">
                <a href="<?php echo get_site_url(); ?>/contact-us/">
                  <button
                    class="px-8 py-4 bg-white text-slate-900 rounded-lg hover:bg-teal-50 transition-all duration-300 font-medium"
                  >
                    Schedule Consultation
                  </button>
                </a>
              </div>
            </div>
            <div class="lg:w-1/2 flex justify-center">
              <div class="relative">
                <img
                  class="w-full max-w-[500px] rounded-lg"
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/partner-with-us.webp"
                  alt="3D illustration of business team collaboration, modern tech style, gradient colors, semi-transparent geometric shapes"
                />
                <div
                  class="absolute -bottom-6 -right-6 bg-teal-500 text-white p-6 rounded-2xl"
                >
                  <div class="text-3xl font-bold mb-1">150+</div>
                  <div class="text-sm">Successful Projects</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
<?php
get_footer();