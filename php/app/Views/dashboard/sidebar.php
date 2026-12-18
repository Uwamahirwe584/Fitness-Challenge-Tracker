<?php
$active = $_GET['route'] ?? 'dashboard';
$section = $_GET['section'] ?? '';
?>
<nav class="nav flex-column">
    <a class="nav-link <?= $active === 'dashboard' && $section === '' ? 'active' : '' ?>" href="index.php?route=dashboard">Dashboard</a>
    <a class="nav-link <?= $active === 'profile' ? 'active' : '' ?>" href="index.php?route=profile">My Profile</a>
    <a class="nav-link <?= $active === 'settings' ? 'active' : '' ?>" href="index.php?route=settings">Settings</a>
    <a class="nav-link <?= $active === 'dashboard' && $section === 'goals' ? 'active' : '' ?>" href="index.php?route=dashboard&amp;section=goals">Set Fitness Goals</a>
    <a class="nav-link <?= $active === 'dashboard' && $section === 'activities' ? 'active' : '' ?>" href="index.php?route=dashboard&amp;section=activities">Log Activities</a>
    <a class="nav-link <?= $active === 'dashboard' && $section === 'nutrition' ? 'active' : '' ?>" href="index.php?route=dashboard&amp;section=nutrition">Log Nutrition</a>
    <a class="nav-link <?= $active === 'reports' ? 'active' : '' ?>" href="index.php?route=reports">Generate Reports</a>
    <a class="nav-link text-danger mt-3" href="index.php?route=logout">Logout</a>
</nav>
