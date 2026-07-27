<?php

namespace App\Services;

class PortService
{
    public function getPorts($countryCode = null)
    {
        // For simplicity, we could fetch from a free dataset JSON
        // Or if we seeded the ports table, we just return from DB
        $query = \App\Models\Port::query();
        if ($countryCode) {
            $query->where("country_code", $countryCode);
        }
        return $query->get();
    }
}
