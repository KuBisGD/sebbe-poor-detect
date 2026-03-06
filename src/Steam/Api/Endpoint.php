<?php

declare(strict_types=1);

namespace Ewn\SebbePoorDetect\Steam\Api;

use Stringable;

final class Endpoint implements Stringable
{
    private string $url;

    private array $params = [];

    public function __construct(EndpointUrl $url)
    {
        $this->url = $url->value;
    }

    /**
     * Add params to the endpoint.
     *
     * @param array<string, string> $params
     * @return void
     */
    public function addParams(array $params): void
    {
        foreach ($params as $key => $value) {
            $this->params[$key] = $value;
        }
    }

    public function fetch(): string
    {
        return file_get_contents((string) $this);
    }
    
    // #region Magic methods

    public function __toString(): string
    {
        $count = count($this->params);
        if ($count === 0) {
            return $this->url; 
        }

        $url = $this->url;
        $i = 0;
        foreach ($this->params as $key => $value) {
            $url .= match ($i) {
                0 => '?'.$key.'='.$value,
                default => '&'.$key.'='.$value,
            };
            $i++;
        }
            
        return $url;
    }

    // #endregion
}