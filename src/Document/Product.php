<?php

namespace App\Document;

use ApiPlatform\Metadata\ApiResource;
use App\Enum\CarType;
use Doctrine\ODM\MongoDB\Mapping\Annotations as ODM;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource]
#[ODM\Document]
class Product
{
    #[ODM\Id]
    private ?string $id = null;

    #[ODM\Field(type: "string")]
    #[Assert\NotNull]
    private ?string $name = null;

    #[ODM\ReferenceOne(targetDocument: Category::class)]
    #[Assert\NotNull]
    private ?Category $category = null;

    #[ODM\Field(type: "float")]
    #[Assert\NotNull]
    private ?float $price = null;

    #[ODM\Field(type: "int")]
    #[Assert\NotNull]
    private ?int $quantity = null;

    #[ODM\Field(type: "float")]
    // Can be null
    private ?float $volume = null;

    #[ODM\Field(type: "collection")]
    #[Assert\NotNull]
    private array $carType = [];

    #[ODM\ReferenceOne(targetDocument: Supplier::class)]
    #[Assert\NotNull]
    private ?Supplier $supplier = null;

    #[ODM\Field(type: "hash")]
    private array $specifications = []; // Id categorie huile do viscosite etc .., if equipement 
                            // do what you can 

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $price): self
    {
        $this->price = $price;
        return $this;
    }

    /**
     * Get the value of volume
     */ 
    public function getVolume()
    {
        return $this->volume;
    }

    /**
     * Set the value of volume
     *
     * @return  self
     */ 
    public function setVolume($volume)
    {
        $this->volume = $volume;

        return $this;
    }

    /**
     * Get the value of quantity
     */ 
    public function getQuantity()
    {
        return $this->quantity;
    }

    /**
     * Set the value of quantity
     *
     * @return  self
     */ 
    public function setQuantity($quantity)
    {
        $this->quantity = $quantity;
        return $this;
    }

    /**
     * Get the value of carType
     */ 
    public function getCarType()
    {
        return $this->carType;
    }

    /**
     * Set the value of carType
     *
     * @return  self
     */ 
    public function setCarType(CarType $type)
    {
        $this->carType[] = $type->value;
        return $this;
    }

    /**
     * Get the value of supplier
     */ 
    public function getSupplier()
    {
        return $this->supplier;
    }

    /**
     * Set the value of supplier
     *
     * @return  self
     */ 
    public function setSupplier($supplier)
    {
        $this->supplier = $supplier;

        return $this;
    }

    /**
     * Get the value of specifications
     */ 
    public function getSpecifications()
    {
        return $this->specifications;
    }

    /**
     * Set the value of specifications
     *
     * @return  self
     */ 
    public function setSpecifications(array $specifications)
    {
        $this->specifications = $specifications;

        return $this;
    }

    /**
     * Get the value of category
     */ 
    public function getCategory()
    {
        return $this->category;
    }

    /**
     * Set the value of category
     *
     * @return  self
     */ 
    public function setCategory($category)
    {
        $this->category = $category;

        return $this;
    }
}
