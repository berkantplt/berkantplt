<picture><source media="(prefers-reduced-motion: reduce) and (max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/hero-mobile-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/hero-still.webp"><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/hero-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/hero.webp" width="100%" alt="A small rocket bounces across three glowing portals above the name Berkant Polat. Each landing sends a wave of colour through the letters."></picture>

I'm a full-stack developer who builds web platforms with Laravel, AI features that have to show their evidence, and a space game with Swift. The rocket up there is from the game. So is its gravity.

My main project is **turXtur**, a tour comparison platform I have built alone since March 2026, from the database to the design. **Space Jump** is mine alone too.

| | What it is | Built with |
| :-- | :-- | :-- |
| **[turXtur](#user-content-turxtur)** | Tour comparison platform, live at [turxtur.com](https://turxtur.com) | Laravel, MySQL, OpenAI |
| **[AI in turXtur](#user-content-ai-in-turxtur)** | Tool-calling agent, hybrid search, evidence checks, test set | OpenAI, embeddings, plain PHP |
| **[Depo](#user-content-depo)** | Warehouse system run by scanning QR codes | Laravel, Vue 3, Inertia |
| **[Space Jump](#user-content-space-jump)** | iOS arcade game | Swift, SpriteKit |
| **[Jury](#user-content-jury)** | Scoring for project competitions | Laravel, Tailwind CSS |

<br>

## turXtur

The same trip to Cappadocia is sold by several agencies, with different prices, dates and extras. turXtur puts them side by side and shows what actually differs.

<picture><source media="(prefers-reduced-motion: reduce) and (max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-mobile-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-still.webp"><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/turxtur.webp" width="100%" alt="Screen recording of turXtur. Someone searches for Kapadokya, picks three tours, opens the comparison page and hides everything the tours have in common."></picture>

- **[Fair price comparison](projects/turxtur.md#cheapest-is-not-always-the-best-deal).** Total and per-day price, with currencies converted first.
- **[Search by meaning and by exact words](projects/turxtur.md#search-that-gets-both-the-meaning-and-the-exact-words).** Two rankings, fused into one.
- **[Matching that knows which mistakes hurt](projects/turxtur.md#matching-that-knows-which-mistakes-hurt).** Ten traits per tour, no language model in the ranking.
- **[A listing from a link](projects/turxtur.md#a-listing-from-a-link).** Agencies paste a tour page and the form fills itself in.

1,128 automated tests. **[Read the case study](projects/turxtur.md)** · [Visit the site](https://turxtur.com) · [See the code](https://github.com/berkantplt/stayfinder)

<br>

## AI in turXtur

The rule behind all of it: the model reads and writes, code decides. Anything that must be true, such as a price or a date, comes from the database or from plain PHP.

<picture><source media="(prefers-reduced-motion: reduce) and (max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/ai-agent-mobile-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/ai-agent-still.webp"><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/ai-agent-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/ai-agent.webp" width="100%" alt="Isometric circuit board. A message passes a data masking chip and reaches a large chip labelled gpt-5.4, which calls two of four tool chips in turn. The reply then passes a price check chip before it leaves the board."></picture>

- **[A tool-calling agent](projects/ai.md#the-agent).** Four tools, at most three rounds, and a price check on everything it says.
- **[No quote, no score](projects/ai.md#no-quote-no-score).** The model has to quote the sentence it bases a judgement on. If the quote is not there, the judgement is thrown away.
- **[27 conversations it has to pass](projects/ai.md#27-conversations-it-has-to-pass).** Skiing in August, invented discounts, prompt injection. Code marks first, a second model marks the rest.
- **[A model for each job](projects/ai.md#a-model-for-each-job).** The strong one talks, the cheap ones read and sort, and the price check needs none.

**[Read how the AI works](projects/ai.md)**

<br>

## Depo

Every product, dock and boat in the warehouse has a QR code. Scan the product, scan the boat it is going to, enter how many, and the stock is right again. It runs in the phone's browser and installs like an app.

<picture><source media="(prefers-reduced-motion: reduce) and (max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/depo-mobile-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/depo-still.webp"><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/depo-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/depo.webp" width="100%" alt="A phone scans a product's QR code. Three boxes are recorded for a boat, then fly from the warehouse dock onto its deck while the stock number on the floor counts down from 24 to 21."></picture>

- **[Two people cannot take the same last box](projects/depo.md#two-people-one-box).** A row lock and one transaction around the stock.
- **[Finishing a job updates the warehouse](projects/depo.md#a-finished-job-moves-the-stock).** Each task type has its own effect on stock and place.
- **[A camera is the only hardware](projects/depo.md#a-camera-is-the-only-hardware).** Any phone can scan, and Android phones use the reader built into the browser.

**[Read the case study](projects/depo.md)**

<br>

## Space Jump

Bounce from portal to portal, shoot drones, climb. Gravity gets stronger on the way up, and the game has to stay fair while it does.

<picture><source media="(prefers-reduced-motion: reduce) and (max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/space-jump-mobile-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/space-jump-still.webp"><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/space-jump-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/space-jump.webp" width="100%" alt="Four themes of Space Jump side by side. In each one a rocket climbs from portal to portal, collects coins and shoots a drone: a blue planet, a circuit city, a neon grid and burning rocks."></picture>

- **[One square root saved the gold portal](projects/space-jump.md#one-square-root-saved-the-gold-portal).** It had been losing almost half its lift near the top.
- **[Daily rewards without a server](projects/space-jump.md#daily-rewards-without-a-server).** The game notices when someone moves the phone's clock forward.

159 automated tests. **[Read the case study](projects/space-jump.md)**

<br>

## Jury

Each juror rates every project from 1 to 5 on the competition's criteria, once. The ranking follows: average first, then total, then number of jurors.

<picture><source media="(prefers-reduced-motion: reduce) and (max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/jury-mobile-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/jury-still.webp"><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/jury-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/jury.webp" width="100%" alt="Three jurors' scores land on four projects one after another. The bars grow and the projects change places until Sessiz EKG bandı wins with 4.40."></picture>

<br>

## How I work

- **Measure first, then change.** turXtur's chat advisor had its test conversations before it had its code. New search weights are tried on past searches before anyone sees them.
- **Write down why.** My code comments explain the decision, not the line. [This one](https://github.com/berkantplt/stayfinder/blob/90510114206aad31964fc460aa2994857ae6140d/app/Support/TourComparison.php#L26) says why the comparison page uses no AI.
- **"I don't know" beats a guess.** If an agency has not said whether a tour needs a visa, the page leaves it blank. It does not say "no visa".

## Contact

Write to **[info@turxtur.com](mailto:info@turxtur.com)**, about work or about any of these projects. For something technical in turXtur, [open an issue](https://github.com/berkantplt/stayfinder/issues/new) next to the code.

<br>

<sub>The recordings use made-up agencies, tours, prices, projects and scores. Space Jump is animated from the game's own artwork and physics constants. If your system asks for reduced motion, you see still images instead.</sub>
