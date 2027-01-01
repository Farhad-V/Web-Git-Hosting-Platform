"""Isolated release validation on disposable databases and Git storage only."""
import base64, json, os, pathlib, secrets, subprocess, tempfile, time, urllib.error, urllib.request, http.cookiejar
from contextlib import contextmanager

R=pathlib.Path(os.environ['DRILL_ROOT']).resolve()
assert R.is_relative_to(pathlib.Path(tempfile.gettempdir()).resolve()), 'Use a disposable temporary drill directory.'
BASE=pathlib.Path(os.environ['PROJECT_ROOT']).resolve()
V1=R/'releases/v1.0.0/backend'
V2=R/'releases/v2.0.0/backend'
PORT=int(os.environ.get('DRILL_HTTP_PORT','18080'))
RUN_ID=secrets.token_hex(4)
ROOT=R/('release-fixtures-'+RUN_ID)
ROOT.mkdir(exist_ok=False)
KEY='base64:'+base64.b64encode(secrets.token_bytes(32)).decode()
PASSWORD='Fixture-Only-2027!'
env=os.environ.copy()
env.update(APP_ENV='local',APP_DEBUG='false',APP_KEY=KEY,APP_URL=f'http://127.0.0.1:{PORT}',DB_CONNECTION='pgsql',DB_HOST='127.0.0.1',DB_PORT='55432',DB_USERNAME='gitforge',DB_PASSWORD='fixture',PGPASSWORD='fixture',SESSION_DRIVER='database',CACHE_STORE='database',QUEUE_CONNECTION='sync',LOG_CHANNEL='single',LOG_LEVEL='error',GIT_TERMINAL_PROMPT='0')
env.pop('PHP_CLI_SERVER_WORKERS',None)

def run(args,cwd=None,e=None):
 p=subprocess.run(args,cwd=cwd,env=e or env,text=True,capture_output=True,check=False)
 if p.returncode:
  raise RuntimeError(f'{args[0]} {args[1]} exited {p.returncode}: {p.stderr[-1000:]} {p.stdout[-500:]}')
 return p.stdout.strip()

def fixture(db,storage):
 assert db.startswith('gitforge_drill_') and storage.is_relative_to(ROOT)
 storage.mkdir(exist_ok=True)
 return dict(env,DB_DATABASE=db,GITFORGE_REPOSITORY_ROOT=str(storage))

def pg(args):
 return run(args)

def artisan(backend,args,e):
 return run(['php','artisan',*args],backend,e)

@contextmanager
def serve(backend,e):
 log=ROOT/'http.log'
 with log.open('ab') as out:
  p=subprocess.Popen(['php','-S',f'127.0.0.1:{PORT}','../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php'],cwd=backend/'public',env=e,stdout=out,stderr=out)
  try:
   for _ in range(50):
    try:
     urllib.request.urlopen(f'http://127.0.0.1:{PORT}/up',timeout=.5).close();break
    except Exception: time.sleep(.2)
   else: raise RuntimeError('Temporary server failed to start')
   yield
  finally: p.terminate();p.wait(timeout=10)

class API:
 def __init__(self):
  self.client=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
 def call(self,path,method='GET',data=None,expect=None):
  hdr={'Accept':'application/json'}
  if data is not None:
   hdr['Content-Type']='application/json'
   hdr['X-CSRF-TOKEN']=self.call('/auth/csrf-token')['csrf_token']
  req=urllib.request.Request(f'http://127.0.0.1:{PORT}/api/v1'+path,data=json.dumps(data).encode() if data is not None else None,headers=hdr,method=method)
  try:
   with self.client.open(req,timeout=30) as resp:
    assert expect is None or resp.status==expect,(path,resp.status,expect)
    return json.load(resp)
  except urllib.error.HTTPError as error:
   raise RuntimeError(f'{method} {path}: HTTP {error.code}') from None

def register(api,username):
 result=api.call('/auth/register','POST',{'name':'Synthetic QA','email':username+'@example.test','username':username,'password':PASSWORD,'password_confirmation':PASSWORD},201)
 assert result['user']['username']==username
def login(api,username):
 assert api.call('/auth/login','POST',{'email':username+'@example.test','password':PASSWORD})['user']['username']==username
 assert api.call('/auth/me')['user']['username']==username

def gitargs(token,username):
 value=base64.b64encode(f'{username}:{token}'.encode()).decode()
 return dict(env,GIT_CONFIG_COUNT='1',GIT_CONFIG_KEY_0='http.extraHeader',GIT_CONFIG_VALUE_0='Authorization: Basic '+value)

def clone(username,token,destination):
 run(['git','clone',f'http://127.0.0.1:{PORT}/{username}/fixture.git',str(destination)],e=gitargs(token,username))
 return destination

def git(worktree,*args,auth=None):
 return run(['git','-C',str(worktree),*args],e=auth)

def seed(username,api,where):
 register(api,username)
 record=api.call('/repositories','POST',{'name':'fixture','visibility':'private'},201)
 rid=record.get('data',record.get('repository',record))['id']
 token=api.call('/personal-access-tokens','POST',{'name':'isolated release test'},201)['plain_text_token']
 work=clone(username,token,where)
 git(work,'config','user.name','Synthetic QA');git(work,'config','user.email','qa@example.test')
 git(work,'checkout','-b','main')
 (work/'README.md').write_text('Synthetic release fixture\n')
 git(work,'add','README.md');git(work,'commit','-m','Initial')
 git(work,'push','-u','origin','main',auth=gitargs(token,username))
 git(work,'checkout','-b','feature')
 (work/'feature.txt').write_text('Feature fixture\n')
 git(work,'add','feature.txt');git(work,'commit','-m','Feature')
 git(work,'push','-u','origin','feature',auth=gitargs(token,username))
 return rid,token

def refs(storage,rid):
 bare=storage/'repositories'/f'{rid}.git'
 ref=run(['git','--git-dir='+str(bare),'show-ref'])
 objects=run(['git','--git-dir='+str(bare),'rev-list','--objects','--all'])
 run(['git','--git-dir='+str(bare),'fsck','--strict'])
 return ref,objects

def v2_checks(api,rid,token,username,workdir):
 pull=api.call(f'/repositories/{rid}/pulls','POST',{'title':'Synthetic approval','base_branch':'main','head_branch':'feature'},201)['data']
 compare=api.call(f'/repositories/{rid}/pulls/{pull["id"]}')['comparison']
 merge=api.call(f'/repositories/{rid}/pulls/{pull["id"]}/merge','POST',{'expected_base':compare['base_commit'],'expected_head':compare['head_commit']})['data']
 assert merge['status']=='merged'
 action=api.call(f'/repositories/{rid}/actions','POST',{'branch':'main'},202)['data']
 result=api.call(f'/repositories/{rid}/actions/{action["id"]}')['data']
 assert result['status']=='success' and len(result['steps'])==3 and result['commit']==merge['merge_commit']
 work=clone(username,token,workdir)
 assert git(work,'rev-parse','HEAD')==merge['merge_commit']
 assert (work/'feature.txt').read_text()=='Feature fixture\n'
 git(work,'config','user.name','Synthetic QA');git(work,'config','user.email','qa@example.test')
 git(work,'commit','--allow-empty','-m','Post-merge push')
 git(work,'push','origin','main',auth=gitargs(token,username))
 return merge['merge_commit']

def metadata(db):
 count = pg(['psql','-h','127.0.0.1','-p','55432','-U','gitforge','-d',db,'-Atc',"SELECT (SELECT count(*) FROM users),(SELECT count(*) FROM repositories),(SELECT count(*) FROM personal_access_tokens)"])
 sql = "SELECT md5((SELECT string_agg(row_to_json(u)::text, ',' ORDER BY id) FROM users u) || (SELECT string_agg(row_to_json(r)::text, ',' ORDER BY id) FROM repositories r) || (SELECT string_agg(row_to_json(t)::text, ',' ORDER BY id) FROM personal_access_tokens t))"
 digest = pg(['psql','-h','127.0.0.1','-p','55432','-U','gitforge','-d',db,'-Atc',sql])
 return count, digest

assert run(['git','-C',str(BASE),'rev-parse','v1.0.0^{commit}']) == 'c941302d32c5e1f494703437824efbd6feeaacca'
assert run(['git','-C',str(BASE),'rev-parse','v2.0.0^{commit}']) == 'ebb46b236afed9f82a178421135b906f8b8fd162'
assert run(['git','-C',str(BASE),'diff','--name-status','v1.0.0','v2.0.0','--','backend/database/migrations']) == 'A\tbackend/database/migrations/2026_10_10_100000_create_repository_workflows.php'


# Clean V2 release.
clean_db='gitforge_drill_clean_'+RUN_ID; clean_store=ROOT/'clean-git'; clean=fixture(clean_db,clean_store)
pg(['createdb','-h','127.0.0.1','-p','55432','-U','gitforge',clean_db])
print('Clean V2 migrations:',artisan(V2,['migrate','--force'],clean),flush=True)
with serve(V2,clean):
 api=API();rid,token=seed('qa-clean',api,ROOT/'clean-work')
 v2_checks(api,rid,token,'qa-clean',ROOT/'clean-clone')
print('Clean V2 auth/private clone/push/merge/Actions: PASS',flush=True)

# Published V1, authenticated private Git fixture, one coordinated backup.
upgrade_db='gitforge_drill_upgrade_'+RUN_ID; old_store=ROOT/'v1-git'; old=fixture(upgrade_db,old_store)
pg(['createdb','-h','127.0.0.1','-p','55432','-U','gitforge',upgrade_db])
print('V1 migrations:',artisan(V1,['migrate','--force'],old),flush=True)
with serve(V1,old):
 api=API();rid,token=seed('qa-upgrade',api,ROOT/'v1-work')
before=refs(old_store,rid);before_meta=metadata(upgrade_db)
artisan(V1,['down'],old)
backupenv=dict(old,BACKUP_DIR=str(ROOT/'backups'),GITFORGE_BACKEND_ROOT=str(V1),GITFORGE_BACKUP_WRITES_PAUSED='1')
backup=run(['bash',str(BASE/'deployment/scripts/backup.sh')],e=backupenv).split('Backup created: ',1)[1]
run(['bash',str(BASE/'deployment/scripts/verify-backup.sh'),backup])
artisan(V1,['up'],old)
print('Coordinated V1 DB/Git backup verified',flush=True)

# Restore only into an isolated empty database and storage. Preserve backup point.
started=time.monotonic(); restore_db='gitforge_drill_restore_'+RUN_ID; restore_store=ROOT/'restore-git'; restored=fixture(restore_db,restore_store)
pg(['createdb','-h','127.0.0.1','-p','55432','-U','gitforge',restore_db])
pg(['pg_restore','-h','127.0.0.1','-p','55432','-U','gitforge','--exit-on-error','-d',restore_db,str(pathlib.Path(backup)/'database.dump')])
run(['tar','-xzf',str(pathlib.Path(backup)/'repositories.tar.gz'),'-C',str(restore_store)])
assert refs(restore_store,rid)==before and metadata(restore_db)==before_meta
with serve(V1,restored):
 api=API();login(api,'qa-upgrade')
 repo=api.call(f'/repositories/{rid}')
 work=clone('qa-upgrade',token,ROOT/'restored-clone')
 assert (work/'README.md').read_text()=='Synthetic release fixture\n'
 git(work,'config','user.name','Synthetic QA');git(work,'config','user.email','qa@example.test')
 git(work,'commit','--allow-empty','-m','Restored independent write')
 git(work,'push','origin','main',auth=gitargs(token,'qa-upgrade'))
assert refs(old_store,rid)==before
print(f'V1 isolated coordinated restore/auth/clone/push and independent source: PASS ({time.monotonic()-started:.2f} seconds); metadata counts {before_meta[0]}; metadata digest, refs and object IDs exact before mutation',flush=True)

# Apply only V2 additive migration to original fixture; preserve V1 metadata/refs.
print('V1 -> V2 migration:',artisan(V2,['migrate','--force'],old),flush=True)
assert metadata(upgrade_db)==before_meta and refs(old_store,rid)==before
with serve(V2,old):
 api=API();login(api,'qa-upgrade')
 v2_checks(api,rid,token,'qa-upgrade',ROOT/'upgraded-clone')
print('Upgrade V1 -> V2 auth/PAT/private clone/push/merge/Actions: PASS',flush=True)
print('ALL ISOLATED RELEASE AND RESTORE CHECKS PASSED',flush=True)
