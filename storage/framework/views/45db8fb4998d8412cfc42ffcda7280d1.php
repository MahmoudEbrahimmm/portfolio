<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav flex-column py-2">

                
                <div class="sidebar-section-label">الرئيسية</div>

                <a class="sidebar-nav-link <?php echo e(request()->routeIs('dashboard.index') ? 'active' : ''); ?>"
                   href="<?php echo e(route('dashboard.index')); ?>">
                    <span class="sidebar-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </span>
                    <span class="sidebar-label">لوحة التحكم</span>
                </a>

                
                <div class="sidebar-section-label mt-1">إدارة المحتوى</div>

                <a class="sidebar-nav-link <?php echo e(request()->routeIs('dashboard.projects.*') ? 'active' : ''); ?>"
                   href="<?php echo e(route('dashboard.projects.index')); ?>">
                    <span class="sidebar-icon">
                        <i class="fa-solid fa-laptop-code"></i>
                    </span>
                    <span class="sidebar-label">المشاريع</span>
                </a>

                <a class="sidebar-nav-link <?php echo e(request()->routeIs('dashboard.tools.*') ? 'active' : ''); ?>"
                   href="<?php echo e(route('dashboard.tools.index')); ?>">
                    <span class="sidebar-icon">
                        <i class="fa-solid fa-layer-group"></i>
                    </span>
                    <span class="sidebar-label">المهارات والتقنيات</span>
                </a>

                
                <div class="sidebar-section-label mt-1">التواصل والإدارة</div>

                <a class="sidebar-nav-link <?php echo e(request()->routeIs('dashboard.contacts.*') ? 'active' : ''); ?>"
                   href="<?php echo e(route('dashboard.contacts.index')); ?>">
                    <span class="sidebar-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <span class="sidebar-label">رسائل التواصل</span>
                </a>

                <a class="sidebar-nav-link <?php echo e(request()->routeIs('dashboard.users.*') ? 'active' : ''); ?>"
                   href="<?php echo e(route('dashboard.users.index')); ?>">
                    <span class="sidebar-icon">
                        <i class="fa-solid fa-users-gear"></i>
                    </span>
                    <span class="sidebar-label">المستخدمين والأدمن</span>
                </a>

                
                <div class="sidebar-section-label mt-1">الموقع الخارجي</div>

                <a class="sidebar-nav-link sidebar-external-link"
                   href="<?php echo e(route('home')); ?>" target="_blank">
                    <span class="sidebar-icon">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </span>
                    <span class="sidebar-label">فتح البورتفوليو</span>
                    <i class="fa-solid fa-up-right-from-square sidebar-external-badge"></i>
                </a>

            </div>
        </div>

        
        <div class="sidebar-footer">
            <div class="sidebar-footer-avatar">
                <?php echo e(strtoupper(substr(Auth::user()->name ?? 'A', 0, 1))); ?>

            </div>
            <div class="sidebar-footer-info">
                <div class="sidebar-footer-name"><?php echo e(Auth::user()->name ?? 'Admin'); ?></div>
                <div class="sidebar-footer-role">مدير النظام</div>
            </div>
            <span class="sidebar-online-dot" title="متصل"></span>
        </div>
    </nav>
</div>

<style>
/* ═══════════════════════════════════════
   SIDEBAR — Premium RTL Redesign
   ═══════════════════════════════════════ */

#layoutSidenav_nav {
    width: 260px;
}
@media (max-width: 991.98px) {
    #layoutSidenav_nav {
        width: 280px;
        max-width: 85vw;
    }
}

.sb-sidenav-dark {
    background: #060f1e !important;
    border-left: 1px solid rgba(24, 146, 234, 0.12) !important;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.sb-sidenav-menu {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 0.5rem 0;
}

/* Thin scrollbar */
.sb-sidenav-menu::-webkit-scrollbar { width: 3px; }
.sb-sidenav-menu::-webkit-scrollbar-track { background: transparent; }
.sb-sidenav-menu::-webkit-scrollbar-thumb { background: rgba(24,146,234,0.25); border-radius: 10px; }

/* ── Section Labels ── */
.sidebar-section-label {
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: rgba(88, 166, 255, 0.55);
    padding: 0.85rem 1.35rem 0.35rem;
    user-select: none;
}

/* ── Nav Links ── */
.sidebar-nav-link {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    padding: 0.72rem 1rem 0.72rem 1.1rem;
    margin: 1px 0.65rem;
    border-radius: 10px;
    color: #8ba7c4 !important;
    text-decoration: none !important;
    font-size: 0.88rem;
    font-weight: 500;
    font-family: 'Cairo', sans-serif;
    transition: background 0.18s ease, color 0.18s ease, transform 0.18s ease;
    position: relative;
    cursor: pointer;
    min-height: 44px; /* good tap target */
}

.sidebar-nav-link:hover {
    background: rgba(24, 146, 234, 0.10) !important;
    color: #d4e8ff !important;
    transform: translateX(-2px);
}

.sidebar-nav-link.active {
    background: rgba(24, 146, 234, 0.16) !important;
    color: #ffffff !important;
    font-weight: 700;
    box-shadow: inset -3px 0 0 #1892EA;
}

/* ── Sidebar Icons ── */
.sidebar-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    min-width: 34px;
    border-radius: 9px;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.06);
    font-size: 0.88rem;
    color: inherit;
    transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease;
    flex-shrink: 0;
}

.sidebar-nav-link:hover .sidebar-icon {
    background: rgba(24, 146, 234, 0.18);
    border-color: rgba(24, 146, 234, 0.35);
    color: #1892EA;
}

.sidebar-nav-link.active .sidebar-icon {
    background: rgba(24, 146, 234, 0.22);
    border-color: rgba(24, 146, 234, 0.5);
    color: #56b6fc;
}

.sidebar-label {
    flex: 1;
    line-height: 1.3;
}

/* External link badge */
.sidebar-external-badge {
    font-size: 0.65rem;
    color: rgba(255,255,255,0.25);
    flex-shrink: 0;
    transition: color 0.18s;
}

.sidebar-external-link:hover .sidebar-external-badge {
    color: #1892EA;
}

/* ── Sidebar Footer ── */
.sidebar-footer {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 1.1rem;
    border-top: 1px solid rgba(24, 146, 234, 0.1);
    background: rgba(0, 0, 0, 0.2);
    margin-top: auto;
}

.sidebar-footer-avatar {
    width: 36px;
    height: 36px;
    min-width: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, #1892EA, #0d6bb8);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    font-weight: 700;
    color: #fff;
    box-shadow: 0 3px 10px rgba(24, 146, 234, 0.35);
}

.sidebar-footer-info {
    flex: 1;
    min-width: 0;
}

.sidebar-footer-name {
    font-size: 0.83rem;
    font-weight: 700;
    color: #ffffff;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sidebar-footer-role {
    font-size: 0.7rem;
    color: rgba(160, 178, 198, 0.7);
    margin-top: 1px;
}

.sidebar-online-dot {
    width: 9px;
    height: 9px;
    min-width: 9px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    animation: sidebarPulse 2.5s infinite cubic-bezier(0.66, 0, 0, 1);
}

@keyframes sidebarPulse {
    0%   { box-shadow: 0 0 0 0   rgba(16, 185, 129, 0.7); }
    70%  { box-shadow: 0 0 0 7px rgba(16, 185, 129, 0);   }
    100% { box-shadow: 0 0 0 0   rgba(16, 185, 129, 0);   }
}
</style>
<?php /**PATH /media/mahmoud/Local Disk1/Projects Laravel/portfolio/resources/views/components/slidebar.blade.php ENDPATH**/ ?>