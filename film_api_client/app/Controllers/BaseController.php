<?php

namespace App\Controllers;

use App\Http\ApiClient;
use App\Views\Layout\LayoutView;

abstract class BaseController
{
    protected ApiClient $api;
    protected ?string $user;

    public function __construct()
    {
        $this->api = new ApiClient();
        $this->user = $_SESSION['logged_in_user'] ?? null;
    }

    protected function isLoggedIn(): bool
    {
        return $this->user !== null;
    }

    protected function flash(string $type, string $msg): void
    {
        $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
    }

    protected function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }

    protected function view(string $title, callable $content): void
    {
        LayoutView::renderStart($title);
        $content();
        LayoutView::renderEnd();
    }
}
