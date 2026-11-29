<?php
$parent = $page->parent();
$siblings = $parent instanceof Formwork\Cms\Site ? null : $page->inclusiveSiblings()->published();
?>
<?php if ($siblings && $siblings->count() > 1): ?>
    <details class="toc-inline section-inline">
        <summary><?= $this->escape($parent->title()) ?></summary>
        <nav aria-label="<?= $this->escape($parent->title()) ?>">
            <ul>
                <?php foreach ($siblings as $item): ?>
                    <li><a href="<?= $item->uri() ?>" class="<?= $this->classes(['is-current' => $item->route() === $page->route()]) ?>"<?= $item->route() === $page->route() ? ' aria-current="page"' : '' ?>><?= $this->escape($item->title()) ?></a></li>
                <?php endforeach ?>
            </ul>
        </nav>
    </details>
<?php endif ?>
<details class="toc-inline">
    <summary>On this page</summary>
    <nav class="<?= $this->classes(['toc', 'toc-plain' => $plain ?? false]) ?>" aria-label="On this page">
        <?php $this->insert('_toc', ['content' => $content ?? null, 'levels' => $levels ?? null]) ?>
    </nav>
</details>
