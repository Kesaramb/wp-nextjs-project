# Sprint 2 - Next.js Admin UI & Visual Template Binder

## 🎯 Sprint Goal
**"Build a visual admin system where non-technical users can paste AI-generated templates, bind WordPress data visually, and create dynamic pages without code"**

---

## 🔥 The Vision: "Prompt → Paste → Bind → Publish"

### The Problem We're Solving
Currently, integrating AI-generated designs requires:
- Developer intervention to connect data
- Manual prop mapping
- Code deployment for each template
- Technical knowledge to understand data flow

### Our Solution: Visual Template Binder
1. **Admin pastes ChatGPT/v0 template** → System renders it safely
2. **System extracts data placeholders** → Shows what needs data
3. **Admin drags WordPress fields** → Visually binds data to template
4. **System saves template + mappings** → Frontend renders dynamically
5. **Content editors use it** → No code needed

### Why This Is Revolutionary
- **AI-first workflow**: Leverage ChatGPT's design capabilities
- **No-code binding**: Visual drag-drop instead of prop mapping
- **Instant deployment**: Templates go live without code commits
- **WordPress integration**: CMS becomes the single source of truth
- **Future-proof**: Foundation for GAG (Generate-Anything-Globally) system

---

## 🏗️ Architecture Overview

```
┌─────────────────────────────────────────────────────────────────────┐
│                    VISUAL TEMPLATE BINDER FLOW                       │
└─────────────────────────────────────────────────────────────────────┘

1. ADMIN WORKFLOW
   ┌──────────────────┐
   │  ChatGPT / v0    │
   │  Generates TSX   │
   └────────┬─────────┘
            │
            ▼ (copy/paste)
   ┌──────────────────┐
   │  Admin UI        │
   │  Template Editor │
   └────────┬─────────┘
            │
            ▼
   ┌──────────────────┐       ┌──────────────────┐
   │  Sandbox Preview │◄──────│  AST Parser      │
   │  (Safe Render)   │       │  Extract Props   │
   └────────┬─────────┘       └──────────────────┘
            │
            ▼
   ┌──────────────────┐       ┌──────────────────┐
   │  Visual Overlay  │◄──────│  WP GraphQL      │
   │  Drag-Drop Bind  │       │  Field Discovery │
   └────────┬─────────┘       └──────────────────┘
            │
            ▼
   ┌──────────────────┐
   │  Save Schema     │
   │  Template + Map  │
   └────────┬─────────┘

2. RUNTIME WORKFLOW
            │
            ▼
   ┌──────────────────┐
   │  Frontend Page   │
   │  Loads Schema    │
   └────────┬─────────┘
            │
            ▼
   ┌──────────────────┐       ┌──────────────────┐
   │  Dynamic Import  │◄──────│  Fetch WP Data   │
   │  Render Template │       │  Apply Mappings  │
   └────────┬─────────┘       └──────────────────┘
            │
            ▼
   ┌──────────────────┐
   │  Live Page       │
   │  (User Sees)     │
   └──────────────────┘
```

---

## 📋 Sprint Backlog (2 Weeks)

### Epic 1: Template Ingestion & Sandbox (Days 1-3)

#### Story 1.1: Admin Template Editor
**Priority:** CRITICAL
**Effort:** 5 points

**As an** admin user
**I want to** paste AI-generated TSX code into an editor
**So that** I can start building templates without writing code

**Acceptance Criteria:**
- [ ] Route `/admin/templates/new` exists
- [ ] Monaco Editor integrated for syntax highlighting
- [ ] Code input saves to component state
- [ ] Validation shows TSX errors before preview
- [ ] Save button stores raw template code

**Technical Tasks:**
- [ ] Create `app/admin/templates/new/page.tsx`
- [ ] Install `@monaco-editor/react`
- [ ] Create `TemplateEditor.tsx` component
- [ ] Add TypeScript validation
- [ ] Implement auto-save to localStorage

**Files:**
```
app/admin/
└── templates/
    └── new/
        ├── page.tsx
        └── components/
            └── TemplateEditor.tsx
```

---

#### Story 1.2: Safe Sandbox Rendering
**Priority:** CRITICAL
**Effort:** 8 points

**As an** admin user
**I want to** preview pasted templates safely
**So that** broken code doesn't crash the admin panel

**Acceptance Criteria:**
- [ ] Template renders in isolated sandbox
- [ ] Handles `next/image` without errors
- [ ] Shows compile errors in error panel
- [ ] Renders with dummy data initially
- [ ] Hot reloads on code changes
- [ ] Prevents access to window/document APIs

**Technical Tasks:**
- [ ] Install `@codesandbox/sandpack-react` or `react-live`
- [ ] Create `TemplateSandbox.tsx` component
- [ ] Build SafeImage polyfill component
- [ ] Create dummy data provider
- [ ] Implement error boundary
- [ ] Add iframe isolation layer

**Files:**
```
app/admin/templates/new/components/
├── TemplateSandbox.tsx
├── SafeImage.tsx
└── ErrorBoundary.tsx

lib/sandbox/
├── dummyData.ts
└── safetyWrapper.tsx
```

**Example Implementation:**
```tsx
// TemplateSandbox.tsx
'use client';

import { Sandpack } from '@codesandbox/sandpack-react';
import { dummyArticleData } from '@/lib/sandbox/dummyData';

export default function TemplateSandbox({ code }: { code: string }) {
  const files = {
    '/App.tsx': {
      code: `
        import SafeImage from './SafeImage';

        const article = ${JSON.stringify(dummyArticleData)};

        ${code}

        export default function Preview() {
          return <ArticlePage article={article} />;
        }
      `
    },
    '/SafeImage.tsx': {
      code: `export default function SafeImage({ src, alt, ...props }) {
        return <img src={src} alt={alt} {...props} />;
      }`
    }
  };

  return (
    <Sandpack
      template="react-ts"
      files={files}
      options={{
        showNavigator: false,
        showTabs: false,
        showLineNumbers: true,
        editorHeight: '100%',
      }}
    />
  );
}
```

---

### Epic 2: Schema Extraction & Prop Discovery (Days 4-5)

#### Story 2.1: AST Parser for Prop Detection
**Priority:** HIGH
**Effort:** 5 points

**As a** system
**I need to** automatically detect data placeholders in pasted templates
**So that** admins know which fields need data binding

**Acceptance Criteria:**
- [ ] Parses TSX to AST using Babel
- [ ] Extracts all object property accesses (e.g., `article.title`)
- [ ] Detects nested paths (e.g., `article.author.name`)
- [ ] Identifies array access patterns (e.g., `tags.map()`)
- [ ] Returns structured schema of required props
- [ ] Shows extracted fields in UI sidebar

**Technical Tasks:**
- [ ] Install `@babel/parser` and `@babel/traverse`
- [ ] Create `lib/parser/extractProps.ts`
- [ ] Build AST traversal logic
- [ ] Create `PropsSchema` TypeScript interface
- [ ] Build UI component to display extracted props
- [ ] Add prop type inference (string, image, array)

**Files:**
```
lib/parser/
├── extractProps.ts
├── astTraversal.ts
└── types.ts

app/admin/templates/new/components/
└── ExtractedPropsPanel.tsx
```

**Example Output:**
```typescript
interface ExtractedSchema {
  props: {
    'article.title': { type: 'string', required: true },
    'article.cover': { type: 'image', required: false },
    'article.author.name': { type: 'string', required: true },
    'article.tags': { type: 'array', required: false }
  }
}
```

---

### Epic 3: WordPress Field Discovery (Days 6-7)

#### Story 3.1: GraphQL Schema Introspection
**Priority:** HIGH
**Effort:** 5 points

**As an** admin
**I want to** see all available WordPress fields
**So that** I can bind them to template placeholders

**Acceptance Criteria:**
- [ ] Fetches WPGraphQL schema via introspection
- [ ] Lists all Post type fields
- [ ] Lists all Page type fields
- [ ] Lists all ACF fields
- [ ] Groups fields by category (Core, ACF, Meta, SEO)
- [ ] Shows field types (String, Image, Array, Object)
- [ ] Caches schema for performance

**Technical Tasks:**
- [ ] Create `lib/graphql/introspection.ts`
- [ ] Build GraphQL introspection query
- [ ] Parse schema into flat field list
- [ ] Create `WordPressFieldsPanel.tsx` component
- [ ] Implement search/filter for fields
- [ ] Add field type icons

**Files:**
```
lib/graphql/
├── introspection.ts
└── fieldDiscovery.ts

app/admin/templates/new/components/
└── WordPressFieldsPanel.tsx
```

**GraphQL Query:**
```graphql
query IntrospectSchema {
  __type(name: "Post") {
    fields {
      name
      type {
        name
        kind
        ofType { name }
      }
      description
    }
  }
  __type(name: "Post_Acf") {
    fields {
      name
      type { name }
    }
  }
}
```

**UI Component:**
```tsx
// WordPressFieldsPanel.tsx
export default function WordPressFieldsPanel() {
  const fields = useWordPressFields();

  return (
    <div className="h-full overflow-auto">
      <h3>WordPress Fields</h3>

      <section>
        <h4>Core Fields</h4>
        {fields.core.map(field => (
          <FieldItem
            key={field.path}
            icon={getFieldIcon(field.type)}
            label={field.name}
            path={field.path}
            draggable
          />
        ))}
      </section>

      <section>
        <h4>ACF Fields</h4>
        {fields.acf.map(field => (
          <FieldItem key={field.path} {...field} draggable />
        ))}
      </section>
    </div>
  );
}
```

---

### Epic 4: Visual Binding System (Days 8-10)

#### Story 4.1: Drag-and-Drop Field Mapping
**Priority:** CRITICAL
**Effort:** 8 points

**As an** admin
**I want to** drag WordPress fields onto template elements
**So that** I can visually bind data without coding

**Acceptance Criteria:**
- [ ] Template preview shows hover highlights on bindable elements
- [ ] WordPress field panel shows draggable items
- [ ] Drag-drop creates field mapping
- [ ] Visual indicator shows which elements are bound
- [ ] Mapping panel shows current bindings
- [ ] Can unbind/rebind fields
- [ ] Changes reflect in preview immediately

**Technical Tasks:**
- [ ] Install `@dnd-kit/core` and `@dnd-kit/utilities`
- [ ] Create `MappingOverlay.tsx` component
- [ ] Inject `data-field` attributes into sandbox
- [ ] Build drag-drop handlers
- [ ] Create mapping state store (Zustand)
- [ ] Implement visual binding indicators
- [ ] Build MappingPanel component

**Files:**
```
lib/dnd/
├── dragHandlers.ts
└── dropZones.ts

lib/stores/
└── mappingStore.ts

app/admin/templates/new/components/
├── MappingOverlay.tsx
├── BindingIndicator.tsx
└── MappingPanel.tsx
```

**Mapping Store:**
```typescript
// lib/stores/mappingStore.ts
import { create } from 'zustand';

interface Mapping {
  templatePath: string;  // e.g., 'article.title'
  wpPath: string;        // e.g., 'post.title'
  type: string;          // e.g., 'string'
}

interface MappingStore {
  mappings: Mapping[];
  addMapping: (mapping: Mapping) => void;
  removeMapping: (templatePath: string) => void;
  getMappings: () => Record<string, string>;
}

export const useMappingStore = create<MappingStore>((set, get) => ({
  mappings: [],

  addMapping: (mapping) => set((state) => ({
    mappings: [...state.mappings.filter(m => m.templatePath !== mapping.templatePath), mapping]
  })),

  removeMapping: (templatePath) => set((state) => ({
    mappings: state.mappings.filter(m => m.templatePath !== templatePath)
  })),

  getMappings: () => {
    const mappings = get().mappings;
    return mappings.reduce((acc, m) => ({
      ...acc,
      [m.templatePath]: m.wpPath
    }), {});
  }
}));
```

---

### Epic 5: Persistence & Schema Management (Days 11-12)

#### Story 5.1: Save Template Schema
**Priority:** CRITICAL
**Effort:** 5 points

**As an** admin
**I want to** save my template and bindings
**So that** they can be used on the live site

**Acceptance Criteria:**
- [ ] Save button stores template code
- [ ] Saves field mappings as JSON
- [ ] Stores template metadata (name, description, type)
- [ ] Generates unique template ID
- [ ] Stores in WordPress or Firestore
- [ ] Shows save confirmation
- [ ] Can load saved templates for editing

**Technical Tasks:**
- [ ] Create `LayoutSchema` TypeScript interface
- [ ] Build `app/api/templates/route.ts`
- [ ] Implement save to WordPress (ACF or custom table)
- [ ] Alternative: Firestore integration
- [ ] Create template listing page
- [ ] Build template loader

**Files:**
```
models/
└── layoutSchema.ts

app/api/
└── templates/
    └── route.ts

app/admin/templates/
├── page.tsx (list)
└── [id]/
    └── page.tsx (edit)

lib/graphql/
└── templateMutations.ts
```

**Schema Model:**
```typescript
// models/layoutSchema.ts
export interface LayoutSchema {
  id: string;
  name: string;
  description?: string;
  template: string;                    // Raw TSX code
  mappings: Record<string, string>;    // Template path → WP path
  contentType: 'post' | 'page' | 'cpt';
  createdAt: string;
  updatedAt: string;
  version: string;
}

export interface TemplateMetadata {
  id: string;
  name: string;
  contentType: string;
  previewImage?: string;
  usageCount: number;
}
```

**API Route:**
```typescript
// app/api/templates/route.ts
import { NextRequest, NextResponse } from 'next/server';
import { saveTemplate, loadTemplate } from '@/lib/storage/templates';

export async function POST(request: NextRequest) {
  const schema: LayoutSchema = await request.json();

  // Validate template
  // Save to storage
  const saved = await saveTemplate(schema);

  return NextResponse.json({ success: true, id: saved.id });
}

export async function GET(request: NextRequest) {
  const { searchParams } = new URL(request.url);
  const id = searchParams.get('id');

  if (id) {
    const template = await loadTemplate(id);
    return NextResponse.json(template);
  }

  // List all templates
  const templates = await listTemplates();
  return NextResponse.json(templates);
}
```

---

### Epic 6: Runtime Rendering Engine (Days 13-14)

#### Story 6.1: Dynamic Template Renderer
**Priority:** CRITICAL
**Effort:** 8 points

**As a** frontend visitor
**I want** pages to render using saved templates
**So that** I see dynamically bound content

**Acceptance Criteria:**
- [ ] Frontend loads template schema by content type
- [ ] Fetches WordPress data for current post/page
- [ ] Maps WP data to template props using saved mappings
- [ ] Dynamically imports and renders template component
- [ ] Handles missing fields gracefully
- [ ] Supports multiple templates per content type
- [ ] Performance optimized (dynamic import caching)

**Technical Tasks:**
- [ ] Create `lib/renderer/dynamicRenderer.tsx`
- [ ] Build `mapWpDataToProps()` utility
- [ ] Implement template component loader
- [ ] Create fallback components
- [ ] Add error handling
- [ ] Build template selection logic
- [ ] Optimize with React Server Components

**Files:**
```
lib/renderer/
├── dynamicRenderer.tsx
├── dataMapper.ts
└── templateLoader.ts

app/[contentType]/[slug]/
└── page.tsx (uses renderer)
```

**Renderer Implementation:**
```typescript
// lib/renderer/dynamicRenderer.tsx
import dynamic from 'next/dynamic';
import { getTemplateSchema } from './templateLoader';
import { mapWpDataToProps } from './dataMapper';

export async function DynamicRenderer({
  contentType,
  wpData
}: {
  contentType: string;
  wpData: any;
}) {
  // Load template schema
  const schema = await getTemplateSchema(contentType);

  if (!schema) {
    return <DefaultTemplate data={wpData} />;
  }

  // Dynamic import template component
  const Template = dynamic(() =>
    import(`@/templates/${schema.id}`), {
      loading: () => <TemplateSkeleton />,
      ssr: true
    }
  );

  // Map WP data to template props
  const props = mapWpDataToProps(wpData, schema.mappings);

  return <Template {...props} />;
}
```

**Data Mapper:**
```typescript
// lib/renderer/dataMapper.ts
export function mapWpDataToProps(
  wpData: any,
  mappings: Record<string, string>
): any {
  const props = {};

  for (const [templatePath, wpPath] of Object.entries(mappings)) {
    // Resolve nested path (e.g., 'article.author.name')
    const value = resolvePath(wpData, wpPath);

    // Set nested path in props
    setPath(props, templatePath, value);
  }

  return props;
}

function resolvePath(obj: any, path: string): any {
  return path.split('.').reduce((current, key) => current?.[key], obj);
}

function setPath(obj: any, path: string, value: any): void {
  const keys = path.split('.');
  const lastKey = keys.pop()!;
  const target = keys.reduce((current, key) => {
    current[key] = current[key] || {};
    return current[key];
  }, obj);
  target[lastKey] = value;
}
```

---

## 🎯 Tech Stack & Dependencies

### New Dependencies
```json
{
  "dependencies": {
    "@monaco-editor/react": "^4.6.0",
    "@codesandbox/sandpack-react": "^2.13.0",
    "@babel/parser": "^7.24.0",
    "@babel/traverse": "^7.24.0",
    "@dnd-kit/core": "^6.1.0",
    "@dnd-kit/utilities": "^3.2.2",
    "zustand": "^4.5.0"
  },
  "devDependencies": {
    "@types/babel__traverse": "^7.20.5"
  }
}
```

---

## 📂 Complete Folder Structure

```
app/
├── admin/
│   └── templates/
│       ├── page.tsx                    # Template list
│       ├── new/
│       │   ├── page.tsx                # Builder UI
│       │   └── components/
│       │       ├── TemplateEditor.tsx
│       │       ├── TemplateSandbox.tsx
│       │       ├── ExtractedPropsPanel.tsx
│       │       ├── WordPressFieldsPanel.tsx
│       │       ├── MappingOverlay.tsx
│       │       ├── MappingPanel.tsx
│       │       ├── SafeImage.tsx
│       │       └── ErrorBoundary.tsx
│       └── [id]/
│           └── page.tsx                # Edit existing template
│
├── api/
│   └── templates/
│       └── route.ts                    # Save/load API
│
└── templates/
    └── [dynamic]/                      # Compiled templates stored here

lib/
├── parser/
│   ├── extractProps.ts
│   ├── astTraversal.ts
│   └── types.ts
├── graphql/
│   ├── introspection.ts
│   ├── fieldDiscovery.ts
│   └── templateMutations.ts
├── dnd/
│   ├── dragHandlers.ts
│   └── dropZones.ts
├── stores/
│   └── mappingStore.ts
├── renderer/
│   ├── dynamicRenderer.tsx
│   ├── dataMapper.ts
│   └── templateLoader.ts
├── sandbox/
│   ├── dummyData.ts
│   └── safetyWrapper.tsx
└── storage/
    └── templates.ts

models/
└── layoutSchema.ts
```

---

## 📅 Sprint Timeline

### Week 1: Foundation
```
Day 1-2:   Template Editor + Monaco Integration
Day 3:     Sandbox Rendering (Sandpack)
Day 4:     AST Parser Implementation
Day 5:     GraphQL Introspection
```

### Week 2: Binding & Runtime
```
Day 6-7:   Drag-and-Drop System
Day 8:     Visual Overlay Layer
Day 9-10:  Mapping Panel + State Management
Day 11:    Template Persistence
Day 12:    Runtime Renderer
Day 13:    Integration Testing
Day 14:    Documentation + Sprint Review
```

---

## 🎯 Definition of Done

### Story DoD
- [ ] Code complete with TypeScript types
- [ ] Component tested in isolation
- [ ] Error handling implemented
- [ ] Loading states added
- [ ] Responsive design verified
- [ ] Documentation updated
- [ ] No console errors

### Sprint DoD
- [ ] All 6 epics complete
- [ ] Admin can paste → preview → bind → save
- [ ] Frontend renders using saved templates
- [ ] Documentation comprehensive
- [ ] Demo video created
- [ ] Sprint retrospective completed

---

## 🚀 Success Metrics

### Functional Metrics
- [ ] Template renders in <2s after paste
- [ ] Prop extraction 100% accurate for simple templates
- [ ] Field discovery finds all WP fields
- [ ] Drag-drop has <100ms latency
- [ ] Save operation completes in <1s
- [ ] Runtime render uses cached templates

### User Experience Metrics
- [ ] Admin can complete full flow in <5 minutes
- [ ] Zero crashes during template preview
- [ ] Visual feedback on all interactions
- [ ] Clear error messages

---

## ⚠️ Risks & Mitigation

### Risk 1: Sandpack Performance
**Impact:** High
**Mitigation:**
- Test with complex templates early
- Have fallback to iframe rendering
- Implement code splitting

### Risk 2: AST Parsing Complexity
**Impact:** Medium
**Mitigation:**
- Start with simple patterns
- Build test suite of template examples
- Document unsupported patterns

### Risk 3: Data Mapping Edge Cases
**Impact:** High
**Mitigation:**
- Create comprehensive test data set
- Handle null/undefined gracefully
- Add fallback values

---

## 🎓 Future Enhancements (Sprint 3+)

1. **AI Auto-Mapping**: GPT suggests field bindings
2. **Template Marketplace**: Share/download templates
3. **Version Control**: Track template changes
4. **Multi-Language**: i18n field mapping
5. **Conditional Rendering**: Show/hide based on data
6. **Style Editor**: Visual style customization
7. **Component Library**: Reusable template parts

---

**Sprint 2 Status:** 📋 PLANNED - Ready for Execution
**Target:** Visual Template Binder v0.1
**Outcome:** "Prompt → Paste → Bind → Publish" workflow complete

**Let's revolutionize how admins build with AI! 🚀**
