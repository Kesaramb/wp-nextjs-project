# Required WordPress Plugins

## Essential Plugins

### 1. WPGraphQL
**Purpose**: Core GraphQL API for WordPress
**Link**: https://wordpress.org/plugins/wp-graphql/
**Installation**:
```bash
wp plugin install wp-graphql --activate
```

### 2. WPGraphQL for Advanced Custom Fields
**Purpose**: Expose ACF fields to GraphQL
**Link**: https://github.com/wp-graphql/wpgraphql-acf
**Installation**:
```bash
wp plugin install https://github.com/wp-graphql/wpgraphql-acf/archive/refs/heads/main.zip --activate
```

### 3. Advanced Custom Fields PRO
**Purpose**: Create custom fields for structured content
**Link**: https://www.advancedcustomfields.com/pro/
**Note**: This is a premium plugin - purchase required

## Highly Recommended Plugins

### 4. Headless Mode
**Purpose**: Redirects frontend to Next.js, disables WP themes
**Link**: https://wordpress.org/plugins/headless-mode/
**Installation**:
```bash
wp plugin install headless-mode --activate
```

### 5. WP Webhooks
**Purpose**: Trigger webhooks on content changes
**Link**: https://wordpress.org/plugins/wp-webhooks/
**Installation**:
```bash
wp plugin install wp-webhooks --activate
```

## Optional Plugins

### 6. Yoast SEO + WPGraphQL Yoast SEO
**Purpose**: SEO metadata exposed via GraphQL
**Links**:
- https://wordpress.org/plugins/wordpress-seo/
- https://github.com/ashhitch/wp-graphql-yoast-seo
**Installation**:
```bash
wp plugin install wordpress-seo --activate
wp plugin install https://github.com/ashhitch/wp-graphql-yoast-seo/archive/refs/heads/master.zip --activate
```

### 7. WPGraphQL JWT Authentication
**Purpose**: Authentication for preview mode and protected content
**Link**: https://github.com/wp-graphql/wp-graphql-jwt-authentication
**Installation**:
```bash
wp plugin install https://github.com/wp-graphql/wp-graphql-jwt-authentication/archive/refs/heads/develop.zip --activate
```

### 8. Custom Post Type UI
**Purpose**: GUI for creating custom post types (alternative to code)
**Link**: https://wordpress.org/plugins/custom-post-type-ui/
**Installation**:
```bash
wp plugin install custom-post-type-ui --activate
```

### 9. WP Migrate DB
**Purpose**: Database migration between environments
**Link**: https://wordpress.org/plugins/wp-migrate-db/
**Installation**:
```bash
wp plugin install wp-migrate-db --activate
```

## Plugins to AVOID

Avoid these types of plugins for a clean headless setup:

- **Page Builders** (Elementor, Divi, WPBakery)
  - Reason: Frontend is handled by Next.js

- **Caching Plugins** (WP Super Cache, W3 Total Cache)
  - Reason: Not needed for headless, Next.js handles caching

- **Theme-Specific Plugins**
  - Reason: No frontend theme required

- **Frontend-Heavy Plugins** (sliders, galleries, etc.)
  - Reason: Build these in Next.js for better performance

## Installation Script

Quick install all essential plugins:

```bash
#!/bin/bash
# Run this in your WordPress root directory

wp plugin install wp-graphql --activate
wp plugin install headless-mode --activate
wp plugin install wp-webhooks --activate
wp plugin install wordpress-seo --activate

# Install from GitHub
wp plugin install https://github.com/wp-graphql/wpgraphql-acf/archive/refs/heads/main.zip --activate
wp plugin install https://github.com/ashhitch/wp-graphql-yoast-seo/archive/refs/heads/master.zip --activate

echo "Core plugins installed! Don't forget to install ACF PRO manually."
```

## Plugin Configuration Checklist

After installation:

- [ ] WPGraphQL: Enable introspection
- [ ] WPGraphQL: Set endpoint to `/graphql`
- [ ] ACF: Create field groups
- [ ] WP Webhooks: Configure post/page update webhooks
- [ ] Headless Mode: Set frontend URL to Next.js site
- [ ] Yoast SEO: Configure basic SEO settings
