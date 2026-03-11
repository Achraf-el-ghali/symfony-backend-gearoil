<?php

namespace App\Document;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\ODM\MongoDB\Mapping\Annotations as ODM;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource]
#[ODM\Document]
class Stock
{
    #[ODM\Id]
    private ?string $id = null;

    #[ODM\ReferenceOne(targetDocument: Product::class)]
    #[Assert\NotNull]
    private ?Product $product = null;

    #[ODM\ReferenceOne(targetDocument: Supplier::class)]
    #[Assert\NotNull]
    private ?Supplier $fournisseur = null;

    #[ODM\Field(type: "int")]
    #[Assert\NotNull]
    private ?int $quantity = null;

    #[ODM\Field(type: "date_immutable")]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $createdAt = null;


    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * Get the value of fournisseur
     */ 
    public function getFournisseur(): Supplier|null
    {
        return $this->fournisseur;
    }

    /**
     * Set the value of fournisseur
     *
     * @return  self
     */ 
    public function setFournisseur($fournisseur): static
    {
        $this->fournisseur = $fournisseur;

        return $this;
    }

    /**
     * Get the value of product
     */ 
    public function getProduct(): Product|null
    {
        return $this->product;
    }

    /**
     * Set the value of product
     *
     * @return  self
     */ 
    public function setProduct($product): static
    {
        $this->product = $product;

        return $this;
    }

    /**
     * Get the value of quantity
     */ 
    public function getQuantity(): int|null
    {
        return $this->quantity;
    }

    /**
     * Set the value of quantity
     *
     * @return  self
     */ 
    public function setQuantity($quantity): static
    {
        $this->quantity = $quantity;

        return $this;
    }

    /**
     * Get the value of createdAt
     */ 
    public function getCreatedAt(): \DateTimeImmutable|null
    {
        return $this->createdAt;
    }
}
