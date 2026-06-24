<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;

class TestAuth extends TestCase
{
    private $authService;
    private $authRepository;
    private $connection;

    protected function setUp(): void
    {
        $this->connection = $this->createMock(Connection::class);
        $this->authRepository = $this->createMock(AuthRepository::class);
        $this->authService = new AuthService($this->authRepository);

        $this->connection->expects($this->any())
            ->method('connect')
            ->willReturn(true);

        $this->connection->expects($this->any())
            ->method('fetchAllAssociative')
            ->willReturn([
                ['id' => 1, 'username' => 'testuser', 'password' => 'testpassword'],
            ]);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('login')
            ->with($username, $password)
            ->willReturn(true);

        $this->authService->login($username, $password);

        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'wrongpassword';

        $this->authRepository->expects($this->once())
            ->method('login')
            ->with($username, $password)
            ->willReturn(false);

        $this->authService->login($username, $password);

        $this->assertFalse($this->authService->isLoggedIn());
    }

    public function testRegisterSuccess()
    {
        $username = 'newuser';
        $password = 'newpassword';

        $this->authRepository->expects($this->once())
            ->method('register')
            ->with($username, $password)
            ->willReturn(true);

        $this->authService->register($username, $password);

        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testRegisterFailure()
    {
        $username = 'newuser';
        $password = 'newpassword';

        $this->authRepository->expects($this->once())
            ->method('register')
            ->with($username, $password)
            ->willReturn(false);

        $this->authService->register($username, $password);

        $this->assertFalse($this->authService->isLoggedIn());
    }
}


This test file covers the following scenarios:

*   `testLoginSuccess`: Tests that the `login` method of the `AuthService` class returns `true` when the provided credentials are correct.
*   `testLoginFailure`: Tests that the `login` method of the `AuthService` class returns `false` when the provided credentials are incorrect.
*   `testRegisterSuccess`: Tests that the `register` method of the `AuthService` class returns `true` when the provided credentials are valid and a new user is created.
*   `testRegisterFailure`: Tests that the `register` method of the `AuthService` class returns `false` when the provided credentials are invalid or a new user cannot be created.

Note that this is a basic example and you may need to adjust it to fit your specific use case. Additionally, you should replace the `createMock` method with your own mocking library if you're using a different one.