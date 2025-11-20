# Homepage Builder - WordPress Setup Guide

## Overview

The AI-Powered Homepage Builder allows you to create dynamic homepages through a prompt-based interface. The design data is stored in WordPress via Advanced Custom Fields (ACF) and rendered dynamically in Next.js.

---

## Prerequisites

- WPGraphQL plugin installed and activated
- Advanced Custom Fields (ACF) plugin installed
- WPGraphQL for ACF plugin installed (connects ACF fields to GraphQL)

---

## Step 1: Install Required Plugins

### 1. Install Advanced Custom Fields (ACF)

```bash
# Via WordPress Admin
# Go to Plugins → Add New
# Search for "Advanced Custom Fields"
# Install and activate "Advanced Custom Fields" by Delicious Brains

# Or via WP-CLI
wp plugin install advanced-custom-fields --activate
```

### 2. Install WPGraphQL for ACF

```bash
# Via WordPress Admin
# Go to Plugins → Add New
# Search for "WPGraphQL for Advanced Custom Fields"
# Install and activate

# Or download from GitHub
# https://github.com/wp-graphql/wpgraphql-acf
```

---

## Step 2: Create ACF Field Group for Homepage

1. **Go to WordPress Admin → Custom Fields → Add New**

2. **Create Field Group:**
   - **Title:** Homepage Builder
   - **Show GraphQL:** Yes (enable GraphQL support)
   - **GraphQL Field Name:** `homepageBuilder`

3. **Add Field:**
   - **Field Label:** Homepage Design
   - **Field Name:** `homepage_design`
   - **Field Type:** Textarea (or Code Editor if available)
   - **Show in GraphQL:** Yes
   - **GraphQL Field Name:** `homepageDesign`
   - **Default Value:** `{}`

4. **Location Rules:**
   - Set to: Page → is equal to → Home Page
   - Or: Post Type → is equal to → Page

5. **Click "Publish"**

---

## Step 3: Create Homepage in WordPress

1. **Go to Pages → Add New**

2. **Page Settings:**
   - **Title:** Home
   - **Slug:** `home`
   - **Template:** Default

3. **Set as Homepage:**
   - Go to Settings → Reading
   - Set "Your homepage displays" to "A static page"
   - Select "Home" as Homepage
   - Save Changes

---

## Step 4: Verify GraphQL Schema

1. **Open GraphiQL IDE** (if installed) or use the GraphQL endpoint:
   - URL: `http://your-site.local/graphql`

2. **Test Query:**
```graphql
query GetHomepage {
  page(id: "home", idType: URI) {
    id
    title
    slug
    acf {
      homepageDesign
    }
  }
}
```

3. **Expected Response:**
```json
{
  "data": {
    "page": {
      "id": "...",
      "title": "Home",
      "slug": "home",
      "acf": {
        "homepageDesign": "{}"
      }
    }
  }
}
```

---

## Step 5: Enable Mutations (if not already enabled)

ACF mutations should be enabled by default in WPGraphQL for ACF. To verify:

1. **Test Mutation:**
```graphql
mutation SaveHomepage {
  updatePage(
    input: {
      id: "home"
      acf: {
        homepageDesign: "{\"test\": \"data\"}"
      }
    }
  ) {
    page {
      id
      title
      acf {
        homepageDesign
      }
    }
  }
}
```

---

## Step 6: Configure Permissions (Optional)

By default, mutations require authentication. For development:

1. **Install WPGraphQL JWT Authentication:**
```bash
wp plugin install wp-graphql-jwt-authentication --activate
```

2. **Add to wp-config.php:**
```php
define('GRAPHQL_JWT_AUTH_SECRET_KEY', 'your-secret-key-here');
```

---

## Step 7: Test the Builder

1. **Navigate to the Builder:**
   - URL: `http://localhost:3001/builder`

2. **Create a Homepage:**
   - Enter a description like: "I want a modern SaaS landing page with features, testimonials, and pricing"
   - Select a tone (Professional, Minimal, Bold, etc.)
   - Click "Generate Homepage"

3. **Preview the Design:**
   - The AI will generate a homepage with appropriate sections
   - Preview the design in the builder

4. **Save to WordPress:**
   - Click "Save to WordPress"
   - The homepage data will be saved to your WordPress ACF field

5. **View the Live Homepage:**
   - Navigate to `http://localhost:3001/` (when dynamic homepage route is implemented)

---

## Alternative: Manual ACF Field Setup

If you prefer to set up fields manually via PHP:

**functions.php or custom plugin:**

```php
<?php
// Register ACF field group for homepage builder
if( function_exists('acf_add_local_field_group') ):

acf_add_local_field_group(array(
    'key' => 'group_homepage_builder',
    'title' => 'Homepage Builder',
    'fields' => array(
        array(
            'key' => 'field_homepage_design',
            'label' => 'Homepage Design',
            'name' => 'homepage_design',
            'type' => 'textarea',
            'show_in_graphql' => 1,
            'graphql_field_name' => 'homepageDesign',
        ),
    ),
    'location' => array(
        array(
            array(
                'param' => 'page_type',
                'operator' => '==',
                'value' => 'front_page',
            ),
        ),
    ),
    'show_in_graphql' => 1,
    'graphql_field_name' => 'homepageBuilder',
));

endif;
```

---

## Troubleshooting

### ACF Fields Not Showing in GraphQL

**Solution:**
1. Make sure "Show in GraphQL" is enabled for the field group
2. Ensure WPGraphQL for ACF plugin is activated
3. Clear WordPress cache and regenerate GraphQL schema

### Mutations Not Working

**Solution:**
1. Verify user has proper permissions
2. Enable JWT authentication for API requests
3. Check WordPress debug logs for errors

### Homepage Not Saving

**Solution:**
1. Verify the page slug is exactly `home`
2. Check that ACF field name matches: `homepage_design`
3. Ensure JSON is properly escaped in mutation

---

## Next Steps

- Implement dynamic homepage rendering in Next.js
- Add authentication for builder access
- Create admin panel for managing multiple homepage versions
- Add A/B testing capabilities
- Implement real AI integration (Claude API)
