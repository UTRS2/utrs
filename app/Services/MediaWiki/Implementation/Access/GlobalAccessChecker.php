<?php

namespace App\Services\MediaWiki\Implementation\Access;

use App\Services\MediaWiki\Api\MediaWikiApi;
use Addwiki\Mediawiki\DataModel\User;

class GlobalAccessChecker extends BaseAccessChecker
{
    /** @var MediaWikiApi */
    private $mediaWikiApi;

    public function __construct(MediaWikiApi $mediaWikiApi)
    {
        $this->mediaWikiApi = $mediaWikiApi;
    }

    protected function getApi(): MediaWikiApi
    {
        return $this->mediaWikiApi;
    }

    protected function isBlocked(User $user, MediaWikiApi $api): bool
    {
        return false;
    }

    public function getGroupsToCheckWithoutUser(): array
    {
        return [
            'steward',
            'staff',
        ];
    }

    protected function fetchGroups(User $user): array
    {
        $groups = $this
            ->getApi()
            ->getMediaWikiExtras()
            ->getGlobalGroupMembership($user->getName());

        // The local staff permission corresponds to the wmf-legal global group.
        $groups = array_diff($groups, ['staff']);
        if (in_array('wmf-legal', $groups, true)) {
            $groups[] = 'staff';
        }

        return $groups;
    }
}