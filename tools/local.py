"""Windows WordPress demo. Owns a private MySQL data directory outside the web root."""
from pathlib import Path
import json, secrets, socket, subprocess, sys, time, urllib.request
import psutil

ROOT = Path(__file__).resolve().parents[1]
SITE = ROOT / 'wordpress'
STATE = ROOT / '.dunnio-local'
LARAGON = Path('G:/laragon/bin')
DB = LARAGON / 'mysql/mysql-8.0.30-winx64'
PHP = LARAGON / 'php/php-8.1.10-Win32-vs16-x64/php.exe'
HOST = '127.0.0.1'
URL = 'http://127.0.0.1:8090/'
STATE.mkdir(exist_ok=True)
DATA = STATE/'data'
MYSQL = [str(DB/'bin/mysqld.exe'),'--no-defaults','--basedir='+DB.as_posix(),
         '--datadir='+DATA.as_posix(),'--mysqlx=OFF','--bind-address='+HOST,
         '--port=3318','--skip-log-bin','--secure-file-priv=NULL',
         '--innodb-buffer-pool-size=96M','--performance-schema=OFF','--max-connections=24']
WEB = [str(PHP),'-d','memory_limit=512M','-d','opcache.enable_cli=1','-d','opcache.revalidate_freq=0',
       '-d','display_errors=0','-d','error_log='+str(STATE/'php.log'),'-d','upload_max_filesize=48M','-d','post_max_size=50M',
       '-S',HOST+':8090','-t',str(SITE),str(ROOT/'tools/router.php')]
def owned(name):
    record = STATE/(name+'.json')
    if record.is_file():
        try:
            pid, args, birth = json.loads(record.read_text())
            proc = psutil.Process(pid)
            if proc.create_time()==birth and proc.cmdline()==args:
                return proc
        except (psutil.NoSuchProcess,psutil.AccessDenied):
            pass
def port_open(port):
    with socket.socket() as s:
        s.settimeout(.25)
        return s.connect_ex((HOST,port))==0
def serve(name, cmd, port):
    if owned(name):
        return
    if port_open(port):
        sys.exit(f'Port {port} in use. Stop the conflicting service first.')
    with (STATE/(name+'.log')).open('a') as log:
        proc = subprocess.Popen(cmd, cwd=SITE, stdin=subprocess.DEVNULL, stdout=log,stderr=subprocess.STDOUT,
                                creationflags=subprocess.CREATE_NO_WINDOW)
    (STATE/(name+'.json')).write_text(json.dumps([proc.pid,cmd,psutil.Process(proc.pid).create_time()]))
    for _ in range(180):
        if proc.poll() is not None:
            break
        if port_open(port):
            return
        time.sleep(.25)
    sys.exit(f'Startup failed. Check {STATE}/{name}.log')
def sql_admin(action):
    return subprocess.run([DB/'bin/mysqladmin.exe','--defaults-file='+str(STATE/'client.ini'),action],
                          stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL).returncode == 0
def setup():
    if not (SITE/'wp-load.php').is_file() or not (SITE/'wp-content/plugins/woocommerce/woocommerce.php').is_file():
        sys.exit('Install WordPress and WooCommerce as described in WORDPRESS.md first.')
    if not (STATE/'client.ini').exists():
        if DATA.exists() or (SITE/'wp-config.php').exists():
            sys.exit('Existing installation found. Restore its local configuration.')
        root=secrets.token_hex(24)
        password=secrets.token_hex(24)
        (STATE/'client.ini').write_text(f'[client]\nhost=127.0.0.1\nport=3318\nprotocol=tcp\nuser=root\npassword={root}\n')
        (STATE/'init.sql').write_text(f"""ALTER USER 'root'@'localhost' IDENTIFIED BY '{root}';
CREATE DATABASE IF NOT EXISTS dunnio_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'dunnio'@'localhost' IDENTIFIED BY '{password}';
GRANT ALL PRIVILEGES ON dunnio_demo.* TO 'dunnio'@'localhost';
""")
        config="""<?php
define('DB_NAME','dunnio_demo');
define('DB_USER','dunnio');
define('DB_HOST','127.0.0.1:3318');
define('DB_CHARSET','utf8mb4');
define('DB_COLLATE','');
define('WP_HOME','http://127.0.0.1:8090');
define('WP_SITEURL',WP_HOME);
define('WP_ENVIRONMENT_TYPE','local');
define('WP_HTTP_BLOCK_EXTERNAL',true);
define('DISABLE_WP_CRON',true);
define('DISALLOW_FILE_EDIT',true);
define('AUTOMATIC_UPDATER_DISABLED',true);
define('WP_DEBUG',false);
define('WP_MEMORY_LIMIT','384M');
$table_prefix = 'dn_';
"""
        config+=f"define('DB_PASSWORD','{password}');\n"
        for name in ['AUTH','SECURE_AUTH','LOGGED_IN','NONCE']:
            for suf in ['_KEY','_SALT']:
                config+=f"define('{name+suf}','{secrets.token_hex(48)}');\n"
        config+="if (!defined('ABSPATH')) define('ABSPATH',__DIR__.'/');\nrequire_once ABSPATH.'wp-settings.php';\n"
        (SITE/'wp-config.php').write_text(config)
        (STATE/'Admin.txt').write_text(f"{URL}wp-admin/\nUsername: dunnio_editor\nPassword: {secrets.token_urlsafe(22)}\n")
    if not DATA.exists():
        print('Initializing isolated database...',flush=True)
        with (STATE/'init.log').open('w') as log:
            subprocess.run(MYSQL+['--initialize-insecure','--console'],stdout=log,stderr=subprocess.STDOUT,check=True)
    init=STATE/'init.sql'
    serve('mysql',MYSQL+['--console']+(['--init-file='+init.as_posix()] if init.exists() else []),3318)
    for _ in range(30):
        if sql_admin('status'):
            break
        time.sleep(.3)
    else:
        sys.exit('Cannot confirm local database instance. See mysql.log.')
    init.unlink(missing_ok=True)
def stop():
    web=owned('web')
    if web:
        web.terminate()
        web.wait(8)
    db=owned('mysql')
    if db:
        if not sql_admin('shutdown'):
            sys.exit('Could not stop the private database.')
        db.wait(30)
    print('WordPress demo stopped.')
if __name__=='__main__':
    if (STATE/'laragon-client.ini').exists():
        sys.exit('This checkout uses Laragon. Use Start-WordPress.cmd or Laragon > Start All.')
    action=sys.argv[1]
    if action=='stop':
        stop()
    elif action in ('start','db','seed'):
        setup()
        if action!='db':
            marker=STATE/'installed'
            if action=='seed' or not marker.exists():
                subprocess.run([PHP,'-d','memory_limit=768M','-d','max_execution_time=0',ROOT/'tools/install.php'],cwd=SITE,check=True)
                marker.touch()
            serve('web',WEB,8090)
            client=urllib.request.build_opener(urllib.request.ProxyHandler({}))
            with client.open(URL,timeout=30) as page:
                if b'dunnio-site' not in page.read():
                    sys.exit('Unexpected homepage. See .dunnio-local/web.log')
            print('Dunnio WordPress running at '+URL)
