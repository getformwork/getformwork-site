<?php
$parent = $page->parent();
$pages = $parent instanceof Formwork\Cms\Site ? null : $page->inclusiveSiblings()->published();
?>
<?php if ($pages && $pages->count() > 1): ?>
    <nav class="<?= $this->classes(['section-nav', 'is-long' => $pages->count() > 12]) ?>" aria-label="<?= $this->escape($parent->title()) ?>">
        <div class="section-nav-header h6"><?= $this->escape($parent->title()) ?></div>
        <ul>
            <?php foreach ($pages as $item): ?>
                <li><a href="<?= $item->uri() ?>" class="<?= $this->classes(['is-current' => $item->route() === $page->route()]) ?>"<?= $item->route() === $page->route() ? ' aria-current="page"' : '' ?>><?= $this->escape($item->title()) ?></a></li>
            <?php endforeach ?>
        </ul>
    </nav>
<?php endif ?>
