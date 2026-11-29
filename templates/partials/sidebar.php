<aside class="sidebar">
    <?php $this->insert('_section-nav') ?>
    <nav class="<?= $this->classes(['toc', 'toc-plain' => $plain ?? false]) ?>" aria-label="On this page">
        <div class="toc-header h6">On this page</div>
        <?php $this->insert('_toc', ['content' => $content ?? null, 'levels' => $levels ?? null]) ?>
    </nav>
</aside>
