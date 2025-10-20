<?php
session_start();
require_once 'rashewan-controller.php';

$controller = new RasHewanController();
$idras_hewan = $_GET['id'] ?? null;
if ($idras_hewan) {
    $controller->delete($idras_hewan);
} else {
    header("Location: index.php");
    exit;
}
