<?php

use App\Models\CategoryGuidelineAbstract;
use App\Models\GuidelineAbstract;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('abstract guidelines and faq cards use the fade up animation', function () {
    $html = (string) $this->view('pages.⚡submission-abstract.submission-abstract', [
        'guidelineAbstracts' => collect([(object) ['title' => 'Guideline', 'description' => 'Details']]),
        'faqs' => collect([(object) ['title' => 'Question', 'description' => 'Answer']]),
    ]);

    $document = new DOMDocument;
    $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);

    foreach (['Guideline', 'Frequently asked questions'] as $title) {
        $cards = $xpath->query(
            "//h4[normalize-space(.)='$title']/ancestor::div[contains(concat(' ', normalize-space(@class), ' '), ' animate-fade-up ')]"
        );

        expect($cards->length)->toBe(1);
    }

    expect($html)->toContain('animation-delay-300', 'animation-delay-400', 'Question', 'Answer');
});

test('faq section only displays entries from the faq category in order', function () {
    CategoryGuidelineAbstract::create(['name' => 'First category']);
    $otherCategory = CategoryGuidelineAbstract::create(['name' => 'Guideline']);
    $faqCategory = CategoryGuidelineAbstract::create(['name' => 'faq']);

    GuidelineAbstract::create(['category_id' => $otherCategory->id, 'title' => 'Not a question', 'no_urut' => 1]);
    GuidelineAbstract::create(['category_id' => $faqCategory->id, 'title' => 'Second question', 'no_urut' => 2]);
    GuidelineAbstract::create(['category_id' => $faqCategory->id, 'title' => 'First question', 'no_urut' => 1]);

    $response = $this->get(route('submission-abstract'))->assertOk();

    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);
    $questions = $xpath->query("//h4[normalize-space(.)='Frequently asked questions']/following-sibling::div[contains(concat(' ', normalize-space(@class), ' '), ' collapse ')]/div[contains(concat(' ', normalize-space(@class), ' '), ' collapse-title ')]");

    expect($questions->length)->toBe(2)
        ->and(trim($questions->item(0)->textContent))->toBe('First question')
        ->and(trim($questions->item(1)->textContent))->toBe('Second question');
});
