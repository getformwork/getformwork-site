---
title: Upload
icon: cloud-upload
documentation:
    fields:
        upload:
            type: upload
description: "A file uploader to add new files, that can also show the files already uploaded to the page."
screenshot: upload.png
---

The **upload** field allows users to upload one or multiple files directly through the Panel.  
It supports drag-and-drop, multiple file selection, automatic upload, and optional file type restrictions.

## Field value

The value of an **upload** field is a [`Formwork\Http\Files\UploadedFile`{.type-name}](../../api/uploadedfile/) instance, or an `array`{.type-keyword} of them when `multiple` is `true`. It is `null`{.type-null} when no file has been uploaded.

## Field options

| Option        | Type                                           | Description                                                                                                                                                                                    | Default                                                     |
| ------------- | ---------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------- |
| `type`        | `string`{.type-string}                         | Must be set to `upload` to use this field type.                                                                                                                                                | `'upload'`                                                  |
| `label`       | `string`{.type-string}                         | The label displayed above the field.                                                                                                                                                           | `''`                                                        |
| `description` | `string`{.type-string}                         | Optional longer text displayed below the field in smaller size.                                                                                                                                | `''`                                                        |
| `accept`      | `string`{.type-string}\|`array`{.type-keyword} | Comma-separated list of allowed file extensions (or an array of extensions).                                                                                                                   | Configured with the option `system.files.allowedExtensions` |
| `multiple`    | `bool`{.type-bool}                             | If `true`, allows multiple file uploads.                                                                                                                                                       | `false`                                                     |
| `autoUpload`  | `bool`{.type-bool}                             | If `true`, files are automatically uploaded after selection.                                                                                                                                   | `false`                                                     |
| `destination` | `string`{.type-string}                         | Path of the directory where files are uploaded. It must be one of the directories allowed by `system.files.uploads.baseDestinations`. If not set, the default destination of the form is used. | `null`                                                      |
| `filename`    | `string`{.type-string}                         | Name given to the uploaded file (only when `multiple` is `false`).                                                                                                                             | `null`                                                      |
| `overwrite`   | `bool`{.type-bool}                             | If `true`, an existing file with the same name is overwritten.                                                                                                                                 | `false`                                                     |
| `collection`  | `FileCollection`{.type-name}                   | Collection of the files already associated with the field (e.g. the files of the page), used with `listFiles`.                                                                                 | `new FileCollection()`                                      |
| `listFiles`   | `bool`{.type-bool}                             | If `true`, the files of `collection` are listed above the upload area.                                                                                                                         | `false`                                                     |
| `class`       | `string`{.type-string}                         | Optional CSS class added to the input element.                                                                                                                                                 | `''`                                                        |
| `visible`     | `bool`{.type-bool}                             | If `false`, the field is not rendered in the Panel.                                                                                                                                            | `true`                                                      |
| `required`    | `bool`{.type-bool}                             | If `true`, at least one file must be uploaded before submitting the form.                                                                                                                      | `false`                                                     |
| `disabled`    | `bool`{.type-bool}                             | If `true`, the field will be shown as disabled in the Panel.                                                                                                                                   | `false`                                                     |

## Example

```yaml
fields:
    files:
        type: upload
        label: Files
        autoUpload: true
        multiple: true
        listFiles: true
        collection@: page.files
```

The uploaded files are not stored in the frontmatter: they are saved in the folder of the page. Add the field to a section of the `layout` to show it in the Panel.
