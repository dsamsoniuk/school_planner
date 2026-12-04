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
    public function testAddNewGroupSuccess(): void
    {
        $client = static::createClient();

        $fakeTeacher = TeacherFactory::createOne();
        $fakeMember = MemberFactory::createOne();
        $fakeMember2 = MemberFactory::createOne();

        $crowler = $client->request('GET', '/group/add');
        self::assertResponseIsSuccessful();

        $buttonSubmit = $crowler->selectButton('Submit');
        $form = $buttonSubmit->form();
        $form['lesson_group_form[name]'] = 'lekcje dodatkowe';
        $form['lesson_group_form[teacher]'] = $fakeTeacher->getId();
        $form['lesson_group_form[members]'] = [$fakeMember->getId(), $fakeMember2->getId()];

        $client->submit($form);

        self::assertResponseRedirects('/groups');
        $client->followRedirect();

        self::assertSelectorExists('.alert');
        self::assertSelectorTextContains('.alert', 'Group added');
    }
    public function testAddNewGroupFailed(): void
    {
        $client = static::createClient();

        TeacherFactory::createOne();
        MemberFactory::createOne();

        $client->request('POST', '/group/add', [
            'lesson_group_form' => [
                'name' => '',
            ]
        ]);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorExists('#lesson_group_form_name_error1');
        self::assertSelectorTextContains('#lesson_group_form_name_error1', 'This value should not be null.');
    }
}
