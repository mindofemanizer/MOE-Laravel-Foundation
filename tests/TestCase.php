<?php

namespace Moe\Foundation\Tests;

use Moe\Auth\MoeAuthServiceProvider;
use Moe\Foundation\MoeFoundationServiceProvider;
use Moe\Profiles\MoeProfilesServiceProvider;
use Moe\Settings\MoeSettingsServiceProvider;

class TestCase extends \Orchestra\Testbench\TestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            \Livewire\LivewireServiceProvider::class,
            MoeSettingsServiceProvider::class,
            MoeProfilesServiceProvider::class,
            MoeAuthServiceProvider::class,
            MoeFoundationServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        $app['config']->set('app.key', 'base64:' . base64_encode(random_bytes(32)));
        $app['config']->set('auth.providers.users.model', \Moe\Foundation\Tests\User::class);
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Setting' => \Moe\Settings\Facades\Setting::class,
            'Profile' => \Moe\Profiles\Facades\Profile::class,
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();

        if (!\Schema::hasTable('users')) {
            \Schema::create('users', function ($table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }

        $this->loadMigrationsFrom(realpath(__DIR__ . '/../vendor/moe/laravel-settings/database/migrations'));
        $this->loadMigrationsFrom(realpath(__DIR__ . '/../vendor/moe/laravel-profiles/database/migrations'));
    }
}
