# Build the AST5220 slide decks and copy the PDFs to pdfs/
# Usage: make            build every deck (pdflatex, run twice)
#        make plots      remake the plots in images/ from the fiducial code output (python3, matplotlib, healpy, camb)
#        make clean      remove LaTeX build files

DECKS := $(basename $(wildcard *.tex))

all: $(addprefix ../,$(addsuffix .pdf,$(DECKS)))

../%.pdf: %.tex beamerthemeAST5220.sty
	pdflatex -interaction=nonstopmode -halt-on-error $< > /dev/null
	pdflatex -interaction=nonstopmode -halt-on-error $< > /dev/null
	cp $*.pdf ../$*.pdf
	rm -f $*.pdf $*.aux $*.log $*.nav $*.out $*.snm $*.toc $*.vrb $*.listing

plots:
	python3 make_plots.py
	python3 make_pol_plots.py
	python3 make_harmonics_plots.py
	python3 make_thermal_plots.py
	python3 make_intro_plots.py

clean:
	rm -f *.aux *.log *.nav *.out *.snm *.toc *.vrb *.listing *.pdf

.PHONY: all plots clean
