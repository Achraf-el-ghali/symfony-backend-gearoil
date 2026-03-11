<?php

namespace App\Document;

use ApiPlatform\Metadata\ApiResource;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ODM\MongoDB\Mapping\Annotations as ODM;
use Doctrine\ODM\MongoDB\Mapping\Annotations as MongoDB;

#[ApiResource]
#[ODM\Document]
class Cart
{
    #[ODM\Id]
    private ?string $id = null;

    #[ODM\Field(type: "string")]
    #[Assert\NotNull]
    private ?string $clientId = null; // Get from jwt

    // Class that contain product can be injected in this field as array, so this field contain multiple 
    // items as one cart
    #[MongoDB\EmbedMany(targetDocument: Item::class)]
    #[Assert\NotNull]
    private array $items = [];

    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * Get the value of clientId
     */ 
    public function getClientId()
    {
        return $this->clientId;
    }

    /**
     * Set the value of clientId
     *
     * @return  self
     */ 
    public function setClientId($clientId)
    {
        $this->clientId = $clientId;

        return $this;
    }

    /**
     * Get the value of items
     */ 
    public function getItems()
    {
        return $this->items;
    }

    /**
     * Set the value of items
     *
     * @return  self
     */ 
    public function setItems($items)
    {
        $this->items = $items;

        return $this;
    }
}
