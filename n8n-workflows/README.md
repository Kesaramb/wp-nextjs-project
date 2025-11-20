# n8n Automation Workflows

Automation workflows for WordPress + Next.js headless architecture.

## Overview

n8n handles automation tasks that connect WordPress, Next.js, and external services:

1. **Revalidation Triggers** - Rebuild Next.js pages when content changes
2. **Social Media Posting** - Auto-post to social platforms
3. **Analytics & Monitoring** - Track rebuilds and errors
4. **Content Sync** - Sync data across platforms

## Setup

### 1. Install n8n

**Self-Hosted (Docker):**
```bash
docker run -it --rm \
  --name n8n \
  -p 5678:5678 \
  -v ~/.n8n:/home/node/.n8n \
  n8nio/n8n
```

**Or use n8n Cloud:**
https://n8n.io/cloud/

### 2. Import Workflows

1. Open n8n dashboard (http://localhost:5678 or your cloud URL)
2. Click **Workflows** → **Import from File**
3. Import the JSON files from this directory

### 3. Configure Credentials

Set up credentials for:
- **Webhook URLs** (Next.js revalidation endpoint)
- **Social Media APIs** (Twitter, Facebook, LinkedIn)
- **Monitoring** (Slack, Discord, etc.)

## Available Workflows

### 1. WordPress to Vercel Revalidation

**File:** `wordpress-to-vercel-revalidation.json`

**Purpose:** Triggers Next.js ISR revalidation when WordPress content is updated

**Setup:**
1. Import workflow
2. Update the webhook URL with your Next.js revalidation endpoint
3. Add your `REVALIDATION_SECRET`
4. Copy the webhook URL from n8n
5. Configure WordPress to send POST requests to this webhook

**WordPress Integration:**
```php
// In functions.php or WP Webhooks plugin
function trigger_n8n_webhook($post_id, $post) {
    if ($post->post_status !== 'publish') return;

    wp_remote_post('https://your-n8n-instance.com/webhook/wordpress-update', [
        'body' => json_encode([
            'post_id' => $post_id,
            'post_type' => $post->post_type,
            'post_name' => $post->post_name,
            'post_status' => $post->post_status,
            'post_title' => $post->post_title,
        ]),
        'headers' => ['Content-Type' => 'application/json'],
    ]);
}
add_action('save_post', 'trigger_n8n_webhook', 10, 2);
```

### 2. Social Media Auto-Post

**File:** `social-media-auto-post.json`

**Purpose:** Automatically post new blog posts to social media platforms

**Supported Platforms:**
- Twitter/X
- Facebook Pages
- LinkedIn
- Instagram (via Facebook Graph API)

**Setup:**
1. Import workflow
2. Add credentials for each social platform
3. Customize post templates in each node
4. Add custom field `auto_post_social` in WordPress (ACF true/false field)
5. Configure WordPress webhook to trigger this workflow

**ACF Field Setup:**
```php
// Add this field to your post type in ACF
Field Label: Auto-Post to Social Media
Field Name: auto_post_social
Field Type: True / False
```

### 3. Cache Warming (Optional)

Create a workflow to pre-warm your cache by visiting pages after deployment.

### 4. Error Monitoring (Optional)

Create a workflow to monitor failed revalidations and send alerts to Slack/Discord.

## Workflow Patterns

### Basic Revalidation Pattern

```
WordPress Update
    ↓
Webhook Received
    ↓
Check Post Status (published?)
    ↓
Call Next.js Revalidation API
    ↓
Log Result
    ↓
Send Notification (if error)
```

### Social Media Pattern

```
WordPress Publish
    ↓
Webhook Received
    ↓
Check Auto-Post Setting
    ↓
Format Content for Each Platform
    ↓
Post to Multiple Platforms (parallel)
    ↓
Log Results
```

## Configuration Tips

### Webhook Security

Always use secrets/tokens to secure your webhooks:

```json
{
  "queryParameters": {
    "parameters": [
      {
        "name": "secret",
        "value": "YOUR_SECRET_TOKEN"
      }
    ]
  }
}
```

### Error Handling

Add error handling nodes to catch and log failures:

```json
{
  "name": "Error Handler",
  "type": "n8n-nodes-base.errorTrigger"
}
```

### Rate Limiting

Add delay nodes between API calls to avoid rate limits:

```json
{
  "name": "Wait",
  "type": "n8n-nodes-base.wait",
  "parameters": {
    "amount": 5,
    "unit": "seconds"
  }
}
```

## Testing Workflows

### Test Revalidation Workflow

```bash
curl -X POST "https://your-n8n-instance.com/webhook/wordpress-update" \
  -H "Content-Type: application/json" \
  -d '{
    "post_type": "post",
    "post_name": "test-post",
    "post_status": "publish"
  }'
```

### Monitor Executions

1. Go to **Executions** tab in n8n
2. Check for errors or warnings
3. Review execution logs

## Advanced Workflows

### Content Sync to Firebase

Sync WordPress content to Firebase for real-time features:
- User comments
- Live reactions
- View counts

### Analytics Integration

Send rebuild events to analytics:
- Track rebuild frequency
- Monitor build times
- Alert on failures

### Email Notifications

Send email digests of published posts to subscribers.

## Troubleshooting

**Webhook Not Firing:**
- Check WordPress webhook configuration
- Verify n8n webhook URL is correct
- Check n8n execution logs

**Revalidation Failing:**
- Verify `REVALIDATION_SECRET` matches
- Check Next.js API route is accessible
- Review Next.js logs in Vercel

**Social Posts Not Working:**
- Verify API credentials are valid
- Check rate limits on social platforms
- Review n8n execution details

## Resources

- [n8n Documentation](https://docs.n8n.io/)
- [n8n Workflow Templates](https://n8n.io/workflows/)
- [n8n Community Forum](https://community.n8n.io/)
