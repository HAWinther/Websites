"""Plots for the introduction to theoretical cosmology (intro_cosmology_2027.tex). Writes images/intro_*.png.
Only numpy and matplotlib. Flat LCDM with Planck 2018 numbers unless stated otherwise.
Usage: python3 make_intro_plots.py
"""
import numpy as np, matplotlib, os, glob
matplotlib.use('Agg')
import matplotlib.pyplot as plt
from matplotlib import font_manager as fm
HERE=os.path.dirname(os.path.abspath(__file__)); O=os.path.join(HERE,'images')+'/'
DARK='#14213D'; ACC='#D9622B'; BLUE='#2F6FB3'; GREEN='#3A8F5C'; PURP='#7B4FA8'; MUT='#5B6778'; GOLD='#E8B43A'; PALE='#C9D3E3'
for f in glob.glob('/usr/share/texlive/texmf-dist/fonts/opentype/public/fira/FiraSans-*.otf'): fm.fontManager.addfont(f)
plt.rcParams.update({'font.family':'Fira Sans','mathtext.fontset':'custom','mathtext.it':'Fira Sans:italic','mathtext.rm':'Fira Sans','font.size':15,'axes.edgecolor':MUT,'axes.labelcolor':DARK,
 'xtick.color':MUT,'ytick.color':MUT,'axes.spines.top':False,'axes.spines.right':False,'axes.linewidth':1.2,
 'savefig.transparent':True,'axes.facecolor':'none','figure.facecolor':'none'})
def save(f,n): f.savefig(O+n,dpi=200,bbox_inches='tight'); plt.close(f)

# Planck 2018 (TT,TE,EE+lowE+lensing): h, Omega_m; radiation = photons + 3 massless neutrinos
h=0.674; Om=0.315; Or=4.18e-5/h**2; OL=1-Om-Or
H0=100*h            # km/s/Mpc
c=299792.458        # km/s
HUBBLE_GYR=977.8/H0 # 1/H0 in Gyr
def E(a,Om=Om,Or=Or,OL=OL,Ok=0.0): return np.sqrt(Om/a**3+Or/a**4+OL+Ok/a**2)
def cumtrapz(y,x): return np.concatenate(([0],np.cumsum(0.5*(y[1:]+y[:-1])*np.diff(x))))

# ---------------- 1 energy densities versus scale factor
a=np.logspace(-6,1,800)
f,ax=plt.subplots(figsize=(9,5.2))
for y,col,lab in ((Or/a**4,GOLD,'radiation  $\\propto a^{-4}$'),(Om/a**3,BLUE,'matter  $\\propto a^{-3}$'),
                  (0.05/a**2,MUT,'curvature  $\\propto a^{-2}$  (if $\\Omega_K=0.05$)'),(OL+0*a,ACC,'$\\Lambda$  constant')):
    ax.loglog(a,y,color=col,lw=3,ls='--' if col==MUT else '-',label=lab)
aeq=Or/Om; aL=(Om/OL)**(1/3)
for x,t in ((aeq,'matter–radiation\nequality  $z\\approx%d$'%round(1/aeq-1,-2)),(aL,'matter–$\\Lambda$\nequality  $z\\approx%.1f$'%(1/aL-1))):
    ax.axvline(x,color=PALE,lw=1.5,zorder=0); ax.text(x*1.25 if x<1e-2 else x*0.8,3e14 if x<1e-2 else 1e4,t,fontsize=12,color=DARK,ha='left' if x<1e-2 else 'right')
ax.axvline(1,color=DARK,lw=1,ls=':'); ax.text(1.15,1e-3,'today',fontsize=12,color=DARK)
ax.set_xlim(1e-6,10); ax.set_ylim(1e-4,1e20)
ax.set_xlabel('scale factor  $a$'); ax.set_ylabel('$\\rho\\,/\\,\\rho_{c,0}$')
ax.legend(frameon=False,fontsize=12.5,loc='upper right')
save(f,'intro_densities.png')

# ---------------- 2 distances versus redshift (flat LCDM)
z=np.linspace(0,6,1200); az=1/(1+z)
dC=c/H0*cumtrapz(1/E(az),z)              # Mpc
f,ax=plt.subplots(figsize=(9,5.2))
ax.plot(z,dC*(1+z)/1e3,color=ACC,lw=3,label='luminosity distance  $d_L=(1+z)\\,d_C$')
ax.plot(z,dC/1e3,color=BLUE,lw=3,label='comoving distance  $d_C$')
ax.plot(z,dC/(1+z)/1e3,color=GREEN,lw=3,label='angular diameter distance  $d_A=d_C/(1+z)$')
ax.plot(z,c*z/H0/1e3,color=MUT,lw=2,ls='--',label="Hubble's law  $cz/H_0$")
i=np.argmax(dC/(1+z)); ax.plot(z[i],dC[i]/(1+z[i])/1e3,'o',color=GREEN,ms=8)
ax.annotate('$d_A$ has a maximum at $z\\approx%.1f$:\nmore distant objects look bigger'%z[i],xy=(z[i],dC[i]/(1+z[i])/1e3),xytext=(2.6,6.5),
            fontsize=12,color=DARK,arrowprops=dict(arrowstyle='->',color=MUT))
ax.set_xlim(0,6); ax.set_ylim(0,20)
ax.set_xlabel('redshift  $z$'); ax.set_ylabel('distance  [Gpc]')
ax.legend(frameon=False,fontsize=12,loc='upper left')
save(f,'intro_distances.png')

# ---------------- 3 expansion history a(t) for historical models, all with the same H0 today
# integrate dt = da/(a H) from a=1 backwards and forwards
def a_of_t(Om_,OL_,Or_=0.0):
    Ok_=1-Om_-OL_-Or_
    aa=np.logspace(-6,np.log10(4),3000)
    H=E(aa,Om_,Or_,OL_,Ok_)
    t=cumtrapz(1/H,np.log(aa))          # dt = d ln a / H
    t=t-np.interp(1,aa,t)
    return t*HUBBLE_GYR,aa
f,ax=plt.subplots(figsize=(9,5.2))
for (Om_,OL_,col,lab) in ((Om,OL,ACC,'$\\Lambda$CDM ($\\Omega_m=0.31$, $\\Omega_\\Lambda=0.69$)'),(1.0,0.0,BLUE,'Einstein–de Sitter ($\\Omega_m=1$)'),
                          (0.3,0.0,GREEN,'open, matter only ($\\Omega_m=0.3$)'),(0.0,1.0,PURP,'de Sitter / steady state ($\\Omega_\\Lambda=1$)')):
    t,aa=a_of_t(Om_,OL_); ax.plot(t,aa,color=col,lw=3,label=lab)
ax.axhline(1,color=PALE,lw=1.2,zorder=0); ax.axvline(0,color=DARK,lw=1,ls=':'); ax.text(0.3,0.05,'today',fontsize=12,color=DARK)
ax.set_xlim(-16,14); ax.set_ylim(0,3)
ax.set_xlabel('time from today  [Gyr]   (same $H_0$ for all)'); ax.set_ylabel('scale factor  $a(t)$')
ax.legend(frameon=False,fontsize=12,loc='upper left')
save(f,'intro_models.png')
print('age of LCDM universe: %.2f Gyr, z_eq=%.0f, z_Lambda=%.2f, acceleration starts at z=%.2f'%(
      -a_of_t(Om,OL,Or)[0][0],1/aeq-1,1/aL-1,(2*OL/Om)**(1/3)-1))
