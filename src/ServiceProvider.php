<?php

namespace YukataRm\Laravel\Lang;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;

use YukataRm\Laravel\Lang\Commands\PublishStubsCommand;
use YukataRm\Laravel\Lang\Commands\ClearLangCommand;

use YukataRm\Laravel\Lang\Translation\Merger;
use Illuminate\Support\Facades\Lang;

use YukataRm\Laravel\Lang\Translation\Cacher;
use YukataRm\Laravel\Lang\Translation\Cache\Loader;
use YukataRm\Laravel\Lang\Translation\Cache\Translator;

/**
 * Lang Service Provider
 *
 * @package YukataRm\Laravel\Lang
 */
class ServiceProvider extends BaseServiceProvider
{
    /*----------------------------------------*
     * Boot
     *----------------------------------------*/

    /**
     * boot
     *
     * @return void
     */
    public function boot(): void
    {
        $this->bootCommands();
        $this->bootMergedTranslations();
    }

    /**
     * boot commands
     *
     * @return void
     */
    protected function bootCommands(): void
    {
        if (!$this->app->runningInConsole()) return;

        $this->commands([
            PublishStubsCommand::class,
            ClearLangCommand::class,
        ]);

        $this->optimizes(
            clear: "lang:clear",
        );
    }

    /**
     * boot merged translations
     *
     * @return void
     */
    protected function bootMergedTranslations(): void
    {
        if (!config("yr-lang.enable.merge", false)) return;

        $paths = [
            __DIR__ . "/../langs",
            lang_path(),
        ];

        $merger = new Merger();

        $merger->setPaths($paths);

        foreach ($merger->get() as [$locale, $translations]) {
            Lang::addLines($translations, $locale, "*");
        }
    }

    /*----------------------------------------*
     * Register
     *----------------------------------------*/

    /**
     * register
     *
     * @return void
     */
    public function register()
    {
        $this->registerConfigs();

        if ($this->app["config"]->get("yr-lang.enable.cache", false)) $this->registerCacheSystem();
    }

    /**
     * register configs
     *
     * @return void
     */
    protected function registerConfigs()
    {
        $this->mergeConfigFrom(__DIR__ . "/../configs/yr-lang.php", "yr-lang");
    }

    /**
     * register cache system
     *
     * @return void
     */
    protected function registerCacheSystem(): void
    {
        $this->app->singleton(Cacher::class, function ($app) {
            return new Cacher();
        });

        $this->app->extend("translation.loader", function ($loader, $app) {
            if (!config("yr-lang.enable.cache", false)) return $loader;

            $files  = $app["files"];
            $path   = $app["path.lang"];
            $cacher = $app->make(Cacher::class);

            return new Loader($files, $path, $cacher);
        });

        $this->app->extend("translator", function ($translator, $app) {
            if (!config("yr-lang.enable.cache", false)) return $translator;

            $loader = $app["translation.loader"];
            $locale = $app["config"]["app.locale"];

            $trans = new Translator($loader, $locale);

            $trans->setFallback($app["config"]["app.fallback_locale"]);

            return $trans;
        });
    }
}
