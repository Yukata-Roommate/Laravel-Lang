<?php

namespace YukataRm\Laravel\Lang\Translation\Cache;

use Illuminate\Translation\Translator as BaseTranslator;

use YukataRm\Laravel\Lang\Translation\Cache\Loader;

/**
 * Translation Cache Translator
 *
 * @package YukataRm\Laravel\Lang\Translation\Cache
 */
class Translator extends BaseTranslator
{
    /**
     * resolved cache
     *
     * @var array
     */
    protected $resolvedCache = [];

    /**
     * get translation
     *
     * @param string $key
     * @param array $replace
     * @param string|null $locale
     * @param bool $fallback
     * @return string|array
     */
    #[\Override]
    public function get($key, array $replace = [], $locale = null, $fallback = true)
    {
        $locale = $locale ?: $this->locale;

        $cacheKey = $this->getResolvedCacheKey($key, $locale);

        if (isset($this->resolvedCache[$cacheKey])) return $this->makeReplacements($this->resolvedCache[$cacheKey], $replace);

        $translation = parent::get($key, $replace, $locale, $fallback);

        if ($translation !== $key) $this->resolvedCache[$cacheKey] = $translation;

        return $translation;
    }

    /**
     * choice translation by number
     *
     * @param string $key
     * @param \Countable|int|float|array $number
     * @param array $replace
     * @param string|null $locale
     * @return string
     */
    #[\Override]
    public function choice($key, $number, array $replace = [], $locale = null)
    {
        $locale = $locale ?: $this->locale;

        $cacheKey = $this->getResolvedCacheKey($key, $locale) . ".{$number}";

        if (isset($this->resolvedCache[$cacheKey])) return $this->makeReplacements($this->resolvedCache[$cacheKey], $replace);

        $translation = parent::choice($key, $number, $replace, $locale);

        if ($translation !== $key) $this->resolvedCache[$cacheKey] = $translation;

        return $translation;
    }

    /**
     * get resolved cache key
     *
     * @param string $key
     * @param string $locale
     * @return string
     */
    protected function getResolvedCacheKey($key, $locale)
    {
        return "{$locale}:{$key}";
    }

    /**
     * clear resolved cache
     *
     * @return void
     */
    public function clearResolvedCache(): void
    {
        $this->resolvedCache = [];

        if (!$this->loader instanceof Loader) return;

        $this->loader->flush();
    }
}
