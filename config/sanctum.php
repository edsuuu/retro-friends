<?php

declare(strict_types=1);

/**
 * Só o que difere do padrão do pacote: o Sanctum usa mergeConfigFrom, então o resto
 * das chaves continua vindo de vendor/laravel/sanctum/config/sanctum.php.
 */
return [
    /**
     * Nenhuma rota do Sanctum é publicada. O csrf-cookie serve a SPA com sessão, e este
     * projeto não tem uma — expor o endpoint só aumentaria a superfície à toa.
     */
    'routes' => false,
];
