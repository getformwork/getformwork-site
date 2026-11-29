---
title: 'Formwork API'
description: 'Explore the classes of the Formwork API to work with the app, pages, files, users, routing, schemes and the rest of the system.'
icon: page-listing
toc:
    levels:
        - 1
        - 2
documentation:
    summary: true
    classes:
        app:
            fqcn: Formwork\Cms\App
            includeInherited: true
        arrayCache:
            fqcn: Formwork\Cache\ArrayCache
            includeInherited: true
        asset:
            fqcn: Formwork\Assets\Asset
            includeInherited: true
        assetCollection:
            fqcn: Formwork\Assets\AssetCollection
            includeInherited: false
        assets:
            fqcn: Formwork\Assets\Assets
            includeInherited: true
        authenticator:
            fqcn: Formwork\Authentication\Authenticator
            includeInherited: true
        backupper:
            fqcn: Formwork\Backup\Backupper
            includeInherited: true
        cacheManager:
            fqcn: Formwork\Cache\CacheManager
            includeInherited: true
        collection:
            fqcn: Formwork\Data\Collection
            includeInherited: true
        colorProfile:
            fqcn: Formwork\Images\ColorProfile\ColorProfile
            includeInherited: true
        config:
            fqcn: Formwork\Config\Config
            includeInherited: true
        container:
            fqcn: Formwork\Services\Container
            includeInherited: true
        csrfToken:
            fqcn: Formwork\Security\CsrfToken
            includeInherited: true
        exif:
            fqcn: Formwork\Images\Exif\ExifData
            includeInherited: true
        eventDispatcher:
            fqcn: Formwork\Events\EventDispatcher
            includeInherited: true
        field:
            fqcn: Formwork\Fields\Field
            includeInherited: false
        fieldCollection:
            fqcn: Formwork\Fields\FieldCollection
            includeInherited: false
        file:
            fqcn: Formwork\Files\File
            includeInherited: true
        fileCollection:
            fqcn: Formwork\Files\FileCollection
            includeInherited: false
        fileResponse:
            fqcn: Formwork\Http\FileResponse
            includeInherited: true
        filesCache:
            fqcn: Formwork\Cache\FilesCache
            includeInherited: true
        filesData:
            fqcn: Formwork\Http\FilesData
            includeInherited: true
        form:
            fqcn: Formwork\Forms\Form
            includeInherited: true
        header:
            fqcn: Formwork\Http\Utils\Header
            includeInherited: true
        headersData:
            fqcn: Formwork\Http\HeadersData
            includeInherited: true
        image:
            fqcn: Formwork\Images\Image
            includeInherited: true
        json:
            fqcn: Formwork\Parsers\Json
            includeInherited: true
        language:
            fqcn: Formwork\Languages\Language
            includeInherited: true
        languageCollection:
            fqcn: Formwork\Languages\LanguageCollection
            includeInherited: false
        languages:
            fqcn: Formwork\Languages\Languages
            includeInherited: true
        layout:
            fqcn: Formwork\Fields\Layout\Layout
            includeInherited: true
        logger:
            fqcn: Formwork\Log\Logger
            includeInherited: true
        loggerManager:
            fqcn: Formwork\Log\LoggerManager
            includeInherited: true
        markdown:
            fqcn: Formwork\Parsers\Markdown
            includeInherited: true
        metadata:
            fqcn: Formwork\Metadata\Metadata
            includeInherited: true
        metadataCollection:
            fqcn: Formwork\Metadata\MetadataCollection
            includeInherited: false
        page:
            fqcn: Formwork\Pages\Page
            includeInherited: true
        pageCollection:
            fqcn: Formwork\Pages\PageCollection
            includeInherited: false
        pagination:
            fqcn: Formwork\Pages\Pagination
            includeInherited: true
        panel:
            fqcn: Formwork\Panel\Panel
            includeInherited: true
        plugin:
            fqcn: Formwork\Plugins\Plugin
            includeInherited: true
        pluginManifest:
            fqcn: Formwork\Plugins\PluginManifest
            includeInherited: false
        plugins:
            fqcn: Formwork\Plugins\Plugins
            includeInherited: false
        redirectResponse:
            fqcn: Formwork\Http\RedirectResponse
            includeInherited: true
        request:
            fqcn: Formwork\Http\Request
            includeInherited: true
        requestData:
            fqcn: Formwork\Http\RequestData
            includeInherited: true
        response:
            fqcn: Formwork\Http\Response
            includeInherited: true
        jsonResponse:
            fqcn: Formwork\Http\JsonResponse
            includeInherited: true
        permissions:
            fqcn: Formwork\Users\Permissions
            includeInherited: true
        responseHeaders:
            fqcn: Formwork\Http\ResponseHeaders
            includeInherited: true
        role:
            fqcn: Formwork\Users\Role
            includeInherited: true
        roleCollection:
            fqcn: Formwork\Users\RoleCollection
            includeInherited: false
        route:
            fqcn: Formwork\Router\Route
            includeInherited: true
        routeParams:
            fqcn: Formwork\Router\RouteParams
            includeInherited: true
        router:
            fqcn: Formwork\Router\Router
            includeInherited: true
        scheme:
            fqcn: Formwork\Schemes\Scheme
            includeInherited: true
        schemeOptions:
            fqcn: Formwork\Schemes\SchemeOptions
            includeInherited: true
        schemes:
            fqcn: Formwork\Schemes\Schemes
            includeInherited: true
        serverData:
            fqcn: Formwork\Http\ServerData
            includeInherited: true
        session:
            fqcn: Formwork\Http\Session\Session
            includeInherited: true
        site:
            fqcn: Formwork\Cms\Site
            includeInherited: true
        statistics:
            fqcn: Formwork\Statistics\Statistics
            includeInherited: true
        template:
            fqcn: Formwork\Templates\Template
            includeInherited: true
        templates:
            fqcn: Formwork\Templates\Templates
            includeInherited: true
        translation:
            fqcn: Formwork\Translations\Translation
            includeInherited: true
        translations:
            fqcn: Formwork\Translations\Translations
            includeInherited: true
        updater:
            fqcn: Formwork\Updater\Updater
            includeInherited: true
        uploadedFile:
            fqcn: Formwork\Http\Files\UploadedFile
            includeInherited: true
        uriGenerator:
            fqcn: Formwork\Cms\UriGenerator
            includeInherited: true
        user:
            fqcn: Formwork\Users\User
            includeInherited: false
        userCollection:
            fqcn: Formwork\Users\UserCollection
            includeInherited: false
        users:
            fqcn: Formwork\Users\Users
            includeInherited: true
        view:
            fqcn: Formwork\View\View
            includeInherited: true
        yaml:
            fqcn: Formwork\Parsers\Yaml
            includeInherited: true
---
This is the reference of the classes you work with when you write templates, controllers and plugins. Each class lists its public methods with their parameters and return types, including the inherited ones. Classes like `Page`, `Site` and `PageCollection` are the ones you use in [templates](../../documentation/templates/); `App`, `Router`, `Container` and `Plugin` are the ones you use in [plugins](../../documentation/plugins/).
