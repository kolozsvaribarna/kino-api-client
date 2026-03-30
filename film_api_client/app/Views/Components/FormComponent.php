<?php

namespace App\Views\Components;

class FormComponent
{
    public static function textInput(string $name, string $label, string $value = '', string $placeholder = '', string $type = 'text', string $extra = ''): void
    {
        ?>
        <div class="form-group">
            <label for="<?= $name ?>">
                <?= htmlspecialchars($label) ?>
            </label>
            <input type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>" class="form-control"
                value="<?= htmlspecialchars($value) ?>" placeholder="<?= htmlspecialchars($placeholder) ?>" <?= $extra ?>>
        </div>
        <?php
    }

    public static function textarea(string $name, string $label, string $value = '', string $placeholder = ''): void
    {
        ?>
        <div class="form-group">
            <label for="<?= $name ?>">
                <?= htmlspecialchars($label) ?>
            </label>
            <textarea id="<?= $name ?>" name="<?= $name ?>" class="form-control"
                placeholder="<?= htmlspecialchars($placeholder) ?>"><?= htmlspecialchars($value) ?></textarea>
        </div>
        <?php
    }

    public static function select(string $name, string $label, array $options, string $selected = ''): void
    {
        ?>
        <div class="form-group">
            <label for="<?= $name ?>">
                <?= htmlspecialchars($label) ?>
            </label>
            <select id="<?= $name ?>" name="<?= $name ?>" class="form-control">
                <?php foreach ($options as $val => $text): ?>
                    <option value="<?= htmlspecialchars($val) ?>" <?= $val == $selected ? 'selected' : '' ?>>
                        <?= htmlspecialchars($text) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php
    }
}
