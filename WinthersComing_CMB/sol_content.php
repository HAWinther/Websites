
<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="sol">Solution</h1>
</header>
<hr/>


<p>
Photons are massless bosons so $E = \sqrt{p^2 + m^2} = p$ and has chemical potential $\mu=0$ so 
$$f = \frac{1}{e^{\frac{E-\mu}{T}}-1} = \frac{1}{e^{\frac{p}{T}}-1}$$
The numberdensity is given in terms of the distribution function as
$$n = \frac{g}{(2\pi)^3} \int d^3 p f$$
where $g=2$ since photons have two polarization states. To evaluate this we use spherial coordinates (and since $f$ has no angular dependence we simply have $d^3p = 4\pi p^2 dp$)
$$n = \frac{g}{(2\pi)^3} \int dp 4\pi p^2 f = \frac{g}{2\pi^2} T^3 \int_0^\infty dx \frac{x^2}{e^x-1}$$
where we changed variables from $p$ to $x = p/T$. The last integral is $\zeta(3)\approx 1.20$. Reintroducing units (dimensional analysis) we find:
$$n = \frac{\zeta(3)}{\pi^2} * \frac{(k_bT)^3}{(\hbar c)^3}$$
Check:  $k_bT$ is an energy (Joules) and $\hbar c$ is (energy * meter) so the units are the desired (1 / volume).
</p>
<p>
Plugging in the temperature today $T = 2.7255K$ we get
$$n_{\gamma 0} = 2\cdot 10^8 \, {\rm m}^{-3} \approx 200 \, {\rm cm}^{-3}$$
so there is roughly 200 photons per cubic centimeters today in the cosmological background (which is enough to provide some of the static on your TV and of course for us to observe the CMB)!
</p>
<p>
Now lets compute the baryon number-density. For baryons we have $\rho_b \approx n_b m_H$ (baryons are non-relativistic around recombination so this relation holds) where $m_H$ is the hydrogen mass (we assume baryons is only hydrogen which is not a bad approximation). We further know that (definition of $\Omega_b$)
$$\rho_b = \rho_c \Omega_b$$
where the critial density is $\rho_c = 3H^2/(8\pi G)$. The baryon density today is therefore
$$n_{b 0} = \frac{3H_0^2\Omega_{b0}}{8\pi G m_H} \approx 0.3\, {\rm m}^{-3}$$
when $\Omega_{b0}h^2 = 0.05\cdot 0.7^2$. Both quantities evolve the same with the scale-factor since $T\propto 1/a$ so this ratio is the same today as in the early Universe (atleast in the eras we care about). The physical reason is that after electron-position annhilation there are not many processes that produces (a big amount of) photons - it mainly scattering processes like Thomposon scattering so the number of photons stays the same. The same holds for baryons.
</p>
<p>
Putting it together the calculations above tell us that that
$$\eta \equiv \frac{n_{b}}{n_{\gamma}} \approx 10^{-9}$$
Thus there are one billion photons per baryon.
</p>
<p>
This has implications for recombination. Recall the Saha equation:
$$\frac{X_e^2}{(1 - X_e)} = \frac{1}{n_b}\left(\frac{k_bT m_e}{2\pi c^2\hbar^2}\right)^{3/2} e^{-\frac{\epsilon_0}{k_bT}}$$
Using $n_b = \eta n_\gamma$ the right hand side is proportional to $1/\eta \approx 10^{9}$. Since $e^{-20}\approx 10^{-9}$ we need $\frac{\epsilon_0}{k_bT} \gt 20$ to just cancel this prefactor and just this reduces the recombination temperature by roughly a factor of $\approx 20$ so we need (atleast) $T \lt 13.6 eV / 20 \approx 0.6 eV$. This last part is a very rough calculation (you will do it more accurately in the project), but the key part is that the huge photon-to-baryon ratio delays recombination by quite a bit. The physical reason is simple: with so many more photons a significant number will - even when $T\lt 13.6 eV$ - have energies above the ionization energy of hydrogen (remember that photon energies have the Planck spectrum above) so we need a signifiant lower temperature for hydrogen to safely be able to form without the photons terrorizing them.
</p>

