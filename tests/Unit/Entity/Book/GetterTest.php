<?php

namespace App\Tests\Unit\Entity\Book;

use PHPUnit\Framework\TestCase;
use App\Entity\Book;

class GetterTest extends TestCase
{
	public function testGetTitleReturnGoodValue():void
	{
		// Arrange
		$testBook = new Book();
		$expect = 'test';
		$testBook->setTitle($expect);
		// Act
		$actual = $testBook->getTitle();
		// Assert
		self::assertSame($expect,$actual);
	}

	public function testGetTitleReturnBadValue():void
	{
		// Arrange
		$testBook = new Book();
		$expect = 'test';
		$value = 'test2';
		$testBook->setTitle($value);
		// Act
		$actual = $testBook->getTitle();
		// Assert
		self::assertNotSame($expect,$actual);
		
	}

	public function testGetResumeReturnGoodValue(): void
	{
		// Arrange
		$testBook = new Book();
		$expect = 'test';
		$testBook->setResume($expect);
		// Act
		$actual = $testBook->getResume();
		// Assert
		self::assertSame($expect, $actual);
	}

	public function testGetResumeReturnBadValue(): void
	{
		// Arrange
		$testBook = new Book();
		$expect = 'test';
		$value = 'test2';
		$testBook->setResume($value);
		// Act
		$actual = $testBook->getResume();
		// Assert
		self::assertNotSame($expect, $actual);
	}

	public function testGetAuthorReturnGoodValue(): void
	{
		// Arrange
		$testBook = new Book();
		$expect = 'test';
		$testBook->setAuthor($expect);
		// Act
		$actual = $testBook->getAuthor();
		// Assert
		self::assertSame($expect, $actual);
	}
	
	public function testGetAuthorReturnBadValue(): void
	{
		// Arrange
		$testBook = new Book();
		$expect = 'test';
		$value = 'test2';
		$testBook->setAuthor($value);
		// Act
		$actual = $testBook->getAuthor();
		// Assert
		self::assertNotSame($expect, $actual);
	}

	public function testGetPublishAtReturnGoodValue(): void
	{
		// Arrange
		$testBook = new Book();
		$expect = new \DateTimeImmutable('2026-01-15 10:00:00');
		$testBook->setPublishAt($expect);
		// Act
		$actual = $testBook->getPublishAt();
		// Assert
		self::assertSame($expect, $actual);
	}
	
	public function testGetPublishAtReturnBadValue(): void
	{
		// Arrange
		$testBook = new Book();
		$expect = new \DateTimeImmutable('2026-01-15 10:00:00');
		$value = new \DateTimeImmutable('2026-02-15 10:00:00');
		$testBook->setPublishAt($value);
		// Act
		$actual = $testBook->getPublishAt();
		// Assert
		self::assertNotSame($expect, $actual);
	}
	
	public function testSetTitleReturnGoodValue():void
	{
		// Arrange
		$testBook = new Book();
		$value = "test";
		$expect = "test";
		// Act
		$testBook->setTitle($value);
		//Assert
		self::assertSame($value,$expect);
	}
	
	
}