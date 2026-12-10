<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#gr">1. General Relativity</a><br>
<a href="#newton" class="toc-sub">1.1 Newtonian gravity</a><br>
<a href="#tensors" class="toc-sub">1.2 Tensors</a><br>
<a href="#rotations" class="toc-sub2">1.2.1 3D Rotations</a><br>
<a href="#summation" class="toc-sub2">1.2.2 Einstein Summation Convention</a><br>
<a href="#vector" class="toc-sub">1.3 Vectors and Tensors in spacetime</a><br>
<a href="#derivatives" class="toc-sub">1.4 Derivatives in spacetime</a><br>
<a href="#metric" class="toc-sub">1.5 The metric tensor</a><br>
<a href="#parallel" class="toc-sub">1.6 Parallel transport and the Riemann curvature tensor</a><br>
<a href="#einsteineq" class="toc-sub">1.7 The Ricci tensor, the Ricci scalar and the Einstein equation</a><br>
<a href="#geodesic" class="toc-sub">1.8 Minimal coupling and the Geodesic equation</a><br>
<a href="#limit" class="toc-sub">1.9 Newtonian limit of General Relativity</a><br>
<a href="#summary" class="toc-sub">1.10 Summary</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="gr">General Relativity</h1>
</header>
<hr/>

<p>
These notes are just to give you the very basics of the General Relativity that is needed to do cosmology. For a slightly longer and more detailed introduction to General Relativity I recommend <a href="pdfs/carroll_gr.pdf" style="display: inline">A No-Nonsense Introduction to General Relativity</a> by Sean Carroll. There are also some <a href="https://www.youtube.com/watch?v=foRPKAKZWx8" style="display: inline">decent lectures</a> introducing GR on Youtube if you prefer this (a 5min overview: <a href="https://www.youtube.com/watch?v=eNhJY-R3Gwg" style="display: inline">General Relativity Explained in 7 Levels of Difficulty</a> and this great <a href="https://www.youtube.com/watch?v=0Vb4B8mN-Ek&list=PLDlWMHnDwyliMevB36wgRbjXhJkoN_RUQ" style="display: inline;">full course by Alex Flournoy</a>). <a href="pdfs/equivalence_blake.pdf" style="display: inline">This introduction</a> to the foundations of General Relativity by Chris Blake is also very good.

We'll start with a summary of the most important things you will need to know:

The fundamental quantity in General Relativity is the metric tensor $g_{\mu\nu}$. This is determined by solving Einstein's equations
$$R_{\mu\nu} - \frac{1}{2}g_{\mu\nu}R = 8\pi G T_{\mu\nu}$$
where the <a href="https://en.wikipedia.org/wiki/Ricci_curvature#Definition_via_local_coordinates_on_a_smooth_manifold" style="display: inline">Ricci tensor</a> and <a href="https://en.wikipedia.org/wiki/Scalar_curvature" style="display: inline">Ricci scalar</a> are given by
$$R_{\mu\nu} = \partial_\alpha \Gamma^\alpha_{\mu\nu} - \partial_\mu \Gamma^\alpha_{\alpha\nu} + \Gamma^\alpha_{\alpha\beta}\Gamma^\beta_{\mu\nu} - \Gamma^\beta_{\mu\alpha}\Gamma^\alpha_{\beta\nu}$$
and
$$R = g^{\mu\nu}R_{\mu\nu}$$
respectively and where the <a href="https://en.wikipedia.org/wiki/Christoffel_symbols" style="display: inline">Christoffel symbols</a> are given by
$$\Gamma^\sigma_{\mu\nu} = \frac{1}{2}g^{\delta\sigma}(g_{\mu\delta,\nu} + g_{\delta\nu,\mu} - g_{\mu\nu,\delta})$$
$T_{\mu\nu}$ is the (total; sum over all components) <a href="https://en.wikipedia.org/wiki/Stress%E2%80%93energy_tensor#In_general_relativity_2" style="display: inline">energy-momentum tensor</a>. For a <a href="https://en.wikipedia.org/wiki/Stress%E2%80%93energy_tensor#Stress%E2%80%93energy_of_a_fluid_in_equilibrium" style="display: inline">perfect fluid</a> we usually encounter in cosmology we have
$$T^{\mu\nu} = (\rho + P)U^\mu U^\nu + P g^{\mu\nu}$$
where $\rho$ is the energy density, $P$ is the pressure and $U^\mu = \frac{dx^\mu}{d\tau}$ is the 4-velocity of the fluid ($\tau$ being the proper time). In the simplest case of having a fluid comoving with the expansion of the Universe we simply have $U^\mu = (1,0,0,0)$ for which $T^0_0 = -\rho$, $T^i_j = P\delta^i_j$ and the rest of the components are zero.

The motion of particles are determined by the <a href="https://en.wikipedia.org/wiki/Geodesics_in_general_relativity" style="display: inline">geodesic equation</a>
$$\frac{d^2x^\mu}{d\lambda^2} + \Gamma^\mu_{\alpha\beta} \frac{dx^\alpha}{d\lambda}\frac{dx^\beta}{d\lambda} = 0$$
where $\lambda$ is an <a href="https://planetmath.org/affineparameter" style="display: inline">affine parameter</a> along the trajectory.

What it shows is that given a matter content (the $T_{\mu\nu}$) Einstein's equations tells us what the metric tensor $g_{\mu\nu}$ is and with this in hand we can compute how particles or photons will move in the space-time.

  This summary serves as a quick reference for those who have seen GR before. If the expressions above are already familiar, the Newtonian limit (§1.9) is where the cosmologically most relevant material begins. If not, all the symbols will be explained carefully in the sections that follow — we build up each piece from scratch, with the goal of being able to do GR calculations in a cosmological setting. For a deeper understanding of this you should take a full course in GR (see e.g. <a href="https://www.uio.no/studier/emner/matnat/fys/FYS4160/index-eng.html" style="display: inline">FYS4160</a> at the University of Oslo or these great <a href="https://arxiv.org/abs/gr-qc/9712019" style="display: inline">lecture notes by Sean Carroll</a> if you want to self study). A lot of the material below is based on <a href="pdfs/haavard_GR.pdf" style="display: inline">this note</a> by Haavard Ihle.
</p>


<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="newton">Newtonian gravity</h2>
</header>
<hr/>

<p>
Before we start with <a href="https://en.wikipedia.org/wiki/General_relativity" style="display: inline">General Relativity</a> let's talk a bit about <a href="https://en.wikipedia.org/wiki/Newton%27s_law_of_universal_gravitation" style="display: inline">Newtonian gravity</a>. At the end of this note we'll get back to how Newtonian gravity emerges as a limit of General Relativity (which is good since Newtonian gravity works really well).

Newton's gravitational law states that the gravitational force on a point mass $m$ from a point mass $M$ is given by
$$F = \frac{GmM}{r^2}$$
or in true vector form
$$\vec{F} = -\frac{GmM \vec{r}}{r^3}$$
where $\vec{r}$ is the vector from $m$ to $M$.

The gravitational force is conservative so it's convenient to introduce what we call the <a href="https://en.wikipedia.org/wiki/Gravitational_potential" style="display: inline">gravitational potential</a> $\Phi$ (the gravitational potential set up by $M$ is simply $-\frac{GM}{r}$) for which the force is
$$\vec{F} = -m\nabla\Phi$$
where $\nabla = e_i\frac{\partial}{\partial x_i}$ is the <a href="https://en.wikipedia.org/wiki/Gradient" style="display: inline">gradient operator</a>. Given the force, Newton's second law $m\ddot{x} = \vec{F}$ then tells us how the masses move. 

This simple formulation is only for two objects, but Newtonian gravity is linear (the super-position principle applies) so if we have a set of objects denoted by $i=1,2,\ldots,n$ then the total force on object $i$ is simply the sum
$$\vec{F}_i = -\sum_{j=1,j\not= i}^n \frac{Gm_im_j \vec{r}_{ij}}{|\vec{r}_{ij}|^3}$$
where $\vec{r}_{ij} = \vec{r}_i - \vec{r}_j$ and where the sum excludes $i=j$ (there is no self-gravity).

This also applies for the case where the objects are not point-masses (like the Earth) as long as we use the <a href="https://en.wikipedia.org/wiki/Center_of_mass#Center_of_gravity" style="display: inline">center of gravity</a> of the objects as the positions above. It can also be used to study a continuous mass-distributions: we simply break the mass into tiny elements and sum up the contribution. Taking the elements to be smaller and smaller this effectively turn the discrete sum into an integral and we end up with
$$\Phi = -4\pi G\int_{\mathbb{R}^3} \frac{\rho(\vec{y})}{4\pi|\vec{x} - \vec{y}|}d^3\vec{y}$$
The connection to the point-particle formulation is seen by taking the density-field to be a sum of point masses at different locations: $\rho(\vec{y}) = \sum_{i=1}^n m_i\delta^{(3)}(\vec{y} - \vec{r}_i)$ where $\delta^{(3)}$ is the <a href="https://en.wikipedia.org/wiki/Dirac_delta_function" style="display: inline">Dirac Delta Function</a> in 3D.

We can also use a formulation that is more common from electrodynamics and which will be the main formulation we will use in this course. Recall in electrodynamics we have <a href="https://en.wikipedia.org/wiki/Maxwell%27s_equations#Formulation_in_SI_units_convention" style="display: inline">Maxwell's equations</a>, the first of which reads
$$\nabla\cdot \vec{E} = \frac{\rho_Q}{\epsilon_0}$$
where $\vec{E}$ is the electric field, $\rho_Q$ is the charge density and $\epsilon_0$ a constant. The <a href="https://en.wikipedia.org/wiki/Lorentz_force" style="display: inline">electric force</a> is given by $\vec{F} = q\vec{E}$ and for two point charges we have <a href="https://en.wikipedia.org/wiki/Coulomb%27s_law" style="display: inline">Coulomb's law</a>
$$\vec{F} = \frac{1}{4\pi\epsilon_0} \frac{qQ\vec{r}}{r^3}$$
Notice that this is almost exactly the same as for Newtonian gravity if we identify $\frac{1}{4\pi\epsilon_0}$ with $G$, the charge density $\rho_Q$ with the mass density and $\vec{E}$ with $\nabla\Phi$ (and change a sign which comes from the fact that we need opposite signed charges to get an attractive force).

This analogy is general and shows that the gravitational potential $\Phi$ is determined by an important equation called <a href="https://en.wikipedia.org/wiki/Poisson%27s_equation" style="display: inline">Poisson's equation</a>
$$\nabla^2 \Phi = 4\pi G\rho$$
The general solution of this equation in 3D is given by the same expression as we mentioned above
$$\Phi = -4\pi G\int_{\mathbb{R}^3} \frac{\rho(\vec{y})}{4\pi|\vec{x} - \vec{y}|}d^3\vec{y}$$
The function $S(\vec{x},\vec{y}) = -\frac{1}{4\pi|\vec{x}-\vec{y}|}$ is a so-called <a href="https://en.wikipedia.org/wiki/Green%27s_function_for_the_three-variable_Laplace_equation" style="display: inline">Greens function</a> for the <a href="https://no.wikipedia.org/wiki/Laplace-operator" style="display: inline">Laplace operator</a>, i.e. it has the property
$$\nabla_x^2 S(\vec{x},\vec{y}) = \delta^{(3)}(\vec{x} - \vec{y})$$
Thus if we apply $\nabla_x^2$ (using a subscript $x$ to denote that the derivatives is with respect to $x$ not $y$) to the equation for $\Phi$ we arrive at the desired result $\nabla^2\Phi = 4\pi G\rho$.

This differential formulation for gravity will be key to seeing how General Relativity reduces to Newtonian gravity. We will show that in the limit of weak gravity and low velocities the equations of motion following from General Relativity becomes what Newton's second law + Newton's gravitational law says it is: $\ddot{\vec{x}} = -\nabla\Phi$, where the gravitational potential is determined by Poisson's equation $\nabla^2\Phi = 4\pi G\rho$.

Poisson's equation will also be central when we get to talking about how perturbations evolve in our Universe. Mass-energy sets up a gravitational potential which we will find is determined by a (slightly modified to account for the expansion of the Universe) Poisson's equation.

</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="tensors">Tensors</h2>
</header>
<hr/>

<p>
A tensor is an algebraic object that describes a multilinear relationship between sets of algebraic objects related to a vector space. Tensors are defined independent of any basis, although they are often referred to by their components (e.g. $T_{\mu\nu}$) in a basis related to a particular coordinate system. Those components form an array, which can be thought of as a high-dimensional matrix.
</p>

<p>
The main motivation for using <a href="https://en.wikipedia.org/wiki/Tensor" style="display: inline">tensors</a> is to write down equations that are invariant under
coordinate transformations, that is, the equations look the same in any coordinate system.
The reason we want to write down such equations is that we want our physical theories to be
independent of the coordinates we use to describe (or express) these theories. Hence we will
here study coordinate transformations, and how objects change under such transformations in
order to learn what tensors are, and why they are so useful. 

So, apart from the abstract description above, what is a tensor really? Well there are many ways of defining this depending on your preferred level of mathematical rigor (take a look at the different definitions on <a href="https://en.wikipedia.org/wiki/Tensor#Definition" style="display: inline">Wikipedia</a>). A very rough definition, just to give you some intuition, is to simply say that they are the generalization of scalars, vectors and matrices (that carry free indices). However this naive definition does not include the most important part: how a tensor changes when we do a coordinate transformation. The way it transforms is really what determines if an object is a tensor or not as we shall see below. 
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="rotations">3D Rotations</h2>
</header>
<hr/>

<p>
We want to understand what tensors are, and why they are so important, but let us first start with something more familiar. Here are some equations we all know and love:
$$
\begin{align}
m \vec{a} &amp;=\vec{F}\tag{1}\\
\vec{\nabla} \times \vec{E} &amp;=-\frac{\partial \vec{B}}{\partial t}
\end{align}
$$

These equations (vector equations) are nice because, in a sense, they are "always true". We may not always agree about what $a_{x}$ is (e.g. if my $x$-axis points in a different direction than yours), but we will both agree that (1) is true. Why is this? I claim this is because $\vec{a}$ transforms in exactly the same way as $\vec{F}$ under rotations and translations. Specifically, if:
$$
\vec{x} \underbrace{\rightarrow}_{\text {"goes to" }} \overrightarrow{\tilde{x}}=\hat{R} \vec{x} + \vec{c}
$$
then
$$
\begin{array}{l}
\vec{a} \rightarrow \overrightarrow{\tilde{a}}=\hat{R} \vec{a} \\
\vec{F} \rightarrow \overrightarrow{\tilde{F}}=\hat{R} \vec{F}
\end{array}
$$
ensuring that
$$
m \overrightarrow{\tilde{a}}=\overrightarrow{\tilde{F}}
$$
where by $\vec{x}$ "goes to" $\overrightarrow{\tilde{x}}$, we mean that we change coordinates from $\vec{x}$ to $\overrightarrow{\tilde{x}}$. $\overrightarrow{\tilde{x}}$ is then given as a function of the old coordinates, here just by $\vec{x}$ multiplied by a rotation matrix $\hat{R}$ and translated by $\vec{c}$. The rotation matrix $\hat{R}$ is given by e.g. (for rotations in the $x-y$ plane):
$$
\hat{R}=\left(\begin{array}{ccc}
\cos (\theta) &amp; -\sin (\theta) &amp; 0 \\
\sin (\theta) &amp; \cos (\theta) &amp; 0 \\
0 &amp; 0 &amp; 1
\end{array}\right)
$$
</p>
<p>
The alternative of writing the laws above is to write them on component form. This is how people did it before vector notation was introduced so if you want to see horror then take a look at Maxwell's early papers on what we now know as Maxwell's laws - everything is written on component form and do not look like the elegant equations we know today. If we do this then the law is in some sense tied to a coordinate system and changing to another coordinate system is not straight forward.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="summation">Einstein Summation Convention</h2>
</header>
<hr/>

<p>
Before we continue further it is useful to take this moment to introduce the <a href="https://en.wikipedia.org/wiki/Einstein_notation" style="display: inline">Einstein Summation Convention</a>. This may seem a bit unnecessary at this point, but it will make our lives much simpler when we get to more complicated tensor expressions soon.

The basic idea is to write all tensors (We have not defined what a tensor is yet, but for now you can just think of matrices and vectors. We will soon enough learn exactly what a tensor is!) on index form and to not bother writing summation signs. For example:
$$
x^{i} \rightarrow \tilde{x}^{i}=R_{j}^{i} x^{j} \equiv \sum_{j} R_{j}^{i} x^{j}
$$
This convention works because (as we will learn) in tensor equations, indices are always summed in a very specific way. The Einstein Summation Convention can be summarized in the following rules:
<ul>
  <li>If an index is repeated on the same side of an equation this index is summed over. I.e. the index $j$ in the equation above.</li>

  <li>Always sum one upper and one lower index. If you find yourself wanting to sum over two upper or two lower indices, or find yourself wanting to sum more than two repeated indices, then something has probably gone wrong!</li>

  <li>Indices that are summed over (called dummy indices) can be changed to another index symbol. I.e. in the expression $T_{j}^{i} F^{j k}, j$ can be changed to $l,$ giving us $T^{i}{ }_{l} F^{l k},$ which is an entirely equivalent expression. This often needs to be done to prevent using the same symbol for multiple repeated indices.</li>

  <li>The free indices (the ones that are not summed over) have to match in each term of a tensor equation. I.e.
$$
T^{i j} V_{j}=W^{i} F_{k}^{k}
$$
is fine, but
$$
\begin{aligned}
T^{i j} V_{j} &amp;=W^{l} F_{k}^{k} \\
T^{i j} &amp;=W^{i} F_{k}^{k}
\end{aligned}
$$
are not valid tensor equations. In the first case above the free index, $i,$ on the left hand side does not show up on the right hand side, likewise the free index $l$ only shows up on the right hand side. In the second case the index $j$ on the left does not have a match on the right.</li>

  <li>We use latin indices $i, j, k, l, \ldots$ to denote purely spatial indices. These take the values $1,2,3,$ denoting the three spatial dimensions. We use greek indices $\mu, \nu, \rho, \sigma, \ldots$ to denote spacetime indices. These take the values $0,1,2,3,$ where 0 denotes the timelike dimension and 1,2,3 the spatial dimensions.</li>
</ul>
</p>


<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="vector">Vectors and Tensors in spacetime</h2>
</header>
<hr/>

<p>
What about vectors and tensors in spacetime? This is what we are really interested in. What is the relevant transformation for these tensors (analogous to rotations in space)?

In general relativity (GR), the transformations that the theory is unchanged under, are completely general coordinate transformations. In spacetime we have a set of four coordinates. A coordinate transformation is then
$$
x^{\mu} \rightarrow \tilde{x}^{\mu}=\left(\begin{array}{l}
\tilde{x}^{0}\left(x^{0}, x^{1}, x^{2}, x^{3}\right) \\
\tilde{x}^{1}\left(x^{0}, x^{1}, x^{2}, x^{3}\right) \\
\tilde{x}^{2}\left(x^{0}, x^{1}, x^{2}, x^{3}\right) \\
\tilde{x}^{3}\left(x^{0}, x^{1}, x^{2}, x^{3}\right)
\end{array}\right) \equiv \tilde{x}^{\mu}(x)
$$
You should already be familiar with some simple coordinate transformations like the ones going from Cartesian coordinates $(x,y)$ to polar coordinates $(r,\theta)$ where the transformation is simply $x = r\cos\theta$ and $y = r\sin\theta$. What we are talking about here is exactly the same, just in spacetime. We define a spacetime vector $^{1}, v^{\mu},$ as something that transforms in the following way under a transformation of the coordinates $^{2}$ :
$$
v^{\mu} \rightarrow \tilde{v}^{\mu}=\underbrace{\frac{\partial \tilde{x}^{\mu}}{\partial x^{\nu}}}_{\text {Jacobian matrix }} v^{\nu}
$$
We simply postulate this as the defining transformation law for a contravariant vector (but you can check yourself that e.g. the 3D rotations above and the Lorentz transformations of special relativity are special cases of this transformation rule). Note that under this definition $x^{\mu}$ does not transform like a vector! This is different from what we usually have under $3 \mathrm{D}$ rotations. There is also another kind of vector, $w_{\mu}$ with the index downstairs. This transforms slightly differently
$$
w_{\mu} \rightarrow \tilde{w}_{\mu}=\underbrace{\frac{\partial x^{\nu}}{\partial \tilde{x}^{\mu}}}_{\text {inverse Jacobian }} w_{\nu}
$$
The <a href="https://en.wikipedia.org/wiki/Jacobian_matrix_and_determinant" style="display: inline">Jacobian</a> and it's inverse combine to give the <a href="https://en.wikipedia.org/wiki/Kronecker_delta" style="display: inline">Kronecker-delta</a>, $\delta_{\sigma}^{\mu}$ ($=1$ if the two indices are the same and $0$ otherwise), which is the tensor equivalent of the identity matrix 
$$
\frac{\partial \tilde{x}^{\mu}}{\partial x^{\nu}} \frac{\partial x^{\nu}}{\partial \tilde{x}^{\sigma}}=\delta_{\sigma}^{\mu}
$$
which essentially follows from the <a href="https://en.wikipedia.org/wiki/Chain_rule#Multivariable_case" style="display: inline">chain rule</a>. Let's look at the transformation of the combination
$$
v^{\mu} w_{\mu} \rightarrow \tilde{v}^{\mu} \tilde{w}_{\mu}=\frac{\partial \tilde{x}^{\mu}}{\partial x^{\nu}} v^{\nu} \frac{\partial x^{\sigma}}{\partial \tilde{x}^{\mu}} w_{\sigma}=\frac{\partial \tilde{x}^{\mu}}{\partial x^{\nu}} \frac{\partial x^{\sigma}}{\partial \tilde{x}^{\mu}} v^{\nu} w_{\sigma}=\delta_{\nu}^{\sigma} v^{\nu} w_{\sigma}=v^{\sigma} w_{\sigma}=v^{\mu} w_{\mu}
$$
1 When we say "vector" here (and later for tensors) we usually mean vector field, $v^{\mu}(x)$. That is, a field with a vector (or tensor) at each point in spacetime. The spacetime equivalents of $3 \mathrm{D}$ vector fields like the electric or magnetic field.<br/>2 For a comparison of different types of transformations, see <a href="#fig4" style="display: inline">Figure 4</a>.
</p>
<p>
We see that the combination $v^{\mu} w_{\mu}$ is invariant under a general coordinate transformation. Such a quantity we call a scalar, in general a scalar, $\phi,$ is something that transforms like
$$
\phi \rightarrow \tilde{\phi} = \phi
$$
In general, a tensor is something with indices
$$
T^{\mu \nu \cdots}_{\alpha \beta \cdots}
$$
transforming like
$$
T^{\mu \nu \cdots}_{\alpha \beta \cdots} \rightarrow \tilde{T}^{\mu \nu \cdots}_{\alpha \beta \cdots} =\frac{\partial \tilde{x}^{\mu}}{\partial x^{\rho}} \frac{\partial \tilde{x}^{\nu}}{\partial x^{\sigma}} \cdots \frac{\partial x^{\lambda}}{\partial \tilde{x}^{\alpha}} \frac{\partial x^{\delta}}{\partial \tilde{x}^{\beta}} \cdots T^{\rho \sigma \cdots}_{\lambda \delta \cdots}
$$
So each upper index transforms with a Jacobian matrix, while each lower index transforms with an inverse Jacobian. So vectors with upper or lower indices are just tensors with one index.
</p>
<p>
<b>Upper vs lower indices in linear algebra.</b> The distinction between upper and lower indices might look like pure bookkeeping, but it has a simple meaning in terms of linear algebra you already know. Think of a vector with an upper index as a <em>column vector</em> and a vector with a lower index as a <em>row vector</em>
$$
v^\mu \leftrightarrow \begin{pmatrix} v^0 \\ v^1 \\ v^2 \\ v^3 \end{pmatrix}, \qquad w_\mu \leftrightarrow \begin{pmatrix} w_0 & w_1 & w_2 & w_3 \end{pmatrix}
$$
The contraction $w_\mu v^\mu$ is then just a row vector times a column vector, which gives a number. No other structure (like a dot product or a metric) is needed to form it. Writing the Jacobian as a matrix $J^\mu{}_\nu = \partial\tilde{x}^\mu/\partial x^\nu$, the transformation rules above read
$$
v \to J v, \qquad w \to w J^{-1} \qquad \implies \qquad w v \to w J^{-1} J v = w v
$$
which is the invariance of $v^\mu w_\mu$ we showed above, now in matrix language. More abstractly, a row vector is a <a href="https://en.wikipedia.org/wiki/Linear_form" style="display: inline">linear functional</a>: a linear map that eats a (column) vector and returns a number, $w(v) = w_\mu v^\mu$. The set of all such maps forms the <a href="https://en.wikipedia.org/wiki/Dual_space" style="display: inline">dual space</a> $V^*$ of the vector space $V$. A natural example is the gradient of a scalar, $\partial_\mu\phi$: it eats a small displacement $dx^\mu$ and returns the change in the function, $d\phi = \partial_\mu\phi\, dx^\mu$. This is why the gradient naturally comes with a lower index (as we will verify explicitly in the next section).
</p>
<p>
Why did we never have to worry about this in $\mathbb{R}^n$? With Cartesian coordinates the only transformations we use are rotations, and rotation matrices are orthogonal, $\hat{R}^{-1} = \hat{R}^T$. Row and column vectors then transform in the same way, so we can freely turn one into the other by a transpose, $v_i = \delta_{ij}v^j$, and the components are identical. For a general coordinate transformation $J^{-1} \not= J^T$, so the two types of vectors transform differently and are genuinely different objects. To convert between them we need some additional structure, and this is exactly what the metric (which we will meet soon) provides: $v_\mu = g_{\mu\nu}v^\nu$. Even in special relativity the components differ: with the Minkowski metric $v_\mu = (-v^0, v^1, v^2, v^3)$. Euclidean space with Cartesian coordinates is the one place where you cannot see the difference.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="derivatives">Derivatives in spacetime</h2>
</header>
<hr/>

<p>
Since we have our nice spacetime coordinates, $x^{\mu},$ it seems natural to define the spacetime derivative
$$
\partial_{\mu} \equiv \frac{\partial}{\partial x^{\mu}}=\left(\frac{\partial}{\partial x^{0}}, \frac{\partial}{\partial x^{1}}, \frac{\partial}{\partial x^{2}}, \frac{\partial}{\partial x^{3}}\right)
$$
By defining this derivative with a lower index we have sort of hinted that this should transform like a vector with a lower index, but this needs to be shown.

In order to see how the derivative transforms we need to act on different stuff, and then transform to new coordinates. The simplest thing to act on is a scalar, $\phi .$ So the question is:
Does $\partial_{\mu} \phi$ transform like a vector?
$$
\partial_{\mu} \phi \rightarrow \underbrace{\tilde{\partial}_{\mu}}_{\equiv \partial / \partial \tilde{x}^{\mu}} \tilde{\phi}=\underbrace{\frac{\partial x^{\nu}}{\partial \tilde{x}^{\mu}} \partial_{\nu}}_{\text {chain rule }} \phi
$$
We see that indeed $\partial_{\mu} \phi$ transforms as a vector with a lower index! What about the derivative of a vector?
$$
\begin{aligned}
\partial_{\mu} A^{\nu} \rightarrow \tilde{\partial}_{\mu} \tilde{A}^{\nu} &amp;=\frac{\partial x^{\alpha}}{\partial \tilde{x}^{\mu}} \partial_{\alpha}\left(\frac{\partial \tilde{x}^{\nu}}{\partial x^{\beta}} A^{\beta}\right) \\
&amp;=\underbrace{\frac{\partial x^{\alpha}}{\partial \tilde{x}^{\mu}} \frac{\partial \tilde{x}^{\nu}}{\partial x^{\beta}} \partial_{\alpha} A^{\beta}}_{\text {regular tensor term }}+\underbrace{\frac{\partial x^{\alpha}}{\partial \tilde{x}^{\mu}} \frac{\partial^{2} \tilde{x}^{\nu}}{\partial x^{\alpha} \partial x^{\beta}} A^{\beta}}_{\text {annoying extra term! }}
\end{aligned}
$$
We see that $\partial_{\mu} A^{\nu}$ actually does not transform as a tensor! The first term looks exactly like we expect a tensor to transform, but we also have the second term which ruins the fun.

This is a genuine obstacle: we want to write all physical laws as tensor equations so that they are coordinate-independent, but we cannot do physics without derivatives.

What we can do is to define a new quantity (also not a tensor), $\Gamma_{\alpha \beta}^{\mu},$ called the connection coefficients, Christoffel symbols or just Gamma's, such that
$$
\Gamma_{\alpha \beta}^{\mu} \rightarrow \tilde{\Gamma}_{\alpha \beta}^{\mu}=\frac{\partial \tilde{x}^{\mu}}{\partial x^{\lambda}} \frac{\partial x^{\rho}}{\partial \tilde{x}^{\alpha}} \frac{\partial x^{\sigma}}{\partial \tilde{x}^{\beta}} \Gamma_{\rho \sigma}^{\lambda}-\frac{\partial x^{\rho}}{\partial \tilde{x}^{\alpha}} \frac{\partial x^{\sigma}}{\partial \tilde{x}^{\beta}} \frac{\partial^{2} \tilde{x}^{\mu}}{\partial x^{\rho} \partial x^{\sigma}}
$$

Using this new quantity we can define a new derivative, $\nabla_{\mu},$ called the <a href="https://en.wikipedia.org/wiki/Covariant_derivative" style="display: inline">covariant derivative</a>
$$
\begin{aligned}
\nabla_{\mu} \phi &amp; \equiv \partial_{\mu} \phi \\
\nabla_{\mu} A^{\nu} &amp; \equiv \underbrace{\overbrace{\partial_{\mu} A^{\nu}}^{\text {Not a tensor }}+\overbrace{\Gamma_{\mu \lambda}^{\nu} A^{\lambda}}^{\text {Not a tensor }}}_{\text {A tensor! }}
\end{aligned}
$$
The covariant derivative of a vector now transforms as a tensor
$$
\begin{aligned}
\nabla_{\mu} A^{\nu} \rightarrow \tilde{\nabla}_{\mu} \tilde{A}^{\nu} &amp;=\frac{\partial x^{\alpha}}{\partial \tilde{x}^{\mu}} \frac{\partial \tilde{x}^{\nu}}{\partial x^{\beta}} \partial_{\alpha} A^{\beta}+\frac{\partial x^{\alpha}}{\partial \tilde{x}^{\mu}} \frac{\partial^{2} \tilde{x}^{\nu}}{\partial x^{\alpha} \partial x^{\beta}} A^{\beta} \\
&amp;+\frac{\partial x^{\alpha}}{\partial \tilde{x}^{\mu}} \frac{\partial \tilde{x}^{\nu}}{\partial x^{\beta}} \Gamma_{\alpha \lambda}^{\beta} A^{\lambda}-\frac{\partial x^{\alpha}}{\partial \tilde{x}^{\mu}} \frac{\partial^{2} \tilde{x}^{\nu}}{\partial x^{\alpha} \partial x^{\beta}} A^{\beta} \\
&amp;=\frac{\partial x^{\alpha}}{\partial \tilde{x}^{\mu}} \frac{\partial \tilde{x}^{\nu}}{\partial x^{\beta}}\left(\partial_{\alpha} A^{\beta}+\Gamma_{\alpha \lambda}^{\beta} A^{\lambda}\right) \\
&amp;=\frac{\partial x^{\alpha}}{\partial \tilde{x}^{\mu}} \frac{\partial \tilde{x}^{\nu}}{\partial x^{\beta}}\left(\nabla_{\alpha} A^{\beta}\right)
\end{aligned}
$$
Likewise, we can show that
$$
\nabla_{\mu} A_{\nu} \equiv \partial_{\mu} A_{\nu}-\Gamma_{\mu \nu}^{\lambda} A_{\lambda}
$$
also transforms as a tensor (note the minus sign!). The covariant derivative of a general tensor is then defined as you might expect, e.g.
$$
\nabla_{\mu} T^{\alpha \beta}_{\gamma} \equiv \partial_{\mu} T_{\gamma}^{\alpha \beta}+\Gamma_{\mu \lambda}^{\alpha} T_{\gamma}^{\lambda \beta}+\Gamma_{\mu \lambda}^{\beta} T_{\gamma}^{\alpha \lambda}-\Gamma_{\mu \gamma}^{\lambda} T_{\lambda}^{\alpha \beta}
$$
So the covariant derivative of a tensor comes with one $\Gamma$ -term for each index of the tensor, and the terms corresponding to an upper index come with a positive sign, while the terms corresponding to a lower index come with a negative sign.

We introduce the following simplified notation for the "regular" and covariant derivatives of tensors
$$
\begin{aligned}
T^{\alpha \beta}_{, \mu} &amp; \equiv \partial_{\mu} T^{\alpha \beta} \\
T^{\alpha \beta}_{; \mu} &amp; \equiv \nabla_{\mu} T^{\alpha \beta}
\end{aligned}
$$
Great, we have now found a derivative that we can use on tensors and still end up with tensors. However, we still have no way to actually calculate $\Gamma_{\alpha \beta}^{\mu} .$ It will turn out that the $\Gamma$ 's carry information about the curvature of spacetime (as well as information about the coordinates used), so we will have to talk about curvature before we can learn how to actually calculate the $\Gamma$'s. For the case where we have no curvature (good old flat space) then the $\Gamma$'s are identical to zero and the covariant derivative reduces to the good old normal derivative.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="metric">The metric tensor</h2>
</header>
<hr/>

<p align="center" id="fig1">
<img src="images/gr_fig1.png"><br>
Figure 1: The metric tensor defines the spacetime interval, $ds$, between events $x^\mu$ and $x^\mu + dx^\mu$.
</p>

<p>
There is a special tensor, called <a href="https://en.wikipedia.org/wiki/Metric_tensor" style="display: inline">the metric tensor</a> $g_{\mu\nu}$. This tensor is symmetric, $g_{\mu \nu}=g_{\nu \mu}$, and defines the infinitesimal spacetime interval $ds$ between two neighbouring events $x^{\mu}$ and $x^{\mu}+d x^{\mu}$ (see <a href="#fig1" style="display: inline">Figure 1</a>)
$$
d s^{2}=g_{\mu \nu}(x) d x^{\mu} d x^{\nu}
$$
Throughout these notes we use the <b>mostly-plus signature</b> $(-,+,+,+)$: time carries a minus sign, the three spatial directions carry a plus sign, so that Minkowski space has $\eta_{\mu\nu} = \mathrm{diag}(-1,+1,+1,+1)$. (Some textbooks use the opposite convention $+,-,-,-$; this flips the sign of many equations, so always check which convention a reference uses.) With this sign choice, a <em>timelike</em> interval has $ds^2 < 0$, a <em>null</em> (lightlike) interval has $ds^2 = 0$, and a <em>spacelike</em> interval has $ds^2 > 0$.

<p>
<b>Timelike, null and spacelike geodesics.</b>
This classification carries over to particle trajectories. Massive particles follow <em>timelike geodesics</em>, along which $ds^2 < 0$. For these we can use the <em>proper time</em> $\tau$ as the affine parameter, defined by $d\tau^2 = -ds^2$, giving the normalisation $U^\mu U_\mu = -1$ where $U^\mu = dx^\mu/d\tau$ is the 4-velocity. Photons follow <em>null geodesics</em> with $ds^2 = 0$; proper time cannot be used (it is identically zero along a null path), so $\lambda$ is instead any monotonically increasing affine parameter satisfying the geodesic equation. This distinction is essential in cosmology, where integrating the geodesic equation along photon paths gives redshifts, angular diameter distances, and CMB anisotropies.
</p>

The metric tensor is the fundamental dynamical quantity in GR — it encodes both the geometry and the gravitational field. Let us look at some simple examples:
</p>

<p>
<ul>
<li>
The spatial interval on a 2 -D sphere (with coordinates $(\theta, \phi)$ ) <a href="https://en.wikipedia.org/wiki/Metric_tensor#The_round_metric_on_a_sphere" style="display: inline">is given by</a>
$$
\begin{aligned}
d s^{2} &=g_{\theta \theta} d \theta^{2}+g_{\theta \phi} d \theta d \phi+g_{\phi \theta} d \phi d \theta+g_{\phi \phi} d \phi^{2} \\
&=d \theta^{2}+\sin ^{2} \theta d \phi^{2}
\end{aligned}
$$
I.e.
$$
g_{\mu \nu}=\left(\begin{array}{cc}
1 & 0 \\
0 & \sin ^{2} \theta
\end{array}\right)
$$
This tells us how to compute the distance - along the surface of the sphere - between two points separated by spherical angles $d\theta$ and $d\phi$ on the unit sphere (this curve will be an arc; a part of circle).
</li>
<li>
In spacetime, the first example is the completely flat spacetime, called <a href="https://en.wikipedia.org/wiki/Minkowski_space" style="display: inline">Minkowski space</a>, which is the spacetime of <a href="https://en.wikipedia.org/wiki/Special_relativity" style="display: inline">special relativity</a>
$$
d s^{2}=-d t^{2}+\delta_{i j} d x^{i} d x^{j}
$$
or
$$
g_{\mu \nu}=\eta_{\mu \nu} \equiv\left(\begin{array}{cccc}
-1 & 0 & 0 & 0 \\
0 & 1 & 0 & 0 \\
0 & 0 & 1 & 0 \\
0 & 0 & 0 & 1
\end{array}\right)
$$
</li>
<li>
As another example, take the (spatially) flat <a href="https://en.wikipedia.org/wiki/Friedmann%E2%80%93Lema%C3%AEtre%E2%80%93Robertson%E2%80%93Walker_metric" style="display: inline">FLRW metric</a> (the metric that describes the geometry of our Universe as a whole)
$$
d s^{2}=-d t^{2}+a^{2}(t) \delta_{i j} d x^{i} d x^{j}
$$
implying a metric
$$
g_{\mu \nu}=\left(\begin{array}{cccc}
-1 & 0 & 0 & 0 \\
0 & a^{2} & 0 & 0 \\
0 & 0 & a^{2} & 0 \\
0 & 0 & 0 & a^{2}
\end{array}\right)
$$
and the inverse metric (written just as $g$ with upper indices)
$$
g^{\mu \nu} \equiv\left(g^{-1}\right)^{\mu \nu}=\left(\begin{array}{cccc}
-1 & 0 & 0 & 0 \\
0 & 1 / a^{2} & 0 & 0 \\
0 & 0 & 1 / a^{2} & 0 \\
0 & 0 & 0 & 1 / a^{2}
\end{array}\right)
$$
Multiplying the metric and the inverse metric together gives the identity matrix and the equivalent statement of that in tensor language is 
$$g_{\mu \nu} g^{\nu \beta} = \delta^{\beta}_{\mu}$$
Writing out the matrices this statement is
$$
g_{\mu \nu} g^{\nu \beta} = 
\left[
\left(\begin{array}{cccc}
-1 & 0 & 0 & 0 \\
0 & a^{2} & 0 & 0 \\
0 & 0 & a^{2} & 0 \\
0 & 0 & 0 & a^{2}
\end{array}\right)
\left(\begin{array}{cccc}
-1 & 0 & 0 & 0 \\
0 & 1 / a^{2} & 0 & 0 \\
0 & 0 & 1 / a^{2} & 0 \\
0 & 0 & 0 & 1 / a^{2}
\end{array}\right)
\right]_{\text{The element in row }\mu \text{ column }\beta}
=
\left(\begin{array}{cccc}
1 & 0 & 0 & 0 \\
0 & 1 & 0 & 0 \\
0 & 0 & 1 & 0 \\
0 & 0 & 0 & 1 
\end{array}\right)_{\text{The element in row }\mu \text{ column }\beta} 
\equiv \delta_\mu^\beta
$$
</li>
</ul>
</p>

<p>
The metric tensor carries all the information about both the coordinates and the curvature of spacetime, and it is the dynamical variable that is "solved for" in GR using the Einstein equation (which we will get to). This also means that the Christoffel symbols are determined by the metric $^{3}$
$$
\Gamma_{\alpha \beta}^{\mu}=\frac{1}{2} g^{\mu \nu}\left(g_{\alpha \nu, \beta}+g_{\beta \nu, \alpha}-g_{\alpha \beta, \nu}\right)
$$
Another useful thing we can do with the metric tensor is to move indices up and down
$$
\begin{aligned}
V_{\mu} & \equiv g_{\mu \nu} V^{\nu} \\
T_{\lambda}^{\mu} & \equiv g^{\mu \nu} T_{\lambda \nu}
\end{aligned}
$$
and so on. Since $g$ is a tensor, the new tensors we get by moving indices up or down will also transform as we would expect based on the new positions of the indices.

Sometimes we wish to take a tensor with a given number of indices and make another tensor from it that has fewer indices. We also want to make sure to do this in a way such that the resulting object still transforms like a tensor.

One way to do this is to set an upper index equal to a lower index, and sum over all values.
E.g.
$$
S_{\mu} \equiv S_{\mu \lambda}^{\lambda}
$$
This is called <a href="https://en.wikipedia.org/wiki/Tensor_contraction" style="display: inline">contracting</a> two indices, and it works out because upper and lower indices transform with the inverse transformations to each other.

What if we want to contract two lower or two upper indices? We can't sum over these (remember that we are only allowed to sum one upper and one lower index!), however, we can use the metric (or inverse metric). E.g.
$$
T_{\lambda} \equiv g_{\mu \nu} T_{\lambda}^{\mu \nu}
$$
Note that we can not make a tensor with only one index less than the original tensor using contraction, we always need to contract two indices at a time.
</p>
<p>
<p>
<b>The Levi-Civita connection.</b> The expression for $\Gamma^\mu_{\alpha\beta}$ above follows from two assumptions that together define the <em>Levi-Civita connection</em>: (i) <em>metric compatibility</em>, $\nabla_\mu g_{\alpha\beta}=0$ — the metric is covariantly constant, so raising and lowering indices commutes with covariant differentiation; and (ii) <em>vanishing torsion</em>, $\Gamma^\mu_{\alpha\beta} - \Gamma^\mu_{\beta\alpha} = 0$ — the connection is symmetric in its lower indices. The first is a natural and universal convention. The second is a genuine physical assumption: many alternative gravity theories (e.g. teleparallel gravity, Einstein-Cartan theory) relax it and allow non-zero torsion. In standard GR both hold, giving the unique connection compatible with the metric.
</p>
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="parallel">Parallel transport and the Riemann curvature tensor</h2>
</header>
<hr/>

<p align="center" id="fig2">
<img src="images/gr_fig2.png"><br>
Figure 2: Parallel transport of a vector around a loop on a sphere. Even though the vector always stays parallel to itself, it has changed directions when it returns to its original position.
</p>

<p>
In flat spacetime <a href="https://en.wikipedia.org/wiki/Parallel_transport" style="display: inline">parallel transport</a>, that is, moving a vector from one point to another along a curve while keeping it constant, seems simple enough, we just move it without changing it. If we are using Cartesian coordinates we can just keep the components of the vector constant. Written in mathematics, moving a vector along a curve $x^{\mu}(\lambda)$ while keeping the components constant, is ensured by requiring that the derivative with respect to $\lambda$ vanishes,
$$
\frac{d}{d \lambda} V^{\mu}=\frac{d x^{\nu}}{d \lambda} \frac{\partial}{\partial x^{\nu}} V^{\mu}=0
$$
or just $V^{\mu}\left(x\left(\lambda_{1}\right)\right)=V^{\mu}\left(x\left(\lambda_{0}\right)\right),$ where $\lambda$ is a parameter monotonically increasing along the curve.

If we are in curved spacetime (or curved space), this is not so trivial. This can be seen, for example, by moving a vector around on the surface of a sphere while keeping it parallel to itself.

If you start at the north pole with a vector pointing towards the equator, and you move it along the surface to the equator, then along the equator some angle $\theta$ and then back up to the north pole in a straight line, all while keeping the direction of the vector parallel to itself, you will see that the vector has changed! It now points in a different direction (in fact, the direction differs by the angle $\theta,$ that you moved along the equator.). See <a href="#fig2" style="display: inline">Figure 2</a>.

In a sense this is bad. We cannot uniquely compare (add, subtract, take dot product etc) vectors defined at different points in spacetime. We could of course parallel transport one vector to the other, but the vector you end up with would depend on the path you took between the points, so the combination would be entirely arbitrary. On the other hand, we now have a method to detect curvature! If someone hands you a complicated metric, and you want to know if the spacetime corresponding to the metric is curved, or if it is secretly just flat spacetime and your friend was using some weird coordinates, you can just check this by moving a vector around in this spacetime using parallel transport, and see if the vector changes. If the vector changes, the space has curvature, and if the vector stays the same, it means that the space is (probably) flat $^{4}$.

To generalize the parallel transport equation above to a case where we don't use Cartesian coordinates we just replace the spacetime derivative $\partial / \partial x^{\nu}$ by the covariant derivative $\nabla_{\nu} .$ This way the equation becomes a valid tensor equation.
$$
\frac{d x^{\nu}}{d \lambda} \nabla_{\nu} V^{\mu}=0
$$
We argued that parallel transporting a vector around a curve and comparing to the original vector was a way for us to detect curvature. Let's apply this to a general infinitesimal curve, and see what we get. If we start with a vector $V^{\mu}$ and parallel transport it first along an infinitesimal vector $\delta A^{\alpha},$ then along an infinitesimal vector $\delta B^{\beta},$ then backwards along $\delta A^{\alpha}$ and finally backwards along $\delta B^{\beta},$ so we are back where we started (see <a href="#fig3" style="display: inline">Figure 3</a>)

The change in the vector $V^{\mu}$ from moving around this infinitesimal loop using parallel transport should then somehow contain information about the curvature of the spacetime. In addition we expect the change to be proportional to $\delta A^{\alpha}$ and $\delta B^{\beta},$ as well as $V^{\mu}$ itself. We then get:
$$
V_{\text {after }}^{\mu}-V_{\text {before }}^{\mu}=R_{\nu \alpha \beta}^{\mu} V^{\nu} \delta A^{\alpha} \delta B^{\beta}
$$
where $R_{\nu \alpha \beta}^{\mu}$ is called the <a href="https://en.wikipedia.org/wiki/Riemann_curvature_tensor" style="display: inline">Riemann curvature tensor</a>, or simply the Riemann tensor, and it tells us how spacetime is curved.

From the parallel transport equation we have all the information needed to calculate $R_{\nu \alpha \beta}^{\mu}$ explicitly. Computing the commutator of two covariant derivatives
$$
R_{\nu \alpha \beta}^{\mu} V^{\nu}=\left[\nabla_{\alpha}, \nabla_{\beta}\right] V^{\mu}
$$
</p>
<p>
${ }^{4}$ Of course there are sometimes paths you can take in spacetime where your vector would happen to end up with the same components (for example if you move the vector in Fig. 2 around an angle $\theta=2 \pi$ at the equator, before you move it back up to the north pole.)
</p>
<p>
Expanding the commutator explicitly (a straightforward but lengthy calculation) gives
$$
R_{\nu \alpha \beta}^{\mu}=\Gamma_{\nu \beta, \alpha}^{\mu}-\Gamma_{\nu \alpha, \beta}^{\mu}+\Gamma_{\alpha \lambda}^{\mu} \Gamma_{\beta \nu}^{\lambda}-\Gamma_{\beta \lambda}^{\mu} \Gamma_{\alpha \nu}^{\lambda}
$$
The Riemann tensor is then the ultimate test for flatness. If all the components of the Riemann tensor are zero, then the spacetime is flat.
</p>

<p align="center" id="fig3">
<img src="images/gr_fig3.png"><br>
Figure 3: Moving a vector, $V^\mu$, around loop along two infinitesimal vectors, $\delta A^\alpha$ and $\delta B^\alpha$, and seeing how it changes due to the curvature, allows us to define the Riemann curvature tensor.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="einsteineq">The Ricci tensor, the Ricci scalar and the Einstein equation</h2>
</header>
<hr/>

<p>
We can contract the first and third indices of the Riemann tensor in order to obtain the Ricci tensor
$$
R_{\mu \nu} \equiv R_{\mu \lambda \nu}^{\lambda}
$$
Contracting the two indices of the Ricci tensor gives us the Ricci scalar
$$
R \equiv g^{\mu \nu} R_{\mu \nu}
$$
Together these tensors make up the <a href="https://en.wikipedia.org/wiki/Einstein_tensor" style="display: inline">Einstein tensor</a>, $G_{\mu \nu}$, which is the left-hand side of the <b>Einstein field equation</b>
$$
G_{\mu \nu} \equiv R_{\mu \nu}-\frac{1}{2} g_{\mu \nu} R = 8 \pi G T_{\mu \nu}
$$
where $T_{\mu \nu}$ is the energy-momentum tensor. The Einstein equation relates spacetime curvature (left side) to the matter and energy content of the universe (right side) — any distribution of energy and momentum curves the spacetime around it, much as any charge distribution sources an electromagnetic field.

<b>The cosmological constant.</b> Einstein's equation is often written with an additional term
$$
G_{\mu\nu} + \Lambda g_{\mu\nu} = 8\pi G T_{\mu\nu}
$$
where $\Lambda$ is the <em>cosmological constant</em>. Geometrically $\Lambda g_{\mu\nu}$ is the only other divergence-free, covariantly conserved rank-2 tensor one can form from the metric alone (without higher derivatives), so its inclusion is entirely natural. Physically, the $\Lambda$ term acts as a perfect fluid with equation of state $w = -1$ (constant energy density, negative pressure), which drives the observed accelerated expansion of the Universe. In this course we will usually absorb $\Lambda$ into $T_{\mu\nu}$ by defining a vacuum energy contribution $\rho_\Lambda = \Lambda / (8\pi G)$, $P_\Lambda = -\rho_\Lambda$.

<b>Conservation and the Bianchi identity.</b> A key algebraic property of the Einstein tensor is that its covariant divergence vanishes identically,
$$
\nabla^\mu G_{\mu\nu} = 0,
$$
which is a consequence of the contracted <a href="https://en.wikipedia.org/wiki/Proofs_involving_the_Riemann_curvature_tensor#Second_Bianchi_identity" style="display: inline">Bianchi identity</a> for the Riemann tensor. This is not an extra assumption — it holds for any metric. The Einstein equation then immediately implies $\nabla^\mu T_{\mu\nu} = 0$, i.e. energy-momentum is automatically conserved. This is a major advantage over earlier proposals such as $R_{\mu\nu} = 8\pi G T_{\mu\nu}$, for which conservation would have to be imposed separately.

<b>Vacuum solutions and gravitational waves.</b> Note that $G_{\mu \nu}=0$ does not imply that spacetime is flat — it means only that there is no local energy-momentum source. Curvature can extend outside a matter distribution (just as the electromagnetic field does not vanish outside a charge distribution), and spacetime is flat only when all components of the Riemann tensor vanish, $R^{\mu}_{\,\nu \alpha \beta}=0$. The sourceless Einstein equation $G_{\mu\nu}=0$ also admits radiative (wave-like) solutions — gravitational waves — directly analogous to the electromagnetic waves of $\partial_\mu F^{\mu\nu}=0$.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="geodesic">Minimal coupling and the Geodesic equation</h2>
</header>
<hr/>

<p>
We have described the equations governing the curvature of spacetime via the Einstein equation, but what about the motion of matter in that curved spacetime?

A simple but powerful rule — the <b>minimal coupling principle</b> — tells us how to take any law of special relativity and promote it to a law of general relativity: replace $\eta_{\mu\nu} \to g_{\mu\nu}$ and $\partial_\mu \to \nabla_\mu$ everywhere. For example, energy-momentum conservation $\partial_\mu T^{\mu\nu}=0$ in SR becomes $\nabla_\mu T^{\mu\nu}=0$ in GR, which (as we noted above) is automatically guaranteed by the Bianchi identity whenever the Einstein equation holds.

Applying the same recipe to Newton's second law in the absence of forces, $d^2x^\mu/d\lambda^2 = 0$, yields the <b>geodesic equation</b>
$$
\frac{d^{2} x^{\mu}}{d \lambda^{2}}+\Gamma_{\alpha \beta}^{\mu} \frac{d x^{\alpha}}{d \lambda} \frac{d x^{\beta}}{d \lambda}=0
$$
This is the equation of motion for a freely falling particle in curved spacetime and will appear throughout this course. Geometrically it says that the 4-velocity $dx^\mu/d\lambda$ is parallel-transported along the trajectory — the curve is "as straight as possible" in the curved geometry, and is called a <em>geodesic</em>.

A deeper and more physical derivation comes from the equivalence principle. A fundamental principle in General Relativity is the <a href="https://en.wikipedia.org/wiki/Equivalence_principle" style="display: inline">Equivalence principle</a>: the local effects of motion in a curved spacetime (gravitation) are indistinguishable from those of an accelerated observer in flat spacetime, without exception.

Gravity is a manifestation of spacetime curvature. If we focus our attention on a small enough region of spacetime, that region of can be considered to have no curvature and hence no gravity. Although we cannot transform away the gravitational field globally, we can get closer and closer to an ideal inertial reference frame if we make the laboratory become smaller and smaller in spacetime volume. In such a freely falling frame occupying a small region of spacetime, the laws of physics are the laws of special relativity. Hence all special relativity equations can be expected to work in this small segment of spacetime.

We can always choose a frame (coordinates) for which gravity vanishes locally. This is called a freely falling reference frame. In such a frame the equation of motion is simply what we would expect from special relativity 
$$\frac{d^2X^\mu}{d\lambda^2} = 0$$
i.e. there is no force. What happens in other coordinate systems? In the freely falling reference frame we have $g_{\mu\nu} = \eta_{\mu\nu}$ and changing to a coordinate system $x^\mu =  x^\mu(X^\alpha)$ then since the line-element is invariant we have
$$g_{\mu\nu}dx^\mu dx^\nu = \eta_{\mu\nu}dX^\mu dX^\nu\implies g_{\mu\nu} = \eta_{\rho\delta} \frac{dX^\rho}{dx^\mu} \frac{dX^\delta}{dx^\nu}$$
which can be seen by using that $dX^\delta = \frac{dX^\delta}{dx^\beta}dx^\beta$.

Performing the transformation to the new reference frame using
$$\frac{dX^\mu}{d\lambda} = \frac{dX^\mu}{dx^\nu} \frac{dx^\nu}{d\lambda}$$
$$\frac{d^2X^\mu}{d\lambda^2} = \frac{d^2X^\mu}{dx^\alpha dx^\nu} \frac{dx^\alpha}{d\lambda} \frac{dx^\nu}{d\lambda} + \frac{dX^\mu}{dx^\nu} \frac{d^2x^\nu}{d\lambda^2}$$
$$\implies 0 = \frac{dx^\rho}{dX^\mu}\frac{d^2X^\mu}{d\lambda^2} = \frac{d^2x^\rho}{d\lambda^2} + \frac{dx^\rho}{dX^\mu}\frac{d^2X^\mu}{dx^\alpha dx^\nu} \frac{dx^\alpha}{d\lambda} \frac{dx^\nu}{d\lambda}$$
we find
$$\frac{d^2x^\mu}{d\lambda^2} = -\Gamma^\mu_{\alpha\beta} \frac{dx^\alpha}{d\lambda}\frac{dx^\beta}{d\lambda}$$
where
$$\Gamma^\mu_{\nu\delta} = \frac{\partial x^\mu}{\partial X^\rho}\frac{\partial^2 X^\rho}{\partial x^\nu \partial x^\delta}$$
This has a form analogous to Newton's second law where the right hand side plays the role of the usual gravitational force (per unit mass)! The gravitational force is a <a href="https://en.wikipedia.org/wiki/Fictitious_force" style="display: inline">fictitious force</a>. This equation is called the geodesic equation and the Christoffel symbols are more conveniently expressed in terms of the metric as 
$$\Gamma^\sigma_{\mu\nu} = \frac{1}{2}g^{\delta\sigma}(g_{\mu\delta,\nu} + g_{\delta\nu,\mu} - g_{\mu\nu,\delta})$$
Another way to derive this equation is using the <a href="https://en.wikipedia.org/wiki/Geodesics_in_general_relativity#Deriving_the_geodesic_equation_via_an_action" style="display: inline">principle of least action</a> (see the link for a derivation).
</p>



<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="limit">Newtonian limit of General Relativity</h2>
</header>
<hr/>

<p>
Now that we have introduced General Relativity let's see how Newtonian gravity arises as an approximation of it (the <a href="https://en.wikipedia.org/wiki/Newtonian_limit" style="display: inline">Newtonian limit</a>). Let's start from the case where we have no gravity, there is no sources and the metric can be taken to be the <a href="https://en.wikipedia.org/wiki/Minkowski_space" style="display: inline">Minkowski metric</a>. What happens if we introduce some matter into the system? This can be studied by starting from the flat space for which the metric takes the form of the Minkowski metric
$$ds^2 = -dt^2 + (dx^2 + dy^2 + dz^2)$$
and adding in some energy sources in the energy momentum tensor by putting $T^\mu_\nu = {\rm diag}(-\rho,0,0,0)$. The presence of the sources will mean the metric is no longer completely flat, but it should be close to flat. We therefore expect the metric to take the form 
$$ds^2 = -dt^2(1+2\Phi) + (1-2\Phi)(dx^2 + dy^2 + dz^2)$$
where $\Phi$ is some small perturbation (using this symbol as we will later see that this term will correspond to the usual gravitational potential in Newtonian theory). We use the known result as an ansatz — motivated by the Newtonian limit we expect the metric to deviate from flat spacetime by a single scalar potential. For a fully general treatment one starts from an arbitrary symmetric perturbation; we will do exactly that when studying metric perturbations in cosmology later in this course.

Plugging this metric into the Einstein equation and discarding all second order terms (i.e. we assume $\Phi \ll 1$ so that any term that contains two or more products of $\Phi$ like $\Phi^2$ are ignored) we end up with
$$R_{00} - \frac{1}{2}Rg_{00} = 2\nabla^2 \Phi $$
which together with $8\pi G T_{00} = 8\pi G \rho$ in the Einstein equation gives us
$$\nabla^2 \Phi = 4\pi G \rho$$
and we see that $\Phi$ is determined by the Poisson equation we encountered when talking about the differential formulation of Newtonian gravity. Now let us look at the geodesic equation. Assuming we have small velocities so that $v/c \ll 1$ then can ignore the $\frac{dx^i}{d\tau}$ terms as they are much smaller than $\frac{dx^0}{d\tau} \simeq 1$ and the only term that sizeably contributes is $\Gamma^i_{00} \frac{dx^0}{d\tau}\frac{dx^0}{d\tau} = \Gamma^i_{00}$ so the geodesic equation becomes
$$\frac{d^2x^i}{d\tau^2}  = - \Gamma^i_{00} = -\nabla^i \Phi$$
which is exactly Newton's second law where $-\nabla\Phi$ plays the role of the gravitational acceleration. These two equations is therefore exactly the same as in the differential formulation of Newtonian gravity and shows that General Relativity does indeed reduce to Newtonian gravity as long as the sources we add are not too massive (we assumed $\Phi \ll 1$; this breaks down for black holes for example where we would have $\Phi \to -1/2$ at the event horizon), the velocities involved are non-relativistic (we assumed $v/c \ll 1$) and the matter involved is that of 'normal' matter (we assumed the EM tensor only has a sizable density term).

This derivation also answers another question: why the prefactor $8\pi G$ to $T_{\mu\nu}$ in the Einstein equations and not something else? Because this is the factor needed to get the correct Newtonian limit.

The terms we have ignored are indeed small in the solar-system (velocities are much less than the speed of light and the gravitational potential of the sun is $\sim 10^{-6}$, the Earth $\sim 10^{-10}$ and so on), but that does not mean these terms are not important. They do imply some very interesting observable effects in the solar-system like the <a href="https://en.wikipedia.org/wiki/Tests_of_general_relativity#Perihelion_precession_of_Mercury" style="display: inline">perihelion precession of Mercury</a> for example which has provided <a href="https://en.wikipedia.org/wiki/Tests_of_general_relativity" style="display: inline">strong experimental evidence</a> for general relativity. Apart from these thing the Newtonian description is still very accurate. Where it is not good is when we deal with very massive objects like black holes and neutron stars and also for describing how the Universe as a whole evolves. Here the full power of General Relativity is needed to make progress.

This connection, that the perturbations in the metric is closely related to the usual Newtonian potential (which is true in the frames we will work in this course) will be useful later in the course when we look at perturbations to the cosmological FLRW metric and will allow us to use our Newtonian intuition to understand how the metric perturbations will evolve in our Universe.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="summary">Summary</h2>
</header>
<hr/>

<p>
We are now done with a short introduction to GR. Let us summarize the most important points:
<ul>
<li>
Tensors are great, because they change in specific and predictable ways under coordinate transformations, assuring that tensor equations look the same in any coordinate system. This is crucial for physics, because we don't want the physical laws to depend on what coordinate system we are using.
</li>
<li>
In order to take derivatives of tensors (and for the result to transform as a tensor) we need to use the covariant derivative $\nabla_{\mu}$ instead of the regular spacetime derivative $\partial_{\mu}$. The covariant derivative of a tensor introduces a term with a connection coefficient (or Christoffel symbol) $\Gamma_{\alpha \beta}^{\mu}$ for each index of the tensor e.g.
$$
\nabla_{\mu} T_{\gamma}^{\alpha \beta}=T_{\gamma ; \mu}^{\alpha \beta}=T^{\alpha \beta}_{\gamma, \mu}+\Gamma_{\mu \lambda}^{\alpha} T_{\gamma}^{\lambda \beta}+\Gamma_{\mu \lambda}^{\beta} T_{\gamma}^{\alpha \lambda}-\Gamma_{\mu \gamma}^{\lambda} T_{\lambda}^{\alpha \beta}
$$
</li>
<li>
The metric tensor $g_{\mu \nu}$ tells you how to measure distances in a given spacetime $\left(d s^{2}=\right.$ $\left.g_{\mu \nu}(x) d x^{\mu} d x^{\nu}\right) .$ The metric tensor, and it's inverse $g^{\mu \nu},$ can also be used to move indices of tensors up or down, and contract indices together e.g.
$$
\begin{aligned}
V_{\mu} &amp; \equiv g_{\mu \nu} V^{\nu} \\
T_{\lambda}^{\mu} &amp; \equiv g^{\mu \nu} T_{\lambda \nu} \\
S_{\lambda} &amp; \equiv g_{\mu \nu} S_{\lambda}^{\mu \nu}
\end{aligned}
$$
</li>
<li>
The connection coefficients (this is not a tensor!) can be calculated from the first derivatives of the metric
$$
\Gamma_{\alpha \beta}^{\mu}=\frac{1}{2} g^{\mu \nu}\left(g_{\alpha \nu, \beta}+g_{\beta \nu, \alpha}-g_{\alpha \beta, \nu}\right)
$$
</li>
<li>
The Riemann curvature tensor is the ultimate measure of the curvature of a spacetime
$$
R_{\nu \alpha \beta}^{\mu}=\Gamma_{\nu \beta, \alpha}^{\mu}-\Gamma_{\nu \alpha, \beta}^{\mu}+\Gamma_{\alpha \lambda}^{\mu} \Gamma_{\beta \nu}^{\lambda}-\Gamma_{\beta \lambda}^{\mu} \Gamma_{\alpha \nu}^{\lambda}
$$
Spacetime is flat if and only if all the components of the Riemann curvature tensor are zero.
</li>
<li>
From the Riemann curvature tensor we can get the Ricci tensor and Ricci scalar
$$
\begin{aligned}
R_{\mu \nu} &amp; \equiv R_{\mu \lambda \nu}^{\lambda} \\
R &amp; \equiv g^{\mu \nu} R_{\mu \nu}
\end{aligned}
$$
Together these tensors make up the Einstein tensor, $G_{\mu \nu},$ which is the left hand side of the Einstein equation
$$
G_{\mu \nu} \equiv R_{\mu \nu}-\frac{1}{2} g_{\mu \nu} R = 8 \pi G T_{\mu \nu}
$$
$T_{\mu \nu}$ is the energy momentum tensor arising from all the content (i.e. matter and energy) of the spacetime. The Einstein equation is the equation of motion for the metric $g_{\mu \nu},$ and describes how matter and energy affects the curvature of spacetime.
</li>
<li>
Particles in spacetime move (in the absence of forces) along "locally straight" curves, called geodesics, governed by the geodesic equation
$$
\frac{d^{2} x^{\mu}}{d \lambda^{2}}+\Gamma_{\alpha \beta}^{\mu} \frac{d x^{\alpha}}{d \lambda} \frac{d x^{\beta}}{d \lambda}=0
$$
</li>
</ul>
</p>

<p align="center" id="fig4">
<img src="images/gr_fig4.png"><br>
Figure 4: Comparison of different types of transformations, 3D-rotations, <a href="https://en.wikipedia.org/wiki/Lorentz_transformation" style="display: inline">Lorentz transformations</a>, and general coordinate transformations, and how vector transformations and invariant dot products are defined in each case.
</p>
