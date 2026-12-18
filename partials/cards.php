<?php 

/** @var array $card  */
$status = 'card-active';

if ($card['active'] === false) {
    $status = 'card-inactive';
}
?>
<div class="card <?= $status ?>">
    <a href="<?= $card['url'] ?>">
        <?= $card['title'] ?>
        <br>
    </a>
    <?= $card['count'] ?> cliques.
</div>