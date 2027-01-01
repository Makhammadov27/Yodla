<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Deck;
use App\Models\Stats;

class HomeController extends Controller
{
    public function index(): void
    {
        $stats = new Stats();

        $this->view('home/index', [
            'title' => 'Yodla — xorijiy so‘zlarni unutmasdan o‘rganing',
            'description' => 'Ingliz, nemis, koreys, turk, fransuz va rus tillaridagi so‘zlar. Yodla har bir so‘zni unutish arafasida qayta so‘raydi.',
            'counts' => $stats->site(),
            'languages' => $stats->languages(),
            'decks' => (new Deck())->popular(6),
        ]);
    }

    public function about(): void
    {
        $this->view('home/about', [
            'title' => 'Biz haqimizda',
            'description' => 'Yodla qanday ishlaydi: oraliqli takrorlash usuli va loyiha haqida.',
        ]);
    }
}
