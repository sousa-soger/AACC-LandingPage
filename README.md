# Advance Auto Care Centre — Landing Page

Single-page marketing site for **Advance Auto Care Centre** (Kota Samarahan, Sarawak), built with **Laravel + Blade + Tailwind CSS v4**.

## Quick start

```bash
composer install
cp .env.example .env        # then: php artisan key:generate
php artisan migrate
npm install
npm run build               # or `npm run dev` while working on styles
php artisan serve
```

Open http://localhost:8000.

## Where to edit things (no HTML required)

| What | File |
|---|---|
| Promotions banner (swap/add/hide promos) | [config/promotions.php](config/promotions.php) |
| Business info: address, phones, email, hours, socials, map | [config/site.php](config/site.php) |
| Services (active + coming soon), the form dropdown & the marquee | [config/site.php](config/site.php) → `'services'` |
| Logo | Replace [public/images/logo.png](public/images/logo.png) (shown on a white "plate" in the navbar/footer) |
| Favicon | Replace [public/favicon.png](public/favicon.png) |
| Brand colors / fonts | [resources/css/app.css](resources/css/app.css) → `@theme` block |

> The service names in `config/site.php` feed **both** the "Service Interested In" dropdown and its server-side validation, so they always stay in sync.

After editing config files, run `php artisan config:clear` if you've ever run `config:cache`. After editing CSS/Blade, run `npm run build`.

## Page structure

The page is composed in [resources/views/landing.blade.php](resources/views/landing.blade.php); each section is its own Blade component in `resources/views/components/landing/`:

`navbar` → `hero` → `promo-banner` → `services` (+ `service-card`) → `about` → `marquee` → `contact` → `footer` (+ `whatsapp-fab`)

Reusable SVG icons live in `resources/views/components/icon/`; the tricolor logo stripe is `resources/views/components/brand/stripe.blade.php`.

## Motion & animation

Two layers, both automatically disabled for visitors with **"reduce motion"** turned on:

- **[resources/js/app.js](resources/js/app.js)** — GSAP + ScrollTrigger (free for commercial use since GSAP 3.13). Handles the hero entrance timeline, scroll-in reveals (`data-reveal` attributes in the Blade files), desktop-only parallax (`data-parallax`) and magnetic buttons (`data-magnetic`), plus non-animation behaviour: navbar solid-on-scroll, scrollspy, progress bar, service-card → form pre-select, submit spinner, WhatsApp FAB.
- **[resources/css/app.css](resources/css/app.css)** — hover/looping effects (promo shine, card sheen, icon wiggles, marquee belt, FAB pulse). All keyframe usage sits inside a `prefers-reduced-motion: no-preference` media query.

To animate a new element on scroll, just add `data-reveal` (or `data-reveal="left|right|line"`) to it — no JS changes needed. With JS disabled, everything renders visible (the pre-hiding is gated on the `<html class="js">` flag).

## Contact form submissions

The form POSTs to `route('inquiry.store')`:

- **Validation:** [app/Http/Requests/StoreInquiryRequest.php](app/Http/Requests/StoreInquiryRequest.php) (required fields + phone format)
- **Handling:** [app/Http/Controllers/InquiryController.php](app/Http/Controllers/InquiryController.php) — saves to the `inquiries` table and writes a line to `storage/logs/laravel.log`. A hidden honeypot field silently drops bot submissions.
- **Viewing submissions:**
  ```bash
  php artisan tinker --execute="App\Models\Inquiry::latest()->get()"
  ```
- **TODO (future):** send an email/WhatsApp notification from `InquiryController::store()` — the hook point is marked with a `TODO` comment.

## Tests

```bash
php artisan test
```

Covers: page renders with config-driven content, form validation rules, successful submission, and the honeypot.
