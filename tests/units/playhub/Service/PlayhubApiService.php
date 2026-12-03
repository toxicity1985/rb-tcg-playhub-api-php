<?php

namespace Playhub\tests\units\Service;

use atoum;
use Playhub\Request\SearchEventRequest;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;

class PlayhubApiService extends atoum
{
    /**
     * Builds a PlayhubClient mock that serves the given JSON bodies in order
     * and records the requested URLs.
     */
    private function mockClient(array $bodies, array &$requestedUrls): \mock\Playhub\HttpClient\PlayhubClient
    {
        $client = new \mock\Playhub\HttpClient\PlayhubClient(false);
        $httpClient = new MockHttpClient(array_map(fn(array $body) => new JsonMockResponse($body), $bodies), 'https://api.test');
        $this->calling($client)->request = function (string $method, string $url) use ($httpClient, &$requestedUrls) {
            $requestedUrls[] = $url;
            return $httpClient->request($method, $url);
        };

        return $client;
    }

    public function testGetEventsFollowsPagination()
    {
        $urls = [];
        $this
            ->given(
                $request = new SearchEventRequest(),
                $request->numMiles = '25',
                $client = $this->mockClient([
                    ['next' => 2, 'results' => [['id' => 1], ['id' => 2]]],
                    ['next' => null, 'results' => [['id' => 3]]],
                ], $urls),
                $this->newTestedInstance($client)
            )
            ->then
                ->array($this->testedInstance->getEvents($request))
                    ->isEqualTo([['id' => 1], ['id' => 2], ['id' => 3]])
                ->array($urls)
                    ->isEqualTo([
                        '/events?&num_miles=25&page=1',
                        '/events?&num_miles=25&page=2',
                    ])
        ;
    }

    public function testGetEventsWithNoResults()
    {
        $urls = [];
        $this
            ->given($this->newTestedInstance($this->mockClient([['next' => null, 'results' => []]], $urls)))
            ->then
                ->array($this->testedInstance->getEvents(new SearchEventRequest()))->isEmpty()
        ;
    }

    public function testGetEvent()
    {
        $urls = [];
        $this
            ->given($this->newTestedInstance($this->mockClient([['id' => 42, 'name' => 'Event']], $urls)))
            ->then
                ->array($this->testedInstance->getEvent(42))->isEqualTo(['id' => 42, 'name' => 'Event'])
                ->array($urls)->isEqualTo(['/events/42'])
        ;
    }

    public function testGetEventRegistrations()
    {
        $urls = [];
        $this
            ->given($this->newTestedInstance($this->mockClient([
                ['next' => 2, 'results' => [['id' => 1]]],
                ['next' => null, 'results' => [['id' => 2]]],
            ], $urls)))
            ->then
                ->array($this->testedInstance->getEventRegistrations(10))->isEqualTo([['id' => 1], ['id' => 2]])
                ->array($urls)->isEqualTo([
                    '/events/10/registrations?page_size=500&include_deaths=true&page=1',
                    '/events/10/registrations?page_size=500&include_deaths=true&page=2',
                ])
        ;
    }

    public function testGetEventRound()
    {
        $urls = [];
        $this
            ->given($this->newTestedInstance($this->mockClient([
                ['next' => null, 'results' => [['id' => 7]]],
            ], $urls)))
            ->then
                ->array($this->testedInstance->getEventRound(3))->isEqualTo(['matches' => [['id' => 7]]])
                ->array($urls)->isEqualTo(['/tournament-rounds/3/matches/paginated?page_size=500&page=1'])
        ;
    }

    public function testGetStandings()
    {
        $urls = [];
        $this
            ->given($this->newTestedInstance($this->mockClient([
                ['next' => 2, 'results' => [['rank' => 1]]],
                ['next' => null, 'results' => [['rank' => 2]]],
            ], $urls)))
            ->then
                ->array($this->testedInstance->getStandings(3))->isEqualTo(['standings' => [['rank' => 1], ['rank' => 2]]])
                ->array($urls)->isEqualTo([
                    '/tournament-rounds/3/standings/paginated?page_size=250&page=1',
                    '/tournament-rounds/3/standings/paginated?page_size=250&page=2',
                ])
        ;
    }

    public function testGetOldStandings()
    {
        $urls = [];
        $this
            ->given($this->newTestedInstance($this->mockClient([[['rank' => 1]]], $urls)))
            ->then
                ->array($this->testedInstance->getOldStandings(3))->isEqualTo([['rank' => 1]])
                ->array($urls)->isEqualTo(['/tournament-rounds/3/standings'])
        ;
    }
}
