<?php

namespace App\Views\Auth;

use App\Views\Components\FormComponent;

class LoginView
{
    public static function render(): void
    {
        $user = $_SESSION['logged_in_user'] ?? null;

        if ($user) {
            echo '<div class="alert alert-info animate-in">You are already logged in as <strong>'
                . htmlspecialchars($user) . '</strong>.</div>';
            echo '<a href="/films" class="btn btn-primary">Go to Films →</a>';
            return;
        }
        ?>
        <div class="page-header animate-in">
            <div>
                <h1>🔑 Login</h1>
                <p>Sign in to manage films</p>
            </div>
        </div>

        <div class="form-card animate-in" style="animation-delay:.06s; max-width: 420px;">
            <form method="POST" action="/login">
                <?php FormComponent::textInput('username', 'Username', '', 'Enter your username', 'text', 'required autofocus'); ?>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" style="width:100%">🔓 Sign In</button>
                </div>
            </form>
        </div>
        <?php
    }
}
