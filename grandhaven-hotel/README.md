# Grandhaven Hotel — Luxury Boutique Hotel WordPress Theme

**Grandhaven Hotel** is a bespoke, production-ready WordPress theme designed for a fictional five-star coastal boutique hotel. Built with PHP 8.2+, modern HTML5/CSS3, and vanilla JavaScript, it demonstrates senior WordPress theme engineering, editorial hospitality design, and secure dynamic content management.

---

## Project Overview

- **Brand Identity:** Warm ivory surfaces (`#F8F5F0`), deep charcoal typography (`#1E1D1B`), and muted champagne-gold accents (`#B59A6B`), paired with editorial serif headings (*Cormorant Garamond*) and clean sans-serif body copy (*Plus Jakarta Sans*).
- **Zero Page-Builder Bloat:** Powered by native WordPress Custom Post Types, Custom Meta Boxes, Gutenberg Block Patterns, and the WordPress Customizer.
- **Honest Booking Enquiry Architecture:** Includes a validated booking enquiry workflow that stores requests in both a custom database table (`wp_gh_enquiries`) and a `gh_enquiry` Custom Post Type, while explicitly clarifying that enquiries are **not** confirmed reservations.

---

## Technical Architecture

```text
grandhaven-hotel/
├── style.css                     # WordPress theme metadata header
├── functions.php                 # Theme bootstrap & module loader
├── index.php                     # Journal / archive fallback
├── front-page.php                # 12-section luxury editorial homepage
├── header.php                    # Sticky/transparent header & mobile drawer
├── footer.php                    # Dynamic multi-column footer & search
├── archive-gh_room.php           # Filterable Rooms & Suites archive
├── single-gh_room.php            # Individual room detail & related rooms
├── single.php / page.php         # Editorial post & page templates
├── search.php / 404.php          # Search results & 404 error page
├── screenshot.png                # 1200×900 theme directory screenshot
├── inc/
│   ├── theme-setup.php           # Supports, image sizes, menus, widgets, enqueueing
│   ├── custom-post-types.php     # CPTs: Rooms, Experiences, Dining, Offers, Testimonials, Events, Enquiries
│   ├── meta-boxes.php            # Structured metadata & gallery attachment fields
│   ├── booking-handler.php       # Nonce-verified AJAX/POST booking enquiry & newsletter handlers
│   ├── customizer.php            # Brand colors, hero media/copy, contact & currency options
│   ├── breadcrumbs.php           # Accessible breadcrumb trail
│   ├── block-patterns.php        # Reusable Gutenberg editorial block patterns
│   ├── template-tags.php         # Helper functions & Schema.org JSON-LD output
│   └── demo-content.php          # Automatic fictional demo content seeder on activation
├── page-templates/               # 11 custom page templates (About, Rooms, Dining, Experiences, Spa, Events, Gallery, Offers, Contact, Booking Enquiry, Privacy)
├── template-parts/               # Reusable partials (Hero, Booking Bar, Room Card, Page Header)
├── assets/
│   ├── css/main.css              # Design system, responsive grids, reduced-motion support
│   ├── css/editor-style.css      # Gutenberg editor typography & palette
│   ├── js/main.js                # Navigation, scroll reveals, lightbox, validation, AJAX
│   └── images/                   # Curated architectural & hospitality photography
└── languages/
    └── grandhaven-hotel.pot      # Translation template
```

---

## Installation & Theme Activation

1. Download `grandhaven-hotel.zip`.
2. In your WordPress Dashboard, navigate to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Upload `grandhaven-hotel.zip` and click **Install Now**.
4. Click **Activate**.

Upon activation, the theme automatically:
- Creates the `wp_gh_enquiries` custom database table.
- Flushes rewrite rules for `/rooms/` and custom post types.
- Seeds fictional demo content (6 Rooms, 4 Experiences, 3 Dining venues, 4 fictional demo Testimonials, 3 Special Offers, 3 Event spaces, and all standard Pages with assigned templates).

---

## Homepage Configuration

- **Static Front Page:** Automatically configured on activation (`Settings → Reading → A static page → Home`).
- **Hero & Intro Copy:** Edit via **Appearance → Customize → Grandhaven Hotel Options** (Hero photograph/video URL, headline, introduction, CTA text, and Sanctuary introduction).
- **Featured Rooms:** Edit any Room in **Rooms & Suites** and check **Feature on Homepage** in the *Room Specifications & Gallery* meta box.

---

## Managing Content

### Managing Rooms
Navigate to **Rooms & Suites → Add New Room**:
- Assign a **Room Category** (`Coastal Rooms`, `Signature Suites`, `Private Villas`, `Penthouse Residences`).
- Set a **Featured Image** and optionally comma-separated Media Library IDs in **Gallery Attachment IDs**.
- Fill in **Maximum Occupancy**, **Bed Configuration**, **Room Size**, **View Type**, optional **Indicative Starting Rate**, and **In-Room Amenities** (one per line).

### Managing Experiences, Dining & Special Offers
- **Experiences:** Manage via **Experiences** (supports Duration and Season metadata).
- **Dining:** Manage via **Dining** (supports Culinary Style, Opening Hours, and Dress Code).
- **Special Offers:** Manage via **Special Offers** (supports Highlight Label and Validity Window).

---

## Booking Enquiries vs. Confirmed Reservations

- **Enquiry Workflow:** Guests can initiate a search from the homepage booking bar (which validates dates and guest counts) and submit their full request on the **Booking Enquiry** page.
- **Security:** Protected with WordPress nonces (`grandhaven_booking_enquiry`), strict server-side sanitization, `DateTimeImmutable` date validation, `is_email()` checks, and prepared `$wpdb->insert()` queries.
- **Storage & Notification:** Each submission is stored in both `wp_gh_enquiries` (ready for future PMS/booking engine API integration) and the **Booking Enquiries** admin menu, and triggers an email notification via `wp_mail()`.
- **Important Distinction:** Submitting the form **only registers an availability enquiry** for concierge review. The theme never processes payments, fabricates live room inventory, or claims a reservation is confirmed.

---

## Setting Up Menus & Customizing Branding

- **Menus:** Manage **Primary Navigation**, **Footer Explore Menu**, and **Footer Legal Menu** under **Appearance → Menus**.
- **Branding:** Upload a custom logo under **Appearance → Customize → Site Identity**, and adjust the Ivory, Charcoal, and Champagne Gold palette under **Grandhaven Hotel Options → Brand Palette**.

---

## Troubleshooting

- **404 on `/rooms/` or single room URLs:** Visit **Settings → Permalinks** and click **Save Changes** to flush WordPress rewrite rules.
- **Emails not arriving locally:** Local environments (such as LocalWP or MAMP) require an SMTP plugin or Mailpit/Mailhog to intercept `wp_mail()` dispatches.
- **PHP Version:** Requires **PHP 8.2+** and **WordPress 6.4+**.
