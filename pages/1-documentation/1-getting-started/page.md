---

title: 'Getting started'
description: 'Follow the steps to install Formwork, set up your project, and understand the basics to get your site up and running quickly.'
icon: sparks
prevNext: true
---

Formwork is a flat-file CMS: your pages are plain Markdown files, your configuration is YAML, and there is no database to install, migrate or back up. Everything lives in a folder you can copy, version with Git and deploy anywhere PHP runs.

Even without a database, Formwork comes with a complete administration **Panel** where you and your editors can write pages, upload files, manage users and change settings. With **schemes** you can describe the fields of your content in YAML and let the Panel build the editing forms for you.

This guide takes you from zero to a running site:

1. check the [requirements](#requirements) of your environment;
2. [install](#installing) Formwork;
3. [run it](#running-formwork-server) locally, or [configure a web server](#using-a-web-server) for production;
4. get to know the [folder structure](#folder-structure-overview);
5. [create your account](#accessing-the-panel) and log in to the Panel.

It should take only a few minutes. When you are done, the [Panel guide](../panel/) shows how to use it, and [Pages and content](../pages-and-content/) explains how content is organized.

## Requirements

Formwork runs on any server with PHP and no database. Your environment must provide:

- PHP **8.3** or higher
- the PHP extensions `dom`, `exif`, `fileinfo`, `filter`, `gd`, `libxml`, `mbstring`, `openssl`, `session`, `tokenizer`, `zip` and `zlib`

Most hosting providers and PHP distributions enable these by default.

> [!TIP]
> Run `php -v` to check the PHP version and `php -m` to list the loaded extensions.

## Installing

There are two ways to install Formwork. Downloading a **prebuilt release** is the quickest and needs nothing but PHP. Installing with **[Composer](https://getcomposer.org/)** fits better if you manage your projects with it, but requires an extra step to build the Panel assets.

**Recommended**{.badge .badge-green}

### Downloading a prebuilt GitHub release

1. Open the [latest release on GitHub](https://github.com/getformwork/formwork/releases/latest).
2. Download the `formwork-2.x.x.zip` archive.
3. Extract it into your project folder or into the webroot of your server (e.g. `htdocs/` or `www/`).

That's it: Formwork is ready to run.

**Advanced**{.badge .badge-purple}

### Creating a Composer project

Run the following command to create a new project:

```shell
composer create-project getformwork/formwork
```

This creates a `📂 formwork` directory with a full installation. To use a different directory name, add it at the end of the command:

```shell
composer create-project getformwork/formwork my-formwork-site
```

Then [build the Panel assets](#building-panel-assets), since they are not included in the Composer package.

#### Building Panel assets

> [!NOTE]
> This step is only necessary if you installed Formwork via Composer. If you downloaded the prebuilt release, the assets are already built.

- Install [Node.js](https://nodejs.org/) and [pnpm](https://pnpm.io/)
- Navigate to the `📂 panel` directory:

  ```shell
  cd panel
  ```

- Install dependencies:

  ```shell
  pnpm install
  ```

- Build the assets:

  ```shell
  pnpm build
  ```

This produces the assets that the Panel loads.

## Running Formwork server

If you have PHP installed locally, you don't need a web server to try Formwork: the `serve` command starts a development server based on the [PHP built-in web server](https://www.php.net/manual/en/features.commandline.webserver.php).

> [!WARNING]
> The server is meant for **development and testing only**. Don't use it in production.

Make sure PHP is available in your system's `PATH`, then run from the Formwork folder:

```shell
php bin/serve
```

The `serve` command starts the server at `http://127.0.0.1:8000`. If the port is not available, it automatically tries the next ones.

It will output something like:

<pre class="language-shell"><span style="color: cyan; font-weight: bold;">Formwork 2.4.0</span> <span style="color: silver;">Server ready in 29 ms</span>

PHP runtime 8.3.22

➜ Listening on <span style="color: cyan;">http://127.0.0.1:<span style="font-weight: bold;">8000</span>/</span>

<span style="color: silver;">Press Ctrl+C to stop</span></pre>

After navigating to `http://127.0.0.1:8000` in your browser, you should see the default Formwork welcome page.

The terminal will show logs of requests made to the server, including the **HTTP method**, **status code**, requested **path**, and approximated **response time**.

For example:

<pre class="language-shell"><span style="color: silver;">2025-07-06 00:28:03</span> <span style="color: deepskyblue;">200</span> <span style="font-weight: bold;">GET</span> / <span style="color: silver;">~108 ms</span>
<span style="color: silver;">2025-07-06 00:28:03</span> <span style="color: limegreen;">304</span> <span style="font-weight: bold;">GET</span> /site/templates/assets/css/style.css <span style="color: silver;">~20 ms</span>
<span style="color: silver;">2025-07-06 00:28:03</span> <span style="color: deepskyblue;">200</span> <span style="font-weight: bold;">GET</span> /site/templates/assets/js/script.js <span style="color: silver;">~7 ms</span>
<span style="color: silver;">2025-07-06 00:28:03</span> <span style="color: limegreen;">304</span> <span style="font-weight: bold;">GET</span> /index/panel.png <span style="color: silver;">~18 ms</span>
<span style="color: silver;">2025-07-06 00:28:13</span> <span style="color: deepskyblue;">200</span> <span style="font-weight: bold;">GET</span> /blog/ <span style="color: silver;">~36 ms</span>
<span style="color: silver;">2025-07-06 00:29:46</span> <span style="color: gold;">404</span> <span style="font-weight: bold;">GET</span> /random-page/ <span style="color: silver;">~29 ms</span>
<span style="color: silver;">2025-07-06 00:37:40</span> <span style="color: limegreen;">302</span> <span style="font-weight: bold;">GET</span> /panel/ <span style="color: silver;">~30 ms</span>
<span style="color: silver;">2025-07-06 00:37:40</span> <span style="color: deepskyblue;">200</span> <span style="font-weight: bold;">GET</span> /panel/login/ <span style="color: silver;">~30 ms</span>
<span style="color: silver;">2025-07-06 00:37:41</span> <span style="color: limegreen;">302</span> <span style="font-weight: bold;">POST</span> /panel/login/ <span style="color: silver;">~637 ms</span>
<span style="color: silver;">2025-07-06 00:37:41</span> <span style="color: deepskyblue;">200</span> <span style="font-weight: bold;">GET</span> /panel/dashboard/ <span style="color: silver;">~42 ms</span>
</pre>

To stop the server, press <kbd>Ctrl</kbd> + <kbd>C</kbd> in the terminal where it is running.

> [!TIP]
> If you prefer you can use Composer to run the `serve` command:
>
> ```shell
> composer serve
> ```

The `serve` command accepts these options:

| Option          | Description                                                                         | Default     |
| --------------- | ----------------------------------------------------------------------------------- | ----------- |
| `--host <host>` | Host to bind the server to                                                          | `127.0.0.1` |
| `--port <port>` | Port to bind the server to                                                          | `8000`      |
| `--retry <n>`   | Number of attempts to bind the server to the next port if the specified one is busy | `10`        |

## Command line interface

Besides the development server, Formwork provides a command line interface (`bin/formwork`) to create backups, manage the cache and check for updates. See [CLI tools](../cli-tools/) for all commands and options.

## Using a web server

Formwork needs only a small web server configuration. Whatever server you use, it must:

- **rewrite** all requests for non-existing files to `index.php`;
- **block direct access** to the `📂 backup`, `📂 bin`, `📂 cache`, `📂 formwork`, `📂 logs`, `📂 panel`, `📂 site` and `📂 vendor` folders;
- **block direct access** to files with `.md`, `.yml`, `.yaml`, `.json` and `.neon` extensions, to `LICENSE` and `composer.lock`, and to hidden files (except `.well-known`).

The `📂 assets` folder, instead, is meant to be served directly by the web server.

> [!NOTE]
> With [Apache](https://httpd.apache.org/) you don't need to do anything: Formwork ships with a preconfigured `.htaccess` file that uses `mod_rewrite` to do all of the above.

## Folder structure overview

A Formwork installation is made of a few folders. Only `📂 site` is yours: everything else belongs to Formwork itself.

| Folder        | Description                                                                                                                                                                 |
| ------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `📂 assets`   | **Since 2.3.2**{.badge .badge-yellow} Contains cached assets that should be served directly by the web server to speed up page load times and avoid unnecessary processing. |
| `📂 backup`   | Stores backups of the site content and configuration                                                                                                                        |
| `📂 bin`      | Contains CLI tools, including the development server (`serve`).                                                                                                             |
| `📂 cache`    | Stores cached data (pages, config, images, etc.)                                                                                                                            |
| `📂 formwork` | Core Formwork application files. Should not be modified directly.                                                                                                           |
| `📂 logs`     | **Since 2.3.0**{.badge .badge-yellow} Application logs.                                                                                                                     |
| `📂 panel`    | Panel resources. Should not be modified directly.                                                                                                                           |
| `📂 site`     | Main directory for all site-specific content and configuration.                                                                                                             |
| `📂 vendor`   | Composer-managed dependencies. Do not edit manually.                                                                                                                        |

> [!NOTE]
> The `📂 formwork` and `📂 panel` folders contain the core application and are replaced when you update, so keep every customization inside `📂 site`.

### Site folder structure

The `site` folder is where you will spend most of your time while building your Formwork site. It contains all the content, configuration, templates, and user data for your site:

| Folder                          | Description                                                                                                                          |
| ------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------ |
| `📂 site/auth`                  | **Since 2.3.0**{.badge .badge-yellow} Authentication-related logs. It must not be committed to version control for security reasons. |
| `📂 site/config`                | System and site configuration files (`system.yaml`, `site.yaml`).                                                                    |
| `📂 site/config/plugins`        | **Since 2.3.0**{.badge .badge-yellow} Configuration files of plugins (e.g. `hello-world.yaml`).                                      |
| `📂 site/files`                 | Uploaded global files (e.g. media not tied to a specific page or template).                                                          |
| `📂 site/pages`                 | Page folders with content (`.md`), metadata, and files.                                                                              |
| `📂 site/plugins`               | **Since 2.3.0**{.badge .badge-yellow} Custom plugins to extend Formwork functionality.                                               |
| `📂 site/schemes`               | Schemes that define structure for pages, users, files, and config.                                                                   |
| `📂 site/schemes/config`        | Schemes for the config fields shown in the Panel.                                                                                    |
| `📂 site/schemes/files`         | Schemes for file metadata (e.g. title, description).                                                                                 |
| `📂 site/schemes/pages`         | Schemes for individual page types.                                                                                                   |
| `📂 site/schemes/users`         | Schemes for user accounts and roles.                                                                                                 |
| `📂 site/sessions`              | **Since 2.3.0**{.badge .badge-yellow} Session-related data. It must not be committed to version control for security reasons.        |
| `📂 site/statistics`            | Stores site visits statistics.                                                                                                       |
| `📂 site/templates`             | PHP templates used to render pages on the frontend.                                                                                  |
| `📂 site/templates/assets`      | Template-specific CSS, JS, or media assets.                                                                                          |
| `📂 site/templates/controllers` | PHP controllers to add logic for specific templates.                                                                                 |
| `📂 site/templates/layouts`     | Layouts to structure HTML across templates.                                                                                          |
| `📂 site/templates/partials`    | Reusable template fragments (partials) for headers, footers, etc.                                                                    |
| `📂 site/translations`          | Custom translation files to extend the available language strings.                                                                   |
| `📂 site/users`                 | User-related data and configuration.                                                                                                 |
| `📂 site/users/accounts`        | YAML files for user accounts.                                                                                                        |
| `📂 site/users/images`          | Profile images for users.                                                                                                            |
| `📂 site/users/roles`           | Role definitions for access control in the Panel.                                                                                    |

## Accessing the Panel

Open the `panel/` route of your site (for example `http://127.0.0.1:8000/panel/`). The first time, Formwork asks you to create a user: this becomes the first administrator account.

<img src="panel-registration.png" alt="Panel registration screen" class="screenshot" width="320">

After the registration you are taken to the Panel dashboard, from where you can manage content, users and settings:

<img src="panel-dashboard.png" alt="Panel dashboard" class="screenshot">

Formwork is now installed and ready: from here you can start creating pages, uploading files and shaping your site, all from the Panel.

> [!WARNING]
> For security reasons, **registration is only available from the local environment** (`localhost` or `127.0.0.1`). If your site is on a remote server, register locally and copy the `📂 site/users/accounts/` folder to the server.

## Updating Formwork

New versions of Formwork are released regularly. You can update from the Panel, in **Tools** → **Updates** (see [Updates](../panel/#updates)), or from the command line with `php bin/formwork updates update` (see [CLI tools](../cli-tools/#updates)). By default a backup is created before installing.

An update replaces the `📂 formwork` and `📂 panel` folders, so keep your changes in `📂 site`.
