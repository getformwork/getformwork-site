---
title: Image
icon: image
documentation:
    fields:
        image:
            type: image
description: "A single image chosen from the available ones, shown with a preview of the picture you selected."
screenshot: image.png
---

The **image** field allows users to select a single image from a predefined list of options.  
Each option can include an icon or a thumbnail to provide a visual preview.

## Field value

The value of an **image** field is a `string`{.type-string} representing the selected image key from the list of options.

## Field options

| Option        | Type                         | Description                                                                                                       | Default                |
| ------------- | ---------------------------- | ----------------------------------------------------------------------------------------------------------------- | ---------------------- |
| `type`        | `string`{.type-string}       | Must be set to `image` to use this field type.                                                                    | `'image'`              |
| `label`       | `string`{.type-string}       | The label displayed above the field.                                                                              | `''`                   |
| `description` | `string`{.type-string}       | Optional longer text displayed below the field in smaller size.                                                   | `''`                   |
| `default`     | `string`{.type-string}       | Default selected image key.                                                                                       | `''`                   |
| `icon`        | `string`{.type-string}       | Icon displayed inside the select input.                                                                           | `'image'`              |
| `options`     | `FileCollection`{.type-name} | The images that can be selected, as a `FileCollection`. If not set, the images of the page being edited are used. | The images of the page |
| `class`       | `string`{.type-string}       | Optional CSS class added to the input element.                                                                    | `''`                   |
| `visible`     | `bool`{.type-bool}           | If `false`, the field is not rendered in the Panel.                                                               | `true`                 |
| `required`    | `bool`{.type-bool}           | If `true`, the field must have a value before submitting the form.                                                | `false`                |
| `disabled`    | `bool`{.type-bool}           | If `true`, the field will be shown as disabled in the Panel.                                                      | `false`                |

## Example

```yaml
fields:
    coverImage:
        type: image
        label: Cover image
```

The value is saved in the frontmatter of the page under the name of the field (`coverImage` in this example). Add the field to a section of the `layout` to show it in the Panel.
