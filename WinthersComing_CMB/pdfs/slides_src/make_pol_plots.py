"""Make the figures for the polarization lecture (polarization_2027.tex).
Needs numpy, matplotlib and camb (pip install camb). The fiducial perturbation and
recombination output is read from fiducial/.
Usage: python3 make_pol_plots.py
"""
import os, glob, numpy as np, matplotlib
matplotlib.use('Agg')
import matplotlib.pyplot as plt
from matplotlib import font_manager as fm
import camb
for f in glob.glob('/usr/share/texlive/texmf-dist/fonts/opentype/public/fira/FiraSans-*.otf')+glob.glob(os.path.expanduser('~/Library/Fonts/FiraSans-*.otf')): fm.fontManager.addfont(f)
HERE=os.path.dirname(os.path.abspath(__file__)); D=os.environ.get('SITE',os.path.normpath(os.path.join(HERE,'..','..')))+'/'; O=os.path.join(HERE,'images')+'/'
P=os.path.join(HERE,'fiducial','BfYFKAGEuM_')
DARK='#14213D'; ACC='#D9622B'; BLUE='#2F6FB3'; GREEN='#3A8F5C'; PURP='#7B4FA8'; MUT='#5B6778'; RED='#C0392B'
plt.rcParams.update({'font.family':['Fira Sans','DejaVu Sans'],'mathtext.fontset':'stixsans','font.size':15,'axes.edgecolor':MUT,'axes.labelcolor':DARK,
 'xtick.color':MUT,'ytick.color':MUT,'axes.spines.top':False,'axes.spines.right':False,'legend.frameon':False,'legend.fontsize':13,
 'savefig.transparent':True,'axes.facecolor':'none','figure.facecolor':'none'})
def save(f,n): f.savefig(O+n,dpi=200,bbox_inches='tight'); plt.close(f)

# ---------- CAMB spectra
def run(r=0.0,tau=0.0544,lmax=2500,lens=True):
    p=camb.set_params(H0=67.0,ombh2=0.05*0.67**2,omch2=0.267*0.67**2,tau=tau,As=2.1e-9,ns=0.965,r=r,lmax=lmax,WantTensors=r>0,max_l_tensor=1500,max_eta_k_tensor=3000)
    res=camb.get_results(p); return res.get_cmb_power_spectra(p,CMB_unit='muK')
sp=run(r=0.03)
ell=np.arange(sp['total'].shape[0]); m=ell>=2
lensed=sp['lensed_scalar']; tens=sp['tensor']; unl=sp['unlensed_scalar']

# 1 all spectra
f,ax=plt.subplots(figsize=(11,6))
ax.loglog(ell[m],lensed[m,0],color=DARK,lw=2.5,label='TT')
ax.loglog(ell[m],np.abs(lensed[m,3]),color=PURP,lw=1.6,label='|TE|')
ax.loglog(ell[m],lensed[m,1],color=BLUE,lw=2.5,label='EE')
ax.loglog(ell[m],lensed[m,2],color=GREEN,lw=2.5,label='BB from lensing')
for r,ls in ((0.03,'-'),(0.001,'--')):
    t=run(r=r,lmax=1500)['tensor']; e2=np.arange(t.shape[0]); mm=(e2>=2)&(e2<1400)
    ax.loglog(e2[mm],t[mm,2],color=ACC,lw=2.5,ls=ls,label=f'BB from gravitational waves, r = {r}')
ax.set_xlim(2,2500); ax.set_ylim(1e-6,1e4); ax.set_xlabel(r'Multipole $\ell$'); ax.set_ylabel(r'$\ell(\ell+1)C_\ell/2\pi$  [$\mu$K$^2$]')
ax.legend(loc='upper center',bbox_to_anchor=(0.5,-0.14),fontsize=12,ncol=3); save(f,'pol_spectra.png')

# 2 TT vs EE phase (linear)
f,ax=plt.subplots(figsize=(11,5))
l2=ell[(ell>=30)&(ell<=1800)]
tt=unl[l2,0]; ee=unl[l2,1]
ax.plot(l2,tt/tt.max(),color=DARK,lw=2.5,label='TT (temperature, follows density)')
ax.plot(l2,ee/ee.max(),color=BLUE,lw=2.5,label='EE (polarization, follows velocity)')
for lt in (412,676,1018): ax.axvline(lt,color=MUT,ls=':',lw=1.2)
ax.set_xlim(30,1800); ax.set_ylim(0,1.12); ax.set_xlabel(r'Multipole $\ell$'); ax.set_ylabel('scaled to the highest peak'); ax.legend(loc='upper right')
save(f,'pol_tt_ee_phase.png')

# 3 reionization bump
f,ax=plt.subplots(figsize=(8,5))
for tau,cc in ((0.03,BLUE),(0.055,ACC),(0.08,GREEN)):
    s=run(tau=tau,lmax=200); l3=np.arange(s['total'].shape[0]); mm=(l3>=2)&(l3<=150)
    ax.loglog(l3[mm],s['total'][mm,1],color=cc,lw=2.5,label=rf'$\tau$ = {tau}')
ax.set_xlabel(r'Multipole $\ell$'); ax.set_ylabel(r'$D_\ell^{EE}$  [$\mu$K$^2$]'); ax.set_ylim(1e-3,3); ax.legend(loc='upper center')
ax.text(2.3,1.2,'reionization bump',color=DARK,fontsize=14); ax.text(28,0.0015,'from the last\nscattering surface',color=DARK,fontsize=14)
save(f,'pol_reion_bump.png')

# 4 BB with different r
f,ax=plt.subplots(figsize=(10,5.6))
ax.loglog(ell[m],lensed[m,2],color=GREEN,lw=2.5,label='lensing B-modes')
for r,cc in ((0.1,RED),(0.03,ACC),(0.01,PURP),(0.001,BLUE)):
    t=run(r=r,lmax=1500)['tensor']; e2=np.arange(t.shape[0]); mm=(e2>=2)&(e2<1400)
    ax.loglog(e2[mm],t[mm,2],lw=2.2,color=cc,label=f'r = {r}')
ax.set_xlim(2,2000); ax.set_ylim(1e-6,0.2); ax.set_xlabel(r'Multipole $\ell$'); ax.set_ylabel(r'$D_\ell^{BB}$  [$\mu$K$^2$]')
ax.text(5,0.003,'reionization\nbump',color=DARK,fontsize=13,ha='center'); ax.text(90,0.07,'recombination\nbump',color=DARK,fontsize=13,ha='center')
ax.legend(loc='lower right',fontsize=12,ncol=2); save(f,'pol_bb_r.png')

# 5 quadrupole only near last scattering (fiducial run)
pt=np.loadtxt(P+'perturbations_k0.100000.txt'); rc=np.loadtxt(P+'recombination.txt')
from scipy.interpolate import interp1d
g=interp1d(rc[:,0],rc[:,7],bounds_error=False,fill_value=0)(pt[:,0])
mm=(pt[:,0]>-9)&(pt[:,0]<-5.5)
f,ax=plt.subplots(figsize=(10,5))
ax.plot(pt[mm,0],np.abs(pt[mm,3])/np.abs(pt[mm,3]).max(),color=BLUE,lw=2.5,label=r'quadrupole $|\Theta_2|$ (scaled)')
ax.fill_between(pt[mm,0],0,g[mm]/g[mm].max(),color=ACC,alpha=0.25,lw=0,label=r'visibility $\tilde g$: where photons last scatter')
src=np.abs(g*pt[:,3]); ax.plot(pt[mm,0],src[mm]/src[mm].max(),color=ACC,lw=2.5,label=r'polarization source $\propto \tilde g\,\Theta_2$')
ax.set_xlabel('x = ln a'); ax.set_ylim(0,1.15); ax.set_yticks([]); ax.spines['left'].set_visible(False)
ax.text(-8.9,0.25,'tight coupling:\nno quadrupole',color=DARK,fontsize=14); ax.text(-6.4,0.6,'free streaming:\nno more scattering',color=DARK,fontsize=14)
ax.legend(loc='upper left',fontsize=12); save(f,'pol_quadrupole_timing.png')

# 6 E and B patterns
def sticks(ax,pts,ang,col,L=0.22,lw=3):
    for (x,y),a in zip(pts,ang): ax.plot([x-L*np.cos(a)/2,x+L*np.cos(a)/2],[y-L*np.sin(a)/2,y+L*np.sin(a)/2],color=col,lw=lw,solid_capstyle='round')
f,axs=plt.subplots(1,4,figsize=(14,3.8))
th=np.linspace(0,2*np.pi,13)[:-1]
for ax,(rot,col,t) in zip(axs,((0,BLUE,'E, radial'),(np.pi/2,ACC,'E, tangential'),(np.pi/4,PURP,'B, swirl left'),(-np.pi/4,GREEN,'B, swirl right'))):
    for rr in (0.45,0.85):
        pts=[(rr*np.cos(a),rr*np.sin(a)) for a in th]; sticks(ax,pts,th+rot,col)
    ax.plot(0,0,'o',color=DARK,ms=6); ax.set_xlim(-1.15,1.15); ax.set_ylim(-1.15,1.15); ax.set_aspect('equal'); ax.axis('off')
save(f,'pol_EB_patterns.png')

# 7 simulated sky patches (flat sky) with polarization sticks
def patch(Cl_TT,Cl_EE,Cl_TE,Cl_BB,N=256,deg=12,seed=3,Bonly=False):
    rng=np.random.default_rng(seed); dx=np.radians(deg/N)
    kx=np.fft.fftfreq(N,dx)*2*np.pi; KX,KY=np.meshgrid(kx,kx); K=np.hypot(KX,KY); K[0,0]=1; phi=np.arctan2(KY,KX)
    def C(cl): return np.interp(K,np.arange(len(cl)),cl,right=0)
    l=np.arange(len(Cl_TT)); fac=np.where(l>1,2*np.pi/(l*(l+1.0)+1e-30),0)
    tt,ee,te,bb=C(Cl_TT*fac),C(Cl_EE*fac),C(Cl_TE*fac),C(Cl_BB*fac)
    n1=np.fft.fft2(rng.standard_normal((N,N))); n2=np.fft.fft2(rng.standard_normal((N,N))); n3=np.fft.fft2(rng.standard_normal((N,N)))
    T=np.sqrt(tt)*n1; E=np.where(tt>0,te/np.sqrt(tt+1e-30),0)*n1+np.sqrt(np.clip(ee-te**2/(tt+1e-30),0,None))*n2; B=np.sqrt(bb)*n3
    if Bonly: E=0*E
    beam=np.exp(-0.5*(K*np.radians(0.25))**2)
    Q=np.fft.ifft2((E*np.cos(2*phi)-B*np.sin(2*phi))*beam).real; U=np.fft.ifft2((E*np.sin(2*phi)+B*np.cos(2*phi))*beam).real
    Tm=np.fft.ifft2(T*beam).real
    return Tm,Q,U
from matplotlib.colors import LinearSegmentedColormap
cm=LinearSegmentedColormap.from_list('pl',['#1B2A80','#2F6FB3','#8FC6E8','#FBF3D5','#F7B45C','#D9622B','#8A1E10'])
L_=lensed.shape[0]
for name,(Tm,Q,U),scal in (('pol_sky_E.png',patch(unl[:,0],unl[:,1],unl[:,3],0*unl[:,0]),1.0),('pol_sky_B.png',patch(unl[:,0],0*unl[:,0],0*unl[:,0],lensed[:,2]+tens[:L_,2] if tens.shape[0]>=L_ else lensed[:,2],seed=5,Bonly=True),1.0)):
    f,ax=plt.subplots(figsize=(7,7))
    if name=='pol_sky_E.png': ax.imshow(Tm,cmap=cm,origin='lower',vmin=-np.percentile(np.abs(Tm),99),vmax=np.percentile(np.abs(Tm),99))
    else: ax.imshow(np.zeros_like(Tm),cmap='Greys',origin='lower',vmin=0,vmax=1)
    s=8; Y,X=np.mgrid[s//2:256:s,s//2:256:s]; q=Q[Y,X]; u=U[Y,X]; P_=np.hypot(q,u); ang=0.5*np.arctan2(u,q); Lr=s*0.95*P_/np.percentile(P_,98)
    for x,y,a,ll in zip(X.ravel(),Y.ravel(),ang.ravel(),Lr.ravel()):
        ax.plot([x-ll*np.cos(a)/2,x+ll*np.cos(a)/2],[y-ll*np.sin(a)/2,y+ll*np.sin(a)/2],color=DARK if name=='pol_sky_E.png' else ACC,lw=1.4,solid_capstyle='round')
    ax.set_xlim(0,256); ax.set_ylim(0,256); ax.axis('off'); save(f,name)

# 8 gravitational wave ring
f,axs=plt.subplots(2,5,figsize=(14,5.8))
th=np.linspace(0,2*np.pi,24,endpoint=False)
for row,(pol,col) in enumerate((('+',BLUE),('x',ACC))):
    for i,ph in enumerate(np.linspace(0,2*np.pi,5,endpoint=False)):
        ax=axs[row,i]; h=0.35*np.sin(ph+np.pi/2)
        x0,y0=np.cos(th),np.sin(th)
        if pol=='+': x,y=x0*(1+h/2),y0*(1-h/2)
        else: x,y=x0+h/2*y0,y0+h/2*x0
        ax.plot(np.cos(np.linspace(0,2*np.pi,200)),np.sin(np.linspace(0,2*np.pi,200)),color='#C9D3E3',lw=1,ls='--')
        ax.plot(x,y,'o',color=col,ms=7); ax.set_xlim(-1.4,1.4); ax.set_ylim(-1.4,1.4); ax.set_aspect('equal'); ax.axis('off')
save(f,'pol_gw_ring.png')

# 9 tensor mode evolution: frozen, then oscillate and decay (matter era: h = 3 j1(k eta)/(k eta))
from scipy.special import spherical_jn
eta=np.logspace(-4,0,800)
f,ax=plt.subplots(figsize=(9,5))
for k,cc in ((10,GREEN),(100,BLUE),(1000,ACC)):
    z=k*eta; ax.semilogx(eta,3*spherical_jn(1,z)/z,color=cc,lw=2.5,label=rf'$k\eta_0$ = {k}')
ax.axhline(0,color=MUT,lw=0.8); ax.set_xlabel(r'time  $\eta/\eta_0$'); ax.set_ylabel(r'amplitude $h/h_{\rm initial}$'); ax.legend(loc='lower left')
ax.text(1.3e-4,1.07,'frozen outside the horizon',color=DARK,fontsize=13); ax.text(4e-3,0.55,'enters the horizon:\noscillates and decays',color=DARK,fontsize=13)
ax.set_ylim(-0.35,1.2); save(f,'pol_tensor_evolution.png')

# 10 polarization basics: unpolarized vs polarized
f,axs=plt.subplots(1,2,figsize=(10,4.4)); rng=np.random.default_rng(1)
for ax,(t,ang,col) in zip(axs,(('unpolarized',rng.uniform(0,np.pi,40),MUT),('linearly polarized',np.full(40,np.pi/3)+rng.normal(0,0.08,40),BLUE))):
    pts=rng.uniform(-1,1,(40,2)); sticks(ax,pts,ang,col,L=0.28,lw=3); ax.set_xlim(-1.2,1.2); ax.set_ylim(-1.2,1.2); ax.set_aspect('equal'); ax.axis('off')
save(f,'pol_basics.png')
print('done')
