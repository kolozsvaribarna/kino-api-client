<?php

namespace App\Views\Layout;

class LayoutView
{
    public static function renderStart(string $pageTitle = ''): void
    {
        $config = require __DIR__ . '/../../../config/config.php';
        $appName = $config['app_name'] ?? 'idk man';
        $title = $pageTitle ? "$pageTitle — $appName" : $appName;
        ?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>
                <?= htmlspecialchars($title) ?>
            </title>
            <link rel="stylesheet" href="/style.css">
        </head>

        <body>
            <?php
            MenuView::render();
            echo '<main><div class="container">';

            // Flash messages
            if (!empty($_SESSION['flash'])) {
                $f = $_SESSION['flash'];
                echo '<div class="alert alert-' . htmlspecialchars($f['type']) . ' animate-in">'
                    . htmlspecialchars($f['msg']) . '</div>';
                unset($_SESSION['flash']);
            }
    }

    public static function renderEnd(): void
    {
        ?>
            </div>
            </main>

            <footer class="footer">
                <div class="container">
                    "God is dead, and we have killed him" - Harambe<br>
                    <?= date('Y') ?> - Built with pain &amp; suffering &copy;
                </div>
            </footer>
        </body>

        </html>
        <?php
    }
}
