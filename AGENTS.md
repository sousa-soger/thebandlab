# The Band Lab — Workspace Rules

## Mandatory UI Rule: Dropdown (`<select>`) Styling
- **Every `<select>` dropdown across the entire website** (public pages, Livewire forms, and Content Workspace) must use the exact `/programmes#join` dropdown style (`public/assets/v2/editorial.css` and `public/assets/workspace/workspace.css`):
  - `appearance: base-select` + `::picker(select)` where supported
  - Custom rotated chevron `::picker-icon` (`transform: rotate(45deg)` closed, `rotate(225deg)` when `:open`)
  - Dark surface `#151515`, `#999` border, `#fff` focus outline, `#f5f5f5` text
  - `42px` option rows with `8px 14px` padding, `#f5f5f5` background / `#111` text when `:checked`, and `option::checkmark` aligned at the end
- Never introduce unstyled native `<select>` elements or override these tokens with light/system default dropdown chrome.

## CMS & Architecture Invariants
- **4-place sync for `EditorialItem` fields:** Whenever adding or renaming columns on `editorial_items`, update all four places together:
  1. Database migration
  2. `App\Models\EditorialItem::$fillable` (and `$casts` if JSON/boolean)
  3. `App\Http\Controllers\Admin\ContentWorkspaceController::validated()`
  4. `public/assets/workspace/workspace.js`
- **Static-page CMS table name:** Static-page CMS content lives in `site_pages` (`App\Models\SitePage`), **never** a table named `pages` or route `/admin/pages` (`PublicSiteTest` explicitly asserts those retired names do not exist).
- **Shop feature flag:** Public Shop/Cart UI and sitemap inclusion are gated by `config('editorial.shop_enabled')` (`SHOP_ENABLED` in `.env`) while `ShopProduct` records remain editable in `/admin/site-images?collection=shop`.
