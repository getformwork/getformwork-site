<?= $this->layout('site') ?>

<main id="content" tabindex="-1">
    <div class="container">
        <article>
            <?php $this->insert('_page-header') ?>
            <?= $page->content() ?>
            <h2 id="all-icons">All icons</h2>
            <div class="icon-filter">
                <div class="sidebar-search"><input class="sidebar-filter" id="icon-filter" type="search" placeholder="Filter icons…" aria-label="Filter icons"></div>
            </div>
            <div class="icons">
                <?php foreach (Formwork\Utils\Arr::sort(iterator_to_array(Formwork\Utils\FileSystem::listFiles('panel/assets/icons/svg'))) as $icon): ?>
                    <div class="icon-item" role="button" tabindex="0">
                        <div><?= Formwork\Utils\FileSystem::read(Formwork\Utils\FileSystem::joinPaths('panel/assets/icons/svg', $icon)) ?></div>
                        <div class="icon-name"><?= Formwork\Utils\FileSystem::name($icon) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </article>
        <?= $this->insert('_prev-next') ?>
    </div>
</main>