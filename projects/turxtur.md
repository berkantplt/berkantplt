[← Berkant Polat](../README.md)

# turXtur

A tour comparison platform for Turkish travel agencies. Travellers compare the same trip across agencies and book on the agency's own site.

**[turxtur.com](https://turxtur.com)** · [Source code](https://github.com/berkantplt/stayfinder) · Laravel 12, PHP 8.2, MySQL, OpenAI, iyzico

<picture><source media="(prefers-reduced-motion: reduce) and (max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-mobile-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-still.webp"><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur.webp" width="100%" alt="Screen recording of turXtur. Someone searches for Kapadokya, picks three tours, opens the comparison page and hides everything the tours have in common."></picture>

## Cheapest is not always the best deal

In the recording, the 20,000 ₺ tour is the cheapest, but it costs 5,000 ₺ a day. The 28,000 ₺ one costs 4,000 ₺ a day. turXtur [marks both](https://github.com/berkantplt/stayfinder/blob/8d4cfb7ec265d30ea3620c6593ae38598baa717a/app/Support/TourComparison.php#L111): the lowest total and the lowest price per day.

Prices in euros or dollars are converted to lira before they are compared. Services that only one tour includes are picked out, and one button hides everything the tours have in common. No language model is used here, because a comparison has to give the same answer every time.

## Search that gets both the meaning and the exact words

Someone types "a quiet boat trip with swimming stops". Embeddings understand *quiet* but can bury the one tour that literally says *swimming stops*. Full-text search has the opposite problem. So turXtur ranks tours both ways and [fuses the two lists](https://github.com/berkantplt/stayfinder/blob/8d4cfb7ec265d30ea3620c6593ae38598baa717a/app/Services/AiSearch/HybridRanker.php#L51-L67) with reciprocal rank fusion.

<picture><source media="(prefers-reduced-motion: reduce) and (max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-search-mobile-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-search-still.webp"><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-search-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-search.webp" width="100%" alt="Two ranked lists of tours, one by meaning and one by words, merge into a third. The tour ranked third by meaning and first by words ends up first."></picture>

## Matching that knows which mistakes hurt

Each tour is scored on ten traits, such as pace, comfort, crowds and how much walking it takes. The traveller lands on the same ten scales, either from what they write in the chat or from a short quiz.

The gap between them is [not treated equally](https://github.com/berkantplt/stayfinder/blob/8d4cfb7ec265d30ea3620c6593ae38598baa717a/app/Services/Matching/TourMatcher.php#L256). A tour that is too hard for you counts 2.5 times the gap, one that is too easy only 0.4 times. The ranking itself uses no language model, so the same answers always give the same tours.

<picture><source media="(prefers-reduced-motion: reduce) and (max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-match-mobile-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-match-still.webp"><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-match-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-match.webp" width="100%" alt="A quiz question about walking with three answers. As the answer changes, a penalty curve moves with it. It rises steeply for tours harder than the answer and gently for easier ones."></picture>

## A travel advisor whose prices get checked

The chat model can only look up tours through tools. Before a reply goes out, [plain PHP compares the prices in it](https://github.com/berkantplt/stayfinder/blob/8d4cfb7ec265d30ea3620c6593ae38598baa717a/app/Services/Chat/ResponseValidator.php#L40) with what the tools returned. A sentence with a price nobody can account for is dropped.

<picture><source media="(prefers-reduced-motion: reduce) and (max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-price-check-mobile-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-price-check-still.webp"><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-price-check-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-price-check.webp" width="100%" alt="The travel advisor character types a reply. The price 18.900 TL matches the tool result and is highlighted. A sentence claiming 14.500 TL has no match, so it is struck through and removed."></picture>

[How the whole agent works](ai.md#the-agent) has its own page. The price check has a known limit: it confirms that a price exists in the results, not that it belongs to the tour being described. The tour cards next to the reply are filled in by code, so the price shown there is always the right one.

## A listing from a link

Agencies already have their tours on their own websites. They paste the link, and the [importer](https://github.com/berkantplt/stayfinder/blob/8d4cfb7ec265d30ea3620c6593ae38598baa717a/app/Services/TourImport/TourUrlImporter.php#L1793) reads the page and fills in the dates, prices, programme and what is included. Anything it is not sure about stays empty instead of being guessed.

It opens pages it does not control, so it refuses addresses that lead into a private network, and whatever is written on a page is treated as data, never as instructions to the model.

## Everything else it does

| For travellers | For agencies | Behind the scenes |
| :-- | :-- | :-- |
| Filters for dates, visa, budget and departure city | Listings from a pasted link | Agency approval and category licences |
| Day-by-day travel guides for a city and trip length | Campaigns, coupons and extra departure dates | Card payments and subscriptions through iyzico |
| Saved searches that notify you about new tours | Bulk archiving, with 30 days to undo | Exchange rates, sitemaps and traffic reports |
| Favourites, reviews and price drop badges | View and click statistics | Personal data export and account deletion |

1,128 automated tests cover it. The AI has [its own page](ai.md) and its own set of test conversations.

<sub>Agencies, tours and prices in the recordings are made up.</sub>
