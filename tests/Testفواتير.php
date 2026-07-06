<?php

namespace App\Tests\Controller;

use App\Controller\FatourController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestFatourController extends TestCase
{
    private $controller;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->controller = new FatourController($this->pdoMock);
    }

    public function testGetFatours()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM fatours')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->getFatours();
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostFatour()
    {
        $fatourData = [
            'name' => 'Test Fatour',
            'description' => 'This is a test fatour',
        ];

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO fatours (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->postFatour($fatourData);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutFatour()
    {
        $fatourId = 1;
        $fatourData = [
            'name' => 'Updated Test Fatour',
            'description' => 'This is an updated test fatour',
        ];

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE fatours SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->putFatour($fatourId, $fatourData);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteFatour()
    {
        $fatourId = 1;

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM fatours WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->deleteFatour($fatourId);
        $this->assertEquals(204, $response->getStatusCode());
    }
}


This test file uses PHPUnit to test the CRUD API operations on the 'فواتير' module. It uses mocked PDO statements to simulate database interactions. The tests cover GET, POST, PUT, and DELETE requests.