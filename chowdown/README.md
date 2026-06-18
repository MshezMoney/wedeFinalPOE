# CHOW DOWN

A Next.js + Tailwind CSS app for a South African street food brand with customer storefront and staff inventory dashboard.

## Features
- Dark-mode, neon-accented UI built for edgy street food branding
- Customer registration and login flow
- Staff-only portal with inventory ledger and stock entry modal
- API routes for user auth and inventory management
- Optional MongoDB integration if `MONGODB_URI` is provided

## Getting started
1. Open a terminal in `c:\xampp1\htdocs\onlineshop\chowdown`
2. Run `npm install`
3. Run `npm run dev`
4. Open `http://localhost:3000`

## Environment
Create `.env.local` if you want MongoDB support:

```
MONGODB_URI=mongodb+srv://user:pass@cluster.example.com/chowdown
MONGODB_DB=chowdown
```

## Routes
- `/` — Marketing landing page
- `/register` — Customer signup
- `/login` — Customer login
- `/staff-login` — Staff access portal
- `/customer` — Customer storefront
- `/staff` — Admin stock management dashboard

## Notes
- Customer auth is stored using a simple encoded token in `localStorage`
- Inventory API supports `GET` and `POST` for demo data tracking
- The admin dashboard includes low-stock alerts, capacity metrics, and a new item form
