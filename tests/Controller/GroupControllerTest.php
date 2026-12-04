<?php

namespace App\Tests\Controller;

use App\Factory\LessonGroupFactory;
use App\Factory\MemberFactory;
use App\Factory\TeacherFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

final class GroupControllerTest extends WebTestCase
{
    use Factories, ResetDatabase;
    public function testCheckQuantityGroups(): void
    {
        $client = static::createClient();

        $fakeTeacher = TeacherFactory::createOne();
        $fakeMember = MemberFactory::createOne();
        LessonGroupFactory::createOne([
            'name' => 'angielski',
            'teacher' => $fakeTeacher,
            'addMember' => $fakeMember
        ]);

        $crowler = $client->request('GET', '/groups');
        self::assertResponseIsSuccessful();

        // self::assertSelectorCount(1, '#table tbody tr');
        self::assertCount(1, $crowler->filter('#table tbody tr'));
    }
}
