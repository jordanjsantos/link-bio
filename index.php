<?php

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

/**
 * Display the card on screen
 */
function renderCard(array $card): void 
{
    echo "<a href='{$card['url']}'>{$card['title']}</a><br>";
    echo "{$card['count']} cliques.<hr>";
}

foreach (activeCards($cards) as $card) {
    renderCard($card);
}