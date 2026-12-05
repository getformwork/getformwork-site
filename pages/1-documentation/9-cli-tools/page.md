---

title: 'CLI tools'
description: 'Run maintenance tasks from the terminal: start the development server, create backups, manage the cache and update Formwork.'
icon: toolbox
prevNext: true
---

Formwork comes with a **command line interface** (CLI) to perform common maintenance tasks without opening the Panel: start the development server, create backups, manage the cache and update Formwork. It is especially useful in scripts, scheduled jobs (e.g. cron) and deployment pipelines.

The CLI requires PHP to be available in your system's `PATH`, with the same [requirements](../getting-started/#requirements) needed to run Formwork.

## Running commands

Commands are run with the `bin/formwork` script from the root folder of your installation:

```shell
php bin/formwork <command> [action] [options]
```

For example, to list the available backups:

```shell
php bin/formwork backup list
```

| Option            | Description                                                          |
| ----------------- | -------------------------------------------------------------------- |
| `-h`, `--help`    | Show the usage of the CLI, or of a command when given after its name |
| `-v`, `--version` | Show the installed Formwork version. It must be the only argument    |

Run `php bin/formwork` with no arguments, or with `--help`, to list the available commands, while `php bin/formwork cache --help` shows the actions and options of the `cache` command. Every command accepts `-h` or `--help`.

| Command               | Description                                         |
| --------------------- | --------------------------------------------------- |
| [`serve`](#serve)     | Start the development server                        |
| [`backup`](#backup)   | Create a backup of the installation or list backups |
| [`cache`](#cache)     | Manage the cache                                    |
| [`updates`](#updates) | Check for new versions and update Formwork          |

> [!NOTE]
> All commands exit with status `0` on success and `1` on error, so they can be safely chained or checked in shell scripts.

## Serve

Starts a development server powered by the [PHP Built-in Web Server](https://www.php.net/manual/en/features.commandline.webserver.php).

```shell
php bin/formwork serve
```

The same command is also available as a shortcut with `php bin/serve` or, if you installed Formwork with Composer, `composer serve`.

| Option            | Description                                                                                                                       | Default     |
| ----------------- | --------------------------------------------------------------------------------------------------------------------------------- | ----------- |
| `--host [<host>]` | Host to bind the server to. **Since 2.4.0**{.badge .badge-yellow} Without a value, the server binds to all the network interfaces | `localhost` |
| `--port <port>`   | Port to bind the server to                                                                                                        | `8000`      |
| `--retry <n>`     | **Since 2.3.0**{.badge .badge-yellow} Number of attempts to bind the server to the next port if the specified one is busy         | `10`        |

For example, to make the server reachable from other devices in your network on port `8080`:

```shell
php bin/formwork serve --host 0.0.0.0 --port 8080
```

The host `0.0.0.0` makes the server listen on all the network interfaces, so you can open the site from your phone or from another computer at the IP address of your machine (for example `http://192.168.1.20:8080`). The server prints the remote addresses of your machine when it starts, so you do not have to look for them (from 2.4.0). Use it only on networks you trust: anyone who can reach your machine can then reach the site.

**Since 2.4.0**{.badge .badge-yellow} You can omit the value of `--host`, which is the same as using `0.0.0.0`:

```shell
php bin/formwork serve --host
```

> [!WARNING]
> The Formwork server is for **development and testing only**. Do not use it in a production environment. See [Getting started](../getting-started/#running-formwork-server) for more details on its output.

**Since 2.1.0**{.badge .badge-yellow}

## Backup

Creates and lists backups of the installation. A backup is a ZIP archive of the whole installation, including content, configuration and users, except the files matched by [`backup.ignore`](../system-options/#backup). Backups are stored in the folder set by [`backup.path`](../system-options/#backup) and old ones are removed according to the `backup.maxFiles` option.

Regular backups are recommended: they are the safety net that lets you go back after a mistake, a failed update or a server problem, and from the CLI you can automate them with a scheduled job.

```shell
php bin/formwork backup <action> [options]
```

| Action | Description                                                                |
| ------ | -------------------------------------------------------------------------- |
| `make` | Create a new backup. It may take a while depending on the size of the site |
| `list` | List the available backups with their date and size                        |

| Option              | Description                                                                                                                                                                                                                                  | Default                    |
| ------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------- |
| `--hostname <name>` | **Since 2.1.3**{.badge .badge-yellow} Hostname that starts the name of the backup file (only for `make`)                                                                                                                                     | The system hostname        |
| `--name <name>`     | **Since 2.4.0**{.badge .badge-yellow} Name of the backup file, replacing [`backup.name`](../system-options/#backup). It can use the placeholders `{{hostname}}`, `{{site}}`, `{{context}}`, `{{version}}` and `{{random}}` (only for `make`) | The value of `backup.name` |

For example:

```shell
php bin/formwork backup make
php bin/formwork backup make --hostname my-site
php bin/formwork backup make --name '{{site}}-{{version}}'
php bin/formwork backup list
```

The name of the backup file is made of the value of [`backup.name`](../system-options/#backup), which by default starts with the hostname, and the date, like `my-site-formwork-backup-<date>.zip`. If you manage several sites, `--hostname` or `--name` help tell their backups apart.

> [!TIP]
> Combine `backup make` with a scheduled job to keep regular backups of your site. For example, this cron entry creates a backup every night at 3:00:
>
> ```shell
> 0 3 * * * cd /path/to/your/site && php bin/formwork backup make
> ```

**Since 2.1.0**{.badge .badge-yellow}

## Cache

Manages the caches used by Formwork. Each action takes the type of cache to act on as the last argument.

```shell
php bin/formwork cache <action> <type>
```

| Action       | Description                                                                    |
| ------------ | ------------------------------------------------------------------------------ |
| `clear`      | Delete the cached files of the given type                                      |
| `invalidate` | Mark the cache as outdated without deleting files (only for `pages` and `all`) |
| `stats`      | Show statistics for the given type of cache                                    |

| Type     | Description                                                                                                              |
| -------- | ------------------------------------------------------------------------------------------------------------------------ |
| `all`    | All the caches below. This is the default. For `invalidate` it only affects the pages cache                              |
| `config` | The compiled [system and site configuration](../system-options/#performance-and-configuration-caching)                   |
| `images` | Processed images                                                                                                         |
| `pages`  | Rendered pages, when [page caching](../system-options/#cache) is enabled                                                 |
| *name*   | **Since 2.4.0**{.badge .badge-yellow} Any other cache defined in [`cache.stores`](../system-options/#cache), by its name |

For example, after deploying changes to your content or templates you can clear the pages cache:

```shell
php bin/formwork cache clear pages
```

To see how many items each cache holds and how much space they use, run `stats`; to clear everything at once, use the `all` type:

```shell
php bin/formwork cache stats
php bin/formwork cache clear all
```

**Since 2.1.0**{.badge .badge-yellow}

## Updates

Checks whether a new version of Formwork is available and installs it. When you update, the command retrieves the latest release, creates a backup (unless you pass `--no-backup`), downloads and installs the new version, removes the temporary files and, if page caching is enabled, clears the cache.

```shell
php bin/formwork updates <action> [options]
```

| Action   | Description                                                                              |
| -------- | ---------------------------------------------------------------------------------------- |
| `check`  | Check for updates and tell if the installed version is up to date                        |
| `update` | Update Formwork to the latest version. If the installation is up to date nothing is done |

| Option             | Description                                                          |
| ------------------ | -------------------------------------------------------------------- |
| `--force`          | Force the retrieval of release information, ignoring any cached data |
| `--no-backup`      | Skip the backup normally created before updating (only for `update`) |
| `--no-prefer-dist` | Do not prefer pre-built assets when updating (only for `update`)     |
| `--no-cleanup`     | Do not remove temporary files after updating (only for `update`)     |

The defaults of these options come from the [`updates.*` system options](../system-options/#updates): a backup is made before updating, pre-built assets are preferred and temporary files are removed after the installation. If page caching is enabled, the cache is cleared after a successful update.

```shell
php bin/formwork updates check
php bin/formwork updates update
```

In a deployment script you can skip the built-in backup if you already make your own:

```shell
php bin/formwork updates check
php bin/formwork updates update --no-backup
```

> [!CAUTION]
> Updating replaces the contents of the `📂 formwork` and `📂 panel` folders. Keep your customizations in the `📂 site` folder and avoid using `--no-backup` on a production site unless you have your own backup.
