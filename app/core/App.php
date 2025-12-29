<?php

class App
{
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        // 1. Specific static routes (prioritize these)
        if (isset($url[0]) && ($url[0] == 'shorten' || $url[0] == 'stats')) {
            $this->controller = 'UrlController';
            $this->method = $url[0];
            unset($url[0]);
        }
        // 2. Check for standard controller presence
        elseif (isset($url[0]) && file_exists('../app/controllers/' . ucfirst($url[0]) . 'Controller.php')) {
            $this->controller = ucfirst($url[0]) . 'Controller';
            unset($url[0]);
        }
        // 3. Dynamic routes (Short codes)
        elseif (!empty($url[0])) {
            // Treat as short code
            $this->controller = 'UrlController';
            $this->method = 'redirect';
            $this->params = [$url[0]];
            unset($url[0]);
        }

        require_once '../app/controllers/' . $this->controller . '.php';

        // Instantiate controller
        $this->controller = new $this->controller;

        // Check for method (only if we haven't already locked it in)
        // If we are in 'redirect' mode, we shouldn't let URL overwrite method.
        // But for standard controllers we might want to.
        // The simple check exists: standard routing.

        if ($this->method != 'redirect' && $this->method != 'shorten') {
            if (isset($url[1])) {
                if (method_exists($this->controller, $url[1])) {
                    $this->method = $url[1];
                    unset($url[1]);
                }
            }
        }

        // If we didn't manually set params for redirect
        if (empty($this->params)) {
            $this->params = $url ? array_values($url) : [];
        }

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseUrl()
    {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}
