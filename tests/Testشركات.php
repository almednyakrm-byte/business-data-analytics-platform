<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use PDO;

class Testشركات extends TestCase
{
    private $pdo;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testGetشركات()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([]));
        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([['id' => 1, 'name' => 'Test Company']]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('SELECT * FROM شركات'))
            ->willReturn($stmt);

        $شركاتController = new شركاتController($this->pdo);
        $result = $شركاتController->getشركات($this->request, $this->response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals([['id' => 1, 'name' => 'Test Company']], json_decode($result->getBody()->getContents(), true));
    }

    public function testPostشركات()
    {
        $data = ['name' => 'New Company'];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo($data));
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('INSERT INTO شركات (name) VALUES (:name)'))
            ->willReturn($stmt);

        $شركاتController = new شركاتController($this->pdo);
        $result = $شركاتController->postشركات($this->request, $this->response);

        $this->assertEquals(201, $result->getStatusCode());
        $this->assertEquals(['message' => 'Company created successfully'], json_decode($result->getBody()->getContents(), true));
    }

    public function testPutشركات()
    {
        $data = ['id' => 1, 'name' => 'Updated Company'];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo($data));
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('UPDATE شركات SET name = :name WHERE id = :id'))
            ->willReturn($stmt);

        $شركاتController = new شركاتController($this->pdo);
        $result = $شركاتController->putشركات($this->request, $this->response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['message' => 'Company updated successfully'], json_decode($result->getBody()->getContents(), true));
    }

    public function testDeleteشركات()
    {
        $data = ['id' => 1];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo($data));
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('DELETE FROM شركات WHERE id = :id'))
            ->willReturn($stmt);

        $شركاتController = new شركاتController($this->pdo);
        $result = $شركاتController->deleteشركات($this->request, $this->response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['message' => 'Company deleted successfully'], json_decode($result->getBody()->getContents(), true));
    }
}