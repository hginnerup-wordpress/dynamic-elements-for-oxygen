# Dynamic Elements for Oxygen

Oxygen Builder elements for what it cannot render on its own: **ACF Flexible Content**, **ACF Link** fields and **WordPress menus**. Works with Oxygen 6, and with Oxygen 4 (Classic) for Flexible Content.

| Element | Oxygen 6 | Oxygen 4 |
| --- | --- | --- |
| ACF Flexible Content: each row rendered with the component or Reusable Part named after its layout | yes | yes, plus the dynamic data source "ACF Flexible Content row" |
| ACF Link, ACF Container Link, ACF Link Text | yes | built into Oxygen 4 |
| WordPress Menu | yes | built into Oxygen 4 |

`readme.txt` is the WordPress.org page and the full reference: every property, the Oxygen 4 variant, the hooks and the icon field flag. Below is the short tour.

## Page sections with ACF Flexible Content

Editors put a page together from sections in the WordPress editor. Each section is a row of an ACF Flexible Content field:

![Page sections in the WordPress editor](.wordpress-org/screenshot-1.png)

The ACF Flexible Content element has no design of its own. For each row it renders the Oxygen **component named after the row's layout**. You design each kind of section once:

1. In ACF, create a Flexible Content field with one layout per kind of section, e.g. `hero`, `text_image`, `call_to_action`.
2. In Oxygen → Components, create one component per layout. Its title is your prefix plus the layout's *name* in Title Case, with `_` and `-` as spaces: `Section: Hero`, `Section: Text Image`, `Section: Call To Action`.

   ![One component per layout](.wordpress-org/screenshot-2.png)

3. Design each component and bind its texts, images and links to the layout's fields with Oxygen's ACF dynamic data. Give each binding a fallback text, so the component shows sample text while you edit it on its own.
4. Place the **ACF Flexible Content** element (Add panel → Dynamic) in your page template, choose the field and type the prefix:

   ![The element and its properties](.wordpress-org/screenshot-3.png)

   | Property | What it does |
   | --- | --- |
   | Flexible Content Field | The ACF field to render. |
   | Component Prefix | Text in front of every component title, e.g. `Section: `. Empty uses the bare layout name. |
   | Post ID | Read the field from another post or from an options page (`option`). Empty is the current post. |

A layout without a matching component shows a hint to administrators with the title it looked for; visitors see nothing.

On **Oxygen 4**, the element renders a Reusable Part per row (the **Reusable Part prefix** property), and the dynamic data source **ACF Flexible Content row** reads the fields of the row being rendered:

![Oxygen 4: a Reusable Part per row](.wordpress-org/screenshot-8.png)

## ACF links

An ACF Link field holds an address, a title and "open in a new tab"; Oxygen's link settings take only an address. Each of these elements has one property, **ACF Link Field**, and in a section component every row gets its own link.

| Element | Use it for |
| --- | --- |
| ACF Link | A text link or button with the field's title. |
| ACF Container Link | A link around other elements, e.g. a whole card. |
| ACF Link Text | The link's title as plain text, e.g. "Read more" inside a container link. |

![ACF Link as the hero's button](.wordpress-org/screenshot-4.png)

![ACF Container Link around a card](.wordpress-org/screenshot-5.png)

## WordPress Menu

Shows a menu from Appearance → Menus, by location or by name, with WordPress's own markup (`current-menu-item`, `aria-current`).

| Property | What it does |
| --- | --- |
| Menu | A menu location (follows the menu assigned to it) or a specific menu. |
| Levels (0 = all) | 1 is a flat menu, 2 adds dropdowns. |
| Output | Styled: dropdowns on hover and keyboard focus. Raw HTML: WordPress's markup only, for your own CSS. |
| Direction | Horizontal or vertical (Styled only). |
| Accessible label | The `aria-label` of the `<nav>`; empty uses the menu's name. |

![The WordPress Menu element](.wordpress-org/screenshot-6.png)

The finished page, with the menu's dropdown open:

![The finished page](.wordpress-org/screenshot-7.png)

## Requirements

WordPress 6.0+, PHP 8.0+, Oxygen 6 or Oxygen 4, and Advanced Custom Fields (Pro for Flexible Content).

## Install

Download the zip of the latest release (or `git archive`) and upload it under Plugins → Add New → Upload. A WordPress.org listing will follow.

## Automatic tests

`.github/workflows/compat.yml` runs the organisation's shared compatibility workflow ([hginnerup-wordpress/.github](https://github.com/hginnerup-wordpress/.github)):

- **When:** every Monday, on pushes to `main`, on pull requests from branches of this repository (never from forks), and when started by hand under Actions.
- **Weekly:** it compares the newest WordPress with `Tested up to` in `readme.txt`. With nothing new it stops.
- **What:** on a fresh install of the newest WordPress, with the lowest and highest supported PHP: `php -l`, Plugin Check, activation, no PHP warnings or notices from the plugin, and the plugin's own checks in `tests/ci/run.sh`:
- without Oxygen: the plugin loads nothing and shows a notice;
- with Oxygen 4.9.1 and with Oxygen 6.2.2, each with ACF Pro and with Secure Custom Fields. On Oxygen 4 the tests import the fixtures in `tests/fixtures/` (test fields, Reusable Parts and pages) and check the rendered pages: flat sections in order, the admin hint for a layout without a part, nested Flexible Content with a field after the inner element, disabled layouts skipped, and nested fields in the element's field lists. On Oxygen 6 they check that the plugin loads and pages render; component fixtures for Oxygen 6 are still to come.
- **On a pass with a newer WordPress:** it commits `Tested up to` to `readme.txt` on `main`. When the plugin is on WordPress.org and nothing but `readme.txt` and `.wordpress-org/` changed since the last release, it sends only `readme.txt` (and the assets) to WordPress.org, from the environment `wordpress-org-readme`. Code and versions only change with a release.
- **On a failure:** it opens an issue named after the WordPress version, or updates the open one.

Tests with licensed packages (Oxygen, ACF Pro) need organisation secrets. Without them those tests are skipped with a note, and `Tested up to` stays as it is. The test files in `tests/` are not part of the plugin package.

## Contributing

Bug reports and pull requests are welcome. Please keep changes generic (no site-specific code), run `php -l` with PHP 8.0 or newer, and run [Plugin Check](https://wordpress.org/plugins/plugin-check/) on the plugin before opening a pull request. Describe in the pull request which Oxygen version you tested with.

Releases are made by the repository owner only: publishing a GitHub release (tag = `Version:` = `Stable tag`, plain `2.0.2`) deploys to WordPress.org after the owner approves it. Contributors and agents prepare the version bump by pull request and never create tags or releases.

## License

GPL-2.0-or-later. See `LICENSE`.
