# AI-Powered Homepage Builder

## Overview

The Homepage Builder is an innovative feature that allows you to create stunning, professional homepages through a simple prompt-based interface. Just describe what you want, and our AI generates a complete homepage design with multiple sections, ready to preview and publish.

---

## Features

### 🤖 AI-Powered Design Generation
- Describe your vision in plain English
- AI analyzes your prompt and generates appropriate sections
- Intelligent component selection based on keywords

### 🎨 Pre-Built Component Library
- **Hero Sections**: Cinematic, minimal, bold, professional styles
- **Features**: Grid layouts with icons and descriptions
- **Stats**: Eye-catching metrics and numbers
- **Testimonials**: Social proof from customers
- **Pricing**: Flexible pricing tables
- **CTA**: Conversion-focused call-to-action sections

### 🔄 WordPress Integration
- Save designs directly to WordPress via GraphQL
- Stored as ACF (Advanced Custom Fields) data
- Automatic ISR revalidation on publish

### ⚡ Live Preview
- Real-time preview as you build
- Switch between prompt and preview modes
- See exactly how your homepage will look

### 🎯 Design Customization
- Multiple tone options (Professional, Minimal, Bold, Elegant, Playful)
- Custom color schemes
- Industry-specific recommendations

---

## How It Works

### 1. Architecture

```
User Prompt
    ↓
AI Generator (lib/homepage-builder/ai-generator.ts)
    ↓
Component Selection & Data Generation
    ↓
Homepage Object (JSON)
    ↓
WordPress (ACF Field via GraphQL)
    ↓
Next.js Rendering (Dynamic)
```

### 2. Data Flow

```typescript
// Homepage Structure
interface Homepage {
  id: string;
  title: string;
  slug: string;
  sections: HomepageSection[];
  theme: {
    primaryColor: string;
    secondaryColor: string;
    backgroundColor: string;
    textColor: string;
    fontFamily: string;
  };
}

// Each Section
interface HomepageSection {
  id: string;
  order: number;
  type: ComponentType;
  data: Record<string, any>;
  styles?: {
    background?: string;
    padding?: string;
    textColor?: string;
    accentColor?: string;
  };
}
```

### 3. Component Rendering

Each section type has its own React component:

- `HeroComponent.tsx` - Hero sections with various styles
- `FeaturesComponent.tsx` - Feature grids with icons
- `CTAComponent.tsx` - Call-to-action sections
- `StatsComponent.tsx` - Statistics displays
- `TestimonialsComponent.tsx` - Customer testimonials
- `PricingComponent.tsx` - Pricing tables

The `ComponentRenderer.tsx` dynamically selects the appropriate component based on the section type.

---

## Usage Guide

### Step 1: Access the Builder

Navigate to: **http://localhost:3001/builder**

### Step 2: Describe Your Homepage

In the prompt field, describe your vision. Be specific about:

- **What type of business/site** (SaaS, Agency, E-commerce, etc.)
- **What sections you want** (features, testimonials, pricing, etc.)
- **The feel/tone** (professional, bold, minimal, etc.)

**Example Prompts:**

```
"I want a modern SaaS landing page with a bold hero section featuring
our product screenshot. Include a features section highlighting our
3 main benefits, customer testimonials from tech companies, and a
pricing table with 3 tiers. The design should feel professional yet
approachable with emerald green accents."
```

```
"Create a minimal portfolio homepage for a design agency. Include a
clean hero with our tagline, a grid of our best projects, client
testimonials, and a simple contact CTA. Use a monochrome color scheme
with purple accents."
```

```
"I need a bold e-commerce homepage. Start with a hero showcasing our
hero product, followed by featured categories, customer reviews with
photos, and a promotional banner. Make it feel energetic and exciting."
```

### Step 3: Select Design Options

- **Tone**: Choose from Professional, Minimal, Bold, Elegant, or Playful
- **Industry** (optional): Helps AI understand context
- **Accent Color** (optional): Custom color for highlights (e.g., `emerald-400`, `blue-500`)

### Step 4: Generate

Click **"Generate Homepage"**. The AI will:

1. Analyze your prompt
2. Select appropriate sections
3. Generate content for each section
4. Apply styling based on your tone selection
5. Create a preview

### Step 5: Review & Preview

Switch to the **Preview** tab to see your homepage:

- Scroll through all sections
- Check responsiveness (if testing on different devices)
- Review the AI's reasoning and suggestions

### Step 6: Save to WordPress

Click **"Save to WordPress"** to:

- Store the homepage design in WordPress ACF field
- Make it available for rendering
- (Coming soon) Trigger automatic deployment

### Step 7: View Live Homepage

Navigate to **http://localhost:3001/** to see your homepage live!

---

## Component Examples

### Hero Section

```typescript
{
  type: 'hero',
  data: {
    heading: 'Transform Your Business',
    subheading: 'Powerful tools for modern teams',
    ctaText: 'Get Started Free',
    ctaLink: '/signup',
    secondaryCtaText: 'View Demo',
    secondaryCtaLink: '/demo',
    badge: 'New Feature',
    showStats: true,
  },
  styles: {
    background: 'linear-gradient(135deg, rgba(120,119,198,0.18), rgba(16,185,129,0.12))',
    padding: 'pt-32 pb-24',
    textColor: 'text-white',
    accentColor: 'emerald-400',
  }
}
```

### Features Section

```typescript
{
  type: 'features',
  data: {
    title: 'Why Choose Us',
    subtitle: 'Everything you need to succeed',
    columns: 3,
    showIcons: true,
    features: [
      {
        icon: '⚡',
        title: 'Lightning Fast',
        description: 'Optimized for speed and performance',
        link: '/features/performance'
      },
      // ... more features
    ]
  }
}
```

### Pricing Section

```typescript
{
  type: 'pricing',
  data: {
    title: 'Simple, Transparent Pricing',
    plans: [
      {
        name: 'Pro',
        price: '$99',
        period: '/month',
        features: ['Feature 1', 'Feature 2', 'Feature 3'],
        cta: 'Start Free Trial',
        ctaLink: '/signup',
        highlighted: true
      }
    ]
  }
}
```

---

## Customization

### Adding New Component Types

1. **Define the type** in `lib/homepage-builder/types.ts`:
```typescript
export type ComponentType =
  | 'hero'
  | 'features'
  | 'cta'
  | 'your-new-type'; // Add here
```

2. **Create the component** in `components/homepage-builder/sections/`:
```typescript
// YourNewComponent.tsx
export default function YourNewComponent({ data, styles }: ComponentProps) {
  return (
    <section style={{ background: styles?.background }}>
      {/* Your component JSX */}
    </section>
  );
}
```

3. **Add to ComponentRenderer**:
```typescript
case 'your-new-type':
  return <YourNewComponent {...component} />;
```

4. **Update AI Generator** to include it in generation logic.

### Customizing AI Logic

Edit `lib/homepage-builder/ai-generator.ts`:

```typescript
// Add new detection logic
if (promptLower.includes('your-keyword')) {
  sections.push({
    type: 'your-new-type',
    data: { /* generated data */ }
  });
}
```

### Styling Themes

Edit `lib/homepage-builder/components/hero-templates.ts` to add new style presets:

```typescript
export const heroTemplates = {
  // ... existing templates
  yourNewStyle: {
    type: 'hero',
    defaultData: { /* ... */ },
    styles: { /* ... */ }
  }
};
```

---

## WordPress Setup

See detailed setup instructions in: `/wordpress-config/HOMEPAGE-BUILDER-SETUP.md`

**Quick Summary:**
1. Install ACF plugin
2. Install WPGraphQL for ACF
3. Create field group "Homepage Builder"
4. Add textarea field "homepage_design"
5. Enable GraphQL for the field
6. Create "Home" page in WordPress

---

## Future Enhancements

### Phase 1 (Current)
- ✅ Basic AI generation
- ✅ Component library (6 types)
- ✅ Live preview
- ✅ WordPress integration
- ✅ Multiple style presets

### Phase 2 (Planned)
- [ ] Real AI integration (Claude API)
- [ ] Image upload & analysis for inspiration
- [ ] Drag-and-drop section reordering
- [ ] Component-level editing
- [ ] A/B testing support
- [ ] Analytics integration

### Phase 3 (Future)
- [ ] Multi-page builder (beyond homepage)
- [ ] Version history & rollback
- [ ] Template marketplace
- [ ] Collaboration features
- [ ] Custom component builder

---

## API Reference

### `generateHomepageFromPrompt(prompt: BuilderPrompt): Promise<AIGeneratedDesign>`

Generates a homepage design from a user prompt.

**Parameters:**
- `prompt.description` (string, required): User's description
- `prompt.tone` (string, optional): Design tone
- `prompt.industry` (string, optional): Industry context
- `prompt.colorPreference` (string, optional): Accent color
- `prompt.inspirationUrl` (string, optional): Reference URL
- `prompt.inspirationImage` (string, optional): Reference image

**Returns:**
- `homepage`: Complete Homepage object
- `reasoning`: AI's explanation
- `suggestions`: Improvement suggestions

### `saveHomepageToWordPress(homepage: Homepage): Promise<boolean>`

Saves homepage design to WordPress ACF field.

### `getHomepageFromWordPress(): Promise<Homepage | null>`

Fetches current homepage design from WordPress.

---

## Troubleshooting

### "No homepage design found"
- WordPress ACF field may be empty
- Check GraphQL query is working
- Verify ACF field name is exactly `homepage_design`

### Components not rendering
- Check browser console for errors
- Verify all required component files exist
- Ensure data structure matches expected format

### WordPress save failing
- Verify ACF plugin is installed
- Check WPGraphQL for ACF is activated
- Ensure user has proper permissions
- Check GraphQL endpoint is accessible

### Styles not applying
- Verify Tailwind classes are not being purged
- Check `globals.css` is imported
- Ensure inline styles are properly formatted

---

## File Structure

```
/lib/homepage-builder/
  ├── types.ts                    # TypeScript definitions
  ├── ai-generator.ts             # AI generation logic
  ├── wordpress-integration.ts    # WordPress save/load
  └── components/
      └── hero-templates.ts       # Hero style presets

/components/homepage-builder/
  ├── ComponentRenderer.tsx       # Dynamic component selector
  └── sections/
      ├── HeroComponent.tsx
      ├── FeaturesComponent.tsx
      ├── CTAComponent.tsx
      ├── StatsComponent.tsx
      ├── TestimonialsComponent.tsx
      └── PricingComponent.tsx

/app/
  ├── page.tsx                    # Dynamic homepage route
  └── builder/
      └── page.tsx                # Builder interface

/wordpress-config/
  └── HOMEPAGE-BUILDER-SETUP.md   # WordPress setup guide
```

---

## Contributing

To add new features or components:

1. Create component in `/components/homepage-builder/sections/`
2. Add type definition in `/lib/homepage-builder/types.ts`
3. Update `ComponentRenderer.tsx` to handle new type
4. Add generation logic in `ai-generator.ts`
5. Document in this file

---

## License

Part of the WP+NextJS Project. See main project LICENSE.
