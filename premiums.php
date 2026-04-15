<?php

function renderPremiums($pdo) {
    $premiums = $pdo->query("SELECT p.*, a.login FROM premiums p JOIN accounts a ON p.account_id = a.id LIMIT 10")->fetchAll();
    ?>
    <div class="table-card">
        <h2> Premium подписки</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                <tr><th>ID</th><th>Аккаунт</th><th>Тариф</th><th>Дата начала</th><th>Дата конца</th><th>Статус</th></tr>
                </thead>
                <tbody>
                <?php foreach($premiums as $prem): ?>
                    <tr>
                        <td><?= $prem['id'] ?></td>
                        <td><?= htmlspecialchars($prem['login']) ?></td>
                        <td><?= htmlspecialchars($prem['plan']) ?></td>
                        <td><?= $prem['start_date'] ?></td>
                        <td><?= $prem['end_date'] ?></td>
                        <td><span class="badge premium"><?= strtotime($prem['end_date']) > time() ? 'Активна' : 'Истекла' ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
}
?>
