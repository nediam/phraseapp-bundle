<?php

namespace nediam\PhraseAppBundle\Tests;

use nediam\PhraseAppBundle\Tests\Fixtures\TestKernel;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Yaml\Yaml;

class BundleTest extends TestCase
{
    /** @var string */
    private $tmpDir;

    /** @var TestKernel */
    private $kernel;

    protected function setUp(): void
    {
        $this->tmpDir = sys_get_temp_dir() . '/' . uniqid('phraseapp-bundle-tests', true);
        (new Filesystem())->mkdir($this->tmpDir . '/translations');

        $this->kernel = new TestKernel($this->tmpDir);
        $this->kernel->boot();
    }

    protected function tearDown(): void
    {
        $this->kernel->shutdown();
        (new Filesystem())->remove($this->tmpDir);
    }

    public function testCommandWritesTheTranslationsOfEveryLocale(): void
    {
        self::assertSame(0, $this->update([]));

        self::assertSame(['mail.title' => 'pl-PL title', 'web.title' => 'pl-PL title'], $this->translations('pl'));
        self::assertSame(['mail.title' => 'de-DE title', 'web.title' => 'de-DE title'], $this->translations('de'));
    }

    public function testCommandWritesOnlyTheChosenLocale(): void
    {
        self::assertSame(0, $this->update(['--locale' => 'pl']));

        self::assertSame(['mail.title' => 'pl-PL title', 'web.title' => 'pl-PL title'], $this->translations('pl'));
        self::assertFileDoesNotExist($this->tmpDir . '/translations/messages.de.yml');
    }

    public function testCommandRejectsAnUnknownLocale(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unsupported locales "fr"');

        $this->update(['--locale' => 'fr']);
    }

    private function update(array $input): int
    {
        $command = (new Application($this->kernel))->find('phraseapp:update');

        return (new CommandTester($command))->execute($input);
    }

    private function translations(string $locale): array
    {
        return Yaml::parseFile($this->tmpDir . '/translations/messages.' . $locale . '.yml');
    }
}
