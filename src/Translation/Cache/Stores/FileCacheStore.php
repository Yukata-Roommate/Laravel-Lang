<?php

namespace YukataRm\Laravel\Lang\Translation\Cache\Stores;

use YukataRm\Laravel\Lang\Translation\Cache\Stores\BaseCacheStore;

use Illuminate\Support\Facades\File;

/**
 * Translation File Cache Store
 *
 * @package YukataRm\Laravel\Lang\Translation\Cache\Stores
 */
class FileCacheStore extends BaseCacheStore
{
    /*----------------------------------------*
     * Constructor
     *----------------------------------------*/

    /**
     * cache directory path
     *
     * @var string
     */
    protected string $cachePath;

    /**
     * constructor
     */
    public function __construct()
    {
        $this->cachePath = config("yr-lang.cache.store.file.path", storage_path("framework/cache/lang"));

        $this->ensureCachePathExists();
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
        return "file";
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

        $filePath = $this->filePath($key);

        $content = File::get($filePath);

        return @unserialize($content) ?: null;
    }

    /**
     * whether has key
     *
     * @param string $key
     * @return bool
     */
    public function has(string $key): bool
    {
        $filePath = $this->filePath($key);

        return File::exists($filePath);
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
        $filePath = $this->filePath($key);

        File::put($filePath, serialize($value));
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
        $files = $this->cacheFiles();

        foreach ($files as $file) {
            File::delete($file);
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
        $filePath = $this->filePath($key);

        if (!File::exists($filePath)) return;

        File::delete($filePath);
    }

    /*----------------------------------------*
     * File
     *----------------------------------------*/

    /**
     * ensure cache path exists
     *
     * @return void
     */
    protected function ensureCachePathExists(): void
    {
        if (File::isDirectory($this->cachePath)) return;

        File::makeDirectory($this->cachePath, 0755, true);
    }

    /**
     * get cache file path
     *
     * @param string $key
     * @return string
     */
    protected function filePath(string $key): string
    {
        return $this->cachePath . DIRECTORY_SEPARATOR . md5($key) . ".cache";
    }

    /**
     * get cache files
     *
     * @return array
     */
    protected function cacheFiles(): array
    {
        return File::glob($this->cachePath . DIRECTORY_SEPARATOR . "*.cache");
    }
}
