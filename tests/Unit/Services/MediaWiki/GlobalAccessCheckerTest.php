<?php

namespace Tests\Unit\Services\MediaWiki;

use PHPUnit\Framework\TestCase;
use Tests\Fakes\MediaWiki\FakeMediaWikiRepository;

class GlobalAccessCheckerTest extends TestCase
{
    public function test_global_groups_map_to_local_permissions()
    {
        $repository = new FakeMediaWikiRepository();
        $checker = $repository->getWikiAccessChecker('global');

        $legal = $repository->addFakeUser('global', ['rights' => ['wmf-legal']]);
        $oldStaff = $repository->addFakeUser('global', ['rights' => ['staff']]);
        $steward = $repository->addFakeUser('global', ['rights' => ['steward']]);
        $both = $repository->addFakeUser('global', ['rights' => ['steward', 'staff', 'wmf-legal']]);

        $this->assertEqualsCanonicalizing(['staff', 'user'], array_values($checker->getUserGroups($legal['name'])));
        $this->assertSame([], $checker->getUserGroups($oldStaff['name']));
        $this->assertEqualsCanonicalizing(['steward', 'user'], array_values($checker->getUserGroups($steward['name'])));
        $this->assertEqualsCanonicalizing(['steward', 'staff', 'user'], array_values($checker->getUserGroups($both['name'])));
        $this->assertSame([], $checker->getUserGroups('Missing user'));
        $this->assertSame(['steward', 'staff', 'user'], $checker->getGroupsToCheck());
    }
}
