<?php

namespace App\Services\Ghostscript\Process;

class Argument
{
    /**
     * The name.
     *
     * @var string
     */
    protected $name;

    /**
     * The value.
     *
     * @var mixed
     */
    protected $value;

    /**
     * Create argument object.
     *
     * @param string $name
     * @param mixed  $value
     */
    public function __construct(string $name, $value = null)
    {
        $this->name = $name;
        $this->value = $value;
    }

    /**
     * Create argument object from string.
     *
     * @param string $argument
     *
     * @return $this
     */
    public static function fromString(string $argument): self
    {
        $argument = explode('=', $argument, 2);
        $instance = new static(array_shift($argument));

        if (count($argument) > 0) {
            $instance->setValue(array_shift($argument));
        }

        return $instance;
    }

    /**
     * Return argument object as string.
     *
     * @return string
     */
    public function toString(): string
    {
        if (!$this->hasValue()) {
            return $this->getName();
        }

        return sprintf('%s=%s', $this->getName(), $this->getValue());
    }

    /**
     * Get name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Return whether the argument has a value.
     *
     * @return bool
     */
    public function hasValue(): bool
    {
        return null !== $this->value;
    }

    /**
     * Get value.
     *
     * @return mixed
     */
    public function getValue()
    {
        return $this->value;
    }

    /**
     * Set value.
     *
     * @param mixed $value
     *
     * @return $this
     */
    public function setValue($value): Argument
    {
        $this->value = $value;

        return $this;
    }
}
