<?php

namespace Playhub\tests\units\Api;

use atoum;
use Playhub\Exception\InvalidSearchEventRequestException;
use Playhub\Request\SearchEventRequest;

class PlayhubEvent extends atoum
{
    public function testSearchThrowsOnInvalidRequest()
    {
        $this
            ->given(
                $request = new SearchEventRequest(),
                $request->numMiles = '7'
            )
            ->then
                ->exception(fn() => \Playhub\Api\PlayhubEvent::search($request))
                    ->isInstanceOf(InvalidSearchEventRequestException::class)
                ->array($this->exception->getErrors())
                    ->hasSize(1)
        ;
    }
}
