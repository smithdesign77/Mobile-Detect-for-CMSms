# MobileDetect — CMSMS Module

Device detection module for [CMS Made Simple 2.x](https://www.cmsmadesimple.org/) based on the
[Mobile-Detect](https://github.com/serbanghita/Mobile-Detect) library by Serban Ghita.

Provides a `$device` Smarty object and two template tags — `{mobiledetect}` and `{mobileswitcher}` —
for responsive template logic without JavaScript.

---

## Requirements

| Component        | Version        |
|------------------|----------------|
| CMS Made Simple  | 2.2.22 (tested)|
| PHP              | 8.2 or newer (tested 8.2, 8.5)   |

> Only tested on the combination above. Earlier versions may work but are not supported.

---

## Installation

1. Upload the `MobileDetect/` folder to your site's `modules/` directory.
2. Log in to the CMSMS Admin Panel → **Extensions → Module Manager**.
3. Find **Mobile Detect** and click **Install**.

---

## Usage

### Auto-load (default)

With **Auto-load** enabled (the default), detection runs automatically before template rendering.
No tag is needed — `$device` and `$devicetype` are available immediately:

```smarty
{if $devicetype == 'phone'}
  {* mobile layout *}
{elseif $devicetype == 'tablet'}
  {* tablet layout *}
{else}
  {* desktop layout *}
{/if}
```

### Manual invocation

Disable **Auto-load** in the settings and place `{mobiledetect}` at the top of your template:

```smarty
{mobiledetect}
{if $devicetype == 'phone'}
  {* mobile layout *}
{/if}
```

### Mobile/desktop switcher

```smarty
{mobileswitcher}
```

Renders a link for mobile visitors to switch between mobile and desktop layout.
Stores the visitor's choice in the cookie `cmsms_layout`. Outputs nothing on desktop.

#### `{mobileswitcher}` parameters

| Parameter     | Default          | Description                                    |
|---------------|------------------|------------------------------------------------|
| `desktoptext` | Desktop version  | Link text shown on mobile devices              |
| `mobiletext`  | Mobile version   | Link text when desktop mode is active          |
| `hrefonly`    | `0`              | Return the URL only, without an `<a>` tag      |
| `class`       |                  | CSS class for the `<a>` tag                    |
| `title`       |                  | `title` attribute                              |
| `tabindex`    |                  | `tabindex` attribute                           |
| `accesskey`   |                  | `accesskey` attribute                          |
| `assign`      |                  | Assign the output to a named Smarty variable   |

---

## The `$device` object

| Property                      | Type   | Description                          | Always set |
|-------------------------------|--------|--------------------------------------|------------|
| `$device->type`               | string | `computer`, `phone`, or `tablet`     | Yes        |
| `$device->isMobile`           | bool   | `true` for phones and tablets        | Yes        |
| `$device->isTablet`           | bool   | `true` for tablets only              | Yes        |
| `$device->isPhone`            | bool   | `true` for phones only               | Yes        |
| `$device->ua`                 | string | Raw User-Agent string                | Optional   |
| `$device->browser`            | string | Browser name (e.g. `Chrome`)         | Optional   |
| `$device->os`                 | string | OS string (e.g. `Android`)           | Optional   |
| `$device->isAndroidOS` etc.   | bool   | OS / platform rule flags             | Optional   |
| `$device->isChrome` etc.      | bool   | Browser & brand rule flags           | Optional   |
| `$device->version`            | array  | Detected software versions           | Optional   |

The global Smarty variable `$devicetype` mirrors `$device->type` and is always assigned.  
The global `$os` mirrors `$device->os` (requires **Platform** to be enabled in settings).

---

## Settings

Configure via Admin → Extensions → Module Manager → **Mobile Detect** → Admin.

| Setting                      | Default | Description                                                   |
|------------------------------|---------|---------------------------------------------------------------|
| Auto-load on every page      | On      | Run detection without an explicit `{mobiledetect}` tag        |
| User-Agent string            | On      | Assign `$device->ua`                                          |
| Platform (browser & OS)      | On      | Assign `$device->browser` and `$device->os`                   |
| OS / platform rules          | On      | Assign OS-level boolean flags (`isAndroidOS`, `isiOS`, …)     |
| Browser & device brand rules | Off     | Assign browser/brand flags — adds overhead, off by default    |
| Version array                | Off     | Assign detected software version strings                      |

---

## Author

Michael Smith — [github.com/smithdesign77](https://github.com/smithdesign77/)

---

## Changes

**1.1.0**
- Mobile-Detect updated from 4.9.0 to 4.11.0; requires PHP 8.2 or newer
- Fixed: `{mobileswitcher}` now really switches (choice kept in the cookie `cmsms_layout`)
- Fixed: settings page requires the permission "Modify Site Preferences"
- Fixed: "Save Settings" on the admin page did not save anything
- Fixed: browser names (Chrome, Safari, Edge ... instead of "Handheld Browser") and help spelling `isiOS`

**1.0.1**
- Fixed: iPhone/iPad/Android were reported as Mac OS X/Linux in `$device->os`

When updating by hand, delete the old folder `lib/Mobile-Detect-4.8.x/`.

## Credits

Mobile-Detect by Serban Ghita. Browser/OS names and `{mobileswitcher}` are based on the earlier
`{mobiledetect}` plugin by Goran Ilic.

---

## License

MIT — see [LICENSE](LICENSE).

The bundled **Mobile-Detect** library (`lib/Mobile-Detect/`) is copyright © Serban Ghita,
also released under the MIT license — see `lib/Mobile-Detect/LICENSE`.
