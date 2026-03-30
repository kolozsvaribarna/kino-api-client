<?php

namespace App\Controllers;

use App\Views\Directors\ListView;

class DirectorController extends BaseController
{
    /** GET /directors */
    public function index(): void
    {
        $response = $this->api->get('/directors');
        $directors = $response['data'] ?? [];

        $this->view('Directors', function () use ($directors) {
            ListView::render($directors);
        });
    }
}
