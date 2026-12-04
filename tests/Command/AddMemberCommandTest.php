<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Bundle\FrameworkBundle\Console\Application;

final class AddMemberCommandTest extends KernelTestCase
{
    public function testAddSuccess(){

        self::bootKernel();
        $app = new Application(self::$kernel);
        $command = $app->find('app:add-member');
        $tester = new CommandTester($command);

        $tester->execute([
            'username' => 'jacek',
            'address' => 'ul. Pokatna 14',
        ]);
        $tester->assertCommandIsSuccessful();

        $output = $tester->getDisplay();
        self::assertStringContainsString('Member added', $output);

    }
}