"""
=============================================================================
 EasyTimePro / BioTime to Runtime HRMS - Multi-Location Auto-Sync Agent
=============================================================================
Description:
  Reads live attendance punch logs from EasyTimePro (PostgreSQL / MySQL)
  and pushes them automatically to Runtime HRMS via REST API.
  Supports multi-location, multi-branch machines in a single payload.

Author: Antigravity Team
Compatible with: EasyTimePro 8.0, 8.5, 9.0, BioTime 8.0+, ZKBioSecurity
=============================================================================
"""

import sys
import os
import time
import json
import logging
from datetime import datetime
import urllib.request
import urllib.error

# ----------------- CONFIGURATION -----------------
# 1. Your Runtime HRMS API Endpoint (Live Server)
HRMS_API_URL = "https://somya.acttconnect.com/api/biometric/sync"
HRMS_SYNC_PIN = "0000"

# 2. EasyTimePro PostgreSQL Database Settings
# (Credentials confirmed from attwin config)
DB_CONFIG = {
    "host": "127.0.0.1",
    "port": 5432,
    "database": "easytime",    # Confirmed from attwin
    "user": "postgres",
    "password": "123456"       # Confirmed from attwin
}

# 3. Settings
BATCH_SIZE = 500
SYNC_INTERVAL_SECONDS = 60    # Check every 60 seconds (1 minute)
STATE_FILE = os.path.join(os.path.dirname(os.path.abspath(__file__)), "last_sync_id.txt")
LOG_FILE = os.path.join(os.path.dirname(os.path.abspath(__file__)), "sync.log")

# Setup Logging
logging.basicConfig(
    level=logging.INFO,
    format="[%(asctime)s] [%(levelname)s] %(message)s",
    handlers=[
        logging.FileHandler(LOG_FILE, encoding='utf-8'),
        logging.StreamHandler(sys.stdout)
    ]
)

def get_last_synced_id():
    """Read the last processed punch ID from state file."""
    if os.path.exists(STATE_FILE):
        try:
            with open(STATE_FILE, "r") as f:
                val = f.read().strip()
                if val.isdigit():
                    return int(val)
        except Exception as e:
            logging.warning(f"Could not read state file: {e}")
    return 0

def save_last_synced_id(last_id):
    """Save the last processed punch ID to state file."""
    try:
        with open(STATE_FILE, "w") as f:
            f.write(str(last_id))
    except Exception as e:
        logging.error(f"Failed to write state file: {e}")

def load_db_ini():
    """Attempt to auto-read db.ini or attwin from EasyTimePro installation."""
    candidates = [
        os.path.join(os.path.dirname(__file__), "..", "easytimepro-v9.0.7-win-x64 (2)", "easytime", "attwin"),
        os.path.join(os.path.dirname(__file__), "..", "easytimepro-v9.0.7-win-x64 (2)", "easytime", "attwin.ini"),
        os.path.join(os.path.dirname(__file__), "..", "easytimepro-v9.0.7-win-x64 (2)", "easytime", "db.ini"),
        os.path.join(os.path.dirname(__file__), "..", "easytime", "attwin"),
        os.path.join(os.path.dirname(__file__), "..", "easytime", "attwin.ini"),
        os.path.join(os.path.dirname(__file__), "..", "easytime", "db.ini"),
        r"C:\Program Files (x86)\EasyTimePro\app\db.ini",
        r"C:\BioTime\app\db.ini",
    ]
    try:
        parent = os.path.abspath(os.path.join(os.path.dirname(__file__), ".."))
        for entry in os.listdir(parent):
            for fname in ["attwin", "attwin.ini", "db.ini"]:
                p = os.path.join(parent, entry, "easytime", fname)
                if p not in candidates and os.path.exists(p):
                    candidates.append(p)
    except Exception:
        pass

    for path in candidates:
        if os.path.exists(path):
            try:
                import configparser
                cfg = configparser.ConfigParser()
                cfg.read(path)
                for section in cfg.sections():
                    sec_lower = section.lower()
                    if "database" in sec_lower or "db" in sec_lower or "default" in sec_lower:
                        db_name = cfg.get(section, "name", fallback=cfg.get(section, "database", fallback=None))
                        db_user = cfg.get(section, "user", fallback=None)
                        db_pwd = cfg.get(section, "password", fallback=None)
                        db_port = cfg.get(section, "port", fallback=None)
                        db_host = cfg.get(section, "host", fallback=None)
                        if db_name: DB_CONFIG["database"] = db_name
                        if db_user: DB_CONFIG["user"] = db_user
                        if db_pwd: DB_CONFIG["password"] = db_pwd
                        if db_port: DB_CONFIG["port"] = int(db_port)
                        if db_host: DB_CONFIG["host"] = db_host
                        logging.info(f"Loaded DB config from: {path} (DB: {DB_CONFIG['database']}, User: {DB_CONFIG['user']})")
                        return True
            except Exception as e:
                logging.warning(f"Could not parse {path}: {e}")
    return False

def find_postgres_listening_ports():
    """Detect all ports where postgres.exe is listening on this system."""
    ports = []
    try:
        import subprocess, re
        # Find all PIDs of postgres.exe
        out = subprocess.check_output('tasklist /FI "IMAGENAME eq postgres.exe" /FO CSV /NH', shell=True).decode('utf-8', errors='ignore')
        pids = set()
        for line in out.strip().splitlines():
            parts = line.split(',')
            if len(parts) >= 2:
                pid = parts[1].strip(' "')
                if pid.isdigit():
                    pids.add(pid)

        if pids:
            net_out = subprocess.check_output('netstat -ano', shell=True).decode('utf-8', errors='ignore')
            for line in net_out.splitlines():
                if "LISTENING" in line:
                    for pid in pids:
                        if line.strip().endswith(pid):
                            m = re.search(r':(\d+)\s+', line)
                            if m:
                                p = int(m.group(1))
                                if p not in ports:
                                    ports.append(p)
    except Exception as e:
        logging.debug(f"Port detection helper error: {e}")

    # Add configured port and common fallbacks
    for p in [DB_CONFIG.get("port", 5432), 5432, 5433, 5434, 54320]:
        if p not in ports:
            ports.append(p)
    return ports

def get_db_connection():
    """Try connecting to PostgreSQL using psycopg2 with auto-detected port."""
    load_db_ini()
    ports_to_try = find_postgres_listening_ports()

    driver_found = False
    last_err = None

    try:
        import psycopg2
        driver_found = True

        passwords_to_try = ["123456", "admin", "root", ""]
        databases_to_try = ["easytime", "biotime", "easytimepro"]

        for port in ports_to_try:
            for db in databases_to_try:
                for pwd in passwords_to_try:
                    try:
                        conf = dict(DB_CONFIG)
                        conf["port"] = port
                        conf["database"] = db
                        conf["password"] = pwd
                        conf["connect_timeout"] = 2
                        conn = psycopg2.connect(**conf)
                        DB_CONFIG["port"] = port
                        DB_CONFIG["database"] = db
                        DB_CONFIG["password"] = pwd
                        logging.info(f"✅ Connected to PostgreSQL on port {port} (Database: {db})")
                        return conn
                    except Exception as e:
                        last_err = e
                        continue
    except ImportError:
        pass

    try:
        import pg8000.dbapi
        driver_found = True
        try:
            return pg8000.dbapi.connect(**DB_CONFIG)
        except Exception as e:
            last_err = e
    except ImportError:
        pass

    if not driver_found:
        raise RuntimeError(
            "Database driver not installed! Please run in CMD:\n"
            "  pip install psycopg2-binary"
        )

    raise RuntimeError(
        f"Could not connect to PostgreSQL on {DB_CONFIG['host']}:{DB_CONFIG['port']} / {DB_CONFIG['database']}.\n"
        f"Reason: {last_err}\n"
        f"--> Please check if the PostgreSQL / EasyTime service is STARTED (Running) in Windows Services!"
    )

def detect_punch_query(cursor):
    """Automatically detect whether EasyTimePro uses checkinout or iclock_transaction."""
    # Check tables in DB
    try:
        cursor.execute("SELECT table_name FROM information_schema.tables WHERE table_schema='public'")
        tables = [row[0].lower() for row in cursor.fetchall()]
    except Exception:
        tables = []

    if "checkinout" in tables:
        # Standard EasyTimePro / ZKTeco table
        has_userinfo = "userinfo" in tables
        if has_userinfo:
            return "checkinout", (
                "SELECT c.id, COALESCE(u.badgenumber, CAST(c.userid AS text)) AS biometric_code, "
                "c.checktime, COALESCE(c.sn, '') AS sn, COALESCE(c.checktype, '') AS checktype "
                "FROM checkinout c "
                "LEFT JOIN userinfo u ON u.userid = c.userid "
                "WHERE c.id > %s ORDER BY c.id ASC LIMIT %s"
            )
        else:
            return "checkinout", (
                "SELECT id, CAST(userid AS text) AS biometric_code, "
                "checktime, COALESCE(sn, '') AS sn, COALESCE(checktype, '') AS checktype "
                "FROM checkinout "
                "WHERE id > %s ORDER BY id ASC LIMIT %s"
            )

    if "iclock_transaction" in tables:
        # BioTime 8.5+ format
        return "iclock_transaction", (
            "SELECT id, emp_code AS biometric_code, "
            "punch_time AS checktime, COALESCE(terminal_sn, '') AS sn, COALESCE(punch_state, '') AS checktype "
            "FROM iclock_transaction "
            "WHERE id > %s ORDER BY id ASC LIMIT %s"
        )

    # Fallback to checkinout
    return "checkinout", (
        "SELECT id, CAST(userid AS text) AS biometric_code, "
        "checktime, COALESCE(sn, '') AS sn, COALESCE(checktype, '') AS checktype "
        "FROM checkinout "
        "WHERE id > %s ORDER BY id ASC LIMIT %s"
    )

def push_to_hrms(logs_batch):
    """Send batch of attendance punches to Runtime HRMS API."""
    if not logs_batch:
        return True

    # Use first SN as top-level sync_code for backward compatibility
    top_sn = logs_batch[0].get("sn") if (logs_batch and logs_batch[0].get("sn")) else "CRJP231160049"

    payload = {
        "sync_code": top_sn,
        "sync_pin": HRMS_SYNC_PIN,
        "logs": logs_batch
    }

    data = json.dumps(payload).encode("utf-8")
    req = urllib.request.Request(
        HRMS_API_URL,
        data=data,
        headers={
            "Content-Type": "application/json",
            "Accept": "application/json",
            "User-Agent": "EasyTimePro-SyncAgent/1.0"
        }
    )

    try:
        with urllib.request.urlopen(req, timeout=15) as resp:
            resp_data = resp.read().decode("utf-8")
            res_json = json.loads(resp_data)
            logging.info(
                f"✅ Synced {len(logs_batch)} records to HRMS. "
                f"Response: Processed={res_json.get('processed')}, Failed={res_json.get('failed')}"
            )
            return True
    except urllib.error.HTTPError as e:
        err_msg = e.read().decode('utf-8', errors='ignore')
        logging.error(f"❌ HRMS API Error (HTTP {e.code}): {err_msg}")
        return False
    except Exception as e:
        logging.error(f"❌ Failed to reach HRMS Server ({HRMS_API_URL}): {e}")
        return False

def sync_cycle(conn, query_info):
    """Fetch new logs since last synced ID and push to HRMS."""
    tbl_name, query_sql = query_info
    last_id = get_last_synced_id()

    with conn.cursor() as cursor:
        cursor.execute(query_sql, (last_id, BATCH_SIZE))
        rows = cursor.fetchall()

    if not rows:
        logging.debug("No new punches found in EasyTimePro.")
        return 0

    logs_batch = []
    max_id = last_id

    for row in rows:
        record_id = int(row[0])
        bio_code = str(row[1]).strip()
        punch_time = str(row[2])
        sn = str(row[3]).strip()
        checktype = str(row[4]).strip()

        logs_batch.append({
            "biometric_code": bio_code,
            "punch_time": punch_time,
            "sn": sn,
            "checktype": checktype
        })

        if record_id > max_id:
            max_id = record_id

    # Push to HRMS
    success = push_to_hrms(logs_batch)
    if success:
        save_last_synced_id(max_id)
        logging.info(f"💾 Updated sync checkpoint to ID: {max_id}")
        return len(logs_batch)
    else:
        logging.warning("⚠️ Sync failed. Will retry next cycle without skipping punches.")
        return 0

def main():
    logging.info("=" * 60)
    logging.info("🚀 EasyTimePro Multi-Location Sync Agent Started")
    logging.info(f"Target HRMS: {HRMS_API_URL}")
    logging.info(f"EasyTime DB: {DB_CONFIG['host']}:{DB_CONFIG['port']} / {DB_CONFIG['database']}")
    logging.info(f"Last Synced Checkpoint: {get_last_synced_id()}")
    logging.info("=" * 60)

    while True:
        try:
            conn = get_db_connection()
            with conn.cursor() as cur:
                query_info = detect_punch_query(cur)
                logging.info(f"Detected EasyTimePro Table: '{query_info[0]}'")

            # Loop while connection is healthy
            while True:
                synced_count = sync_cycle(conn, query_info)
                # If there were more than 0, check immediately if more batches exist
                if synced_count < BATCH_SIZE:
                    time.sleep(SYNC_INTERVAL_SECONDS)
                else:
                    time.sleep(2)  # fast batch drain

        except Exception as e:
            logging.error(f"Connection or Database Error: {e}")
            logging.info(f"Retrying connection in 30 seconds...")
            time.sleep(30)

if __name__ == "__main__":
    main()
