<?php

namespace App\Services\Ghostscript\Device\CommandLineParameters;

trait PageTrait
{
    /**
     * Get argument value.
     *
     * @param string $name
     *
     * @return null|string
     */
    abstract protected function getArgumentValue(string $name): ?string;

    /**
     * Set argument.
     *
     * @param string $argument
     *
     * @return $this
     */
    abstract protected function setArgument(string $argument);

    /**
     * Get FirstPage parameter value
     *
     * @return string|null
     */
    public function getFirstPage(): ?string
    {
        return $this->getArgumentValue('-dFirstPage');
    }

    /**
     * Set FirstPage parameter
     * Begins processing on the designated page of the document.
     *
     * @param int $firstPage.
     *
     * @return $this
     */
    public function setFirstPage(int $firstPage): self
    {
        $this->setArgument(sprintf('-dFirstPage=%d', $firstPage));

        return $this;
    }

    /**
     * Get LastPage parameter value
     *
     * @return string|null
     */
    public function getLastPage(): ?string
    {
        return $this->getArgumentValue('-dLastPage');
    }

    /**
     * Set LastPage parameter
     * Stops processing after the designated page of the document.
     *
     * @param int $lastPage.
     *
     * @return $this
     */
    public function setLastPage(int $lastPage): self
    {
        $this->setArgument(sprintf('-dLastPage=%d', $lastPage));

        return $this;
    }
}
