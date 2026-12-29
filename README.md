# SHAREA / الشارع — static store preview

Static front-end preview (HTML/CSS/JS) of the Al-Sharea souvenir shop. The WordPress/WooCommerce theme comes in a later phase.

**Latest version (always the root):** https://aslamyh0660.github.io/sharea-store-preview/

## Versions

Every version is kept: a Git tag on its commit and a frozen copy under `versions/` that is never edited after it is created.

| Version | Git tag | Commit | Live preview | What changed |
|---|---|---|---|---|
| v21 | `v21` | latest v21 commit | https://aslamyh0660.github.io/sharea-store-preview/versions/v21/ | Micro-fixes: JSON-LD offer URLs use the clean product link, empty preview sitemap, README launch checklist + `?v=X` rule, `?v=21` cache-bust |
| v20 | `v20` | `33e4cb1` | https://aslamyh0660.github.io/sharea-store-preview/versions/v20/ | Audit fixes: 404 skip link, «من» counts in-stock only, clickable dashed option chips with toast, stale ?v / JSON-LD sku, rail sale cards, noindex + robots Disallow, checkout fallback, order wording, ?v=20 cache-bust, 12px card prices |
| v19 | `v19` | `c3dc028` | https://aslamyh0660.github.io/sharea-store-preview/versions/v19/ | Hotfix: toast is one clean line (own width, wraps only past 100vw−32px) and sits above the floating support button and buy bar on phones |
| v18 | `v18` | `2abb11f` | https://aslamyh0660.github.io/sharea-store-preview/versions/v18/ | Hotfix: support-page channel icons stay 50×50 circles when tapped (ripple host appended instead of prepended; text column selected by class, not nth-child) |
| v17 | `v17` | `a24b238` | https://aslamyh0660.github.io/sharea-store-preview/versions/v17/ | UX polish: «تومان» drops under the amount and never slides under the round card button, floating support button no longer flickers away after scrolling, search ranks title matches first (chosen sort breaks ties), bottom-nav gold pill glides from the previous tab across pages |
| v16 | `v16` | `eb1d769` | https://aslamyh0660.github.io/sharea-store-preview/versions/v16/ | Mobile/RTL polish: 44px round card buttons with 8px gap, discount badge top-right vs rank star top-left, drawn strikethrough on old prices, aligned sale prices, rails locked to horizontal scroll, featured slider fixed height with price + CTA on one row, wrapping toasts, narrow/desktop header padding restored, translucent hover fallbacks, ?demo removed from checkout, unused root logo.png removed |
| v15 | `v15` | `b0dc3a2` | https://aslamyh0660.github.io/sharea-store-preview/versions/v15/ | Coupons (SHAREA10, WELCOME50) in cart and checkout, required terms checkbox, cart noindex; audit fixes: 320px summaries, 404 on nested paths, POST-only checkout fallback, reveal safety timer, HTML escaping, storage failure and cross-tab/bfcache sync, +98 and spaced paste, sale prices on every page, from-price cards, better search (al- prefix, decimals, SKUs, variants, multi-word), shop sale/new filters, robots/sitemap/canonical, .sub leak, product cart icon on phones, color-mix and backdrop fallbacks, accessibility fixes |
| v14 | `v14` | `1c95ed9` | https://aslamyh0660.github.io/sharea-store-preview/versions/v14/ | Logic fixes, no visual change: cart cleared + sample order number after submit, trimmed fields with Arabic errors, repeated-digit postal codes rejected, only step 1 ticked before payment, stock limits in product/cart/Cart.add, out-of-stock items block checkout, orphaned variants removed, all-out products lock qty and options, SKU never stale, shop best-seller sort = home |
| v13 | `v13` | `9ba1050` | https://aslamyh0660.github.io/sharea-store-preview/versions/v13/ | Smooth motion fixes: no var(--var()) bug, real height/2 corner radii (no snapping), one chip rule, M3 ripple, stronger press, 24px/480ms staggered reveal, full hover/press matrix for 20 element families; card buttons always open the product page |
| v12 | `v12` | `32c24ff` | https://aslamyh0660.github.io/sharea-store-preview/versions/v12/ | Unified M3 Expressive motion (2 curves, 3 durations), wavy loader, featured morph slider with gold timer, drawn ticks, smooth accordions; data-driven multi-attribute product options with out-of-stock handling; symmetric corners everywhere |
| v11 | `v11` | `421d1fb` | https://aslamyh0660.github.io/sharea-store-preview/versions/v11/ | Expressive geometric homepage (scallop/clover/arch frames), 10 best sellers with rank badges, featured box, 8 new arrivals, auto-hidden sale section, full WooCommerce slot comments; shop search button submits |
| v10 | `v10` | `2f3dda8` | https://aslamyh0660.github.io/sharea-store-preview/versions/v10/ | FAB no longer jumps the page, header search opens the shop search, round search button with one focus ring, RTL arrows fixed, language menu moved to the header, taxi service removed, support form and product ask-support button removed |
| v9 | `v9` | `1b3be26` | https://aslamyh0660.github.io/sharea-store-preview/versions/v9/ | Homepage rebuilt around WooCommerce slots (categories with photos, centred; best sellers; new arrivals; featured product), benefit and service cards, services accordion, new search sheet, order-summary fix |
| v8 | `v8` | `dec4e4d` | https://aslamyh0660.github.io/sharea-store-preview/versions/v8/ | Standard sections (IA): 4 header links, no FAQ link in header, no `.brand-intro` / `.tg` on home, 6 bot services, no "how it works" block, non-functional حسابي icon in header |
| v7 | `v7` | `23a2f89` (files in `59c3aa3`) | https://aslamyh0660.github.io/sharea-store-preview/versions/v7/ | All audit fixes B-01 … B-37 |
| v6 | `v6` | `b08d84d` | https://aslamyh0660.github.io/sharea-store-preview/versions/v6/ | Compact footer, organic chips, WooCommerce pages removed |

The «حسابي» (account) button in the preview header is a visual placeholder; in the WooCommerce theme it links to `/my-account/`.

Product photos in this preview are temporary: some products share one sample photo until the client sends real photos.

Archived copies are `noindex` and self-contained (own images, fonts, CSS and JS).

## Rule
New versions never just overwrite `main`: tag the previous state first, add `versions/vX/`, update this table.
On every release, bump the `?v=X` query string on `fonts.css`, `style.css` and `app.js` in every HTML file (cache-bust), so browsers never mix old CSS/JS with new HTML.

## Launch Checklist (WooCommerce / Real Domain)
1. Restore `index, follow` (let WordPress / the SEO plugin control robots) and remove the preview `noindex, nofollow`.
2. Restore `robots.txt` (`Allow: /` + the real sitemap URL) and regenerate `sitemap.xml`.
3. Replace every `aslamyh0660.github.io/sharea-store-preview` URL using WordPress `home_url()`, and grep for `github.io` and `noindex` before going live.
4. Remove the preview JS coupons (`COUPONS` / `couponUI`), the custom `#coTerms`, and the `?v=SKU` `replaceState` in favour of native WooCommerce features.
5. Verify the real phone/landline, the Enamad code, and the final legal pages (`privacy.html`, `returns.html`, `rules.html`).
