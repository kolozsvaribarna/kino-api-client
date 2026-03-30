<?php

namespace App\Views\Layout;

class MenuView
{
    public static function render(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $links = [
            '/' => ['Films', '/films'],
            '/directors' => ['Directors', '/directors'],
            '/genres' => ['Genres', '/genres'],
            '/actors' => ['Actors', '/actors'],
        ];
        ?>
        <nav class="navbar">
            <div class="container">
                <a href="/" class="navbar-brand">Absolutes Kino</a>

                <ul class="navbar-nav">
                    <?php foreach ($links as $path => [$label, $href]): ?>
                        <li>
                            <a href="<?= $href ?>" class="<?= self::isActive($uri, $href) ? 'active' : '' ?>">
                                <?= $label ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

            </div>
        </nav>
        <?php
    }

    private static function isActive(string $uri, string $href): bool
    {
        if ($href === '/films') {
            return $uri === '/' || $uri === '/films' || str_starts_with($uri, '/films');
        }
        return str_starts_with($uri, $href);
    }
}
