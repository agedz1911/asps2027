<?php

use App\Models\CategoryFaculty;
use App\Models\Faculty;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('faculties and categories can be attached and read from both sides with timestamps', function () {
    $faculty = Faculty::create(['name' => 'Faculty A']);
    $otherFaculty = Faculty::create(['name' => 'Faculty B']);
    $category = CategoryFaculty::create(['name' => 'Category A']);
    $otherCategory = CategoryFaculty::create(['name' => 'Category B']);

    $faculty->categoryFaculties()->attach([$category->id, $otherCategory->id]);
    $category->faculties()->attach($otherFaculty->id);

    expect($faculty->categoryFaculties()->pluck('category_faculties.id')->all())
        ->toEqualCanonicalizing([$category->id, $otherCategory->id])
        ->and($category->faculties()->pluck('faculties.id')->all())
        ->toEqualCanonicalizing([$faculty->id, $otherFaculty->id]);

    $pivot = $faculty->categoryFaculties()->whereKey($category->id)->firstOrFail()->pivot;
    $reversePivot = $category->faculties()->whereKey($otherFaculty->id)->firstOrFail()->pivot;

    expect($pivot->created_at)->not->toBeNull()
        ->and($pivot->updated_at)->not->toBeNull()
        ->and($reversePivot->created_at)->not->toBeNull()
        ->and($reversePivot->updated_at)->not->toBeNull();
});
