<?php

namespace App\Tests\Controller;

use App\Factory\MemberFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

final class MainControllerTest extends WebTestCase
{
    use Factories, ResetDatabase;
    public function testIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        // test
        // MemberFactory::createOne();

        self::assertResponseIsSuccessful();
    }
}
