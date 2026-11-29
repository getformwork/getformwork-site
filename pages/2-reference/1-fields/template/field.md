---
title: Template
icon: template
documentation:
    fields:
        template:
            type: template
description: "A selector to choose which template a page is rendered with, among those available in the site."
screenshot: template.png
---

The **template** field allows users to select a single template from the available site templates.

## Field value

The value of a **template** field is a `string`{.type-string} representing the selected template name.

## Field options

| Option        | Type                   | Description                                                        | Default      |
| ------------- | ---------------------- | ------------------------------------------------------------------ | ------------ |
| `type`        | `string`{.type-string} | Must be set to `template` to use this field type.                  | `'template'` |
| `label`       | `string`{.type-string} | The label displayed above the field.                               | `''`         |
| `description` | `string`{.type-string} | Optional longer text displayed below the field in smaller size.    | `''`         |
| `default`     | `string`{.type-string} | Default selected template name.                                    | `''`         |
| `icon`        | `string`{.type-string} | Optional icon displayed inside the select input.                   | `'template'` |
| `class`       | `string`{.type-string} | Optional CSS class added to the input element.                     | `''`         |
| `visible`     | `bool`{.type-bool}     | If `false`, the field is not rendered in the Panel.                | `true`       |
| `required`    | `bool`{.type-bool}     | If `true`, a template must be selected before submitting the form. | `false`      |
| `disabled`    | `bool`{.type-bool}     | If `true`, the field will be shown as disabled in the Panel.       | `false`      |

## Example

```yaml
fields:
    template:
        type: template
        label: Template
        required: true
```

The value is saved in the frontmatter of the page under the name of the field (`template` in this example). Add the field to a section of the `layout` to show it in the Panel.
