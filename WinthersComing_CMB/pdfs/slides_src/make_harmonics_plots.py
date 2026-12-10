"""Plots for the lecture on the statistics of the CMB sky (cmb_statistics_2027.tex).
Needs healpy. Reads the fiducial C_ell from fiducial/. Writes images/harm_*.png.
Usage: python3 make_harmonics_plots.py
"""
import numpy as np, matplotlib, os, glob
matplotlib.use('Agg')
import matplotlib.pyplot as plt
from matplotlib.colors import LinearSegmentedColormap
from matplotlib import font_manager as fm
import healpy as hp
HERE=os.path.dirname(os.path.abspath(__file__)); O=os.path.join(HERE,'images')+'/'
F=os.path.join(HERE,'fiducial','BfYFKAGEuM_')
DARK='#14213D'; ACC='#D9622B'; BLUE='#2F6FB3'; GREEN='#3A8F5C'; PURP='#7B4FA8'; MUT='#5B6778'
for f in glob.glob('/usr/share/texlive/texmf-dist/fonts/opentype/public/fira/FiraSans-*.otf'): fm.fontManager.addfont(f)
plt.rcParams.update({'font.family':'Fira Sans','mathtext.fontset':'custom','mathtext.it':'Fira Sans:italic','mathtext.rm':'Fira Sans','font.size':15,'axes.edgecolor':MUT,'axes.labelcolor':DARK,
 'xtick.color':MUT,'ytick.color':MUT,'axes.spines.top':False,'axes.spines.right':False,'axes.linewidth':1.2,
 'savefig.transparent':True,'axes.facecolor':'none','figure.facecolor':'none'})
CM=LinearSegmentedColormap.from_list('pl',['#1B2A80','#2F6FB3','#8FC6E8','#FBF3D5','#F7B45C','#D9622B','#8A1E10'])
def save(f,n): f.savefig(O+n,dpi=200,bbox_inches='tight',transparent=True); plt.close('all')

cl=np.loadtxt(F+'cell.txt'); ell=cl[:,0].astype(int)
Cl=np.zeros(ell.max()+1); Cl[ell]=cl[:,1]*2*np.pi/(ell*(ell+1))

# 1 Real part of Y_lm, l = 0..4, m = 0..l
nside=64; th,ph=hp.pix2ang(nside,np.arange(hp.nside2npix(nside)))
from scipy.special import sph_harm_y
f=plt.figure(figsize=(14,9))
for l in range(5):
    for m in range(l+1):
        y=np.real(sph_harm_y(l,m,th,ph)); y=y/np.max(np.abs(y)) if np.max(np.abs(y))>0 else y
        hp.mollview(y,fig=f.number,sub=(5,5,l*5+m+1),cmap=CM,min=-1,max=1,title='',cbar=False,notext=True)
        plt.gca().set_title(f'ℓ = {l}, m = {m}',fontsize=13,color=DARK)
save(f,'harm_ylm_grid.png')

# 2 maps with a single multipole: the spot size is ~180/l degrees
f=plt.figure(figsize=(15,3.6)); np.random.seed(5)
for i,l in enumerate((3,12,45)):
    c=np.zeros(l+1); c[l]=1.0
    m=hp.synfast(c,nside=256,lmax=l,new=True)
    hp.mollview(m/np.std(m),fig=f.number,sub=(1,3,i+1),cmap=CM,min=-2.5,max=2.5,title='',cbar=False,notext=True,xsize=1600)
    plt.gca().set_title(f'only ℓ = {l}:  spots of size ≈ {180/l:.0f}°',fontsize=15,color=DARK)
save(f,'harm_ell_scales.png')

# 3 three universes with the same C_l
lmax=1500; maps=[]; f=plt.figure(figsize=(15,3.6))
for i,s in enumerate((11,22,33)):
    np.random.seed(s); a=hp.synalm(Cl[:lmax+1],lmax=lmax,new=True); maps.append(a)
    m=hp.alm2map(hp.almxfl(a,hp.gauss_beam(np.radians(0.5),lmax=lmax)),nside=256)
    hp.mollview(m,fig=f.number,sub=(1,3,i+1),cmap=CM,min=-250,max=250,title='',cbar=False,notext=True)
    plt.gca().set_title(f'Universe {i+1}',fontsize=15,color=DARK)
save(f,'harm_realizations.png')

# 4 measured C_l from the three universes vs the theory, with the cosmic variance band
L=np.arange(2,lmax+1); fac=L*(L+1)/(2*np.pi)
f,ax=plt.subplots(figsize=(9,5.2))
ax.fill_between(L,fac*Cl[L]*(1-np.sqrt(2/(2*L+1))),fac*Cl[L]*(1+np.sqrt(2/(2*L+1))),color=MUT,alpha=0.18,lw=0,label='cosmic variance, ±1σ')
for a,cc,lab in zip(maps,(ACC,BLUE,GREEN),('Universe 1','Universe 2','Universe 3')):
    ch=hp.alm2cl(a)
    ax.plot(L,fac*ch[L],color=cc,lw=1.0,alpha=0.85,label=lab)
ax.plot(L,fac*Cl[L],color=DARK,lw=2.5,label='theory $C_\\ell$')
ax.set_xscale('log'); ax.set_xlim(2,lmax); ax.set_ylim(0,7000)
ax.set_xlabel('Multipole ℓ'); ax.set_ylabel('ℓ(ℓ+1)C$_\\ell$/2π  [μK²]')
ax.legend(frameon=False,fontsize=13,loc='upper left')
save(f,'harm_cosmic_variance.png')

# 5 the a_lm are Gaussian: histogram of Re a_lm / sqrt(C_l/2) for 2 <= l <= 1500, m > 0
a=maps[0]; ls,ms=hp.Alm.getlm(lmax); sel=(ls>=2)&(ms>0)
x=np.real(a[sel])/np.sqrt(Cl[ls[sel]]/2)
f,ax=plt.subplots(figsize=(7,4.6))
ax.hist(x,bins=80,range=(-4.5,4.5),density=True,color=BLUE,alpha=0.75,label=f'{sel.sum():,} values of $a_{{\\ell m}}$ from Universe 1')
xx=np.linspace(-4.5,4.5,400); ax.plot(xx,np.exp(-xx**2/2)/np.sqrt(2*np.pi),color=ACC,lw=3,label='Gaussian')
ax.set_xlabel('$a_{\\ell m}$ in units of its expected size'); ax.set_yticks([])
ax.spines['left'].set_visible(False); ax.set_ylim(0,0.52); ax.legend(frameon=False,fontsize=12,loc='upper left')
save(f,'harm_alm_gaussian.png')
print('done')
