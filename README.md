# Nexora Digital — WordPress Business Website

A clean, responsive WordPress business website built with a custom theme for a fictional digital services brand. The project demonstrates practical WordPress theme development, reusable PHP templates, responsive front-end styling, and integration with WordPress pages, menus, and blog content.

> **Project type:** WordPress custom theme  
> **Project name:** Nexora Digital  
> **Status:** Completed showcase project  
> **Platform:** WordPress

---

## Overview

Nexora Digital is a business website concept for a digital services company. It provides a clear presentation of the brand, its services, company information, and published articles through a simple WordPress-powered content structure.

The project was intentionally kept lightweight. It uses WordPress's built-in page and post functionality rather than introducing unnecessary custom database tables or complex dependencies.

## Key Features

- **Business homepage** with a clear introduction and calls to action.
- **About page** for company information and positioning.
- **Services page** presenting the business's service offering.
- **Blog listing** powered by standard WordPress posts.
- **Single article pages** using WordPress post content.
- **Contact page** displaying contact information and a contact prompt.
- **Responsive layout** designed for desktop, tablet, and mobile screens.
- **Primary navigation** integrated with WordPress menu functionality.
- **WordPress page setup assistance:** on theme activation, the theme can create the core site pages when they do not already exist and configure the homepage/blog page where appropriate.
- **Custom 404 page** for unavailable URLs.
- **Lightweight front end** with no required page-builder dependency.

**Contact page note:** The current showcase version is a contact-information page. It does not include a working form submission or email-delivery backend.

## Technology Stack

| Technology | Purpose |
|---|---|
| WordPress | Content management system |
| PHP | Theme logic and WordPress template integration |
| HTML5 | Page structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | Navigation interaction |
| MySQL/MariaDB | WordPress database |

## Theme Structure

The custom theme is organised using standard WordPress theme files:

```text
nexora-digital/
├── assets/
│   └── js/
│       └── navigation.js
├── 404.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── single.php
├── style.css
└── README.md
```

### Main theme files

- `functions.php` — registers theme features, styles and scripts, and handles the initial site-page/menu setup.
- `front-page.php` — renders the business homepage.
- `page.php` — displays standard WordPress pages.
- `single.php` — displays individual blog posts.
- `index.php` — provides the general fallback template.
- `404.php` — displays the not-found page.
- `header.php` and `footer.php` — provide the shared site layout and navigation.
- `assets/js/navigation.js` — supports the responsive navigation interaction.
- `style.css` — contains the theme metadata and front-end styles.

## Pages and Content

The theme is designed around the following pages:

| Page | Purpose |
|---|---|
| Home | Introduces Nexora Digital and directs visitors to key sections |
| About | Presents the company and its approach |
| Services | Outlines the services offered |
| Blog | Displays published WordPress posts |
| Contact | Provides contact information and a contact prompt |

The blog uses standard WordPress posts. Add, edit, categorise, and publish articles from the WordPress dashboard.

## Installation

### Requirements

- A working WordPress installation
- PHP version supported by the installed WordPress release
- MySQL or MariaDB
- Apache or another supported web server

### Install the theme locally

1. Download and extract the theme ZIP.
2. Copy the `nexora-digital` folder into:

   ```text
   wp-content/themes/
   ```

3. Sign in to the WordPress administration area.
4. Navigate to **Appearance → Themes**.
5. Activate **Nexora Digital**.
6. Review the generated pages under **Pages → All Pages**.
7. Check **Settings → Reading** and confirm the homepage and posts page.
8. Check **Appearance → Menus** and confirm the primary navigation is assigned.
9. Open **Settings → Permalinks** and click **Save Changes** to refresh rewrite rules.
10. Add your own page copy, blog posts, images, and contact details.

### Local development example

If WordPress is installed in the XAMPP `htdocs` directory as `nexora`, the local site may be available at:

```text
http://localhost/nexora/
```

The exact URL depends on the local folder and virtual-host configuration.

## WordPress Database Configuration

The theme does not require a separate database or custom SQL import. It uses the database configured by the WordPress installation.

For a typical local XAMPP setup, the WordPress `wp-config.php` database settings may look like this:

```php
define( 'DB_NAME', 'nexora_db' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );

$table_prefix = 'wp_';
```

Use the actual database username and password configured on your machine. Do not upload database credentials to a public repository.

## Customisation

You can adapt the site to another business by:

1. Updating the site title and tagline in **Settings → General**.
2. Editing the Home, About, Services, and Contact page content.
3. Updating the primary menu in **Appearance → Menus**.
4. Replacing sample content and images with approved brand assets.
5. Publishing relevant articles through **Posts → Add New**.
6. Reviewing the site at desktop, tablet, and mobile widths after making changes.

## Testing Checklist

Before presenting or deploying the project, verify the following:

- [ ] Homepage loads correctly.
- [ ] About, Services, Blog, and Contact links open the correct pages.
- [ ] Primary navigation works on desktop and mobile.
- [ ] Blog listing displays published posts.
- [ ] Individual blog posts open correctly.
- [ ] Featured images and article content display as expected.
- [ ] The 404 page appears for an invalid URL.
- [ ] Layout remains readable at mobile and tablet widths.
- [ ] No placeholder copy, broken images, or unfinished links remain.
- [ ] WordPress permalinks are saved after deployment.

## Screenshots

Add screenshots of the completed website to a `screenshots/` directory in this repository, then replace the example paths below with the actual image filenames.

```text
screenshots/
├── homepage.png
├── about.png
├── services.png
├── blog.png
├── single-post.png
└── contact.png
```

Suggested README embeds:

```md
![Nexora Digital homepage](screenshots/homepage.png)
![Services page](screenshots/services.png)
![Blog page](screenshots/blog.png)
```

## Deployment

The theme can be deployed to any hosting environment that supports WordPress.

For a standard WordPress deployment:

1. Set up the hosting account, domain, database, and WordPress installation.
2. Upload the theme folder to `wp-content/themes/` using the hosting file manager or FTP.
3. Activate the theme from **Appearance → Themes**.
4. Check the homepage, posts page, and primary menu settings.
5. Save **Settings → Permalinks**.
6. Replace local/sample content and verify all links and images.
7. Test the website on desktop and mobile.

For GitHub, publish the **custom theme source code and this README**. A complete WordPress installation, `wp-admin`, `wp-includes`, database exports, uploads containing private data, and configuration files with credentials should not be committed to the theme repository.

## Project Scope and Limitations

This showcase focuses on a lightweight business website and WordPress theme implementation.

The current version does not include:

- A custom contact-form submission system
- Online payments or e-commerce
- User registration or membership features
- Custom database tables
- A page-builder dependency

These features can be added in a future version if the project requirements call for them.

## What This Project Demonstrates

- Building a custom WordPress theme using PHP templates.
- Working with WordPress pages, posts, menus, and theme settings.
- Separating shared layout components into reusable theme files.
- Implementing responsive navigation and front-end styling.
- Structuring a maintainable theme repository.
- Preparing a WordPress project for local testing and hosting deployment.

## Author

**Abubakar Suleiman**  
Full-Stack Software Developer  
Abuja, Nigeria

- GitHub: https://github.com/Danshehuisah/

---

*This project is a portfolio demonstration. Replace all sample business content, contact information, and imagery with authorised details before using the theme for a real organisation.*
