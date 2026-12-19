<?php

namespace Garak\Card;

enum Suit: string
{
    case Clubs = 'c';
    case Diamonds = 'd';
    case Hearts = 'h';
    case Spades = 's';
    case BlackJoker = 'b';
    case RedJoker = 'r';

    public function toText(): string
    {
        return match ($this) {
            self::BlackJoker, self::RedJoker => $this->value,
            default => $this->getSymbol(),
        };
    }

    public function toUnicode(): string
    {
        return match ($this) {
            self::Clubs => '♣️',
            self::Diamonds => '♦️',
            self::Hearts => '♥️',
            self::Spades => '♠️',
            default => throw new \LogicException(\sprintf('Suit %s has no unicode representation.', $this->value)),
        };
    }

    public function getSymbol(): string
    {
        return match ($this) {
            self::Clubs => '♣',
            self::Diamonds => '♦',
            self::Hearts => '♥',
            self::Spades => '♠',
            default => throw new \LogicException(\sprintf('Suit %s has no symbol.', $this->value)),
        };
    }

    public function getColor(): Color
    {
        return match ($this) {
            self::Diamonds, self::Hearts, self::RedJoker => Color::Red,
            self::Clubs, self::Spades, self::BlackJoker => Color::Black,
        };
    }

    public function isJoker(): bool
    {
        return self::BlackJoker === $this || self::RedJoker === $this;
    }

    /**
     * The four regular suits: clubs, diamonds, hearts, spades.
     *
     * @return list<self>
     */
    public static function regular(): array
    {
        return [self::Clubs, self::Diamonds, self::Hearts, self::Spades];
    }

    /**
     * The two joker suits: black and red.
     *
     * @return list<self>
     */
    public static function jokers(): array
    {
        return [self::BlackJoker, self::RedJoker];
    }

    public function isEqual(self $suit): bool
    {
        return $this === $suit;
    }
}
