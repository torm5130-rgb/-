<?php

function renderAccounts($pdo) {
    $accounts = $pdo->query("SELECT * FROM accounts LIMIT 10")->fetchAll();
    ?>
    <div class="table-card">
        <h2> Аккаунты</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                <tr><th>ID</th><th>Логин</th><th>Email</th><th>Баланс</th><th>Статус</th></tr>
                </thead>
                <tbody>
                <?php foreach($accounts as $acc): ?>
                    <tr>
                        <td><?= $acc['id'] ?></td>
                        <td><?= htmlspecialchars($acc['login']) ?></td>
                        <td><?= htmlspecialchars($acc['email']) ?></td>
                        <td><?= number_format($acc['balance'], 0, '.', ' ') ?> ₽</td>
                        <td><span class="badge <?= $acc['is_active'] ? 'active' : 'inactive' ?>"><?= $acc['is_active'] ? 'Активен' : 'Заблокирован' ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
}
?>
