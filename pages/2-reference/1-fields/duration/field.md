---
title: Duration
icon: hourglass
documentation:
    fields:
        duration:
            type: duration
description: "A duration entered as days, hours, minutes and seconds, and stored as a number in the unit you choose."
screenshot: duration.png
---

The **duration** field allows users to enter a numeric duration, optionally constrained by minimum, maximum, and step values.  
It can display the duration in different units such as seconds, minutes, or hours.

## Field value

The value of a **duration** field is a `number`{.type-number} representing the duration in the specified unit (default is seconds).

## Field options

| Option        | Type                   | Description                                                                                              | Default                                   |
| ------------- | ---------------------- | -------------------------------------------------------------------------------------------------------- | ----------------------------------------- |
| `type`        | `string`{.type-string} | Must be set to `duration` to use this field type.                                                        | `'duration'`                              |
| `label`       | `string`{.type-string} | The label displayed above the field.                                                                     | `''`                                      |
| `description` | `string`{.type-string} | Optional longer text displayed below the field in smaller size.                                          | `''`                                      |
| `default`     | `number`{.type-number} | Default numeric value of the duration.                                                                   | `0`                                       |
| `icon`        | `string`{.type-string} | Name of the icon displayed inside the input.                                                             | `'hourglass'`                             |
| `min`         | `number`{.type-number} | Minimum allowed value for the field.                                                                     | `null`                                    |
| `max`         | `number`{.type-number} | Maximum allowed value for the field.                                                                     | `null`                                    |
| `step`        | `number`{.type-number} | Increment step for the value.                                                                            | `1`                                       |
| `unit`        | `string`{.type-string} | Unit of the field value: one of `seconds`, `minutes`, `hours`, `days`, `weeks`, `months`, `years`.       | `'seconds'`                               |
| `intervals`   | `array`{.type-keyword} | Intervals shown in the input (any of `years`, `months`, `weeks`, `days`, `hours`, `minutes`, `seconds`). | `['days', 'hours', 'minutes', 'seconds']` |
| `class`       | `string`{.type-string} | Optional CSS class added to the input element.                                                           | `''`                                      |
| `visible`     | `bool`{.type-bool}     | If `false`, the field is not rendered in the Panel.                                                      | `true`                                    |
| `required`    | `bool`{.type-bool}     | If `true`, the field must have a value before submitting the form.                                       | `false`                                   |
| `disabled`    | `bool`{.type-bool}     | If `true`, the field will be shown as disabled in the Panel.                                             | `false`                                   |

## Example

```yaml
fields:
    duration:
        type: duration
        label: Duration
        unit: minutes
        intervals: [hours, minutes]
```

The value is saved in the frontmatter of the page under the name of the field (`duration` in this example). Add the field to a section of the `layout` to show it in the Panel.
