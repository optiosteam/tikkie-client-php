<?php
declare(strict_types=1);

namespace Tests\Optios\Tikkie\Request;

use Optios\Tikkie\Request\TransactionBase;
use PHPUnit\Framework\TestCase;

class TransactionBaseTest extends TestCase
{
    public function testTransactionBase(): void
    {
        $abstract = $this->createTransaction('test description');
        $this->assertEquals('test description', $abstract->getDescription());
    }

    public function testDescriptionException(): void
    {
        $this->expectException(\LogicException::class);
        $this->createTransaction('with a description longer than 35 characters');
    }

    public function testReferenceIdException(): void
    {
        $abstract = $this->createTransaction('valid description');

        $this->expectException(\LogicException::class);
        $abstract->setReferenceId('123@');
    }

    private function createTransaction(string $description): TransactionBase
    {
        return new class ($description) extends TransactionBase {
        };
    }
}
