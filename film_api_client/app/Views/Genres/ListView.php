<?php

namespace App\Views\Genres;

use App\Views\Components\CardComponent;

class ListView
{
    public static function render(array $genres): void
    {
        // TODO -> link icons to genre names
        $icons = ['',  '🚀', '⚔️', '😱', '🫣', '🛸', '🎭', '', '✏️', '💥', '❤️', '🔮', '😂', '🎵', '🏆', '🌍', '🎪', '🔬'];
        ?>
        <div class="page-header animate-in">
            <div>
                <h1>Genres</h1>
                <p>Explore films by genres</p>
            </div>
        </div>

        <?php if (empty($genres)): ?>
            <div class="empty-state animate-in">
                <p>No categories found.</p>
            </div>
        <?php else: ?>
            <div class="card-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
                <?php foreach ($genres as $i => $gen): ?>
                    <?php CardComponent::simpleCard($icons[$gen['id']],
                        $gen['name'] ?? 'Unknown',$gen["id"],"");
                    ?>
                <?php endforeach; ?>
            </div>
        <?php endif;
    }
}
