<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Equitysoft
 */

get_header();
?>
	 <!-- Blog Layout -->
	<?php
	$post_id = get_the_ID();
	global $post;
	$author_id = $post->post_author;
	$author_name = get_the_author_meta('display_name', $author_id);
	$image_id = get_post_thumbnail_id($post_id);
	$image_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
	$user_profile_picture = get_field('user_profile_picture', 'user_' . $author_id);
	$blog_date = get_field('blog_publish_date', $post_id);
	$image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
	?>
    <main
      class="min-h-screen bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 py-8 custom-blog-single"
    >
      <!-- Hero Section -->
      <div class="container mx-auto px-4 mb-12">
        <div class="flex flex-col md:flex-row items-center justify-between">
          <div class="md:w-2/3">
            <span
              class="text-teal-400 text-sm font-semibold tracking-wider uppercase mb-2 block"
              >Development Guide</span
            >
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
              <?php echo get_the_title();?>
            </h1>
            <?php if(is_singular('blogs')) { ?>
            <div class="flex items-center gap-4 mb-6">
              <img
                src="<?php echo $user_profile_picture; ?>"
                alt="Author"
                class="w-12 h-12 rounded-full"
              />
              <div>
                <h3 class="text-white font-medium"><?php echo  $author_name; ?></h3>
                <p class="text-gray-400 text-sm">Published on <?php echo $blog_date; ?></p>
              </div>
            </div>
            <?php } ?>
          </div>
          <div class="md:w-1/3">
            <img
              class="w-full h-auto max-h-[400px] object-cover object-top"
              src="<?php echo $image_url;?>"
              alt="<?php echo $image_alt;?>" title="<?php echo $image_alt;?>"
            />
          </div>
        </div>
      </div>
      <!-- Main Content Area -->
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
          <!-- Left Sidebar - Table of Contents -->
          <div class="md:col-span-3">
            <div
              class="sticky top-24 bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10"
            >
              <h2 class="text-xl font-bold text-white mb-4">
                Table of Contents
              </h2>
           <nav class="space-y-3">
              <?php
              global $post;
              $headings = get_post_h2_headings($post->post_content);
              $count = 1;
              foreach ($headings as $item) :
                  $slug = $item['slug'];

                  // Remove any leading count from heading text (e.g., "2. Title" → "Title")
                  $clean_text = preg_replace('/^\d+[\.\-\)]\s*/', '', $item['text']);
              ?>
                  <a href="#<?php echo esc_attr($slug); ?>"
                    class="block text-gray-300 hover:text-teal-400 cursor-pointer">
                      <?php echo esc_html($count . '. ' . $clean_text); ?>
                  </a>
              <?php
                  $count++;
              endforeach;
              ?>
          </nav>

            </div>
          </div>
          <!-- Center - Main Content -->
          <div class="md:col-span-6">
            <article class="prose prose-invert max-w-none">
              <div
                id="introduction"
                class="bg-white/5 backdrop-blur-xl rounded-2xl p-8 border border-white/10 mb-8"
              >
                <?php the_content(); ?>
              </div>
              <!-- Additional content sections would follow similar pattern -->
            </article>
             
          </div>


          <div class="md:col-span-3">
               <?php //if(is_singular('blogs')) { ?>
              <?php echo do_shortcode('[blog_form]'); ?>

            <?php // } ?>
          </div>
        </div>
        <?php
        // Check if the current post is in the 'app-development' term of the 'portfolio_category' taxonomy
        if (has_term('app-development', 'category')) : ?>
          <div class="py-8 px-4">
            <h2 class="text-white text-3xl sm:text-4xl md:text-5xl font-bold mt-10 mb-10">Explore App</h2>

            <div class="flex flex-wrap gap-4">
              <img
                src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/googleplay-1.webp"
                alt="googleplay"
                title="googleplay"
                class="w-[214px] h-auto"
              />
              <img
                src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/05/appstore-1.webp"
                alt="appstore"
                title="appstore"
                class="w-[215px] h-auto"
              />
            </div>
          </div>
        <?php endif; ?>
      <?php if(is_singular('blogs')) { ?>
        <!-- Newsletter Section -->
        <div
          class="mt-16 bg-white/5 backdrop-blur-xl rounded-2xl p-8 border border-white/10"
        >
          <div
            class="flex flex-col md:flex-row items-center justify-between gap-8"
          >
            <div class="md:w-1/2">
              <h2 class="text-2xl font-bold text-white mb-2">
                Subscribe to Our Newsletter
              </h2>
              <p class="text-gray-300">
                Get the latest insights and updates delivered to your inbox.
              </p>
            </div>
            <div class="md:w-1/2">
              
              <div class="flex gap-4">
                <?php
              $form_html = do_shortcode('[zcwp id=1]');
              $form_html = preg_replace('/<title>.*?<\/title>/is', '', $form_html);
              echo $form_html;
              ?>

				  <?php //echo do_shortcode('[zcwp id = 1]'); ?>
<!--                 <input
                  type="email"
                  placeholder="Enter your email"
                  class="flex-1 bg-white/10 border border-white/20 rounded-xl p-3 text-white placeholder-gray-400"
                />
                <button
                  class="bg-teal-500 hover:bg-teal-600 text-white rounded-xl px-6 py-3 font-medium"
                >
                  Subscribe
                </button> -->
              </div> 
            </div>
          </div>
        </div>
      <?php } ?>
        <!-- Related Articles -->
        <div class="mt-16">
          <h2 class="text-2xl font-bold text-white mb-8">Related Articles</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Article Card 1 -->
            <?php
              $args = array(
              'post_type' => 'blogs',
              'posts_per_page' => 3,
              'paged' => $paged,
              'order' => 'DESC',
            );
            $blogs_query = new WP_Query($args);
            while ($blogs_query->have_posts()):
            $blogs_query->the_post();
            $post_id = get_the_ID();
            $title = get_the_title();
            $blogs_category = get_category_by_slug('blogs');
           // $categories = get_the_category();
            $author_id = get_the_author_meta('ID');
            //$category_name = !empty($categories) ? esc_html($categories[0]->name) : 'Uncategorized';
            $user_profile_picture = get_field('user_profile_picture', 'user_' . $author_id);
            $author_name = get_the_author_meta('display_name');
            $blog_excerpt = get_field('blog_excerpt', $post_id); 
            $blog_date = get_field('blog_publish_date', $post_id);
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
            ?>
            <div
              class="bg-white/5 backdrop-blur-xl rounded-2xl p-6 border border-white/10"
            >
              <span class="text-teal-400 text-sm font-semibold"
                ><?php echo esc_html($child_category_name); ?></span
              >
              <h3 class="text-xl font-bold text-white mt-2 mb-4">
                <a href="<?php echo get_permalink(); ?>" class="text-white hover:underline">
                  <?php echo $title; ?>
                </a>
              </h3>

              <p class="text-gray-300 text-sm mb-4">
                <?php echo $blog_excerpt; ?>
              </p>
              <div class="flex items-center gap-3">
                <img
                  src="<?php echo $user_profile_picture; ?>"
                  alt="Author"
                  class="w-8 h-8 rounded-full"
                />
                <div>
                  <p class="text-white text-sm"><?php echo $author_name;?></p>
                  <p class="text-gray-400 text-xs"><?php echo $blog_date; ?></p>
                </div>
              </div>
            </div>
			      <?php endwhile; ?>
          </div>
        </div>
      </div>
    </main>
     <script>
      function toggleFaq(button) {
        const content = button.querySelector(".max-h-0");
        const icon = button.querySelector(".fa-plus");
        const allContents = document.querySelectorAll("#faq .max-h-0");
        const allIcons = document.querySelectorAll("#faq .fa-plus");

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
<?php
get_footer();
