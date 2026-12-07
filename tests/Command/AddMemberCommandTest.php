<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Exception\RuntimeException;
use Zenstruck\Foundry\Test\ResetDatabase;

final class AddMemberCommandTest extends KernelTestCase
{
    use ResetDatabase;
    public function testAddSuccess(){

        self::bootKernel();
        $app = new Application(self::$kernel);
        $command = $app->find('app:add-member');
        $tester = new CommandTester($command);

        $tester->execute([
            'username' => 'jacek',
            'address' => 'ul.Pokatna14',
        ]);
        $tester->assertCommandIsSuccessful();

        $output = $tester->getDisplay();
        self::assertStringContainsString('Member added', $output);
    }

    public function testAddFailury(){

        self::bootKernel();
        $app = new Application(self::$kernel);
        $command = $app->find('app:add-member');
        $tester = new CommandTester($command);

        self::expectException(RuntimeException::class);

        $tester->execute([
            'username' => 'jacek5',
        ]);
    }
}