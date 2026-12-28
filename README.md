# Nexora Digital — WordPress Business Website

A modern, responsive business website built with WordPress and a custom PHP theme. This project demonstrates practical WordPress theme development, reusable template architecture, responsive front-end implementation, and content management integration.

## Project Overview

Nexora Digital is a business website concept for a digital services company. It presents company information, services, published articles, and contact information through a clean interface.

The project uses WordPress's native content management capabilities and a lightweight custom theme, avoiding unnecessary dependencies and complex backend functionality.

## Live Demo

- **Website:** [Add deployed website URL]
- **GitHub Repository:** [Add repository URL]

## Screenshots

Add actual screenshots to the `screenshots/` directory.

| Homepage | Services |
|---|---|
| ![Homepage](screenshots/homepage.png) | ![Services](screenshots/services.png) |

| About | Blog |
|---|---|
| ![About](screenshots/about.png) | ![Blog](screenshots/blog.png) |

| Single Article | Contact |
|---|---|
| ![Article](screenshots/single-post.png) | ![Contact](screenshots/contact.png) |

## Key Features

- Responsive business website layout.
- Custom WordPress theme.
- Business homepage with clear navigation and calls to action.
- About and Services pages.
- WordPress-powered blog and article pages.
- Contact information page.
- Responsive navigation interaction.
- Custom 404 error page.
- WordPress menu integration.
- Initial site-page setup where required.
- Reusable PHP template structure.
- No mandatory page-builder dependency.

## Technology Stack

| Technology | Implementation |
|---|---|
| WordPress | Content management system |
| PHP | Theme logic and WordPress integration |
| HTML5 | Page structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | Navigation interaction |
| MySQL | WordPress database |

## Theme Architecture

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

### Core Components

| File | Responsibility |
|---|---|
| `functions.php` | Theme configuration, asset registration and initial site setup |
| `front-page.php` | Homepage presentation |
| `header.php` | Site header and primary navigation |
| `footer.php` | Shared footer layout |
| `page.php` | Standard WordPress page template |
| `single.php` | Individual blog post template |
| `index.php` | General fallback template |
| `404.php` | Custom not-found page |
| `style.css` | Theme metadata and visual styling |
| `assets/js/navigation.js` | Responsive navigation behaviour |

## WordPress Implementation

- Standard WordPress pages provide business information.
- WordPress posts power the blog.
- WordPress menus manage primary navigation.
- Theme templates control the presentation of pages and articles.
- Theme activation assists with creating initial site pages where they do not already exist.

This keeps the implementation maintainable and allows administrators to manage content through the WordPress dashboard.

## Installation and Setup

### Requirements

- WordPress
- PHP version supported by the installed WordPress release
- MySQL or MariaDB
- Apache or another supported web server

### Installation

1. Download or clone this repository.
2. Copy the `nexora-digital` folder into `wp-content/themes/`.
3. Sign in to the WordPress administration area.
4. Navigate to **Appearance → Themes**.
5. Activate **Nexora Digital**.
6. Review the pages created by the theme.
7. Check **Settings → Reading** to confirm the homepage and blog settings.
8. Check **Appearance → Menus** to confirm the primary navigation assignment.
9. Navigate to **Settings → Permalinks** and save the settings.
10. Replace sample content with your own business information and images.

### Local Development

For a typical XAMPP installation:

```text
C:\xampp\htdocs\nexora\
```

The local website may be available at:

```text
http://localhost/nexora/
```

### Database Configuration

The theme uses the database configured by WordPress. It does not require a separate database or custom SQL import.

Example local XAMPP configuration:

```php
define( 'DB_NAME', 'nexora_db' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );

$table_prefix = 'wp_';
```

Use the actual credentials configured on your server. Never publish database passwords or private configuration files in a public repository.

## Customisation

1. Update the site title and tagline in WordPress settings.
2. Edit the Home, About, Services, and Contact pages.
3. Update the primary navigation menu.
4. Replace sample images and content.
5. Publish articles through the WordPress dashboard.
6. Adjust theme styles to match the organisation's branding.

## Testing and Quality Assurance

Verify the following before deployment:

- Homepage renders correctly.
- Navigation and internal page links work.
- Blog listing and individual article pages open correctly.
- Featured images display as expected.
- Responsive navigation works.
- Desktop, tablet, and mobile layouts remain usable.
- The custom 404 page appears for invalid URLs.
- WordPress permalink settings are saved.

## Project Scope and Limitations

This project focuses on a lightweight business website and custom WordPress theme.

The current version does not include:

- Online payments or e-commerce.
- User membership functionality.
- A custom contact-form submission backend.
- Custom database tables.
- A mandatory page-builder dependency.

These capabilities can be introduced in a future version if required.

## Engineering Highlights

This project demonstrates practical experience in:

- Developing custom WordPress themes using PHP.
- Working with the WordPress template hierarchy.
- Integrating native WordPress pages, posts, and menus.
- Organising reusable theme components.
- Implementing responsive front-end interfaces.
- Managing theme assets and JavaScript functionality.
- Preparing a WordPress project for deployment and maintenance.

## Author

**Abubakar Suleiman**  
Full-Stack Software Developer  
Abuja, Nigeria

- GitHub: [AbubakarSuleimanDev](https://github.com/AbubakarSuleimanDev)
- Project Repository: [Nexora](https://github.com/AbubakarSuleimanDev/nexora)

**Nexora Digital** — A WordPress business website showcase project.
