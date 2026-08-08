<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;

class ContactController extends Controller
{
    /**
     * Show contact page
     */
    public function index(): void
    {
        $this->view('contact/index', [
            'title'       => 'Contact Us',
            'description' => 'Get in touch with Blackburn Business Academy. We are here to help.',
            'page'        => 'contact',
        ]);
    }

    /**
     * Handle contact form submission
     */
    public function send(): void
    {
        $data = $this->request->all();

        /* Validate */
        $v = new Validator($data);
        $v->required('name')
          ->required('email')
          ->email('email')
          ->required('subject')
          ->required('message')
          ->min('message', 20);

        if ($v->fails()) {
            Session::flash('error', array_values($v->errors())[0][0]);
            Session::oldInput($data);
            $this->redirect(BASE_URL . '/contact');
            return;
        }

        /*
         * TODO: wire up EmailService to actually send the message.
         * For now we just flash a success message so the flow works.
         */
        Session::flash('success', 'Thank you! Your message has been received. We will reply within 24 hours.');
        $this->redirect(BASE_URL . '/contact');
    }
}
