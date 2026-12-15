<?php
require 'db.php';
include 'header.php';

$totalMembers  = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
$activeMembers = $pdo->query("SELECT COUNT(*) FROM members WHERE statusi='aktiv'")->fetchColumn();
$totalTrainers = $pdo->query("SELECT COUNT(*) FROM trainers")->fetchColumn();
$totalClasses  = $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
?>

<h1>Dashboard</h1>
<div class="cards">
    <div class="card blue">
        <h3>Total Anëtarë</h3>
        <p><?= $totalMembers ?></p>
    </div>
    <div class="card green">
        <h3>Anëtarë Aktivë</h3>
        <p><?= $activeMembers ?></p>
    </div>
    <div class="card orange">
        <h3>Trajnerë</h3>
        <p><?= $totalTrainers ?></p>
    </div>
    <div class="card purple">
        <h3>Klasa</h3>
        <p><?= $totalClasses ?></p>
    </div>
</div>

<?php include 'footer.php'; ?>