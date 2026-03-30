<?php

namespace App\Controllers;

use App\Views\Genres\ListView;

class GenreController extends BaseController
{
    /** GET /categories */
    public function index(): void
    {
        $response = $this->api->get('/genres');
        $genres = $response['data'] ?? [];

        $this->view('Categories', function () use ($genres) {
            ListView::render($genres);
        });
    }
}
