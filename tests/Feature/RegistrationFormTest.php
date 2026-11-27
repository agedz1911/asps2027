<?php

use App\Filament\Resources\Registrations\Schemas\RegistrationForm;
use App\Models\CategoryReg;
use Filament\Schemas\Schema;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('category options show the category and registration region', function () {
    $first = CategoryReg::create([
        'category_registration' => 'Member',
        'wilayah_registration' => 'Jakarta',
    ]);
    $second = CategoryReg::create([
        'category_registration' => 'Member',
        'wilayah_registration' => 'Bandung',
    ]);

    $select = RegistrationForm::configure(Schema::make())->getComponents()[0];

    expect($select->getOptions())->toBe([
        $first->id => 'Member - Jakarta',
        $second->id => 'Member - Bandung',
    ]);
});
