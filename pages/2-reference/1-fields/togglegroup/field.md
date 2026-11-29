---
title: Togglegroup
icon: toggle-on
documentation:
    fields:
        togglegroup:
            type: togglegroup
description: "A group of toggle buttons to select a single option, shown side by side instead of in a list."
screenshot: togglegroup.png
---

The **togglegroup** field allows users to select a single option from a group of radio buttons displayed as toggle buttons.  
It supports optional disabling of the entire group.

## Field value

The value of a **togglegroup** field is a `string`{.type-string} representing the selected option key.

## Field options

| Option        | Type                   | Description                                                     | Default         |
| ------------- | ---------------------- | --------------------------------------------------------------- | --------------- |
| `type`        | `string`{.type-string} | Must be set to `togglegroup` to use this field type.            | `'togglegroup'` |
| `label`       | `string`{.type-string} | The label displayed above the field.                            | `''`            |
| `description` | `string`{.type-string} | Optional longer text displayed below the field in smaller size. | `''`            |
| `default`     | `mixed`{.type-keyword} | Default selected option key.                                    | `null`          |
| `options`     | `array`{.type-keyword} | List of available options in the format `key => label`.         | `[]`            |
| `class`       | `string`{.type-string} | Optional CSS class added to the input element.                  | `''`            |
| `visible`     | `bool`{.type-bool}     | If `false`, the field is not rendered in the Panel.             | `true`          |
| `disabled`    | `bool`{.type-bool}     | If `true`, the entire togglegroup will be disabled.             | `false`         |

## Example

```yaml
fields:
  alignment:
    type: togglegroup
    label: Alignment
    options:
      left: Left
      center: Center
      right: Right
    default: center
```

The value is saved in the frontmatter of the page under the name of the field (`alignment` in this example). Add the field to a section of the `layout` to show it in the Panel.
