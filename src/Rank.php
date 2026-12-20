<?php

namespace Garak\Card;

enum Rank: string
{
    case Two = '2';
    case Three = '3';
    case Four = '4';
    case Five = '5';
    case Six = '6';
    case Seven = '7';
    case Eight = '8';
    case Nine = '9';
    case Ten = 'T';
    case Jack = 'J';
    case Queen = 'Q';
    case King = 'K';
    case Ace = 'A';
    case Joker = 'w';

    public function toText(): string
    {
        return $this->value;
    }

    public function isJoker(): bool
    {
        return self::Joker === $this;
    }

    /**
     * The thirteen regular ranks, from two to ace.
     *
     * @return list<self>
     */
    public static function regular(): array
    {
        return \array_values(\array_filter(self::cases(), static fn (self $rank): bool => !$rank->isJoker()));
    }

    public function isEqual(self $rank): bool
    {
        return $this === $rank;
    }
}
