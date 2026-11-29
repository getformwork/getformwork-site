<?= $this->layout('site') ?>

<?php $this->define('main') ?>
<?php $this->insert('_page-header') ?>
<?php if ($page->get('toc.visible', true)) : ?>
    <?php $this->insert('_toc-inline') ?>
<?php endif ?>
<article>
    <?= $page->content() ?>
</article>
<?= $this->insert('_prev-next') ?>
<footer class="page-footer">
    <?php $this->insert('_suggest-edit') ?>
</footer>
<?php $this->end() ?>

<main id="content" tabindex="-1">
    <div class="container">
        <?php if ($page->get('toc.visible', true)) : ?>
            <div class="row docs-layout">
                <div class="col-1-4 show-from-md">
                    <?php $this->insert('_sidebar') ?>
                </div>
                <div class="col-3-4">
                    <?= $this->block('main') ?>
                </div>
            </div>
        <?php else : ?>
            <?= $this->block('main') ?>
        <?php endif ?>
    </div>
</main>