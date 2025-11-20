# WordPress Setup Guide

Complete guide to setting up your headless WordPress installation for use with Next.js.

## Prerequisites

- WordPress 6.0 or higher
- PHP 7.4 or higher
- Managed WordPress hosting (Kinsta, WP Engine, Render, etc.)

## Installation Steps

### 1. Install WordPress

Choose a hosting provider and install a fresh WordPress instance:

**Recommended Hosts:**
- **Kinsta** - Premium managed WordPress hosting
- **WP Engine** - Enterprise WordPress hosting
- **Render** - Modern cloud hosting with auto-scaling
- **Cloudways** - Affordable managed hosting

### 2. Secure Your WordPress Installation

Since this is a headless setup, WordPress should NOT be publicly accessible:

**Option A: IP Whitelisting**
- Whitelist only your office/home IP
- Whitelist Vercel/hosting provider IPs for API access

**Option B: HTTP Basic Authentication**
- Add .htaccess authentication
- Only allow authenticated access

**Option C: VPN/Private Network**
- Host WordPress on a private network
- Use VPN for editor access

### 3. Install Required Plugins

#### Core Plugins

1. **WPGraphQL** (Required)
   - Download: https://wordpress.org/plugins/wp-graphql/
   - Via CLI: `wp plugin install wp-graphql --activate`
   - Exposes your WordPress data as a GraphQL API

2. **WPGraphQL for Advanced Custom Fields** (Recommended)
   - Download: https://github.com/wp-graphql/wpgraphql-acf
   - Exposes ACF fields to GraphQL

3. **Advanced Custom Fields (ACF) PRO** (Recommended)
   - Purchase: https://www.advancedcustomfields.com/
   - For structured, flexible content fields

4. **Headless Mode** (Optional but recommended)
   - Download: https://wordpress.org/plugins/headless-mode/
   - Redirects frontend requests to your Next.js site

#### Optional but Useful

5. **Yoast SEO**
   - For SEO metadata
   - Install WPGraphQL Yoast SEO addon for GraphQL support

6. **WP Webhooks**
   - Trigger webhooks on content changes
   - Notify Next.js/n8n when content updates

### 4. Configure Custom Post Types

Create custom post types for structured content. Use a plugin or add to `functions.php`:

```php
// functions.php or custom plugin
function create_custom_post_types() {
    // Example: Portfolio
    register_post_type('portfolio', [
        'labels' => [
            'name' => 'Portfolio',
            'singular_name' => 'Portfolio Item'
        ],
        'public' => true,
        'has_archive' => true,
        'show_in_rest' => true,
        'show_in_graphql' => true, // Important for WPGraphQL
        'graphql_single_name' => 'portfolioItem',
        'graphql_plural_name' => 'portfolioItems',
        'supports' => ['title', 'editor', 'thumbnail', 'custom-fields']
    ]);

    // Add more custom post types as needed
}
add_action('init', 'create_custom_post_types');
```

### 5. Set Up Advanced Custom Fields

Create field groups for your content types:

**Example: Blog Post Fields**
- Hero Image (Image)
- Reading Time (Number)
- Featured (True/False)
- Related Posts (Relationship)

**Example: Portfolio Fields**
- Project URL (URL)
- Client Name (Text)
- Technologies Used (Checkbox)
- Gallery (Gallery)

### 6. Configure WPGraphQL Settings

1. Go to **GraphQL → Settings**
2. Enable the following:
   - GraphQL Introspection (for development)
   - Public Introspection (for code generation)
3. Set the GraphQL Endpoint (default: `/graphql`)

### 7. Test Your GraphQL API

Visit: `https://your-wordpress-site.com/graphql`

Try this query in GraphiQL IDE:

```graphql
query GetPosts {
  posts(first: 5) {
    nodes {
      id
      title
      slug
      excerpt
      date
    }
  }
}
```

### 8. Set Up Webhooks (Optional)

Install **WP Webhooks** plugin and create webhooks for:

**On Post Publish/Update:**
- URL: `https://your-nextjs-site.com/api/revalidate?secret=YOUR_SECRET`
- Method: POST
- Body:
```json
{
  "type": "post",
  "slug": "{{post_slug}}"
}
```

**On Page Publish/Update:**
- URL: Same as above
- Body:
```json
{
  "type": "page",
  "slug": "{{page_slug}}"
}
```

## WordPress Configuration Best Practices

### Disable Unnecessary Features

```php
// functions.php
// Disable the WordPress frontend (headless mode)
add_filter('template_redirect', function() {
    if (!is_admin()) {
        wp_redirect('https://your-nextjs-site.com');
        exit;
    }
});

// Disable XML-RPC
add_filter('xmlrpc_enabled', '__return_false');

// Disable RSS feeds
remove_action('wp_head', 'feed_links_extra', 3);
remove_action('wp_head', 'feed_links', 2);
```

### Performance Optimization

- **Disable themes**: Use a minimal theme since frontend is Next.js
- **Limit revisions**: Add `define('WP_POST_REVISIONS', 5);` to wp-config.php
- **Use object caching**: Redis or Memcached for database queries
- **Enable CDN**: For media files (WordPress media library)

### Security Hardening

```php
// wp-config.php additions
define('DISALLOW_FILE_EDIT', true); // Disable file editor
define('WP_DEBUG', false); // Disable debug in production
```

## Content Workflow

### For Content Editors

1. **Login to WordPress Admin** (private URL)
2. **Create/Edit Content** using clean, structured fields
3. **Preview** (optional: set up preview mode in Next.js)
4. **Publish** - Webhook automatically triggers rebuild

### What Editors See

- Clean custom fields (no design controls)
- Wysiwyg editor for rich text
- Media library for images
- Categories and tags for organization
- **No page builders** - just structured data entry

## Troubleshooting

### GraphQL Not Working
- Ensure WPGraphQL plugin is activated
- Check permalink settings (must not be "Plain")
- Flush rewrite rules: Settings → Permalinks → Save

### CORS Issues
Add to functions.php:
```php
add_action('graphql_init', function() {
    header('Access-Control-Allow-Origin: https://your-nextjs-site.com');
    header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
});
```

### Webhook Not Triggering
- Check webhook plugin logs
- Verify revalidation secret matches
- Test endpoint manually with curl

## Next Steps

1. Copy your GraphQL endpoint URL
2. Add it to your Next.js `.env.local`
3. Run `npm run codegen` in your Next.js project
4. Start building your frontend

## Useful Resources

- [WPGraphQL Docs](https://www.wpgraphql.com/docs/introduction)
- [ACF to WPGraphQL Guide](https://www.wpgraphql.com/acf)
- [Custom Post Types in GraphQL](https://www.wpgraphql.com/docs/custom-post-types)
