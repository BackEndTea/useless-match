<?php

declare(strict_types=1);

namespace Backendtea\UselessMatch;

use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

use function count;

/** @implements Rule<Node\Expr\Match_> */
final class NoUselessMatchRule implements Rule
{
    public function getNodeType(): string
    {
        return Node\Expr\Match_::class;
    }

    /** @inheritDoc */
    public function processNode(Node $node, Scope $scope): array
    {
        if (count($node->arms) !== 2) {
            return [];
        }

        foreach ($node->arms as $arm) {
            if ($arm->conds === null) {
                return [
                    RuleErrorBuilder::message(
                        'Match expression has 2 arms, one of which is a default, and should be an if else statement instead.',
                    )->identifier('match.useless')->build(),
                ];
            }
        }

        return [];
    }
}
