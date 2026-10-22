/*!
    * Start Bootstrap - SB Admin v7.0.7 (https://startbootstrap.com/template/sb-admin)
    * Copyright 2013-2023 Start Bootstrap
    * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-sb-admin/blob/master/LICENSE)
    */
// 
// Scripts
// 

window.addEventListener('DOMContentLoaded', event => {

    // Toggle the side navigation
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', event => {
            event.preventDefault();
            event.stopPropagation();
            document.body.classList.toggle('sb-sidenav-toggled');
        });
    }

    // Close sidebar on mobile when clicking backdrop or outside nav
    document.addEventListener('click', event => {
        if (window.innerWidth < 992 && document.body.classList.contains('sb-sidenav-toggled')) {
            const isClickInsideNav = event.target.closest('#layoutSidenav_nav');
            const isClickToggle = event.target.closest('#sidebarToggle');
            if (!isClickInsideNav && !isClickToggle) {
                document.body.classList.remove('sb-sidenav-toggled');
            }
        }
    });

    // Close sidebar on mobile when clicking any link
    const navLinks = document.querySelectorAll('#layoutSidenav_nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) {
                document.body.classList.remove('sb-sidenav-toggled');
            }
        });
    });

    // Close on Escape key
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && document.body.classList.contains('sb-sidenav-toggled')) {
            document.body.classList.remove('sb-sidenav-toggled');
        }
    });

    // On resize: ensure clean closed state on mobile
    function handleSidebarResize() {
        if (window.innerWidth < 992) {
            document.body.classList.remove('sb-sidenav-toggled');
        }
    }

    window.addEventListener('resize', handleSidebarResize);
    handleSidebarResize();

});
