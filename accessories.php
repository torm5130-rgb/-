<?php

function renderAccessories($pdo) {
    $accessories = $pdo->query("
        SELECT a.*, g.name as game_name 
        FROM game_accessories a 
        JOIN games g ON a.game_id = g.id 
        LIMIT 10
    ")->fetchAll();

    $rarityClass = [
        'Легендарный' => 'rarity-legendary',
        'Эпический' => 'rarity-epic',
        'Редкий' => 'rarity-rare',
        'Обычный' => 'rarity-common'
    ];
    ?>
    <div class="table-card">
        <h2> Внутриигровые аксессуары</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Изображение</th>
                    <th>Название</th>
                    <th>Игра</th>
                    <th>Тип</th>
                    <th>Редкость</th>
                    <th>Цена</th>
                    <th>В наличии</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach($accessories as $acc): ?>
                    <tr>
                        <td><?= $acc['id'] ?></td>
                        <td>
                            <?php if(!empty($acc['image_url'])): ?>
                                <img src="<?= htmlspecialchars($acc['image_url']) ?>" class="item-image">
                            <?php else: ?>

                            <?php endif; ?>
                        </td>
                        <td><strong><?= htmlspecialchars($acc['name']) ?></strong></td>
                        <td><?= htmlspecialchars($acc['game_name']) ?></td>
                        <td><?= htmlspecialchars($acc['item_type']) ?></td>
                        <td>
                                <span class="badge <?= $rarityClass[$acc['rarity']] ?? 'rarity-common' ?>">
                                    <?= htmlspecialchars($acc['rarity']) ?>
                                </span>
                        </td>
                        <td><?= number_format($acc['price'], 0, '.', ' ') ?> ₽</td>
                        <td><?= $acc['stock'] ?> шт.</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
}
?>
