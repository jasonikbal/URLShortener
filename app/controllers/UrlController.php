<?php

class UrlController extends Controller
{
    public function shorten()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            // Sanitize
            $long_url = filter_var($_POST['long_url'], FILTER_SANITIZE_URL);

            if (filter_var($long_url, FILTER_VALIDATE_URL)) {
                $urlModel = $this->model('UrlModel');
                $shortCode = $urlModel->makeShort($long_url);

                if ($shortCode) {
                    $data = [
                        'short_url' => BASE_URL . '/' . $shortCode,
                        'long_url' => $long_url
                    ];
                    $this->view('home/index', $data);
                } else {
                    $data = ['error' => 'Something went wrong.'];
                    $this->view('home/index', $data);
                }

            } else {
                $data = ['error' => 'Invalid URL format.'];
                $this->view('home/index', $data);
            }

        } else {
            $this->view('home/index');
        }
    }

    public function redirect($shortCode)
    {
        $urlModel = $this->model('UrlModel');
        $longUrl = $urlModel->getUrl($shortCode);

        if ($longUrl) {
            header("Location: " . $longUrl);
            exit;
        } else {
             require_once '../app/controllers/ErrorController.php';
             $error = new ErrorController();
             $error->notFound();
             exit;
        }
    }

    public function stats($shortCode = null)
    {
        if (!$shortCode) {
            header("Location: " . BASE_URL);
            exit;
        }

        $urlModel = $this->model('UrlModel');
        $data = $urlModel->getStats($shortCode);

        if ($data) {
            $viewData = [
                'title' => 'Link Statistics',
                'url_data' => $data,
                'short_url' => BASE_URL . '/' . $data->short_code
            ];
            $this->view('stats/index', $viewData);
        } else {
            // Redirect to 404
             require_once '../app/controllers/ErrorController.php';
             $error = new ErrorController();
             $error->notFound();
             exit;
        }
    }
}
