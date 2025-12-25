<?php

namespace App\Services\Ghostscript\Device;

use App\Services\Ghostscript\Enum\PdfSettings;
use App\Services\Ghostscript\Ghostscript;
use App\Services\Ghostscript\Input;
use App\Services\Ghostscript\Process\Arguments;
use InvalidArgumentException;

class PdfWrite extends AbstractDevice
{
    /**
     * Use distiller parameters.
     */
    use DistillerParametersTrait;

    /**
     * The Ghostscript binary version.
     *
     * @var string
     */
    protected $ghostscriptVersion;

    /**
     * Create PDF write device object.
     *
     * @param Ghostscript $ghostscript
     * @param Arguments $arguments
     */
    public function __construct(Ghostscript $ghostscript, Arguments $arguments)
    {
        parent::__construct($ghostscript, $arguments->setArgument('-sDEVICE=pdfwrite'));

        $this->ghostscriptVersion = $ghostscript->getVersion();
        $this->setPdfSettings(PdfSettings::__DEFAULT);
    }

    /**
     * Get output file.
     *
     * @return null|string
     */
    public function getOutputFile(): ?string
    {
        return $this->getArgumentValue('-sOutputFile');
    }

    /**
     * Set output file.
     *
     * @param string $outputFile
     *
     * @return $this
     */
    public function setOutputFile(string $outputFile): self
    {
        $this->setArgument('-sOutputFile=' . $outputFile);

        return $this;
    }

    /**
     * Get PDF settings.
     *
     * @return string
     */
    public function getPdfSettings(): string
    {
        return ltrim($this->getArgumentValue('-dPDFSETTINGS'), '/');
    }

    /**
     * Set PDF settings.
     *
     * @param string $pdfSettings
     *
     * @return $this
     * @throws InvalidArgumentException
     *
     */
    public function setPdfSettings(string $pdfSettings): self
    {
        $pdfSettings = ltrim($pdfSettings, '/');
        if (!in_array($pdfSettings, PdfSettings::values())) {
            throw new InvalidArgumentException('Invalid PDF settings argument');
        }

        $this->setArgument(sprintf('-dPDFSETTINGS=/%s', $pdfSettings));

        return $this;
    }

    /**
     * Get Printed settings.
     *
     * @return string
     */
    public function getPrinted(): string
    {
        return $this->getArgumentValue('-dPrinted');
    }

    /**
     * Set Printed settings.
     *
     * @param bool $value
     *
     * @return $this
     * @throws InvalidArgumentException
     *
     */
    public function setPrinted(bool $value = true): self
    {
        $this->setArgument(sprintf('-dPrinted=%s', $value ? 'true' : 'false'));

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    protected function createProcessArguments(Input $input): array
    {
        $code = $input->getPostScriptCode();
        if (null === $code) {
            $code = '';
        }

        /**
         * Make sure .setpdfwrite gets called when using Ghostscript version less than 9.50:
         * This operator conditions the environment for the pdfwrite output device. It is a shorthand for setting parameters
         * that have been deemed benificial. While not strictly necessary, it is usually helpful to set call this when using
         * the pdfwrite device.
         *
         * @link https://ghostscript.com/doc/current/Language.htm#.setpdfwrite
         */
        if (version_compare($this->ghostscriptVersion, '9.50', '<') && false === strstr($code, '.setpdfwrite')) {
            $input->setPostScriptCode(ltrim($code . ' .setpdfwrite', ' '));
        }

        return parent::createProcessArguments($input);
    }
}
