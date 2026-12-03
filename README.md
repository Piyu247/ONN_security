# ONN Security — Native PHP Website

This is the standalone, production-ready PHP adaptation of the ONN Security website, migrated from the React + Vite SPA reference.

## Architecture

- **Server Environment:** PHP 8.1+ (Apache or Nginx)
- **Zero Runtime Node.js / Vite Dependency:** Rendered completely server-side.
- **Client-Side Behavior:** Modern vanilla JavaScript replacing React state, hooks, and routers.
- **Routing:** Preserves all 9 legacy `.html` URLs via Apache `.htaccess` or Nginx rewrites:
  - `/index.html` → `index.php`
  - `/services.html` → `services.php`
  - `/industries.html` → 301 Permanent Redirect to `/services.html#environments`
  - `/products.html` → `products.php`
  - `/careers.html` → `careers.php`
  - `/recruitment.html` → `recruitment.php`
  - `/about.html` → `about.php`
  - `/contact.html` → `contact.php`
  - `/policies.html` → `policies.php`

## Directory Structure

```text
php_build/
├── index.php                      # Homepage with Hero, India Map & Solutions
├── services.php                   # Services Hub with Filter & 6 Environments
├── industries.php                 # 301 redirect to services.html#environments
├── products.php                   # Product Catalogue (CCTV, Access, Fire)
├── careers.php                    # Allied Universal-inspired Careers Hub (Phases 6.1-6.6)
├── recruitment.php                # 3-step Application Wizard (?role=X support)
├── about.php                      # About ONN & Operating Philosophy
├── contact.php                    # Contact Cards & Validated Enquiry Form
├── policies.php                   # Policies & Demo Disclosure
├── .htaccess                      # Apache rewrite rules & security headers
├── nginx.conf.sample              # Nginx server configuration template
├── config/
│   ├── app.php                    # Core environment constants & helpers
│   ├── company.php                # Company profile, stats & sample roles
│   ├── services.php               # Service categories & environment data
│   └── careers.php                # Categories, stories, tracks, steps & FAQs
├── includes/
│   ├── header.php                 # HTML <head>, meta tags & styles
│   ├── navbar.php                 # Header navigation & mega-dropdown
│   ├── footer.php                 # Global footer & quick links
│   ├── floating_contact.php       # Floating WhatsApp contact badge
│   ├── modal_role_details.php     # Accessible role details modal
│   └── scripts.php                # Global script tags
├── components/
│   ├── group_facts.php            # Group Facts section (sticky stage)
│   ├── india_map_svg.php          # 36 state vector map + 33 markers
│   └── formatted_india_paths.inc  # SVG state boundaries
├── handlers/
│   ├── csrf.php                   # Session CSRF token management
│   ├── contact_submit.php         # Secure enquiry processor (safe log mode)
│   └── recruitment_submit.php     # Application processor & file validation
└── assets/
    ├── css/
    │   ├── global.css             # Base reset & typography
    │   └── components.css         # Component styling & animations
    ├── js/
    │   ├── main.js                # Nav toggle, mega-menu & contact AJAX
    │   ├── scroll_counter.js      # India map & scroll progress counters
    │   ├── services_filter.js     # Services dropdown & anchor scroll
    │   ├── careers_filter.js      # Real-time search, filters & modal
    │   ├── accordion.js           # FAQ accordion controller
    │   └── recruitment_form.js    # Multi-step wizard transition
    └── media/                     # Logos, videos, posters, vectors
```

## Local Development & Testing

Run PHP's built-in development server from within `php_build/`:

```bash
cd php_build
php -S localhost:8000
```

Open `http://localhost:8000` in your browser. All pages, interactive filters, modal dialogs, and forms function locally.

