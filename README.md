# Mentawai Surf Journey (MSJ)

Full-stack web application and management console for **Mentawai Surf Journey**, built to manage surf camp bookings, dynamic promotions, bilingual content, and executive analytics.

Live Production: [mentawaisurfjourney.com](https://mentawaisurfjourney.com)

---

## Preview

### Landing Page & Availability Search
<img src="docs/images/landing-page.png" alt="Mentawai Surf Journey Landing Page" width="100%" />

### Executive Dashboard (Admin Console)
<img src="docs/images/executive-dashboard.png" alt="MSJ Executive Dashboard" width="100%" />

---

## Key Features

- **Bilingual Public Website (EN / ES):** SEO-first native Blade SSR, dynamic `sitemap.xml`, surf spots, surf journal, and instant WhatsApp booking flow.
- **Executive Dashboard:** Real-time booking inquiries vs. confirmed tracking, 12-month net EUR trend analytics, and booking status distribution.
- **CMS & Operations:** Manage packages, rates, promotions, blocked dates, surf spots, journal articles, gallery, and FAQs.
- **Security & Performance:** Role-based Admin & Guest dashboards, rate-limited authentication, auto-WebP image handling, and custom HTTP error pages.

---

## Tech Stack

- **Backend:** PHP 8.4, Laravel 12, MySQL
- **Frontend:** Blade Templates, Tailwind CSS, JavaScript (jQuery/AJAX), GSAP
- **Deployment:** cPanel Hosting, Vite, Git

---

## Local Setup

```bash
git clone [https://github.com/liibertus/msj.git](https://github.com/liibertus/msj.git)
cd msj
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
php artisan serve