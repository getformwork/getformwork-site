---

title: 'Page schemes'
description: 'Page schemes define the structure, behavior, and editing interface of pages, giving you full control over how content is managed.'
icon: page-compile
prevNext: true
---

A **page scheme** describes what a page of a given type contains: which fields it has, how they are grouped in the Panel and how the page behaves. Schemes are written in YAML, one file per template, and they are what turns a plain content file into a form that editors can fill in.

With a scheme you can:

- define the **fields** of a page template (title, text, images, and so on);
- group them in **sections** and **tabs**;
- set options such as the **icon**, **pagination**, **numbering** and the templates allowed for child pages;
- **extend** another scheme to avoid repetition.

Schemes are stored in `📂 site/schemes/pages/`. Each scheme corresponds to a page template: the scheme `pages.blog` (the file `blog.yaml`) is used for pages whose content file is `blog.md`. See [Page forms](../panel/#page-forms) for how the Panel renders them.

Here is a complete scheme for a `product` page:

```yaml
title: Product

extend: pages.page

options:
  icon: page

layout:
  sections:
    page:
      fields: [title, content, price]

fields:
  price:
    type: number
    label: Price
    required: true
```

The sections below describe each key in detail.

## Structure of a page scheme

A typical page scheme is composed of the following top-level keys:

- `title`
- `extend` (optional, see [Extending schemes](#extending-schemes))
- `options`
- `layout` (optional: if omitted, all the fields are shown in a single section)
- `fields`

## Title property

The `title` property defines the scheme title, which should be based on the scheme name, corresponding to the file name.
It is also the label displayed in the Panel.
It can be a static string like this:

```yaml
title: Page
```

You can also translate the scheme title using an array of language identifiers and translated strings:

```yaml
title:
  en: Page
  it: Pagina
  de: Seite
```

Alternatively, you can use a reference to a translation string:

```yaml
title: "{{page.page}}"
```

## Options section

The options section defines general metadata about the page scheme.

For example:

```yaml
options:
  icon: page
  allowPagination: true
  children: false
```

Common options include:

| Option              | Type                                       | Description                                                                                                                                                                   |
| ------------------- | ------------------------------------------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `icon`              | `string`{.type-string}                     | The icon shown in the Panel page list                                                                                                                                         |
| `allowPagination`   | `bool`{.type-bool}                         | Enables support for pagination on this page type, making the pagination route reachable                                                                                       |
| `allowTags`         | `bool`{.type-bool}                         | **Deprecated since 2.2.0**{.badge .badge-red} Controls whether tags are available for pages using this template, making the tags route reachable. Use `allowTaxonomy` instead |
| `allowTaxonomy`     | `bool`{.type-bool}                         | **Since 2.2.0**{.badge .badge-yellow} Enables the routes for the taxonomies defined in the [site options](../site-options/#taxonomies) (tags, categories, etc.)               |
| `num`               | `string`{.type-string}                     | The page numbering mode. Use `date` to automatically prefix page folders with the `publishDate` in `YYYYMMDD` format (pages numbered this way are not manually orderable)     |
| `children`          | `array`{.type-keyword}\|`bool`{.type-bool} | Specifies settings for child pages (see below)                                                                                                                                |
| `imagePreviewField` | `string`{.type-string}                     | The name of an [`image` field](/reference/fields/image/) to be used as preview thumbnail in the Panel page list                                                               |

> [!NOTE]
> If you want to use pagination and/or taxonomy using routes like `/notes/page/3/`, `/posts/tag/recipes/` or `/photos/tag/landscape/page/2/` you have to enable the `allowPagination` and `allowTaxonomy` respectively.
>
> Otherwise, and by default, Formwork tries to resolve all the route segments to a page, leading to 404 errors.

> [!TIP]
> Formwork does not enforce a particular set of properties in the `options` section.
>
> This is to leave the flexibility to define custom options which can be retrieved programmatically in templates.

### Page children options

Here in detail the `children` options currently handled by Formwork:

| Option      | Type                   | Description                                                                                                                                                       |
| ----------- | ---------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `templates` | `array`{.type-keyword} | Limits which templates can be used by children of this page                                                                                                       |
| `reverse`   | `bool`{.type-bool}     | Displays children in reverse order in the Panel                                                                                                                   |
| `orderable` | `bool`{.type-bool}     | If `false`, disables drag-and-drop sorting for children in the Panel                                                                                              |
| `subtree`   | `bool`{.type-bool}     | **Since 2.1.0**{.badge .badge-yellow} If `true` children pages are not visible in the main site tree in the Panel but in their own page, allowing tree navigation |

For example you have a `blog` content model which contains only `post` pages, and you want to prevent users from assigning unrelated templates as children, you also want to disable manual sorting, since posts are ordered by publish date and then display them in reverse order. Your `options` section in the `blog` scheme will be like this:

```yaml
options:
  children:
    templates: [post]
    reverse: true
    orderable: false
```

> [!NOTE]
> As with [configuration](../system-options/) you should always prefer **nesting** to **dot notation** in YAML schemes to ensure better readability.

## Layout section

The `layout` section determines how fields are organized into **sections** in the Panel.

Each section supports these properties:

| Option        | Type                   | Description                                                                                                              |
| ------------- | ---------------------- | ------------------------------------------------------------------------------------------------------------------------ |
| `label`       | `string`{.type-string} | Display label for the section (can be translated)                                                                        |
| `fields`      | `array`{.type-keyword} | List of field names (referenced from the `fields` section)                                                               |
| `collapsible` | `bool`{.type-bool}     | If `true`, the section can be collapsed and expanded by the user                                                         |
| `collapsed`   | `bool`{.type-bool}     | If `true`, the section is collapsed by default (requires `collapsible`)                                                  |
| `tab`         | `string`{.type-string} | **Since 2.2.0**{.badge .badge-yellow} Name of the [tab](#tabs) the section belongs to                                    |
| `order`       | `int`{.type-int}       | **Since 2.2.0**{.badge .badge-yellow} Defines the order of the section among other sections (lower numbers appear first) |

Example:

```yaml
layout:
  sections:
    content:
      label: "{{page.content}}"
      fields: [title, content]
      collapsible: true
      collapsed: false
```

**Since 2.2.0**{.badge .badge-yellow}

### Tabs {.is-new}

You can organize sections into **tabs** by adding the `tab` property to the `layout` section.
Let's say you want to create two tabs: one for content-related sections and another for options-related sections.

```yaml
layout:
  tabs:
    content:
      label: "{{page.content}}"

    options:
      label: "{{page.options}}"
```

The first tab is the one shown when the page is opened. Each tab supports these properties:

| Option  | Type                   | Description                                                                                                      |
| ------- | ---------------------- | ---------------------------------------------------------------------------------------------------------------- |
| `label` | `string`{.type-string} | Display label for the tab (can be translated)                                                                    |
| `order` | `int`{.type-int}       | **Since 2.3.0**{.badge .badge-yellow} Defines the order of the tab among other tabs (lower numbers appear first) |

Then assign sections to tabs using the `tab` property, for example this is the built-in `page` scheme layout:

```yaml
layout:
  sections:
    page:
      label: "{{page.page}}"
      fields: [title, content]
      tab: content

    status:
      label: "{{page.status}}"
      fields:
        [published, publishDate, unpublishDate, routable, listed, cacheable]
      tab: options
```

## Fields section

The `fields` section defines all input fields available for the page. Each field is defined with a unique name and its configuration, which includes:

| Option        | Type                                       | Description                                                                                                                                                                 |
| ------------- | ------------------------------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `type`        | `string`{.type-string}                     | Field type (e.g., `text`, `markdown`, `checkbox`, `date`, `upload`). See the reference for the [20+ built-in field types](../../reference/fields/).                         |
| `label`       | `string`{.type-string}                     | Display label for the field (supports translation)                                                                                                                          |
| `required`    | `bool`{.type-bool}                         | If `true`, the field must be filled to save the page                                                                                                                        |
| `default`     | `mixed`{.type-keyword}                     | Default value used for new pages or empty inputs                                                                                                                            |
| `description` | `string`{.type-string}                     | Optional help text shown under the field. Supports Markdown syntax                                                                                                          |
| `placeholder` | `string`{.type-string}                     | Placeholder text for inputs                                                                                                                                                 |
| `readonly`    | `bool`{.type-bool}                         | If `true`, the field is readonly (currently supported by the [`slug` field](../../reference/fields/slug/))                                                                  |
| `disabled`    | `bool`{.type-bool}                         | If `true`, the field is disabled                                                                                                                                            |
| `visible`     | `bool`{.type-bool}                         | If `false`, the field is not rendered in the Panel                                                                                                                          |
| `class`       | `string`{.type-string}                     | Optional CSS class added to the input element                                                                                                                               |
| `translate`   | `bool`{.type-bool}\|`array`{.type-keyword} | Controls which field properties (`label`, `description`, etc.) are translated: `false` disables translation, an array lists the translatable properties. Defaults to `true` |

**Advanced**{.badge .badge-purple}

## Dynamic field properties

Formwork supports **dynamic field properties**, which let the configuration of a field depend on runtime conditions such as the current page, the site or the application (the `formwork` object, which represents the CMS). Fields can then behave differently depending on the context in which they are used, without duplicating scheme definitions.

Dynamic properties are especially useful to customize the visibility, the options and the default values of a field, which keeps the editing interface relevant to the page being edited.

In any field definition, you can mark a property as dynamic by appending `@` to its name, like this:

```yaml
fields:
  slug:
    type: slug
    label: "{{page.slug}}"
    readonly@: page.isIndexOrErrorPage
    # ...

  template:
    type: template
    default@: site.get('defaultTemplate', 'default')
    # ...

  parent:
    type: page
    collection@: site.descendants.allowingChildren.withoutPageAndDescendants(page)
    # ...
```

At runtime, Formwork evaluates the expression after the `@` using its internal expression language, which allows referencing:

| Variable   | Type                              | Description                                                                              |
| ---------- | --------------------------------- | ---------------------------------------------------------------------------------------- |
| `page`     | `Formwork\Pages\Page`{.type-name} | The current page. See [API reference](../../reference/api/page/) for available methods   |
| `site`     | `Formwork\Cms\Site`{.type-name}   | The site. See [API reference](../../reference/api/site/) for available methods           |
| `formwork` | `Formwork\Cms\App`{.type-name}    | The global CMS instance. [API reference](../../reference/api/app/) for available methods |

These expressions are executed when the field properties are accessed, and the resulting value replaces the dynamic expression.

You can use these properties on most field attributes, including `label`, `placeholder`, `required`, `visible`, and `options`.

**Advanced**{.badge .badge-purple}

## Extending schemes

In Formwork, **page schemes** can be extended from other schemes using the `extend` property. This allows you to reuse and customize existing configurations, keeping your scheme definitions clean and DRY (Don't Repeat Yourself).

### Extend property

Let's say you want to create a new scheme for a `product` page and you only need to add or override the basic properties from the `page` scheme.

You can do this by using the `extend` property at the top of your scheme definition:

```yaml
extend: pages.page
```

This directive means the current scheme **inherits** all definitions from the `pages.page` scheme, including fields, layout, and options.

You can then **add or override** the base fields, layout sections, or configuration without redefining everything.

### Adding more fields

To add new fields, define them in the `fields` section of your scheme:

```yaml
title: Product

extend: pages.page

# ...

fields:
  price:
    type: number
    label: Price
    required: true
    description: The price of the product

  stock:
    type: number
    label: Stock
    default: 0
    description: The available stock for the product
```

Then you can append these new fields to a section in the `layout`, for example the `content` section:

```yaml
layout:
  sections:
    content:
      label: "{{page.content}}"
      fields: [title, content, price, stock]
```

> [!NOTE]
> Since you are adding fields to an existing section in the base scheme, you need to include the base fields in the order you prefer.

### Overriding and adding properties to existing fields

You want your `product` pages to be not text-heavy, so you want to change the `content` field label to a more specific one, like `Description`.
You can override the existing field by defining it again in your scheme:

```yaml
fields:
  content:
    # Override the field label
    label: Description
```

This will override the `label` property of the `content` field defined in the base scheme.

You want also to alter the field appearance to make it shorter. To do so you can add the `rows` property:

```yaml
fields:
  content:
    label: Description

    # Add a property to the field which is not defined in the base scheme
    rows: 5
```

This will define the `rows` property of the `content` field.

## Other types of schemes

Page schemes are the most common ones, but Formwork uses the same YAML format (`title`, `extend`, `layout`, `fields`) for other kinds of data. They are stored in the other folders under `📂 site/schemes/` and are identified by `<folder>.<name>`, like `files.image` or `users.user`.

| Folder                   | Scheme ID     | Description                                                                                                                                 |
| ------------------------ | ------------- | ------------------------------------------------------------------------------------------------------------------------------------------- |
| `📂 site/schemes/files`  | `files.file`  | Fields for the metadata of any file (stored in `.meta.yaml` files). The `files.image` scheme extends it and adds the `alt` field for images |
| `📂 site/schemes/users`  | `users.user`  | Fields of the user profile form in the Panel (full name, email, password, language, role, color scheme and image)                           |
| `📂 site/schemes/config` | `config.site` | Fields shown in the [site options](../site-options/) form of the Panel                                                                      |

> [!NOTE]
> The [system options](../system-options/) form of the Panel is defined by the `config.system` scheme, located in `📂 formwork/schemes/config/` and not meant to be modified.

For example, to add a `caption` field to the metadata of all images you can create `📄 site/schemes/files/image.yaml`:

```yaml
title: Image

extend: files.file

layout:
  sections:
    metadata:
      label: "{{file.metadata}}"
      fields: [alt, caption]

fields:
  alt:
    type: text
    label: "{{file.metadata.alternativeText}}"

  caption:
    type: text
    label: Caption
```

The value is then stored in the `.meta.yaml` file of each image and can be retrieved in templates, for example with `$image->get('caption')`.

> [!NOTE]
> Schemes defined by [plugins](../plugins/#schemes) are loaded in the same way and can extend or be extended by the schemes above.
