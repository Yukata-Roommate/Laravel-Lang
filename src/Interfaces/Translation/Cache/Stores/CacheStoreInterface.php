<?php

namespace YukataRm\Laravel\Lang\Interfaces\Translation\Cache\Stores;

/**
 * Laravel Lang Translation Cache Store Interface
 *
 * @package YukataRm\Laravel\Lang\Interfaces\Translation\Cache\Stores
 */
interface CacheStoreInterface
{
    /*----------------------------------------*
     * Get
     *----------------------------------------*/

    /**
     * get store name
     *
     * @return string
     */
    public function name(): string;

    /**
     * get translations
     *
     * @param string $key
     * @return array|null
     */
    public function get(string $key): array|null;

    /**
     * get multiple translations
     *
     * @param array $keys
     * @return array
     */
    public function many(array $keys): array;

    /**
     * pull translations
     *
     * @param string $key
     * @return array|null
     */
    public function pull(string $key): array|null;

    /**
     * remember translations
     *
     * @param string $key
     * @param callable $callback
     * @return array
     */
    public function remember(string $key, callable $callback): array;

    /**
     * whether has key
     *
     * @param string $key
     * @return bool
     */
    public function has(string $key): bool;

    /*----------------------------------------*
     * Put
     *----------------------------------------*/

    /**
     * put translations
     *
     * @param string $key
     * @param array $value
     * @return void
     */
    public function put(string $key, array $value): void;

    /**
     * put multiple translations
     *
     * @param array $items
     * @return void
     */
    public function putMany(array $items): void;

    /**
     * add translations if not exists
     *
     * @param string $key
     * @param array $value
     * @return bool
     */
    public function add(string $key, array $value): bool;

    /*----------------------------------------*
     * Delete
     *----------------------------------------*/

    /**
     * flush all translations
     *
     * @return void
     */
    public function flush(): void;

    /**
     * forget translations
     *
     * @param string $key
     * @return void
     */
    public function forget(string $key): void;
}
