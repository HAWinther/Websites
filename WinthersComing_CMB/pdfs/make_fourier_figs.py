#!/usr/bin/env python3
"""Figures for the 'Building intuition for Fourier space' section (AST5220).

Usage: make_fourier_figs.py OUTDIR
"""
import os
import sys

import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
import numpy as np
from scipy.special import spherical_jn

OUT = sys.argv[1] if len(sys.argv) > 1 else "."
os.makedirs(OUT, exist_ok=True)

BLUE, ORANGE, AQUA, VIOLET = "#257de0", "#f47230", "#00b894", "#6a4ce2"
INK, MUTED, GRID = "#191919", "#666666", "#e3e3e3"
plt.rcParams.update({
    "font.size": 10, "axes.titlesize": 10.5, "axes.labelsize": 10,
    "axes.edgecolor": MUTED, "axes.labelcolor": INK, "xtick.color": MUTED, "ytick.color": MUTED,
    "axes.grid": True, "grid.color": GRID, "grid.linewidth": 0.6,
    "axes.spines.top": False, "axes.spines.right": False,
    "lines.linewidth": 2.0, "legend.frameon": False, "figure.dpi": 150, "savefig.dpi": 150,
})
rng = np.random.default_rng(42)


def ft1d(x, f):
    """Continuous FT f(k) = int f(x) e^{-ikx} dx sampled with an FFT. Returns k, |f(k)|."""
    n, dx = len(x), x[1] - x[0]
    fk = np.fft.fftshift(np.fft.fft(np.fft.ifftshift(f))) * dx
    k = np.fft.fftshift(np.fft.fftfreq(n, d=dx)) * 2 * np.pi
    return k, fk


# ---------------------------------------------------------------- 1. transform pairs
def fig_pairs():
    L, n = 200.0, 2 ** 14
    x = np.linspace(-L / 2, L / 2, n, endpoint=False)
    k0 = 2.0
    rows = [
        ("A single wave $\\cos(k_0x)$", np.cos(k0 * x), "two spikes at $k=\\pm k_0$"),
        ("Two waves: long ($k_0/4$) + short ($2k_0$)", np.cos(0.25 * k0 * x) + 0.5 * np.cos(2 * k0 * x),
         "one pair of spikes per wave"),
        ("Gaussians: narrow ($\\sigma=0.5$) and wide ($\\sigma=2$)", None, "narrow in $x$ = wide in $k$"),
        ("Top-hat of width 4", (np.abs(x) < 2).astype(float), "sharp edges = slowly decaying ripples"),
        ("Wave packet $\\cos(k_0x)\\,e^{-x^2/2\\sigma^2}$", np.cos(k0 * x) * np.exp(-x ** 2 / (2 * 3.0 ** 2)),
         "a blob around $\\pm k_0$ of width $1/\\sigma$"),
    ]
    fig, axes = plt.subplots(len(rows), 2, figsize=(9, 11.5))
    for i, (title, f, ktitle) in enumerate(rows):
        ax, axk = axes[i]
        if f is None:
            for s, c, lab in ((0.5, BLUE, "$\\sigma=0.5$"), (2.0, ORANGE, "$\\sigma=2$")):
                g = np.exp(-x ** 2 / (2 * s ** 2))
                k, gk = ft1d(x, g)
                ax.plot(x, g, color=c, label=lab)
                axk.plot(k, np.abs(gk) / np.abs(gk).max(), color=c)
            ax.legend(loc="upper right", fontsize=9)
        else:
            k, fk = ft1d(x, f)
            ax.plot(x, f, color=BLUE, lw=1.6)
            axk.plot(k, np.abs(fk) / np.abs(fk).max(), color=BLUE, lw=1.6)
        ax.set_xlim(-12, 12)
        axk.set_xlim(-6, 6)
        ax.set_title(title, loc="left")
        axk.set_title(ktitle, loc="left")
        ax.set_ylabel("$f(x)$")
        axk.set_ylabel("$|\\hat f(k)|$ (normalised)")
    axes[-1, 0].set_xlabel("$x$")
    axes[-1, 1].set_xlabel("$k$")
    fig.suptitle("Real space (left) and Fourier space (right)", x=0.02, ha="left", fontsize=12, color=INK)
    fig.tight_layout()
    fig.savefig(os.path.join(OUT, "fourier_pairs.png"))
    plt.close(fig)


# ---------------------------------------------------------------- 2D helpers
def grf2d(n, pk, seed):
    r = np.random.default_rng(seed)
    kx = np.fft.fftfreq(n) * 2 * np.pi * n / 100.0  # box of size 100
    k = np.sqrt(kx[:, None] ** 2 + kx[None, :] ** 2)
    k[0, 0] = 1.0
    amp = np.sqrt(pk(k))
    amp[0, 0] = 0.0
    noise = np.fft.fft2(r.standard_normal((n, n)))
    field = np.real(np.fft.ifft2(noise * amp))
    return field / field.std(), k


def show(ax, f, title, vmax=3):
    ax.imshow(f, cmap="RdBu_r", vmin=-vmax, vmax=vmax, origin="lower", extent=(0, 100, 0, 100))
    ax.set_title(title, loc="left")
    ax.grid(False)
    ax.set_xticks([])
    ax.set_yticks([])


def measured_pk(f, nb=30):
    n = f.shape[0]
    fk = np.abs(np.fft.fft2(f)) ** 2
    kx = np.fft.fftfreq(n) * 2 * np.pi * n / 100.0
    k = np.sqrt(kx[:, None] ** 2 + kx[None, :] ** 2).ravel()
    bins = np.logspace(np.log10(2 * np.pi / 100), np.log10(k.max() * 0.7), nb)
    idx = np.digitize(k, bins)
    good = [i for i in range(1, nb) if np.any(idx == i)]
    kk = np.array([k[idx == i].mean() for i in good])
    pp = np.array([fk.ravel()[idx == i].mean() for i in good])
    return kk, pp / pp.max()


# ---------------------------------------------------------------- 2. random fields with different P(k)
def fig_fields():
    n = 256
    specs = [("$P(k)\\propto k^{-3}$: power on large scales", lambda k: k ** -3.0, BLUE),
             ("$P(k)\\propto k^{0}$: white noise", lambda k: k ** 0.0, AQUA),
             ("$P(k)\\propto k\\,e^{-k^2/k_*^2}$: a preferred scale", lambda k: k ** 1.0 * np.exp(-(k / 1.0) ** 2), ORANGE)]
    fig = plt.figure(figsize=(10, 6.6))
    gs = fig.add_gridspec(2, 3, height_ratios=[1.25, 1])
    for i, (t, pk, c) in enumerate(specs):
        f, _ = grf2d(n, pk, seed=7)
        show(fig.add_subplot(gs[0, i]), f, t.split(":")[0])
        ax = fig.add_subplot(gs[1, i])
        kk, pp = measured_pk(f)
        ax.loglog(kk, pp, color=c, marker="o", ms=3.5, lw=1.5)
        ax.text(0.97, 0.92, "measured from the map", transform=ax.transAxes, ha="right", color=MUTED, fontsize=8.5)
        ax.set_xlabel("$k$")
        ax.set_ylim(1e-4, 2)
        if i == 0:
            ax.set_ylabel("measured $P(k)$ (normalised)")
        ax.set_title(t.split(": ")[1], loc="left")
    fig.suptitle("Same random phases, different power spectra: the spectrum decides which scales dominate the picture",
                 x=0.02, ha="left", fontsize=11.5, color=INK)
    fig.tight_layout()
    fig.savefig(os.path.join(OUT, "fourier_fields.png"))
    plt.close(fig)


# ---------------------------------------------------------------- 3. filtering
def fig_filter():
    n = 256
    f, k = grf2d(n, lambda k: k ** -2.2, seed=3)
    fk = np.fft.fft2(f)
    kc = 0.6
    low = np.real(np.fft.ifft2(fk * (k < kc)))
    high = np.real(np.fft.ifft2(fk * (k >= kc)))
    s = f.std()
    fig, axes = plt.subplots(1, 3, figsize=(10, 3.7))
    show(axes[0], f / s, "The full field")
    show(axes[1], low / low.std(), f"Only modes with $k<{kc}$")
    show(axes[2], high / high.std(), f"Only modes with $k\\geq{kc}$")
    fig.suptitle("Splitting a field by wavenumber: low $k$ = the smooth large-scale pattern, high $k$ = the fine detail. "
                 "The two add up to the full field.", x=0.02, ha="left", fontsize=10.5, color=INK, wrap=True)
    fig.tight_layout()
    fig.savefig(os.path.join(OUT, "fourier_filtering.png"))
    plt.close(fig)


# ---------------------------------------------------------------- 4. mode evolution in 1D
def fig_modes():
    L, n = 100.0, 2048
    x = np.linspace(0, L, n, endpoint=False)
    k = np.fft.rfftfreq(n, d=L / n) * 2 * np.pi
    kk = k.copy()
    kk[0] = 1
    amp = np.sqrt(kk ** -0.5 * np.exp(-(kk / 4.0) ** 2))
    amp[0] = 0
    d0k = amp * (rng.standard_normal(len(k)) + 1j * rng.standard_normal(len(k)))
    d0 = np.fft.irfft(d0k, n)
    norm = d0.std()
    d0k /= norm

    cs = 1.0
    kJ = 1.0
    rules = [
        ("Growth: $\\delta_k(t)=D(t)\\,\\delta_k(0)$, same for all $k$",
         lambda t: (1 + t) * np.ones_like(k), "same factor for every $k$:\nthe shape is kept, it just grows"),
        ("Damping: $\\delta_k(t)=e^{-k^2t/k_D^2}\\,\\delta_k(0)$",
         lambda t: np.exp(-k ** 2 * t / 1.5 ** 2), "high $k$ is erased first\n(diffusion damping, free streaming)"),
        ("Oscillation: $\\delta_k(t)=\\cos(c_skt)\\,\\delta_k(0)$",
         lambda t: np.cos(cs * k * t), "each mode rings at its own frequency $c_sk$:\nthe pattern changes shape"),
        ("Jeans: grow for $k<k_J$, oscillate for $k>k_J$",
         lambda t: np.where(k < kJ, np.cosh(np.sqrt(np.maximum(kJ ** 2 - k ** 2, 0)) * t),
                            np.cos(np.sqrt(np.maximum(k ** 2 - kJ ** 2, 0)) * t)),
         "gravity wins at low $k$, pressure at high $k$"),
    ]
    times = [0.0, 1.0, 2.5]
    cols = [MUTED, BLUE, ORANGE]
    fig, axes = plt.subplots(len(rules), 2, figsize=(10, 11), gridspec_kw={"width_ratios": [1.7, 1]})
    for i, (title, T, sub) in enumerate(rules):
        ax, axk = axes[i]
        for t, c in zip(times, cols):
            dk = d0k * T(t)
            ax.plot(x, np.fft.irfft(dk, n), color=c, lw=1.4, label=f"$t={t:g}$")
            m = k > 0
            axk.semilogx(k[m], T(t)[m], color=c, lw=1.4)
        ax.set_xlim(0, 40)
        ax.set_title(title, loc="left")
        ax.set_ylabel("$\\delta(x,t)$")
        axk.set_title(sub, loc="left", fontsize=9, color=MUTED, wrap=True)
        axk.set_ylabel("$\\delta_k(t)/\\delta_k(0)$")
        axk.set_xlim(0.06, 10)
        axk.axhline(0, color=MUTED, lw=0.8)
        if i == 0:
            ax.legend(loc="upper right", ncol=3, fontsize=9)
        if "Jeans" in title:
            axk.axvline(kJ, color=MUTED, lw=1, ls="--")
            axk.text(kJ * 1.1, 0.8 * axk.get_ylim()[1], "$k_J$", color=MUTED)
    axes[-1, 0].set_xlabel("$x$")
    axes[-1, 1].set_xlabel("$k$")
    fig.suptitle("One initial field, four rules for how each Fourier mode evolves (real space left, Fourier space right)",
                 x=0.02, ha="left", fontsize=11.5, color=INK)
    fig.tight_layout()
    fig.savefig(os.path.join(OUT, "fourier_mode_evolution.png"))
    plt.close(fig)


# ---------------------------------------------------------------- 5. sound shell from a point
def fig_shell():
    R0 = 1.0  # initial width
    k = np.linspace(1e-4, 30, 6000)
    dk0 = np.exp(-(k * R0) ** 2 / 2)
    r = np.linspace(0.0, 14, 700)
    j0 = spherical_jn(0, np.outer(k, r))

    def profile(t, kD=None):
        dk = dk0 * np.cos(k * t)
        if kD:
            dk = dk * np.exp(-(k / kD) ** 2 * t)
        return np.trapezoid((k ** 2 * dk)[:, None] * j0, k, axis=0) / (2 * np.pi ** 2)

    times = [0.0, 3.0, 6.0, 9.0]
    fig = plt.figure(figsize=(10, 6.2))
    gs = fig.add_gridspec(2, 4, height_ratios=[1, 1.05])
    peak = profile(0.0).max()
    X, Y = np.meshgrid(np.linspace(-11, 11, 301), np.linspace(-11, 11, 301))
    R = np.sqrt(X ** 2 + Y ** 2)
    for i, t in enumerate(times):
        p = profile(t)
        img = np.interp(R, r, p)
        img /= np.abs(img).max()
        ax = fig.add_subplot(gs[0, i])
        ax.imshow(img, cmap="RdBu_r", vmin=-1, vmax=1, origin="lower", extent=(-11, 11, -11, 11))
        ax.set_title(f"$c_st={t:g}$", loc="left")
        ax.grid(False)
        ax.set_xticks([])
        ax.set_yticks([])
    ax = fig.add_subplot(gs[1, :2])
    for t, c in zip(times[1:], (BLUE, AQUA, ORANGE)):
        ax.plot(r, r ** 2 * profile(t) / peak, color=c, label=f"$c_st={t:g}$")
    ax.set_xlabel("$r$")
    ax.set_ylabel("$r^2\\,\\delta(r,t)$")
    ax.set_title("Without damping: a sharp shell at $r=c_st$", loc="left")
    ax.legend(fontsize=9)
    ax2 = fig.add_subplot(gs[1, 2:], sharey=ax)
    for t, c in zip(times[1:], (BLUE, AQUA, ORANGE)):
        ax2.plot(r, r ** 2 * profile(t, kD=2.0) / peak, color=c)
    ax2.set_xlabel("$r$")
    ax2.set_title("With damping $e^{-k^2t/k_D^2}$: the shell widens", loc="left")
    fig.suptitle("One initial overdensity, every mode oscillating as $\\cos(c_skt)$: an expanding sound shell (the BAO picture).\n"
                 "Top: a slice through the 3D field (colour scale set per panel)", x=0.02, ha="left", fontsize=11, color=INK)
    fig.tight_layout()
    fig.savefig(os.path.join(OUT, "fourier_sound_shell.png"))
    plt.close(fig)


# ---------------------------------------------------------------- 0. the very basic pairs (analytic)
def delta_arrow(ax, k0, h, c, label=None):
    ax.annotate("", xy=(k0, h), xytext=(k0, 0), arrowprops=dict(arrowstyle="-|>", color=c, lw=2.0, mutation_scale=12))
    if label:
        ax.text(k0, h * 1.04 if h > 0 else h * 1.04, label, ha="center", va="bottom" if h > 0 else "top",
                color=INK, fontsize=9)


def fig_basics():
    x = np.linspace(-10, 10, 4001)
    k = np.linspace(-5, 5, 4001)
    k0, s, a = 2.0, 1.0, 1.0
    rows = [
        ("A constant: $f(x)=1$", "a spike at $k=0$: $\\hat f(k)=\\delta(k)$"),
        ("A spike: $f(x)=\\delta(x)$", "a constant: $\\hat f(k)=1/2\\pi$"),
        ("A cosine: $f(x)=\\cos(k_0x)$", "$\\hat f(k)=\\frac{1}{2}[\\delta(k-k_0)+\\delta(k+k_0)]$"),
        ("A sine: $f(x)=\\sin(k_0x)$", "imaginary: $\\hat f(k)=\\frac{1}{2i}[\\delta(k-k_0)-\\delta(k+k_0)]$"),
        ("A Gaussian: $f(x)=e^{-x^2/2\\sigma^2}$", "a Gaussian: $\\hat f(k)=\\frac{\\sigma}{\\sqrt{2\\pi}}e^{-\\sigma^2k^2/2}$"),
        ("An exponential: $f(x)=e^{-|x|/a}$", "a Lorentzian: $\\hat f(k)=\\frac{a}{\\pi(1+a^2k^2)}$"),
    ]
    fig, axes = plt.subplots(len(rows), 2, figsize=(9, 12.5))
    for i, (tx, tk) in enumerate(rows):
        ax, axk = axes[i]
        ax.set_title(tx, loc="left")
        axk.set_title(tk, loc="left")
        ax.axhline(0, color=MUTED, lw=0.8)
        axk.axhline(0, color=MUTED, lw=0.8)
        if i == 0:
            ax.plot(x, np.ones_like(x), color=BLUE)
            delta_arrow(axk, 0, 1, BLUE)
            ax.set_ylim(-0.2, 1.3); axk.set_ylim(-0.2, 1.3)
        elif i == 1:
            delta_arrow(ax, 0, 1, BLUE)
            axk.plot(k, np.ones_like(k) / (2 * np.pi), color=BLUE)
            ax.set_ylim(-0.2, 1.3); axk.set_ylim(-0.05, 0.25)
        elif i == 2:
            ax.plot(x, np.cos(k0 * x), color=BLUE)
            delta_arrow(axk, k0, 0.5, BLUE, "$\\frac{1}{2}$")
            delta_arrow(axk, -k0, 0.5, BLUE, "$\\frac{1}{2}$")
            axk.set_ylim(-0.2, 0.75)
        elif i == 3:
            ax.plot(x, np.sin(k0 * x), color=ORANGE)
            delta_arrow(axk, k0, -0.5, ORANGE, "$-\\frac{i}{2}$")
            delta_arrow(axk, -k0, 0.5, ORANGE, "$+\\frac{i}{2}$")
            axk.set_ylim(-0.75, 0.75)
            axk.set_ylabel("Im $\\hat f(k)$")
        elif i == 4:
            ax.plot(x, np.exp(-x ** 2 / (2 * s ** 2)), color=BLUE)
            axk.plot(k, s / np.sqrt(2 * np.pi) * np.exp(-(s * k) ** 2 / 2), color=BLUE)
        else:
            ax.plot(x, np.exp(-np.abs(x) / a), color=BLUE)
            axk.plot(k, a / (np.pi * (1 + (a * k) ** 2)), color=BLUE)
        ax.set_xlim(-8, 8)
        axk.set_xlim(-5, 5)
        if i != 3:
            axk.set_ylabel("$\\hat f(k)$")
        ax.set_ylabel("$f(x)$")
    axes[-1, 0].set_xlabel("$x$")
    axes[-1, 1].set_xlabel("$k$")
    fig.text(0.02, 0.005, "Arrows are Dirac delta functions (infinitely narrow spikes); the number next to an arrow is its weight. "
             "Here $k_0=2$, $\\sigma=1$, $a=1$.", fontsize=8.5, color=MUTED)
    fig.suptitle("The first Fourier transforms to know (convention: $\\hat f(k)=\\frac{1}{2\\pi}\\int f(x)e^{-ikx}dx$)",
                 x=0.02, ha="left", fontsize=12, color=INK)
    fig.tight_layout(rect=(0, 0.015, 1, 1))
    fig.savefig(os.path.join(OUT, "fourier_basics.png"))
    plt.close(fig)


def fig_uncertainty():
    x = np.linspace(-8, 8, 2001)
    k = np.linspace(-8, 8, 2001)
    fig, (ax, axk) = plt.subplots(1, 2, figsize=(10, 3.8))
    for s, c in ((0.3, BLUE), (1.0, AQUA), (3.0, ORANGE)):
        ax.plot(x, np.exp(-x ** 2 / (2 * s ** 2)), color=c, label=f"$\\sigma_x={s:g}$")
        g = np.exp(-(s * k) ** 2 / 2)
        axk.plot(k, g, color=c, label=f"$\\sigma_k=1/\\sigma_x={1 / s:.2g}$")
    ax.set_title("Real space: Gaussians of width $\\sigma_x$", loc="left")
    axk.set_title("Fourier space: width $\\sigma_k=1/\\sigma_x$ (peaks scaled to 1)", loc="left")
    ax.set_xlabel("$x$"); axk.set_xlabel("$k$")
    ax.legend(fontsize=9, loc="upper right"); axk.legend(fontsize=9, loc="upper right")
    fig.suptitle("The uncertainty principle: $\\sigma_x\\,\\sigma_k = 1$. You cannot be narrow in both $x$ and $k$",
                 x=0.02, ha="left", fontsize=11.5, color=INK)
    fig.tight_layout()
    fig.savefig(os.path.join(OUT, "fourier_uncertainty.png"))
    plt.close(fig)


if __name__ == "__main__":
    fig_basics()
    fig_uncertainty()
    fig_pairs()
    fig_fields()
    fig_filter()
    fig_modes()
    fig_shell()
    print("done")
