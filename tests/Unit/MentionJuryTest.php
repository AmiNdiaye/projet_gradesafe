<?php

use App\Enums\MentionJury;

it('returns null below 10', function () {
    expect(MentionJury::fromMoyenne(9.99))->toBeNull();
    expect(MentionJury::fromMoyenne(0.0))->toBeNull();
    expect(MentionJury::fromMoyenne(5.5))->toBeNull();
});

it('returns Passable between 10 and 11.99', function () {
    expect(MentionJury::fromMoyenne(10.0))->toBe(MentionJury::Passable);
    expect(MentionJury::fromMoyenne(11.99))->toBe(MentionJury::Passable);
});

it('returns AssezBien between 12 and 13.99', function () {
    expect(MentionJury::fromMoyenne(12.0))->toBe(MentionJury::AssezBien);
    expect(MentionJury::fromMoyenne(13.99))->toBe(MentionJury::AssezBien);
});

it('returns Bien between 14 and 15.99', function () {
    expect(MentionJury::fromMoyenne(14.0))->toBe(MentionJury::Bien);
    expect(MentionJury::fromMoyenne(15.99))->toBe(MentionJury::Bien);
});

it('returns TresBien from 16 and above', function () {
    expect(MentionJury::fromMoyenne(16.0))->toBe(MentionJury::TresBien);
    expect(MentionJury::fromMoyenne(20.0))->toBe(MentionJury::TresBien);
});

it('exposes french labels', function () {
    expect(MentionJury::Passable->label())->toBe('Passable');
    expect(MentionJury::AssezBien->label())->toBe('Assez bien');
    expect(MentionJury::Bien->label())->toBe('Bien');
    expect(MentionJury::TresBien->label())->toBe('Très bien');
});
