<?php

namespace App\Services\Ghostscript;

use App\Services\Ghostscript\Device\PdfWrite;
use App\Services\Ghostscript\Process\Arguments;
use RuntimeException;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\ProcessUtils;

/**
 * A try at the simplified GravityMedia/Ghostscript package iteration
 */
class Ghostscript
{
    /**
     * The default binary.
     */
    const DEFAULT_BINARY = 'gs';

    /**
     * The versions.
     *
     * @var string[]
     */
    protected static $versions = [];

    /**
     * The options.
     *
     * @var array
     */
    protected $options;

    /**
     * Create Ghostscript object.
     *
     * @param array $options
     *
     * @throws RuntimeException
     */
    public function __construct(array $options = [])
    {
        $this->options = $options;

        if (version_compare('9.00', $this->getVersion()) > 0) {
            throw new RuntimeException('Ghostscript version 9.00 or higher is required');
        }
    }

    /**
     * Get option.
     *
     * @param string $name
     * @param mixed  $default
     *
     * @return mixed
     */
    public function getOption(string $name, $default = null)
    {
        if (array_key_exists($name, $this->options)) {
            return $this->options[$name];
        }

        return $default;
    }

    /**
     * Get process to identify version.
     *
     * @param string $binary
     *
     * @return Process
     */
    protected function createProcessToIdentifyVersion(string $binary): Process
    {
        return new Process($this->buildCommand([$binary, '--version']));
    }

    /**
     * Get version.
     *
     * @throws RuntimeException
     *
     * @return string
     */
    public function getVersion(): string
    {
        $binary = $this->getOption('bin', static::DEFAULT_BINARY);

        if (!isset(static::$versions[$binary])) {
            $process = $this->createProcessToIdentifyVersion($binary);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new RuntimeException($process->getErrorOutput());
            }

            static::$versions[$binary] = $process->getOutput();
        }

        return static::$versions[$binary];
    }

    /**
     * Create arguments object.
     *
     * @return Arguments
     */
    protected function createArguments(): Arguments
    {
        $arguments = new Arguments();

        if ($this->getOption('quiet', true)) {
            $arguments->addArgument('-q');
        }

        return $arguments;
    }

    /**
     * @param string[] $commandParts
     *
     * @return string
     */
    public function buildCommand(array $commandParts): string
    {
        $commandPartsEscaped = [];
        foreach ($commandParts as $commandPart) {
            $commandPartsEscaped[] = ProcessUtils::escapeArgument($commandPart);
        }

        return implode(' ', $commandPartsEscaped);
    }

    /**
     * Create PDF device object.
     *
     * @param string|null $outputFile
     *
     * @return PdfWrite
     */
    public function createPdfDevice(?string $outputFile = null): PdfWrite
    {
        $device = new PdfWrite($this, $this->createArguments());
        $device->setSafer()
            ->setBatch()
            ->setNoPause();

        if (null === $outputFile) {
            $outputFile = '-';
        }

        $device->setOutputFile($outputFile);

        return $device;
    }
}
