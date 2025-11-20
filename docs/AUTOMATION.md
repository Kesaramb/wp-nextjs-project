# Automation Guide

Complete guide to automating your headless WordPress + Next.js workflow with n8n.

## Overview

n8n serves as the automation layer between WordPress, Next.js, and external services.

## Architecture

```
WordPress Event (publish/update)
    ↓
WordPress Webhook
    ↓
n8n Workflow (process & route)
    ↓ ↓ ↓
Vercel Revalidation | Social Media | Analytics
```

## Common Automation Patterns

### 1. Content Publishing Workflow

**Trigger:** WordPress post published

**Actions:**
1. Revalidate Next.js pages
2. Post to social media
3. Send notification to Slack
4. Update search index

### 2. Content Update Workflow

**Trigger:** WordPress post updated

**Actions:**
1. Revalidate affected pages
2. Log update to analytics
3. Notify content team

### 3. Scheduled Content Workflow

**Trigger:** Schedule (cron)

**Actions:**
1. Check for scheduled posts
2. Publish posts
3. Trigger publishing workflow

## Setting Up Workflows

### Prerequisites

- n8n instance running (cloud or self-hosted)
- WordPress with webhook capability
- Next.js deployed with revalidation endpoint

### Workflow 1: Revalidation on Content Update

#### In n8n:

1. **Create Webhook Node**
   - URL: `/webhook/wordpress-update`
   - Method: POST
   - Response: Immediately

2. **Add IF Node** (Check Status)
   - Condition: `post_status` equals `publish`

3. **Add HTTP Request Node** (Trigger Revalidation)
   - URL: `https://your-nextjs-site.com/api/revalidate?secret=SECRET`
   - Method: POST
   - Body:
     ```json
     {
       "type": "{{$json.post_type}}",
       "slug": "{{$json.post_name}}"
     }
     ```

4. **Add Set Node** (Format Response)
   - Return success message

#### In WordPress:

```php
// functions.php
function notify_n8n_on_post_update($post_id, $post) {
    // Skip auto-saves and revisions
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;

    $webhook_url = 'https://your-n8n.com/webhook/wordpress-update';

    $body = [
        'post_id' => $post_id,
        'post_type' => $post->post_type,
        'post_name' => $post->post_name,
        'post_status' => $post->post_status,
        'post_title' => $post->post_title,
        'post_date' => $post->post_date,
    ];

    wp_remote_post($webhook_url, [
        'body' => json_encode($body),
        'headers' => ['Content-Type' => 'application/json'],
        'timeout' => 15,
        'blocking' => false, // Non-blocking for better performance
    ]);
}
add_action('save_post', 'notify_n8n_on_post_update', 10, 2);
```

### Workflow 2: Social Media Auto-Post

#### n8n Workflow:

1. **Webhook Node** - Receive post data from WordPress

2. **IF Node** - Check if auto-post is enabled
   - Condition: `auto_post_social` equals `true`

3. **Split Into Multiple Branches:**

   **Branch A: Twitter/X**
   ```
   HTTP Request Node:
   - URL: Twitter API
   - Method: POST
   - Body: Format tweet with post title + link
   ```

   **Branch B: Facebook**
   ```
   HTTP Request Node:
   - URL: Facebook Graph API
   - Method: POST
   - Body: Post with excerpt + link
   ```

   **Branch C: LinkedIn**
   ```
   HTTP Request Node:
   - URL: LinkedIn API
   - Method: POST
   - Body: Professional post format
   ```

4. **Merge Node** - Combine results

5. **Set Node** - Return success/failure status

#### WordPress Setup:

```php
// Add ACF field for auto-posting
// Field Name: auto_post_social
// Field Type: True/False

// Modified webhook function
function notify_n8n_on_post_publish($post_id, $post) {
    if ($post->post_status !== 'publish') return;

    $auto_post = get_field('auto_post_social', $post_id);

    $body = [
        'post_id' => $post_id,
        'post_title' => $post->post_title,
        'post_name' => $post->post_name,
        'excerpt' => get_the_excerpt($post_id),
        'featured_image' => get_the_post_thumbnail_url($post_id, 'large'),
        'auto_post_social' => $auto_post,
        'categories' => wp_get_post_categories($post_id, ['fields' => 'names']),
    ];

    wp_remote_post('https://your-n8n.com/webhook/social-post', [
        'body' => json_encode($body),
        'headers' => ['Content-Type' => 'application/json'],
    ]);
}
add_action('publish_post', 'notify_n8n_on_post_publish', 10, 2);
```

### Workflow 3: Slack Notifications

Send notifications to Slack when content is published:

#### n8n Workflow:

1. **Webhook Node** - Receive WordPress event

2. **Function Node** - Format Slack message
   ```javascript
   const post = $input.item.json;

   return {
     text: `📝 New post published: *${post.post_title}*`,
     attachments: [{
       color: 'good',
       fields: [
         { title: 'URL', value: `https://your-site.com/blog/${post.post_name}` },
         { title: 'Author', value: post.author_name },
         { title: 'Date', value: post.post_date }
       ]
     }]
   };
   ```

3. **Slack Node** - Send message to channel

### Workflow 4: Scheduled Cache Warming

Pre-warm your cache by visiting pages after deployment:

#### n8n Workflow:

1. **Cron Node** - Trigger every hour

2. **HTTP Request Node** - Get all post slugs from WordPress

3. **Split In Batches Node** - Process 10 at a time

4. **HTTP Request Node** - Visit each page
   - URL: `https://your-nextjs-site.com/blog/{{$json.slug}}`
   - Method: GET

5. **Function Node** - Log results

### Workflow 5: Broken Link Checker

Check for broken links in published posts:

#### n8n Workflow:

1. **Cron Node** - Run weekly

2. **HTTP Request Node** - Fetch recent posts from WordPress

3. **Function Node** - Extract all links from content

4. **Split In Batches Node** - Check links in batches

5. **HTTP Request Node** - Check each URL
   - Method: HEAD
   - Error handling: Continue on fail

6. **IF Node** - Check status code
   - If not 200: Flag as broken

7. **Send Email Node** - Report broken links

## Advanced Automation

### Image Processing Pipeline

Automatically optimize and resize images uploaded to WordPress:

```
WordPress Image Upload
    ↓
n8n Webhook
    ↓
Download Image
    ↓
Optimize with TinyPNG API
    ↓
Upload to Cloudinary/Imgix
    ↓
Update WordPress Media URL
```

### Content Analytics

Track content performance:

```
Post Published
    ↓
Wait 7 days
    ↓
Fetch Analytics Data (Google Analytics API)
    ↓
Store in Database
    ↓
Send Report to Content Team
```

### Multi-Environment Deployment

Deploy to staging before production:

```
Git Push
    ↓
Deploy to Staging (Vercel)
    ↓
Run E2E Tests
    ↓
IF Tests Pass:
    ↓
    Deploy to Production
ELSE:
    ↓
    Notify Team of Failure
```

## Error Handling

### Retry Logic

Add retry logic for failed requests:

```javascript
// Function Node in n8n
const maxRetries = 3;
let attempt = 0;
let success = false;

while (attempt < maxRetries && !success) {
  try {
    // Your API call here
    success = true;
  } catch (error) {
    attempt++;
    if (attempt < maxRetries) {
      // Wait before retry (exponential backoff)
      await new Promise(resolve => setTimeout(resolve, 1000 * Math.pow(2, attempt)));
    }
  }
}

return { success, attempts: attempt };
```

### Error Notifications

Send alerts when workflows fail:

1. Add **Error Trigger Node** to workflow
2. Add **Slack/Email Node** to send notification
3. Include error details in message

## Testing Workflows

### Manual Testing

```bash
# Test revalidation workflow
curl -X POST "https://your-n8n.com/webhook/wordpress-update" \
  -H "Content-Type: application/json" \
  -d '{
    "post_type": "post",
    "post_name": "test-post",
    "post_status": "publish"
  }'
```

### Monitor Executions

1. Go to n8n dashboard
2. Click **Executions**
3. Review success/failure rates
4. Check execution times

## Performance Optimization

### Async Webhooks

Make WordPress webhooks non-blocking:

```php
wp_remote_post($url, [
    'body' => $data,
    'blocking' => false, // Don't wait for response
    'timeout' => 0.01,
]);
```

### Batch Processing

Process multiple items in batches:
- Use **Split In Batches** node
- Set batch size: 10-50 items
- Add delay between batches

### Caching

Cache expensive API calls:
- Use **Cache** node
- Set appropriate TTL
- Invalidate on updates

## Security Best Practices

1. **Secure Webhooks**
   - Use HTTPS only
   - Add authentication tokens
   - Validate incoming data

2. **Protect Credentials**
   - Store in n8n credential manager
   - Use environment variables
   - Rotate regularly

3. **Rate Limiting**
   - Add delays between API calls
   - Respect platform rate limits
   - Use exponential backoff

## Monitoring & Logging

### Execution Logs

Review n8n execution logs regularly:
- Check for failed executions
- Monitor execution times
- Identify bottlenecks

### Custom Logging

Add logging to workflows:

```javascript
// Function Node
const logEntry = {
  timestamp: new Date().toISOString(),
  workflow: 'social-media-post',
  post_id: $input.item.json.post_id,
  status: 'success',
  platforms: ['twitter', 'facebook'],
};

// Send to logging service
return logEntry;
```

## Resources

- [n8n Documentation](https://docs.n8n.io/)
- [n8n Workflow Templates](https://n8n.io/workflows)
- [n8n Community Forum](https://community.n8n.io/)
- [WordPress Webhooks](https://developer.wordpress.org/plugins/hooks/)
