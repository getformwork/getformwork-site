<?= $this->layout('site') ?>

<?php $this->define('api') ?>

<div class="<?= $this->classes(['documentation', 'summary' => $isSummary]) ?>">
    <?php foreach ($page->get('documentation', []) as $type => $data): ?>
        <?php if ($type === 'classes'): ?>
            <?php foreach ($data as $alias => ['fqcn' => $class, 'includeInherited' => $includeInherited]): ?>
                <?php $meta = $makedoc->getClassMeta($class) ?>
                <?php $highlight = version_compare($meta['since'] ?? '2.0.0', $page->get('highlightSince', '2.0.1'), '>=') ?>
                <?php if ($isSummary): ?>
                    <?php if ($meta['since']): ?>
                        <p><span class="<?= $this->classes(['badge', 'badge-yellow', 'no-glow' => !$highlight]) ?>">Since <?= $meta['since'] ?></span></p>
                    <?php endif ?>
                    <h2 id="<?= strtolower($alias) ?>" class="<?= $this->classes(['is-new' => $highlight]) ?>"><a href="<?= Formwork\Utils\Path::join([$baseUri, strtolower($alias), '/']) ?>"><?= Formwork\Utils\Str::afterLast($class, '\\') ?></a></h2>
                    <?php $p = $page->children()->find(fn($page) => $page->slug() === strtolower($alias)) ?>
                    <?php if ($p): ?>
                        <?= $p->description() ?>
                    <?php endif ?>
                <?php endif ?>
                <?= $makedoc->generateClassDocumentation($alias, $class, $includeInherited, $data[$alias]['excludeMethods'] ?? []) ?>
            <?php endforeach ?>
        <?php elseif ($type === 'fields'): ?>
            <?php foreach ($data as $alias => ['type' => $type]): ?>
                <?php if ($isSummary): ?>
                    <h2 id="<?= strtolower($alias) ?>"><a href="<?= Formwork\Utils\Path::join([$baseUri, strtolower($alias), '/']) ?>"><?= $alias ?></a></h2>
                    <?php $p = $page->children()->find(fn($page) => $page->slug() === $type) ?>
                    <?php if ($p): ?>
                        <?= $p->description() ?>
                    <?php endif ?>
                <?php endif ?>
                <?= $makedoc->generateFieldDocumentation($alias, $type) ?>
            <?php endforeach ?>
        <?php elseif ($type === 'functions'): ?>
            <?php foreach ($data as ['alias' => $alias, 'resource' => $resource]): ?>
                <?php $functions = Formwork\Cms\App::instance()->getService(Formwork\Services\Container::class)->call(require ROOT_PATH . $resource) ?>
                <?php ksort($functions) ?>
                <div class="methods">
                    <?php foreach ($functions as $name => $closure): ?>
                        <div>
                            <?= $makedoc->generateFunctionDocumentation(new ReflectionFunction($closure), $alias, $name, outputLinks: false) ?>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endforeach ?>
        <?php endif ?>
    <?php endforeach ?>
</div>
<?php $this->end() ?>

<main id="content" tabindex="-1">
    <div class="container">
        <div class="row docs-layout">
            <div class="col-1-4 show-from-md">
                <?php if ($page->get('toc.autoGenerate', true)): ?>
                    <?php $this->insert('_sidebar', ['plain' => $isSummary, 'content' => $this->block('api'), 'levels' => $page->get('toc.levels', [1, 2, 3])]) ?>
                <?php endif ?>
            </div>
            <div class="col-3-4">
                <article>
                    <?php $this->insert('_page-header') ?>
                    <?php if ($page->get('toc.autoGenerate', true)): ?>
                        <?php $this->insert('_toc-inline', ['plain' => $isSummary, 'content' => $this->block('api'), 'levels' => $page->get('toc.levels', [1, 2, 3])]) ?>
                    <?php endif ?>
                    <?php if (!$isSummary && isset($meta['since'])): ?>
                        <?php $highlight = version_compare($meta['since'] ?? '2.0.0', $page->get('highlightSince', '2.0.1'), '>=') ?>
                        <p><span class="<?= $this->classes(['badge', 'badge-yellow', 'no-glow' => !$highlight]) ?>">Since <?= $meta['since'] ?></span></p>
                    <?php endif ?>
                    <?= $page->content() ?>
                    <?= $this->block('api') ?>
                </article>
                <?= $this->insert('_prev-next') ?>
            </div>
        </div>
</main>