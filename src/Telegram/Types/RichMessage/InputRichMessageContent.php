<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\Telegram\Types\RichMessage;

use SergiX44\Hydrator\Annotation\OverrideConstructor;
use SergiX44\Nutgram\Telegram\Types\Input\InputMessageContent;
use SergiX44\Nutgram\Telegram\Types\Internal\BaseType;

/**
 * Represents the {@see https://core.telegram.org/bots/api#inputmessagecontent content}
 * of a rich message to be sent as the result of an inline query.
 * @see https://core.telegram.org/bots/api#inputrichmessagecontent
 */
#[OverrideConstructor('bindToInstance')]
class InputRichMessageContent extends BaseType implements InputMessageContent
{
    /**
     * The message to be sent
     */
    public InputRichMessage $rich_message;

    public function __construct(InputRichMessage $rich_message)
    {
        parent::__construct();
        $this->rich_message = $rich_message;
    }
}
