<?php

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'URL Shortener - Simple & Fast',
            'description' => 'Shorten your long links in seconds.'
        ];

        $this->view('home/index', $data);
    }
}
