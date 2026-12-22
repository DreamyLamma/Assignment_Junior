<?php
declare(strict_types=1);

function formatDecimal(float $value, int $decimals): string
{
    $formatted = number_format($value, $decimals, '.', '');
    $trimmed = rtrim(rtrim($formatted, '0'), '.');
    return $trimmed === '' ? '0' : $trimmed;
}

function calculateElectricity(float $voltage, float $current, float $rateSenPerKwh, int $hours = 24): array
{
    $powerWh = $voltage * $current;
    $powerKw = $powerWh / 1000;
    $rateRmPerKwh = $rateSenPerKwh / 100;

    $rows = [];
    for ($hour = 1; $hour <= $hours; $hour++) {
        $energyKwh = $powerKw * $hour;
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

// Default Value
$voltage = 19.0;
$current = 3.24;
$rateSen = 21.80;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $voltageInput = filter_input(INPUT_POST, 'voltage', FILTER_VALIDATE_FLOAT);
    $currentInput = filter_input(INPUT_POST, 'current', FILTER_VALIDATE_FLOAT);
    $rateInput    = filter_input(INPUT_POST, 'rate', FILTER_VALIDATE_FLOAT);

    if ($voltageInput === false || $voltageInput === null || $voltageInput <= 0) {
        $errors[] = 'Please enter a valid positive Voltage (V).';
    }
    if ($currentInput === false || $currentInput === null || $currentInput <= 0) {
        $errors[] = 'Please enter a valid positive Current (A).';
    }
    if ($rateInput === false || $rateInput === null || $rateInput < 0) {
        $errors[] = 'Please enter a valid Current Rate (sen/kWh).';
    }

    if (empty($errors)) {
        $voltage  = (float) $voltageInput;
        $current  = (float) $currentInput;
        $rateSen  = (float) $rateInput;
    }
}

$result = empty($errors) ? calculateElectricity($voltage, $current, $rateSen, 24) : null;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Electricity Calculator</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light py-4">
  <div class="container" style="max-width: 760px;">
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h1 class="h3 mb-3">Calculate Electricity Rates</h1>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="POST" action="">
          <div class="form-group">
            <label for="voltage">Voltage</label>
            <input type="number" step="any" class="form-control" id="voltage" name="voltage"
                   value="<?= htmlspecialchars((string) $voltage, ENT_QUOTES, 'UTF-8') ?>" required>
            <small class="form-text text-muted">Voltage (V)</small>
          </div>

          <div class="form-group">
            <label for="current">Current</label>
            <input type="number" step="any" class="form-control" id="current" name="current"
                   value="<?= htmlspecialchars((string) $current, ENT_QUOTES, 'UTF-8') ?>" required>
            <small class="form-text text-muted">Ampere (A)</small>
          </div>

          <div class="form-group">
            <label for="rate">CURRENT RATE</label>
            <input type="number" step="any" min="0" class="form-control" id="rate" name="rate"
                   value="<?= htmlspecialchars((string) $rateSen, ENT_QUOTES, 'UTF-8') ?>" required>
            <small class="form-text text-muted">sen/kWh</small>
          </div>

          <div class="text-center">
            <button type="submit" class="btn btn-outline-secondary px-4">calculate</button>
            <a href="<?= htmlspecialchars(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '', ENT_QUOTES, 'UTF-8') ?>"
               class="btn btn-outline-danger px-4 ml-2">reset</a>
          </div>
        </form>
      </div>
    </div>

    <?php if ($result !== null): ?>
      <div class="card shadow-sm mb-4">
        <div class="card-body font-weight-bold text-primary">
          <div>POWER : <?= formatDecimal($result['power_kw'], 5) ?>kw</div>
          <div>RATE : <?= formatDecimal($result['rate_rm'], 3) ?>RM</div>
        </div>
      </div>

      <div class="card shadow-sm">
        <div class="table-responsive">
          <table class="table mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>Hour</th>
                <th>Energy (kWh)</th>
                <th>TOTAL (RM)</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($result['rows'] as $row): ?>
                <tr>
                  <td><strong><?= $row['hour'] ?></strong></td>
                  <td><?= $row['hour'] ?></td>
                  <td><?= formatDecimal($row['energy_kwh'], 5) ?></td>
                  <td><?= number_format($row['total_rm'], 2, '.', '') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>