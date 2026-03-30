<?php

namespace App\Views\Components;

class ButtonComponent
{
    public static function primary(string $label, string $href = '#', string $extra = ''): string
    {
        return '<a href="' . htmlspecialchars($href) . '" class="btn btn-primary" ' . $extra . '>' . $label . '</a>';
    }

    public static function secondary(string $label, string $href = '#', string $extra = ''): string
    {
        return '<a href="' . htmlspecialchars($href) . '" class="btn btn-secondary" ' . $extra . '>' . $label . '</a>';
    }

    public static function danger(string $label, string $href = '#', string $extra = ''): string
    {
        return '<a href="' . htmlspecialchars($href) . '" class="btn btn-danger" ' . $extra . '>' . $label . '</a>';
    }

    public static function ghost(string $label, string $href = '#', string $extra = ''): string
    {
        return '<a href="' . htmlspecialchars($href) . '" class="btn btn-ghost btn-sm" ' . $extra . '>' . $label . '</a>';
    }
}
