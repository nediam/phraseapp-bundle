<?php

namespace nediam\PhraseAppBundle\Tests\Fixtures;

use nediam\PhraseAppBundle\PhraseAppBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Kernel;

class TestKernel extends Kernel implements CompilerPassInterface
{
    /** @var string */
    private $tmpDir;

    public function __construct(string $tmpDir)
    {
        $this->tmpDir = $tmpDir;

        parent::__construct('test', true);
    }

    public function registerBundles(): iterable
    {
        return [new FrameworkBundle(), new PhraseAppBundle()];
    }

    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
        $loader->load(function (ContainerBuilder $container): void {
            $container->loadFromExtension('framework', [
                'secret'               => 'test',
                'http_method_override' => false,
                'translator'           => ['default_path' => $this->tmpDir . '/translations'],
            ]);
            $container->loadFromExtension('phrase_app', [
                'token'             => 'test-token',
                'project_id'        => 'test-project',
                'translations_path' => $this->tmpDir . '/translations',
                'locales'           => ['pl' => 'pl-PL', 'de' => 'de-DE'],
                'catalogues'        => ['messages' => ['tags' => ['web', 'mail'], 'path' => null]],
            ]);
        });
    }

    public function process(ContainerBuilder $container): void
    {
        $container->getDefinition('phrase_app.client')->setClass(FakePhraseAppClient::class);
    }

    protected function getContainerClass(): string
    {
        // Two kernels in one PHP process must not share a compiled container, because its paths are fixed when it is built
        return 'Container' . md5($this->tmpDir);
    }

    public function getProjectDir(): string
    {
        return __DIR__;
    }

    public function getCacheDir(): string
    {
        return $this->tmpDir . '/cache';
    }

    public function getLogDir(): string
    {
        return $this->tmpDir . '/log';
    }
}
