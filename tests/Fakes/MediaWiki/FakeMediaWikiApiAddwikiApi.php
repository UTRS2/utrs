<?php

namespace Tests\Fakes\MediaWiki;

use Addwiki\Mediawiki\Api\Client\Action\ActionApi;
use Addwiki\Mediawiki\Api\Client\Request\Request;
use GuzzleHttp\Promise\PromiseInterface;
use RuntimeException;

class FakeMediaWikiApiAddwikiApi extends ActionApi
{
    public function __construct()
    {
        parent::__construct('https://example.invalid/w/api.php');
    }

    public function request(Request $request)
    {
        throw new RuntimeException('Not supported in this fake');
    }

    public function requestAsync(Request $request): PromiseInterface
    {
        throw new RuntimeException('Not supported in this fake');
    }
}
