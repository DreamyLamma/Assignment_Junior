# Assignment_Junior
## Electricity Calculator

Plain PHP and Bootstrap 4 calculator for power, energy, and 1–24 hour electricity costs.

## What you need
- Laragon with Apache and PHP 8.3+ (MySQL and Mailpit aren't needed)
- A browser
- Internet access for the Bootstrap 4 CDN

## Run it in Laragon
1. Put the project in `C:\laragon\www\Electricity_Calculator`.
2. Start Apache in Laragon.
3. Open `http://localhost/Electricity_Calculator/calculator.php` in your web browser. 

## Usage
- Default values are `19` V, `3.24` A, and `21.80` sen/kWh.
- Voltage and current must be above `0`, rate can be `0` or higher.
- Hit **calculate** for the summary and 24-hour table, or **reset** to clear back to defaults.

## Formulas
- Power (kW) = `(Voltage × Current) / 1000`
- Rate (RM/kWh) = `Rate (sen/kWh) / 100`
- Energy at hour `h` (kWh) = `Power (kW) × h`
- Total at hour `h` (RM) = `Energy (kWh) × Rate (RM/kWh)`
