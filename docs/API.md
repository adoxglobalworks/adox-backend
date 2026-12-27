# Adox Backend API Documentation (v1)

Base URL: `https://<api-domain>/api/v1`  
Required header: `Accept: application/json`  
Scope: **Services**, **Blogs**, **Portfolios**, **Careers**, and public form submissions (**Enquiries**, **Newsletter**, **Blog Comments**).  
All other website pages are managed directly inside the Adox Next.js codebase.

All public `POST` endpoints include honeypot field `company_website` (leave empty) and are rate-limited to **10 requests per minute per IP**.

---

## Health Check
- **`GET /api/v1/health`** (also `GET /api/v1/` and `GET /api/`)

---

## Services
- **`GET /api/v1/services`**
  - Optional query params: `category`, `featured=1`, `search`
- **`GET /api/v1/services/{slug}`**
  - Returns `200 OK` with service object or `404 Not Found`.

---

## Portfolios
- **`GET /api/v1/portfolios`**
  - Optional query params: `category`, `industry`, `featured=1`, `search`
- **`GET /api/v1/portfolios/{slug}`**
  - Returns `200 OK` with portfolio object or `404 Not Found`.

---

## Blogs
- **`GET /api/v1/blogs`** (alias: `/api/v1/insights`)
- **`GET /api/v1/blogs/featured-topics`**
- **`GET /api/v1/blogs/categories`**
- **`GET /api/v1/blogs/tags`**
- **`GET /api/v1/blogs/{slug}`**
- **`GET /api/v1/blogs/{slug}/comments`** — approved comments only (`email` and `ip_address` hidden)
- **`POST /api/v1/blog-comments`**
  - Fields: `name`, `email`, `comment` (min 10 chars), optional `blog_slug`, optional `insight_id`, optional honeypot `company_website`.
  - Returns `201 Created` with `status: "pending"`.

---

## Careers
- **`GET /api/v1/careers`** — open jobs & categories
- **`POST /api/v1/career-applications`** (`multipart/form-data`)
  - Fields: `name`, `email`, `phone`, `role`, optional `experience`, optional `portfolio` (URL), `cv` (required `pdf|doc|docx`, max 5MB), optional `message`, `consent` (required accepted), optional `career_id`, optional honeypot `company_website`.

---

## Enquiries (Contact & Global Consultation Popup)
- **`POST /api/v1/enquiries`**
  - Fields: `name`, `email`, `phone`, optional `service`, optional `message`, optional `page`, optional honeypot `company_website`.

---

## Newsletter
- **`POST /api/v1/newsletter/subscribe`**
  - Fields: `email`, optional `page`, optional honeypot `company_website`.
  - Idempotent: returns `201 Created` for new subscribers and `200 OK` for existing subscribers.
