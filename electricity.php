<?php
declare(strict_types=1);

function formatDecimal(float $value, int$decimals): string
{
    $formatted = number_format($value,$decimals, '.', '');
    $trimmed = rtrim(rtrim($formatted, '0'), '.');
    return $trimmed === '' ? '0' :$trimmed;
}

function calculateElectricity(float $voltage, float$current, float $rateSenPerKwh, int$hours = 24): array
{
    $powerWh = $voltage * $current;
    $powerKw =$powerWh / 1000;
    $rateRmPerKwh =$rateSenPerKwh / 100;

    $rows = [];
    for ($hour = 1; $hour <=$hours; $hour++) {$energyKwh = $powerKw * $hour;
        $totalRm = $energyKwh * $rateRmPerKwh;

        $rows[] = [
            'hour' => $hour,
            'energy_kwh' => $energyKwh,
            'total_rm' => $totalRm,
        ];
    }

    return [
        'power_kw' => $powerKw,
        'rate_rm' => $rateRmPerKwh,
        'rows' => $rows,
    ];
}