# Headless WordPress + Next.js Project

A modern headless CMS architecture using WordPress as a content backend with Next.js frontend and n8n for automation.

## Architecture Overview

```
Editors → WordPress (headless, private)
             ↓ WPGraphQL (+ ACF)
          API Layer (GraphQL)
             ↓
       Next.js (ISR/SSR on Vercel/Edge)
             ↓
    Webhooks / Rebuild triggers
             ↓
         n8n (automations)
```

## Project Structure

```
WP+NextJS Project/
├── frontend/                 # Next.js application
│   ├── src/
│   │   ├── app/             # App router pages
│   │   ├── components/      # React components
│   │   ├── lib/             # Utilities and GraphQL client
│   │   └── types/           # TypeScript types
│   └── public/              # Static assets
├── wordpress-config/        # WordPress setup documentation
├── n8n-workflows/          # Automation workflow templates
└── docs/                   # Project documentation
```

## Tech Stack

### WordPress Layer (Backend)
- **Hosting**: Kinsta / WP Engine / Render
- **Content Structure**: Custom Post Types + ACF (Advanced Custom Fields)
- **API**: WPGraphQL plugin
- **Security**: Private/whitelisted access

### Next.js Layer (Frontend)
- **Framework**: Next.js 14+ with App Router
- **Language**: TypeScript
- **Styling**: Tailwind CSS
- **Deployment**: Vercel Edge
- **Data Fetching**: ISR + On-Demand Revalidation

### Automation Layer
- **Platform**: n8n (self-hosted or cloud)
- **Functions**:
  - Webhook handling for content updates
  - Vercel rebuild triggers
  - Social media posting (Facebook/Instagram)
  - Cache invalidation
  - Status notifications

## Getting Started

### Prerequisites
- Node.js 18+
- WordPress instance with WPGraphQL installed
- Vercel account (for deployment)
- n8n instance (optional, for automation)

### Quick Start

1. **Set up WordPress**
   - Follow instructions in `wordpress-config/SETUP.md`

2. **Install and run Next.js frontend**
   ```bash
   cd frontend
   npm install
   cp .env.example .env.local
   # Edit .env.local with your WordPress GraphQL endpoint
   npm run dev
   ```

3. **Deploy to Vercel**
   ```bash
   vercel
   ```

4. **Set up n8n workflows** (optional)
   - Import workflows from `n8n-workflows/` directory

## Key Features

- **Content as Data**: WordPress is a pure data warehouse
- **No Page Builders**: Clean, structured content fields only
- **Type Safety**: Full TypeScript support with generated types
- **Performance**: ISR + Edge caching for optimal speed
- **Automation**: Automatic rebuilds and social media posting
- **Preview Mode**: Draft content preview before publishing

## Development Workflow

1. Editors create/update content in WordPress
2. Content is exposed via WPGraphQL API
3. Next.js fetches and renders content
4. Webhook triggers revalidation on content change
5. n8n handles automation (socials, notifications, etc.)

## Documentation

- [WordPress Setup Guide](./wordpress-config/SETUP.md)
- [Next.js Development Guide](./docs/FRONTEND.md)
- [n8n Automation Workflows](./docs/AUTOMATION.md)
- [Deployment Guide](./docs/DEPLOYMENT.md)

## Philosophy

WordPress becomes one of several "content inputs" — not the whole engine. Your sites become **apps**, not "WordPress sites."
