# Sprint 2 - Visual Roadmap

## 🎯 Sprint Goal
**"Production-Ready CMS Integration with SEO, Routing & Preview Capabilities"**

---

## 📅 Sprint Timeline (3-4 Weeks)

```
┌─────────────────────────────────────────────────────────────────────┐
│                         SPRINT 2 ROADMAP                             │
└─────────────────────────────────────────────────────────────────────┘

WEEK 1: SEO & ROUTING FOUNDATION
├── Day 1-2:   🤖 Robots.txt (2 pts)
│              └─ app/robots.ts
├── Day 2-4:   🗺️ Sitemap (5 pts)
│              └─ app/sitemap.ts
└── Day 4-7:   🔀 Catch-All Routes (8 pts) [CRITICAL]
               └─ app/[[...slug]]/page.tsx

WEEK 2: MIDDLEWARE & PREVIEW
├── Day 1-2:   ↪️ Redirect Middleware (3 pts)
│              └─ middleware.ts
├── Day 3-4:   🔐 JWT Authentication (3 pts)
│              └─ lib/auth/jwt.ts
└── Day 4-7:   👁️ Draft Preview Mode (5 pts)
               └─ app/api/draft/route.ts

WEEK 3: CACHE & INTEGRATION
├── Day 1-3:   🔄 On-Demand Revalidation (5 pts) [CRITICAL]
│              └─ app/api/revalidate/route.ts
├── Day 3-6:   🎨 WordPress Theme (8 pts)
│              └─ wordpress-theme/
└── Day 6-7:   ❌ Dynamic 404 (3 pts)
               └─ app/not-found.tsx

WEEK 4: POLISH & RELEASE
├── Day 1-2:   ⚡ Type Generation (2 pts)
├── Day 3-4:   🧪 Integration Testing
├── Day 5-6:   📚 Documentation
└── Day 7:     🎉 Sprint Review & Retro
```

---

## 🏗️ Architecture Overview

```
┌─────────────────────────────────────────────────────────────────────┐
│                    PRODUCTION ARCHITECTURE                           │
└─────────────────────────────────────────────────────────────────────┘

                    ┌──────────────────┐
                    │   WordPress CMS  │
                    │   + Custom Theme │
                    └────────┬─────────┘
                             │
                    ┌────────┴─────────┐
                    │   WPGraphQL API  │
                    │   + JWT Auth     │
                    └────────┬─────────┘
                             │
        ┌────────────────────┼────────────────────┐
        │                    │                    │
   ┌────▼─────┐       ┌──────▼──────┐      ┌────▼──────┐
   │ GraphQL  │       │  Webhooks   │      │ Preview   │
   │ Queries  │       │ (Revalidate)│      │   Auth    │
   └────┬─────┘       └──────┬──────┘      └────┬──────┘
        │                    │                    │
        │                    │                    │
   ┌────▼────────────────────▼────────────────────▼──────┐
   │              NEXT.JS APPLICATION                     │
   ├──────────────────────────────────────────────────────┤
   │  ┌──────────────┐  ┌──────────────┐  ┌────────────┐│
   │  │  Middleware  │  │   Routes     │  │    API     ││
   │  │  (Redirects) │  │  Catch-All   │  │  Preview   ││
   │  └──────────────┘  └──────────────┘  │  Revalidate││
   │  ┌──────────────┐  ┌──────────────┐  └────────────┘│
   │  │  robots.ts   │  │  sitemap.ts  │  ┌────────────┐│
   │  └──────────────┘  └──────────────┘  │ not-found  ││
   │                                       └────────────┘│
   └──────────────────────────────────────────────────────┘
```

---

## 📦 Feature Delivery Schedule

### Week 1 Deliverables
```
✅ Robots.txt Generation
   - Dynamic rules from WordPress
   - Serves at /robots.txt
   - Fallback defaults

✅ XML Sitemap
   - All posts, pages, CPTs
   - Auto-updating
   - Serves at /sitemap.xml

✅ Catch-All Routing
   - [[...slug]] route
   - ContentType detection
   - Component mapping
   - ISR support
```

### Week 2 Deliverables
```
✅ Redirect Middleware
   - Path matching
   - 301/302 redirects
   - Caching layer

✅ JWT Authentication
   - WordPress login
   - Token management
   - Secure storage

✅ Draft Preview
   - Preview drafts
   - Preview banner
   - Exit preview
```

### Week 3 Deliverables
```
✅ Cache Revalidation
   - On-demand API
   - Webhook integration
   - Path invalidation

✅ WordPress Theme
   - Webhook sender
   - Preview rewrites
   - Permalink rewrites

✅ Custom 404
   - WordPress-editable
   - Dynamic content
```

### Week 4 Deliverables
```
✅ Type Safety
   - Enhanced codegen
   - ACF types

✅ Documentation
   - Setup guides
   - API reference

✅ Testing
   - Integration tests
   - E2E tests
```

---

## 🎯 Story Dependencies

```
┌─────────────────────────────────────────────────────────────────────┐
│                      DEPENDENCY GRAPH                                │
└─────────────────────────────────────────────────────────────────────┘

START
  │
  ├─► Robots.txt (1.1) ─────────────────────────┐
  │                                              │
  ├─► Sitemap (1.2) ────────────────────────────┤
  │                                              │
  ├─► Catch-All Route (2.1) [CRITICAL] ─────────┼─► Week 1 Done
  │                                              │
  ├─► Redirect Middleware (2.2) ────────────────┘
  │   │
  │   └─► JWT Auth (3.1) ─────────────────┐
  │       │                                 │
  │       └─► Draft Preview (3.2) ─────────┼─► Week 2 Done
  │                                         │
  ├─► Revalidation API (4.1) [CRITICAL] ───┘
  │   │
  │   └─► WordPress Theme (4.2) ───────────┐
  │                                         │
  ├─► 404 Handling (5.1) ──────────────────┼─► Week 3 Done
  │   (depends on 2.1)                      │
  │                                         │
  └─► Type Generation (6.1) ────────────────┴─► Week 4 Done

END
```

---

## 🎨 WordPress Theme Structure

```
wordpress-theme/
├── style.css                      # Theme header
├── functions.php                  # Main theme file
├── inc/
│   ├── revalidation.php          # Webhook sender
│   │   ├── send_webhook_on_save()
│   │   ├── send_webhook_on_delete()
│   │   └── get_related_paths()
│   │
│   ├── preview-links.php         # Preview rewrites
│   │   ├── rewrite_preview_link()
│   │   └── add_preview_button()
│   │
│   ├── permalink-rewrite.php     # Permalink handling
│   │   ├── rewrite_post_link()
│   │   └── rewrite_page_link()
│   │
│   └── admin-settings.php        # Settings page
│       ├── register_settings()
│       ├── render_settings_page()
│       └── save_settings()
│
├── templates/
│   └── admin-settings.php        # Settings UI
│
└── README.md                      # Theme docs
```

---

## 🚀 Critical Path

**These features MUST be completed for sprint success:**

1. **Catch-All Route (Story 2.1)** - 8 points
   - Foundation for all WordPress content
   - Blocks: 404 handling (5.1)

2. **Revalidation API (Story 4.1)** - 5 points
   - Critical for cache freshness
   - Blocks: WordPress theme (4.2)

**Total Critical Points:** 13 / 44 (30%)

---

## ⚡ Quick Wins

**These can be completed quickly for early value:**

1. **Robots.txt (Story 1.1)** - 2 points
   - Simple API route
   - Immediate SEO value
   - **Delivery:** Day 1-2

2. **Type Generation (Story 6.1)** - 2 points
   - Enhance existing setup
   - Improves DX immediately
   - **Delivery:** Any time

3. **404 Handling (Story 5.1)** - 3 points
   - Simple page component
   - Quick UX improvement
   - **Delivery:** Day 6-7

**Total Quick Win Points:** 7 / 44 (16%)

---

## 📊 Effort Distribution

```
┌─────────────────────────────────────────────────────────────────────┐
│                     STORY POINT BREAKDOWN                            │
└─────────────────────────────────────────────────────────────────────┘

Epic 1: SEO Automation           ████████  7 pts  (16%)
Epic 2: Dynamic Routing          ████████████████  11 pts  (25%)
Epic 3: Draft & Preview          ████████████  8 pts  (18%)
Epic 4: Cache Revalidation       █████████████████████  13 pts  (30%)
Epic 5: Error Handling           ████  3 pts  (7%)
Epic 6: Type Safety              ███  2 pts  (4%)

Total: 44 story points
```

---

## 🎯 Definition of Ready

Before starting each story, ensure:

- [ ] Requirements clearly defined
- [ ] Acceptance criteria written
- [ ] Dependencies identified
- [ ] Technical approach agreed
- [ ] Test strategy defined
- [ ] DoD understood

---

## 🎉 Sprint Success Criteria

### Must Have (P0)
- [ ] All WordPress pages render via catch-all
- [ ] Cache revalidates on publish
- [ ] Sitemap includes all content
- [ ] Preview mode works

### Should Have (P1)
- [ ] Redirects work via middleware
- [ ] Robots.txt serves dynamically
- [ ] 404 page editable in WP
- [ ] Types auto-generate

### Nice to Have (P2)
- [ ] WordPress theme polished
- [ ] Performance optimized
- [ ] Comprehensive tests

---

## 📈 Progress Tracking

### Daily Standup Questions
1. What did I complete yesterday?
2. What will I work on today?
3. Any blockers or dependencies?

### Weekly Checkpoints
- **Monday:** Week planning + story assignment
- **Wednesday:** Mid-week demo + course correct
- **Friday:** Week retro + next week prep

### Metrics to Track
- Story points completed
- Velocity trend
- Blocker resolution time
- Test coverage %
- Documentation completeness

---

## 🔧 Development Setup

### New Environment Variables

```env
# JWT Authentication
GRAPHQL_JWT_AUTH_SECRET_KEY=your-secret-key-here

# Next.js URLs
NEXT_PUBLIC_SITE_URL=http://localhost:3001

# WordPress URLs
WORDPRESS_API_URL=http://headless-wp-nextjs.local/graphql
WORDPRESS_PREVIEW_SECRET=your-preview-secret

# Revalidation
REVALIDATION_SECRET=your-revalidation-secret
```

### WordPress Configuration

```php
// wp-config.php additions

// JWT Authentication
define('GRAPHQL_JWT_AUTH_SECRET_KEY', 'your-secret-key-here');

// Next.js Integration
define('NEXTJS_SITE_URL', 'http://localhost:3001');
define('NEXTJS_REVALIDATION_SECRET', 'your-revalidation-secret');
```

---

## 🎓 Learning Resources

### Essential Reading
- [ ] Next.js Middleware docs
- [ ] Next.js Draft Mode guide
- [ ] WPGraphQL JWT Authentication
- [ ] WordPress Theme Development
- [ ] Revalidation strategies

### Video Tutorials
- [ ] Next.js Catch-all routes
- [ ] WordPress headless preview
- [ ] JWT authentication flow

### Reference Projects
- [ ] Faust.js framework
- [ ] Next.js WordPress starter
- [ ] Headless WP examples

---

## 🚀 Let's Go!

**Sprint 2 is ready to start!**

### Next Actions:
1. ✅ Review this roadmap
2. ✅ Confirm timeline (3-4 weeks)
3. ✅ Set sprint start date
4. ✅ Assign initial stories
5. ✅ Kick off Week 1!

**Target Start:** Ready when you are!
**Target End:** 3-4 weeks from start
**First Story:** Robots.txt (Story 1.1)

---

**Let's build production-ready WordPress-Next.js integration! 🚀**
