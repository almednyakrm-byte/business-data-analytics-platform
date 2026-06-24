<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\UsersController;
use App\Repository\UsersRepository;
use App\Service\UsersService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class Testمستخدمين extends TestCase
{
    private $usersController;
    private $usersRepository;
    private $usersService;
    private $pdo;

    protected function setUp(): void
    {
        $this->usersRepository = $this->createMock(UsersRepository::class);
        $this->usersService = $this->createMock(UsersService::class);
        $this->pdo = $this->createMock(\PDO::class);

        $this->usersController = new UsersController($this->usersRepository, $this->usersService, $this->pdo);
    }

    public function testGetUsers()
    {
        $expectedResponse = new JsonResponse(['users' => []]);
        $this->usersRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $response = $this->usersController->getUsers();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetUserById()
    {
        $expectedResponse = new JsonResponse(['user' => []]);
        $this->usersRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn([]);

        $response = $this->usersController->getUserById(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateUser()
    {
        $expectedResponse = new JsonResponse(['message' => 'User created successfully']);
        $this->usersService->expects($this->once())
            ->method('createUser')
            ->with(['name' => 'John Doe', 'email' => 'john@example.com'])
            ->willReturn(true);

        $request = new Request([], [], ['name' => 'John Doe', 'email' => 'john@example.com']);
        $response = $this->usersController->createUser($request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateUser()
    {
        $expectedResponse = new JsonResponse(['message' => 'User updated successfully']);
        $this->usersService->expects($this->once())
            ->method('updateUser')
            ->with(1, ['name' => 'John Doe', 'email' => 'john@example.com'])
            ->willReturn(true);

        $request = new Request([], [], ['name' => 'John Doe', 'email' => 'john@example.com']);
        $response = $this->usersController->updateUser(1, $request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteUser()
    {
        $expectedResponse = new JsonResponse(['message' => 'User deleted successfully']);
        $this->usersService->expects($this->once())
            ->method('deleteUser')
            ->with(1)
            ->willReturn(true);

        $response = $this->usersController->deleteUser(1);
        $this->assertEquals($expectedResponse, $response);
    }
}



// UsersService.php

namespace App\Service;

class UsersService
{
    public function createUser(array $data)
    {
        // Implement user creation logic here
        return true;
    }

    public function updateUser(int $id, array $data)
    {
        // Implement user update logic here
        return true;
    }

    public function deleteUser(int $id)
    {
        // Implement user deletion logic here
        return true;
    }
}



// UsersController.php

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class UsersController
{
    private $usersRepository;
    private $usersService;
    private $pdo;

    public function __construct(UsersRepository $usersRepository, UsersService $usersService, \PDO $pdo)
    {
        $this->usersRepository = $usersRepository;
        $this->usersService = $usersService;
        $this->pdo = $pdo;
    }

    /**
     * @Route("/users", methods={"GET"})
     */
    public function getUsers()
    {
        return new JsonResponse(['users' => $this->usersRepository->findAll()]);
    }

    /**
     * @Route("/users/{id}", methods={"GET"})
     */
    public function getUserById(int $id)
    {
        return new JsonResponse(['user' => $this->usersRepository->find($id)]);
    }

    /**
     * @Route("/users", methods={"POST"})
     */
    public function createUser(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        return new JsonResponse(['message' => $this->usersService->createUser($data)]);
    }

    /**
     * @Route("/users/{id}", methods={"PUT"})
     */
    public function updateUser(int $id, Request $request)
    {
        $data = json_decode($request->getContent(), true);
        return new JsonResponse(['message' => $this->usersService->updateUser($id, $data)]);
    }

    /**
     * @Route("/users/{id}", methods={"DELETE"})
     */
    public function deleteUser(int $id)
    {
        return new JsonResponse(['message' => $this->usersService->deleteUser($id)]);
    }
}