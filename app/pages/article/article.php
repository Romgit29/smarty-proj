<?php

use Classes\Pages\Article;

preg_match('/(\d+)/', $_SERVER['REQUEST_URI'], $matches);
$id = (int) $matches[0];

$smarty = new Article();

if (!$smarty->checkEntityExists($id, 'articles')) {
    echo 'Not found';
    exit;
};

$smarty->setMainQuery(['id' => $id]);
$smarty->setFields(['id' => $id]);

$smarty->display(__DIR__ . '/article.tpl');
