<?php
$upload_dir = wp_upload_dir();
$upload_url = $upload_dir['baseurl'];
?>
 <section id="case-studies" class="py-10 md:py-20 px-4">
    <div class="container mx-auto">
      <div class="text-center mb-8 md:mb-16">
        <span class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-4 block">Success Stories</span>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 heading">
          Explore Our Portfolio of Successful Projects
        </h2>
        <p class="text-lg md:text-xl text-gray-300">
          Discover how we've helped businesses transform through web & app
          innovation
        </p>
      </div>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
  <?php
  $upload_url = wp_get_upload_dir()['baseurl']; // If needed for custom image fallback
  $portfolio_query = new WP_Query(array(
    'post_type'      => 'portfolio',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
  ));

  if ($portfolio_query->have_posts()) :
    while ($portfolio_query->have_posts()) : $portfolio_query->the_post();
      $featured_img_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
      $portfolio_excerpt = get_field('portfolio_excerpt',get_the_ID());
      $thumb_id = get_post_thumbnail_id(); 
      $image_title = get_the_title($thumb_id); // Get media title
      ?>
      <a href="<?php the_permalink(); ?>">
        <div class="group relative overflow-hidden rounded-2xl cursor-pointer h-full">
          <div class="absolute inset-0 bg-gradient-to-r from-teal-500/30 to-blue-500/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="relative bg-white/5 border border-teal-500/20 rounded-2xl overflow-hidden transform group-hover:scale-[1.02] transition-transform duration-300 flex flex-col h-full">
            <div class="aspect-video overflow-hidden">
              <img
                class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500"
                src="<?php echo esc_url($featured_img_url); ?>"
                alt="<?php echo $image_title; ?>" 
                title="<?php echo $image_title; ?>" />
            </div>
            <div class="p-6 flex flex-col flex-grow">
              <div class="flex items-center gap-2">
                <?php
                    $blogs_category = get_category_by_slug('portfolio');
                    $first_level = [];
                    $second_level = [];

                    if ($blogs_category) {
                        $post_categories = get_the_category(get_the_ID());

                        foreach ($post_categories as $cat) {
                            // First-level child (direct child of "blogs")
                            if ($cat->parent == $blogs_category->term_id) {
                                $first_level[] = $cat;
                            } else {
                                // Check if it's a second-level child
                                $parent_cat = get_category($cat->parent);
                                if ($parent_cat && $parent_cat->parent == $blogs_category->term_id) {
                                    $second_level[] = $cat;
                                }
                            }
                        }
                    }

                    // Display them
                    foreach (array_merge($first_level, $second_level) as $term) {
                        echo '<span class="px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs inline-block w-fit">'
                            . esc_html($term->name) . '</span>';
                    }
                    ?>

              </div>
              <h3 class="text-xl font-semibold text-white group-hover:text-teal-400 transition-colors mt-4">
                <?php the_title(); ?>
              </h3>
              <p class="text-gray-300 mt-4 line-clamp-2">
                <?php echo $portfolio_excerpt; ?>
              </p>
              <div class="mt-auto pt-4">
                <div class="flex items-center gap-2 text-teal-400 group-hover:translate-x-2 transition-transform">
                  <span>View</span>
                  <i class="fa-solid fa-arrow-right"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </a>
    <?php endwhile;
    wp_reset_postdata();
  else : ?>
    <p class="text-white">No portfolio items found.</p>
  <?php endif; ?>
</div>

    </div>
  </section>