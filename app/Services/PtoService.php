<?php

namespace App\Services;

class PtoService
{
    public function calculatePto(int $monthWorked): float
    {
        $pto = $monthWorked * 1.25;

        if ($monthWorked >= 12) {
            $pto += 5;
        }

        return $pto;
    }
}
