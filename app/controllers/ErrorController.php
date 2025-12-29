<?php

class ErrorController extends Controller
{
    public function notFound()
    {
        $data = [
            'title' => '404 Not Found'
        ];
        $this->view('errors/404', $data);
    }
}
