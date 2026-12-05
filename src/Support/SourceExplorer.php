<?php

namespace SergiX44\Nutgram\Support;

use BadMethodCallException;
use Closure;
use FilesystemIterator;
use RecursiveCallbackFilterIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use SplFileInfo;

class SourceExplorer
{
    protected const string ROOT_NAMESPACE = 'SergiX44\\Nutgram';

    /** methods that can be negated through ->not */
    protected const array MODIFIERS = ['abstract', 'interface', 'withConstructor', 'subclassOf', 'where'];

    protected string $root;
    protected string $path;

    /** @var string[] absolute paths to skip */
    protected array $exclude = [];

    /** @var array<Closure(ReflectionClass): bool> a class must match at least one of these */
    protected array $only = [];

    /** @var array<Closure(ReflectionClass): bool> a class must match none of these */
    protected array $except = [];

    protected bool $negateNext = false;

    /**
     * Negate the next modifier, e.g. ->not->abstract().
     *
     * @var HigherOrderProxy<SourceExplorer>
     */
    public HigherOrderProxy $not {
        get => new HigherOrderProxy(fn (string $method, array $arguments): static => $this->negate(
            $method,
            $arguments
        ));
    }

    /**
     * @param string $dir directory to explore, relative to src/
     */
    public function __construct(string $dir = '')
    {
        $this->root = dirname(__DIR__);
        $this->path = $this->join($this->root, $dir);
    }

    /**
     * Skip directories or files, relative to the explored directory.
     * Can be called multiple times: paths are accumulated.
     */
    public function exclude(string ...$paths): static
    {
        foreach ($paths as $path) {
            $this->exclude[] = $this->join($this->path, $path);
        }

        return $this;
    }

    /**
     * Keep abstract classes (interfaces excluded).
     */
    public function abstract(): static
    {
        // interfaces with methods are reported as abstract by reflection too
        return $this->modifier(fn (ReflectionClass $class): bool => $class->isAbstract() && !$class->isInterface());
    }

    /**
     * Keep interfaces.
     */
    public function interface(): static
    {
        return $this->modifier(fn (ReflectionClass $class): bool => $class->isInterface());
    }

    /**
     * Keep classes that declare their own constructor (inherited ones don't count).
     */
    public function withConstructor(): static
    {
        return $this->modifier(
            fn (
                ReflectionClass $class
            ): bool => $class->getConstructor()?->getDeclaringClass()->getName() === $class->getName()
        );
    }

    /**
     * Keep classes that extend or implement the given class or interface (the class itself excluded).
     *
     * @param class-string $parent
     */
    public function subclassOf(string $parent): static
    {
        return $this->modifier(fn (ReflectionClass $class): bool => $class->isSubclassOf($parent));
    }

    /**
     * Keep classes for which the callback returns true.
     *
     * @param callable(ReflectionClass): bool $callback
     */
    public function where(callable $callback): static
    {
        return $this->modifier(static fn (ReflectionClass $class): bool => (bool)$callback($class));
    }

    /**
     * @return ReflectionClass[]
     */
    public function get(): array
    {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveCallbackFilterIterator(
                new RecursiveDirectoryIterator($this->path, FilesystemIterator::SKIP_DOTS),
                // excluded directories are pruned here, so their content is never walked
                fn (SplFileInfo $file): bool => !in_array($file->getPathname(), $this->exclude, true),
            )
        );

        $included = array_flip(get_included_files());
        $classes = [];

        foreach ($iterator as $file) {
            /** @var SplFileInfo $file */

            if (!$file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }

            $fqcn = $this->toClassName($file);

            // a file that is already loaded but doesn't declare the expected symbol
            // (e.g. Helpers.php) must not go through the autoloader again
            $autoload = !isset($included[$file->getRealPath()]);

            if (!$this->symbolExists($fqcn, $autoload)) {
                continue;
            }

            $class = new ReflectionClass($fqcn);

            if ($this->matchesModifiers($class)) {
                $classes[] = $class;
            }
        }

        return $classes;
    }

    /**
     * Plain modifiers are OR-ed together, negated modifiers are AND-ed as exclusions.
     */
    protected function matchesModifiers(ReflectionClass $class): bool
    {
        $only = $this->only === [] || array_any($this->only, fn (Closure $predicate) => $predicate($class));
        $except = array_any($this->except, fn (Closure $predicate) => $predicate($class));

        return $only && !$except;
    }

    /**
     * @param Closure(ReflectionClass): bool $predicate
     */
    protected function modifier(Closure $predicate): static
    {
        if ($this->negateNext) {
            $this->except[] = $predicate;
        } else {
            $this->only[] = $predicate;
        }

        return $this;
    }

    protected function negate(string $method, array $arguments): static
    {
        if (!in_array($method, self::MODIFIERS, true)) {
            throw new BadMethodCallException(sprintf('Method %s::%s() cannot be negated.', static::class, $method));
        }

        $this->negateNext = true;

        try {
            return $this->{$method}(...$arguments);
        } finally {
            $this->negateNext = false;
        }
    }

    protected function join(string $base, string $path): string
    {
        $path = trim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path), DIRECTORY_SEPARATOR);

        return $path === '' ? $base : $base.DIRECTORY_SEPARATOR.$path;
    }

    protected function symbolExists(string $fqcn, bool $autoload): bool
    {
        return class_exists($fqcn, $autoload)
            || interface_exists($fqcn, false)
            || trait_exists($fqcn, false)
            || enum_exists($fqcn, false);
    }

    protected function toClassName(SplFileInfo $file): string
    {
        $relative = substr($file->getPathname(), strlen($this->root) + 1);
        $relative = substr($relative, 0, -strlen('.php'));

        return self::ROOT_NAMESPACE.'\\'.str_replace(['/', '\\'], '\\', $relative);
    }
}
