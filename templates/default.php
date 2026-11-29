<?= $this->layout('site') ?>
<main id="content" tabindex="-1">
    <div class="container">
        <h1><?= $this->escape($page->title()) ?></h1>
        <?= $page->content() ?>
    </div>
</main>