# GraphQL Code Generation Guide

Automatically generate TypeScript types from your WordPress GraphQL schema.

## Overview

GraphQL Code Generator analyzes your WordPress GraphQL API and generates:
- TypeScript types for all WordPress data
- Type-safe query/mutation functions
- Auto-completion in your IDE
- Compile-time type checking

## Setup

The project is already configured with:
- `codegen.yml` - Configuration file
- `graphql-codegen` packages installed
- `npm run codegen` script ready

## Usage

### 1. Set Your WordPress URL

Make sure `.env.local` has your WordPress GraphQL endpoint:

```env
NEXT_PUBLIC_WORDPRESS_API_URL=https://your-wordpress-site.com/graphql
```

### 2. Run Code Generation

```bash
cd frontend
npm run codegen
```

This will:
1. Fetch your WordPress GraphQL schema
2. Analyze your queries in `lib/graphql/**/*.ts`
3. Generate `types/graphql.ts` with all types

### 3. Use Generated Types

```typescript
import { GetAllPostsQuery, Post } from '@/types/graphql';
import { getAllPosts } from '@/lib/graphql/fetchers';

// Fully typed!
const posts: GetAllPostsQuery['posts']['nodes'] = await getAllPosts();

posts.forEach((post: Post) => {
  console.log(post.title); // Auto-complete works!
});
```

## Configuration

### codegen.yml

```yaml
overwrite: true
schema: "${NEXT_PUBLIC_WORDPRESS_API_URL}"
documents: "lib/graphql/**/*.ts"
generates:
  types/graphql.ts:
    plugins:
      - "typescript"
      - "typescript-operations"
      - "typescript-graphql-request"
    config:
      skipTypename: false
      withHooks: false
      withHOC: false
      withComponent: false
      avoidOptionals: false
      maybeValue: T | null
```

## Generated Types

After running `npm run codegen`, you'll have types like:

```typescript
// types/graphql.ts

export type Post = {
  __typename?: 'Post';
  id: Scalars['ID'];
  title?: Maybe<Scalars['String']>;
  content?: Maybe<Scalars['String']>;
  slug?: Maybe<Scalars['String']>;
  date?: Maybe<Scalars['String']>;
  featuredImage?: Maybe<NodeWithFeaturedImageToMediaItemConnectionEdge>;
  author?: Maybe<NodeWithAuthorToUserConnectionEdge>;
  categories?: Maybe<PostToCategoryConnection>;
};

export type GetAllPostsQuery = {
  __typename?: 'RootQuery';
  posts?: Maybe<RootQueryToPostConnection>;
};

// And many more...
```

## Custom Post Types

### Add Custom Post Type Query

1. Create query in `lib/graphql/queries.ts`:

```typescript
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
          technologies
        }
        featuredImage {
          node {
            sourceUrl
          }
        }
      }
    }
  }
`;
```

2. Run codegen:

```bash
npm run codegen
```

3. Use generated types:

```typescript
import { GetPortfolioItemsQuery, PortfolioItem } from '@/types/graphql';

export async function getPortfolioItems(): Promise<PortfolioItem[]> {
  const data = await graphqlClient.request<GetPortfolioItemsQuery>(
    GET_PORTFOLIO_ITEMS
  );
  return data.portfolioItems?.nodes || [];
}
```

## ACF Fields

### Query ACF Fields

```graphql
query GetPostWithACF($slug: ID!) {
  post(id: $slug, idType: SLUG) {
    id
    title

    # ACF fields
    customFields {
      heroImage {
        sourceUrl
        altText
      }
      readingTime
      featured
      relatedPosts {
        ... on Post {
          id
          title
          slug
        }
      }
    }
  }
}
```

Types will be generated automatically!

```typescript
type CustomFields = {
  heroImage?: MediaItem;
  readingTime?: number;
  featured?: boolean;
  relatedPosts?: Post[];
};
```

## Workflow

### Development Workflow

```bash
# 1. Add new custom fields in WordPress ACF
# 2. Write GraphQL query in lib/graphql/queries.ts
# 3. Generate types
npm run codegen

# 4. Use types in your components
# Auto-complete will show your new fields!
```

### Continuous Integration

Add to your CI/CD pipeline:

```yaml
# .github/workflows/ci.yml
- name: Generate GraphQL Types
  run: |
    cd frontend
    npm run codegen

- name: Type Check
  run: |
    cd frontend
    npm run build
```

## Troubleshooting

### Error: Cannot fetch schema

**Problem:** Can't connect to WordPress GraphQL endpoint

**Solutions:**
1. Check `.env.local` has correct URL
2. Ensure WordPress is accessible (not blocked by firewall)
3. Verify WPGraphQL plugin is active
4. Check WordPress permalinks are not "Plain"

### Error: Introspection is disabled

**Problem:** WordPress has introspection disabled

**Solution:**
Enable in WordPress:

```php
// functions.php
add_filter('graphql_introspection_enabled', '__return_true');
```

Or in WPGraphQL settings: Enable "Public Introspection"

### Types not updating

**Problem:** Changes in WordPress not reflected in types

**Solution:**
```bash
# Delete generated types and regenerate
rm types/graphql.ts
npm run codegen
```

## Advanced Configuration

### Multiple Schemas

Generate from multiple WordPress instances:

```yaml
# codegen.yml
overwrite: true
generates:
  types/graphql-prod.ts:
    schema: "https://production-wp.com/graphql"
    documents: "lib/graphql/**/*.ts"
    plugins:
      - "typescript"
      - "typescript-operations"

  types/graphql-staging.ts:
    schema: "https://staging-wp.com/graphql"
    documents: "lib/graphql/**/*.ts"
    plugins:
      - "typescript"
      - "typescript-operations"
```

### Custom Scalars

Map custom scalars to TypeScript types:

```yaml
config:
  scalars:
    DateTime: string
    JSON: any
    Upload: File
```

### Fragment Masking

Enable fragment masking for better type safety:

```yaml
config:
  fragmentMasking: true
```

## Best Practices

1. **Run codegen after WordPress changes** - Any time you add fields, run codegen
2. **Commit generated types** - Include `types/graphql.ts` in git
3. **Use specific types** - Avoid `any`, use generated types
4. **Query only what you need** - Smaller queries = faster generation
5. **Watch mode in development**:

```json
{
  "scripts": {
    "codegen:watch": "graphql-codegen --config codegen.yml --watch"
  }
}
```

## Resources

- [GraphQL Code Generator Docs](https://the-guild.dev/graphql/codegen)
- [WPGraphQL Schema](https://www.wpgraphql.com/docs/wpgraphql-schema)
- [TypeScript GraphQL Request Plugin](https://the-guild.dev/graphql/codegen/plugins/typescript/typescript-graphql-request)
