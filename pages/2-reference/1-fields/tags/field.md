---
title: Tags
icon: tags
documentation:
    fields:
        tags:
            type: tags
description: "A list of short text labels that can be added and removed, useful for categories and keywords."
screenshot: tags.png
---

The **tags** field allows users to enter multiple tags as a comma-separated list.  
Tags can be selected from predefined options, limited in number, and optionally reordered.

## Field value

The value of a **tags** field is a `array`{.type-keyword} containing the entered or selected tags.

## Field options

| Option        | Type                   | Description                                                                                                | Default     |
| ------------- | ---------------------- | ---------------------------------------------------------------------------------------------------------- | ----------- |
| `type`        | `string`{.type-string} | Must be set to `tags` to use this field type.                                                              | `'tags'`    |
| `label`       | `string`{.type-string} | The label displayed above the field.                                                                       | `''`        |
| `description` | `string`{.type-string} | Optional longer text displayed below the field in smaller size.                                            | `''`        |
| `default`     | `array`{.type-keyword} | Default tags for the field.                                                                                | `[]`        |
| `icon`        | `string`{.type-string} | Icon displayed inside the input.                                                                           | `'tags'`    |
| `placeholder` | `string`{.type-string} | Placeholder text displayed when no tags are present.                                                       | `''`        |
| `limit`       | `number`{.type-number} | Maximum number of tags allowed. There is no limit when not set.                                            | `null`      |
| `pattern`     | `string`{.type-string} | Regular expression pattern that tags must match. Tags not matching it are discarded.                       | `''`        |
| `options`     | `array`{.type-keyword} | Optional predefined tags that can be selected.                                                             | `null`      |
| `accept`      | `string`{.type-string} | Defines which values are accepted: `options` to restrict to the predefined tags, `any` to allow any value. | `'options'` |
| `orderable`   | `bool`{.type-bool}     | If `true`, users can reorder entered tags.                                                                 | `true`      |
| `class`       | `string`{.type-string} | Optional CSS class added to the input element.                                                             | `''`        |
| `visible`     | `bool`{.type-bool}     | If `false`, the field is not rendered in the Panel.                                                        | `true`      |
| `required`    | `bool`{.type-bool}     | If `true`, the field must have at least one tag before submitting the form.                                | `false`     |
| `disabled`    | `bool`{.type-bool}     | If `true`, the field will be shown as disabled in the Panel.                                               | `false`     |

## Example

```yaml
fields:
    taxonomy.tag:
        type: tags
        label: Tags
        placeholder: No tags
```

The value is saved in the frontmatter of the page under the name of the field (`taxonomy.tag` in this example). Add the field to a section of the `layout` to show it in the Panel.
