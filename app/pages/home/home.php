<?php

use Classes\Pages\Home;

$smarty = new Home();
$smarty->setMainQuery();
$smarty->setFields();

$smarty->display(__DIR__ . '/home.tpl');
