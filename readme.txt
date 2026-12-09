=== Dynamic Elements for Oxygen ===
Contributors: hginnerup
Tags: oxygen, acf, flexible content, menu, dynamic data
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 2.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Oxygen Builder elements for what it cannot render on its own: ACF Flexible Content, ACF Link fields and WordPress menus.

== Description ==

Oxygen is a great builder for ACF-driven sites, but a few everyday things need code. This plugin adds them as ordinary Oxygen elements that you style like any other.

* **ACF Flexible Content**: Oxygen 6 and Oxygen 4.
* **ACF Link, ACF Container Link, ACF Link Text**: Oxygen 6. Oxygen 4 has ACF link dynamic data of its own.
* **WordPress Menu**: Oxygen 6. Oxygen 4 has menu elements of its own.

In Oxygen 6 the elements are in the Add panel under **Dynamic**.

= ACF Flexible Content: page sections that editors put together =

Editors build a page from sections in the WordPress editor: a hero, then text and image, then a call to action, in any order. You design each kind of section once in Oxygen.

The element itself has no design. For each row of the field it renders another Oxygen template: the component (Oxygen 6) or Reusable Part (Oxygen 4) named after the row's layout. Inside that component, Oxygen's normal ACF dynamic data reads the fields of the row being rendered.

**Step by step (Oxygen 6):**

1. **Create the field in ACF.** Add a Flexible Content field, e.g. `sections`, with one layout per kind of section, e.g. `hero`, `text_image` and `call_to_action`. Give each layout its fields (heading, text, image, link …) and show the field group on pages.
2. **Create one component per layout** in Oxygen → Components. Its title is the prefix you choose plus the layout's *name* (not its label), with `_` and `-` turned into spaces and each word capitalised. With the prefix `Section: `, the layouts above need the components **Section: Hero**, **Section: Text Image** and **Section: Call To Action**.
3. **Design each component.** Bind its texts and images to the layout's fields with Oxygen's dynamic data (ACF). The fields appear under the Flexible Content field's name. Tip: set a fallback text on each binding, so the component shows sample text while you design it, when there is no row to read.
4. **Place the ACF Flexible Content element** in the template that shows your pages, e.g. a "Page with sections" template. Choose the field under **Flexible Content Field** and type the prefix under **Component Prefix**. The builder preview shows the sections of the page you preview.
5. **Fill in a page.** Edit a page, click **Add section**, pick a layout and fill in its fields. Each row is rendered with its component, in the order of the rows.

**Properties of the element:**

* **Flexible Content Field**: the ACF field to render.
* **Component Prefix**: text in front of every component title, e.g. `Section: `, so the section components sort together. Leave it empty to use the bare layout name.
* **Post ID**: read the field from another post, or from an ACF options page (`option`). Leave it empty for the current post.

**Good to know:**

* A layout without a matching component shows a short hint to administrators (on Oxygen 4: to anyone who can edit posts), naming the title it looked for. Visitors see nothing.
* Rows of a layout disabled in ACF are skipped, and the rows after them keep their own values.
* For ACF Link fields inside a layout, use the ACF Link elements below.
* Flexible Content fields can be nested, on Oxygen 6 and Oxygen 4: put another ACF Flexible Content element in the layout's component or Reusable Part, and choose the inner field.

**Oxygen 4 (Classic):** the same steps, with Reusable Parts instead of components and **Reusable Part prefix** instead of Component Prefix. Oxygen 4 cannot list a layout's fields in its ACF dynamic data, so inside the Reusable Part use the dynamic data source **ACF Flexible Content row**. It lists every layout field with the same options as Oxygen's own ACF source. The element is under Helpers → Dynamic.

= ACF Link, ACF Container Link and ACF Link Text =

An ACF Link field holds an address, a title and "open in a new tab". Oxygen's own link settings take only an address. These elements use all three, and in a Flexible Content component or a repeater each row gets its own link.

* **ACF Link**: a text link. The text is the link's title. Use it for buttons and text links; style it with classes like any other element.
* **ACF Container Link**: a link around other elements, e.g. a whole card with image, heading and "Read more". Put the elements inside it.
* **ACF Link Text**: the link's title as plain text, e.g. the "Read more" label inside an ACF Container Link.

Each has one property, **ACF Link Field**, which lists the site's ACF Link fields, including those inside Flexible Content layouts and repeaters. When the field is empty, the link is not rendered. In the builder, where a component has no row to read, the element shows the field's label so you can select and style it.

= WordPress Menu =

Shows a menu from Appearance → Menus, so editors keep managing the navigation the WordPress way.

* **Menu**: a menu location (it follows whichever menu is assigned to the location) or a specific menu.
* **Levels (0 = all)**: how many levels to show. 1 gives a flat menu, 2 adds dropdowns.
* **Output**: **Styled** is a clean starting point, with dropdown submenus that open on hover and keyboard focus. **Raw HTML** outputs only WordPress's menu markup for your own CSS.
* **Direction**: horizontal or vertical (Styled only).
* **Accessible label**: the `aria-label` of the `<nav>`. Empty uses the menu's name.

The markup is WordPress's standard menu markup with `current-menu-item` and `aria-current="page"`, so menu plugins and `wp_nav_menu` filters keep working. Style it through the classes `dyneo-wp-menu`, `dyneo-wp-menu--styled` and `dyneo-wp-menu--vertical`.

= For developers =

* `dyneo_flexible_content_render_begin` and `dyneo_flexible_content_render_end` fire around each top-level Flexible Content render (Oxygen 6), e.g. to number sections or alternate their backgrounds.
* An ACF select field with `'dyneo_icons' => 1` in its settings offers the Font Awesome icons installed in Oxygen 6's icon library. The value is stored as `<icon set>|<icon>`.

= Development =

Development happens on GitHub: https://github.com/hginnerup-wordpress/dynamic-elements-for-oxygen. Bug reports and pull requests are welcome.

== Installation ==

1. Install and activate Oxygen (6 or 4) and Advanced Custom Fields (Pro, for Flexible Content).
2. Install and activate this plugin. If neither Oxygen 6 nor Oxygen 4 is active, it shows a notice and loads no elements.
3. In Oxygen 6, find the elements in the Add panel under **Dynamic**. In Oxygen 4, find ACF Flexible Content under Helpers → Dynamic.
4. For page sections, follow "ACF Flexible Content: page sections that editors put together" above.

== Frequently Asked Questions ==

= Which elements work on which Oxygen version? =

Oxygen 6: all of them. Oxygen 4: ACF Flexible Content and the ACF Flexible Content row dynamic data. Oxygen 4 already has its own menu elements and ACF Link dynamic data.

= Do I need ACF Pro? =

Flexible Content is an ACF Pro field. The ACF Link elements also work with the free Advanced Custom Fields, and the WordPress Menu element works without ACF.

= Why does my section not show up? =

The element looks for a component titled exactly prefix + layout name in Title Case. View the page logged in as an administrator: where a component is missing, a hint names the title it looked for. Check the prefix's spaces and the layout's *name* (e.g. `text_image` → `Text Image`), not its label.

= The builder shows the binding's raw code or no text inside a section component =

While you edit a component on its own there is no row to read. Set a fallback text on each dynamic data binding, or preview the component on a page that has that section.

= Does it work with Breakdance? =

No. It needs Oxygen; Breakdance has elements of its own.

== Screenshots ==

1. Editors add sections to a page in the WordPress editor: each section is a row of an ACF Flexible Content field.
2. One Oxygen component per layout, titled with the prefix and the layout name: `Section: Hero`, `Section: Text Image`, `Section: Call To Action`.
3. The ACF Flexible Content element in a page template, with its properties. The preview shows the page's sections, each rendered with its component.
4. ACF Link in the Hero component: a button with the link field's title, address and target.
5. ACF Container Link makes a whole card a link; ACF Link Text inside it shows the link's title.
6. The WordPress Menu element in the header, with its properties.
7. The finished page, with the menu's dropdown open.
8. Oxygen 4: the ACF Flexible Content element renders a Reusable Part per row. A layout without a Reusable Part shows a hint to editors only.

== Changelog ==

= 2.0.2 =
* Oxygen 4: the ACF Flexible Content element lists Flexible Content fields at any depth, so a field inside a layout, group or repeater can be chosen for nesting.

= 2.0.1 =
* The plugin is named Dynamic Elements for Oxygen.
* Requires WordPress 6.2: the icon queries prepare the table name too.
* Oxygen 4: the Reusable Part is found without a meta query.

= 2.0.0 =
* First public release.
* ACF Flexible Content for Oxygen 4, with the dynamic data source ACF Flexible Content row.
* WordPress Menu element for Oxygen 6.
* New identifiers: elements are `DynamicElementsForOxygen\…`, classes `dyneo-…`, hooks `dyneo_…`.
* ACF Link and ACF Link Text show the field's label in the builder when there is no link to show, e.g. in a Flexible Content component, instead of "This element has no content".
