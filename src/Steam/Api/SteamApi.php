<?php

declare(strict_types=1);

namespace Ewn\SebbePoorDetect\Steam\Api;

use Ewn\SebbePoorDetect\Steam\User;

abstract class SteamApi
{
    public static function getWishlist(User $user): array
    {
        $endpoint = new Endpoint(EndpointUrl::WISH_LIST);
        $endpoint->addParams(['steamid' => $user->steamId]);
        $respone = $endpoint->fetch();
        $array = json_decode($respone, associative: true);
        return $array;
    }
}