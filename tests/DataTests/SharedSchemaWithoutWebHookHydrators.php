<?php

declare(strict_types=1);

namespace OpenAPITools\Tests\Generator\Hydrator\DataTests;

use OpenAPITools\Utils\File;
use PHPUnit\Framework\Assert;

final class SharedSchemaWithoutWebHookHydrators implements GeneratedFilesAssertion
{
    /** @param array<string, File> $files */
    public static function assertGeneratedFiles(array $files): void
    {
        Assert::assertCount(3, $files);

        Assert::assertArrayHasKey('Internal\Hydrators', $files);
        Assert::assertArrayHasKey('Internal\Hydrator\Operation\Root', $files);
        Assert::assertArrayHasKey('Internal\Hydrator\Operation\Again', $files);
        Assert::assertArrayNotHasKey('Internal\Hydrator\WebHook\Ping', $files);

        Assert::assertStringContainsString('public function getObjectMapperOperation🌀Root(): \ApiClients\Client\GitHub\SharedSchemaWithoutWebHookHydrators\Internal\Hydrator\Operation\Root', GeneratedFiles::contents($files, 'Internal\Hydrators'));
        Assert::assertStringContainsString('public function getObjectMapperOperation🌀Again(): \ApiClients\Client\GitHub\SharedSchemaWithoutWebHookHydrators\Internal\Hydrator\Operation\Again', GeneratedFiles::contents($files, 'Internal\Hydrators'));
        Assert::assertStringNotContainsString('\Internal\Hydrator\WebHook\\', GeneratedFiles::contents($files, 'Internal\Hydrators'));
        Assert::assertStringContainsString('\'\ApiClients\Client\GitHub\SharedSchemaWithoutWebHookHydrators\Schema\Shared\' => $this->getObjectMapperOperation🌀Root()->hydrateObject($className, $payload),', GeneratedFiles::contents($files, 'Internal\Hydrators'));
        Assert::assertStringNotContainsString('$this->getObjectMapperOperation🌀Again()->', GeneratedFiles::contents($files, 'Internal\Hydrators'));
    }
}
