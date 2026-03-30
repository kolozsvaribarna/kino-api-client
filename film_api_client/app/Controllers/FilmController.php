<?php

namespace App\Controllers;

use App\Views\Films\ListView;
use App\Views\Films\DetailView;
use App\Views\Films\FormView;

class FilmController extends BaseController
{
    /** GET /films */
    public function index(): void
    {
        $response = $this->api->get('/films');
        $films = $response['data'] ?? [];

        $this->view('Films', function () use ($films) {
            ListView::render($films, $this->isLoggedIn());
        });
    }

    /** GET /films/{id} */
    public function show(string $id): void
    {
        $response = $this->api->get("/films/$id");
        $film = $response['data'] ?? [];

        if (empty($film) || isset($film['error'])) {
            $this->flash('danger', 'Film not found.');
            $this->redirect('/films');
        }

        $this->view($film['title'] ?? 'Film', function () use ($film) {
            DetailView::render($film, $this->isLoggedIn());
        });
    }

    /** GET /films/create */
    public function create(): void
    {
        /*if (!$this->isLoggedIn()) {
            $this->flash('danger', 'Please log in first.');
            $this->redirect('/login');
        }*/

        $this->view('New Film', function () {
            FormView::render([], false);
        });
    }

    /** GET /films/{id}/edit */
    public function edit(string $id): void
    {
        /*if (!$this->isLoggedIn()) {
            $this->flash('danger', 'Please log in first.');
            $this->redirect('/login');
        }*/

        $response = $this->api->get("/films/$id");
        $film = $response['data'] ?? [];

        $this->view('Edit Film', function () use ($film) {
            FormView::render($film, true);
        });
    }

    /** POST /films/store */
    public function store(): void
    {
        /*if (!$this->isLoggedIn()) {
            $this->flash('danger', 'Unauthorized.');
            $this->redirect('/login');
        }*/

        $data = $this->getFilmData();
        $result = $this->api->post('/films', $data);

        if (($result['code'] ?? 0) === 201) {
            $this->flash('success', 'Film created!');
        } else {
            $this->flash('danger', 'Failed to create film: ' . ($result['data']['error'] ?? 'Unknown error'));
        }

        $this->redirect('/films');
    }

    /** POST /films/{id}/update */
    public function update(string $id): void
    {
        /*if (!$this->isLoggedIn()) {
            $this->flash('danger', 'Unauthorized.');
            $this->redirect('/login');
        }*/

        $data = $this->getFilmData();
        $result = $this->api->patch("/films/$id", $data);

        if (($result['code'] ?? 0) === 200) {
            $this->flash('success', 'Film updated!');
        } else {
            $this->flash('danger', 'Failed to update film.');
        }

        $this->redirect("/films/$id");
    }

    /** POST /films/{id}/delete */
    public function destroy(string $id): void
    {
        /*if (!$this->isLoggedIn()) {
            $this->flash('danger', 'Unauthorized.');
            $this->redirect('/login');
        }*/

        $result = $this->api->delete("/films/$id");

        if (($result['code'] ?? 0) === 200) {
            $this->flash('success', 'Film deleted.');
        } else {
            $this->flash('danger', 'Failed to delete film.');
        }

        $this->redirect('/films');
    }

    private function getFilmData(): array
    {
        return [
            'title' => $_POST['title'] ?? '',
            'subtitles' => (int) ($_POST['subtitles'] ?? 0),
            'length' => (int) ($_POST['length'] ?? 0),
            'release_year' => (int) ($_POST['release_year'] ?? date('Y')),
            'poster_url' => $_POST['poster_url'] ?? '',
            'language' => $_POST['language'] ?? '',
        ];
    }
}
