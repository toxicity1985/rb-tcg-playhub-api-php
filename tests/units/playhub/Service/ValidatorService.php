<?php

namespace Playhub\tests\units\Service;

use atoum;
use DateTimeImmutable;
use Playhub\Request\SearchEventRequest;

class ValidatorService extends atoum
{
    public function testEmptyRequestIsValid()
    {
        $this
            ->array(\Playhub\Service\ValidatorService::validateSearchRequest(new SearchEventRequest()))
                ->isEmpty()
        ;
    }

    public function testValidRequestHasNoErrors()
    {
        $this
            ->given(
                $request = new SearchEventRequest(),
                $request->name = 'Lorcana',
                $request->startDateAfter = new DateTimeImmutable(),
                $request->latitude = '50.85',
                $request->longitude = '-4.35',
                $request->numMiles = '100'
            )
            ->then
                ->array(\Playhub\Service\ValidatorService::validateSearchRequest($request))
                    ->isEmpty()
        ;
    }

    /**
     * @dataProvider invalidRequestProvider
     */
    public function testInvalidRequestReturnsErrors(string $property, string $value)
    {
        $this
            ->given(
                $request = new SearchEventRequest(),
                $request->$property = $value
            )
            ->then
                ->array(\Playhub\Service\ValidatorService::validateSearchRequest($request))
                    ->hasSize(1)
        ;
    }

    protected function invalidRequestProvider(): array
    {
        return [
            ['latitude', 'abc'],
            ['latitude', '90.1'],
            ['longitude', 'abc'],
            ['longitude', '-180.5'],
            ['numMiles', '7'],
            ['numMiles', 'abc'],
        ];
    }

    public function testErrorsAreAccumulated()
    {
        $this
            ->given(
                $request = new SearchEventRequest(),
                $request->latitude = '100',
                $request->longitude = '200',
                $request->numMiles = '1'
            )
            ->then
                ->array(\Playhub\Service\ValidatorService::validateSearchRequest($request))
                    ->hasSize(3)
        ;
    }
}
