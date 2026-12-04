<?php

namespace Tests\Fakes\MediaWiki\Factories;

use Addwiki\Mediawiki\Api\Service\UserGetter;
use Addwiki\Mediawiki\DataModel\User;
use Tests\Fakes\MediaWiki\FakeMediaWikiApi;

class FakeUserGetter extends UserGetter
{
    private $fakeApi;

    public function __construct(FakeMediaWikiApi $api)
    {
        parent::__construct($api->getAddwikiMediaWikiApi());
        $this->fakeApi = $api;
    }

    public function getFromUsername(string $username): User
    {
        $user = $this->fakeApi->getRepository()->getFakeUser($this->fakeApi->getWikiName(), $username);
        if ($user === null) {
            return new User($username, 0, 0, null, ['groups' => [], 'implicitgroups' => []], [], '');
        }

        return new User(
            $user['name'],
            $user['userid'],
            $user['editcount'],
            $user['registration'],
            ['groups' => $user['groups'], 'implicitgroups' => $user['implicitgroups']],
            $user['rights'],
            $user['gender']
        );
    }
}
