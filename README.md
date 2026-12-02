# laravel-beacon/laravel-beacon

One secret link to put a Laravel app into maintenance mode, and one to bring it back.

```
https://example.com/_beacon/<BEACON_KEY>      → takes the site down, shows the 503 page
https://example.com/_beacon/<BEACON_KEY>/up   → brings it back up, redirects to /
```

## Install

```bash
composer require laravel-beacon/laravel-beacon
```

Auto-discovered. Then set in the environment:

```env
BEACON_KEY=            # 32+ chars: openssl rand -hex 24  (shorter/unset = disabled)
APP_MAINTENANCE_DRIVER=cache   # so every server/instance goes down, not just one
APP_MAINTENANCE_STORE=redis    # any store all instances share
```

Optional: `BEACON_PATH` (default `_beacon`), `BEACON_VIEW` (default `errors.503`, falls back
to a built-in page). Publish the config with
`php artisan vendor:publish --tag=beacon-config`.

## Notes

- Wrong key → 404. Rate-limited per IP (`throttle`, default 10/min). Every flip is logged.
- While down, visit `/<BEACON_KEY>` once to get a bypass cookie and browse the live site.
- **Link previews open URLs.** Pasting the down link into Slack/WhatsApp/email will take the
  site down. Keep it in a password manager.
