---
title: 'Template methods'
description: 'Look up the helper methods available in your templates, from escaping and text handling to dates, Markdown and redirects.'
icon: page-listing
documentation:
    functions:
        -
            alias: this
            resource: /formwork/config/views/methods.php
---
Template methods are helpers available in every template as `$this->method()`. Most of them are shortcuts to the [utilities](../utils/), like `escape()` for `Str::escape()`, while others give access to the application, for example `assets()`. This page lists them with their parameters and return values. For a guided introduction, see [Template methods](../../documentation/templates/#template-methods) in the Templates guide.
