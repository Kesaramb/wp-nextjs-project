# Sprint 2 - Planning & Backlog

**Sprint Theme:** Production-Ready CMS Integration
**Sprint Duration:** TBD
**Sprint Goal:** Build enterprise-grade WordPress-Next.js integration with SEO, dynamic routing, preview capabilities, and on-demand revalidation

---

## 🎯 Sprint Objectives

### Primary Goals
1. ✅ Implement SEO automation (`robots.txt`, `sitemap.xml`)
2. ✅ Build dynamic routing system with catch-all routes
3. ✅ Create middleware for redirect management
4. ✅ Implement draft/preview mode with JWT authentication
5. ✅ Build on-demand cache revalidation system
6. ✅ Create WordPress companion theme
7. ✅ Add dynamic 404 handling

### Success Criteria
- [ ] All WordPress pages render via catch-all route
- [ ] Sitemap auto-generates from WordPress content
- [ ] Robots.txt serves from WordPress settings
- [ ] Preview/draft mode works with authentication
- [ ] Cache invalidates on WordPress publish
- [ ] Redirects work via middleware
- [ ] Custom 404 page editable in WordPress

---

## 📋 Backlog Items

### Epic 1: SEO Automation

#### Story 1.1: Dynamic Robots.txt
**Priority:** HIGH
**Effort:** 2 points
**Value:** SEO Foundation

**Description:**
As a site owner, I want my robots.txt to be automatically generated from WordPress settings so that search engines can properly crawl my site.

**Acceptance Criteria:**
- [ ] `app/robots.ts` route created
- [ ] Fetches robots.txt rules from WordPress API
- [ ] Serves at `/robots.txt`
- [ ] Supports custom WordPress meta fields for crawl rules
- [ ] Fallback to sensible defaults if WordPress has no config

**Technical Tasks:**
- [ ] Create GraphQL query for robots settings
- [ ] Implement `app/robots.ts` with dynamic generation
- [ ] Add WordPress ACF fields for robots configuration
- [ ] Test with Google Search Console

**Dependencies:** None

---

#### Story 1.2: Auto-Generated Sitemap
**Priority:** HIGH
**Effort:** 5 points
**Value:** SEO Critical

**Description:**
As a site owner, I want an automatically generated sitemap that includes all published content so that search engines can discover all my pages.

**Acceptance Criteria:**
- [ ] `app/sitemap.ts` route created
- [ ] Fetches all published posts, pages, custom post types
- [ ] Generates valid XML sitemap
- [ ] Serves at `/sitemap.xml`
- [ ] Includes lastmod, changefreq, priority
- [ ] Supports multiple sitemaps for large sites (sitemap index)
- [ ] Caches sitemap with ISR

**Technical Tasks:**
- [ ] Create GraphQL query for all content URLs
- [ ] Implement `app/sitemap.ts` with dynamic generation
- [ ] Add lastmod date from WordPress
- [ ] Calculate priority based on content type
- [ ] Test with Google Search Console
- [ ] Add sitemap index support for 50k+ URLs

**Dependencies:** None

---

### Epic 2: Dynamic Routing System

#### Story 2.1: Catch-All Route Implementation
**Priority:** CRITICAL
**Effort:** 8 points
**Value:** Core Functionality

**Description:**
As a developer, I want all WordPress pages to render through a catch-all route so that any page created in WordPress automatically works in Next.js.

**Acceptance Criteria:**
- [ ] `app/[[...slug]]/page.tsx` created
- [ ] Fetches content based on URL slug
- [ ] Determines ContentType (page, post, CPT)
- [ ] Renders appropriate component per type
- [ ] Handles nested paths (e.g., `/parent/child`)
- [ ] Generates static params for ISR
- [ ] Falls back to 404 for non-existent slugs

**Technical Tasks:**
- [ ] Create catch-all route file
- [ ] Build ContentType detection logic
- [ ] Create component mapping (Page → PageComponent, Post → PostComponent)
- [ ] Implement `generateStaticParams()` for ISR
- [ ] Add GraphQL query for content by URI
- [ ] Handle hierarchical pages
- [ ] Test with various URL structures

**Dependencies:** GraphQL queries for content

---

#### Story 2.2: Redirect Middleware
**Priority:** HIGH
**Effort:** 3 points
**Value:** User Experience

**Description:**
As a site admin, I want to manage redirects in WordPress that automatically apply in Next.js so that I can maintain SEO when URLs change.

**Acceptance Criteria:**
- [ ] `middleware.ts` created in root
- [ ] Checks incoming path against WordPress redirects
- [ ] Performs 301/302 redirects as configured
- [ ] Caches redirect rules for performance
- [ ] Supports wildcard redirects
- [ ] Logs redirect usage for analytics

**Technical Tasks:**
- [ ] Create middleware.ts file
- [ ] Build GraphQL query for redirects (or REST endpoint)
- [ ] Implement redirect matching logic
- [ ] Add caching layer for redirects
- [ ] Support regex patterns
- [ ] Add redirect management in WordPress (plugin or ACF)

**Dependencies:** WordPress redirect storage mechanism

---

### Epic 3: Draft & Preview Mode

#### Story 3.1: JWT Authentication Setup
**Priority:** HIGH
**Effort:** 3 points
**Value:** Security Foundation

**Description:**
As a WordPress editor, I want secure authentication so that I can preview draft content without exposing it publicly.

**Acceptance Criteria:**
- [ ] WPGraphQL JWT Authentication plugin installed
- [ ] JWT secret configured in wp-config.php
- [ ] Login endpoint working
- [ ] Token refresh implemented
- [ ] Secure token storage in Next.js

**Technical Tasks:**
- [ ] Install WPGraphQL JWT Authentication plugin
- [ ] Configure JWT secret in WordPress
- [ ] Create login API route in Next.js
- [ ] Implement token storage (httpOnly cookies)
- [ ] Add token refresh logic
- [ ] Test authentication flow

**Dependencies:** WPGraphQL JWT Authentication plugin

---

#### Story 3.2: Draft Preview Mode
**Priority:** HIGH
**Effort:** 5 points
**Value:** Editor Experience

**Description:**
As a content editor, I want to preview draft posts before publishing so that I can see exactly how they'll look on the live site.

**Acceptance Criteria:**
- [ ] Preview link in WordPress opens Next.js preview
- [ ] Draft content fetches with authentication
- [ ] Preview mode shows "PREVIEW" banner
- [ ] Exit preview button returns to normal mode
- [ ] Draft changes visible immediately
- [ ] Works for posts, pages, and CPTs

**Technical Tasks:**
- [ ] Create `app/api/draft/route.ts` endpoint
- [ ] Implement Next.js Draft Mode
- [ ] Add authentication check in draft route
- [ ] Modify GraphQL queries to include drafts when authenticated
- [ ] Create preview banner component
- [ ] Add "Exit Preview" functionality
- [ ] Configure WordPress preview links to point to Next.js

**Dependencies:** JWT Authentication (Story 3.1)

---

### Epic 4: Cache Revalidation

#### Story 4.1: On-Demand Revalidation API
**Priority:** CRITICAL
**Effort:** 5 points
**Value:** Performance + Freshness

**Description:**
As a content editor, I want the site to update immediately when I publish content so that changes are live without waiting for cache expiration.

**Acceptance Criteria:**
- [ ] `app/api/revalidate/route.ts` created
- [ ] Accepts webhook from WordPress
- [ ] Validates secret token
- [ ] Revalidates specific paths
- [ ] Revalidates related paths (e.g., blog index when post published)
- [ ] Returns success/error status
- [ ] Logs revalidation events

**Technical Tasks:**
- [ ] Create revalidate API route
- [ ] Implement path revalidation logic
- [ ] Add secret validation
- [ ] Handle multiple path revalidation
- [ ] Add error handling and logging
- [ ] Test with WordPress webhook

**Dependencies:** None

---

#### Story 4.2: WordPress Companion Theme
**Priority:** HIGH
**Effort:** 8 points
**Value:** CMS Integration

**Description:**
As a site admin, I want a WordPress theme that integrates with Next.js so that cache revalidation, preview links, and other features work automatically.

**Acceptance Criteria:**
- [ ] Minimal WordPress theme created
- [ ] Sends webhook on post publish/update
- [ ] Sends webhook on post delete
- [ ] Rewrites preview links to Next.js
- [ ] Rewrites post permalinks to Next.js
- [ ] Adds "Preview in Next.js" button to editor
- [ ] Configurable Next.js URL in theme settings

**Technical Tasks:**
- [ ] Create WordPress theme structure
- [ ] Implement webhook sender on publish/update
- [ ] Add permalink rewrite functions
- [ ] Create preview link rewrite
- [ ] Add admin settings page
- [ ] Implement "View in Next.js" link
- [ ] Package theme for distribution

**Dependencies:** Revalidation API (Story 4.1)

**Files to Create:**
```
wordpress-theme/
├── style.css
├── functions.php
├── inc/
│   ├── revalidation.php
│   ├── preview-links.php
│   ├── permalink-rewrite.php
│   └── admin-settings.php
└── README.md
```

---

### Epic 5: Error Handling

#### Story 5.1: Dynamic 404 Page
**Priority:** MEDIUM
**Effort:** 3 points
**Value:** User Experience

**Description:**
As a site owner, I want a custom 404 page that I can edit in WordPress so that users get a branded experience when they visit non-existent pages.

**Acceptance Criteria:**
- [ ] `app/not-found.tsx` created
- [ ] Fetches 404 page content from WordPress
- [ ] Uses page with slug "not-found"
- [ ] Renders with same layout as other pages
- [ ] Shows helpful navigation back to site
- [ ] Tracks 404s for SEO monitoring

**Technical Tasks:**
- [ ] Create not-found.tsx file
- [ ] Add GraphQL query for "not-found" page
- [ ] Create 404 page in WordPress
- [ ] Implement component rendering
- [ ] Add navigation breadcrumbs
- [ ] Test 404 handling

**Dependencies:** Catch-all route (Story 2.1)

---

### Epic 6: Type Safety & DX

#### Story 6.1: Automatic Type Generation
**Priority:** HIGH
**Effort:** 2 points
**Value:** Developer Experience

**Description:**
As a developer, I want TypeScript types to auto-generate from my WordPress schema so that I have type safety for all CMS content.

**Acceptance Criteria:**
- [ ] `codegen.ts` configuration created
- [ ] Types generate from WordPress GraphQL schema
- [ ] Types include all custom fields (ACF)
- [ ] `npm run codegen` updates types
- [ ] Types include custom post types
- [ ] CI/CD runs codegen on deploy

**Technical Tasks:**
- [ ] Create codegen.ts config file
- [ ] Configure for WordPress schema
- [ ] Add ACF type generation
- [ ] Update package.json scripts
- [ ] Add to CI/CD pipeline
- [ ] Document usage

**Dependencies:** None (already partially implemented)

---

## 🗓️ Sprint Timeline

### Week 1: Foundation
**Focus:** SEO & Routing
- [ ] Story 1.1: Robots.txt (Day 1-2)
- [ ] Story 1.2: Sitemap (Day 2-4)
- [ ] Story 2.1: Catch-all route (Day 4-7)

### Week 2: Middleware & Preview
**Focus:** Redirects & Draft Mode
- [ ] Story 2.2: Redirect middleware (Day 1-2)
- [ ] Story 3.1: JWT Authentication (Day 3-4)
- [ ] Story 3.2: Draft Preview (Day 4-7)

### Week 3: Revalidation & Polish
**Focus:** Cache & Theme
- [ ] Story 4.1: Revalidation API (Day 1-3)
- [ ] Story 4.2: WordPress theme (Day 3-6)
- [ ] Story 5.1: 404 handling (Day 6-7)

### Week 4: Testing & Documentation
**Focus:** Quality & Docs
- [ ] Story 6.1: Type generation
- [ ] Integration testing
- [ ] Documentation
- [ ] Sprint retrospective

---

## 📊 Story Points Summary

| Epic | Stories | Points | Priority |
|------|---------|--------|----------|
| Epic 1: SEO | 2 | 7 | HIGH |
| Epic 2: Routing | 2 | 11 | CRITICAL |
| Epic 3: Preview | 2 | 8 | HIGH |
| Epic 4: Cache | 2 | 13 | CRITICAL |
| Epic 5: Errors | 1 | 3 | MEDIUM |
| Epic 6: Types | 1 | 2 | HIGH |
| **TOTAL** | **10** | **44** | - |

**Velocity Estimate:** 44 points over 3-4 weeks

---

## 🔧 Technical Architecture

### New Files to Create

```
frontend/
├── app/
│   ├── robots.ts                    # Story 1.1
│   ├── sitemap.ts                   # Story 1.2
│   ├── [[...slug]]/
│   │   └── page.tsx                 # Story 2.1 (CRITICAL)
│   ├── not-found.tsx                # Story 5.1
│   └── api/
│       ├── draft/
│       │   └── route.ts             # Story 3.2
│       └── revalidate/
│           └── route.ts             # Story 4.1
├── middleware.ts                    # Story 2.2
├── lib/
│   ├── auth/
│   │   ├── jwt.ts                   # Story 3.1
│   │   └── wordpress-auth.ts        # Story 3.1
│   ├── redirects/
│   │   └── redirect-manager.ts     # Story 2.2
│   └── content/
│       └── content-type-mapper.ts   # Story 2.1
└── codegen.ts                       # Story 6.1 (enhance)

wordpress-theme/                      # Story 4.2
├── style.css
├── functions.php
├── inc/
│   ├── revalidation.php
│   ├── preview-links.php
│   ├── permalink-rewrite.php
│   └── admin-settings.php
└── README.md
```

---

## 📝 GraphQL Queries Needed

### For Catch-All Route
```graphql
query GetContentByURI($uri: String!) {
  nodeByUri(uri: $uri) {
    __typename
    ... on Post {
      id
      title
      content
      date
      # ... post fields
    }
    ... on Page {
      id
      title
      content
      # ... page fields
    }
    ... on CustomPostType {
      # ... CPT fields
    }
  }
}
```

### For Sitemap
```graphql
query GetAllURIs {
  posts(first: 10000) {
    nodes {
      uri
      modified
    }
  }
  pages(first: 10000) {
    nodes {
      uri
      modified
    }
  }
  # ... other post types
}
```

### For Redirects
```graphql
query GetRedirects {
  redirects {
    nodes {
      from
      to
      type # 301 or 302
    }
  }
}
```

### For Draft Preview
```graphql
query GetDraftByID($id: ID!) {
  post(id: $id, idType: DATABASE_ID, asPreview: true) {
    id
    title
    content
    status
    # ... fields
  }
}
```

---

## 🔌 WordPress Plugins Required

### New Plugins for Sprint 2
1. **WPGraphQL JWT Authentication**
   - Purpose: Secure preview authentication
   - Story: 3.1
   - Install: `wp plugin install wp-graphql-jwt-authentication --activate`

2. **Redirection** (Optional)
   - Purpose: Manage redirects in WordPress UI
   - Story: 2.2
   - Install: `wp plugin install redirection --activate`
   - Alternative: Build custom ACF solution

### Existing Plugins (Sprint 1)
- WPGraphQL
- Headless Mode
- Advanced Custom Fields
- WPGraphQL for ACF

---

## 🎯 Definition of Done

### Story DoD
- [ ] Code complete and peer reviewed
- [ ] TypeScript types defined
- [ ] Error handling implemented
- [ ] Documentation updated
- [ ] Manually tested
- [ ] No console errors
- [ ] Works in dev and production builds

### Epic DoD
- [ ] All stories complete
- [ ] Integration tested
- [ ] Documentation complete
- [ ] Demo prepared
- [ ] Performance acceptable

### Sprint DoD
- [ ] All epics complete
- [ ] No critical bugs
- [ ] Documentation comprehensive
- [ ] Stakeholder demo completed
- [ ] Retrospective conducted
- [ ] Next sprint planned

---

## ⚠️ Risks & Mitigation

### Risk 1: JWT Authentication Complexity
**Probability:** Medium
**Impact:** High
**Mitigation:**
- Start with JWT auth early (Week 2)
- Follow official WPGraphQL JWT docs
- Test thoroughly before preview implementation

### Risk 2: Catch-All Route Breaking Existing Routes
**Probability:** Medium
**Impact:** Critical
**Mitigation:**
- Use `[[...slug]]` (optional catch-all) not `[...slug]`
- Test all existing routes after implementation
- Keep existing routes (blog, builder) outside catch-all

### Risk 3: WordPress Theme Development Scope
**Probability:** High
**Impact:** Medium
**Mitigation:**
- Keep theme minimal (functions.php only)
- Focus on core features (webhooks, rewrites)
- Use existing theme as parent if needed

### Risk 4: Large Sitemap Performance
**Probability:** Low
**Impact:** Medium
**Mitigation:**
- Implement sitemap index for 50k+ URLs
- Use GraphQL pagination
- Cache sitemap with long TTL

### Risk 5: Redirect Middleware Performance
**Probability:** Medium
**Impact:** High
**Mitigation:**
- Cache redirects in memory
- Use edge middleware if possible
- Limit redirect check to specific paths

---

## 📈 Success Metrics

### Performance Metrics
- [ ] Time to Interactive (TTI) < 3s
- [ ] Lighthouse score > 90
- [ ] Sitemap generation < 5s
- [ ] Middleware overhead < 50ms

### Functional Metrics
- [ ] 100% of WordPress pages render
- [ ] 100% of redirects work
- [ ] Draft preview works for all content types
- [ ] Cache invalidates within 5s of publish

### Quality Metrics
- [ ] Zero TypeScript errors
- [ ] Zero console errors
- [ ] All stories meet DoD
- [ ] Documentation complete

---

## 🎓 Learning Objectives

### Technical Skills
- Next.js middleware patterns
- JWT authentication flows
- Dynamic route generation
- WordPress theme development
- Cache invalidation strategies

### Domain Knowledge
- SEO best practices (robots.txt, sitemap)
- Headless CMS architecture patterns
- Preview/draft workflows
- Redirect management

---

## 📚 Resources & References

### Next.js Documentation
- [Middleware](https://nextjs.org/docs/app/building-your-application/routing/middleware)
- [Dynamic Routes](https://nextjs.org/docs/app/building-your-application/routing/dynamic-routes)
- [Draft Mode](https://nextjs.org/docs/app/building-your-application/configuring/draft-mode)
- [Revalidation](https://nextjs.org/docs/app/building-your-application/data-fetching/fetching-caching-and-revalidating#revalidating-data)
- [robots.txt](https://nextjs.org/docs/app/api-reference/file-conventions/metadata/robots)
- [sitemap.xml](https://nextjs.org/docs/app/api-reference/file-conventions/metadata/sitemap)

### WordPress Documentation
- [WPGraphQL JWT Auth](https://github.com/wp-graphql/wp-graphql-jwt-authentication)
- [WordPress Theme Development](https://developer.wordpress.org/themes/)
- [Plugin API Hooks](https://developer.wordpress.org/reference/hooks/)

### Example Projects
- [Faust.js](https://faustjs.org/) - WordPress Next.js framework
- [Next.js Commerce](https://vercel.com/templates/next.js/nextjs-commerce) - For reference

---

## 🚀 Sprint Kickoff Checklist

### Before Sprint Starts
- [ ] Review this backlog with stakeholders
- [ ] Prioritize stories if needed
- [ ] Assign story points
- [ ] Set up development environment
- [ ] Install required WordPress plugins
- [ ] Create WordPress test content
- [ ] Set sprint timeline

### Day 1 (Sprint Kickoff)
- [ ] Sprint planning meeting
- [ ] Review DoD
- [ ] Assign stories to developers
- [ ] Set up project board (Jira/GitHub)
- [ ] Create feature branches
- [ ] Start Story 1.1 (robots.txt)

---

## 📞 Stakeholder Communication

### Weekly Updates
- **Monday:** Sprint progress review
- **Wednesday:** Demo of completed stories
- **Friday:** Week retrospective, next week planning

### Demos
- Week 1: SEO features (robots.txt, sitemap)
- Week 2: Preview mode working demo
- Week 3: Full revalidation + WordPress theme
- Week 4: End-to-end demo of all features

---

## 🎯 Next Steps

1. **Review this plan** with stakeholders
2. **Refine estimates** based on team capacity
3. **Set sprint dates** and timeline
4. **Assign stories** to developers
5. **Kick off Sprint 2!**

---

**Sprint 2 Status:** 📋 PLANNED - Ready for Kickoff
**Estimated Duration:** 3-4 weeks
**Total Story Points:** 44
**Expected Outcome:** Production-ready WordPress-Next.js integration

---

**Let's build something amazing! 🚀**
