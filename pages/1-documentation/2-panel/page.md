---

title: 'Using the Panel'
description: 'Learn how to use the Formwork Panel to write pages, manage files and users, change options and keep your site up to date.'
icon: desktop
prevNext: true
---

The **Panel** is the administration interface of Formwork. From the browser you can write and publish pages, upload files, manage users and roles, change the site and system options and run maintenance tasks like backups and updates.

The Panel is part of Formwork and does not need to be installed separately. It does not use a database either: every change is saved to the same plain files described in [Pages and content](../pages-and-content/), so you can edit your site with the Panel, with a code editor or with both, and keep it under version control.

## Accessing the Panel

The Panel is available at the `panel/` route of your site, for example `https://example.com/panel/`. Log in with your **username or email** and your **password**, and use **Logout** at the bottom of the sidebar to leave. The first access, when the administrator account is created, is described in [Getting started](../getting-started/#accessing-the-panel).

The route, the redirect after logout, the limits on failed logins and the session duration are set in the [Panel](../system-options/#panel), [Authentication](../system-options/#authentication) and [Session](../system-options/#session) system options.

## Interface overview

The Panel has a sidebar with the sections you can access, and a top bar with the title of your site and a link to view it. On tablets and phones the sidebar collapses into a menu, so the Panel is usable from any device.

| Section                                                   | What you can do                                                             | Permission         |
| --------------------------------------------------------- | --------------------------------------------------------------------------- | ------------------ |
| ![](icon-home.svg){.icon loading=lazy} [Dashboard](#dashboard)         | See an overview of the site and run common actions                          | `panel.dashboard`  |
| ![](icon-pages.svg){.icon loading=lazy} [Pages](#pages)                | Create, edit, organize and delete pages                                     | `panel.pages`      |
| ![](icon-files.svg){.icon loading=lazy} [Files](#files)                | Upload and manage the files of the site and of its pages                    | `panel.files`      |
| ![](icon-chart-line.svg){.icon loading=lazy} [Statistics](#statistics) | See visits, most viewed pages, sources and devices                          | `panel.statistics` |
| ![](icon-users.svg){.icon loading=lazy} [Users](#users)                | Manage the users who can access the Panel                                   | `panel.users`      |
| ![](icon-gear.svg){.icon loading=lazy} [Options](#options)             | Change the site and the system options                                      | `panel.options`    |
| ![](icon-toolbox.svg){.icon loading=lazy} [Tools](#tools)              | Create backups, check for updates, read the logs and system information     | `panel.tools`      |
| ![](icon-puzzle-piece.svg){.icon loading=lazy} [Plugins](#plugins)     | **Since 2.3.0**{.badge .badge-yellow} Enable, disable and configure plugins | `panel.plugins`    |

The sections, buttons and actions a user is not allowed to use are not shown, so each user only sees what they can do. Permissions are assigned through [roles](#roles-and-permissions).

### Dashboard

The dashboard is the page you see after logging in. It contains:

- **Quick actions** to create a page, clear the cache, open the backups and check for updates
- **Statistics**, a chart with the visits and the unique visitors of the last 7 days
- **Last edited pages**, the 5 pages modified most recently, to resume the work where you left it

<img src="panel-dashboard.png" alt="The Formwork Panel dashboard" class="screenshot" loading="lazy">

Each quick action requires a specific permission:

| Action                                                         | Description                                                                             | Permission              |
| -------------------------------------------------------------- | --------------------------------------------------------------------------------------- | ----------------------- |
| ![](icon-plus-circle.svg){.icon loading=lazy} **New page**                  | Opens the dialog to [create a page](#creating-a-page)                                   | `panel.pages.create`    |
| ![](icon-cache-clear.svg){.icon loading=lazy} **Clear cache**               | Clears the pages cache, and the images cache if `images.clearCacheByDefault` is enabled | `panel.cache.clear`     |
| ![](icon-clock-rotate-left.svg){.icon loading=lazy} **Backups**             | Opens the [backups](#backups) page                                                      | `panel.backup`          |
| ![](icon-arrows-rotate-clockwise.svg){.icon loading=lazy} **Check updates** | Opens the [updates](#updates) page                                                      | `panel.options.updates` |

> [!NOTE]
> The pages cache is used only when page caching is enabled with the [`cache.stores.pages.enabled`](../system-options/#cache) option. The configuration cache is rebuilt automatically when configuration files change, and can also be cleared with the [CLI tools](../cli-tools/#cache).

## Pages

The ![](icon-pages.svg){.icon loading=lazy} **Pages** section lists all the pages of the site in a tree that mirrors the structure of the `📂 site/pages` folder.

### The pages tree

Each row shows the page title and route, the languages it is available in (if the site is [multilingual](#multilingual-sites)), the date of the last modification and its status: **Published** or **Not published**.

<video src="panel-pages-tree.mp4" class="screenshot autoplay" width="1592" height="1024" preload="none" loop muted playsinline aria-label="The pages tree expanded and collapsed with the Expand all and Collapse all buttons"></video>

Above the tree you find these controls:

| Control                                          | Description                                                                                   |
| ------------------------------------------------ | --------------------------------------------------------------------------------------------- |
| ![](icon-search.svg){.icon loading=lazy} **Search pages…**    | Filters the tree as you type. Press <kbd>Ctrl</kbd> / <kbd>⌘</kbd> + <kbd>F</kbd> to focus it |
| ![](icon-chevron-down.svg){.icon loading=lazy} **Expand all** | Opens every page that has children                                                            |
| ![](icon-chevron-up.svg){.icon loading=lazy} **Collapse all** | Closes every page that has children                                                           |
| ![](icon-reorder-v.svg){.icon loading=lazy} **Reorder**       | Enables drag and drop to change the order of pages                                            |

The arrow next to a page with children opens or closes its subpages. The actions menu of each row (the three dots ![](icon-ellipsis-v.svg){.icon loading=lazy}) contains:

| Action                                            | Description                                                              | Permission              |
| ------------------------------------------------- | ------------------------------------------------------------------------ | ----------------------- |
| ![](icon-pencil.svg){.icon loading=lazy} **Edit page**         | Opens the page in the editor                                             | `panel.pages`           |
| ![](icon-duplicate.svg){.icon loading=lazy} **Duplicate page** | Creates an unpublished copy of the page, see [below](#duplicating-pages) | `panel.pages.duplicate` |
| ![](icon-trash.svg){.icon loading=lazy} **Delete page**        | Deletes the page                                                         | `panel.pages.delete`    |

The icon next to the menu opens the page on the site. It is disabled when the page is not published or not routable.

To change the order of pages:

1. Click ![](icon-reorder-v.svg){.icon loading=lazy} **Reorder**.
2. Drag a page by the handle on the left of its row to the new position among its siblings.
3. Drop it. The new order is saved immediately.

> [!NOTE]
> The order of pages is stored in the **number prefix** of their folders (for example `📂 01-about`), which is updated for you. Only pages that are _orderable_ can be moved: pages whose scheme uses `num: date`, or whose parent sets `children.orderable: false`, are sorted automatically. See [Page schemes](../page-schemes/#page-children-options).

### Creating a page

1. Click ![](icon-plus-circle.svg){.icon loading=lazy} **New page**, from the dashboard or from the pages list. If you start from the children of a page, that page is already selected as the parent.
2. Fill the dialog:

   | Field        | Description                                                                                                          |
   | ------------ | -------------------------------------------------------------------------------------------------------------------- |
   | **Title**    | The title of the page                                                                                                |
   | **Slug**     | The last segment of the page route. It is generated from the title and accepts lowercase letters, numbers and dashes |
   | **Parent**   | The page under which the new one is created. Choose **Site** for a top-level page                                    |
   | **Template** | The template (and scheme) of the page, which defines its fields                                                      |
3. Click ![](icon-check-circle.svg){.icon loading=lazy} **Continue**. The page is created and opened in the editor.

<video src="panel-new-page.mp4" class="screenshot autoplay" width="1592" height="1024" preload="none" loop muted playsinline aria-label="Opening the New page dialog and typing the title of the page"></video>

> [!NOTE]
> A page created from the Panel is **not published**: visitors cannot see it until you publish it. In the editor the main button is ![](icon-check-circle.svg){.icon loading=lazy} **Publish**, while the menu next to it contains **Save without publishing**.

> [!TIP]
> The **Parent** list contains only the pages that can have children, and the **Template** list may be restricted by the `children.templates` option of the parent scheme.

### Editing content

The editor of the page is organized in two tabs: **Content**, with the fields of the page, and **Options**, with its [status and attributes](#status-and-attributes). The fields shown depend on the scheme of the page, see [Page forms](#page-forms).

The **Text** field is a visual Markdown editor: headings, emphasis, lists, quotes, links and images are shown as they will appear on the site, while the content is always saved as Markdown.

<img src="panel-page-editor.png" alt="Editing a page" class="screenshot" loading="lazy">

The toolbar above the text has these commands:

| Command                                                                 | Description                                                                                                                                                                                |
| ----------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| **Paragraph** / **Heading 1–6**                                         | The menu at the beginning of the toolbar changes the type of the current block, and shows the type of the block where the cursor is                                                        |
| ![](icon-bold.svg){.icon loading=lazy} **Bold**                                      | Makes the selected text bold                                                                                                                                                               |
| ![](icon-italic.svg){.icon loading=lazy} **Italic**                                  | Makes the selected text italic                                                                                                                                                             |
| ![](icon-code.svg){.icon loading=lazy} **Code**                                      | Formats the selected text as inline code                                                                                                                                                   |
| ![](icon-list-unordered.svg){.icon loading=lazy} **Bullet list**                     | Turns the current block into a bullet list, or back into a paragraph                                                                                                                       |
| ![](icon-list-ordered.svg){.icon loading=lazy} **Numbered list**                     | Turns the current block into a numbered list, or back into a paragraph                                                                                                                     |
| ![](icon-blockquote.svg){.icon loading=lazy} **Quote**                               | Wraps the current block in a quote                                                                                                                                                         |
| ![](icon-indent-decrease.svg){.icon loading=lazy} **Decrease indent**                | Moves a list item one level up, or takes the block out of a quote                                                                                                                          |
| ![](icon-indent-increase.svg){.icon loading=lazy} **Increase indent**                | Moves a list item one level down, nesting it in the previous item                                                                                                                          |
| ![](icon-image.svg){.icon loading=lazy} **Image**                                    | Opens the picker to insert one of the images of the page, see [below](#links-and-images)                                                                                                   |
| ![](icon-link.svg){.icon loading=lazy} **Link**                                      | Adds or edits a link on the selected text, see [below](#links-and-images)                                                                                                                  |
| ![](icon-code-block.svg){.icon loading=lazy} **Code block**                          | **Since 2.4.0**{.badge .badge-yellow} Inserts a block for code, shown as it is without formatting                                                                                          |
| ![](icon-table.svg){.icon loading=lazy} **Table**                                    | **Since 2.4.0**{.badge .badge-yellow} Inserts a table with two columns, a header row and a row of cells. Use the handles next to the rows and columns to add, clear, delete and align them |
| ![](icon-horizontal-line.svg){.icon loading=lazy} **Horizontal line**                | **Since 2.4.0**{.badge .badge-yellow} Inserts a horizontal line between two blocks                                                                                                         |
| ![](icon-undo.svg){.icon loading=lazy} **Undo** / ![](icon-redo.svg){.icon loading=lazy} **Redo** | Undo and redo the latest changes                                                                                                                                                           |
| ![](icon-markdown.svg){.icon loading=lazy} **Toggle Markdown**                       | Switches between the visual editor and the [Markdown source](#markdown-source)                                                                                                             |

#### Markdown source

The button with the Markdown logo ![](icon-markdown.svg){.icon loading=lazy} at the end of the toolbar switches between the visual editor and the **Markdown source**, with syntax highlighting. Click it again to go back. The Panel remembers the mode you chose, so the editor opens the same way the next time.

<video src="panel-editor.mp4" class="screenshot autoplay" width="1592" height="1024" preload="none" loop muted playsinline aria-label="The text field switching from the visual editor to the Markdown source and back"></video>

#### Links and images

To insert a link, place the cursor (or select the text) and click the ![](icon-link.svg){.icon loading=lazy} **Link** button, then fill the **Text** and **Uri** fields of the dialog. Click an existing link to show a small tooltip with the buttons to edit or remove it.

To insert an image:

1. Make sure the image is among the files of the page: upload it from the **Files** section at the bottom of the editor.
2. Place the cursor where the image should appear and click the ![](icon-image.svg){.icon loading=lazy} **Image** button.
3. Select the image in the dialog and click ![](icon-check-circle.svg){.icon loading=lazy} **Continue**.

<img src="panel-image-picker.png" alt="Inserting an image with the image picker" class="screenshot" loading="lazy">

The picker lists only the images of the page you are editing. If there are none, the dialog invites you to upload some.

### Saving, previewing and publishing

The buttons in the header of the editor are:

| Button                                                                      | Description                                                                                                                |
| --------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| ![](icon-chevron-left.svg){.icon loading=lazy} ![](icon-chevron-right.svg){.icon loading=lazy} Arrows | Open the previous or the next page, without going back to the list                                                         |
| ![](icon-arrow-right-up-box.svg){.icon loading=lazy} **View** (external link)            | Opens the page on the site. It is disabled if the page is not published or not routable                                    |
| ![](icon-eye.svg){.icon loading=lazy} **Preview** (eye)                                  | Opens the page, with the changes you have not saved yet, in a new tab, even if it is not published                         |
| ![](icon-ellipsis-v.svg){.icon loading=lazy} Actions menu                                | **Duplicate page** and **Delete page**                                                                                     |
| ![](icon-check-circle.svg){.icon loading=lazy} **Save**                                  | Saves the page. The menu next to it has more options                                                                       |
| **Save and create new**                                                     | **Since 2.2.0**{.badge .badge-yellow} In the menu next to **Save**: saves the page and opens the **New page** dialog again |
| ![](icon-check-circle.svg){.icon loading=lazy} **Publish**                               | Shown instead of **Save** for a page that has just been created: saves and publishes the page                              |

Save the page with the button or with <kbd>Ctrl</kbd> / <kbd>⌘</kbd> + <kbd>S</kbd>. If you try to leave the page with unsaved changes the browser asks for a confirmation, so you do not lose your work by mistake.

> [!NOTE]
> On a page that has just been created, <kbd>Ctrl</kbd> / <kbd>⌘</kbd> + <kbd>S</kbd> saves the page **without publishing** it.

> [!TIP]
> **Save and create new** is useful when writing several pages in a row: after saving, the **New page** dialog opens again.

At the bottom of the editor a line shows who created or last edited the page and when, for example _Page edited by maya 2 weeks ago_. The user name links to the profile.

### Status and attributes

The **Options** tab of the editor contains the settings of the page, which correspond to the [default fields](../pages-and-content/#default-fields) of every page.

<img src="panel-page-options.png" alt="Page status and attributes" class="screenshot" loading="lazy">

| Option             | Description                                                                                             |
| ------------------ | ------------------------------------------------------------------------------------------------------- |
| **Published**      | If unchecked the page is hidden from the site, without being deleted                                    |
| **Publish date**   | The page is published from this date and time                                                           |
| **Unpublish date** | The page is no longer published after this date and time                                                |
| **Routable**       | If unchecked the page has no address of its own, but its content can still be used by other pages       |
| **Listed**         | Marks the page as visible in menus and listings                                                         |
| **Cacheable**      | If unchecked the page is never cached, even when the [pages cache](../system-options/#cache) is enabled |

> [!NOTE]
> **Listed** is only a flag: templates decide how to use it. A page marked as not listed is hidden from a menu only if the template checks `listed()`.

The **Attributes** section contains:

| Option          | Description                                                                                                                                                   |
| --------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Slug**        | The last segment of the route. It is not updated automatically when you change the title; use the button inside the field to generate it from the title again |
| **Parent page** | Moves the page under another page                                                                                                                             |
| **Template**    | Switches the page to another template                                                                                                                         |

> [!WARNING]
> Changing the slug or the parent page changes the address of the page and renames its folder. Links pointing to the old address stop working, so update them or add a [route alias](../site-options/#route-aliases).

**Since 2.2.0**{.badge .badge-yellow}

### Duplicating pages {.is-new}

Pages without children can be duplicated directly. Open the actions menu in the pages tree or in the editor and choose ![](icon-duplicate.svg){.icon loading=lazy} **Duplicate page**. The dialog proposes the title of the page followed by _copy_ and the matching slug. The copy is created **unpublished**, with the content of the original. Files attached to the page are not copied.

### Deleting pages

Pages without children can be deleted directly: choose ![](icon-trash.svg){.icon loading=lazy} **Delete page** and confirm.

> [!CAUTION]
> Deleting a page removes its folder, including its files. This action cannot be undone. Make a [backup](#backups) before deleting large parts of the site.

## Multilingual sites

When more than one language is enabled in the [site options](../site-options/#language-support), the editor shows a ![](icon-translate.svg){.icon loading=lazy} **Languages** button with the language you are editing.

To enable a second language:

1. Open **Options** → **Site** and find the **Languages** section.
2. Add the language codes to **Available languages** (for example `en` and `it`). The first one is the default language.
3. Click ![](icon-check-circle.svg){.icon loading=lazy} **Save**.

To write a translation of a page:

1. Open the page in the editor.
2. Click ![](icon-translate.svg){.icon loading=lazy} **Languages** and choose **Add** followed by the language (for existing translations the menu shows **Edit**).
3. Translate the fields and click ![](icon-check-circle.svg){.icon loading=lazy} **Save**. Each translation has its own title, slug and content.

<video src="panel-languages.mp4" class="screenshot autoplay" width="1592" height="1024" preload="none" loop muted playsinline aria-label="Opening the Languages menu of a page and switching to its Italian translation, then back to English"></video>

In the pages tree each page shows a badge for every language it is available in. Pages created from the Panel start in the default language.

> [!NOTE]
> Each translation is a separate content file whose name contains the language code, like `post.it.md`. See [Multilingual content](../pages-and-content/#multilingual-content).

> [!WARNING]
> **Delete page** removes only the language you are editing when you are editing a translation, and the whole page when no language is selected.

## Files

The ![](icon-files.svg){.icon loading=lazy} **Files** section lists all the files of the site and of its pages, sorted by name. Each file shows the page it belongs to, or the site if it is a global file.

<img src="panel-files.png" alt="Files in thumbnail view" class="screenshot" loading="lazy">

You can:

- switch between ![](icon-file-list.svg){.icon loading=lazy} **View as list**, with size and modification date, and ![](icon-file-icons.svg){.icon loading=lazy} **View as thumbnails**, which is more convenient to find an image
- search files by name with the ![](icon-search.svg){.icon loading=lazy} **Search files…** field (<kbd>Ctrl</kbd> / <kbd>⌘</kbd> + <kbd>F</kbd> focuses it)
- open a file by clicking its name, or use its actions menu to ![](icon-input-text.svg){.icon loading=lazy} **Rename**, ![](icon-cloud-upload.svg){.icon loading=lazy} **Replace** or ![](icon-trash.svg){.icon loading=lazy} **Delete** it
- **Since 2.4.0**{.badge .badge-yellow} select several files in the list view and delete them together: click a file to select it, <kbd>Ctrl</kbd> / <kbd>⌘</kbd> + click to add or remove files from the selection and <kbd>Shift</kbd> + click to select a range, then click ![](icon-trash.svg){.icon loading=lazy} **Delete** and confirm

### Uploading files

There are two ways to upload files:

- **From the Files section**: click ![](icon-cloud-upload.svg){.icon loading=lazy} **Upload files**, select one or more files, choose the page (or **Site** for global files) where they have to be saved and click **Upload**.
- **From the editor of a page**: use the **Files** section at the bottom of the editor. Click the upload area or drop files onto it: they are uploaded **immediately**, without saving the page.

<video src="panel-upload.mp4" class="screenshot autoplay" width="1592" height="1024" preload="none" loop muted playsinline aria-label="Uploading a file from the Files section of the page editor"></video>

> [!NOTE]
> Only the file types listed in the [`files.allowedExtensions`](../system-options/#files) option can be uploaded. Images are processed on upload when `uploads.processImages` is enabled, see [Images](../system-options/#images).

Rename, replace and delete are available with the permissions `panel.files.rename`, `panel.files.replace` and `panel.files.delete`.

> [!WARNING]
> Renaming or deleting a file breaks the links and the images that point to it. Replace a file to upload a new version while keeping its name and address.

### File details

Each file has its own page, with arrows to move to the previous and next file. The **Preview** section shows images, plays videos and audio files and displays PDF documents without downloading them.

<img src="panel-file-details.png" alt="Image details with EXIF data and location" class="screenshot" loading="lazy">

The **Info** section lists the name, MIME type, size, last modified time and public URI of the file. For images it also shows dimensions, resolution, color space and profile, and the EXIF data when available: camera, lens, exposure time, aperture, sensitivity, focal length and more. If the photo contains the **GPS position**, the **Position** section shows where it was taken on a map.

> [!NOTE]
> The map is loaded from OpenStreetMap, so it needs an internet connection to be displayed.

### File metadata

Files can have metadata, saved next to them in a `.meta.yaml` file. The fields of the form are defined by the [file schemes](../page-schemes/#other-types-of-schemes): the `files.image` scheme provides the **Alternative text** of images. Fill it in and click **Save** in the header of the file page.

> [!TIP]
> Always provide an alternative text for images that carry meaning: it improves accessibility and helps search engines understand your content.

## Page forms

The editor of a page is built from its [page scheme](../page-schemes/): each template has exactly the fields it defines, organized in tabs and sections. The Panel provides an input for each [field type](../../reference/fields/), with validation: required fields and values that do not respect limits are checked before saving.

<img src="panel-fields.png" alt="A page form with different field types" class="screenshot" loading="lazy">

Each [field type](../../reference/fields/) has its own input: text inputs for `text`, `textarea`, `email` and `password`, the visual editor for `markdown`, numeric inputs and sliders, a date picker, dropdowns, toggle groups and checkboxes, tag and list inputs, selectors for the files and the pages of the site, and an upload area. See the [fields reference](../../reference/fields/) for the complete list, with the options of each one.

> [!TIP]
> Fields with a `description` show it below the input, and fields marked `required` are flagged with a red asterisk. Use them to guide editors.

## Statistics

Formwork records the visits to your site on its own: no external service and no third-party script are involved, and the data never leaves your server. IP addresses are anonymized and requests made by bots are ignored.

The ![](icon-chart-line.svg){.icon loading=lazy} **Statistics** section shows:

- a chart with the visits and the unique visitors of the last 31 days.
- the totals of the last 31 days (**Monthly**) and of the last 7 days (**Weekly**)
- **Total visits**, the most visited pages
- the **Sources** of the visits, where _Direct_ means that the visitor arrived without a referrer
- the **Devices** (desktop, mobile and tablet)

<img src="panel-statistics.png" alt="Site statistics" class="screenshot" loading="lazy">

Tracking is controlled by the `statistics.*` [site options](../site-options/#statistics-tracking), also available in the **Statistics** section of **Options** → **Site**. You can turn tracking off, choose whether to record the visits from `localhost` (useful while testing) and set how many seconds must pass before a repeated request from the same visitor counts as a new visit.

> [!NOTE]
> Statistics are not recorded while you work on `localhost` unless `statistics.trackLocalhost` is enabled.

## Users

The ![](icon-users.svg){.icon loading=lazy} **Users** section lists the people who can access the Panel, with their name, username, email and last access.

<img src="panel-users.png" alt="Users list" class="screenshot" loading="lazy">

### Creating a user

1. Click ![](icon-plus-circle.svg){.icon loading=lazy} **New user**.
2. Fill the dialog:

   | Field         | Description                                                                                                |
   | ------------- | ---------------------------------------------------------------------------------------------------------- |
   | **Full name** | The name shown in the Panel                                                                                |
   | **Username**  | From 3 to 20 characters: letters, digits and `-`, `.`, `_`. It must start with a letter                    |
   | **Password**  | At least 8 characters                                                                                      |
   | **Email**     | The email address, unique among users                                                                      |
   | **Language**  | The language of the Panel for this user                                                                    |
   | **Role**      | The [role](#roles-and-permissions) of the user. Only administrators can choose it, the default is _editor_ |
3. Click ![](icon-check-circle.svg){.icon loading=lazy} **Continue**.

> [!NOTE]
> Users created by someone who is not an administrator get the same role as their creator.

### Editing a profile

Click a user to open the profile. The profile page shows the picture, the username, the email, the role and the last access, and a form to change them.

<img src="panel-user-profile.png" alt="User profile" class="screenshot" loading="lazy">

You can change the full name, email, language and **color scheme**, and upload or delete the profile picture from the menu next to it. Without a picture, the Panel shows the initials of the user.

The **Color scheme** can be **Light**, **Dark** or **Auto**, which follows the preference of the operating system. The default for new users is set by `panel.colorScheme` (`auto`).

<video src="panel-color-schemes.mp4" class="screenshot autoplay" width="1592" height="1024" preload="none" loop muted playsinline aria-label="The dashboard switching from the light to the dark color scheme and back"></video>

Some actions are restricted:

| Action                  | Who can do it                             |
| ----------------------- | ----------------------------------------- |
| Change the **password** | Only the user themselves                  |
| Change the **role**     | Administrators, but not their own role    |
| **Delete** a user       | Administrators, but not their own account |

> [!NOTE]
> A password can only be changed by its owner, not even by administrators. If a user loses their password, delete the account and create it again.

**Advanced**{.badge .badge-purple}

### Roles and permissions

Every user has a role, and every role defines what its members can do. Formwork comes with three roles:

| Role     | Permissions                                                                           |
| -------- | ------------------------------------------------------------------------------------- |
| `admin`  | Everything (`panel: true`)                                                            |
| `editor` | Dashboard, pages, files and statistics, and the users list without creating new users |
| `user`   | None: it is a starting point to define your own role                                  |

Roles are YAML files in `📂 site/users/roles/`, where permissions are a map of names to `true` or `false`:

```yaml
title: Editor

permissions:
  panel.dashboard: true
  panel.files: true
  panel.pages: true
  panel.statistics: true
  panel.users: true
  panel.users.create: false
```

When a permission is not defined, Formwork looks for the one at the upper level: for example `panel.pages.delete` falls back to `panel.pages`, and then to `panel`. A permission that is not found at any level is denied. These are the permissions used by the Panel:

| Permission                                                | Description                                                                                                            |
| --------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| `panel`                                                   | Everything in the Panel                                                                                                |
| `panel.dashboard`                                         | Access the dashboard                                                                                                   |
| `panel.cache.clear`                                       | Clear the cache from the dashboard                                                                                     |
| `panel.pages`                                             | Access and edit pages                                                                                                  |
| `panel.pages.tree`, `.edit`, `.preview`                   | See the pages tree, edit pages and preview them                                                                        |
| `panel.pages.create`, `.duplicate`, `.delete`, `.reorder` | Create, duplicate, delete and reorder pages                                                                            |
| `panel.files`                                             | Access the files section                                                                                               |
| `panel.files.index`, `.list`, `.edit`                     | See the list of files, search them and edit their details and metadata                                                 |
| `panel.files.upload`, `.rename`, `.replace`, `.delete`    | Upload, rename, replace and delete files                                                                               |
| `panel.statistics`                                        | See the site statistics                                                                                                |
| `panel.users`                                             | See and edit users                                                                                                     |
| `panel.users.index`, `.profile`                           | See the users list and the profile of a user                                                                           |
| `panel.users.create`, `.delete`, `.deleteImage`           | Create users, delete users and delete profile pictures                                                                 |
| `panel.options`                                           | Access the options (`.site` and `.system` for each form, `.updates` for the **Check updates** button of the dashboard) |
| `panel.plugins`                                           | Manage plugins                                                                                                         |
| `panel.tools`                                             | Access the tools (`.backups`, `.updates`, `.logs` and `.info`, with `.logs.clear` to clear the log entries)            |
| `panel.updates`                                           | Check for updates and install them (`.check` and `.update`)                                                            |
| `panel.backup`                                            | Dashboard shortcut to the backups (`.make`, `.download` and `.delete` to create, download and delete backups)          |

To create a new role:

1. Create a file in `📂 site/users/roles/`, for example `contributor.yaml`. The file name is the identifier of the role.
2. Set a `title` and the `permissions` the role needs.
3. Assign the role to a user from the **Role** field of their profile.

```yaml
title: Contributor

permissions:
  panel.dashboard: true
  panel.pages: true
  panel.pages.delete: false
  panel.pages.create: true
```

> [!TIP]
> Start from a minimal role and add permissions as they are needed, instead of removing them from a role with many. The Panel hides everything a role cannot use, so you can verify the result by logging in with a test user.

## Options

The ![](icon-gear.svg){.icon loading=lazy} **Options** section has two tabs, **Site** and **System**, with the forms for the [site options](../site-options/) and the [system options](../system-options/).

Change the values and click ![](icon-check-circle.svg){.icon loading=lazy} **Save**. Only the options that differ from their defaults are written to `📄 site/config/site.yaml` and `📄 site/config/system.yaml`.

> [!NOTE]
> The tabs require the permissions `panel.options.site` and `panel.options.system`. Options that are not in the forms can still be edited in the configuration files.

### Site options

The **Site** tab collects the settings that describe your website, grouped in collapsible sections.

Every option is described in the [Site options](../site-options/) documentation.

<img src="panel-options-site.png" alt="The site options" class="screenshot" loading="lazy">

**Advanced**{.badge .badge-purple}

### Maintenance mode

To put the site in maintenance mode:

1. Open **Options** → **Site** and the **Maintenance** section.
2. Set **Maintenance mode** to **Enabled**.
3. Optionally choose a **Maintenance page** to show to visitors.
4. Click ![](icon-check-circle.svg){.icon loading=lazy} **Save**.

> [!TIP]
> While maintenance mode is on, you still see the site as usual while you are logged in to the Panel, so you can check your work before disabling it.

### System options

The **System** tab controls how Formwork itself behaves.

Each option is described in the [System options](../system-options/) documentation.

<img src="panel-options-system.png" alt="The system options" class="screenshot" loading="lazy">

> [!CAUTION]
> Do not leave **Debug mode** enabled on a production site: error pages expose paths and other sensitive details. The [Info](#system-info) page reminds you if it is on.

> [!TIP]
> Increasing the quality of images improves how they look but also their weight. Values between 75 and 85 are usually a good compromise for JPEG and WebP.

## Tools

The ![](icon-toolbox.svg){.icon loading=lazy} **Tools** section contains four pages: **Backups**, **Updates**, **Logs** and **Info**.

> [!NOTE]
> The same operations are available from the [CLI tools](../cli-tools/): `backup`, `cache` and `updates`.

**Recommended**{.badge .badge-green}

### Backups

Making backups regularly is recommended: they are the only way to go back if a page is deleted by mistake, an update goes wrong or the server fails. A backup also makes it easy to move the site elsewhere.

A backup is a ZIP archive of the whole installation, including content, configuration and users, with the exceptions listed in [`backup.ignore`](../system-options/#backup).

To make a backup:

1. Open **Tools** → **Backups**.
2. Click ![](icon-clock-rotate-left.svg){.icon loading=lazy} **Backup**. It may take a while depending on the size of the site.
3. When the archive is ready, the download starts automatically.

<img src="panel-backups.png" alt="Backups" class="screenshot" loading="lazy">

The page shows the time of the latest backup and the list of the backups kept on the server, with file name, date and size. Click a name to download it again. Users with the `panel.backup.delete` permission can also delete backups.

Backups are stored in the folder set by `backup.path` (by default `📂 backup`). When their number exceeds `backup.maxFiles` (10 by default) the oldest ones are removed automatically.

> [!TIP]
> Download backups and keep a copy outside the server: a backup stored in the same place as the site is lost if the server is lost.

**Recommended**{.badge .badge-green}

### Updates

Keeping Formwork up to date is recommended: new versions include security fixes and bug fixes, besides new features, and updating often is easier than catching up after a long time.

When you open **Tools** → **Updates** the Panel checks whether a new version of Formwork is available. The same page can be opened from the ![](icon-arrows-rotate-clockwise.svg){.icon loading=lazy} **Check updates** quick action of the dashboard.

To install an update:

1. Open **Tools** → **Updates** and wait for the check to complete.
2. If a new version is available, click ![](icon-cloud-download.svg){.icon loading=lazy} **Install**.
3. Wait for the installation to finish: the page confirms it with _Update installed!_.

<img src="panel-updates.png" alt="Updates" class="screenshot" loading="lazy">

The behavior of the updater is controlled by the [`updates.*` options](../system-options/#updates). By default a backup is created before installing, so you can restore it if something goes wrong.

> [!CAUTION]
> An update replaces the Formwork files outside the paths listed in `updates.ignore` (by default `📂 backup`, `📂 cache`, `📂 panel/logs` and `📂 site`), including the `📂 formwork` and `📂 panel` folders. Do not edit them: keep your customizations in `📂 site`. The web server needs write access to the installation folder to apply an update.

**Since 2.4.0**{.badge .badge-yellow}

### Logs {.is-new}

The **Logs** page shows the latest entries of the application logs, the most recent first, so you can see what happened without opening the files on the server. It reads the files written by the handlers configured in [`logs.handlers`](../system-options/#logs).

<img src="panel-logs.png" alt="The Logs page with the latest log entries" class="screenshot" loading="lazy">

Each entry has a date, a **level** (from _debug_ to _emergency_) and a message. Above the table you can:

- search the messages as you type
- choose the **channel** to read, when the handlers write more than one
- show only the entries of a **level**
- choose how many entries to load (25, 50, 100 or 200)
- click ![](icon-arrows-rotate-clockwise.svg){.icon loading=lazy} **Refresh** to load the newest entries
- click ![](icon-trash.svg){.icon loading=lazy} **Clear log** and confirm to remove the entries of the selected channel, if you have the `panel.tools.logs.clear` permission

### System info

The **Info** page contains the information you need when something does not work as expected or when you ask for help: the Formwork and PHP versions, loaded dependencies, paths, PHP and server configuration, session, uploads, OPcache and GD details.

<img src="panel-info.png" alt="System info" class="screenshot" loading="lazy">

**Since 2.3.0**{.badge .badge-yellow}

## Plugins {.is-new}

The ![](icon-puzzle-piece.svg){.icon loading=lazy} **Plugins** section lists the plugins found in `📂 site/plugins/`, with their title, version and description.

<img src="panel-plugins.png" alt="The list of installed plugins" class="screenshot" loading="lazy">

Each plugin has a toggle with **Enabled** and **Disabled**: the change is saved in `📄 site/config/plugins/<plugin-id>.yaml` and takes effect on the next request.

> [!NOTE]
> The global switch `plugins.enabled` disables all the plugins at once.

### Plugin pages and options

Click the name of a plugin to open its page, with the title, the version, the author and the toggle to enable or disable it. You can move to the previous or next plugin with the arrows in the header.

If the plugin provides an [options scheme](../plugins/#plugin-options-scheme), the page also shows a form with its settings, organized in the sections defined by the plugin. Plugins without options, like CommonMark Callout, show only the information and the toggle.

To change the options of a plugin:

1. Open **Plugins** and click the name of the plugin, for example **Mailer**.
2. Fill in the fields. Required fields are marked with an asterisk.
3. Click ![](icon-check-circle.svg){.icon loading=lazy} **Save**. A notification confirms that the options have been saved.

<video src="panel-plugin-options.mp4" class="screenshot autoplay" width="1592" height="1024" preload="none" loop muted playsinline aria-label="Opening the Mailer plugin, filling in its addresses and SMTP settings and saving them"></video>

The values are written in the configuration file of the plugin, `📄 site/config/plugins/<plugin-id>.yaml`, next to the `enabled` option.

> [!TIP]
> The options are read by the code of the plugin through the [configuration](../plugins/#plugin-configuration) of Formwork, so you can also edit the file by hand. See [Plugins](../plugins/) to learn how to build your own plugin and its options scheme.
