<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\DefaatController;
use App\Repository\DefaatRepository;
use App\Entity\Defaat;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class TestDefaat extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(DefaatRepository::class);
        $this->controller = new DefaatController($this->repository);

        $this->pdo->expects($this->any())
            ->method('prepare')
            ->willReturn($this->createMock('PDOStatement'));

        $this->pdo->expects($this->any())
            ->method('query')
            ->willReturn($this->createMock('PDOStatement'));

        $this->pdo->expects($this->any())
            ->method('exec')
            ->willReturn(1);

        $this->repository->expects($this->any())
            ->method('findAll')
            ->willReturn([$this->createMock(Defaat::class)]);

        $this->repository->expects($this->any())
            ->method('find')
            ->willReturn($this->createMock(Defaat::class));

        $this->repository->expects($this->any())
            ->method('save')
            ->willReturn($this->createMock(Defaat::class));

        $this->repository->expects($this->any())
            ->method('remove')
            ->willReturn(1);

        $this->repository->expects($this->any())
            ->method('getPDO')
            ->willReturn($this->pdo);
    }

    public function testGetAll(): void
    {
        $request = new Request();
        $request->attributes->set('method', 'GET');
        $request->attributes->set('route', 'defaat.index');

        $response = $this->controller->indexAction($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreate(): void
    {
        $request = new Request();
        $request->attributes->set('method', 'POST');
        $request->attributes->set('route', 'defaat.store');
        $request->request->set('name', 'Test Defaat');

        $response = $this->controller->storeAction($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdate(): void
    {
        $request = new Request();
        $request->attributes->set('method', 'PUT');
        $request->attributes->set('route', 'defaat.update');
        $request->request->set('name', 'Test Defaat Updated');

        $response = $this->controller->updateAction($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDelete(): void
    {
        $request = new Request();
        $request->attributes->set('method', 'DELETE');
        $request->attributes->set('route', 'defaat.destroy');
        $request->attributes->set('id', 1);

        $response = $this->controller->destroyAction($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }
}



// DefaatController.php

namespace App\Controller;

use App\Repository\DefaatRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class DefaatController
{
    private $repository;

    public function __construct(DefaatRepository $repository)
    {
        $this->repository = $repository;
    }

    public function indexAction(Request $request)
    {
        return new Response($this->repository->findAll());
    }

    public function storeAction(Request $request)
    {
        $defaat = new Defaat();
        $defaat->setName($request->request->get('name'));
        $this->repository->save($defaat);
        return new Response('', Response::HTTP_CREATED);
    }

    public function updateAction(Request $request)
    {
        $defaat = $this->repository->find($request->attributes->get('id'));
        $defaat->setName($request->request->get('name'));
        $this->repository->save($defaat);
        return new Response('', Response::HTTP_OK);
    }

    public function destroyAction(Request $request)
    {
        $this->repository->remove($request->attributes->get('id'));
        return new Response('', Response::HTTP_OK);
    }
}