<?php

function renderSearchResults($pdo) {
    $searchResults = [];
    if(isset($_GET['search']) && !empty(trim($_GET['search']))) {
        $searchTerm = '%' . $_GET['search'] . '%';
        $stmt = $pdo->prepare("SELECT * FROM games WHERE name LIKE ? UNION SELECT * FROM accounts WHERE login LIKE ?");
        $stmt->execute([$searchTerm, $searchTerm]);
        $searchResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    ?>
    <div class="search-section">
        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Поиск игр или аккаунтов..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            <button type="submit"> Найти</button>
        </form>
        <?php if(isset($_GET['search']) && !empty($searchResults)): ?>
            <div class="search-results">
                <strong> (<?= count($searchResults) ?>):</strong>
                <ul>
                    <?php foreach($searchResults as $result): ?>
                        <li> <?= htmlspecialchars($result['name'] ?? $result['login'] ?? '') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php elseif(isset($_GET['search']) && empty($searchResults)): ?>
            <div class="search-results">"<?= htmlspecialchars($_GET['search']) ?>"</div>
        <?php endif; ?>
    </div>
    <?php
}
?>
