<?php
    $title = $title ?? '';
    $threads = $threads ?? array();
?>
<table class="table striped">
    <thead>
        <tr>
            <th>IP Address</th>
            <th>Thread</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($threads as $thread) : ?>
        <tr>
            <td><?= $thread['ip_address'] ?></td>
            <td>
                <div style="max-height:300px; overflow-y:auto">
                    <?php $discussion = json_decode($thread['thread']); ?>
                    <?php foreach ($discussion as $d) : ?>
                        <div class="user-role">
                            <strong><?= ucfirst( $d->role ) ?></strong><br />
                        </div>
                        <div class="markdown-content" data-md="<?= htmlspecialchars($d->content, ENT_QUOTES) ?>"></div>
                    <?php endforeach; ?>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const markdownBlocks = document.querySelectorAll('.markdown-content');
        markdownBlocks.forEach( function( el ) {
            const raw = el.dataset.md || '';
            el.innerHTML = marked.parse(raw);
        });
    });
</script>
<style>
    table > thead > tr > th:first-child {
        white-space: nowrap;
    }
    .markdown-content {
        background:#f0f0f0;
        border:1px solid #e0e0e0;
        padding:1rem;
        margin-bottom:1rem;
        font-size:.875rem;
    }

    .markdown-content p:last-child {
        margin-bottom:0;
    }

    .markdown-content h2 { font-size:1.5em }
    .markdown-content h3 { font-size:1.25em }
</style>
