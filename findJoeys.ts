/**
 * Checks whether every letter of `small` appears in `big`, in the same order
 * but not necessarily next to each other.
 *
 * @param small - Letters of the candidate joey.
 * @param big - Letters of the kangaroo word.
 * @returns True if `small` is a subsequence of `big`.
 */
function isSubsequence(small: readonly string[], big: readonly string[]): boolean {
  let matched = 0;
  for (let i = 0; i < big.length && matched < small.length; i++) {
    if (small[matched] === big[i]) {
      matched++;
    }
  }
  return matched === small.length;
}

/**
 * Finds the joeys of a kangaroo word.
 *
 * A joey is a synonym that is shorter than the word and whose letters appear
 * in the word in the same order, but not necessarily consecutively
 * (for example "bloom" is a joey of "blossom").
 *
 * Letters are compared as Unicode characters, so accented letters and emoji
 * are never split in half. Comparison is case sensitive.
 *
 * Time: O(S * W) for S synonyms and a word of W letters.
 *
 * @param word - The lowercase kangaroo word.
 * @param synonyms - Synonyms of the word, as provided.
 * @returns The joeys, in the original order of `synonyms`. Duplicates in
 *   `synonyms` are kept. A synonym equal in length to the word (or longer),
 *   and an empty string, is never a joey.
 *
 * @example
 * ```ts
 * findJoeys("blossom", ["flower", "bloom"]);   // ["bloom"]
 * findJoeys("chocolate", ["cocoa", "candy"]);  // ["cocoa"]
 * findJoeys("cat", ["feline"]);                // []
 * ```
 */
function findJoeys(word: string, synonyms: readonly string[]): string[] {
  // Array.from splits by code point and works without "downlevelIteration"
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

export default findJoeys; // remove this line if not using ES modules
