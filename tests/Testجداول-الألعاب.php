<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Controller\TablesController;
use App\Repository\TablesRepository;
use App\Entity\Tables;

class Testجداول-الألعاب extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(TablesRepository::class);
        $this->entityManager = $this->createMock(\Doctrine\ORM\EntityManagerInterface::class);
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->controller = new TablesController($this->entityManager);
    }

    public function testGetAllTables(): void
    {
        $expectedResponse = ['tables' => []];
        $this->repository->method('findAll')->willReturn([]);
        $response = $this->controller->getAllTables();
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testGetTable(): void
    {
        $table = new Tables();
        $table->setId(1);
        $table->setName('Table 1');
        $this->repository->method('find')->with(1)->willReturn($table);
        $response = $this->controller->getTable(1);
        $this->assertEquals(['table' => $table], $response->toArray());
    }

    public function testGetTableNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->method('find')->with(1)->willReturn(null);
        $this->controller->getTable(1);
    }

    public function testCreateTable(): void
    {
        $table = new Tables();
        $table->setName('Table 1');
        $this->repository->method('save')->with($table)->willReturn($table);
        $request = new Request();
        $request->request->set('name', 'Table 1');
        $response = $this->controller->createTable($request);
        $this->assertEquals(['table' => $table], $response->toArray());
    }

    public function testUpdateTable(): void
    {
        $table = new Tables();
        $table->setId(1);
        $table->setName('Table 1');
        $this->repository->method('find')->with(1)->willReturn($table);
        $this->repository->method('save')->with($table)->willReturn($table);
        $request = new Request();
        $request->request->set('name', 'Table 2');
        $response = $this->controller->updateTable(1, $request);
        $this->assertEquals(['table' => $table], $response->toArray());
    }

    public function testUpdateTableNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->method('find')->with(1)->willReturn(null);
        $request = new Request();
        $request->request->set('name', 'Table 1');
        $this->controller->updateTable(1, $request);
    }

    public function testDeleteTable(): void
    {
        $table = new Tables();
        $table->setId(1);
        $this->repository->method('find')->with(1)->willReturn($table);
        $this->repository->method('remove')->with($table)->willReturn($table);
        $response = $this->controller->deleteTable(1);
        $this->assertEquals(['message' => 'Table deleted successfully'], $response->toArray());
    }

    public function testDeleteTableNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->method('find')->with(1)->willReturn(null);
        $this->controller->deleteTable(1);
    }
}


Note: This test file assumes that the `TablesController` class has methods for CRUD operations, and that the `TablesRepository` class has methods for interacting with the database. The `Tables` entity class is also assumed to exist. The test file uses mocking to simulate the behavior of the repository and entity manager.