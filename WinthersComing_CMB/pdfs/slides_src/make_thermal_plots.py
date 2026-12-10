"""Plots for the thermal history lecture (thermal_history_2027.tex). Writes images/th_*.png.
Only numpy/scipy/matplotlib. Simple physics models, explained in the comments.
Usage: python3 make_thermal_plots.py
"""
import numpy as np, matplotlib, os, glob
matplotlib.use('Agg')
import matplotlib.pyplot as plt
from matplotlib import font_manager as fm
from scipy.integrate import solve_ivp, quad
HERE=os.path.dirname(os.path.abspath(__file__)); O=os.path.join(HERE,'images')+'/'
DARK='#14213D'; ACC='#D9622B'; BLUE='#2F6FB3'; GREEN='#3A8F5C'; PURP='#7B4FA8'; MUT='#5B6778'; GOLD='#E8B43A'; LIGHT='#FBFAF6'; PALE='#C9D3E3'
for f in glob.glob('/usr/share/texlive/texmf-dist/fonts/opentype/public/fira/FiraSans-*.otf'): fm.fontManager.addfont(f)
plt.rcParams.update({'font.family':'Fira Sans','mathtext.fontset':'custom','mathtext.it':'Fira Sans:italic','mathtext.rm':'Fira Sans','font.size':15,'axes.edgecolor':MUT,'axes.labelcolor':DARK,
 'xtick.color':MUT,'ytick.color':MUT,'axes.spines.top':False,'axes.spines.right':False,'axes.linewidth':1.2,
 'savefig.transparent':True,'axes.facecolor':'none','figure.facecolor':'none'})
def save(f,n,**kw): f.savefig(O+n,dpi=200,bbox_inches='tight',**kw); plt.close(f)

# ---------------- 1 timeline: the key events, evenly spaced, with temperature and time
ev=[('Electroweak\ntransition','100 GeV','10⁻¹² s',MUT),('Quark–hadron\ntransition','150 MeV','10⁻⁵ s',MUT),('Neutrino\ndecoupling','1 MeV','1 s',BLUE),
    ('e⁺e⁻\nannihilation','0.5 MeV','5 s',BLUE),('Nucleo-\nsynthesis','0.07 MeV','3 min',GREEN),('Recombination,\nCMB released','0.3 eV','380 000 yr',ACC),('Today','0.23 meV','13.8 Gyr',DARK)]
f,ax=plt.subplots(figsize=(15,3.2)); n=len(ev)
ax.set_xlim(-0.6,n-0.4); ax.set_ylim(-1.5,1.25); ax.axis('off')
ax.annotate('',xy=(n-0.35,0),xytext=(-0.6,0),arrowprops=dict(arrowstyle='-|>',color=DARK,lw=2.5,mutation_scale=22))
ax.axvspan(1.5,5.5,ymin=0.05,ymax=0.95,color=PALE,alpha=0.35,lw=0)
ax.text(3.5,1.12,'this lecture',ha='center',fontsize=13,color=MUT)
for i,(nm,T,t,c) in enumerate(ev):
    ax.plot(i,0,'o',ms=15,color=c,zorder=4)
    ax.text(i,0.28,nm,ha='center',va='bottom',fontsize=14,color=DARK,fontweight='bold')
    ax.text(i,-0.3,T,ha='center',va='top',fontsize=14,color=c)
    ax.text(i,-0.8,t,ha='center',va='top',fontsize=13,color=MUT)
ax.text(-0.6,-0.3,'kT',ha='left',va='top',fontsize=12,color=MUT); ax.text(-0.6,-0.8,'time',ha='left',va='top',fontsize=12,color=MUT)
save(f,'th_timeline.png')

# ---------------- 2 g*(T): smoothed steps at the mass thresholds (standard model)
steps=[(170,106.75,86.25),(80,86.25,75.75),(4.2,75.75,72.25),(1.7,72.25,61.75),(0.15,61.75,17.25),(0.12,17.25,14.25),(0.10,14.25,10.75),(0.17e-3*3,10.75,3.36)]
T=np.logspace(-4.5,3.5,800)
g=np.full_like(T,106.75)
for Tc,hi,lo in steps:
    w=0.25 if Tc!=0.15 else 0.12
    s=0.5*(1+np.tanh(np.log(T/Tc)/w)); g=g-(hi-lo)*(1-s)
f,ax=plt.subplots(figsize=(9,4.8))
ax.semilogx(T,g,color=ACC,lw=3)
ax.set_xlim(3e3,3e-5); ax.set_ylim(0,115)
for x,y,t in ((800,90,'all of the\nStandard Model'),(0.6,70,'quark–hadron\ntransition'),(2e-2,16,'γ, e±, 3ν'),(4e-4,9,'γ + 3ν\n(3.36)')):
    ax.text(x,y,t,fontsize=12.5,color=DARK,ha='center')
ax.set_xlabel('Temperature [GeV]'); ax.set_ylabel('g$_*$  (relativistic degrees of freedom)')
save(f,'th_gstar.png')

# ---------------- 3 plasma snapshots
def wiggle(ax,x,y,ang,L=0.07,col=GOLD):
    t=np.linspace(0,1,60); xx=t*L; yy=0.009*np.sin(t*6*np.pi)
    c,s=np.cos(ang),np.sin(ang); ax.plot(x+c*xx-s*yy,y+s*xx+c*yy,color=col,lw=1.6)
def arrow(ax,x,y,ang,col='white',L=0.06):
    ax.annotate('',xy=(x+L*np.cos(ang),y+L*np.sin(ang)),xytext=(x,y),arrowprops=dict(arrowstyle='->',color=col,lw=1.3))
def soup(name,stage,seed=1):
    rng=np.random.default_rng(seed)
    f=plt.figure(figsize=(6.4,6.4)); ax=f.add_axes([0,0,1,1]); ax.set_xlim(0,1); ax.set_ylim(0,1); ax.axis('off')
    ax.add_patch(plt.Rectangle((0,0),1,1,color=DARK))
    P=lambda n: rng.uniform(0.05,0.95,(n,2))
    for x,y in P(26): wiggle(ax,x,y,rng.uniform(0,2*np.pi))          # photons
    for x,y in P(9): arrow(ax,x,y,rng.uniform(0,2*np.pi),col=PALE if stage>0 else 'white')   # neutrinos
    if stage==0:
        for x,y in P(9): ax.plot(x,y,'o',ms=6,color='#4FC3F7')            # electrons
        for x,y in P(8): ax.plot(x,y,'o',ms=6,color='#F06292')            # positrons
    if stage in (0,1):
        for x,y in P(5): ax.plot(x,y,'o',ms=12,color=GOLD)                 # protons
        for x,y in P(2 if stage==1 else 3): ax.plot(x,y,'o',ms=12,color='#81C784')  # neutrons
    if stage==1:
        for x,y in P(5): ax.plot(x,y,'o',ms=6,color='#4FC3F7')
    if stage==2:
        for x,y in P(6): ax.plot(x,y,'o',ms=12,color=GOLD)
        for x,y in P(2):
            for dx,dy,c in ((-.012,-.012,GOLD),(.012,-.012,'#81C784'),(-.012,.012,'#81C784'),(.012,.012,GOLD)): ax.plot(x+dx,y+dy,'o',ms=9,color=c)
        for x,y in P(8): ax.plot(x,y,'o',ms=6,color='#4FC3F7')
    if stage==3:
        for x,y in P(6):
            ax.plot(x,y,'o',ms=11,color=GOLD); ax.add_patch(plt.Circle((x,y),0.035,fill=False,color='#4FC3F7',lw=1.2)); ax.plot(x+0.035,y,'o',ms=5,color='#4FC3F7')
        for x,y in P(2):
            for dx,dy,c in ((-.012,-.012,GOLD),(.012,-.012,'#81C784'),(-.012,.012,'#81C784'),(.012,.012,GOLD)): ax.plot(x+dx,y+dy,'o',ms=8,color=c)
            ax.add_patch(plt.Circle((x,y),0.05,fill=False,color='#4FC3F7',lw=1.2))
    f.savefig(O+name,dpi=150,facecolor=DARK); plt.close(f)
soup('th_soup_1.png',0,1); soup('th_soup_2.png',1,2); soup('th_soup_3.png',2,3); soup('th_soup_4.png',3,4)
# legend strip
f=plt.figure(figsize=(2.6,6.4)); ax=f.add_axes([0,0,1,1]); ax.set_xlim(0,1); ax.set_ylim(0,1); ax.axis('off'); ax.add_patch(plt.Rectangle((0,0),1,1,color=DARK))
items=[('electron','o','#4FC3F7',6),('positron','o','#F06292',6),('proton','o',GOLD,12),('neutron','o','#81C784',12)]
for i,(n,m,c,s) in enumerate(items):
    y=0.9-i*0.12; ax.plot(0.15,y,m,ms=s,color=c); ax.text(0.32,y,n,color=LIGHT,va='center',fontsize=15)
y=0.9-4*0.12; wiggle(ax,0.08,y,0,L=0.16); ax.text(0.32,y,'photon',color=LIGHT,va='center',fontsize=15)
y=0.9-5*0.12; arrow(ax,0.06,y,0,L=0.18); ax.text(0.32,y,'neutrino',color=LIGHT,va='center',fontsize=15)
y=0.9-6*0.12
for dx,dy,c in ((-.03,-.012,GOLD),(.0,-.012,'#81C784'),(-.03,.012,'#81C784'),(.0,.012,GOLD)): ax.plot(0.16+dx,y+dy,'o',ms=8,color=c)
ax.text(0.32,y,'helium-4',color=LIGHT,va='center',fontsize=15)
f.savefig(O+'th_soup_legend.png',dpi=150,facecolor=DARK); plt.close(f)

# ---------------- 4 neutrino decoupling: Gamma/H = (T / 1.4 MeV)^3 (Baumann)
T=np.logspace(-1,1.3,300)
f,ax=plt.subplots(figsize=(8,4.8))
ax.loglog(T,(T/1.4)**3,color=BLUE,lw=3)
ax.axhline(1,color=MUT,ls='--',lw=1.2); ax.fill_between(T,1e-3,1,color=PALE,alpha=0.4,lw=0)
ax.set_xlim(20,0.1); ax.set_ylim(1e-3,3e3)
ax.text(12,3,'Γ > H: in equilibrium',fontsize=13,color=DARK); ax.text(0.9,0.004,'Γ < H: neutrinos\nstream freely',fontsize=13,color=DARK)
ax.plot(1.4,1,'o',ms=10,color=ACC); ax.annotate('decoupling, T ≈ 1 MeV, t ≈ 1 s',xy=(1.4,1),xytext=(1.2,60),fontsize=13,color=ACC,arrowprops=dict(arrowstyle='->',color=ACC))
ax.set_xlabel('Temperature [MeV]   (time runs to the right)'); ax.set_ylabel('Γ / H   (scatterings per expansion time)')
save(f,'th_nu_decoupling.png')

# ---------------- 5 e+e- annihilation heats the photons: entropy conservation with the full e± entropy
me=0.511
def s_ferm(x):   # entropy of a fermion of mass m at temperature T, up to a constant; x = m/T
    g=lambda u: u*u*(np.sqrt(u*u+x*x)+u*u/(3*np.sqrt(u*u+x*x)))/(np.exp(np.sqrt(u*u+x*x))+1)
    return quad(g,0,60)[0]
norm=s_ferm(0.0)
gs=lambda T: 2+7/8*4*s_ferm(me/T)/norm
Tg=None
Tg=np.logspace(1,-2.3,300); G=np.array([gs(t) for t in Tg]); aTg=(G/G[0])**(-1/3)   # a*T_gamma relative to before
f,ax=plt.subplots(figsize=(8,4.8))
ax.semilogx(Tg,aTg,color=GOLD,lw=3,label='photons: a·T$_γ$')
ax.semilogx(Tg,np.ones_like(Tg),color=BLUE,lw=3,label='neutrinos: a·T$_ν$')
ax.axhline((11/4)**(1/3),color=MUT,ls=':',lw=1.2); ax.text(0.03,(11/4)**(1/3)+0.02,'(11/4)$^{1/3}$ = 1.40',fontsize=12.5,color=MUT)
ax.axvline(me,color=MUT,ls='--',lw=1); ax.text(me*0.9,1.05,'T = m$_e$',fontsize=12.5,color=MUT)
ax.set_xlim(10,5e-3); ax.set_ylim(0.95,1.5)
ax.set_xlabel('Temperature [MeV]   (time runs to the right)'); ax.set_ylabel('temperature × scale factor')
ax.legend(frameon=False,loc='center left',fontsize=13)
save(f,'th_ee_annihilation.png')

# ---------------- 6 neutron fraction: equilibrium, freeze-out, decay (Dodelson & Schmidt ch. 3)
Q=1.293; tau_n=879.4; Mpl=1.22e22  # MeV, s, MeV
def gstar(T): return 10.75   # the simple approximation in Dodelson & Schmidt
def H(T): return 1.66*np.sqrt(gstar(T))*T*T/Mpl/6.58e-22   # 1/s
def lam(T):
    x=Q/T; return 255/(tau_n*x**5)*(12+6*x+x*x)
def rhs(lnT,X):
    T=np.exp(lnT); x=Q/T; l=lam(T)
    dXdt=l*(1-X[0])*np.exp(-x)-l*X[0] - X[0]/tau_n
    return [dXdt/(-H(T))]
T0=10.0; X0=1/(1+np.exp(Q/T0))
sol=solve_ivp(rhs,[np.log(T0),np.log(0.03)],[X0],rtol=1e-8,atol=1e-12,dense_output=True,max_step=0.02)
TT=np.exp(sol.t); Xn=sol.y[0]
f,ax=plt.subplots(figsize=(8.6,4.8))
ax.semilogx(TT,1/(1+np.exp(Q/TT)),color=MUT,ls='--',lw=2,label='equilibrium:  n/p = e$^{-Q/T}$')
ax.semilogx(TT,Xn,color=GREEN,lw=3,label='neutron fraction  X$_n$')
Tn=0.07; Xbbn=np.interp(Tn,TT[::-1],Xn[::-1])
ax.plot(Tn,Xbbn,'o',ms=10,color=ACC); ax.annotate(f'BBN starts: X$_n$ ≈ {Xbbn:.2f}\n→ Y$_p$ = 2X$_n$ ≈ {2*Xbbn:.2f}',xy=(Tn,Xbbn),xytext=(0.5,0.32),fontsize=13,color=ACC,arrowprops=dict(arrowstyle='->',color=ACC))
ax.text(9,0.06,'freeze-out:\nweak reactions too slow',fontsize=12.5,color=DARK)
ax.text(0.1,0.04,'free neutron decay',fontsize=12.5,color=DARK)
ax.set_xlim(10,0.03); ax.set_ylim(0,0.55)
ax.set_xlabel('Temperature [MeV]   (time runs to the right)'); ax.set_ylabel('fraction of baryons that are neutrons')
ax.legend(frameon=False,loc='upper right',fontsize=12.5)
save(f,'th_neutron_fraction.png')
print('Xn at BBN',Xbbn,'freeze-out value',np.interp(0.5,TT[::-1],Xn[::-1]))

# ---------------- 7 why recombination waits: ionizing photons per baryon
eta=6.1e-10; B=13.6
T=np.logspace(np.log10(5),np.log10(0.15),300)   # eV
# photons with E > 13.6 eV per photon (Wien tail) ~ (x^2+2x+2) e^-x / (2 zeta(3)), x = B/T
x=B/T; frac=(x*x+2*x+2)*np.exp(-x)/(2*1.2020569)
f,ax=plt.subplots(figsize=(8.6,4.8))
ax.loglog(T,frac/eta,color=PURP,lw=3); from matplotlib.ticker import NullFormatter, FixedLocator; ax.xaxis.set_minor_formatter(NullFormatter()); ax.set_xticks([5,2,1,0.5,0.2]); ax.set_xticklabels(['5','2','1','0.5','0.2'])
ax.axhline(1,color=MUT,ls='--',lw=1.2); ax.set_xlim(5,0.15); ax.set_ylim(1e-3,1e10)
Tc=T[np.argmin(abs(frac/eta-1))]
ax.plot(Tc,1,'o',ms=10,color=ACC); ax.annotate(f'one ionizing photon per baryon at T ≈ {Tc:.1f} eV.\nHalf of hydrogen has formed at T ≈ 0.32 eV (3700 K)',xy=(Tc,1),xytext=(4.8,1e-2),fontsize=13,color=ACC,arrowprops=dict(arrowstyle='->',color=ACC))
ax.axvline(B,color=MUT); ax.text(4.5,1e8,'13.6 eV is far\nto the left',fontsize=12.5,color=MUT)
ax.set_xlabel('Temperature [eV]   (time runs to the right)'); ax.set_ylabel('photons with E > 13.6 eV per baryon')
ax.text(0.9,1e6,'1.6 billion photons per baryon:\nthe blackbody tail can keep\nhydrogen ionized long after\nkT drops below 13.6 eV',fontsize=12.5,color=DARK)
save(f,'th_ionizing_photons.png')

# ---------------- 8 the CMB blackbody
nu=np.linspace(0.5,1000,600)   # GHz
def Bnu(nu,T): h=6.626e-34; k=1.381e-23; c=3e8; n=nu*1e9; return 2*h*n**3/c**2/(np.exp(h*n/(k*T))-1)
f,ax=plt.subplots(figsize=(8.6,4.6))
I=Bnu(nu,2.7255)*1e20
ax.plot(nu,I,color=ACC,lw=3,label='blackbody, T = 2.7255 K'); ax.text(330,250,'COBE/FIRAS (1990): the measured\nspectrum deviates from this curve\nby less than 1 part in 10 000',fontsize=12.5,color=DARK)
ax.set_xlabel('Frequency [GHz]'); ax.set_ylabel('Intensity [MJy/sr]')
ax.set_xlim(0,700); ax.set_ylim(0,420); ax.legend(frameon=False,fontsize=12.5,loc='upper right')
save(f,'th_blackbody.png')
print('done')

# ======================= recombination lecture (recombination_2027.tex): rec_*.png from the fiducial run
F=os.path.join(HERE,'fiducial','BfYFKAGEuM_')
rc=np.loadtxt(F+'recombination.txt'); x=rc[:,0]; z=np.exp(-x)-1
# optical depth
f,ax=plt.subplots(figsize=(8.6,4.8))
m=(z>0)&(z<3000)
ax.semilogy(z[m],rc[m,4],color=PURP,lw=3,label='optical depth τ  (to us, from redshift z)')
ax.axhline(1,color=MUT,ls='--',lw=1.2)
zs=np.interp(1,rc[m,4][::-1],z[m][::-1]) if False else z[m][np.argmin(abs(np.log(rc[m,4])))]
ax.plot(zs,1,'o',ms=10,color=ACC); ax.annotate(f'τ = 1 at z ≈ {zs:.0f}',xy=(zs,1),xytext=(2200,20),fontsize=13,color=ACC,arrowprops=dict(arrowstyle='->',color=ACC))
ax.text(2400,3e3,'opaque: τ $\gg$ 1',fontsize=13,color=DARK); ax.text(500,3e-3,'transparent: τ $\ll$ 1',fontsize=13,color=DARK)
ax.text(40,0.08,'reionization',fontsize=12,color=MUT)
ax.invert_xaxis(); ax.set_xlim(3000,0); ax.set_ylim(1e-3,1e5)
ax.set_xlabel('Redshift z   (time runs to the right)'); ax.set_ylabel('τ')
save(f,'rec_tau.png')
# Saha vs Peebles
f,ax=plt.subplots(figsize=(8.6,4.8))
m=(z>200)&(z<2500)
ax.semilogy(z[m],rc[m,1],color=ACC,lw=3,label='full solution (Saha, then Peebles)')
ax.semilogy(z[m],np.maximum(rc[m,2],1e-12),color=BLUE,lw=2.2,ls='--',label='Saha equation only')
ax.invert_xaxis(); ax.set_xlim(2500,200); ax.set_ylim(1e-4,2)
ax.text(2450,1.35,'helium recombination',fontsize=11.5,color=MUT)
ax.text(700,3e-2,'Peebles: recombination is slower,\nand some electrons stay free',fontsize=12.5,color=DARK)
ax.text(1050,2e-4,'Saha: too fast',fontsize=12.5,color=BLUE)
ax.set_xlabel('Redshift z   (time runs to the right)'); ax.set_ylabel('free electron fraction  X$_e$')
ax.legend(frameon=False,loc='lower left',fontsize=12.5)
save(f,'rec_saha_peebles.png')
# visibility function
f,ax=plt.subplots(figsize=(8.6,4.8))
m=(x>-8.2)&(x<-5.8)
g=rc[m,7]; ax.plot(x[m],g,color=ACC,lw=3)
ax.fill_between(x[m],0,g,color=ACC,alpha=0.15)
xp=x[m][np.argmax(g)]; zp=np.exp(-xp)-1
ax.axvline(xp,color=MUT,ls=':',lw=1.2); ax.text(xp+0.05,0.92*g.max(),f'peak: z ≈ {zp:.0f}',fontsize=13,color=DARK)
ax.set_xlabel('x = ln a'); ax.set_ylabel('visibility function  g̃(x)')
ax2=ax.secondary_xaxis('top',functions=(lambda xx: np.exp(-xx)-1, lambda zz: -np.log(1+zz)))
ax2.set_xticks([3000,2000,1500,1000,700,500]); ax2.set_xlabel('redshift z',color=MUT)
ax.text(-8.1,0.6*g.max(),"g̃ = −τ' e$^{-τ}$\nprobability that a CMB photon\nscattered for the last time at x",fontsize=12.5,color=DARK)
save(f,'rec_visibility.png')
print('rec: tau=1 at z',zs,' g peak z',zp)
