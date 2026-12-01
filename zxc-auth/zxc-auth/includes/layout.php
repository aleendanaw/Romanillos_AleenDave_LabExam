<?php
/** Shared split-screen layout: gradient brand panel + form panel. */

function layout_start(string $title): void
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · ZXC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="page">
    <aside class="brand-panel" aria-hidden="true">
        <div class="brand">
            <span class="brand-mark">A</span>
            <span class="brand-name">ZXC</span>
        </div>
        <span class="orb orb-1"></span>
        <span class="orb orb-2"></span>
    </aside>
    <main class="form-panel">
        <div class="form-wrap">
<?php
}

function layout_end(): void
{
    ?>
        </div>
    </main>
</div>
</body>
</html>
<?php
}
