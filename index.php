<?php

$card = [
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

if ($card[0]['active']) {
    echo "<a href='{$card[0]['url']}'>{$card[0]['title']}</a> {$card[0]['count']} cliques.";
    
    echo "<hr>";
}

if ($card[1]['active']) {
    echo "<a href='{$card[1]['url']}'>{$card[1]['title']}</a> {$card[1]['count']} cliques.";

    echo "<hr>";
}

if ($card[2]['active']) {
    echo "<a href='{$card[2]['url']}'>{$card[2]['title']}</a> {$card[2]['count']} cliques.";
}