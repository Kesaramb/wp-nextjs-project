<?php
/**
 * Custom Functions for Headless WordPress
 * Add this to your theme's functions.php or create a custom plugin
 */

// ========================================
// Custom Post Types for GraphQL
// ========================================

function register_custom_post_types() {
    // Portfolio Custom Post Type
    register_post_type('portfolio', [
        'labels' => [
            'name' => __('Portfolio'),
            'singular_name' => __('Portfolio Item'),
            'add_new' => __('Add New Portfolio Item'),
            'edit_item' => __('Edit Portfolio Item'),
        ],
        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true,
        'show_in_graphql' => true,
        'graphql_single_name' => 'portfolioItem',
        'graphql_plural_name' => 'portfolioItems',
        'menu_icon' => 'dashicons-portfolio',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'rewrite' => ['slug' => 'portfolio'],
    ]);

    // Team Members Custom Post Type
    register_post_type('team', [
        'labels' => [
            'name' => __('Team'),
            'singular_name' => __('Team Member'),
        ],
        'public' => true,
        'show_in_rest' => true,
        'show_in_graphql' => true,
        'graphql_single_name' => 'teamMember',
        'graphql_plural_name' => 'teamMembers',
        'menu_icon' => 'dashicons-groups',
        'supports' => ['title', 'editor', 'thumbnail', 'custom-fields'],
    ]);

    // Testimonials Custom Post Type
    register_post_type('testimonial', [
        'labels' => [
            'name' => __('Testimonials'),
            'singular_name' => __('Testimonial'),
        ],
        'public' => true,
        'show_in_rest' => true,
        'show_in_graphql' => true,
        'graphql_single_name' => 'testimonial',
        'graphql_plural_name' => 'testimonials',
        'menu_icon' => 'dashicons-star-filled',
        'supports' => ['title', 'editor', 'thumbnail'],
    ]);
}
add_action('init', 'register_custom_post_types');

// ========================================
// Custom Taxonomies
// ========================================

function register_custom_taxonomies() {
    // Portfolio Category
    register_taxonomy('portfolio_category', 'portfolio', [
        'labels' => [
            'name' => __('Portfolio Categories'),
            'singular_name' => __('Portfolio Category'),
        ],
        'hierarchical' => true,
        'show_in_rest' => true,
        'show_in_graphql' => true,
        'graphql_single_name' => 'portfolioCategory',
        'graphql_plural_name' => 'portfolioCategories',
    ]);
}
add_action('init', 'register_custom_taxonomies');

// ========================================
// CORS Headers for GraphQL
// ========================================

function add_cors_headers() {
    // Replace with your actual Next.js domain
    $allowed_origins = [
        'http://localhost:3000',
        'https://your-nextjs-site.com',
        'https://your-nextjs-site.vercel.app',
    ];

    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';

    if (in_array($origin, $allowed_origins)) {
        header("Access-Control-Allow-Origin: $origin");
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        header('Access-Control-Allow-Credentials: true');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        status_header(200);
        exit;
    }
}
add_action('graphql_init', 'add_cors_headers');

// ========================================
// Redirect Frontend to Next.js
// ========================================

function redirect_to_nextjs() {
    // Skip redirects for admin, login, and API endpoints
    if (is_admin() ||
        strpos($_SERVER['REQUEST_URI'], '/wp-login.php') !== false ||
        strpos($_SERVER['REQUEST_URI'], '/wp-admin') !== false ||
        strpos($_SERVER['REQUEST_URI'], '/graphql') !== false ||
        strpos($_SERVER['REQUEST_URI'], '/wp-json') !== false) {
        return;
    }

    // Redirect to Next.js frontend
    wp_redirect('https://your-nextjs-site.com', 301);
    exit;
}
add_action('template_redirect', 'redirect_to_nextjs');

// ========================================
// Performance Optimizations
// ========================================

// Disable unnecessary features for headless
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');

// Disable RSS feeds (handled by Next.js if needed)
remove_action('wp_head', 'feed_links', 2);
remove_action('wp_head', 'feed_links_extra', 3);

// ========================================
// GraphQL Query Depth & Complexity Limits
// ========================================

add_filter('graphql_query_depth_max', function() {
    return 10; // Adjust based on your needs
});

add_filter('graphql_query_complexity_max', function() {
    return 500; // Adjust based on your needs
});

// ========================================
// Add Custom Fields to REST API (if needed)
// ========================================

function add_custom_fields_to_rest() {
    register_rest_field('post', 'reading_time', [
        'get_callback' => function($post) {
            return get_post_meta($post['id'], 'reading_time', true);
        },
        'schema' => ['type' => 'number'],
    ]);
}
add_action('rest_api_init', 'add_custom_fields_to_rest');

// ========================================
// Security: Disable File Editing
// ========================================

if (!defined('DISALLOW_FILE_EDIT')) {
    define('DISALLOW_FILE_EDIT', true);
}

// ========================================
// Preview Mode Support (Optional)
// ========================================

function enable_preview_mode() {
    // Add custom preview URL that points to Next.js
    add_filter('preview_post_link', function($preview_link, $post) {
        $nextjs_url = 'https://your-nextjs-site.com';
        $preview_secret = 'YOUR_PREVIEW_SECRET'; // Same as in .env

        return $nextjs_url . '/api/preview?secret=' . $preview_secret .
               '&id=' . $post->ID . '&slug=' . $post->post_name;
    }, 10, 2);
}
add_action('init', 'enable_preview_mode');

// ========================================
// Custom GraphQL Fields (Example)
// ========================================

add_action('graphql_register_types', function() {
    // Add custom field to Post type
    register_graphql_field('Post', 'estimatedReadingTime', [
        'type' => 'Integer',
        'description' => 'Estimated reading time in minutes',
        'resolve' => function($post) {
            $content = get_post_field('post_content', $post->ID);
            $word_count = str_word_count(strip_tags($content));
            return ceil($word_count / 200); // Assuming 200 words per minute
        },
    ]);
});

// ========================================
// Webhook Trigger on Post Update (Manual)
// ========================================

function trigger_nextjs_revalidation($post_id, $post) {
    // Skip auto-saves and revisions
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if ($post->post_status !== 'publish') return;

    $nextjs_url = 'https://your-nextjs-site.com/api/revalidate';
    $secret = 'YOUR_REVALIDATION_SECRET';

    $body = [
        'type' => $post->post_type,
        'slug' => $post->post_name,
    ];

    wp_remote_post($nextjs_url . '?secret=' . $secret, [
        'body' => json_encode($body),
        'headers' => ['Content-Type' => 'application/json'],
        'timeout' => 15,
    ]);
}
add_action('save_post', 'trigger_nextjs_revalidation', 10, 2);
