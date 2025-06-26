<?php
echo $_SERVER['HTTP_ORIGIN'];
use App\Controllers\ApiController;

$api = new ApiController();
$api->proxy();