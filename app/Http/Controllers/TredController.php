<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TredController extends Controller
{
    public $posts = [
        [
            'id' => '1',
            'title' => 'Supporto articolato per hotend e cavi',
            'author' => 'MakerLab 3D',
            'img' => '/storage/media/supporto.jpg',
            'content' => 'Supporto modulare stampato in PETG per mantenere ordinati i cavi dell estrusore senza intralciare il movimento.'
        ],
        [
            'id' => '2',
            'title' => 'Organizer magnetico per ugelli e chiavi',
            'author' => 'AA.VV.',
            'img' => '/storage/media/ugelli.jpg',
            'content' => 'Contenitore compatto con alloggiamenti per ugelli da 0.2, 0.4, 0.6 e 0.8 mm e chiavi di manutenzione.'
        ],
        
    ];

    public function index()
    {
        return view('posts.index', ['posts' => $this->posts]);
    }

    public function show(string|int $id)
    {
        foreach ($this->posts as $post) {
            if ($id == $post['id']) {
                return view('posts.show', ['post' => $post]);
            }
        }

        abort(404);
    }
}