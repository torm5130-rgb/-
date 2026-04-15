<?php

function renderStats($pdo) {
    $totalGames = $pdo->query("SELECT COUNT(*) FROM games")->fetchColumn();
    $totalAccounts = $pdo->query("SELECT COUNT(*) FROM accounts")->fetchColumn();
    $activePrem = $pdo->query("SELECT COUNT(*) FROM premiums WHERE end_date > NOW()")->fetchColumn();
    $totalItems = $pdo->query("SELECT COUNT(*) FROM game_accessories")->fetchColumn();
    $legendaryItems = $pdo->query("SELECT COUNT(*) FROM game_accessories WHERE rarity = 'Легендарный'")->fetchColumn();
    ?>
    <div class="table-card">
        <h2> Статистика</h2>
        <div class="table-wrapper">
            <ul class="stats-list">
                <li> Всего игр: <strong><?= $totalGames ?></strong></li>
                <li> Всего аккаунтов: <strong><?= $totalAccounts ?></strong></li>
                <li> Активных премиумов: <strong><?= $activePrem ?></strong></li>
                <li>🕹 Внутриигровых предметов: <strong><?= $totalItems ?></strong></li>
                <li> Легендарных предметов: <strong><?= $legendaryItems ?></strong></li>
            </ul>
        </div>
    </div>
    <?php
}
?>
