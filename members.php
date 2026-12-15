<?php
require 'db.php';

// Fshirja
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM members WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: members.php');
    exit;
}

// Shtimi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO members (emri,mbiemri,email,telefoni,data_regjistrimit,statusi) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$_POST['emri'], $_POST['mbiemri'], $_POST['email'], $_POST['telefoni'], $_POST['data_regjistrimit'], $_POST['statusi']]);
    header('Location: members.php');
    exit;
}

// Ndryshimi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $stmt = $pdo->prepare("UPDATE members SET emri=?,mbiemri=?,email=?,telefoni=?,data_regjistrimit=?,statusi=? WHERE id=?");
    $stmt->execute([$_POST['emri'], $_POST['mbiemri'], $_POST['email'], $_POST['telefoni'], $_POST['data_regjistrimit'], $_POST['statusi'], $_POST['id']]);
    header('Location: members.php');
    exit;
}

$editMember = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editMember = $stmt->fetch();
}

$members = $pdo->query("SELECT * FROM members ORDER BY id DESC")->fetchAll();
include 'header.php';
?>

<h1>Anëtarët</h1>

<div class="form-box">
    <h3><?= $editMember ? 'Ndrysho Anëtarin' : 'Shto Anëtar të Ri' ?></h3>
    <form method="POST" action="members.php">
        <?php if ($editMember): ?>
            <input type="hidden" name="id" value="<?= $editMember['id'] ?>">
        <?php endif; ?>
        <input type="text" name="emri" placeholder="Emri" required value="<?= $editMember['emri'] ?? '' ?>">
        <input type="text" name="mbiemri" placeholder="Mbiemri" required value="<?= $editMember['mbiemri'] ?? '' ?>">
        <input type="email" name="email" placeholder="Email" value="<?= $editMember['email'] ?? '' ?>">
        <input type="text" name="telefoni" placeholder="Telefoni" value="<?= $editMember['telefoni'] ?? '' ?>">
        <input type="date" name="data_regjistrimit" value="<?= $editMember['data_regjistrimit'] ?? date('Y-m-d') ?>">
        <select name="statusi">
            <option value="aktiv" <?= ($editMember && $editMember['statusi']=='aktiv') ? 'selected' : '' ?>>Aktiv</option>
            <option value="joaktiv" <?= ($editMember && $editMember['statusi']=='joaktiv') ? 'selected' : '' ?>>Joaktiv</option>
        </select>
        <button type="submit" name="<?= $editMember ? 'edit' : 'add' ?>"><?= $editMember ? 'Përditëso' : 'Shto' ?></button>
        <?php if ($editMember): ?>
            <a href="members.php" style="padding:10px; text-decoration:none; color:red;">Anulo</a>
        <?php endif; ?>
    </form>
</div>

<input type="text" id="search" class="search" placeholder="🔍 Kërko anëtar...">

<table id="members-table">
    <thead>
        <tr><th>ID</th><th>Emri</th><th>Mbiemri</th><th>Email</th><th>Telefoni</th><th>Data</th><th>Statusi</th><th>Veprime</th></tr>
    </thead>
    <tbody>
    <?php foreach ($members as $m): ?>
        <tr>
            <td><?= $m['id'] ?></td>
            <td><?= htmlspecialchars($m['emri']) ?></td>
            <td><?= htmlspecialchars($m['mbiemri']) ?></td>
            <td><?= htmlspecialchars($m['email']) ?></td>
            <td><?= htmlspecialchars($m['telefoni']) ?></td>
            <td><?= $m['data_regjistrimit'] ?></td>
            <td><span class="badge <?= $m['statusi'] ?>"><?= $m['statusi'] ?></span></td>
            <td>
                <a href="members.php?edit=<?= $m['id'] ?>" class="btn-edit">📝</a>
                <a href="members.php?delete=<?= $m['id'] ?>" class="btn-delete" onclick="return confirm('Fshij këtë anëtar?')">🗑️</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>