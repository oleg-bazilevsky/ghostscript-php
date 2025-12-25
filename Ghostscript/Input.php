<?php

namespace App\Services\Ghostscript;

use InvalidArgumentException;
use Symfony\Component\Process\ProcessUtils;

class Input
{
    /**
     * The process input.
     *
     * @var null|string|resource
     */
    private $processInput;

    /**
     * The PostScript code.
     *
     * @var null|string
     */
    private $postScriptCode;

    /**
     * The files.
     *
     * @var null|string[]
     */
    private $files;

    /**
     * Get process input.
     *
     * @return null|string|resource
     */
    public function getProcessInput()
    {
        return $this->processInput;
    }

    /**
     * Set process input.
     *
     * @param mixed $processInput
     *
     * @throws InvalidArgumentException
     *
     * @return $this
     */
    public function setProcessInput($processInput): Input
    {
        $this->processInput = ProcessUtils::validateInput(__METHOD__, $processInput);

        return $this;
    }

    /**
     * Get PostScript code.
     *
     * @return null|string
     */
    public function getPostScriptCode(): ?string
    {
        return $this->postScriptCode;
    }

    /**
     * Set PostScript code.
     *
     * @param string|null $postScriptCode
     *
     * @return $this
     */
    public function setPostScriptCode(?string $postScriptCode): Input
    {
        $this->postScriptCode = $postScriptCode;

        return $this;
    }

    /**
     * Get files.
     *
     * @return string[]
     */
    public function getFiles(): array
    {
        if (null === $this->files) {
            return [];
        }

        return $this->files;
    }

    /**
     * Add file.
     *
     * @param string $file
     *
     * @return $this
     */
    public function addFile(string $file): Input
    {
        if (null === $this->files) {
            $this->files = [];
        }

        $this->files[] = $file;

        return $this;
    }

    /**
     * Set files.
     *
     * @param string[] $files
     *
     * @return $this
     */
    public function setFiles(array $files): Input
    {
        $this->files = $files;

        return $this;
    }
}
