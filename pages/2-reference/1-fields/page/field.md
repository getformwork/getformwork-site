---
title: Page
icon: page
documentation:
    fields:
        page:
            type: page
description: "A reference to a page of the site, chosen from the available pages and saved as its route."
screenshot: page.png
---

The **page** field allows users to select a single page from the site’s page collection.  
It supports optional inclusion of the site root and can display page hierarchy with icons.

## Field value

The value of a **page** field is a `string`{.type-string} representing the route of the selected page.

## Field options

| Option        | Type                         | Description                                                                | Default                |
| ------------- | ---------------------------- | -------------------------------------------------------------------------- | ---------------------- |
| `type`        | `string`{.type-string}       | Must be set to `page` to use this field type.                              | `'page'`               |
| `label`       | `string`{.type-string}       | The label displayed above the field.                                       | `''`                   |
| `description` | `string`{.type-string}       | Optional longer text displayed below the field in smaller size.            | `''`                   |
| `default`     | `string`{.type-string}       | Default selected page route.                                               | `''`                   |
| `icon`        | `string`{.type-string}       | Icon displayed inside the select input.                                    | `'page'`               |
| `collection`  | `PageCollection`{.type-name} | The collection of pages that can be selected.                              | `$site->descendants()` |
| `allowSite`   | `bool`{.type-bool}           | If `true`, allows selection of the site root (`/`).                        | `false`                |
| `class`       | `string`{.type-string}       | Optional CSS class added to the input element.                             | `''`                   |
| `visible`     | `bool`{.type-bool}           | If `false`, the field is not rendered in the Panel.                        | `true`                 |
| `required`    | `bool`{.type-bool}           | If `true`, the field must have a page selected before submitting the form. | `false`                |
| `disabled`    | `bool`{.type-bool}           | If `true`, the field will be shown as disabled in the Panel.               | `false`                |

## Example

```yaml
fields:
    parent:
        type: page
        label: Parent page
        required: true
        allowSite: true
```

The value is saved in the frontmatter of the page under the name of the field (`parent` in this example). Add the field to a section of the `layout` to show it in the Panel.
