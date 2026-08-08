<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class AboutController extends Controller
{
    /**
     * About Us page
     */
    public function index(): void
    {
        $this->view('about/index', [
            'title'       => 'About Us',
            'description' => 'Learn about Blackburn Business Academy — our mission, vision, team and values.',
            'page'        => 'about',
        ]);
    }
}
