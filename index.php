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

foreach ($cards as $card) {
    if ($card['active'] === true) {
        echo "<a href='{$card['url']}'>{$card['title']}</a><br>";
        echo "{$card['count']} cliques.";
        
        echo "<hr>";
    }
}