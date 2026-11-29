---
title: File
icon: file
documentation:
    fields:
        file:
            type: file
description: "A reference to a single file, chosen from the files of the page or of a given collection, with a preview."
screenshot: file.png
---

The **file** field allows users to select a file from a predefined list of options.  
Each option can include an icon or thumbnail to provide a visual preview.

## Field value

The value of a **file** field is a `string`{.type-string} representing the selected file key from the list of options.

## Field options

| Option        | Type                                           | Description                                                                                                                                             | Default               |
| ------------- | ---------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------- |
| `type`        | `string`{.type-string}                         | Must be set to `file` to use this field type.                                                                                                           | `'file'`              |
| `label`       | `string`{.type-string}                         | The label displayed above the field.                                                                                                                    | `''`                  |
| `description` | `string`{.type-string}                         | Optional longer text displayed below the field in smaller size.                                                                                         | `''`                  |
| `default`     | `string`{.type-string}                         | Default selected file key.                                                                                                                              | `''`                  |
| `icon`        | `string`{.type-string}                         | Icon displayed inside the select input.                                                                                                                 | `'file'`              |
| `options`     | `FileCollection`{.type-name}                   | The files that can be selected, as a `FileCollection`. If not set, the files of the page being edited are used.                                         | The files of the page |
| `fileType`    | `string`{.type-string}\|`array`{.type-keyword} | Limits the available files to the given type or types (`text`, `image`, `audio`, `video`, `pdf`, `archive`, `document`, `presentation`, `spreadsheet`). | `null`                |
| `class`       | `string`{.type-string}                         | Optional CSS class added to the input element.                                                                                                          | `''`                  |
| `visible`     | `bool`{.type-bool}                             | If `false`, the field is not rendered in the Panel.                                                                                                     | `true`                |
| `required`    | `bool`{.type-bool}                             | If `true`, the field must have a value before submitting the form.                                                                                      | `false`               |
| `disabled`    | `bool`{.type-bool}                             | If `true`, the field will be shown as disabled in the Panel.                                                                                            | `false`               |

## Example

```yaml
fields:
    attachment:
        type: file
        label: Attachment
        fileType: pdf
```

The value is saved in the frontmatter of the page under the name of the field (`attachment` in this example). Add the field to a section of the `layout` to show it in the Panel.
