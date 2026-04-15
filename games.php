<?php

function renderGames($pdo) {
    $games = $pdo->query("SELECT * FROM games LIMIT 10")->fetchAll();
    ?>
    <div class="table-card">
        <h2>Игры</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                <tr><th>ID</th><th>Название</th><th>Жанр</th><th>Платформа</th><th>Цена</th></tr>
                </thead>
                <tbody>
                <?php foreach($games as $game): ?>
                    <tr>
                        <td><?= $game['id'] ?></td>
                        <td><?= htmlspecialchars($game['name']) ?></td>
                        <td><?= htmlspecialchars($game['genre']) ?></td>
                        <td><?= htmlspecialchars($game['platform']) ?></td>
                        <td><?= number_format($game['price'], 0, '.', ' ') ?> ₽</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
}
?>
