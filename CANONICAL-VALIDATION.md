# Canonical & Indexing – Validation Checklist

Use this after deploying the canonical fix so only **https://elegantkaya.com** is used and Google drops the duplicate canonical issue.

---

## 1. Redirects (301)

Confirm these all **301** to **https://elegantkaya.com**:

| Request | Expected response |
|--------|---------------------|
| `http://elegantkaya.com` | **301** → `https://elegantkaya.com/` |
| `http://www.elegantkaya.com` | **301** → `https://elegantkaya.com/` |
| `https://www.elegantkaya.com` | **301** → `https://elegantkaya.com/` |

**How to check:** Browser dev tools → Network, or:

```bash
curl -I -L http://elegantkaya.com
curl -I -L http://www.elegantkaya.com
curl -I -L https://www.elegantkaya.com
```

Look for `301` and final URL `https://elegantkaya.com/`.

---

## 2. Canonical tags

- Homepage: `<link rel="canonical" href="https://elegantkaya.com/">`
- Other pages: `<link rel="canonical" href="https://elegantkaya.com/page-name">`
- No `www` in canonical.
- Only **one** canonical per page.

View source on a few pages and confirm.

---

## 3. WordPress remnants (remove from server if present)

If these exist on the server, **delete** them (site is PHP-only):

- `/wp-sitemap.xml`
- `/wp-admin/`
- `/wp-content/`
- `/wp-includes/`

Access to these paths is already blocked with **410 Gone** in `.htaccess`, but removing the files is recommended.

---

## 4. robots.txt

- Open: **https://elegantkaya.com/robots.txt**
- Must contain:
  - `User-agent: *`
  - `Allow: /`
  - `Sitemap: https://elegantkaya.com/sitemap.xml`
- Must **not** reference `wp-sitemap.xml` or any WordPress sitemap.

---

## 5. Sitemap

- Open: **https://elegantkaya.com/sitemap.xml**
- All `<loc>` URLs must be **https://elegantkaya.com/...** (no `www`, no WordPress URLs).
- Sitemap must load without errors.

---

## 6. Caches

- **Server:** Clear any OPcache / PHP / application cache.
- **CDN:** If using Cloudflare (or similar), purge cache.
- **Browser:** Hard refresh or clear cache when testing.

---

## 7. Google Search Console

- Use property: **https://elegantkaya.com** (no `www`).
- **Sitemaps:** Remove any `wp-sitemap*.xml`; submit only **https://elegantkaya.com/sitemap.xml**.
- **URL inspection:** For the homepage (and a couple of key URLs), run “Request indexing” **once** (do not repeat often).

---

## Goal

- No duplicate canonical conflict: *“Duplicate, Google chose different canonical than user”* should clear once redirects and canonicals are live and GSC is updated as above.
- Only **https://elegantkaya.com** should be used and indexed.
