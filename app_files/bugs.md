# Admin Panel: Bugs and UI Issues

Audit date: 23 Dec 2026. Scope: the admin panel (`/backend`, `/login`) plus two public-site bugs found along the way.

Found by reading the code. Local MySQL was off, so items marked **(check live)** have not been reproduced in a browser yet.

Status: `todo` / `doing` / `fixed`

Notes on fixes:
- **S1:** after 5 failed logins in a minute, the login form is blocked for a minute (shows a "Too Many Requests" page).
- **S4:** "Forgot password?" was removed, since there's no reset flow. Passwords are managed in the ERP.
- **B8:** files are only deleted when no other record uses them; two products currently share one image.
- **U13:** Every list now has pagination (20 per page, 24 for posts). Every list also has a search box (`adminSearch()` helper + `backend/partials/search`).
- **UI redesign:** All admin pages use the new layout (`public/assets/css/admin.css`, Bootstrap 5 only, partials in `backend/partials/`). Editors load only on pages that use them.
- **Page SEO:** New admin screen for Home, About Us and Contact Us SEO (`page_seos` table). Run `php artisan migrate --force` on the server after deploying.

---

## 1. Critical: fix first

| # | Problem | Where | Status |
|---|---|---|---|
| B1 | **Contact form is broken.** The route calls a method named `secnd`, but the controller method is `send`. Every submission on the Contact page fails with an error, and no enquiry email is sent. **(check live)** | `routes/web.php:56` | fixed |
| B2 | **Admin passwords are written to the log in plain text.** On every failed login, the typed password is saved to `storage/logs/laravel.log`. A typo of the real password ends up readable on disk. | `AuthController.php:54-58` | fixed |
| B3 | **Quote lead admin pages are public and broken.** `/quoteleaddetails` is outside the login check, so anyone can open it. The list page view is an empty file, and `create`, `edit`, `update` and `destroy` don't exist in the controller. Admins have no working screen to see leads. | `routes/web.php:76-83`, `QuoteLeadController.php`, `quoteleads/list.blade.php` | fixed |

## 2. Broken admin features

| # | Problem | Where | Status |
|---|---|---|---|
| B4 | **Product form: existing categories can't be selected.** The script reads `cat.name`, but the data uses `cat.category`. The dropdown shows blank or "undefined" options, and on Edit the current category isn't pre-selected. Since the field is required, saving an existing product fails unless you pick "Add New Category". **(check live)** | `product/form.blade.php:173-176` | fixed |
| B5 | **Package image disappears when replaced.** On update, the old image is deleted but the new path is saved to `product_image` (wrong field) instead of `image`. The package is left pointing to a deleted file. | `ProductPackageController.php:69-75` | fixed |
| B6 | **Package features can't be fully cleared, and empty rows are saved.** Create saves the filtered list to an unused `faqs` key and keeps the unfiltered one. Update double-encodes the JSON, and removing all features leaves the old ones in place. | `ProductPackageSubscriptionController.php:58-71, 114-116` | fixed |
| B7 | **Testimonial image replace leaves the old file behind.** The other modules delete the old image; this one doesn't. | `TestimonialController.php:67-70` | fixed |
| B8 | **Deleting any item leaves its uploaded files on disk** (blogs, logos, sliders, packages, portfolio, testimonials, products). Storage keeps growing. | every controller's `destroy()` | fixed |
| B9 | **Portfolio website "file" replacements go to the wrong folder.** Create uses `portfolio_files`; update uses `portfolio_images`. | `PortfolioWebsiteController.php:74-75` | fixed |
| B10 | **JavaScript error on Portfolio Website and Video forms.** The preview script looks for `#image`, which doesn't exist on those forms. | `portfolio-websites/form.blade.php:78-86`, `portfolio-videos/form.blade.php:49-57` | fixed |

## 3. Login and security

| # | Problem | Where | Status |
|---|---|---|---|
| S1 | **No limit on login attempts**, so passwords can be guessed without slowing down. | `routes/web.php:73` | fixed |
| S2 | **The login page says whether an account exists** ("User not found" vs "Invalid credentials"). | `AuthController.php:45-47` | fixed |
| S3 | **Login field only accepts an email**, but login checks `loginId`. A loginId that isn't an email can't log in. | `auth/login.blade.php:47`, `AuthController.php:34` | fixed |
| S4 | **"Remember me" does nothing**, and **"Forgot password?" is a dead link.** | `auth/login.blade.php:65-71` | fixed |
| S5 | **Logout is a GET link**, so another site can log an admin out. It should be a POST form. | `routes/web.php:74`, `layout/header.blade.php:35` | fixed |
| S7 | **Every ERP employee can log in to the website admin.** Login checks the `employeeDetails` table (104 staff accounts), with no role check. Decide who should have access before changing this. | `AuthController.php`, `app/Models/User.php` | todo |
| S6 | **Login page has leftover template text** ("Crush it Able", "PuffinTheme") in its meta tags. | `auth/login.blade.php:8-9` | fixed |

## 4. UI problems

| # | Problem | Where | Status |
|---|---|---|---|
| U1 | **Validation errors appear outside the page**, above `<head>`, so they render at the very top, unstyled. | `layout/app.blade.php:3-11` | fixed |
| U2 | **Two CSS frameworks fight each other.** Tailwind (CDN build, not meant for production) and Bootstrap are both loaded. | `layout/head.blade.php` | fixed |
| U3 | **Two rich text editors are loaded on every page** (Summernote and CKEditor), plus jQuery, for pages that use one or none. | `layout/head.blade.php:21-28` | fixed |
| U4 | **Dashboard is empty.** All stat cards are commented out. | `dashboard/stats.blade.php` | fixed |
| U5 | **Header title always says "Dashboard Overview"** on every page. | `layout/header.blade.php:9` | fixed |
| U6 | **Footer says "© 2025 Your Company"**, with dead Privacy, Terms and Support links. | `layout/footer.blade.php` | fixed |
| U7 | **Sidebar has no active-page highlight**, every link says "Add …" even though it opens a list, and there's no Quote Leads link. | `layout/sidebar.blade.php` | fixed |
| U8 | **Wrong page titles:** Blog create says "Create Testimonial Detail"; Package edit says "Edit Blog Detail". | `blog/create.blade.php:4`, `package/edit.blade.php:4` | fixed |
| U9 | **Wrong Cancel buttons:** Slider, Portfolio Video and Portfolio Post forms all go back to Portfolio Websites. | `slider/form.blade.php:104`, `portfolio-videos/form.blade.php:47`, `portfolio-posts/form.blade.php:21` | fixed |
| U10 | **Wrong delete prompts:** "Delete this testimonial?" on websites and posts; "Delete this product detail?" on packages, logos and subscriptions. | list views | fixed |
| U11 | **Wrong success messages:** package update says "Detail created." | `ProductPackageController.php:81` | fixed |
| U12 | **Blog list shows raw HTML** in the Description column. | `blog/list.blade.php:47-49` | fixed |
| U13 | **No pagination or search** on any list page. Pagination and search added to every list (except image-only Portfolio Posts). | all list views | fixed |
| U14 | **Form labels are confusing:** "Product SEO Meta Tags" on blog and package forms; "Website Name" on the video form; "Thmbnail" typo; Blog slug is marked required in the form but optional on the server. | various forms | fixed |
| U15 | **Bootstrap icons are used but not loaded** (`bi bi-plus-lg` on "Add New" buttons), so the icons don't show. | list views | fixed |
| U16 | **Header and sidebar show a placeholder profile picture** instead of the admin's name or initials. | `layout/header.blade.php:20`, `layout/sidebar.blade.php:86` | fixed |

## 5. Cleanup (low priority)

| # | Problem | Where | Status |
|---|---|---|---|
| C1 | **Debug logging left in views and controllers**, e.g. `Log::info` inside list and form views, and full request data logged on every quote lead. | `package-subscription/list.blade.php:36-39`, `blog/form.blade.php:51`, `QuoteLeadController.php:27`, others | fixed |
| C2 | **Unused files:** `CategoryController` points to a view that doesn't exist; `package-subcategory/list.blade.php` duplicates the subscription list. | `CategoryController.php`, `package-subcategory/` | fixed |
| C3 | **Product FAQs are double-encoded** (encoded by hand and again by the model). It works, but makes the data awkward to read or edit. | `ProductController.php:93-102, 159-168` | fixed |
| C4 | **`ProductPackageController` saves `$request->all()`** instead of the validated fields. | `ProductPackageController.php:35, 66` | fixed |
| C5 | **Slider "Choose" option has a stray value** printed into its tag. | `slider/form.blade.php:26` | fixed |
