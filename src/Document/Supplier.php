<?php
declare (strict_types = 1);
namespace App\Document;

use ApiPlatform\Metadata\ApiResource;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ODM\MongoDB\Mapping\Annotations as ODM;

#[ApiResource]
#[ODM\Document]
class Supplier
{
    #[ODM\Id]
    private ?string $id = null;

    #[ODM\Field(type: "string")]
    #[Assert\NotNull]
    #[Assert\Length(min: 3, max: 50)]
    private ?string $nameSupplier = null;

    #[ODM\Field(type: "string")]
    #[Assert\NotNull]
    private ?string $imageUrl = null;

    #[ODM\Field(type: "string")]
    #[Assert\NotNull]
    #[Assert\Email]
    private ?string $email = null;

    #[ODM\Field(type: "string")]
    #[Assert\NotNull]
    #[Assert\Regex(
        pattern: "/^(?:(?:\+|00)212|0)[5-8]\d{8}$/",
        message: "Please insert valid phone number '{{ value }}'"
    )]
    private ?string $phone = null;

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
     * Get the value of imageUrl
     */ 
    public function getImageUrl(): string|null
    {
        return $this->imageUrl;
    }

    /**
     * Set the value of imageUrl
     *
     * @return  self
     */ 
    public function setImageUrl($imageUrl): static
    {
        $this->imageUrl = $imageUrl;

        return $this;
    }

    /**
     * Get the value of email
     */ 
    public function getEmail(): string|null
    {
        return $this->email;
    }

    /**
     * Set the value of email
     *
     * @return  self
     */ 
    public function setEmail($email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get the value of phone
     */ 
    public function getPhone(): string|null
    {
        return $this->phone;
    }

    /**
     * Set the value of phone
     *
     * @return  self
     */ 
    public function setPhone($phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    /**
     * Get the value of nameSupplier
     */ 
    public function getNameSupplier(): string|null
    {
        return $this->nameSupplier;
    }

    /**
     * Set the value of nameSupplier
     *
     * @return  self
     */ 
    public function setNameSupplier($nameSupplier): static
    {
        $this->nameSupplier = $nameSupplier;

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
