<?php

namespace App\Story;

use App\Factory\LessonGroupFactory;
use App\Factory\MemberFactory;
use App\Factory\TeacherFactory;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

#[AsFixture(name: 'main')]
final class AppStory extends Story
{
    public function build(): void
    {
        $teacher = TeacherFactory::createOne();
        $member = MemberFactory::createOne();
        LessonGroupFactory::createOne([
            'name' => 'angielski',
            'teacher' => $teacher,
            'addMember' => $member
        ]);
    }
}
