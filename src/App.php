<?php
declare(strict_types=1);

class App
{
    private $request;
    private $renderer;

    public function __construct(Request $req, Renderer $renderer)
    {
        $this->request = $req;
        $this->renderer = $renderer;
    }

    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === 'POST') {
            $this->handlePost();
        } else {
            $this->handleGet();
        }
    }

    private function handlePost(): void
    {
        $validation = $this->request->validate();
        $errors = $validation['errors'];
        $data = $validation['data'];

        if (count($errors) > 0) {
            $_SESSION['errors'] = $errors;
            $_SESSION['previous_input'] = $_POST;
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $generator = new RandomGenerator(
            $data['n'],
            $data['min'],
            $data['max']
        );

        $numbers = $generator->generate();
        $stats = [
            'sum' => $generator->getSum(),
            'average' => $generator->getAverage(),
            'min' => $generator->getMin(),
            'max' => $generator->getMax()
        ];

        $_SESSION['results'] = [
            'numbers' => $numbers,
            'stats' => $stats,
            'input' => $data
        ];
        $_SESSION['previous_input'] = $data;

        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    private function handleGet(): void
    {
        $errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
        $results = isset($_SESSION['results']) ? $_SESSION['results'] : [];
        $previousInput = isset($_SESSION['previous_input']) ? $_SESSION['previous_input'] : [];

        unset($_SESSION['errors']);
        unset($_SESSION['results']);

        echo '<!DOCTYPE html>';
        echo '<html lang="es">';
        echo '<head>';
        echo '<meta charset="UTF-8">';
        echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
        echo '<title>Generador de Números Aleatorios</title>';
        echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">';
        echo '</head>';
        echo '<body class="bg-light">';
        echo '<div class="container py-5">';
        echo '<div class="row justify-content-center">';
        echo '<div class="col-md-8">';
        echo '<div class="card shadow-sm">';
        echo '<div class="card-body">';
        echo '<h1 class="card-title text-center mb-4">Generador de Números Aleatorios</h1>';

        echo $this->renderer->renderForm([
            'errors' => $errors,
            'previous_input' => $previousInput
        ]);

        if (count($results) > 0) {
            echo $this->renderer->renderResults(
                $results['numbers'],
                $results['stats'],
                $results['input']
            );
        }

        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>';
        echo '</body>';
        echo '</html>';
    }
}
