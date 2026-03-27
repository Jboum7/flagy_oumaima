<?php

namespace App\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Request;
use Generator;
use Symfony\Component\HttpFoundation\Response;

class RouteTest extends WebTestCase
{
    #[DataProvider('routeProviderAuth')]
    public function routeAuthTest(string $uri)
    {
        $client = static::createClient();
        $client->request(Request::METHOD_GET, $uri);
        $this->assertResponseStatusCodeSame(302);
    }

    public static function routeProviderAuth(): Generator
    {
        yield ['/country'];
    }

    #[DataProvider('routeProviderPublic')]
    public function testsomethingpublic(string $uri)
    {
        $client = static::createClient();
        $client->request(Request::METHOD_GET, $uri);
        $this->assertResponseStatusCodeSame(200);
    }

    public static function routeProviderPublic(): Generator
    {
        yield ['/login'];
        yield ['/register'];
    }
}

