<?php
/**
 * Equitysoft functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Equitysoft
 */

if (!defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function equitysoft_setup()
{
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on Equitysoft, use a find and replace
	 * to change 'equitysoft' to the name of your theme in all the template files.
	 */
	load_theme_textdomain('equitysoft', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support('title-tag');

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__('Primary', 'equitysoft'),
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'equitysoft_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height' => 250,
			'width' => 250,
			'flex-width' => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'equitysoft_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function equitysoft_content_width()
{
	$GLOBALS['content_width'] = apply_filters('equitysoft_content_width', 640);
}
add_action('after_setup_theme', 'equitysoft_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function equitysoft_widgets_init()
{
	register_sidebar(
		array(
			'name' => esc_html__('Sidebar', 'equitysoft'),
			'id' => 'sidebar-1',
			'description' => esc_html__('Add widgets here.', 'equitysoft'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title">',
			'after_title' => '</h2>',
		)
	);
}
add_action('widgets_init', 'equitysoft_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function equitysoft_scripts()
{
	//wp_enqueue_style('equitysoft-style', get_stylesheet_uri(), array(), _S_VERSION);
	//wp_style_add_data('equitysoft-style', 'rtl', 'replace');

	wp_enqueue_script('equitysoft-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'equitysoft_scripts');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

function enqueue_custom_assets()
{
	// Always enqueue Custom CSS
	wp_enqueue_style(
		'custom-css',
		get_template_directory_uri() . '/css/custom.css',
		array(),
		null  // For cache busting
	);

	wp_enqueue_style(
		'swiper-bundle-css',
		get_template_directory_uri() . '/css/swiper-bundle-min.css',
		array(),
		filemtime(get_template_directory() . '/css/swiper-bundle-min.css') // For cache busting
	);
		
	wp_enqueue_script(
			'tailwind-css',
			get_template_directory_uri() . '/css/tailwind.css',
			array(),
			filemtime(get_template_directory() . '/css/tailwind.css') // For cache busting
		);

    wp_enqueue_script(
		'swiper-bundle-min',
		get_template_directory_uri() . '/js/swiper-bundle-min.js',
		array(),
		filemtime(get_template_directory() . '/js/swiper-bundle-min.js'),
	);
	
	

	// Always enqueue Swiper CSS
	// wp_enqueue_style(
	// 	'swiper-css',
	// 	get_template_directory_uri() . '/css/swiper.css',
	// 	array(),
	// 	filemtime(get_template_directory() . '/css/swiper.css') // For cache busting
	// );

	// Always enqueue Swiper JS
	// wp_enqueue_script(
	// 	'swiper-js',
	// 	get_template_directory_uri() . '/js/swiper.js',
	// 	array(),
	// 	filemtime(get_template_directory() . '/js/swiper.js'),
	// 	true // Load in footer
	// );

	// Always enqueue Custom JS
	wp_enqueue_script(
		'custom-js',
		get_template_directory_uri() . '/js/custom.js',
		array(),
		filemtime(get_template_directory() . '/js/custom.js'),
		true // Load in footer
	);
}
add_action('wp_enqueue_scripts', 'enqueue_custom_assets');


function header_includes()
{
	?>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;500;600;700;800;900&display=swap"
		rel="stylesheet" />
	<!-- <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script> -->
	<!-- <script src="https://cdn.tailwindcss.com"></script> -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/js/all.min.js" crossorigin="anonymous"
		referrerpolicy="no-referrer"></script>
	 <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" /> -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->

	<?php
}
add_action('wp_head', 'header_includes');

/**
 * Auto-discover templates for pages and custom post types (like 'services').
 */
function auto_discover_all_templates($post_templates, $theme, $post, $post_type) {
    $base_dir = get_stylesheet_directory() . '/template-parts';

    if (!is_dir($base_dir)) {
        return $post_templates;
    }

    // Recursively find all .php files under template-parts
    $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base_dir));
    foreach ($rii as $file) {
        if ($file->isDir() || $file->getExtension() !== 'php') {
            continue;
        }

        $file_path = $file->getPathname();
        $relative_path = str_replace(get_stylesheet_directory() . '/', '', $file_path);
        $template_data = get_file_data($file_path, ['Template Name' => 'Template Name']);

        if (!empty($template_data['Template Name'])) {
            $post_templates[$relative_path] = $template_data['Template Name'];
        }
    }

    return $post_templates;
}


// Apply to standard pages
add_filter('theme_page_templates', function($templates) {
    return auto_discover_all_templates($templates, null, null, 'page');
}, 10);

// Apply to custom post type 'services'
add_filter('theme_services_templates', function($templates) {
    return auto_discover_all_templates($templates, null, null, 'services');
}, 10);

add_filter('theme_services_templates', function($templates) {
    return auto_discover_all_templates($templates, null, null, 'blogs');
}, 10);

add_filter('theme_case-studies_templates', function($templates) {
    return auto_discover_all_templates($templates, null, null, 'case-studies');
}, 10);

/**
 * Load the selected template from custom folders.
 */
add_filter('template_include', function($template) {
    $template_slug = get_page_template_slug(get_queried_object_id());

    if (!empty($template_slug)) {
        $custom_template = get_stylesheet_directory() . '/' . $template_slug;
        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }

    return $template;
});

// add_action('pre_get_posts', function($query) {
//     if (is_admin() || !$query->is_main_query() || !is_category()) {
//         return;
//     }

//     $request_uri = $_SERVER['REQUEST_URI'];

//     // If the URL starts with /blogs/, show only 'blogs' post type
//     if (preg_match('#^/blogs/#', $request_uri)) {
//         $query->set('post_type', 'blogs');
//     }
//     // If the URL starts with /portfolio/, show only 'portfolio' post type
//     elseif (preg_match('#^/portfolio/#', $request_uri)) {
//         $query->set('post_type', 'portfolio');
//     }
//     // Default: category archive includes 'post' and 'blogs'
//     else {
//         $query->set('post_type', array('post', 'blogs'));
//     }

//     // Set posts per page
//     $query->set('posts_per_page', 4);
// });

add_action('pre_get_posts', function($query) {
    if (is_admin() || !$query->is_main_query() || !is_category()) {
        return;
    }

    // Get the current category object
    $category = get_queried_object();

    // Get all public post types
    $post_types = get_post_types(['public' => true], 'names');

    $matching_post_types = [];

    // Loop through all public post types
    foreach ($post_types as $post_type) {
        // Check if post type supports 'category'
        $taxonomies = get_object_taxonomies($post_type);

        if (in_array('category', $taxonomies)) {
            // Check if this post type has any posts in this category
            $args = array(
                'post_type' => $post_type,
                'post_status' => 'publish',
                'posts_per_page' => 1,
                'tax_query' => array(
                    array(
                        'taxonomy' => 'category',
                        'field' => 'term_id',
                        'terms' => $category->term_id,
                    ),
                ),
            );

            $custom_query = new WP_Query($args);

            if ($custom_query->have_posts()) {
                $matching_post_types[] = $post_type;
            }

            wp_reset_postdata();
        }
    }

    if (!empty($matching_post_types)) {
        $query->set('post_type', $matching_post_types);
    }

    // Optional: set posts per page
    $query->set('posts_per_page', 10);
});




function conditionally_include_form_files()
{
  // Check if it's the Contact Us page
  if (is_page('contact-us')) {
    require_once get_stylesheet_directory() . '/template-parts/contact-us-form.php';
  }

  if (is_page('careers')) {
    require_once get_stylesheet_directory() . '/template-parts/careerpage-form.php';
	//require_once get_stylesheet_directory() . '/template-parts/upload-resume-form.php';
  }
    require_once get_stylesheet_directory() . '/template-parts/popup-form.php';
	require_once get_stylesheet_directory() . '/template-parts/blog-form.php';


}
add_action('wp', 'conditionally_include_form_files');

// function custom_category_rewrite_rules() {
//     // Blogs CPT category URL: /blogs/category-slug
//     add_rewrite_rule(
//         '^blogs/([^/]+)/?$',
//         'index.php?category_name=$matches[1]&post_type=blogs',
//         'top'
//     );
 
//     // Portfolio CPT category URL: /portfolio/category-slug
//     add_rewrite_rule(
//         '^portfolio/([^/]+)/?$',
//         'index.php?category_name=$matches[1]&post_type=portfolio',
//         'top'
//     );
// }
// add_action('init', 'custom_category_rewrite_rules');
 
// add_filter('term_link', function($url, $term, $taxonomy) {
//     if ($taxonomy === 'category') {
//         global $post;
 
//         if (is_admin() || !$post) return $url;
 
//         $post_type = get_post_type($post);
 
//         if ($post_type === 'blogs') {
//             return str_replace('/category/', '/blogs/', $url);
//         } elseif ($post_type === 'portfolio') {
//             return str_replace('/category/', '/portfolio/', $url);
//         }
//     }
 
//     return $url;
// }, 10, 3);

function allow_svg_uploads($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'allow_svg_uploads');

function get_post_h2_headings($content) {
    $headings = [];
    preg_match_all('/<h2.*?>(.*?)<\/h2>/is', $content, $matches);

    if (!empty($matches[1])) {
        foreach ($matches[1] as $heading) {
            // Sanitize and maybe generate an anchor
            $text = wp_strip_all_tags($heading);
            $slug = sanitize_title($text);
            $headings[] = [
                'text' => $text,
                'slug' => $slug,
            ];
        }
    }
    return $headings;
}

function add_ids_to_h2_headings($content) {
    return preg_replace_callback('/<h2(.*?)>(.*?)<\/h2>/is', function ($matches) {
        $text = wp_strip_all_tags($matches[2]);
        $id = sanitize_title($text);
        return '<h2 id="' . esc_attr($id) . '"' . $matches[1] . '>' . $matches[2] . '</h2>';
    }, $content);
}
add_filter('the_content', 'add_ids_to_h2_headings');


// function add_tailwind_cdn_to_tinymce($mceInit) {
//     $tailwindCDN = 'https://cdn.tailwindcss.com';

//     // Add Tailwind CDN as the content_css
//     $mceInit['content_css'] = $tailwindCDN;

//     return $mceInit;
// }
// add_filter('tiny_mce_before_init', 'add_tailwind_cdn_to_tinymce');


function add_defer_attribute_to_scripts($tag, $handle, $src) {
    $defer_scripts = array(
        'swiper-js',
        'custom-js'
    );

    if (in_array($handle, $defer_scripts)) {
        return '<script src="' . esc_url($src) . '" defer></script>';
    }

    return $tag;
}
add_filter('script_loader_tag', 'add_defer_attribute_to_scripts', 10, 3);
add_action('wp_head', function () {
    if (is_admin()) return;

    $current_blog_id = get_current_blog_id();
    $main_blog_id = 1; // Replace with your actual main site ID
    $uk_blog_id = 2;   // Replace with your actual UK site ID

    $is_main_site = ($current_blog_id === $main_blog_id);
    $is_uk_site = ($current_blog_id === $uk_blog_id);

    $post_type = is_singular() ? get_post_type() : null;

    // === ARCHIVE PAGES ===
    if (is_post_type_archive()) {
        $cpt_slug = get_query_var('post_type');
        $archive_url = get_post_type_archive_link($cpt_slug);

        if ($is_main_site) {
            echo '<link rel="alternate" hreflang="en" href="' . esc_url($archive_url) . '" />' . "\n";
            echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($archive_url) . '" />' . "\n";

            switch_to_blog($uk_blog_id);
            $uk_archive_url = get_post_type_archive_link($cpt_slug);
            if ($uk_archive_url) {
                echo '<link rel="alternate" hreflang="en-gb" href="' . esc_url($uk_archive_url) . '" />' . "\n";
            }
            restore_current_blog();
        }

        elseif ($is_uk_site) {
            echo '<link rel="alternate" hreflang="en-gb" href="' . esc_url($archive_url) . '" />' . "\n";

            switch_to_blog($main_blog_id);
            $main_archive_url = get_post_type_archive_link($cpt_slug);
            if ($main_archive_url) {
                echo '<link rel="alternate" hreflang="en" href="' . esc_url($main_archive_url) . '" />' . "\n";
                echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($main_archive_url) . '" />' . "\n";
            }
            restore_current_blog();
        }

        return;
    }

    // === SINGULAR POSTS/PAGES ===
    if (is_singular()) {
        global $post;
        if (!$post) return;

        $slug = $post->post_name;

        if ($is_main_site) {
            echo '<link rel="alternate" hreflang="en" href="' . esc_url(get_permalink($post)) . '" />' . "\n";
            echo '<link rel="alternate" hreflang="x-default" href="' . esc_url(get_permalink($post)) . '" />' . "\n";

            switch_to_blog($uk_blog_id);
            $matching_uk_post = get_page_by_path($slug, OBJECT, $post_type);
            if ($matching_uk_post) {
                echo '<link rel="alternate" hreflang="en-gb" href="' . esc_url(get_permalink($matching_uk_post->ID)) . '" />' . "\n";
            }
            restore_current_blog();
        }

        elseif ($is_uk_site) {
            echo '<link rel="alternate" hreflang="en-gb" href="' . esc_url(get_permalink($post)) . '" />' . "\n";

            switch_to_blog($main_blog_id);
            $matching_main_post = get_page_by_path($slug, OBJECT, $post_type);
            if ($matching_main_post) {
                echo '<link rel="alternate" hreflang="en" href="' . esc_url(get_permalink($matching_main_post->ID)) . '" />' . "\n";
                echo '<link rel="alternate" hreflang="x-default" href="' . esc_url(get_permalink($matching_main_post->ID)) . '" />' . "\n";
            }
            restore_current_blog();
        }

        return;
    }

    // === HOMEPAGE ===
    if (is_front_page()) {
        if ($is_main_site) {
            echo '<link rel="alternate" hreflang="en" href="' . esc_url(home_url('/')) . '" />' . "\n";
            echo '<link rel="alternate" hreflang="x-default" href="' . esc_url(home_url('/')) . '" />' . "\n";

            switch_to_blog($uk_blog_id);
            echo '<link rel="alternate" hreflang="en-gb" href="' . esc_url(home_url('/')) . '" />' . "\n";
            restore_current_blog();
        }

        elseif ($is_uk_site) {
            echo '<link rel="alternate" hreflang="en-gb" href="' . esc_url(home_url('/')) . '" />' . "\n";

            switch_to_blog($main_blog_id);
            echo '<link rel="alternate" hreflang="en" href="' . esc_url(home_url('/')) . '" />' . "\n";
            echo '<link rel="alternate" hreflang="x-default" href="' . esc_url(home_url('/')) . '" />' . "\n";
            restore_current_blog();
        }

        return;
    }
});



// add_action('wp_head', function () {
//     if (is_admin()) return;

//     $current_blog_id = get_current_blog_id();
//     $main_blog_id = 1; // change if your main site uses a different ID
//     $uk_blog_id = 2;   // change if your UK subsite has a different ID

//     // Main site
//     if ($current_blog_id === $main_blog_id) {
//         echo '<link rel="alternate" hreflang="x-default" href="' . esc_url(get_permalink()) . '" />' . "\n";

//         // Optional: attempt to find the UK version by slug
//         switch_to_blog($uk_blog_id);
//         global $post;
//         $uk_post = get_page_by_path($post->post_name, OBJECT, get_post_type($post));
//         if ($uk_post) {
//             echo '<link rel="alternate" hreflang="en-gb" href="' . esc_url(get_permalink($uk_post->ID)) . '" />' . "\n";
//         }
//         restore_current_blog();
//     }

//     // UK site
//     elseif ($current_blog_id === $uk_blog_id) {
//         echo '<link rel="alternate" hreflang="en-gb" href="' . esc_url(get_permalink()) . '" />' . "\n";

//         // Optional: x-default back to main site version
//         switch_to_blog($main_blog_id);
//         global $post;
//         $main_post = get_page_by_path($post->post_name, OBJECT, get_post_type($post));
//         if ($main_post) {
//             echo '<link rel="alternate" hreflang="x-default" href="' . esc_url(get_permalink($main_post->ID)) . '" />' . "\n";
//         }
//         restore_current_blog();
//     }
// });
function redirect_uk_visitors() {
    if ( is_user_logged_in() ) return;
    if ( strpos($_SERVER['REQUEST_URI'], '/uk') !== false ) return;

    $ip = $_SERVER['REMOTE_ADDR'];
    $response = wp_remote_get("http://ip-api.com/json/$ip");

    if ( is_wp_error($response) ) return;

    $body = json_decode(wp_remote_retrieve_body($response));

    if ( isset($body->countryCode) && $body->countryCode === 'GB' ) {
        wp_redirect('https://equitysofttechnologies.com/uk', 302);
        exit;
    }
}
add_action('init', 'redirect_uk_visitors');

remove_filter('template_redirect', 'redirect_canonical');
