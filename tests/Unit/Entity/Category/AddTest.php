<?php

namespace App\Tests\Unit\Entity\Category;

use PHPUnit\Framework\TestCase;
use App\Entity\Category;
use App\Entity\Book;

class AddTest extends TestCase
{
	private Category $category;
	private Book $book;

	protected function setUp(): void
	{
		$this->category = new Category();
		$this->book = new Book();
	}

   	public function testAddCategoryStoresTheCategoryInstance():void 
	{
		// Arrange
		$expected = [$this->category];

		// Act
		$this->book->addCategory($this->category);

		// Assert
		$actual = $this->book->getCategories()->toArray();
		self::assertSame($expected,$actual);
	}

	public function testAddTwoSameCategoryReturnOneInCollection():void
	{
		// Act
		$this->book->addCategory($this->category);
		$this->book->addCategory($this->category);

		// Assert
		self::assertCount(1, $this->book->getCategories());
	}

	public function testAddTwoSameCategoryReturnTwoInCollection():void
	{
		// Expect
		$this->expectException(\InvalidArgumentException::class);
		// Act
		$this->book->addCategory($this->category);
		$this->book->addCategory($this->category);
	}

	public function testRemoveOneInstanceOfCatOutOfTwoReturnOne():void{
		// Arrange 
		$otherCategory = new Category();
		$this->book->addCategory($this->category);
		$this->book->addCategory($otherCategory);

		// Act 
		$this->book->removeCategory($this->category);

		// Assert
		self::assertCount(1, $this->book->getCategories());
		self::assertContains($otherCategory,$this->book->getCategories());
	}
}
