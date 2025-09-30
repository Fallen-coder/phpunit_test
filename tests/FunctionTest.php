<?php
declare(strict_types=1);
use PHPUnit\Framework\TestCase;
require dirname(__DIR__).'/lib/function.php';
final class FunctionTest extends TestCase
{
    public function testAddTwoPositiveIntengers():void
    {
        $this->assertSame(5 ,addIntenger(2,3));

    }
    public function testAddTwoNegativeIntengers():void{
        $this->assertSame(-5 ,addIntenger(-2,-3));
    }
    public function testAddPositiveAndNegativeIntengers():void{
        $this->assertSame(1 ,addIntenger(4,-3));
    }
    public function testAddZeoroIntengers():void{
        $this->assertSame(4 ,addIntenger(4,0));
    }
    public function testAddingIsCummutative():void{
        $this->assertSame(addIntenger(2,3),addIntenger(3,2));
    }
}