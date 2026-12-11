<?php

namespace App\Models;

class Address
{
    public function __construct(
        private int $addressID,
        private string $street,
        private ?string $houseNumber,
        private string $postalCode,
        private string $city,
        private string $country
    ) {
    }

    public function getAddressID(): int
    {
        return $this->addressID;
    }

    public function getStreet(): string
    {
        return $this->street;
    }

    public function getHouseNumber(): ?string
    {
        return $this->houseNumber;
    }

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function getCountry(): string
    {
        return $this->country;
    }

    // Format the address for display
    public function getFormattedAddress(): string
    {
        return trim($this->street . " " . ($this->houseNumber ?? ""))
            . ", " . $this->postalCode
            . " " . $this->city
            . ", " . $this->country;
    }
}
