<?php


function getRarityClass($rarity) {
    $classes = [
        'Легендарный' => 'rarity-legendary',
        'Эпический' => 'rarity-epic',
        'Редкий' => 'rarity-rare',
        'Обычный' => 'rarity-common'
    ];
    return $classes[$rarity] ?? 'rarity-common';
}

function isPremiumActive($endDate) {
    return strtotime($endDate) > time();
}

function formatPrice($price) {
    return number_format($price, 0, '.', ' ') . ' ₽';
}

function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>
