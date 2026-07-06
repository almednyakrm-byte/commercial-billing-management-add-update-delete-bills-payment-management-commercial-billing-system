<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\عملاءController;
use App\Repository\عملاءRepository;
use Doctrine\DBAL\DriverManager;
use PHPUnit\Framework\MockObject\MockObject;

class Testعملاء extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = DriverManager::getConnection([
            'dbname' => 'test',
            'user' => 'root',
            'password' => '',
            'host' => 'localhost',
            'driver' => 'pdo_mysql',
        ]);

        $this->repository = $this->createMock(عملاءRepository::class);
        $this->controller = new عملاءController($this->repository);
    }

    public function testGetAll()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Customer 1'],
                ['id' => 2, 'name' => 'Customer 2'],
            ]);

        $response = $this->controller->getAll();
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Customer 1'], $response->getBody()->getContents());
    }

    public function testGetOne()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Customer 1']);

        $response = $this->controller->getOne(1);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Customer 1'], $response->getBody()->getContents());
    }

    public function testCreate()
    {
        $this->repository->expects($this->once())
            ->method('create')
            ->with(['name' => 'Customer 1'])
            ->willReturn(['id' => 1, 'name' => 'Customer 1']);

        $response = $this->controller->create(['name' => 'Customer 1']);
        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Customer 1'], $response->getBody()->getContents());
    }

    public function testUpdate()
    {
        $this->repository->expects($this->once())
            ->method('update')
            ->with(1, ['name' => 'Customer 1'])
            ->willReturn(['id' => 1, 'name' => 'Customer 1']);

        $response = $this->controller->update(1, ['name' => 'Customer 1']);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Customer 1'], $response->getBody()->getContents());
    }

    public function testDelete()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1);

        $response = $this->controller->delete(1);
        $this->assertEquals(204, $response->getStatusCode());
    }
}