<?php

declare(strict_types=1);

namespace OpenAPITools\Tests\Generator\Hydrator\DataTests;

use OpenAPITools\Utils\File;
use PHPUnit\Framework\Assert;

final class SharedSchemaWithWebHookHydrators implements GeneratedFilesAssertion
{
    /** @param array<string, File> $files */
    public static function assertGeneratedFiles(array $files): void
    {
        Assert::assertCount(4, $files);

        Assert::assertArrayHasKey('Internal\Hydrators', $files);
        Assert::assertArrayHasKey('Internal\Hydrator\Operation\Root', $files);
        Assert::assertArrayHasKey('Internal\Hydrator\Operation\Again', $files);
        Assert::assertArrayHasKey('Internal\Hydrator\WebHook\Ping', $files);

        Assert::assertStringContainsString('public function getObjectMapperOperation🌀Root(): \ApiClients\Client\GitHub\SharedSchemaWithWebHookHydrators\Internal\Hydrator\Operation\Root', GeneratedFiles::contents($files, 'Internal\Hydrators'));
        Assert::assertStringContainsString('public function getObjectMapperOperation🌀Again(): \ApiClients\Client\GitHub\SharedSchemaWithWebHookHydrators\Internal\Hydrator\Operation\Again', GeneratedFiles::contents($files, 'Internal\Hydrators'));
        Assert::assertStringContainsString('public function getObjectMapperWebHook🪝Ping(): \ApiClients\Client\GitHub\SharedSchemaWithWebHookHydrators\Internal\Hydrator\WebHook\Ping', GeneratedFiles::contents($files, 'Internal\Hydrators'));
        Assert::assertStringContainsString('\'\ApiClients\Client\GitHub\SharedSchemaWithWebHookHydrators\Schema\Shared\' => $this->getObjectMapperOperation🌀Root()->hydrateObject($className, $payload),', GeneratedFiles::contents($files, 'Internal\Hydrators'));
        Assert::assertStringContainsString('\'\ApiClients\Client\GitHub\SharedSchemaWithWebHookHydrators\Schema\Shared\' => $this->getObjectMapperOperation🌀Root()->serializeObject($object),', GeneratedFiles::contents($files, 'Internal\Hydrators'));
        Assert::assertStringNotContainsString('$this->getObjectMapperOperation🌀Again()->', GeneratedFiles::contents($files, 'Internal\Hydrators'));
        Assert::assertStringNotContainsString('$this->getObjectMapperWebHook🪝Ping()->', GeneratedFiles::contents($files, 'Internal\Hydrators'));

        Assert::assertStringContainsString('\'ApiClients\Client\GitHub\SharedSchemaWithWebHookHydrators\Schema\Shared\' => $this->hydrate', GeneratedFiles::contents($files, 'Internal\Hydrator\Operation\Again'));
        Assert::assertStringContainsString('\'ApiClients\Client\GitHub\SharedSchemaWithWebHookHydrators\Schema\Shared\' => $this->hydrate', GeneratedFiles::contents($files, 'Internal\Hydrator\WebHook\Ping'));
    }
}
