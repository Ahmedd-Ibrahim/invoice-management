<?php

namespace App\Domain\Concerns;

use Illuminate\Support\Str;

trait HasTranslation
{
    public function label(): string
    {
        $key = Str::snake(class_basename(static::class));

        return __("enums.{$key}.{$this->value}");
    }

    /**
     * @return array{value: string, label: string}
     */
    public function toTranslatedArray(): array
    {
        return [
            'value' => $this->value,
            'label' => $this->label(),
        ];
    }
}
