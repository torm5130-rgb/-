<?php

function renderBoostings($pdo) {
    $boostings = $pdo->query("SELECT b.*, g.name as game_name, a.login as client_login FROM boostings b JOIN games g ON b.game_id = g.id JOIN accounts a ON b.client_id = a.id LIMIT 10")->fetchAll();
    ?>
    <div class="table-card">
        <h2> Сопровождение</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                <tr><th>ID</th><th>Игра</th><th>Клиент</th><th>Услуга</th><th>Цена</th><th>Статус</th></tr>
                </thead>
                <tbody>
                <?php foreach($boostings as $boost): ?>
                    <tr>
                        <td><?= $boost['id'] ?></td>
                        <td><?= htmlspecialchars($boost['game_name']) ?></td>
                        <td><?= htmlspecialchars($boost['client_login']) ?></td>
                        <td><?= htmlspecialchars($boost['service_type']) ?></td>
                        <td><?= number_format($boost['price'], 0, '.', ' ') ?> ₽</td>
                        <td><?= htmlspecialchars($boost['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
}
?>
