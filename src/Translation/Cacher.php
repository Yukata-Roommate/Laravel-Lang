<?php

namespace YukataRm\Laravel\Lang\Translation;

use YukataRm\Laravel\Lang\Interfaces\Translation\Cache\Stores\CacheStoreInterface;

/**
 * Translation Cache Cacher
 *
 * @package YukataRm\Laravel\Lang\Translation
 */
class Cacher
{
    /*----------------------------------------*
     * Constructor
     *----------------------------------------*/

    /**
     * cache stores
     *
     * @var array<\YukataRm\Laravel\Lang\Interfaces\Translation\Cache\Stores\CacheStoreInterface>
     */
    protected array $stores;

    /**
     * constructor
     */
    public function __construct()
    {
        $this->stores = $this->makeStores();
    }

    /*----------------------------------------*
     * Stores
     *----------------------------------------*/

    /**
     * make cache stores from config
     *
     * @return array<\YukataRm\Laravel\Lang\Interfaces\Translation\Cache\Stores\CacheStoreInterface>
     */
    protected function makeStores(): array
    {
        $stores = config("yr-lang.cache.stores", []);

        if (empty($stores)) return [];

        $instances = [];
        foreach ($stores as $store) {
            if (!is_string($store)) throw new \InvalidArgumentException("Cache store must be a class name string.");

            if (!class_exists($store)) throw new \RuntimeException("Cache store class \"{$store}\" does not exist.");

            $storeInstance = new $store();

            if (!$storeInstance instanceof CacheStoreInterface) throw new \RuntimeException("Cache store class \"{$store}\" must implement CacheStoreInterface.");

            $instances[] = $storeInstance;
        }

        return $instances;
    }

    /**
     * add cache store
     *
     * @param \YukataRm\Laravel\Lang\Interfaces\Translation\Cache\Stores\CacheStoreInterface $store
     * @return void
     */
    public function addStore(CacheStoreInterface $store): void
    {
        $this->stores[] = $store;
    }

    /*----------------------------------------*
     * Cache
     *----------------------------------------*/

    /**
     * get translations
     *
     * @param string $key
     * @return array|null
     */
    public function get(string $key): array|null
    {
        $data     = null;
        $hitIndex = null;

        foreach ($this->stores as $index => $store) {
            if (!$store->has($key)) continue;

            $data     = $store->get($key);
            $hitIndex = $index;
            break;
        }

        if ($data === null) return null;

        if ($hitIndex > 0) {
            for ($i = $hitIndex - 1; $i >= 0; $i--) {
                $this->stores[$i]->put($key, $data);
            }
        }

        return $data;
    }

    /**
     * put translations
     *
     * @param string $key
     * @param array $data
     * @return void
     */
    public function put(string $key, array $data): void
    {
        foreach ($this->stores as $store) {
            $store->put($key, $data);
        }
    }

    /**
     * flush all translations
     *
     * @return void
     */
    public function flush(): void
    {
        foreach ($this->stores as $store) {
            $store->flush();
        }
    }

    /**
     * forget translations
     *
     * @param string $key
     * @return void
     */
    public function forget(string $key): void
    {
        foreach ($this->stores as $store) {
            $store->forget($key);
        }
    }
}
