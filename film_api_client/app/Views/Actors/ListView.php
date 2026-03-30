<?php

namespace App\Views\Actors;

use App\Views\Components\CardComponent;

class ListView
{
    public static function render(array $actors): void
    {
        ?>
        <div class="page-header animate-in">
            <div>
                <h1>Actors</h1>
                <p>The talent that brings stories to life</p>
            </div>
        </div>

        <?php if (empty($actors)): ?>
            <div class="empty-state animate-in">
                <p>No actors found.</p>
            </div>
        <?php else: ?>
            <div class="card-grid" style="grid-template-columns: repeat(2, minmax(240px, 1fr));">
                <?php foreach ($actors as $actor): ?>
                    <?php CardComponent::simpleCard('🌟', $actor['first_name'] . $actor['last_name'] ?? 'Unknown', (int) ($actor['id'] ?? 0), $actor['bio'] ?? ''); ?>
                <?php endforeach; ?>
            </div>
        <?php endif;
    }
}
