# Slide sources

LaTeX Beamer sources for the AST5220 / AST9420 lecture and milestone slides. The built PDFs live one level up in `pdfs/`.

| Source | PDF |
|---|---|
| `lecture1_2027.tex` | first lecture: course overview |
| `ast5220_milestone_N_2027.tex` | introduction to Milestone N (N = 1–4) |
| `polarization_2027.tex` | the CMB polarization lecture |
| `cmb_math_2027.tex` | describing the CMB sky: spherical harmonics, C_ell, cosmic variance |
| `thermal_history_2027.tex` | the thermal history of the Universe |
| `recombination_2027.tex` | summary of recombination (Milestone II) |
| `intro_cosmology_2027.tex` | introduction to theoretical cosmology: FLRW, Friedmann equations, distances, history of models, ΛCDM (rebuilt from the 2018 Keynote deck `Theoretical_Cosmology_Lecture_1.pdf`) |

- `beamerthemeAST5220.sty` is the shared look (colours, fonts, cards, cover and section slides). The building blocks are listed at the top of the file.
- `images/` holds every picture. The plots from the course code (`planck_tt.png`, `pofk.png`, `omegas.png`, `xe.png`, `perturbations.png`, `hp_derivatives.png`, `h0_tension_simple.png` and the simulated sky `cmb_sky_sim*.jpg`) are made by `make_plots.py` from the fiducial output in `fiducial/` (a copy of the course solver run with the fiducial parameters) and the data in `../../data`. The `pol_*.png` plots for the polarization lecture are made by `make_pol_plots.py` with CAMB (`pip install camb`) and `fiducial/`. The `harm_*.png` plots for `cmb_math_2027.tex` are made by `make_harmonics_plots.py` (healpy). The `th_*.png` and `rec_*.png` plots for the thermal history and recombination decks are made by `make_thermal_plots.py`. The `intro_*.png` plots for `intro_cosmology_2027.tex` are made by `make_intro_plots.py` (numpy and matplotlib only). All of them run with `make plots`.
- `make` builds every deck with pdflatex and copies the PDFs to `pdfs/`. `make plots` remakes the plots; `make clean` removes build files.
- Speaker notes are in `\note{...}`. To see them next to the slides, add `\setbeameroption{show notes on second screen=right}` before `\begin{document}`.

Needs a standard TeX Live / MacTeX (beamer, tcolorbox, FiraSans, mathastext).
