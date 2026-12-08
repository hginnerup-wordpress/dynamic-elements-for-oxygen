# Dynamic Elements for Oxygen

Oxygen Builder elements for what it cannot render on its own: **ACF Flexible Content**, **ACF Link** fields and **WordPress menus**. Works with Oxygen 6, and with Oxygen 4 (Classic) for Flexible Content.

| Element | Oxygen 6 | Oxygen 4 |
| --- | --- | --- |
| ACF Flexible Content: each row rendered with the component or Reusable Part named after its layout | yes | yes, plus the dynamic data source "ACF Flexible Content row" |
| ACF Link, ACF Container Link, ACF Link Text | yes | built into Oxygen 4 |
| WordPress Menu | yes | built into Oxygen 4 |

`readme.txt` is the WordPress.org page and the full user documentation: how layouts map to template titles, the prefix option, the icon field flag and the hooks.

## Requirements

WordPress 6.0+, PHP 8.0+, Oxygen 6 or Oxygen 4, and Advanced Custom Fields (Pro for Flexible Content).

## Install

Download the zip of the latest release (or `git archive`) and upload it under Plugins → Add New → Upload. A WordPress.org listing will follow.

## Contributing

Bug reports and pull requests are welcome. Please keep changes generic (no site-specific code), run `php -l` with PHP 8.0 or newer, and run [Plugin Check](https://wordpress.org/plugins/plugin-check/) on the plugin before opening a pull request. Describe in the pull request which Oxygen version you tested with.

## License

GPL-2.0-or-later. See `LICENSE`.
