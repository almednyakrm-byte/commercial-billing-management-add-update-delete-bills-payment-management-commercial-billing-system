<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Services\AuthService;
use App\Repositories\UserRepository;
use App\Repositories\TokenRepository;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use App\Models\User;
use App\Models\Token;

class TestAuth extends TestCase
{
    private $authService;
    private $userRepository;
    private $tokenRepository;

    protected function setUp(): void
    {
        $this->userRepository = Mockery::mock(UserRepository::class);
        $this->tokenRepository = Mockery::mock(TokenRepository::class);
        $this->authService = new AuthService($this->userRepository, $this->tokenRepository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function testLoginSuccess()
    {
        $user = new User();
        $user->id = 1;
        $user->email = 'test@example.com';
        $user->password = 'password';

        $this->userRepository->shouldReceive('getUserByEmail')->andReturn($user);
        $this->userRepository->shouldReceive('verifyPassword')->andReturn(true);

        $token = new Token();
        $token->token = 'token123';

        $this->tokenRepository->shouldReceive('generateToken')->andReturn($token);

        $result = $this->authService->login('test@example.com', 'password');

        $this->assertEquals($token->token, $result['token']);
        $this->assertTrue($result['success']);
    }

    public function testLoginFailure()
    {
        $this->userRepository->shouldReceive('getUserByEmail')->andReturn(null);
        $result = $this->authService->login('test@example.com', 'password');

        $this->assertFalse($result['success']);
    }

    public function testRegisterSuccess()
    {
        $user = new User();
        $user->id = 1;
        $user->email = 'test@example.com';
        $user->password = 'password';

        $this->userRepository->shouldReceive('getUserByEmail')->andReturn(null);
        $this->userRepository->shouldReceive('createUser')->andReturn($user);

        $token = new Token();
        $token->token = 'token123';

        $this->tokenRepository->shouldReceive('generateToken')->andReturn($token);

        $result = $this->authService->register('test@example.com', 'password');

        $this->assertEquals($token->token, $result['token']);
        $this->assertTrue($result['success']);
    }

    public function testRegisterFailure()
    {
        $this->userRepository->shouldReceive('getUserByEmail')->andReturn(new User());
        $result = $this->authService->register('test@example.com', 'password');

        $this->assertFalse($result['success']);
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests successful login with a valid user and password.
- `testLoginFailure`: Tests failed login with an invalid user or password.
- `testRegisterSuccess`: Tests successful registration with a new user.
- `testRegisterFailure`: Tests failed registration with an existing user.

Each test method uses Mockery to mock the `UserRepository` and `TokenRepository` classes, allowing us to isolate the `AuthService` class and test its behavior in isolation.