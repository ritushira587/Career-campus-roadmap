<?php
$current_page = basename($_SERVER['SCRIPT_NAME']);
?>
<div class="sidebar" style="width: 280px; background: #fff; border-right: 1px solid rgba(0,0,0,0.06); padding: 2.5rem 1.25rem; min-height: calc(100vh - 70px); position: sticky; top: 70px; z-index: 900;">
    <style>
        .nav-item { display: flex; align-items: center; gap: 1rem; padding: 0.85rem 1.25rem; color: var(--text-dim); text-decoration: none; font-weight: 800; font-size: 0.85rem; border-radius: 12px; transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1); margin-bottom: 0.5rem; border: 1.5px solid transparent; }
        .nav-item:hover { background: rgba(37, 99, 235, 0.03); color: var(--primary); transform: translateX(5px); }
        .nav-item.active { background: var(--primary-glow); color: var(--primary); border: 1.5px solid rgba(37,99,235,0.08); }
        .nav-item i { width: 18px; height: 18px; transition: 0.3s; }
        .nav-item:hover i { transform: scale(1.1); }
        .sidebar-section { color: var(--text-muted); font-size: 0.65rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.15em; padding: 1.5rem 1.25rem 0.75rem; }
    </style>

    <div class="sidebar-section" style="padding-top: 0;">Main Command</div>
    <a href="index.php" class="nav-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
        <i data-lucide="layout-grid"></i> Dashboard
    </a>
    <a href="users.php" class="nav-item <?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
        <i data-lucide="users-round"></i> Operatives
    </a>

    <div class="sidebar-section">Knowledge Matrix</div>
    <a href="trees.php" class="nav-item <?php echo $current_page == 'trees.php' ? 'active' : ''; ?>">
        <i data-lucide="network"></i> Specializations
    </a>
    <a href="skills.php" class="nav-item <?php echo $current_page == 'skills.php' ? 'active' : ''; ?>">
        <i data-lucide="hexagon"></i> Knowledge Nodes
    </a>
    <a href="questions.php" class="nav-item <?php echo $current_page == 'questions.php' ? 'active' : ''; ?>">
        <i data-lucide="help-circle"></i> IQ Queries
    </a>

    <div class="sidebar-section">Gaming Engine</div>
    <a href="ranks.php" class="nav-item <?php echo $current_page == 'ranks.php' ? 'active' : ''; ?>">
        <i data-lucide="bar-chart-3"></i> Hierarchy
    </a>
    <a href="badges.php" class="nav-item <?php echo $current_page == 'badges.php' ? 'active' : ''; ?>">
        <i data-lucide="medal"></i> Achievements
    </a>
    <a href="quests.php" class="nav-item <?php echo $current_page == 'quests.php' ? 'active' : ''; ?>">
        <i data-lucide="flag"></i> Daily Protocols
    </a>

    <div class="sidebar-section">Infrastructure</div>
    <a href="logs.php" class="nav-item <?php echo $current_page == 'logs.php' ? 'active' : ''; ?>">
        <i data-lucide="terminal"></i> System Logs
    </a>
</div>
