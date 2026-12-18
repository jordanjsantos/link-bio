<?php
require_once 'partials/header.php'; 
?>

<h2>
    <?= $user ?>
</h2>

<?php foreach (activeCards($cards) as $card): ?>
    <a href="<?= $card['url'] ?>">
        <?= $card['title'] ?>
        <br>
    </a>
    <?= $card['count'] ?> cliques.
    <hr>
<?php endforeach; ?>

<?php require_once 'partials/footer.php'; ?>