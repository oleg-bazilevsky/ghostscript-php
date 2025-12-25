<?php

namespace App\Services\Ghostscript\Device;

use App\Services\Ghostscript\Ghostscript;
use App\Services\Ghostscript\Input;
use App\Services\Ghostscript\Process\Argument;
use App\Services\Ghostscript\Process\Arguments;
use RuntimeException;
use Symfony\Component\Process\Process;

/**
 * The abstract device class.
 *
 * @package GravityMedia\Ghostscript\Devices
 */
abstract class AbstractDevice
{
    /**
     * Use page parameters.
     */
    use CommandLineParameters\PageTrait;

    /**
     * Use interaction parameters.
     */
    use CommandLineParameters\InteractionTrait;

    /**
     * Use other parameters.
     */
    use CommandLineParameters\OtherTrait;

    /**
     * The Ghostscript object.
     *
     * @var Ghostscript
     */
    private $ghostscript;

    /**
     * The arguments object.
     *
     * @var Arguments
     */
    private $arguments;

    /**
     * Create abstract device object.
     *
     * @param Ghostscript $ghostscript
     * @param Arguments   $arguments
     */
    public function __construct(Ghostscript $ghostscript, Arguments $arguments)
    {
        $this->ghostscript = $ghostscript;
        $this->arguments = $arguments;
    }

    /**
     * Get argument.
     *
     * @param string $name
     *
     * @return null|Argument
     */
    protected function getArgument(string $name): ?Argument
    {
        return $this->arguments->getArgument($name);
    }

    /**
     * Whether argument is set.
     *
     * @param string $name
     *
     * @return bool
     */
    protected function hasArgument(string $name): bool
    {
        return null !== $this->getArgument($name);
    }

    /**
     * Get argument value.
     *
     * @param string $name
     *
     * @return null|string
     */
    protected function getArgumentValue(string $name): ?string
    {
        $argument = $this->getArgument($name);
        if (null === $argument) {
            return null;
        }

        return $argument->getValue();
    }

    /**
     * Set argument.
     *
     * @param string $argument
     *
     * @return $this
     */
    protected function setArgument(string $argument)
    {
        $this->arguments->setArgument($argument);

        return $this;
    }

    /**
     * Sanitize input.
     *
     * @param null|string|resource|Input $input
     *
     * @return Input
     */
    protected function sanitizeInput($input): Input
    {
        if (null === $input) {
            $input = $this->ghostscript->getOption('input', new Input());
        }

        if ($input instanceof Input) {
            return $input;
        }

        $instance = new Input();

        if (is_resource($input)) {
            return $instance->setProcessInput($input);
        }

        if (file_exists($input)) {
            return $instance->addFile($input);
        }

        return $instance->setPostScriptCode((string)$input);
    }

    /**
     * Create process arguments.
     *
     * @param Input $input
     *
     * @throws RuntimeException
     *
     * @return array
     */
    protected function createProcessArguments(Input $input): array
    {
        $arguments = array_values($this->arguments->toArray());

        if (null !== $input->getPostScriptCode()) {
            array_push($arguments, '-c', $input->getPostScriptCode());
        }

        if (count($input->getFiles()) > 0) {
            $arguments[] = '-f';
            foreach ($input->getFiles() as $file) {
                if (!is_file($file)) {
                    throw new RuntimeException('Input file does not exist');
                }

                $arguments[] = $file;
            }
        }

        if (null !== $input->getProcessInput()) {
            $arguments[] = '-';
        }

        return $arguments;
    }

    /**
     * Create process object.
     *
     * @param null|string|resource|Input $input
     *
     * @throws RuntimeException
     *
     * @return Process
     */
    public function createProcess($input = null): Process
    {
        $input = $this->sanitizeInput($input);

        $arguments = $this->createProcessArguments($input);
        array_unshift(
            $arguments,
            $this->ghostscript->getOption('bin', Ghostscript::DEFAULT_BINARY)
        );

        return new Process(
            $this->ghostscript->buildCommand($arguments),
            $this->ghostscript->getOption('cwd'),
            $this->ghostscript->getOption('env', []),
            $input->getProcessInput(),
            $this->ghostscript->getOption('timeout', 60)
        );
    }
}
