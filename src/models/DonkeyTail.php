<?php

namespace Mission10\CraftcmsFaker\models;

class DonkeyTail extends Asset
{
    private ?Asset $image;

    private array $pins;

    /**
     * @param  array  $options  Asset options, used when no image is given
     * @param  array  $pins  Each with x, y and element
     */
    public function __construct(array $options = [], array $pins = [], ?Asset $image = null)
    {
        parent::__construct($image?->exportOptions() ?? $options);

        $this->image = $image;
        $this->pins = $pins;
    }

    public function getCanvas(): Asset
    {
        return $this->image ?? $this;
    }

    public function getPins(): array
    {
        return $this->pins;
    }
}
