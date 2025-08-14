<?php

namespace YukataRm\Laravel\Lang\Translation\Cache;

use Illuminate\Translation\FileLoader;
use Illuminate\Filesystem\Filesystem;

use YukataRm\Laravel\Lang\Translation\Cacher;

/**
 * Translation Cache Loader
 *
 * @package YukataRm\Laravel\Lang\Translation\Cache
 */
class Loader extends FileLoader
{
    /**
     * translation cacher
     *
     * @var \YukataRm\Laravel\Lang\Translation\Cacher
     */
    protected Cacher $cacher;

    /**
     * constructor
     *
     * @param \Illuminate\Filesystem\Filesystem $files
     * @param array|string $path
     * @param \YukataRm\Laravel\Lang\Translation\Cacher $cacher
     */
    public function __construct(Filesystem $files, array|string $path, Cacher $cacher)
    {
        parent::__construct($files, $path);

        $this->cacher = $cacher;
    }

    /**
     * get cacher instance
     *
     * @return \YukataRm\Laravel\Lang\Translation\Cacher
     */
    public function cacher(): Cacher
    {
        return $this->cacher;
    }

    /**
     * load translations
     *
     * @param string $locale
     * @param string $group
     * @param string|null $namespace
     * @return array
     */
    #[\Override]
    public function load($locale, $group, $namespace = null)
    {
        $cacheKey = $this->getCacheKey($locale, $group, $namespace);

        $cached = $this->cacher->get($cacheKey);

        if ($cached !== null) return $cached;

        $translations = parent::load($locale, $group, $namespace);

        if (!empty($translations)) $this->cacher->put($cacheKey, $translations);

        return $translations;
    }

    /**
     * get cache key
     *
     * @param string $locale
     * @param string $group
     * @param string|null $namespace
     * @return string
     */
    protected function getCacheKey(string $locale, string $group, string|null $namespace = null): string
    {
        $parts = [$locale, $group];

        if ($namespace) $parts[] = $namespace;

        return implode(".", $parts);
    }

    /**
     * flush all translations
     *
     * @return void
     */
    public function flush(): void
    {
        $this->cacher->flush();
    }
}
