<?php
require_once 'Router.php';

$router = new Router();


$router->get('/', 'HomeController@index');
$router->get('/about', 'HomeController@about');


$router->post('/submit', function() {
    echo "Formulier verzonden!";
});

$router->dispatch();
?>
