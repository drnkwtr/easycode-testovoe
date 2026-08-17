<?php

declare(strict_types=1);

namespace App\DTO\Client;

use App\Core\DTO\Models\AbstractModelDTO;
use Illuminate\Database\Eloquent\Model;

final readonly class ClientDTO extends AbstractModelDTO
{
    public function __construct(
        public int $id,
        public string $name,
        public ?string $phone,
        public ?string $email,
    ) {
    }

    public static function fromModel(Model $model): self
    {
        return new self(
            id: $model->getAttribute('id'),
            name: $model->getAttribute('name'),
            phone: $model->getAttribute('phone'),
            email: $model->getAttribute('email'),
        );
    }

    public function map(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
        ];
    }
}
