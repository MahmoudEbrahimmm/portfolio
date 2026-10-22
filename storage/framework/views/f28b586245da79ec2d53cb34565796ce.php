<?php
    $name = strtolower(trim($tool->name));
    $icon = 'fas fa-code text-primary';
    $tag = 'Skill';

    if (str_contains($name, 'laravel')) {
        $icon = 'fab fa-laravel text-danger';
        $tag = 'Framework';
    } elseif (str_contains($name, 'php')) {
        $icon = 'fab fa-php text-primary';
        $tag = 'Core Language';
    } elseif (str_contains($name, 'mysql')) {
        $icon = 'fas fa-database text-info';
        $tag = 'Database';
    } elseif (str_contains($name, 'script') || str_contains($name, 'js')) {
        $icon = 'fab fa-js text-warning';
        $tag = 'Frontend';
    } elseif (str_contains($name, 'html')) {
        $icon = 'fab fa-html5 text-danger';
        $tag = 'Markup';
    } elseif (str_contains($name, 'css')) {
        $icon = 'fab fa-css3-alt text-primary';
        $tag = 'Styling';
    } elseif (str_contains($name, 'bootstrap')) {
        $icon = 'fab fa-bootstrap text-purple';
        $tag = 'UI Framework';
    } elseif (str_contains($name, 'git')) {
        $icon = 'fab fa-git-alt text-orange';
        $tag = 'Version Control';
    } elseif (str_contains($name, 'api')) {
        $icon = 'fas fa-network-wired text-success';
        $tag = 'Integration';
    } elseif (str_contains($name, 'oop')) {
        $icon = 'fas fa-cubes text-info';
        $tag = 'Architecture';
    } elseif (str_contains($name, 'mvc')) {
        $icon = 'fas fa-sitemap text-warning';
        $tag = 'Design Pattern';
    } elseif (str_contains($name, 'crud')) {
        $icon = 'fas fa-tasks text-success';
        $tag = 'Core Feature';
    }
?>

<div class="col-6 col-md-4 col-lg-3 mb-3">
    <div class="skill-card">
        <div class="skill-card-icon">
            <i class="<?php echo e($icon); ?> fa-2x"></i>
        </div>
        <div class="skill-card-content">
            <h5 class="skill-name mb-1"><?php echo e($tool->name); ?></h5>
            <span class="skill-category-pill"><?php echo e($tag); ?></span>
        </div>
        <div class="skill-card-glow"></div>
    </div>
</div>
<?php /**PATH /media/mahmoud/Local Disk1/Projects Laravel/portfolio/resources/views/components/tools.blade.php ENDPATH**/ ?>