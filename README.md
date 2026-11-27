# findJoeys

![JavaScript](https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?logo=javascript)
![TypeScript](https://img.shields.io/badge/TypeScript-4.x%2B-3178C6?logo=typescript&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![No Dependencies](https://img.shields.io/badge/dependencies-none-brightgreen)
![License](https://img.shields.io/badge/license-MIT-blue)
![Cassidoo.co](https://img.shields.io/badge/Cassidoo.co-Newsletter-yellow)

## Cassidoo Newsletter Mon, 16 Nov 2026

A [kangaroo word](https://kangaroowords.com/list/) contains a shorter synonym (its "joey") whose letters appear in order, but not necessarily consecutively. Given a lowercase word and a list of its synonyms, `findJoeys(word, synonyms)` returns all the joeys in the list's original order.

Independent implementations in **JavaScript**, **TypeScript**, and **PHP**. The synonyms are provided, so no dictionary is needed.

## Demo

![Find the joeys demo](preview.png)

`index.html` shows the check as a picture: the word is a row of letter blocks, each synonym sits underneath, and lines connect the letters that match. A synonym that qualifies hops into the kangaroo's pouch. Type your own word and synonyms, or use the example buttons.

**Where to put it:** keep `index.html` in the repo root and `docs/preview.png` next to it. Open `index.html` in a browser, or publish it with GitHub Pages (Settings, Pages, deploy from the `main` branch, root folder).

> **Note:** The page loads the Rubik font from Google Fonts. Offline, it falls back to the system font and still works.

## The idea

A synonym is a joey when both of these are true:

1. It is **shorter** than the word.
2. It is a **subsequence** of the word: you can find all its letters in the word, left to right, skipping letters in between.

To check the second rule, walk through the word once and keep a pointer into the synonym. Every time the current letter of the word equals the next letter the synonym needs, move the pointer forward. If the pointer reaches the end of the synonym, it is a subsequence.

| Term         | Meaning                                                              |
|--------------|----------------------------------------------------------------------|
| Kangaroo word | The word you pass in, for example `blossom`.                        |
| Joey         | A shorter synonym whose letters appear in the word in the same order.|
| Subsequence  | Letters found in order, with gaps allowed (`bloom` in `blossom`).    |

## Files

```
findJoeys.js        JavaScript (CommonJS by default, ES module note included)
findJoeys.ts        TypeScript
findJoeys.php       PHP
index.html          Interactive demo (single file, no build step)
docs/preview.png    Screenshot used by this README
```

## Examples

```
findJoeys("blossom", ["flower", "bloom"])
> ["bloom"]

findJoeys("chocolate", ["cocoa", "candy"])
> ["cocoa"]

findJoeys("cat", ["feline"])
> []
```

Step by step for the first example:

```
word       b l o s s o m

bloom      b l o . . o m     every letter found in order        joey
flower     f is not in "blossom"                                not a joey
```

In the second example, `cocoa` is found as `c` `o` `c` `o` `a` inside `chocolate` (`c h o c o l a t e`), while `candy` fails because there is no `n` after the `a`. In the third example, `feline` is longer than `cat`, so it can never be a joey.

## JavaScript

**File:** `findJoeys.js`

```javascript
function isSubsequence(small, big) {
  let matched = 0;
  for (let i = 0; i < big.length && matched < small.length; i++) {
    if (small[matched] === big[i]) {
      matched++;
    }
  }
  return matched === small.length;
}

function findJoeys(word, synonyms) {
  const letters = Array.from(word);

  return synonyms.filter((synonym) => {
    const joey = Array.from(synonym);
    return (
      joey.length > 0 &&
      joey.length < letters.length &&
      isSubsequence(joey, letters)
    );
  });
}

module.exports = findJoeys;
```

### Usage

**CommonJS / Node.js (default in this repo):**

```javascript
const findJoeys = require("./findJoeys");

findJoeys("blossom", ["flower", "bloom"]); // ["bloom"]
```

## TypeScript

**File:** `findJoeys.ts`

```typescript
function isSubsequence(small: readonly string[], big: readonly string[]): boolean {
  let matched = 0;
  for (let i = 0; i < big.length && matched < small.length; i++) {
    if (small[matched] === big[i]) {
      matched++;
    }
  }
  return matched === small.length;
}

function findJoeys(word: string, synonyms: readonly string[]): string[] {
  const letters = Array.from(word);

  return synonyms.filter((synonym) => {
    const joey = Array.from(synonym);
    return (
      joey.length > 0 &&
      joey.length < letters.length &&
      isSubsequence(joey, letters)
    );
  });
}

export default findJoeys;
```

### Usage

TypeScript compiles to CommonJS or ES Modules depending on the `"module"` setting in your `tsconfig.json`. The source (`export default`) works for both, since `tsc` rewrites the output.

**If targeting ES Modules** (`"module": "esnext"`, `"es2020"`, etc.):

```typescript
import findJoeys from "./findJoeys";

findJoeys("cat", ["feline"]); // []
```

**If targeting CommonJS** (`"module": "commonjs"`), consumers using plain `require` need `.default`:

```javascript
const findJoeys = require("./findJoeys").default;
```

The parameter type is `readonly string[]`, so normal arrays and `as const` arrays are both accepted.

## PHP

**File:** `findJoeys.php`

```php
<?php

function findJoeys(string $word, array $synonyms): array
{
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
```

### Usage

```php
<?php
require_once 'findJoeys.php';

print_r(findJoeys('blossom', ['flower', 'bloom'])); // ['bloom']
```

No Composer package or extension is required (the `/u` regex flag is part of core PCRE). The helper that splits text into characters lives inside the function as a closure, so the only name added to your project is `findJoeys`. To namespace it in a larger project, wrap the function in `namespace App\Util;` and import it with `use function App\Util\findJoeys;`.

## Notes

- Time is `O(S x W)` for `S` synonyms and a word of `W` letters: each synonym is checked with one pass over the word. Extra space is `O(W)`.
- The order of the result matches the order of the input list.
- Duplicates in the list are kept, so `["bloom", "bloom"]` returns both.
- A synonym with the same length as the word is never a joey, even if it is the same word (the joey must be shorter).
- An empty string is never a joey, and an empty list returns `[]`.
- Letters are compared as Unicode characters, so `naïve`, Arabic, and emoji work. Comparison is case sensitive, as the word is lowercase by definition.
- All three implementations are dependency-free.

## License

MIT
