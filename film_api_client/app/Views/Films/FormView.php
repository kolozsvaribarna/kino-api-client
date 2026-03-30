<?php

namespace App\Views\Films;

use App\Views\Components\FormComponent;

class FormView
{
    public static function render(array $film = [], bool $isEdit = false): void
    {
        $action = $isEdit ? "/films/{$film['id']}/update" : '/films/store';
        ?>
        <div class="page-header animate-in">
            <div>
                <h1>
                    <?= $isEdit ? '✏️ Edit Film' : '+ New Film' ?>
                </h1>
                <p>
                    <?= $isEdit ? 'Update the film details below' : 'Fill in the details to add a new film' ?>
                </p>
            </div>
            <a href="/films" class="btn btn-ghost btn-sm">← Back to Films</a>
        </div>

        <div class="form-card animate-in" style="animation-delay:.06s">
            <form method="POST" action="<?= $action ?>">

                <?php FormComponent::textInput('title', 'Title', $film['title'] ?? '', 'e.g. Interstellar', 'text', 'required'); ?>

                <div class="form-row">
                    <?php FormComponent::textInput('release_year', 'Release Year', $film['release_year'] ?? '', 'e.g. 2014', 'number', 'min="1888" max="2030"'); ?>
                    <?php FormComponent::textInput('length', 'Runtime', $film['length'] ?? '', '167 minutes', 'number', 'min="0" max="1000"'); ?>
                </div>

                <div class="form-row">
                    <?php FormComponent::select('subtitles', 'Subtitled', [
                        '0' => 'No',
                        '1' => 'Yes',
                    ], (string) ($film['subtitles'] ?? '0')); ?>
                    <?php FormComponent::textInput('language', 'Language', $film['language'] ?? '', 'e.g. EN', 'text', 'maxlength="2"'); ?>
                </div>

                <?php FormComponent::textInput('poster_url', 'Poster Image URL', $film['poster_url'] ?? '', 'https://...', 'url'); ?>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?= $isEdit ? '💾 Save Changes' : '+ Create Film' ?>
                    </button>
                    <a href="/films" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
        <?php
    }
}
