=== Pencilino ===
Contributors: rinodeboer
Tags: frontend editing, ai, custom theme, content editing, client editing
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.4.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Frontend content editing for AI-built WordPress themes. The theme owns the design, your client edits the words and images.

== Description ==

Pencilino gives your clients a simple way to edit their website. They click **Edit** on the page, change a text or an image, and save. No dashboard, no pagebuilder, no way to break the design.

It is made for custom WordPress themes built by an AI coding agent such as Codex, Claude, Gemini or Cursor. Pencilino gives that agent the rules to build the theme properly, and gives your client the editing layer on top.

**For your clients**

* Edit text, rich text, buttons and images right on the page, with the **Edit** button
* Images sit in fixed frames, so a new image never breaks the layout
* Content from other plugins (WordPress, ACF, JetEngine, WooCommerce) opens its own edit screen in a popup, with the clicked field highlighted
* Private comments on any part of the page, with pins and an inbox
* **Access per person**: choose who may edit content, who may only comment, and who gets Focus mode or Dev mode
* **Focus mode**: people start on the website instead of the dashboard, with a cleaner top bar
* **Notifications**: email the people you choose about edits and comments, bundled if you like

**For you as the developer**

* **AI instructions:** default rules for front-end editing, templates, content, design system, mobile, speed, safety, SEO and checks. Add your own rules per topic. A connected agent reads everything itself with the `pencilino/get-instructions` ability.
* **Clean-up prompt:** one prompt that makes your agent check the whole site against the instructions and fix what slipped, ending with a short summary in plain words
* **Dev mode:** inspect the classes on any element, spot hard-coded values and adjust spacing with your own design system
* **Templates:** see every template of the theme and where it is used
* **Change log:** who changed what, where and when, with before and after
* **Access:** choose which user roles may edit on the website
* Works with your SEO plugin: Rank Math, Yoast SEO and SEOPress get the text of your real pages for their content checks, also when you install them later

**Good to know**

* **Your website stays fast.** Pencilino only loads for people who are logged in and allowed to edit. Visitors never load it.
* **Turning Pencilino off is safe.** Your agent builds a normal WordPress theme, so every page keeps showing its content without Pencilino.
* **A theme you can hand over.** One design system, real WordPress pages and images in the Media Library, so another developer can keep building.

Pencilino does not make an existing pagebuilder site or block theme editable. It works with themes built to use its helpers.

== Installation ==

1. Install and activate Pencilino.
2. Connect your AI tool to the website through an MCP plugin or solution of your choice.
3. Open **Pencilino → How to use**, copy the starter prompt for your starting point (an idea or an existing HTML design) and give it to your agent.
4. Before you launch, run the clean-up prompt.
5. Open the website while logged in and click **Edit**.

== Frequently Asked Questions ==

= Does Pencilino work with my existing theme or pagebuilder? =

No. Pencilino works with a theme that was built to use its helpers. Sites built with a pagebuilder or with block templates are not supported.

= Who can edit content? =

Administrators always. Add anyone else under **Pencilino → Features → Access** and choose per person: Edit content, Comment, Focus mode and Dev mode. Developers can use the `pencilino_can_edit` filter for custom rules.

= Does Pencilino make my website slower? =

No. Visitors never load Pencilino. The editing tools only load for people who are logged in and allowed to edit.

= What happens when I turn Pencilino off? =

Your website keeps working and every page keeps showing its content. You lose the editing and the AI instructions, so we recommend keeping it on.

= How does my AI agent know the rules? =

The starter prompts tell the agent to read the instructions with the `pencilino/get-instructions` ability. It returns the default instructions together with your own additions.

= Is my content safe when the theme changes? =

Yes. Each field has a stable ID, and a saved value always wins over the theme's default.

= I used Pencilino by Rino from GitHub. How do I switch? =

Install Pencilino from WordPress.org and activate it. Pencilino asks you to deactivate the old version: click the button, then delete "Pencilino by Rino". Your content, change log and comments stay. Users with the old Clients role become Editors with Focus mode.

== Changelog ==

= 2.4.5 =
* Improved: new Pencilino menu icon (a pencil and ruler) that follows your admin colour scheme.

= 2.4.4 =
* Improved: the flexible sections instructions no longer require ACF Pro or Secure Custom Fields. By default the agent now builds flexible sections with its own fields (one repeater with a section type per row), and it only uses Flexible Content when ACF Pro or Secure Custom Fields is already active.
* Improved: the starter and conversion prompts now say that the theme is built on the website through the MCP connection, and that the agent must never write theme files to a folder on your computer. Your HTML files are only read. The AI instructions say the same.

= 2.4.3 =
* Improved: SEO plugins now get the rendered page text on every published page, also when the editor holds a long text. The editor text is left out of that page text, so nothing is counted twice. The 300-word limit is gone.

= 2.4.2 =
* New: All in One SEO now also gets the text of the rendered page in its content analysis, like Rank Math, Yoast SEO and SEOPress. Nothing is saved in the All in One SEO settings.

= 2.4.1 =
* Improved: the checks at the end of the AI instructions now also cover contrast, form labels and icon button names, so agents check them before they finish a theme change.

= 2.4.0 =
* Fixed: Rank Math, Yoast SEO and SEOPress now also get the text of the rendered page when the editor holds only a short description (300 words or less), for example on products, properties or team members. Before, this only worked when the editor was completely empty, so their content checks scored those pages on the short description alone.
* New: Access is now set per person instead of per role. Each person gets four switches: Edit content, Comment, Focus mode and Dev mode. Administrators are always on the list and can always edit and comment.
* New: comment-only access. People with Comment but not Edit content see a Comment button and can pin feedback without changing anything.
* New: Notifications. Choose who gets an email when someone edits content or leaves a comment, bundled into one email every 6 hours if you like. Pencilino checks whether your website has an SMTP plugin to send email, and has a test button.
* Changed: Focus mode and Dev mode are set per person under Access, so their own panels are gone. Dev mode is no longer limited to administrators.
* Updating is safe: everyone who had access through their role, and everyone with Focus mode or Dev mode, is added to the new list automatically.

= 2.3.10 =
* Improved: the AI instructions now say how to lay out Quick Edit inputs for admin columns: one block in the left column, short labels, same alignment as the core fields.

= 2.3.9 =
* New: the AI instructions tell agents to give custom post types one or two admin columns by default, and to make the simple ones editable in Quick Edit.

= 2.3.8 =
* New: SEOPress now gets the text of the rendered page, so its word count and content checks work on Pencilino pages, like Rank Math and Yoast SEO. SEOPress no longer shows a false warning about too little text.
* New: the AI instructions have a Custom fields section, so agents build clean edit screens for custom fields (alignment, one input height, real repeaters with reordering, image fields) and check the front end when the setup of fields changes.

= 2.3.7 =
* Improved: the Templates tab now reads at most 500 pages per template, so it stays fast on very large websites.

= 2.3.6 =
* Changed: the AI instructions no longer ask which SEO plugin to use or install one. If an SEO plugin is active the agent fills in titles and descriptions, and if none is active it only says so in its final report.

= 2.3.5 =
* Changed: the AI instructions no longer ask which navigation approach to use. Agents always build the navigation with WordPress menus, and style the menu output for complex designs such as mega menus.

= 2.3.4 =
* New: a Migration tab in the AI instructions, with the rules agents follow when you ask them to convert an existing website (Elementor, Divi, Bricks, Gutenberg or another pagebuilder) to Pencilino. It is only used for conversions, so new websites ignore it.

= 2.3.3 =
* Fixed: when an image that a page still uses is deleted from the Media Library, editors now see an empty placeholder in its place. You can click it and choose a new image, instead of the spot becoming uneditable. Visitors still see nothing.
* Fixed: the Media Library popup on the website no longer takes over the theme's light text colour, which made its title, labels and image names almost unreadable on themes with light text.
* Improved: choosing an image with Use image now saves it straight away, so there is no separate Save click.
* Improved: the AI instructions now tell agents to give existing image fields without an aspect ratio one that matches the current frame, so replacing an image no longer changes the layout.

= 2.3.2 =
* Improved: the flexible sections instructions also cover a flexible area inside an existing template (for example below fixed sections on the About page), and keep all section types in one place.

= 2.3.1 =
* New: the AI instructions explain how to build flexible sections with ACF Pro or Secure Custom Fields (Flexible Content), so clients can add, remove and reorder predefined sections on a page. The agent only builds them when you ask for it.

= 2.3.0 =
* New: bulk actions for comments. Tick comments or use Select all (it covers every page) to resolve many at once, or to reopen or delete resolved comments in one go. Resolve, Reopen and Delete on a single comment work instantly, without a page reload.
* New: administrators can delete resolved comments for good, one at a time or in bulk. Bulk delete asks first, and a comment must be resolved before it can be deleted.
* New: the Open and Resolved filters show how many comments they hold, and an Undo link follows a bulk resolve or reopen.
* New: drag the Edit and Dev bubble anywhere on the page when it is in the way, for example on a phone. It remembers where you left it in that browser.
* New: Rank Math and Yoast SEO get the text of the rendered page in the editor, so their content checks work on Pencilino pages, also when you install them later.
* New: when a theme has no editor styles, the block editor gets a clean system-font style instead of the browser's default serif font. The filter pencilino_editor_fallback_styles turns it off.
* New: the AI instructions ask in one question which plugins to use for custom post types, forms, a shop, bookings, memberships or courses, SEO and custom code, and the agent installs the chosen plugins.
* New: the AI instructions turn designs that repeat, like a team card, into components: one template part and one component class built from variables.
* New: the AI instructions prepare every site for translation plugins. All visible text stays real text in the HTML, and every theme ships its own wpml-config.xml.
* Changed: Pencilino no longer has its own SEO box. Your SEO plugin does the SEO.
* Changed: the AI instructions put site functionality, such as post types and custom form handling, in a snippet plugin instead of the theme, so a redesign never takes it away and you can switch each piece off.
* Changed: custom-built forms get a honeypot, a time check, a rate limit and server-side checks against spam from the start, and keep working with page caching.
* Changed: shops, bookings, memberships and courses are always built with a plugin, never in theme code.
* Changed: themes style the block editor with their own fonts.
* Changed: the clean-up prompt also checks that the theme keeps showing edited texts when Pencilino is off.
* Changed: a cleaner default theme screenshot with the current Pencilino icon.
* Fixed: the Access tile in the Features overview opens Access.
* Fixed: comment pins no longer show on top of the Dev mode panel.
* Fixed: Plugin Check notices.

= 2.2.5 =
* New: the pencilino_saved action fires after every saved field (field ID and value), so a site can clear its page cache.
* Changed: the plugin link points to the WordPress.org page instead of GitHub.
* Changed: the agent instructions now tell themes to read saved Pencilino texts straight from the database when Pencilino is off, so client edits stay visible and only editing stops.

= 2.2.4 =
* New: the list-templates ability tells agents when the page list of a template is cut off (pages_truncated and a short note).

= 2.2.3 =
* Changed: the list-templates ability lists 20 pages per template by default instead of 10.

= 2.2.2 =
* New: the list-changes ability for AI agents can page back through the whole activity log and filter by field, user, page and date.
* New: the list-comments ability can return open, resolved or all comments.

= 2.2.1 =
* New: a wpml-config.xml, so translation plugins that read it (tested with Polylang) list the Pencilino texts for translation.
* Changed: on a translated page (not the default language) Pencilino stays off, so saving can no longer overwrite the original text. Translate in the translation plugin. The filter pencilino_is_default_language changes this.

= 2.2.0 =
* First release on WordPress.org. Pencilino by Rino is now called Pencilino, and updates come from WordPress.org.
* New: AI instructions tab with default rules per topic and your own additions. Agents read them with the pencilino/get-instructions ability.
* New: a clean-up prompt that checks the whole site against the instructions and ends with a short summary.
* New: Dev mode for administrators: inspect classes, spot hard-coded values and adjust spacing.
* New: Templates tab, Access settings per role, and an SEO box for sites without an SEO plugin.
* New: How to use page with four phases and starter prompts that fill in the website address.
* Changed: content from other plugins opens the full edit screen in a popup, with the clicked field highlighted.
* Changed: users with the old Clients role become Editors with Focus mode automatically.
* Changed: the Edit button replaces the Open Pencilino button.
* Changed: the AI instructions now tell agents to load Media Library images by their ID, never by a hard-coded file URL, so images keep working when a file name changes (for example after WebP conversion).
* Improved: visitors never load Pencilino and never cause database writes.

= 2.0.4 =
* Last version on GitHub as Pencilino by Rino.

== Upgrade Notice ==

= 2.2.0 =
Coming from Pencilino by Rino on GitHub? Install this version, then deactivate and delete the old one when Pencilino asks. Your content stays.
