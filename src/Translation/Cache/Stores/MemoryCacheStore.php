<?php

namespace YukataRm\Laravel\Lang\Translation\Cache\Stores;

use YukataRm\Laravel\Lang\Translation\Cache\Stores\BaseCacheStore;

/**
 * Translation Memory Cache Store
 *
 * @package YukataRm\Laravel\Lang\Translation\Cache\Stores
 */
class MemoryCacheStore extends BaseCacheStore
{
    /*----------------------------------------*
     * Constructor
     *----------------------------------------*/

    /**
     * cache storage
     *
     * @var array
     */
    protected array $cache = [];

    /**
     * cache access order
     *
     * @var array
     */
    protected array $accessOrder = [];

    /**
     * cache limit
     *
     * @var int
     */
    protected int $limit;

    /**
     * constructor
     */
    public function __construct()
    {
        $this->limit = config("yr-lang.cache.store.memory.limit", 1000);
    }

    /*----------------------------------------*
     * Get
     *----------------------------------------*/

    /**
     * get store name
     *
     * @return string
     */
    public function name(): string
    {
        return "memory";
    }

    /**
     * get translations
     *
     * @param string $key
     * @return array|null
     */
    public function get(string $key): array|null
    {
        if (!$this->has($key)) return null;

        $this->touchKey($key);

        return $this->cache[$key];
    }

    /**
     * whether has key
     *
     * @param string $key
     * @return bool
     */
    public function has(string $key): bool
    {
        return isset($this->cache[$key]);
    }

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
    public function put(string $key, array $value): void
    {
        if ($this->has($key)) {
            $this->cache[$key] = $value;

            $this->touchKey($key);

            return;
        }

        if ($this->limit > 0 && count($this->cache) >= $this->limit) $this->evictOldest();

        $this->cache[$key] = $value;

        $this->addAccessOrder($key);
    }

    /*----------------------------------------*
     * Delete
     *----------------------------------------*/

    /**
     * flush all translations
     *
     * @return void
     */
    public function flush(): void
    {
        $this->cache       = [];
        $this->accessOrder = [];
    }

    /**
     * forget translations
     *
     * @param string $key
     * @return void
     */
    public function forget(string $key): void
    {
        if (!$this->has($key)) return;

        unset($this->cache[$key]);

        $this->evictKey($key);
    }

    /*----------------------------------------*
     * Least Recently Used
     *----------------------------------------*/

    /**
     * evict key
     *
     * @param string $key
     * @return void
     */
    protected function evictKey(string $key): void
    {
        $this->accessOrder = array_values(array_diff($this->accessOrder, [$key]));
    }

    /**
     * add access order
     *
     * @param string $key
     * @return void
     */
    protected function addAccessOrder(string $key): void
    {
        $this->accessOrder[] = $key;
    }

    /**
     * touch key
     *
     * @param string $key
     * @return void
     */
    protected function touchKey(string $key): void
    {
        $this->evictKey($key);

        $this->addAccessOrder($key);
    }

    /**
     * evict oldest translation
     *
     * @return void
     */
    protected function evictOldest(): void
    {
        if (empty($this->accessOrder)) return;

        $oldestKey = array_shift($this->accessOrder);

        if (is_null($oldestKey)) return;

        unset($this->cache[$oldestKey]);
    }
}
