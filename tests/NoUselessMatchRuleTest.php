<?php

declare(strict_types=1);

namespace Backendtea\UselessMatch;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/** @extends RuleTestCase<NoUselessMatchRule> */
final class NoUselessMatchRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new NoUselessMatchRule();
    }

    public function testRule(): void
    {
        $this->analyse([__DIR__ . '/data/test-data.php'], [
            [
                'Match expression has 2 arms, one of which is a default, and should be an if else statement instead.',
                7,
            ],
            [
                'Match expression has 2 arms, one of which is a default, and should be an if else statement instead.',
                12,
            ],
        ]);
    }
}
