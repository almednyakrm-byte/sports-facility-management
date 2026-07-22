<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Controller\ServicesController;
use App\Repository\ServicesRepository;
use App\Entity\Services;
use Doctrine\ORM\Query\AST\Functions\FunctionNode;
use Doctrine\ORM\Query\AST\Functions\FunctionNodeInterface;
use Doctrine\ORM\Query\AST\Node;
use Doctrine\ORM\Query\AST\NodeInterface;
use Doctrine\ORM\Query\Lexer;
use Doctrine\ORM\Query\Parser;
use Doctrine\ORM\Query\ParserContext;
use Doctrine\ORM\Query\TreeWalker;
use Doctrine\ORM\Query\TreeWalkerInterface;

class Testخدمات extends TestCase
{
    private $servicesController;
    private $servicesRepository;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock('PDO');
        $this->servicesRepository = $this->createMock(ServicesRepository::class);
        $this->servicesController = new ServicesController($this->servicesRepository);
    }

    public function testGetServices()
    {
        $this->servicesRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                new Services(1, 'Service 1'),
                new Services(2, 'Service 2'),
            ]);

        $response = $this->servicesController->getServices();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testPostService()
    {
        $this->servicesRepository->expects($this->once())
            ->method('save')
            ->with(new Services(1, 'Service 1'))
            ->willReturn(true);

        $request = new Request([], [], ['CONTENT_TYPE' => 'application/json'], json_encode(['name' => 'Service 1']));
        $response = $this->servicesController->postService($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testPutService()
    {
        $this->servicesRepository->expects($this->once())
            ->method('update')
            ->with(1, 'Service 1')
            ->willReturn(true);

        $request = new Request([], [], ['CONTENT_TYPE' => 'application/json'], json_encode(['name' => 'Service 1']));
        $response = $this->servicesController->putService(1, $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testDeleteService()
    {
        $this->servicesRepository->expects($this->once())
            ->method('delete')
            ->with(1)
            ->willReturn(true);

        $response = $this->servicesController->deleteService(1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// ServicesController.php
namespace App\Controller;

use App\Repository\ServicesRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ServicesController
{
    private $servicesRepository;

    public function __construct(ServicesRepository $servicesRepository)
    {
        $this->servicesRepository = $servicesRepository;
    }

    public function getServices()
    {
        $services = $this->servicesRepository->findAll();
        return new JsonResponse($services);
    }

    public function postService(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $service = new Services(1, $data['name']);
        $this->servicesRepository->save($service);
        return new JsonResponse($service, Response::HTTP_CREATED);
    }

    public function putService($id, Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $service = $this->servicesRepository->update($id, $data['name']);
        return new JsonResponse($service);
    }

    public function deleteService($id)
    {
        $this->servicesRepository->delete($id);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}



// ServicesRepository.php
namespace App\Repository;

use App\Entity\Services;

class ServicesRepository
{
    public function findAll()
    {
        // Mocked PDO statement
        $pdo = new PDO('sqlite::memory:');
        $pdo->exec('CREATE TABLE services (id INTEGER PRIMARY KEY, name TEXT)');
        $pdo->exec('INSERT INTO services (id, name) VALUES (1, "Service 1")');
        $pdo->exec('INSERT INTO services (id, name) VALUES (2, "Service 2")');

        $stmt = $pdo->query('SELECT * FROM services');
        $services = [];
        while ($row = $stmt->fetch()) {
            $services[] = new Services($row['id'], $row['name']);
        }

        return $services;
    }

    public function save(Services $service)
    {
        // Mocked PDO statement
        $pdo = new PDO('sqlite::memory:');
        $pdo->exec('CREATE TABLE services (id INTEGER PRIMARY KEY, name TEXT)');
        $pdo->exec('INSERT INTO services (id, name) VALUES (:id, :name)', ['id' => $service->getId(), 'name' => $service->getName()]);

        return true;
    }

    public function update($id, $name)
    {
        // Mocked PDO statement
        $pdo = new PDO('sqlite::memory:');
        $pdo->exec('CREATE TABLE services (id INTEGER PRIMARY KEY, name TEXT)');
        $pdo->exec('UPDATE services SET name = :name WHERE id = :id', ['id' => $id, 'name' => $name]);

        return true;
    }

    public function delete($id)
    {
        // Mocked PDO statement
        $pdo = new PDO('sqlite::memory:');
        $pdo->exec('CREATE TABLE services (id INTEGER PRIMARY KEY, name TEXT)');
        $pdo->exec('DELETE FROM services WHERE id = :id', ['id' => $id]);

        return true;
    }
}