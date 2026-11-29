---
title: Range
icon: input-text
documentation:
    fields:
        range:
            type: range
description: "A slider to choose a numeric value within a defined range, with optional limits and step increments."
screenshot: range.png
---

The **range** field allows users to select a numeric value within a defined range using a slider.  
It supports minimum, maximum, step values, and optional ticks for visual guidance.

## Field value

The value of a **range** field is a `number`{.type-number} representing the selected value on the slider.

## Field options

| Option        | Type                   | Description                                                                                       | Default   |
| ------------- | ---------------------- | ------------------------------------------------------------------------------------------------- | --------- |
| `type`        | `string`{.type-string} | Must be set to `range` to use this field type.                                                    | `'range'` |
| `label`       | `string`{.type-string} | The label displayed above the field.                                                              | `''`      |
| `description` | `string`{.type-string} | Optional longer text displayed below the field in smaller size.                                   | `''`      |
| `default`     | `number`{.type-number} | Default numeric value for the slider. When not set, the slider starts at the middle of the range. | `null`    |
| `min`         | `number`{.type-number} | Minimum allowed value. The browser uses `0` when not set.                                         | `null`    |
| `max`         | `number`{.type-number} | Maximum allowed value. The browser uses `100` when not set.                                       | `null`    |
| `step`        | `number`{.type-number} | Increment step for the value. The browser uses `1` when not set.                                  | `null`    |
| `ticks`       | `bool`{.type-bool}     | If `true`, displays ticks along the range track.                                                  | `false`   |
| `class`       | `string`{.type-string} | Optional CSS class added to the input element.                                                    | `''`      |
| `visible`     | `bool`{.type-bool}     | If `false`, the field is not rendered in the Panel.                                               | `true`    |
| `required`    | `bool`{.type-bool}     | If `true`, the field must have a value before submitting the form.                                | `false`   |
| `disabled`    | `bool`{.type-bool}     | If `true`, the field will be shown as disabled in the Panel.                                      | `false`   |

## Example

```yaml
fields:
  rating:
    type: range
    label: Rating
    min: 1
    max: 5
    step: 1
    ticks: true
    default: 3
```

The value is saved in the frontmatter of the page under the name of the field (`rating` in this example). Add the field to a section of the `layout` to show it in the Panel.
