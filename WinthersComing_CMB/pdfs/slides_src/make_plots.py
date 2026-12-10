"""Make the plots used in the slides from the fiducial-cosmology output of the course code.
Usage: python3 make_plots.py          (all plots; the simulated sky map needs healpy)
       python3 make_plots.py quick    (skip the sky map)
"""
import numpy as np, matplotlib
matplotlib.use('Agg')
import matplotlib.pyplot as plt
from matplotlib.colors import LinearSegmentedColormap
import os
# Run from pdfs/slides_src: reads the fiducial outputs and data from the website folder two levels up.
HERE=os.path.dirname(os.path.abspath(__file__))
D=os.path.normpath(os.path.join(HERE,'..','..'))+'/'
F=os.path.join(HERE,'fiducial','BfYFKAGEuM_')
O=os.path.join(HERE,'images')+'/'
DARK='#14213D'; ACC='#D9622B'; BLUE='#2F6FB3'; GREEN='#3A8F5C'; MUT='#5B6778'; BG='#FBFAF6'
from matplotlib import font_manager as fm
import glob
for f in glob.glob('/usr/share/texlive/texmf-dist/fonts/opentype/public/fira/FiraSans-*.otf'): fm.fontManager.addfont(f)
plt.rcParams.update({'font.family':'Fira Sans','mathtext.fontset':'custom','mathtext.it':'Fira Sans:italic','mathtext.rm':'Fira Sans','font.size':15,'axes.edgecolor':MUT,'axes.labelcolor':DARK,
 'xtick.color':MUT,'ytick.color':MUT,'axes.spines.top':False,'axes.spines.right':False,'axes.linewidth':1.2,
 'savefig.transparent':True,'axes.facecolor':'none','figure.facecolor':'none'})
def save(f,n): f.savefig(O+n,dpi=200,bbox_inches='tight'); plt.close(f)

# 1 Planck TT
cl=np.loadtxt(F+'cell.txt')
b=np.loadtxt(D+'data/COM_PowerSpect_CMB-TT-binned_R3.01.txt')
fu=np.loadtxt(D+'data/COM_PowerSpect_CMB-TT-full_R3.01.txt'); fu=fu[fu[:,0]<30]
f,ax=plt.subplots(figsize=(11,5.4))
ax.errorbar(fu[:,0],fu[:,1],yerr=[fu[:,2],fu[:,3]],fmt='o',ms=4,color=BLUE,ecolor=BLUE,alpha=.8,lw=1.2,label='Planck 2018 data')
ax.errorbar(b[:,0],b[:,1],yerr=[b[:,2],b[:,3]],fmt='o',ms=4,color=BLUE,ecolor=BLUE,lw=1.2)
ax.plot(cl[:,0],cl[:,1],color=ACC,lw=2.5,label='ΛCDM from the course code')
ax.set_xscale('log'); ax.set_xlim(2,2600); ax.set_ylim(0,6500)
ax.set_xticks([2,10,30,100,300,1000,2500]); ax.set_xticklabels(['2','10','30','100','300','1000','2500'])
ax.set_xlabel('Multipole ℓ   (angular scale ≈ 180°/ℓ)'); ax.set_ylabel(r'$D_\ell^{TT}$  [μK²]')
ax.set_ylim(0,7200); ax.legend(frameon=False,loc='upper right',ncol=2); save(f,'planck_tt.png')

# 2 P(k)
pk=np.loadtxt(F+'pofk_z0.000000.txt'); r=np.loadtxt(D+'data/reid_DR7.txt')
f,ax=plt.subplots(figsize=(8,5.4))
ax.loglog(pk[:,0],pk[:,1],color=ACC,lw=2.5,label='ΛCDM from the course code')
ax.errorbar(r[:,0],r[:,1],yerr=r[:,2],fmt='o',ms=4,color=BLUE,lw=1.2,label='SDSS DR7 galaxies (Reid+ 2010)')
ax.set_xlim(1e-4,1); ax.set_ylim(1e2,5e4)
ax.set_xlabel('Wavenumber k  [h/Mpc]'); ax.set_ylabel('P(k)  [(Mpc/h)³]'); ax.legend(frameon=False,loc='lower center',fontsize=13)
save(f,'pofk.png')

# 3 Omegas
c=np.loadtxt(F+'cosmology.txt'); x=c[:,0]; m=(x>-18)&(x<3)
z=np.exp(-x)-1
f,ax=plt.subplots(figsize=(11,5.0))
for col,lab,cc in ((14,'Radiation (photons + neutrinos)',ACC),(10,'Matter (dark + baryons)',BLUE),(11,'Dark energy (Λ)',GREEN)):
    ax.plot(x[m],c[m,col],color=cc,lw=3,label=lab)
for xv,t,yy,ha in ((-8.13,'matter-radiation\nequality ',0.03,'right'),(np.log(1/1101),' CMB released',0.03,'left'),(0,' today',0.03,'left')):
    ax.axvline(xv,color=MUT,lw=1,ls='--'); ax.text(xv,yy,t,color=MUT,fontsize=12,ha=ha)
ax.set_xlim(-18,3); ax.set_ylim(0,1.05); ax.set_xlabel('x = ln a   (time →)'); ax.set_ylabel('Fraction of the energy density')
ax.legend(frameon=False,loc='upper center',fontsize=14,ncol=3,bbox_to_anchor=(0.5,-0.18)); save(f,'omegas.png')

# 4 Xe
rc=np.loadtxt(F+'recombination.txt'); zz=np.exp(-rc[:,0])-1; mm=(zz<3000)&(zz>0)
f,ax=plt.subplots(figsize=(8,5.0))
ax.semilogy(zz[mm],rc[mm,1],color=ACC,lw=3); ax.invert_xaxis()
ax.set_xlim(2500,0); ax.set_ylim(1e-4,2); ax.set_xlabel('Redshift z'); ax.set_ylabel('Free electron fraction $X_e$')
ax.text(2450,0.25,'opaque plasma',color=DARK,fontsize=14); ax.text(1500,1.4e-4,'transparent: photons stream freely',color=DARK,fontsize=13); ax.text(60,0.3,'reionization',color=MUT,fontsize=12,ha='right')
save(f,'xe.png')

# 5 perturbations
f,ax=plt.subplots(figsize=(8,5.0))
for k,cc in (('0.001000',GREEN),('0.010000',BLUE),('0.100000',ACC)):
    p=np.loadtxt(F+f'perturbations_k{k}.txt'); mm=p[:,0]>-15
    ax.semilogy(p[mm,0],np.abs(p[mm,11]),color=cc,lw=2.5,label=f'dark matter, k = {float(k):g} /Mpc')
    ax.semilogy(p[mm,0],np.abs(4*p[mm,1]),color=cc,lw=1.3,ls='--')
ax.set_xlabel('x = ln a'); ax.set_ylabel('|δ|  (solid: dark matter, dashed: photons)'); ax.legend(frameon=False,fontsize=12,loc='upper left')
ax.set_xlim(-15,0); save(f,'perturbations.png')

# H0 tension
f,ax=plt.subplots(figsize=(5,4.2))
for i,(lab,v,e,cc) in enumerate((('Planck 2018\n(CMB + ΛCDM)',67.4,0.5,ACC),('SH0ES 2022\n(Cepheids + SNe)',73.04,1.04,BLUE))):
    ax.errorbar([v],[1-i],xerr=[e],fmt='o',ms=9,color=cc,lw=2.5,capsize=5); ax.text(v,1-i+0.22,lab,ha='center',color=DARK,fontsize=13)
ax.set_ylim(-0.5,1.6); ax.set_xlim(64,77); ax.set_yticks([]); ax.spines['left'].set_visible(False)
ax.set_xlabel('H₀  [km/s/Mpc]'); save(f,'h0_tension_simple.png')

# 5b Hp derivatives (Milestone I check plot)
f,ax=plt.subplots(figsize=(11,4.6)); mm=(x>-16)&(x<2)
ax.plot(x[mm],c[mm,5],color=BLUE,lw=3,label="$\\mathcal{H}'/\\mathcal{H}$")
ax.plot(x[mm],c[mm,5]*c[mm,6],color=ACC,lw=3,label="$\\mathcal{H}''/\\mathcal{H}$")
for yv in (-1,-0.5,0.25,1): ax.axhline(yv,color='#9AA5B4',lw=1,ls='--')
for xv in (-8.13,-0.4865,0): ax.axvline(xv,color=MUT,lw=1,ls=':')
for xx,t in ((-14,'radiation era'),(-5,'matter era'),(0.6,'Λ')): ax.text(xx,1.25,t,color=MUT,fontsize=14)
ax.set_xlim(-16,2); ax.set_ylim(-1.3,1.45); ax.set_yticks([-1,-0.5,0,0.25,0.5,1]); ax.set_xlabel('x = ln a')
ax.legend(frameon=False,loc='lower right',fontsize=15,ncol=2); save(f,'hp_derivatives.png')
import sys
if len(sys.argv)>1: sys.exit()
# 6 simulated sky
import healpy as hp
ell=cl[:,0].astype(int); Cl=np.zeros(ell.max()+1); Cl[ell]=cl[:,1]*2*np.pi/(ell*(ell+1))
np.random.seed(2027); mp=hp.synfast(Cl,nside=1024,lmax=2500)
cm=LinearSegmentedColormap.from_list('pl',['#1B2A80','#2F6FB3','#8FC6E8','#FBF3D5','#F7B45C','#D9622B','#8A1E10'])
hp.mollview(mp,cmap=cm,min=-300,max=300,title='',cbar=False,xsize=3000)
plt.gcf().patch.set_alpha(0); plt.savefig('/tmp/cmb_sky_sim.png',dpi=200,bbox_inches='tight',transparent=True); plt.close('all')
from PIL import Image
im=Image.open('/tmp/cmb_sky_sim.png').convert('RGBA'); im.thumbnail((2400,2400))
for n,col in (('cmb_sky_sim_dark.jpg','#14213D'),('cmb_sky_sim.jpg','#FBFAF6')):
    bg=Image.new('RGBA',im.size,col); bg.alpha_composite(im); bg.convert('RGB').save(O+n,quality=88)
print('ok')
