<?= $this->layout('site') ?>
<main class="home">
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
                    <img width="<?= $heroImage->width() ?>" height="<?= $heroImage->height() ?>" src="<?= $heroImage->toWebp()->uri() ?>" style="background-image: url(<?= $heroImage->resize(64)->blur(100)->toWebp()->uri() ?>);" alt="Formwork administration panel editing a page">
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="home-intro">
        <div class="container">
            <div class="intro-grid">
                <div>
                    <p class="section-kicker">A different kind of CMS</p>
                    <h2>All the flexibility you need.<br><mark>None of the database overhead</mark></h2>
                </div>
                <div class="intro-copy">
                    <p>Formwork combines the portability of a file-based system with the editing experience and extensibility of a full CMS.</p>
                    <p>Your content stays in your project, your templates stay in PHP, and your site remains easy to version, move and back up.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="home-workflow">
        <div class="container">
            <div class="section-heading">
                <p class="section-kicker">How it works</p>
                <h2>From files to a <mark>finished website</mark></h2>
                <p>Formwork keeps the underlying structure understandable while giving you the tools to build something much more capable than a collection of static pages.</p>
            </div>

            <div class="workflow">
                <div class="workflow-step">
                    <span class="workflow-number">01</span>
                    <h3>Organize</h3>
                    <p>Pages, media and configuration live in ordinary files and folders.</p>
                    <pre><code class="language-none">📂 site
  📂 pages
    📂 about
      📄 page.md
      🖼 portrait.jpg
    📂 index
      📄 index.md</code></pre>
                </div>
                <div class="workflow-arrow" aria-hidden="true">→</div>
                <div class="workflow-step">
                    <span class="workflow-number">02</span>
                    <h3>Structure</h3>
                    <p>Define exactly what editors can enter with reusable content schemes.</p>
                    <pre><code class="language-yaml">title: Blog Post

fields:
    summary:
        type: markdown
    coverImage:
        type: image</code></pre>
                </div>
                <div class="workflow-arrow" aria-hidden="true">→</div>
                <div class="workflow-step">
                    <span class="workflow-number">03</span>
                    <h3>Build</h3>
                    <p>Render your content with PHP templates and a consistent, expressive API.</p>
                    <pre><code class="language-php">$posts = $page->children()
    ->published()
    ->havingTaxonomy([
        'tag' => 'news'
    ])
    ->reverse()
    ->paginate(5, currentPage: 1);</code></pre>
                </div>
            </div>
        </div>
    </section>

    <section class="home-capabilities">
        <div class="container">
            <div class="section-heading section-heading-center">
                <p class="section-kicker">Built for real websites</p>
                <h2>Simple foundations. <mark>Powerful capabilities</mark></h2>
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
            <div class="panel-grid">
                <div class="panel-copy">
                    <p class="section-kicker">For editors</p>
                    <h2>A proper CMS experience.<br><mark>Without giving up your files</mark></h2>
                    <p>The Panel turns your schemes into a tailored editing interface. Authors can manage pages and media visually, while developers retain a clean, file-based project underneath.</p>
                    <a class="text-link" href="documentation/page-schemes/">Learn about page schemes <span aria-hidden="true">→</span></a>
                </div>
                <div class="panel-points">
                    <div class="panel-point">
                        <span>Content</span>
                        Edit structured pages without touching Markdown or YAML.
                    </div>
                    <div class="panel-point">
                        <span>Media</span>
                        Manage images and files alongside the content that uses them.
                    </div>
                    <div class="panel-point">
                        <span>Structure</span>
                        Change a scheme once and give editors the right fields everywhere.
                    </div>
                    <div class="panel-point">
                        <span>Control</span>
                        Keep the source files portable, inspectable and under your control.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="home-developer">
        <div class="container">
            <div class="developer-grid">
                <div>
                    <p class="section-kicker">For developers</p>
                    <h2>Use Formwork as a CMS, or make it part of your application</h2>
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
}
</code></pre>
            </div>
        </div>
    </section>

    <section class="home-cta">
        <div class="container">
            <div class="cta-inner">
                <p class="section-kicker">Ready to build?</p>
                <h2>Start with a <mark>simpler foundation</mark></h2>
                <p>Download Formwork or go straight to the documentation and see how quickly a file-based CMS can take shape.</p>
                <div class="cta-actions">
                    <a class="hero-button" href="https://github.com/getformwork/formwork/releases/download/<?= $latestRelease ?>/formwork-<?= $latestRelease ?>.zip">Download <strong>Formwork <?= $latestRelease ?></strong></a>
                    <a class="hero-link" href="documentation/getting-started/">Get started <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </div>
    </section>
</main>