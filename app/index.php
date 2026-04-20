<?php

require_once __DIR__ . '/../vendor/autoload.php';

$route = $_SERVER['REQUEST_URI'];
if (preg_match('/^\/category\/[0-9]+(\?.+)?$/', $route)) {
    $route = 'category';
}
if (preg_match('/^\/article\/[0-9]+$/', $route)) {
    $route = 'article';
}

switch ($route) {
    case '/':
    case '':
        require __DIR__ . '/pages/home/home.php';
        break;
    case 'category':
        require __DIR__ . '/pages/category/category.php';
        break;
    case 'article':
        require __DIR__ . '/pages/article/article.php';
        break;
    default:
        echo 'Not found';
        break;
}
