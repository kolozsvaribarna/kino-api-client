<?php

namespace App\Views\Films;

class DetailView
{
    public static function render(array $film, bool $isLoggedIn): void
    {
        ?>
        <div class="page-header animate-in">
            <a href="/films" class="btn btn-ghost btn-sm">← Back to Films</a>
        </div>

        <div class="detail-layout animate-in" style="animation-delay:.05s">
            <div class="detail-poster">
                <?php if (!empty($film['poster_url'])): ?>
                    <img src="<?= htmlspecialchars($film['poster_url']) ?>" alt="<?= htmlspecialchars($film['title']) ?>">
                <?php else: ?>
                    <div class="no-cover" style="aspect-ratio:2/3">🎬</div>
                <?php endif; ?>
            </div>

            <div class="detail-content">
                <h1>
                    <?= htmlspecialchars($film['title']) ?>
                </h1>

                <div class="detail-meta">
                    <span class="tag">📅
                        <?= htmlspecialchars($film['release_year'] ?? '—') ?>
                    </span>
                    <?php if (!empty($film['language'])): ?>
                        <span class="tag">🌐
                            <?= strtoupper(htmlspecialchars($film['language'])) ?>
                        </span>
                    <?php endif; ?>
                    <?php if ($film['subtitles'] ?? false): ?>
                        <span class="tag">💬 Subtitle available</span>
                    <?php endif; ?>
                    <span class="tag">⏱️
                        <?= htmlspecialchars($film['length']) ?> min
                    </span>
                </div>

                <div class="detail-actions">
                    <a href="/films/<?= $film['id'] ?>/edit" class="btn btn-secondary">✏️ Edit</a>
                    <form method="POST" action="/films/<?= $film['id'] ?>/delete" style="display:inline"
                        onsubmit="return confirm('Delete this film?')">
                        <button type="submit" class="btn btn-danger">🗑️ Delete</button>
                    </form>
                </div>

            </div>
        </div>
        <?php
    }
}
