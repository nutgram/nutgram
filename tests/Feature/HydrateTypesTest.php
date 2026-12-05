<?php

use SergiX44\Hydrator\Hydrator;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ButtonStyle;
use SergiX44\Nutgram\Telegram\Types\Boost\ChatBoostSourcePremium;
use SergiX44\Nutgram\Telegram\Types\Business\BusinessConnection;
use SergiX44\Nutgram\Telegram\Types\Chat\ChatInviteLink;
use SergiX44\Nutgram\Telegram\Types\Media\LivePhoto;
use SergiX44\Nutgram\Telegram\Types\Message\Message;
use SergiX44\Nutgram\Telegram\Types\Payment\PaidMediaLivePhoto;
use SergiX44\Nutgram\Telegram\Types\Payment\StarTransactions;
use SergiX44\Nutgram\Telegram\Types\Payment\TonNft;
use SergiX44\Nutgram\Telegram\Types\Payment\TransactionPartnerChat;
use SergiX44\Nutgram\Telegram\Types\Payment\TransactionPartnerUser;
use SergiX44\Nutgram\Telegram\Types\RichMessage\RichBlock\RichBlockButtons;
use SergiX44\Nutgram\Telegram\Types\RichMessage\RichBlock\RichBlockFooter;
use SergiX44\Nutgram\Telegram\Types\RichMessage\RichBlock\RichBlockSectionHeading;
use SergiX44\Nutgram\Telegram\Types\RichMessage\RichMessage;
use SergiX44\Nutgram\Telegram\Types\RichMessage\RichText\RichTextBold;
use SergiX44\Nutgram\Telegram\Types\RichMessage\RichText\RichTextItalic;
use SergiX44\Nutgram\Telegram\Types\RichMessage\RichText\RichTextTonAddress;
use SergiX44\Nutgram\Telegram\Types\Sticker\Gift;
use SergiX44\Nutgram\Telegram\Types\Sticker\OwnedGifts;

it('hydrate rich_message', function ($content) {
    $hydrator = Nutgram::fake()->getHydrator();

    $result = $hydrator->hydrate(Message::class, $content);

    expect($result)->toBeInstanceOf(Message::class);
})->with('message.rich_message');

it('hydrates rich_message with photo, video, and animation blocks without has_spoiler', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    $payload = [
        'message_id' => 1234,
        'date' => 1784483903,
        'chat' => [
            'id' => 12345678,
            'type' => 'private',
        ],
        'rich_message' => [
            'blocks' => [
                [
                    'type' => 'photo',
                    'photo' => [
                        [
                            'file_id' => 'photo_123',
                            'file_unique_id' => 'u_123',
                            'width' => 100,
                            'height' => 100,
                        ],
                    ],
                ],
                [
                    'type' => 'video',
                    'video' => [
                        'file_id' => 'video_123',
                        'file_unique_id' => 'u_vid_123',
                        'width' => 100,
                        'height' => 100,
                        'duration' => 10,
                    ],
                ],
                [
                    'type' => 'animation',
                    'animation' => [
                        'file_id' => 'anim_123',
                        'file_unique_id' => 'u_anim_123',
                        'width' => 100,
                        'height' => 100,
                        'duration' => 5,
                    ],
                ],
            ],
        ],
    ];

    /** @var Message $result */
    $result = $hydrator->hydrate(Message::class, $payload);

    expect($result)->toBeInstanceOf(Message::class)
        ->and($result->rich_message->blocks)->toHaveCount(3)
        ->and($result->rich_message->blocks[0])->toBeInstanceOf(\SergiX44\Nutgram\Telegram\Types\RichMessage\RichBlock\RichBlockPhoto::class)
        ->and($result->rich_message->blocks[0]->has_spoiler)->toBeNull()
        ->and($result->rich_message->blocks[1])->toBeInstanceOf(\SergiX44\Nutgram\Telegram\Types\RichMessage\RichBlock\RichBlockVideo::class)
        ->and($result->rich_message->blocks[1]->has_spoiler)->toBeNull()
        ->and($result->rich_message->blocks[2])->toBeInstanceOf(\SergiX44\Nutgram\Telegram\Types\RichMessage\RichBlock\RichBlockAnimation::class)
        ->and($result->rich_message->blocks[2]->has_spoiler)->toBeNull();
});

it('hydrates chat boost source premium without user', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    $payload = [
        'source' => 'premium',
    ];

    /** @var ChatBoostSourcePremium $result */
    $result = $hydrator->hydrate(ChatBoostSourcePremium::class, $payload);

    expect($result)->toBeInstanceOf(ChatBoostSourcePremium::class)
        ->and($result->user)->toBeNull();
});

it('hydrates rich_message buttons with a style', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    $payload = [
        'message_id' => 1234,
        'date' => 1784483903,
        'chat' => [
            'id' => 12345678,
            'type' => 'private',
        ],
        'rich_message' => [
            'blocks' => [
                [
                    'type' => 'buttons',
                    'align' => 'center',
                    'buttons' => [
                        [
                            'text' => 'Website',
                            'style' => 'success',
                            'url' => 'https://nutgram.dev',
                        ],
                        [
                            'text' => 'Callback',
                            'style' => 'future_style',
                            'callback_data' => 'data',
                        ],
                    ],
                ],
            ],
        ],
    ];

    $result = $hydrator->hydrate(Message::class, $payload);

    $buttons = $result->rich_message->blocks[0]->buttons;

    expect($result)->toBeInstanceOf(Message::class)
        ->and($result->rich_message->blocks[0])->toBeInstanceOf(RichBlockButtons::class)
        ->and($buttons)->toHaveCount(2)
        ->and($buttons[0]->style)->toBe(ButtonStyle::SUCCESS)
        ->and($buttons[1]->style)->toBe('future_style');
});

it('hydrates a ton_address rich text with nested rich text', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    $result = $hydrator->hydrate(Message::class, [
        'message_id' => 1234,
        'date' => 1784483903,
        'chat' => ['id' => 12345678, 'type' => 'private'],
        'rich_message' => [
            'blocks' => [
                [
                    'type' => 'paragraph',
                    'text' => [
                        'wallet: ',
                        [
                            'type' => 'ton_address',
                            'address' => 'EQDtFpEwcFAEcRe5mLVh2N6C0x-_hJEM7W61_JLnSF74p4q2',
                            'text' => [
                                ['type' => 'bold', 'text' => 'EQDt'],
                                'FpEw',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ]);

    $address = $result->rich_message->blocks[0]->text[1];

    expect($address)->toBeInstanceOf(RichTextTonAddress::class)
        ->and($address->text[0])->toBeInstanceOf(RichTextBold::class)
        ->and($address->text[1])->toBe('FpEw');
});

it('hydrates a paragraph whose text is a single formatted object', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    $result = $hydrator->hydrate(RichMessage::class, [
        'blocks' => [
            ['type' => 'paragraph', 'text' => ['type' => 'italic', 'text' => 'x']],
        ],
    ]);

    $text = $result->blocks[0]->text;

    expect($text)->toBeInstanceOf(RichTextItalic::class)
        ->and($text->text)->toBe('x');
});

it('hydrates a single formatted object holding a list', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    $result = $hydrator->hydrate(RichMessage::class, [
        'blocks' => [
            [
                'type' => 'paragraph',
                'text' => ['type' => 'italic', 'text' => ['a ', ['type' => 'bold', 'text' => 'b']]],
            ],
        ],
    ]);

    $text = $result->blocks[0]->text;

    expect($text)->toBeInstanceOf(RichTextItalic::class)
        ->and($text->text[0])->toBe('a ')
        ->and($text->text[1])->toBeInstanceOf(RichTextBold::class)
        ->and($text->text[1]->text)->toBe('b');
});

it('hydrates formatting nested inside formatting', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    $result = $hydrator->hydrate(RichMessage::class, [
        'blocks' => [
            [
                'type' => 'paragraph',
                'text' => ['a ', ['type' => 'bold', 'text' => ['type' => 'italic', 'text' => 'x']]],
            ],
        ],
    ]);

    $bold = $result->blocks[0]->text[1];

    expect($bold)->toBeInstanceOf(RichTextBold::class)
        ->and($bold->text)->toBeInstanceOf(RichTextItalic::class)
        ->and($bold->text->text)->toBe('x');
});

it('hydrates a footer and a heading whose text is a single formatted object', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    $result = $hydrator->hydrate(RichMessage::class, [
        'blocks' => [
            ['type' => 'footer', 'text' => ['type' => 'italic', 'text' => 'x']],
            ['type' => 'heading', 'size' => 1, 'text' => ['type' => 'bold', 'text' => 'y']],
        ],
    ]);

    expect($result->blocks[0])->toBeInstanceOf(RichBlockFooter::class)
        ->and($result->blocks[0]->text)->toBeInstanceOf(RichTextItalic::class)
        ->and($result->blocks[0]->text->text)->toBe('x')
        ->and($result->blocks[1])->toBeInstanceOf(RichBlockSectionHeading::class)
        ->and($result->blocks[1]->text)->toBeInstanceOf(RichTextBold::class)
        ->and($result->blocks[1]->text->text)->toBe('y');
});

it('hydrates a ton nft without collection_address', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    $result = $hydrator->hydrate(TonNft::class, [
        'address' => 'EQDtFpEwcFAEcRe5mLVh2N6C0x-_hJEM7W61_JLnSF74p4q2',
        'index' => '1',
        'name' => 'NFT',
        'description' => 'An NFT without a known collection',
    ]);

    expect($result)->toBeInstanceOf(TonNft::class)
        ->and($result->collection_address)->toBeNull();
});

it('hydrates owned gifts without next_offset', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    $result = $hydrator->hydrate(OwnedGifts::class, [
        'total_count' => 0,
        'gifts' => [],
    ]);

    expect($result)->toBeInstanceOf(OwnedGifts::class)
        ->and($result->next_offset)->toBeNull();
});

it('hydrates the can_delete_sent_messages business bot right', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    $result = $hydrator->hydrate(BusinessConnection::class, [
        'id' => '123456',
        'user' => [
            'id' => 12345,
            'is_bot' => false,
            'first_name' => 'Mario',
        ],
        'user_chat_id' => 12345,
        'date' => 1668633998,
        'can_reply' => true,
        'rights' => [
            'can_reply' => true,
            'can_delete_sent_messages' => true,
        ],
        'is_enabled' => true,
    ]);

    expect(property_exists($result->rights, 'can_delete_sent_messages'))->toBeTrue()
        ->and($result->rights->can_delete_sent_messages)->toBeTrue();
});

it('hydrates the subscription fields of a chat invite link', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    $result = $hydrator->hydrate(ChatInviteLink::class, [
        'invite_link' => 'https://t.me/+AbCdEfGhIjKlMnOp',
        'creator' => [
            'id' => 12345,
            'is_bot' => true,
            'first_name' => 'Bot',
        ],
        'creates_join_request' => false,
        'is_primary' => false,
        'is_revoked' => false,
        'subscription_period' => 2592000,
        'subscription_price' => 100,
    ]);

    expect(property_exists($result, 'subscription_period'))->toBeTrue()
        ->and(property_exists($result, 'subscription_price'))->toBeTrue()
        ->and($result->subscription_period)->toBe(2592000)
        ->and($result->subscription_price)->toBe(100);
});

it('hydrates the gift of user and chat transaction partners', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    $gift = [
        'id' => '5170145012310081615',
        'sticker' => [
            'file_id' => 'CAACAgIAAxUAAWdz',
            'file_unique_id' => 'AgADVxIAAp1dEUo',
            'type' => 'custom_emoji',
            'width' => 512,
            'height' => 512,
            'is_animated' => true,
            'is_video' => false,
        ],
        'star_count' => 15,
    ];

    $result = $hydrator->hydrate(StarTransactions::class, [
        'transactions' => [
            [
                'id' => 'tx1',
                'amount' => 15,
                'date' => 1668633998,
                'receiver' => [
                    'type' => 'user',
                    'transaction_type' => 'gift_purchase',
                    'user' => [
                        'id' => 12345,
                        'is_bot' => false,
                        'first_name' => 'Mario',
                    ],
                    'gift' => $gift,
                ],
            ],
            [
                'id' => 'tx2',
                'amount' => 15,
                'date' => 1668633998,
                'receiver' => [
                    'type' => 'chat',
                    'chat' => [
                        'id' => -100123456,
                        'type' => 'channel',
                    ],
                    'gift' => $gift,
                ],
            ],
        ],
    ]);

    [$userTransaction, $chatTransaction] = $result->transactions;

    expect($userTransaction->receiver)->toBeInstanceOf(TransactionPartnerUser::class)
        ->and($userTransaction->receiver->gift)->toBeInstanceOf(Gift::class)
        ->and($userTransaction->receiver->gift->id)->toBe('5170145012310081615')
        ->and($chatTransaction->receiver)->toBeInstanceOf(TransactionPartnerChat::class)
        ->and($chatTransaction->receiver->gift)->toBeInstanceOf(Gift::class)
        ->and($chatTransaction->receiver->gift->star_count)->toBe(15);
});

it('hydrates paid media live photo', function () {
    $hydrator = Nutgram::fake()->getContainer()->get(Hydrator::class);

    /** @var Message $result */
    $result = $hydrator->hydrate(Message::class, [
        'message_id' => 1234,
        'date' => 1784483903,
        'chat' => [
            'id' => 12345678,
            'type' => 'private',
        ],
        'paid_media' => [
            'star_count' => 10,
            'paid_media' => [
                [
                    'type' => 'live_photo',
                    'live_photo' => [
                        'file_id' => 'live_123',
                        'file_unique_id' => 'u_live_123',
                        'width' => 100,
                        'height' => 100,
                        'duration' => 3,
                    ],
                ],
            ],
        ],
    ]);

    $paidMedia = $result->paid_media->paid_media[0];

    expect($paidMedia)->toBeInstanceOf(PaidMediaLivePhoto::class)
        ->and($paidMedia->live_photo)->toBeInstanceOf(LivePhoto::class)
        ->and($paidMedia->live_photo->file_id)->toBe('live_123');
});
