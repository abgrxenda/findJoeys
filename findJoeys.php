<?php

/**
 * Finds the joeys of a kangaroo word.
 *
 * A joey is a synonym that is shorter than the word and whose letters appear
 * in the word in the same order, but not necessarily consecutively
 * (for example "bloom" is a joey of "blossom").
 *
 * Letters are compared as UTF-8 characters, so multibyte letters (Arabic,
 * Turkish, accents, emoji) are never split in half. Comparison is case
 * sensitive.
 *
 * Time: O(S * W) for S synonyms and a word of W letters.
 *
 * @param string   $word     The lowercase kangaroo word.
 * @param string[] $synonyms Synonyms of the word, as provided.
 * @return string[] The joeys, in the original order of $synonyms, as a list
 *                  (keys 0, 1, 2, ...). Duplicates in $synonyms are kept. A
 *                  synonym equal in length to the word (or longer), and an
 *                  empty string, is never a joey.
 *
 * @throws InvalidArgumentException If the word or a synonym is not valid UTF-8.
 *
 * @example
 * findJoeys('blossom', ['flower', 'bloom']);   // ['bloom']
 * findJoeys('chocolate', ['cocoa', 'candy']);  // ['cocoa']
 * findJoeys('cat', ['feline']);                // []
 */
function findJoeys(string $word, array $synonyms): array
{
    // Splits a string into UTF-8 characters (kept inside the function so it
    // cannot clash with other functions in your project).
    $split = static function (string $text): array {
        $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);

        if ($chars === false) {
            throw new InvalidArgumentException('Input is not valid UTF-8.');
        }

        return $chars;
    };

    $letters = $split($word);
    $count   = count($letters);
    $joeys   = [];

    foreach ($synonyms as $synonym) {
        $joey   = $split($synonym);
        $length = count($joey);

        if ($length === 0 || $length >= $count) {
            continue;
        }

        // Walk through the word once, matching the joey's letters in order
        $matched = 0;
        for ($i = 0; $i < $count && $matched < $length; $i++) {
            if ($joey[$matched] === $letters[$i]) {
                $matched++;
            }
        }

        if ($matched === $length) {
            $joeys[] = $synonym;
        }
    }

    return $joeys;
}
