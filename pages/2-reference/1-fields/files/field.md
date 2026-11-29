---
title: Files
icon: files
documentation:
    fields:
        files:
            type: files
description: "A reference to multiple files, chosen from the files of the page or of a given collection."
screenshot: files.png
---

The **files** field allows users to select multiple files from a predefined list of options.  
Selected files are displayed as tags, and the order can be optionally rearranged.

## Field value

The value of a **files** field is a `array`{.type-keyword} containing the selected file keys from the available options.

## Field options

| Option        | Type                                           | Description                                                                                                                                             | Default               |
| ------------- | ---------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------- |
| `type`        | `string`{.type-string}                         | Must be set to `files` to use this field type.                                                                                                          | `'files'`             |
| `label`       | `string`{.type-string}                         | The label displayed above the field.                                                                                                                    | `''`                  |
| `description` | `string`{.type-string}                         | Optional longer text displayed below the field in smaller size.                                                                                         | `''`                  |
| `default`     | `array`{.type-keyword}                         | Default selected file keys.                                                                                                                             | `[]`                  |
| `icon`        | `string`{.type-string}                         | Icon displayed inside the input.                                                                                                                        | `'files'`             |
| `placeholder` | `string`{.type-string}                         | Placeholder text displayed when no files are selected.                                                                                                  | `''`                  |
| `options`     | `FileCollection`{.type-name}                   | The files that can be selected, as a `FileCollection`. If not set, the files of the page being edited are used.                                         | The files of the page |
| `fileType`    | `string`{.type-string}\|`array`{.type-keyword} | Limits the available files to the given type or types (`text`, `image`, `audio`, `video`, `pdf`, `archive`, `document`, `presentation`, `spreadsheet`). | `null`                |
| `limit`       | `number`{.type-number}                         | Maximum number of files that can be selected. There is no limit when not set.                                                                           | `null`                |
| `pattern`     | `string`{.type-string}                         | Regular expression pattern that selected file names must match. Files not matching it are discarded.                                                    | `''`                  |
| `orderable`   | `bool`{.type-bool}                             | If `true`, users can reorder selected files.                                                                                                            | `true`                |
| `class`       | `string`{.type-string}                         | Optional CSS class added to the input element.                                                                                                          | `''`                  |
| `visible`     | `bool`{.type-bool}                             | If `false`, the field is not rendered in the Panel.                                                                                                     | `true`                |
| `required`    | `bool`{.type-bool}                             | If `true`, at least one file must be selected before submitting the form.                                                                               | `false`               |
| `disabled`    | `bool`{.type-bool}                             | If `true`, the field will be shown as disabled in the Panel.                                                                                            | `false`               |

## Example

```yaml
fields:
    downloads:
        type: files
        label: Downloads
        fileType: [pdf, document]
        limit: 5
```

The value is saved in the frontmatter of the page under the name of the field (`downloads` in this example). Add the field to a section of the `layout` to show it in the Panel.
