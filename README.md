# PSR-4 Autoload & Namespace Inspector (Admin) — Joomla 5

Inspect the PSR-4 autoload map used by Joomla (`administrator/cache/autoload_psr4.php`), verify **namespace prefixes → paths**, run a **self-check** of this component, and **regenerate the autoload cache** safely from the admin UI.
 
- Component name: `com_psr4inspector`
- Namespace base (manifest): `Nico\Component\Psr4inspector`
- Admin default view: `dashboard`

---

## Why this exists

Joomla builds a cached PSR-4 map from the `<namespace>` entries of installed extensions. When namespaces, paths or casing don’t match **exactly**, you get *Class … not found* errors that can be tricky to diagnose.  
This tool gives you:

- A **global view** of the PSR-4 prefixes currently registered.
- **Path existence** checks (quickly spot broken mappings).
- A **self-check** (does this component register correctly?).
- A one-click way to **regenerate the autoload cache**.

---

## Features

- **Summary**: number of prefixes, total paths, missing paths.
- **List**: every *prefix → path*, with an “OK / Missing” status.
- **Self-check**: expected admin prefix/path and presence of `services/provider.php`.
- **Regenerate cache**: delete `administrator/cache/autoload_psr4.php` (Joomla will rebuild it automatically on the next request).
- **ACL**: granular permission to allow only certain roles to run “Regenerate”.
- **Parameters** (component config):
  - **Show only missing paths** (filter)
  - **Allow Managers to regenerate** (*in addition* to Super Users)
  - **Filter by prefix** (starts with)

---

## Requirements

- **Joomla 5.x**
- Administrator access (Super User for full functionality)

> Note: This component is designed for Joomla 5. It leverages the PSR-4 + service provider + MVC patterns introduced in Joomla 4 and continued in Joomla 5.

---

## Installation

1. Download the ZIP package (`com_psr4inspector.zip`).
2. In the Joomla backend: **System → Extensions → Install**, upload the ZIP.
3. Go to **Components → PSR-4 Inspector**.

### Update / Uninstall

- **Update**: install a newer ZIP (the manifest uses `method="upgrade"`).
- **Uninstall**: **System → Manage → Extensions**, search “PSR-4 Inspector”, uninstall.

---

## Permissions (ACL)

Open **System → Global Configuration → PSR-4 Inspector → Permissions**.

| Action                         | Meaning                                                                 |
|-------------------------------|-------------------------------------------------------------------------|
| `core.manage`                 | Access the component in the admin menu.                                 |
| `com_psr4inspector.regen`     | Allow “Regenerate cache” from the toolbar.                              |
| `core.admin`                  | Full admin privileges for this component (always allowed for Super Users). |

> The toolbar button is only shown to users with the required permission. The controller additionally validates **CSRF tokens** and **ACL**.

---

## Configuration (Parameters)

**System → Global Configuration → PSR-4 Inspector → Options**

- **Show only missing paths**  
  If enabled, the table displays **only** prefixes whose mapped paths don’t exist.
- **Allow Managers to regenerate**  
  If enabled, users with `core.manage` on this component can regenerate the cache (*in addition* to Super Users).
- **Filter by prefix (starts with)**  
  Limits the list to prefixes that start with the given value.

---

## Usage

1. Open **Components → PSR-4 Inspector**.
2. Review the **Summary**, **Self-check**, and the **Autoload map** table.
3. (Optional) Use **Options** to filter by prefix or show only missing paths.
4. To refresh the autoload map, click **Toolbar → Regenerate cache**.  
   You’ll see a success/error message and be redirected back to the dashboard.

---

## Troubleshooting & Notes

- **No visible change after regenerating**  
  That’s expected: Joomla **recreates the cache automatically** on the next request. Refresh or navigate to another admin page and come back.
- **“Could not remove the autoload cache”**  
  Ensure the file `administrator/cache/autoload_psr4.php` is writable by the web server user. If it doesn’t exist, the operation will still be reported as OK.
- **Class not found continues**  
  Check for **case mismatches** in namespaces vs. folder names and verify that your component manifest’s `<namespace path="src">…</namespace>` matches your on-disk structure **exactly**.
- **Permissions**  
  Only users allowed by ACL (and CSRF token valid) can trigger “Regenerate”.

---

## File Layout (installed)

    administrator/components/com_psr4inspector/
    ├─ access.xml
    ├─ config.xml
    ├─ psr4inspector.xml ← manifest
    ├─ services/
    │ └─ provider.php ← DI service provider
    ├─ src/
    │ ├─ Extension/
    │ │ └─ Psr4inspectorComponent.php ← MVCComponent
    │ ├─ Controller/
    │ │ ├─ DisplayController.php ← default view = dashboard
    │ │ └─ ToolsController.php ← task tools.regen (CSRF + ACL)
    │ ├─ Model/
    │ │ └─ DashboardModel.php ← loads/summarizes PSR-4 map
    │ └─ View/
    │ └─ Dashboard/HtmlView.php ← uses params, sets toolbar
    ├─ tmpl/
    │ └─ dashboard/default.php ← adminForm + token + table
    └─ language/
    ├─ en-GB/en-GB.com_psr4inspector.ini
    └─ es-ES/es-ES.com_psr4inspector.ini

---

## Internationalization

- English (`en-GB`) and Spanish (`es-ES`) language packs included.
- Add your own language files under `administrator/components/com_psr4inspector/language/<lang>-<REGION>/`.

---

## Security

- All actions are protected with **CSRF** tokens.
- “Regenerate cache” requires `com_psr4inspector.regen` or `core.admin` permission (and optionally `core.manage` if allowed by parameters).

---

## Support & Contact

- Author: **Nicolau Roca**  
- Website: `https://nicolauroca.com`  
- Email: `data@nicolauroca.com`

---

## Changelog

### 1.0.0
- Initial public release:
  - PSR-4 map summary & listing with existence checks
  - Self-check of this component (prefix, path, provider)
  - Regenerate autoload cache (toolbar button, CSRF + ACL)
  - Component parameters and ACL permissions
  - en-GB and es-ES language packs

---

## License

This project is licensed under **GPL-2.0-or-later**.  

See the `LICENSE` file included in the package.
