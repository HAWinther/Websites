# WinthersComing_Poker

Template for a poker-tools website (equity calculators, ranges and GTO solvers for mixed games), built like the other
WinthersComing sites: every page `X.php` includes `head.php`, `header.php` and `footer.php` around its content in
`X_content.php`; `index.php` sets `$front_page_hero = true` so `header.php` shows `hero_block.php` instead of the banner.
`style/theme.css` is the theme of www.wintherscoming.no with a poker banner and a "POKER SITE ADDITIONS" block at the end.

Pages: `index.php` (front page), `equity.php`, `ranges.php`, `solvers.php`, `games.php`, `about.php`, `404.php`.

## Placeholders

Nothing that is not built is presented as existing. Unbuilt parts are marked with

- `<div class="placeholder-note">...</div>`: a dashed box labelled PLACEHOLDER; delete it when the real content goes in;
- `<span class="status-badge todo">Placeholder</span>` on the front-page cards (switch to `status-badge live` when done).

The links to existing tools (PokerLibrary, PokerCFR, Razz Spot Solver and the razz trainer, hand explorer and
third-street charts on GitHub Pages) and their descriptions are taken from `WinthersComing/projects_content.php`.
The games table in `games_content.php` is based on those descriptions; check it against the library before publishing.

## Images

- `images/hero_range_grid.jpg`, `images/banner_poker.jpg`, `images/card_ranges.jpg`: hold'em starting hands coloured by
  all-in equity against a random hand (Monte Carlo, 200,000 deals per hand); the range card highlights the top 15%
  (196 combinations).
- `images/card_equity.jpg`: AsKs vs QhQd, exact over all 1,712,304 boards (46.2% vs 53.8%).
- `images/card_games.jpg`: hold'em, Omaha and stud hands (illustration).
- `images/poker-tools.png`, `winther*.png`, `github.png`: copied from `WinthersComing/images/`.

## Preview

```bash
php -S localhost:8000 -t WinthersComing_Poker
```

The domain (e.g. a poker.wintherscoming.no subdomain) is not set up; GoatCounter in `head.php` counts into the same
dashboard as the other sites with the host name in front of each path.
