<?php

namespace App\Views\Directors;

use App\Views\Components\CardComponent;

class ListView
{
    public static function render(array $directors): void
    {
        ?>
        <div class="page-header animate-in">
            <div>
                <h1>Directors</h1>
                <p>Meet the visionaries behind the lens</p>
            </div>
        </div>

        <?php if (empty($directors)): ?>
            <div class="empty-state animate-in">
                <p>No directors found.</p>
            </div>
        <?php else: ?>
            <div class="card-grid">
                <?php foreach ($directors as $d): ?>
                    <?php CardComponent::personCard(
                        trim(($d['first_name'] ?? '') . ' ' . ($d['last_name'] ?? '')),
                        $d['bio'] ?? ''
                    ); ?>
                <?php endforeach; ?>
            </div>
        <?php endif;
    }
}
