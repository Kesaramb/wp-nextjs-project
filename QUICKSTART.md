# Quick Start Guide

Get your headless WordPress + Next.js project running in 30 minutes.

## Prerequisites

- Node.js 18+ installed
- WordPress instance (or local setup)
- Git
- Code editor (VS Code recommended)

## Step 1: WordPress Setup (15 minutes)

### Install WordPress

Choose one:
- **Local development**: Use [Local by Flywheel](https://localwp.com/)
- **Cloud hosting**: Use Kinsta, WP Engine, or Render

### Install Required Plugins

```bash
wp plugin install wp-graphql --activate
wp plugin install headless-mode --activate
```

Or manually:
1. Download WPGraphQL: https://wordpress.org/plugins/wp-graphql/
2. Download Headless Mode: https://wordpress.org/plugins/headless-mode/
3. Upload and activate both in WordPress admin

### Configure WordPress

1. Go to **Settings → Permalinks**
2. Choose any option except "Plain" (e.g., "Post name")
3. Click **Save Changes**

4. Go to **GraphQL → Settings**
5. Enable **Public Introspection** (for development)

### Test GraphQL

Visit: `http://your-wordpress-site.local/graphql`

Try this query:
```graphql
query {
  posts(first: 5) {
    nodes {
      id
      title
      slug
    }
  }
}
```

## Step 2: Next.js Setup (10 minutes)

### Install Dependencies

```bash
cd "WP+NextJS Project/frontend"
npm install
```

### Configure Environment

```bash
cp .env.example .env.local
```

Edit `.env.local`:
```env
NEXT_PUBLIC_WORDPRESS_API_URL=http://your-wordpress-site.local/graphql
REVALIDATION_SECRET=my-secret-123
```

### Generate GraphQL Types

```bash
npm run codegen
```

This creates `types/graphql.ts` with all your WordPress types.

### Start Development Server

```bash
npm run dev
```

Visit: http://localhost:3000

## Step 3: Create Your First Post (5 minutes)

### In WordPress:

1. Go to **Posts → Add New**
2. Title: "My First Headless Post"
3. Add some content
4. Add a featured image (optional)
5. Click **Publish**

### In Your Browser:

1. Visit http://localhost:3000/blog
2. See your post listed!
3. Click to view the full post

## Step 4: Deploy (Optional, 10 minutes)

### Deploy to Vercel

```bash
# Install Vercel CLI
npm install -g vercel

# Deploy
cd frontend
vercel
```

Follow prompts and add environment variables when asked.

## Common Issues

### GraphQL endpoint not found

**Problem:** Can't connect to WordPress GraphQL

**Solution:**
1. Check WordPress permalinks are not "Plain"
2. Verify WPGraphQL plugin is activated
3. Test endpoint in browser: `your-wp-site.com/graphql`

### Images not loading

**Problem:** Next.js can't load WordPress images

**Solution:** Add to `next.config.js`:
```javascript
module.exports = {
  images: {
    remotePatterns: [
      {
        protocol: 'http',
        hostname: 'your-wordpress-site.local',
      },
    ],
  },
};
```

### Build fails

**Problem:** `npm run build` fails

**Solution:**
```bash
# Delete .next folder and try again
rm -rf .next
npm run build
```

## Next Steps

Now that you're running:

1. **Customize Design**
   - Edit `app/blog/page.tsx` for blog listing
   - Edit `app/blog/[slug]/page.tsx` for individual posts
   - Modify Tailwind classes in components

2. **Add Custom Post Types**
   - See `wordpress-config/functions-example.php`
   - Add to WordPress, then update GraphQL queries

3. **Set Up Automation**
   - Install n8n (see `docs/AUTOMATION.md`)
   - Import workflows from `n8n-workflows/`

4. **Deploy to Production**
   - See `docs/DEPLOYMENT.md` for full guide
   - Set up proper hosting for WordPress
   - Deploy Next.js to Vercel

## Project Structure

```
WP+NextJS Project/
├── frontend/              # Your Next.js app (start here)
├── wordpress-config/      # WordPress setup guides
├── n8n-workflows/        # Automation templates
└── docs/                 # Detailed documentation
```

## Learning Resources

- **Frontend Development**: See `docs/FRONTEND.md`
- **WordPress Configuration**: See `wordpress-config/SETUP.md`
- **GraphQL Types**: See `docs/GRAPHQL-CODEGEN.md`
- **Deployment**: See `docs/DEPLOYMENT.md`
- **Automation**: See `docs/AUTOMATION.md`

## Getting Help

- Next.js: https://nextjs.org/docs
- WPGraphQL: https://www.wpgraphql.com/docs
- n8n: https://docs.n8n.io

## Philosophy

Remember:
- WordPress = Content warehouse (data only)
- Next.js = Your actual website (design + logic)
- n8n = Automation glue (connects everything)

Your editors input clean, structured data in WordPress. You build beautiful, fast experiences in Next.js.

---

**Ready to build? Start editing `frontend/app/page.tsx`!**
