# Changelog

## 3.5.1

- Clone guard also clears Elementor's local Google Font copies (Elementor's own "Clear Files & Data" doesn't).

## 3.5.0

- Clone guard: when the site runs under a new address (after importing the base, or a move), per-site
  secrets (Rank Math MCP, Elementor connect, WP Mail SMTP key) are reset, Elementor's generated files are
  cleared, and agency users get a notice linking to the new-site checklist.

## 3.4.1

- Removed Advanced Database Cleaner from the hidden client menus (no longer part of the base).

## 3.4.0

- Protected plugins: new `client_hidden_plugins` setting (default: MainWP Child, Safe SVG).
  Clients can't see, deactivate or delete them; a deactivation by a client is undone.
  Replaces keeping those plugins in `mu-plugins`, where they never got updates.

## 3.3.1

- Release zip no longer includes a stray Python cache file.

## 3.3.0

- Renamed everywhere to Good WP: plugin slug and folder `good-wp`, main file `good-wp.php`,
  release zip `good-wp.zip`, repository `bombadilloo/good-wp`, per-site settings file
  `wp-content/good-wp-config.php`, and internal prefixes (`good_wp_`, `GOOD_WP_`, `gwp-`).

## 3.2.1

- Renamed to Good WP, with a description that reflects what it does: a better WordPress admin experience.

## 3.2.0

- Public repository: updates work out of the box, no token or wp-config.php changes needed.
  Releases are still signed, so only Good Going can publish updates.

## 3.1.1

- Renamed to Good Plugin.

## 3.1.0

- Standalone plugin (was a must-use plugin), hidden from clients' Plugins screen.
- Updates from the private GitHub repository, with signed release packages.
- Per-site settings in `wp-content/good-wp-config.php`, kept across updates.

## 3.0.0

- White label built in: agency vs client users, dashboard, hidden menus and admin bar items.
  Replaces the White Label CMS plugin.

## 2.x

- Modern admin design: lavender canvas, cards, rounded sidebar, Manrope, Good Going colour scheme.
