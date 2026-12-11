<?php

namespace App\Repositories;

use App\Interfaces\CompanyRepositoryInterface;
use App\Models\Company;
use PDO;
use App\Models\Address;

class CompanyRepository implements CompanyRepositoryInterface
{
    public function __construct(
        private PDO $connection
    ) {
    }

    public function findFirst(): ?Company
    {
        // Get the first company and its address from the database
        // Use query() because the SQL has no user input
        $statement = $this->connection->query(
            "SELECT
                c.companyID,
                c.name,
                c.description,
                c.email,
                c.phone,
                c.address,

                a.addressID AS linkedAddressID,
                a.street,
                a.houseNumber,
                a.postalCode,
                a.city,
                a.country

            FROM Company c
            LEFT JOIN Address a
                ON c.addressID = a.addressID
            ORDER BY c.companyID
            LIMIT 1"
        );

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->mapRowToCompany($row) : null;
    }

    public function update(int $companyID, array $data): void
    {
        $this->connection->beginTransaction();

        try {
            // Find the address linked to the company
            $statement = $this->connection->prepare(
                "SELECT addressID
                FROM Company
                WHERE companyID = :companyID
                FOR UPDATE"
            );

            $statement->execute(["companyID" => $companyID]);
            $company = $statement->fetch(PDO::FETCH_ASSOC);

            if ($company === false) {
                throw new \DomainException("Company not found.");
            }

            $addressData = [
                "street" => $data["street"],
                "houseNumber" => $data["houseNumber"],
                "postalCode" => $data["postalCode"],
                "city" => $data["city"],
                "country" => $data["country"]
            ];

            if ($company["addressID"] === null) {
                // Create an address if the company has none
                $statement = $this->connection->prepare(
                    "INSERT INTO Address (
                        street, houseNumber, postalCode, city, country
                    )
                    VALUES (
                        :street, :houseNumber, :postalCode, :city, :country
                    )"
                );

                $statement->execute($addressData);
                $addressID = (int) $this->connection->lastInsertId();
            } else {
                // Update the existing address
                $addressID = (int) $company["addressID"];

                $statement = $this->connection->prepare(
                    "UPDATE Address
                    SET
                        street = :street,
                        houseNumber = :houseNumber,
                        postalCode = :postalCode,
                        city = :city,
                        country = :country
                    WHERE addressID = :addressID"
                );

                $statement->execute([
                    ...$addressData,
                    "addressID" => $addressID
                ]);
            }

            // Keep the old address field temporarily for existing pages
            $formattedAddress = trim(
                $data["street"] . " " . ($data["houseNumber"] ?? "")
            ) . ", " . $data["postalCode"]
            . " " . $data["city"]
            . ", " . $data["country"];

            $statement = $this->connection->prepare(
                "UPDATE Company
                SET
                    name = :name,
                    description = :description,
                    email = :email,
                    phone = :phone,
                    address = :address,
                    addressID = :addressID
                WHERE companyID = :companyID"
            );

            $statement->execute([
                "companyID" => $companyID,
                "name" => $data["name"],
                "description" => $data["description"],
                "email" => $data["email"],
                "phone" => $data["phone"],
                "address" => $formattedAddress,
                "addressID" => $addressID
            ]);

            $this->connection->commit();

        } catch (\Throwable $error) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }

            throw $error;
        }
    }

    private function mapRowToCompany(array $row): Company
    {
        // Create an Address object if the company has an address
        $addressDetails = null;

        if ($row["linkedAddressID"] !== null) {
            $addressDetails = new Address(
                (int) $row["linkedAddressID"],
                $row["street"],
                $row["houseNumber"],
                $row["postalCode"],
                $row["city"],
                $row["country"]
            );
        }

        // Convert database row into a Company object
        return new Company(
            (int) $row["companyID"],
            $row["name"],
            $row["description"],
            $row["email"],
            $row["phone"],
            $row["address"],
            $addressDetails
        );
    }
}
