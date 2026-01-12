<?php
$blog_colors = [
    [ // 1st card colors
        'from' => 'from-teal-500/10',
        'to' => 'to-blue-500/10',
        'hover_from' => 'hover:from-teal-500/20',
        'hover_to' => 'hover:to-blue-500/20',
        'border' => 'border-teal-500/20',
        'text' => 'text-teal-300',
        'icon' => 'text-teal-400',
        'hover_text' => 'group-hover:text-teal-400',
        'hover_translate' => 'text-teal-400',
        'badge' => 'bg-teal-500/20 border border-teal-500/20'
    ],
    [ // 2nd card colors
        'from' => 'from-purple-500/10',
        'to' => 'to-pink-500/10',
        'hover_from' => 'hover:from-purple-500/20',
        'hover_to' => 'hover:to-pink-500/20',
        'border' => 'border-purple-500/20',
        'text' => 'text-purple-300',
        'icon' => 'text-purple-400',
        'hover_text' => 'group-hover:text-purple-400',
        'hover_translate' => 'text-purple-400',
        'badge' => 'bg-purple-500/20 border border-purple-500/20'
    ],
    [ // 3rd card colors
        'from' => 'from-blue-500/10',
        'to' => 'to-indigo-500/10',
        'hover_from' => 'hover:from-blue-500/20',
        'hover_to' => 'hover:to-indigo-500/20',
        'border' => 'border-blue-500/20',
        'text' => 'text-blue-300',
        'icon' => 'text-blue-400',
        'hover_text' => 'group-hover:text-blue-400',
        'hover_translate' => 'text-blue-400',
        'badge' => 'bg-blue-500/20 border border-blue-500/20'
    ]
];

$args = [
    'post_type' => 'blogs',
    'posts_per_page' => 3,
];

$query = new WP_Query($args);
?>

<div class="grid md:grid-cols-3 gap-8">
    <?php if ($query->have_posts()):
        $i = 0;
        while ($query->have_posts()):
            $query->the_post();
            global $post;
            $color = $blog_colors[$i % count($blog_colors)];
            $i++;
            $blogs_category = get_category_by_slug('blogs');
            $child_category_name = 'No child category';
            $blog_excerpt = get_field('blog_excerpt', $post->ID);
            $thumb_id = get_post_thumbnail_id();
            $image_title = get_the_title($thumb_id); // Get media title
    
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
            <a href="<?php the_permalink(); ?>">
                <div
                    class="group relative bg-gradient-to-br <?php echo $color['from'] . ' ' . $color['to'] . ' rounded-2xl ' . $color['border']; ?> overflow-hidden <?php echo $color['hover_from'] . ' ' . $color['hover_to']; ?> transition-all duration-500">
                    <div class="relative h-48 overflow-hidden">
                        <?php if (has_post_thumbnail()): ?>
                            <img src="<?php the_post_thumbnail_url('medium_large'); ?>"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500"
                                alt="<?php echo $image_title; ?>" title="<?php echo $image_title; ?>" />
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div
                            class="absolute bottom-4 left-4 backdrop-blur-xl px-3 py-1 rounded-full <?php echo $color['badge']; ?>">
                            <span class=" <?php echo $color['text']; ?> text-sm">
                                <?php echo esc_html($child_category_name); ?>
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-6 mb-4 text-sm text-gray-400">
                            <span class="flex items-center gap-2">
                                <i class="fa-regular fa-user <?php echo $color['icon']; ?>"></i>
                                <?php the_author(); ?>
                            </span>
                            <span class="flex items-center gap-2">
                                <i class="fa-regular fa-calendar <?php echo $color['icon']; ?>"></i>
                                <?php echo get_the_date('M d, Y'); ?>
                            </span>
                        </div>
                        <h3
                            class="text-xl font-semibold text-white <?php echo $color['hover_text']; ?> transition-colors mb-3 line-clamp-1">
                            <?php the_title(); ?>
                        </h3>
                        <p class="text-gray-300 mb-4 line-clamp-2">
                            <?php echo $blog_excerpt; ?>
                        </p>
                        <span
                            class="inline-flex items-center gap-2 <?php echo $color['hover_translate']; ?> group-hover:translate-x-2 transition-transform cursor-pointer">
                            Read More
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>
                </div>
            </a>
        <?php endwhile;
        wp_reset_postdata();
    endif; ?>
</div>