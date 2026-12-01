<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('schedule foreign keys reference the intended tables', function () {
    $roomForeignKey = collect(Schema::getForeignKeys('schedule_sessions'))
        ->firstWhere('columns', ['room_id']);
    $sessionForeignKey = collect(Schema::getForeignKeys('schedules'))
        ->firstWhere('columns', ['session_id']);

    expect($roomForeignKey)->not->toBeNull()
        ->and($roomForeignKey['foreign_table'])->toBe('master_rooms')
        ->and($roomForeignKey['foreign_columns'])->toBe(['id'])
        ->and($sessionForeignKey)->not->toBeNull()
        ->and($sessionForeignKey['foreign_table'])->toBe('schedule_sessions')
        ->and($sessionForeignKey['foreign_columns'])->toBe(['id']);
});

test('faculty schedule session pivot has a MySQL-compatible unique index', function () {
    $uniqueIndex = collect(Schema::getIndexes('pivot_faculty_schedule_sessions'))
        ->first(fn (array $index): bool => $index['unique']
            && $index['columns'] === ['faculty_id', 'schedule_session_id']);

    expect($uniqueIndex)->not->toBeNull()
        ->and(strlen($uniqueIndex['name']))->toBeLessThanOrEqual(64);
});
