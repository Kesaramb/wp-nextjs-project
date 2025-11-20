# Deployment Guide

Complete guide to deploying your headless WordPress + Next.js application.

## Architecture

```
WordPress Backend
  ↓ (hosted separately)
Kinsta / WP Engine / Render

Next.js Frontend
  ↓ (deployed to)
Vercel / Netlify / Cloudflare Pages

n8n Automation
  ↓ (self-hosted or cloud)
Docker / n8n Cloud
```

## WordPress Deployment

### Recommended Hosting Providers

#### 1. Kinsta (Recommended)
- **Pros**: Managed WordPress, excellent performance, staging environments
- **Pricing**: Starts at $35/month
- **Setup**: One-click WordPress install
- **URL**: https://kinsta.com

#### 2. WP Engine
- **Pros**: Enterprise-grade, excellent security, DevKit for headless
- **Pricing**: Starts at $20/month
- **Setup**: Optimized for headless WordPress
- **URL**: https://wpengine.com

#### 3. Render
- **Pros**: Modern infrastructure, automatic scaling, affordable
- **Pricing**: Starts at $7/month
- **Setup**: Docker-based, flexible
- **URL**: https://render.com

### WordPress Setup Steps

1. **Install WordPress** on your chosen host
2. **Install required plugins**:
   ```bash
   wp plugin install wp-graphql --activate
   wp plugin install headless-mode --activate
   ```
3. **Configure security**:
   - Set up SSL certificate
   - Enable IP whitelisting (optional)
   - Disable public frontend access
4. **Set permalink structure** to anything except "Plain"
5. **Test GraphQL endpoint**: `https://your-wp-site.com/graphql`

### Security Configuration

```apache
# .htaccess - Restrict access to WordPress admin
<Files wp-login.php>
  Order Deny,Allow
  Deny from all
  Allow from YOUR.IP.ADDRESS.HERE
  Allow from vercel.com
</Files>
```

Or use HTTP Basic Auth:

```apache
# .htaccess
AuthType Basic
AuthName "Restricted Access"
AuthUserFile /path/to/.htpasswd
Require valid-user

# Allow GraphQL endpoint
<Location "/graphql">
  Allow from all
  Satisfy any
</Location>
```

## Next.js Deployment (Vercel)

### Step 1: Push to Git

```bash
cd frontend
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/yourusername/your-repo.git
git push -u origin main
```

### Step 2: Deploy to Vercel

#### Option A: Vercel CLI

```bash
npm install -g vercel
cd frontend
vercel
```

Follow the prompts:
- Set project name
- Select framework preset: Next.js
- Set root directory: `./`

#### Option B: Vercel Dashboard

1. Go to https://vercel.com
2. Click **Import Project**
3. Connect your Git repository
4. Configure project:
   - **Framework Preset**: Next.js
   - **Root Directory**: `frontend`
   - **Build Command**: `npm run build`
   - **Output Directory**: `.next`

### Step 3: Environment Variables

Add in Vercel Dashboard (Settings → Environment Variables):

```env
# WordPress GraphQL Endpoint
NEXT_PUBLIC_WORDPRESS_API_URL=https://your-wordpress-site.com/graphql

# Revalidation Secret
REVALIDATION_SECRET=generate-a-secure-random-string-here

# Preview Secret (optional)
PREVIEW_SECRET=another-secure-random-string
```

Generate secure secrets:
```bash
openssl rand -base64 32
```

### Step 4: Configure Domains

1. Add custom domain in Vercel dashboard
2. Update DNS records:
   ```
   Type: A
   Name: @
   Value: 76.76.21.21

   Type: CNAME
   Name: www
   Value: cname.vercel-dns.com
   ```

### Step 5: Test Deployment

Visit your deployed site:
- Production: `https://your-domain.com`
- Preview: `https://your-project.vercel.app`

## Alternative: Netlify Deployment

### netlify.toml

```toml
[build]
  base = "frontend"
  command = "npm run build"
  publish = ".next"

[[plugins]]
  package = "@netlify/plugin-nextjs"

[build.environment]
  NEXT_PUBLIC_WORDPRESS_API_URL = "https://your-wordpress-site.com/graphql"
```

### Deploy

```bash
npm install -g netlify-cli
cd frontend
netlify init
netlify deploy --prod
```

## Alternative: Cloudflare Pages

### Deploy

1. Push to Git
2. Go to Cloudflare Dashboard → Pages
3. Connect repository
4. Configure:
   - **Framework preset**: Next.js
   - **Build command**: `npm run build`
   - **Build output directory**: `.next`

## n8n Deployment

### Option 1: n8n Cloud (Easiest)

1. Go to https://n8n.io/cloud
2. Sign up for account
3. Import workflows from `n8n-workflows/` directory
4. Configure credentials

### Option 2: Self-Hosted (Docker)

#### docker-compose.yml

```yaml
version: '3'

services:
  n8n:
    image: n8nio/n8n
    container_name: n8n
    restart: unless-stopped
    ports:
      - "5678:5678"
    environment:
      - N8N_BASIC_AUTH_ACTIVE=true
      - N8N_BASIC_AUTH_USER=admin
      - N8N_BASIC_AUTH_PASSWORD=your-secure-password
      - N8N_HOST=n8n.your-domain.com
      - N8N_PROTOCOL=https
      - NODE_ENV=production
    volumes:
      - n8n_data:/home/node/.n8n

volumes:
  n8n_data:
```

#### Deploy

```bash
docker-compose up -d
```

Access n8n at `http://localhost:5678`

### Option 3: Deploy to Render

1. Create new Web Service
2. Connect Docker image: `n8nio/n8n`
3. Set environment variables
4. Deploy

## Webhook Configuration

### WordPress → n8n

```php
// functions.php
function trigger_n8n_webhook($post_id, $post) {
    if ($post->post_status !== 'publish') return;

    wp_remote_post('https://your-n8n-instance.com/webhook/wordpress-update', [
        'body' => json_encode([
            'post_type' => $post->post_type,
            'post_name' => $post->post_name,
            'post_status' => $post->post_status,
        ]),
        'headers' => ['Content-Type' => 'application/json'],
    ]);
}
add_action('save_post', 'trigger_n8n_webhook', 10, 2);
```

### n8n → Vercel

Configure in n8n workflow:
```
URL: https://your-nextjs-site.com/api/revalidate?secret=YOUR_SECRET
Method: POST
Body: {"type": "post", "slug": "{{post_name}}"}
```

## Environment-Specific Configuration

### Development

```env
# .env.local
NEXT_PUBLIC_WORDPRESS_API_URL=http://localhost:8888/graphql
REVALIDATION_SECRET=dev-secret-123
```

### Staging

```env
# Vercel: staging environment
NEXT_PUBLIC_WORDPRESS_API_URL=https://staging-wp.com/graphql
REVALIDATION_SECRET=staging-secret-abc
```

### Production

```env
# Vercel: production environment
NEXT_PUBLIC_WORDPRESS_API_URL=https://production-wp.com/graphql
REVALIDATION_SECRET=prod-secret-xyz
```

## CI/CD Pipeline

### GitHub Actions

```yaml
# .github/workflows/deploy.yml
name: Deploy to Production

on:
  push:
    branches: [main]

jobs:
  deploy:
    runs-on: ubuntu-latest

    steps:
      - uses: actions/checkout@v3

      - name: Setup Node.js
        uses: actions/setup-node@v3
        with:
          node-version: '18'

      - name: Install dependencies
        run: |
          cd frontend
          npm ci

      - name: Generate GraphQL types
        run: |
          cd frontend
          npm run codegen
        env:
          NEXT_PUBLIC_WORDPRESS_API_URL: ${{ secrets.WORDPRESS_API_URL }}

      - name: Build
        run: |
          cd frontend
          npm run build

      - name: Deploy to Vercel
        uses: amondnet/vercel-action@v20
        with:
          vercel-token: ${{ secrets.VERCEL_TOKEN }}
          vercel-org-id: ${{ secrets.VERCEL_ORG_ID }}
          vercel-project-id: ${{ secrets.VERCEL_PROJECT_ID }}
          vercel-args: '--prod'
          working-directory: ./frontend
```

## Monitoring & Analytics

### Vercel Analytics

Add to layout:

```typescript
// app/layout.tsx
import { Analytics } from '@vercel/analytics/react';

export default function RootLayout({ children }) {
  return (
    <html>
      <body>
        {children}
        <Analytics />
      </body>
    </html>
  );
}
```

### Error Tracking (Sentry)

```bash
npm install @sentry/nextjs
```

```typescript
// sentry.client.config.ts
import * as Sentry from '@sentry/nextjs';

Sentry.init({
  dsn: process.env.NEXT_PUBLIC_SENTRY_DSN,
  tracesSampleRate: 1.0,
});
```

## Performance Optimization

### Image Optimization

Configure in `next.config.js`:

```javascript
module.exports = {
  images: {
    remotePatterns: [
      {
        protocol: 'https',
        hostname: 'your-wordpress-site.com',
      },
    ],
    formats: ['image/avif', 'image/webp'],
  },
};
```

### Caching Strategy

```typescript
// Set revalidation times based on content freshness
export const revalidate = 3600; // 1 hour for blog posts
export const revalidate = 86400; // 24 hours for pages
export const revalidate = 300; // 5 minutes for homepage
```

## Deployment Checklist

### Pre-Deployment

- [ ] WordPress plugins installed and configured
- [ ] GraphQL endpoint accessible
- [ ] Environment variables set
- [ ] Custom domains configured
- [ ] SSL certificates active

### Post-Deployment

- [ ] Test homepage loads
- [ ] Test blog posts load
- [ ] Test images display
- [ ] Test revalidation webhook
- [ ] Test n8n workflows
- [ ] Verify analytics tracking
- [ ] Check mobile responsiveness
- [ ] Test SEO metadata

## Troubleshooting

### Build Fails

**Error: Cannot fetch GraphQL schema**

Solution: Check WordPress is accessible during build:
```javascript
// next.config.js
module.exports = {
  typescript: {
    ignoreBuildErrors: true, // Temporarily
  },
};
```

### Revalidation Not Working

Check:
1. Webhook URL is correct
2. Secret matches
3. Vercel logs for errors
4. n8n execution logs

### Images Not Loading

Check:
1. WordPress images are publicly accessible
2. `next.config.js` has correct remote patterns
3. Image URLs are HTTPS

## Scaling Considerations

### High Traffic

- Enable Vercel Edge Network
- Use Cloudflare CDN
- Implement Redis caching for WordPress
- Upgrade WordPress hosting

### Multiple Sites

- Use Vercel monorepo
- Share components across projects
- Centralize n8n workflows

## Resources

- [Vercel Documentation](https://vercel.com/docs)
- [Next.js Deployment](https://nextjs.org/docs/deployment)
- [n8n Self-Hosting](https://docs.n8n.io/hosting/)
- [WordPress Performance](https://wordpress.org/support/article/optimization/)
