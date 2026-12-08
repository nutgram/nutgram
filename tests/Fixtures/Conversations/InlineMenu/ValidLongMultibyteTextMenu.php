<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\Tests\Fixtures\Conversations\InlineMenu;

use SergiX44\Nutgram\Conversations\InlineMenu;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardButton;

class ValidLongMultibyteTextMenu extends InlineMenu
{
    public const string BUTTON_TEXT = 'Подписаться на ежедневную рассылку новостей';

    public function start(Nutgram $bot)
    {
        $this->menuText('Choose an option:')
            ->addButtonRow(new InlineKeyboardButton(self::BUTTON_TEXT, callback_data: '@handleOption'))
            ->showMenu();
    }

    public function handleOption(Nutgram $bot)
    {
        $this->menuText('Done!')
            ->clearButtons()
            ->showMenu();
    }
}
