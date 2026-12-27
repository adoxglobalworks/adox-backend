# CRI Backend Audit & Adox API Mapping

## 1. Frontend Audit Summary (`/Users/akhil/dev/next-js/adox-frontend`)

- **Framework:** Next.js `^15.5.29` (React 19), configured with `output: 'export'` (76 static pages).
- **Existing API calls:** None wired yet. All forms use `data-ax-form` with `data-endpoint=""` and `SITE.enquiryEndpoint = ""` in `public/assets/js/pages.js`.
- **Interactive forms discovered:**
  1. Global consultation popup (`#axEnquiryForm` in `public/assets/js/pages.js`)
  2. Contact page form (`#contactForm` in `app/contact/page.jsx`)
  3. Career application form (`#careersForm` in `app/careers/page.jsx`, multipart CV upload)
  4. Blogs newsletter form (`.ax-news-form` in `app/blogs/page.jsx`)
  5. Blog details mini newsletter form (`.ax-mini-news` in `app/blog-details/page.jsx`)
  6. Blog comment form (`#commentForm` in `app/blog-details/page.jsx`)
- **Static content pages that can optionally consume CMS APIs later:** `/blogs`, `/blog-details`, `/careers`, `/services`, `/portfolio`, `/contact`, `/`.

---

## 2. Endpoint Classification Matrix

| Existing / Target Endpoint | Method | Classification | Notes |
|---|---|---|---|
| `/api/v1/health`, `/api/v1/`, `/api/` | `GET` | **Reuse** | Health check (`WebController@index`). |
| `/api/v1/pages/{slug}`, `/api/v1/cms/home-page` | `GET` | **Reuse** | Reusable CMS page & homepage sections. |
| `/api/v1/insights`, `/api/v1/insights/{slug}`, `/featured-topics`, `/categories`, `/industries`, `/roles`, `/tags` | `GET` | **Reuse** | Suitable for Adox `/blogs` and `/blog-details`. |
| `/api/v1/news`, `/api/v1/news/categories`, `/api/v1/news/{slug}` | `GET` | **Reuse** | Retained for news/announcements if needed. |
| `/api/v1/industries`, `/api/v1/industries/{slug}` | `GET` | **Reuse** | Retained for industry detail pages if needed. |
| `/api/v1/capabilities`, `/api/v1/capabilities/{slug}` | `GET` | **Reuse** | Suitable for Adox services CMS. |
| `/api/v1/careers` | `GET` | **Reuse** | Suitable for Adox open positions listing. |
| `/api/v1/contact-page` | `GET` | **Refactor** | Added `more_about_adox` key alongside legacy `more_about_cri`. |
| `/api/v1/contact/{job-titles,industries,revenue-ranges,employee-ranges,countries,inquiry-types}` | `GET` | **Reuse** | Retained for backwards compatibility. |
| `/api/v1/homepage/hero-slides` | `GET` | **Reuse** | Retained for CMS-driven hero slides. |
| `/api/v1/enquiries` | `POST` | **New** | Matches Adox `#contactForm` & `#axEnquiryForm` (`name`, `email`, `phone`, `service`, `message`, `page`, `company_website`). Rate-limited (`10/min`). |
| `/api/v1/newsletter/subscribe` | `POST` | **New** | Matches Adox `.ax-news-form` & `.ax-mini-news` (`email`, `page`, `company_website`). Idempotent. Rate-limited (`10/min`). |
| `/api/v1/blog-comments` | `POST` | **New** | Matches Adox `#commentForm` (`name`, `email`, `comment`, `blog_slug`, `insight_id`, `company_website`). Defaults to `pending`. Rate-limited (`10/min`). |
| `/api/v1/blogs/{slug}/comments` | `GET` | **New** | Returns approved comments only (hides `email` and `ip_address`). |
| `/api/v1/career-applications` | `POST` | **New / Replace** | Matches Adox `#careersForm` (`name`, `email`, `phone`, `role`, `experience`, `portfolio`, `cv`, `message`, `consent`, `company_website`). Reuses `CareerService` & `career_applications` table. |
| `/api/contact/submit` | `POST` | **Review** | Legacy CRI 11-field enterprise contact endpoint kept for backwards compatibility; Adox uses `/api/v1/enquiries`. |
| `/api/career-applications` | `POST` | **Review** | Legacy CRI schema (`career_id`, `full_name`, `resume`) kept for backwards compatibility; Adox uses `/api/v1/career-applications`. |
| `POST /test-report-server` | `POST` | **Remove** | Removed unauthenticated CRI report server debug route from `routes/web.php`. |
| `GET /employee-report` | `GET` | **Remove** | Removed unauthenticated CRI report server PDF endpoint from `routes/web.php`. |

---

## 3. Refactoring Summary

- **Upgraded:** Laravel Framework `v12.78.0` → `v13.49.0`, Tinker `v2.11.1` → `v3.2.0`, PHPUnit `11.5.58` → `12.5.51`, PHP constraint `^8.2` → `^8.3`.
- **Database changes (additive, zero data loss):**
  - `enquiries` table
  - `newsletter_subscriptions` table
  - `blog_comments` table
  - Added nullable `role`, `experience`, `consent_given`, `source` columns to `career_applications` and made `career_id` nullable.
- **Branding & security cleanup:**
  - Removed CRI report server debug routes and commented password hash from `routes/web.php`.
  - Replaced hardcoded CRI email/name fallbacks in `CareerService`, `ContactService`, `ContactSubmissionAutoReply`, `contact_submission_client.blade.php`, `login.blade.php`, and `admin/careers/contacts/form.blade.php`.
  - Added `config/cors.php` controlled by `CORS_ALLOWED_ORIGINS` / `FRONTEND_URL`.
  - Added `throttle:10,1` rate limiting on public submission endpoints.
  - Updated deprecated `ValidateCsrfToken` test references to `PreventRequestForgery`.
- **Remaining CRI seeders / admin text (unresolved / needs business content):**
  - `database/seeders/*` still contain CRI Insurance sample copy (e.g. `CapabilitySeeder`, `CareerSeeder`, `CmsPageSeeder`, `InsightSeeder`, `ContactSeeder`). Replace these with approved Adox Global marketing content before running production seeds.
  - `resources/views/admin/dashboard.blade.php` and `resources/views/admin/pages/edit.blade.php` still reference CRI labels in admin UI descriptions/JS modal IDs (`moreAboutCri*`).
