<?php

return [
    "enable" => [
        "merge" => env("YR_LANG_ENABLE_MERGE", false),
        "cache" => env("YR_LANG_ENABLE_CACHE", false),
    ],

    "cache" => [
        "stores" => [
            \YukataRm\Laravel\Lang\Translation\Cache\Stores\MemoryCacheStore::class,
            \YukataRm\Laravel\Lang\Translation\Cache\Stores\FileCacheStore::class,
        ],

        "store" => [
            "file" => [
                "path" => storage_path("framework/cache/lang"),
            ],

            "memory" => [
                "limit" => env("YR_LANG_CACHE_STORE_MEMORY_LIMIT", 1000),
            ],
        ],
    ],
];
