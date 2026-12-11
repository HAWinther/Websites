<!-- ===== Start page for the numerical project ===== -->
<style>
.ap-wrap{margin:8px 0 10px;}
.body-text-markup p.ap-kicker{font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:#2563eb;font-weight:600;margin:0 0 6px;}
.ap-wrap h1.ap-title{font-size:clamp(28px,3vw,38px);font-weight:700;line-height:1.15;margin:0 0 14px;color:#0f172a;letter-spacing:-.01em;}
.ap-wrap h2.ap-h2{font-size:24px;font-weight:700;margin:42px 0 8px;color:#0f172a;}
.body-text-markup p.ap-lead{font-size:18px;line-height:1.65;color:#334155;}
.ap-note{background:#f1f5f9;border-left:4px solid #2563eb;border-radius:6px;padding:14px 18px;margin:18px 0;font-size:15.5px;color:#334155;}
.body-text-markup .ap-note p{margin:0;font-size:15.5px;}
/* the four steps of each milestone */
.ap-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin:18px 0 6px;counter-reset:ap;}
.ap-step{background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:16px 16px 14px;position:relative;}
.ap-step:before{counter-increment:ap;content:counter(ap);position:absolute;top:-12px;left:14px;width:26px;height:26px;border-radius:50%;background:#0f172a;color:#fff;font-weight:700;font-size:13px;display:flex;align-items:center;justify-content:center;}
.ap-step h4{margin:6px 0 4px;font-size:16px;font-weight:700;color:#0f172a;}
.body-text-markup .ap-step p{margin:0;font-size:14.5px;line-height:1.55;color:#475569;}
/* milestone map */
.ap-map{width:100%;border-collapse:separate;border-spacing:0;margin:16px 0 8px;font-size:15px;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;}
.ap-map th{background:#0f172a;color:#e2e8f0;font-weight:600;font-size:13px;letter-spacing:.04em;text-transform:uppercase;padding:10px 14px;text-align:left;}
.ap-map td{padding:12px 14px;border-top:1px solid #e2e8f0;vertical-align:top;line-height:1.5;}
.ap-map tr:nth-child(even) td{background:#f8fafc;}
.ap-map td:first-child{font-weight:700;color:#0f172a;white-space:nowrap;}
.ap-map td a{display:inline !important;}
.ap-map .ap-opt{font-weight:400;color:#64748b;font-size:13px;}
/* tools contents */
.ap-chips{display:flex;flex-wrap:wrap;gap:8px;margin:14px 0 4px;}
.body-text-markup .ap-chips a{display:inline-block;padding:6px 14px;border:1px solid #cbd5e1;border-radius:999px;font-size:14px;font-weight:500;color:#0f172a;text-decoration:none;background:#fff;}
.body-text-markup .ap-chips a:hover{background:#f1f5f9;border-color:#94a3b8;}
.ap-cta{display:flex;flex-wrap:wrap;gap:10px;margin:18px 0 4px;}
.body-text-markup .ap-cta a{display:inline-block;padding:9px 20px;border-radius:999px;font-weight:600;font-size:15px;text-decoration:none;}
.body-text-markup .ap-cta .primary{background:#0f172a;color:#fff;}
.body-text-markup .ap-cta .primary:hover{background:#1e293b;}
.body-text-markup .ap-cta .ghost{border:1px solid #cbd5e1;color:#0f172a;}
.body-text-markup .ap-cta .ghost:hover{background:#f1f5f9;}
pre.ap-cmd{background:#0f172a;color:#e2e8f0;border:none;border-radius:8px;padding:14px 18px;font-family:'JetBrains Mono',monospace;font-size:14px;line-height:1.6;max-width:640px;}
@media (max-width:860px){.ap-steps{grid-template-columns:1fr 1fr;row-gap:22px;}.ap-map td:first-child{white-space:normal;}}
@media (max-width:520px){.ap-steps{grid-template-columns:1fr;}.ap-map{font-size:14px;}.ap-map th:nth-child(4),.ap-map td:nth-child(4){display:none;}.ap-map td,.ap-map th{padding:10px 8px;}.ap-map .ap-opt{display:block;}.body-text-markup pre.ap-cmd{font-size:12px;overflow-x:auto;}}
</style>

<div class="ap-wrap">

<p class="ap-kicker">The numerical project</p>
<h1 class="ap-title">Welcome! Let's build a Universe</h1>

<p class="ap-lead">Over the semester you will write your own Einstein&ndash;Boltzmann solver: a code that starts from a handful of cosmological parameters and ends with the CMB and matter power spectra, the same thing codes like CAMB and CLASS do. You won't do it in one go. The project is split into four milestones that each build on the previous one, and at every step you get the theory, a detailed description of what to code, reference plots to compare with and a template that already takes care of the boring parts.</p>

<p>Don't worry if you have never written a code this big, or never fitted a model to data. Most students haven't when they start. Take it one milestone at a time, test as you go, and ask on <a href="https://join.slack.com/t/ast5220/shared_invite/zt-4kbkwrf10-JZU0dPgB6CBFzVWxHOebHQ">Slack</a> whenever you get stuck. That is what it's there for.</p>

<h2 class="ap-h2">How each milestone works</h2>
<p>Every milestone follows the same four steps:</p>
<div class="ap-steps">
  <div class="ap-step"><h4>Learn the physics</h4><p>Read the theory page for the milestone (under <b>Theory</b> in the menu) and follow the lectures.</p></div>
  <div class="ap-step"><h4>Read the milestone</h4><p>The milestone page (under <b>Milestones</b>) says exactly what to compute, which plots to make and which data to fit.</p></div>
  <div class="ap-step"><h4>Code and test</h4><p>Fill in the TODOs in the template, then compare with the reference plots and the <a href="calc.php">online calculator</a>.</p></div>
  <div class="ap-step"><h4>Write it up</h4><p>Add a section to your report: theory, implementation, results and what they mean. See <a href="report.php">writing the report</a>.</p></div>
</div>

<h2 class="ap-h2">Where to find everything</h2>
<p>Here is how the theory pages, the milestone descriptions and the code fit together:</p>
<table class="ap-map">
  <tr><th>#</th><th>Theory</th><th>What to do</th><th>In the code</th></tr>
  <tr><td>I</td><td><a href="theory_GR.php">General relativity</a>, <a href="theory_background.php">Background cosmology</a></td><td><a href="milestone1.php">Background cosmology</a>: expansion history, times and distances. Fit to supernovae and BAO.</td><td>BackgroundCosmology</td></tr>
  <tr><td>II</td><td><a href="theory_thermodynamics.php">Recombination history</a></td><td><a href="milestone2.php">Recombination history</a>: free electron fraction, optical depth and the visibility function.</td><td>RecombinationHistory</td></tr>
  <tr><td>III</td><td><a href="theory_perturbations.php">Perturbations</a></td><td><a href="milestone3.php">Evolution of structure</a>: solve for the perturbations in matter, radiation and the metric.</td><td>Perturbations</td></tr>
  <tr><td>IV</td><td><a href="theory_observables.php">Observables</a></td><td><a href="milestone4.php">CMB &amp; matter power spectra</a>: line-of-sight integration, $C_\ell$ and $P(k)$. Fit to Planck.</td><td>PowerSpectrum</td></tr>
  <tr><td>V <span class="ap-opt">optional</span></td><td><a href="theory_nonlinear.php">Non-linear structure</a></td><td><a href="milestone5.php">Non-linear structure</a>: N-body simulations and the halo mass function.</td><td>NBody, HaloMassFunction</td></tr>
</table>
<p>General background that is useful in all milestones is collected in <a href="theory_overview.php">the course overview</a>, <a href="theory_math.php">mathematical tools</a>, <a href="theory_units.php">units &amp; conventions</a> and <a href="theory_numerical.php">numerical methods</a>. All the theory is also available as <a href="pdfs/ast5220_lecture_notes.pdf">one PDF book</a>, and there are <a href="problems.php">problem sets</a> to practise on.</p>

<h2 class="ap-h2">Getting started</h2>
<p>Download the template from <a href="https://github.com/HAWinther/AST5220-Cosmology">GitHub</a>. You need a C++ compiler and the <a href="#GSL">GSL library</a>. Then compile and run the first milestone:</p>
<pre class="ap-cmd">git clone https://github.com/HAWinther/AST5220-Cosmology.git
cd AST5220-Cosmology
make
./cmb 1          # Milestone I  (./cmb 1 500 1 for a quick test run)</pre>
<p>Before you have implemented anything it stops with "Error: Spline eta has not been created". That's expected: making that spline is your first task.</p>

<div class="ap-note"><p><b>Which language?</b> The template is in C++ and that is what we recommend: you will get much more help, and it is very useful to know a compiled, strongly typed language. Templates in Fortran and Python are in the repository too. If you choose Python, be aware that Milestones III and IV will be slow unless you know how to speed up the heavy parts (for example with Cython or Numba).</p></div>

<p>This project was first designed by Hans Kristian Eriksen (who, due to his old age, of course wrote the templates in Fortran). The rest of this page is an introduction to the numerical tools in the template: read it before you start coding and come back to it when you need it.</p>

<div class="ap-cta">
  <a class="primary" href="milestone1.php">Go to Milestone I &rarr;</a>
  <a class="ghost" href="https://github.com/HAWinther/AST5220-Cosmology">Code template on GitHub</a>
</div>

<h2 class="ap-h2" id="Tools">Introduction to the numerical tools</h2>
<div class="ap-chips">
  <a href="#C++">What you need to know about C++</a>
  <a href="#Structure">Structure of the template</a>
  <a href="#Arrays">Arrays</a>
  <a href="#Splines">Splines</a>
  <a href="#ODE">Solving ODEs</a>
  <a href="#Utils">Utils</a>
  <a href="#Fitting">Fitting to data and MCMC</a>
  <a href="#Coding">Good coding practices</a>
  <a href="#GSL">Installing GSL</a>
</div>

</div>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="C++">What you need to know about C++</h2>
</header>
<hr/>

<p>C++ is a very rich and powerful language. However you do not need to be an expert to take this course. We will not use many fancy features. Just knowing the basics like for-loops, if-statements and how a simple class works is enough to get started. If you know basic C then there are just a few new features you will need to learn (plus a few things that are normal in C, but not in C++ - like the way memory should be handled). If you come from Python then many things look similar, just with a slightly different syntax, but many things are fundamentally different (you will need to get used to being a bit more precise about what types variables have, how you pass them around, differences between references, pointers and values) so I suggest reading a <a href="https://www.w3schools.com/cpp/cpp_intro.asp" style="display: inline">simple introduction to C++</a> first. You will need a C++11 compatible compiler to compile the template and below we list some of the basic features that you need to know about.</p>
<p><b>Types:</b> C++ is a strongly typed language so you always need to specify which type your variables have. This is very different from languages like Python or Javascript where the types are implicit.
<div style="text-align: center">
  <div style="width:600px;display: inline-block;text-align: left">
    <pre class="prettyprint">double x = 1.0; // Make a double precision floating point number
int n = 1; // Declare an integer
std::vector&lt;double&gt; x(10); // Make an array with 10 elements of doubles</pre>
  </div>
</div>
</p>
<p>
It's very important to note that 1 is not the same as 1.0. The former is an integer and the latter is a floating point number. C++ allows for implicit conversions whenever you use integers in floating points expressions, but there are some issues related to this. Consider the following code, what is x here?
<div style="text-align: center">
  <div style="width:600px;display: inline-block;text-align: left">
    <pre class="prettyprint">double x = 1/3 * 3.0;</pre>
</div>
</p>
<p>
This evaluates to $x=0.0$ not $x=1.0$. The reason is that when parsing this it first enters an integer 1 then divide and then an integer 3. It therefore does integer division which gives 0 which multiplied by $3.0$ gives $0.0$. Always add the dot-zero, i.e. write $1.0/3.0$ and not $1/3$, if you are dealing with integers in floating point expressions to avoid getting integer division. If you have integer variables that you use in a floating point expression then cast them to double, i.e. double(variable).
</p>

<p><b>auto:</b> We will use the 'type' [auto] many places. This is just a simplified way of not having to write the full type of the things we are working with and let the compiler deduce the type for us (kind of like Python). For example [auto x_array = Utils::linspace(...)] means the compiler deduces the type of x_array from the signature of linspace which will be Vector of doubles. Likewise auto x = 1.0 the compiler deduces that since 1.0 is a double precision number the type of x will be double. This is just to avoid writing long names of types so if this confuses you, stick with using explicit types. For more info see <a href="https://stackoverflow.com/questions/7576953/c-auto-keyword-why-is-it-magic" style="display: inline">this</a>.
<div style="text-align: center">
  <div style="width:600px;display: inline-block;text-align: left">
    <pre class="prettyprint">
std::vector&lt;double&gt; give_me_a_vector(int n) {
  return std::vector&lt;double&gt;(n);
}

// The type of x will be deduced by the compiler to be std::vector&lt;double&gt;
auto x = give_me_a_vector(10); 

// ...but we could just as well have written it as
std::vector&lt;double&gt; x = give_me_a_vector(10);</pre>
  </div>
</div>
</p>

<p><b>Aliases:</b> We will use a few aliases throughout the code. Instead of having to type std::vector&lt;double&gt; x; whenever you need to make a vector we simply define an alias Vector = std::vector&lt;double&gt; and write Vector x; Similarly we will use the alias Vector2D = std::vector&lt;Vector&gt;. For more info see <a href="https://stackoverflow.com/questions/20790932/what-is-the-logic-behind-the-using-keyword-in-c" style="display: inline">this</a> or <a href="https://docs.microsoft.com/en-us/cpp/cpp/aliases-and-typedefs-cpp?view=vs-2019" style="display: inline">this</a>.
<div style="text-align: center">
  <div style="width:600px;display: inline-block;text-align: left">
    <pre class="prettyprint">
using Vector = std::vector&lt;double&gt;;

// This is now the same as writing std::vector&lt;double&gt; x(3);
Vector x(3);</pre>
  </div>
</div>

</p>
<p><b>Lambda functions:</b> We will use lambda functions a few places - anonymous functions you can define wherever you want and easily pass around and execute. If you come from Python then you might be familiar with this and it works in a similar way. For example for the ODE solver we supply the right hand side of the ODE system as a lambda function (or strictly speaking an ODEFunction = std::function&lt;int(double,const double*, double*)&gt;, but for our purposes it's the same). For more see <a href="https://docs.microsoft.com/en-us/cpp/cpp/lambda-expressions-in-cpp?view=vs-2019" style="display: inline">this</a>, <a href="https://en.cppreference.com/w/cpp/language/lambda" style="display: inline">this</a> or <a href="https://stackoverflow.com/questions/7627098/what-is-a-lambda-expression-in-c11" style="display: inline">this</a>.
<div style="text-align: center">
  <div style="width:600px;display: inline-block;text-align: left">
    <pre class="prettyprint">
int n = 10;

// Make a lambda function which needs n. Capture this value by reference [&amp;]
// (We can also capture it by value [=]  so if n changes the function will not change)
auto scale_by_n = [&amp;](double x){ return n * x; };

// This now gives us 5*n
int m = scale_by_n(5);</pre>
  </div>
</div>
</p>

<p>Focus on writing simple readable code, study the examples below for how to use the tools (see also Examples.cpp), look through the templates and come and ask me if there is something you don't understand how works and you will be fine.</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="Structure">Structure of the C++ template code</h2>
</header>
<hr/>

<p>The code runs from the file <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Main.cpp" style="display: inline">Main.cpp</a>, which has one function per milestone: run the code as <b>./cmb 1</b> for Milestone I, <b>./cmb 2</b> for Milestone II and so on (two optional extra arguments set the number of MCMC steps and chains, e.g. <b>./cmb 1 500 1</b> for a quick test). Each of these functions creates the objects we are to implement, calls their solve routines, writes the results to file and then does the fits to data asked for in that milestone. The fits are already set up for you and work as soon as the functions they need in your classes are implemented. The places where you have to add something yourself are marked TODO. There are four milestones corresponding to four classes we need to make:</p>

<p><b>BackgroundCosmology:</b> <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/BackgroundCosmology.h" style="display: inline">This class</a> deals with anything related to the background. It keeps the (background) cosmology parameters, has functions to get the Hubble function, density parameters as function of time and the conformal time. The only real work here is to solve the ODE for the conformal time and spline this up.

<p><b>RecombinationHistory:</b> <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/RecombinationHistory.h" style="display: inline">This class</a> contains everything related to the recombination (and reionization) history of the Universe. It solves for the free electron fraction $X_e$ by solving the Saha and Peebles equation and then integrates up the optical depth $\tau$ and provides these quantities (plus the visibility function) as function of time.</p>

<p><b>Perturbations:</b> <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Perturbations.h" style="display: inline">This class</a> integrates the perturbations in the metric and in each of the energy components from early times till today. This means solving a system of $10-20$ coupled differential equations and use the result to compute source functions that are the input for the line-of-sight integration.</p>

<p><b>PowerSpectrum:</b> <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/PowerSpectrum.h" style="display: inline">This class</a> does the line-of-sight integration of the source-function(s) to compute $\theta_\ell(k)$ (and similar for polarization) which then again is integrated to give the CMB power-spectrum. We also compute the matter power-spectrum here.</p>

<p>For the fits there is <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Likelihood.h" style="display: inline">Likelihood.h</a> with the likelihoods for all the datasets we use and an MCMC sampler, the data files in the data folder, and a Python script analyse_chains.py to analyse the results (see <a href="#Fitting" style="display: inline">below</a>).</p>

<p>In addition to this we have some useful libraries that will come in handy namely <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Spline.h" style="display: inline">Spline</a>, <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/ODESolver.h" style="display: inline">ODESolver</a> and <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Utils.h" style="display: inline">Utils</a>. More information about these can be found below. If you want to read more about what you are to implement read <a href="https://arxiv.org/pdf/astro-ph/0606683.pdf" style="display: inline">this paper</a> (and then read it again). It goes through all the different parts we are going to do and will be our main reference for the numerical part of the course.</p> 

<hr/>
<header class="entry-header text-center">
<h2 class="entry-title" id="Arrays">Arrays</h2>
</header>
<hr/>

<p>You will need a lot of arrays (and arrays of arrays) to store the data. Make sure you know how to work with these: how to make them, how to do operations on them. One thing you should never do is to allocate and handle the memory yourself, that is stupid and will lead to memory leaks. Use a standard container like std::vector (or std::array if you want things allocated on the stack).</p>

<p>Often you will have to make an array with a sequence of points between a start and an end point. For this you have to choose a spacing and what type of spacing you want depends on the problem at hand. Two very common choices that cover most use-cases are linear and logarithmically spaced arrays. In the Utils namespace we provide a function that works just as in Python called linspace.</p>

<p>To make a two-dimensional array (a matrix) you can write Vector2D two_dim_array(nx, Vector(ny,0.0)); This can then be accessed as two_dim_array[ix][iy] for $0\leq ix \leq nx$ and $0\leq iy \leq ny$. Another common way of having a 2D array is to make a 1D vector of size nx*ny and associate the $(ix\cdot ny + iy)$ element of this array with the matrix element $(ix,iy)$. This latter thing require book-keeping (that is easy to get wrong) so stick with Vector2D.</p>

<div style="text-align: center">
<div style="width:600px;display: inline-block;text-align: left">
  Example - how to make arrays:
  <pre class="prettyprint">
#include &lt;vector&gt;
#include "Utils.h"

// In the code we have defined these two aliases 
// to avoid having to write the long names
using Vector   = std::vector&lt;double&gt;; 
using Vector2D = std::vector&lt;Vector&gt;; 

int main(){

  // Make a vector that is 100 elements long and init it to 0.0
  Vector test_1D_array(100, 0.0);

  // Make a 2D vector (matrix) that has 10 x 20 elements and init it to 0.0
  Vector2D test_2D_array(10, Vector(20, 0.0));

  // Make a linearly spaced array (here 1,2,3,...,100)
  double x_start = 1.0, x_end = 100.0; int nx = 100;
  auto x_array_lin = Utils::linspace(x_start, x_end, nx);

  // Make a log spaced array (here 1.0,10,100.0)
  double y_start = 1.0, y_end = 100.0; int ny = 3;
  auto y_array_log = exp(Utils::linspace(log(y_start), log(y_end), ny));

}</pre>
</div>
</div>

<p><b>Bounds checks:</b> Always have bounds-checks on! The most common mistake with arrays is to try to access them out of bounds (for example if you have an array x that is 5 element long and you try to write or read from x[5] or x[752] then anything can happen). In the <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/Makefile" style="display: inline">Makefile</a> I have added the define <b>_GLIBCXX_DEBUG</b>. This turns on bounds-checking on std::vector, so keep it on while you develop and test your code. It does make the code a few times slower, which starts to matter for the MCMC fits and for the last two milestones: when you are sure things work, comment it out (and recompile everything with make clean; make) for the long runs.</p>

<hr/>
<header class="entry-header text-center">
<h2 class="entry-title" id="Splines">Splines</h2>
</header>
<hr/>

<p>Taking a set of discrete points $(x,y)$ and making that into a function that allows us to evaluate it at any point inbetween is something we will need frequently. Such an interpolation is called a spline. There are many different types of splines and the best choice depends on how the function you want to interpolate behaves and the accuracy you need. The simplest choice is just using the nearest $x$-point to the ones you want and the next simplest is a linear interpolation between neighboring points. We will here mainly use a so-called cubic spline (see e.g. Section 3.3. of <a href="http://perso.fundp.ac.be/~amayer/Cours/ApprocheNumerique/chap3.pdf" style="display: inline">Numerical Recipies</a> for the algorithm). This is exact if the function we interpolate is a polynomial of degree $3$ or less and is accurate enough for most purposes. In C++ we can use the GSL library (or if you want you can write it from scratch using algorithms outlined in Numerical Recipies). We provide a simple wrapper so that you don't have to deal with memory management of the spline data for 1D and 2D splines.</p>

<p>Below we show an example for how to make a 1D and 2D spline.</p>

<div style="text-align: center">
<div style="width:600px;display: inline-block;text-align: left">
  Example - how to make 1D and 2D splines:
  <pre class="prettyprint">
#include &lt;cmath&gt;
#include "Spline.h"
#include "Utils.h"

void make_1D_spline(){

  // Make a x-array
  double x_start = 0.0, x_end = 2.0; int nx = 10;
  auto x_array = linspace(x_start, x_end, nx);

  // Fill in the y = f(x) array
  auto y_array = exp(x_array);

  // Spline it up and test it
  Spline f(x_array, y_array);
  std::cout &lt;&lt; "For f(x) = e^x we have f(x = 1.0) = " &lt;&lt; f(1.0) &lt;&lt; "\n";
}

void make_2D_spline(){

  // Make a x-array
  double x_start = 0.0, x_end = 2.0; int nx = 10;
  auto x_array = Utils::linspace(x_start, x_end, nx);

  // Make a y-array
  double y_start = 0.0, y_end = 2.0; int ny = 20;
  auto y_array = Utils::linspace(y_start, y_end, ny);

  // Fill in the z = f(x,y) = e^x + sin(y) array
  Vector2D z_array(nx, Vector(ny));
  for(size_t ix = 0; ix &lt; x_array.size(); ix++){ 
    for(size_t iy = 0; iy &lt; y_array.size(); iy++) {
      double x = x_array[ix];
      double y = y_array[iy];
      z_array[ix][iy] = exp(x) + sin(y);
    }
  }

  // Spline it up and test it
  Spline2D f(x_array, y_array, z_array);
  std::cout &lt;&lt; "For f(x,y) = e^x + sin(y) we have f(x = 1.0, y = 0.5) = " &lt;&lt; f(1.0,0.5) &lt;&lt; "\n";
}

int main(){
  make_1D_spline();
  make_2D_spline();
}</pre>
</div>
</div>

<p>It is also possible to create a 2D spline from a 1D (flattened) array where the (ix,iy) component located at index (ix + nx * iy). See <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Spline.h" style="display: inline">Spline.h</a> for more info.</p>

<p><b>Out of bounds:</b> If you try to get the value of the function outside of the domain you created it from then it will by default return the closest value to the domain, i.e. if you created it with data on (xmin,xmax) and try to access f(xmax+1) then it will return f(xmax). You can get a warning if this happens by calling myspline.set_out_of_bounds_warning(true). To always have this on compile the code with the define <b>_SPLINE_WARNINGS_ON</b>. Recommend you always have this on!</p>

<p><b>Boundary conditions: </b>Note that the spline is created using so-called natural boundary conditions. This means that it assumes that the second derivative of the function you want to spline vanishes at the end-points. If this turns out to be a bad approximation for your function then the resulting spline will be a little inaccurate very close to the end-points. This is usually not a big issue (and if it ever turns out to be a problem we would just sample the function we are to spline on a slightly larger interval than the range we need), but it's good to be aware of this.</p>

<p><b>How spline lookup is done:</b> Whenever you try to lookup a value in a spline what it does it to do a binary search for the index $i$ in the supplied x array such that $x[i] \lt x \lt x[i+1]$ and from this evaluates f(x). The binary search is the slow part. The most common case of using splines is to evaluate the function in order (for example $f(1.0)$ then $f(1.01)$ then $f(1.02)$ instead of $f(1.0)$ then $f(20.0)$ then $f(-30.0)$ and so on). What GSL does to make the spline lookup faster is that it caches (stores) the last index it looked up. Then when it gets a new $x$ value it checks if the stored index satisfies $x[i] \lt x \lt x[i+1]$. If it does then it does not have to do the expensive binary search. Be aware that because of this it will be much faster to evaluate splines in a regular fashion than doing random lookups.</p>

<p><b>Spline with threads:</b> The Spline class is made to be safe to use with OpenMP threads (each thread gets their own GSL accelerator so spline lookups will still be fast and there is no problem with collisions.).</p>

<div id="deriv"></div>
<p><b>Derivatives:</b> From a cubic spline we can also get the first two derivatives (or x, y, xx, yy and xy for the case of a 2D spline) directly from the spline.</p>

<div style="text-align: center">
<div style="width:600px;display: inline-block;text-align: left">
  Example - how to get derivatives from splines:
  <pre class="prettyprint">
Spline f;
Spline2D g;

// ... create the splines

// Evaluate derivatives: f'(x) and f''(x)
f.deriv_x(x);
f.deriv_xx(x);

// Evaluate derivatives: g_x(x,y), g_y(x,y), g_xx(x,y), g_xy(x,y), g_yy(x,y)
g.deriv_x(x,y);
g.deriv_y(x,y);
g.deriv_xx(x,y);
g.deriv_xy(x,y);
g.deriv_yy(x,y);</pre>
</div>
</div>

<p>For more info on how to use the Spline class see <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Examples.cpp" style="display: inline">Examples.cpp</a> or read the source <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Spline.h" style="display: inline">Spline.h</a> </p>

<hr/>
<header class="entry-header text-center">
<h2 class="entry-title" id="ODE">Solving ODEs</h2>
</header>
<hr/>

<p>
Systems of ordinary differential equations is something that comes up a lot in physics, and it will be crucial to be able to solve such equations in this project. The equations of most interest to us is initial value problems on the form $\dot{\vec{y}} = \vec{f}(x,y)$ with some initial value $\vec{y}(x_{\rm ini}) = \vec{y}_{\rm ini}$. All ordinary differential equations can be reduced to this form. For example if we want to solve the second order ODE $y''(x) + \omega^2 y(x) = 0$ then by defining $y_0 = y$ and $y_1 = y_0'$ the system reduces to the two coupled equations $y_0' = y_1$ and $y_1' = -\omega^2 y_0$. On vector form with $\vec{y} = \pmatrix{y_0\\y_1}$ this can be written $\vec{y}'(x) = \vec{f}(x,\vec{y})$ with $\vec{f}(x,\vec{y}) = \pmatrix{y_1\\-\omega^2y_0}$. This type of trick works for higher orders as well (e.g. $y''' = x$ can be written as $y_0' = y_1$, $y_1' = y_2$, $y_2' = x$ where $y_0 = y$ is the function we are interested in). There are many methods for solving such equations (Euler's methods, Runge-Kutta, etc.) and we won't go into detail on exactly how this is done, but if you want to try to implement a solver yourself then see for example "Numerical Recipies" for an algorithm. In C++ the GSL library contains a decent solver which we provide a simple wrapper for. Below are some exampes:
</p>

<div style="text-align: center">
<div style="width:600px;display: inline-block;text-align: left">
  Example - how to solve a first order ODE:
  <pre class="prettyprint">
#include &lt;cmath&gt;
#include &lt;iostream&gt;
#include &lt;vector&gt;
#include "ODESolver.h"
#include "Utils.h"

int main(){
  ODESolver ode;

  // Set up x-range we want to solve the ODE over
  double x_start = 0.0;
  double x_end   = 1.0;
  int n          = 100;
  Vector x_array = Utils::linspace(x_start, x_end, n);

  // The right hand side of the ODE system y' = y + 2*x with y(0) = 1 i.e. y(x) = e^x + x^2
  ODEFunction dydx = [&amp;](double x, const double *y, double *dydx){
    // We only have 1 equation so y[0] is our y and dydx[0] is our y' that we need to define
    dydx[0] =  y[0] + 2*x;
    return GSL_SUCCESS;
  };

  // Initial condition: y0 = 1.0
  Vector y_ini{1.0};

  // Solve the ODE from x_start till x_end and store the solution at all the points in x_array
  ode.solve(dydx, x_array, y_ini);

  // Extract the solution y(x)
  // Many other methods to fetch the data, see ODESolver.h
  auto y_array = ode.get_data_by_component(0);

  // Output result together with analytical solution (x, y, yanal)
  for(int i = 0; i &lt; n; i++)
    std::cout &lt;&lt; x_array[i] &lt;&lt; " " &lt;&lt; y_array[i] &lt;&lt; " " &lt;&lt; exp(x_array[i]) + x_array[i]*x_array[i] &lt;&lt; "\n";
}</pre>
</div>
</div>

<div style="text-align: center">
<div style="width:600px;display: inline-block;text-align: left">
  Example - how to solve a coupled ODE:
  <pre class="prettyprint">
#include &lt;cmath&gt;
#include &lt;iostream&gt;
#include &lt;vector&gt;
#include "ODESolver.h"
#include "Utils.h"

int main(){
  ODESolver ode;

  // Set up x-range we want to solve the ODE over
  double x_start = 0.0;
  double x_end   = 1.0;
  int n          = 100;
  Vector x_array = Utils::linspace(x_start, x_end, n);

  // The right hand side of the ODE system y0' = y1 ;  y1' = -y0
  ODEFunction dydx = [&amp;](double x, const double *y, double *dydx){
    dydx[0] =  y[1];
    dydx[1] = -y[0];
    return GSL_SUCCESS;
  };

  // Initial condition: y0 = 1.0 ; y1 = 0.0
  Vector y_ini{1.0, 0.0};

  // Solve the ODE from x_start till x_end and store the solution at all the points in x_array
  ode.solve(dydx, x_array, y_ini);

  // Extract the components y0(x) and y1(x)
  // Many other methods to fetch the data, see ODESolver.h
  auto y0_array = ode.get_data_by_component(0);
  auto y1_array = ode.get_data_by_component(1);

  // Output result together with analytical solution (x, y0, y0anal)
  for(int i = 0; i &lt; n; i++)
    std::cout &lt;&lt; x_array[i] &lt;&lt; " " &lt;&lt; y0_array[i] &lt;&lt; " " &lt;&lt; y_ini[0] * cos(x_array[i]) + y_ini[1] * sin(x_array[i]) &lt;&lt; "\n";
}</pre>
</div>
</div>

<p><b>Stiff equations:</b> The solve method uses an explicit Runge-Kutta method (RK4 with adaptive steps, by default). For a <a href="https://en.wikipedia.org/wiki/Stiff_equation" style="display: inline">stiff</a> system, one where some term drives the solution towards an equilibrium on a time-scale much shorter than the one on which the solution itself changes, an explicit method has to take tiny steps to stay stable and becomes very slow. This happens for the perturbations after tight coupling in Milestone III (see that page). For such systems use <b>ode.solve_stiff(dydx, x_array, y_ini);</b> which takes exactly the same arguments as solve. It uses an implicit method (BDF from GSL) and computes the Jacobian $\partial f_i/\partial y_j$ it needs by finite differences, so you don't have to provide it.</p>

<p>For more info on how to use the ODESolver see <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Examples.cpp" style="display: inline">Examples.cpp</a> or read the source <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/ODESolver.h" style="display: inline">ODESolver.h</a> </p>

<hr/>
<header class="entry-header text-center">
<h2 class="entry-title" id="Utils">Utils</h2>
</header>
<hr/>

<p>In addition to Splines and the ODE solver I have added some useful tools in the Utils namespace. See <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Utils.h" style="display: inline">Utils.h</a> for what is available and <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Utils.cpp" style="display: inline">Utils.cpp</a> for the implementation.</p>

<p><b>Mathematical function of vectors:</b> You can apply standard mathematical functions to a vector directly</p>

<div style="text-align: center">
<div style="width:600px;display: inline-block;text-align: left">
  <pre class="prettyprint">auto exp_of_x_array = exp(x_array);
auto log_of_x_array = log(x_array);
auto sin_of_x_array = sin(x_array);</pre>
</div>
</div>
  
<p><b>Linspace:</b> To make a linear spaced array with n points from x_start till x_end use 
  
<div style="text-align: center">
<div style="width:600px;display: inline-block;text-align: left">
  <pre class="prettyprint">auto x_array = Utils::linspace(x_start, x_end, n);</pre>
</div>
</div>

<p>If you want logarithmically spaced arrays then you can write (for this last case we must have x_start $> 0$)</p>
  
<div style="text-align: center">
  <div style="width:600px;display: inline-block;text-align: left">
  <pre class="prettyprint">auto x_array = exp(Utils::linspace(log(x_start), log(x_end), n));</pre>
</div>
</div>

<p><b>Timing:</b> To time the code you can add Utils::StartTiming("mylabel"); before whatever you are to time and then add Utils::EndTiming("mylabel"); right after and it will print out the time used.</p>

<p><b>Root finding:</b> If you need to find the solution to f(x) = y of a function f that you have as a spline then call Utils::binary_search_for_value(f, y, {xmin, xmax}); where (xmin,xmax) is the search interval ($f$ must lie on opposite sides of $y$ on these two points to guarantee that the method will succeed). If there are no solutions in this interval then it will throw an exception. If you omit the search interval then it will use the whole domain that f was splined over.</p>

<p><b>Bessel functions:</b> To evaluate spherical Bessel functions $j_n(x)$ call Utils::j_ell(n, x). The standard is to use GSL's implementation here (which does not work that well for large x and n). If you have problems with GSL errors download the Complex Bessel library and compile with the define <b>_COMPLEX_BESSEL</b> included in the <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/Makefile" style="display: inline">Makefile</a>).</p>

<p><b>Units:</b> In some of the milestones we (unfortunately) have to deal with physical units. I have added a (global) struct Constants containing all the physical constants needed in this project, see <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Utils.h" style="display: inline">Utils.h</a></p>

<hr/>
<header class="entry-header text-center">
<h2 class="entry-title" id="Fitting">Fitting to data: likelihoods, MCMC and analysing chains</h2>
</header>
<hr/>

<p>In every milestone you use your code to fit cosmological parameters to real data. The statistics behind this is explained step by step in <a href="milestone1.php#Fitting" style="display: inline">Fitting a model to data</a> on the Milestone I page; here is what the template gives you to do it.</p>

<p><b>Likelihoods:</b> <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Likelihood.h" style="display: inline">Likelihood.h</a> contains one struct per dataset. Each reads its data file(s) once and has a function chi2(...) that returns $\chi^2$ for a given cosmology: SupernovaData (Pantheon+, with the absolute magnitude marginalised), BAOData (DESI DR2, you pass $r_d$), ChronometerData ($H(z)$), FSigma8Data ($f\sigma_8(z)$, you pass the model) and PlanckTTData (binned Planck TT, with the lensing correction applied to your model). The data files are in the data folder; see the header of each file for its format.</p>

<p><b>MCMC:</b> run_mcmc(chi2_function, p_start, step_sizes, p_min, p_max, nsteps, outfile) runs a Metropolis sampler on any function that returns $\chi^2$ for a vector of parameters. You make that function as a lambda, for example for supernovae with $\Omega_{M0}$ and $\Omega_{k0}$ free:</p>
<div style="text-align: center">
  <div style="width:700px;display: inline-block;text-align: left">
    <pre class="prettyprint">
auto chi2_sn = [&amp;](const Vector &amp;p){
  BackgroundCosmology cosmo(0.7, fb*p[0], (1.0-fb)*p[0], p[1], Neff, TCMB);
  cosmo.solve();
  return sn.chi2(cosmo);
};
run_mcmc(chi2_sn, {0.3, 0.0}, {0.02, 0.05}, {0.0, -1.0}, {1.0, 1.0}, 10000,
         "chains/chain_SN_0.txt", 1234, {"OmegaM", "OmegaK"});</pre>
  </div>
</div>
<p>The chain file has a header line with the parameter names and one line per step: $\chi^2$ followed by the parameters. Every step is written, also when the proposal is rejected (then the current point is repeated), and the step sizes are adapted from the chain during the first half. Main.cpp has all the fits asked for on the milestone pages set up like this, with several chains per fit from different starting points.</p>

<p><b>Analysing chains:</b> <b>python3 analyse_chains.py chains/chain_SN_*.txt --plot triangle_SN.png</b> removes the burn-in, prints the best fit, the mean, standard deviation and $68\%$ interval of each parameter, the Gelman-Rubin convergence test and the effective number of samples, and makes a triangle plot (with <a href="https://getdist.readthedocs.io" style="display: inline">GetDist</a> or <a href="https://corner.readthedocs.io" style="display: inline">corner</a> if you have them installed). Add derived parameters (like $\Omega_{\Lambda 0}$ or $t_0$) in the function add_derived in the script.</p>

<p><b>Expensive models:</b> In Milestone IV one run of the full code takes tens of seconds, too slow for MCMC. There we use the Fisher matrix and the Gauss-Newton method instead, which need only a few dozen runs (see the <a href="milestone4.php#Fit" style="display: inline">Milestone IV page</a>). For linear algebra (solving $F\Delta p = g$, inverting $F$) use GSL's <a href="https://www.gnu.org/software/gsl/doc/html/linalg.html" style="display: inline">Cholesky routines</a> (gsl_linalg_cholesky_decomp1, gsl_linalg_cholesky_solve, gsl_linalg_cholesky_invert), as done in Likelihood.h.</p>

<hr/>
<header class="entry-header text-center">
<h2 class="entry-title" id="Coding">Good coding practices</h2>
</header>
<hr/>

<p>Here are some general suggestions on things to do and not to do to improve your code:</p>

<p><b>Compile and fix bugs often: </b> When developing the code try to compile often and correct the things the compiler shows as errors right away. Writing huge chunks of code before compiling will often lead to a large number of errors. If you compile often you will (hopefully) have a much smaller list of errors to correct. And do fix the errors right away - they won't magically go away.</p>

<p><b>Naming:</b> Use proper names for variables and functions, don't just call variables a,b,c,d,e,f,g,h,i,j,k or similar. That makes the code unreadable. Anybody should be able to read the code and understand for the code itself what it is doing without having to decode it. There are exceptions: it's OK to use single variable names for the few things that we call by a single variable like $z$ for redshift, $c$ for the speed of light, $a$ for the scale-factor, (and $x$ for $\log(a)$ in this project), but that is about it.</p>

<div style="text-align: center">
<div style="width:600px;display: inline-block;text-align: left">
  <pre class="prettyprint">
// Bad naming
double b,c,d,e,x1,x2,...,jalla,test1,xxxx;
double f(){ ... }
double g(){ ... }

// Good naming
double optical_depth = 0.0, density_matter = 1.0;
double calc_conformal_time(){ ... }
double solve_for_electron_density(){ ... }

  </pre>
</div>
</div>

<p><b>Comments:</b> Document your code with comments where necessary. For "standard" things you don't need comments as long as you use proper names, however if you do something special like applying an algorithm etc. then add comments telling the reader (and yourself in a few months) exactly what you are doing.</p>

<p><b>Structure: </b> Avoid methods with hundreds of lines of code. Try to factor out larger things into smaller functions (just don't take this too far, not everything has to be its own function) that does concrete work (and give the function a good descriptive name). This will make the code easier to read and work with. Group things that belong together into classes or modules (but don't make everything a class, that defeats the purpose).</p>

<p><b>Don't explicitly allocate memory: </b> If you need to make pointers (using 'new'): use unique or shared pointers. These work just like normal pointers however they are automatically freed when they go out of scope (are no longer used) so you avoid memory leaks. Don't explicitly allocate memory, it's a bad idea and it will lead to memory leaks and tons of time of debugging. And speaking of debugging: add the compile flag [ -fsanitize=address ] while developing. It might slow things down, but it will check and tell you at runtime if you try to access values out of scope or use things after freeing them etc. which are really useful to find mistakes.</p>

<div style="text-align: center">
<div style="width:600px;display: inline-block;text-align: left">
  <pre class="prettyprint">
double *x = new double[42]; // Bad way of dynamically allocating memory
delete[] x; //...because it's super easy to forget this
x[43] = 752.0; //...and it's easy to accidentally access it out of bounds

unique_ptr&lt;double&gt; x = make_unique&lt;double&gt;(42); // Better. Its freed automatically 
//...but still not a good idea to make an array like we do here. Contains no info about the size.

std::vector&lt;double&gt; x(100, 0.0); // Preferred way, freed automatically.
x[43] = 752.0; //...and we can get an error when we access it out of bounds (without slowing it down much)
  </pre>
</div>
</div>
  
<p><b>Make reusable code if possible: </b> If you need to do implement something that is generic (for example finding the root of a function) then write this as an independent method (i.e. without any dependencies of the code you are writing). This way you can directly (or with minor adjustments) reuse it for other things later on. That being said If you need to do something generic then there is a good chance there exists a good library that does this for you. For example you should not have to implement things like a ODE solver (unless you have a very good reason for doing this), people have done this before you and they have done it better so take advantage of this. Its a good idea to do a search to see if things exists before trying to implement it yourself.</p>
  
<p><b>Avoid too many globals:</b> Global variables might seem handy, but try to avoid it. They can be accessed from any file and therefore be modified from anywhere. It makes it very hard to deal with and often lead to bugs. Instead aim to store variables into classes and modules where they belong. If you use global variables then try to make most of them const so that they don't get changed by accident in some other place.</p>

<p>
<b>Const:</b> For variables you are just going to read from and not modify make them const. This avoids you accidentally modifying things that should not be modified. It also makes the code easier to read - the reader can more easily see what is being changed and what is not.
</p>

<div style="text-align: center">
  <div style="width:600px;display: inline-block;text-align: left">
  <pre class="prettyprint">
const int n = 100; // Tells us that in this function n is always 100
n = 10;            // Error: you are not allowed to change something that is const
  </pre>
  </div>
</div>

<hr/>
<header class="entry-header text-center">
<h2 class="entry-title" id="GSL">Installing GSL</h2>
</header>
<hr/>

<p>
The code template requires the GNU scientific library (GSL) to be installed. See <a href="https://solarianprogrammer.com/2020/01/26/getting-started-gsl-gnu-scientific-library-windows-macos-linux/#gsl_installation_windows" style="display: inline;">this page</a> for how to install it on a Windows machine. On Linux or a Mac you can either use a package manager or install it directly as follows:
<ul>
<li>Go to the home directory:<br>
<b>
cd `$`HOME
</b>
</li>
<li>Make a local folder to hold libraries:<br>
<b>
mkdir local
</b>
</li>
<li>Enter this directory:<br>
<b>
cd local
</b>
</li>
<li>Download the code (if you don't have wget you need to get the file to this dir by other means):<br>
<b>
wget https://ftp.gnu.org/gnu/gsl/gsl-2.8.tar.gz
</b>
</li>
<li>Untar the code:<br>
<b>
tar -xvf gsl-2.8.tar.gz
</b>
</li>
<li>You should now have the gsl-2.8 folder. Enter it:<br>
<b>
cd gsl-2.8
</b>
</li>
<li>Run the configure script specifying where to install it:<br>
./configure --prefix=`$`HOME/local
</li>
<li>Compile and install it:<br>
<b>
make ; make install
</b>
</li>
<li>In the CMB code Makefile change the include and lib paths to point to where the library was installed:<br>
<b>
INC=-I$\text{\$}$(HOME)/local/include<br>
LIBS=-L$\text{\$}$(HOME)/local/lib -lgsl -lgslcblas
</b>
</li>
<li>If this fails with "libgsl.so not found" then run the command:<br>
<b>
export LD_LIBRARY_PATH="$\text{\$}$LD_LIBRARY_PATH:$\text{\$}$HOME/local/lib"
</b>
<br>
and try to run ./cmb again and it should work. To avoid having to run this command every time you open a new terminal open the `$`HOME/.bashrc file and add this line to the end of the file and it will load everytime you open a new window.
</li>
</ul>

</p>
