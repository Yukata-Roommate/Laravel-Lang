<?php

namespace YukataRm\Laravel\Lang\Commands;

use YukataRm\Laravel\Command\BaseCommand;

use YukataRm\Laravel\Lang\Translation\Cache\Translator;

/**
 * Clear Lang Command
 *
 * @package YukataRm\Laravel\Lang\Commands
 */
class ClearLangCommand extends BaseCommand
{
    /**
     * command signature
     *
     * @var string
     */
    protected $signature = "lang:clear";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Remove the translation cache file";

    /*----------------------------------------*
     * Parameter
     *----------------------------------------*/

    /**
     * set parameter
     *
     * @return void
     */
    protected function setParameter(): void {}

    /*----------------------------------------*
     * Process
     *----------------------------------------*/

    /**
     * run command process
     *
     * @return array<mixed>
     */
    protected function process(): array
    {
        if (!config("yr-lang.enable.cache", false)) return [];

        $translator = app("translator");

        if (!$translator instanceof Translator) throw new \RuntimeException("Translator is invalid.");

        $translator->clearResolvedCache();

        $this->outputInfo("Translation cache cleared successfully.");

        return [];
    }
}
