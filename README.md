# PrimeMacs 🍎

A web-based Apple product reseller store built with Laravel. The idea was to create a clean, minimal storefront where customers can browse and buy Apple products — Macs, iPhones, iPads, accessories — from a reseller, not the official Apple store.

---

## What it does

- Browse Apple products by category
- View product details and pricing
- Simple and clean UI styled to match the Apple aesthetic
- Admin side for managing products and listings
- Built on Laravel with Blade templates for the frontend

---

## Tech stack

- **Laravel** — backend framework, routing, controllers
- **Blade** — templating
- **Bootstrap + Tailwind CSS** — styling (yes, both — long story)
- **SCSS** — custom styles on top
- **MySQL** — database
- **Vite** — asset bundling

---

## Getting it running locally

Make sure you have PHP 8+, Composer, and Node installed.

```bash
git clone https://github.com/kirathuta/PrimeMacs-apple-product-reseller-website-.git
cd PrimeMacs-apple-product-reseller-website-

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Set up your database in `.env`, then:

```bash
php artisan migrate
npm run dev
php artisan serve
```

Should be running at `http://localhost:8000`.

---

## Project structure

```
app/          → Controllers, Models, logic
resources/    → Blade views, SCSS
public/       → Compiled assets
routes/       → Web routes
database/     → Migrations and seeders
bootstrap/    → App bootstrapping
```

---

## Notes

This was built as a personal project to practice Laravel and full-stack web dev. It's not affiliated with Apple in any way — just a simulated reseller storefront.

Still working on a few things:
- Cart and checkout flow
- Better mobile responsiveness
- Product search and filtering

---

## License

MIT — do whatever you want with it.