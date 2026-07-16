<?php

use App\Http\Controllers\ExportController;

/**
 * Tests unitaires — neutralisation de l'injection de formule CSV (logique pure).
 */
function sanitizeCsv($value): string
{
    $controller = new ExportController;
    $method = new ReflectionMethod($controller, 'sanitizeCsvCell');
    $method->setAccessible(true);

    return $method->invoke($controller, $value);
}

test('une cellule commençant par un caractère de formule est préfixée d\'une apostrophe', function () {
    expect(sanitizeCsv('=SUM(A1:A2)'))->toBe("'=SUM(A1:A2)");
    expect(sanitizeCsv('+1+1'))->toBe("'+1+1");
    expect(sanitizeCsv('-2+3'))->toBe("'-2+3");
    expect(sanitizeCsv('@cmd'))->toBe("'@cmd");
    expect(sanitizeCsv("\tTAB"))->toBe("'\tTAB");
});

test('une cellule normale n\'est pas modifiée', function () {
    expect(sanitizeCsv('Produit A'))->toBe('Produit A');
    expect(sanitizeCsv('123'))->toBe('123');
    expect(sanitizeCsv('client@mail.com'))->toBe('client@mail.com'); // @ pas en 1re position
    expect(sanitizeCsv(''))->toBe('');
});

test('les valeurs non-chaîne sont converties en chaîne', function () {
    expect(sanitizeCsv(1000))->toBe('1000');
    expect(sanitizeCsv(null))->toBe('');
});
