=== Dynamic Elements for Oxygen – ACF Flexible Content, Links & Menus ===
Contributors: hginnerup
Tags: oxygen, acf, flexible content, menu, dynamic data
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 2.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Oxygen Builder elements for what it cannot render on its own: ACF Flexible Content, ACF Link fields and WordPress menus.

== Description ==

Oxygen is a great builder for ACF-driven sites, but a few everyday things need code. This plugin adds them as ordinary Oxygen elements that you style like any other.

= ACF Flexible Content (Oxygen 6 and Oxygen 4) =

Let editors build pages from sections, and design each section once in Oxygen.

* Pick a Flexible Content field. Each row is rendered with the Oxygen template named after its layout: the layout `gallery` uses the component (Oxygen 6) or Reusable Part (Oxygen 4) titled `Gallery`. An optional prefix, e.g. `Section: `, keeps those templates together.
* Inside the template, Oxygen's normal ACF dynamic data reads the row's fields (Oxygen 6). On Oxygen 4, which cannot list a layout's fields, use the dynamic data source **ACF Flexible Content row**: it lists every layout field with the same options as Oxygen's own ACF source.
* Rows of a layout disabled in ACF are skipped, and the rows after them keep their own values.
* A layout without a template shows a short hint to editors only. Visitors see nothing.

= ACF Link elements (Oxygen 6) =

Oxygen's link elements take a URL, but an ACF Link field holds a URL, a title and a target. These elements use all three, and they work inside repeaters and Flexible Content rows, where each row gets its own link.

* **ACF Link**: a text link with the field's title, address and target.
* **ACF Container Link**: a link wrapper around other elements, e.g. a whole card.
* **ACF Link Text**: just the link's title, e.g. a button label inside a container link.

= WordPress Menu (Oxygen 6) =

Render a menu from Appearance → Menus, so editors keep managing navigation the WordPress way.

* Choose a menu location (it follows whichever menu is assigned to it) or a specific menu.
* Limit the levels shown, set an accessible label, and pick horizontal or vertical.
* **Styled** output gives a clean starting point with dropdown submenus on hover and keyboard focus. **Raw HTML** outputs WordPress's own menu markup for your own styling.
* The markup is WordPress's standard menu markup, with `current-menu-item` and `aria-current`, so menu plugins and filters keep working.

= For developers =

* `dyneo_flexible_content_render_begin` and `dyneo_flexible_content_render_end` fire around each Flexible Content render (Oxygen 6), nested ones included, e.g. to alternate section backgrounds.
* An ACF select field with `'dyneo_icons' => 1` offers the Font Awesome icons installed in Oxygen 6's icon library.

= Development =

Development happens on GitHub: https://github.com/hginnerup-wordpress/dynamic-elements-for-oxygen. Bug reports and pull requests are welcome.

== Installation ==

1. Install and activate Oxygen (6 or 4) and Advanced Custom Fields (Pro, for Flexible Content).
2. Install and activate this plugin.
3. In Oxygen, find the elements under Dynamic (Oxygen 6) or Helpers → Dynamic (Oxygen 4).

== Frequently Asked Questions ==

= Which elements work on which Oxygen version? =

Oxygen 6: all of them. Oxygen 4: ACF Flexible Content and the ACF Flexible Content row dynamic data. Oxygen 4 already has its own menu elements and ACF Link dynamic data.

= Do I need ACF Pro? =

Flexible Content is an ACF Pro field. The ACF Link elements also work with the free Advanced Custom Fields, and the WordPress Menu element works without ACF.

= Does it work with Breakdance? =

No. It needs Oxygen; Breakdance has elements of its own.

== Changelog ==

= 2.0.0 =
* First public release.
* ACF Flexible Content for Oxygen 4, with the dynamic data source ACF Flexible Content row.
* WordPress Menu element for Oxygen 6.
* New identifiers: elements are `DynamicElementsForOxygen\…`, classes `dyneo-…`, hooks `dyneo_…`.
* ACF Link and ACF Link Text show the field's label in the builder when there is no link to show, e.g. in a Flexible Content component, instead of "This element has no content".
