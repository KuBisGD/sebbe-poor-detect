<?php

declare(strict_types=1);

use Ewn\SebbePoorDetect\Steam\Store\RegionalPrice;
use Ewn\SebbePoorDetect\Steam\User;

require_once './vendor/autoload.php';

$config = file_get_contents(__DIR__.'/config.json') |> json_decode(...);

$user = new User($config->steamid, RegionalPrice::SWEDEN);

$wl = $user->getWishList();

$data = json_encode($wl, JSON_UNESCAPED_UNICODE);

$file = fopen('./src/data/wish_list_save.json', 'w');

fwrite($file, $data);

fclose($file);