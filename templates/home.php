<?= $this->layout('site') ?>
<main id="content" tabindex="-1" class="home">
    <section class="hero">
        <div class="container">
            <p class="eyebrow">A modern flat-file CMS for PHP</p>
            <h1><mark>Your site.<br>With simplicity.</mark></h1>
            <p class="headline">Formwork is a <mark>powerful, flexible and database-free</mark> CMS for building dynamic websites with files, structured content and PHP.</p>
            <div class="hero-actions">
                <a class="hero-button" href="https://github.com/getformwork/formwork/releases/download/<?= $latestRelease ?>/formwork-<?= $latestRelease ?>.zip">Download <strong>Formwork <?= $latestRelease ?></strong></a>
                <a class="hero-link" href="documentation/getting-started/">Get started <span aria-hidden="true">→</span></a>
            </div>
            <div class="version-notes">
                Released <strong><time datetime="<?= gmdate('Y-m-d\TH:i:s\Z', $latestReleaseTimestamp) ?>"><?= $latestReleaseDaysAgo ?></time></strong> • <a href="https://github.com/getformwork/formwork/blob/<?= $latestRelease ?>/CHANGELOG.md">Changelog</a>
            </div>
        </div>
    </section>

    <?php if ($heroImage = $page->heroImage()): ?>
        <section class="hero-image" aria-label="Formwork administration panel">
            <div class="container">
                <div class="hero-image-frame">
                    <?php $heroVideo = $page->heroVideo() ? $page->files()->get($page->heroVideo()) : null ?>
                    <?php if ($heroVideo): ?>
                        <video width="<?= $heroImage->width() ?>" height="<?= $heroImage->height() ?>" src="<?= $heroVideo->uri() ?>" poster="<?= $heroImage->toWebp()->uri() ?>" autoplay loop muted playsinline aria-label="The page editor of the Formwork Panel: writing a paragraph of a story and choosing an image from its files"></video>
                    <?php else: ?>
                        <img width="<?= $heroImage->width() ?>" height="<?= $heroImage->height() ?>" src="<?= $heroImage->toWebp()->uri() ?>" style="background-image: url(<?= $heroImage->resize(64)->blur(100)->toWebp()->uri() ?>);" alt="The page editor of the Formwork Panel, editing a story of a photo journal">
                    <?php endif ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="home-workflow">
        <div class="container">
            <div class="section-heading">
                <p class="section-kicker">How it works</p>
                <h2>From files to a <mark>finished website.</mark></h2>
                <p>One name ties it together: the content file <code>post.md</code> picks the scheme <code>post.yaml</code> and the template <code>post.php</code>. Follow a single post from the file to the page.</p>
            </div>
            <?php
            $postFile = <<<'MD'
---
title: 'A week in the Lofoten Islands'
published: true
summary: 'Red fishing cabins, fast weather and long light.'
coverImage: 'reine.jpg'
taxonomy:
    tag:
        - 'norway'
        - 'lofoten'
---

We based ourselves in a *rorbu*, one of the red
fishing cabins on stilts, a few minutes from Reine.

![Reine and the surrounding peaks](reine.jpg)
MD;
            $postScheme = <<<'YAML'
title: Blog Post

extend: pages.page

layout:
    sections:
        page:
            fields: [title, coverImage, taxonomy.tag, summary, content]

fields:
    summary:
        type: markdown
    coverImage:
        type: image
    taxonomy.tag:
        type: tags
YAML;
            $postTemplate = <<<'PHP'
<article>
    <h1><?= $this->escape($page->title()) ?></h1>
    <?= $page->summary() ?>
    <?= $page->content() ?>
</article>
PHP;
            $postFolder = <<<'TREE'
📂 site
  📂 pages
    📂 journal
      📂 a-week-in-the-lofoten-islands
        📄 post.md
        🖼 reine.jpg
TREE;
            $postOutput = <<<'HTML'
<article>
    <h1>A week in the Lofoten Islands</h1>
    <p>Red fishing cabins, fast weather and long light.</p>
    <p>We based ourselves in a <em>rorbu</em>, one of the red
    fishing cabins on stilts, a few minutes from Reine.</p>
    …
</article>
HTML;
            $postFields = <<<'PHP'
$page->title()
$page->summary()
$page->coverImage()
PHP;
            $workflowSteps = [
                ['content', 'Store', 'Content', 'A page is a folder. Its content file, post.md, holds the metadata in YAML and the text in Markdown, and its name picks the scheme and the template.', 'post.md', 'markdown', $postFile, null, ['The folder of the page', 'none', $postFolder]],
                ['scheme', 'Define', 'Schemes', 'Declare the fields of a type of page and their types in YAML.', 'post.yaml', 'yaml', $postScheme, null, ['Read the fields in a template', 'php', $postFields]],
                ['template', 'Render', 'Templates', 'A plain PHP template prints the page: fields are methods of $page, with layouts and partials to share markup.', 'post.php', 'php', $postTemplate, null, ['The HTML it prints', 'markup', $postOutput]],
                ['result', 'Serve', 'Result', 'The visitor gets plain HTML, rendered from the files. No database in between.', '/journal/a-week-in-the-lofoten-islands/', null, null, 'waymarks-post.png', null],
            ];
            ?>
            <div class="panel-tabs step-tabs" data-step-tabs data-delay="12000">
                <div class="panel-nav">
                    <div class="panel-tablist" role="tablist" aria-label="From a file to a page" aria-orientation="vertical">
                        <?php foreach ($workflowSteps as $n => [$id, $number, $title, $description]): ?>
                            <button type="button" role="tab" id="step-tab-<?= $id ?>" aria-controls="step-view-<?= $id ?>" aria-selected="<?= $n === 0 ? 'true' : 'false' ?>" <?= $n === 0 ? '' : ' tabindex="-1"' ?>>
                                <span class="panel-tab-eyebrow"><?= $number ?></span>
                                <span class="panel-tab-title"><?= $title ?></span>
                                <span class="panel-tab-description"><?= $description ?></span>
                            </button>
                        <?php endforeach ?>
                    </div>
                    <div class="panel-controls"></div>
                </div>
                <div class="step-cards">
                    <?php foreach ($workflowSteps as [$id, $number, $title, $description, $filename, $language, $code, $image, $extra]): ?>
                        <div role="tabpanel" id="step-view-<?= $id ?>" aria-labelledby="step-tab-<?= $id ?>">
                            <p class="step-card-note"><strong><?= $title ?>.</strong> <?= $description ?></p>
                            <div class="step-card">
                                <div class="step-card-head">
                                    <span class="step-card-icon" aria-hidden="true"><?= $icon('files') ?></span>
                                    <span class="step-filename"><?= $this->escape($filename) ?></span>
                                </div>
                                <?php if ($language === 'markdown' && preg_match('/\A(---\n.*?\n---)\n\n(.*)\z/s', $code, $parts)): ?>
                                    <pre class="is-front-matter"><code class="language-yaml"><?= $this->escape($parts[1]) ?></code></pre>
                                    <pre><code class="language-markdown"><?= $this->escape($parts[2]) ?></code></pre>
                                <?php elseif ($language): ?>
                                    <pre><code class="language-<?= $language ?>"><?= $this->escape($code) ?></code></pre>
                                <?php endif ?>
                                <?php if ($extra): ?>
                                    <div class="step-card-label"><?= $extra[0] ?></div>
                                    <?php if (isset($extra[2])): ?>
                                        <pre><code class="language-<?= $extra[1] ?>"><?= $this->escape($extra[2]) ?></code></pre>
                                    <?php endif ?>
                                <?php endif ?>
                                <?php if ($image && ($shot = $page->files()->get($image))): ?>
                                    <div class="step-card-image">
                                        <div class="step-card-scroll" tabindex="0" role="region" aria-label="The published post: scroll to read more">
                                            <img src="<?= $shot->resize(1600)->toWebp()->uri() ?>" width="<?= $shot->width() ?>" height="<?= $shot->height() ?>" loading="lazy" alt="The post as published on the site, with its cover photograph, title, tags and the first paragraphs">
                                        </div>
                                    </div>
                                <?php endif ?>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </section>

    <section class="home-capabilities">
        <div class="container">
            <div class="section-heading">
                <p class="section-kicker">Built for real websites</p>
                <h2>Simple foundations. <mark>Powerful capabilities.</mark></h2>
                <p>Use the pieces you need, from a small personal site to a fully structured, extensible web application.</p>
            </div>

            <div class="capabilities">
                <article class="capability">
                    <div class="capability-icon red" aria-hidden="true"><?= $icon('files') ?></div>
                    <h3>File-based by design</h3>
                    <p>Content is <strong>stored as files</strong> instead of rows in a database. It is transparent, portable, Git-friendly and straightforward to back up.</p>
                </article>
                <article class="capability">
                    <div class="capability-icon blue" aria-hidden="true"><?= $icon('input-text') ?></div>
                    <h3>Structured content</h3>
                    <p>Choose from <strong><a href="reference/fields/">20+ field types</a></strong> and define custom schemes for blogs, projects, products, documentation and more.</p>
                </article>
                <article class="capability">
                    <div class="capability-icon green" aria-hidden="true"><?= $icon('pencil') ?></div>
                    <h3>Editor-friendly Panel</h3>
                    <p>Give content editors a <strong>dedicated administration interface</strong> while keeping the underlying content in a format developers can understand.</p>
                </article>
                <article class="capability">
                    <div class="capability-icon amber" aria-hidden="true"><?= $icon('code') ?></div>
                    <h3>PHP-native templates</h3>
                    <p>Build with PHP, not a separate frontend framework. Access pages, files, images, forms and site data through a <strong>consistent <a href="reference/api/">API</a></strong>.</p>
                </article>
                <article class="capability">
                    <div class="capability-icon purple" aria-hidden="true"><?= $icon('puzzle-piece') ?></div>
                    <h3>Extensible architecture</h3>
                    <p>Add functionality with <strong><a href="documentation/plugins/">plugins</a></strong>: add routes, services, views and events without changing the core.</p>
                </article>
                <article class="capability">
                    <div class="capability-icon red" aria-hidden="true"><?= $icon('sparks') ?></div>
                    <h3>Made to grow with you</h3>
                    <p>Start small and add structure as your site needs it. Formwork stays approachable without putting a ceiling on what you can build.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="home-panel">
        <div class="container">
            <div class="panel-copy">
                <p class="section-kicker">For editors</p>
                <h2>A proper CMS experience.<br><mark>Without giving up your files.</mark></h2>
                <p>The Panel turns your schemes into a tailored editing interface. Authors can manage pages and media visually, while developers retain a clean, file-based project underneath.</p>
                <a class="text-link" href="documentation/panel/">Read the Panel guide <span aria-hidden="true">→</span></a>
            </div>
            <?php
            $panelViews = [
                ['dashboard', 'Overview', 'Dashboard', 'waymarks-dashboard.png', 'Quick actions, recent visits and the pages you edited last, right after logging in.'],
                ['pages', 'Organize', 'Pages', 'waymarks-pages.png', 'Search the tree of pages, reorder them by drag and drop, duplicate them and see at a glance what is published.'],
                ['editor', 'Write', 'Editor', 'waymarks-editor.png', 'A visual Markdown editor for headings, lists, links and images. Switch to the Markdown source whenever you like.'],
                ['files', 'Media', 'Files', 'waymarks-files.png', 'Upload, rename and replace files, and browse them as a list or as thumbnails.'],
                ['statistics', 'Insights', 'Statistics', 'waymarks-statistics.png', 'Visits, sources and devices, tracked without external services or scripts.'],
            ];
            ?>
            <div class="panel-tabs" data-panel-tabs>
                <div class="panel-nav">
                    <div class="panel-tablist" role="tablist" aria-label="Sections of the Panel" aria-orientation="vertical">
                        <?php foreach ($panelViews as $n => [$id, $eyebrow, $title, $image, $description]): ?>
                            <button type="button" role="tab" id="panel-tab-<?= $id ?>" aria-controls="panel-view-<?= $id ?>" aria-selected="<?= $n === 0 ? 'true' : 'false' ?>" <?= $n === 0 ? '' : ' tabindex="-1"' ?>>
                                <span class="panel-tab-eyebrow"><?= $eyebrow ?></span>
                                <span class="panel-tab-title"><?= $title ?></span>
                                <span class="panel-tab-description"><?= $description ?></span>
                            </button>
                        <?php endforeach ?>
                    </div>
                    <div class="panel-controls"></div>
                </div>
                <div class="panel-screen">
                    <?php foreach ($panelViews as $n => [$id, $eyebrow, $title, $image, $description]): ?>
                        <?php if ($shot = $page->files()->get($image)): ?>
                            <figure role="tabpanel" id="panel-view-<?= $id ?>" aria-labelledby="panel-tab-<?= $id ?>">
                                <figcaption><strong><?= $title ?>.</strong> <?= $description ?></figcaption>
                                <div class="panel-frame">
                                    <img src="<?= $shot->resize(2000)->toWebp()->uri() ?>" width="<?= $shot->width() ?>" height="<?= $shot->height() ?>" loading="lazy" alt="The <?= $title ?> section of the Formwork Panel">
                                </div>
                            </figure>
                        <?php endif ?>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </section>

    <section class="home-developer">
        <div class="container">
            <div class="developer-grid">
                <div>
                    <p class="section-kicker">For developers</p>
                    <h2>Start with templates. <mark>Extend with plugins.</mark></h2>
                    <p>Templates can stay simple, while plugins let you introduce custom routes, services, controllers, assets, schemes and event listeners when your project needs more.</p>
                    <div class="developer-links">
                        <a class="text-link" href="documentation/plugins/">Learn more about plugins <span aria-hidden="true">→</span></a>
                    </div>
                </div>
                <pre class="developer-code"><code class="language-php">class MailerPlugin extends Plugin
{
    protected function loadServices(Container $container): void
    {
        $container->define(
            Mailer::class,
            $container->build(Mailer::class)
        );
    }
}</code></pre>
            </div>
        </div>
    </section>

    <section class="home-doors">
        <div class="container">
            <div class="section-heading section-heading-center">
                <p class="section-kicker">Where to go next</p>
                <h2>Find your <mark>way around.</mark></h2>
            </div>
            <div class="doors">
                <?php foreach ([['/documentation/getting-started/', 'sparks'], ['/documentation/panel/', 'desktop'], ['/documentation/page-schemes/', 'page-compile'], ['/reference/', 'page-listing']] as [$route, $iconName]): ?>
                    <?php if ($door = $site->findPage($route)): ?>
                        <a class="section-item" href="<?= $door->uri() ?>">
                            <?php $iconPath = Formwork\Utils\FileSystem::joinPaths('panel/assets/icons/svg', $iconName . '.svg') ?>
                            <?php if (Formwork\Utils\FileSystem::exists($iconPath)): ?>
                                <span class="section-item-icon" aria-hidden="true"><?= Formwork\Utils\FileSystem::read($iconPath) ?></span>
                            <?php endif ?>
                            <h3><?= $door->title() ?></h3>
                            <p><?= $door->description() ?></p>
                        </a>
                    <?php endif ?>
                <?php endforeach ?>
            </div>
        </div>
    </section>

    <section class="home-cta">
        <div class="container">
            <div class="cta-inner">
                <p class="section-kicker">Ready to build?</p>
                <h2>Start with a <mark>simpler foundation.</mark></h2>
                <p>Download Formwork or go straight to the documentation and see how quickly a file-based CMS can take shape.</p>
                <div class="cta-actions">
                    <a class="hero-button" href="https://github.com/getformwork/formwork/releases/download/<?= $latestRelease ?>/formwork-<?= $latestRelease ?>.zip">Download <strong>Formwork <?= $latestRelease ?></strong></a>
                    <a class="hero-link" href="documentation/getting-started/">Get started <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </div>
    </section>
</main>