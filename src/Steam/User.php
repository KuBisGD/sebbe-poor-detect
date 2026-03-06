<?php

declare(strict_types=1);

namespace Ewn\SebbePoorDetect\Steam;

use Ewn\SebbePoorDetect\Http\Request;
use Ewn\SebbePoorDetect\Steam\Api\Endpoint;
use Ewn\SebbePoorDetect\Steam\Api\EndpointUrl;
use Ewn\SebbePoorDetect\Steam\Store\GameStorePage;
use Ewn\SebbePoorDetect\Steam\Store\RegionalPrice;

final class User
{
    public function __construct(public private(set) string $steamId, private RegionalPrice $regionalPrice) {}

    public function getWishList(): array
    {
        $endpoint = new Endpoint(EndpointUrl::WISH_LIST);
        $endpoint->addParams(['steamid' => $this->steamId]);
        $response = $endpoint->fetch();
        $data = json_decode($response);
        $games = [];
        $request = new Request();
        
        if ($data?->response?->items) {
            foreach ($data->response->items as $gameInfo) {
                // $games[] = new GameStorePage((string) $gameInfo->appid, $this->regionalPrice);
                $url = new Endpoint(EndpointUrl::GAME_STORE_PAGE);
                $url->addParams(['appids' => $gameInfo->appid, 'cc' => $this->regionalPrice->value]);
                
                $request->bind((string) $url, [CURLOPT_RETURNTRANSFER => true]);
            }
            
            $request->execute();
            $d = $request->fetch();
            foreach ($d as $data) {
                if (is_string($data)) {
                    $dataObject = json_decode($data, associative: true);
                    $games[] = new GameStorePage($dataObject);
                }
            }

        }

        return $games;
    }
}