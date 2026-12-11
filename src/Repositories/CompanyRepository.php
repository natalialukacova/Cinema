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
        $statement = $this->connection->prepare(
            "UPDATE Company
            SET
                name = :name,
                description = :description,
                email = :email,
                phone = :phone,
                address = :address
            WHERE companyID = :companyID"
        );

        $statement->execute([
            "companyID" => $companyID,
            "name" => $data["name"],
            "description" => $data["description"],
            "email" => $data["email"],
            "phone" => $data["phone"],
            "address" => $data["address"]
        ]);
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
