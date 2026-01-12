<?php
get_header();
?>

<!-- Blog Categories Section -->
<!-- Blog Categories Section -->
<section id="blog-categories"
  class="min-h-[calc(100vh-80px)] flex items-center justify-center py-10 md:py-20 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
  <div class="container mx-auto px-4">
    <!-- Hero Section -->
    <div class="text-center mb-16">
      <h1 class="text-4xl sm:text-5xl md:text-7xl xl:text-7xl font-bold text-white mb-6">

        <span
          class="bg-clip-text text-transparent bg-gradient-to-r from-white via-teal-300 to-blue-300 animate-gradient">
          Tech Insights &amp; Innovation Hub
        </span>
      </h1>
      <p class="sm:text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
        Discover the latest in technology, development trends, and industry
        insights from our expert team at Equitysoft Technologies.
      </p>
    </div>
    <!-- Featured Post -->
    <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-white/10 overflow-hidden">
      <?php
      $args = array(
        'post_type' => 'blogs',
        'posts_per_page' => 1,
        'meta_query' => array(
          array(
            'key' => 'is_blog_featured_',
            'value' => 'yes', // or the actual value from the checkbox
            'compare' => 'LIKE'
          )
        )
      );
      $featured_blogs = new WP_Query($args);
      if ($featured_blogs->have_posts()): ?>
        <div class="grid md:grid-cols-2 items-center">
          <div class="p-8 md:p-12">
            <span class="text-teal-400 text-sm font-semibold">FEATURED POST</span>
            <?php while ($featured_blogs->have_posts()):
              $featured_blogs->the_post();
              $title = get_the_title();
              $post_id = get_the_ID();
              $author_name = get_the_author_meta('display_name');
              $blog_excerpt = get_field('blog_excerpt', $post_id);
              $blog_date = get_field('blog_publish_date', $post_id);
              $author_id = get_the_author_meta('ID');
              $user_profile_picture = get_field('user_profile_picture', 'user_' . $author_id);
              $image_url = get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>
              <h2 class="text-2xl sm:text-3xl font-bold text-white my-4">
                <?php echo $title; ?>
              </h2>
              <p class="text-gray-300 mb-6 line-clamp-3">
                <?php echo $blog_excerpt; ?>
              </p>
              <div class="flex items-center gap-4 mb-6">
                <img src="<?php echo $user_profile_picture; ?>" alt="<?php echo $author_name; ?>"
                  title="<?php echo $author_name; ?>" class="w-10 h-10 rounded-full" />
                <div>
                  <p class="text-white font-medium"><?php echo $author_name; ?></p>
                  <p class="text-gray-400 text-sm"><?php echo $blog_date; ?></p>
                </div>
              </div>
              <a href="<?php the_permalink(); ?>">
                <button
                  class="px-6 py-3 bg-teal-500 text-white rounded-full hover:bg-teal-600 transition flex items-center gap-2">
                  Read Article
                  <i class="fa-solid fa-arrow-right"></i>
                </button>
              </a>
            </div>
            <div class="h-full">
              <img src="<?php echo $image_url; ?>" alt="Featured post" class="w-full h-full object-cover" />
            </div>
          </div>
        <?php endwhile;
      endif; ?>
    </div>
  </div>
</section>
<!-- Popular Topics Section -->
<section id="popular-topics" class="py-16 bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900">
  <div class="container mx-auto px-4">
    <div class="grid lg:grid-cols-3 gap-12">
      <!-- Left Column: Blog Posts -->
      <div class="lg:col-span-2">
        <h2 class="text-3xl font-bold text-white mb-8">Latest</h2>
        <!-- Blog Post Cards -->
        <div class="space-y-8">
          <!-- Post 1 -->
          <?php
          $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
          $args = array(
            'post_type' => 'blogs',
            'posts_per_page' => 10,
            'paged' => $paged,
            'order' => 'desc',
          );

          $blogs_query = new WP_Query($args);
          //if ($blogs_query->have_posts()) :
          while ($blogs_query->have_posts()):
            $blogs_query->the_post();
            // Get the first category
            $post_id = get_the_ID();
            // $categories = get_the_category();
            // $category_name = !empty($categories) ? esc_html($categories[0]->name) : 'Uncategorized';
            $blogs_category = get_category_by_slug('blogs');
            $child_category_name = 'No child category';

            if ($blogs_category) {
              // Get all categories assigned to the current post
              $post_categories = get_the_category(get_the_ID());

              // Loop through them to find first-level children of "blogs"
              foreach ($post_categories as $cat) {
                if ($cat->parent == $blogs_category->term_id) {
                  $child_category_name = esc_html($cat->name);
                  break; // Remove this if you want all matching categories
                }
              }
            }

            // Get author info
            $author_id = get_the_author_meta('ID');
            $author_name = get_the_author_meta('display_name');
            $author_avatar = get_avatar_url($author_id, array('size' => 96));
            $title = get_the_title();
            $blog_date = get_field('blog_publish_date', $post_id);
            $user_profile_picture = get_field('user_profile_picture', 'user_' . $author_id);
            $blog_excerpt = get_field('blog_excerpt', $post_id);
            $image_id = get_post_thumbnail_id($post_id);
            $image_url = wp_get_attachment_image_url($image_id, 'large');
            //  $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true); // Get the image alt text
            $thumb_id = get_post_thumbnail_id();
            $image_title = get_the_title($thumb_id); // Get media title
            ?>
            <a href="<?php echo get_permalink(); ?>"
              class="bg-white/5 backdrop-blur-xl group rounded-xl border border-white/10 hover:border-teal-600 transition-all duration-300 flex flex-col md:flex-row overflow-hidden">
              <div class="flex flex-col md:flex-row overflow-hidden">
                <div class="md:w-2/5 overflow-hidden">
                  <img src="<?php echo $image_url; ?>" alt="<?php echo $image_title; ?>"
                    title="<?php echo $image_title; ?>"
                    class="w-full h-full object-cover group-hover:scale-[1.2] transition-all duration-300" />
                </div>
                <div class="md:w-3/5 p-6">
                  <span
                    class="text-sm font-semibold text-teal-400 uppercase tracking-wider"><?php echo esc_html($child_category_name); ?></span>
                  <h3 class="text-xl font-bold text-white mt-2 mb-3">
                    <?php echo $title; ?>
                  </h3>
                  <p class="text-gray-300 mb-4 line-clamp-2">
                    <?php echo wp_trim_words($blog_excerpt, 20) . '...'; ?>
                  </p>
                  <div class="flex items-center gap-3">
                    <img src="<?php echo $user_profile_picture; ?>" alt="Author" class="w-8 h-8 rounded-full" />
                    <div class="text-sm text-gray-300">
                      <span class="font-medium text-white"><?php echo esc_html($author_name); ?></span>
                      <span class="mx-2">•</span>
                      <span><?php echo $blog_date; ?></span>
                    </div>
                  </div>
                </div>

              </div>
            </a>
            <?php
          endwhile;
          // Pagination
          $total_pages = $blogs_query->max_num_pages;
          if ($total_pages > 1) {
            $current_page = max(1, get_query_var('paged'));
            $pagination_links = paginate_links(array(
              'base' => get_pagenum_link(1) . '%_%',
              'format' => 'page/%#%/',
              'current' => $current_page,
              'total' => $total_pages,
              'type' => 'array',
              'prev_text' => '<i class="fa-solid fa-arrow-left"></i>',
              'next_text' => '<i class="fa-solid fa-arrow-right"></i>',
            ));

            if (!empty($pagination_links)) {
              echo '<div class="flex items-center justify-center space-x-2 mt-12 flex-wrap">';
              foreach ($pagination_links as $link) {
                // Add Tailwind styling to each pagination link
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
          } ?>

        </div>
      </div>
      <!-- Right Column: Categories -->
      <div class="lg:col-span-1">
        <div class="sticky top-24">
          <h3 class="text-xl font-bold text-white mb-6">Categories</h3>
          <div class="flex flex-wrap gap-3">
            <?php
            $blog_posts = get_posts(array(
              'post_type' => 'blogs',
              'posts_per_page' => -1,
              'post_status' => 'publish',
            ));

            $used_child_terms = array();

            if (!empty($blog_posts)) {
              foreach ($blog_posts as $post) {
                $terms = get_the_terms($post->ID, 'category'); // default taxonomy
            
                if (!empty($terms) && !is_wp_error($terms)) {
                  foreach ($terms as $term) {
                    // Include only child categories (parent != 0) and exclude 'uncategorized'
                    if ($term->slug !== 'uncategorized' && $term->parent !== 0) {
                      $used_child_terms[$term->term_id] = $term;
                    }
                  }
                }
              }

              if (!empty($used_child_terms)) {
                foreach ($used_child_terms as $term) { ?>
                  <a href="<?php echo esc_url(get_term_link($term)); ?>">
                    <button
                      class="px-4 py-2 bg-white/5 backdrop-blur-xl border border-white/10 rounded-full text-sm text-white hover:bg-white/10 transition-all">
                      <?php echo esc_html($term->name); ?>
                    </button>
                  </a>
                <?php }
              } else {
                echo '<p>No child categories used in Blogs (excluding Uncategorized).</p>';
              }
            } else {
              echo '<p>No blogs found.</p>';
            }
            ?>
          </div>
          <!-- CTA Card -->
          <div class="mt-8 bg-white/5 backdrop-blur-xl rounded-xl border border-white/10 p-6">
            <div class="flex items-start justify-between mb-6">
              <h4 class="text-xl font-bold leading-tight text-white">
                Exploring How
                <span class="font-extrabold text-teal-400">Custom Solutions</span>
                Boost Your Business?
              </h4>
              <i class="fa-solid fa-arrow-trend-up text-2xl text-teal-400"></i>
            </div>
            <div class="space-y-3">
              <a href="<?php echo get_site_url(); ?>/contact-us/">
                <button
                  class="w-full py-3 px-6 bg-teal-500 text-white rounded-lg font-semibold hover:bg-teal-600 transition-all duration-300">
                  Schedule Free Consultation
                </button>
              </a>
              <a href="<?php echo get_site_url(); ?>/fitness-app-development/">
                <button
                  class="w-full py-3 px-6 border border-white/20 text-white rounded-lg font-semibold hover:bg-white/10 transition-all duration-300 mt-5">
                  Discover Tailored Digital Services
                </button>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php
get_footer();