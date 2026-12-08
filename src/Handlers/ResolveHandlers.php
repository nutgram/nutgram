<?php

declare(strict_types=1);

namespace SergiX44\Nutgram\Handlers;

use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use SergiX44\Container\Container;
use SergiX44\Nutgram\Cache\ConversationCache;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Conversations\Conversation;
use SergiX44\Nutgram\Handlers\Type\InternalCommand;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Proxies\UpdateProxy;
use SergiX44\Nutgram\Telegram\Properties\MessageType;
use SergiX44\Nutgram\Telegram\Properties\UpdateType;
use SergiX44\Nutgram\Telegram\Types\Common\Update;

/**
 * Trait ResolveHandlers
 * @package SergiX44\Nutgram\Handlers
 * @mixin Nutgram
 */
abstract class ResolveHandlers extends CollectHandlers
{
    use UpdateProxy;

    protected ?Update $update = null;

    abstract public function getConfig(): Configuration;

    abstract public function getContainer(): Container;

    abstract public function getInstance(): Nutgram;

    /**
     * @throws \Psr\SimpleCache\InvalidArgumentException
     * @throws \Psr\Container\NotFoundExceptionInterface|ContainerExceptionInterface
     */
    public function currentConversation(?int $userId, ?int $chatId, ?int $threadId): callable|Conversation|\Closure|null
    {
        if ($chatId === null || $userId === null) {
            return null;
        }

        return $this->getContainer()->get(ConversationCache::class)->get($userId, $chatId, $threadId);
    }

    protected function resolveHandlers(): array
    {
        $resolvedHandlers = [];
        $updateType = $this->update?->getType();

        if ($updateType === null) {
            $this->addHandlersBy($resolvedHandlers, Update::class);

            return $resolvedHandlers;
        }

        if ($updateType->isMessageType()) {
            $messageType = $this->update->getMessage()?->getType();

            if ($messageType === MessageType::TEXT) {
                $username = $this->getConfig()->botName;
                $text = $this->update->getMessage()?->getParsedCommand($username) ?? $this->update->getMessage()?->text;

                if ($text !== null) {
                    $this->addHandlersBy($resolvedHandlers, $updateType->value, $messageType->value, $text);
                }
            } elseif ($messageType === MessageType::SUCCESSFUL_PAYMENT) {
                $data = $this->update->getMessage()->successful_payment?->invoice_payload;
                $this->addHandlersBy($resolvedHandlers, $updateType->value, $messageType->value, $data);
            } elseif ($messageType === MessageType::REFUNDED_PAYMENT) {
                $data = $this->update->getMessage()->refunded_payment?->invoice_payload;
                $this->addHandlersBy($resolvedHandlers, $updateType->value, $messageType->value, $data);
            }

            if (count($resolvedHandlers) === 0) {
                $this->addHandlersBy($resolvedHandlers, $updateType->value, $messageType?->value);
            }
        } elseif ($updateType === UpdateType::CALLBACK_QUERY) {
            $data = $this->update->callback_query?->data;
            $this->addHandlersBy($resolvedHandlers, $updateType->value, value: $data);
        } elseif ($updateType === UpdateType::CHOSEN_INLINE_RESULT) {
            $query = $this->chosenInlineResult()?->query;
            if ($query !== null) {
                $this->addHandlersBy($resolvedHandlers, $updateType->value, 'query', $query);
            }
            $resultId = $this->chosenInlineResult()?->result_id;
            if ($resultId !== null) {
                $this->addHandlersBy($resolvedHandlers, $updateType->value, 'result_id', $resultId);
            }
        } elseif ($updateType === UpdateType::PRE_CHECKOUT_QUERY) {
            $data = $this->update->pre_checkout_query?->invoice_payload;
            $this->addHandlersBy($resolvedHandlers, $updateType->value, value: $data);
        } elseif ($updateType === UpdateType::INLINE_QUERY) {
            $data = $this->update->inline_query?->query;
            $this->addHandlersBy($resolvedHandlers, $updateType->value, value: $data);
        } elseif ($updateType === UpdateType::PURCHASED_PAID_MEDIA) {
            $data = $this->update->purchased_paid_media?->paid_media_payload;
            $this->addHandlersBy($resolvedHandlers, $updateType->value, value: $data);
        } elseif ($updateType === UpdateType::CHAT_JOIN_REQUEST) {
            $data = $this->update->chat_join_request?->query_id;
            $this->addHandlersBy($resolvedHandlers, $updateType->value, value: $data);
        } elseif ($updateType === UpdateType::SUBSCRIPTION) {
            $data = $this->update->subscription?->invoice_payload;
            $this->addHandlersBy($resolvedHandlers, $updateType->value, value: $data);
        } elseif ($updateType === UpdateType::WIDGET_QUERY) {
            $data = $this->update->widget_query?->data;
            $this->addHandlersBy($resolvedHandlers, $updateType->value, value: $data);
        } elseif ($updateType === UpdateType::SHARED_WIDGET_QUERY) {
            $data = $this->update->shared_widget_query?->data;
            $this->addHandlersBy($resolvedHandlers, $updateType->value, value: $data);
        }

        if (empty($resolvedHandlers)) {
            $this->addHandlersBy($resolvedHandlers, $updateType->value);
        }

        $this->addHandlersBy($resolvedHandlers, Update::class);

        return $resolvedHandlers;
    }

    protected function addHandlersBy(
        array &$handlers,
        string $type,
        ?string $subType = null,
        ?string $value = null
    ): void {
        $typedHandlers = $this->handlers[$type] ?? [];
        $typedHandlers = is_array($typedHandlers) ? $typedHandlers : [$typedHandlers];

        if ($subType !== null && isset($typedHandlers[$subType])) {
            if ($typedHandlers[$subType] instanceof Handler) {
                $typedHandlers = [$typedHandlers[$subType]];
            } else {
                $typedHandlers = $typedHandlers[$subType];
            }
        }

        /** @var Handler|array $handler */
        foreach ($typedHandlers as $handler) {
            if (is_array($handler) || $handler->isDisabled()) {
                continue;
            }

            if (
                ($subType !== null && $handler->getPattern() === $subType) ||
                ($value === null && $handler->getPattern() === null) ||
                ($value !== null && $handler->matching($value, $this->getContainer()))
            ) {
                $handlers[] = $handler;
            }
        }
    }

    /**
     * @throws \Psr\SimpleCache\InvalidArgumentException
     */
    protected function continueConversation(Conversation|callable $conversation): array
    {
        $resolvedHandlers = [];

        if (!$conversation instanceof Conversation || !$conversation->skipHandlers()) {
            $handlers = $this->resolveHandlers();

            /** @var Handler $handler */
            foreach ($handlers as $handler) {
                // if we found at least one specific handler,
                // we should escape the conversation
                if ($handler->getPattern() !== null || $handler->shouldStopConversation()) {
                    if ($conversation instanceof Conversation) {
                        $conversation->terminate($this->getInstance());
                    }
                    return $handlers;
                }
            }
        }

        if ($conversation instanceof Conversation && $conversation->shouldRefreshInstance()) {
            $this->refreshInstance($conversation);
        }

        $handler = new Handler($conversation);

        if (!$conversation instanceof Conversation || !$conversation->skipMiddlewares()) {
            $this->applyGlobalMiddlewareTo($handler);
        }

        $resolvedHandlers[] = $handler;

        return $resolvedHandlers;
    }

    protected function applyGlobalMiddlewareTo(Handler $handler): void
    {
        $skippedGlobalMiddlewares = $handler->getSkippedGlobalMiddlewares();

        if ($handler->isSkippingGlobalMiddlewares() && empty($skippedGlobalMiddlewares)) {
            return;
        }

        foreach ($this->globalMiddlewares as $middleware) {
            if ($handler->isSkippingGlobalMiddlewares() && in_array($middleware, $skippedGlobalMiddlewares, true)) {
                continue;
            }

            $handler->middleware($middleware);
        }
    }

    protected function applyRateLimitersTo(Handler $handler): void
    {
        if ($handler->isWithoutRateLimit()) {
            return;
        }

        // load handler rate limiter or group rate limiter
        if ($handler->getRateLimit() !== null) {
            $handler->middleware($handler->getRateLimit());
            return;
        }

        // load global rate limiter
        if ($this->getRateLimit() !== null) {
            $handler->middleware($this->getRateLimit()->setKey('global'));
        }
    }

    protected function applyGlobalMiddleware(): void
    {
        array_walk_recursive($this->handlers, function ($leaf): void {
            if ($leaf instanceof Handler) {
                $this->applyGlobalMiddlewareTo($leaf);
                $this->applyRateLimitersTo($leaf);
            }
        });
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    protected function refreshInstance(Conversation $conversation): void
    {
        $getAttributes = fn (): array => array_filter(get_object_vars($this));
        $setAttributes = function (array $attributes): void {
            foreach ($attributes as $attribute => $value) {
                $this->{$attribute} = $value;
            }
        };

        $freshConversation = $this->getContainer()->get($conversation::class);
        $freshAttributes = $getAttributes->call($freshConversation);
        $currentAttributes = $getAttributes->call($conversation);
        $attributes = array_diff_key($freshAttributes, $currentAttributes);
        $setAttributes->call($conversation, $attributes);
    }

    protected function resolveGroups(): void
    {
        $this->target = 'groupHandlers';

        // retrieve the starting groups and reset global state
        $groups = $this->groups;
        $this->groups = [];

        $this->resolveNestedGroups($groups);
    }

    /**
     * @param HandlerGroup[] $groups
     * @return void
     */
    private function resolveNestedGroups(
        array $groups,
        array $currentMiddlewares = [],
        array $currentScopes = [],
        array $currentTags = [],
        array $currentConstraints = [],
        array $currentRateLimiters = [],
        ?bool $currentWithoutRateLimit = null,
        ?bool $currentInsensitive = null,
        ?bool $currentDisabled = null,
        ?bool $currentEphemeral = null,
    ) {
        foreach ($groups as $group) {
            $middlewares = [...$group->getMiddlewares(), ...$currentMiddlewares,];
            $scopes = [...$currentScopes, ...$group->getScopes()];
            $tags = [...$currentTags, ...$group->getTags()];
            $constraints = [...$currentConstraints, ...$group->getConstraints()];
            $rateLimiters = [
                ...$currentRateLimiters,
                ...($group->getRateLimit() !== null ? [$group->getRateLimit()->setKey($group->getHash())] : []),
            ];
            $withoutRateLimit = $currentWithoutRateLimit ?? $group->getWithoutRateLimit();
            $insensitive = $currentInsensitive ?? $group->getInsensitive();
            $disabled = $currentDisabled ?? $group->getDisabled();
            $ephemeral = $currentEphemeral ?? $group->getEphemeral();
            ($group->groupCallable)($this);

            // apply the middleware stack to the current registered group handlers
            array_walk_recursive(
                $this->groupHandlers,
                function ($leaf) use (
                    $rateLimiters,
                    $constraints,
                    $tags,
                    $middlewares,
                    $scopes,
                    $withoutRateLimit,
                    $insensitive,
                    $disabled,
                    $ephemeral
                ): void {
                    if ($leaf instanceof Handler) {
                        $leaf->appendRateLimiters(array_reverse($rateLimiters));
                        if ($withoutRateLimit !== null) {
                            $leaf->withoutThrottle($withoutRateLimit);
                        }
                        foreach ($middlewares as $middleware) {
                            $leaf->middleware($middleware);
                        }
                        if ($leaf instanceof InternalCommand) {
                            if (!empty($scopes)) {
                                $leaf->scope($scopes);
                            }
                            if ($ephemeral !== null) {
                                $leaf->ephemeral($ephemeral);
                            }
                        }
                        $leaf->tags([...$tags, ...$leaf->getTags()]);
                        if ($disabled !== null) {
                            $leaf->unless(!$disabled);
                        }
                        // handler constraints take precedence over the group ones
                        $leaf->where(array_diff_key($constraints, $leaf->getConstraints()));
                        if ($insensitive !== null) {
                            $leaf->insensitive($insensitive);
                        }
                    }
                }
            );

            $this->handlers = array_merge_recursive($this->handlers, $this->groupHandlers);
            $this->groupHandlers = [];

            if (!empty($this->groups)) {
                $groups = $this->groups;
                $this->groups = [];
                $this->resolveNestedGroups(
                    groups: $groups,
                    currentMiddlewares: $middlewares,
                    currentScopes: $scopes,
                    currentTags: $tags,
                    currentConstraints: $constraints,
                    currentRateLimiters: $rateLimiters,
                    currentWithoutRateLimit: $withoutRateLimit,
                    currentInsensitive: $insensitive,
                    currentDisabled: $disabled,
                    currentEphemeral: $ephemeral,
                );
            }
        }
    }
}
