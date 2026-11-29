<?= $this->layout('site') ?>

<main id="content" tabindex="-1">
    <div class="container">
        <article>
            <?php $this->insert('_page-header') ?>
            <?= $page->content() ?>
            <div class="row section-items">
                <?php foreach ($page->children()->published() as $child): ?>
                    <div class="col-1-3">
                        <a href="<?= $child->uri() ?>">
                            <div class="section-item">
                                <?php if ($icon = $child->data()['icon'] ?? null): ?>
                                    <?php $iconPath = Formwork\Utils\FileSystem::joinPaths('panel/assets/icons/svg', basename($icon) . '.svg') ?>
                                    <?php if (Formwork\Utils\FileSystem::exists($iconPath)): ?>
                                        <span class="section-item-icon" aria-hidden="true"><?= Formwork\Utils\FileSystem::read($iconPath) ?></span>
                                    <?php endif ?>
                                <?php endif ?>
                                <h2><?= $child->title() ?></h2>
                                <div class="section-item-description"><?= $child->description() ?? 'No description available' ?></div>
                            </div>
                        </a>
                    </div>
                <?php endforeach ?>
            </div>
        </article>
</main>
