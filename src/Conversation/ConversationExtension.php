<?php

declare(strict_types=1);

namespace SiloKit\Conversation;

use SiloKit\Contracts\Module\Extension;

/**
 * Registry entry for the conversation module: `$kit->extension('conversation')`.
 * Skeleton only. Its capabilities come after its contracts are drafted in Silokit/contracts.
 */
final class ConversationExtension implements Extension
{
    public static function name(): string
    {
        return 'conversation';
    }
}
