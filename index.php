<?php
require_once 'partials/header.php'; 

$title = $_POST['title'] ?? '';
$url = $_POST['url'] ?? '';

if ($title !== '' && $url !== '') {
    $cards[] = [
        'title' => $title,
        'count' => 0,
        'url'   => $url,
        'active' => true
    ];
}
?>

<h2><?= $user ?></h2>

<?php foreach (activeCards($cards) as $card): ?>
    <?php require 'partials/cards.php' ?>
<?php endforeach; ?>

<?php require_once 'partials/footer.php'; ?>