<?php
$crumbs = [];
foreach ($page->ancestors() as $ancestor) {
    if (!$ancestor instanceof Formwork\Cms\Site) {
        array_unshift($crumbs, $ancestor);
    }
}
?>
<?php if ($crumbs): ?>
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
            <?php foreach ($crumbs as $crumb): ?>
                <li><a href="<?= $crumb->uri() ?>"><?= $this->escape($crumb->title()) ?></a></li>
            <?php endforeach ?>
            <li aria-current="page"><?= $this->escape($page->title()) ?></li>
        </ol>
    </nav>
<?php endif ?>
