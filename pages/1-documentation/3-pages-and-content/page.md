---

title: 'Pages and content'
description: "Learn how pages store content and metadata, how Markdown is used, and how files and folders define your site's structure."
icon: pages
prevNext: true
---

In Formwork, content is stored as plain files in folders: each **folder** is a page, and the files inside it hold its content and its metadata. There is no database, so your site is easy to version with Git, move and back up.

This page explains how pages are organized on disk, how a content file is written, which fields a page can have, how to translate it and how to attach files to it. To edit the same content from the browser, see the [Panel guide](../panel/).

## Page structure

A page in Formwork is a **folder** located under the `📂 site/pages/` directory.

The name of the folder defines the page's slug, which becomes part of the URI. You can prefix the folder name with a number (e.g. `📂 01-about`) to control the order of the pages (see below).

Each page folder typically contains:

* A **content file** with the `.md` extension. Its name determines which **template** is used to render the page: for example, a file named `blog.md` is rendered with the `blog.php` template from the `📂 site/templates/` directory. The file name must match an existing template, otherwise the file is ignored.
* Optional **files** (images, documents, etc.), each with an optional `.meta.yaml` file next to it for its metadata.

This structure keeps content organized and predictable: the template, the content and the files of a page are always in the same place.

Example:

```
📂 site
  📂 pages
    📂 01-about
      📄 page.md
      🖼 team.jpg
      📄 team.jpg.meta.yaml
```

### Number prefixes

Prefix a folder name with a number, like `📂 01-about`, to give the page a position among its siblings: `📂 01-about` is ordered before `📂 02-contact`. The number is not part of the slug or of the URI, so `📂 01-about` is served at `/about/`.

The number also decides whether a page is **listed**: a page without a prefix is unlisted by default, which is what you want for pages such as error pages that must not appear in menus or listings. Pages without a prefix are sorted by the file system, so don't rely on their order.

> [!TIP]
> You can automate number prefixes in the Panel by setting the `num` option in the page scheme. For example, `num: date` will automatically prefix new page folders with the `publishDate` date in `YYYYMMDD` format (e.g., `📂 20250703-my-post`), which is especially useful for blog or news posts where chronological order matters.

### Slugs and URIs

The **folder name** of a page becomes its **slug** in the URI.

For example, the folder `📂 site/pages/02-about/` yields the URI:

```
https://example.com/about/
```

To change it, rename the folder or edit the **Slug** field in the [Panel](../panel/#status-and-attributes), which renames the folder for you.

> [!NOTE]
> Slugs must be URI-safe (lowercase, no spaces or special characters except dashes).

### Page hierarchy

Formwork uses **folder structure** to determine the page hierarchy. Nested folders represent child pages.

Example:

```
📂 site
  📂 pages
    📂 01-about
      📄 page.md
      🖼 team.jpg
    📂 02-contact
      📄 contact.md
    📂 03-blog
      📄 blog.md
      📂 20250703-hello-world
        📄 post.md
        🖼 cover.jpg
        🖼 waterfalls.jpg
```

* `📂 03-blog` is a page
* `📂 20250703-hello-world` is a child page of `📂 03-blog`
* `📂 02-contact` and `📂 01-about` are sibling pages of `📂 03-blog`

### Special pages

Two pages have a special role and are identified by their folder name, set by the [`pages.index`](../system-options/#pages) and [`pages.error`](../system-options/#pages) system options:

* The **home page** is the folder `📂 index` (by default). It is the page shown at the root address of the site, `/`.
* The **error page** is the folder `📂 error` (by default). It is shown when the requested page cannot be found.

Both are regular pages, with a content file that chooses the template. The error page of a new installation sets a few fields so that it behaves as an error page should:

```yaml
---
title: "Page Not Found"
routable: false
cacheable: false
responseStatus: 404
---
```

`routable: false` makes the page unreachable at its own address, `cacheable: false` keeps it out of the cache and `responseStatus: 404` sends the right HTTP status to visitors and search engines.

Since they have no number prefix, neither page is listed in menus by default, and the Panel does not let you change their slug.

## Content

Each page in Formwork has a primary content file with the `.md` extension, which holds both metadata and content. The file is made of:

* A **YAML frontmatter** block at the beginning
* A **Markdown** body

Here's an example:

<pre><code class="language-yaml">---
title: About Us
published: true
---</code><code class="language-markdown">

Welcome to our **About** page!

We are proud to use Formwork.
</code></pre>

The frontmatter must be enclosed between triple-dash `---` lines (delimiters) and contains key–value pairs that compile the page's **fields**. These keys correspond to the fields defined in the page's [scheme](../page-schemes/), like `title`, `published` or any custom field, and their values are made available both in the Panel and during template rendering.

The body follows the frontmatter and contains the actual content displayed on the site, formatted using **Markdown** syntax. Markdown allows you to write rich text (like headings, bold, lists, links, etc.) in a clean and readable format, making editing content easier for both developers and non-technical users.

### Markdown

The body of the page is written in [CommonMark](https://commonmark.org/) Markdown, with tables supported out of the box. These system options change how it is rendered (see [System options](../system-options/#pages)):

| Option                               | Description                                                                                                   |
| ------------------------------------ | ------------------------------------------------------------------------------------------------------------- |
| `pages.content.allowHtml`            | HTML written in the content is escaped and shown as text, unless this option is `true`                        |
| `pages.content.addHeadingIds`        | Adds to each heading an `id` generated from its text, so you can link to it                                   |
| `pages.content.commonmarkExtensions` | Enables other CommonMark extensions, each with its own options (see [below](#enabling-commonmark-extensions)) |

Whatever the options, the resulting HTML is sanitized.

Relative links and images are resolved from the address of the page: `![Our Team](team.jpg)` points to the file `team.jpg` in the page folder, `[Contact](../contact/)` to a sibling page and `[Home](/)` to the root of the site. Links with a host, like `https://example.com`, and anchors like `#section` are left as they are.

**Advanced**{.badge .badge-purple}

#### Enabling CommonMark extensions

For example, the following system configuration enables the [CommonMark's Smart Punctuation Extension](https://commonmark.thephpleague.com/2.x/extensions/smart-punctuation/) that converts straight quotes to typographic ones:

```yaml
pages:
  content:
    commonmarkExtensions:
      League\CommonMark\Extension\SmartPunct\SmartPunctExtension:
        enabled: true
```

### Fields

Fields define the properties and behavior of each page in Formwork. They are declared and validated through the associated page scheme file (`site/schemes/pages/*.yaml`). These definitions not only determine what content a page can contain, but also control how the page is rendered and handled by Formwork and the Panel interface.

A page has two kinds of fields: the [default fields](#default-fields), available on every page, and the [custom fields](#custom-fields) that you define in its scheme.

### Default fields

Formwork provides a set of **default fields** that define fundamental properties like visibility, routing, caching, and metadata. Their values can be set in the frontmatter of the content file (`.md`) and are automatically exposed to templates.

Most of these fields are also rendered as input controls in the Panel, so editors can manage the settings and the content of a page from the Panel.

| Field            | Type                                                                                      | Description                                                                                                                                                | Default |
| ---------------- | ----------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------- | ------- |
| `title`          | `string`{.type-string}                                                                    | The page title, displayed in listings and often rendered in templates.                                                                                     | —       |
| `published`      | `bool`{.type-bool}                                                                        | Determines if the page is visible to the public.                                                                                                           | `true`  |
| `publishDate`    | <code><span class="type-string">string</span>\|<span class="type-null">null</span></code> | Optional date from which the page is considered published.                                                                                                 | `null`  |
| `unpublishDate`  | <code><span class="type-string">string</span>\|<span class="type-null">null</span></code> | Optional date after which the page is no longer published.                                                                                                 | `null`  |
| `routable`       | `bool`{.type-bool}                                                                        | Controls whether the page has a publicly accessible URL.                                                                                                   | `true`  |
| `listed`         | `bool`{.type-bool}                                                                        | If `false`, the page is to be considered hidden from page listings and/or navigation.                                                                      | `true`  |
| `searchable`     | `bool`{.type-bool}                                                                        | Controls if the page is to be included in search indexing.                                                                                                 | `true`  |
| `cacheable`      | `bool`{.type-bool}                                                                        | Whether the page can be cached.                                                                                                                            | `true`  |
| `orderable`      | `bool`{.type-bool}                                                                        | If the page can be manually reordered in the Panel.                                                                                                        | `true`  |
| `allowChildren`  | `bool`{.type-bool}                                                                        | Controls whether the page can have subpages.                                                                                                               | `true`  |
| `canonicalRoute` | <code><span class="type-string">string</span>\|<span class="type-null">null</span></code> | Route used as the canonical. Route aliases are defined in [site options](../site-options/).                                                                | `null`  |
| `headers`        | `array`{.type-keyword}                                                                    | Custom HTTP headers sent when serving the page (e.g., for caching or security).                                                                            | `[]`    |
| `responseStatus` | `int`{.type-number}                                                                       | Custom HTTP response status code (e.g., `404` for error pages).                                                                                            | `200`   |
| `metadata`       | `array`{.type-keyword}                                                                    | Associative array of custom meta tags, including Open Graph or SEO values.                                                                                 | `[]`    |
| `taxonomy`       | `array`{.type-keyword}                                                                    | Terms used to classify the page, like tags or categories. See [taxonomies](../site-options/#taxonomies).                                                   | `[]`    |
| `icon`           | <code><span class="type-string">string</span>\|<span class="type-null">null</span></code> | Optional icon name to display next to the page in the Panel. If not set, the `icon` option of the [page scheme](../page-schemes/#options-section) is used. | `null`  |

> [!NOTE]
> Some defaults depend on the page. A page without a **number prefix** is not `listed` or `orderable` by default, a page without a route is neither `routable` nor `cacheable`, and `allowChildren` is `false` when the page scheme disables children.

> [!NOTE]
> The <code>listed</code> and <code>searchable</code> fields are <em>descriptive flags</em> meant to be used in your templates. They do not trigger any default behavior. For example, if a page is marked as <code>listed: false</code>, it is up to your navigation template to omit it manually. Similarly, <code>searchable: false</code> pages must be excluded from search results explicitly by your logic.

**Since 2.1.0**{.badge .badge-yellow}

#### Cache-related fields {.is-new}

Pages can define their cache settings using the following fields:

| Field        | Type                                                                                   | Description                                                                                                                                                                                                                | Default |
| ------------ | -------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------- |
| `cache.ttl`  | <code><span class="type-number">int</span>\|<span class="type-null">null</span></code> | **Since 2.4.0**{.badge .badge-yellow} Duration (in seconds) for which the page should be cached. If not set, the global cache duration (`cache.stores.pages.ttl`) from [system options](../system-options/#cache) is used. | `null`  |
| `cache.time` | <code><span class="type-number">int</span>\|<span class="type-null">null</span></code> | **Deprecated since 2.4.0**{.badge .badge-red} Duration (in seconds) for which the page should be cached. Use `cache.ttl` instead.                                                                                          | `null`  |

> [!TIP]
> Defining a `cache.ttl` value allows you to fine-tune caching behavior on a per-page basis, optimizing performance for static pages while ensuring dynamic content remains fresh. For example, a homepage with dynamic content fetched within a [template controller](../templates/#template-controllers) might benefit from a shorter cache duration, while a static blog post could have a longer cache time.

> [!NOTE]
> **Since 2.4.0**{.badge .badge-yellow} Pages are neither served from nor saved to the cache while a user is logged in to the Panel, because the output may depend on the user (see the `$user` variable in [templates](../templates/#default-variables)). Visitors still get the cached pages.

**Advanced**{.badge .badge-purple}

### Custom fields

In addition to the default fields listed above, pages can define **custom fields** according to their assigned scheme. These fields let you structure content beyond the standard metadata, for example authorship, a cover image or any other data your site needs.

Custom fields are defined inside the page's scheme and populated within the frontmatter of the page's content file. Their structure and behavior (type, default value, validation) are governed by the scheme.

Example with custom fields:

```yaml
---
title: About Us
tags:
  - team
  - company
author: Theo
coverImage: team.jpg
---
```

These fields can be accessed in templates using the page object, e.g. `$page->author()` or `$page->get('coverImage')`. They are also rendered in the Panel if defined in the scheme's layout: see [Page schemes](../page-schemes/) to learn how to define them.

Custom fields let you model each type of content of your site, with the fields, the validation and the Panel form it needs.

## Multilingual content

When more than one language is enabled in the [site options](../site-options/#language-support) (`languages.available`), a page can have a content file for each language. The language code is added to the name of the content file, before the extension:

```
📂 site
  📂 pages
    📂 01-about
      📄 page.en.md
      📄 page.it.md
      📄 page.de.md
```

Each file is a translation of the same page and uses the same template (`page`, from the file name before the language code).

The first language in `languages.available` is the default one and has no prefix in URIs (`/about/`). The other languages are reachable with the language code as the first segment of the URI, for example `/it/about/`. Each translation has its own frontmatter and Markdown body, so fields like `title` can be translated independently.

In the Panel you can switch between translations, add a new one or delete a translation while keeping the others. Available languages of a page can be retrieved in templates with [`$page->languages()`](../../reference/api/page/#page-languages), and the current one with [`$page->language()`](../../reference/api/page/#page-language). See [Multilingual sites](../panel/#multilingual-sites) to manage translations from the Panel. The [Language](../../reference/api/language/) and [Languages](../../reference/api/languages/) API reference describe what you get back from these methods.

## Files and metadata

Files such as images, documents, and media can be stored or uploaded into the page folder, from the Panel or by hand.

You can reference them directly in the content or in templates using specific methods (e.g. [`$page->files()`](../../reference/api/page/#page-files), [`$page->images()`](../../reference/api/page/#page-images), [`$page->media()`](../../reference/api/page/#page-media), etc.). The [Page](../../reference/api/page/), [FileCollection](../../reference/api/filecollection/) and [File](../../reference/api/file/) API reference list the methods to work with the files of a page.

Each file may have a metadata file next to it, named after the file with the `.meta.yaml` extension, to store additional information such as the alternative text of an image. You can edit it from the [Files](../panel/#file-metadata) section of the Panel.

For example, an image file `team.jpg`:

* Can be embedded in the content:

  ```markdown
  ![Our Team](team.jpg)
  ```
* Can be used in templates:

  ```php
  <?= $page->images()->get('team.jpg')->uri() ?>
  ```
* May also have a metadata file `team.jpg.meta.yaml`:

  ```yaml
  alt: People working together
  ```

Other keys are saved too, so you can add your own fields to the metadata with a [file scheme](../page-schemes/#other-types-of-schemes).
