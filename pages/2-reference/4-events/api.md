---
title: 'Events'
description: 'Find all the events dispatched by Formwork, with their properties, to hook into pages, the Panel, routing and responses from plugins.'
icon: bolt
highlightSince: 2.4.0
toc:
    levels:
        - 1
        - 2
documentation:
    summary: true
    classes:
        exceptionThrownEvent:
            fqcn: Formwork\Cms\Events\ExceptionThrownEvent
            includeInherited: false
        pageAfterDeleteEvent:
            fqcn: Formwork\Pages\Events\PageAfterDeleteEvent
            includeInherited: false
        pageAfterDuplicateEvent:
            fqcn: Formwork\Pages\Events\PageAfterDuplicateEvent
            includeInherited: false
        pageAfterSaveEvent:
            fqcn: Formwork\Pages\Events\PageAfterSaveEvent
            includeInherited: false
        pageBeforeDeleteEvent:
            fqcn: Formwork\Pages\Events\PageBeforeDeleteEvent
            includeInherited: false
        pageBeforeDuplicateEvent:
            fqcn: Formwork\Pages\Events\PageBeforeDuplicateEvent
            includeInherited: false
        pageBeforeSaveEvent:
            fqcn: Formwork\Pages\Events\PageBeforeSaveEvent
            includeInherited: false
        pageLoadedEvent:
            fqcn: Formwork\Pages\Events\PageLoadedEvent
            includeInherited: false
        pageOutputEvent:
            fqcn: Formwork\Pages\Events\PageOutputEvent
            includeInherited: false
        pageRenderEvent:
            fqcn: Formwork\Pages\Events\PageRenderEvent
            includeInherited: false
        panelLoggedInEvent:
            fqcn: Formwork\Panel\Events\PanelLoggedInEvent
            includeInherited: false
        panelLoggedOutEvent:
            fqcn: Formwork\Panel\Events\PanelLoggedOutEvent
            includeInherited: false
        panelNavigationLoadedEvent:
            fqcn: Formwork\Panel\Events\PanelNavigationLoadedEvent
            includeInherited: false
        pluginsInitializedEvent:
            fqcn: Formwork\Plugins\Events\PluginsInitializedEvent
            includeInherited: false
        responseBeforeSendEvent:
            fqcn: Formwork\Cms\Events\ResponseBeforeSendEvent
            includeInherited: false
        routesAfterLoadEvent:
            fqcn: Formwork\Cms\Events\RoutesAfterLoadEvent
            includeInherited: false
        routesBeforeLoadEvent:
            fqcn: Formwork\Cms\Events\RoutesBeforeLoadEvent
            includeInherited: false
---
Events let a plugin hook into what Formwork does: when a page is saved, before it is rendered, when a user logs in to the Panel, before the response is sent, and so on. A plugin listens to an event by defining a public method whose name starts with `on`, as described in [Event listeners](../../documentation/plugins/#event-listeners). Each event below lists the properties and methods it provides to its listeners.
