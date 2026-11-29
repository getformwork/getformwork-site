---
title: Number
icon: input-text
documentation:
    fields:
        number:
            type: number
description: "An integer or decimal value, with optional minimum and maximum limits and a step for the increments."
screenshot: number.png
---

The **number** field allows users to enter a numeric value.  
It supports minimum, maximum, and step constraints for precise input control.

## Field value

The value of a **number** field is a `number`{.type-number} representing the numeric value entered by the user.

## Field options

| Option        | Type                   | Description                                                        | Default    |
| ------------- | ---------------------- | ------------------------------------------------------------------ | ---------- |
| `type`        | `string`{.type-string} | Must be set to `number` to use this field type.                    | `'number'` |
| `label`       | `string`{.type-string} | The label displayed above the field.                               | `''`       |
| `description` | `string`{.type-string} | Optional longer text displayed below the field in smaller size.    | `''`       |
| `default`     | `number`{.type-number} | Default numeric value of the field. It is empty when not set.      | `null`     |
| `placeholder` | `string`{.type-string} | Placeholder text displayed inside the input.                       | `''`       |
| `icon`        | `string`{.type-string} | Optional icon displayed inside the input.                          | `''`       |
| `min`         | `number`{.type-number} | Minimum allowed value.                                             | `null`     |
| `max`         | `number`{.type-number} | Maximum allowed value.                                             | `null`     |
| `step`        | `number`{.type-number} | Increment step for the value. The browser uses `1` when not set.   | `null`     |
| `class`       | `string`{.type-string} | Optional CSS class added to the input element.                     | `''`       |
| `visible`     | `bool`{.type-bool}     | If `false`, the field is not rendered in the Panel.                | `true`     |
| `required`    | `bool`{.type-bool}     | If `true`, the field must have a value before submitting the form. | `false`    |
| `disabled`    | `bool`{.type-bool}     | If `true`, the field will be shown as disabled in the Panel.       | `false`    |

## Example

```yaml
fields:
    price:
        type: number
        label: Price
        min: 0
        max: 1000
        step: 5
```

The value is saved in the frontmatter of the page under the name of the field (`price` in this example). Add the field to a section of the `layout` to show it in the Panel.
