#!/usr/bin/env python3
"""HTTP tests for private feedback: temporary PHP server, storage and captured mail only."""
import os,shutil,socket,subprocess,sys,tempfile
import http.cookiejar,json,pathlib,re,time,urllib.request,urllib.parse,urllib.error
checks=[]
def client():return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
def get(c,path='/feedback.php'):
 r=c.open(base+path);return r.status,r.read().decode(),r.headers
def token(c):
 _,html,headers=get(c)
 assert 'HttpOnly' in str(headers) or 'csrf' in html
 return re.search(r'name="csrf" value="([a-f0-9]+)"',html).group(1)
def post(c,values):
 try:r=c.open(base+'/feedback.php',urllib.parse.urlencode(values).encode());return r.status,r.read().decode(),r.url
 except urllib.error.HTTPError as e:return e.code,e.read().decode(),e.url
def records():
 p=data/'messages.jsonl';return [json.loads(x) for x in p.read_text().splitlines()] if p.is_file() else []
def values(csrf,**kw):return {'csrf':csrf,'kind':'Question','name':'','email':'','page':'/theory_background.php','message':'Question on $\\Theta_\\ell$: æøå?',**kw}

php = os.environ.get('PHP_BIN') or shutil.which('php') or shutil.which('php86')
if not php:
    raise SystemExit('Set PHP_BIN to a PHP >=7.3 executable.')

sites = {'WinthersComing': ('WINTHERSCOMING', 'WinthersComing'), 'WinthersComing_Poker': ('POKER', 'Poker Tools'), 'WinthersComing_FML': ('FML', 'FML')}
for site_name in sys.argv[1:] or sites:
    if site_name not in sites: raise SystemExit('Unknown site: '+site_name)
    env_prefix,label=sites[site_name]
    checks=[]
    print('Testing '+site_name, flush=True)
    site = pathlib.Path(__file__).resolve().parents[1] / site_name
    with tempfile.TemporaryDirectory(prefix=site_name+'-feedback-') as folder:
        test_root = pathlib.Path(folder)
        data = test_root/'data'
        capture = test_root/'capture-mail.py'
        capture.write_text("import os,pathlib,sys\nmessage=sys.stdin.buffer.read()\nif b'MAIL_FAILURE_TEST' in message:sys.exit(1)\nwith pathlib.Path(os.environ['FEEDBACK_TEST_MAIL']).open('ab') as f:f.write(b'\\n---CAPTURED MAIL---\\n'+message)\n")
        env = dict(os.environ, **{env_prefix+'_FEEDBACK_DATA_DIR':str(data), env_prefix+'_FEEDBACK_EMAIL':'feedback@example.invalid', 'FEEDBACK_TEST_MAIL':str(test_root/'mail.txt')})
        with socket.socket() as sock:
            sock.bind(('127.0.0.1',0));port=sock.getsockname()[1]
        base = 'http://127.0.0.1:'+str(port)
        import shlex
        command = [php,'-d','sendmail_path='+shlex.quote(sys.executable)+' '+shlex.quote(str(capture)),'-S','127.0.0.1:'+str(port),'-t',str(site)]
        with (test_root/'php.log').open('w') as log:
            process=subprocess.Popen(command,env=env,stdout=log,stderr=subprocess.STDOUT)
            try:
                for attempt in range(100):
                    try:
                        get(client());break
                    except urllib.error.URLError:
                        if process.poll() is not None:raise RuntimeError('PHP server could not start')
                        time.sleep(.05)
                else:raise RuntimeError('PHP server startup timed out')
                c=client();t=token(c)
                status,html,_=get(c,'/feedback.php?page=%2Ftheory_thermodynamics.php%3Fsection%3D2');assert 'value="/theory_thermodynamics.php?section=2"' in html
                status,html,_=post(c,values(t,message=''));assert status==422 and not records();checks.append('required message')
                status,html,_=post(c,values('wrong',message='<script>alert("xss")</script>'));assert status==422 and '&lt;script&gt;' in html and '<script>alert("xss")</script>' not in html;checks.append('CSRF and escaped redisplay')
                for kwargs in [{'email':'x@example.com\r\nBcc: victim@example.com'},{'kind':'Invalid'},{'message':'x'*4001},{'website':'spam.example'}]:
                 status,html,_=post(c,values(t,**kwargs));assert status==422 and not records(),kwargs
                checks.append('header injection, type, length and honeypot validation')
                status,html,url=post(c,values(t,name='Student',email='student@example.invalid'));assert status==200 and 'Your message has been recorded.' in html and url.endswith('?sent=1');assert len(records())==1 and records()[0]['message'].endswith('æøå?');checks.append('valid UTF-8 submission and redirect')
                mail=(test_root/'mail.txt').read_text();assert 'To: feedback@example.invalid' in mail and 'Reply-To: student@example.invalid' in mail;assert records()[0]['site']==label and ('From: '+label+' <') in mail;assert not any(k in records()[0] for k in ['ip','address']);checks.append('captured notification and private record')
                status,html,_=post(c,values(t));assert status==422 and len(records())==1;checks.append('token replay rejected')
                t=token(c);status,html,_=post(c,values(t));assert status==429 and len(records())==1;checks.append('session cooldown')
                _,html,_=get(c);assert 'Your message has been recorded.' not in html and len(records())==1;checks.append('refresh does not resubmit')
                c2=client();t2=token(c2);status,html,_=post(c2,values(t2,message='MAIL_FAILURE_TEST'));assert status==200 and len(records())==2;assert records()[-1]['email']=='';assert (test_root/'mail.txt').read_text()==mail;checks.append('mail failure preserves anonymous submission')
                rate=next(data.glob('rate-*.json'));saved=rate.read_bytes();rate.write_text(json.dumps([int(time.time())]*20))
                c3=client();t3=token(c3);status,html,_=post(c3,values(t3));assert status==429 and len(records())==2;rate.write_bytes(saved);checks.append('per-address rate limit')
                messages=data/'messages.jsonl';backup=data/'saved-records';messages.rename(backup);messages.mkdir()
                try:
                 c4=client();status,html,_=post(c4,values(token(c4)));assert status==503 and 'could not be saved' in html and 'Your message has been recorded.' not in html
                finally:messages.rmdir();backup.rename(messages)
                checks.append('storage failure returns an honest retry error')
                c5=client();large='😀'*4000;status,html,_=post(c5,values(token(c5),message=large));assert status==200 and records()[-1]['message']==large;checks.append('full Unicode character allowance')
                class NoRedirect(urllib.request.HTTPRedirectHandler):
                    def redirect_request(self,*args,**kwargs):return None
                jar=http.cookiejar.CookieJar();c6=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar),NoRedirect());t6=token(c6)
                status,html,_=post(c6,values(t6));assert status==303
                count=len(records());status,html,_=post(c6,values(t6));assert status==422 and len(records())==count
                status,html,_=get(c6,'/feedback.php?sent=1');assert status==200 and 'Your message has been recorded.' in html;checks.append('duplicate POST cannot consume confirmation')
                print('\n'.join('PASS '+check for check in checks))
            except Exception:
                print((test_root/'php.log').read_text(),file=sys.stderr)
                raise
            finally:
                process.terminate()
                try:process.wait(timeout=5)
                except subprocess.TimeoutExpired:process.kill();process.wait()
