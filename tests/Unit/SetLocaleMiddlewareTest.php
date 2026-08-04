<?php

use Illuminate\Http\Request;
use Moe\Foundation\Http\Middleware\SetLocale;

beforeEach(function () {
    $this->middleware = new SetLocale();
});

it('uses default locale', function () {
    $request = new Request();

    $this->middleware->handle($request, fn ($req) => response('ok'));

    expect(app()->getLocale())->toBe('id');
});

it('uses supported locale from session', function () {
    $request = new Request();
    $request->setLaravelSession($this->app['session']->driver());
    $request->getSession()->set('locale', 'en');

    $this->middleware->handle($request, fn ($req) => response('ok'));

    expect(app()->getLocale())->toBe('en');
});

it('falls back for unsupported locale', function () {
    config(['moe-foundation.locale.supported' => ['id', 'en']]);
    $request = new Request();
    $request->setLaravelSession($this->app['session']->driver());
    $request->getSession()->set('locale', 'fr');

    $this->middleware->handle($request, fn ($req) => response('ok'));

    expect(app()->getLocale())->toBe('id');
});
