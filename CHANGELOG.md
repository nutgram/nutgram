# Changelog

All notable changes to `nutgram` will be documented in this file.

## 5.0.8 - 2026-12-28

### What's Changed

* fix: keep falsy values when validating web app and login data by @shaurya703 in https://github.com/nutgram/nutgram/pull/1056
* feat: update asResponse by @sergix44 in https://github.com/nutgram/nutgram/pull/1057

### New Contributors

* @shaurya703 made their first contribution in https://github.com/nutgram/nutgram/pull/1056

**Full Changelog**: https://github.com/nutgram/nutgram/compare/5.0.7...5.0.8

## 5.0.7 - 2026-12-16

### What's Changed

* fix: add missing constructors by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1055

**Full Changelog**: https://github.com/nutgram/nutgram/compare/5.0.6...5.0.7

## 5.0.6 - 2026-12-11

### What's Changed

* Fix handler parameters when a regex group value equals a named parameter value by @manch1915 in https://github.com/nutgram/nutgram/pull/1052
* fix: correct option inheritance and overrides in nested handler groups by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1051
* Fix unless() so unless(false) disables the handler by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1054

**Full Changelog**: https://github.com/nutgram/nutgram/compare/5.0.5...5.0.6

## 5.0.5 - 2026-12-05

### What's Changed

* fix: let ctrl-c stop polling without waiting for getUpdates by @sergix44 in https://github.com/nutgram/nutgram/pull/1044
* Resolve live_photo paid media to PaidMediaLivePhoto by @manch1915 in https://github.com/nutgram/nutgram/pull/1045
* Fix/rich text single object by @sergix44 in https://github.com/nutgram/nutgram/pull/1046
* Refactor arch tests by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1048

**Full Changelog**: https://github.com/nutgram/nutgram/compare/5.0.4...5.0.5

## 5.0.4 - 2026-12-04

### What's Changed

* fix: correct getBusinessAccountGifts and upgradeGift parameter types and map OwnedGifts by @manch1915 in https://github.com/nutgram/nutgram/pull/1043
* fix: make setBusinessAccountName last_name optional by @Lukasss93 in https://github.com/nutgram/nutgram/commit/5e5bbada3802e8720237cb12dfd134e602da20a8

**Full Changelog**: https://github.com/nutgram/nutgram/compare/5.0.3...5.0.4

## 5.0.3 - 2026-12-03

### What's Changed

* fix: hydrate TransactionPartnerUser and TransactionPartnerChat gift as Gift by @manch1915 in https://github.com/nutgram/nutgram/pull/1042
* fix: allow string chat_id for checklist and game endpoints in by @Lukasss93 in https://github.com/nutgram/nutgram/commit/8cec72ed9bd92af7fe5b04d70e88936185a94be0

**Full Changelog**: https://github.com/nutgram/nutgram/compare/5.0.2...5.0.3

## 5.0.2 - 2026-12-02

### What's Changed

* fix: make InputRichBlockMap zoom, width and height optional by @manch1915 in https://github.com/nutgram/nutgram/pull/1040
* fix: make optional endpoint parameters nullable in by @Lukasss93 in https://github.com/nutgram/nutgram/commit/5f058a61a5e14bd3e055bfff7d62c1f855d51da6

**Full Changelog**: https://github.com/nutgram/nutgram/compare/5.0.1...5.0.2

## 5.0.1 - 2026-12-01

### What's Changed

* fix: add missing Ephemeral command interface by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1039

**Full Changelog**: https://github.com/nutgram/nutgram/compare/5.0.0...5.0.1

## 5.0.0 - 2026-12-01

### What's Changed

* \[5.x\] Remove the ability to extends the internal Command class by @Lukasss93 in https://github.com/nutgram/nutgram/pull/782
* \[5.x\] Add declare(strict_types=1) by @Lukasss93 in https://github.com/nutgram/nutgram/pull/810
* \[5.x\] Refactor InputFile and OutgoingResource by @Lukasss93 in https://github.com/nutgram/nutgram/pull/814
* \[5.x\] Add support to ChatFullInfo type by @Lukasss93 in https://github.com/nutgram/nutgram/pull/824
* \[5.x\] Add support for ApiException instance by @Lukasss93 in https://github.com/nutgram/nutgram/pull/825
* \[5.x\] Psalm Level 6 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/826
* \[5.x\] Add ability to declare a description to an handler by @Lukasss93 in https://github.com/nutgram/nutgram/pull/829
* \[5.x\] Psalm Level 5 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/836
* \[5.x\] Psalm Level 4 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/838
* \[5.x\] Add ClockInterface support by @Lukasss93 in https://github.com/nutgram/nutgram/pull/857
* \[5.x\] Update PHP to 8.4 + Remove make method from Telegram Types by @Lukasss93 in https://github.com/nutgram/nutgram/pull/865
* \[5.x\] Remove deprecated fields by @Lukasss93 in https://github.com/nutgram/nutgram/pull/866
* \[5.x\] Refactor resolvers by @Lukasss93 in https://github.com/nutgram/nutgram/pull/870
* \[5.x\] Move jsonSerialize method to BaseType by @Lukasss93 in https://github.com/nutgram/nutgram/pull/877
* \[5.x\] Include endpoint parameter in afterApiRequest callback by @Lukasss93 in https://github.com/nutgram/nutgram/pull/890
* \[5.x\] Make command description mandatory and add support to scopes by @Lukasss93 in https://github.com/nutgram/nutgram/pull/926
* \[5.x\] Remove clock from configuration by @Lukasss93 in https://github.com/nutgram/nutgram/pull/927
* \[5.x\] Refactor container usages by @Lukasss93 in https://github.com/nutgram/nutgram/pull/930
* \[5.x\] Add BackedEnum support for pattern parameters by @Lukasss93 in https://github.com/nutgram/nutgram/pull/953
* \[5.x\] Refactor Webhook constructor by @Lukasss93 in https://github.com/nutgram/nutgram/pull/958
* \[5.x\] Server-side conversations: infer chat_id via $this->chatId() by @Lukasss93 in https://github.com/nutgram/nutgram/pull/954
* \[5.x\] Update composer dependencies + use opis/closure by @Lukasss93 in https://github.com/nutgram/nutgram/pull/962
* \[5.x\] Add MaybeInaccessibleMessage support for Telegram message types by @Lukasss93 in https://github.com/nutgram/nutgram/pull/968
* \[5.x\] Replace `FormDataParser` with `RequestData`/`ResponseData` objects by @Lukasss93 in https://github.com/nutgram/nutgram/pull/987
* \[5.x\]  Remove `$botId` from `Configuration` class by @Lukasss93 in https://github.com/nutgram/nutgram/pull/988
* \[5.x\] Unify progress handling by @Lukasss93 in https://github.com/nutgram/nutgram/pull/989
* \[5.x\]  Add pluggable `Trigger` interface to control when the `withProgress` callback is invoked by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1004
* \[5.x\] Handlers refactor by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1024
* \[5.x\] Convert Abstract Types to Interfaces by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1023
* \[5.x\] Refactor multipart upload to use keyed uploadables by @sergix44 in https://github.com/nutgram/nutgram/pull/1025
* \[5.x\] Add Phpstan + Code refactoring by @Lukasss93 in https://github.com/nutgram/nutgram/pull/972
* \[5.x\] Return `RegisteredCommand` from `registerMyCommands` method by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1029
* \[5.x\] Allow `assertRaw` callbacks without return by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1030
* Nutgram 5.0 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/796

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.53.5...5.0.0

## 4.53.5 - 2026-12-01

### What's Changed

* fix: send sendPoll members_only under the name Bot API expects by @manch1915 in https://github.com/nutgram/nutgram/pull/1038

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.53.4...4.53.5

## 4.53.4 - 2026-11-30

### What's Changed

* fix: add ChatInviteLink subscription_period and subscription_price by @manch1915 in https://github.com/nutgram/nutgram/pull/1036

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.53.3...4.53.4

## 4.53.3 - 2026-11-30

### What's Changed

* fix: add BusinessBotRights.can_delete_sent_messages by @manch1915 in https://github.com/nutgram/nutgram/pull/1035

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.53.2...4.53.3

## 4.53.2 - 2026-11-28

### What's Changed

* fix: make optional TonNft.collection_address and OwnedGifts.next_offset nullable by @manch1915 in https://github.com/nutgram/nutgram/pull/1034

### New Contributors

* @manch1915 made their first contribution in https://github.com/nutgram/nutgram/pull/1034

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.53.1...4.53.2

## 4.53.1 - 2026-11-25

### What's Changed

* Fix/guzzle network token redaction by @sergix44 in https://github.com/nutgram/nutgram/pull/1033

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.53.0...4.53.1

## 4.53.0 - 2026-11-22

### What's Changed

* Update to Bot API 10.5 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1028

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.52.0...4.53.0

## 4.52.0 - 2026-11-20

### What's Changed

* fix: let the running mode send asResponse() webhook responses by @sergix44 in https://github.com/nutgram/nutgram/pull/1026

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.51.0...4.52.0

## 4.51.0 - 2026-11-11

### What's Changed

* fix: widget endpoints autofill and type fixes for bot api 10.4 by @sergix44 in https://github.com/nutgram/nutgram/pull/1021
* Bot API 10.4 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1019
* Add PHP 8.6 support by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1018

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.50.3...4.51.0

## 4.50.3 - 2026-10-04

### What's Changed

* Fix Bot API type mismatches in media, ephemeral edits, entities and rich text by @alikm6 in https://github.com/nutgram/nutgram/pull/1017

### New Contributors

* @alikm6 made their first contribution in https://github.com/nutgram/nutgram/pull/1017

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.50.2...4.50.3

## 4.50.2 - 2026-10-01

### What's Changed

* fix: Bot API 10.3 supports InputMediaDocument upload by @moesoha in https://github.com/nutgram/nutgram/pull/1013
* fix: recursively find Uploadables and upload them with multipart by @moesoha in https://github.com/nutgram/nutgram/pull/1014
* fix: hydrate RichMessageButton style with EnumOrScalar by @QWASS in https://github.com/nutgram/nutgram/pull/1016

### New Contributors

* @moesoha made their first contribution in https://github.com/nutgram/nutgram/pull/1013
* @QWASS made their first contribution in https://github.com/nutgram/nutgram/pull/1016

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.50.1...4.50.2

## 4.50.1 - 2026-09-15

### What's Changed

* Fix missing default `null` on optional rich block and boost properties by @druidvav in https://github.com/nutgram/nutgram/pull/1012

### New Contributors

* @druidvav made their first contribution in https://github.com/nutgram/nutgram/pull/1012

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.50.0...4.50.1

## 4.50.0 - 2026-08-28

### What's Changed

* Add Guzzle 8 support by @ziming in https://github.com/nutgram/nutgram/pull/1010
* Update to Bot API 10.3 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1011

### New Contributors

* @ziming made their first contribution in https://github.com/nutgram/nutgram/pull/1010

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.49.1...4.50.0

## 4.49.1 - 2026-08-07

### What's Changed

* Handle property existence in `RichTextUnionResolver` by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1009
* Fix potential infinite loops by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1007
* Better `toArray()` output on types by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1008
* Fix type hydration via Webhook by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1006

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.49.0...4.49.1

## 4.49.0 - 2026-07-25

### What's Changed

* Fix hydrate richmessage by @Lukasss93 in https://github.com/nutgram/nutgram/pull/998
* Fix missing RICH_MESSAGE support to MessageType by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1000
* Add `onRichMessage` handler by @Lukasss93 in https://github.com/nutgram/nutgram/pull/1001

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.48.0...4.49.0

## 4.48.0 - 2026-07-18

### What's Changed

* Update to Bot API 10.2 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/990
* Fix: handle `object` type in `RichTextUnionResolver` by @Lukasss93 in https://github.com/nutgram/nutgram/pull/994

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.47.1...4.48.0

## 4.47.1 - 2026-06-14

### What's Changed

* Fix RichMessage types by @Lukasss93 in https://github.com/nutgram/nutgram/pull/985

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.47.0...4.47.1

## 4.47.0 - 2026-06-13

### What's Changed

* Update to Bot API 10.1 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/982

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.46.0...4.47.0

## 4.46.0 - 2026-05-10

### What's Changed

* Update to Bot API 10.0 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/978

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.45.3...4.46.0

## 4.45.3 - 2026-05-05

### What's Changed

* Use same polling timeout value for single update by @hosni in https://github.com/nutgram/nutgram/pull/973
* Fix: add missing `request_managed_bot` parameter to `KeyboardButton` by @Lukasss93 in https://github.com/nutgram/nutgram/pull/974
* Improve exit message formatting for graceful shutdown by @Lukasss93 in https://github.com/nutgram/nutgram/pull/975
* Add `managedBot` and `managedBotId` proxy methods by @Lukasss93 in https://github.com/nutgram/nutgram/pull/976

### New Contributors

* @hosni made their first contribution in https://github.com/nutgram/nutgram/pull/973

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.45.2...4.45.3

## 4.45.2 - 2026-04-10

### What's Changed

* Fixed setWebhook method to use request  multipart by @userator in https://github.com/nutgram/nutgram/pull/971

### New Contributors

* @userator made their first contribution in https://github.com/nutgram/nutgram/pull/971

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.45.1...4.45.2

## 4.45.1 - 2026-04-08

### What's Changed

* Fix wrong callable parameter type annotations by @Lukasss93 in https://github.com/nutgram/nutgram/pull/970

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.45.0...4.45.1

## 4.45.0 - 2026-04-04

### What's Changed

* Update to Bot API 9.6 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/966

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.44.2...4.45.0

## 4.44.2 - 2026-03-25

### What's Changed

* Improve type annotations (again) by @Lukasss93 in https://github.com/nutgram/nutgram/pull/965

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.44.1...4.44.2

## 4.44.1 - 2026-03-23

### What's Changed

* Improve type annotations by @Lukasss93 in https://github.com/nutgram/nutgram/pull/963

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.44.0...4.44.1

## 4.44.0 - 2026-03-02

### What's Changed

* Update to Bot API 9.5 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/957

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.43.0...4.44.0

## 4.43.0 - 2026-02-26

### What's Changed

* Dispatch a `repository_dispatch` event on repository release by @Lukasss93 in https://github.com/nutgram/nutgram/pull/955
* Add support for specifying update type(s) in conversation `next` method by @Lukasss93 in https://github.com/nutgram/nutgram/pull/951

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.42.0...4.43.0

## 4.42.0 - 2026-02-12

### What's Changed

* Add thread support to Conversations by @Lukasss93 in https://github.com/nutgram/nutgram/pull/950

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.41.0...4.42.0

## 4.41.0 - 2026-02-09

### What's Changed

* Update to Bot API 9.4 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/947

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.40.2...4.41.0

## 4.40.2 - 2026-01-25

### What's Changed

* PHP 8.5 Compatibility x2 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/942

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.40.1...4.40.2

## 4.40.1 - 2026-01-14

### What's Changed

* Fix: Enable nullable property initialization with manual data by @Lukasss93 in https://github.com/nutgram/nutgram/pull/933
* Make getBotId method public by @Lukasss93 in https://github.com/nutgram/nutgram/pull/936

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.40.0...4.40.1

## 4.40.0 - 2026-01-03

### What's Changed

* Update to Bot API 9.3 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/923

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.39.2...4.40.0

## 4.39.2 - 2025-11-23

### What's Changed

* PHP 8.5 Compatibility by @Lukasss93 in https://github.com/nutgram/nutgram/pull/922

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.39.1...4.39.2

## 4.39.1 - 2025-11-10

### What's Changed

* Fix missing null values to nullable properties by @Lukasss93 in https://github.com/nutgram/nutgram/pull/921

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.39.0...4.39.1

## 4.39.0 - 2025-08-20

### What's Changed

* Update to Bot API 9.2 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/912

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.38.1...4.39.0

## 4.38.1 - 2025-07-25

### What's Changed

* Remove wrong null from checklist parameter in the editMessageChecklist method by @Lukasss93 in https://github.com/nutgram/nutgram/pull/906

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.38.0...4.38.1

## 4.38.0 - 2025-07-04

### What's Changed

* Improve slash handling in "downloadUrl" method by @Lukasss93 in https://github.com/nutgram/nutgram/pull/892
* Improve signal handling for graceful shutdown by @sergix44 in https://github.com/nutgram/nutgram/pull/893
* Fix update offset logic in SingleUpdate for improved update processing by @sergix44 in https://github.com/nutgram/nutgram/pull/894
* Add missing link_preview_options field to InputTextMessageContent methods by @Lukasss93 in https://github.com/nutgram/nutgram/pull/899
* Add fromArray method to BaseType class by @Lukasss93 in https://github.com/nutgram/nutgram/pull/900
* Added onChosenInlineResultId handler by @Lukasss93 in https://github.com/nutgram/nutgram/pull/902
* Update to Bot API 9.1 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/903

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.37.2...4.38.0

## 4.37.2 - 2025-04-27

### What's Changed

* Fix missing SkipConstructor attribute to new types by @Lukasss93 in https://github.com/nutgram/nutgram/pull/883

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.37.1...4.37.2

## 4.37.1 - 2025-04-25

### What's Changed

* Fix missing field in InputProfilePhotoAnimated and InputProfilePhotoStatic by @Lukasss93 in https://github.com/nutgram/nutgram/pull/881

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.37.0...4.37.1

## 4.37.0 - 2025-04-15

### What's Changed

* Update to Bot API 9.0 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/873

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.36.0...4.37.0

## 4.36.0 - 2025-04-02

### What's Changed

* Add `willStopConversations` functionality to Handler class by @Lukasss93 in https://github.com/nutgram/nutgram/pull/871
* Fix incorrect @param type in docblock by @erfankaramidev in https://github.com/nutgram/nutgram/pull/860
* Fix: ensure `closing` method is called after endConversation call by @Lukasss93 in https://github.com/nutgram/nutgram/pull/858
* Fix: add missing resolver attribute and extend ConcreteResolver to BackgroundFill type by @Lukasss93 in https://github.com/nutgram/nutgram/commit/15d2f44647d16b9f8d502946ed4c460262f7fc0b

### New Contributors

* @erfankaramidev made their first contribution in https://github.com/nutgram/nutgram/pull/860

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.35.0...4.36.0

## 4.35.0 - 2025-03-03

### What's Changed

* Add Rate Limiter System by @Lukasss93 in https://github.com/nutgram/nutgram/pull/840
* Fix missing insensitive method to groups by @Lukasss93 in https://github.com/nutgram/nutgram/pull/854
* Fix unable to resolve Telegram types with custom constructor by @Lukasss93 in https://github.com/nutgram/nutgram/pull/843

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.34.0...4.35.0

## 4.34.0 - 2025-02-19

### What's Changed

* Add insensitive constraint by @Lukasss93 in https://github.com/nutgram/nutgram/pull/835

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.33.0...4.34.0

## 4.33.0 - 2025-02-12

### What's Changed

* Fix PHP 8.4 deprecation warnings by @koraga in https://github.com/nutgram/nutgram/pull/831
* Update to Bot API 8.3 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/832

### New Contributors

* @koraga made their first contribution in https://github.com/nutgram/nutgram/pull/831

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.32.1...4.33.0

## 4.32.1 - 2025-02-04

### What's Changed

* Fix tests via PHP 8.4 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/779
* Fix unable to run getMyCommands and setMyCommands methods by @Lukasss93 in https://github.com/nutgram/nutgram/pull/823

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.32.0...4.32.1

## 4.32.0 - 2025-01-06

### What's Changed

* Update to Bot API 8.2 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/806
* Bump laravel/serializable-closure by @iwex in https://github.com/nutgram/nutgram/pull/807
* Disable conversation cache expiration by @Lukasss93 in https://github.com/nutgram/nutgram/pull/808

### New Contributors

* @iwex made their first contribution in https://github.com/nutgram/nutgram/pull/807

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.31.1...4.31.2

## 4.31.1 - 2024-12-25

### What's Changed

* Fix missing field in "costructor", "make" and "jsonSerialize" methods by @Lukasss93 in https://github.com/nutgram/nutgram/pull/804

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.31.0...4.31.1

## 4.31.0 - 2024-12-04

### What's Changed

* Fix missing $_SERVER key check by @Lukasss93 in https://github.com/nutgram/nutgram/pull/798
* Fix the inability to reuse the same InputFile multiple times by @Lukasss93 in https://github.com/nutgram/nutgram/pull/800
* Update to Bot API 8.1 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/801

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.30.1...4.31.0

## 4.30.1 - 2024-11-20

### What's Changed

* Make validateWebAppDataForThirdParty static 😅 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/797

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.30.0...4.30.1

## 4.30.0 - 2024-11-19

### What's Changed

* Update to Bot API 8.0 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/795

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.29.0...4.30.0

## 4.29.0 - 2024-11-13

### What's Changed

* Add withProgress handler by @Lukasss93 in https://github.com/nutgram/nutgram/pull/787
* Fix "enum->value" potential exception (when enum is primitive) by @Lukasss93 in https://github.com/nutgram/nutgram/pull/792

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.28.0...4.29.0

## 4.28.0 - 2024-11-04

### What's Changed

* Fix invalid types by @Lukasss93 in https://github.com/nutgram/nutgram/pull/773
* Reorder document type check in getType function by @imsafary in https://github.com/nutgram/nutgram/pull/778
* Update to Bot API 7.11 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/784

### New Contributors

* @imsafary made their first contribution in https://github.com/nutgram/nutgram/pull/778

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.27.1...4.28.0

## 4.27.1 - 2024-10-04

### What's Changed

* Fix incorrect parameter passed to sendMessage method by @Lukasss93 in https://github.com/nutgram/nutgram/pull/769
* Fix ArraySubset when PhpUnit 11 is installed by @Lukasss93 in https://github.com/nutgram/nutgram/pull/770

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.27.0...4.27.1

## 4.27.0 - 2024-09-06

#### What's Changed

* Update to Bot API 7.10 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/762

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.26.1...4.27.0

### ⚠️ Warning

The signature of the following methods has changed, if you don't use named parameters, remember to change the method calls before releasing to production:

- **sendPaidMedia**
  - Added the `payload` parameter before the `clientOpt` parameter
  

## 4.26.1 - 2024-08-17

### What's Changed

* Fix enums type by @Lukasss93 in https://github.com/nutgram/nutgram/pull/756

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.26.0...4.26.1

## 4.26.0 - 2024-08-15

### What's Changed

* Add enum support in whereIn constraint by @Lukasss93 in https://github.com/nutgram/nutgram/pull/753
* Update bot api to 7.9 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/755

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.25.0...4.26.0

## 4.25.0 - 2024-08-02

### What's Changed

* Update to Bot API 7.8 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/750
* Fix optional parameter in RefundedPayment by @deadsandro in https://github.com/nutgram/nutgram/pull/752

### New Contributors

* @deadsandro made their first contribution in https://github.com/nutgram/nutgram/pull/752

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.24.0...4.25.0

## 4.24.0 - 2024-07-08

### What's Changed

* Update bot api to 7.7 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/746

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.23.0...4.24.0

## 4.23.0 - 2024-07-01

### What's Changed

* Add ability to configure the conversation ttl by @Lukasss93 in https://github.com/nutgram/nutgram/pull/738
* Update BulkMessenger.php by @Jobians in https://github.com/nutgram/nutgram/pull/743
* Update to Bot API 7.6 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/744

### New Contributors

* @Jobians made their first contribution in https://github.com/nutgram/nutgram/pull/743

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.22.1...4.23.0

## 4.22.1 - 2024-06-19

### What's Changed

* Fix return type in https://github.com/nutgram/nutgram/pull/736

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.22.0...4.22.1

## 4.22.0 - 2024-06-18

#### What's Changed

* Add support for scalar values in the FakeNugram::willReceive() method by @Lukasss93 in https://github.com/nutgram/nutgram/pull/729
* Fix broken sendRequest method by @sergix44 in https://github.com/nutgram/nutgram/pull/731
* Update Bot API to 7.5 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/730

### ⚠️ Warning

The signature of the following methods has changed, if you don't use named parameters, remember to change the method calls before releasing to production:

- **editMessageMedia**
  - Added the `business_connection_id` parameter before the `clientOpt` parameter
  

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.21.1...4.22.0

## 4.21.1 - 2024-06-06

### What's Changed

* Fix wrong command registration when disabled by @Lukasss93 in https://github.com/nutgram/nutgram/pull/719

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.21.0...4.21.1

## 4.21.0 - 2024-06-02

### What's Changed

* Provide a running mode that handles only one update by @sergix44 in https://github.com/nutgram/nutgram/pull/714
* Update to Bot API 7.4 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/716
* Add support for explicit binding of pattern parameters by @sergix44 in https://github.com/nutgram/nutgram/pull/718

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.20.0...4.21.0

## 4.20.0 - 2024-05-08

### What's Changed

* Update to Bot API 7.3 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/703
* Better support for server-side inline menu by @Lukasss93 in https://github.com/nutgram/nutgram/pull/706

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.19.2...4.20.0

## 4.19.2 - 2024-05-04

### What's Changed

* Fix message_thread_id autofill in general topic by @Lukasss93 in https://github.com/nutgram/nutgram/pull/702

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.19.1...4.19.2

## 4.19.1 - 2024-04-30

### What's Changed

* Fix hydration mask position for stickers by @sergix44 in https://github.com/nutgram/nutgram/pull/698

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.19.0...4.19.1

## 4.19.0 - 2024-04-10

### What's Changed

* Fix missing business_connection_id parameters to custom endpoints by @Lukasss93 in https://github.com/nutgram/nutgram/pull/687
* Add react method to Message class by @Lukasss93 in https://github.com/nutgram/nutgram/pull/686
* Add DeepLink Support Class by @Lukasss93 in https://github.com/nutgram/nutgram/pull/690
* Optimize archive size + refactor by @Lukasss93 in https://github.com/nutgram/nutgram/pull/691

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.18.0...4.19.0

## 4.18.0 - 2024-04-05

### What's Changed

* Update to Bot API 7.2 - March 31, 2024 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/680

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.17.1...4.18.0

## 4.17.1 - 2024-03-15

### What's Changed

- Fix `getChatId` and `getUserId` return type in https://github.com/nutgram/nutgram/commit/d25f5655364678187066a33a1c8e09d3189afaad

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.17.0...4.17.1

## 4.17.0 - 2024-03-13

### What's Changed

* Add ability to get chat id from a conversation by @Lukasss93 in https://github.com/nutgram/nutgram/pull/669
* Add DI tests by @Lukasss93 in https://github.com/nutgram/nutgram/pull/674
* Fix library conflict by @Lukasss93 in https://github.com/nutgram/nutgram/pull/677

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.16.0...4.17.0

## 4.16.0 - 2024-02-16

### What's Changed

* Update Bot API 7.1 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/665

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.15.2...4.16.0

## 4.15.2 - 2024-02-06

### What's Changed

* add forward_origin to the Message Object by @sergix44 in https://github.com/nutgram/nutgram/pull/659

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.15.1...4.15.2

## 4.15.1 - 2024-01-31

### What's Changed

* Update README.md by @superXdev in https://github.com/nutgram/nutgram/pull/653
* Fix WebAppInfo exception by @Lukasss93 in https://github.com/nutgram/nutgram/pull/657
* Ignore "_bot" property + merge "_extra" property to current data by @Lukasss93 in https://github.com/nutgram/nutgram/pull/658

### New Contributors

* @superXdev made their first contribution in https://github.com/nutgram/nutgram/pull/653

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.15.0...4.15.1

## 4.15.0 - 2024-01-13

### What's Changed

* Add endpoint name to beforeApiRequest listener callback by @Lukasss93 in https://github.com/nutgram/nutgram/pull/644
* Add toArray() method to BaseType object by @Lukasss93 in https://github.com/nutgram/nutgram/pull/647
* Add language_code support for commands description by @Lukasss93 in https://github.com/nutgram/nutgram/pull/648
* Futureproof v4 by @sergix44 in https://github.com/nutgram/nutgram/pull/645

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.14.3...4.15.0

## 4.14.3 - 2024-01-06

### What's Changed

* Refactor by @Lukasss93 in https://github.com/nutgram/nutgram/pull/642
* Add missing "DEFAULT_ALLOWED_UPDATES" items by @Lukasss93 in https://github.com/nutgram/nutgram/pull/643

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.14.2...4.14.3

## 4.14.2 - 2024-01-05

### What's Changed

* Fix wrong property name in ReactionTypeCustomEmoji class by @Lukasss93 in https://github.com/nutgram/nutgram/pull/641

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.14.1...4.14.2

## 4.14.1 - 2024-01-04

### What's Changed

* Fix missing underscore support to named parameters by @Lukasss93 in https://github.com/nutgram/nutgram/pull/638
* Fix missing make methods by @Lukasss93 in https://github.com/nutgram/nutgram/pull/639
* Fix missing enum case + Fix nullable message type by @Lukasss93 in https://github.com/nutgram/nutgram/pull/640

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.14.0...4.14.1

## 4.14.0 - 2023-12-30

#### What's Changed

* Update to Bot API 7.0 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/633

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.13.1...4.14.0

### ⚠️ Warning

The signature of the following methods has changed, if you don't use named parameters, remember to change the method calls before releasing to production:

- **copyMessage**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendMessage**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  - Added the `link_preview_options` parameter after the `disable_web_page_preview` and before the `disable_notification` parameter
  
- **editMessageText**
  
  - Added the `link_preview_options` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendPhoto**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendVideo**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendAnimation**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendAudio**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendDocument**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendSticker**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendVideoNote**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendVoice**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendLocation**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendVenue**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendContact**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendPoll**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendDice**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendInvoice**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendGame**
  
  - Added the `reply_parameters parameter` after the `allow_sending_without_reply` and before the `reply_markup` parameter
  
- **sendMediaGroup**
  
  - Added the `reply_parameters` parameter after the `allow_sending_without_reply` and before the `clientOpt` parameter
  

## 4.13.1 - 2023-12-25

### What's Changed

* fix update is null when falling the in catch case by @sergix44 in https://github.com/nutgram/nutgram/pull/632

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.13.0...4.13.1

## 4.13.0 - 2023-12-19

### What's Changed

* Fix regex for named parameters by @Lukasss93 in https://github.com/nutgram/nutgram/pull/628
* Add new where constraints by @Lukasss93 in https://github.com/nutgram/nutgram/pull/629

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.12.1...4.13.0

## 4.12.1 - 2023-12-01

### What's Changed

* Fix missing onUpdate handler + refactor handler structure by @Lukasss93 in https://github.com/nutgram/nutgram/pull/621

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.12.0...4.12.1

## 4.12.0 - 2023-11-30

### What's Changed

* Fix registerMyCommands with commands with optional parameters by @Lukasss93 in https://github.com/nutgram/nutgram/pull/619
* Add ability to manually pass additional parameters to conversations by @Lukasss93 in https://github.com/nutgram/nutgram/pull/620
* Resolve parameters in the default conversation step by @Lukasss93 in https://github.com/nutgram/nutgram/pull/620

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.11.2...4.12

## 4.11.2 - 2023-11-29

### What's Changed

* Refine user and chat matching by @Lukasss93 in https://github.com/nutgram/nutgram/pull/617

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.11.1...4.11.2

## 4.11.1 - 2023-11-23

### What's Changed

- Fix missing message handlers by @Lukasss93 in https://github.com/nutgram/nutgram/pull/613

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.11.0...4.11.1

## 4.11.0 - 2023-10-27

### What's Changed

- Refactor logging system by @Lukasss93 in https://github.com/nutgram/nutgram/pull/603

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.10.0...4.11.0

## 4.10.0 - 2023-10-03

### What's Changed

- Add where constraint by @Lukasss93 in https://github.com/nutgram/nutgram/pull/588

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.9.1...4.10.0

## 4.9.1 - 2023-09-29

### What's Changed

- Fix regex matching by @Lukasss93 in https://github.com/nutgram/nutgram/pull/584

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.9.0...4.9.1

## 4.9.0 - 2023-09-22

### What's Changed

- Fix missing support for underscores in bot command names when used with bot username set by @Lukasss93 in https://github.com/nutgram/nutgram/pull/578
- Add the ability to disable handler registration by @Lukasss93 in https://github.com/nutgram/nutgram/pull/579
- Update to Bot API 6.9 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/580

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.8.0...4.9.0

### ⚠️ Warning

The "promoteChatMember" signature has been changed, if you don't use named parameters, remember to change the method calls before releasing to production.

## 4.8.0 - 2023-09-20

### What's Changed

- Add onChosenInlineResultQuery handler by @Lukasss93 in https://github.com/nutgram/nutgram/pull/575
- Fix missing static make method and add support for ParseMode enum by @Lukasss93 in https://github.com/nutgram/nutgram/pull/573

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.7.0...4.8.0

## 4.7.0 - 2023-09-13

### What's Changed

- Add the ability to start conversations for specific user/chat by @Lukasss93 in https://github.com/nutgram/nutgram/pull/569

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.6.0...4.7.0

## 4.6.0 - 2023-09-08

### What's Changed

- Replace ip safe mode by @SergiX44 in https://github.com/nutgram/nutgram/pull/557
- Add PHP 8.3 to the GitHub Actions workflow by @Lukasss93 in https://github.com/nutgram/nutgram/pull/560
- Fix regression for sendMediaGroup by @Lukasss93 in https://github.com/nutgram/nutgram/pull/565
- Fix BUTTON_DATA_INVALID using inline menu by @SergiX44 in https://github.com/nutgram/nutgram/pull/561
- Add ValidatesWebData trait by @Lukasss93 in https://github.com/nutgram/nutgram/pull/562
- Fix chunked endpoints by @Lukasss93 in https://github.com/nutgram/nutgram/pull/553

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.5.3...4.6.0

## 4.5.3 - 2023-08-25

### What's Changed

- Do not try to serialize the delegate container by @SergiX44 in https://github.com/nutgram/nutgram/pull/549
- Fix inline or message chat guess by @SergiX44 in https://github.com/nutgram/nutgram/pull/551

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.5.2...4.5.3

## 4.5.2 - 2023-08-22

### What's Changed

- Fix wrong regex capture group by @Lukasss93 in https://github.com/nutgram/nutgram/pull/548

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.5.1...4.5.2

## 4.5.1 - 2023-08-20

### What's Changed

- Fix missing DI in Command class by @Lukasss93 in https://github.com/nutgram/nutgram/pull/546

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.5.0...4.5.1

## 4.5.0 - 2023-08-19

### What's Changed

- Update to Bot Api 6.8 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/545

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.4.1...4.5.0

## 4.4.1 - 2023-08-17

### What's Changed

- improve polling running mode by @SergiX44 in https://github.com/nutgram/nutgram/pull/543

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.4.0...4.4.1

## 4.4.0 - 2023-08-08

### What's Changed

- Add throwable api error by @Lukasss93 in https://github.com/nutgram/nutgram/pull/533

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.3.2...4.4.0

## 4.3.2 - 2023-07-26

### What's Changed

- wip by @SergiX44 in https://github.com/nutgram/nutgram/pull/530
- Fix inability to use InputSticker object with multipart requests by @Lukasss93 in https://github.com/nutgram/nutgram/pull/528
- Fix missing enums by @Lukasss93 in https://github.com/nutgram/nutgram/pull/531

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.3.1...4.3.2

## 4.3.1 - 2023-07-20

### What's Changed

- Log errors in Webhook by @asanikovich in https://github.com/nutgram/nutgram/pull/523
- Fix missing boolean fields in requests by @Lukasss93 in https://github.com/nutgram/nutgram/pull/525

### New Contributors

- @asanikovich made their first contribution in https://github.com/nutgram/nutgram/pull/523

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.3.0...4.3.1

## 4.3.0 - 2023-07-17

### What's Changed

- Add tags + macroable to HandlerGroup class by @Lukasss93 in https://github.com/nutgram/nutgram/pull/519
- invoke via container by @SergiX44 in https://github.com/nutgram/nutgram/pull/518
- \[4.x\] Add onInlineQueryText handler by @Lukasss93 in https://github.com/nutgram/nutgram/pull/522

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.2.0...4.3.0

## 4.2.0 - 2023-07-03

### What's Changed

- \[4.x\] Reply directly and give method as JSON payload in the reply by @Lukasss93 in https://github.com/nutgram/nutgram/pull/515

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.1.1...4.2.0

## 4.1.1 - 2023-07-03

### What's Changed

- Add tags + macroable to handler class by @Lukasss93 in https://github.com/nutgram/nutgram/pull/514
- use container 2 by @SergiX44 in https://github.com/nutgram/nutgram/pull/517

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.1.0...4.1.1

## 4.1.0 - 2023-06-28

### What's Changed

- Fix missing json serialized objects by @Lukasss93 in https://github.com/nutgram/nutgram/pull/504
- Add assertSequence method to FakeNutgram by @Lukasss93 in https://github.com/nutgram/nutgram/pull/489
- remove abandoned league/container by @SergiX44 in https://github.com/nutgram/nutgram/pull/508
- allow extra non validated config by @SergiX44 in https://github.com/nutgram/nutgram/pull/510

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.0.2...4.1.0

## 3.20.2 - 2023-06-23

### What's Changed

- \[3.x\] Fix missing temp file deletion when using the mixin method by @Lukasss93 in https://github.com/nutgram/nutgram/pull/500

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.20.1...3.20.2

## 4.0.2 - 2023-06-23

### What's Changed

- running mode tests by @SergiX44 in https://github.com/nutgram/nutgram/pull/482
- simplify closemenu by @SergiX44 in https://github.com/nutgram/nutgram/pull/483
- Code refactoring by @Lukasss93 in https://github.com/nutgram/nutgram/pull/484
- Add supportukrainenow.org banner by @Lukasss93 in https://github.com/nutgram/nutgram/pull/493
- support http2 by @SergiX44 in https://github.com/nutgram/nutgram/pull/501

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.0.1...4.0.2

## 4.0.1 - 2023-06-05

### What's Changed

- Fixing UpdateType could not be converted to string error by @AntonLeontev in https://github.com/nutgram/nutgram/pull/478
- improve webhook handling by @SergiX44 in https://github.com/nutgram/nutgram/pull/480

### New Contributors

- @AntonLeontev made their first contribution in https://github.com/nutgram/nutgram/pull/478

**Full Changelog**: https://github.com/nutgram/nutgram/compare/4.0.0...4.0.1

## 4.0.0 - 2023-05-30

### What's Changed

#### ⚠️ Please check the [UPGRADING.md](https://nutgram.dev/docs/upgrading/from-3.x-to-4.x) file before upgrading to this major version!

- \[4.x\] Add Supported versions table by @Lukasss93 in https://github.com/nutgram/nutgram/pull/355
- \[4.x\] Remove deprecations by @Lukasss93 in https://github.com/nutgram/nutgram/pull/357
- \[4.x\] Bump PHP version from 8.0 to 8.2 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/356
- \[4.x\] Drop Laravel integration (it will be moved in another package) by @SergiX44 in https://github.com/nutgram/nutgram/pull/359
- \[4.x\] Attributes to Enums by @Lukasss93 in https://github.com/nutgram/nutgram/pull/362
- \[4.x\] Array_merge to spread by @Lukasss93 in https://github.com/nutgram/nutgram/pull/377
- \[4.x\] Use configuration class for additional settings instead of array by @SergiX44 in https://github.com/nutgram/nutgram/pull/365
- \[4.x\] Migrate phpunit.xml schema (PHPUnit 10.1 and Pest 2.5) by @Lukasss93 in https://github.com/nutgram/nutgram/pull/422
- \[4.x\] Drop custom objects by @Lukasss93 in https://github.com/nutgram/nutgram/pull/421
- \[4.x\] Chunked endpoints by @Lukasss93 in https://github.com/nutgram/nutgram/pull/429
- \[4.x\] Convert $opt array to named parameters by @SergiX44 in https://github.com/nutgram/nutgram/pull/433
- \[4.x\] Better abstract types integration by @Lukasss93 in https://github.com/nutgram/nutgram/pull/444
- \[4.x\] Fix inputfile usages by @Lukasss93 in https://github.com/nutgram/nutgram/pull/446
- \[4.x\] Add download method to Media types by @Lukasss93 in https://github.com/nutgram/nutgram/pull/447
- \[4.x\] New group syntax by @SergiX44 in https://github.com/nutgram/nutgram/pull/451
- \[4.x\] Fix InputFile inside InputMedia* classes by @Lukasss93 in https://github.com/nutgram/nutgram/pull/453
- Update readme by @Lukasss93 in https://github.com/nutgram/nutgram/pull/457
- \[4.x\] Fix type faker abstract resolver by @Lukasss93 in https://github.com/nutgram/nutgram/pull/461
- \[4.x\] Fix warning by @Lukasss93 in https://github.com/nutgram/nutgram/pull/466
- \[4.x\] Fix fakeDataFor for matrix type by @Lukasss93 in https://github.com/nutgram/nutgram/pull/462
- \[4.x\] Case sensitive pattern by @Lukasss93 in https://github.com/nutgram/nutgram/pull/465
- \[4.x\] Get current parameters for the current resolved handler by @Lukasss93 in https://github.com/nutgram/nutgram/pull/474
- Drop setCache method by @SergiX44 in https://github.com/nutgram/nutgram/pull/476
- Fake throws exception when the update is empty by @SergiX44 in https://github.com/nutgram/nutgram/pull/477

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.20.1...4.0.0

## 3.20.1 - 2023-05-23

### What's Changed

- Case insensitive onText for Cyrillic by @Tiamenti in https://github.com/nutgram/nutgram/pull/463

### New Contributors

- @Tiamenti made their first contribution in https://github.com/nutgram/nutgram/pull/463

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.20.0...3.20.1

## 3.20.0 - 2023-05-05

### What's Changed

- Apply fixes from StyleCI by @SergiX44 in https://github.com/nutgram/nutgram/pull/443
- \[3.x\] Add currentParameters method to obtain target handler parameters by @Lukasss93 in https://github.com/nutgram/nutgram/pull/442

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.19.0...3.20.0

## 3.19.0 - 2023-04-24

### What's Changed

- \[3.x\] Update to Bot Api 6.7 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/424

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.18.0...3.19.0

## 3.18.0 - 2023-04-16

### What's Changed

- Fix "$request" content in beforeApiRequest handler by @Lukasss93 in https://github.com/nutgram/nutgram/pull/417
- Simplify bot scope implementation by @SergiX44 in https://github.com/nutgram/nutgram/pull/420
- Command Scope Support by @Lukasss93 in https://github.com/nutgram/nutgram/pull/418

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.17.2...3.18.0

## 3.17.2 - 2023-04-03

### What's Changed

- Fix memory when using nested groups by @Lukasss93 in https://github.com/nutgram/nutgram/pull/414

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.17.1...3.17.2

## 3.17.1 - 2023-03-14

### What's Changed

- Remove "Illuminate\\Testing\\Assert" dependency to fix errors in symfony by @Lukasss93 in https://github.com/nutgram/nutgram/pull/394
- possible fix for #378 by @SergiX44 in https://github.com/nutgram/nutgram/pull/395
- Fix LoggerHandler.php by @Z3d0X in https://github.com/nutgram/nutgram/pull/388
- Fix multiple middlewares by @Lukasss93 in https://github.com/nutgram/nutgram/pull/397

### New Contributors

- @Z3d0X made their first contribution in https://github.com/nutgram/nutgram/pull/388

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.17.0...3.17.1

## 3.17.0 - 2023-03-13

### What's Changed

- Apply fixes from StyleCI by @SergiX44 in https://github.com/nutgram/nutgram/pull/393
- \[3.x\] Update to Bot Api 6.6 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/382

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.16.0...3.17.0

## 3.16.0 - 2023-03-08

### What's Changed

- \[3.x\] Add chat type helper methods by @Lukasss93 in https://github.com/nutgram/nutgram/pull/371
- \[3.x\] Fix missing items in MessageEntityTypes and PassportSources attributes by @Lukasss93 in https://github.com/nutgram/nutgram/pull/375
- \[3.x\] Redact token in ConnectException by @Lukasss93 in https://github.com/nutgram/nutgram/pull/373

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.15.3...3.16.0

## 3.15.3 - 2023-03-05

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.15.2...3.15.3

## 3.15.2 - 2023-02-28

### What's Changed

- Add ability to pass multiple global middleware by @Lukasss93 in https://github.com/nutgram/nutgram/pull/353
- Add missing onForumTopicEdited handler by @Lukasss93 in https://github.com/nutgram/nutgram/pull/354

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.15.1...3.15.2

## 3.15.1 - 2023-02-27

### What's Changed

- Fix regex groups in https://github.com/nutgram/nutgram/pull/350

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.15.0...3.15.1

## 3.15.0 - 2023-02-27

### What's Changed

- middleware grouping by @SergiX44 in https://github.com/nutgram/nutgram/pull/343
- allow same callback data for different callbacks for InlineMenu by @SergiX44 in https://github.com/nutgram/nutgram/pull/347

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.14.0...3.15.0

## 3.14.0 - 2023-02-25

### What's Changed

- rehydrate a fresh conversation post deserialization by @SergiX44 in https://github.com/nutgram/nutgram/pull/339

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.13.1...3.14.0

## 3.13.1 - 2023-02-18

### What's Changed

- resolve the conversation instance via container by @SergiX44 in https://github.com/nutgram/nutgram/pull/333

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.13.0...3.13.1

## 3.13.0 - 2023-02-18

### What's Changed

- symfony bundle support by @SergiX44 in https://github.com/nutgram/nutgram/pull/321
- add request response handler interceptors by @SergiX44 in https://github.com/nutgram/nutgram/pull/309
- Common user chat in tests by @Lukasss93 in https://github.com/nutgram/nutgram/pull/325

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.12.1...3.13.0

## 3.12.1 - 2023-02-09

### What's Changed

- fixes #314 by @SergiX44 in https://github.com/nutgram/nutgram/pull/319

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.12.0...3.12.1

## 3.12.0 - 2023-02-05

### What's Changed

- Update to Bot Api 6.5 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/318

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.11.2...3.12.0

## 3.11.2 - 2023-01-24

### What's Changed

- Fix conversation + split message enabled by @Lukasss93 in https://github.com/nutgram/nutgram/pull/310

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.11.1...3.11.2

## 3.11.0 - 2023-01-11

### What's Changed

- Fix missing ArrayType annotations in some types by @Lukasss93 in https://github.com/nutgram/nutgram/pull/284
- Fix generic types by @Lukasss93 in https://github.com/nutgram/nutgram/pull/285
- Fix logger (response content) by @Lukasss93 in https://github.com/nutgram/nutgram/pull/287
- Allow command registration as instances or classes by @SergiX44 in https://github.com/nutgram/nutgram/pull/289
- Add support for DateInterval to TTL + mock time for cache expiration by @Lukasss93 in https://github.com/nutgram/nutgram/pull/290
- Move command object/class registration to specific API call by @SergiX44 in https://github.com/nutgram/nutgram/pull/291
- Add support for Laravel 10 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/292

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.10.0...3.11.0

## 3.10.0 - 2022-12-31

### What's Changed

- Add Laravel logger by @Lukasss93 in https://github.com/nutgram/nutgram/pull/271
- Fix missing use cases inside getChat and setChat methods in Update class by @Lukasss93 in https://github.com/nutgram/nutgram/pull/278
- Update to Bot Api 6.4 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/282

### New Contributors

- @ShNURoK42 made their first contribution in https://github.com/nutgram/nutgram/pull/274

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.9.0...3.10.0

## 3.9.0 - 2022-11-17

### What's Changed

- New handlers by @Lukasss93 in https://github.com/nutgram/nutgram/pull/267
- Fix umask #268 by @SergiX44 in https://github.com/nutgram/nutgram/pull/269

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.8.1...3.9.0

## 3.8.1 - 2022-11-16

### What's Changed

- Add parameters support to TelegramException by @Lukasss93 in https://github.com/nutgram/nutgram/pull/249
- Add more tests by @Lukasss93 in https://github.com/nutgram/nutgram/pull/254
- Add TTL support to setUserData and setGlobalData by @Lukasss93 in https://github.com/nutgram/nutgram/pull/255
- Fix invalid pattern capturing (wrong behaviour with same values) by @Lukasss93 in https://github.com/nutgram/nutgram/pull/260
- Fix missing bot instance inside objects by @Lukasss93 in https://github.com/nutgram/nutgram/pull/257
- Fix invalid dependency by @Lukasss93 in https://github.com/nutgram/nutgram/pull/261

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.8.0...3.8.1

## 3.8.0 - 2022-11-07

### What's Changed

- Bot API 6.3 by @Lukasss93 in https://github.com/nutgram/nutgram/pull/235
- Fix command parser by @Lukasss93 in https://github.com/nutgram/nutgram/pull/238

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.7.9...3.8.0

## 3.7.9 - 2022-11-03

### What's Changed

- Add php 8.2 support to php.yml by @Lukasss93 in https://github.com/nutgram/nutgram/pull/227
- Fix chatId type of BulkMessenger class by @Lukasss93 in https://github.com/nutgram/nutgram/pull/232
- 2 Tests 2 Coverage by @Lukasss93 in https://github.com/nutgram/nutgram/pull/228

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.7.8...3.7.9

## 3.7.8 - 2022-10-17

### What's Changed

- inline menu return message by @SergiX44 in https://github.com/nutgram/nutgram/pull/211
- Add nutgram:logout command by @Lukasss93 in https://github.com/nutgram/nutgram/pull/208
- Add "JSON_UNESCAPED_UNICODE" to "dump" method by @Lukasss93 in https://github.com/nutgram/nutgram/pull/213
- Coverage support by @Lukasss93 in https://github.com/nutgram/nutgram/pull/214
- experimental bulk messenger by @SergiX44 in https://github.com/nutgram/nutgram/pull/210
- increase coverage by @SergiX44 in https://github.com/nutgram/nutgram/pull/217
- tests! tests! tests! by @Lukasss93 in https://github.com/nutgram/nutgram/pull/220

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.7.7...3.7.8

## 3.7.7 - 2022-09-22

### What's Changed

- Fix psalm array annotations by @Lukasss93 in https://github.com/nutgram/nutgram/pull/205
- before step hook by @SergiX44 in https://github.com/nutgram/nutgram/pull/207

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.7.6...3.7.7

## 3.7.6 - 2022-09-17

### What's Changed

- Add onPreCheckoutQueryPayload handler by @Lukasss93 in https://github.com/nutgram/nutgram/pull/198
- Logging by @Lukasss93 in https://github.com/nutgram/nutgram/pull/196
- Add onSuccessfulPayment + onSuccessfulPaymentPayload handlers by @Lukasss93 in https://github.com/nutgram/nutgram/pull/199
- Psalm array annotations by @Lukasss93 in https://github.com/nutgram/nutgram/pull/201
- Add skipGlobalMiddlewares method to Handler class by @Lukasss93 in https://github.com/nutgram/nutgram/pull/204

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.7.5...3.7.6

## 3.7.5 - 2022-09-11

### What's Changed

- Options for inline menu callback query by @SergiX44 in https://github.com/nutgram/nutgram/pull/197

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.7.4...3.7.5

## 3.7.4 - 2022-09-10

### What's Changed

- closing features by @SergiX44 in https://github.com/nutgram/nutgram/pull/194

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.7.3...3.7.4

## 3.7.3 - 2022-09-09

### What's Changed

- allow override low level call by @SergiX44 in https://github.com/nutgram/nutgram/pull/193

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.7.2...3.7.3

## 3.7.2 - 2022-09-02

### What's Changed

- switch to laravel serializable closure by @SergiX44 in https://github.com/nutgram/nutgram/pull/192

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.7.1...3.7.2

## 3.7.1 - 2022-08-23

### What's Changed

- ability to retrieve the current conversation from outside the context by @SergiX44 in https://github.com/nutgram/nutgram/pull/191

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.7.0...3.7.1

## 3.7.0 - 2022-08-12

### What's Changed

- move wordwrap to helper class by @SergiX44 in https://github.com/nutgram/nutgram/pull/187
- bot api 6.2 by @SergiX44 in https://github.com/nutgram/nutgram/pull/189

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.6.0...3.7.0

## 3.6.0 - 2022-08-01

### What's Changed

- Message chunk support by @Lukasss93 in https://github.com/nutgram/nutgram/pull/174
- Fix null token by @miki131 in https://github.com/nutgram/nutgram/pull/177
- Serializable instance by @SergiX44 in https://github.com/nutgram/nutgram/pull/172
- Fixed class name and namespace issue when creating command by @mkhab7 in https://github.com/nutgram/nutgram/pull/180
- Add nutgram:ide:generate command by @Lukasss93 in https://github.com/nutgram/nutgram/pull/181
- Raise psalm error level by @SergiX44 in https://github.com/nutgram/nutgram/pull/185
- support bot_id cache by @SergiX44 in https://github.com/nutgram/nutgram/pull/184

### New Contributors

- @miki131 made their first contribution in https://github.com/nutgram/nutgram/pull/177

**Full Changelog**: https://github.com/nutgram/nutgram/compare/3.5.1...3.6.0

## 3.5.1 - 2022-07-02

### Fixed

- Fix wrong `$clientOpt` merge in laravel mixins

## 3.5.0 - 2022-06-26

### Added

- Add Nutgram mixins for Laravel
- Add new Laravel command: `nutgram:make:command`
- Add new Laravel command: `nutgram:make:conversation`
- Add new Laravel command: `nutgram:make:conversation`
- Add new Laravel command: `nutgram:make:handler`
- Add new Laravel command: `nutgram:make:middleware`

## 3.4.0 - 2022-06-21

### Added

- Support for bot api 6.1

## 3.3.0 - 2022-06-20

### Added

- Add `local_path_transformer` config key

### Fixed

- Fixed `downloadFile` method when "is_local" config key is `true`
- Fixed missing phpdoc on `jsonSerialize` methods

## 3.2.1 - 2022-05-15

### Changed

- The `explanation_entities` field mapping is now optional.

## 3.2.0 - 2022-05-14

### Added

- Support for Telegram test environment
- Minor additions and fixes

### Fixed

- Serialization issue on the types

## 3.1.4 - 2022-05-12

### Changed

- Code improvements

## 3.1.3 - 2022-05-10

### Fixed

- Handling autowire of inline_message_id field

## 3.1.2 - 2022-04-26

### Fixed

- Fixed missing nullable fields
- Fixed wrong phpdoc on BaseType trait

## 3.1.1 - 2022-04-25

### Fixed

- Wrong json mapper namespace

## 3.1.0 - 2022-04-25

### Added

- Added a way to disable error handlers

### Changed

- Changed json mapper implementation

## 3.0.0 - 2022-04-17

### Added

- Support for bot api 6.0

## 2.1.1 - 2022-03-31

### Fixed

- Fix assertions with multipart requests

## 2.1 - 2022-03-20

### Added

- Added `copy` method to `Message` type
- Added `forward` method to `Message` type
- Added a new Laravel command: `nutgram:list`

### Changed

- Added date format to `last_error_date` field in `nutgram:hook:info` command

## 2.0 - 2022-03-14

### Added

- All types extend the `BaseType` class
- `Nutgram` and `BaseType` extends [Macroable](https://nutgram.dev/docs/usage/extend) class
- Added [testing system](https://nutgram.dev/docs/testing/introduction)
- Added helpers method to `Message` type: `delete()` and `editText()`

## 1.4.1 - 2022-02-21

### Fixed

- Fixed wrong handler with "animation" message

## 1.4.0 - 2022-02-18

### Added

- Webhook safe mode.

### Changed

- Replace service container implementation.

### Fixed

- Dependency conflict on Laravel 9.

## 1.3.0 - 2022-02-07

### Added

- Support for bot api 5.6/5.7.

## 1.2.0 - 2021-12-09

### Added

- Support for bot api 5.5.

## 1.1.1 - 2021-12-03

### Fixed

- Mapping issue with array of objects.

## 1.1.0 - 2021-11-30

### Added

- Guzzle client options on multipart requests.

## 1.0.0 - 2021-11-18

### Changed

- 1.0 stable!

## 0.16.0 - 2021-11-03

### Added

- Auto-inject callback_data for InlineMenus.
- Maximum connections options.
- By type exceptions handlers.

### Fixed

- Error with closing the menu.

## 0.15.10 - 2021-10-29

### Fixed

- Fix invalid file_id

## 0.15.9 - 2021-10-26

### Added

- InputFile object to upload files
- Method to return the full url of a file

### Fixed

- Fixed in memory streams uploads

## 0.15.8 - 2021-10-20

### Fixed

- Fix ReplyKeyboardMarkup serialize

## 0.15.7 - 2021-10-20

### Fixed

- Fix missing JsonSerializable to other keyboards

## 0.15.6 - 2021-10-17

### Fixed

- Error with type conflict

## 0.15.5 - 2021-10-16

### Fixed

- Error with type conflict

## 0.15.4 - 2021-10-10

### Fixed

- Fixed nullable token on Laravel provider

## 0.15.3 - 2021-10-10

### Fixed

- Error on laravel auto-discover

## 0.15.2 - 2021-10-07

### Fixed

- Fixed namespaces
- Fixed missing documentation

## 0.15.1 - 2021-10-03

### Fixed

- Fix wrong telegram.php route file
- Fix missing ip argument in nutgram:hook:set

## 0.15.0 - 2021-10-03

### Changed

- Refactor telegram types

## 0.14.1 - 2021-09-27

### Fixed

- Fix wrong ChatMember mapping

## 0.14.0 - 2021-09-26

### Changed

- Updated documentation
- Improved Laravel integration

### Fixed

- Inline menu error when updating the same messages

## 0.13.1 - 2021-09-26

### Fixed

- Reopen behaviour

## 0.13.0 - 2021-09-25

### Added

- Added conversation menu

## 0.12.0 - 2021-09-25

### Added

- Added default step to conversation
- Added `closing` method to conversation

## 0.11.0 - 2021-09-21

### Added

- Added new laravel command: `nutgram:run`
- Added new laravel command: `nutgram:register-commands`
- Added new laravel command: `nutgram:hook:info`
- Added new laravel command: `nutgram:hook:remove`
- Added new laravel command: `nutgram:hook:set`
- Added `isCommand` helper

### Changed

- Code quality improvements

## 0.10.0 - 2021-09-19

### Added

- Added support to command auto registration
- Added type validation to `onMessageType` method
- Added type validation to `fallbackOn` method

## 0.9.1 - 2021-09-17

### Changed

- Code quality improvements

### Fixed

- Fix missing subtype support

## 0.9.0 - 2021-07-26

### Added

- Update to Bot API 5.3

## 0.8.0 - 2021-05-06

### Added

- Added `uploadStickerFile` method

## 0.7.0 - 2021-04-26

### Changed

- Update to Bot API 5.2

## 0.6.2 - 2021-04-14

### Changed

- Updated documentation
- Improved sending files

## 0.6.1 - 2021-03-12

### Fixed

- Added missing user from `my_chat_member` and `chat_member` types in `getUser` method

## 0.6.0 - 2021-03-10

### Added

- Added `onMyChatMember` handler
- Added `onChatMember` handler
- Added `myChatMember` helper
- Added `chatMember` helper

### Changed

- Update to Bot API 5.1
- Updated documentation

## 0.5.1 - 2021-03-09

### Changed

- Updated documentation

### Fixed

- Fix check update type on resolveHandler method

## 0.5.0 - 2021-03-08

### Added

- Added helper methods to create keyboards
- Implemented download method
- Added IoC on mapped objects

### Changed

- Improved running mode

## 0.4.1 - 2021-03-05

### Changed

- Updated documentation and tests

## 0.4.0 - 2021-03-04

### Added

- Allow non-class based conversations
- Added documentation

### Changed

- Code quality improvements

## 0.3.6 - 2021-03-01

### Added

- Implemented typed messages handlers

## 0.3.5 - 2021-03-01

### Changed

- Improved Laravel integration

## 0.3.4 - 2021-02-26

### Changed

- Make mapping fail safe

## 0.3.3 - 2021-02-25

### Fixed

- Fixed send attachments

## 0.3.2 - 2021-02-24

### Removed

- Removed useless async call

## 0.3.1 - 2021-02-23

### Fixed

- Fixed api error on polling mode

## 0.3.0 - 2021-02-22

### Fixed

- Fixed typed handlers

## 0.2.4 - 2021-02-20

### Fixed

- Fix type mapping

## 0.2.3 - 2021-02-19

### Added

- Added method to get the current update

## 0.2.2 - 2021-02-18

### Fixed

- Fix double call to the handler

## 0.2.1 - 2021-02-18

### Changes

- Allow null response on some methods

## 0.2.0 - 2021-02-18

### Added

- Added some helpers methods

### Fixed

- Fix nullable conversion step
- Fix wrong methods return type

## 0.1.2 - 2021-02-17

### Fixed

- Check null before fetch conversation

## 0.1.1 - 2021-02-17

### Added

- Added missing methods

## 0.1 - 2021-02-17

### Changed

- Initial release
