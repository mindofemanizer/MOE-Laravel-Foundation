<?php

namespace Moe\Foundation\Tests\Unit;

use Illuminate\Http\Request;
use Moe\Foundation\Http\Middleware\SetLocale;
use Moe\Foundation\Tests\TestCase;

class SetLocaleMiddlewareTest extends TestCase
{
    private SetLocale $middleware;

    protected function setUp(): void
    {
        parent::setUp();
        $this->middleware = new SetLocale();
    }

    public function test_default_locale(): void
    {
        $request = new Request();

        $this->middleware->handle($request, fn ($req) => response('ok'));

        $this->assertSame('id', app()->getLocale());
    }

    public function test_supported_locale_from_session(): void
    {
        $request = new Request();
        $request->setLaravelSession($this->app['session']->driver());
        $request->getSession()->set('locale', 'en');

        $this->middleware->handle($request, fn ($req) => response('ok'));

        $this->assertSame('en', app()->getLocale());
    }

    public function test_unsupported_locale_falls_back(): void
    {
        config(['moe-foundation.locale.supported' => ['id', 'en']]);
        $request = new Request();
        $request->setLaravelSession($this->app['session']->driver());
        $request->getSession()->set('locale', 'fr');

        $this->middleware->handle($request, fn ($req) => response('ok'));

        $this->assertSame('id', app()->getLocale());
    }
}
