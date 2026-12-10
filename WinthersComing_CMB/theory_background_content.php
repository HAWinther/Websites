<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#theorycosmo">1. Introduction to theoretical cosmology</a><br>
<a href="#background">2. Background cosmology</a><br>
<a href="#cosmoprinc" class="toc-sub">2.1 The Cosmological Principle</a><br>
<a href="#mattermodell" class="toc-sub">2.2 Mass-Energy content of the Universe</a><br>
<a href="#friedmann" class="toc-sub">2.3 Derivation of the Friedmann equations</a><br>
<a href="#lcdm" class="toc-sub">2.4 Cosmological parameters and the standard model of cosmology</a><br>
<a href="#time" class="toc-sub">2.5 Measures of time in cosmology</a><br>
<a href="#distance" class="toc-sub">2.6 Measures of distances in cosmology</a><br>
<a href="#summary" class="toc-sub">2.7 Summary</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="theorycosmo">Introduction to theoretical cosmology</h1>
</header>
<hr/>

<p>
Here are some slides (or download the <a href="https://github.com/HAWinther/LectureNotes/blob/master/Theoretical_Cosmology_Lecture_1.pdf" style="display: inline">PDF</a> if you can't see it below).
<div align="center" id="the-container">
  <span>Page: <span id="page_num"></span> / <span id="page_count"></span></span>
  <br>
  <canvas id="the-canvas"></canvas>
  <br>
  <button id="prev">Previous</button>
  <button id="next">Next</button>
  <button id="start">First page</button>
  <button id="last">Last page</button>
  <button id="zoomin">Zoom in</button>
  <button id="zoomout">Zoom out</button>
</div>
</p>

</p>
<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="background">Background Cosmology</h1>
</header>
<hr/>

<p>Here are some notes on background cosmology in addition to the slides in the previous section which also covers this. For more details see Chapter 1 and Chapter 3 in <a href="pdfs/baumann.pdf" style="display: inline">Baumann</a>.</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="cosmoprinc">The Cosmological Principle</h2>
</header>
<hr/>

<p align="center">
<img src="images/geometry.png" width="50%"><br>
Figure: The possible geometries of the Universe.
</p>

<p>
The <a href="https://en.wikipedia.org/wiki/Cosmological_principle" style="display: inline">Cosmological principle</a> says that the spatial distribution of matter in the universe is homogeneous and isotropic when viewed on a large enough scale. Isotropic simply means the Universe looks the same (in a statistical sense) in every direction and homogeneous means it looks the same no matter where you are. In modern cosmology this is not a principle per se, that the Universe has to obey, but it's more of a convenient assumption whose validity can be tested with observations. The main evidence for isotropy comes from the cosmic microwave background whose temperature is found to be the same in every direction on the sky and the main evidence for homogeneity comes from looking at the large scale distribution on galaxies. Why is it such a convenient assumption? Because it places strong constraints on the possible geometries of the Universe. The metric we use for describing the geometry of the Universe must take a very particular (and simple form): it must be the <a href="https://en.wikipedia.org/wiki/Friedmann%E2%80%93Lema%C3%AEtre%E2%80%93Robertson%E2%80%93Walker_metric" style="display: inline">Friedmann–Lemaître–Robertson–Walker metric</a> (FLRW) which in polar coordinates reads
$$ds^2 = -dt^2 + a(t)^2(\frac{dr^2}{1-kr^2} + r^2d\Omega^2)$$
where $a(t)$ is the scale-factor (the "size" of the Universe) and $k$ denotes the curvature of the Universe. For this we have only three different options: $k\gt 0$ for which we have a closed Universe (like the surface of a sphere; in this case $1/\sqrt{k}$ would then be the "radius"), $k\lt 0$ for which we have an open Universe and $k=0$ for which the Universe is flat. Another way of describing these options is how triangles looks like: in a flat universe the angles sum to $180$ degrees, in a closed Universe to $\gt 180$ degrees and in an open Universe to $\lt 180$ degrees. Thus an object will look larger in a closed Universe and smaller in an open Universe than in a flat Universe. For us this is all we need to know and will be very relevant when we talk about how we can constrain the curvature of the Universe from how the CMB looks.

Observations so far point to the Universe being flat so in this course we will for simplicity assume $k=0$ for which the metric can be written in usual Cartesian coordinates as
$$ds^2 = -dt^2 + a^2(t)(dx^2 + dy^2 + dz^2)$$
This only has one free function $a(t)$ which tells us all we need to know about how fast the Universe expands and how stuff moves in our Universe at large. This is the thing we want to measure in cosmology and the key equation that determines how it evolves is called the Friedmann equation and follows from plugging the metric above into the Einstein equations. Before we can evaluate these for the given metric we need to know how to model the right hand side of the Einstein equations: the energy momentum tensor for the Universe as a whole.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="mattermodell">Mass-Energy content of the Universe</h2>
</header>
<hr/>

<p>
For studying background cosmology all energy forms are modelled as <i>perfect fluids</i>. A <a href="https://en.wikipedia.org/wiki/Perfect_fluid" style="display: inline">perfect fluid</a> is a fluid that can be completely characterized by its rest frame mass density $\rho$ and isotropic pressure $p$. The energy momentum tensor for such a fluid takes the simple form
$$T^{\mu\nu} = U^\mu U^\nu(\rho + p) + pg^{\mu\nu}$$  
where $U^\mu$ is the 4-velocity of the fluid. In a frame comoving with the expansion of the Universe $U^\mu = (1,0,0,0)$ and it takes the simple form
$$T^\mu_\nu = \pmatrix{-\rho & 0 & 0 & 0\\ 0 & p & 0 & 0\\ 0 & 0 & p & 0\\ 0 & 0 & 0 & p\\}$$
i.e. $T^0_0 = -\rho$ and $T^i_j = p\delta_{ij}$. An important quantity is the <a href="https://en.wikipedia.org/wiki/Equation_of_state_(cosmology)" style="display: inline"><i>equation of state</i></a>
$$w = \frac{p}{\rho}$$
which tells us what the pressure is given the energy density. For example normal nonrelativistic matter (dust) or cold dark matter has $w\approx 0$, a relativistic fluid has $w = \frac{1}{3}$ and dark energy in the form of a cosmological constant has $w = -1$ ($p=-\rho$ and $T^{\mu\nu} = -\frac{\Lambda}{8\pi G} g^{\mu\nu}$). Later on in this course we will derive these relations. Curvature (in the Friedmann equations) enters as if it were a form of energy with equation of state $w = -\frac{1}{3}$. This follows from the scaling: since $\rho_k \propto a^{-2}$ we have $3(1+w)=2$ and therefore $w=-1/3$.
</p>
<p>
The conservation of energy-momentum in general relativity (in the absence of interactions between different fluids) is expressed by $\nabla_\mu T^{\mu\nu} = 0$ for each fluid individually. For a FLRW Universe this becomes
$$\frac{d\rho}{dt} + 3H(\rho+p) = 0$$
or using the equation of state
$$\frac{d\rho}{dt} + 3H\rho(1+w) = 0$$
For a constant equation of state the solution is
$$\rho \propto \frac{1}{a^{3(1+w)}}$$
and tells us how the energy density is diluted as the Universe expands. For normal matter $\rho \propto 1/a^3$ - normal volume dilution in an expanding Universe. For radiation $\rho \propto 1/a^4 = 1/a \cdot 1/a^3$. The number of photons are diluted just as for normal matter, but we also have that the wavelength of the photons is stretched by the expansion and the energy of photons ($E = hc/\lambda \propto 1/a$, where $h$ here is Planck's constant) is reduced. For dark energy in the form of a cosmological constant $\rho = $ constant so the energy density stays constant as the Universe expands! These are the main forms of energy we have in our Universe and the only ones we will need in this course. 
<ul>
<li>Normal matter ("baryons"): $w = 0$, $\rho_b \propto \frac{1}{a^3}$</li>
<li>Cold dark matter: $w = 0$, $\rho_{\rm CDM} \propto \frac{1}{a^3}$</li>
<li>Radiation (photons): $w = \frac{1}{3}$, $\rho_\gamma \propto \frac{1}{a^4}$</li>
<li>Massless neutrinos: $w = \frac{1}{3}$, $\rho_\nu \propto \frac{1}{a^4}$</li>
<li>Dark energy (cosmological constant): $w=-1$, $\rho_\Lambda = $ constant</li>
<li>Curvature: $w = -\frac{1}{3}$, $\rho_k \propto \frac{1}{a^2}$</li>
</ul>
</p>
<p>
Even though all these cases have a constant equation of state, this does not have to hold in general as we will see when we discuss massive neutrinos (neutrinos have $w=1/3$ in the early Universe and $w\approx 0$ in the late Universe) and also inflation (to have inflation we need $w\approx -1$, but $w$ must increase for it to eventually end) later in this course. 
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="friedmann">Derivation of the Friedmann equations</h2>
</header>
<hr/>

<p>
The brute-force algorithm for getting to the Einstein equations are as follows. Start with the metric $g_{\mu\nu}$. We assume the curvature is zero in this derivation for which doing the derivation in Cartesian coordinates $(t,x,y,z)$ is simplest and the metric (whose form follows from the assumption about homogeneity and isotropy) can be written:
$$ds^2 = -dt^2 + a^2(t)(dx^2 + dy^2 + dz^2)$$
We have $g_{00} = -1$ and $g_{ij} = a^2(t)\delta_{ij}$. First compute the inverse metric $g^{\mu\nu}$. Since the metric is diagonal this is easy $g^{00} = -1$ and $g^{ij} = a^{-2}(t) \delta^{ij}$ (to find the inverse of a diagonal matrix we simply take the inverse of all the diagonal components). Next compute the Christoffel symbols $$\Gamma^\mu_{\alpha\beta} = \frac{g^{\mu\delta}}{2}(g_{\delta\beta,\alpha} + g_{\alpha\delta,\beta} - g_{\alpha\beta,\delta})$$
To do this systematically divide it into cases where $\mu = 0$ (time index) and  $\mu = i$ (a space index). Then notice that since $g$ is diagonal only the term with $\mu = \delta$ will be non-zero. This simplifies the expression to
$$\Gamma^0_{\alpha\beta} = \frac{g^{00}}{2}(g_{0\beta,\alpha} + g_{\alpha 0,\beta} - g_{\alpha\beta,0})$$
$$\Gamma^i_{\alpha\beta} = \frac{g^{ii}}{2}(g_{i\beta,\alpha} + g_{\alpha i,\beta} - g_{\alpha\beta,i})$$
and note that there is no implicit summation over $i$ in the last expression. Since the Christoffel symbol is symmetric in the two lower indices we have three cases for each of the two terms: $\alpha\beta=00$ (time-time), $\alpha\beta = 0j$ (one time-one space) and $\alpha\beta = jk$ (space-space). What further simplifies the derivation is that the metric only depends on $t$ so any space derivative ($,i$) vanishes. For example 
$$\Gamma^0_{ij} = \frac{g^{00}}{2}(g_{0j,i} + g_{i0,j} - g_{ij,0}) = \frac{-1}{2}(0 + 0 - g_{ij,0}) = \frac{1}{2}(a^2\delta_{ij})_{,0} = a\dot{a}\delta_{ij}$$
This gives you six different symbols to compute and only two of these turn out to be non-zero namely
$$\Gamma^0_{ij} = a\dot{a}\delta_{ij}$$
$$\Gamma^i_{0j} = \Gamma^i_{j0} = \frac{\dot{a}}{a}\delta^i_j$$
Having computed these we can go on to evaluate the Ricci tensor which is given by
$$R_{\mu\nu} = \Gamma^\alpha_{\mu\nu,\alpha} - \Gamma^\alpha_{\mu\alpha,\nu} + \Gamma^\alpha_{\mu\nu}\Gamma^\beta_{\alpha\beta} - \Gamma^\beta_{\mu\alpha}\Gamma^\alpha_{\beta\nu}$$
To evaluate this we again split into two cases $R_{00}$ and $R_{ij}$ (there is also $R_{0j} = -2(\dot{a}/a)_{,j} = 0$, but since $g_{0j} = 0$ we won't need this and its also zero since $a = a(t)$ only depends on time). Substituting the non-zero Christoffel symbols and computing the contractions gives
$$R_{00} = -3\frac{\ddot{a}}{a}$$
$$R_{ij} = (a\ddot{a} + 2\dot{a}^2)\delta_{ij}$$
From this we can compute the Ricci scalar
$$R = g^{\mu\nu}R_{\mu\nu} = g^{00}R_{00} + g^{ij}R_{ij} = 6\left(\frac{\ddot{a}}{a} + \frac{\dot{a}^2}{a^2}\right)$$
which finally gives us the Einstein tensor $G_{\mu \nu} = R_{\mu\nu} - \frac{1}{2}g_{\mu\nu}R$. We can go ahead and compute all the different component of this. The $G_{0i}$ component will be zero, the $00$ component gives
$$G_{00} = 3\frac{\dot{a}^2}{a^2}$$
and the $ij$ component becomes
$$G_{ij} = \left(-2\ddot{a}a - \dot{a}^2\right)\delta_{ij}$$
We are now in the position to evaluate the Einstein equation $G_{\mu\nu} = 8\pi G T_{\mu\nu}$. Taking the energy content of the Universe to consist of the components $(n)$ (denoting baryons, cold dark matter, radiation, etc.) then $T_{\mu\nu} = \sum_n T_{\mu\nu}^{(n)}$ where each component $(n)$ is assumed to be a perfect fluid
$$T_{\mu\nu}^{(n)} = (\rho_n + p_n)u_\mu u_\nu + p_ng_{\mu\nu}$$
where $u_\mu$ is the 4-velocity of the fluid which in our co-moving frame is simply $u^\mu = (1,0,0,0)$ (and $u_\mu = g_{\mu\nu}u^\nu = (-1,0,0,0)$) thus $T_{00}^{(n)} = \rho_n$ and $T_{jk}^{(n)} = p_n a^2\delta_{ij}$. The $00$ component of the Einstein equations then gives us the Hubble equation
$$H^2 = \frac{8\pi G}{3} \sum_n \rho_n$$
where $H \equiv \frac{\dot{a}}{a}$. The $11$, $22$ and $33$ components give us 3 more equations (because of isotropy all of these are equal). This is the <i>acceleration equation</i>:
$$\frac{\ddot{a}}{a} = -\frac{4\pi G}{3}\sum_n (\rho_n + 3p_n)$$
It immediately shows why dark energy is necessary for accelerated expansion: $\ddot{a}>0$ requires $\sum(\rho_n+3p_n)<0$, i.e. at least one component with $w<-1/3$.
A useful dimensionless summary of whether expansion is speeding up or slowing down is the <i>deceleration parameter</i>
$$q \equiv -\frac{\ddot{a}\,a}{\dot{a}^2} = -1 - \frac{\dot{H}}{H^2}$$
Accelerated expansion corresponds to $q<0$. For a flat single-component Universe one finds $q=\frac{1}{2}(1+3w)$, giving $q=-1$ for a cosmological constant and $q=1/2$ for matter. The 1998 supernova observations established $q_0<0$ for the first time.

In addition to this we have the conservation equation $\nabla_\mu T^{\mu\nu} = 0$, which in the absence of any interactions between the different species simply reduces to one equation for each component $\nabla_\mu T^{\mu\nu}_{(n)} = 0$ whose $0$ component gives us
$$\nabla_\mu T^{\mu 0}_{(n)} = \partial_\mu T^{\mu 0}_{(n)} + \Gamma^\mu_{\mu\alpha} T^{\alpha 0}_{(n)} + \Gamma^0_{\mu\alpha} T^{\mu \alpha}_{(n)}$$
Evaluating with the FLRW Christoffel symbols gives the continuity equation for each species:
$$\dot{\rho}_n + 3H(\rho_n + p_n) = 0$$
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="lcdm">Cosmological parameters and the standard model of cosmology</h2>
</header>
<hr/>

<p>
From the Friedmann equation
$$H^2 = \frac{8\pi G}{3}\sum_i\rho_i$$
we can define a critical density $\rho_c = \frac{3H^2}{8\pi G}$ so that it reads
$$1 = \sum_i \frac{\rho_i}{\rho_c}$$
or by introducing the density parameters $\Omega_i \equiv \frac{\rho_i}{\rho_c}$ 
$$1 = \sum_i \Omega_i$$
thus $\Omega_i = \Omega_i(a)$ tells us how much of the mass-energy content of the Universe is in the form of component $i$ at any given time. The value of the density parameters today $\Omega_{i0}$ are the cosmological parameters that we aim at constraining with observations. In terms of these the Friedmann equation can be written
$$H^2 = H_0^2\sum_i \frac{\Omega_{i0}}{a^{3(1+w_i)}}$$
where we have used that the energy density of a component with equation of state $w_i$ decays as $\rho_i \propto a^{-3(1+w_i)}$.
</p>

<h3 class="entry-title">The $\Lambda$CDM model</h3>
<p>
What components do we have in our Universe? We have normal matter ("baryons"), radiation, neutrinos (treated as massless in this course) and we also have to include two additional components: cold dark matter and dark energy in the form of a cosmological constant. The cosmological constant was added after the discovery of the accelerated expansion of the Universe ($\ddot{a} \gt 0$) and we will see some important reasons for why we need dark matter in this course, but if you want to know more about it right now then I recommend the lecture <a href="https://www.youtube.com/watch?v=NJhANpBtUyQ" style="display: inline">What We Know and Don't Know about Dark Matter</a> by Neal Weiner on Youtube (though this will make much more sense after we have gone through the thermal history of the Universe). This gives us the so-called <a href="https://en.wikipedia.org/wiki/Lambda-CDM_model" style="display: inline">$\Lambda$-Cold-Dark-Matter ($\Lambda$CDM) model</a> which is the standard model of cosmology today. In addition to this mass-energy content the model also assumes that gravity is described by general relativity and that the cosmological principle applies. It is fully determined by giving the value of a few parameters: the present Hubble rate $h \equiv H_0 / (100$km/s/Mpc) $\,\approx 0.7$, the baryon density $\Omega_{b0} \approx 0.05$, the cold dark matter density $\Omega_{\rm CDM 0} \approx 0.25$, the dark energy density $\Omega_{\Lambda 0} \approx 0.7$, the curvature $\Omega_{k 0} \approx 0$ and the present temperature of the CMB which determines $\Omega_{\gamma 0}$ and $\Omega_{\nu 0}$. The Friedmann equation for this model is 
$$H(a) = H_0 \sqrt{\Omega_{\Lambda 0} + \frac{\Omega_{k 0}}{a^2} + \frac{\Omega_{b0} + \Omega_{\rm CDM 0}}{a^3} + \frac{\Omega_{\gamma 0} +\Omega_{\nu 0}}{a^4}}$$
where $\Omega_{\Lambda 0} + \Omega_{k 0} + \Omega_{b0} + \Omega_{\rm CDM 0} + \Omega_{\gamma 0} +\Omega_{\nu 0} \equiv 1$ (thus one of the parameters is not free, but fixed by the others - in our project we therefore don't need to specify the dark energy density, but compute it from this relation).

A key reference epoch is <i>matter-radiation equality</i>, when $\rho_R = \rho_m$. Setting the two equal gives
$$a_{eq} = \frac{\Omega_{R0}}{\Omega_{m0}} \approx \frac{9\times 10^{-5}}{0.32} \approx 2.9\times 10^{-4} \quad (z_{eq} \approx 3400)$$
using typical $\Lambda$CDM values. This epoch matters for two reasons: the growth of density perturbations is suppressed during radiation domination, creating a characteristic turnover in the matter power spectrum; and the sound horizon at equality sets the scale of the first CMB acoustic peak.

The present time radiation density parameter is (we will derive this later on)
$$\Omega_{\gamma 0}H_0^2 = 2\cdot \frac{\pi^2}{30} \frac{(k_bT_{\rm CMB 0})^4}{\hbar^3 c^5} \frac{8\pi G}{3}$$
where $T_{\rm CMB 0} \simeq 2.7255$ K is the temperature of the CMB today and since we know this to great precision this is sometimes not considered a free parameter though it really is. Likewise the neutrino energy density is
$$\Omega_{\nu 0}H_0^2 = N_{\rm eff}\cdot \frac{7}{8}\left(\frac{4}{11}\right)^{4/3}\Omega_{\gamma 0}H_0^2$$
where $N_{\rm eff} = 3.046$ is the effective number of neutrinos. The deviation from exactly $3$ (one per species) arises because neutrino decoupling is not perfectly instantaneous: a small fraction of the entropy from $e^+e^-$ annihilation is shared with the neutrino bath, leaving the neutrino temperature fractionally higher than the naive $T_\nu = (4/11)^{1/3}T_\gamma$. We will return to the precise calculation in the thermal history section. 
</p>

<p>
In the minimal setup (with $\Omega_{k0} = 0$ and considering $T_{\rm CMB 0} = 2.7255$ K as fixed since its so accurately measured) we only have $3$ free parameters: $\Omega_{b0}, \Omega_{\rm CDM0}$ and $h$ (remember $\Omega_{\Lambda 0} = 1 - \sum\Omega_{i0}$ so this is fixed by the other parameters). We will later introduce $3$ more parameters: two related to the initial conditions of the Universe as set up by inflation and one related to the reionization of the Universe at late times (when stars are created the radiation will kick loose electrons from atoms that can scatter the CMB photons), but that is it. With only $6$ free parameters we are able to fully account for a wide range of observations which is what has made $\Lambda$CDM the standard model of cosmology today.
</p>

<h3 class="entry-title" id="cpl">Common extensions of the $\Lambda$CDM model</h3>
<p>
We have a successful model, but it's always a good idea to also test alternatives and people do this all the time.

In some extensions of the standard model $N_{\rm eff}$ is treated as a free parameter to allow us to test the possibility of having extra relativistic species in our Universe, but so far observations is perfectly consistent with $3.046$ and we will use this value in this course. 

To test if dark energy is really a cosmological constant people often consider extensions where the dark energy density evolves with a constant or time-varying equation of state $w$. One can either do this with conrete models or to look at parameterisations of this effect. For example a commonly used parametrisation for this is the <a href="https://arxiv.org/abs/gr-qc/0009008" style="display: inline">Chevallier-Polarski</a>-<a href="https://arxiv.org/abs/astro-ph/0208512" style="display: inline">Linder</a> (CPL) parametrisation
$$w(a) = w_0 + w_a(1-a) \implies \rho_\Lambda \propto \frac{1}{a^{3(1+w_0+w_a)}} e^{3w_a (a-1)}$$
which adds two free parameters (and where a cosmological constant corresponds to $w_0 = -1$ and $w_a=0$) that can be constrained with data. In this course we will only consider a pure cosmological constant so this is not relevant for us, but I just wanted to mention it in case you read about this elsewhere.

In this course we only consider the flat case $\Omega_{k0} = 0$, but in general one can add this as another free parameter and let the data constrain it. To date observations are consistent with us living in a flat Universe. Including this as a free parameter in the Friedmann equation is simple enough, however the mathematics of the CMB is a bit more involved if we allow curvature which is the main reason for ignoring it.
</p>

<p>
There are also attempts of explaining the accelerated expansion using <a href="https://arxiv.org/abs/1106.2476" style="display: inline">modified gravity theories</a> where instead of adding new energy components to the right hand side of the Einstein equations we modify the left hand side. Some "popular" extensions are so-called <a href="https://arxiv.org/abs/1002.4928" style="display: inline">$f(R)$ theories</a> (though for dark energy its basically just adding something that is very very close to a cosmological constant), adding a tiny $m\sim H_0 \sim 10^{-33}$ eV mass to the graviton (<a href="https://en.wikipedia.org/wiki/Massive_gravity" style="display: inline">massive gravity</a>, see also <a href="https://arxiv.org/abs/1401.4173" style="display: inline">massive gravity review</a>) and tons of other suggestions (that all suffer from one or another problem, but still are interesting in that they can tell us of new ways of testing the current paradigm). It's remarkable that with all the high quality data we have gotten over the years the very simple $\Lambda$CDM model is able to describe our Universe. At any given time there has always been some tensions hinting of new physics that either have turned out to be a statistical fluke that went away with more data or were due to some systematic error in observations and $\Lambda$CDM has so far survived them all. However, in the last few years some more serious cracks have begun to show which we will briefly cover below (see "Cosmological Tensions").
</p>

<p align="center">
<img src="images/vader_lcdm.jpg" width="30%"><br>
Figure: Long times have passed, but $\Lambda$CDM still remains the fiducial model of cosmology. Some cracks have started to show in the last few years and the big question in cosmology these days is if we finally have to modify it.
</p>

<p>
See the paper <a href="https://arxiv.org/abs/1512.05356" style="display: inline">Beyond $\Lambda$CDM: Problems, solutions, and the road ahead</a> for a summary of the current status of $\Lambda$CDM as a physical theory, and a review of investigations into possible alternatives along a number of different lines, with a particular focus on highlighting the most promising directions. See the paper <a href="https://arxiv.org/pdf/1709.01091.pdf" style="display: inline">Dark energy two decades after: Observables,probes, consistency tests</a> and <a href="https://arxiv.org/abs/1103.5870" style="display: inline">Dark Energy Review</a> for more about dark energy.
</p>

<h3 class="entry-title">Physical and derived parameters</h3>
<p>
A final note on a slightly different set of parameters that are commonly used. One often consider the parameter combination $\Omega_{i0} h^2$ - called "physical parameters" - as the cosmological parameters. Why? Because this combination tells us what the actual physical densities are: $\rho_i = \Omega_{i}\rho_{\rm crit}\propto \Omega_{i}H_0^2$. And with many observations we are not able to tell the difference between $H_0$ and the density parameters. If we look at the Friedmann equation then we see that $H^2$ is a sum of terms on the form $H_0^2 \Omega_{i0}$. If we increase all the $\Omega_{i0}$'s by a factor $4$ and reduce $h$ by a factor $2$ then $H$ stays the same! Thus for an observable that only depends on the Hubble rate we can only really measure the combination $\Omega_{i0}h^2$. This is called a <i>parameter degeneracy</i> and will be important later in this course when we discuss how we can use features in the CMB and matter power-spectrum to constrain the cosmological parameters. This is not a perfect degeneracy as the sum of the density parameters have to sum to unity (thus $\sum \Omega_ih^2 \equiv h^2$) so with good knowledge of $H(a)$ we can say something about the individual parameters. 

Related to this we also see that a measurement of the Hubble function alone can only tell us what the sums $\Omega_{b0} + \Omega_{\rm CDM 0} \equiv \Omega_{m0}$ and $\Omega_{\gamma 0} +\Omega_{\nu 0} \equiv \Omega_{R0}$ are. These <i>derived parameters</i> are called the total matter and total radiation density parameters.

Luckily, different types of observations will often have different parameter degeneracies and by combining different observations we are able to constrain the individual parameters by combining data from different probes.
</p>

<h3 class="entry-title" id="tension">Cosmological tensions and cracks in the standard model</h3>
<p>
Over the last few years we have started to see some signs of "cracks" in the standard model with different probes giving different results for the cosmological parameters when using $\Lambda$CDM as the cosmological model. Two data-sets that give non-overlapping constraints are said to be in tension and how much it is in tension is often quantified by quoting a $\sigma$-value representing how many standard-deviations away the results is. Something that is a $3\sigma$ tension means that the chance of this being a pure statistical fluctuation is roughly a 1 in 400. Anything less than $3\sigma$ is only considered a hint while a $5\sigma$ tension means a chance of 1 in 2 million of occurring naturally - which is often considered a serious problem. We will briefly mention some of these tensions that seem to persist below.
</p>
<p>
<b>Hubble tension:</b> The most famous, and serious, tension (see e.g. <a href="https://arxiv.org/abs/1607.05617" style="display: inline">this paper</a>) is that determinations of the Hubble parameter from late-Universe probes give a higher value (e.g. the SH0ES distance-ladder measurement gives $H_0 = 73.0\pm1.0$ km/s/Mpc; Riess et al. 2022) than early-Universe probes (the CMB gives $H_0 = 67.4\pm0.5$ km/s/Mpc; Planck 2018).
</p>
<p align="center">
<img src="images/tensions.png" width="50%"><br>
Figure: Observational constraints on the Hubble parameter (taken from <a href="https://arxiv.org/pdf/2103.01183" style="display: inline;">this review paper</a>).
</p>
<p>
We don't know yet what is the cause of this. It could be a statistical fluctuation, however currently the tension lies at the $4-6\sigma$ level (representing a discrepancy that, if just being a statistical fluke, has a probability 1 in 15000 - 1 in 500.000.000 of occurring) which makes this very unlikely. It has been speculated that this could be due to some unknown observational systematic effect that is not taken properly into account, but no likely scenario have been identified yet. The final option is that the standard model needs to be adjusted. See <a href="https://arxiv.org/pdf/2103.01183" style="display: inline;">this review paper</a> for a list of potential solutions.
</p>
<p>
<b>$S_8$ tension:</b> Another tension people have identified in the last few years concerns the amplitude of the matter fluctuations. Measurements of weak gravitational lensing at low redshifts favor weaker clustering of matter than that expected from the $\Lambda$CDM model when using the best-fit parameters from CMB measurements. This is known as the $S_8$ tension and we will save this for later in this course after we have introduced the relevant physics.
<p>
<b>Evidence for time-varying EOS:</b> Cosmological results from the measurement of baryon acoustic oscillations (BAO) in galaxy, quasar and Lyman-α forest tracers from the first year of observations from the Dark Energy Spectroscopic Instrument (DESI) have also shown evidence for a time-varying dark energy equation of state (i.e. $w\not= -1$). At the time of writing this evidence <a href="https://arxiv.org/abs/2404.03002" style="display: inline;">currently stands at</a> the $2.6\sigma$ level as of the DESI Year 1 data release (2024), corresponding to roughly a 1 in 100 chance of being a statistical fluctuation. This is not yet definitive evidence, but the figure is expected to sharpen substantially with subsequent DESI data releases. 
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="time">Measures of time in cosmology</h2>
</header>
<hr/>

<p>
There are many different ways of telling time in our Universe other than simply cosmic time. There is a one-to-one relation between time and scale-factor so we can also use this as a measure of time. A closely related concept is that of redshift: how much the wavelength of a photon released at time $t$ has been stretched when it reaches us. This is also directly related to what we actually observe. Finally in the early phases of our Universe everything is a plasma with temperature $T$ that goes down as the Universe expands. It's much more convenient to talk about a temperature of $100$ GeV rather than $z\sim 10^{15}$ or $t \sim 10^{-12}$ sec - in particular since this temperature can be directly related to particle physics energy scales (which determine when stuff "happens" in the plasma) so we often use this in the early Universe. Here is a list of the different measures of time we have in our Universe and how they are related:
<ul>
<li>Scale factor $a$</li>
<li>Cosmic time $t = \int_0^a \frac{da}{aH}$</li>
<li>Conformal time $\eta$ defined by $d\eta = c\,dt/a$, so
$$\eta = \int_0^a \frac{c\,da'}{a'^2 H(a')}$$
With this definition $\eta$ has units of length (Mpc), and the comoving distance to a source at scale factor $a$ is simply $\chi = \eta_0 - \eta$. Some texts define conformal time without the factor of $c$ (natural units make the two definitions equivalent), so be aware that $\eta$ may carry units of time in other sources.</li>
<li>Redshift $z$ where $1+z = \frac{1}{a}$.</li>
<li>Temperature of the primordial plasma $T = \frac{T_{\rm CMB 0}}{a}$ with $T_{\rm CMB 0} = 2.7255$ Kelvin.</li>
</ul>
The present age of the Universe is obtained by evaluating the cosmic time integral at $a=1$:
$$t_0 = \int_0^1 \frac{da}{aH(a)} \approx 13.8\,\text{Gyr}$$
for standard $\Lambda$CDM parameters. For context, matter-radiation equality ($a_{eq}\approx 3\times10^{-4}$) occurred about $47{,}000$ years after the Big Bang, recombination ($z\approx 1100$) at about $380{,}000$ years, and $z=1$ at roughly $6$ Gyr look-back time.

When solving the equations numerically we will often use the time-coordinate $x = \log a$ (it is numerically inconvenient to work with $a$ directly when it ranges over many orders of magnitude). The lower boundary $x=-35$ corresponds to $a\approx 10^{-15}$, deep in the radiation-dominated era and well before Big Bang nucleosynthesis ($a\sim 10^{-9}$), so the code starts from a time when the initial conditions are simple and all relevant physics lies ahead.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="distance">Measures of distances in cosmology</h2>
</header>
<hr/>

<p>
Like with time we also have <a href="https://en.wikipedia.org/wiki/Distance_measures_(cosmology)" style="display: inline">many different ways</a> of measuring distance in our Universe. In a flat non-expanding Universe this is trivial, but in a non-flat and/or expanding Universe there are complications coming in due to the geometry is not the same as we know and love from Euclid and the fact that distances change in time with the expansion of the Universe. The different measures we have are closely related to different ways of actually measuring the distance. Below all formulas will be those that only apply in a flat Universe.
</p>

<p>
<a href="https://en.wikipedia.org/wiki/Comoving_and_proper_distances#Comoving_distance_and_proper_distance" style="display: inline">Comoving distance</a> is the distance between two points measured along a path defined at the present cosmological time. The comoving distance to an object at redshift $z$ is:
$$\chi = \int_{a}^{1} \frac{c\,da'}{a'^2 H(a')} = \int_{0}^z \frac{c\,dz'}{H(z')} = \eta_0 - \eta$$
Starting from the line-element for a flat cosmology in spherical coordinates:
$$ds^2 = -c^2dt^2 + a^2\left(dr^2 + r^2\left(d\theta^2 + \sin^2\theta d\phi^2\right)\right)$$
Photons move on 0-geodesics $ds^2 = 0$ so if we consider a photon moving radially towards us then $\frac{cdt}{a} = dr$ which can be integrated from the coordinate of the source $(t,r)$ to the coordinate of the observer $(t_{\rm today},r=0)$ to get
$$r = \int_t^{t_{\rm today}} \frac{cdt}{a} \equiv \chi$$
Thus the co-moving distance in a flat cosmology is the radial coordinate of the source. If we include curvature then
$$r = \frac{\sin(\sqrt{|k|}\chi)}{\sqrt{|k|}},\,\,\, k \gt 0$$
$$r = \frac{\sinh(\sqrt{|k|}\chi)}{\sqrt{|k|}},\,\,\, k \lt 0$$
</p>

<p>
<a href="https://en.wikipedia.org/wiki/Angular_diameter_distance" style="display: inline">Angular diameter distance</a>: An object of size $\Delta s$ at redshift $z$ that appears to us to have an angular size $\Delta \theta$ has the angular diameter distance of $d_A = \Delta s / \Delta \theta$. From the line-element we see that
$$d_A = ar = \frac{\chi}{1+z}$$
where the last equality holds for a flat cosmology.
</p>

<p>
<a href="https://en.wikipedia.org/wiki/Distance_measures_(cosmology)#Luminosity_distance" style="display: inline">Luminosity distance</a>: if the intrinsic luminosity $L$ of a distant object is known, we can calculate its luminosity distance by measuring the flux $F$ and determine $d_L = \sqrt{\frac{L}{4\pi F}}$.  It turns out that this is related to the angular diameter distance by
$$d_L = \frac{d_A}{a^2}$$
This follows from two independent factors of $(1+z)$ that reduce the observed flux: the energy of each photon is redshifted by a factor $a$, and the photon arrival rate is also reduced by $a$ due to time dilation. Together they give an additional factor $a^2 = (1+z)^{-2}$ relative to a static source at the same coordinate distance $r$, leading to $d_L = r/a = (1+z)\chi$. This relation is purely geometrical and holds in any metric theory of gravity. For a flat cosmology we have
$$d_L = \frac{r}{a} = (1+z)\chi$$
</p>

<p>
For small redshifts $z \ll 1$ all distance measures gives the same result
$$d \simeq \frac{cz}{H_0}$$
and if we interpret the redshift as a Doppler effect, for which $v=cz$, then the formula above says that
$$v = H_0d$$
which is <a href="https://en.wikipedia.org/wiki/Hubble%27s_law" style="display: inline">Hubble's law</a>: galaxies are moving away from the Earth at speeds proportional to their distance. In other words, the farther they are the faster they are moving away from Earth.
</p>

<p>
See <a href="pdfs/baumann.pdf#page=18" style="display: inline">Section 1.2.3 in Baumann</a> or Chapter 2.2 in Dodelson for a more thorough discussion about this. I also recommend the article <a href="https://arxiv.org/pdf/astro-ph/9905116.pdf" style="display: inline">Distance measures in cosmology</a> by David Hogg.
</p>


<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="summary">Summary</h2>
</header>
<hr/>

<p>
For a quick summary look through the slides <a href="https://github.com/HAWinther/LectureNotes/blob/master/Theoretical_Cosmology_Lecture_1.pdf" style="display: inline">Introduction to theoretical cosmology</a> (shown at the top of this page). The standard model of cosmology is built on the following assumptions:
<ul>
<li>Space and time is a 4D manifold equipped with a metric. Particles and light travel on geodesics of this metric. The evolution of this metric is described by General Relativity</li>
<li>The cosmological principle applies: the universe is statistically isotropic and homogeneous on large enough scales. This again implies the geometry of the Universe is described by the <a href="https://en.wikipedia.org/wiki/Friedmann%E2%80%93Lema%C3%AEtre%E2%80%93Robertson%E2%80%93Walker_metric" style="display: inline">Friedmann–Lemaître–Robertson–Walker metric</a> (here for a flat Universe):
$$ds^2 = -dt^2 + a^2(t)(dx^2 + dy^2 + dz^2)$$
where $a$ is the scale-factor.
</li>
<li>The mass-energy content (relevant for describing the evolution of) the Universe is: normal matter ("baryons" $w=0$), cold dark matter ($w=0$), radiation ($w=1/3$), neutrinos (we assume massless ones in this course; $w=1/3$) and dark energy (a cosmological constant; $w=-1$). All of which can be described as perfect fluids. This gives us the Friedmann equation:
$$H(a) = H_0 \sqrt{\Omega_{\Lambda 0} + \frac{\Omega_{k 0}}{a^2} + \frac{\Omega_{b0} + \Omega_{\rm CDM 0}}{a^3} + \frac{\Omega_{\gamma 0} +\Omega_{\nu 0}}{a^4}}$$
where the Hubble function $H = \frac{1}{a}\frac{da}{dt} = \frac{\dot{a}}{a}$. This tells us how the scale-factor evolves given the cosmological parameters.
</li>
<li>The free parameters of the model is the present Hubble rate $H_0$ (commonly described by giving the value of "little $h$": $h = H_0 / (100$ km/s/Mpc$)$), the temperature of the CMB today $T_{\rm CMB 0} \approx 2.7255$ K and the density parameters $\Omega_{b0}, \Omega_{\rm CDM 0}, \Omega_{\Lambda 0}, \Omega_{k 0},\Omega_{\gamma 0},\Omega_{\nu 0}$ where  
$$\Omega_{\gamma 0} = 2\cdot \frac{\pi^2}{30} \frac{(k_bT_{\rm CMB 0})^4}{\hbar^3 c^5} \frac{8\pi G}{3H_0^2} \approx 5.047\cdot 10^{-5} \cdot \left(\frac{T_{\rm CMB 0}}{2.7255\,K}\right)^4 \cdot \left(\frac{0.7}{h}\right)^2$$
$$\Omega_{\nu 0} = N_{\rm eff}\cdot \frac{7}{8}\left(\frac{4}{11}\right)^{4/3}\Omega_{\gamma 0} \approx 3.491\cdot 10^{-5}\cdot \left(\frac{T_{\rm CMB 0}}{2.7255\,K}\right)^4 \cdot \left(\frac{0.7}{h}\right)^2 \cdot \frac{N_{\rm eff}}{3.046}$$
with $N_{\rm eff} = 3.046$. In addition to this we have two parameters related to the initial conditions of the Universe and one related to reionization at late times which we will get back to.</li>
</ul>
</p>

<script id="pdf1">
  var url = 'https://raw.githubusercontent.com/HAWinther/LectureNotes/master/Theoretical_Cosmology_Lecture_1.pdf';
  var pdfjsLib = window['pdfjs-dist/build/pdf'];
  pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.worker.min.js';
  var pdfDoc = null,
      pageNum = 1,
      pageRendering = false,
      pageNumPending = null,
      canvas = document.getElementById('the-canvas'),
      ctx = canvas.getContext('2d');
  var global_scale = 0.9;
  
  function renderPage(num) {
    pageRendering = true;
    pdfDoc.getPage(num).then(function(page) {

      var container = document.getElementById('the-container');
      var viewport = page.getViewport({scale: 1.0});
      var scale = global_scale * container.clientWidth / viewport.width;

      viewport = page.getViewport({scale: scale});
      canvas.height = viewport.height;
      canvas.width = viewport.width;
  
      var renderContext = {
        canvasContext: ctx,
        viewport: viewport
      };
      var renderTask = page.render(renderContext);
  
      renderTask.promise.then(function() {
        pageRendering = false;
        if (pageNumPending !== null) {
          renderPage(pageNumPending);
          pageNumPending = null;
        }
      });
    });
    document.getElementById('page_num').textContent = num;
  }
  
  function queueRenderPage(num) {
    if (pageRendering) {
      pageNumPending = num;
    } else {
      renderPage(num);
    }
  }
  
  function onZoomInPage() {
    global_scale *= 1.5;
    queueRenderPage(pageNum);
  }
  document.getElementById('zoomin').addEventListener('click', onZoomInPage);
  function onZoomOutPage() {
    global_scale /= 1.5;
    queueRenderPage(pageNum);
  }
  document.getElementById('zoomout').addEventListener('click', onZoomOutPage);
  
  function onStartPage() {
    pageNum = 1;
    queueRenderPage(pageNum);
  }
  document.getElementById('start').addEventListener('click', onStartPage);
 
  function onPrevPage() {
    if (pageNum <= 1) {
      return;
    }
    pageNum--;
    queueRenderPage(pageNum);
  }
  document.getElementById('prev').addEventListener('click', onPrevPage);
  
  function onNextPage() {
    if (pageNum >= pdfDoc.numPages) {
      return;
    }
    pageNum++;
    queueRenderPage(pageNum);
  }
  document.getElementById('next').addEventListener('click', onNextPage);
  
  function onLastPage() {
    pageNum = pdfDoc.numPages;
    queueRenderPage(pageNum);
  }
  document.getElementById('last').addEventListener('click', onLastPage);
  
  pdfjsLib.getDocument(url).promise.then(function(pdfDoc_) {
    pdfDoc = pdfDoc_;
    document.getElementById('page_count').textContent = pdfDoc.numPages;
    renderPage(pageNum);
  });
</script>

