<?php

namespace App\Views\Films;

use App\Views\Components\CardComponent;

class ListView
{
    public static function render(array $films): void
    {
        ?>
        <div class="page-header animate-in">
            <div>
                <h1>Films</h1>
                <p></p>
            </div>
            <a href="/films/create" class="btn btn-primary">+ Add Film</a>
        </div>

        <?php if (empty($films)): ?>
            <div class="empty-state animate-in">
                <p>No films found. Be the first to add one!</p>
            </div>
        <?php else: ?>
            <div class="card-grid">
                <?php foreach ($films as $film): ?>
                    <?php CardComponent::filmCard($film); ?>
                <?php endforeach; ?>
            </div>
        <?php endif;
    }
}
