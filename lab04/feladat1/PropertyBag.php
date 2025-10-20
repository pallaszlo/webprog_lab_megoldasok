<?php

class PropertyBag {
    private array $data = [];

    public function __get(string $name): mixed {
        return $this->data[$name] ?? null;
    }

    public function __set(string $name, mixed $value): void {
        $this->data[$name] = $value;
    }

    public function __isset(string $name): bool {
        return isset($this->data[$name]);
    }

    public function __unset(string $name): void {
        unset($this->data[$name]);
    }

    public function __toString(): string {
        $result = [];
        foreach ($this->data as $key => $value) {
            if (is_array($value)) {
                $value = json_encode($value);
            } elseif (is_object($value)) {
                $value = get_class($value);
            }
            $result[] = "$key: $value";
        }
        return implode(", ", $result);
    }
}
