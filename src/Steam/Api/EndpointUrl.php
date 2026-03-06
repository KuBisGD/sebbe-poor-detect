<?php

declare(strict_types=1);

namespace Ewn\SebbePoorDetect\Steam\Api;

enum EndpointUrl: string
{
    case STEAM_API = 'https://api.steampowered.com/';
    case STEAM_STORE_API = 'https://store.steampowered.com/api/';
    /**
     * Expects steamid param with users id.
     */
    case WISH_LIST = self::STEAM_API->value . 'IWishlistService/GetWishlist/v1/';

    /**
     * Expects appids param with game id.
     */
    case GAME_STORE_PAGE = self::STEAM_STORE_API->value . 'appdetails/';
}

