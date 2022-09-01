<?php

namespace Axioma\SettingsBundle\Model;

class Metadata
{
    protected bool $isSystem = false;
    protected bool $isVisible = true;
    protected ?string $description = null;

    public function __construct(array $data)
    {
        $this->applyProps($data);
    }

    protected function applyProps(array $data): void
    {
        $unknownProps = [];
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            } else {
                $unknownProps[] = $key;
            }
        }

        if ($unknownProps) {
            throw new \InvalidArgumentException(
                sprintf('%s does not support properties: %s', __CLASS__, join(', ', $unknownProps))
            );
        }
    }

    public function isSystem(): bool
    {
        return $this->isSystem;
    }

    public function isVisible(): bool
    {
        return $this->isVisible;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
}
