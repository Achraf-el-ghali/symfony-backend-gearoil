<?php

namespace App\Document;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\ODM\MongoDB\Mapping\Annotations as ODM;

#[ApiResource]
#[ODM\Document]
class Supplier {
    public ?int $IdSupplier = null;

    #[ODM\Document]
    #[ODM\Field(type: 'string')]
    public ?string $name;
    
}
