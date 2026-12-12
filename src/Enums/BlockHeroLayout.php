<?php

declare(strict_types=1);

namespace Capell\BlockLibrary\Enums;

use Filament\Support\Contracts\HasLabel;

enum BlockHeroLayout: string implements HasLabel
{
    case Centered = 'centered';
    case Split = 'split';
    case Media = 'media';

    public function getLabel(): string
    {
        return __('capell-block-library::blocks.fields.hero_layout_' . $this->value);
    }
}
