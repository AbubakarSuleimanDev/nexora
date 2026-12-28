# Nexora Digital — WordPress Showcase Theme

A lightweight business website and blog theme for a recruiter-facing WordPress portfolio demonstration.

## Included
- Responsive homepage with hero, services and latest posts
- Standard WordPress pages for About, Services and Contact
- Blog archive and individual article templates
- Featured image support and responsive navigation
- Native WordPress pages, posts, menus and editor content
- No page-builder or premium plugin dependency

## Install locally
1. Extract this ZIP.
2. Copy the `nexora-digital` folder into `wp-content/themes/`.
3. In WordPress Admin, go to **Appearance → Themes** and activate **Nexora Digital**.
4. Create pages: Home, About (slug `about`), Services (slug `services`), Blog (slug `blog`) and Contact (slug `contact`).
5. Go to **Settings → Reading**. Set Homepage to a static page: Homepage = Home; Posts page = Blog.
6. Under **Appearance → Menus**, create a menu with Home, About, Services, Blog and Contact; assign it to Primary Menu.
7. Add sample articles under **Posts → Add New** and set featured images.
8. Go to **Settings → Permalinks** and click **Save Changes**.

## Suggested content
- About: company overview, approach and values.
- Services: Website Design, Software Solutions and Digital Consulting.
- Contact: demonstration email, phone and service area. The contact page is a content page; add a trusted form plugin only if a working submission form is needed.

This is a theme package, not a full WordPress installation. Install it into an existing site's `wp-content/themes/` directory. Use fictional demo details and images you have permission to use.


## Automatic first-run setup (updated)

When the theme is active, it creates any missing Home, About, Services, Blog and Contact pages, then configures the homepage, posts page and primary menu only where those settings are not already configured. Existing pages and an already assigned primary menu are preserved. Review the generated page content and replace the sample contact details with your real business information. The Contact page is informational; no contact form is included.

After activating or updating the theme, open **Settings → Permalinks** and click **Save Changes** once to refresh WordPress rewrite rules.
