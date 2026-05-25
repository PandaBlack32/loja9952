<?php
use App\Controller\VeiculoController;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$envPath = dirname(__DIR__) . '/.env';
$env = is_file($envPath) ? parse_ini_file($envPath) : [];

if (is_array($env)) {
    foreach ($env as $k => $v) {
        $_ENV[$k] = $v;
    }
}
$uri    = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$partes = explode('/', $uri);
$recurso = $partes[0] ?? '';
$acao    = $partes[1] ?? '';
$id      = (int)($partes[2] ?? 0);
 
$ctrl = new VeiculoController();
 
match("$recurso/$acao") {
    '/'          => $ctrl->catalogo(),
    'veiculo/detalhe' => $ctrl->detalhe($id),
    default      => $ctrl->catalogo(),
};
