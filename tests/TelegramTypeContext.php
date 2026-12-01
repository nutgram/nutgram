<?php

namespace SergiX44\Nutgram\Tests;

enum TelegramTypeContext
{
    case All;
    case NonAbstract;
    case NonInterface;
    case Abstract;
    case Interface;
    case Buildable;
}
