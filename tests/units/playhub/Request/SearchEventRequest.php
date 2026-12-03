<?php

namespace Playhub\tests\units\Request;

use atoum;
use DateTimeImmutable;

class SearchEventRequest extends atoum
{
    public function testGetUrlParametersIsEmptyByDefault()
    {
        $this
            ->given($this->newTestedInstance)
            ->then
                ->string($this->testedInstance->getUrlParameters())->isEmpty()
        ;
    }

    public function testGetUrlParametersWithAllFields()
    {
        $this
            ->given(
                $this->newTestedInstance,
                $this->testedInstance->name = 'Lorcana',
                $this->testedInstance->startDateAfter = new DateTimeImmutable('2026-01-15 10:30:00'),
                $this->testedInstance->latitude = '50.85',
                $this->testedInstance->longitude = '4.35',
                $this->testedInstance->numMiles = '25'
            )
            ->then
                ->string($this->testedInstance->getUrlParameters())
                    ->isEqualTo('&name=Lorcana&start_date_after=2026-01-15T10%3A30%3A00.000Z&latitude=50.85&longitude=4.35&num_miles=25')
        ;
    }

    public function testGetUrlParametersOnlyIncludesSetFields()
    {
        $this
            ->given(
                $this->newTestedInstance,
                $this->testedInstance->numMiles = '50'
            )
            ->then
                ->string($this->testedInstance->getUrlParameters())->isEqualTo('&num_miles=50')
        ;
    }

    public function testGetUrlParametersEncodesValues()
    {
        $this
            ->given(
                $this->newTestedInstance,
                $this->testedInstance->name = 'Lorcana & Co #1'
            )
            ->then
                ->string($this->testedInstance->getUrlParameters())->isEqualTo('&name=Lorcana%20%26%20Co%20%231')
        ;
    }
}
