<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\تحليلاتController;
use App\Repository\تحليلاتRepository;
use App\Entity\تحليلات;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use PHPUnit\Framework\MockObject\MockObject;

class Testتحليلات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(تحليلاتRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->controller = new تحليلاتController($this->repository, $this->entityManager);
    }

    public function testGetتحليلات()
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getتحليلات();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testPostتحليلات()
    {
        $data = ['name' => 'test'];
        $expectedResponse = ['data' => $data];
        $this->repository->expects($this->once())
            ->method('save')
            ->with($this->callback(function ($entity) use ($data) {
                return $entity->getName() === $data['name'];
            }));

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->postتحليلات($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testPutتحليلات()
    {
        $data = ['name' => 'test'];
        $expectedResponse = ['data' => $data];
        $this->repository->expects($this->once())
            ->method('update')
            ->with($this->callback(function ($entity) use ($data) {
                return $entity->getName() === $data['name'];
            }));

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->putتحليلات($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testDeleteتحليلات()
    {
        $expectedResponse = ['message' => 'Deleted successfully'];
        $this->repository->expects($this->once())
            ->method('delete')
            ->with($this->callback(function ($entity) {
                return true;
            }));

        $response = $this->controller->deleteتحليلات();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testGetتحليلاتById()
    {
        $id = 1;
        $expectedResponse = ['data' => new تحليلات()];
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getتحليلاتById($id);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testGetتحليلاتByIdNotFound()
    {
        $id = 1;
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);

        $this->controller->getتحليلاتById($id);
    }
}