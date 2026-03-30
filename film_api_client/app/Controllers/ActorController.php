<?php

namespace App\Controllers;

use App\Views\Actors\ListView;

class ActorController extends BaseController
{
    /** GET /stars */
    public function index(): void
    {
        $response = $this->api->get('/actors');
        $actors = $response['data'] ?? [];

        $this->view('Actors', function () use ($actors) {
            ListView::render($actors);
        });
    }
}
