<?php

use Illuminate\Support\Facades\Hash;
use Moe\Foundation\Tests\User;

beforeEach(function () {
    $this->user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('secret'),
    ]);
});

it('gets and sets profile', function () {
    $this->user->setProfile('bio', 'Hello from trait');

    expect($this->user->getProfile('bio'))->toBe('Hello from trait');
});

it('get display name falls back to name', function () {
    expect($this->user->getDisplayName())->toBe('Test User');

    $this->user->setProfile('display_name', 'Display Name');

    expect($this->user->getDisplayName())->toBe('Display Name');
});

it('gets avatar url', function () {
    expect($this->user->getAvatarUrl())->toBeNull();

    $this->user->setProfile('avatar_url', 'https://example.com/avatar.jpg');

    expect($this->user->getAvatarUrl())->toBe('https://example.com/avatar.jpg');
});

it('gets bio', function () {
    expect($this->user->getBio())->toBeNull();

    $this->user->setProfile('bio', 'My bio');

    expect($this->user->getBio())->toBe('My bio');
});

it('gets all profiles', function () {
    $this->user->setProfile('bio', 'Hi');
    $this->user->setProfile('display_name', 'Display');

    $all = $this->user->getAllProfiles();

    expect($all)->toHaveCount(2);
    expect($all['bio'])->toBe('Hi');
    expect($all['display_name'])->toBe('Display');
});

it('has and forgets profile', function () {
    $this->user->setProfile('temp', 'value');

    expect($this->user->hasProfile('temp'))->toBeTrue();

    $this->user->forgetProfile('temp');

    expect($this->user->hasProfile('temp'))->toBeFalse();
});
