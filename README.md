# NeuraCraft Digital Agency & Portfolio (Laravel 13 + LaraSEO)

Official website for **NeuraCraft** (`https://neuracraftagency.online`), an engineering-led digital agency and full-stack studio founded by **Kamar Alam Khan**.

## Stack
- **Backend**: Laravel 13 (PHP 8.4), SQLite (`enquiries`, `sessions`, `cache`)
- **SEO**: `artesaos/seotools` (LaraSEO) + `spatie/laravel-sitemap`
- **Design System**: Light editorial UI inspired by Vovty Infotech, driven by centralized CSS tokens in `config/theme.php`
- **Performance**: Server-rendered Blade HTML, compressed WebP project thumbnails, zero heavy JS framework bundle

## Centralized Content & Theme Management
- `config/theme.php` — Brand palette, fonts, spacing, shadows, border radius
- `config/site.php` — Contact details, social links (GitHub, LinkedIn, WhatsApp), founder bio, India pricing tiers (7-day ₹14,999 Starter), process, technologies, industries, testimonials, FAQs
- `config/services_data.php` — Service directory & individual SEO service landing pages
- `config/projects_data.php` — Live client websites, SaaS builds, Python/Node automations & GitHub repositories
