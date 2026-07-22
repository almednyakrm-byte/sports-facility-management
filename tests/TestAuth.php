<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\Auth;
use App\Auth\User;
use App\Auth\Repository\UserRepository;
use App\Auth\Repository\UserRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockObject;

class TestAuth extends TestCase
{
    private $auth;
    private $userRepository;
    private $userRepositoryInterface;

    protected function setUp(): void
    {
        $this->userRepositoryInterface = $this->getMockBuilder(UserRepositoryInterface::class)
            ->getMock();

        $this->userRepository = $this->getMockBuilder(UserRepository::class)
            ->setConstructorArgs([$this->userRepositoryInterface])
            ->getMock();

        $this->auth = new Auth($this->userRepository);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepositoryInterface
            ->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, $password));

        $this->auth->login($username, $password);

        $this->assertTrue($this->auth->isLoggedIn());
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'wrongpassword';

        $this->userRepositoryInterface
            ->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->auth->login($username, $password);

        $this->assertFalse($this->auth->isLoggedIn());
    }

    public function testRegisterSuccess()
    {
        $username = 'newuser';
        $password = 'newpassword';

        $this->userRepositoryInterface
            ->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->userRepositoryInterface
            ->expects($this->once())
            ->method('saveUser')
            ->with(new User($username, $password));

        $this->auth->register($username, $password);

        $this->assertTrue($this->auth->isLoggedIn());
    }

    public function testRegisterFailure()
    {
        $username = 'newuser';
        $password = 'newpassword';

        $this->userRepositoryInterface
            ->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, 'existingpassword'));

        $this->auth->register($username, $password);

        $this->assertFalse($this->auth->isLoggedIn());
    }
}