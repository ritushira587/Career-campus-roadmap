<?php
// admin/includes/navbar.php
?>
<nav style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(0,0,0,0.06); padding: 0.75rem 3rem; position: sticky; top: 0; z-index: 1000; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
    <div class="logo" style="display: flex; align-items: center; gap: 0.75rem;">
        <div style="background: var(--primary); width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 16px var(--primary-glow);">
            <i data-lucide="shield-check" style="color: #fff;" size="18"></i>
        </div>
        <span style="font-weight: 900; font-size: 1.25rem; color: var(--text-main); letter-spacing: -0.03em;">Admin<span style="color: var(--primary);">Panel</span></span>
    </div>
    
    <div style="display: flex; align-items: center; gap: 2rem;">
         <a href="../dashboard/" style="color: var(--text-dim); text-decoration: none; font-size: 0.85rem; font-weight: 800; transition: 0.3s; display: flex; align-items: center; gap: 0.5rem;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--text-dim)'">
            <i data-lucide="external-link" size="16"></i> User Portal
         </a>
         <div style="width: 1px; height: 20px; background: rgba(0,0,0,0.06);"></div>
         <a href="../auth/logout.php" style="color: var(--text-dim); transition: 0.3s; width: 40px; height: 40px; background: #fff; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: center;" onmouseover="this.style.color='var(--danger)'; this.style.borderColor='rgba(239,68,68,0.2)'; this.style.background='rgba(239,68,68,0.02)'" onmouseout="this.style.color='var(--text-dim)'; this.style.borderColor='rgba(0,0,0,0.05)'; this.style.background='#fff'">
            <i data-lucide="log-out" size="18"></i>
         </a>
    </div>
</nav>
