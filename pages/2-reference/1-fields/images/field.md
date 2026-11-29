---
title: Images
icon: images
documentation:
    fields:
        images:
            type: images
description: "Multiple images chosen from the available ones, shown with previews that you can add or remove."
screenshot: images.png
---

The **images** field allows users to select multiple images from a predefined list of options.  
Selected images are displayed as tags, and their order can be optionally rearranged.

## Field value

The value of an **images** field is a `array`{.type-keyword} containing the selected image keys from the available options.

## Field options

| Option        | Type                         | Description                                                                                                       | Default                |
| ------------- | ---------------------------- | ----------------------------------------------------------------------------------------------------------------- | ---------------------- |
| `type`        | `string`{.type-string}       | Must be set to `images` to use this field type.                                                                   | `'images'`             |
| `label`       | `string`{.type-string}       | The label displayed above the field.                                                                              | `''`                   |
| `description` | `string`{.type-string}       | Optional longer text displayed below the field in smaller size.                                                   | `''`                   |
| `default`     | `array`{.type-keyword}       | Default selected image keys.                                                                                      | `[]`                   |
| `icon`        | `string`{.type-string}       | Icon displayed inside the input.                                                                                  | `'images'`             |
| `placeholder` | `string`{.type-string}       | Placeholder text displayed when no images are selected.                                                           | `''`                   |
| `options`     | `FileCollection`{.type-name} | The images that can be selected, as a `FileCollection`. If not set, the images of the page being edited are used. | The images of the page |
| `limit`       | `number`{.type-number}       | Maximum number of images that can be selected. There is no limit when not set.                                    | `null`                 |
| `pattern`     | `string`{.type-string}       | Regular expression pattern that selected file names must match. Files not matching it are discarded.              | `''`                   |
| `orderable`   | `bool`{.type-bool}           | If `true`, users can reorder selected images.                                                                     | `true`                 |
| `class`       | `string`{.type-string}       | Optional CSS class added to the input element.                                                                    | `''`                   |
| `visible`     | `bool`{.type-bool}           | If `false`, the field is not rendered in the Panel.                                                               | `true`                 |
| `required`    | `bool`{.type-bool}           | If `true`, at least one image must be selected before submitting the form.                                        | `false`                |
| `disabled`    | `bool`{.type-bool}           | If `true`, the field will be shown as disabled in the Panel.                                                      | `false`                |

## Example

```yaml
fields:
    gallery:
        type: images
        label: Gallery
        limit: 12
```

The value is saved in the frontmatter of the page under the name of the field (`gallery` in this example). Add the field to a section of the `layout` to show it in the Panel.
