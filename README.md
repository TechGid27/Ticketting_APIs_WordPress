# CommerceTickettingAPIs — WordPress Theme

A professional WordPress theme built for enterprise ticketing and API-driven business automation. Developed from scratch (not a child theme) with a bold geometric dark design, fully integrated with the `ticket-management` plugin's real REST APIs.

**Author:** Gideon — Senior Developer & Systems Architect  
**Version:** 3.0.0  
**Text Domain:** `commercetickettingapis`  
**License:** GPL v2 or later

---

## Why This Theme?

| Question | Answer |
|----------|--------|
| **Why not a child theme?** | Full control over every template, CSS, and asset — no inherited bloat, no parent dependency. Built from a blank `index.php`. |
| **Why no build step for Tailwind?** | Self-contained `tailwind.css` with only the classes used by the theme. Zero npm/node dependency, instant cache, works on any PHP host. |
| **Why bold geometric dark design?** | Positions the platform as a modern enterprise tool. Dark gradients, indigo/violet accents, grid patterns, glassmorphism — communicates security, performance, and sophistication. |
| **Why integrate with the plugin's service classes directly?** | `commerce-ticketing/v1` endpoints call `TicketService`, `CategoryService`, `DepartmentService` in-process — no HTTP overhead, respects WordPress hooks/caching, gracefully falls back when plugin is inactive. |
| **Why `commerce-ticketing/v1` instead of using the plugin's own `tm/v1`?** | The theme owns its API contract. This namespace is stable regardless of plugin version changes. The theme can evolve its endpoints independently. |
| **Why no jQuery?** | Modern vanilla JS with `IntersectionObserver`, `fetch`, `requestAnimationFrame` — smaller payload, faster execution, no library dependency. |

---

## Codebase Alignment

### Theme Directory Structure

```
CommerceTickettingAPIs/
├── style.css                    # Theme header (Name, Author, Version, Tags)
├── functions.php                # Bootloader: enqueues assets, includes inc/ modules
├── index.php                    # Fallback template
├── front-page.php               # Landing page: Hero → Services → Features → API → About → Stats → Ticket Form
├── header.php                   # Dark fixed header with mobile hamburger menu
├── footer.php                   # Minimal copyright bar only
├── page.php                     # Page template
├── single.php                   # Single post template
├── archive.php                  # Archive template
├── search.php                   # Search results
├── searchform.php               # Search form markup
├── sidebar.php                  # Widget sidebar
├── comments.php                 # Comment template
├── 404.php                      # 404 page
├── template-parts/
│   └── content.php              # Reusable post content partial
├── assets/
│   ├── css/
│   │   └── tailwind.css         # Full design system (736 lines, no build step)
│   └── js/
│       └── main.js              # Scroll reveal, mobile menu, smooth scroll, lazy images (88 lines)
├── inc/
│   ├── theme-setup.php          # Widget areas, excerpt length, body classes
│   ├── seo.php                  # OG tags, Twitter Cards, Schema.org JSON-LD, canonical URLs
│   ├── customizer.php           # WP Customizer: primary color, header layout, footer text
│   ├── icons.php                # 40+ SVG icons via commerce_icon() + commerce_icon_variants()
│   ├── api.php                  # 7 REST endpoints under commerce-ticketing/v1
│   └── context.php              # Front-end data helpers with transient caching
└── README.md                    # This file
```

### Module Responsibilities

| File | Role | Key Functions |
|------|------|---------------|
| `functions.php` | Bootloader | `commerce_ticketing_enqueue_scripts()`, `commerce_ticketing_theme_setup()` |
| `inc/theme-setup.php` | Widgets & Config | Registers 3 sidebars, sets excerpt length, body classes |
| `inc/seo.php` | SEO & Schema | OG/Twitter meta tags, JSON-LD (Article/WebSite), canonical URL |
| `inc/customizer.php` | Customizer | Primary color picker, header layout select, footer text area |
| `inc/icons.php` | SVG Icons | `commerce_icon()` (stroke, w-5 h-5), `commerce_icon_variants()` (w-8 h-8) |
| `inc/api.php` | REST API | 7 endpoints, frontend JS vars via `COMMERCE_API` global |
| `inc/context.php` | Data Context | `commerce_get_ticket_stats()`, `commerce_get_categories()`, `commerce_get_departments()`, `commerce_get_api_endpoints()`, `commerce_get_features()` |

### REST API Endpoints

| Method | Route | Auth | Description | Backed By |
|--------|-------|------|-------------|-----------|
| `GET` | `/status` | Public | System status + workflow config | `WorkflowService` |
| `GET` | `/tickets/stats` | Public | Ticket counts by status & priority | `TicketService::getStats()` |
| `GET` | `/system/health` | Public | PHP/WordPress environment health | Direct checks |
| `GET` | `/categories` | Public | All ticket categories (cached 5 min) | `CategoryService::getFlat()` |
| `GET` | `/departments` | Public | All support departments (cached 5 min) | `DepartmentService::getAll()` |
| `GET` | `/knowledgebase` | Public | Knowledgebase articles (cached 5 min) | `WP_Query` on `tm_kb_article` |
| `POST` | `/tickets` | Logged-in | Create a new ticket | `TicketService::create()` |

### How the Plugin Integration Works

```
                    ┌─────────────────────────────────────────┐
                    │     CommerceTickettingAPIs Theme         │
                    │                                          │
                    │  front-page.php                          │
                    │    ├── commerce_get_ticket_stats() ──────│──→ TicketService, CategoryService, etc.
                    │    ├── commerce_get_categories()  ──────│──→ CategoryService::getFlat()
                    │    ├── commerce_get_departments() ──────│──→ DepartmentService::getAll()
                    │    └── AJAX POST /tickets         ──────│──→ TicketService::create()
                    │                                          │
                    │  inc/api.php                              │
                    │    └── 7 REST endpoints          ────────│──→ Plugin service classes (in-process)
                    │                                          │
                    │  inc/context.php                           │
                    │    └── Transient caching (5 min TTL)     │
                    └─────────────────────────────────────────┘
                                      │
                    ┌─────────────────▼─────────────────────────┐
                    │        ticket-management Plugin            │
                    │                                            │
                    │  Services: TicketService, CategoryService, │
                    │  DepartmentService, WorkflowService,       │
                    │  KnowledgebaseService, AssignmentService   │
                    │                                            │
                    │  Repositories: TicketRepository,           │
                    │  CategoryRepository, DepartmentRepository, │
                    │  AgentRepository, WorklogRepository        │
                    │                                            │
                    │  DB Tables: tm_tickets, tm_categories,     │
                    │  tm_departments, tm_worklogs, tm_attachments│
                    └───────────────────────────────────────────┘
```

**Fallback behavior:** When the plugin is inactive, every function returns static demo data so the theme remains fully browsable.

### Front-Page Section Flow

```
1. HERO          — Dark gradient background + radial glows + decorative rings + grid pattern
2. SERVICES      — Light section. Real plugin categories & departments (or static fallback)
3. FEATURES      — Mid section. Plugin capabilities (or enterprise feature set)
4. API ENDPOINTS — Light section. 7 endpoints with method badges
5. STATS         — Dark section. Real ticket stats in glassmorphism cards (flex row)
6. ABOUT         — Light section. Creator card with avatar
7. TICKET FORM   — Mid section. AJAX form (only if plugin active + user logged in)
8. FOOTER        — Dark bar: copyright + "Built by Gideon"
```

### Design System (tailwind.css)

| Category | Details |
|----------|---------|
| **Primary palette** | Indigo `#4f46e5`, Violet `#7c3aed`, Teal `#0d9488`, Amber `#d97706` |
| **Dark bg** | `#0c0f1a` → `#141828` → `#1a1f35` gradient |
| **Header** | Fixed, `rgba(12,15,26,0.92)` with backdrop blur, white text, indigo hover |
| **Hero** | Deep navy gradient `#080b17` → `#1a1040`, 3 glow orbs, 3 decorative rings, grid pattern overlay |
| **Sections** | `.section-dark` (gradient), `.section-light` (white), `.section-mid` (gray→white) |
| **Patterns** | `.section-grid` (48px dot grid with radial mask), `.geo-dots`, `.geo-triangle`, `.geo-ring`, `.geo-cross` |
| **Cards** | `.card` (white + border + hover lift), `.card-accent` (left border that fills on hover) |
| **Glassmorphism** | `rgba(255,255,255,0.03)` bg + `backdrop-filter: blur(12px)` on `.stat-card`, `.card-dark` |
| **Stat values** | Gradient text: `white → indigo` via `background-clip: text` |
| **Method badges** | `.badge-get` (green), `.badge-post` (indigo) |
| **Buttons** | `.btn-primary` (indigo), `.btn-white`, `.btn-white-outline`, `.btn-outline` |
| **Typography** | Inter font, responsive scale from `text-xs` to `text-5xl` |
| **Reveal** | `.reveal` → fade+slide up via IntersectionObserver |
| **Responsive** | Breakpoints: 640px (sm), 768px (md), 1024px (lg), 1280px (xl) |

### JavaScript (main.js)

| Feature | Implementation |
|---------|---------------|
| Scroll reveal | `IntersectionObserver` with 0.1 threshold, 40px root margin |
| Header scroll | `requestAnimationFrame`-throttled, adds `.scrolled` class after 50px |
| Mobile menu | Click toggle, close on outside click, `aria-expanded` for a11y |
| Smooth scroll | Delegated click on `a[href^="#"]`, offset by 80px for fixed header |
| Lazy images | Sets `loading="lazy"` on content/post images |
| Dynamic content | `MutationObserver` re-initializes reveal on AJAX-loaded content |

---

## Requirements

- **WordPress:** 6.0+
- **PHP:** 8.0+
- **Plugin (optional):** `ticket-management` (for live data and ticket submission)

## Installation

1. Copy the `CommerceTickettingAPIs` folder to `wp-content/themes/`
2. (Optional) Activate the `ticket-management` plugin for full functionality
3. Go to **Appearance > Themes** and activate **CommerceTickettingAPIs**
4. Set **Settings > Reading > Your homepage displays** to "A static page" → select "Front Page"
5. The front-page is now live with real plugin data (or static demo content)

## Local Development (XAMPP)

```
Theme path:  C:\xampp\htdocs\ticket-management\wp-content\themes\CommerceTickettingAPIs\
Plugin path: C:\xampp\htdocs\ticket-management\wp-content\plugins\ticket-management\
WP root:     C:\xampp\htdocs\ticket-management\
```

All PHP files pass `php -l` syntax validation with zero errors.
CSS is self-contained — no build tools required.

## Customizer Options

1. **Colors > Primary Color** — change the indigo accent site-wide
2. **Theme Options > Header Layout** — Default or Centered
3. **Theme Options > Footer Copyright Text** — custom footer text

## License

GPL v2 or later — see `style.css` and `LICENSE` (if included).
