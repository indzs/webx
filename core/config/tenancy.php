<?php
declare(strict_types=1);

return [

    'tenant_model' => App\Models\Tenant::class,

    'id_generator' => Stancl\Tenancy\UUIDGenerator::class,

    'domain_model' => App\Models\TenantDomain::class,

    'tenant_jobs' => [],

    'central_domains' => [
        'webx2.inds.dev',
    ],

    'bootstrappers' => [
        Stancl\Tenancy\Bootstrappers\CacheTenancyBootstrapper::class,
        Stancl\Tenancy\Bootstrappers\FilesystemTenancyBootstrapper::class,
        Stancl\Tenancy\Bootstrappers\QueueTenancyBootstrapper::class,
    ],

    'database' => [],

    'cache' => [
        'tag_base' => 'tenant',
    ],

    'filesystem' => [
        'disks' => ['public'],
    ],
];
