---
title: Textarea
icon: input-text
documentation:
    fields:
        textarea:
            type: textarea
description: "A multi-line plain text input for longer, unformatted text such as summaries and short notes."
screenshot: textarea.png
---

The **textarea** field allows users to enter multi-line text input.  
It supports placeholder text, minimum and maximum length, autocomplete, spellcheck, and adjustable row count.

## Field value

The value of a **textarea** field is a `string`{.type-string} containing the text entered by the user.

## Field options

| Option         | Type                   | Description                                                        | Default      |
| -------------- | ---------------------- | ------------------------------------------------------------------ | ------------ |
| `type`         | `string`{.type-string} | Must be set to `textarea` to use this field type.                  | `'textarea'` |
| `label`        | `string`{.type-string} | The label displayed above the field.                               | `''`         |
| `description`  | `string`{.type-string} | Optional longer text displayed below the field in smaller size.    | `''`         |
| `default`      | `string`{.type-string} | Default text value for the field.                                  | `''`         |
| `placeholder`  | `string`{.type-string} | Placeholder text displayed inside the textarea.                    | `''`         |
| `rows`         | `number`{.type-number} | Number of visible text lines.                                      | `5`          |
| `minLength`    | `number`{.type-number} | Minimum number of characters allowed.                              | `null`       |
| `maxLength`    | `number`{.type-number} | Maximum number of characters allowed.                              | `null`       |
| `autocomplete` | `bool`{.type-bool}     | If `true`, the browser can suggest previously entered values.      | `false`      |
| `spellcheck`   | `bool`{.type-bool}     | If `true`, enables spell checking in supported browsers.           | `true`       |
| `class`        | `string`{.type-string} | Optional CSS class added to the input element.                     | `''`         |
| `visible`      | `bool`{.type-bool}     | If `false`, the field is not rendered in the Panel.                | `true`       |
| `required`     | `bool`{.type-bool}     | If `true`, the field must have content before submitting the form. | `false`      |
| `disabled`     | `bool`{.type-bool}     | If `true`, the field will be shown as disabled in the Panel.       | `false`      |

## Example

```yaml
fields:
    note:
        type: textarea
        label: Internal note
        description: Only visible to editors.
        rows: 4
```

The value is saved in the frontmatter of the page under the name of the field (`note` in this example). Add the field to a section of the `layout` to show it in the Panel.
