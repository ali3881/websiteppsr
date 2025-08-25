<?php
/**
 * PPSR Client wrapper class
 * Version: 1.0.1
 * Generated: 2025-05-15T15:17:02.864544
 *
 * Provides a simple OOP interface that the rest of the site expects.
 * Internally it leverages the functional helpers defined in soap_client.php
 * to perform VIN and Registration searches.
 */

declare(strict_types=1);

require_once __DIR__ . '/soap_client.php';

class PpsrClient
{
    /**
     * Plugin/library version.
     */
    public const VERSION = '1.0.1';

    /**
     * Perform a VIN search
     *
     * @param string      $vin   Vehicle Identification Number
     * @param string|null $state Optional Australian state code (NSW, QLD, etc.)
     * @return array
     */
    public function searchByVin(string $vin, ?string $state = null): array
    {
        // Note: state currently ignored for VIN searches in PPSR.
        return searchPpsrByVin($vin);
    }

    /**
     * Perform a Registration Number search
     *
     * @param string      $rego  Registration / plate number
     * @param string|null $state Australian state code
     * @return array
     */
    public function searchByRegistration(string $rego, ?string $state = null): array
    {
        return searchPpsrByRego($rego, $state);
    }
}
