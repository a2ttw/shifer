<?php declare(strict_types=1);

use App\Library\Config\EncryptedValue;
use App\Library\Config\EnvironmentsEnum;

$pgSqlConfig = [
    'host'      => 'postgres',
    'port'      => 5432,
    'database'  => 'app',
    'username'  => new EncryptedValue('d10b4ceb7e48949d4bed17c0129642adJDxZL3mb2yW1nxrNu5ueKw=='),
    'password'  => new EncryptedValue('29fe67460ecf8926ef69d0dd89075da8Hhp+PNO+UjNa4LfcBrlu+8jnwg0ioHlwNlV2wsXgSb4='),
];

return [
    EnvironmentsEnum::TEST->value => $pgSqlConfig,
    EnvironmentsEnum::DEV->value  => $pgSqlConfig,
    EnvironmentsEnum::PROD->value => [
        'host'      => 'postgres-prod',
        'port'      => 5432,
        'database'  => 'app-prod',
        'username'  => null,
        'password'  => null,
    ],
];
