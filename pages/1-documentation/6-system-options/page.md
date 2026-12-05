---

title: 'System options'
description: 'Explore all the options of `site/config/system.yaml` to customize how Formwork behaves under the hood.'
icon: gear
prevNext: true
---

The system configuration holds the global settings that control how Formwork works: how pages and files are handled, how images are processed, caching, sessions, the Panel, and more. It is written in **YAML**, and you can change it from the Panel (**Options** → **System**, see [System options](../panel/#system-options)) or by editing the configuration file.

Most sites need to change only a few options. The [Configuration options](#configuration-options) section lists all of them with their defaults.

## Configuration files and location

Formwork reads two files and merges them:

* `formwork/config/system.yaml`: the default configuration. Don't edit it, because updates replace it.
* `site/config/system.yaml`: your configuration. Add here only the options you want to change: they override the defaults.

> [!NOTE]
> When you save the options from the Panel, only those that differ from the defaults are written to `site/config/system.yaml`.

## Configuration structure

Formwork configuration uses a **nested structure** to organize options hierarchically, making it easy to read and maintain.

Each top-level section (like `cache`, `panel`, or `pages`) contains multiple sub-options organized hierarchically.

Formwork supports both **nested keys** and **dot notation** for defining options. These notations are functionally equivalent — internally, they are treated the same.

For example, the following two configurations are equivalent:

```yaml
panel:
  enabled: true
  path: "${%ROOT_PATH%}/panel"
```

```yaml
panel.enabled: true
panel.path: "${%ROOT_PATH%}/panel"
```

While dot notation may be convenient for compact overrides or programmatic generation, **nested structure is recommended** for readability and clarity, especially in larger configuration files.

> [!TIP]
> Use dot notation when referencing options in templates, schemes, or code, but prefer nested arrays in YAML for editing and maintenance.

> [!NOTE]
> Values can contain **placeholders** wrapped in `${...}`, which are resolved when the configuration is loaded. See [Placeholder variables](#placeholder-variables).

## Placeholder variables

Formwork uses placeholder variables wrapped in `${...}` to represent paths and other values that can change based on the environment or installation.

These make paths adaptable and environment-independent.

| Placeholder        | Description                                                        |
| ------------------ | ------------------------------------------------------------------ |
| `${%ROOT_PATH%}`   | Root directory of the installation                                 |
| `${%SYSTEM_PATH%}` | Formwork core directory (`📂 formwork`)                            |
| `${system.<key>}`  | Value of another system option, for example `${system.panel.path}` |

> [!NOTE]
> **Since 2.4.0**{.badge .badge-yellow} A placeholder that refers to an option is resolved even when that option contains placeholders itself and regardless of the order in which the options are defined, while a circular reference (two options that refer to each other) is reported as an error. To keep a literal `${...}` in a value, escape it with a backslash, like `\${system.panel.path}`.

## Performance and configuration caching

Formwork compiles the YAML configuration into a single PHP file that is reused on the following requests, so reading it has almost no cost. The cache is rebuilt automatically when you change the options, from the Panel or by hand: you never need to clear it.

## Configuration options

Each section below lists its options with type and default value.

**Since 2.3.0**{.badge .badge-yellow}

### Authentication {.is-new}

Limits the login attempts to the Panel, to protect it from brute-force attacks. Attempts are counted for each visitor IP address and recorded in the `accessAttempts.json` file inside the folder set by `authentication.registryPath`. When a visitor exceeds `authentication.limits.maxAttempts`, further attempts are refused until `authentication.limits.resetTime` seconds have passed since the last one.

| Option                              | Type                   | Description                                            | Default                             |
| ----------------------------------- | ---------------------- | ------------------------------------------------------ | ----------------------------------- |
| `authentication.registryPath`       | `string`{.type-string} | Path to the authentication registry                    | `${%ROOT_PATH%}/site/auth/registry` |
| `authentication.limits.maxAttempts` | `int`{.type-number}    | Maximum number of authentication attempts              | `10`                                |
| `authentication.limits.resetTime`   | `int`{.type-number}    | Time (in seconds) before authentication attempts reset | `300`                               |

### Backup

Controls how site backups are made: where they are stored, how they are named, how many are kept and which files are left out.

| Option                    | Type                   | Description                                                                                                                     | Default                                                                                                      |
| ------------------------- | ---------------------- | ------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------ |
| `backup.path`             | `string`{.type-string} | Path to store backup files                                                                                                      | `${%ROOT_PATH%}/backup`                                                                                      |
| `backup.name`             | `string`{.type-string} | Name of the backup files. It can use the placeholders `{{hostname}}`, `{{site}}`, `{{context}}`, `{{version}}` and `{{random}}` | `'{{hostname}}-formwork-backup'`                                                                             |
| `backup.maxExecutionTime` | `int`{.type-number}    | Maximum allowed execution time for backup (in seconds)                                                                          | `180`                                                                                                        |
| `backup.maxFiles`         | `int`{.type-number}    | Maximum number of backups to retain                                                                                             | `10`                                                                                                         |
| `backup.ignore`           | `array`{.type-keyword} | Wildcard patterns to exclude from backups                                                                                       | [See default config](https://github.com/getformwork/formwork/blob/2.4.0/formwork/config/system.yaml#L12-L26) |

### Cache

Manages the caches of the site, each one defined as a *store* under `cache.stores`. Formwork comes with the `pages` store, which controls whether page caching is enabled and for how long pages are kept. Enabling the page cache is recommended on a production site, because pages are served from the cache instead of being rendered on every request.

| Option                        | Type                   | Description                                                                                                                      | Default                       |
| ----------------------------- | ---------------------- | -------------------------------------------------------------------------------------------------------------------------------- | ----------------------------- |
| `cache.stores.<name>.enabled` | `bool`{.type-bool}     | **Since 2.4.0**{.badge .badge-yellow} Enable or disable the cache                                                                | `false`                       |
| `cache.stores.<name>.handler` | `string`{.type-string} | **Since 2.4.0**{.badge .badge-yellow} Handler of the cache: `files` (stored on disk) or `array` (kept in memory for the request) | `files`                       |
| `cache.stores.<name>.path`    | `string`{.type-string} | **Since 2.4.0**{.badge .badge-yellow} Directory path for cache storage (only for the `files` handler)                            | `${%ROOT_PATH%}/cache/<name>` |
| `cache.stores.<name>.ttl`     | `int`{.type-number}    | **Since 2.4.0**{.badge .badge-yellow} Cache lifetime in seconds                                                                  | `604800`                      |

For example, `cache.stores.pages.enabled` enables the cache of the pages.

> [!NOTE]
> Before 2.4.0 the page cache was set by `cache.enabled`, `cache.path` and `cache.time`. They still work but are **deprecated since 2.4.0** and will be removed in Formwork 3.0: use `cache.stores.pages.enabled`, `cache.stores.pages.path` and `cache.stores.pages.ttl` instead. The same applies to the `cache.time` option of a page, replaced by `cache.ttl`.

### Charset

Specifies the character encoding used throughout the system (typically `utf-8`).

> [!WARNING]
> The `charset` option should always remain set to `utf-8`. Changing the character encoding can cause unexpected behavior, data corruption, or rendering issues across your site. UTF-8 is the standard and fully supported encoding in Formwork for all content, metadata, and file handling.

| Option    | Type                   | Description                                   | Default |
| --------- | ---------------------- | --------------------------------------------- | ------- |
| `charset` | `string`{.type-string} | Character encoding used throughout the system | `utf-8` |

### Date

Controls date and time formatting, time zone settings, and the first day of the week.

| Option                | Type                   | Description                                                                                                | Default                                               |
| --------------------- | ---------------------- | ---------------------------------------------------------------------------------------------------------- | ----------------------------------------------------- |
| `date.dateFormat`     | `string`{.type-string} | Date format string. See the PHP manual for the [syntax](https://www.php.net/manual/en/datetime.format.php) | `Y-m-d`                                               |
| `date.timeFormat`     | `string`{.type-string} | Time format string. See the PHP manual for the [syntax](https://www.php.net/manual/en/datetime.format.php) | `h:i A`                                               |
| `date.datetimeFormat` | `string`{.type-string} | Combined date and time format                                                                              | `${system.date.dateFormat} ${system.date.timeFormat}` |
| `date.timezone`       | `string`{.type-string} | Default timezone. See the PHP manual for the [timezones list](https://www.php.net/manual/en/timezones.php) | `UTC`                                                 |
| `date.weekStarts`     | `int`{.type-number}    | First day of the week (0 = Sunday, 1 = Monday)                                                             | `0`                                                   |

### Debug

Provides debugging options like enabling debug mode, setting a code editor for file links, and adjusting stack trace context.

> [!WARNING]
> The `debug.enabled` option should always be disabled (`false`) on production servers. Enabling debug mode can expose sensitive information and detailed error traces that may compromise your site security.

| Option               | Type                   | Description                                         | Default                               |
| -------------------- | ---------------------- | --------------------------------------------------- | ------------------------------------- |
| `debug.enabled`      | `bool`{.type-bool}     | Enable or disable debug mode                        | `false`                               |
| `debug.editorUri`    | `string`{.type-string} | URI template for linking to the local editor        | `editor://file/{{filename}}:{{line}}` |
| `debug.contextLines` | `int`{.type-number}    | Number of lines to show above and below error lines | `5`                                   |

**Advanced**{.badge .badge-purple}

### Fields

Defines the location of field types and dynamic variables used in page schemes.

| Option                     | Type                   | Description                                                        | Default                                    |
| -------------------------- | ---------------------- | ------------------------------------------------------------------ | ------------------------------------------ |
| `fields.path`              | `string`{.type-string} | Path to field types                                                | `${%SYSTEM_PATH%}/fields`                  |
| `fields.dynamic.vars.file` | `string`{.type-string} | PHP file defining dynamic variables available in field definitions | `${%SYSTEM_PATH%}/fields/dynamic/vars.php` |

### Files

Controls file handling, including allowed extensions, metadata storage, and upload destinations.

> [!CAUTION]
> Be cautious when modifying the `files.allowedExtensions` option. Allowing upload of certain file types — such as executable scripts (`.php`, `.phtml`, `.sh`) — can pose a **serious security risk** if those files are made accessible through the web server. It's recommended to allow only safe, expected file types like documents (`.pdf`, `.txt`) and media files (`.jpg`, `.png`, `.mp4`).

> [!CAUTION]
> Use caution when configuring `files.uploads.baseDestinations`. Allowing uploads to sensitive directories such as `site`, `formwork`, or `panel` can lead to unexpected behavior, including overwriting core files, templates, or user content. Ensure that only safe, intended paths are included and that uploaded files do not affect system integrity.

| Option                           | Type                   | Description                                                                                                                                           | Default                                                                                                      |
| -------------------------------- | ---------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------ |
| `files.allowedExtensions`        | `array`{.type-keyword} | List of allowed file extensions. Empty by default, but the `site/config/system.yaml` of a new installation allows common image, audio and video files | `[]`                                                                                                         |
| `files.metadataExtension`        | `string`{.type-string} | Extension used for metadata files                                                                                                                     | `.meta.yaml`                                                                                                 |
| `files.paths.site`               | `string`{.type-string} | Directory for publicly accessible site files                                                                                                          | `${%ROOT_PATH%}/site/files`                                                                                  |
| `files.uploads.path`             | `string`{.type-string} | Upload destination for files (default path)                                                                                                           | `${%ROOT_PATH%}/site/files`                                                                                  |
| `files.uploads.baseDestinations` | `array`{.type-keyword} | Directories allowed for file uploads                                                                                                                  | [See default config](https://github.com/getformwork/formwork/blob/2.4.0/formwork/config/system.yaml#L62-L66) |

### Images

Sets default parameters for image processing, such as compression, quality, metadata preservation, and cache location.

| Option                        | Type                   | Description                                                      | Default                        |
| ----------------------------- | ---------------------- | ---------------------------------------------------------------- | ------------------------------ |
| `images.jpegQuality`          | `int`{.type-number}    | JPEG image quality (0–100)                                       | `85`                           |
| `images.jpegProgressive`      | `bool`{.type-bool}     | Whether to generate progressive JPEGs                            | `true`                         |
| `images.pngCompression`       | `int`{.type-number}    | PNG compression level (0–9)                                      | `6`                            |
| `images.webpQuality`          | `int`{.type-number}    | WebP image quality (0–100)                                       | `85`                           |
| `images.avifQuality`          | `int`{.type-number}    | **Since 2.3.0**{.badge .badge-yellow} AVIF image quality (0–100) | `70`                           |
| `images.gifColors`            | `int`{.type-number}    | Max number of colors in GIF images                               | `256`                          |
| `images.processPath`          | `string`{.type-string} | Path to store processed images                                   | `${%ROOT_PATH%}/assets/images` |
| `images.preserveColorProfile` | `bool`{.type-bool}     | Keep embedded color profiles in images                           | `true`                         |
| `images.preserveExifData`     | `bool`{.type-bool}     | Preserve EXIF metadata when processing images                    | `true`                         |
| `images.clearCacheByDefault`  | `bool`{.type-bool}     | Whether to clear cached images by default from the Panel         | `false`                        |

**Since 2.3.0**{.badge .badge-yellow}

### Logs {.is-new}

Configures the application logs. Log entries are sent to one or more **handlers**, each with its own type, minimum level and, for files, path. Formwork defines a `default` handler that writes to `📂 logs/formwork.log`, and a `deprecations` handler that writes to `📂 logs/deprecations.log`; you can add other handlers next to them under `logs.handlers`.

**Since 2.4.0**{.badge .badge-yellow} Log entries belong to a **channel**: the application writes to the `default` channel, while the Panel, the cache and the deprecation notices use the `panel`, `cache` and `deprecations` channels. A handler only receives the entries of the channels listed in its `channels` option, or of all channels if the list is empty, so you can share a handler between channels or keep some entries in a file of their own. The [Logs](../panel/#logs) page of the Panel reads one channel at a time.

| Option                                | Type                   | Description                                                                                                   | Default                                            |
| ------------------------------------- | ---------------------- | ------------------------------------------------------------------------------------------------------------- | -------------------------------------------------- |
| `logs.handlers.default.type`          | `string`{.type-string} | Handler type for the default logger (`file` and `stderr` are currently supported)                             | `file`                                             |
| `logs.handlers.default.path`          | `string`{.type-string} | Path to the log file (only used for `file` handler type)                                                      | `${%ROOT_PATH%}/logs/formwork.log`                 |
| `logs.handlers.default.formatter`     | `string`{.type-string} | Format of the log entries (`json` or `text`)                                                                  | `json` for the `file` handler, `text` for `stderr` |
| `logs.handlers.default.level`         | `string`{.type-string} | Minimum log level to record (`debug`, `info`, `notice`, `warning`, `error`, `critical`, `alert`, `emergency`) | `info`                                             |
| `logs.handlers.default.channels`      | `array`{.type-keyword} | **Since 2.4.0**{.badge .badge-yellow} Channels recorded by the handler (all channels if empty)                | `default`, `panel`, `cache`                        |
| `logs.handlers.deprecations.type`     | `string`{.type-string} | **Since 2.4.0**{.badge .badge-yellow} Handler type for the deprecation notices                                | `file`                                             |
| `logs.handlers.deprecations.path`     | `string`{.type-string} | **Since 2.4.0**{.badge .badge-yellow} Path to the file with the deprecation notices                           | `${%ROOT_PATH%}/logs/deprecations.log`             |
| `logs.handlers.deprecations.level`    | `string`{.type-string} | **Since 2.4.0**{.badge .badge-yellow} Minimum level of the deprecation notices to record                      | `info`                                             |
| `logs.handlers.deprecations.channels` | `array`{.type-keyword} | **Since 2.4.0**{.badge .badge-yellow} Channels recorded by the handler                                        | `deprecations`                                     |

### Metadata

Manages global metadata settings like whether to include a Formwork generator meta tag in page headers.

| Option                  | Type               | Description                                         | Default |
| ----------------------- | ------------------ | --------------------------------------------------- | ------- |
| `metadata.setGenerator` | `bool`{.type-bool} | Include Formwork generator meta tag in page headers | `true`  |

### Pages

Configures core page system behavior, such as the storage path, homepage and error page routes, and content file options.

| Option                               | Type                   | Description                                                                                                               | Default                     |
| ------------------------------------ | ---------------------- | ------------------------------------------------------------------------------------------------------------------------- | --------------------------- |
| `pages.path`                         | `string`{.type-string} | Path to the pages directory                                                                                               | `${%ROOT_PATH%}/site/pages` |
| `pages.index`                        | `string`{.type-string} | Route of the site homepage                                                                                                | `/index/`                   |
| `pages.error`                        | `string`{.type-string} | Route of the site error page                                                                                              | `/error/`                   |
| `pages.content.extension`            | `string`{.type-string} | File extension used for page content files                                                                                | `.md`                       |
| `pages.content.allowHtml`            | `bool`{.type-bool}     | Allow HTML inside content files                                                                                           | `false`                     |
| `pages.content.addHeadingIds`        | `bool`{.type-bool}     | Automatically add IDs to headings in content files                                                                        | `false`                     |
| `pages.content.commonmarkExtensions` | `array`{.type-keyword} | List of [CommonMark extensions](https://commonmark.thephpleague.com/2.x/extensions/overview/) to enable and their options | `[]`                        |

### Panel

Defines how the administration Panel behaves: the route, the language and color scheme, the size of user pictures and the location of its files.

| Option                    | Type                   | Description                                                                                                                                 | Default                                      |
| ------------------------- | ---------------------- | ------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------- |
| `panel.enabled`           | `bool`{.type-bool}     | Enable or disable the administration Panel                                                                                                  | `true`                                       |
| `panel.root`              | `string`{.type-string} | URL segment for accessing the Panel                                                                                                         | `panel`                                      |
| `panel.path`              | `string`{.type-string} | Filesystem path to the Panel                                                                                                                | `${%ROOT_PATH%}/panel`                       |
| `panel.translation`       | `string`{.type-string} | Default language for the Panel interface                                                                                                    | `en`                                         |
| `panel.loginAttempts`     | `int`{.type-number}    | **Deprecated since 2.3.0**{.badge .badge-red} Maximum allowed failed login attempts. Use `authentication.limits.maxAttempts` instead.       | `10`                                         |
| `panel.loginResetTime`    | `int`{.type-number}    | **Deprecated since 2.3.0**{.badge .badge-red} Time (in seconds) before login attempts reset. Use `authentication.limits.resetTime` instead. | `300`                                        |
| `panel.logoutRedirect`    | `string`{.type-string} | Redirect route after logout                                                                                                                 | `login`                                      |
| `panel.sessionTimeout`    | `int`{.type-number}    | **Deprecated since 2.3.0**{.badge .badge-red} Session timeout in minutes. Use `session.duration` instead.                                   | `120`                                        |
| `panel.userImageSize`     | `int`{.type-number}    | Dimension (in px) of uploaded user avatars                                                                                                  | `512`                                        |
| `panel.colorScheme`       | `string`{.type-string} | Default color scheme of the Panel (light/dark/auto)                                                                                         | `auto`                                       |
| `panel.paths.assets`      | `string`{.type-string} | Path to Panel assets                                                                                                                        | `${system.panel.path}/assets`                |
| `panel.paths.logs`        | `string`{.type-string} | Path to Panel log files                                                                                                                     | `${system.panel.path}/logs`                  |
| `panel.paths.modals`      | `string`{.type-string} | Path to reusable modal components                                                                                                           | `${system.panel.path}/modals`                |
| `panel.config.app`        | `string`{.type-string} | Path to main Panel app configuration                                                                                                        | `${system.panel.path}/config/app.php`        |
| `panel.config.navigation` | `string`{.type-string} | Path to Panel navigation config                                                                                                             | `${system.panel.path}/config/navigation.php` |

**Since 2.3.0**{.badge .badge-yellow}

### Plugins {.is-new}

Enables or disables plugins and sets the folder where they are stored.

| Option            | Type                   | Description                | Default                       |
| ----------------- | ---------------------- | -------------------------- | ----------------------------- |
| `plugins.enabled` | `bool`{.type-bool}     | Enable or disable plugins  | `true`                        |
| `plugins.path`    | `string`{.type-string} | Path to plugin directories | `${%ROOT_PATH%}/site/plugins` |

### Users

Specifies where user accounts, profile images, and role definitions are stored.

| Option                 | Type                   | Description                    | Default                              |
| ---------------------- | ---------------------- | ------------------------------ | ------------------------------------ |
| `users.paths.accounts` | `string`{.type-string} | Path to user account files     | `${%ROOT_PATH%}/site/users/accounts` |
| `users.paths.images`   | `string`{.type-string} | Path to user avatar images     | `${%ROOT_PATH%}/site/users/images`   |
| `users.paths.roles`    | `string`{.type-string} | Path to user roles definitions | `${%ROOT_PATH%}/site/users/roles`    |

**Advanced**{.badge .badge-purple}

### Routes

Configures the routing system by pointing to route definition files for the Panel and core system.

| Option                | Type                   | Description                      | Default                                         |
| --------------------- | ---------------------- | -------------------------------- | ----------------------------------------------- |
| `routes.files.panel`  | `string`{.type-string} | Path to Panel route definitions  | `${system.panel.path}/config/routes/routes.php` |
| `routes.files.system` | `string`{.type-string} | Path to system route definitions | `${%SYSTEM_PATH%}/config/routes/routes.php`     |

**Advanced**{.badge .badge-purple}

### Schemes

Manages the paths to Panel, system, and site-level YAML schemes that define editable structures (like pages and users).

| Option                 | Type                   | Description                   | Default                        |
| ---------------------- | ---------------------- | ----------------------------- | ------------------------------ |
| `schemes.paths.panel`  | `string`{.type-string} | Path to Panel schemes         | `${system.panel.path}/schemes` |
| `schemes.paths.system` | `string`{.type-string} | Path to system schemes        | `${%SYSTEM_PATH%}/schemes`     |
| `schemes.paths.site`   | `string`{.type-string} | Path to site-specific schemes | `${%ROOT_PATH%}/site/schemes`  |

**Since 2.3.0**{.badge .badge-yellow}

### Session {.is-new}

Controls the sessions that keep users logged in to the Panel: where the session files are stored and for how long a session lasts. The session files contain sensitive data, so the folder must not be committed to version control.

| Option             | Type                   | Description                 | Default                        |
| ------------------ | ---------------------- | --------------------------- | ------------------------------ |
| `session.path`     | `string`{.type-string} | Path to store session files | `${%ROOT_PATH%}/site/sessions` |
| `session.duration` | `int`{.type-number}    | Session duration in seconds | `7200`                         |

### Templates

Defines where page templates are stored and their file extension.

| Option                | Type                   | Description                  | Default                         |
| --------------------- | ---------------------- | ---------------------------- | ------------------------------- |
| `templates.path`      | `string`{.type-string} | Path to page template files  | `${%ROOT_PATH%}/site/templates` |
| `templates.extension` | `string`{.type-string} | File extension for templates | `.php`                          |

### Translations

Controls localization by defining fallback language and paths to translation files.

| Option                      | Type                   | Description                 | Default                             |
| --------------------------- | ---------------------- | --------------------------- | ----------------------------------- |
| `translations.fallback`     | `string`{.type-string} | Fallback language code      | `en`                                |
| `translations.paths.panel`  | `string`{.type-string} | Path to Panel translations  | `${system.panel.path}/translations` |
| `translations.paths.system` | `string`{.type-string} | Path to system translations | `${%SYSTEM_PATH%}/translations`     |
| `translations.paths.site`   | `string`{.type-string} | Path to site translations   | `${%ROOT_PATH%}/site/translations`  |

### Updates

Handles update checks, downloaded update storage, automatic backup, and cleanup during the update process.

| Option                        | Type                   | Description                                                                                              | Default                                                                                                        |
| ----------------------------- | ---------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- |
| `updates.time`                | `int`{.type-number}    | Time in seconds between update checks                                                                    | `900`                                                                                                          |
| `updates.force`               | `bool`{.type-bool}     | Always check for updates regardless of cache                                                             | `false`                                                                                                        |
| `updates.tempFile`            | `string`{.type-string} | Temporary file used for downloaded updates                                                               | `${%ROOT_PATH%}/.formwork-update.zip`                                                                          |
| `updates.lockTimeout`         | `int`{.type-number}    | **Since 2.4.0**{.badge .badge-yellow} Time in seconds during which a running update blocks other updates | `300`                                                                                                          |
| `updates.preferDistAssets`    | `bool`{.type-bool}     | Prefer using pre-built assets when updating                                                              | `true`                                                                                                         |
| `updates.backupBefore`        | `bool`{.type-bool}     | Create backup before updating                                                                            | `true`                                                                                                         |
| `updates.cleanupAfterInstall` | `bool`{.type-bool}     | Remove temporary files after update                                                                      | `true`                                                                                                         |
| `updates.registryFile`        | `string`{.type-string} | Path to updates registry (log file used to keep track of last updates and cache metadata)                | `${%ROOT_PATH%}/cache/updates.json`                                                                            |
| `updates.ignore`              | `array`{.type-keyword} | Wildcard patterns to exclude from updates                                                                | [See default config](https://github.com/getformwork/formwork/blob/2.4.0/formwork/config/system.yaml#L167-L171) |

### Uploads

Specifies behavior of file uploads, such as whether to automatically process images.

| Option                  | Type               | Description                               | Default |
| ----------------------- | ------------------ | ----------------------------------------- | ------- |
| `uploads.processImages` | `bool`{.type-bool} | Automatically process images after upload | `true`  |

**Advanced**{.badge .badge-purple}

### Views

Defines view file locations and paths to methods used to render views in both the Panel and the system.

| Option                 | Type                   | Description                            | Default                                         |
| ---------------------- | ---------------------- | -------------------------------------- | ----------------------------------------------- |
| `views.paths.panel`    | `string`{.type-string} | Path to Panel view templates           | `${system.panel.path}/views`                    |
| `views.paths.system`   | `string`{.type-string} | Path to core system views              | `${%SYSTEM_PATH%}/views`                        |
| `views.methods.panel`  | `string`{.type-string} | Path to Panel view method definitions  | `${system.panel.path}/config/views/methods.php` |
| `views.methods.system` | `string`{.type-string} | Path to system view method definitions | `${%SYSTEM_PATH%}/config/views/methods.php`     |
