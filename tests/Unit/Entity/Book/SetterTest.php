<?php

namespace App\Tests\Unit\Entity\Book;

use PHPUnit\Framework\TestCase;
use App\Entity\Book;
use Override;

class SetterTest extends TestCase
{
	private Book $testBook;

	protected function setUp(): void
	{
		$this->testBook = new Book();
	}

	// Title
	public function testSetTitleReturnGoodValue():void
	{
		// Arrange
		$expect = "test";
		// Act
		$this->testBook->setTitle($expect);
		//Assert
		self::assertSame($expect,$this->testBook->getTitle());
	}

	public function testSetTitleReturnBadValue():void
	{
		// Arrange
		$value = "test";
		$expect = "test2";
		// Act
		$this->testBook->setTitle($value);
		// Assert
		self::assertNotSame($expect,$this->testBook->getTitle());
	}

	public function testSetTitleReturnBadFormat():void
	{
		// Arrange
		$value = ["test"];
		// Expect
		$this->expectException(\TypeError::class);
		// Act
		/** @disregard type invalide voulu pour le test */
		$this->testBook->setTitle($value);
	}

	// Resume 
	public function testSetResumeReturnGoodValue():void
	{
		// Arrange
		$expect = "test";
		// Act
		$this->testBook->setResume($expect);
		//Assert
		self::assertSame($expect,$this->testBook->getResume());
	}

	public function testSetResumeReturnBadValue():void
	{
		// Arrange
		$value = "test";
		$expect = "test2";
		// Act
		$this->testBook->setResume($value);
		// Assert
		self::assertNotSame($expect,$this->testBook->getResume());
	}

	public function testSetResumeReturnBadFormat():void
	{
		// Arrange
		$value = ["test"];
		// Expect
		$this->expectException(\TypeError::class);
		// Act
		/** @disregard type invalide voulu pour le test */
		$this->testBook->setResume($value);
	}

	// Author
	public function testSetAuthorReturnGoodValue():void
	{
		// Arrange
		$expect = "test";
		// Act
		$this->testBook->setAuthor($expect);
		//Assert
		self::assertSame($expect,$this->testBook->getAuthor());
	}

	public function testSetAuthorReturnBadValue():void
	{
		// Arrange
		$value = "test";
		$expect = "test2";
		// Act
		$this->testBook->setAuthor($value);
		// Assert
		self::assertNotSame($expect,$this->testBook->getAuthor());
	}

	public function testSetAuthorReturnBadFormat():void
	{
		// Arrange
		$value = ["test"];
		// Expect
		$this->expectException(\TypeError::class);
		// Act
		/** @disregard type invalide voulu pour le test */
		$this->testBook->setAuthor($value);
	}

	// PublishAt
	public function testSetPublishAtReturnGoodValue():void
	{
		// Arrange
		$expect = new \DateTimeImmutable('2026-01-15 10:00:00');
		// Act
		$this->testBook->setPublishAt($expect);
		//Assert
		self::assertSame($expect ,$this->testBook->getPublishAt());
	}

	public function testSetPublishAtReturnBadValue():void
	{
		// Arrange
		$value = new \DateTimeImmutable('2026-01-15 10:00:00');
		$expect = new \DateTimeImmutable('2027-01-15 10:00:00');
		// Act
		$this->testBook->setPublishAt($value);
		// Assert
		self::assertNotSame($expect ,$this->testBook->getPublishAt());
	}

	public function testSetPublishAtReturnBadFormat():void
	{
		// Arrange
		$value = [new \DateTimeImmutable('2026-01-15 10:00:00')];
		// Expect
		$this->expectException(\TypeError::class);
		// Act
		/** @disregard type invalide voulu pour le test */
		$this->testBook->setPublishAt($value);
	}

	
	
	
}