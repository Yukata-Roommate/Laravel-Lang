<?php

namespace YukataRm\Laravel\Lang\Translation\Cache\Stores;

use YukataRm\Laravel\Lang\Interfaces\Translation\Cache\Stores\CacheStoreInterface;

/**
 * Translation Base Cache Store
 *
 * @package YukataRm\Laravel\Lang\Translation\Cache\Stores
 */
abstract class BaseCacheStore implements CacheStoreInterface
{
    /*----------------------------------------*
     * Get
     *----------------------------------------*/

    /**
     * get store name
     *
     * @return string
     */
    abstract public function name(): string;

    /**
     * get translations
     *
     * @param string $key
     * @return array|null
     */
    abstract public function get(string $key): array|null;

    /**
     * get multiple translations
     *
     * @param array $keys
     * @return array
     */
    public function many(array $keys): array
    {
        $translations = [];

        foreach ($keys as $key) {
            $value = $this->get($key);

            if (is_null($value)) continue;

            $translations[$key] = $value;
        }

        return $translations;
    }

    /**
     * pull translations
     *
     * @param string $key
     * @return array|null
     */
    public function pull(string $key): array|null
    {
        $value = $this->get($key);

        if (is_null($value)) return null;

        $this->forget($key);

        return $value;
    }

    /**
     * remember translations
     *
     * @param string $key
     * @param callable $callback
     * @return array
     */
    public function remember(string $key, callable $callback): array
    {
        $value = $this->get($key);

        if (!is_null($value)) return $value;

        $value = $callback();

        $this->put($key, $value);

        return $value;
    }

    /**
     * whether has key
     *
     * @param string $key
     * @return bool
     */
    abstract public function has(string $key): bool;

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
    abstract public function put(string $key, array $value): void;

    /**
     * put multiple translations
     *
     * @param array $items
     * @return void
     */
    public function putMany(array $items): void
    {
        foreach ($items as $key => $value) {
            $this->put($key, $value);
        }
    }

    /**
     * add translations if not exists
     *
     * @param string $key
     * @param array $value
     * @return bool
     */
    public function add(string $key, array $value): bool
    {
        if ($this->has($key)) return false;

        $this->put($key, $value);

        return true;
    }

    /*----------------------------------------*
     * Delete
     *----------------------------------------*/

    /**
     * flush all translations
     *
     * @return void
     */
    abstract public function flush(): void;

    /**
     * forget translations
     *
     * @param string $key
     * @return void
     */
    abstract public function forget(string $key): void;
}
