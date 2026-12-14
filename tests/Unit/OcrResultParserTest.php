<?php

use App\Services\Ocr\OcrResultParser;

it('parses semicolon separated lines', function () {
    $parser = new OcrResultParser();
    $result = $parser->parse("ETU000001;12;14\nETU000002;8;10");

    expect($result)->toHaveCount(2);
    expect($result[0])->toMatchArray(['matricule' => 'ETU000001', 'note_cc' => 12.0, 'note_exam' => 14.0]);
    expect($result[1])->toMatchArray(['matricule' => 'ETU000002', 'note_cc' => 8.0, 'note_exam' => 10.0]);
});

it('handles comma pipe tab and space separators', function () {
    $parser = new OcrResultParser();
    $result = $parser->parse("ETU001,12,14\nETU002|8|10\nETU003\t15\t16\nETU004 11 13");

    expect($result)->toHaveCount(4);
    expect(array_column($result, 'matricule'))->toBe(['ETU001', 'ETU002', 'ETU003', 'ETU004']);
});

it('normalizes french decimal comma', function () {
    $parser = new OcrResultParser();
    $result = $parser->parse('ETU001 | 12,5 | 13,75');

    expect($result[0]['note_cc'])->toBe(12.5);
    expect($result[0]['note_exam'])->toBe(13.75);
});

it('uppercases matricules automatically', function () {
    $parser = new OcrResultParser();
    $result = $parser->parse('etu001;10;12');

    expect($result[0]['matricule'])->toBe('ETU001');
});

it('rejects notes outside 0 to 20 range', function () {
    $parser = new OcrResultParser();
    // 19 est valide, 21 hors plage → note_exam nullifié
    $result = $parser->parse('ETU002;19;21');

    expect($result)->toHaveCount(1);
    expect($result[0])->toMatchArray(['note_cc' => 19.0, 'note_exam' => null]);
});

it('skips lines with invalid matricules', function () {
    $parser = new OcrResultParser();
    $result = $parser->parse("NOM Prénom CC Exam\nAB;12;14\nETU001;10;12");

    expect($result)->toHaveCount(1);
    expect($result[0]['matricule'])->toBe('ETU001');
});

it('ignores empty lines', function () {
    $parser = new OcrResultParser();
    $result = $parser->parse("\n\nETU001;10;12\n\n\n");

    expect($result)->toHaveCount(1);
});

it('accepts a single note (cc without exam)', function () {
    $parser = new OcrResultParser();
    $result = $parser->parse('ETU001;15');

    expect($result[0])->toMatchArray(['note_cc' => 15.0, 'note_exam' => null]);
});

it('tracks line numbers', function () {
    $parser = new OcrResultParser();
    $result = $parser->parse("ETU001;10;12\nbogus\nETU002;8;10");

    expect($result[0]['ligne'])->toBe(1);
    expect($result[1]['ligne'])->toBe(3);
});
