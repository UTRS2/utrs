<?php

namespace Tests\Fakes\MediaWiki;

use Addwiki\Mediawiki\Api\MediawikiFactory;
use Addwiki\Mediawiki\Api\Service\UserGetter;
use Tests\Fakes\MediaWiki\Factories\FakeUserGetter;

class FakeMediaWikiApiServiceFactory extends MediawikiFactory
{
    private $fakeApi;

    public function __construct(FakeMediaWikiApi $api)
    {
        parent::__construct($api->getAddwikiMediaWikiApi());
        $this->fakeApi = $api;
    }

    public function newUserGetter(): UserGetter
    {
        return new FakeUserGetter($this->fakeApi);
    }
}
