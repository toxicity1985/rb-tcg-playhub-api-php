<?php

namespace Playhub\Request;

use Playhub\Contract\SearchRequestInterface;
use Symfony\Component\Validator\Constraints as Assert;
use DateTimeImmutable;

class SearchEventRequest implements SearchRequestInterface
{
    public ?DateTimeImmutable $startDateAfter = null;

    #[Assert\Type('string')]
    public ?string $name = null;

    #[Assert\Range(min: -90, max: 90)]
    public ?string $latitude = null;

    #[Assert\Range(min: -180, max: 180)]
    public ?string $longitude = null;

    #[Assert\Choice(choices: ['5', '25', '50', '100', '250'])]
    public ?string $numMiles = null;

    public function getUrlParameters(): string
    {
        $query = http_build_query([
            'name' => $this->name,
            'start_date_after' => $this->startDateAfter?->format('Y-m-d\TH:i:s.000\Z'),
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'num_miles' => $this->numMiles,
        ], '', '&', PHP_QUERY_RFC3986);

        return $query === '' ? '' : '&' . $query;
    }
}
