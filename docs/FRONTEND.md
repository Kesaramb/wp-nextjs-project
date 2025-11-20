# Frontend Development Guide

Complete guide to building with Next.js and headless WordPress.

## Architecture Overview

```
WordPress (GraphQL API)
    ↓
GraphQL Client (lib/graphql/client.ts)
    ↓
Data Fetchers (lib/graphql/fetchers.ts)
    ↓
Next.js Pages (app/**/*.tsx)
    ↓
React Components (components/**)
    ↓
User Browser
```

## Project Structure

```
frontend/
├── app/                          # Next.js App Router
│   ├── page.tsx                 # Homepage
│   ├── layout.tsx               # Root layout
│   ├── blog/
│   │   ├── page.tsx            # Blog listing
│   │   └── [slug]/page.tsx     # Dynamic blog post
│   └── api/
│       └── revalidate/
│           └── route.ts        # ISR webhook endpoint
├── components/                   # React components
│   ├── Header.tsx
│   ├── Footer.tsx
│   └── PostCard.tsx
├── lib/
│   └── graphql/
│       ├── client.ts           # GraphQL client
│       ├── queries.ts          # GraphQL queries
│       └── fetchers.ts         # Data fetching functions
├── types/
│   └── graphql.ts              # Generated TypeScript types
└── public/                      # Static assets
```

## Data Fetching

### Server Components (Recommended)

Use Server Components for most pages:

```typescript
// app/blog/page.tsx
import { getAllPosts } from '@/lib/graphql/fetchers';

export const revalidate = 3600; // Revalidate every hour

export default async function BlogPage() {
  const posts = await getAllPosts();

  return (
    <div>
      {posts.map(post => (
        <article key={post.id}>
          <h2>{post.title}</h2>
        </article>
      ))}
    </div>
  );
}
```

### Static Generation with Dynamic Params

```typescript
// app/blog/[slug]/page.tsx
import { getPostBySlug, getAllPostSlugs } from '@/lib/graphql/fetchers';

// Generate static params at build time
export async function generateStaticParams() {
  const slugs = await getAllPostSlugs();
  return slugs.map((slug: string) => ({ slug }));
}

export default async function PostPage({ params }: { params: { slug: string } }) {
  const post = await getPostBySlug(params.slug);
  return <article>{post.title}</article>;
}
```

### Client Components (When Needed)

For interactive features:

```typescript
'use client';

import { useState } from 'react';

export default function LikeButton({ postId }: { postId: string }) {
  const [likes, setLikes] = useState(0);

  return (
    <button onClick={() => setLikes(likes + 1)}>
      Like ({likes})
    </button>
  );
}
```

## Incremental Static Regeneration (ISR)

### Time-Based Revalidation

```typescript
// Revalidate every hour
export const revalidate = 3600;

// Revalidate every 5 minutes
export const revalidate = 300;

// Never revalidate (pure static)
export const revalidate = false;
```

### On-Demand Revalidation

Triggered by webhooks when WordPress content changes:

```typescript
// app/api/revalidate/route.ts
import { revalidatePath } from 'next/cache';
import { NextRequest, NextResponse } from 'next/server';

export async function POST(request: NextRequest) {
  const secret = request.nextUrl.searchParams.get('secret');

  if (secret !== process.env.REVALIDATION_SECRET) {
    return NextResponse.json({ message: 'Invalid token' }, { status: 401 });
  }

  const body = await request.json();
  const { type, slug } = body;

  // Revalidate specific paths
  if (type === 'post') {
    revalidatePath(`/blog/${slug}`);
    revalidatePath('/blog');
  }

  return NextResponse.json({ revalidated: true });
}
```

## Adding New Content Types

### 1. Create WordPress Custom Post Type

See `wordpress-config/functions-example.php`

### 2. Write GraphQL Query

```typescript
// lib/graphql/queries.ts
export const GET_PORTFOLIO_ITEMS = gql`
  query GetPortfolioItems {
    portfolioItems(first: 100) {
      nodes {
        id
        title
        slug
        customFields {
          projectUrl
          clientName
        }
      }
    }
  }
`;
```

### 3. Create Fetcher Function

```typescript
// lib/graphql/fetchers.ts
export async function getPortfolioItems() {
  const data: any = await graphqlClient.request(GET_PORTFOLIO_ITEMS);
  return data.portfolioItems.nodes;
}
```

### 4. Generate Types

```bash
npm run codegen
```

### 5. Create Page

```typescript
// app/portfolio/page.tsx
import { getPortfolioItems } from '@/lib/graphql/fetchers';

export default async function PortfolioPage() {
  const items = await getPortfolioItems();

  return (
    <div>
      {items.map(item => (
        <div key={item.id}>
          <h2>{item.title}</h2>
          <a href={item.customFields.projectUrl}>View Project</a>
        </div>
      ))}
    </div>
  );
}
```

## Image Optimization

### Using next/image

```typescript
import Image from 'next/image';

<Image
  src={post.featuredImage.node.sourceUrl}
  alt={post.featuredImage.node.altText}
  width={800}
  height={600}
  className="rounded-lg"
/>
```

### Remote Image Patterns

Configure in `next.config.js`:

```javascript
module.exports = {
  images: {
    remotePatterns: [
      {
        protocol: 'https',
        hostname: 'your-wordpress-site.com',
        pathname: '/wp-content/uploads/**',
      },
    ],
  },
};
```

## SEO & Metadata

### Generate Metadata

```typescript
import { Metadata } from 'next';
import { getPostBySlug } from '@/lib/graphql/fetchers';

export async function generateMetadata({
  params,
}: {
  params: { slug: string };
}): Promise<Metadata> {
  const post = await getPostBySlug(params.slug);

  return {
    title: post.seo?.title || post.title,
    description: post.seo?.metaDesc || post.excerpt,
    openGraph: {
      images: [post.seo?.opengraphImage?.sourceUrl || post.featuredImage?.node?.sourceUrl],
    },
  };
}
```

## Styling with Tailwind

### Utility Classes

```tsx
<article className="max-w-4xl mx-auto px-4 py-12">
  <h1 className="text-4xl font-bold mb-4">{post.title}</h1>
  <div className="prose prose-lg" dangerouslySetInnerHTML={{ __html: post.content }} />
</article>
```

### Custom Styles

```css
/* app/globals.css */
@tailwind base;
@tailwind components;
@tailwind utilities;

@layer components {
  .btn-primary {
    @apply bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700;
  }
}
```

## Component Organization

### Reusable Components

```typescript
// components/PostCard.tsx
import Link from 'next/link';
import Image from 'next/image';

interface PostCardProps {
  title: string;
  slug: string;
  excerpt: string;
  featuredImage?: {
    node: {
      sourceUrl: string;
      altText: string;
    };
  };
}

export default function PostCard({ title, slug, excerpt, featuredImage }: PostCardProps) {
  return (
    <article className="border rounded-lg overflow-hidden">
      {featuredImage && (
        <Image
          src={featuredImage.node.sourceUrl}
          alt={featuredImage.node.altText}
          width={400}
          height={250}
          className="w-full"
        />
      )}
      <div className="p-6">
        <h2 className="text-2xl font-bold mb-2">
          <Link href={`/blog/${slug}`}>{title}</Link>
        </h2>
        <div dangerouslySetInnerHTML={{ __html: excerpt }} />
      </div>
    </article>
  );
}
```

## Error Handling

### Not Found Page

```typescript
// app/blog/[slug]/not-found.tsx
export default function NotFound() {
  return (
    <div className="text-center py-12">
      <h1 className="text-4xl font-bold mb-4">Post Not Found</h1>
      <p>The post you're looking for doesn't exist.</p>
    </div>
  );
}
```

### Error Boundary

```typescript
// app/blog/[slug]/error.tsx
'use client';

export default function Error({
  error,
  reset,
}: {
  error: Error;
  reset: () => void;
}) {
  return (
    <div className="text-center py-12">
      <h1 className="text-4xl font-bold mb-4">Something went wrong!</h1>
      <button onClick={reset} className="btn-primary">
        Try again
      </button>
    </div>
  );
}
```

## Performance Best Practices

1. **Use Server Components by default** - Only use Client Components when needed
2. **Implement ISR** - Set appropriate revalidation times
3. **Optimize images** - Always use `next/image`
4. **Minimize GraphQL queries** - Only fetch fields you need
5. **Use caching** - Leverage Next.js caching strategies

## Development Workflow

```bash
# 1. Start Next.js dev server
npm run dev

# 2. Make changes to components/pages

# 3. If WordPress schema changes, regenerate types
npm run codegen

# 4. Test locally

# 5. Build and check for errors
npm run build

# 6. Deploy to Vercel
vercel
```

## Testing

### Type Checking

```bash
npm run build  # Also checks types
```

### Manual Testing Checklist

- [ ] Homepage loads
- [ ] Blog listing shows posts
- [ ] Individual posts load
- [ ] Images display correctly
- [ ] Links work
- [ ] SEO meta tags present
- [ ] Mobile responsive

## Resources

- [Next.js App Router Docs](https://nextjs.org/docs/app)
- [Server Components](https://nextjs.org/docs/app/building-your-application/rendering/server-components)
- [Data Fetching](https://nextjs.org/docs/app/building-your-application/data-fetching)
- [ISR](https://nextjs.org/docs/app/building-your-application/data-fetching/incremental-static-regeneration)
