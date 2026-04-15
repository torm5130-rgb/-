<?php

require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'modules/search.php';
require_once 'modules/games.php';
require_once 'modules/accounts.php';
require_once 'modules/premiums.php';
require_once 'modules/boostings.php';
require_once 'modules/accessories.php';
require_once 'modules/stats.php';

include 'includes/header.php';
?>

<?php renderSearchResults($pdo); ?>

    <div class="tables-grid">
        <?php renderGames($pdo); ?>
        <?php renderAccounts($pdo); ?>
    </div>

    <div class="tables-grid">
        <?php renderPremiums($pdo); ?>
        <?php renderBoostings($pdo); ?>
    </div>

    <div class="tables-grid">
        <?php renderAccessories($pdo); ?>
        <?php renderStats($pdo); ?>
    </div>

<?php include 'includes/footer.php'; ?>