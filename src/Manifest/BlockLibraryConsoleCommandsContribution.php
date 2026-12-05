<?php

declare(strict_types=1);

namespace Capell\BlockLibrary\Manifest;

use Capell\Core\Contracts\Extensions\ExtensionContribution;
use Override;

final class BlockLibraryConsoleCommandsContribution implements ExtensionContribution
{
    #[Override]
    public static function compatibleCapellApiVersion(): string
    {
        return '^1.0';
    }
}
