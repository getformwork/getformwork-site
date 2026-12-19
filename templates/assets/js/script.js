const reducedMotion = matchMedia("(prefers-reduced-motion: reduce)");

/** Toggles an element animating its height **/
const toggleHeight = (element, duration) => {
    const direction = element.clientHeight === 0 ? 1 : -1;

    // Measure the real height as if the element had `display: block` and `height: auto`
    const { height: styleHeight, display: styleDisplay } = element.style;
    element.style.height = "";
    element.style.display = "block";
    const height = element.clientHeight;
    element.style.height = styleHeight;
    element.style.display = styleDisplay;

    let steps = Math.floor(duration / 10);
    const delta = (height / steps) * direction;

    if (direction > 0) {
        element.style.height = 0;
    } else {
        Object.assign(element.style, {
            display: "block",
            flex: "1 0 100%",
            height: `${height}px`,
        });
    }

    const interval = setInterval(() => {
        if (steps-- >= 0) {
            element.style.height = `${parseInt(element.style.height, 10) + delta}px`;
        } else {
            Object.assign(element.style, {
                flex: "",
                display: "",
                height: "",
            });
            clearInterval(interval);
        }
    }, 10);
};

/** Scrolls a list so that its current link is in the middle **/
const centerCurrent = (list, current) => {
    list.scrollTop =
        current.offsetTop -
        list.offsetTop -
        list.clientHeight / 2 +
        current.offsetHeight / 2;
};

/** Clears the field when Escape is pressed **/
const clearOnEscape = (input, onClear) => {
    input.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && input.value !== "") {
            input.value = "";
            onClear();
        }
    });
};

/** Wraps case-insensitive matches of the query in the given element with a highlight **/
const highlightMatches = (root, query) => {
    for (const match of root.querySelectorAll(".filter-match")) {
        match.replaceWith(match.textContent);
    }
    root.normalize();
    if (query === "") {
        return;
    }
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
    const nodes = [];
    while (walker.nextNode()) {
        nodes.push(walker.currentNode);
    }
    for (const node of nodes) {
        const text = node.textContent;
        const parts = text.toLowerCase().split(query);
        if (parts.length === 1) {
            continue;
        }
        const fragment = document.createDocumentFragment();
        let position = 0;
        parts.forEach((part, index) => {
            if (index > 0) {
                const span = document.createElement("span");
                span.className = "filter-match";
                span.textContent = text.slice(
                    position,
                    position + query.length,
                );
                fragment.append(span);
                position += query.length;
            }
            fragment.append(text.slice(position, position + part.length));
            position += part.length;
        });
        node.replaceWith(fragment);
    }
};

/** Adds a filter field above long lists in the sidebar **/
const addSidebarFilter = (list, items, label) => {
    const input = document.createElement("input");
    input.type = "search";
    input.className = "sidebar-filter";
    input.placeholder = label;
    input.setAttribute("aria-label", label);
    const empty = document.createElement("p");
    empty.className = "sidebar-empty";
    empty.setAttribute("role", "status");
    empty.hidden = true;
    empty.textContent = "No matches";
    if (list.tagName === "OL") {
        // Keep the original numbers while items are hidden by the filter
        items.forEach((item, index) => {
            item.value = index + 1;
        });
    }
    const field = document.createElement("div");
    field.className = "sidebar-search";
    field.append(input);
    list.before(field);
    list.after(empty);
    input.addEventListener("input", () => {
        const query = input.value.trim().toLowerCase();
        let visible = 0;
        for (const item of items) {
            const match = item.textContent.toLowerCase().includes(query);
            item.hidden = !match;
            highlightMatches(item, match ? query : "");
            visible += match;
        }
        empty.hidden = visible > 0;
    });
    clearOnEscape(input, () => input.dispatchEvent(new Event("input")));
};

addEventListener("load", () => {
    /** Toggleable menus handler **/
    for (const toggle of document.querySelectorAll(".menu-toggle.button")) {
        toggle.addEventListener("click", () => {
            const element = document.getElementById(
                toggle.getAttribute("data-toggle"),
            );
            toggleHeight(element, 250);
            toggle.setAttribute(
                "aria-expanded",
                element.classList.toggle("menu-expanded"),
            );
        });
    }

    /** Shows the details of an icon when it is activated: a large preview on the pixel grid and at actual sizes, its name and buttons to copy its name or its SVG **/
    const icons = document.querySelectorAll(".icon-item");
    let closeIconDetails = () => {};
    if (icons.length) {
        const status = document.createElement("div");
        status.className = "visually-hidden";
        status.setAttribute("role", "status");
        document.body.append(status);

        const copyText = async (text) => {
            if (navigator.clipboard?.writeText) {
                try {
                    return await navigator.clipboard.writeText(text);
                } catch {
                    // The permission may be denied: try the fallback below
                }
            }
            // Fallback for browsers or contexts without the Clipboard API (e.g. plain HTTP)
            const field = document.createElement("textarea");
            field.value = text;
            field.setAttribute("readonly", "");
            field.style.cssText = "position:fixed;top:0;opacity:0";
            document.body.append(field);
            field.select();
            const copied = document.execCommand("copy");
            field.remove();
            if (!copied) {
                throw new Error("Copy failed");
            }
        };

        const details = document.createElement("section");
        details.className = "icon-details";
        details.id = "icon-details";
        details.setAttribute("aria-labelledby", "icon-details-title");
        details.innerHTML = `
            <div class="icon-details-preview" aria-hidden="true"></div>
            <div class="icon-details-info">
                <h3 class="icon-details-title" id="icon-details-title" tabindex="-1"></h3>
                <div class="icon-details-sizes" aria-hidden="true">
                    <figure class="icon-details-size" style="--size: 16px"><div></div><figcaption>16 px</figcaption></figure>
                    <figure class="icon-details-size" style="--size: 24px"><div></div><figcaption>24 px</figcaption></figure>
                    <figure class="icon-details-size" style="--size: 32px"><div></div><figcaption>32 px</figcaption></figure>
                </div>
                <div class="icon-details-actions">
                    <button type="button" class="button icon-details-copy" data-copy="name" data-label="Copy name">Copy name</button>
                    <button type="button" class="button icon-details-copy" data-copy="svg" data-label="Copy SVG">Copy SVG</button>
                </div>
            </div>
            <button type="button" class="icon-details-close" aria-label="Close"></button>`;
        const preview = details.querySelector(".icon-details-preview");
        const sizes = details.querySelectorAll(".icon-details-size > div");
        const title = details.querySelector(".icon-details-title");
        const copyNameButton = details.querySelector('[data-copy="name"]');
        const copySvgButton = details.querySelector('[data-copy="svg"]');
        const closeButton = details.querySelector(".icon-details-close");

        let current = null;
        let feedbackTimer = null;

        const resetCopyButtons = () => {
            clearTimeout(feedbackTimer);
            for (const button of [copyNameButton, copySvgButton]) {
                button.textContent = button.dataset.label;
            }
        };

        // Put the details right after the last visible icon in the row of the current one
        const placeDetails = () => {
            if (!current) {
                return;
            }
            let last = current;
            for (
                let next = current.nextElementSibling;
                next;
                next = next.nextElementSibling
            ) {
                if (next === details || next.style.display === "none") {
                    continue;
                }
                if (next.offsetTop !== current.offsetTop) {
                    break;
                }
                last = next;
            }
            if (last.nextElementSibling !== details) {
                last.after(details);
            }
        };

        const open = (icon) => {
            current?.classList.remove("is-selected");
            current?.setAttribute("aria-expanded", "false");
            current = icon;
            icon.classList.add("is-selected");
            icon.setAttribute("aria-expanded", "true");

            const iconName = icon.querySelector(".icon-name").textContent;
            const svg = icon.querySelector("svg");
            for (const target of [preview, ...sizes]) {
                target.replaceChildren(svg.cloneNode(true));
            }
            title.textContent = iconName;
            copyNameButton.setAttribute("aria-label", `Copy “${iconName}”`);
            copySvgButton.setAttribute(
                "aria-label",
                `Copy the SVG of “${iconName}”`,
            );
            resetCopyButtons();

            // Detach first, so that the row is measured without the details in it
            details.remove();
            placeDetails();
            details.classList.remove("is-entering");
            void details.offsetWidth;
            details.classList.add("is-entering");

            const { top, bottom } = details.getBoundingClientRect();
            if (top < 0 || bottom > window.innerHeight) {
                details.scrollIntoView({
                    behavior: reducedMotion.matches ? "auto" : "smooth",
                    block: "nearest",
                });
            }
        };

        const close = ({ restoreFocus = false } = {}) => {
            if (!current) {
                return;
            }
            const icon = current;
            icon.classList.remove("is-selected");
            icon.setAttribute("aria-expanded", "false");
            current = null;
            resetCopyButtons();
            details.remove();
            if (restoreFocus) {
                icon.focus();
            }
        };
        closeIconDetails = close;

        for (const icon of icons) {
            icon.setAttribute("aria-expanded", "false");
            icon.setAttribute("aria-controls", details.id);
            icon.addEventListener("keydown", (event) => {
                if (event.key === "Enter" || event.key === " ") {
                    event.preventDefault();
                    if (!event.repeat) {
                        icon.click();
                    }
                } else if (event.key === "Escape" && current === icon) {
                    close();
                }
            });
            icon.addEventListener("click", () => {
                if (current === icon) {
                    close();
                } else {
                    open(icon);
                }
            });
        }

        const copyWith = (button, getText, copiedMessage) => {
            button.addEventListener("click", () => {
                copyText(getText()).then(
                    () => {
                        resetCopyButtons();
                        button.textContent = "Copied!";
                        status.textContent = copiedMessage();
                        feedbackTimer = setTimeout(() => {
                            resetCopyButtons();
                            status.textContent = "";
                        }, 1500);
                    },
                    () => {
                        resetCopyButtons();
                        button.textContent = "Could not copy";
                        status.textContent = "Could not copy";
                        feedbackTimer = setTimeout(resetCopyButtons, 1500);
                    },
                );
            });
        };

        copyWith(
            copyNameButton,
            () => current.querySelector(".icon-name").textContent,
            () => `“${title.textContent}” copied to clipboard`,
        );
        copyWith(
            copySvgButton,
            // Inline SVGs need no namespace, but a copied one may be saved as a file of its own
            () =>
                current
                    .querySelector("svg")
                    .outerHTML.replace(
                        /^<svg(?![^>]*\sxmlns=)/,
                        '<svg xmlns="http://www.w3.org/2000/svg"',
                    ),
            () => `SVG of “${title.textContent}” copied to clipboard`,
        );

        closeButton.addEventListener("click", () =>
            close({ restoreFocus: true }),
        );

        details.addEventListener("keydown", (event) => {
            if (event.key === "Escape") {
                close({ restoreFocus: true });
            }
        });

        // The number of icons per row changes with the width of the page
        let resizeFrame = null;
        window.addEventListener("resize", () => {
            cancelAnimationFrame(resizeFrame);
            resizeFrame = requestAnimationFrame(() => {
                if (current) {
                    details.remove();
                    placeDetails();
                }
            });
        });
    }

    const iconFilter = document.getElementById("icon-filter");
    if (iconFilter) {
        // Say what the field does and how many icons it searches, and report the result of each search
        iconFilter.placeholder = `Filter ${icons.length} icons by name…`;
        const result = document.createElement("p");
        result.className = "sidebar-empty";
        result.setAttribute("role", "status");
        result.hidden = true;
        iconFilter.closest(".icon-filter").after(result);

        const applyFilter = () => {
            // The selected icon may be filtered out, and the rows change anyway
            closeIconDetails();
            const value = iconFilter.value.trim();
            const query = value.toLowerCase();
            let shown = 0;
            for (const icon of icons) {
                const nameElement = icon.querySelector(".icon-name");
                const match = nameElement.textContent
                    .toLowerCase()
                    .includes(query);
                icon.style.display = match ? "" : "none";
                shown += match;
                highlightMatches(nameElement, match ? query : "");
            }
            result.hidden = query === "";
            result.textContent =
                shown === 0
                    ? `No icon matches “${value}”.`
                    : `${shown} of ${icons.length} icons match “${value}”.`;
        };

        // Debounce to avoid excessive work on fast input
        let debounceTimer = null;
        iconFilter.addEventListener(
            "input",
            () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(applyFilter, 120);
            },
            { passive: true },
        );

        clearOnEscape(iconFilter, applyFilter);
    }

    /** Silent demo videos: play only while visible, and never autoplay for visitors who prefer reduced motion **/
    const videos = document.querySelectorAll("video[autoplay]");
    if (reducedMotion.matches) {
        for (const video of videos) {
            video.removeAttribute("autoplay");
            video.pause();
            video.controls = true;
        }
    } else if (videos.length) {
        const observer = new IntersectionObserver(
            (entries) => {
                for (const { target, isIntersecting } of entries) {
                    if (isIntersecting) {
                        target.play().catch(() => {});
                    } else {
                        target.pause();
                    }
                }
            },
            { threshold: 0.35 },
        );
        for (const video of videos) {
            observer.observe(video);
        }
    }

    /** Shows the back to top control on long pages **/
    const backToTop = document.querySelector(".back-to-top");
    if (backToTop) {
        const toggleBackToTop = () => {
            backToTop.hidden = scrollY < innerHeight * 1.5;
        };
        addEventListener("scroll", toggleBackToTop, { passive: true });
        toggleBackToTop();
        backToTop.addEventListener("click", (event) => {
            event.preventDefault();
            scrollTo({
                top: 0,
                behavior: reducedMotion.matches ? "auto" : "smooth",
            });
            document.getElementById("content")?.focus({ preventScroll: true });
        });
    }

    /** Shows the current page when the inline section list is opened **/
    const sectionInline = document.querySelector(".section-inline");
    sectionInline?.addEventListener("toggle", () => {
        const list = sectionInline.querySelector("ul");
        const current = list.querySelector("a.is-current");
        if (sectionInline.open && current) {
            centerCurrent(list, current);
        }
    });

    const longSectionList = document.querySelector(".section-nav.is-long ul");
    if (longSectionList) {
        const parentTitle = longSectionList
            .closest(".section-nav")
            .querySelector(".section-nav-header")
            .textContent.trim();
        addSidebarFilter(
            longSectionList,
            longSectionList.querySelectorAll(":scope > li"),
            `Filter ${parentTitle}…`,
        );
        const currentLink = longSectionList.querySelector("a.is-current");
        if (currentLink) {
            centerCurrent(longSectionList, currentLink);
        }
    }

    const sidebarList = document.querySelector(".sidebar .toc > ol");
    const sidebarItems = sidebarList?.querySelectorAll(":scope > li");
    if (sidebarItems?.length > 15) {
        addSidebarFilter(sidebarList, sidebarItems, "Filter this page…");
    }

    /** Highlights the table of contents entry of the section being read **/
    const sidebarToc = document.querySelector(".sidebar .toc");
    if (sidebarToc) {
        const entries = [];
        for (const link of sidebarToc.querySelectorAll(".toc-link")) {
            const target = document.getElementById(
                decodeURIComponent(link.hash.slice(1)),
            );
            if (target) {
                entries.push({ link, target });
            }
        }
        const sidebar = sidebarToc.closest(".sidebar");
        const offset =
            parseFloat(getComputedStyle(document.documentElement).fontSize) * 4;
        /** A badge placed before a heading belongs to its section, so the section starts there **/
        const sectionStart = (heading) => {
            const previous = heading.previousElementSibling;
            if (
                previous?.matches("p") &&
                previous.querySelector(":scope > .badge:only-child")
            ) {
                return previous;
            }
            const first = heading.parentElement?.firstElementChild;
            return first?.classList.contains("badge") ? first : heading;
        };
        let current = null;
        let queued = false;
        const update = () => {
            queued = false;
            const root = document.documentElement;
            const scrollable = root.scrollHeight > innerHeight + 2;
            const atTop = !scrollable || scrollY <= 1;
            const atBottom =
                scrollable && innerHeight + scrollY >= root.scrollHeight - 2;
            let active = null;
            if (atBottom) {
                active = entries.at(-1)?.link ?? null;
            } else if (!atTop) {
                for (const entry of entries) {
                    const start = sectionStart(entry.target);
                    const marginTop =
                        parseFloat(getComputedStyle(start).marginTop) || 0;
                    if (
                        start.getBoundingClientRect().top - marginTop >
                        offset + 1
                    ) {
                        break;
                    }
                    active = entry.link;
                }
            }
            if (active !== current) {
                current?.classList.remove("is-current");
                current?.removeAttribute("aria-current");
                current = active;
                if (current) {
                    current.classList.add("is-current");
                    current.setAttribute("aria-current", "location");
                    const link = current.getBoundingClientRect();
                    const box = sidebar.getBoundingClientRect();
                    // A link with no height is hidden by the sidebar filter
                    if (link.height > 0) {
                        if (link.top < box.top) {
                            sidebar.scrollTop -= box.top - link.top + 16;
                        } else if (link.bottom > box.bottom) {
                            sidebar.scrollTop += link.bottom - box.bottom + 16;
                        }
                    }
                }
            }
            if (atTop && sidebar.scrollTop !== 0) {
                sidebar.scrollTop = 0;
            }
        };
        const queueUpdate = () => {
            if (!queued) {
                queued = true;
                requestAnimationFrame(update);
            }
        };
        addEventListener("scroll", queueUpdate, { passive: true });
        addEventListener("resize", queueUpdate, { passive: true });
        update();
    }

    /** Labels table cells with their column header, used by the stacked layout on small screens **/
    for (const table of document.querySelectorAll(".table-wrapper table")) {
        const headers = Array.from(table.querySelectorAll("thead th"), (th) =>
            th.textContent.trim(),
        );
        for (const row of table.querySelectorAll("tbody tr")) {
            Array.from(row.children).forEach((cell, index) => {
                if (headers[index]) {
                    cell.setAttribute("data-label", headers[index]);
                }
            });
        }
    }

    /** Shows one view at a time on the home page, changing it automatically until the user takes over **/
    for (const tabs of document.querySelectorAll(
        "[data-panel-tabs], [data-step-tabs]",
    )) {
        const tabList = Array.from(tabs.querySelectorAll('[role="tab"]'));
        const panels = tabs.querySelectorAll('[role="tabpanel"]');
        const screen = tabs.querySelector(".panel-screen, .step-cards");
        const controls = tabs.querySelector(".panel-controls");
        const delay = Number(tabs.dataset.delay) || 10000;
        let current = 0;
        let timer = null;
        let stopped = reducedMotion.matches; // The user chose a section or paused the slideshow
        let hovered = false;
        let focused = false;
        let forced = false; // The user pressed Play: keep going while the pointer or the focus is inside
        let visible = false;
        const select = (index, focus = false) => {
            current = index;
            tabList.forEach((tab, i) => {
                tab.setAttribute("aria-selected", String(i === index));
                tab.tabIndex = i === index ? 0 : -1;
            });
            for (const panel of panels) {
                panel.hidden =
                    panel.id !== tabList[index].getAttribute("aria-controls");
            }
            if (focus) {
                tabList[index].focus();
            }
        };
        const toggle = document.createElement("button");
        toggle.type = "button";
        toggle.className = "panel-toggle";
        const update = () => {
            clearTimeout(timer);
            const active =
                !stopped &&
                (forced || (!hovered && !focused)) &&
                visible &&
                !document.hidden &&
                !reducedMotion.matches;
            tabs.classList.toggle("is-playing", active);
            screen.setAttribute("aria-live", active ? "off" : "polite");
            toggle.dataset.state = stopped ? "paused" : "playing";
            toggle.textContent = stopped ? "Play" : "Pause";
            toggle.setAttribute(
                "aria-label",
                `${toggle.textContent} the slideshow of the Panel`,
            );
            if (active) {
                timer = setTimeout(() => {
                    select((current + 1) % tabList.length);
                    update();
                }, delay);
            }
        };
        const choose = (index, focus = false) => {
            select(index, focus);
            stopped = true;
            update();
        };
        tabs.classList.add("is-enabled");
        tabs.style.setProperty("--panel-delay", `${delay}ms`);
        select(0);
        if (controls && !reducedMotion.matches) {
            toggle.addEventListener("click", () => {
                stopped = !stopped;
                forced = !stopped;
                update();
            });
            controls.append(toggle);
        }
        tabs.addEventListener("click", (event) => {
            const tab = event.target.closest('[role="tab"]');
            if (tab) {
                choose(tabList.indexOf(tab));
            }
        });
        tabs.addEventListener("keydown", (event) => {
            const index = tabList.indexOf(document.activeElement);
            const next = {
                ArrowDown: index + 1,
                ArrowRight: index + 1,
                ArrowUp: index - 1,
                ArrowLeft: index - 1,
                Home: 0,
                End: tabList.length - 1,
            }[event.key];
            if (index !== -1 && next !== undefined) {
                event.preventDefault();
                choose((next + tabList.length) % tabList.length, true);
            }
        });
        tabs.addEventListener("mouseenter", () => {
            hovered = true;
            update();
        });
        tabs.addEventListener("mouseleave", () => {
            hovered = false;
            forced = forced && focused;
            update();
        });
        tabs.addEventListener("focusin", () => {
            focused = true;
            update();
        });
        tabs.addEventListener("focusout", (event) => {
            focused = tabs.contains(event.relatedTarget);
            forced = forced && hovered;
            update();
        });
        document.addEventListener("visibilitychange", update);
        reducedMotion.addEventListener("change", update);
        new IntersectionObserver(
            ([entry]) => {
                visible = entry.isIntersecting;
                update();
            },
            { threshold: 0.4 },
        ).observe(tabs);
        update();
    }

    /** Makes scrollable code blocks reachable with the keyboard **/
    for (const pre of document.querySelectorAll("pre")) {
        if (pre.scrollWidth > pre.clientWidth) {
            pre.setAttribute("tabindex", "0");
        }
    }

    for (const time of document.querySelectorAll("time")) {
        time.title = new Date(time.getAttribute("datetime")).toUTCString();
    }
});
