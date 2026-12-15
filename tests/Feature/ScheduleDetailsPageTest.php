<?php

use App\Models\CategorySession;
use App\Models\Faculty;
use App\Models\MasterRoom;
use App\Models\ScheduleSession;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createScheduleSession(array $attributes = []): ScheduleSession
{
    return ScheduleSession::create(array_merge([
        'category_session_id' => CategorySession::create(['name' => 'Symposium'])->id,
        'title' => 'Selected session',
        'date' => '2027-10-13',
        'time' => '09:00 - 10:00',
        'room_id' => MasterRoom::create(['name' => 'Room 101'])->id,
    ], $attributes));
}

test('view details links to the selected session and displays its related data', function () {
    $session = createScheduleSession();
    $otherSession = createScheduleSession(['title' => 'Other session']);
    $moderator = Faculty::create([
        'name' => 'Moderator Name',
        'country' => 'Indonesia',
        'image' => 'faculties/moderator.jpg',
        'description' => 'Moderator biography',
    ]);
    $panelist = Faculty::create(['name' => 'Panelist Name', 'country' => 'Japan']);
    $otherFaculty = Faculty::create(['name' => 'Unrelated Faculty']);
    $session->faculties()->attach($moderator);
    $otherSession->faculties()->attach($otherFaculty);
    $later = $session->schedules()->create(['topic_title' => 'Later topic', 'speaker' => 'Later speaker', 'time' => '09:30', 'sort' => 2]);
    $earlier = $session->schedules()->create(['topic_title' => 'Earlier topic', 'speaker' => 'Earlier speaker', 'time' => '09:00', 'sort' => 1]);
    $later->faculties()->attach($panelist);
    $earlier->faculties()->attach($panelist);
    $otherSession->schedules()->create(['topic_title' => 'Unrelated topic', 'speaker' => 'Other speaker']);

    $this->get(route('at-glance'))
        ->assertOk()
        ->assertSee('href="'.route('schedule', $session).'"', false)
        ->assertSee('href="'.route('schedule', $otherSession).'"', false);

    $response = $this->get(route('schedule', $session))
        ->assertOk()
        ->assertSeeInOrder(['Symposium', 'Selected session', '13 October 2027', '09:00 - 10:00', 'Room 101'])
        ->assertSeeInOrder(['Moderator / Course Director', 'Moderator Name', 'Moderator biography', 'Faculty', 'Panelist Name', 'Programme', 'Earlier topic', 'Later topic'])
        ->assertSee('Indonesia')
        ->assertSee('Japan')
        ->assertSee('faculties/moderator.jpg')
        ->assertSee('Earlier speaker')
        ->assertSee('Later speaker')
        ->assertDontSee('Unrelated Faculty')
        ->assertDontSee('Unrelated topic')
        ->assertDontSee('No session details available.');

    expect(substr_count($response->getContent(), 'Panelist Name'))->toBe(1);
});

test('long biographies can be expanded and the programme links back to the schedule', function () {
    $session = createScheduleSession();
    $biography = str_repeat('Experience in surgery. ', 8);
    $faculty = Faculty::create(['name' => 'Dr Example', 'description' => $biography]);
    $session->faculties()->attach($faculty);
    $session->schedules()->create(['topic_title' => 'First topic', 'speaker' => 'First speaker', 'time' => '09:00']);

    $this->get(route('schedule', $session))
        ->assertOk()
        ->assertSee('href="'.route('at-glance').'"', false)
        ->assertSee('Back to Program at Glance')
        ->assertSeeInOrder(['Dr Example', '<details>', 'Read biography', $biography, '</details>'], false)
        ->assertSeeInOrder(['Programme', '<ol', '09:00', 'First topic', 'First speaker', '</ol>'], false);
});

test('session and faculty cards have the topic-style hover animation', function () {
    $session = createScheduleSession();
    $faculty = Faculty::create(['name' => 'Dr Example']);
    $session->faculties()->attach($faculty);
    $topic = $session->schedules()->create(['topic_title' => 'Topic', 'speaker' => 'Speaker']);
    $topic->faculties()->attach($faculty);

    $html = $this->get(route('schedule', $session))->assertOk()->getContent();
    $document = new DOMDocument;
    $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);

    foreach (['card' => 4, 'faculty' => 2] as $group => $expected) {
        $cards = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' group/$group ')]");
        $animatedCards = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' group/$group ') and contains(@class, 'motion-safe:hover:-translate-y-0.5') and span[contains(@class, 'group-hover/$group:scale-x-100')]]");

        expect($cards->length)->toBe($expected)
            ->and($animatedCards->length)->toBe($expected);
    }
});

test('empty sessions show placeholders and missing sessions return not found', function () {
    $session = createScheduleSession(['time' => null]);

    $this->get(route('schedule', $session))
        ->assertOk()
        ->assertSee('To be announced')
        ->assertSee('No faculty available.')
        ->assertSee('No session details available.');

    $this->get(route('schedule', ['session' => 99999]))->assertNotFound();
});
