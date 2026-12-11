# Websites

The source (PHP) of my four websites:

| Folder | Site | What it is |
|---|---|---|
| `WinthersComing/` | https://www.wintherscoming.no/ | My personal website |
| `WinthersComing_CMB/` | https://cmb.wintherscoming.no/ | The course website of AST5220 (Cosmology II): lecture notes (`theory_*.php`), the project milestones, problems, schedules, literature and the slides and notes as PDFs in `pdfs/` |
| `WinthersComing_FML/` | https://fml.wintherscoming.no/ | A copy of the website of my library FML (the original is `Documentation/website` in the [FML repository](https://github.com/HAWinther/FML)); see its own `README.md` |
| `WinthersComing_AST1010/` | https://ast1010.wintherscoming.no/ | Exam training for AST1010 (Astronomi, in Norwegian): the quiz (questions in `database.json`), the formula collection and the leaderboard. `save.php` and `feedback.php` write the leaderboard and the feedback to `ast1010_data/` next to the site folder on the server (not reachable from the web, see `storage.php`); feedback is also e-mailed |

## Layout

The four sites are built the same way: every page `X.php` includes the shared `head.php`, `header.php` and
`footer.php` around its content in `X_content.php`. Images are in `images/` and the styles in `style/`.

In `WinthersComing_CMB/`, `runs/` (and `BackgroundFiducial/`, `PerturbationsFiducial/`, `data/`) hold the output of the
fiducial runs that the pages link to, `calc*.php` are the online calculators, and `TEST/`, `images_old/` and
`images_framed_backup/` are older copies that are not linked from the site.

## Preview and deploy

Preview a site locally with PHP's built-in server and open http://localhost:8000:

```bash
php -S localhost:8000 -t WinthersComing_CMB
```

Deploy by copying the folder to the web server.

## Large files are not in git

Files over 1 MB are not tracked (`.gitignore`): the Keynote sources of the slides (`*.key`), most of the PDFs in
`WinthersComing_CMB/pdfs/` (the lecture slides and notes) and a few large images. They are only in the local folders
and on the web server, so copy them along when deploying from a fresh clone. When adding a file over 1 MB, add it to
`.gitignore` (the list there was made with `find . -type f -size +1M ! -name '*.key'`).

## Visitor statistics

All four sites count visits with [GoatCounter](https://www.goatcounter.com) (a script tag in each
`head.php`): no cookies and no IP addresses are stored, so no consent banner is needed. The dashboard for all of them
is https://wintherscoming.goatcounter.com (paths are prefixed with the host name), and `WinthersComing/stat.php` just
redirects there. Open a page once with `#toggle-goatcounter` at the end of the address to stop counting your own
visits in that browser.
