<?php

declare(strict_types=1);

namespace Ewn\SebbePoorDetect\Steam\Store;

use Ewn\SebbePoorDetect\Steam\Api\Endpoint;
use Ewn\SebbePoorDetect\Steam\Api\EndpointUrl;
use InvalidArgumentException;
use JsonSerializable;
use stdClass;

final class GameStorePage implements JsonSerializable
{
    /**
     * Name of game.
     */
    public private(set) string $name;

    public ?string $currency {
        get {
            return $this->priceData?->currency;
        }
    }

    public ?string $priceFinalFormatted {
        get {
            return $this->priceData?->final_formatted;
        }
    }

    public ?int $priceFinal {
        get {
            return $this->priceData?->final;
        }
    }

    public ?string $priceInitialFormatted {
        get {
            return $this->priceData?->initial_formatted;
        }
    }

    public ?int $priceInitial {
        get {
            return $this->priceData?->initial;
        }
    }

    public ?int $discountPercent {
        get {
            $this->priceData?->discount_percent;
        }
    }

    private ?stdClass $priceData;

    //public function __construct(string $appids, RegionalPrice $region)
    public function __construct(array $gameData)
    {
        // $url = new Endpoint(EndpointUrl::GAME_STORE_PAGE);
        // $url->addParams(['appids' => $appids, 'cc' => $region->value]);
        // $content = json_decode($url->fetch());

        // $game = $content->{$appids};

        // if ($content !== null && $game->success === true) {
        //     $this->name = $game->data->name;
        //     if (isset($game->data->price_overview)) {
        //        $this->priceData = $game->data->price_overview; 
        //     } else {
        //         $this->priceData = null;
        //     }
            
        // } else {
        //     throw new InvalidArgumentException('Could not fetch game data from '.$appids);
        // }

        $appid = array_key_first($gameData);
        $game = $gameData[$appid];
        $this->name = $game['data']['name'];
        if (isset($game['data']['price_overview'])) {
            $this->priceData = (object) $game['data']['price_overview']; 
        } else {
            $this->priceData = null;
        }
    }
    
    public function dumpPrice(): void
    {
        var_dump($this->priceData);
    }

    // #region JsonSerializable
    
    public function jsonSerialize(): array
    {
        return [
            "name" => $this->name,
            "price" => $this->priceData,
        ];
    }

    // #endregion
}