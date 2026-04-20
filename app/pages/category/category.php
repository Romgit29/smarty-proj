<?php

use Classes\Pages\Category;

preg_match('/(\d+)/', $_SERVER['REQUEST_URI'], $matches);
$id = (int) $matches[0];

$smarty = new Category;

if (!$smarty->checkEntityExists($id, 'categories')) {
    echo 'Not found';
    exit;
};

$smarty->setMainQuery(['id' => $id]);
$smarty->setArticlesQuery([
    'id' => $id,
    'sortType' => $_GET['sortType'] ?? null,
    'sortDirection' => $_GET['sortDirection'] ?? null,
    'page' => $_GET['page'] ?? 1
]);
$smarty->setFields([
    'page' => $_GET['page'] ?? 1,
    'id' => $id
]);

$smarty->display(__DIR__ . '/category.tpl');
