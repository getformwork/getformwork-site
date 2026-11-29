---
title: 'Site options'
description: 'Manage the global settings of your website stored in `site/config/site.yaml`, including metadata, languages, taxonomies and statistics.'
icon: globe
prevNext: true
---
The **site configuration** holds the options that describe your website: its title and description, default template, languages, taxonomies, route aliases, global metadata, maintenance mode and statistics. Defaults are loaded from `formwork/config/site.yaml`, and your changes live in `site/config/site.yaml`: like for the [system options](../system-options/#configuration-files-and-location), only the values that differ from the defaults are stored there.

You can edit these options from the Panel (**Options** → **Site**, see [Site options](../panel/#site-options)) or in the configuration file.

## General settings

These options describe the website and apply to all its pages. They are top-level keys, with no section.

| Option            | Type                   | Description                                                                                                           | Default               |
| ----------------- | ---------------------- | --------------------------------------------------------------------------------------------------------------------- | --------------------- |
| `title`           | `string`{.type-string} | The site title, available in templates as `$site->title()`. It is not set by default and can be edited from the Panel | —                     |
| `author`          | `string`{.type-string} | The author name of the site, available in templates                                                                   | `''`                  |
| `defaultTemplate` | `string`{.type-string} | The fallback template used for new pages when not specified                                                           | `page`                |
| `description`     | `string`{.type-string} | Optional site description, available in templates. To use it as a meta tag, add it to `metadata`                      | `''`                  |
| `path`            | `string`{.type-string} | Filesystem path to the `📂 site` directory                                                                            | `${%ROOT_PATH%}/site` |
| `metadata`        | `array`{.type-keyword} | Global [metadata](#metadata) entries (meta tags) shared by all pages                                                  | `[]`                  |
| `routeAliases`    | `array`{.type-keyword} | Custom [route aliases](#route-aliases) (e.g., `about-us: about`)                                                      | `[]`                  |

### Metadata

`metadata` defines the meta tags shared by all the pages, as a map of names (or properties) to values:

```yaml
metadata:
    description: A simple, fast and flexible flat-file CMS
    robots: index, follow
    og:type: website
```

Every page receives these tags in its [`$page->metadata()`](../../reference/api/page/#page-metadata) collection, together with the `charset` tag and, unless you disable it with the [`metadata.setGenerator`](../system-options/#metadata) system option, the `generator` tag. A page can add or override tags with its own `metadata` field. A tag with an empty value is omitted.

Formwork does not print the tags by itself: your template has to loop over `$page->metadata()` inside the `<head>`, as the default site does in its `meta.php` [partial](../templates/#inserting-partials). The `author` and `description` options of the site are not turned into meta tags automatically: add them to `metadata` if you need them.

**Advanced**{.badge .badge-purple}

### Route aliases

`routeAliases` maps custom routes to existing ones, with the alias as key and the target route as value. A visitor who requests the alias gets the content of the target page, and the address in the browser does not change:

```yaml
routeAliases:
    about-us: /about/
    shop: /products/
```

Aliases are also useful to keep an old address working after renaming or moving a page, see [Status and attributes](../panel/#status-and-attributes).

## Language support

Enables multilingual functionality. You can define available languages and let the system detect a user's preferred language via their browser.

| Option                    | Type                   | Description                                             | Default |
| ------------------------- | ---------------------- | ------------------------------------------------------- | ------- |
| `languages.available`     | `array`{.type-keyword} | List of supported language codes (e.g., `['en', 'it']`) | `[]`    |
| `languages.httpPreferred` | `bool`{.type-bool}     | Enable automatic language detection via HTTP headers    | `false` |

When languages are available, each page can have a content file for every language: the language code is added before the extension (e.g. `post.en.md` and `post.it.md`). See [Multilingual content](../pages-and-content/#multilingual-content) for details.

The first language in `languages.available` is the default one and has no prefix in URIs (`/about/`); the other languages are reachable with the language code as the first segment (for example `/it/about/`). To manage translations from the Panel, see [Multilingual sites](../panel/#multilingual-sites).

**Since 2.2.0**{.badge .badge-yellow}

## Taxonomies {.is-new}

Defines site-wide taxonomies like tags and categories that can be used to organize and classify content.

A **taxonomy** is a way to classify pages with labels, called **terms**, that are shared across the whole site. For example, a `tags` taxonomy can have terms like `travel` and `recipes`, and a `categories` taxonomy terms like `food`: each page can be given one or more terms of each taxonomy. Unlike the page hierarchy, which is a single tree defined by folders, taxonomies let a page belong to several groups at once, and let you list all the pages that share a term, such as all the posts tagged `travel`.

Taxonomies are declared here, by name. The terms are assigned to each page from a field of its scheme, and once a page type allows them, every term gets its own route, for example `/blog/tags/travel/`.

| Option       | Type                   | Description                                                       | Default |
| ------------ | ---------------------- | ----------------------------------------------------------------- | ------- |
| `taxonomies` | `array`{.type-keyword} | List of taxonomy names to enable (e.g., `['tags', 'categories']`) | `[]`    |

### Using taxonomies

To use taxonomies in your page schemes, enable the [`allowTaxonomy` option](../page-schemes/#options-section) in the desired schemes. This will make the taxonomy routes reachable for those page types.

To display taxonomy terms and associated pages on the frontend, you need to implement the necessary logic in your templates by defining a controller.

For example, you have a `blog` content model and you want to use `tags` as taxonomy. First, enable `tags` in the site options:

```yaml
taxonomies: ["tags"]
```

Then add a field of type [`tags`](../../reference/fields/tags/) named `taxonomy.tags` to the scheme of the pages you want to classify, so editors can assign the terms from the Panel (remember to add it to a section of the `layout`):

```yaml
fields:
    taxonomy.tags:
        type: tags
        label: Tags
```

In the `blog` page scheme, enable the `allowTaxonomy` option, to make the routes of the terms reachable:

```yaml
options:
    allowTaxonomy: true
```

Finally, create a `blog.php` [template controller](../templates/#template-controllers) in the `📂 site/templates/controllers` directory to handle displaying posts by tag from the `{taxonomy}` and `{taxonomyTerm}` route parameters:

```php
// Posts are the published children of the blog page
$posts = $page->children()->published();

// If the route has the param `{taxonomy}`
if ($router->params()->has('taxonomy')) {
    // Filter posts by the taxonomy term provided in the `{taxonomyTerm}` param
    $posts = $posts->havingTaxonomy(
        [$router->params()->get('taxonomy') => [$router->params()->get('taxonomyTerm')]],
        slug: true // Use slugs for matching terms
    );
}

return ['posts' => $posts];
```

This controller retrieves the published child pages of the `blog` page, filters them based on the taxonomy term provided in the route parameters, and passes the filtered collection to the template as the `$posts` variable.

> [!NOTE]
> Use the `slug: true` argument in `havingTaxonomy()` to match terms by their slugs and not the term itself. This takes into account that taxonomy terms can have spaces or special characters.
> It is recommended to always use slugs for matching terms from route parameters like in the example above.

In the template, you can then loop through the filtered `$posts` collection. For example:

```php
<?php foreach ($posts as $post): ?>
    <h2><a href="<?= $post->uri() ?>"><?= $this->escape($post->title()) ?></a></h2>
    <p><?= $post->summary() ?></p>
<?php endforeach ?>
```

> [!TIP]
> The [`havingTaxonomy()`](../../reference/api/pagecollection/#pagecollection-havingTaxonomy) method can be used on any [`PageCollection`](../../reference/api/pagecollection/) to filter pages based on assigned taxonomy terms. It accepts also multiple taxonomies at once. For example, to get pages tagged (with the `tags` taxonomy) with either `recipes` or `travel` and categorized (`category` taxonomy) under `food`:
>
> ```php
> $pages->havingTaxonomy([
>     'tags'       => ['recipes', 'travel'],
>     'categories' => ['food'],
> ]);
> ```

**Advanced**{.badge .badge-purple}

## Maintenance mode

Lets you temporarily close your public site. Visitors see the maintenance page you choose, or a **503 Service Unavailable** response if none is set, while users logged in to the [Panel](../panel/#site-options) still see the site as usual. Visits are not recorded in the statistics while maintenance mode is on.

| Option                | Type                                       | Description                                  | Default |
| --------------------- | ------------------------------------------ | -------------------------------------------- | ------- |
| `maintenance.enabled` | `bool`{.type-bool}                         | Enable or disable maintenance mode globally  | `false` |
| `maintenance.page`    | `string`{.type-string}\|`null`{.type-null} | Route of the page to show during maintenance | `null`  |

## Statistics tracking

Controls built-in analytics features like visit tracking, unique visitors, referrers, and devices. Useful for understanding user behavior directly from Formwork without third-party tools.

| Option                               | Type                   | Description                                                                                  | Default                   |
| ------------------------------------ | ---------------------- | -------------------------------------------------------------------------------------------- | ------------------------- |
| `statistics.enabled`                 | `bool`{.type-bool}     | Enable visitor statistics tracking                                                           | `true`                    |
| `statistics.trackLocalhost`          | `bool`{.type-bool}     | Track visits from localhost (useful for testing)                                             | `false`                   |
| `statistics.visitsDelay`             | `int`{.type-number}    | Seconds that must pass before a repeated request from the same visitor counts as a new visit | `15`                      |
| `statistics.path`                    | `string`{.type-string} | Path to store statistics registry files                                                      | `${site.path}/statistics` |
| `statistics.registries.sessions`     | `string`{.type-string} | Filename for session data                                                                    | `sessions.json`           |
| `statistics.registries.visits`       | `string`{.type-string} | Filename for visits data                                                                     | `visits.json`             |
| `statistics.registries.uniqueVisits` | `string`{.type-string} | Filename for unique visit data                                                               | `uniqueVisits.json`       |
| `statistics.registries.visitors`     | `string`{.type-string} | Filename for visitor data                                                                    | `visitors.json`           |
| `statistics.registries.pageViews`    | `string`{.type-string} | Filename for page views data                                                                 | `pageViews.json`          |
| `statistics.registries.sources`      | `string`{.type-string} | Filename for source/referrer data                                                            | `sources.json`            |
| `statistics.registries.devices`      | `string`{.type-string} | Filename for device type data                                                                | `devices.json`            |
| `statistics.cleanup.ttl`             | `int`{.type-number}    | Time-to-live (in seconds) of the session data before it is cleaned up                        | `86400`                   |
| `statistics.cleanup.probability`     | `int`{.type-number}    | Probability (%) that sessions and visitor data cleanup runs on each request                  | `5`                       |
