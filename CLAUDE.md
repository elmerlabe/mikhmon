# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**Mikhmon v3** is a web-based management interface for Mikrotik RouterOS hotspot systems. It provides centralized control for user accounts, billing, traffic monitoring, and voucher management on Mikrotik routers.

- **Language**: PHP (server-side)
- **Version**: v3.19 (last updated 09-10-2020)
- **Deployment**: Docker-ready (Apache + PHP)
- **License**: GNU General Public License v2

## Architecture

### High-Level Flow

The application uses a session-based request routing pattern:

1. **Entry Points**: `admin.php` (login/settings) and `index.php` (main dashboard)
2. **Session Management**: User sessions are stored in `$_SESSION` with multiple concurrent Mikrotik connections
3. **Request Routing**: Query parameters route to appropriate modules:
   - `?id=` parameter selects main section (users, hotspot, settings, etc.)
   - `?session=` parameter selects active Mikrotik connection
   - Additional parameters trigger specific actions

### Core Components

#### 1. **Mikrotik API Layer** (`lib/`)
- `routeros_api.class.php`: RouterOS API client (v1.6) - handles socket communication with Mikrotik routers
- `formatbytesbites.php`: Utility functions for converting byte sizes to human-readable format

#### 2. **Configuration & Session** (`include/`)
- `config.php`: Stores encrypted Mikrotik connection credentials (plain text credentials in base64-like format)
- `readcfg.php`: Parses config.php and extracts connection parameters for current session
- `menu.php`: Route dispatcher - maps URL parameters to page modules and sets active menu states
- `headhtml.php`: HTML header and layout template
- `login.php`: Authentication UI for initial login
- `version.php`: Version information

#### 3. **Feature Modules** (root-level directories)
Each directory contains related functionality:
- **`hotspot/`**: User/profile management, voucher generation
  - `users.php`: List hotspot users
  - `generateuser.php`: Bulk user generation
  - `adduserprofile.php`: User profile templates (data limits, speeds, etc.)
  - `exportusers.php`: Export users to script/CSV
  - `quickprint.php`: Voucher printing

- **`ppp/`**: PPP/PPPoE management (secrets, profiles, active sessions)
  - **Secrets Management:**
    - `pppsecrets.php`: List all PPP user secrets
    - `addsecret.php`: Add new PPP secret with username, password, service type, profile, addresses, and comment
    - `secretbyname.php`: Edit existing PPP secret
    - API: `/ppp/secret/print`, `/ppp/secret/add`, `/ppp/secret/set`, `/ppp/secret/remove`
  - **Profiles Management:**
    - `pppprofile.php`: List all PPP profiles (rate-limit, session-timeout, addresses)
    - `addpppprofile.php`: Add new PPP profile configuration
    - `profilebyname.php`: Edit existing PPP profile
    - API: `/ppp/profile/print`, `/ppp/profile/add`, `/ppp/profile/set`, `/ppp/profile/remove`
  - **Active Sessions:**
    - `pppactive.php`: Display and manage active PPPoE connections
    - API: `/ppp/active/print`, `/ppp/active/remove`
    - Shows: Name, Service type, Caller ID, IP address, Uptime, Encoding

- **`dashboard/`**: Monitoring and analytics
  - `home.php`: Main dashboard with live statistics
  - `aload.php`: Async data loading for dashboard charts

- **`traffic/`**: Network traffic monitoring

- **`report/`**: Sales and usage reports

- **`status/`**: System and hotspot status

- **`settings/`**: Admin configuration
  - `sessions.php`: Manage multiple Mikrotik connections
  - `vouchereditor.php`: Customize voucher templates
  - `uplogo.php`: Upload custom branding

- **`process/`**: API handlers for form submissions
  - `users.php`: Hotspot user CRUD operations
  - `userprofile.php`: Hotspot profile management
  - `pscheduler.php`: Schedule user expiration
  - `psecret.php`: PPP secret actions (enable, disable, remove)
  - `removepactive.php`: Disconnect active PPP connections
  - `removepprofile.php`: Delete PPP profiles
  - `reboot.php`: Router reboot actions

- **`dhcp/`**, **`system/`**, **`voucher/`**: Additional system features

#### 4. **Frontend** (`css/`, `js/`, `img/`)
- Static assets and JavaScript for UI interactivity

### Request Flow Example

User clicks "Add User" → `index.php?session=X&hotspotuser=add` → `menu.php` routes to `hotspot/adduser.php` → Form submission to `process/users.php` → RouterOS API call → Response back to UI

## Development Commands

### Running Locally

```bash
# Using Docker (recommended)
docker build --tag mikhmonv3 .
docker run --rm -i -t -p 8080:80 --name="mikhmon" mikhmonv3
# Access at http://localhost:8080
```

### Code Organization Tips

- **Session selection**: All pages respect `$_SESSION["$session"]` to maintain context for the current Mikrotik connection
- **Configuration access**: Use `include('./include/readcfg.php')` to parse stored connection parameters
- **API calls**: Use `RouterosAPI` class methods like `->comm()` to send commands to Mikrotik
- **Page routing**: Check `menu.php` to understand how different URLs map to feature modules
- **Action handlers**: Form submissions are typically processed in `process/` directory files

### Common Patterns

**Getting Mikrotik data:**
```php
include('./lib/routeros_api.class.php');
$conn = new RouterosAPI();
$conn->connect($iphost, $userhost, $passwdhost);
$result = $conn->comm('/ip/hotspot/user/print');
```

**Processing form actions:**
- Check for query parameter indicating action (e.g., `$_GET['hotspotuser']`, `$_GET['removehotspotuser']`)
- Execute API call via RouterOS connection
- Return JSON response or redirect

**Template modification:**
- Voucher templates are customized in Settings → Template Editor
- Templates use PHP variables like `<?= $qrcode ?>`, `<?= $username ?>`, etc.

## Database/Storage

The application does **not** use a traditional database. Instead:
- **Session storage**: PHP `$_SESSION` array (server memory)
- **Configuration**: `include/config.php` (plain text, encrypted credentials)
- **Data source**: Live queries to Mikrotik RouterOS API (single source of truth)

## Key Dependencies

- **Mikrotik RouterOS API**: Requires direct network access to RouterOS management API port (default 8728)
- **PHP 8.1+**: Dockerfile specifies `php:8.1-apache`
- **Apache**: Requires mod_rewrite enabled for URL routing

## Important Notes

- **Security**: Credentials stored in `config.php` are in plain text with simple obfuscation. This is a security risk in production.
- **Multi-session**: The application supports multiple simultaneous Mikrotik connections via session parameter switching
- **Language support**: UI supports multiple languages via `lang/` directory files (controlled by `$langid` variable)
- **Theme support**: Blue, Green, and default themes available via `settings/settheme.php`
- **No user database**: All user data comes from Mikrotik's hotspot system; no local DB mirrors data
