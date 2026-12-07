<?php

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
