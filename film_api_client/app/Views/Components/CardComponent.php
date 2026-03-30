<?php

namespace App\Views\Components;

class CardComponent
{

    public static function filmCard(array $film): void
    {
        $title = htmlspecialchars($film['title'] ?? '');
        $year = htmlspecialchars($film['release_year'] ?? '—');
        $cover = htmlspecialchars($film['poster_url'] ?? '');
        $desc = htmlspecialchars($film['description'] ?? '');
        $lang = htmlspecialchars($film['language'] ?? '');
        $length = htmlspecialchars($film['length'] ?? '');
        $sub = (int) ($film['subtitles'] ?? 0);
        $id = (int) ($film['id'] ?? 0);
        ?>
        <a href="/films/<?= $id ?>" class="card animate-in" id="film-card-<?= $id ?>">
            <div class="card-image">
                <?php if ($cover): ?>
                    <img src="<?= $cover ?>" alt="<?= $title ?>" loading="lazy">
                <?php else: ?>
                    <div class="no-cover">🎬</div>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <h3>
                    <?= $title ?>
                </h3>
                <div class="meta">
                    <span>📅
                        <?= $year ?>
                    </span>

                    <span>⏱️
                        <?= $length ?> min
                    </span>

                    <?php if ($lang): ?><span>🌐
                            <?= $lang ?>
                        </span>
                    <?php endif; ?>
                    <?php if ($sub): ?><span>💬 Sub</span>
                    <?php endif; ?>

                </div>
                <?php if ($desc): ?>
                    <div class="description">
                        <?= $desc ?>
                    </div>
                <?php endif; ?>
            </div>
        </a>
        <?php
    }

    /**
     * Render a person card (director).
     */
    public static function personCard(string $name, string $bio = ''): void
    {
        ?>
        <div class="card person-card animate-in">
            <div class="person-name">
                <?= htmlspecialchars($name) ?>
            </div>
            <?php if ($bio): ?>
                <div class="person-bio">
                    <?= htmlspecialchars($bio) ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Render a simple icon card (category / actor).
     */
    public static function simpleCard(string $icon, string $name, int $id, string $bio): void
    {
        ?>
        <div class="card simple-card animate-in">
            <div class="icon-circle">
                <?= $icon ?>
            </div>
            <h3>
                <?= htmlspecialchars($name) ?>
            </h3>
            <p>
                <?= $bio ?>
            </p>
            <span class="id-badge">#
                <?= $id ?>
            </span>
        </div>
        <?php
    }
}
