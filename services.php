<?php
/**
 * FaridpurWebHost - Our Services Showcase Page
 */
use WHMCS\ClientArea;

define("CLIENTAREA", true);
require __DIR__ . '/init.php';

$ca = new ClientArea();
$ca->setPageTitle("Our Services - Web Development, Software, WHMCS & IT Solutions");
$ca->addToBreadCrumb('index.php', 'Home');
$ca->addToBreadCrumb('services.php', 'Services');
$ca->initPage();

$ca->assign('templatefile', 'services');
$ca->setTemplate('services');
$ca->output();
