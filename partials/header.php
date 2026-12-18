<!DOCTYPE html>
<?php
$user = $_GET['user'] ?? 'Jordan Santos'; 

$cards = [
    [
        'title'  => 'Meu Youtube',
        'count'  => 1204,
        'url'    => "https://youtube.com/",
        'active' => true
    ],
    [
        'title' => 'LinkedIn',
        'count' => 867,
        'url'   => "https://www.linkedin.com/in/jordanjsantos/",
        'active' => false
    ],
    [
        'title' => 'Github',
        'count' => 421,
        'url'   => "https://github.com/jordanjsantos",
        'active' => true
    ]
];

/**
 * Check whether the card should be displayed
 */
function activeCards(array $cards): array
{
    $active = [];

    foreach ($cards as $card) {
            if ($card['active'] === true) {
            $active[] = $card;
        }
    }

    return $active;
}
?>

<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bio - <?= $user ?></title>

    <link rel="stylesheet" href="style.css">
</head>
<body>