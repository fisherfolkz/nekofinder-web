# Catster

Catster is a Laravel 12 website for browsing neighborhood cat sightings. The existing map, collection, quests, profile, and missing-cat bulletin run in the browser and keep their demo data in browser storage.

## Requirements

- PHP 8.5 or later in the 8.x series, with the extensions required by Laravel
- Composer

## Run locally

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
if (!(Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite | Out-Null }
php artisan migrate
composer dev
```

The development server listens on all network interfaces at port `8000`. Open the URL printed in the terminal on this PC. To use the app from a phone or another PC on the same Wi-Fi:

1. Find this PC's local IPv4 address by running `ipconfig` and looking under the active Wi-Fi or Ethernet adapter.
2. On the other device, open `http://<PC-IPv4-address>:8000` (for example, `http://192.168.1.25:8000`).
3. If Windows Firewall prompts you, allow PHP on **Private networks**. If it does not prompt and the page cannot be reached, allow inbound TCP port `8000` on the **Private** network profile in Windows Defender Firewall.

Both devices must be on the same local network; guest Wi-Fi or router client isolation may prevent them from connecting. This does not publish the app to the internet. User-created app data is stored in each browser, so it is not shared between devices.

### GPS on phones through Tailscale

Browser location access requires HTTPS when opening the site from another device. An HTTP LAN or Tailscale IP address can load the app but cannot provide GPS access.

With the Laravel server running on port `8001`, run this on the computer hosting the app:

```sh
tailscale serve --bg http://127.0.0.1:8001
```

If prompted, follow Tailscale's link to enable HTTPS. Open the printed `https://…ts.net` address on the phone with Tailscale connected, then allow the browser's location prompt. Use the port printed by Laravel if it differs from `8001`. Tailscale Serve makes the app available within your tailnet. See the [Tailscale Serve documentation](https://tailscale.com/docs/reference/tailscale-cli/serve).

The application entry point is Laravel's `public/index.php`; the home page is served by `HomeController` and rendered from `resources/views/welcome.blade.php`. Cat sightings, collections, and profile customizations remain local to each browser, as in the original demo.

Users can register and log in before entering the app. Account records are stored in the configured database (SQLite by default), and passwords are hashed before they are saved. The SQLite database file is ignored by Git so local account data is not committed.
