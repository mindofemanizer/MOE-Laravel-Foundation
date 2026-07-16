<?php

namespace Moe\Foundation\Tests\Unit;

use Illuminate\Support\Facades\Hash;
use Moe\Foundation\Tests\TestCase;
use Moe\Foundation\Tests\User;
use Moe\Profiles\Facades\Profile;

class HasAccountTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('secret'),
        ]);
    }

    public function test_get_and_set_profile(): void
    {
        $this->user->setProfile('bio', 'Hello from trait');

        $this->assertSame('Hello from trait', $this->user->getProfile('bio'));
    }

    public function test_get_display_name_falls_back_to_name(): void
    {
        $this->assertSame('Test User', $this->user->getDisplayName());

        $this->user->setProfile('display_name', 'Display Name');

        $this->assertSame('Display Name', $this->user->getDisplayName());
    }

    public function test_get_avatar_url(): void
    {
        $this->assertNull($this->user->getAvatarUrl());

        $this->user->setProfile('avatar_url', 'https://example.com/avatar.jpg');

        $this->assertSame('https://example.com/avatar.jpg', $this->user->getAvatarUrl());
    }

    public function test_get_bio(): void
    {
        $this->assertNull($this->user->getBio());

        $this->user->setProfile('bio', 'My bio');

        $this->assertSame('My bio', $this->user->getBio());
    }

    public function test_get_all_profiles(): void
    {
        $this->user->setProfile('bio', 'Hi');
        $this->user->setProfile('display_name', 'Display');

        $all = $this->user->getAllProfiles();

        $this->assertCount(2, $all);
        $this->assertSame('Hi', $all['bio']);
        $this->assertSame('Display', $all['display_name']);
    }

    public function test_has_and_forget_profile(): void
    {
        $this->user->setProfile('temp', 'value');

        $this->assertTrue($this->user->hasProfile('temp'));

        $this->user->forgetProfile('temp');

        $this->assertFalse($this->user->hasProfile('temp'));
    }
}
